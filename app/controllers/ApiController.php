<?php
/**
 * Contrôleur API
 * UPay - ULPGL Goma
 * 
 * Fournit des endpoints JSON pour les requêtes AJAX
 */

require_once 'app/core/Controller.php';
require_once 'app/models/Faculte.php';
require_once 'app/models/Notification.php';

class ApiController extends Controller {
    
    private $faculteModel;
    private $notificationModel;
    
    public function __construct() {
        parent::__construct();
        $this->faculteModel = new Faculte();
        $this->notificationModel = new Notification();
    }
    
    /**
     * Obtenir les filières d'une faculté
     */
    public function filieres() {
        $faculteId = intval($_GET['faculte_id'] ?? 0);
        
        if (!$faculteId) {
            $this->json([]);
            return;
        }
        
        $filieres = $this->faculteModel->getFilieres($faculteId);
        $this->json($filieres);
    }
    
    /**
     * Obtenir les promotions d'une filière
     */
    public function promotions() {
        $filiereId = intval($_GET['filiere_id'] ?? 0);
        
        if (!$filiereId) {
            $this->json([]);
            return;
        }
        
        $promotions = $this->faculteModel->getPromotions($filiereId);
        $this->json($promotions);
    }
    
    /**
     * Obtenir les notifications non lues
     */
    public function getUnread() {
        if (!$this->isLoggedIn()) {
            $this->json(['count' => 0, 'notifications' => []]);
            return;
        }
        
        $type = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        $notifications = $this->notificationModel->getUnread($type, $userId);
        $count = count($notifications);
        
        // Formater les dates
        foreach ($notifications as &$notif) {
            $notif['created_at'] = $this->formatTimeAgo($notif['created_at']);
        }
        
        $this->json([
            'count' => $count,
            'notifications' => array_slice($notifications, 0, 5)
        ]);
    }
    
    /**
     * Marquer une notification comme lue
     */
    public function markAsRead() {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false], 401);
            return;
        }
        
        $id = intval($_POST['id'] ?? 0);
        
        if ($id && $this->notificationModel->markAsRead($id)) {
            $this->json(['success' => true]);
        } else {
            $this->json(['success' => false], 400);
        }
    }
    
    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead() {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false], 401);
            return;
        }
        
        $type = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        if ($this->notificationModel->markAllAsRead($type, $userId)) {
            $this->json(['success' => true]);
        } else {
            $this->json(['success' => false], 400);
        }
    }
    
    /**
     * Analyser un bordereau
     */
    public function analyzeBordereau() {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false, 'message' => 'Non autorisé'], 401);
            return;
        }
        
        $id = intval($_GET['id'] ?? 0);
        
        if (!$id) {
            $this->json(['success' => false, 'message' => 'ID invalide'], 400);
            return;
        }
        
        require_once 'app/models/Paiement.php';
        $paiementModel = new Paiement();
        $paiement = $paiementModel->findById($id);
        
        if (!$paiement) {
            $this->json(['success' => false, 'message' => 'Paiement non trouvé'], 404);
            return;
        }
        
        require_once 'app/helpers/FraudDetector.php';
        $detector = new FraudDetector();
        $analysis = $detector->analyze($paiement['fichier_bordereau']);
        
        // Sauvegarder les résultats
        $paiementModel->saveAnalysisResult($id, $analysis);
        
        $this->json(['success' => true, 'analysis' => $analysis]);
    }
    
    /**
     * Rechercher des étudiants
     */
    public function searchEtudiant() {
        if (!$this->isLoggedIn()) {
            $this->json(['results' => []]);
            return;
        }
        
        $query = $this->sanitize($_GET['q'] ?? '');
        
        if (strlen($query) < 2) {
            $this->json(['results' => []]);
            return;
        }
        
        require_once 'app/models/Etudiant.php';
        $etudiantModel = new Etudiant();
        $etudiants = $etudiantModel->searchByMatricule($query);
        
        $results = [];
        foreach ($etudiants as $e) {
            $results[] = [
                'id' => $e['id'],
                'text' => $e['matricule'] . ' - ' . $e['nom_complet'],
                'url' => APP_URL . '/index.php?controller=' . $_SESSION['user_role'] . '&action=voirEtudiant&id=' . $e['id']
            ];
        }
        
        $this->json(['results' => $results]);
    }
    
    /**
     * Obtenir les statistiques du dashboard
     */
    public function dashboardStats() {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false], 401);
            return;
        }
        
        $role = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        require_once 'app/models/Paiement.php';
        $paiementModel = new Paiement();
        
        $stats = [];
        
        if ($role === 'faculte') {
            $stats = $paiementModel->countByStatut($userId);
        } elseif ($role === 'comptabilite' || $role === 'admin') {
            $stats = $paiementModel->countByStatut();
        }
        
        $this->json(['success' => true, 'stats' => $stats]);
    }
    
    /**
     * Obtenir les détails d'un paiement
     */
    public function getPaiementDetails() {
        if (!$this->isLoggedIn()) {
            $this->json(['success' => false, 'message' => 'Non autorisé'], 401);
            return;
        }
        
        $id = intval($_GET['id'] ?? 0);
        
        if (!$id) {
            $this->json(['success' => false, 'message' => 'ID invalide'], 400);
            return;
        }
        
        require_once 'app/models/Paiement.php';
        $paiementModel = new Paiement();
        $paiement = $paiementModel->getWithDetails($id);
        
        if (!$paiement) {
            $this->json(['success' => false, 'message' => 'Paiement non trouvé'], 404);
            return;
        }
        
        $this->json(['success' => true, 'paiement' => $paiement]);
    }
    
    /**
     * Formater une date en "il y a X temps"
     */
    private function formatTimeAgo($datetime) {
        $time = strtotime($datetime);
        $diff = time() - $time;
        
        if ($diff < 60) {
            return 'À l\'instant';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return 'Il y a ' . $mins . ' min';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return 'Il y a ' . $hours . ' h';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return 'Il y a ' . $days . ' j';
        } else {
            return date('d/m/Y', $time);
        }
    }
}
