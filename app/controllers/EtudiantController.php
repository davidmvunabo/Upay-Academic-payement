<?php
/**
 * Contrôleur Étudiant
 * UPay - ULPGL Goma
 */

require_once 'app/core/Controller.php';
require_once 'app/models/Etudiant.php';
require_once 'app/models/Paiement.php';
require_once 'app/models/FraisPromotion.php';
require_once 'app/models/Notification.php';
require_once 'app/models/Faculte.php';

class EtudiantController extends Controller {
    
    private $etudiantModel;
    private $paiementModel;
    private $fraisModel;
    private $notificationModel;
    private $faculteModel;
    
    public function __construct() {
        parent::__construct();
        $this->checkRole(['etudiant']);
        
        $this->etudiantModel = new Etudiant();
        $this->paiementModel = new Paiement();
        $this->fraisModel = new FraisPromotion();
        $this->notificationModel = new Notification();
        $this->faculteModel = new Faculte();
    }
    
    /**
     * Dashboard étudiant
     */
    public function dashboard() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        
        // Obtenir les frais avec statut de paiement
        $frais = $this->fraisModel->getWithPaymentStatus(
            $etudiant['id'],
            $etudiant['promotion_id'],
            $etudiant['annee_academique_id']
        );
        
        // Calculer le total des frais et le total payé
        $totalFrais = 0;
        $totalPaye = 0;
        foreach ($frais as $f) {
            $totalFrais += $f['montant'];
            $totalPaye += $f['montant_paye'];
        }
        
        // Obtenir les paiements récents
        $paiementsRecents = $this->paiementModel->getByEtudiant($etudiant['id']);
        $paiementsRecents = array_slice($paiementsRecents, 0, 5);
        
        // Statistiques
        $stats = [
            'total_frais' => $totalFrais,
            'total_paye' => $totalPaye,
            'reste_a_payer' => $totalFrais - $totalPaye,
            'pourcentage' => $totalFrais > 0 ? round(($totalPaye / $totalFrais) * 100) : 0
        ];
        
