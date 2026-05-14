# UPay - Système de Gestion des Paiements Frais Académiques

## ULPGL Goma - République Démocratique du Congo

---

## 📋 Description

UPay est une application web robuste et professionnelle développée en PHP/MySQL avec Bootstrap pour la gestion des paiements des frais académiques à l'ULPGL Goma. Le système permet une gestion complète des paiements avec validation en deux étapes, détection de fraude, notifications automatiques et génération de rapports.

### 🎯 Fonctionnalités Principales

#### 👨‍🎓 Module Étudiant
- ✅ Inscription en ligne avec informations complètes
- ✅ Tableau de bord personnalisé avec statistiques
- ✅ Déclaration de paiements avec upload de bordereau
- ✅ Historique des paiements avec statuts en temps réel
- ✅ Téléchargement de reçus PDF validés
- ✅ Gestion du profil personnel
- ✅ Suivi des frais à payer par promotion

#### 🏛️ Module Faculté
- ✅ Gestion des filières et promotions
- ✅ Configuration des frais par promotion
- ✅ Validation des paiements (1ère étape)
- ✅ Analyse automatique des bordereaux (détection de fraude)
- ✅ Génération de listes d'étudiants (PDF/Excel)
- ✅ Rapports de paiements par critères multiples
- ✅ Recherche et consultation d'étudiants
- ✅ Statistiques et graphiques

#### 💰 Module Comptabilité
- ✅ Validation finale des paiements (2ème étape)
- ✅ Traitement et analyse des bordereaux
- ✅ Gestion des rejets avec notification
- ✅ Rapports consolidés par période
- ✅ Recherche avancée d'étudiants
- ✅ Statistiques financières
- ✅ Export de données (PDF/Excel)

#### ⚙️ Module Administrateur
- ✅ Gestion centralisée des étudiants
- ✅ Blocage/déblocage de comptes
- ✅ Validation des comptes facultés/comptabilités
- ✅ Gestion des années académiques
- ✅ Vue d'ensemble du système
- ✅ Statistiques globales

### 🔐 Sécurité
- 🔒 Authentification sécurisée avec hash bcrypt
- 🛡️ Protection CSRF sur tous les formulaires
- 🔐 Validation et sanitation des entrées
- 📁 Upload sécurisé avec vérification de fichiers
- 🔍 Analyse anti-fraude des bordereaux
- 📝 Logs d'audit complets

---

## 🚀 Installation

### Prérequis

- **PHP** 8.0 ou supérieur
- **MySQL** 5.7 ou supérieur / **MariaDB** 10.3+
- **Apache** ou **Nginx** avec mod_rewrite
- **Extensions PHP** : PDO, GD, mbstring, fileinfo

### Étapes d'Installation

#### 1. Configuration de la Base de Données

```sql
-- Créer la base de données
CREATE DATABASE ulpgl_paiement CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Importer le schéma
mysql -u root -p ulpgl_paiement < database/schema.sql
```

#### 2. Configuration de l'Application

1. **Copier les fichiers** dans le répertoire web de votre serveur
2. **Configurer la base de données** dans `config/database.php` :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ulpgl_paiement');
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');
```

3. **Définir l'URL de l'application** dans `config/database.php` :

```php
define('APP_URL', 'http://votre-domaine.com');
```

#### 3. Configuration des Permissions

```bash
# Linux/Mac
chmod 755 uploads/
chmod 755 uploads/bordereaux/
chmod 755 uploads/recus/
chmod 755 uploads/tmp/

