<?php
/**
 * Helper SMS
 * UPay - ULPGL Goma
 * 
 * Ce helper permet d'envoyer des SMS via différents providers.
 * Configurez votre provider SMS dans le fichier de configuration.
 */

class SmsHelper {
    
    private $config;
    private $provider;
    
    public function __construct() {
        // Configuration par défaut - à modifier selon votre provider SMS
        $this->config = [
            'provider' => getenv('SMS_PROVIDER') ?: 'log', // 'twilio', 'africas_talking', 'log'
            'api_key' => getenv('SMS_API_KEY') ?: '',
            'api_secret' => getenv('SMS_API_SECRET') ?: '',
            'from' => getenv('SMS_SENDER_ID') ?: 'UPayULPGL',
            // Pour Africa's Talking
            'username' => getenv('SMS_USERNAME') ?: '',
            // Pour Twilio
            'account_sid' => getenv('SMS_ACCOUNT_SID') ?: '',
            'auth_token' => getenv('SMS_AUTH_TOKEN') ?: '',
        ];
        
        $this->provider = $this->config['provider'];
    }
    
    /**
     * Envoyer un SMS
     * 
     * @param string $numero Le numéro de téléphone (format international: +243...)
     * @param string $message Le message à envoyer
     * @return bool True si succès, false sinon
     */
    public function sendSms($numero, $message) {
        // Valider le numéro de téléphone
        $numero = $this->formatNumber($numero);
        
        if (!$this->validateNumber($numero)) {
            error_log("Numéro de téléphone invalide: " . $numero);
            return false;
        }
        
        // Tronquer le message si nécessaire (160 caractères pour SMS simple)
        if (strlen($message) > 160) {
            $message = substr($message, 0, 157) . '...';
        }
        
        // Envoyer selon le provider
        switch ($this->provider) {
            case 'twilio':
                return $this->sendViaTwilio($numero, $message);
            case 'africas_talking':
                return $this->sendViaAfricasTalking($numero, $message);
            case 'log':
            default:
                return $this->sendViaLog($numero, $message);
        }
    }
    
