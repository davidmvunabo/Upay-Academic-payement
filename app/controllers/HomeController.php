<?php
/**
 * Contrôleur Home
 * UPay - ULPGL Goma
 */

require_once 'app/core/Controller.php';

class HomeController extends Controller {
    
    /**
     * Page d'accueil
     */
    public function index() {
        // Si l'utilisateur est connecté, rediriger vers son dashboard
        if ($this->isLoggedIn()) {
            $role = $_SESSION['user_role'] ?? '';
            
            switch ($role) {
                case 'etudiant':
                    $this->redirect('index.php?controller=etudiant&action=dashboard');
                    break;
                case 'faculte':
                    $this->redirect('index.php?controller=faculte&action=dashboard');
                    break;
                case 'comptabilite':
                    $this->redirect('index.php?controller=comptabilite&action=dashboard');
                    break;
                case 'admin':
                    $this->redirect('index.php?controller=admin&action=dashboard');
                    break;
            }
        }
        
        // Sinon, afficher la page d'accueil
        $this->view('home/index', [
            'pageTitle' => 'Accueil'
        ]);
    }
}
