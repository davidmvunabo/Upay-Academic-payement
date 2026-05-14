<?php
/**
 * Modèle Etudiant
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class Etudiant extends Model {
    
    protected $table = 'etudiants';
    
    /**
     * Créer un nouvel étudiant
     * Par défaut, l'étudiant n'est pas validé (est_valide = 0)
     */
    public function register($data) {
        // Hasher le mot de passe
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        
        // Par défaut, l'étudiant doit être validé par la faculté
        if (!isset($data['est_valide'])) {
            $data['est_valide'] = 0;
        }
        
        return $this->create($data);
    }
    
    /**
     * Authentifier un étudiant
     */
    public function authenticate($matricule, $password) {
        $etudiant = $this->findOneBy('matricule', $matricule);
        
        if ($etudiant && password_verify($password, $etudiant['mot_de_passe'])) {
            if ($etudiant['est_bloque']) {
                return ['error' => 'Votre compte est bloqué. Contactez l\'administration.'];
            }
            if (!$etudiant['est_actif']) {
                return ['error' => 'Votre compte est désactivé.'];
            }
            
            // Vérifier si le compte a été validé par la faculté
            // Le champ est_valide peut ne pas exister dans la table encore
            if (isset($etudiant['est_valide']) && $etudiant['est_valide'] == 0) {
                return ['error' => 'Votre compte est en attente de validation par votre facultad. Veuillez contacter votre faculté pour la validation.'];
            }
            
            // Mettre à jour la dernière connexion
            $this->update($etudiant['id'], ['derniere_connexion' => date('Y-m-d H:i:s')]);
            
            return $etudiant;
        }
        
        return null;
    }
    
    /**
     * Obtenir un étudiant avec ses informations complètes
     */
    public function getWithDetails($id) {
        $sql = "SELECT e.*, 
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom, fi.code as filiere_code,
                       p.nom as promotion_nom,
                       a.annee as annee_academique
                FROM etudiants e
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                LEFT JOIN annees_academiques a ON e.annee_academique_id = a.id
                WHERE e.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Obtenir les étudiants par faculté
     */
    public function getByFaculte($faculteId, $filters = []) {
        $sql = "SELECT e.*, 
                       fi.nom as filiere_nom,
                       p.nom as promotion_nom,
                       a.annee as annee_academique
                FROM etudiants e
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                LEFT JOIN annees_academiques a ON e.annee_academique_id = a.id
                WHERE e.faculte_id = :faculte_id";
        
        $params = ['faculte_id' => $faculteId];
        
        if (!empty($filters['filiere_id'])) {
            $sql .= " AND e.filiere_id = :filiere_id";
            $params['filiere_id'] = $filters['filiere_id'];
        }
        
        if (!empty($filters['promotion_id'])) {
            $sql .= " AND e.promotion_id = :promotion_id";
            $params['promotion_id'] = $filters['promotion_id'];
        }
        
        if (!empty($filters['annee_academique_id'])) {
            $sql .= " AND e.annee_academique_id = :annee_academique_id";
            $params['annee_academique_id'] = $filters['annee_academique_id'];
        }
        
        $sql .= " ORDER BY e.nom_complet ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    /**
     * Rechercher un étudiant par matricule
     */
    public function searchByMatricule($matricule) {
        $sql = "SELECT e.*, 
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       fi.nom as filiere_nom,
                       p.nom as promotion_nom,
                       a.annee as annee_academique
                FROM etudiants e
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                LEFT JOIN annees_academiques a ON e.annee_academique_id = a.id
                WHERE e.matricule LIKE :matricule";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['matricule' => '%' . $matricule . '%']);
        return $stmt->fetchAll();
    }
    
    /**
     * Compter les étudiants par faculté
     */
    public function countByFaculte($faculteId) {
        return $this->count(['faculte_id' => $faculteId]);
    }
    
    /**
     * Bloquer/Débloquer un étudiant
     */
    public function toggleBlock($id) {
        $etudiant = $this->findById($id);
        if ($etudiant) {
            return $this->update($id, ['est_bloque' => !$etudiant['est_bloque']]);
        }
        return false;
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfile($id, $data) {
        // Ne pas permettre la modification du matricule
        unset($data['matricule']);
        
        // Si le mot de passe est fourni, le hasher
        if (!empty($data['mot_de_passe'])) {
            $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        } else {
            unset($data['mot_de_passe']);
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Vérifier si le matricule existe
     */
    public function matriculeExists($matricule, $excludeId = null) {
        return $this->exists('matricule', $matricule, $excludeId);
    }
    
    /**
     * Vérifier si l'email existe
     */
    public function emailExists($email, $excludeId = null) {
        return $this->exists('email', $email, $excludeId);
    }
    
    /**
     * Obtenir les statistiques des étudiants
     */
    public function getStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN est_actif = 1 AND est_bloque = 0 THEN 1 ELSE 0 END) as actifs,
                    SUM(CASE WHEN est_bloque = 1 THEN 1 ELSE 0 END) as bloques
                FROM etudiants";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
    
    /**
     * Obtenir les étudiants récemment inscrits
     */
    public function getRecentRegistrations($limit = 10) {
        $sql = "SELECT e.*, 
                       f.sigle as faculte_sigle,
                       p.nom as promotion_nom
                FROM etudiants e
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                ORDER BY e.created_at DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Vérifier si un étudiant a payé tous ses frais pour l'année/promotion en cours
     */
    public function aPayeTousLesFrais($etudiantId) {
        // Obtenir les informations de l'étudiant
        $etudiant = $this->getWithDetails($etudiantId);
        if (!$etudiant) {
            return false;
        }
        
        // Obtenir tous les frais pour sa promotion et année académique
        require_once 'app/models/FraisPromotion.php';
        $fraisModel = new FraisPromotion();
        $frais = $fraisModel->getWithPaymentStatus(
            $etudiantId,
            $etudiant['promotion_id'],
            $etudiant['annee_academique_id']
        );
        
        // Vérifier si tous les frais sont entièrement payés
        foreach ($frais as $f) {
            if ($f['reste_a_payer'] > 0) {
                return false;
            }
        }
        
        return true;
    }
    
    /**
     * Changer d'année académique, promotion et filière
     */
    public function changerAnneeAcademiquePromotionFiliere($etudiantId, $nouvelleAnneeId, $nouvellePromotionId, $nouvelleFiliereId) {
        $etudiant = $this->getWithDetails($etudiantId);
        if (!$etudiant) {
            return ['success' => false, 'message' => 'Étudiant non trouvé'];
        }
        
        // Vérifier que l'étudiant a payé tous ses frais
        if (!$this->aPayeTousLesFrais($etudiantId)) {
            return ['success' => false, 'message' => 'Vous devez d\'abord payer tous vos frais avant de changer de filière, promotion ou année académique'];
        }
        
        // Vérifier que la nouvelle filière appartient à la même faculté
        require_once 'app/models/Faculte.php';
        $faculteModel = new Faculte();
        
        // Vérifier la promotion
        $promotion = $faculteModel->getPromotionById($nouvellePromotionId);
        if (!$promotion || $promotion['faculte_id'] != $etudiant['faculte_id']) {
            return ['success' => false, 'message' => 'La promotion sélectionnée n\'appartient pas à votre faculté'];
        }
        
        // Vérifier que la filière appartient à la même faculté
        if ($promotion['faculte_id'] != $etudiant['faculte_id']) {
            return ['success' => false, 'message' => 'La filière sélectionnée n\'appartient pas à votre faculté'];
        }
        
        // Vérifier que la filière de la promotion correspond
        if ($promotion['filiere_id'] != $nouvelleFiliereId) {
            return ['success' => false, 'message' => 'La filière ne correspond pas à la promotion sélectionnée'];
        }
        
        try {
            $this->db->beginTransaction();
            
            // Créer l'historique du changement
            require_once 'app/models/HistoriqueEtudiant.php';
            $historiqueModel = new HistoriqueEtudiant();
            
            // Fermer l'inscription actuelle
            $historiqueActuel = $historiqueModel->getHistoriqueActif($etudiantId);
            if ($historiqueActuel) {
                $historiqueModel->fermerInscription($historiqueActuel['id'], 'Changement vers nouvelle filière/promotion/année');
            }
            
            // Créer un enregistrement de changement
            $historiqueModel->creerChangement([
                'etudiant_id' => $etudiantId,
                'matricule' => $etudiant['matricule'],
                'type_changement' => 'filiere',
                'ancienne_faculte_id' => $etudiant['faculte_id'],
                'ancienne_faculte_nom' => $etudiant['faculte_nom'],
                'ancienne_filiere_id' => $etudiant['filiere_id'],
                'ancienne_filiere_nom' => $etudiant['filiere_nom'],
                'ancienne_promotion_id' => $etudiant['promotion_id'],
                'ancienne_promotion_nom' => $etudiant['promotion_nom'],
                'ancienne_annee_academique_id' => $etudiant['annee_academique_id'],
                'ancienne_annee_academique' => $etudiant['annee_academique'],
                'nouvelle_faculte_id' => $etudiant['faculte_id'],
                'nouvelle_faculte_nom' => $etudiant['faculte_nom'],
                'nouvelle_filiere_id' => $nouvelleFiliereId,
                'nouvelle_filiere_nom' => $promotion['filiere_nom'],
                'nouvelle_promotion_id' => $nouvellePromotionId,
                'nouvelle_promotion_nom' => $promotion['nom'],
                'nouvelle_annee_academique_id' => $nouvelleAnneeId,
                'nouvelle_annee_academique' => $this->getAnneeAcademiqueById($nouvelleAnneeId)['annee'],
                'motive_changement' => 'Demande de changement par l\'étudiant',
                'est_paye_tous_frais' => 1,
                'effectue_par' => 'etudiant',
                'commentaire' => 'Changement autorisé car tous les frais ont été payés'
            ]);
            
            // Créer une nouvelle inscription historique
            require_once 'app/models/AnneeAcademique.php';
            $anneeModel = new AnneeAcademique();
            $nouvelleAnnee = $anneeModel->findById($nouvelleAnneeId);

            $historiqueModel->creerHistoriqueInscription([
                'etudiant_id' => $etudiantId,
                'matricule' => $etudiant['matricule'],
                'nom_complet' => $etudiant['nom_complet'],
                'faculte_id' => $etudiant['faculte_id'],
                'faculte_nom' => $etudiant['faculte_nom'],
                'filiere_id' => $nouvelleFiliereId,
                'filiere_nom' => $promotion['filiere_nom'],
                'filiere_code' => $this->getFiliereById($nouvelleFiliereId)['nom']?? 0,
                'promotion_id' => $nouvellePromotionId,
                'promotion_nom' => $promotion['nom'],
                'promotion_niveau' => $promotion['niveau'],
                'annee_academique_id' => $nouvelleAnneeId,
                'annee_academique' => $nouvelleAnnee['annee'],
                'date_debut_inscription' => date('Y-m-d H:i:s'),
                'statut' => 'active'
            ]);
            
            // Mettre à jour les informations de l'étudiant
            $data = [
                'annee_academique_id' => $nouvelleAnneeId,
                'promotion_id' => $nouvellePromotionId,
                'filiere_id' => $nouvelleFiliereId
            ];
            
            if ($this->update($etudiantId, $data)) {
                $this->db->commit();
                return ['success' => true, 'message' => 'Changement effectué avec succès et historique créé'];
            } else {
                throw new Exception('Erreur lors de la mise à jour des informations étudiant');
            }
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Erreur lors du changement: ' . $e->getMessage()];
        }
    }
    
    /**
     * Obtenir toutes les années académiques disponibles pour changement
     */
    public function getAnneesAcademiquesDisponibles() {
        require_once 'app/models/AnneeAcademique.php';
        $anneeModel = new AnneeAcademique();
        return $anneeModel->getAll();
    }
    
    /**
     * Obtenir les filières disponibles pour une faculté
     */
    public function getFilieresDisponibles($faculteId) {
        require_once 'app/models/Faculte.php';
        $faculteModel = new Faculte();
        return $faculteModel->getFilieres($faculteId);
    }
    
    /**
     * Obtenir les promotions disponibles pour une filière
     */
    public function getPromotionsDisponibles($filiereId) {
        require_once 'app/models/Faculte.php';
        $faculteModel = new Faculte();
        return $faculteModel->getPromotions($filiereId);
    }
    
    /**
     * Obtenir une filière par ID
     */
    public function getFiliereById($filiereId) {
        require_once 'app/models/Faculte.php';
        $faculteModel = new Faculte();
        return $faculteModel->findById($filiereId);
    }
    
    /**
     * Obtenir une année académique par ID
     */
    public function getAnneeAcademiqueById($anneeId) {
        require_once 'app/models/AnneeAcademique.php';
        $anneeModel = new AnneeAcademique();
        return $anneeModel->findById($anneeId);
    }
    
    /**
     * Obtenir l'historique complet des paiements d'un étudiant
     */
    public function getHistoriquePaiementsComplet($etudiantId) {
        require_once 'app/models/HistoriqueEtudiant.php';
        $historiqueModel = new HistoriqueEtudiant();
        return $historiqueModel->getRapportTracabilite($etudiantId);
    }
    
    /**
     * Vérifier si un étudiant a un historique de paiements complet
     */
    public function aHistoriquePaiementsComplet($etudiantId) {
        $historique = $this->getHistoriquePaiementsComplet($etudiantId);
        return $historique['statistiques']['inscriptions_completes'] > 0;
    }
    
    /**
     * Importer des étudiants depuis un fichier Excel
     * 
     * @param array $data Tableau de données d'étudiants
     * @param int $faculteId ID de la faculté
     * @return array [success => bool, imported => int, skipped => int, message => string]
     */
    public function importFromExcel($data, $faculteId) {
        $imported = 0;
        $skipped = 0;
        $errors = [];
        
        try {
            $this->db->beginTransaction();
            
            foreach ($data as $studentData) {
                try {
                    // Vérifier que le matricule n'existe pas déjà
                    if ($this->matriculeExists($studentData['matricule'])) {
                        $errors[] = "Matricule déjà existant: {$studentData['matricule']}";
                        $skipped++;
                        continue;
                    }
                    
                    // Vérifier que l'email n'existe pas déjà
                    if ($this->emailExists($studentData['email'])) {
                        $errors[] = "Email déjà existant: {$studentData['email']}";
                        $skipped++;
                        continue;
                    }
                    
                    // Rechercher la filière par nom
                    $filiere = $this->findFiliereByName($studentData['filiere'], $faculteId);
                    if (!$filiere) {
                        $errors[] = "Filière non trouvée: {$studentData['filiere']}";
                        $skipped++;
                        continue;
                    }
                    
                    // Rechercher la promotion par nom et filière
                    $promotion = $this->findPromotionByName($studentData['promotion'], $filiere['id']);
                    if (!$promotion) {
                        $errors[] = "Promotion non trouvée: {$studentData['promotion']} pour la filière {$studentData['filiere']}";
                        $skipped++;
                        continue;
                    }
                    
                    // Utiliser l'année académique active
                    require_once 'app/models/AnneeAcademique.php';
                    $anneeModel = new AnneeAcademique();
                    $anneeActive = $anneeModel->getActive();
                    if (!$anneeActive) {
                        $errors[] = "Aucune année académique active trouvée";
                        $skipped++;
                        continue;
                    }
                    
                    // Créer l'étudiant avec les données du fichier
                    $etudiantData = [
                        'matricule' => strtoupper($studentData['matricule']),
                        'nom_complet' => strtoupper($studentData['nom_complet']),
                        'mot_de_passe' => password_hash($this->generateDefaultPasswordFromMatricule($studentData['matricule']), PASSWORD_BCRYPT, ['cost' => HASH_COST]),
                        'email' => strtolower($studentData['email']),
                        'faculte_id' => $faculteId,
                        'filiere_id' => $filiere['id'],
                        'promotion_id' => $promotion['id'],
                        'annee_academique_id' => $anneeActive['id'],
                        'est_actif' => 1,
                        'est_bloque' => 0,
                        'telephone' => ''
                    ];
                    
                    $this->create($etudiantData);
                    $imported++;
                    
                    // Envoyer un email à l'étudiant avec ses identifiants
                    $this->sendAccountCreatedEmail($etudiantData, $studentData['matricule']);
                    
                } catch (Exception $e) {
                    $errors[] = "Erreur pour {$studentData['matricule']}: " . $e->getMessage();
                    $skipped++;
                }
            }
            
            $this->db->commit();
            
            return [
                'success' => $imported > 0,
                'imported' => $imported,
                'skipped' => $skipped,
                'errors' => $errors,
                'message' => $imported > 0 ? 'Importation réussie' : 'Aucun étudiant importé'
            ];
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return [
                'success' => false,
                'imported' => $imported,
                'skipped' => $skipped,
                'errors' => $errors,
                'message' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Extraire le nom du nom complet
     */
    private function extractNom($nomComplet) {
        $parts = explode(' ', trim($nomComplet));
        return strtoupper($parts[0] ?? '');
    }
    
    /**
     * Extraire le postnom du nom complet
     */
    private function extractPostnom($nomComplet) {
        $parts = explode(' ', trim($nomComplet));
        return strtoupper($parts[1] ?? '');
    }
    
    /**
     * Extraire le prénom du nom complet
     */
    private function extractPrenom($nomComplet) {
        $parts = explode(' ', trim($nomComplet));
        return ucfirst(strtolower($parts[2] ?? ''));
    }
    
    /**
     * Générer un mot de passe à partir du matricule
     */
    private function generateDefaultPasswordFromMatricule($matricule) {
        // Mot de passe par défaut: les 6 premiers caractères du matricule + @ULPGL
        return strtolower(substr($matricule, 0, 6)) . '@ULPGL';
    }
    
    /**
     * Rechercher une filière par nom
     */
    private function findFiliereByName($name, $faculteId) {
        $sql = "SELECT * FROM filieres WHERE LOWER(nom) = LOWER(:nom) AND faculte_id = :faculte_id AND est_actif = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['nom' => trim($name), 'faculte_id' => $faculteId]);
        return $stmt->fetch();
    }
    
    /**
     * Rechercher une promotion par nom
     */
    private function findPromotionByName($name, $filiereId) {
        // Chercher par nom ou par niveau
        $sql = "SELECT * FROM promotions WHERE (LOWER(nom) = LOWER(:nom) OR niveau = :niveau) AND filiere_id = :filiere_id AND est_actif = 1 LIMIT 1";
        
        // Mapper les noms de promotion courants aux niveaux
        $niveau = null;
        $nomLower = strtolower(trim($name));
        
        $niveauxMap = [
            'licence 1' => 1, 'l1' => 1, '1ère année' => 1, 'premier' => 1,
            'licence 2' => 2, 'l2' => 2, '2ème année' => 2, 'deuxième' => 2,
            'licence 3' => 3, 'l3' => 3, '3ème année' => 3, 'troisième' => 3,
            'master 1' => 4, 'm1' => 4,
            'master 2' => 5, 'm2' => 5
        ];
        
        if (isset($niveauxMap[$nomLower])) {
            $niveau = $niveauxMap[$nomLower];
        }
        
        $params = ['nom' => trim($name), 'filiere_id' => $filiereId];
        if ($niveau) {
            $params['niveau'] = $niveau;
        } else {
            $params['niveau'] = 0;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    /**
     * Rechercher une année académique par nom
     */
    private function findAnneeAcademiqueByName($name) {
        $sql = "SELECT * FROM annees_academiques WHERE LOWER(annee) = LOWER(:annee) LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['annee' => trim($name)]);
        return $stmt->fetch();
    }
    
    /**
     * Générer un matricule unique
     */
    private function generateMatricule($faculteId, $filiere, $promotion) {
        // Format: ULPGL-ANNEE-FACULTE-PROMOTION-NUMERO
        $faculte = $this->getFaculteById($faculteId);
        $faculteCode = $faculte ? substr($faculte['sigle'] ?? 'FAC', 0, 3) : 'ULP';
        $filiereCode = substr($filiere['code'] ?? 'FIL', 0, 3);
        $promotionCode = str_pad($promotion['niveau'] ?? 1, 2, '0', STR_PAD_LEFT);
        
        // Compter le nombre d'étudiants existants pour cette promotion
        $sql = "SELECT COUNT(*) as total FROM etudiants WHERE promotion_id = :promotion_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['promotion_id' => $promotion['id']]);
        $result = $stmt->fetch();
        $numero = str_pad(($result['total'] ?? 0) + 1, 4, '0', STR_PAD_LEFT);
        
        $annee = date('Y');
        return "{$annee}-{$faculteCode}{$filiereCode}{$promotionCode}-{$numero}";
    }
    
    /**
     * Obtenir les informations d'une faculté
     */
    private function getFaculteById($id) {
        require_once 'app/models/Faculte.php';
        $faculteModel = new Faculte();
        return $faculteModel->findById($id);
    }
    
    /**
     * Vérifier si un étudiant existe déjà
     */
    private function existsStudent($nom, $postnom, $prenom, $filiereId, $promotionId) {
        $sql = "SELECT COUNT(*) as total FROM etudiants 
                WHERE LOWER(nom) = LOWER(:nom) 
                AND LOWER(postnom) = LOWER(:postnom)
                AND filiere_id = :filiere_id 
                AND promotion_id = :promotion_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nom' => trim($nom),
            'postnom' => trim($postnom ?? ''),
            'filiere_id' => $filiereId,
            'promotion_id' => $promotionId
        ]);
        $result = $stmt->fetch();
        return $result['total'] > 0;
    }
    
    /**
     * Générer un mot de passe par défaut
     */
    private function generateDefaultPassword($nom, $prenom) {
        // Mot de passe par défaut: première lettre du prénom + nom en majuscule + année
        $prenomInitial = !empty($prenom) ? strtolower(substr($prenom, 0, 1)) : 'e';
        $nomPart = !empty($nom) ? strtolower(substr($nom, 0, 4)) : 'etud';
        return $prenomInitial . $nomPart . date('Y');
    }
    
    /**
     * Générer un email pour l'étudiant
     */
    private function generateEmail($nom, $prenom, $matricule) {
        $nomClean = !empty($nom) ? strtolower(preg_replace('/[^a-z]/', '', $nom)) : 'etudiant';
        $prenomClean = !empty($prenom) ? strtolower(preg_replace('/[^a-z]/', '', $prenom)) : 'etud';
        return $nomClean . '.' . $prenomClean . '.' . substr($matricule, -4) . '@ulpgl.ac.cd';
    }
    
    /**
     * Envoyer un email de création de compte à l'étudiant
     * 
     * @param array $etudiantData Données de l'étudiant
     * @param string $matricule Matricule généré
     * @return bool
     */
    private function sendAccountCreatedEmail($etudiantData, $matricule) {
        try {
            require_once 'app/helpers/EmailHelper.php';
            
            $emailHelper = new EmailHelper();
            
            $to = $etudiantData['email'];
            $subject = 'Création de votre compte étudiant - UPay ULPGL';
            
            $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                </style>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
                <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                    <div style='background-color: #0d6efd; color: white; padding: 20px; text-align: center;'>
                        <h2>Bienvenue à l'ULPGL Goma</h2>
                        <p>Système de Paiement UPay</p>
                    </div>
                    <div style='padding: 20px; background-color: #f8f9fa;'>
                        <p>Bonjour <strong>" . htmlspecialchars($etudiantData['nom_complet']) . "</strong>,</p>
                        
                        <p>Votre compte étudiant a été créé avec succès. Vous pouvez maintenant accéder au système de paiement en ligne.</p>
                        
                        <div style='background-color: white; padding: 15px; border-radius: 5px; margin: 15px 0; border: 1px solid #dee2e6;'>
                            <h4>Vos identifiants de connexion:</h4>
                            <div style='margin: 10px 0;'>
                                <strong style='color: #0d6efd;'>Matricule:</strong> " . $matricule . "
                            </div>
                            <div style='margin: 10px 0;'>
                                <strong style='color: #0d6efd;'>Email:</strong> " . htmlspecialchars($etudiantData['email']) . "
                            </div>
                            <div style='margin: 10px 0;'>
                                <strong style='color: #0d6efd;'>Mot de passe temporaire:</strong> " . $etudiantData['mot_de_passe'] . "
                            </div>
                        </div>
                        
                        <p><strong>Important:</strong> Votre compte est en attente de validation par votre faculté. Veuillez contacter votre université pour la validation.</p>
                        
                        <p>Pour accéder au système, cliquez sur le lien ci-dessous:</p>
                        <p><a href='https://ulpgl.ac.cd/upay' style='display: inline-block; background-color: #0d6efd; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Se connecter à UPay</a></p>
                        
                        <p>Cordialement,<br>L'équipe administrative de l'ULPGL Goma</p>
                    </div>
                    <div style='text-align: center; padding: 20px; color: #6c757d; font-size: 12px;'>
                        <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
                        <p>© " . date('Y') . " ULPGL Goma - Tous droits réservés</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            return $emailHelper->sendEmail($to, $subject, $message);
            
        } catch (Exception $e) {
            // Log l'erreur mais ne pas interrompre le processus d'importation
            error_log('Erreur envoi email création compte: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtenir les étudiants en attente de validation pour une faculté
     * 
     * @param int $faculteId ID de la faculté
     * @return array
     */
    public function getPendingByFaculte($faculteId) {
        // Vérifier si le champ est_valide existe
        $hasEstValide = $this->columnExists('est_valide');
        
        if (!$hasEstValide) {
            // Si le champ n'existe pas, le créer
            $this->createEstValideColumn();
            // Retourner vide car aucun étudiant n'est en attente
            return [];
        }
        
        $sql = "SELECT e.*, 
                       fi.nom as filiere_nom,
                       fi.code as filiere_code,
                       p.nom as promotion_nom,
                       a.annee as annee_academique
                FROM etudiants e
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                LEFT JOIN annees_academiques a ON e.annee_academique_id = a.id
                WHERE e.faculte_id = :faculte_id 
                AND e.est_valide = 0
                ORDER BY e.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les étudiants validés pour une faculté
     * 
     * @param int $faculteId ID de la faculté
     * @return array
     */
    public function getValidatedByFaculte($faculteId) {
        // Vérifier si le champ est_valide existe
        $hasEstValide = $this->columnExists('est_valide');
        
        if (!$hasEstValide) {
            // Si le champ n'existe pas, le créer
            $this->createEstValideColumn();
            // Retourner tous les étudiants car ils sont tous considérés comme validés
            return $this->getByFaculte($faculteId);
        }
        
        $sql = "SELECT e.*, 
                       fi.nom as filiere_nom,
                       fi.code as filiere_code,
                       p.nom as promotion_nom,
                       a.annee as annee_academique
                FROM etudiants e
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                LEFT JOIN annees_academiques a ON e.annee_academique_id = a.id
                WHERE e.faculte_id = :faculte_id 
                AND e.est_valide = 1
                ORDER BY e.nom_complet ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Valider un étudiant
     * 
     * @param int $etudiantId ID de l'étudiant
     * @return bool
     */
    public function validate($etudiantId) {
        // Vérifier si le champ est_valide existe
        if (!$this->columnExists('est_valide')) {
            // Si le champ n'existe pas, créer le champ puis valider
            $this->createEstValideColumn();
        }
        
        return $this->update($etudiantId, ['est_valide' => 1]);
    }
    
    /**
     * Créer la colonne est_valide si elle n'existe pas
     * 
     * @return bool
     */
    private function createEstValideColumn() {
        try {
            $sql = "ALTER TABLE {$this->table} ADD COLUMN est_valide TINYINT(1) DEFAULT 0 COMMENT 'Validé par la faculty' AFTER est_bloque";
            $this->db->exec($sql);
            return true;
        } catch (Exception $e) {
            error_log('Erreur création colonne est_valide: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Rejeter/Annuler la validation d'un étudiant
     * 
     * @param int $etudiantId ID de l'étudiant
     * @return bool
     */
    public function invalidate($etudiantId) {
        // Vérifier si le champ est_valide existe
        if (!$this->columnExists('est_valide')) {
            // Si le champ n'existe pas, créer le champ puis rejeter
            $this->createEstValideColumn();
        }
        
        return $this->update($etudiantId, ['est_valide' => 0]);
    }
    
    /**
     * Obtenir tous les étudiants en attente de validation (pour admin)
     * 
     * @return array
     */
    public function getPending() {
        // Vérifier si le champ est_valide existe
        $hasEstValide = $this->columnExists('est_valide');
        
        if (!$hasEstValide) {
            // Si le champ n'existe pas, le créer
            $this->createEstValideColumn();
            // Retourner vide car aucun étudiant n'est en attente
            return [];
        }
        
        // Simplifier la requête pour vérifier les données
        $sql = "SELECT e.*, 
                       f.sigle as faculte_sigle,
                       fi.code as filiere_code,
                       p.nom as promotion_nom
                FROM etudiants e
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                WHERE e.est_valide = 0
                ORDER BY e.created_at DESC";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Debug: Vérifier le nombre de résultats
            error_log('Nombre d\'étudiants en attente (model): ' . count($result));
            
            // Debug: Vérifier les détails des étudiants en attente
            foreach ($result as $etudiant) {
                error_log('Étudiant en attente (model): ' . $etudiant['matricule'] . ' - ' . $etudiant['nom_complet']);
            }
            
            return $result;
        } catch (Exception $e) {
            error_log('Erreur dans getPending(): ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Compter les étudiants en attente de validation pour une faculté
     * 
     * @param int $faculteId ID de la faculté
     * @return int
     */
    public function countPendingByFaculte($faculteId) {
        // Vérifier si le champ est_valide existe
        if (!$this->columnExists('est_valide')) {
            // Si le champ n'existe pas, le créer
            $this->createEstValideColumn();
            return 0;
        }
        
        $sql = "SELECT COUNT(*) as total FROM etudiants WHERE faculte_id = :faculte_id AND est_valide = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['faculte_id' => $faculteId]);
        $result = $stmt->fetch();
        return (int) $result['total'];
    }
    
    /**
     * Vérifier si une colonne existe dans la table
     * 
     * @param string $columnName Nom de la colonne
     * @return bool
     */
    private function columnExists($columnName) {
        try {
            $sql = "SHOW COLUMNS FROM {$this->table} LIKE '" . addslashes($columnName) . "'";
            $stmt = $this->db->query($sql);
            return $stmt->fetch() !== false;
        } catch (Exception $e) {
            return false;
        }
    }
}
