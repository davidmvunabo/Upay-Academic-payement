<?php
/**
 * Modèle HistoriqueEtudiant
 * UPay - ULPGL Goma
 * Gère l'historique et la traçabilité des inscriptions et paiements étudiant
 */

require_once 'app/core/Model.php';

class HistoriqueEtudiant extends Model {
    
    protected $table = 'historique_inscriptions';
    
    /**
     * Créer un historique d'inscription
     */
    public function creerHistoriqueInscription($data) {
        return $this->create($data);
    }
    
    /**
     * Obtenir l'historique complet d'un étudiant
     */
    public function getHistoriqueComplet($etudiantId) {
        $sql = "SELECT hi.*,
                       sp.total_frais, sp.total_paye, sp.reste_a_payer,
                       sp.nombre_paiements, sp.nombre_paiements_valides,
                       sp.nombre_paiements_rejetes, sp.nombre_paiements_en_attente,
                       sp.tous_frais_payes
                FROM historique_inscriptions hi
                LEFT JOIN synthese_paiements_historique sp ON hi.id = sp.historique_inscription_id
                WHERE hi.etudiant_id = :etudiant_id
                ORDER BY hi.date_debut_inscription DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['etudiant_id' => $etudiantId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir l'historique actif d'un étudiant
     */
    public function getHistoriqueActif($etudiantId) {
        $sql = "SELECT hi.*,
                       sp.total_frais, sp.total_paye, sp.reste_a_payer,
                       sp.nombre_paiements, sp.nombre_paiements_valides,
                       sp.nombre_paiements_rejetes, sp.nombre_paiements_en_attente,
                       sp.tous_frais_payes
                FROM historique_inscriptions hi
                LEFT JOIN synthese_paiements_historique sp ON hi.id = sp.historique_inscription_id
                WHERE hi.etudiant_id = :etudiant_id AND hi.statut = 'active'
                ORDER BY hi.date_debut_inscription DESC
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['etudiant_id' => $etudiantId]);
        return $stmt->fetch();
    }
    
    /**
     * Obtenir les paiements d'un étudiant par historique d'inscription
     */
    public function getPaiementsParHistorique($historiqueInscriptionId) {
        $sql = "SELECT p.*, 
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       fp.montant as montant_frais
                FROM paiements p
                JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                JOIN types_frais tf ON fp.type_frais_id = tf.id
                WHERE p.historique_inscription_id = :historique_id
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['historique_id' => $historiqueInscriptionId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Fermer une inscription historique
     */
    public function fermerInscription($historiqueId, $motif = null) {
        $data = [
            'date_fin_inscription' => date('Y-m-d H:i:s'),
            'statut' => 'terminee',
            'motif_changement' => $motif
        ];
        
        return $this->update($historiqueId, $data);
    }
    
    /**
     * Créer un changement d'inscription
     */
    public function creerChangement($data) {
        $sql = "INSERT INTO historique_changements 
                (etudiant_id, matricule, type_changement, 
                 ancienne_faculte_id, ancienne_faculte_nom,
                 ancienne_filiere_id, ancienne_filiere_nom,
                 ancienne_promotion_id, ancienne_promotion_nom,
                 ancienne_annee_academique_id, ancienne_annee_academique,
                 nouvelle_faculte_id, nouvelle_faculte_nom,
                 nouvelle_filiere_id, nouvelle_filiere_nom,
                 nouvelle_promotion_id, nouvelle_promotion_nom,
                 nouvelle_annee_academique_id, nouvelle_annee_academique,
                 motive_changement, est_paye_tous_frais, effectue_par, commentaire)
                VALUES 
                (:etudiant_id, :matricule, :type_changement,
                 :ancienne_faculte_id, :ancienne_faculte_nom,
                 :ancienne_filiere_id, :ancienne_filiere_nom,
                 :ancienne_promotion_id, :ancienne_promotion_nom,
                 :ancienne_annee_academique_id, :ancienne_annee_academique,
                 :nouvelle_faculte_id, :nouvelle_faculte_nom,
                 :nouvelle_filiere_id, :nouvelle_filiere_nom,
                 :nouvelle_promotion_id, :nouvelle_promotion_nom,
                 :nouvelle_annee_academique_id, :nouvelle_annee_academique,
                 :motive_changement, :est_paye_tous_frais, :effectue_par, :commentaire)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
    
    /**
     * Obtenir l'historique des changements d'un étudiant
     */
    public function getHistoriqueChangements($etudiantId) {
        $sql = "SELECT * FROM historique_changements 
                WHERE etudiant_id = :etudiant_id 
                ORDER BY date_changement DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['etudiant_id' => $etudiantId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les statistiques de paiements par année académique
     */
    public function getStatistiquesParAnneeAcademique($anneeAcademiqueId = null) {
        $sql = "SELECT 
                    hi.annee_academique,
                    hi.faculte_nom,
                    hi.filiere_nom,
                    hi.promotion_nom,
                    COUNT(DISTINCT hi.etudiant_id) as nombre_etudiants,
                    COALESCE(SUM(sp.total_frais), 0) as total_frais,
                    COALESCE(SUM(sp.total_paye), 0) as total_paye,
                    COALESCE(SUM(sp.reste_a_payer), 0) as reste_a_payer,
                    COALESCE(SUM(sp.nombre_paiements_valides), 0) as nombre_paiements_valides,
                    COALESCE(COUNT(CASE WHEN sp.tous_frais_payes = 1 THEN 1 END), 0) as etudiants_tous_frais_payes
                FROM historique_inscriptions hi
                LEFT JOIN synthese_paiements_historique sp ON hi.id = sp.historique_inscription_id";
        
        $params = [];
        if ($anneeAcademiqueId) {
            $sql .= " WHERE hi.annee_academique_id = :annee_id";
            $params['annee_id'] = $anneeAcademiqueId;
        }
        
        $sql .= " GROUP BY hi.annee_academique, hi.faculte_nom, hi.filiere_nom, hi.promotion_nom
                  ORDER BY hi.annee_academique DESC, hi.faculte_nom, hi.filiere_nom, hi.promotion_nom";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les étudiants qui ont changé de filière/promotion
     */
    public function getEtudiantsAyantChange($filtre = []) {
        $sql = "SELECT DISTINCT 
                    e.etudiant_id,
                    e.matricule,
                    e.nom_complet,
                    hc.type_changement,
                    hc.date_changement,
                    hc.ancienne_filiere_nom,
                    hc.nouvelle_filiere_nom,
                    hc.ancienne_promotion_nom,
                    hc.nouvelle_promotion_nom,
                    hc.ancienne_annee_academique,
                    hc.nouvelle_annee_academique
                FROM historique_changements hc
                JOIN (
                    SELECT etudiant_id, MAX(date_changement) as derniere_date
                    FROM historique_changements
                    GROUP BY etudiant_id
                ) e ON hc.etudiant_id = e.etudiant_id AND hc.date_changement = e.derniere_date";
        
        $params = [];
        
        if (!empty($filtre['type_changement'])) {
            $sql .= " WHERE hc.type_changement = :type_changement";
            $params['type_changement'] = $filtre['type_changement'];
        }
        
        if (!empty($filtre['annee_academique'])) {
            $sql .= empty($params) ? " WHERE " : " AND ";
            $sql .= "hc.nouvelle_annee_academique = :annee_academique";
            $params['annee_academique'] = $filtre['annee_academique'];
        }
        
        $sql .= " ORDER BY hc.date_changement DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifier si un étudiant a payé tous ses frais dans une inscription précédente
     */
    public function aPayeTousFraisDansInscription($etudiantId, $historiqueId) {
        $sql = "SELECT tous_frais_payes 
                FROM synthese_paiements_historique 
                WHERE historique_inscription_id = :historique_id AND etudiant_id = :etudiant_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'historique_id' => $historiqueId,
            'etudiant_id' => $etudiantId
        ]);
        
        $result = $stmt->fetch();
        return $result ? (bool)$result['tous_frais_payes'] : false;
    }
    
    /**
     * Obtenir le rapport complet de traçabilité d'un étudiant
     */
    public function getRapportTracabilite($etudiantId) {
        // Historique des inscriptions
        $historique = $this->getHistoriqueComplet($etudiantId);
        
        // Historique des changements
        $changements = $this->getHistoriqueChangements($etudiantId);
        
        // Statistiques globales
        $statistiques = [
            'nombre_inscriptions' => count($historique),
            'nombre_changements' => count($changements),
            'inscriptions_completes' => 0,
            'total_paye_toutes_inscriptions' => 0,
            'etat_actuel' => null
        ];
        
        foreach ($historique as $inscription) {
            if ($inscription['statut'] === 'terminee' && $inscription['tous_frais_payes']) {
                $statistiques['inscriptions_completes']++;
            }
            if ($inscription['total_paye']) {
                $statistiques['total_paye_toutes_inscriptions'] += $inscription['total_paye'];
            }
            if ($inscription['statut'] === 'active') {
                $statistiques['etat_actuel'] = $inscription;
            }
        }
        
        return [
            'etudiant_id' => $etudiantId,
            'historique_inscriptions' => $historique,
            'historique_changements' => $changements,
            'statistiques' => $statistiques
        ];
    }
    
    /**
     * Mettre à jour la synthèse des paiements pour un historique d'inscription
     */
    public function mettreAJourSynthesePaiement($historiqueId) {
        // Calculer les statistiques des paiements
        $sql = "SELECT 
                    COUNT(*) as nombre_paiements,
                    SUM(CASE WHEN statut = 'valide' THEN montant ELSE 0 END) as total_paye,
                    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as nombre_paiements_valides,
                    SUM(CASE WHEN statut = 'rejete' THEN 1 ELSE 0 END) as nombre_paiements_rejetes,
                    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as nombre_paiements_en_attente
                FROM paiements 
                WHERE historique_inscription_id = :historique_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['historique_id' => $historiqueId]);
        $stats = $stmt->fetch();
        
        // Obtenir le total des frais
        $sql2 = "SELECT COALESCE(SUM(fp.montant), 0) as total_frais
                 FROM paiements p
                 JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                 WHERE p.historique_inscription_id = :historique_id";
        
        $stmt2 = $this->db->prepare($sql2);
        $stmt2->execute(['historique_id' => $historiqueId]);
        $frais = $stmt2->fetch();
        
        $totalFrais = $frais['total_frais'];
        $totalPaye = $stats['total_paye'];
        $resteAPayer = $totalFrais - $totalPaye;
        $tousFraisPayes = $resteAPayer <= 0;
        
        // Mettre à jour ou insérer dans la synthèse
        $sql3 = "INSERT INTO synthese_paiements_historique 
                 (historique_inscription_id, etudiant_id, matricule, faculte_nom, 
                  filiere_nom, promotion_nom, annee_academique, total_frais, 
                  total_paye, reste_a_payer, nombre_paiements, nombre_paiements_valides,
                  nombre_paiements_rejetes, nombre_paiements_en_attente, tous_frais_payes)
                 VALUES (:historique_id, :etudiant_id, :matricule, :faculte_nom,
                         :filiere_nom, :promotion_nom, :annee_academique, :total_frais,
                         :total_paye, :reste_a_payer, :nombre_paiements, :nombre_paiements_valides,
                         :nombre_paiements_rejetes, :nombre_paiements_en_attente, :tous_frais_payes)
                 ON DUPLICATE KEY UPDATE
                    total_frais = VALUES(total_frais),
                    total_paye = VALUES(total_paye),
                    reste_a_payer = VALUES(reste_a_payer),
                    nombre_paiements = VALUES(nombre_paiements),
                    nombre_paiements_valides = VALUES(nombre_paiements_valides),
                    nombre_paiements_rejetes = VALUES(nombre_paiements_rejetes),
                    nombre_paiements_en_attente = VALUES(nombre_paiements_en_attente),
                    tous_frais_payes = VALUES(tous_frais_payes),
                    date_derniere_maj = CURRENT_TIMESTAMP";
        
        // Obtenir les informations de l'historique
        $sqlInfo = "SELECT hi.*, e.id as etudiant_id, e.matricule
                    FROM historique_inscriptions hi
                    JOIN etudiants e ON hi.etudiant_id = e.id
                    WHERE hi.id = :historique_id";
        
        $stmtInfo = $this->db->prepare($sqlInfo);
        $stmtInfo->execute(['historique_id' => $historiqueId]);
        $info = $stmtInfo->fetch();
        
        if ($info) {
            $stmt3 = $this->db->prepare($sql3);
            return $stmt3->execute([
                'historique_id' => $historiqueId,
                'etudiant_id' => $info['etudiant_id'],
                'matricule' => $info['matricule'],
                'faculte_nom' => $info['faculte_nom'],
                'filiere_nom' => $info['filiere_nom'],
                'promotion_nom' => $info['promotion_nom'],
                'annee_academique' => $info['annee_academique'],
                'total_frais' => $totalFrais,
                'total_paye' => $totalPaye,
                'reste_a_payer' => $resteAPayer,
                'nombre_paiements' => $stats['nombre_paiements'],
                'nombre_paiements_valides' => $stats['nombre_paiements_valides'],
                'nombre_paiements_rejetes' => $stats['nombre_paiements_rejetes'],
                'nombre_paiements_en_attente' => $stats['nombre_paiements_en_attente'],
                'tous_frais_payes' => $tousFraisPayes ? 1 : 0
            ]);
        }
        
        return false;
    }
}