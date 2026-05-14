# Système de Notifications par Email - UPay ULPGL

## Vue d'ensemble

Ce document décrit le système de notifications par email implémenté dans l'application UPay ULPGL. Le système permet d'envoyer automatiquement des emails de notification aux différents acteurs (étudiants, comptabilité, faculté, admin) lors d'événements importants.

## Architecture

### Composants

1. **EmailHelper** (`app/helpers/EmailHelper.php`)
   - Classe helper pour gérer l'envoi d'emails via PHPMailer
   - Utilise la configuration SMTP définie dans `config/database.php`
   - Fournit des templates HTML prédéfinis pour différents types de notifications

2. **Notification Model** (`app/models/Notification.php`)
   - Modèle étendu pour inclure l'envoi d'emails
   - Chaque méthode de notification crée maintenant une entrée dans la base de données ET envoie un email
   - Méthodes privées pour l'envoi d'emails spécifiques

3. **Contrôleurs mis à jour**
   - `EtudiantController.php`
   - `ComptabiliteController.php`
   - `FaculteController.php`
   - `AdminController.php`

## Configuration

La configuration SMTP est définie dans `config/database.php`:

```php
// Configuration email
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'davidmvunabo470@gmail.com');
define('MAIL_PASSWORD', 'nnjk irpg uhqm txrn');
define('MAIL_FROM', 'noreply@ulpgl.ac.cd');
define('MAIL_FROM_NAME', 'UPay ULPGL');
```

## Types de Notifications

### 1. Notifications Étudiant

#### Paiement soumis
- **Déclencheur**: Lorsqu'un étudiant soumet un nouveau paiement
- **Destinataire**: Étudiant
- **Contenu**: Détails du paiement soumis, montant, numéro de transaction
- **Méthode**: `Notification::notifyPaymentSubmitted()`

#### Paiement validé
- **Déclencheur**: Lorsqu'un paiement est validé (par faculté ou comptabilité)
- **Destinataire**: Étudiant
- **Contenu**: Confirmation de validation, lien vers le reçu
- **Méthode**: `Notification::notifyPaymentValidated()`

#### Paiement rejeté
- **Déclencheur**: Lorsqu'un paiement est rejeté
- **Destinataire**: Étudiant
- **Contenu**: Motif du rejet, instructions pour présenter les justificatifs
- **Méthode**: `Notification::notifyPaymentRejected()`

#### Rappel de paiement
- **Déclencheur**: Système de rappel automatique (à implémenter)
- **Destinataire**: Étudiant
- **Contenu**: Détails du paiement en attente, date limite
- **Méthode**: `Notification::notifyPaymentReminder()`

### 2. Notifications Faculté

#### Nouveau paiement à valider
- **Déclencheur**: Lorsqu'un étudiant soumet un paiement
- **Destinataire**: Faculté concernée
- **Contenu**: Détails de l'étudiant et du paiement
- **Méthode**: `Notification::notifyNewPaymentToFaculte()`

### 3. Notifications Comptabilité

#### Nouveau paiement à traiter
- **Déclencheur**: Lorsqu'un paiement est validé par la faculté
- **Destinataire**: Service comptabilité
- **Contenu**: Détails du paiement validé par la faculté
- **Méthode**: `Notification::notifyNewPaymentToComptabilite()`

### 4. Notifications Admin

#### Compte validé
- **Déclencheur**: Lorsqu'un admin valide un compte (faculté ou comptabilité)
- **Destinataire**: Utilisateur du compte validé
- **Contenu**: Confirmation de validation du compte
- **Méthode**: `Notification::notifyAccountValidated()`

#### Compte bloqué
- **Déclencheur**: Lorsqu'un admin bloque un compte
- **Destinataire**: Utilisateur du compte bloqué
- **Contenu**: Raison du blocage
- **Méthode**: `Notification::notifyAccountBlocked()`

## Templates d'Emails

Le système utilise des templates HTML professionnels avec:

- En-tête avec logo UPay ULPGL
- Corps du message avec mise en forme CSS
- Pied de page avec informations de contact
- Styles CSS intégrés pour compatibilité maximale
- Encodage UTF-8 pour les caractères spéciaux

### Templates disponibles

1. `getPaymentSubmittedTemplate()` - Paiement soumis
2. `getPaymentValidatedTemplate()` - Paiement validé
3. `getPaymentRejectedTemplate()` - Paiement rejeté
4. `getNewPaymentToFaculteTemplate()` - Nouveau paiement pour faculté
5. `getNewPaymentToComptabiliteTemplate()` - Nouveau paiement pour comptabilité
6. `getAccountValidatedTemplate()` - Compte validé
7. `getAccountBlockedTemplate()` - Compte bloqué
8. `getPaymentReminderTemplate()` - Rappel de paiement

