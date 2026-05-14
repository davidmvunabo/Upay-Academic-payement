<?php
/**
 * Point d'entrée principal de l'application UPay
 * Système de gestion des paiements académiques ULPGL Goma
 */

session_start();

// Chargement de la configuration
require_once 'config/database.php';
require_once 'vendor/autoload.php';

// Autoloader simple
spl_autoload_register(function ($class) {
    $paths = [
        'app/controllers/',
        'app/models/',
        'app/core/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Routeur simple
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Sécurisation des entrées
$controller = preg_replace('/[^a-zA-Z0-9]/', '', $controller);
$action = preg_replace('/[^a-zA-Z0-9]/', '', $action);

// Construction du nom de la classe du contrôleur
$controllerClass = ucfirst($controller) . 'Controller';
$controllerFile = 'app/controllers/' . $controllerClass . '.php';

// Vérification et chargement du contrôleur
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerClass)) {
        $controllerInstance = new $controllerClass();
        
        if (method_exists($controllerInstance, $action)) {
            $controllerInstance->$action($id);
        } else {
            // Action non trouvée
            header("HTTP/1.0 404 Not Found");
            require_once 'app/views/errors/404.php';
        }
    } else {
        header("HTTP/1.0 404 Not Found");
        require_once 'app/views/errors/404.php';
    }
} else {
    header("HTTP/1.0 404 Not Found");
    require_once 'app/views/errors/404.php';
}