# Windows - Donner les permissions en écriture au répertoire uploads
```

#### 4. Configuration Apache

Assurez-vous que le module `mod_rewrite` est activé et que le `.htaccess` est autorisé.

#### 5. Première Connexion

**Compte Administrateur par défaut :**
- **Nom d'utilisateur :** `admin`
- **Mot de passe :** `admin123`
- ⚠️ **Changez immédiatement ce mot de passe !**

---

## 📚 Utilisation

### 🔑 Types d'Utilisateurs

#### 1. **Étudiant**
- Accès via numéro matricule et mot de passe
- Inscription en ligne avec informations académiques
- Déclaration de paiements avec bordereau
- Suivi des paiements et téléchargement de reçus

#### 2. **Faculté**
- Compte créé par la faculté, validé par l'admin
- Configuration des frais académiques
- Validation des paiements (première étape)
- Génération de rapports et statistiques

#### 3. **Comptabilité**
- Compte créé par la comptabilité, validé par l'admin
- Validation finale des paiements
- Traitement des rejets
- Rapports financiers

#### 4. **Administrateur**
- Accès complet au système
- Gestion des utilisateurs et comptes
- Configuration des années académiques
- Supervision générale

### 📝 Workflow des Paiements

1. **Étudiant** effectue un paiement (Cash Express ou agent facultaire)
2. **Étudiant** déclare le paiement en ligne avec upload du bordereau
3. **Faculté** valide le paiement (vérification initiale)
4. **Comptabilité** valide définitivement ou rejette
5. **Étudiant** reçoit notification et peut télécharger le reçu

### 🔍 Détection de Fraude

Le système analyse automatiquement les bordereaux uploadés :
- Vérification des métadonnées EXIF
- Détection de logiciels de traitement d'images
- Analyse de la cohérence du document
- Score de risque calculé automatiquement

---

## 🛠️ Architecture Technique

### Structure MVC

```
├── app/
│   ├── controllers/     # Contrôleurs
│   ├── models/          # Modèles de données
│   ├── views/           # Vues (interface)
│   ├── helpers/         # Classes utilitaires
│   └── core/           # Classes de base
├── config/             # Configuration
├── assets/             # CSS, JS, images
├── uploads/            # Fichiers uploadés
├── database/           # Schéma SQL
└── index.php           # Point d'entrée
```

### Modèles de Données

- **Étudiants** : Informations personnelles et académiques
- **Facultés** : Gestion des facultés et départements
- **Comptabilités** : Comptables et services
- **Paiements** : Déclarations et validations
- **Frais** : Configuration des montants
- **Notifications** : Système de messaging
- **Logs** : Traçabilité complète

### Technologies Utilisées

- **Backend :** PHP 8+ (MVC Pattern)
- **Base de Données :** MySQL 5.7+
- **Frontend :** Bootstrap 5, JavaScript ES6
- **Styling :** CSS3 avec animations
- **Charts :** Chart.js pour les statistiques
- **Alerts :** SweetAlert2
- **Icons :** Bootstrap Icons

---

## 📊 Fonctionnalités Avancées

### 📧 Notifications

- **Email :** Confirmation d'envoi, validation, rejet
- **Interface :** Notifications en temps réel
- **Historique :** Traçabilité complète

### 📈 Rapports

- **PDF :** Reçus, listes d'étudiants, rapports
- **Excel :** Données exportables pour analyse
- **Graphiques :** Visualisation des statistiques
- **Filtres :** Critères multiples (faculté, promotion, période)

### 🔄 Workflow Automatisé

- Validation en deux étapes
- Notifications automatiques
- Génération de reçus PDF
- Analyse anti-fraude automatique
- Archivage des données

---

## 🐛 Dépannage

### Problèmes Courants

#### Erreur de Connexion à la Base de Données
```php
// Vérifier les paramètres dans config/database.php
// Tester la connexion MySQL
```

#### Upload de Fichiers Ne Fonctionne Pas
```bash
# Vérifier les permissions
chmod 755 uploads/
# Vérifier la configuration PHP (upload_max_filesize, post_max_size)
```

#### Page 404 sur toutes les Pages
```bash
# Vérifier que mod_rewrite est activé
# Vérifier la configuration .htaccess
```

### Logs

Les erreurs sont loggées dans :
- Logs Apache/Nginx
- Console du navigateur (JavaScript)
- Messages d'erreur PHP

---

## 🔒 Sécurité

### Bonnes Pratiques Implémentées

- ✅ **Hash sécurisé** des mots de passe (bcrypt)
- ✅ **Protection CSRF** sur tous les formulaires
- ✅ **Validation/sanitation** des entrées utilisateur
- ✅ **Requêtes préparées** (prévention SQL injection)
- ✅ **Upload sécurisé** avec validation stricte
- ✅ **Headers de sécurité** (.htaccess)
- ✅ **Sessions sécurisées** avec régénération d'ID

### Recommandations

1. **Changez** le mot de passe admin par défaut
2. **Configurez HTTPS** en production
3. **Sauvegardez** régulièrement la base de données
4. **Mettez à jour** régulièrement PHP et MySQL
5. **Surveillez** les logs d'accès et d'erreur

---

## 📞 Support

### Contact

- **Développeur :** Système développé pour ULPGL Goma
- **Version :** 1.0.0
- **Date :** 2024

### Documentation Technique

- Code entièrement commenté
- Architecture MVC documentée
- Modèles de données référencés
- API endpoints documentés

---

## 📝 Licence

Ce système est développé exclusivement pour l'ULPGL Goma.
Tous droits réservés.

---

## 🎓 ULPGL Goma

**Université Libre des Pays des Grands Lacs**
Goma, République Démocratique du Congo

---

*UPay - Simplifier la gestion des paiements académiques* ✨