## Utilisation

### Exemple d'utilisation dans un contrôleur

```php
// Notifier un étudiant que son paiement a été validé
$this->notificationModel->notifyPaymentValidated(
    $etudiantId,           // ID de l'étudiant
    $paiementId,           // ID du paiement
    $typeFrais             // Type de frais (ex: "Frais d'inscription")
);
```

Cette méthode va:
1. Créer une notification dans la base de données
2. Envoyer un email automatiquement à l'étudiant
3. Logger les erreurs si l'envoi échoue

### Envoi d'email direct avec EmailHelper

```php
require_once 'app/helpers/EmailHelper.php';
$emailHelper = new EmailHelper();

// Envoyer un email simple
$emailHelper->sendEmail(
    'destinataire@example.com',
    'Sujet de l\'email',
    'Contenu de l\'email',
    true  // true pour HTML, false pour texte brut
);

// Envoyer un email avec pièce jointe
$emailHelper->sendEmailWithAttachment(
    'destinataire@example.com',
    'Sujet',
    'Contenu',
    '/chemin/vers/fichier.pdf',
    'nom_fichier.pdf',
    true
);
```

## Gestion des Erreurs

Le système inclut une gestion robuste des erreurs:

- Les erreurs d'envoi d'emails sont loggées dans le fichier d'erreur PHP
- Les notifications dans la base de données sont créées même si l'envoi d'email échoue
- Les méthodes retournent `true` en cas de succès, `false` en cas d'échec
- Les exceptions sont capturées pour éviter d'interrompre le flux de l'application

## Sécurité

- Les mots de passe SMTP sont stockés dans les constantes de configuration
- Les emails sont envoyés via une connexion sécurisée (STARTTLS)
- Les templates HTML sont échappés pour éviter les injections XSS
- Les adresses email sont validées avant l'envoi

## Personnalisation

### Modifier les templates

Pour personnaliser les templates d'emails, modifiez les méthodes correspondantes dans `app/helpers/EmailHelper.php`:

```php
public function getPaymentValidatedTemplate($etudiantNom, $typeFrais, $montant) {
    $content = "
        <h2>Votre paiement a été validé !</h2>
        <p>Bonjour <strong>{$etudiantNom}</strong>,</p>
        <!-- Votre contenu personnalisé ici -->
    ";
    
    return $this->getTemplate($content, 'Paiement validé - UPay ULPGL');
}
```

### Modifier la configuration SMTP

Pour changer la configuration SMTP, modifiez `config/database.php`:

```php
define('MAIL_HOST', 'votre.smtp.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'votre@email.com');
define('MAIL_PASSWORD', 'votre_mot_de_passe');
define('MAIL_FROM', 'noreply@ulpgl.ac.cd');
define('MAIL_FROM_NAME', 'UPay ULPGL');
```

## Dépannage

### Les emails ne sont pas envoyés

1. Vérifiez la configuration SMTP dans `config/database.php`
2. Vérifiez que PHPMailer est installé (`composer require phpmailer/phpmailer`)
3. Vérifiez les logs d'erreurs PHP
4. Testez la connexion SMTP avec un outil externe

### Les emails arrivent dans le spam

1. Vérifiez les enregistrements SPF/DKIM de votre domaine
2. Assurez-vous que l'adresse email d'envoi est correctement configurée
3. Vérifiez que le contenu n'est pas marqué comme spam

### Erreur de connexion SMTP

1. Vérifiez que le port SMTP est correct (587 pour STARTTLS, 465 pour SSL)
2. Vérifiez que le mot de passe d'application est correct (pour Gmail)
3. Vérifiez que votre pare-feu n'est pas bloquer le port SMTP

## Améliorations Futures

Possibles améliorations du système:

1. **Queue d'emails**: Implémenter une file d'attente pour les emails
2. **Templates dynamiques**: Permettre la personnalisation des templates via la base de données
3. **Statistiques d'emails**: Suivre les taux d'ouverture et de clic
4. **Rappels automatiques**: Implémenter un système de rappel pour les paiements en attente
5. **Préférences utilisateur**: Permettre aux utilisateurs de choisir les types de notifications à recevoir

## Dépendances

- PHPMailer 7.0+ (installé via Composer)
- PHP 8.0+
- Extension PHP: openssl, mbstring, json

## Support

Pour toute question ou problème concernant le système de notifications par email, contactez l'équipe technique UPay ULPGL.
