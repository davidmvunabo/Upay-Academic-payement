<?php
/**
 * Modèle Comptabilité
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class Comptabilite extends Model {
    
    protected $table = 'comptabilite';
    
    /**
     * Créer un nouveau compte comptabilité (demande)
     */
    public function register($data) {
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        $data['est_valide'] = 0; // En attente de validation par l'admin
        
        return $this->create($data);
    }
    
    /**
     * Authentifier un comptable
     */
    public function authenticate($email, $password) {
        $comptable = $this->findOneBy('email', $email);
        
        if ($comptable && password_verify($password, $comptable['mot_de_passe'])) {
            if (!$comptable['est_valide']) {
                return ['error' => 'Votre compte n\'a pas encore été validé par l\'administrateur.'];
            }
            if (!$comptable['est_actif']) {
                return ['error' => 'Votre compte est désactivé.'];
            }
            
            return $comptable;
        }
        
        return null;
    }
    
    /**
     * Obtenir les comptes en attente de validation
     */
    public function getPending() {
        $sql = "SELECT * FROM comptabilite WHERE est_valide = 0 ORDER BY created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Valider un compte
     */
    public function validate($id) {
        return $this->update($id, ['est_valide' => 1]);
    }
    
    /**
     * Rejeter un compte
     */
    public function reject($id) {
        return $this->delete($id);
    }
    
    /**
     * Vérifier si l'email existe
     */
    public function emailExists($email, $excludeId = null) {
        return $this->exists('email', $email, $excludeId);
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
     * Obtenir les statistiques globales
     */
    public function getGlobalStatistics() {
        $stats = [];
        
        // Total des paiements
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as valide,
                    SUM(CASE WHEN statut = 'rejete' THEN 1 ELSE 0 END) as rejete,
                    SUM(CASE WHEN statut = 'valide' THEN montant ELSE 0 END) as montant_total
                FROM paiements";
        $stmt = $this->db->query($sql);
        $stats['paiements'] = $stmt->fetch();
        
        // Par faculté
        $sql = "SELECT f.nom, f.sigle,
                    COUNT(p.id) as total_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_total
                FROM facultes f
                LEFT JOIN etudiants e ON f.id = e.faculte_id
                LEFT JOIN paiements p ON e.id = p.etudiant_id
                WHERE f.est_valide = 1
                GROUP BY f.id
                ORDER BY montant_total DESC";
        $stmt = $this->db->query($sql);
        $stats['par_faculte'] = $stmt->fetchAll();
        
        // Par type de frais
        $sql = "SELECT tf.nom, tf.code,
                    COUNT(p.id) as total_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_total
                FROM types_frais tf
                LEFT JOIN frais_promotion fp ON tf.id = fp.type_frais_id
                LEFT JOIN paiements p ON fp.id = p.frais_promotion_id
                GROUP BY tf.id
                ORDER BY montant_total DESC";
        $stmt = $this->db->query($sql);
        $stats['par_type_frais'] = $stmt->fetchAll();
        
        return $stats;
    }
    
    /**
     * Rechercher les paiements d'un étudiant
     */
    public function searchEtudiantPaiements($matricule) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       tf.nom as type_frais_nom,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE e.matricule = :matricule
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['matricule' => $matricule]);
        return $stmt->fetchAll();
    }
    
    /**
     * Générer un rapport par période
     */
    public function generateReport($dateDebut, $dateFin, $faculteId = null, $typeFraisId = null) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       tf.nom as type_frais_nom,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE p.statut = 'valide'
                AND DATE(p.created_at) BETWEEN :date_debut AND :date_fin";
        
        $params = [
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin
        ];
        
        if ($faculteId) {
            $sql .= " AND e.faculte_id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        if ($typeFraisId) {
            $sql .= " AND fp.type_frais_id = :type_frais_id";
            $params['type_frais_id'] = $typeFraisId;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Générer un rapport mensuel
     */
    public function generateRapportMensuel($mois, $faculteId = null) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       tf.nom as type_frais_nom,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE p.statut = 'valide'
                AND DATE_FORMAT(p.created_at, '%Y-%m') = :mois";
        
        $params = ['mois' => $mois];
        
        if ($faculteId) {
            $sql .= " AND e.faculte_id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Générer un rapport annuel
     */
    public function generateRapportAnnuel($annee, $faculteId = null) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       tf.nom as type_frais_nom,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE p.statut = 'valide'
                AND YEAR(p.created_at) = :annee";
        
        $params = ['annee' => $annee];
        
        if ($faculteId) {
            $sql .= " AND e.faculte_id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les statistiques par mois
     */
    public function getStatsParMois($annee = null) {
        if (!$annee) {
            $annee = date('Y');
        }
        
        $sql = "SELECT 
                    MONTH(created_at) as mois,
                    MONTHNAME(created_at) as mois_nom,
                    COUNT(*) as total_paiements,
                    SUM(CASE WHEN statut = 'valide' THEN montant ELSE 0 END) as montant_valide,
                    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as nb_valides
                FROM paiements
                WHERE YEAR(created_at) = :annee
                GROUP BY MONTH(created_at)
                ORDER BY mois";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['annee' => $annee]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les paiements validés d'un étudiant par année académique
     */
    public function getPaiementsEtudiantParAnnee($etudiantId) {
        $sql = "SELECT 
                    a.annee as annee_academique,
                    f.nom as faculte_nom, f.sigle as faculte_sigle,
                    fi.nom as filiere_nom,
                    pr.nom as promotion_nom,
                    COUNT(p.id) as nb_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_total,
                    SUM(CASE WHEN p.statut = 'valide' THEN 1 ELSE 0 END) as nb_valides
                FROM paiements p
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                WHERE p.etudiant_id = :etudiant_id
                GROUP BY a.id, f.id, fi.id, pr.id
                ORDER BY a.annee DESC, f.nom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['etudiant_id' => $etudiantId]);
        return $stmt->fetchAll();
    }
}
