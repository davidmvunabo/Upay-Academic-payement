<?php
/**
 * Contrôleur Comptabilité
 * UPay - ULPGL Goma
 */
use Dompdf\Dompdf;
use Dompdf\Options;

$dompdf = new Dompdf();
require_once 'app/core/Controller.php';
require_once 'app/models/Comptabilite.php';
require_once 'app/models/Etudiant.php';
require_once 'app/models/Paiement.php';
require_once 'app/models/Faculte.php';
require_once 'app/models/Notification.php';
require_once 'app/models/AnneeAcademique.php';
require_once 'app/models/FraisPromotion.php';

class ComptabiliteController extends Controller {
    
    private $comptabiliteModel;
    private $etudiantModel;
    private $paiementModel;
    private $faculteModel;
    private $notificationModel;
    private $anneeModel;
    private $fraisModel;
    
    public function __construct() {
        parent::__construct();
        $this->checkRole(['comptabilite']);
        
        $this->comptabiliteModel = new Comptabilite();
        $this->etudiantModel = new Etudiant();
        $this->paiementModel = new Paiement();
        $this->faculteModel = new Faculte();
        $this->notificationModel = new Notification();
        $this->anneeModel = new AnneeAcademique();
        $this->fraisModel = new FraisPromotion();
    }
    
    /**
     * Dashboard comptabilité
     */
    public function dashboard() {
        $comptable = $this->comptabiliteModel->findById($_SESSION['user_id']);
        $stats = $this->comptabiliteModel->getGlobalStatistics();
         
        // Paiements en attente
        $paiementsEnAttente = $this->paiementModel->getAllPaiements(['statut' => 'en_attente']);
         
        // Paiements récents
        $paiementsRecents = $this->paiementModel->getRecent(10);
         
        // Statistiques par période
        $statsJour = $this->paiementModel->getStatistics(null, 'today');
        $statsSemaine = $this->paiementModel->getStatistics(null, 'week');
        $statsMois = $this->paiementModel->getStatistics(null, 'month');
         
        // Statistiques par faculté
        $statsFacultes = $this->getStatsParFaculte();
         
        // Évolution des paiements
        $evolutionPaiements = $this->getEvolutionPaiements();
         
        // Calcul du total montant validé
        $totalMontant = $stats['paiements']['montant_total'] ?? 0;
         
        // // Vérifier si les statistiques sont vides ou nulles
        // if (empty($stats['paiements']['en_attente'])) {
        //     $stats['paiements']['en_attente'] = 0;
        // }
        // if (empty($stats['paiements']['valide'])) {
        //     $stats['paiements']['valide'] = 0;
        // }
        // if (empty($stats['paiements']['rejete'])) {
        //     $stats['paiements']['rejete'] = 0;
        // }
         
        $this->view('comptabilite/dashboard', [
            'pageTitle' => 'Tableau de bord',
            'showNavbar' => true,
            'comptable' => $comptable,
            'stats' => $stats,
            'paiementsRecents' => $paiementsRecents,
            'paiementsEnAttente' => $paiementsEnAttente,
            'statsFacultes' => $statsFacultes,
            'evolutionPaiements' => $evolutionPaiements,
            'totalMontant' => $totalMontant,
            'statsJour' => $statsJour,
            'statsSemaine' => $statsSemaine,
            'statsMois' => $statsMois,
            'controller' => 'comptabilite',
            'action' => 'dashboard'
        ]);
    }
    
    /**
     * Liste des paiements
     */
    public function paiements() {
        $facultes = $this->faculteModel->getActive();
        
        // Filtres
        $filters = [
            'statut' => $_GET['statut'] ?? '',
            'faculte_id' => $_GET['faculte_id'] ?? '',
            'matricule' => $_GET['matricule'] ?? ''
        ];
        
        $paiements = $this->paiementModel->getAllPaiements(array_filter($filters));
        $stats = $this->paiementModel->countByStatut();
        
        $this->view('comptabilite/paiements', [
            'pageTitle' => 'Gestion des Paiements',
            'showNavbar' => true,
            'paiements' => $paiements,
            'stats' => $stats,
            'facultes' => $facultes,
            'filters' => $filters,
            'controller' => 'comptabilite',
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
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        $this->view('comptabilite/voir_paiement', [
            'pageTitle' => 'Détails du Paiement',
            'showNavbar' => true,
            'paiement' => $paiement,
            'controller' => 'comptabilite',
            'action' => 'paiements'
        ]);
    }
    
    /**
     * Traiter un paiement
     */
    public function traiterPaiement($id) {
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        // Récupérer les informations de l'étudiant
        $etudiant = $this->etudiantModel->findById($paiement['etudiant_id']);
        
        // Récupérer les informations de la faculté, filière et promotion
        $sql = "SELECT e.*, f.sigle as faculte_sigle, fi.nom as filiere_nom, p.nom as promotion_nom
                FROM etudiants e
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN filieres fi ON e.filiere_id = fi.id
                LEFT JOIN promotions p ON e.promotion_id = p.id
                WHERE e.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$paiement['etudiant_id']]);
        $etudiantDetails = $stmt->fetch();
        
        $this->view('comptabilite/traiterPaiement', [
            'pageTitle' => 'Traitement du Paiement',
            'showNavbar' => true,
            'paiement' => $paiement,
            'etudiant' => $etudiantDetails,
            'controller' => 'comptabilite',
            'action' => 'paiements'
        ]);
    }
    
    /**
     * Rejeter un paiement
     */
    public function rejeterPaiement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        $id = intval($_POST['paiement_id'] ?? $_POST['id'] ?? 0);
        $motif = $this->sanitize($_POST['motif'] ?? '');
        
        if (empty($motif)) {
            $this->setFlash('danger', 'Le motif de rejet est obligatoire.');
            $this->redirect('index.php?controller=comptabilite&action=traiterPaiement&id=' . $id);
        }
        
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        $comptabiliteId = $_SESSION['user_id'];
        
        $this->paiementModel->validateByComptabilite($id, $comptabiliteId, 'rejete', $motif);
        
        // Notifier l'étudiant (avec email)
        $this->notificationModel->notifyPaymentRejected(
            $paiement['etudiant_id'],
            $id,
            $paiement['type_frais_nom'],
            $motif
        );
        
