<?php
/**
 * Contrôleur Notification
 * UPay - ULPGL Goma
 */

require_once 'app/core/Controller.php';
require_once 'app/models/Notification.php';

class NotificationController extends Controller {
    
    private $notificationModel;
    
    public function __construct() {
        parent::__construct();
        
        // Vérifier que l'utilisateur est connecté
        if (!isset($_SESSION['user_role']) || !isset($_SESSION['user_id'])) {
            $this->setFlash('danger', 'Vous devez être connecté pour accéder à cette page.');
            $this->redirect('index.php?controller=auth&action=login');
        }
        
        // Vérifier que l'utilisateur a le bon rôle
        $this->checkRole(['etudiant', 'faculte', 'comptabilite', 'admin']);
        
        $this->notificationModel = new Notification();
    }
    
    /**
     * Afficher toutes les notifications
     */
    public function index() {
        $userType = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        // Obtenir toutes les notifications avec pagination
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        // Obtenir les notifications
        $notifications = $this->notificationModel->getByUser($userType, $userId, $limit + 1); // +1 pour détecter s'il y a plus
        $hasMore = count($notifications) > $limit;
        $notifications = array_slice($notifications, 0, $limit);
        
        // Compter les notifications non lues
        $unreadCount = $this->notificationModel->countUnread($userType, $userId);
        
        $this->view('notification/index', [
            'pageTitle' => 'Mes Notifications',
            'showNavbar' => true,
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'currentPage' => $page,
            'hasMore' => $hasMore,
            'controller' => 'notification',
            'action' => 'index'
        ]);
    }
    
    /**
     * API pour obtenir les notifications non lues (AJAX)
     */
    public function getUnread() {
        // Vérifier que c'est une requête AJAX
        if (!$this->isAjax()) {
            http_response_code(400);
            echo json_encode(['error' => 'Requête invalide']);
            return;
        }
        
        $userType = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        // Obtenir les notifications non lues (limité à 5 pour le dropdown)
        $unreadNotifications = $this->notificationModel->getUnread($userType, $userId);
        $unreadNotifications = array_slice($unreadNotifications, 0, 5);
        $unreadCount = count($unreadNotifications);
        
        // Compter le total des non lues
        $totalUnread = $this->notificationModel->countUnread($userType, $userId);
        
        // Préparer la réponse
        $response = [
            'success' => true,
            'unread_count' => $totalUnread,
            'notifications' => []
        ];
        
        foreach ($unreadNotifications as $notification) {
            $response['notifications'][] = [
                'id' => $notification['id'],
                'titre' => $notification['titre'],
                'message' => $notification['message'],
                'type' => $notification['type'],
                'lien' => $notification['lien'],
                'created_at' => $this->formatDate($notification['created_at'])
            ];
        }
        
        echo json_encode($response);
    }
    
    /**
     * Marquer une notification comme lue
     */
    public function markAsRead() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=notification&action=index');
        }
        
       
        $notificationId = intval($_POST['id'] ?? 0);
        
        if ($notificationId > 0) {
            $notification = $this->notificationModel->findById($notificationId);
            
            // Vérifier que la notification appartient à l'utilisateur
            if ($notification && 
                $notification['destinataire_type'] === $_SESSION['user_role'] && 
                $notification['destinataire_id'] == $_SESSION['user_id']) {
                
                $this->notificationModel->markAsRead($notificationId);
                $this->setFlash('success', 'Notification marquée comme lue.');
            } else {
                $this->setFlash('danger', 'Notification introuvable.');
            }
        } else {
            $this->setFlash('danger', 'ID de notification invalide.');
        }
        
        $this->redirect('index.php?controller=notification&action=index');
    }
    
    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=notification&action=index');
        }
        
        
        $userType = $_SESSION['user_role'];
        $userId = $_SESSION['user_id'];
        
        $this->notificationModel->markAllAsRead($userType, $userId);
        $this->setFlash('success', 'Toutes les notifications ont été marquées comme lues.');
        
        $this->redirect('index.php?controller=notification&action=index');
    }
    
    /**
     * Supprimer une notification
     */
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=notification&action=index');
        }
        
       
        
        $notificationId = intval($_POST['id'] ?? 0);
        
        if ($notificationId > 0) {
            $notification = $this->notificationModel->findById($notificationId);
            
            // Vérifier que la notification appartient à l'utilisateur
            if ($notification && 
                $notification['destinataire_type'] === $_SESSION['user_role'] && 
                $notification['destinataire_id'] == $_SESSION['user_id']) {
                
                $this->notificationModel->delete($notificationId);
                $this->setFlash('success', 'Notification supprimée.');
            } else {
                $this->setFlash('danger', 'Notification introuvable.');
            }
        } else {
            $this->setFlash('danger', 'ID de notification invalide.');
        }
        
        $this->redirect('index.php?controller=notification&action=index');
    }
    
    /**
     * Nettoyer les anciennes notifications
     */
    public function clean() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?controller=notification&action=index');
        }
        
       
        
        $deletedCount = $this->notificationModel->cleanOld();
        $this->setFlash('success', $deletedCount . ' anciennes notifications ont été supprimées.');
        
        $this->redirect('index.php?controller=notification&action=index');
    }
    
    /**
     * Vérifier si c'est une requête AJAX
     */
    private function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Formater la date relative
     */
    private function formatDate($dateString) {
        $date = new DateTime($dateString);
        $now = new DateTime();
        $diff = $now->diff($date);
        
        if ($diff->days === 0) {
            if ($diff->h === 0) {
                return 'Il y a ' . $diff->i . ' minute(s)';
            } else {
                return 'Il y a ' . $diff->h . ' heure(s)';
            }
        } elseif ($diff->days === 1) {
            return 'Hier à ' . $date->format('H:i');
        } elseif ($diff->days < 7) {
            return 'Il y a ' . $diff->days . ' jour(s)';
        } else {
            return $date->format('d/m/Y à H:i');
        }
    }
}