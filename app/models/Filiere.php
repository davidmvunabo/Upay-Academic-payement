<?php
/**
 * Modèle Filiere
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class Filiere extends Model {
    
    protected $table = 'filieres';
    
    /**
     * Créer une nouvelle filière
     */
    public function create($data) {
        // Vérifier si le code de filière existe déjà pour cette faculté
        $existing = $this->findOneBy('code', $data['code'], ['faculte_id' => $data['faculte_id']]);
        if ($existing) {
            throw new Exception('Une filière avec ce code existe déjà pour cette faculté.');
        }
        
        return parent::create($data);
    }
    
    /**
     * Obtenir toutes les filières d'une faculté
     */
    public function getByFaculte($faculteId, $activeOnly = true) {
        $sql = "SELECT * FROM filieres WHERE faculte_id = :faculte_id";
        $params = ['faculte_id' => $faculteId];
        
        if ($activeOnly) {
            $sql .= " AND est_actif = 1";
        }
        
        $sql .= " ORDER BY nom ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir une filière avec ses promotions
     */
    public function getWithPromotions($filiereId) {
        $filiere = $this->findById($filiereId);
        if (!$filiere) {
            return null;
        }
        
        $promotionModel = new Promotion();
        $filiere['promotions'] = $promotionModel->getByFiliere($filiereId);
        $filiere['nb_promotions'] = count($filiere['promotions']);
        
        // Compter les étudiants
        $sql = "SELECT COUNT(*) as total FROM etudiants e 
                JOIN promotions p ON e.promotion_id = p.id 
                WHERE p.filiere_id = :filiere_id AND e.est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        $result = $stmt->fetch();
        $filiere['nb_etudiants'] = $result ? intval($result['total']) : 0;
        
        return $filiere;
    }
    
    /**
     * Vérifier si le code de filière existe déjà
     */
    public function codeExists($code, $faculteId, $excludeId = null) {
        $sql = "SELECT id FROM filieres WHERE code = :code AND faculte_id = :faculte_id";
        $params = ['code' => $code, 'faculte_id' => $faculteId];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Obtenir le nombre d'étudiants par filière
     */
    public function getEtudiantsCount($filiereId) {
        $sql = "SELECT COUNT(*) as total FROM etudiants e 
                JOIN promotions p ON e.promotion_id = p.id 
                WHERE p.filiere_id = :filiere_id AND e.est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        $result = $stmt->fetch();
        return $result ? intval($result['total']) : 0;
    }
    
    /**
     * Obtenir les statistiques d'une filière
     */
    public function getStatistics($filiereId) {
        $stats = [];
        
        // Nombre d'étudiants
        $stats['etudiants'] = $this->getEtudiantsCount($filiereId);
        
        // Nombre de promotions
        $sql = "SELECT COUNT(*) as total FROM promotions WHERE filiere_id = :filiere_id AND est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        $result = $stmt->fetch();
        $stats['promotions'] = $result ? intval($result['total']) : 0;
        
        // Paiements pour cette filière
        $sql = "SELECT 
                    COUNT(*) as total_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_valide,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN 1 ELSE 0 END) as paiements_en_attente
                FROM paiements p
                JOIN etudiants e ON p.etudiant_id = e.id
                JOIN promotions pr ON e.promotion_id = pr.id
                WHERE pr.filiere_id = :filiere_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        $paiements = $stmt->fetch();
        $stats['paiements'] = $paiements;
        
        return $stats;
    }
    
    /**
     * Vérifier si la filière appartient à une faculté
     */
    public function belongsToFaculte($filiereId, $faculteId) {
        $sql = "SELECT id FROM filieres WHERE id = :filiere_id AND faculte_id = :faculte_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'filiere_id' => $filiereId,
            'faculte_id' => $faculteId
        ]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Désactiver une filière (soft delete)
     */
    public function deactivate($id) {
        return $this->update($id, ['est_actif' => 0]);
    }
    
    /**
     * Réactiver une filière
     */
    public function activate($id) {
        return $this->update($id, ['est_actif' => 1]);
    }
    
    /**
     * Obtenir toutes les filières avec informations de la faculté
     */
    public function getAllWithFaculte() {
        $sql = "SELECT f.*, fac.nom as faculte_nom, fac.sigle as faculte_sigle 
                FROM filieres f 
                JOIN facultes fac ON f.faculte_id = fac.id 
                WHERE f.est_actif = 1 AND fac.est_actif = 1
                ORDER BY fac.nom ASC, f.nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}