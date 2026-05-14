<?php
/**
 * Helper pour l'envoi d'emails
 * UPay - ULPGL Goma
 */

require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class EmailHelper {
    
    private $mailer;
    
    public function __construct() {
        $this->mailer = new PHPMailer(true);
        $this->configureMailer();
    }
    
    /**
     * Configurer PHPMailer
     */
    private function configureMailer() {
        try {
            // Server settings
            $this->mailer->isSMTP();
            $this->mailer->Host       = getenv('SMTP_HOST') ?: 'smtp.gmail.com';
            $this->mailer->SMTPAuth   = true;
            $this->mailer->Username   = getenv('SMTP_USERNAME') ?: 'davidmvunabo470@gmail.com';
            $this->mailer->Password   = getenv('SMTP_PASSWORD') ?: 'ifux dvcv rxtf blkt';
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port       = getenv('SMTP_PORT') ?: 587;
            
            // Sender
            $this->mailer->setFrom(getenv('SMTP_FROM_EMAIL') ?: 'noreply@ulpgl.edu', getenv('SMTP_FROM_NAME') ?: 'UPay ULPGL');
            
            // Content
            $this->mailer->isHTML(true);
            $this->mailer->CharSet = 'UTF-8';
            
        } catch (Exception $e) {
            error_log("Erreur configuration PHPMailer: " . $e->getMessage());
        }
    }
    
    /**
     * Envoyer un email
     */
    public function sendEmail($to, $subject, $body, $isHtml = true) {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($to);
            $this->mailer->Subject = $subject;
            
            if ($isHtml) {
                $this->mailer->Body = $body;
            } else {
                $this->mailer->Body = nl2br($body);
                $this->mailer->AltBody = strip_tags($body);
            }
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Erreur envoi email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Template email de paiement soumis
     */
    public function getPaymentSubmittedTemplate($nomEtudiant, $typeFrais, $montant, $numeroTransaction) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #1e3c72; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #1e3c72; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Paiement soumis avec succès</h2>
                    <p>Bonjour <strong>{$nomEtudiant}</strong>,</p>
                    <p>Votre paiement a été soumis avec succès et est en attente de validation.</p>
                    <div class='details'>
                        <p><strong>Type de frais:</strong> {$typeFrais}</p>
                        <p><strong>Montant:</strong> {$montant} $</p>
                        <p><strong>Numéro de transaction:</strong> {$numeroTransaction}</p>
                    </div>
                    <p>Vous serez informé par email dès que votre paiement sera validé.</p>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Consulter mes paiements</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de paiement validé
     */
    public function getPaymentValidatedTemplate($nomEtudiant, $typeFrais, $montant) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #11998e, #38ef7d); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #11998e; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #11998e; }
                .success-icon { font-size: 48px; color: #11998e; text-align: center; display: block; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <span class='success-icon'>✓</span>
                    <h2 style='text-align: center; color: #11998e;'>Paiement validé !</h2>
                    <p>Bonjour <strong>{$nomEtudiant}</strong>,</p>
                    <p>Félicitations ! Votre paiement pour <strong>{$typeFrais}</strong> d'un montant de <strong>{$montant} $</strong> a été validé avec succès.</p>
                    <div class='details'>
                        <p>Vous pouvez maintenant télécharger votre reçu de paiement dans votre espace étudiant.</p>
                    </div>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Télécharger mon reçu</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de paiement rejeté
     */
    public function getPaymentRejectedTemplate($nomEtudiant, $typeFrais, $motif) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #cb2d3e, #ef473a); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #cb2d3e; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #cb2d3e; }
                .warning { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; color: #856404; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Paiement rejeté</h2>
                    <p>Bonjour <strong>{$nomEtudiant}</strong>,</p>
                    <p>Nous sommes au regret de vous informer que votre paiement pour <strong>{$typeFrais}</strong> a été rejeté.</p>
                    <div class='details'>
                        <p><strong>Motif du rejet:</strong></p>
                        <p>{$motif}</p>
                    </div>
                    <div class='warning'>
                        <p><strong>⚠️ Attention:</strong> Vous disposez de <strong>3 jours</strong> pour présenter vos justificatifs à la comptabilité.</p>
                    </div>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Consulter mes paiements</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de nouveau paiement à la faculté
     */
    public function getNewPaymentToFaculteTemplate($nomFaculte, $nomEtudiant, $typeFrais, $montant) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #1e3c72; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #1e3c72; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Nouveau paiement à valider</h2>
                    <p>Bonjour <strong>{$nomFaculte}</strong>,</p>
                    <p>Un nouveau paiement a été soumis et attend votre validation.</p>
                    <div class='details'>
                        <p><strong>Étudiant:</strong> {$nomEtudiant}</p>
                        <p><strong>Type de frais:</strong> {$typeFrais}</p>
                        <p><strong>Montant:</strong> {$montant} $</p>
                    </div>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Valider le paiement</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de compte validé
     */
    public function getAccountValidatedTemplate($nom, $type) {
        $typeLabel = $this->getTypeLabel($type);
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #11998e, #38ef7d); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #11998e; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .success-icon { font-size: 48px; color: #11998e; text-align: center; display: block; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <span class='success-icon'>✓</span>
                    <h2 style='text-align: center; color: #11998e;'>Compte validé !</h2>
                    <p>Bonjour <strong>{$nom}</strong>,</p>
                    <p>Félicitations ! Votre compte <strong>{$typeLabel}</strong> a été validé par l'administrateur.</p>
                    <p>Vous pouvez maintenant accéder à votre espace et bénéficier de tous les services de UPay.</p>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Accéder à mon espace</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de nouveau paiement à la comptabilité
     */
    public function getNewPaymentToComptabiliteTemplate($nomEtudiant, $typeFrais, $montant, $faculteNom) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #1e3c72; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #1e3c72; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Nouveau paiement à traiter</h2>
                    <p>Bonjour,</p>
                    <p>Un nouveau paiement a été soumis et attend votre traitement.</p>
                    <div class='details'>
                        <p><strong>Étudiant:</strong> {$nomEtudiant}</p>
                        <p><strong>Type de frais:</strong> {$typeFrais}</p>
                        <p><strong>Montant:</strong> {$montant} $</p>
                        <p><strong>Faculté:</strong> {$faculteNom}</p>
                    </div>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Traiter le paiement</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de frais académiques pour la comptabilité
     */
    public function getFraisAcademiquesToComptabiliteTemplate($nomEtudiant, $typeFrais, $montant, $faculteNom, $numeroTransaction) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #8e44ad, #9b59b6); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #8e44ad; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #8e44ad; }
                .urgent { background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0; color: #721c24; border-left: 4px solid #dc3545; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Paiement Frais Académiques</h2>
                    <p>Bonjour,</p>
                    <p>Un nouveau paiement de type <strong>'{$typeFrais}'</strong> a été soumis et nécessite votre traitement.</p>
                    <div class='urgent'>
                        <p><strong>⚠️ Type réservé:</strong> Ce type de paiement ne peut être traité que par la comptabilité.</p>
                    </div>
                    <div class='details'>
                        <p><strong>Étudiant:</strong> {$nomEtudiant}</p>
                        <p><strong>Type de frais:</strong> {$typeFrais}</p>
                        <p><strong>Montant:</strong> {$montant} $</p>
                        <p><strong>Faculté source:</strong> {$faculteNom}</p>
                        <p><strong>Numéro de transaction:</strong> {$numeroTransaction}</p>
                    </div>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Traiter le paiement</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de compte bloqué
     */
    public function getAccountBlockedTemplate($nom, $motif) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #cb2d3e, #ef473a); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #cb2d3e; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Compte bloqué</h2>
                    <p>Bonjour <strong>{$nom}</strong>,</p>
                    <p>Nous sommes au regret de vous informer que votre compte a été bloqué.</p>
                    <div class='details'>
                        <p><strong>Motif du blocage:</strong></p>
                        <p>{$motif}</p>
                    </div>
                    <p>Pour plus d'informations, veuillez contacter l'administrateur.</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de rappel de paiement
     */
    public function getPaymentReminderTemplate($nomEtudiant, $typeFrais, $montant, $dateLimite) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #f39c12, #f1c40f); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #f39c12; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .details { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #f39c12; }
                .warning { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; color: #856404; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Rappel de paiement</h2>
                    <p>Bonjour <strong>{$nomEtudiant}</strong>,</p>
                    <p>Nous vous rappelons que vous avez un paiement en attente.</p>
                    <div class='details'>
                        <p><strong>Type de frais:</strong> {$typeFrais}</p>
                        <p><strong>Montant:</strong> {$montant} $</p>
                        <p><strong>Date limite:</strong> {$dateLimite}</p>
                    </div>
                    <div class='warning'>
                        <p><strong>⚠️ Attention:</strong> Veuillez effectuer votre paiement avant la date limite pour éviter tout désagrément.</p>
                    </div>
                    <a href='" . $this->getBaseUrl() . "' class='btn'>Effectuer le paiement</a>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de reçu de paiement
     */
    public function getReceiptTemplate($nomEtudiant, $typeFrais, $montant, $numeroTransaction, $datePaiement, $faculteNom) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .receipt { background: white; padding: 30px; border-radius: 5px; margin: 20px 0; border: 2px solid #1e3c72; }
                .receipt-header { text-align: center; border-bottom: 2px solid #1e3c72; padding-bottom: 20px; margin-bottom: 20px; }
                .receipt-details { margin: 20px 0; }
                .receipt-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
                .receipt-total { font-size: 18px; font-weight: bold; color: #1e3c72; margin-top: 20px; padding-top: 20px; border-top: 2px solid #1e3c72; }
                .success-icon { font-size: 48px; color: #11998e; text-align: center; display: block; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Université Libre de Goma</p>
                </div>
                <div class='content'>
                    <span class='success-icon'>✓</span>
                    <h2 style='text-align: center; color: #11998e;'>Reçu de paiement</h2>
                    <p style='text-align: center;'>Bonjour <strong>{$nomEtudiant}</strong>,</p>
                    <p style='text-align: center;'>Votre paiement a été traité avec succès. Voici votre reçu:</p>
                    <div class='receipt'>
                        <div class='receipt-header'>
                            <h3>REÇU DE PAIEMENT</h3>
                            <p>N°: {$numeroTransaction}</p>
                            <p>Date: {$datePaiement}</p>
                        </div>
                        <div class='receipt-details'>
                            <div class='receipt-row'>
                                <span><strong>Étudiant:</strong></span>
                                <span>{$nomEtudiant}</span>
                            </div>
                            <div class='receipt-row'>
                                <span><strong>Faculté:</strong></span>
                                <span>{$faculteNom}</span>
                            </div>
                            <div class='receipt-row'>
                                <span><strong>Type de frais:</strong></span>
                                <span>{$typeFrais}</span>
                            </div>
                            <div class='receipt-row receipt-total'>
                                <span><strong>Montant total:</strong></span>
                                <span>{$montant} $</span>
                            </div>
                        </div>
                        <p style='text-align: center; font-size: 12px; color: #666; margin-top: 20px;'>Ce reçu est généré automatiquement et atteste du paiement effectué.</p>
                    </div>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Système de Gestion des Paiements</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email d'inscription
     */
    public function getRegistrationTemplate($nom, $matricule, $email, $motDePasse) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .credentials { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #1e3c72; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Inscription réussie</h2>
                    <p>Bonjour <strong>{$nom}</strong>,</p>
                    <p>Votre inscription a été soumise avec succès. Voici vos identifiants:</p>
                    <div class='credentials'>
                        <p><strong>Matricule:</strong> {$matricule}</p>
                        <p><strong>Email:</strong> {$email}</p>
                        <p><strong>Mot de passe:</strong> {$motDePasse}</p>
                    </div>
                    <p><strong>Important:</strong> Pour des raisons de sécurité, nous vous recommandons de changer votre mot de passe après votre première connexion.</p>
                    <p>Votre compte est en attente de validation par l'administrateur. Vous recevrez un email de confirmation une fois votre compte validé.</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Template email de réinitialisation de mot de passe
     */
    public function getPasswordResetTemplate($nom, $resetLink) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #f39c12, #f1c40f); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                .btn { display: inline-block; background: #f39c12; color: white; padding: 14px 30px; text-decoration: none; border-radius: 5px; margin-top: 20px; font-weight: bold; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .warning { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; color: #856404; border-left: 4px solid #f39c12; }
                .link-box { background: white; padding: 20px; border-radius: 5px; margin: 20px 0; word-break: break-all; border: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>UPay ULPGL</h1>
                    <p>Système de Gestion des Paiements</p>
                </div>
                <div class='content'>
                    <h2>Réinitialisation de mot de passe</h2>
                    <p>Bonjour <strong>{$nom}</strong>,</p>
                    <p>Vous avez demandé la réinitialisation de votre mot de passe. Cliquez sur le bouton ci-dessous pour créer un nouveau mot de passe:</p>
                    <div style='text-align: center;'>
                        <a href='{$resetLink}' class='btn'>Réinitialiser mon mot de passe</a>
                    </div>
                    <div class='link-box'>
                        <p style='margin: 0; font-size: 12px; color: #666;'>Ou copiez ce lien dans votre navigateur:</p>
                        <p style='margin: 10px 0 0 0;'><a href='{$resetLink}' style='color: #1e3c72;'>{$resetLink}</a></p>
                    </div>
                    <div class='warning'>
                        <p><strong>⚠️ Attention:</strong> Ce lien expire dans <strong>1 heure</strong>. Si vous n'avez pas demandé cette réinitialisation, vous pouvez ignorer cet email.</p>
                    </div>
                    <p style='margin-top: 20px;'>Pour toute question, contactez l'administrateur.</p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " UPay - Université Libre de Goma</p>
                    <p>Ce message a été envoyé automatiquement. Merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Obtenir l'étiquette du type d'utilisateur
     */
    private function getTypeLabel($type) {
        $labels = [
            'etudiant' => 'étudiant',
            'faculte' => 'faculté',
            'comptabilite' => 'comptabilité',
            'admin' => 'administrateur'
        ];
        return $labels[$type] ?? $type;
    }
    
    /**
     * Obtenir l'URL de base
     */
    private function getBaseUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        return $protocol . '://' . $host;
    }
}
