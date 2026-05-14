<?php
/**
 * Modèle Promotion
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class Promotion extends Model {
    
    protected $table = 'promotions';
    
    /**
     * Créer une nouvelle promotion
     */
    public function create($data) {
        // Vérifier si le niveau existe déjà pour cette filière
        $existing = $this->findOneBy('niveau', $data['niveau'], ['filiere_id' => $data['filiere_id']]);
        if ($existing) {
            throw new Exception('Une promotion avec ce niveau existe déjà pour cette filière.');
        }
        
        // Calculer le nombre d'étudiants si fourni
        if (isset($data['nb_etudiants_max'])) {
            $data['nb_etudiants_actuels'] = 0;
        }
        
        return parent::create($data);
    }
    
    /**
     * Obtenir toutes les promotions d'une filière
     */
    public function getByFiliere($filiereId, $activeOnly = true) {
        $sql = "SELECT * FROM promotions WHERE filiere_id = :filiere_id";
        $params = ['filiere_id' => $filiereId];
        
        if ($activeOnly) {
            $sql .= " AND est_actif = 1";
        }
        
        $sql .= " ORDER BY niveau ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir une promotion avec ses étudiants
     */
    public function getWithEtudiants($promotionId) {
        $promotion = $this->findById($promotionId);
        if (!$promotion) {
            return null;
        }
        
        // Obtenir les étudiants de la promotion
        $sql = "SELECT e.*, 
                       CASE WHEN e.statut = 'actif' THEN 'Actif' 
                            WHEN e.statut = 'suspendu' THEN 'Suspendu'
                            WHEN e.statut = 'diplome' THEN 'Diplômé'
                            ELSE e.statut END as statut_label
                FROM etudiants e 
                WHERE e.promotion_id = :promotion_id AND e.est_actif = 1
                ORDER BY e.nom, e.postnom, e.prenom";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['promotion_id' => $promotionId]);
        $promotion['etudiants'] = $stmt->fetchAll();
        $promotion['nb_etudiants'] = count($promotion['etudiants']);
        
        // Obtenir les informations de la filière
        $sql = "SELECT f.nom as filiere_nom, f.code as filiere_code, fac.nom as faculte_nom 
                FROM filieres f 
                JOIN facultes fac ON f.faculte_id = fac.id 
                WHERE f.id = :filiere_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $promotion['filiere_id']]);
        $filiere = $stmt->fetch();
        $promotion['filiere'] = $filiere;
        
        return $promotion;
    }
    
    /**
     * Vérifier si le niveau de promotion existe déjà
     */
    public function niveauExists($niveau, $filiereId, $excludeId = null) {
        $sql = "SELECT id FROM promotions WHERE niveau = :niveau AND filiere_id = :filiere_id";
        $params = ['niveau' => $niveau, 'filiere_id' => $filiereId];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Obtenir les étudiants d'une promotion
     */
    public function getEtudiants($promotionId, $activeOnly = true) {
        $sql = "SELECT e.*, 
                       CASE WHEN e.statut = 'actif' THEN 'Actif' 
                            WHEN e.statut = 'suspendu' THEN 'Suspendu'
                            WHEN e.statut = 'diplome' THEN 'Diplômé'
                            ELSE e.statut END as statut_label
                FROM etudiants e 
                WHERE e.promotion_id = :promotion_id";
        $params = ['promotion_id' => $promotionId];
        
        if ($activeOnly) {
            $sql .= " AND e.est_actif = 1";
        }
        
        $sql .= " ORDER BY e.nom, e.postnom, e.prenom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir le nombre d'étudiants actuels
     */
    public function getEtudiantsCount($promotionId) {
        $sql = "SELECT COUNT(*) as total FROM etudiants WHERE promotion_id = :promotion_id AND est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['promotion_id' => $promotionId]);
        $result = $stmt->fetch();
        return $result ? intval($result['total']) : 0;
    }
    
    /**
     * Mettre à jour le nombre d'étudiants actuels
     */
    public function updateEtudiantsCount($promotionId) {
        $count = $this->getEtudiantsCount($promotionId);
        return $this->update($promotionId, ['nb_etudiants_actuels' => $count]);
    }
    
    /**
     * Obtenir les statistiques d'une promotion
     */
    public function getStatistics($promotionId) {
        $stats = [];
        
        // Nombre d'étudiants
        $stats['etudiants'] = $this->getEtudiantsCount($promotionId);
        
        // Statuts des étudiants
        $sql = "SELECT statut, COUNT(*) as nombre 
                FROM etudiants 
                WHERE promotion_id = :promotion_id AND est_actif = 1
                GROUP BY statut";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['promotion_id' => $promotionId]);
        $statuts = $stmt->fetchAll();
        $stats['statuts'] = $statuts;
        
        // Paiements pour cette promotion
        $sql = "SELECT 
                    COUNT(*) as total_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_valide,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN 1 ELSE 0 END) as paiements_en_attente,
                    COUNT(DISTINCT p.etudiant_id) as etudiants_ayants_paye
                FROM paiements p
                JOIN etudiants e ON p.etudiant_id = e.id
                WHERE e.promotion_id = :promotion_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['promotion_id' => $promotionId]);
        $paiements = $stmt->fetch();
        $stats['paiements'] = $paiements;
        
        return $stats;
    }
    
    /**
     * Vérifier si la promotion appartient à une filière
     */
    public function belongsToFiliere($promotionId, $filiereId) {
        $sql = "SELECT id FROM promotions WHERE id = :promotion_id AND filiere_id = :filiere_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'promotion_id' => $promotionId,
            'filiere_id' => $filiereId
        ]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Obtenir la liste des niveaux possibles
     */
    public function getNiveauxList() {
        return [
            1 => '1ère année',
            2 => '2ème année', 
            3 => '3ème année',
            4 => '4ème année',
            5 => '5ème année',
            6 => 'Master 1',
            7 => 'Master 2',
            8 => 'Doctorat 1',
            9 => 'Doctorat 2',
            10 => 'Doctorat 3'
        ];
    }
    
    /**
     * Désactiver une promotion (soft delete)
     */
    public function deactivate($id) {
        return $this->update($id, ['est_actif' => 0]);
    }
    
    /**
     * Réactiver une promotion
     */
    public function activate($id) {
        return $this->update($id, ['est_actif' => 1]);
    }
    
    /**
     * Obtenir toutes les promotions avec informations de filière et faculté
     */
    public function getAllWithDetails() {
        $sql = "SELECT p.*, 
                       f.nom as filiere_nom, 
                       f.code as filiere_code,
                       fac.nom as faculte_nom,
                       fac.sigle as faculte_sigle
                FROM promotions p 
                JOIN filieres f ON p.filiere_id = f.id 
                JOIN facultes fac ON f.faculte_id = fac.id 
                WHERE p.est_actif = 1 AND f.est_actif = 1 AND fac.est_actif = 1
                ORDER BY fac.nom ASC, f.nom ASC, p.niveau ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Rechercher des promotions
     */
    public function search($query, $faculteId = null, $filiereId = null) {
        $sql = "SELECT p.*, 
                       f.nom as filiere_nom, 
                       f.code as filiere_code,
                       fac.nom as faculte_nom,
                       fac.sigle as faculte_sigle
                FROM promotions p 
                JOIN filieres f ON p.filiere_id = f.id 
                JOIN facultes fac ON f.faculte_id = fac.id 
                WHERE p.est_actif = 1 AND f.est_actif = 1 AND fac.est_actif = 1";
        $params = [];
        
        if ($faculteId) {
            $sql .= " AND fac.id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        if ($filiereId) {
            $sql .= " AND f.id = :filiere_id";
            $params['filiere_id'] = $filiereId;
        }
        
        if ($query) {
            $sql .= " AND (p.niveau LIKE :query OR f.nom LIKE :query OR f.code LIKE :query)";
            $params['query'] = '%' . $query . '%';
        }
        
        $sql .= " ORDER BY fac.nom ASC, f.nom ASC, p.niveau ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}