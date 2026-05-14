<?php
/**
 * Configuration de la base de données
 * UPay - Système de gestion des paiements académiques ULPGL Goma
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'upay_ulpgl');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration de l'application
define('APP_NAME', 'UPay');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/UlpglPayement');
define('APP_CURRENCY', 'USD');
define('APP_CURRENCY_SYMBOL', '$');

// Configuration email
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'davidmvunabo470@gmail.com');
define('MAIL_PASSWORD', 'nnjk irpg uhqm txrn');
define('MAIL_FROM', 'noreply@ulpgl.ac.cd');
define('MAIL_FROM_NAME', 'UPay ULPGL');

// Configuration des uploads
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf']);

// Configuration de sécurité
define('SESSION_LIFETIME', 3600); // 1 heure
define('HASH_COST', 12);

//configuration sms

define('SMS_PROVIDER','twilio');
define('SMS_ACCOUNT_SID','AC554318b84e6bf491153de75cf0bbc494');
define('SMS_AUTH_TOKEN','3PFTRLAVRKZZVGCV1NRC759F');
define('SMS_SENDER_ID','+243980296327');
// Connexion PDO
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Erreur de connexion à la base de données: " . $e->getMessage());
        }
    }
    
    return $pdo;
}
