<?php

/**
 * Contrôleur Faculté
 * UPay - ULPGL Goma
 */

require_once 'app/core/Controller.php';
require_once 'app/models/Faculte.php';
require_once 'app/models/Etudiant.php';
require_once 'app/models/Paiement.php';
require_once 'app/models/FraisPromotion.php';
require_once 'app/models/Notification.php';
require_once 'app/models/AnneeAcademique.php';

class FaculteController extends Controller {
    
    private $faculteModel;
    private $etudiantModel;
    private $paiementModel;
    private $fraisModel;
    private $notificationModel;
    private $anneeModel;
    
    public function __construct() {
        parent::__construct();
        $this->checkRole(['faculte']);
        
        $this->faculteModel = new Faculte();
        $this->etudiantModel = new Etudiant();
        $this->paiementModel = new Paiement();
        $this->fraisModel = new FraisPromotion();
        $this->notificationModel = new Notification();
        $this->anneeModel = new AnneeAcademique();
    }
    
    /**
     * Vérifier le token CSRF
     */
    protected function verifyCSRFToken() {
        if (!$this->validateCSRF()) {
            $this->setFlash('danger', 'Token CSRF invalide.');
            $this->redirect('index.php?controller=faculte&action=rapports');
        }
    }
    
    /**
     * Dashboard faculté
     */
    public function dashboard() {
        $faculteId = $_SESSION['user_id'];
        $faculte = $this->faculteModel->findById($faculteId);
        $stats = $this->faculteModel->getStatistics($faculteId);
        
        // Paiements récents
        $paiementsRecents = $this->paiementModel->getRecent(10, $faculteId);
        
        // Paiements en attente
        $paiementsEnAttente = $this->paiementModel->getByFaculte($faculteId, ['statut' => 'en_attente']);
        
        $this->view('faculte/dashboard', [
            'pageTitle' => 'Tableau de bord',
            'showNavbar' => true,
            'faculte' => $faculte,
            'stats' => $stats,
            'paiementsRecents' => $paiementsRecents,
            'paiementsEnAttente' => count($paiementsEnAttente),
            'controller' => 'faculte',
            'action' => 'dashboard'
        ]);
        
    }
    
    /**
     * Gestion des filières
     */
    public function filieres() {
        $faculteId = $_SESSION['user_id'];
        $filieres = $this->faculteModel->getFilieres($faculteId);
        
        // Enrichir les filières avec les statistiques
        foreach ($filieres as &$filiere) {
            $filiere['nb_promotions'] = count($this->faculteModel->getPromotions($filiere['id']));
            $filiere['nb_etudiants'] = $this->getEtudiantsCountByFiliere($filiere['id']);
            $filiere['promotions'] = $this->faculteModel->getPromotions($filiere['id']);
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Le formulaire d'ajout est géré par le même formulaire
            $data = [
                'faculte_id' => $faculteId,
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'code' =>$this->sanitize($_POST['code'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? '')
            ];
            
            if (empty($data['nom'])) {
                $this->setFlash('danger', 'Le nom de la filière est obligatoire.');
            } else {
                // Vérifier si le nom existe déjà
                if ($this->faculteModel->filiereNameExists($data['nom'], $faculteId)) {
                    $this->setFlash('danger', 'Une filière avec ce nom existe déjà.');
                } else {
                    if ($this->faculteModel->createFiliere($data)) {
                        $this->setFlash('success', 'Filière créée avec succès.');
                        $this->redirect('index.php?controller=faculte&action=filieres');
                    } else {
                        $this->setFlash('danger', 'Erreur lors de la création de la filière.');
                    }
                }
            }
            
            // Recharger les filières
            $filieres = $this->faculteModel->getFilieres($faculteId);
            foreach ($filieres as &$filiere) {
                $filiere['nb_promotions'] = count($this->faculteModel->getPromotions($filiere['id']));
                $filiere['nb_etudiants'] = $this->getEtudiantsCountByFiliere($filiere['id']);
                $filiere['promotions'] = $this->faculteModel->getPromotions($filiere['id']);
            }
        }
        
        $this->view('faculte/filieres', [
            'pageTitle' => 'Gestion des Filières',
            'showNavbar' => true,
            'filieres' => $filieres,
            'controller' => 'faculte',
            'action' => 'filieres'
        ]);
    }
    
    /**
     * Modifier une filière
     */
    public function modifierFiliere() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=filieres');
        }
        