        $this->setFlash('warning', 'Paiement rejeté. L\'étudiant a été notifié par email.');
        $this->redirect('index.php?controller=comptabilite&action=paiements');
    }
    
    /**
     * Revalider un paiement rejeté après vérification physique
     */
    public function revaliderPaiement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        $id = intval($_POST['paiement_id'] ?? $_POST['id'] ?? 0);
        $justificatifs = $_POST['justificatifs'] ?? [];
        $commentaire = $this->sanitize($_POST['commentaire_revalidation'] ?? '');
        
        // Vérifier que tous les justificatifs obligatoires sont cochés
        $justificatifsObligatoires = ['bordereau_original', 'piece_identite', 'revenus_prouver'];
        $justificatifsManquants = array_diff($justificatifsObligatoires, $justificatifs);
        
        if (!empty($justificatifsManquants)) {
            $this->setFlash('danger', 'Tous les justificatifs doivent être vérifiés avant la revalidation.');
            $this->redirect('index.php?controller=comptabilite&action=traiterPaiement&id=' . $id);
        }
        
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        // Vérifier que le paiement est de type "Frais Académiques" (code ACAD)
        // La comptabilité ne peut traiter que ce type de paiement
        if (!isset($paiement['type_frais_code']) || $paiement['type_frais_code'] !== 'ACAD') {
            $this->setFlash('danger', 'Vous ne pouvez revalider que les paiements de type "Frais Académiques". Les autres paiements doivent être validés par les facultés.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
            return;
        }
        
        // Vérifier que le paiement est bien rejeté
        if ($paiement['statut'] !== 'rejete') {
            $this->setFlash('danger', 'Seuls les paiements rejetés peuvent être revalidés.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        $comptabiliteId = $_SESSION['user_id'];
        
        // Préparer le motif de revalidation
        $motifRevalidation = 'Revalidation après vérification physique des justificatifs. ';
        $motifRevalidation .= 'Justificatifs vérifiés: ' . implode(', ', $justificatifs);
        if (!empty($commentaire)) {
            $motifRevalidation .= '. Commentaires: ' . $commentaire;
        }
        
        // Revalider le paiement
        $this->paiementModel->validateByComptabilite($id, $comptabiliteId, 'valide', $motifRevalidation);
        
        // Archiver le paiement
        $this->paiementModel->archive($id);
        
        // Notifier l'étudiant (avec email)
        $this->notificationModel->notifyPaymentValidated(
            $paiement['etudiant_id'],
            $id,
            $paiement['type_frais_nom']
        );
        
        $this->setFlash('success', 'Paiement revalidé avec succès après vérification des justificatifs. L\'étudiant a été notifié par email.');
        $this->redirect('index.php?controller=comptabilite&action=paiements');
    }
    /**
     * Valider un paiement
     * Note: La comptabilité ne peut valider que les paiements de type "Frais Académiques" (ACAD)
     */
    public function validerPaiement() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        $id = intval($_POST['paiement_id'] ?? $_POST['id'] ?? 0);
        $action = $_POST['validation_action'] ?? '';
        $motif = $this->sanitize($_POST['motif'] ?? '');
        
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
        }
        
        // Vérifier que le paiement est de type "Frais Académiques" (code ACAD)
        // La comptabilité ne peut traiter que ce type de paiement
        if (!isset($paiement['type_frais_code']) || $paiement['type_frais_code'] !== 'ACAD') {
            $this->setFlash('danger', 'Vous ne pouvez valider que les paiements de type "Frais Académiques". Les autres paiements doivent être validés par les facultés.');
            $this->redirect('index.php?controller=comptabilite&action=paiements');
            return;
        }
        
        $comptabiliteId = $_SESSION['user_id'];
        
        if ($action === 'valider') {
            $this->paiementModel->validateByComptabilite($id, $comptabiliteId, 'valide');
            
            // Archiver le paiement
            $this->paiementModel->archive($id);
            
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
                $this->redirect('index.php?controller=comptabilite&action=voirPaiement&id=' . $id);
            }
            
            $this->paiementModel->validateByComptabilite($id, $comptabiliteId, 'rejete', $motif);
            
            // Notifier l'étudiant
            $this->notificationModel->notifyPaymentRejected(
                $paiement['etudiant_id'],
                $id,
                $paiement['type_frais_nom'],
                $motif
            );
            
            $this->setFlash('warning', 'Paiement rejeté. L\'étudiant a été notifié.');
        }
        
        $this->redirect('index.php?controller=comptabilite&action=paiements');
    }
    
    /**
     * Analyser un bordereau
     */
    public function analyserBordereau($id) {
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->json(['success' => false, 'message' => 'Paiement non trouvé'], 404);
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
     * Recherche d'étudiant
     */
    public function recherche() {
        try {
            $matricule = $this->sanitize($_GET['matricule'] ?? '');
            $etudiant = null;
            $historiqueComplet = [];
            $error = null;
            
            if (!empty($matricule)) {
                try {
                    // Log pour débogage
                    error_log("Recherche étudiant avec matricule: " . $matricule);
                    
                    $etudiants = $this->etudiantModel->searchByMatricule($matricule);
                    
                    // Log pour débogage
                    error_log("Nombre d'étudiants trouvés: " . count($etudiants));
                    
                    if (!empty($etudiants)) {
                        $etudiant = $etudiants[0];
                        error_log("Étudiant trouvé: " . $etudiant['nom_complet'] . " (ID: " . $etudiant['id'] . ")");
                        
                        $historiqueComplet = $this->getHistoriqueCompletEtudiant($etudiant['id']);
                        error_log("Historique récupéré, nombre d'inscriptions: " . count($historiqueComplet));
                    } else {
                        // Étudiant non trouvé - afficher le message approprié
                        $error = "Aucun étudiant trouvé avec le matricule : " . $matricule;
                        error_log("Aucun étudiant trouvé pour le matricule: " . $matricule);
                    }
                } catch (Exception $e) {
                    $error = "Erreur lors de la recherche : " . $e->getMessage();
                    error_log("Erreur recherche étudiant: " . $e->getMessage());
                }
            }
            
            $this->view('comptabilite/recherche', [
                'pageTitle' => 'Recherche Étudiant',
                'showNavbar' => true,
                'matricule' => $matricule,
                'etudiant' => $etudiant,
                'historiqueComplet' => $historiqueComplet,
                'error' => $error,
                'controller' => 'comptabilite',
                'action' => 'recherche'
            ]);
        } catch (Exception $e) {
            // En cas d'erreur fatale, afficher une page d'erreur au lieu de rediriger
            error_log("Erreur fatale dans recherche(): " . $e->getMessage());
            $this->view('errors/500', [
                'pageTitle' => 'Erreur',
                'message' => 'Une erreur est survenue lors de la recherche. Veuillez réessayer.',
                'controller' => 'comptabilite',
                'action' => 'recherche'
            ]);
        }
    }
    
    /**
     * Rapports
     */
    public function rapports() {
        $facultes = $this->faculteModel->getActive();
        $annees = $this->anneeModel->getAll();
        
        // Récupérer les statistiques globales
        $stats = $this->comptabiliteModel->getGlobalStatistics();
        
        // Ajouter les données d'évolution pour les graphiques
        $evolutionPaiements = $this->getEvolutionPaiements();
        $evolutionData = [
            'labels' => [],
            'data' => []
        ];
        
        foreach ($evolutionPaiements as $evolution) {
            $evolutionData['labels'][] = date('M Y', strtotime($evolution['mois'] . '-01'));
            $evolutionData['data'][] = floatval($evolution['total']);
        }
        
        $stats['evolution'] = $evolutionData;
        
        // Types de frais
        $sql = "SELECT * FROM types_frais WHERE est_actif = 1 ORDER BY nom";
        $stmt = $this->db->query($sql);
        $typesFrais = $stmt->fetchAll();
        
        $this->view('comptabilite/rapports', [
            'pageTitle' => 'Rapports et Statistiques',
            'showNavbar' => true,
            'facultes' => $facultes,
            'annees' => $annees,
            'typesFrais' => $typesFrais,
            'stats' => $stats,
            'controller' => 'comptabilite',
            'action' => 'rapports'
        ]);
    }
    
    /**
     * Page statistiques
     */
    public function statistiques() {
        // Statistiques globales
        $stats = $this->comptabiliteModel->getGlobalStatistics();
        
        // Statistiques par période
        $statsJour = $this->paiementModel->getStatistics(null, 'today');
        $statsSemaine = $this->paiementModel->getStatistics(null, 'week');
        $statsMois = $this->paiementModel->getStatistics(null, 'month');
        $statsAnnee = $this->paiementModel->getStatistics(null, 'year');
        
        // Statistiques par faculté
        $statsFacultes = $this->getStatsParFaculte();
        
        // Évolution des paiements sur 12 mois
        $evolutionPaiements = $this->getEvolutionPaiements();
        
        // Statistiques par type de frais
        $statsTypesFrais = $this->getStatsParTypeFrais();
        
        // Taux de validation
        $tauxValidation = $this->getTauxValidation();
        
        // Facultés
        $facultes = $this->faculteModel->getActive();
        
        $this->view('comptabilite/statistiques', [
            'pageTitle' => 'Statistiques',
            'showNavbar' => true,
            'stats' => $stats,
            'statsJour' => $statsJour,
            'statsSemaine' => $statsSemaine,
            'statsMois' => $statsMois,
            'statsAnnee' => $statsAnnee,
            'statsFacultes' => $statsFacultes,
            'evolutionPaiements' => $evolutionPaiements,
            'statsTypesFrais' => $statsTypesFrais,
            'tauxValidation' => $tauxValidation,
            'facultes' => $facultes,
            'controller' => 'comptabilite',
            'action' => 'statistiques'
        ]);
    }
    public function genererrapportspdf() {
        // 1. Récupération de toutes les données nécessaires (identiques à la page stats)
        $data = [
            'stats' => $this->comptabiliteModel->getGlobalStatistics(),
            'statsJour' => $this->paiementModel->getStatistics(null, 'today'),
            'statsSemaine' => $this->paiementModel->getStatistics(null, 'week'),
            'statsMois' => $this->paiementModel->getStatistics(null, 'month'),
            'statsAnnee' => $this->paiementModel->getStatistics(null, 'year'),
            'statsFacultes' => $this->getStatsParFaculte(),
            'statsTypesFrais' => $this->getStatsParTypeFrais(),
            'tauxValidation' => $this->getTauxValidation(),
            'dateRapport' => date('d/m/Y H:i')
        ];

        // 2. Initialisation de Dompdf (Assurez-vous qu'il est installé via composer)
        // require_once 'vendor/autoload.php'; 
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true); // Pour charger des images/logos
        $dompdf = new \Dompdf\Dompdf($options);

        // 3. Charger le contenu HTML (on utilise une vue tamponnée)
        ob_start();
        extract($data);
        include 'app/views/comptabilite/rapport_pdf_template.php';
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 4. Sortie du fichier
        $dompdf->stream("Rapport_Financier_".date('Y-m-d').".pdf", ["Attachment" => true]);
    }
    /**
     * Générer un rapport
     */
    public function genererRapport() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=rapports');
            return;
        }
        
        $format = $_POST['format'] ?? 'pdf';
        
        $dateDebut = $_POST['date_debut'] ?? date('Y-m-01');
        $dateFin = $_POST['date_fin'] ?? date('Y-m-d');
        $faculteId = $_POST['faculte_id'] ?? null;
        $typeFraisId = $_POST['type_frais_id'] ?? null;
        
        $paiements = $this->comptabiliteModel->generateReport($dateDebut, $dateFin, $faculteId, $typeFraisId);
        
        $filters = [
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
            'faculte_id' => $faculteId,
            'type_frais_id' => $typeFraisId
        ];
        
        if ($format === 'pdf') {
            require_once 'app/helpers/PDFGenerator.php';
            $pdf = new PDFGenerator();
            $pdf->generateRapportGlobal($paiements, $filters);
        } else {
            require_once 'app/helpers/ExcelGenerator.php';
            $excel = new ExcelGenerator();
            $excel->generateRapportGlobal($paiements, $filters)->download();
        }
    }
    
    /**
     * Obtenir les données pour le rapport global (pour visualisation dans modal)
     */
    public function getRapportData() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Méthode non autorisée'], 405);
        }
        
        $dateDebut = $_POST['date_debut'] ?? date('Y-m-01');
        $dateFin = $_POST['date_fin'] ?? date('Y-m-d');
        $faculteId = $_POST['faculte_id'] ?? null;
        $typeFraisId = $_POST['type_frais_id'] ?? null;
        
        $paiements = $this->comptabiliteModel->generateReport($dateDebut, $dateFin, $faculteId, $typeFraisId);
        
        // Calculer les statistiques
        $stats = [
            'total' => count($paiements),
            'montant_total' => array_sum(array_column($paiements, 'montant')),
            'valides' => count(array_filter($paiements, function($p) { return $p['statut'] === 'valide'; })),
            'en_attente' => count(array_filter($paiements, function($p) { return $p['statut'] === 'en_attente'; })),
            'rejetes' => count(array_filter($paiements, function($p) { return $p['statut'] === 'rejete'; }))
        ];
        
        $this->json([
            'success' => true,
            'paiements' => $paiements,
            'stats' => $stats
        ]);
    }
    
    /**
     * Obtenir les données pour le rapport mensuel (pour visualisation dans modal)
     */
    public function getRapportMensuelData() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Méthode non autorisée'], 405);
        }
        
        $mois = $_POST['mois'] ?? date('Y-m');
        $faculteId = $_POST['faculte_id'] ?? null;
        
        $paiements = $this->comptabiliteModel->generateRapportMensuel($mois, $faculteId);
        
        // Calculer les statistiques
        $stats = [
            'total' => count($paiements),
            'montant_total' => array_sum(array_column($paiements, 'montant')),
            'valides' => count(array_filter($paiements, function($p) { return $p['statut'] === 'valide'; })),
            'en_attente' => count(array_filter($paiements, function($p) { return $p['statut'] === 'en_attente'; })),
            'rejetes' => count(array_filter($paiements, function($p) { return $p['statut'] === 'rejete'; }))
        ];
        
        $this->json([
            'success' => true,
            'paiements' => $paiements,
            'stats' => $stats
        ]);
    }
    
    /**
     * Obtenir les données pour le rapport annuel (pour visualisation dans modal)
     */
    public function getRapportAnnuelData() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Méthode non autorisée'], 405);
        }
        
        $annee = $_POST['annee'] ?? date('Y');
        $faculteId = $_POST['faculte_id'] ?? null;
        
        $paiements = $this->comptabiliteModel->generateRapportAnnuel($annee, $faculteId);
        
        // Calculer les statistiques
        $stats = [
            'total' => count($paiements),
            'montant_total' => array_sum(array_column($paiements, 'montant')),
            'valides' => count(array_filter($paiements, function($p) { return $p['statut'] === 'valide'; })),
            'en_attente' => count(array_filter($paiements, function($p) { return $p['statut'] === 'en_attente'; })),
            'rejetes' => count(array_filter($paiements, function($p) { return $p['statut'] === 'rejete'; }))
        ];
        
        $this->json([
            'success' => true,
            'paiements' => $paiements,
            'stats' => $stats
        ]);
    }
    
    /**
     * Exporter les paiements d'un étudiant
     */
    public function exporterEtudiant() {
        $matricule = $this->sanitize($_GET['matricule'] ?? '');
        $format = $_GET['format'] ?? 'pdf';
        
        if (empty($matricule)) {
            $this->setFlash('danger', 'Matricule requis.');
            $this->redirect('index.php?controller=comptabilite&action=recherche');
        }
        
        $etudiants = $this->etudiantModel->searchByMatricule($matricule);
        
        if (empty($etudiants)) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=recherche');
        }
        
        $etudiant = $etudiants[0];
        $paiements = $this->comptabiliteModel->searchEtudiantPaiements($matricule);
        
        if ($format === 'pdf') {
            require_once 'app/helpers/PDFGenerator.php';
            $pdf = new PDFGenerator();
            $pdf->generateRapportEtudiant($etudiant, $paiements);
        } else {
            require_once 'app/helpers/ExcelGenerator.php';
            $excel = new ExcelGenerator();
            $excel->generateRapportEtudiant($etudiant, $paiements);
        }
    }
    
    /**
     * Profil comptabilité
     */
    public function profil() {
        $comptable = $this->comptabiliteModel->findById($_SESSION['user_id']);
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? '')
            ];
             
            if (!empty($_POST['mot_de_passe'])) {
                if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
                    $error = "Les mots de passe ne correspondent pas.";
                } else {
                    $data['mot_de_passe'] = $_POST['mot_de_passe'];
                }
            }
             
            if (!$error) {
                if ($this->comptabiliteModel->updateProfile($_SESSION['user_id'], $data)) {
                    $_SESSION['user_name'] = $data['nom'];
                    $this->setFlash('success', 'Profil mis à jour avec succès.');
                    $this->redirect('index.php?controller=comptabilite&action=profil');
                } else {
                    $error = "Erreur lors de la mise à jour.";
                }
            }
        }
         
        $this->view('comptabilite/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'comptable' => $comptable,
            'error' => $error,
            'controller' => 'comptabilite',
            'action' => 'profil'
        ]);
    }

    /**
     * Mettre à jour le profil
     */
    public function updateProfil() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=profil');
        }

        $comptable = $this->comptabiliteModel->findById($_SESSION['user_id']);
        $error = null;
        $success = null;

        $data = [
            'nom' => $this->sanitize($_POST['nom'] ?? ''),
            'email' => $this->sanitize($_POST['email'] ?? ''),
            'telephone' => $this->sanitize($_POST['telephone'] ?? ''),
            'description' => $this->sanitize($_POST['description'] ?? '')
        ];

        if (empty($data['nom'])) {
            $error = "Le nom est obligatoire.";
        }

        if (empty($data['email'])) {
            $error = "L'email est obligatoire.";
        }

        if (!$error) {
            if ($this->comptabiliteModel->updateProfile($_SESSION['user_id'], $data)) {
                $_SESSION['user_name'] = $data['nom'];
                $this->setFlash('success', 'Profil mis à jour avec succès.');
                $this->redirect('index.php?controller=comptabilite&action=profil');
            } else {
                $error = "Erreur lors de la mise à jour du profil.";
            }
        }

        $this->view('comptabilite/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'comptable' => $comptable,
            'error' => $error,
            'success' => $success,
            'controller' => 'comptabilite',
            'action' => 'profil'
        ]);
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=profil');
        }

        $comptable = $this->comptabiliteModel->findById($_SESSION['user_id']);
        $error = null;
        $success = null;

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword)) {
            $error = "Le mot de passe actuel est obligatoire.";
        }

        if (empty($newPassword)) {
            $error = "Le nouveau mot de passe est obligatoire.";
        }

        if ($newPassword !== $confirmPassword) {
            $error = "Les nouveaux mots de passe ne correspondent pas.";
        }

        if (!$error) {
            if ($this->comptabiliteModel->verifyPassword($_SESSION['user_id'], $currentPassword)) {
                if ($this->comptabiliteModel->updatePassword($_SESSION['user_id'], $newPassword)) {
                    $this->setFlash('success', 'Mot de passe mis à jour avec succès.');
                    $this->redirect('index.php?controller=comptabilite&action=profil');
                } else {
                    $error = "Erreur lors de la mise à jour du mot de passe.";
                }
            } else {
                $error = "Le mot de passe actuel est incorrect.";
            }
        }

        $this->view('comptabilite/profil', [
            'pageTitle' => 'Mon Profil',
            'showNavbar' => true,
            'comptable' => $comptable,
            'error' => $error,
            'success' => $success,
            'controller' => 'comptabilite',
            'action' => 'profil'
        ]);
    }
    
    /**
     * Vue d'ensemble globale des paiements
     */
    public function vueGlobale() {
        // Statistiques globales
        $stats = $this->comptabiliteModel->getGlobalStatistics();
        
        // Tous les paiements avec filtres
        $filters = [
            'statut' => $_GET['statut'] ?? '',
            'faculte_id' => $_GET['faculte_id'] ?? '',
            'matricule' => $_GET['matricule'] ?? '',
            'date_debut' => $_GET['date_debut'] ?? '',
            'date_fin' => $_GET['date_fin'] ?? ''
        ];
        
        $paiements = $this->paiementModel->getAllPaiements(array_filter($filters));
        
        // Paiements rejetés par les facultés (en attente d'examen)
        $paiementsRejetes = $this->getPaiementsRejetes();
        
        // Statistiques mensuelles
        $statsMensuelles = $this->getStatsMensuelles();
        
        // Facultés
        $facultes = $this->faculteModel->getActive();
        
        $this->view('comptabilite/vue_globale', [
            'pageTitle' => 'Vue d\'ensemble des Paiements',
            'showNavbar' => true,
            'stats' => $stats,
            'paiements' => $paiements,
            'paiementsRejetes' => $paiementsRejetes,
            'statsMensuelles' => $statsMensuelles,
            'facultes' => $facultes,
            'filters' => $filters,
            'controller' => 'comptabilite',
            'action' => 'vueGlobale'
        ]);
    }
    
    /**
     * Traiter un paiement rejeté par la faculté
     */
    public function traiterPaiementRejete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=vueGlobale');
        }
        
        $id = intval($_POST['id'] ?? 0);
        $action = $_POST['action'] ?? '';
        $motif = $this->sanitize($_POST['motif'] ?? '');
        
        $paiement = $this->paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->setFlash('danger', 'Paiement non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=vueGlobale');
        }
        
        // Vérifier que le paiement est de type "Frais Académiques" (code ACAD)
        // La comptabilité ne peut traiter que ce type de paiement
        if (!isset($paiement['type_frais_code']) || $paiement['type_frais_code'] !== 'ACAD') {
            $this->setFlash('danger', 'Vous ne pouvez traiter que les paiements de type "Frais Académiques". Les autres paiements doivent être validés par les facultés.');
            $this->redirect('index.php?controller=comptabilite&action=vueGlobale');
            return;
        }
        
        $comptabiliteId = $_SESSION['user_id'];
        
        if ($action === 'valider') {
            $this->paiementModel->validateByComptabilite($id, $comptabiliteId, 'valide');
            $this->paiementModel->archive($id);
            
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
                $this->redirect('index.php?controller=comptabilite&action=vueGlobale');
            }
            
            $this->paiementModel->validateByComptabilite($id, $comptabiliteId, 'rejete', $motif);
            
            // Notifier l'étudiant (avec email)
            $this->notificationModel->notifyPaymentRejected(
                $paiement['etudiant_id'],
                $id,
                $paiement['type_frais_nom'],
                $motif
            );
            
            $this->setFlash('warning', 'Paiement rejeté définitivement. L\'étudiant a été notifié par email.');
        }
        
        $this->redirect('index.php?controller=comptabilite&action=vueGlobale');
    }
    
    /**
     * Générer un rapport mensuel
     */
    public function rapportMensuel() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=rapports');
            return;
        }
        
        $mois = $_POST['mois'] ?? date('Y-m');
        $faculteId = $_POST['faculte_id'] ?? null;
        
        $paiements = $this->comptabiliteModel->generateRapportMensuel($mois, $faculteId);
        
        // Générer PDF
        require_once 'app/helpers/PDFGenerator.php';
        $pdf = new PDFGenerator();
        $pdf->generateRapportMensuel($paiements, $mois, $faculteId);
    }
    
    /**
     * Générer un rapport annuel
     */
    public function rapportAnnuel() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=rapports');
            return;
        }
        
        $annee = $_POST['annee'] ?? date('Y');
        $faculteId = $_POST['faculte_id'] ?? null;
        
        $paiements = $this->comptabiliteModel->generateRapportAnnuel($annee, $faculteId);
        
        // Générer PDF
        require_once 'app/helpers/PDFGenerator.php';
        $pdf = new PDFGenerator();
        $pdf->generateRapportAnnuel($paiements, $annee, $faculteId);
    }
    
    /**
     * Rechercher un étudiant (version améliorée)
     */
    public function rechercheAvancee() {
        $matricule = $this->sanitize($_GET['matricule'] ?? '');
        $etudiant = null;
        $historiqueComplet = [];
        
        if (!empty($matricule)) {
            $etudiants = $this->etudiantModel->searchByMatricule($matricule);
            
            if (!empty($etudiants)) {
                $etudiant = $etudiants[0];
                $historiqueComplet = $this->getHistoriqueCompletEtudiant($etudiant['id']);
            }
        }
        
        $this->view('comptabilite/recherche_avancee', [
            'pageTitle' => 'Recherche Étudiant Avancée',
            'showNavbar' => true,
            'matricule' => $matricule,
            'etudiant' => $etudiant,
            'historiqueComplet' => $historiqueComplet,
            'controller' => 'comptabilite',
            'action' => 'rechercheAvancee'
        ]);
    }
    
    /**
     * Exporter l'historique complet d'un étudiant en PDF
     */
    public function exporterHistoriqueEtudiant() {
        $matricule = $this->sanitize($_GET['matricule'] ?? '');
        
        if (empty($matricule)) {
            $this->setFlash('danger', 'Matricule requis.');
            $this->redirect('index.php?controller=comptabilite&action=recherche');
        }
        
        $etudiants = $this->etudiantModel->searchByMatricule($matricule);
        
        if (empty($etudiants)) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=recherche');
        }
        
        $etudiant = $etudiants[0];
        $historiqueComplet = $this->getHistoriqueCompletEtudiant($etudiant['id']);
        
        // Générer PDF
        require_once 'app/helpers/PDFGenerator.php';
        $pdf = new PDFGenerator();
        $pdf->generateHistoriqueCompletEtudiant($etudiant, $historiqueComplet);
    }
    
    /**
     * Envoyer l'historique par email
     */
    public function envoyerHistoriqueParEmail() {
        $matricule = $this->sanitize($_POST['matricule'] ?? '');
        $email = $this->sanitize($_POST['email'] ?? '');
        
        if (empty($matricule) || empty($email)) {
            $this->setFlash('danger', 'Matricule et email requis.');
            $this->redirect('index.php?controller=comptabilite&action=recherche');
        }
        
        $etudiants = $this->etudiantModel->searchByMatricule($matricule);
        
        if (empty($etudiants)) {
            $this->setFlash('danger', 'Étudiant non trouvé.');
            $this->redirect('index.php?controller=comptabilite&action=recherche');
        }
        
        $etudiant = $etudiants[0];
        $historiqueComplet = $this->getHistoriqueCompletEtudiant($etudiant['id']);
        
        // Générer PDF temporaire
        $pdfPath = $this->generateHistoriquePDF($etudiant, $historiqueComplet);
        
        // Envoyer email
        if ($this->sendEmailWithAttachment($email, $etudiant, $historiqueComplet, $pdfPath)) {
            $this->setFlash('success', 'Historique envoyé par email avec succès.');
        } else {
            $this->setFlash('danger', 'Erreur lors de l\'envoi de l\'email.');
        }
        
        // Supprimer le PDF temporaire
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }
        
        $this->redirect('index.php?controller=comptabilite&action=recherche');
    }
    
    // Méthodes helper privées
    
    /**
     * Obtenir les statistiques par faculté
     */
    private function getStatsParFaculte() {
        $sql = "SELECT f.sigle, f.nom,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN p.statut = 'valide' THEN 1 ELSE 0 END) as valide,
                    SUM(CASE WHEN p.statut = 'rejete' THEN 1 ELSE 0 END) as rejete
                FROM facultes f
                LEFT JOIN etudiants e ON f.id = e.faculte_id
                LEFT JOIN paiements p ON e.id = p.etudiant_id
                WHERE f.est_valide = 1
                GROUP BY f.id
                ORDER BY valide DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir l'évolution des paiements
     */
    private function getEvolutionPaiements() {
        $sql = "SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as mois,
                    SUM(CASE WHEN statut = 'valide' THEN montant ELSE 0 END) as total
                FROM paiements
                WHERE statut = 'valide'
                AND created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY mois";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les paiements rejetés par les facultés
     */
    private function getPaiementsRejetes() {
        $sql = "SELECT p.*, 
                       e.matricule, e.nom_complet as etudiant_nom, e.email as etudiant_email,
                       f.nom as faculte_nom, f.sigle as faculte_sigle,
                       tf.nom as type_frais_nom
                FROM paiements p
                LEFT JOIN etudiants e ON p.etudiant_id = e.id
                LEFT JOIN facultes f ON e.faculte_id = f.id
                LEFT JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
                LEFT JOIN types_frais tf ON fp.type_frais_id = tf.id
                WHERE p.statut = 'rejete'
                AND p.valide_par_faculte = 1
                AND p.valide_par_comptabilite = 0
                ORDER BY p.date_validation_faculte DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les statistiques mensuelles
     */
    private function getStatsMensuelles() {
        $sql = "SELECT 
                    YEAR(created_at) as annee,
                    MONTH(created_at) as mois,
                    MONTHNAME(created_at) as mois_nom,
                    COUNT(*) as total_paiements,
                    SUM(CASE WHEN statut = 'valide' THEN montant ELSE 0 END) as montant_valide,
                    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as nb_valides
                FROM paiements
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                GROUP BY YEAR(created_at), MONTH(created_at)
                ORDER BY annee DESC, mois DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les statistiques par type de frais
     */
    private function getStatsParTypeFrais() {
        $sql = "SELECT tf.nom as type_frais_nom, tf.id as type_frais_id,
                    COUNT(p.id) as total_paiements,
                    SUM(CASE WHEN p.statut = 'valide' THEN 1 ELSE 0 END) as valides,
                    SUM(CASE WHEN p.statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN p.statut = 'rejete' THEN 1 ELSE 0 END) as rejetes,
                    SUM(CASE WHEN p.statut = 'valide' THEN p.montant ELSE 0 END) as montant_total
                FROM types_frais tf
                LEFT JOIN frais_promotion fp ON tf.id = fp.type_frais_id
                LEFT JOIN paiements p ON fp.id = p.frais_promotion_id
                WHERE tf.est_actif = 1
                GROUP BY tf.id, tf.nom
                ORDER BY montant_total DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir le taux de validation
     */
    private function getTauxValidation() {
        $sql = "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = 'valide' THEN 1 ELSE 0 END) as valides,
                    SUM(CASE WHEN statut = 'rejete' THEN 1 ELSE 0 END) as rejetes,
                    SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente
                FROM paiements";
        
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        
        if ($result['total'] > 0) {
            $result['taux_validation'] = round(($result['valides'] / $result['total']) * 100, 2);
            $result['taux_rejet'] = round(($result['rejetes'] / $result['total']) * 100, 2);
        } else {
            $result['taux_validation'] = 0;
            $result['taux_rejet'] = 0;
        }
        
        return $result;
    }
    
    /**
     * Obtenir l'historique complet d'un étudiant
     */
    private function getHistoriqueCompletEtudiant($etudiantId) {
        try {
            require_once 'app/models/HistoriqueEtudiant.php';
            $historiqueModel = new HistoriqueEtudiant();
            
            // Obtenir l'historique de base
            $historique = $historiqueModel->getHistoriqueComplet($etudiantId);
            
            // Enrichir avec les paiements de chaque période
            foreach ($historique as &$h) {
                $paiements = $historiqueModel->getPaiementsParHistorique($h['id']);
                
                // Préparer les statistiques pour la vue
                $h['nb_paiements_valides'] = $h['nombre_paiements_valides'] ?? 0;
                $h['nb_paiements_en_attente'] = $h['nombre_paiements_en_attente'] ?? 0;
                $h['nb_paiements_rejetes'] = $h['nombre_paiements_rejetes'] ?? 0;
                $h['montant_total_paye'] = $h['total_paye'] ?? 0;
                $h['date_inscription'] = $h['date_debut_inscription'] ?? $h['created_at'];
                $h['date_fin'] = $h['date_fin_inscription'] ?? null;
                
                // Ajouter les paiements détaillés
                $h['paiements'] = $paiements;
            }
            
            error_log("Historique complet récupéré pour étudiant ID: " . $etudiantId . ", nombre d'inscriptions: " . count($historique));
            
            return $historique;
        } catch (Exception $e) {
            error_log("Erreur dans getHistoriqueCompletEtudiant pour étudiant ID " . $etudiantId . ": " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Générer un PDF temporaire de l'historique
     */
    private function generateHistoriquePDF($etudiant, $historiqueComplet) {
        require_once 'app/helpers/PDFGenerator.php';
        $pdf = new PDFGenerator();
        return $pdf->generateHistoriqueCompletEtudiant($etudiant, $historiqueComplet, true);
    }
    
    /**
     * Envoyer un email avec pièce jointe
     */
    private function sendEmailWithAttachment($email, $etudiant, $historiqueComplet, $pdfPath) {
        // Implémentation de l'envoi d'email
        // Pour l'instant, on utilise une méthode simple
        $to = $email;
        $subject = "Historique des paiements - " . $etudiant['nom_complet'];
        $message = "Cher/Che " . $etudiant['nom_complet'] . ",\n\nVeuillez trouver en pièce jointe votre historique complet des paiements.\n\nCordialement,\nComptabilité ULPGL";

        $headers = "From: comptabilite@ulpgl.ac.cd\r\n";
        $headers .= "Content-Type: multipart/mixed; boundary=\"boundary\"\r\n";

        // Lecture du PDF
        $file = chunk_split(base64_encode(file_get_contents($pdfPath)));

        $body = "--boundary\r\n";
        $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $body .= $message . "\r\n";
        $body .= "--boundary\r\n";
        $body .= "Content-Type: application/pdf; name=\"historique_paiements.pdf\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"historique_paiements.pdf\"\r\n\r\n";
        $body .= $file . "\r\n";
        $body .= "--boundary--";

        return mail($to, $subject, $body, $headers);
    }

    /**
     * Rechercher les transactions validées
     */
    public function transactionsValidees() {
        // Récupérer les filtres de recherche
        $filters = [
            'numero_transaction' => $this->sanitize($_GET['numero_transaction'] ?? ''),
            'numero_recu' => $this->sanitize($_GET['numero_recu'] ?? ''),
            'matricule' => $this->sanitize($_GET['matricule'] ?? '')
        ];

        // Récupérer les transactions validées
        $transactions = $this->paiementModel->getTransactionsValidees($filters);

        $this->view('comptabilite/transactions_validees', [
            'pageTitle' => 'Transactions Validées',
            'showNavbar' => true,
            'transactions' => $transactions,
            'filters' => $filters,
            'controller' => 'comptabilite',
            'action' => 'transactionsValidees'
        ]);
    }
    
    /**
     * Afficher les frais configurés par les facultés
     */
    public function fraisFacultes() {
        // Récupérer les filtres
        $anneeAcademiqueId = isset($_GET['annee_id']) ? intval($_GET['annee_id']) : null;
        $faculteId = isset($_GET['faculte_id']) ? intval($_GET['faculte_id']) : null;
        $filiereId = isset($_GET['filiere_id']) ? intval($_GET['filiere_id']) : null;
        
        // Récupérer l'année académique active par défaut
        $anneeActive = $this->anneeModel->getActive();
        if (!$anneeAcademiqueId && $anneeActive) {
            $anneeAcademiqueId = $anneeActive['id'];
        }
        
        // Récupérer toutes les années académiques
        $annees = $this->anneeModel->getAll();
        
        // Récupérer toutes les facultés actives
        $facultes = $this->faculteModel->getActive();
        
        // Récupérer les filières si une faculté est sélectionnée
        $filieres = [];
        if ($faculteId) {
            $filieres = $this->fraisModel->getFilieresWithFrais($faculteId, $anneeAcademiqueId);
        }
        
        // Récupérer les promotions si une filière est sélectionnée
        $promotions = [];
        if ($filiereId) {
            $promotions = $this->fraisModel->getPromotionsWithFrais($filiereId, $anneeAcademiqueId);
        }
        
        // Récupérer les statistiques par faculté
        $statsFacultes = $this->fraisModel->getStatsByFaculte($anneeAcademiqueId);
        
        // Récupérer tous les frais avec les filtres
        $frais = $this->fraisModel->getAllFacultesFrais($anneeAcademiqueId, $faculteId, $filiereId);
        
        // Organiser les frais par faculté > filière > promotion
        $fraisOrganises = [];
        foreach ($frais as $f) {
            $faculteNom = $f['faculte_nom'] ?? 'Inconnue';
            $filiereNom = $f['filiere_nom'] ?? 'Inconnue';
            $promotionNom = $f['promotion_nom'] ?? 'Inconnue';
            
            if (!isset($fraisOrganises[$faculteNom])) {
                $fraisOrganises[$faculteNom] = [
                    'sigle' => $f['faculte_sigle'],
                    'filieres' => []
                ];
            }
            
            if (!isset($fraisOrganises[$faculteNom]['filieres'][$filiereNom])) {
                $fraisOrganises[$faculteNom]['filieres'][$filiereNom] = [
                    'promotions' => []
                ];
            }
            
            if (!isset($fraisOrganises[$faculteNom]['filieres'][$filiereNom]['promotions'][$promotionNom])) {
                $fraisOrganises[$faculteNom]['filieres'][$filiereNom]['promotions'][$promotionNom] = [
                    'niveau' => $f['niveau'],
                    'frais' => []
                ];
            }
            
            $fraisOrganises[$faculteNom]['filieres'][$filiereNom]['promotions'][$promotionNom]['frais'][] = $f;
        }
        
        $this->view('comptabilite/frais_facultes', [
            'pageTitle' => 'Frais des Facultés',
            'showNavbar' => true,
            'frais' => $frais,
            'fraisOrganises' => $fraisOrganises,
            'statsFacultes' => $statsFacultes,
            'annees' => $annees,
            'anneeActive' => $anneeActive,
            'anneeAcademiqueId' => $anneeAcademiqueId,
            'facultes' => $facultes,
            'faculteId' => $faculteId,
            'filieres' => $filieres,
            'filiereId' => $filiereId,
            'promotions' => $promotions,
            'controller' => 'comptabilite',
            'action' => 'fraisFacultes'
        ]);
    }
    
    /**
     * Configurer les frais pour les promotions
     */
    public function configurerFrais() {
        // Récupérer les filtres
        $anneeAcademiqueId = isset($_GET['annee_id']) ? intval($_GET['annee_id']) : null;
        $faculteId = isset($_GET['faculte_id']) ? intval($_GET['faculte_id']) : null;
        $filiereId = isset($_GET['filiere_id']) ? intval($_GET['filiere_id']) : null;
        $promotionId = isset($_GET['promotion_id']) ? intval($_GET['promotion_id']) : null;
        
        // Récupérer l'année académique active par défaut
        $anneeActive = $this->anneeModel->getActive();
        if (!$anneeAcademiqueId && $anneeActive) {
            $anneeAcademiqueId = $anneeActive['id'];
        }
        
        // Récupérer toutes les années académiques
        $annees = $this->anneeModel->getAll();
        
        // Récupérer toutes les facultés actives
        $facultes = $this->faculteModel->getActive();
        
        // Récupérer toutes les filières
        $allFilieres = $this->fraisModel->getAllFilieres();
        
        // Récupérer les filières filtrées par faculté
        $filieres = [];
        if ($faculteId) {
            $filieres = array_filter($allFilieres, function($f) use ($faculteId) {
                return $f['faculte_id'] == $faculteId;
            });
        }
        
        // Récupérer toutes les promotions
        $allPromotions = $this->fraisModel->getAllPromotions();
        
        // Récupérer les promotions filtrées par filière
        $promotions = [];
        if ($filiereId) {
            $promotions = array_filter($allPromotions, function($p) use ($filiereId) {
                return $p['filiere_id'] == $filiereId;
            });
        }
        
        // Récupérer les types de frais
        $typesFrais = $this->fraisModel->getAllTypesFrais();
        
        // Récupérer les frais existants pour la combinaison sélectionnée
        $fraisExistants = [];
        if ($promotionId && $anneeAcademiqueId) {
            $fraisExistants = $this->fraisModel->getByPromotion($promotionId, $anneeAcademiqueId);
        }
        
        // Traitement du formulaire
        $error = null;
        $success = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'save') {
                $promotionId = intval($_POST['promotion_id'] ?? 0);
                $typeFraisId = intval($_POST['type_frais_id'] ?? 0);
                $anneeId = intval($_POST['annee_academique_id'] ?? 0);
                $montant = floatval($_POST['montant'] ?? 0);
                $nombreTranches = intval($_POST['nombre_tranches'] ?? 1);
                $dateLimite = !empty($_POST['date_limite']) ? $_POST['date_limite'] : null;
                $description = $this->sanitize($_POST['description'] ?? '');
                
                if (empty($promotionId) || empty($typeFraisId) || empty($anneeId) || $montant <= 0) {
                    $error = "Veuillez remplir tous les champs obligatoires.";
                } else {
                    $data = [
                        'promotion_id' => $promotionId,
                        'type_frais_id' => $typeFraisId,
                        'annee_academique_id' => $anneeId,
                        'montant' => $montant,
                        'nombre_tranches' => $nombreTranches,
                        'date_limite' => $dateLimite,
                        'description' => $description,
                        'est_actif' => 1
                    ];
                    
                    if ($this->fraisModel->createOrUpdate($data)) {
                        $success = "Frais enregistré avec succès.";
                        // Recharger les frais existants
                        $fraisExistants = $this->fraisModel->getByPromotion($promotionId, $anneeAcademiqueId);
                    } else {
                        $error = "Erreur lors de l'enregistrement du frais.";
                    }
                }
            } elseif ($action === 'delete') {
                $fraisId = intval($_POST['frais_id'] ?? 0);
                if ($fraisId > 0) {
                    if ($this->fraisModel->delete($fraisId)) {
                        $success = "Frais supprimé avec succès.";
                        // Recharger les frais existants
                        if ($promotionId && $anneeAcademiqueId) {
                            $fraisExistants = $this->fraisModel->getByPromotion($promotionId, $anneeAcademiqueId);
                        }
                    } else {
                        $error = "Erreur lors de la suppression du frais.";
                    }
                }
            }
        }
        
        $this->view('comptabilite/configurer_frais', [
            'pageTitle' => 'Configuration des Frais',
            'showNavbar' => true,
            'annees' => $annees,
            'anneeActive' => $anneeActive,
            'anneeAcademiqueId' => $anneeAcademiqueId,
            'facultes' => $facultes,
            'faculteId' => $faculteId,
            'allFilieres' => $allFilieres,
            'filieres' => $filieres,
            'filiereId' => $filiereId,
            'allPromotions' => $allPromotions,
            'promotions' => $promotions,
            'promotionId' => $promotionId,
            'typesFrais' => $typesFrais,
            'fraisExistants' => $fraisExistants,
            'error' => $error,
            'success' => $success,
            'controller' => 'comptabilite',
            'action' => 'configurerFrais'
        ]);
    }
    
    /**
     * Supprimer un frais (méthode accessible en GET pour simplification)
     */
    public function supprimerFrais() {
        $id = intval($_GET['id'] ?? 0);
        $anneeId = isset($_GET['annee_id']) ? intval($_GET['annee_id']) : null;
        $faculteId = isset($_GET['faculte_id']) ? intval($_GET['faculte_id']) : null;
        $filiereId = isset($_GET['filiere_id']) ? intval($_GET['filiere_id']) : null;
        $promotionId = isset($_GET['promotion_id']) ? intval($_GET['promotion_id']) : null;
        
        if ($id > 0) {
            if ($this->fraisModel->delete($id)) {
                $this->setFlash('success', 'Frais supprimé avec succès.');
            } else {
                $this->setFlash('danger', 'Erreur lors de la suppression du frais.');
            }
        }
        
        // Rediriger vers la page de configuration avec les paramètres
        $params = [];
        if ($anneeId) $params['annee_id'] = $anneeId;
        if ($faculteId) $params['faculte_id'] = $faculteId;
        if ($filiereId) $params['filiere_id'] = $filiereId;
        if ($promotionId) $params['promotion_id'] = $promotionId;
        
        $query = http_build_query($params);
        $this->redirect('index.php?controller=comptabilite&action=configurerFrais' . ($query ? '&' . $query : ''));
    }
    
    /**
     * Page de réconciliation comptable
     */
    public function reconciliation() {
        $this->view('comptabilite/reconciliation', [
            'pageTitle' => 'Réconciliation Comptable',
            'showNavbar' => true,
            'controller' => 'comptabilite',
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
     * Traiter l'importation et la réconciliation
     */
    public function processReconciliation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
        }
        
        if (!isset($_FILES['fichier_comptable']) || $_FILES['fichier_comptable']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('danger', 'Veuillez sélectionner un fichier valide.');
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
        }
        
        try {
            $uploadDir = 'uploads/imports/';
            $fileName = 'reconciliation_' . date('YmdHis') . '_' . basename($_FILES['fichier_comptable']['name']);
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
            
            $paiementsEnAttente = $this->paiementModel->getAllPaiements([
                'statut' => 'en_attente',
                'type_frais_code' => 'ACAD'
            ]);
            
            error_log('Paiements en attente: ' . count($paiementsEnAttente));
            
            $results = $importer->reconciliate($transactions, $paiementsEnAttente);
            
            $stats = $importer->calculateStatistics($results);
            
            $_SESSION['reconciliation_results'] = $results;
            $_SESSION['reconciliation_stats'] = $stats;
            $_SESSION['reconciliation_file'] = $filePath;
            
            $this->setFlash('success', 'Réconciliation effectuée avec succès. ' . 
                          $stats['correspondances'] . ' correspondances trouvées sur ' . 
                          $stats['total_transactions'] . ' transactions.');
            
            $this->redirect('index.php?controller=comptabilite&action=reconciliationResults');
            
        } catch (Exception $e) {
            $this->setFlash('danger', 'Erreur: ' . $e->getMessage());
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
        }
    }
    
    /**
     * Afficher les résultats de la réconciliation
     */
    public function reconciliationResults() {
        if (!isset($_SESSION['reconciliation_results'])) {
            $this->setFlash('warning', 'Aucune réconciliation effectuée.');
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
        }
        
        $results = $_SESSION['reconciliation_results'];
        $stats = $_SESSION['reconciliation_stats'];
        
        $this->view('comptabilite/reconciliation_results', [
            'pageTitle' => 'Résultats de Réconciliation',
            'showNavbar' => true,
            'results' => $results,
            'stats' => $stats,
            'controller' => 'comptabilite',
            'action' => 'reconciliation'
        ]);
    }
    
    /**
     * Valider les correspondances trouvées
     */
    public function validateCorrespondances() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
        }
        
        if (!isset($_SESSION['reconciliation_results'])) {
            $this->setFlash('warning', 'Aucune réconciliation à valider.');
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
        }
        
        $results = $_SESSION['reconciliation_results'];
        $comptabiliteId = $_SESSION['user_id'];
        $valides = 0;
        
        foreach ($results['correspondances'] as $item) {
            $paiementId = $item['paiement']['id'];
            
            try {
                $this->paiementModel->validateByComptabilite($paiementId, $comptabiliteId, 'valide');
                $this->paiementModel->archive($paiementId);
                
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
        $this->redirect('index.php?controller=comptabilite&action=paiements');
    }
    
    /**
     * Exporter les résultats de réconciliation
     */
    public function exportReconciliation() {
        if (!isset($_SESSION['reconciliation_results'])) {
            $this->setFlash('warning', 'Aucune réconciliation à exporter.');
            $this->redirect('index.php?controller=comptabilite&action=reconciliation');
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
            $this->redirect('index.php?controller=comptabilite&action=reconciliationResults');
        }
    }
}