    /**
     * Envoyer un SMS de notification de paiement validé
     */
    public function sendPaymentValidatedSms($etudiantId, $typeFrais) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT nom_complet, telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            $message = "UPay ULPGL: Bonjour {$etudiant['nom_complet']}, votre paiement pour '{$typeFrais}' a été validé avec succès. Merci.";
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS paiement validé: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS de notification de paiement rejeté
     */
    public function sendPaymentRejectedSms($etudiantId, $typeFrais, $motif) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT nom_complet, telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            $message = "UPay ULPGL: Bonjour {$etudiant['nom_complet']}, votre paiement pour '{$typeFrais}' a été rejeté. Motif: {$motif}. Veuillez contacter la comptabilité.";
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS paiement rejeté: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS de notification de paiement soumis
     */
    public function sendPaymentSubmittedSms($etudiantId, $typeFrais) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT nom_complet, telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            $message = "UPay ULPGL: Bonjour {$etudiant['nom_complet']}, votre paiement pour '{$typeFrais}' a été soumis et est en attente de validation.";
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS paiement soumis: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS de rappel de paiement
     */
    public function sendPaymentReminderSms($etudiantId, $typeFrais, $montant, $dateLimite) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT nom_complet, telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            $message = "UPay ULPGL: Bonjour {$etudiant['nom_complet']}, nous vous rappelons que le paiement de {$montant}$ pour '{$typeFrais}' est dû avant le {$dateLimite}.";
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS rappel paiement: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS de notification de compte validé
     */
    public function sendAccountValidatedSms($etudiantId) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT nom_complet, telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            $message = "UPay ULPGL: Bonjour {$etudiant['nom_complet']}, votre compte a été validé. Vous pouvez maintenant accéder à votre espace étudiant.";
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS compte validé: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS de notification de compte bloqué
     */
    public function sendAccountBlockedSms($etudiantId, $motif) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT nom_complet, telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            $message = "UPay ULPGL: Bonjour {$etudiant['nom_complet']}, votre compte a été bloqué. Motif: {$motif}. Veuillez contacter l'administration.";
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS compte bloqué: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS personnalisé
     */
    public function sendCustomSms($etudiantId, $message) {
        try {
            $db = Database::getInstance()->getConnection();
            
            $sql = "SELECT telephone FROM etudiants WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['telephone'])) {
                return false;
            }
            
            return $this->sendSms($etudiant['telephone'], $message);
            
        } catch (Exception $e) {
            error_log("Erreur envoi SMS personnalisé: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un SMS à plusieurs étudiants
     * 
     * @param array $etudiantIds Tableau d'IDs d'étudiants
     * @param string $message Le message à envoyer
     * @return array Résultats par étudiant
     */
    public function sendBulkSms($etudiantIds, $message) {
        $results = [];
        
        foreach ($etudiantIds as $etudiantId) {
            $results[$etudiantId] = $this->sendCustomSms($etudiantId, $message);
        }
        
        return $results;
    }
    
    /**
     * Formater le numéro de téléphone
     * Gère les formats locaux (+243, 243, 0) et internationaux
     */
    private function formatNumber($numero) {
        // Supprimer tous les caractères non numériques
        $numero = preg_replace('/[^0-9]/', '', $numero);
        
        // Si le numéro commence par 0, le remplacer par +243
        if (substr($numero, 0, 1) === '0') {
            $numero = '243' . substr($numero, 1);
        }
        
        // Ajouter + si absent
        if (substr($numero, 0, 1) !== '+') {
            $numero = '+' . $numero;
        }
        
        return $numero;
    }
    
    /**
     * Valider le numéro de téléphone
     */
    private function validateNumber($numero) {
        // Format: +243 + 9 chiffres pour la RDC
        return preg_match('/^\+243[0-9]{9}$/', $numero);
    }
    
    /**
     * Envoyer via Twilio
     */
    private function sendViaTwilio($numero, $message) {
        try {
            // Vérifier que les identifiants sont configurés
            if (empty($this->config['account_sid']) || empty($this->config['auth_token'])) {
                error_log("Twilio: Identifiants non configurés");
                return $this->sendViaLog($numero, $message);
            }
            
            // Utiliser l'API Twilio
            // Note: Vous devez installer la bibliothèque Twilio avec Composer
            // composer require twilio/sdk
            
            $client = new \Twilio\Rest\Client(
                $this->config['account_sid'],
                $this->config['auth_token']
            );
            
            $client->messages->create(
                $numero,
                [
                    'from' => $this->config['from'],
                    'body' => $message
                ]
            );
            
            return true;
            
        } catch (Exception $e) {
            error_log("Erreur Twilio: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer via Africa's Talking
     */
    private function sendViaAfricasTalking($numero, $message) {
        try {
            // Vérifier que les identifiants sont configurés
            if (empty($this->config['api_key']) || empty($this->config['username'])) {
                error_log("Africa's Talking: Identifiants non configurés");
                return $this->sendViaLog($numero, $message);
            }
            
            // URL de l'API Africa's Talking
            $url = 'https://api.africastalking.com/version1/messaging';
            
            $data = [
                'username' => $this->config['username'],
                'to' => $numero,
                'message' => $message
            ];
            
            $headers = [
                'ApiKey: ' . $this->config['api_key'],
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json'
            ];
            
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 201 || $httpCode === 200) {
                return true;
            }
            
            error_log("Africa's Talking Error: " . $response);
            return false;
            
        } catch (Exception $e) {
            error_log("Erreur Africa's Talking: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer via logs (pour le développement et les tests)
     */
    private function sendViaLog($numero, $message) {
        // Enregistrer dans les logs pour le développement
        $logMessage = date('Y-m-d H:i:s') . " [SMS] À: $numero | Message: $message";
        error_log($logMessage);
        
        // Écrire dans un fichier de log dédié
        $logFile = __DIR__ . '/../uploads/logs/sms_log.txt';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        file_put_contents($logFile, $logMessage . PHP_EOL, FILE_APPEND);
        
        return true;
    }
}
