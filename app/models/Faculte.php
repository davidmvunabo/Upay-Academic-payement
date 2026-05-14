<?php
/**
 * Modèle Faculté
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class Faculte extends Model {
    
    protected $table = 'facultes';
    
    /**
     * Créer une nouvelle faculté (demande de compte)
     */
    public function register($data) {
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        $data['est_valide'] = 0; // En attente de validation par l'admin
        
        return $this->create($data);
    }
    
    /**
     * Authentifier une faculté
     */
    public function authenticate($email, $password) {
        $faculte = $this->findOneBy('email', $email);
        
        if ($faculte && password_verify($password, $faculte['mot_de_passe'])) {
            if (!$faculte['est_valide']) {
                return ['error' => 'Votre compte n\'a pas encore été validé par l\'administrateur.'];
            }
            if (!$faculte['est_actif']) {
                return ['error' => 'Votre compte est désactivé.'];
            }
            
            return $faculte;
        }
        
        return null;
    }
    
    /**
     * Obtenir toutes les facultés actives et validées
     */
    public function getActive() {
        $sql = "SELECT * FROM facultes WHERE est_actif = 1 AND est_valide = 1 ORDER BY nom ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les facultés en attente de validation
     */
    public function getPending() {
        $sql = "SELECT * FROM facultes WHERE est_valide = 0 ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Valider une faculté
     */
    public function validate($id) {
        return $this->update($id, ['est_valide' => 1]);
    }
    
    /**
     * Rejeter une faculté
     */
    public function reject($id) {
        return $this->delete($id);
    }
    
    /**
     * Obtenir les filières d'une faculté
     */
    public function getFilieres($faculteId) {
        $sql = "SELECT * FROM filieres WHERE faculte_id = :faculte_id AND est_actif = 1 ORDER BY nom ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Créer une filière
     */
    public function createFiliere($data) {
        $sql = "INSERT INTO filieres (faculte_id, nom, code, description) VALUES (:faculte_id, :nom, :code, :description)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Mettre à jour une filière
     */
    public function updateFiliere($id, $data) {
        $sql = "UPDATE filieres SET nom = :nom, code = :code, description = :description WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Supprimer une filière
     */
    public function deleteFiliere($id) {
        $sql = "DELETE FROM filieres WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Obtenir les promotions d'une filière
     */
    public function getPromotions($filiereId) {
        $sql = "SELECT * FROM promotions WHERE filiere_id = :filiere_id AND est_actif = 1 ORDER BY niveau ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Créer une promotion
     */
    public function createPromotion($data) {
        $sql = "INSERT INTO promotions (filiere_id, nom, niveau, description) VALUES (:filiere_id, :nom, :niveau, :description)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Mettre à jour une promotion
     */
    public function updatePromotion($id, $data) {
        $sql = "UPDATE promotions SET nom = :nom, niveau = :niveau, description = :description WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Supprimer une promotion
     */
    public function deletePromotion($id) {
        $sql = "DELETE FROM promotions WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * Obtenir les statistiques d'une faculté
     */
    public function getStatistics($faculteId) {
        $stats = [];
        
        // Nombre d'étudiants
        $sql = "SELECT COUNT(*) as total FROM etudiants WHERE faculte_id = :faculte_id AND est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        $stats['etudiants'] = $stmt->fetch()['total'];
        
        // Nombre de filières
        $sql = "SELECT COUNT(*) as total FROM filieres WHERE faculte_id = :faculte_id AND est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        $stats['filieres'] = $stmt->fetch()['total'];
        
        // Paiements
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN p.statut = 'valide' THEN 1 ELSE 0 END) as valides,
                    SUM(CASE WHEN p.statut = 'rejete' THEN 1 ELSE 0 END) as rejetes,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_total
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                WHERE e.faculte_id = :faculte_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        $paiements = $stmt->fetch();
        $stats['paiements'] = $paiements;
        
        return $stats;
    }
    
    /**
     * Vérifier si l'email existe
     */
    public function emailExists($email, $excludeId = null) {
        return $this->exists('email', $email, $excludeId);
    }
    
    /**
     * Vérifier si le sigle existe
     */
    public function sigleExists($sigle, $excludeId = null) {
        return $this->exists('sigle', $sigle, $excludeId);
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfile($id, $data) {
        if (!empty($data['mot_de_passe'])) {
            $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        } else {
            unset($data['mot_de_passe']);
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Vérifier si le nom d'une filière existe déjà
     */
    public function filiereNameExists($nom, $faculteId, $excludeId = null) {
        $sql = "SELECT id FROM filieres WHERE nom = :nom AND faculte_id = :faculte_id";
        $params = ['nom' => $nom, 'faculte_id' => $faculteId];
        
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
    public function getEtudiantsCountByFiliere($filiereId) {
        $sql = "SELECT COUNT(*) as count FROM etudiants e 
                JOIN promotions p ON e.promotion_id = p.id 
                WHERE p.filiere_id = :filiere_id AND e.est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        $result = $stmt->fetch();
        return $result ? intval($result['count']) : 0;
    }
    
    /**
     * Obtenir les détails d'une filière avec ses promotions
     */
    public function getFiliereWithPromotions($filiereId) {
        $filiere = $this->findById($filiereId);
        if (!$filiere) {
            return null;
        }
        
        $filiere['promotions'] = $this->getPromotions($filiereId);
        $filiere['nb_promotions'] = count($filiere['promotions']);
        $filiere['nb_etudiants'] = $this->getEtudiantsCountByFiliere($filiereId);
        
        return $filiere;
    }
    
    /**
     * Obtenir le nombre de promotions par filière
     */
    public function getPromotionsCountByFiliere($filiereId) {
        $sql = "SELECT COUNT(*) as count FROM promotions WHERE filiere_id = :filiere_id AND est_actif = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['filiere_id' => $filiereId]);
        $result = $stmt->fetch();
        return $result ? intval($result['count']) : 0;
    }
    
    /**
     * Vérifier si une promotion appartient à une faculté
     */
    public function promotionBelongsToFaculte($promotionId, $faculteId) {
        $sql = "SELECT p.id FROM promotions p 
                JOIN filieres f ON p.filiere_id = f.id 
                WHERE p.id = :promotion_id AND f.faculte_id = :faculte_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'promotion_id' => $promotionId,
            'faculte_id' => $faculteId
        ]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Obtenir une promotion par ID
     */
    public function getPromotionById($promotionId) {
        $sql = "SELECT p.*, f.nom as filiere_nom, f.faculte_id 
                FROM promotions p 
                JOIN filieres f ON p.filiere_id = f.id 
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $promotionId]);
        return $stmt->fetch();
    }
}
