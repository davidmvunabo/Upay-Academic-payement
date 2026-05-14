<?php
/**
 * Contrôleur d'authentification
 * UPay - ULPGL Goma
 */

require_once 'app/core/Controller.php';
require_once 'app/models/Etudiant.php';
require_once 'app/models/Faculte.php';
require_once 'app/models/Comptabilite.php';
require_once 'app/models/AnneeAcademique.php';
require_once 'app/helpers/EmailHelper.php';

class AuthController extends Controller {
    
    private $etudiantModel;
    private $faculteModel;
    private $comptabiliteModel;
    private $anneeModel;
    
    public function __construct() {
        parent::__construct();
        $this->etudiantModel = new Etudiant();
        $this->faculteModel = new Faculte();
        $this->comptabiliteModel = new Comptabilite();
        $this->anneeModel = new AnneeAcademique();
    }
    
    /**
     * Page de connexion
     */
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $this->sanitize($_POST['type'] ?? '');
            $identifiant = $this->sanitize($_POST['identifiant'] ?? '');
            $password = trim($this->sanitize($_POST['password'] ?? ''));
            
            if (empty($type) || empty($identifiant) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } else {
                $result = $this->authenticate($type, $identifiant, $password);
                
                if (is_array($result) && isset($result['error'])) {
                    $error = $result['error'];
                } elseif ($result) {
                    $this->redirectToDashboard();
                } else {
                    $error = "Identifiants incorrects.";
                }
            }
        }
        
        $this->view('auth/login', [
            'pageTitle' => 'Connexion',
            'error' => $error,
            'bodyClass' => 'auth-page'
        ]);
    }
    
    /**
     * Authentification selon le type d'utilisateur
     */
    private function authenticate($type, $identifiant, $password) {
        switch ($type) {
            case 'etudiant':
                $user = $this->etudiantModel->authenticate($identifiant, $password);
                if ($user && !isset($user['error'])) {
                    $this->setSession($user, 'etudiant');
                    return true;
                }
                return $user;
                
            case 'faculte':
                $user = $this->faculteModel->authenticate($identifiant, $password);
                if ($user && !isset($user['error'])) {
                    $this->setSession($user, 'faculte');
                    return true;
                }
                return $user;
                
            case 'comptabilite':
                $user = $this->comptabiliteModel->authenticate($identifiant, $password);
                if ($user && !isset($user['error'])) {
                    $this->setSession($user, 'comptabilite');
                    return true;
                }
                return $user;
                
            case 'admin':
                return $this->authenticateAdmin($identifiant, $password);
                
            default:
                return false;
        }
    }
    
    /**
     * Authentification admin
     */
    private function authenticateAdmin($username, $password) {
        $sql = "SELECT * FROM administrateurs WHERE username = :username LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['mot_de_passe'])) {
            $this->setSession($admin, 'admin');
            
            // Mettre à jour la dernière connexion
            $sql = "UPDATE administrateurs SET derniere_connexion = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $admin['id']]);
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Définir la session utilisateur
     */
    private function setSession($user, $role) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $role;
        $_SESSION['user_name'] = $user['nom_complet'] ?? $user['nom'] ?? $user['username'] ?? '';
        $_SESSION['user_email'] = $user['email'] ?? '';
        
        if ($role === 'faculte') {
            $_SESSION['faculte_id'] = $user['id'];
            $_SESSION['faculte_sigle'] = $user['sigle'];
        }
        
        // Régénérer l'ID de session pour la sécurité
        session_regenerate_id(true);
    }
    
    /**
     * Redirection vers le dashboard approprié
     */
    private function redirectToDashboard() {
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
            default:
                $this->redirect('index.php?controller=auth&action=login');
        }
    }
    
    /**
     * Inscription étudiant
     */
    public function registerEtudiant() {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        $error = null;
        $success = null;
        
        // Charger les données pour les selects
        $facultes = $this->faculteModel->getActive();
        $annees = $this->anneeModel->getAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'matricule' => $this->sanitize($_POST['matricule'] ?? ''),
                'nom_complet' => $this->sanitize($_POST['nom_complet'] ?? ''),
                'email' => $this->sanitize($_POST['email'] ?? ''),
                'faculte_id' => intval($_POST['faculte_id'] ?? 0),
                'filiere_id' => intval($_POST['filiere_id'] ?? 0),
                'promotion_id' => intval($_POST['promotion_id'] ?? 0),
                'annee_academique_id' => intval($_POST['annee_academique_id'] ?? 0),
                'adresse' => $this->sanitize($_POST['adresse'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? ''),
                'mot_de_passe' => $_POST['mot_de_passe'] ?? ''
            ];
            
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            // Validation
            if (empty($data['matricule']) || empty($data['nom_complet']) || empty($data['email']) || 
                empty($data['faculte_id']) || empty($data['filiere_id']) || empty($data['promotion_id']) ||
                empty($data['annee_academique_id']) || empty($data['mot_de_passe'])) {
                $error = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($data['mot_de_passe'] !== $confirmPassword) {
                $error = "Les mots de passe ne correspondent pas.";
            } elseif (strlen($data['mot_de_passe']) < 6) {
                $error = "Le mot de passe doit contenir au moins 6 caractères.";
            } elseif ($this->etudiantModel->matriculeExists($data['matricule'])) {
                $error = "Ce numéro matricule est déjà utilisé.";
            } elseif ($this->etudiantModel->emailExists($data['email'])) {
                $error = "Cette adresse email est déjà utilisée.";
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $error = "L'adresse email n'est pas valide.";
            } else {
                $result = $this->etudiantModel->register($data);
                
                if ($result) {
                    $this->setFlash('success', 'Votre compte a été créé avec succès. Vous pouvez maintenant vous connecter.');
                    $this->redirect('index.php?controller=auth&action=login');
                } else {
                    $error = "Une erreur est survenue lors de l'inscription.";
                }
            }
        }
        
        $this->view('auth/register_etudiant', [
            'pageTitle' => 'Inscription Étudiant',
            'error' => $error,
            'success' => $success,
            'facultes' => $facultes,
            'annees' => $annees,
            'bodyClass' => 'auth-page'
        ]);
    }
    
    /**
     * Inscription faculté
     */
    public function registerFaculte() {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'sigle' => strtoupper($this->sanitize($_POST['sigle'] ?? '')),
                'email' => $this->sanitize($_POST['email'] ?? ''),
                'mot_de_passe' => $_POST['password'] ?? ''
            ];
            
            $confirmPassword = $_POST['password_confirm'] ?? '';
            
            // Validation
            if (empty($data['nom']) || empty($data['sigle']) || empty($data['email']) || empty($data['mot_de_passe'])) {
                $error = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($data['mot_de_passe'] !== $confirmPassword) {
                $error = "Les mots de passe ne correspondent pas.";
            } elseif ($this->faculteModel->emailExists($data['email'])) {
                $error = "Cette adresse email est déjà utilisée.";
            } elseif ($this->faculteModel->sigleExists($data['sigle'])) {
                $error = "Ce sigle est déjà utilisé.";
            } else {
                $result = $this->faculteModel->register($data);
                
                if ($result) {
                    $this->setFlash('success', 'Votre demande de compte a été soumise. Elle sera validée par l\'administrateur.');
                    $this->redirect('index.php?controller=auth&action=login');
                } else {
                    $error = "Une erreur est survenue lors de l'inscription.";
                }
            }
        }
        
        $this->view('auth/register_faculte', [
            'pageTitle' => 'Inscription Faculté',
            'error' => $error,
            'bodyClass' => 'auth-page'
        ]);
    }
    
    /**
     * Inscription comptabilité
     */
    public function registerComptabilite() {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $this->sanitize($_POST['nom'] ?? ''),
                'sigle' => strtoupper($this->sanitize($_POST['sigle'] ?? '')),
                'email' => $this->sanitize($_POST['email'] ?? ''),
                'telephone' => $this->sanitize($_POST['telephone'] ?? ''),
                'mot_de_passe' => $_POST['mot_de_passe'] ?? ''
            ];
            
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            // Validation
            if (empty($data['nom']) || empty($data['sigle']) || empty($data['email']) || empty($data['mot_de_passe'])) {
                $error = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($data['mot_de_passe'] !== $confirmPassword) {
                $error = "Les mots de passe ne correspondent pas.";
            } elseif ($this->comptabiliteModel->emailExists($data['email'])) {
                $error = "Cette adresse email est déjà utilisée.";
            } else {
                $result = $this->comptabiliteModel->register($data);
                
                if ($result) {
                    $this->setFlash('success', 'Votre demande de compte a été soumise. Elle sera validée par l\'administrateur.');
                    $this->redirect('index.php?controller=auth&action=login');
                } else {
                    $error = "Une erreur est survenue lors de l'inscription.";
                }
            }
        }
        
        $this->view('auth/register_comptabilite', [
            'pageTitle' => 'Inscription Comptabilité',
            'error' => $error,
            'bodyClass' => 'auth-page'
        ]);
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        $this->redirect('index.php?controller=auth&action=login');
    }
    
    /**
     * Page non autorisée
     */
    public function unauthorized() {
        $this->view('auth/unauthorized', [
            'pageTitle' => 'Accès non autorisé'
        ]);
    }
    
    /**
     * Page mot de passe oublié
     */
    public function forgotPassword() {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        $error = null;
        $success = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->sanitize($_POST['email'] ?? '');
            
            if (empty($email)) {
                $error = "Veuillez entrer votre adresse email.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "L'adresse email n'est pas valide.";
            } else {
                $result = $this->sendResetLink($email);
                
                if ($result['success']) {
                    $success = $result['message'];
                } else {
                    $error = $result['message'];
                }
            }
        }
        
        $this->view('auth/forgot_password', [
            'pageTitle' => 'Mot de passe oublié',
            'error' => $error,
            'success' => $success,
            'bodyClass' => 'auth-page'
        ]);
    }
    
    /**
     * Envoyer le lien de réinitialisation
     */
    private function sendResetLink($email) {
        // Rechercher l'utilisateur dans toutes les tables
        $user = $this->findUserByEmail($email);
        
        if (!$user) {
            // Pour des raisons de sécurité, ne pas révéler si l'email existe ou non
            return [
                'success' => true,
                'message' => 'Si un compte existe avec cette adresse email, vous recevrez un lien de réinitialisation.'
            ];
        }
        
        // Générer un token unique
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Stocker le token dans la base de données
        try {
            // Supprimer les anciens tokens pour cet email
            $sql = "DELETE FROM password_reset_tokens WHERE email = :email";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['email' => $email]);
            
            // Insérer le nouveau token
            $sql = "INSERT INTO password_reset_tokens (email, token, user_type, user_id, expires_at) 
                    VALUES (:email, :token, :user_type, :user_id, :expires_at)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'email' => $email,
                'token' => $token,
                'user_type' => $user['type'],
                'user_id' => $user['id'],
                'expires_at' => $expiresAt
            ]);
        } catch (Exception $e) {
            error_log("Erreur lors de la création du token: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Une erreur est survenue. Veuillez réessayer plus tard.'
            ];
        }
        
        // Envoyer l'email
        $emailHelper = new EmailHelper();
        $resetLink = $this->getBaseUrl() . '/index.php?controller=auth&action=resetPassword&token=' . $token;
        $userName = $user['nom'] ?? $user['nom_complet'] ?? $user['username'] ?? 'Utilisateur';
        
        $subject = 'Réinitialisation de votre mot de passe - UPay ULPGL';
        $body = $emailHelper->getPasswordResetTemplate($userName, $resetLink);
        
        $sent = $emailHelper->sendEmail($email, $subject, $body);
        
        if (!$sent) {
            error_log("Échec de l'envoi de l'email de réinitialisation à: " . $email);
        }
        
        return [
            'success' => true,
            'message' => 'Si un compte existe avec cette adresse email, vous recevrez un lien de réinitialisation.'
        ];
    }
    
    /**
     * Rechercher un utilisateur par email dans toutes les tables
     */
    private function findUserByEmail($email) {
        // Vérifier chez les étudiants
        $sql = "SELECT id, nom_complet as nom, email, 'etudiant' as type FROM etudiants WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        
        if ($user) {
            return $user;
        }
        
        // Vérifier chez les facultés
        $sql = "SELECT id, nom, email, 'faculte' as type FROM facultes WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        
        if ($user) {
            return $user;
        }
        
        // Vérifier chez la comptabilité
        $sql = "SELECT id, nom, email, 'comptabilite' as type FROM comptabilite WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        
        if ($user) {
            return $user;
        }
        
        // Vérifier chez les administrateurs
        $sql = "SELECT id, nom, username as nom, email, 'admin' as type FROM administrateurs WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        
        if ($user) {
            return $user;
        }
        
        return null;
    }
    
    /**
     * Page de réinitialisation du mot de passe
     */
    public function resetPassword() {
        if ($this->isLoggedIn()) {
            $this->redirectToDashboard();
        }
        
        $token = $_GET['token'] ?? '';
        $error = null;
        $success = null;
        
        if (empty($token)) {
            $error = "Token de réinitialisation invalide.";
        } else {
            // Vérifier la validité du token
            $sql = "SELECT * FROM password_reset_tokens 
                    WHERE token = :token 
                    AND used_at IS NULL 
                    AND expires_at > NOW() 
                    LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['token' => $token]);
            $tokenData = $stmt->fetch();
            
            if (!$tokenData) {
                $error = "Le lien de réinitialisation est invalide ou a expiré.";
            } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                
                if (empty($password)) {
                    $error = "Veuillez entrer un nouveau mot de passe.";
                } elseif (strlen($password) < 6) {
                    $error = "Le mot de passe doit contenir au moins 6 caractères.";
                } elseif ($password !== $confirmPassword) {
                    $error = "Les mots de passe ne correspondent pas.";
                } else {
                    // Mettre à jour le mot de passe
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $updated = false;
                    
                    switch ($tokenData['user_type']) {
                        case 'etudiant':
                            $sql = "UPDATE etudiants SET mot_de_passe = :password WHERE id = :id";
                            $stmt = $this->db->prepare($sql);
                            $updated = $stmt->execute(['password' => $hashedPassword, 'id' => $tokenData['user_id']]);
                            break;
                            
                        case 'faculte':
                            $sql = "UPDATE facultes SET mot_de_passe = :password WHERE id = :id";
                            $stmt = $this->db->prepare($sql);
                            $updated = $stmt->execute(['password' => $hashedPassword, 'id' => $tokenData['user_id']]);
                            break;
                            
                        case 'comptabilite':
                            $sql = "UPDATE comptabilite SET mot_de_passe = :password WHERE id = :id";
                            $stmt = $this->db->prepare($sql);
                            $updated = $stmt->execute(['password' => $hashedPassword, 'id' => $tokenData['user_id']]);
                            break;
                            
                        case 'admin':
                            $sql = "UPDATE administrateurs SET mot_de_passe = :password WHERE id = :id";
                            $stmt = $this->db->prepare($sql);
                            $updated = $stmt->execute(['password' => $hashedPassword, 'id' => $tokenData['user_id']]);
                            break;
                    }
                    
                    if ($updated) {
                        // Marquer le token comme utilisé
                        $sql = "UPDATE password_reset_tokens SET used_at = NOW() WHERE id = :id";
                        $stmt = $this->db->prepare($sql);
                        $stmt->execute(['id' => $tokenData['id']]);
                        
                        $success = 'Votre mot de passe a été réinitialisé avec succès. Vous pouvez maintenant vous connecter.';
                    } else {
                        $error = 'Une erreur est survenue. Veuillez réessayer.';
                    }
                }
            }
        }
        
        $this->view('auth/reset_password', [
            'pageTitle' => 'Réinitialiser le mot de passe',
            'error' => $error,
            'success' => $success,
            'token' => $token,
            'bodyClass' => 'auth-page'
        ]);
    }
    
    /**
     * Obtenir l'URL de base
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $dir = dirname($_SERVER['SCRIPT_NAME']);
        return $protocol . '://' . $host . ($dir !== '/' ? $dir : '');
    }
}
