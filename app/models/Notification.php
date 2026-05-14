<?php
/**
 * Modèle Notification
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';
require_once 'app/helpers/EmailHelper.php';
require_once 'app/helpers/SmsHelper.php';

class Notification extends Model {
    
    protected $table = 'notifications';
    
    private $emailHelper;
    private $smsHelper;
    private $enableSms;
    
    public function __construct() {
        parent::__construct();
        $this->emailHelper = new EmailHelper();
        $this->smsHelper = new SmsHelper();
        // Activer/désactiver les SMS via configuration
        $this->enableSms = getenv('ENABLE_SMS') === 'true';
    }
    
    /**
     * Créer une notification
     */
    public function createNotification($destinataireType, $destinataireId, $titre, $message, $type = 'info', $lien = null) {
        return $this->create([
            'destinataire_type' => $destinataireType,
            'destinataire_id' => $destinataireId,
            'titre' => $titre,
            'message' => $message,
            'type' => $type,
            'lien' => $lien
        ]);
    }
    
    /**
     * Obtenir les notifications d'un utilisateur
     */
    public function getByUser($type, $userId, $limit = 50) {
        $sql = "SELECT * FROM notifications 
                WHERE destinataire_type = :type AND destinataire_id = :user_id
                ORDER BY created_at DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':type', $type, PDO::PARAM_STR);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Obtenir les notifications non lues
     */
    public function getUnread($type, $userId) {
        $sql = "SELECT * FROM notifications 
                WHERE destinataire_type = :type 
                AND destinataire_id = :user_id 
                AND est_lu = 0
                ORDER BY created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['type' => $type, 'user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Compter les notifications non lues
     */
    public function countUnread($type, $userId) {
        $sql = "SELECT COUNT(*) as total FROM notifications 
                WHERE destinataire_type = :type 
                AND destinataire_id = :user_id 
                AND est_lu = 0";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['type' => $type, 'user_id' => $userId]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    /**
     * Marquer comme lu
     */
    public function markAsRead($id) {
        return $this->update($id, ['est_lu' => 1]);
    }
    
    /**
     * Marquer toutes comme lues
     */
    public function markAllAsRead($type, $userId) {
        $sql = "UPDATE notifications SET est_lu = 1 
                WHERE destinataire_type = :type AND destinataire_id = :user_id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['type' => $type, 'user_id' => $userId]);
    }
    
    /**
     * Notifier la validation d'un paiement
     */
    public function notifyPaymentValidated($etudiantId, $paiementId, $typeFrais) {
        $titre = "Paiement validé";
        $message = "Votre paiement pour '{$typeFrais}' a été validé. Vous pouvez télécharger votre reçu.";
        $lien = "index.php?controller=etudiant&action=paiements";
        
        // Créer la notification dans la base de données
        $result = $this->createNotification('etudiant', $etudiantId, $titre, $message, 'success', $lien);
        
        // Envoyer l'email
        $this->sendPaymentValidatedEmail($etudiantId, $typeFrais);
        
        // Envoyer le SMS si activé
        if ($this->enableSms) {
            $this->smsHelper->sendPaymentValidatedSms($etudiantId, $typeFrais);
        }
        
        return $result;
    }
    
    /**
     * Notifier le rejet d'un paiement
     */
    public function notifyPaymentRejected($etudiantId, $paiementId, $typeFrais, $motif) {
        $titre = "Paiement rejeté";
        $message = "Votre paiement pour '{$typeFrais}' a été rejeté. Motif: {$motif}. Vous avez 3 jours pour présenter vos justificatifs à la comptabilité.";
        $lien = "index.php?controller=etudiant&action=paiements";
        
        // Créer la notification dans la base de données
        $result = $this->createNotification('etudiant', $etudiantId, $titre, $message, 'danger', $lien);
        
        // Envoyer l'email
        $this->sendPaymentRejectedEmail($etudiantId, $typeFrais, $motif);
        
        // Envoyer le SMS si activé
        if ($this->enableSms) {
            $this->smsHelper->sendPaymentRejectedSms($etudiantId, $typeFrais, $motif);
        }
        
        return $result;
    }
    
    /**
     * Notifier un nouveau paiement à la faculté
     */
    public function notifyNewPaymentToFaculte($faculteId, $etudiantNom, $typeFrais) {
        $titre = "Nouveau paiement à valider";
        $message = "L'étudiant {$etudiantNom} a soumis un paiement pour '{$typeFrais}'.";
        $lien = "index.php?controller=faculte&action=paiements";
        
        // Créer la notification dans la base de données
        $result = $this->createNotification('faculte', $faculteId, $titre, $message, 'info', $lien);
        
        // Envoyer l'email
        $this->sendNewPaymentToFaculteEmail($faculteId, $etudiantNom, $typeFrais);
        
        return $result;
    }
    
    /**
     * Notifier la soumission d'un paiement à l'étudiant
     */
    public function notifyPaymentSubmitted($etudiantId, $typeFrais) {
        $titre = "Paiement soumis";
        $message = "Votre paiement pour '{$typeFrais}' a été soumis avec succès. Il est en attente de validation.";
        $lien = "index.php?controller=etudiant&action=paiements";
        
        // Créer la notification dans la base de données
        $result = $this->createNotification('etudiant', $etudiantId, $titre, $message, 'info', $lien);
        
        // Envoyer l'email
        $this->sendPaymentSubmittedEmail($etudiantId, $typeFrais);
        
        // Envoyer le SMS si activé
        if ($this->enableSms) {
            $this->smsHelper->sendPaymentSubmittedSms($etudiantId, $typeFrais);
        }
        
        return $result;
    }
    
    /**
     * Notifier la validation d'un compte
     */
    public function notifyAccountValidated($type, $userId, $nom) {
        $titre = "Compte validé";
        $message = "Votre compte a été validé par l'administrateur. Vous pouvez maintenant accéder à votre espace.";
        
        // Créer la notification dans la base de données
        $result = $this->createNotification($type, $userId, $titre, $message, 'success', null);
        
        // Envoyer l'email
        $this->sendAccountValidatedEmail($type, $userId, $nom);
        
        // Envoyer le SMS si activé et pour les étudiants
        if ($this->enableSms && $type === 'etudiant') {
            $this->smsHelper->sendAccountValidatedSms($userId);
        }
        
        return $result;
    }
    
    /**
     * Supprimer les anciennes notifications (plus de 30 jours)
     */
    public function cleanOld() {
        $sql = "DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY) AND est_lu = 1";
        $stmt = $this->db->query($sql);
        return $stmt->rowCount();
    }
    
    // ==================== MÉTHODES D'ENVOI D'EMAILS ====================
    
    /**
     * Envoyer un email de paiement soumis
     */
    private function sendPaymentSubmittedEmail($etudiantId, $typeFrais) {
        try {
            // Récupérer les informations de l'étudiant
            $sql = "SELECT e.*, p.montant, p.numero_transaction 
                     FROM etudiants e 
                     LEFT JOIN paiements p ON e.id = p.etudiant_id 
                     WHERE e.id = ? 
                     ORDER BY p.created_at DESC 
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['email'])) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getPaymentSubmittedTemplate(
                $etudiant['nom_complet'],
                $typeFrais,
                $etudiant['montant'],
                $etudiant['numero_transaction']
            );
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $etudiant['email'],
                'Paiement soumis - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email paiement soumis: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un email de paiement validé
     */
    private function sendPaymentValidatedEmail($etudiantId, $typeFrais) {
        try {
            // Récupérer les informations de l'étudiant
            $sql = "SELECT e.*, p.montant 
                     FROM etudiants e 
                     LEFT JOIN paiements p ON e.id = p.etudiant_id 
                     WHERE e.id = ? 
                     ORDER BY p.created_at DESC 
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['email'])) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getPaymentValidatedTemplate(
                $etudiant['nom_complet'],
                $typeFrais,
                $etudiant['montant']
            );
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $etudiant['email'],
                'Paiement validé - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email paiement validé: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un email de paiement rejeté
     */
    private function sendPaymentRejectedEmail($etudiantId, $typeFrais, $motif) {
        try {
            // Récupérer les informations de l'étudiant
            $sql = "SELECT * FROM etudiants WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['email'])) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getPaymentRejectedTemplate(
                $etudiant['nom_complet'],
                $typeFrais,
                $motif
            );
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $etudiant['email'],
                'Paiement rejeté - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email paiement rejeté: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un email de nouveau paiement à la faculté
     */
    private function sendNewPaymentToFaculteEmail($faculteId, $etudiantNom, $typeFrais) {
        try {
            // Récupérer les informations de la faculté
            $sql = "SELECT f.*, p.montant 
                     FROM facultes f 
                     LEFT JOIN paiements p ON f.id = p.faculte_id 
                     WHERE f.id = ? 
                     ORDER BY p.created_at DESC 
                     LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$faculteId]);
            $faculte = $stmt->fetch();
            
            if (!$faculte || empty($faculte['email'])) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getNewPaymentToFaculteTemplate(
                $faculte['nom'],
                $etudiantNom,
                $typeFrais,
                $faculte['montant']
            );
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $faculte['email'],
                'Nouveau paiement à valider - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email nouveau paiement faculty: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un email de compte validé
     */
    private function sendAccountValidatedEmail($type, $userId, $nom) {
        try {
            $email = null;
            
            // Récupérer l'email selon le type
            if ($type === 'etudiant') {
                $sql = "SELECT email FROM etudiants WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$userId]);
                $result = $stmt->fetch();
                $email = $result['email'] ?? null;
            } elseif ($type === 'faculte') {
                $sql = "SELECT email FROM facultes WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$userId]);
                $result = $stmt->fetch();
                $email = $result['email'] ?? null;
            } elseif ($type === 'comptabilite') {
                $sql = "SELECT email FROM comptabilite WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$userId]);
                $result = $stmt->fetch();
                $email = $result['email'] ?? null;
            }
            
            if (!$email) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getAccountValidatedTemplate($nom, $type);
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $email,
                'Compte validé - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email compte validé: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Notifier un nouveau paiement à la comptabilité
     */
    public function notifyNewPaymentToComptabilite($etudiantId, $typeFrais, $montant, $faculteNom) {
        try {
            // Récupérer l'email de la comptabilité
            $sql = "SELECT email FROM comptabilite WHERE est_valide = 1 LIMIT 1";
            $stmt = $this->db->query($sql);
            $comptable = $stmt->fetch();
            
            if (!$comptable || empty($comptable['email'])) {
                return false;
            }
            
            // Récupérer le nom de l'étudiant
            $sql = "SELECT nom_complet FROM etudiants WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            // Générer le template
            $body = $this->emailHelper->getNewPaymentToComptabiliteTemplate(
                $etudiant['nom_complet'],
                $typeFrais,
                $montant,
                $faculteNom
            );
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $comptable['email'],
                'Nouveau paiement à traiter - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email nouveau paiement comptabilité: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Notifier la comptabilité pour un paiement de type "Frais Académiques"
     */
    public function notifyFraisAcademiquesToComptabilite($etudiantId, $paiementId, $typeFrais, $montant, $faculteNom, $numeroTransaction) {
        // Créer la notification dans la base de données pour la comptabilité
        $titre = "Paiement Frais Académiques";
        $message = "Nouveau paiement de type '{$typeFrais}' reçu de l'étudiant. Montant: {$montant} $. Transaction: {$numeroTransaction}. Source: {$faculteNom}";
        $lien = "index.php?controller=comptabilite&action=paiements";
        
        // Récupérer tous les comptables actifs
        $sql = "SELECT id FROM comptabilite WHERE est_actif = 1";
        $stmt = $this->db->query($sql);
        $comptables = $stmt->fetchAll();
        
        $results = [];
        foreach ($comptables as $comptable) {
            $results[] = $this->createNotification('comptabilite', $comptable['id'], $titre, $message, 'warning', $lien);
        }
        
        // Envoyer l'email à la comptabilité
        $this->sendFraisAcademiquesEmailToComptabilite($etudiantId, $typeFrais, $montant, $faculteNom, $numeroTransaction);
        
        return count($results) > 0;
    }
    
    /**
     * Envoyer un email à la comptabilité pour les frais académiques
     */
    private function sendFraisAcademiquesEmailToComptabilite($etudiantId, $typeFrais, $montant, $faculteNom, $numeroTransaction) {
        try {
            // Récupérer l'email de la comptabilité
            $sql = "SELECT email FROM comptabilite WHERE est_valide = 1 LIMIT 1";
            $stmt = $this->db->query($sql);
            $comptable = $stmt->fetch();
            
            if (!$comptable || empty($comptable['email'])) {
                return false;
            }
            
            // Récupérer le nom de l'étudiant
            $sql = "SELECT nom_complet, email FROM etudiants WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            // Générer le template
            $body = $this->emailHelper->getFraisAcademiquesToComptabiliteTemplate(
                $etudiant['nom_complet'],
                $typeFrais,
                $montant,
                $faculteNom,
                $numeroTransaction
            );
            
            // Envoyer l'email
            return $this->emailHelper->sendEmail(
                $comptable['email'],
                'Paiement Frais Académiques à traiter - UPay ULPGL',
                $body,
                true
            );
            
        } catch (Exception $e) {
            error_log("Erreur envoi email frais académiques comptabilité: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un email de compte bloqué
     */
    public function notifyAccountBlocked($type, $userId, $nom, $motif) {
        try {
            $email = null;
            
            // Récupérer l'email selon le type
            if ($type === 'etudiant') {
                $sql = "SELECT email FROM etudiants WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$userId]);
                $result = $stmt->fetch();
                $email = $result['email'] ?? null;
            } elseif ($type === 'faculte') {
                $sql = "SELECT email FROM facultes WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$userId]);
                $result = $stmt->fetch();
                $email = $result['email'] ?? null;
            } elseif ($type === 'comptabilite') {
                $sql = "SELECT email FROM comptabilite WHERE id = ?";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([$userId]);
                $result = $stmt->fetch();
                $email = $result['email'] ?? null;
            }
            
            if (!$email) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getAccountBlockedTemplate($nom, $motif);
            
            // Envoyer l'email
            $emailResult = $this->emailHelper->sendEmail(
                $email,
                'Compte bloqué - UPay ULPGL',
                $body,
                true
            );
            
            // Envoyer le SMS si activé et pour les étudiants
            if ($this->enableSms && $type === 'etudiant') {
                $this->smsHelper->sendAccountBlockedSms($userId, $motif);
            }
            
            return $emailResult;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email compte bloqué: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer un email de rappel de paiement
     */
    public function notifyPaymentReminder($etudiantId, $typeFrais, $montant, $dateLimite) {
        try {
            // Récupérer les informations de l'étudiant
            $sql = "SELECT * FROM etudiants WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$etudiantId]);
            $etudiant = $stmt->fetch();
            
            if (!$etudiant || empty($etudiant['email'])) {
                return false;
            }
            
            // Générer le template
            $body = $this->emailHelper->getPaymentReminderTemplate(
                $etudiant['nom_complet'],
                $typeFrais,
                $montant,
                $dateLimite
            );
            
            // Envoyer l'email
            $emailResult = $this->emailHelper->sendEmail(
                $etudiant['email'],
                'Rappel de paiement - UPay ULPGL',
                $body,
                true
            );
            
            // Envoyer le SMS si activé
            if ($this->enableSms) {
                $this->smsHelper->sendPaymentReminderSms($etudiantId, $typeFrais, $montant, $dateLimite);
            }
            
            return $emailResult;
            
        } catch (Exception $e) {
            error_log("Erreur envoi email rappel paiement: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envoyer une notification SMS groupée à plusieurs étudiants
     * 
     * @param array $etudiantIds Tableau d'IDs d'étudiants
     * @param string $message Le message à envoyer
     * @return array Résultats par étudiant
     */
    public function sendBulkSmsNotification($etudiantIds, $message) {
        return $this->smsHelper->sendBulkSms($etudiantIds, $message);
    }
    
    /**
     * Activer ou désactiver les notifications SMS
     * 
     * @param bool $enable True pour activer, false pour désactiver
     */
    public function setSmsEnabled($enable) {
        $this->enableSms = $enable;
    }
    
    /**
     * Vérifier si les SMS sont activés
     * 
     * @return bool True si les SMS sont activés
     */
    public function isSmsEnabled() {
        return $this->enableSms;
    }
}