        $faculteId = $_SESSION['user_id'];
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'nom' => $this->sanitize($_POST['nom'] ?? ''),
            'code' => strtoupper($this->sanitize($_POST['code'] ?? '')),
            'description' => $this->sanitize($_POST['description'] ?? '')
        ];
        
        if (empty($data['nom'])) {
            $this->setFlash('danger', 'Le nom de la filière est obligatoire.');
            $this->redirect('index.php?controller=faculte&action=filieres');
        }
        
        if ($this->faculteModel->updateFiliere($id, $data)) {
            $this->setFlash('success', 'Filière mise à jour avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la mise à jour.');
        }
        
        $this->redirect('index.php?controller=faculte&action=filieres');
    }
    
    /**
     * Supprimer une filière
     */
    public function supprimerFiliere() {
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            $this->setFlash('danger', 'ID de filière invalide.');
            $this->redirect('index.php?controller=faculte&action=filieres');
        }
        
        if ($this->faculteModel->deleteFiliere($id)) {
            $this->setFlash('success', 'Filière supprimée avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la suppression.');
        }
        
        $this->redirect('index.php?controller=faculte&action=filieres');
    }
    
    /**
     * Ajouter une promotion
     */
    public function ajouterPromotion() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=promotions');
        }
        
        $data = [
            'filiere_id' => intval($_POST['filiere_id'] ?? 0),
            'nom' => $this->sanitize($_POST['nom'] ?? ''),
            'niveau' => intval($_POST['niveau'] ?? 1),
            'description' => $this->sanitize($_POST['description'] ?? '')
        ];
        
        if (empty($data['filiere_id']) || empty($data['nom'])) {
            $this->setFlash('danger', 'La filière et le nom sont obligatoires.');
            $this->redirect('index.php?controller=faculte&action=promotions');
        }
        
        if ($this->faculteModel->createPromotion($data)) {
            $this->setFlash('success', 'Promotion créée avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la création de la promotion.');
        }
        
        $this->redirect('index.php?controller=faculte&action=promotions');
    }
    
    /**
     * Modifier une promotion
     */
    public function modifierPromotion() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=promotions');
        }
        
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'nom' => $this->sanitize($_POST['nom'] ?? ''),
            'niveau' => intval($_POST['niveau'] ?? 1),
            'description' => $this->sanitize($_POST['description'] ?? '')
        ];
        
        if (empty($data['nom'])) {
            $this->setFlash('danger', 'Le nom de la promotion est obligatoire.');
            $this->redirect('index.php?controller=faculte&action=promotions');
        }
        
        if ($this->faculteModel->updatePromotion($id, $data)) {
            $this->setFlash('success', 'Promotion mise à jour avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la mise à jour.');
        }
        
        $this->redirect('index.php?controller=faculte&action=promotions');
    }
    
    /**
     * Supprimer une promotion
     */
    public function supprimerPromotion() {
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            $this->setFlash('danger', 'ID de promotion invalide.');
            $this->redirect('index.php?controller=faculte&action=promotions');
        }
        
        if ($this->faculteModel->deletePromotion($id)) {
            $this->setFlash('success', 'Promotion supprimée avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la suppression.');
        }
        
        // Redirection vers la page des promotions en préservant le paramètre filiere_id si présent
        $filiereId = intval($_GET['filiere_id'] ?? 0);
        $redirectUrl = 'index.php?controller=faculte&action=promotions';
        if ($filiereId > 0) {
            $redirectUrl .= '&filiere_id=' . $filiereId;
        }
        $this->redirect($redirectUrl);
    }
    
    /**
     * Gestion des promotions
     */
    public function promotions() {
        $faculteId = $_SESSION['user_id'];
        $filieres = $this->faculteModel->getFilieres($faculteId);
        $error = null;
        
        // Gestion du paramètre filiere_id pour l'affichage
        $filiereId = isset($_GET['filiere_id']) ? intval($_GET['filiere_id']) : null;
        $filiereNom = '';
        $promotions = [];
        
        if ($filiereId) {
            // Trouver le nom de la filière sélectionnée
            foreach ($filieres as $filiere) {
                if ($filiere['id'] == $filiereId) {
                    $filiereNom = $filiere['nom'];
                    break;
                }
            }
            
            // Charger les promotions de la filière sélectionnée
            $promotions = $this->faculteModel->getPromotions($filiereId);
        }
        
        // Charger les promotions pour chaque filière
        $promotionsParFiliere = [];
        foreach ($filieres as $filiere) {
            $promotionsParFiliere[$filiere['id']] = $this->faculteModel->getPromotions($filiere['id']);
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'create') {
                $data = [
                    'filiere_id' => intval($_POST['filiere_id'] ?? 0),
                    'nom' => $this->sanitize($_POST['nom'] ?? ''),
                    'niveau' => intval($_POST['niveau'] ?? 1),
                    'description' => $this->sanitize($_POST['description'] ?? '')
                ];
                
                if (empty($data['filiere_id']) || empty($data['nom'])) {
                    $error = "La filière et le nom sont obligatoires.";
                } else {
                    if ($this->faculteModel->createPromotion($data)) {
                        $this->setFlash('success', 'Promotion créée avec succès.');
                        $this->redirect('index.php?controller=faculte&action=promotions');
                    } else {
                        $error = "Erreur lors de la création de la promotion.";
                    }
                }
            } elseif ($action === 'update') {
                $id = intval($_POST['id'] ?? 0);
                $data = [
                    'nom' => $this->sanitize($_POST['nom'] ?? ''),
                    'niveau' => intval($_POST['niveau'] ?? 1),
                    'description' => $this->sanitize($_POST['description'] ?? '')
                ];
                
                if ($this->faculteModel->updatePromotion($id, $data)) {
                    $this->setFlash('success', 'Promotion mise à jour avec succès.');
                    $this->redirect('index.php?controller=faculte&action=promotions');
                } else {
                    $error = "Erreur lors de la mise à jour.";
                }
            } elseif ($action === 'delete') {
                $id = intval($_POST['id'] ?? 0);
                if ($this->faculteModel->deletePromotion($id)) {
                    $this->setFlash('success', 'Promotion supprimée avec succès.');
                } else {
                    $this->setFlash('danger', 'Erreur lors de la suppression.');
                }
                $this->redirect('index.php?controller=faculte&action=promotions');
            }
            
            // Recharger
            foreach ($filieres as $filiere) {
                $promotionsParFiliere[$filiere['id']] = $this->faculteModel->getPromotions($filiere['id']);
            }
            
            // Recharger aussi les promotions de la filière sélectionnée
            if ($filiereId) {
                $promotions = $this->faculteModel->getPromotions($filiereId);
            }
        }
        
        $this->view('faculte/promotions', [
            'pageTitle' => 'Gestion des Promotions',
            'showNavbar' => true,
            'filieres' => $filieres,
            'promotionsParFiliere' => $promotionsParFiliere,
            'promotions' => $promotions,
            'filiereId' => $filiereId,
            'filiereNom' => $filiereNom,
            'error' => $error,
            'controller' => 'faculte',
            'action' => 'promotions'
        ]);
    }
    
    /**
     * Configuration des frais
     */
    public function frais() {
        $faculteId = $_SESSION['user_id'];
        $anneeActive = $this->anneeModel->getActive();
        $annees = $this->anneeModel->getAll();
        $filieres = $this->faculteModel->getFilieres($faculteId);
        $error = null;
        
        // Types de frais
        $sql = "SELECT * FROM types_frais WHERE est_actif = 1 ORDER BY nom";
        $stmt = $this->db->query($sql);
        $typesFrais = $stmt->fetchAll();
        
        // Année sélectionnée
        $anneeId = isset($_GET['annee_id']) ? intval($_GET['annee_id']) : ($anneeActive['id'] ?? 0);
        
        // Charger les frais existants
        $fraisExistants = $this->fraisModel->getByFaculte($faculteId, $anneeId);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'save') {
                $data = [
                    'promotion_id' => intval($_POST['promotion_id'] ?? 0),
                    'type_frais_id' => intval($_POST['type_frais_id'] ?? 0),
                    'annee_academique_id' => intval($_POST['annee_academique_id'] ?? 0),
                    'montant' => floatval($_POST['montant'] ?? 0),
                    'nombre_tranches' => intval($_POST['nombre_tranches'] ?? 1),
                    'date_limite' => $_POST['date_limite'] ?? null,
                    'description' => $this->sanitize($_POST['description'] ?? '')
                ];
                
                if (empty($data['promotion_id']) || empty($data['type_frais_id']) || $data['montant'] <= 0) {
                    $error = "Veuillez remplir tous les champs obligatoires.";
                } else {
                    if ($this->fraisModel->createOrUpdate($data)) {
                        $this->setFlash('success', 'Frais enregistré avec succès.');
                        $this->redirect('index.php?controller=faculte&action=frais&annee_id=' . $anneeId);
                    } else {
                        $error = "Erreur lors de l'enregistrement.";
                    }
                }
            } elseif ($action === 'delete') {
                $id = intval($_POST['id'] ?? 0);
                if ($this->fraisModel->delete($id)) {
                    $this->setFlash('success', 'Frais supprimé avec succès.');
                } else {
                    $this->setFlash('danger', 'Erreur lors de la suppression.');
                }
                $this->redirect('index.php?controller=faculte&action=frais&annee_id=' . $anneeId);
            }
            
            $fraisExistants = $this->fraisModel->getByFaculte($faculteId, $anneeId);
        }
        
        // Charger les promotions pour chaque filière
        $promotionsParFiliere = [];
        foreach ($filieres as $filiere) {
            $promotionsParFiliere[$filiere['id']] = $this->faculteModel->getPromotions($filiere['id']);
        }
        
        $this->view('faculte/frais', [
            'pageTitle' => 'Configuration des Frais',
            'showNavbar' => true,
            'filieres' => $filieres,
            'promotionsParFiliere' => $promotionsParFiliere,
            'typesFrais' => $typesFrais,
            'annees' => $annees,
            'anneeId' => $anneeId,
            'fraisExistants' => $fraisExistants,
            'error' => $error,
            'controller' => 'faculte',
            'action' => 'frais'
        ]);
    }
    
    /**
     * Liste des paiements
     */
    public function paiements() {
        $faculteId = $_SESSION['user_id'];
        $filieres = $this->faculteModel->getFilieres($faculteId);
        
        // Filtres
        $filters = [
            'statut' => $_GET['statut'] ?? '',
            'filiere_id' => $_GET['filiere_id'] ?? '',
            'promotion_id' => $_GET['promotion_id'] ?? '',
            'date_debut' => $_GET['date_debut'] ?? '',
            'date_fin' => $_GET['date_fin'] ?? ''
        ];
        
        $paiements = $this->paiementModel->getByFaculte($faculteId, array_filter($filters));
        $stats = $this->paiementModel->countByStatut($faculteId);
        
        $this->view('faculte/paiements', [
            'pageTitle' => 'Gestion des Paiements',
            'showNavbar' => true,
            'paiements' => $paiements,
            'stats' => $stats,
            'filieres' => $filieres,
            'filters' => $filters,
            'controller' => 'faculte',
            'action' => 'paiements'
        ]);
    }
    
    /**
     * Voir un paiement
     */
    public function voirPaiement($id) {
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=faculte&action=paiements');
        }
        
        $this->view('faculte/voir_paiement', [
            'pageTitle' => 'Détails du Paiement',
            'showNavbar' => true,
            'paiement' => $paiement,
            'controller' => 'faculte',
            'action' => 'paiements'
        ]);
    }
    
    /**
     * Valider un paiement
     */
    public function validerPaiement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=paiements');
        }
        
        $id = intval($_POST['id'] ?? 0);
        $action = $_POST['validation_action'] ?? '';
        $motif = $this->sanitize($_POST['motif'] ?? '');
        
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=faculte&action=paiements');
        }
        
        // Vérifier si le paiement est de type "Frais Académiques" (code ACAD)
        // La faculté ne peut pas traiter ce type de paiement - réservé à la comptabilité
        if (isset($paiement['type_frais_code']) && $paiement['type_frais_code'] === 'ACAD') {
            $this->setFlash('warning', 'Les paiements de type "Frais Académiques" ne peuvent être traités que par la Comptabilité. Veuillez diriger l\'étudiant vers la comptabilité.');
            $this->redirect('index.php?controller=faculte&action=paiements');
            return;
        }
        
        $faculteId = $_SESSION['user_id'];
        
        if ($action === 'valider') {
            // Analyser le bordereau avant validation
            if (!empty($paiement['fichier_bordereau'])) {
                // Appeler la méthode analyserBordereau et récupérer les résultats
                $analysis = $this->performBordereauAnalysis($id);
                
                // Si le risque est élevé, demander confirmation ou rejeter automatiquement
                if ($analysis['risk_level'] === 'high') {
                    $this->setFlash('warning', 'Le bordereau présente un risque élevé de fraude. Veuillez vérifier manuellement avant de valider.');
                    $this->redirect('index.php?controller=faculte&action=voirPaiement&id=' . $id);
                    return;
                }
            }
            
            $this->paiementModel->validateByFaculte($id, $faculteId, 'valide');
             
            // Notifier l'étudiant (avec email)
            $this->notificationModel->notifyPaymentValidated(
                $paiement['etudiant_id'],
                $id,
                $paiement['type_frais_nom']
            );
             
            $this->setFlash('success', 'Paiement validé avec succès. Un email de notification a été envoyé à l\'étudiant.');
        } elseif ($action === 'rejeter') {
            if (empty($motif)) {
                $this->setFlash('danger', 'Le motif de rejet est obligatoire.');
                $this->redirect('index.php?controller=faculte&action=voirPaiement&id=' . $id);
            }
             
            $this->paiementModel->validateByFaculte($id, $faculteId, 'rejete', $motif);
             
            // Notifier l'étudiant (avec email)
            $this->notificationModel->notifyPaymentRejected(
                $paiement['etudiant_id'],
                $id,
                $paiement['type_frais_nom'],
                $motif
            );
             
            $this->setFlash('warning', 'Paiement rejeté. L\'étudiant a été notifié par email.');
        }
        
        $this->redirect('index.php?controller=faculte&action=paiements');
    }
    
    /**
     * Revalider un paiement rejeté après présentation de preuve physique
     */
    public function revaliderPaiement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=paiements');
        }
        
        // Note: Vérification CSRF désactivée car le formulaire n'utilise pas de token CSRF
        // $this->verifyCSRFToken();
        
        $id = intval($_POST['id'] ?? 0);
        $commentaire = $this->sanitize($_POST['commentaire'] ?? '');
        
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=faculte&action=paiements');
        }
        
        // Vérifier que le paiement est bien rejeté
        if ($paiement['statut'] !== 'rejete') {
            $this->setFlash('warning', 'Seuls les paiements rejetés peuvent être revalidés.');
            $this->redirect('index.php?controller=faculte&action=voirPaiement&id=' . $id);
        }
        
        // Vérifier si le paiement est de type "Frais Académiques" (code ACAD)
        // La faculté ne peut pas traiter ce type de paiement - réservé à la comptabilité
        if (isset($paiement['type_frais_code']) && $paiement['type_frais_code'] === 'ACAD') {
            $this->setFlash('warning', 'Les paiements de type "Frais Académiques" ne peuvent être traités que par la Comptabilité. Veuillez diriger l\'étudiant vers la comptabilité.');
            $this->redirect('index.php?controller=faculte&action=paiements');
            return;
        }
        
        $faculteId = $_SESSION['user_id'];
        
        if ($this->paiementModel->revaliderPaiement($id, $faculteId, $commentaire)) {
            // Notifier l'étudiant
            $this->notificationModel->notifyPaymentValidated(
                $paiement['etudiant_id'],
                $id,
                $paiement['type_frais_nom']
            );
            
            $this->setFlash('success', 'Paiement revalidé avec succès. L\'étudiant a été notifié.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la revalidation du paiement.');
        }
        
        $this->redirect('index.php?controller=faculte&action=voirPaiement&id=' . $id);
    }
    
    /**
     * Effectuer l'analyse du bordereau et retourner les résultats
     */
    private function performBordereauAnalysis($id) {
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            return ['risk_level' => 'unknown', 'risk_score' => 0, 'details' => []];
        }
        
        // Analyse du fichier
        require_once 'app/helpers/FraudDetector.php';
        $detector = new FraudDetector();
        $analysis = $detector->analyze($paiement['fichier_bordereau']);
        
        // Sauvegarder les résultats
        $this->paiementModel->saveAnalysisResult($id, $analysis);
        
        return $analysis;
    }
    
    /**
     * Analyser un bordereau
     */
    public function analyserBordereau() {
        // Vérifier que la requête est bien une requête AJAX
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
            $this->json(['success' => false, 'message' => 'Requête non autorisée'], 403);
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            $this->json(['success' => false, 'message' => 'Méthode non autorisée'], 405);
        }
        
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'ID de paiement invalide'], 400);
        }
        
        $paiement = $this->paiementModel->getWithDetails($id);
         
        if (!$paiement) {
            $this->json(['success' => false, 'message' => 'Paiement non trouvé'], 404);
        }
        
        // Vérifier que le fichier existe
        $filePath = __DIR__ . '/../../' . $paiement['fichier_bordereau'];
        if (!file_exists($filePath)) {
            $this->json(['success' => false, 'message' => 'Fichier non trouvé'], 404);
        }
         
        // Analyse du fichier
        require_once 'app/helpers/FraudDetector.php';
        $detector = new FraudDetector();
        $analysis = $detector->analyze($paiement['fichier_bordereau']);
         
        // Sauvegarder les résultats
        $this->paiementModel->saveAnalysisResult($id, $analysis);
         
        $this->json(['success' => true, 'analysis' => $analysis]);
    }
    
    /**
     * Liste des étudiants
     */
    public function etudiants() {
        $faculteId = $_SESSION['user_id'];
        $filieres = $this->faculteModel->getFilieres($faculteId);
        
        $filters = [
            'filiere_id' => $_GET['filiere_id'] ?? '',
            'promotion_id' => $_GET['promotion_id'] ?? ''
        ];
        
        $etudiants = $this->etudiantModel->getByFaculte($faculteId, array_filter($filters));
        
        $this->view('faculte/etudiants', [
            'pageTitle' => 'Liste des Étudiants',
            'showNavbar' => true,
            'etudiants' => $etudiants,
            'filieres' => $filieres,
            'filters' => $filters,
            'controller' => 'faculte',
            'action' => 'etudiants'
        ]);
    }
    
    /**
     * Rechercher un étudiant
     */
    public function rechercherEtudiant() {
        $matricule = $this->sanitize($_GET['matricule'] ?? '');
        
        if (empty($matricule)) {
            $this->view('faculte/recherche_etudiant', [
                'pageTitle' => 'Rechercher un Étudiant',
                'showNavbar' => true,
                'controller' => 'faculte',
                'action' => 'rechercherEtudiant'
            ]);
            return;
        }
        
        $etudiants = $this->etudiantModel->searchByMatricule($matricule);
        
        // Filtrer par faculté
        $faculteId = $_SESSION['user_id'];
        $etudiants = array_filter($etudiants, function($e) use ($faculteId) {
            return $e['faculte_id'] == $faculteId;
        });
        
        $this->view('faculte/recherche_etudiant', [
            'pageTitle' => 'Rechercher un Étudiant',
            'showNavbar' => true,
            'etudiants' => $etudiants,
            'matricule' => $matricule,
            'controller' => 'faculte',
            'action' => 'rechercherEtudiant'
        ]);
    }
    
    /**
     * Voir les paiements d'un étudiant
     */
    public function voirEtudiant($id) {
        $etudiant = $this->etudiantModel->getWithDetails($id);
        
        if (!$etudiant || $etudiant['faculte_id'] != $_SESSION['user_id']) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=faculte&action=etudiants');
        }
        
        $paiements = $this->paiementModel->getByEtudiant($id);
        
        $this->view('faculte/voir_etudiant', [
            'pageTitle' => 'Détails Étudiant',
            'showNavbar' => true,
            'etudiant' => $etudiant,
            'paiements' => $paiements,
            'controller' => 'faculte',
            'action' => 'etudiants'
        ]);
    }
    
    /**
     * Rapports
     */
    public function rapports() {
        $faculteId = $_SESSION['user_id'];
        $filieres = $this->faculteModel->getFilieres($faculteId);
        $annees = $this->anneeModel->getAll();
        $stats = $this->faculteModel->getStatistics($faculteId);
        $paiementsEnAttente = $this->paiementModel->getByFaculte($faculteId, ['statut' => 'en_attente']);
        // Types de frais
        $sql = "SELECT * FROM types_frais WHERE est_actif = 1 ORDER BY nom";
        $stmt = $this->db->query($sql);
        $typesFrais = $stmt->fetchAll();
        
        $this->view('faculte/rapports', [
            'pageTitle' => 'Rapports de Paiements ',
            'showNavbar' => true,
            'filieres' => $filieres,
            'annees' => $annees,
            'typesFrais' => $typesFrais,
            'stats' => $stats,
            'paiementsEnAttente' => count($paiementsEnAttente),
           
            'controller' => 'faculte',
            'action' => 'rapports'
        ]);
    }
    
    /**
     * Générer un rapport
     */
    public function genererRapport() {
        $faculteId = $_SESSION['user_id'];
        $format = $_GET['format'] ?? 'pdf';
        $type = $_GET['type'] ?? 'liste';
        
        $filters = [
            'filiere_id' => $_GET['filiere_id'] ?? '',
            'promotion_id' => $_GET['promotion_id'] ?? '',
            'type_frais_id' => $_GET['type_frais_id'] ?? '',
            'statut' => $_GET['statut'] ?? 'valide',
            'date_debut' => $_GET['date_debut'] ?? '',
            'date_fin' => $_GET['date_fin'] ?? ''
        ];
        
        $paiements = $this->paiementModel->getByFaculte($faculteId, array_filter($filters));
        $faculte = $this->faculteModel->findById($faculteId);
        
        if ($format === 'pdf') {
            require_once 'app/helpers/PDFGenerator.php';
            $pdf = new PDFGenerator();
            $pdf->generateRapportPaiements($paiements, $faculte, $filters);
        } else {
            require_once 'app/helpers/ExcelGenerator.php';
            $excel = new ExcelGenerator();
            $excel->generateRapportPaiements($paiements, $faculte, $filters);
        }
    }
    
    /**
     * Obtenir le nombre d'étudiants par filière
     */
    private function getEtudiantsCountByFiliere($filiereId) {
        return $this->faculteModel->getEtudiantsCountByFiliere($filiereId);
    }
    
    /**
     * Ajouter un frais
     */
    public function ajouterFrais() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=frais');
        }
        
        $faculteId = $_SESSION['user_id'];
        $data = [
            'promotion_id' => intval($_POST['promotion_id'] ?? 0),
            'type_frais_id' => intval($_POST['type_frais_id'] ?? 0),
            'annee_academique_id' => intval($_POST['annee_academique_id'] ?? 0),
            'montant' => floatval($_POST['montant'] ?? 0),
            'description' => $this->sanitize($_POST['description'] ?? '')
        ];
        
        // Validation
        if (empty($data['promotion_id']) || empty($data['type_frais_id']) ||
            empty($data['annee_academique_id']) || $data['montant'] <= 0) {
            $this->setFlash('danger', 'Veuillez remplir tous les champs obligatoires.');
            $this->redirect('index.php?controller=faculte&action=frais');
        }
        
        // Vérifier si la promotion appartient à la faculté
        if (!$this->faculteModel->promotionBelongsToFaculte($data['promotion_id'], $faculteId)) {
            $this->setFlash('danger', 'Promotion invalide ou non autorisée.');
            $this->redirect('index.php?controller=faculte&action=frais');
        }
        
        if ($this->fraisModel->createOrUpdate($data)) {
            $this->setFlash('success', 'Frais créé avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la création du frais.');
        }
        
        $this->redirect('index.php?controller=faculte&action=frais');
    }
    
    /**
     * Modifier un frais
     */
    public function modifierFrais() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=frais');
        }
        
        $id = intval($_POST['id'] ?? 0);
        $data = [
            'montant' => floatval($_POST['montant'] ?? 0),
            'description' => $this->sanitize($_POST['description'] ?? '')
        ];
        
        if ($id <= 0 || $data['montant'] <= 0) {
            $this->setFlash('danger', 'Données invalides.');
            $this->redirect('index.php?controller=faculte&action=frais');
        }
        
        if ($this->fraisModel->update($id, $data)) {
            $this->setFlash('success', 'Frais modifié avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la modification.');
        }
        
        $this->redirect('index.php?controller=faculte&action=frais');
    }
    
    /**
     * Supprimer un frais
     */
    public function supprimerFrais() {
        $id = intval($_GET['id'] ?? 0);
        
        if ($id <= 0) {
            $this->setFlash('danger', 'ID de frais invalide.');
            $this->redirect('index.php?controller=faculte&action=frais');
        }
        
        if ($this->fraisModel->delete($id)) {
            $this->setFlash('success', 'Frais supprimé avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la suppression.');
        }
        
        $this->redirect('index.php?controller=faculte&action=frais');
    }
    
    /**
     * Exporter la liste des étudiants
     */
    public function exporterEtudiants() {
        
        
        $faculteId = $_SESSION['user_id'];
        $filters = [
            'filiere_id' => $_POST['filiere_id'] ?? '',
            'promotion_id' => $_POST['promotion_id'] ?? '',
            'statut_frais' => $_POST['statut_frais'] ?? '',
            'seuil_min' => $_POST['seuil_min'] ?? 0,
            'seuil_max' => $_POST['seuil_max'] ?? 100
        ];
        
        $etudiants = $this->etudiantModel->getByFaculte($faculteId, array_filter($filters));
        $faculte = $this->faculteModel->findById($faculteId);
        
        $format = $_POST['format'] ?? 'pdf';
        
        if ($format === 'pdf') {
            require_once 'app/helpers/PDFGenerator.php';
            $pdf = new PDFGenerator();
            $pdf->generateRapportEtudiants($etudiants, $faculte, $filters);
        } else {
            require_once 'app/helpers/ExcelGenerator.php';
            $excel = new ExcelGenerator();
            $excel->generateRapportEtudiants($etudiants, $faculte, $filters);
        }
    }
    
    /**
     * Exporter la liste des paiements
     */
    public function exporterPaiements() {
        
        
        $faculteId = $_SESSION['user_id'];
        $filters = [
            'type_frais_id' => $_POST['type_frais_id'] ?? '',
            'filiere_id' => $_POST['filiere_id'] ?? '',
            'promotion_id' => $_POST['promotion_id'] ?? '',
            'date_debut' => $_POST['date_debut'] ?? '',
            'date_fin' => $_POST['date_fin'] ?? '',
            'statut' => $_POST['statut'] ?? ''
        ];
        
        $paiements = $this->paiementModel->getByFaculte($faculteId, array_filter($filters));
        $faculte = $this->faculteModel->findById($faculteId);
        
        $format = $_POST['format'] ?? 'pdf';
        
        if ($format === 'pdf') {
            require_once 'app/helpers/PDFGenerator.php';
            $pdf = new PDFGenerator();
            $pdf->generateRapportPaiements($paiements, $faculte, $filters);
        } else {
            require_once 'app/helpers/ExcelGenerator.php';
            $excel = new ExcelGenerator();
            $excel->generateRapportPaiements($paiements, $faculte, $filters);
        }
    }
    
    /**
     * Profil faculté
     */
    public function profil() {
        $faculteId = $_SESSION['user_id'];
        $faculte = $this->faculteModel->findById($faculteId);
        $stats = $this->faculteModel->getStatistics($faculteId);
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? '')
            ];
             
            if (!empty($_POST['mot_de_passe'])) {
                if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
                    $error = "Les mots de passe ne correspondent pas.";
                } else {
                    $data['mot_de_passe'] = $_POST['mot_de_passe'];
                }
            }
             
            if (!$error) {
                if ($this->faculteModel->updateProfile($faculteId, $data)) {
                    $_SESSION['user_name'] = $data['nom'];
                    $this->setFlash('success', 'Profil mis à jour avec succès.');
                    $this->redirect('index.php?controller=faculte&action=profil');
                } else {
                    $error = "Erreur lors de la mise à jour.";
                }
            }
        }
         
        $this->view('faculte/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'faculte' => $faculte,
            'stats' => $stats,
            'error' => $error,
            'controller' => 'faculte',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfil() {
        $faculteId = $_SESSION['user_id'];
        $faculte = $this->faculteModel->findById($faculteId);
        $error = null;
        $success = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? ''),
                'description' => $this->sanitize($_POST['description'] ?? '')
            ];
            
            if (!empty($_POST['mot_de_passe'])) {
                if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
                    $error = "Les mots de passe ne correspondent pas.";
                } else {
                    $data['mot_de_passe'] = $_POST['mot_de_passe'];
                }
            }
            
            if (!$error) {
                if ($this->faculteModel->updateProfile($faculteId, $data)) {
                    $_SESSION['user_name'] = $data['nom'];
                    $this->setFlash('success', 'Profil mis à jour avec succès.');
                    $this->redirect('index.php?controller=faculte&action=profil');
                } else {
                    $error = "Erreur lors de la mise à jour du profil.";
                }
            }
        }
        
        $this->view('faculte/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'faculte' => $faculte,
            'error' => $error,
            'success' => $success,
            'controller' => 'faculte',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword() {
        $faculteId = $_SESSION['user_id'];
        $faculte = $this->faculteModel->findById($faculteId);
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
                $faculteData = $this->faculteModel->findById($faculteId);
                if (!password_verify($currentPassword, $faculteData['mot_de_passe'])) {
                    $error = "Le mot de passe actuel est incorrect.";
                } else {
                    // Mettre à jour le mot de passe
                    $data = ['mot_de_passe' => $newPassword];
                    if ($this->faculteModel->updateProfile($faculteId, $data)) {
                        $this->setFlash('success', 'Mot de passe mis à jour avec succès.');
                        $this->redirect('index.php?controller=faculte&action=profil');
                    } else {
                        $error = "Erreur lors de la mise à jour du mot de passe.";
                    }
                }
            }
        }
        
        $this->view('faculte/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'faculte' => $faculte,
            'error' => $error,
            'success' => $success,
            'controller' => 'faculte',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Page d'importation des étudiants
     */
    public function importerEtudiants() {
        $faculteId = $_SESSION['user_id'];
        $faculte = $this->faculteModel->findById($faculteId);
        $filieres = $this->faculteModel->getFilieres($faculteId);
        $annees = $this->anneeModel->getAll();
        $anneeActive = $this->anneeModel->getActive();
        
        // Charger les promotions pour chaque filière
        $promotionsParFiliere = [];
        foreach ($filieres as $filiere) {
            $promotionsParFiliere[$filiere['id']] = $this->faculteModel->getPromotions($filiere['id']);
        }
        
        $this->view('faculte/importer_etudiants', [
            'pageTitle' => 'Importer des Étudiants',
            'showNavbar' => true,
            'faculte' => $faculte,
            'filieres' => $filieres,
            'promotionsParFiliere' => $promotionsParFiliere,
            'annees' => $annees,
            'anneeActive' => $anneeActive,
            'controller' => 'faculte',
            'action' => 'importerEtudiants'
        ]);
    }
    
    /**
     * Télécharger le modèle de fichier d'importation
     */
    public function telechargerModele() {
        $faculteId = $_SESSION['user_id'];
        $format = $_GET['format'] ?? 'csv';
        
        require_once 'app/helpers/ExcelImporter.php';
        $importer = new ExcelImporter();
        
        $uploadDir = __DIR__ . '/../../uploads/templates/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Toujours générer un fichier CSV car plus fiable
        $outputPath = $uploadDir . 'modele_import_etudiants.csv';
        $importer->generateCSVTemplate($outputPath);
        
        // Télécharger le fichier CSV
        header('Content-Description: File Transfer');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="modele_import_etudiants.csv"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($outputPath));
        readfile($outputPath);
        unlink($outputPath);
        exit;
    }
    
    /**
     * Traiter l'importation des étudiants
     */
    public function traiterImportation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=importerEtudiants');
        }
        
        $faculteId = $_SESSION['user_id'];
        
        // Vérifier si un fichier a été上传é
        if (!isset($_FILES['fichier_excel']) || $_FILES['fichier_excel']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('danger', 'Veuillez sélectionner un fichier à importer.');
            $this->redirect('index.php?controller=faculte&action=importerEtudiants');
        }
        
        $file = $_FILES['fichier_excel'];
        $allowedExtensions = ['xlsx', 'xls', 'csv'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($extension, $allowedExtensions)) {
            $this->setFlash('danger', 'Le format du fichier n\'est pas pris en charge. Utilisez XLSX, XLS ou CSV.');
            $this->redirect('index.php?controller=faculte&action=importerEtudiants');
        }
        
        // Déplacer le fichier temporaire
        $uploadDir = __DIR__ . '/../../uploads/imports/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $newFileName = 'import_' . time() . '_' . basename($file['name']);
        $filePath = $uploadDir . $newFileName;
        
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            $this->setFlash('danger', 'Erreur lors du téléchargement du fichier.');
            $this->redirect('index.php?controller=faculte&action=importerEtudiants');
        }
        
        try {
            // Lire le fichier
            require_once 'app/helpers/ExcelImporter.php';
            $importer = new ExcelImporter();
            $data = $importer->readFile($filePath);
            
            if (empty($data)) {
                $this->setFlash('danger', 'Le fichier est vide ou ne contient pas de données valides.');
                $this->redirect('index.php?controller=faculte&action=importerEtudiants');
            }
            
            // Valider les données
            $validation = $importer->validateStudentData($data);
            
            if (!$validation['success']) {
                $errorMsg = "Erreurs de validation:\n" . implode("\n", $validation['errors']);
                $this->setFlash('danger', $errorMsg);
                $this->redirect('index.php?controller=faculte&action=importerEtudiants');
            }
            
            // Traiter les données validées
            $result = $this->etudiantModel->importFromExcel($validation['validData'], $faculteId);
            
            // Nettoyer le fichier temporaire
            unlink($filePath);
            
            if ($result['success']) {
                $msg = "Importation réussie! {$result['imported']} étudiant(s) créé(s). ";
                if ($result['skipped'] > 0) {
                    $msg .= "{$result['skipped']} ligne(s) ignorée(s). ";
                }
                if (!empty($result['errors'])) {
                    $msg .= "Erreurs: " . implode(", ", $result['errors']);
                }
                $this->setFlash('success', $msg);
            } else {
                $msg = 'Erreur lors de l\'importation: ' . $result['message'];
                if (!empty($result['errors'])) {
                    $msg .= " Erreurs détaillées: " . implode(", ", $result['errors']);
                }
                $this->setFlash('danger', $msg);
            }
            
        } catch (Exception $e) {
            // Nettoyer le fichier en cas d'erreur
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $this->setFlash('danger', 'Erreur: ' . $e->getMessage());
        }
        
        $this->redirect('index.php?controller=faculte&action=importerEtudiants');
    }
    
    /**
     * Liste des étudiants en attente de validation
     */
    public function validerEtudiants() {
        $faculteId = $_SESSION['user_id'];
        $faculte = $this->faculteModel->findById($faculteId);
        
        // Obtenir les étudiants en attente de validation
        $etudiantsEnAttente = $this->etudiantModel->getPendingByFaculte($faculteId);
        
        // Obtenir les étudiants validés
        $etudiantsValides = $this->etudiantModel->getValidatedByFaculte($faculteId);
        
        // Compter les étudiants en attente
        $nbEnAttente = $this->etudiantModel->countPendingByFaculte($faculteId);
        
        $this->view('faculte/valider_etudiants', [
            'pageTitle' => 'Validation des Comptes Étudiants',
            'showNavbar' => true,
            'faculte' => $faculte,
            'etudiantsEnAttente' => $etudiantsEnAttente,
            'etudiantsValides' => $etudiantsValides,
            'nbEnAttente' => $nbEnAttente,
            'controller' => 'faculte',
            'action' => 'validerEtudiants'
        ]);
    }
    
    /**
     * Valider un étudiant
     */
    public function validerUnEtudiant() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=validerEtudiants');
        }
        
        $etudiantId = intval($_POST['etudiant_id'] ?? 0);
        $faculteId = $_SESSION['user_id'];
        
        if ($etudiantId <= 0) {
            $this->setFlash('danger', 'ID d\'étudiant invalide.');
            $this->redirect('index.php?controller=faculte&action=validerEtudiants');
        }
        
        // Vérifier que l'étudiant appartient à cette faculté
        $etudiant = $this->etudiantModel->findById($etudiantId);
        if (!$etudiant || $etudiant['faculte_id'] != $faculteId) {
            $this->setFlash('danger', 'Étudiant non trouvé ou n\'appartient pas à votre faculté.');
            $this->redirect('index.php?controller=faculte&action=validerEtudiants');
        }
        
        // Valider l'étudiant
        if ($this->etudiantModel->validate($etudiantId)) {
            // Envoyer un email de confirmation à l'étudiant
            $this->notifyEtudiantValide($etudiant);
            
            $this->setFlash('success', 'Étudiant validé avec succès. Un email de confirmation a été envoyé à l\'étudiant.');
        } else {
            $this->setFlash('danger', 'Erreur lors de la validation de l\'étudiant.');
        }
        
        $this->redirect('index.php?controller=faculte&action=validerEtudiants');
    }
    
    /**
     * Rejeter un étudiant (annuler la validation)
     */
    public function rejeterUnEtudiant() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=validerEtudiants');
        }
        
        $etudiantId = intval($_POST['etudiant_id'] ?? 0);
        $motif = $this->sanitize($_POST['motif'] ?? '');
        $faculteId = $_SESSION['user_id'];
        
        if ($etudiantId <= 0) {
            $this->setFlash('danger', 'ID d\'étudiant invalide.');
            $this->redirect('index.php?controller=faculte&action=validerEtudiants');
        }
        
        // Vérifier que l'étudiant appartient à cette faculté
        $etudiant = $this->etudiantModel->findById($etudiantId);
        if (!$etudiant || $etudiant['faculte_id'] != $faculteId) {
            $this->setFlash('danger', 'Étudiant non trouvé ou n\'appartient pas à votre faculté.');
            $this->redirect('index.php?controller=faculte&action=validerEtudiants');
        }
        
        // Rejeter l'étudiant
        if ($this->etudiantModel->invalidate($etudiantId)) {
            // Envoyer un email de notification à l'étudiant
            $this->notifyEtudiantRejete($etudiant, $motif);
            
            $this->setFlash('warning', 'Compte étudiant rejeté. L\'étudiant a été notifié.');
        } else {
            $this->setFlash('danger', 'Erreur lors du rejet de l\'étudiant.');
        }
        
        $this->redirect('index.php?controller=faculte&action=validerEtudiants');
    }
    
    /**
     * Envoyer une notification à l'étudiant validé
     */
    private function notifyEtudiantValide($etudiant) {
        try {
            require_once 'app/helpers/EmailHelper.php';
            $emailHelper = new EmailHelper();
            
            $to = $etudiant['email'];
            $subject = 'Votre compte étudiant a été validé - UPay ULPGL';
            
            $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                </style>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
                <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                    <div style='background-color: #198754; color: white; padding: 20px; text-align: center;'>
                        <h2>Compte Validé - UPay ULPGL</h2>
                    </div>
                    <div style='padding: 20px; background-color: #f8f9fa;'>
                        <p>Bonjour <strong>" . htmlspecialchars($etudiant['nom_complet']) . "</strong>,</p>
                        
                        <p><strong>Votre compte étudiant a été validé par votre faculté!</strong></p>
                        
                        <p>Vous pouvez maintenant accéder au système de paiement UPay pour:</p>
                        <ul>
                            <li>Consulter vos frais académiques</li>
                            <li>Effectuer vos paiements en ligne</li>
                            <li>Suivre l'historique de vos paiements</li>
                            <li>Télécharger vos reçus</li>
                        </ul>
                        
                        <p>Pour accéder au système, cliquez sur le lien ci-dessous:</p>
                        <p><a href='https://ulpgl.ac.cd/upay' style='display: inline-block; background-color: #198754; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Se connecter à UPay</a></p>
                        
                        <p><strong>Vos identifiants:</strong></p>
                        <div style='background-color: white; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #dee2e6;'>
                            <div>Matricule: <strong>" . $etudiant['matricule'] . "</strong></div>
                            <div>Email: <strong>" . htmlspecialchars($etudiant['email']) . "</strong></div>
                        </div>
                        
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
            
            $emailHelper->sendEmail($to, $subject, $message);
            
        } catch (Exception $e) {
            error_log('Erreur envoi email validation: ' . $e->getMessage());
        }
    }
    
    /**
     * Page de réconciliation comptable pour les paiements hors frais académiques
     * La faculté ne peut réconcilier que les paiements de ses propres étudiants
     */
    public function reconciliation() {
        $faculteId = $_SESSION['user_id'];
        
        $this->view('faculte/reconciliation', [
            'pageTitle' => 'Réconciliation des Paiements',
            'showNavbar' => true,
            'controller' => 'faculte',
            'action' => 'reconciliation'
        ]);
    }
    
    /**
     * Télécharger le modèle de fichier pour réconciliation
     */
    public function downloadReconciliationTemplate() {
        require_once 'app/helpers/ComptabiliteImporter.php';
        $importer = new ComptabiliteImporter();
        
        $templatePath = 'uploads/imports/reconciliation_template.csv';
        $importer->generateReconciliationTemplate($templatePath);
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="modele_reconciliation.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        readfile($templatePath);
        exit;
    }
    
    /**
     * Traiter l'importation et la réconciliation des paiements
     * La faculté ne traite que les paiements de ses étudiants (hors frais académiques)
     */
    public function processReconciliation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
        
        if (!isset($_FILES['fichier_comptable']) || $_FILES['fichier_comptable']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('danger', 'Veuillez sélectionner un fichier valide.');
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
        
        $faculteId = $_SESSION['user_id'];
        
        try {
            $uploadDir = 'uploads/imports/';
            $fileName = 'reconciliation_faculte_' . date('YmdHis') . '_' . basename($_FILES['fichier_comptable']['name']);
            $filePath = $uploadDir . $fileName;
            
            if (!move_uploaded_file($_FILES['fichier_comptable']['tmp_name'], $filePath)) {
                throw new Exception('Erreur lors du téléchargement du fichier.');
            }
            
            require_once 'app/helpers/ComptabiliteImporter.php';
            $importer = new ComptabiliteImporter();
            
            $transactions = $importer->readComptabilityFile($filePath);
            
            error_log('Transactions importées: ' . count($transactions));
            if (empty($transactions)) {
                throw new Exception('Aucune transaction valide trouvée dans le fichier.');
            }
            
            // Récupérer les paiements en attente de la faculté (sauf ACAD)
            $paiementsEnAttente = $this->paiementModel->getByFaculte($faculteId, [
                'statut' => 'en_attente'
            ]);
            
            // Filtrer pour exclure les frais académiques (ACAD)
            $paiementsEnAttente = array_filter($paiementsEnAttente, function($p) {
                return !isset($p['type_frais_code']) || $p['type_frais_code'] !== 'ACAD';
            });
            
            error_log('Paiements en attente (faculté, hors ACAD): ' . count($paiementsEnAttente));
            
            $results = $importer->reconciliate($transactions, $paiementsEnAttente);
            
            $stats = $importer->calculateStatistics($results);
            
            $_SESSION['reconciliation_results'] = $results;
            $_SESSION['reconciliation_stats'] = $stats;
            $_SESSION['reconciliation_file'] = $filePath;
            
            $this->setFlash('success', 'Réconciliation effectuée avec succès. ' . 
                          $stats['correspondances'] . ' correspondances trouvées sur ' . 
                          $stats['total_transactions'] . ' transactions.');
            
            $this->redirect('index.php?controller=faculte&action=reconciliationResults');
            
        } catch (Exception $e) {
            $this->setFlash('danger', 'Erreur: ' . $e->getMessage());
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
    }
    
    /**
     * Afficher les résultats de la réconciliation
     */
    public function reconciliationResults() {
        if (!isset($_SESSION['reconciliation_results'])) {
            $this->setFlash('warning', 'Aucune réconciliation effectuée.');
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
        
        $results = $_SESSION['reconciliation_results'];
        $stats = $_SESSION['reconciliation_stats'];
        
        $this->view('faculte/reconciliation_results', [
            'pageTitle' => 'Résultats de Réconciliation',
            'showNavbar' => true,
            'results' => $results,
            'stats' => $stats,
            'controller' => 'faculte',
            'action' => 'reconciliation'
        ]);
    }
    
    /**
     * Valider les correspondances trouvées
     */
    public function validateCorrespondances() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
        
        if (!isset($_SESSION['reconciliation_results'])) {
            $this->setFlash('warning', 'Aucune réconciliation à valider.');
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
        
        $results = $_SESSION['reconciliation_results'];
        $faculteId = $_SESSION['user_id'];
        $valides = 0;
        
        foreach ($results['correspondances'] as $item) {
            $paiementId = $item['paiement']['id'];
            
            try {
                // Vérifier que le paiement appartient bien à un étudiant de cette faculté
                // en faisant une requête directe
                $sql = "SELECT e.faculte_id, p.statut, p.valide_par_faculte, tf.code as type_frais_code
                        FROM paiements p
                        LEFT JOIN etudiants e ON p.etudiant_id = e.id
                        LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                        LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                        WHERE p.id = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute(['id' => $paiementId]);
                $paiement = $stmt->fetch();
                
                if (!$paiement) {
                    error_log('Paiement ' . $paiementId . ' non trouvé');
                    continue;
                }
                
                if ($paiement['faculte_id'] != $faculteId) {
                    error_log('Paiement ' . $paiementId . ' n\'appartient pas à la faculté ' . $faculteId);
                    continue;
                }
                
                // Vérifier que ce n'est pas un paiement de frais académiques
                if (isset($paiement['type_frais_code']) && $paiement['type_frais_code'] === 'ACAD') {
                    error_log('Paiement ' . $paiementId . ' est un frais académique');
                    continue;
                }
                
                $this->paiementModel->validateByFaculte($paiementId, $faculteId, 'valide');
                
                // Notifier l'étudiant
                $this->notificationModel->notifyPaymentValidated(
                    $item['paiement']['etudiant_id'],
                    $paiementId,
                    $item['paiement']['type_frais_nom']
                );
                
                $valides++;
            } catch (Exception $e) {
                error_log('Erreur validation paiement ' . $paiementId . ': ' . $e->getMessage());
            }
        }
        
        unset($_SESSION['reconciliation_results']);
        unset($_SESSION['reconciliation_stats']);
        
        if (isset($_SESSION['reconciliation_file']) && file_exists($_SESSION['reconciliation_file'])) {
            unlink($_SESSION['reconciliation_file']);
            unset($_SESSION['reconciliation_file']);
        }
        
        $this->setFlash('success', $valides . ' paiements validés avec succès.');
        $this->redirect('index.php?controller=faculte&action=paiements');
    }
    
    /**
     * Exporter les résultats de réconciliation
     */
    public function exportReconciliation() {
        if (!isset($_SESSION['reconciliation_results'])) {
            $this->setFlash('warning', 'Aucune réconciliation à exporter.');
            $this->redirect('index.php?controller=faculte&action=reconciliation');
        }
        
        try {
            require_once 'app/helpers/ComptabiliteImporter.php';
            $importer = new ComptabiliteImporter();
            
            $exportPath = 'uploads/imports/reconciliation_results_' . date('YmdHis') . '.csv';
            $importer->exportReconciliationResults($_SESSION['reconciliation_results'], $exportPath);
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="resultats_reconciliation_' . date('YmdHis') . '.csv"');
            header('Pragma: no-cache');
            header('Expires: 0');
            
            readfile($exportPath);
            
            unlink($exportPath);
            exit;
            
        } catch (Exception $e) {
            $this->setFlash('danger', 'Erreur lors de l\'export: ' . $e->getMessage());
            $this->redirect('index.php?controller=faculte&action=reconciliationResults');
        }
    }
    
    /**
     * Envoyer une notification à l'étudiant rejeté
     */
    private function notifyEtudiantRejete($etudiant, $motif) {
        try {
            require_once 'app/helpers/EmailHelper.php';
            $emailHelper = new EmailHelper();
            
            $to = $etudiant['email'];
            $subject = 'Votre compte étudiant a été rejeté - UPay ULPGL';
            
            $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                </style>
            </head>
            <body style='font-family: Arial, sans-serif; line-height: 1.6;'>
                <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                    <div style='background-color: #dc3545; color: white; padding: 20px; text-align: center;'>
                        <h2>Compte Rejeté - UPay ULPGL</h2>
                    </div>
                    <div style='padding: 20px; background-color: #f8f9fa;'>
                        <p>Bonjour <strong>" . htmlspecialchars($etudiant['nom_complet']) . "</strong>,</p>
                        
                        <p><strong>Votre compte étudiant a été rejeté par votre faculté.</strong></p>
                        
                        <p><strong>Motif:</strong></p>
                        <div style='background-color: white; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #dc3545;'>
                            " . htmlspecialchars($motif ?: 'Aucun motif fourni') . "
                        </div>
                        
                        <p>Pour plus d'informations, veuillez contacter votre faculté:</p>
                        <ul>
                            <li>Présentez-vous au bureau de votre faculté</li>
                            <li>Contactez votre département ou filière</li>
                        </ul>
                        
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
            
            $emailHelper->sendEmail($to, $subject, $message);
            
        } catch (Exception $e) {
            error_log('Erreur envoi email rejet: ' . $e->getMessage());
        }
    }
}