        $this->view('etudiant/dashboard', [
            'pageTitle' => 'Tableau de bord',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'frais' => $frais,
            'stats' => $stats,
            'paiementsRecents' => $paiementsRecents,
            'controller' => 'etudiant',
            'action' => 'dashboard'
        ]);
    }
    
    /**
     * Liste des paiements
     */
    public function paiements() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $paiements = $this->paiementModel->getByEtudiant($etudiant['id']);
        
        $this->view('etudiant/paiements', [
            'pageTitle' => 'Mes Paiements',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'paiements' => $paiements,
            'controller' => 'etudiant',
            'action' => 'paiements'
        ]);
    }
    
    /**
     * Liste des frais à payer
     */
    public function frais() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        
        $frais = $this->fraisModel->getWithPaymentStatus(
            $etudiant['id'],
            $etudiant['promotion_id'],
            $etudiant['annee_academique_id']
        );
        
        $this->view('etudiant/frais', [
            'pageTitle' => 'Frais à Payer',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'frais' => $frais,
            'controller' => 'etudiant',
            'action' => 'frais'
        ]);
    }
    
    /**
     * Formulaire de nouveau paiement
     */
    public function nouveauPaiement() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $error = null;
        
        // Obtenir les frais disponibles
        $frais = $this->fraisModel->getWithPaymentStatus(
            $etudiant['id'],
            $etudiant['promotion_id'],
            $etudiant['annee_academique_id']
        );
        
        // Filtrer les frais non entièrement payés
        $fraisDisponibles = array_filter($frais, function($f) {
            return $f['reste_a_payer'] > 0;
        });
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'etudiant_id' => $etudiant['id'],
                'frais_promotion_id' => intval($_POST['frais_promotion_id'] ?? 0),
                'montant' => floatval($_POST['montant'] ?? 0),
                'numero_transaction' => $this->sanitize($_POST['numero_transaction'] ?? ''),
                'agent_paiement' => $this->sanitize($_POST['agent_paiement'] ?? '')
            ];
            
            // Validation
            if (empty($data['frais_promotion_id']) || empty($data['montant']) || 
                empty($data['numero_transaction']) || empty($data['agent_paiement'])) {
                $error = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($data['montant'] <= 0) {
                $error = "Le montant doit être supérieur à 0.";
            } elseif (!isset($_FILES['bordereau']) || $_FILES['bordereau']['error'] !== UPLOAD_ERR_OK) {
                $error = "Veuillez télécharger le bordereau de paiement.";
            } elseif ($this->paiementModel->numeroTransactionExists($data['numero_transaction'])) {
                // Vérifier le statut pour donner un meilleur message d'erreur
                $statut = $this->paiementModel->getStatutByNumeroTransaction($data['numero_transaction']);
                if ($statut === 'valide') {
                    $error = "Ce numéro de transaction est déjà utilisé pour un paiement validé.";
                } elseif ($statut === 'en_attente') {
                    $error = "Ce numéro de transaction est déjà utilisé pour un paiement en attente de validation. Veuillez patienter ou utiliser un autre numéro.";
                } else {
                    $error = "Ce numéro de transaction a déjà été utilisé. Veuillez vérifier et réessayer.";
                }
            } else {
                // Vérifier le frais sélectionné
                $fraisSelectionne = null;
                foreach ($fraisDisponibles as $f) {
                    if ($f['id'] == $data['frais_promotion_id']) {
                        $fraisSelectionne = $f;
                        break;
                    }
                }
                
                if (!$fraisSelectionne) {
                    $error = "Frais invalide.";
                } elseif ($data['montant'] > $fraisSelectionne['reste_a_payer']) {
                    $error = "Le montant ne peut pas dépasser le reste à payer (" . number_format($fraisSelectionne['reste_a_payer'], 2) . " $).";
                } else {
                    // Traitement du fichier
                    $uploadResult = $this->handleFileUpload($_FILES['bordereau']);
                    
                    if ($uploadResult['success']) {
                        $data['fichier_bordereau'] = $uploadResult['path'];
                        $data['fichier_original_name'] = $uploadResult['original_name'];
                        $data['fichier_hash'] = $uploadResult['hash'];
                        $data['fichier_metadata'] = json_encode($uploadResult['metadata']);
                        
                        $paiementId = $this->paiementModel->createPaiement($data);
                        
                        if ($paiementId) {
                            // Créer une notification
                            $this->notificationModel->notifyPaymentSubmitted(
                                $etudiant['id'],
                                $fraisSelectionne['type_frais_nom']
                            );
                            
                            // Notifier la faculté
                            $this->notificationModel->notifyNewPaymentToFaculte(
                                $etudiant['faculte_id'],
                                $etudiant['nom_complet'],
                                $fraisSelectionne['type_frais_nom']
                            );
                            
                            // Si c'est un paiement de type "Frais Académiques" (code ACAD), notifier directement la comptabilité
                            if (isset($fraisSelectionne['type_frais_code']) && $fraisSelectionne['type_frais_code'] === 'ACAD') {
                                // Notifier la comptabilité pour les frais académiques
                                $this->notificationModel->notifyFraisAcademiquesToComptabilite(
                                    $etudiant['id'],
                                    $paiementId,
                                    $fraisSelectionne['type_frais_nom'],
                                    $data['montant'],
                                    $etudiant['faculte_nom'],
                                    $data['numero_transaction']
                                );
                            }
                            
                            // Envoyer email de confirmation
                            $this->sendConfirmationEmail($etudiant, $data, $fraisSelectionne);
                            
                            $this->setFlash('success', 'Votre paiement a été soumis avec succès. Un email de confirmation vous a été envoyé.');
                            $this->redirect('index.php?controller=etudiant&action=paiements');
                        } else {
                            $error = "Une erreur est survenue lors de l'enregistrement du paiement.";
                        }
                    } else {
                        $error = $uploadResult['error'];
                    }
                }
            }
        }
        
        $this->view('etudiant/nouveau_paiement', [
            'pageTitle' => 'Nouveau Paiement',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'fraisDisponibles' => $fraisDisponibles,
            'error' => $error,
            'controller' => 'etudiant',
            'action' => 'nouveauPaiement'
        ]);
    }
    
    /**
     * Gérer l'upload de fichier
     */
    private function handleFileUpload($file) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        $maxSize = MAX_FILE_SIZE;
        
        // Vérifier le type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'error' => 'Type de fichier non autorisé. Formats acceptés: JPG, PNG, PDF'];
        }
        
        // Vérifier la taille
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'Le fichier est trop volumineux. Taille maximale: 5MB'];
        }
        
        // Générer un nom unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('bordereau_') . '_' . time() . '.' . $extension;
        
        // Créer le dossier si nécessaire
        $uploadDir = UPLOAD_PATH . 'bordereaux/' . date('Y/m/');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $filepath = $uploadDir . $filename;
        
        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Calculer le hash du fichier
            $hash = hash_file('sha256', $filepath);
            
            // Extraire les métadonnées
            $metadata = [
                'original_name' => $file['name'],
                'mime_type' => $mimeType,
                'size' => $file['size'],
                'upload_date' => date('Y-m-d H:i:s')
            ];
            
            // Pour les images, extraire les données EXIF
            if (strpos($mimeType, 'image/') === 0) {
                $exif = @exif_read_data($filepath);
                if ($exif) {
                    $metadata['exif'] = [
                        'software' => $exif['Software'] ?? null,
                        'datetime' => $exif['DateTime'] ?? null,
                        'make' => $exif['Make'] ?? null,
                        'model' => $exif['Model'] ?? null
                    ];
                }
            }
            
            return [
                'success' => true,
                'path' => 'uploads/bordereaux/' . date('Y/m/') . $filename,
                'original_name' => $file['name'],
                'hash' => $hash,
                'metadata' => $metadata
            ];
        }
        
        return ['success' => false, 'error' => 'Erreur lors du téléchargement du fichier.'];
    }
    
    /**
     * Envoyer email de confirmation
     */
    private function sendConfirmationEmail($etudiant, $paiement, $frais) {
        try {
            require_once 'app/helpers/EmailHelper.php';
            $emailHelper = new EmailHelper();
            
            // Générer le template
            $body = $emailHelper->getPaymentSubmittedTemplate(
                $etudiant['nom_complet'],
                $frais['type_frais_nom'],
                $paiement['montant'],
                $paiement['numero_transaction']
            );
            
            // Envoyer l'email
            return $emailHelper->sendEmail(
                $etudiant['email'],
                'Paiement soumis - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email confirmation: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Télécharger le reçu PDF
     */
    public function telechargerRecu($id) {
        $paiement = $this->paiementModel->getWithDetails($id);
        
        // Vérifier que le paiement appartient à l'étudiant et est validé
        if (!$paiement || $paiement['etudiant_id'] != $_SESSION['user_id'] || $paiement['statut'] !== 'valide') {
            $this->setFlash('danger', 'Reçu non disponible.');
            $this->redirect('index.php?controller=etudiant&action=paiements');
        }
        
        // Générer le PDF
        require_once 'app/helpers/PDFGenerator.php';
        $pdf = new PDFGenerator();
        $pdf->generateRecu($paiement);
    }
    
    /**
     * Profil étudiant
     */
    public function profil() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $error = null;
        $success = null;
          
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom_complet' => $this->sanitize($_POST['nom_complet'] ?? ''),
                'email' => $this->sanitize($_POST['email'] ?? ''),
                'adresse' => $this->sanitize($_POST['adresse'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? '')
            ];
              
            // Mot de passe optionnel
            if (!empty($_POST['mot_de_passe'])) {
                if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
                    $error = "Les mots de passe ne correspondent pas.";
                } elseif (strlen($_POST['mot_de_passe']) < 6) {
                    $error = "Le mot de passe doit contenir au moins 6 caractères.";
                } else {
                    $data['mot_de_passe'] = $_POST['mot_de_passe'];
                }
            }
              
            if (!$error) {
                // Vérifier l'email
                if ($this->etudiantModel->emailExists($data['email'], $etudiant['id'])) {
                    $error = "Cette adresse email est déjà utilisée.";
                } else {
                    if ($this->etudiantModel->updateProfile($etudiant['id'], $data)) {
                        $_SESSION['user_name'] = $data['nom_complet'];
                        $_SESSION['user_email'] = $data['email'];
                        $this->setFlash('success', 'Profil mis à jour avec succès.');
                        $this->redirect('index.php?controller=etudiant&action=profil');
                    } else {
                        $error = "Erreur lors de la mise à jour du profil.";
                    }
                }
            }
        }
          
        $this->view('etudiant/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'error' => $error,
            'success' => $success,
            'controller' => 'etudiant',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfil() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $error = null;
        $success = null;
          
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom_complet' => $this->sanitize($_POST['nom_complet'] ?? ''),
                'email' => $this->sanitize($_POST['email'] ?? ''),
                'adresse' => $this->sanitize($_POST['adresse'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? '')
            ];
              
            // Mot de passe optionnel
            if (!empty($_POST['mot_de_passe'])) {
                if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
                    $error = "Les mots de passe ne correspondent pas.";
                } elseif (strlen($_POST['mot_de_passe']) < 6) {
                    $error = "Le mot de passe doit contenir au moins 6 caractères.";
                } else {
                    $data['mot_de_passe'] = $_POST['mot_de_passe'];
                }
            }
              
            if (!$error) {
                // Vérifier l'email
                if ($this->etudiantModel->emailExists($data['email'], $etudiant['id'])) {
                    $error = "Cette adresse email est déjà utilisée.";
                } else {
                    if ($this->etudiantModel->updateProfile($etudiant['id'], $data)) {
                        $_SESSION['user_name'] = $data['nom_complet'];
                        $_SESSION['user_email'] = $data['email'];
                        $this->setFlash('success', 'Profil mis à jour avec succès.');
                        $this->redirect('index.php?controller=etudiant&action=profil');
                    } else {
                        $error = "Erreur lors de la mise à jour du profil.";
                    }
                }
            }
        }
          
        $this->view('etudiant/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'error' => $error,
            'success' => $success,
            'controller' => 'etudiant',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $error = null;
        $success = null;
          
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
              
            // Vérifier que tous les champs sont remplis
            if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                $error = "Tous les champs sont obligatoires.";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Les nouveaux mots de passe ne correspondent pas.";
            } elseif (strlen($newPassword) < 8) {
                $error = "Le mot de passe doit contenir au moins 8 caractères.";
            } else {
                // Vérifier le mot de passe actuel
                $etudiantData = $this->etudiantModel->findById($etudiant['id']);
                if (!password_verify($currentPassword, $etudiantData['mot_de_passe'])) {
                    $error = "Le mot de passe actuel est incorrect.";
                } else {
                    // Mettre à jour le mot de passe
                    $data = ['mot_de_passe' => $newPassword];
                    if ($this->etudiantModel->updateProfile($etudiant['id'], $data)) {
                        $this->setFlash('success', 'Mot de passe mis à jour avec succès.');
                        $this->redirect('index.php?controller=etudiant&action=profil');
                    } else {
                        $error = "Erreur lors de la mise à jour du mot de passe.";
                    }
                }
            }
        }
          
        $this->view('etudiant/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'error' => $error,
            'success' => $success,
            'controller' => 'etudiant',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Changer d'année académique, promotion ou filière
     */
    public function changerInformations() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $error = null;
        $success = null;
        
        // Vérifier si l'étudiant a payé tous ses frais
        $peutChanger = $this->etudiantModel->aPayeTousLesFrais($etudiant['id']);
        
        // Obtenir les options disponibles
        $anneesAcademiques = $this->etudiantModel->getAnneesAcademiquesDisponibles();
        $filieresDisponibles = $this->etudiantModel->getFilieresDisponibles($etudiant['faculte_id']);
        $promotionsDisponibles = [];
        
        if (!empty($filieresDisponibles)) {
            $promotionsDisponibles = $this->etudiantModel->getPromotionsDisponibles($filieresDisponibles[0]['id']);
        }
        
        // Obtenir les frais actuels pour affichage
        require_once 'app/models/FraisPromotion.php';
        $fraisModel = new FraisPromotion();
        $fraisActuels = $fraisModel->getWithPaymentStatus(
            $etudiant['id'],
            $etudiant['promotion_id'],
            $etudiant['annee_academique_id']
        );
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$peutChanger) {
                $error = "Vous devez d'abord payer tous vos frais avant de pouvoir changer de filière, promotion ou année académique.";
            } else {
                $nouvelleAnneeId = intval($_POST['annee_academique_id'] ?? 0);
                $nouvellePromotionId = intval($_POST['promotion_id'] ?? 0);
                $nouvelleFiliereId = intval($_POST['filiere_id'] ?? 0);
                
                // Validation
                if (empty($nouvelleAnneeId) || empty($nouvellePromotionId) || empty($nouvelleFiliereId)) {
                    $error = "Veuillez sélectionner tous les champs.";
                } else {
                    // Effectuer le changement
                    $resultat = $this->etudiantModel->changerAnneeAcademiquePromotionFiliere(
                        $etudiant['id'],
                        $nouvelleAnneeId,
                        $nouvellePromotionId,
                        $nouvelleFiliereId
                    );
                    
                    if ($resultat['success']) {
                        $this->setFlash('success', $resultat['message']);
                        $this->redirect('index.php?controller=etudiant&action=changerInformations');
                    } else {
                        $error = $resultat['message'];
                    }
                }
            }
        }
        
        $this->view('etudiant/changer_informations', [
            'pageTitle' => 'Changer d\'Année/Promotion/Filière',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'anneesAcademiques' => $anneesAcademiques,
            'filieresDisponibles' => $filieresDisponibles,
            'promotionsDisponibles' => $promotionsDisponibles,
            'peutChanger' => $peutChanger,
            'fraisActuels' => $fraisActuels,
            'error' => $error,
            'success' => $success,
            'controller' => 'etudiant',
            'action' => 'changerInformations'
        ]);
    }
    
    /**
     * Obtenir les promotions d'une filière via AJAX
     */
    public function getPromotions() {
        header('Content-Type: application/json');
        
        if (!isset($_GET['filiere_id']) || empty($_GET['filiere_id'])) {
            echo json_encode(['error' => 'ID de filière manquant']);
            exit;
        }
        
        $filiereId = intval($_GET['filiere_id']);
        $promotions = $this->etudiantModel->getPromotionsDisponibles($filiereId);
        
        echo json_encode(['promotions' => $promotions]);
        exit;
    }
    
    /**
     * Afficher l'historique complet des paiements
     */
    public function historiquePaiements() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        
        // Obtenir l'historique complet des paiements
        $historiqueComplet = $this->etudiantModel->getHistoriquePaiementsComplet($etudiant['id']);
        
        $this->view('etudiant/historique_paiements', [
            'pageTitle' => 'Historique Complet des Paiements',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'historiqueComplet' => $historiqueComplet,
            'controller' => 'etudiant',
            'action' => 'historiquePaiements'
        ]);
    }
    
    /**
     * Modifier un paiement en attente
     */
    public function modifierPaiement($id) {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $error = null;
        
        // Vérifier que le paiement existe et appartient à l'étudiant
        $paiement = $this->paiementModel->getWithDetails($id);
        if (!$paiement || $paiement['etudiant_id'] != $etudiant['id'] || $paiement['statut'] !== 'en_attente') {
            $this->setFlash('danger', 'Paiement non trouvé ou non modifiable.');
            $this->redirect('index.php?controller=etudiant&action=paiements');
        }
        
        // Obtenir les frais disponibles (pour le même étudiant et promotion)
        $frais = $this->fraisModel->getWithPaymentStatus(
            $etudiant['id'],
            $etudiant['promotion_id'],
            $etudiant['annee_academique_id']
        );
        
        $fraisDisponibles = array_filter($frais, function($f) {
            return $f['reste_a_payer'] > 0;
        });
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'frais_promotion_id' => intval($_POST['frais_promotion_id'] ?? 0),
                'montant' => floatval($_POST['montant'] ?? 0),
                'numero_transaction' => $this->sanitize($_POST['numero_transaction'] ?? ''),
                'agent_paiement' => $this->sanitize($_POST['agent_paiement'] ?? '')
            ];
            
            // Validation
            if (empty($data['frais_promotion_id']) || empty($data['montant']) || 
                empty($data['numero_transaction']) || empty($data['agent_paiement'])) {
                $error = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($data['montant'] <= 0) {
                $error = "Le montant doit être supérieur à 0.";
            } else {
                // Vérifier le frais sélectionné
                $fraisSelectionne = null;
                foreach ($fraisDisponibles as $f) {
                    if ($f['id'] == $data['frais_promotion_id']) {
                        $fraisSelectionne = $f;
                        break;
                    }
                }
                
                if (!$fraisSelectionne) {
                    $error = "Frais invalide.";
                } elseif ($data['montant'] > $fraisSelectionne['reste_a_payer']) {
                    $error = "Le montant ne peut pas dépasser le reste à payer (" . number_format($fraisSelectionne['reste_a_payer'], 2) . " $).";
                } elseif ($data['numero_transaction'] !== $paiement['numero_transaction'] && $this->paiementModel->numeroTransactionExists($data['numero_transaction'])) {
                    // Vérifier le statut pour donner un meilleur message d'erreur
                    $statut = $this->paiementModel->getStatutByNumeroTransaction($data['numero_transaction']);
                    if ($statut === 'valide') {
                        $error = "Ce numéro de transaction est déjà utilisé pour un paiement validé.";
                    } elseif ($statut === 'en_attente') {
                        $error = "Ce numéro de transaction est déjà utilisé pour un paiement en attente de validation. Veuillez patienter ou utiliser un autre numéro.";
                    } else {
                        $error = "Ce numéro de transaction a déjà été utilisé. Veuillez vérifier et réessayer.";
                    }
                } else {
                    // Traitement du fichier si nouveau bordereau est téléchargé
                    if (isset($_FILES['bordereau']) && $_FILES['bordereau']['error'] === UPLOAD_ERR_OK) {
                        $uploadResult = $this->handleFileUpload($_FILES['bordereau']);
                        
                        if ($uploadResult['success']) {
                            $data['fichier_bordereau'] = $uploadResult['path'];
                            $data['fichier_original_name'] = $uploadResult['original_name'];
                            $data['fichier_hash'] = $uploadResult['hash'];
                            $data['fichier_metadata'] = json_encode($uploadResult['metadata']);
                            
                            // Supprimer l'ancien bordereau si nécessaire
                            if (!empty($paiement['fichier_bordereau']) && file_exists($paiement['fichier_bordereau'])) {
                                unlink($paiement['fichier_bordereau']);
                            }
                        } else {
                            $error = $uploadResult['error'];
                        }
                    }
                    
                    if (!$error) {
                        if ($this->paiementModel->updatePaiement($id, $data)) {
                            $this->setFlash('success', 'Votre paiement a été modifié avec succès.');
                            $this->redirect('index.php?controller=etudiant&action=paiements');
                        } else {
                            $error = "Une erreur est survenue lors de la modification du paiement.";
                        }
                    }
                }
            }
        }
        
        $this->view('etudiant/modifier_paiement', [
            'pageTitle' => 'Modifier Paiement',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'paiement' => $paiement,
            'fraisDisponibles' => $fraisDisponibles,
            'error' => $error,
            'controller' => 'etudiant',
            'action' => 'modifierPaiement'
        ]);
    }

    /**
     * Exporter l'historique des paiements en PDF
     */
    public function exporterHistoriquePDF() {
        $etudiant = $this->etudiantModel->getWithDetails($_SESSION['user_id']);
        $historiqueComplet = $this->etudiantModel->getHistoriquePaiementsComplet($etudiant['id']);
        
        // Générer le PDF
        require_once 'app/helpers/PDFGenerator.php';
        $pdf = new PDFGenerator();
        $pdf->generateHistoriqueComplet($historiqueComplet, $etudiant);
    }
}
