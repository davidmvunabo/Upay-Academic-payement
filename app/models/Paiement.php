<?php
/**
 * Modèle Paiement
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class Paiement extends Model {
    
    protected $table = 'paiements';
    
    /**
     * Vérifier si un numéro de transaction est déjà utilisé pour un paiement non-rejeté
     * Retourne true si le numéro existe et que le paiement est en attente ou validé
     * Retourne false si le numéro n'existe pas ou s'il existe seulement pour un paiement rejeté
     */
    public function numeroTransactionExists($numeroTransaction) {
        $sql = "SELECT COUNT(*) as count FROM paiements 
                WHERE numero_transaction = :numero_transaction 
                AND statut IN ('en_attente', 'valide')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['numero_transaction' => $numeroTransaction]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    /**
     * Obtenir le statut d'un numéro de transaction
     * Retourne le statut si trouvé, null sinon
     */
    public function getStatutByNumeroTransaction($numeroTransaction) {
        $sql = "SELECT statut FROM paiements WHERE numero_transaction = :numero_transaction";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['numero_transaction' => $numeroTransaction]);
        $result = $stmt->fetch();
        return $result ? $result['statut'] : null;
    }

    /**
     * Créer un nouveau paiement
     */
    public function createPaiement($data) {
        try {
            // Vérifier l'unicité du numéro de transaction (uniquement pour statuts non-rejetés)
            if ($this->numeroTransactionExists($data['numero_transaction'])) {
                throw new Exception("Ce numéro de transaction est déjà utilisé pour un paiement en attente ou validé. Vous ne pouvez pas soumettre un nouveau paiement avec ce numéro.");
            }
            
            // Générer un numéro de reçu unique
            $data['numero_recu'] = $this->generateNumeroRecu();
            
            // Obtenir l'historique d'inscription actif de l'étudiant
            require_once 'app/models/HistoriqueEtudiant.php';
            $historiqueModel = new HistoriqueEtudiant();
            $historiqueActif = $historiqueModel->getHistoriqueActif($data['etudiant_id']);
            
            if ($historiqueActif) {
                // Ajouter les informations d'historique au paiement
                $data['historique_inscription_id'] = $historiqueActif['id'];
                $data['faculte_nom'] = $historiqueActif['faculte_nom'];
                $data['filiere_nom'] = $historiqueActif['filiere_nom'];
                $data['filiere_code'] = $historiqueActif['filiere_code'];
                $data['promotion_nom'] = $historiqueActif['promotion_nom'];
                $data['promotion_niveau'] = $historiqueActif['promotion_niveau'];
                $data['annee_academique'] = $historiqueActif['annee_academique'];
            }
            
            $paiementId = $this->create($data);
            
            // Mettre à jour la synthèse des paiements si l'historique existe
            if ($paiementId && isset($data['historique_inscription_id'])) {
                $historiqueModel->mettreAJourSynthesePaiement($data['historique_inscription_id']);
            }
            
            return $paiementId;
            
        } catch (Exception $e) {
            error_log('Erreur lors de la création du paiement: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Générer un numéro de reçu unique
     */
    private function generateNumeroRecu() {
        $prefix = 'UPAY';
        $year = date('Y');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        return $prefix . $year . $random;
    }
    
    /**
     * Obtenir les paiements d'un étudiant
     */
    public function getByEtudiant($etudiantId) {
        $sql = "SELECT p.*, 
                       fp.montant as montant_total_frais,
                       tf.nom as type_frais_nom,
                       tf.code as type_frais_code,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE p.etudiant_id = :etudiant_id
                ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['etudiant_id' => $etudiantId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les paiements par faculté
     */
    public function getByFaculte($faculteId, $filters = []) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       tf.nom as type_frais_nom,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE e.faculte_id = :faculte_id";
        
        $params = ['faculte_id' => $faculteId];
        
        if (!empty($filters['statut'])) {
            $sql .= " AND p.statut = :statut";
            $params['statut'] = $filters['statut'];
        }
        
        if (!empty($filters['filiere_id'])) {
            $sql .= " AND e.filiere_id = :filiere_id";
            $params['filiere_id'] = $filters['filiere_id'];
        }
        
        if (!empty($filters['promotion_id'])) {
            $sql .= " AND e.promotion_id = :promotion_id";
            $params['promotion_id'] = $filters['promotion_id'];
        }
        
        if (!empty($filters['type_frais_id'])) {
            $sql .= " AND fp.type_frais_id = :type_frais_id";
            $params['type_frais_id'] = $filters['type_frais_id'];
        }
        
        if (!empty($filters['date_debut'])) {
            $sql .= " AND DATE(p.created_at) >= :date_debut";
            $params['date_debut'] = $filters['date_debut'];
        }
        
        if (!empty($filters['date_fin'])) {
            $sql .= " AND DATE(p.created_at) <= :date_fin";
            $params['date_fin'] = $filters['date_fin'];
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir tous les paiements (pour comptabilité)
     */
    public function getAllPaiements($filters = []) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       a.annee as annee_academique
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['statut'])) {
            $sql .= " AND p.statut = :statut";
            $params['statut'] = $filters['statut'];
        }
        
        if (!empty($filters['faculte_id'])) {
            $sql .= " AND e.faculte_id = :faculte_id";
            $params['faculte_id'] = $filters['faculte_id'];
        }
        
        if (!empty($filters['matricule'])) {
            $sql .= " AND e.matricule LIKE :matricule";
            $params['matricule'] = '%' . $filters['matricule'] . '%';
        }
        
        if (!empty($filters['type_frais_code'])) {
            $sql .= " AND tf.code = :type_frais_code";
            $params['type_frais_code'] = $filters['type_frais_code'];
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir un paiement avec détails complets
     */
    public function getWithDetails($id) {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom, e.email as etudiant_email,
                       e.telephone as etudiant_telephone,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       pr.nom as promotion_nom,
                       fp.montant as montant_total_frais,
                       tf.nom as type_frais_nom, tf.code as type_frais_code,
                       a.annee as annee_academique,
                       fv.nom as faculte_validateur_nom,
                       cv.nom as comptabilite_validateur_nom
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions pr ON e.promotion_id = pr.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                LEFT JOIN annees_academiques a ON fp.annee_academique_id = a.id
                LEFT JOIN facultes fv ON p.faculte_validateur_id = fv.id
                LEFT JOIN comptabilite cv ON p.comptabilite_validateur_id = cv.id
                WHERE p.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Valider un paiement par la faculté
     */
    public function validateByFaculte($id, $faculteId, $statut, $motif = null) {
        $data = [
            'valide_par_faculte' => 1,
            'faculte_validateur_id' => $faculteId,
            'date_validation_faculte' => date('Y-m-d H:i:s'),
            'statut' => $statut
        ];
        
        if ($statut === 'rejete' && $motif) {
            $data['motif_rejet'] = $motif;
            $data['date_limite_justification'] = date('Y-m-d', strtotime('+3 days'));
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Valider un paiement par la comptabilité
     */
    public function validateByComptabilite($id, $comptabiliteId, $statut, $motif = null) {
        $data = [
            'valide_par_comptabilite' => 1,
            'comptabilite_validateur_id' => $comptabiliteId,
            'date_validation_comptabilite' => date('Y-m-d H:i:s'),
            'statut' => $statut
        ];
        
        if ($statut === 'rejete' && $motif) {
            $data['motif_rejet'] = $motif;
            $data['date_limite_justification'] = date('Y-m-d', strtotime('+3 days'));
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Compter les paiements par statut
     */
    public function countByStatut($faculteId = null) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN p.statut = 'valide' THEN 1 ELSE 0 END) as valide,
                    SUM(CASE WHEN p.statut = 'rejete' THEN 1 ELSE 0 END) as rejete
                FROM paiements p";
        
        $params = [];
        
        if ($faculteId) {
            $sql .= " LEFT JOIN etudiants e ON p.etudiant_id = e.id
                      WHERE e.faculte_id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Calculer le total payé par un étudiant pour un type de frais
     */
    public function getTotalPaidByEtudiant($etudiantId, $fraisPromotionId) {
        $sql = "SELECT COALESCE(SUM(montant), 0) as total
                FROM paiements
                WHERE etudiant_id = :etudiant_id 
                AND frais_promotion_id = :frais_promotion_id
                AND statut = 'valide'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'etudiant_id' => $etudiantId,
            'frais_promotion_id' => $fraisPromotionId
        ]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Obtenir les statistiques de paiements
     */
/**
 * Obtenir les statistiques de paiements par période
 */
    public function getStatistics($faculteId = null, $periode = null) {
        // On sélectionne le nombre de transactions et la somme des montants validés
        $sql = "SELECT 
                    COUNT(*) as nb_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_total,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN p.montant ELSE 0 END) as montant_en_attente
                FROM paiements p";
        
        $params = [];
        $conditions = [];
        
        if ($faculteId) {
            $sql .= " LEFT JOIN etudiants e ON p.etudiant_id = e.id";
            $conditions[] = "e.faculte_id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }
        
        if ($periode) {
            switch ($periode) {
                case 'today':
                    $conditions[] = "DATE(p.created_at) = CURDATE()";
                    break;
                case 'week':
                    $conditions[] = "p.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                    break;
                case 'month':
                    $conditions[] = "p.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
                    break;
                case 'year':
                    $conditions[] = "YEAR(p.created_at) = YEAR(CURDATE())";
                    break;
            }
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    /**
     * Obtenir les paiements récents
     */
    public function getRecent($limit = 10, $faculteId = null) {
        $sql = "SELECT p.*,
                        e.matricule, e.nom_complet as etudiant_nom,
                        tf.nom as type_frais_nom
                 FROM paiements p
                 LEFT JOIN etudiants e ON p.etudiant_id = e.id
                 LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                 LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id";

        $params = [];

        if ($faculteId) {
            $sql .= " WHERE e.faculte_id = :faculte_id";
            $params['faculte_id'] = $faculteId;
        }

        $sql .= " ORDER BY p.created_at DESC LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        if ($faculteId) {
            $stmt->bindValue(':faculte_id', $faculteId, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Obtenir les transactions validées avec filtres
     */
    public function getTransactionsValidees($filters = []) {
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
                 WHERE p.statut = 'valide'";

        $params = [];

        if (!empty($filters['numero_transaction'])) {
            $sql .= " AND p.numero_transaction LIKE :numero_transaction";
            $params['numero_transaction'] = '%' . $filters['numero_transaction'] . '%';
        }

        if (!empty($filters['numero_recu'])) {
            $sql .= " AND p.numero_recu LIKE :numero_recu";
            $params['numero_recu'] = '%' . $filters['numero_recu'] . '%';
        }

        if (!empty($filters['matricule'])) {
            $sql .= " AND e.matricule LIKE :matricule";
            $params['matricule'] = '%' . $filters['matricule'] . '%';
        }

        $sql .= " ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    


    /**
     * Archiver un paiement
     */
    public function archive($id) {
        $paiement = $this->getWithDetails($id);

        if (!$paiement) {
            return false;
        }

        $archiveData = [
            'paiement_id' => $paiement['id'],
            'etudiant_matricule' => $paiement['matricule'],
            'etudiant_nom' => $paiement['etudiant_nom'],
            'faculte_nom' => $paiement['faculte_nom'],
            'filiere_nom' => $paiement['filiere_nom'],
            'promotion_nom' => $paiement['promotion_nom'],
            'annee_academique' => $paiement['annee_academique'],
            'type_frais' => $paiement['type_frais_nom'],
            'montant' => $paiement['montant'],
            'numero_transaction' => $paiement['numero_transaction'],
            'numero_recu' => $paiement['numero_recu'],
            'statut' => $paiement['statut'],
            'date_paiement' => $paiement['created_at'],
            'date_validation' => $paiement['date_validation_comptabilite'] ?? $paiement['date_validation_faculte'],
            'validateur_type' => $paiement['comptabilite_validateur_nom'] ? 'comptabilite' : 'faculte',
            'validateur_nom' => $paiement['comptabilite_validateur_nom'] ?? $paiement['faculte_validateur_nom'],
            'fichier_bordereau' => $paiement['fichier_bordereau'],
            'donnees_completes' => json_encode($paiement)
        ];

        $sql = "INSERT INTO archives_paiements
                (paiement_id, etudiant_matricule, etudiant_nom, faculte_nom, filiere_nom,
                 promotion_nom, annee_academique, type_frais, montant, numero_transaction,
                 numero_recu, statut, date_paiement, date_validation, validateur_type,
                 validateur_nom, fichier_bordereau, donnees_completes)
                VALUES
                (:paiement_id, :etudiant_matricule, :etudiant_nom, :faculte_nom, :filiere_nom,
                 :promotion_nom, :annee_academique, :type_frais, :montant, :numero_transaction,
                 :numero_recu, :statut, :date_paiement, :date_validation, :validateur_type,
                 :validateur_nom, :fichier_bordereau, :donnees_completes)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($archiveData);
    }
    
    /**
     * Sauvegarder les résultats d'analyse de fraude
     */
    public function saveAnalysisResult($id, $analysisResult) {
        return $this->update($id, [
            'analyse_fraude' => json_encode($analysisResult)
        ]);
    }
    
    /**
     * Revalider un paiement rejeté par la faculté après présentation de preuve physique
     */
    public function revaliderPaiement($id, $faculteId, $commentaire = null) {
        $data = [
            'valide_par_faculte' => 1,
            'faculte_validateur_id' => $faculteId,
            'date_validation_faculte' => date('Y-m-d H:i:s'),
            'statut' => 'valide',
            'motif_rejet' => null,
            'date_limite_justification' => null,
            'commentaire_revalidation' => $commentaire
        ];
        
        return $this->update($id, $data);
    }

    /**
     * Modifier un paiement en attente
     */
    public function updatePaiement($id, $data) {
        try {
            // Vérifier si le paiement existe et est en attente
            $paiement = $this->findById($id);
            if (!$paiement || $paiement['statut'] !== 'en_attente') {
                throw new Exception("Le paiement n'existe pas ou n'est plus en attente de validation");
            }
            
            // Vérifier l'unicité du numéro de transaction si modifié (uniquement pour statuts non-rejetés)
            if (isset($data['numero_transaction']) && $data['numero_transaction'] !== $paiement['numero_transaction']) {
                if ($this->numeroTransactionExists($data['numero_transaction'])) {
                    throw new Exception("Ce numéro de transaction est déjà utilisé pour un paiement en attente ou validé.");
                }
            }
            
            // Mettre à jour le paiement
            $result = $this->update($id, $data);
            
            return $result;
            
        } catch (Exception $e) {
            error_log('Erreur lors de la modification du paiement: ' . $e->getMessage());
            return false;
        }
    }
}
