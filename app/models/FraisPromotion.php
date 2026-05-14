<?php
/**
 * Modèle FraisPromotion
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class FraisPromotion extends Model {
    
    protected $table = 'frais_promotion';
    
    /**
     * Obtenir les frais d'une promotion
     */
    public function getByPromotion($promotionId, $anneeAcademiqueId = null) {
        $sql = "SELECT fp.*, 
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       a.annee as annee_academique
                FROM frais_promotion fp
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE fp.promotion_id = :promotion_id AND fp.est_actif = 1";
        
        $params = ['promotion_id' => $promotionId];
        
        if ($anneeAcademiqueId) {
            $sql .= " AND fp.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $anneeAcademiqueId;
        }
        
        $sql .= " ORDER BY tf.nom ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les frais avec le statut de paiement pour un étudiant
     */
    public function getWithPaymentStatus($etudiantId, $promotionId, $anneeAcademiqueId) {
        $sql = "SELECT fp.*, 
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       a.annee as annee_academique,
                       COALESCE(SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END), 0) as montant_paye,
                       (fp.montant - COALESCE(SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END), 0)) as reste_a_payer
                FROM frais_promotion fp
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                LEFT JOIN paiements p ON fp.id = p.frais_promotion_id AND p.etudiant_id = :etudiant_id
                WHERE fp.promotion_id = :promotion_id 
                AND fp.annee_academique_id = :annee_academique_id
                AND fp.est_actif = 1
                GROUP BY fp.id
                ORDER BY tf.nom ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'etudiant_id' => $etudiantId,
            'promotion_id' => $promotionId,
            'annee_academique_id' => $anneeAcademiqueId
        ]);
        return $stmt->fetchAll();
    }
    
    /**
     * Calculer le total des frais pour une promotion
     */
    public function getTotalByPromotion($promotionId, $anneeAcademiqueId) {
        $sql = "SELECT COALESCE(SUM(montant), 0) as total
                FROM frais_promotion
                WHERE promotion_id = :promotion_id 
                AND annee_academique_id = :annee_academique_id
                AND est_actif = 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'promotion_id' => $promotionId,
            'annee_academique_id' => $anneeAcademiqueId
        ]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Obtenir les frais par faculté
     */
    public function getByFaculte($faculteId, $anneeAcademiqueId = null) {
        $sql = "SELECT fp.*, 
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       p.nom as promotion_nom,
                       fi.nom as filiere_nom,
                       a.annee as annee_academique
                FROM frais_promotion fp
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN promotions p ON fp.promotion_id = p.id
                LEFT JOIN filieres fi ON p.filiere_id = fi.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE fi.faculte_id = :faculte_id AND fp.est_actif = 1";
        
        $params = ['faculte_id' => $faculteId];
        
        if ($anneeAcademiqueId) {
            $sql .= " AND fp.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $anneeAcademiqueId;
        }
        
        $sql .= " ORDER BY fi.nom, p.niveau, tf.nom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Créer ou mettre à jour un frais
     */
    public function createOrUpdate($data) {
        // Vérifier si le frais existe déjà
        $sql = "SELECT id FROM frais_promotion 
                WHERE promotion_id = :promotion_id 
                AND type_frais_id = :type_frais_id 
                AND annee_academique_id = :annee_academique_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'promotion_id' => $data['promotion_id'],
            'type_frais_id' => $data['type_frais_id'],
            'annee_academique_id' => $data['annee_academique_id']
        ]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            return $this->update($existing['id'], $data);
        } else {
            return $this->create($data);
        }
    }
    
    /**
     * Obtenir un frais avec ses détails
     */
    public function getWithDetails($id) {
        $sql = "SELECT fp.*, 
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       p.nom as promotion_nom,
                       fi.nom as filiere_nom,
                       f.nom as faculte_nom,
                       a.annee as annee_academique
                FROM frais_promotion fp
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN promotions p ON fp.promotion_id = p.id
                LEFT JOIN filieres fi ON p.filiere_id = fi.id
                LEFT JOIN facultes f ON fi.faculte_id = f.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE fp.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Obtenir tous les frais de toutes les facultés
     */
    public function getAllFacultesFrais($anneeAcademiqueId = null, $faculteId = null, $filiereId = null) {
        $sql = "SELECT fp.*, 
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       p.nom as promotion_nom, p.niveau,
                       fi.nom as filiere_nom,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       a.annee as annee_academique
                FROM frais_promotion fp
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN promotions p ON fp.promotion_id = p.id
                LEFT JOIN filieres fi ON p.filiere_id = fi.id
                LEFT JOIN facultes f ON fi.faculte_id = f.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE fp.est_actif = 1";
        
        $params = [];
        
        if ($anneeAcademiqueId) {
            $sql .= " AND fp.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $anneeAcademiqueId;
        }
        
        if ($faculteId) {
            $sql .= " AND f.id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        if ($filiereId) {
            $sql .= " AND fi.id = :filiere_id";
            $params['filiere_id'] = $filiereId;
        }
        
        $sql .= " ORDER BY f.nom, fi.nom, p.niveau, tf.nom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les statistiques des frais par faculté
     */
    public function getStatsByFaculte($anneeAcademiqueId = null) {
        $sql = "SELECT f.id, f.nom as faculte_nom, f.sigle as faculte_sigle,
                       COUNT(DISTINCT fi.id) as nb_filieres,
                       COUNT(DISTINCT p.id) as nb_promotions,
                       COUNT(fp.id) as nb_types_frais,
                       COALESCE(SUM(fp.montant), 0) as total_frais
                FROM facultes f
                LEFT JOIN filieres fi ON f.id = fi.faculte_id
                LEFT JOIN promotions p ON fi.id = p.filiere_id
                LEFT JOIN frais_promotion fp ON p.id = fp.promotion_id";
        
        $params = [];
        
        if ($anneeAcademiqueId) {
            $sql .= " AND fp.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $anneeAcademiqueId;
        } else {
            $sql .= " WHERE fp.id IS NOT NULL";
        }
        
        $sql .= " AND fp.est_actif = 1
                GROUP BY f.id, f.nom, f.sigle
                ORDER BY f.nom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les filières d'une faculté avec leurs frais
     */
    public function getFilieresWithFrais($faculteId, $anneeAcademiqueId = null) {
        $sql = "SELECT DISTINCT fi.*,
                       COUNT(DISTINCT fp.id) as nb_types_frais,
                       COALESCE(SUM(fp.montant), 0) as total_frais
                FROM filieres fi
                LEFT JOIN promotions p ON fi.id = p.filiere_id
                LEFT JOIN frais_promotion fp ON p.id = fp.promotion_id";
        
        $params = [];
        
        $sql .= " WHERE fi.faculte_id = :faculte_id";
        $params['faculte_id'] = $faculteId;
        
        if ($anneeAcademiqueId) {
            $sql .= " AND fp.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $anneeAcademiqueId;
        }
        
        $sql .= " AND fi.est_actif = 1
                GROUP BY fi.id
                ORDER BY fi.nom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les promotions d'une filière avec les frais
     */
    public function getPromotionsWithFrais($filiereId, $anneeAcademiqueId = null) {
        $sql = "SELECT DISTINCT p.*,
                       COUNT(fp.id) as nb_types_frais,
                       COALESCE(SUM(fp.montant), 0) as total_frais
                FROM promotions p
                LEFT JOIN frais_promotion fp ON p.id = fp.promotion_id";
        
        $params = [];
        
        $sql .= " WHERE p.filiere_id = :filiere_id";
        $params['filiere_id'] = $filiereId;
        
        if ($anneeAcademiqueId) {
            $sql .= " AND fp.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $anneeAcademiqueId;
        }
        
        $sql .= " AND p.est_actif = 1
                GROUP BY p.id
                ORDER BY p.niveau";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir toutes les filières actives
     */
    public function getAllFilieres() {
        $sql = "SELECT fi.*, f.nom as faculte_nom, f.sigle as faculte_sigle
                FROM filieres fi
                LEFT JOIN facultes f ON fi.faculte_id = f.id
                WHERE fi.est_actif = 1 AND f.est_valide = 1
                ORDER BY f.nom, fi.nom";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir toutes les promotions actives
     */
    public function getAllPromotions($filiereId = null) {
        $sql = "SELECT p.*, fi.nom as filiere_nom, f.nom as faculte_nom
                FROM promotions p
                LEFT JOIN filieres fi ON p.filiere_id = fi.id
                LEFT JOIN facultes f ON fi.faculte_id = f.id
                WHERE p.est_actif = 1 AND fi.est_actif = 1";
        
        $params = [];
        
        if ($filiereId) {
            $sql .= " AND p.filiere_id = :filiere_id";
            $params['filiere_id'] = $filiereId;
        }
        
        $sql .= " ORDER BY f.nom, fi.nom, p.niveau";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir tous les types de frais
     */
    public function getAllTypesFrais() {
        $sql = "SELECT * FROM types_frais WHERE est_actif = 1 ORDER BY nom";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Créer un nouveau frais (méthode publique)
     */
    public function createFrais($data) {
        return $this->create($data);
    }
    
    /**
     * Mettre à jour un frais (méthode publique)
     */
    public function updateFrais($id, $data) {
        return $this->update($id, $data);
    }
}
