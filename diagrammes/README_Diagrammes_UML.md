# Documentation Complète des Diagrammes UML - Système UPay

## Vue d'Ensemble

Ce dossier contient l'ensemble des diagrammes UML et de la documentation d'analyse pour le système UPay (Université Payement) développé pour l'ULPGL Goma. Le système permet la gestion complète des paiements académiques avec validation par les facultés et la comptabilité centrale.

## 📁 Structure des Fichiers

### 📋 Documentation d'Analyse
- **`01_Analyse_Besoins.md`** - Analyse complète des besoins fonctionnels et non-fonctionnels

### 🏗️ Architecture d'Entreprise
- **`02_EA_Diagram.puml`** - Diagramme d'Architecture d'Entreprise du système complet

### 👥 Cas d'Usage par Module
- **`03_UC_Etudiant.puml`** - Cas d'usage du module Étudiant
- **`04_UC_Faculte.puml`** - Cas d'usage du module Facultad
- **`05_UC_Comptabilite.puml`** - Cas d'usage du module Comptabilité
- **`06_UC_Admin.puml`** - Cas d'usage du module Administration

### 🔄 Diagrammes d'Activités (Processus)
- **`07_Activite_Paiement.puml`** - Processus complet de paiement
- **`08_Activite_Authentification.puml`** - Processus d'authentification multi-rôles
- **`09_Activite_Validation_Paiement.puml`** - Processus de validation de paiement

### 📡 Diagrammes de Séquences
- **`10_Sequence_Paiement_Complet.puml`** - Séquence complète de paiement avec validation
- **`11_Sequence_Authentification.puml`** - Séquence d'authentification multi-rôles

### 🏛️ Diagrammes de Classes
- **`12_Classe_Etudiant.puml`** - Diagramme de classes du module Étudiant
- **`13_Classe_Admin.puml`** - Diagramme de classes du module Administration

### 📊 Spécifications Détaillées
- **`14_Tableaux_Specifications_UC.md`** - Tableaux complets de spécifications des cas d'usage

## 🎯 Résumé des Modules

### Module Étudiant
**Fonctionnalités principales :**
- Authentification via matricule
- Consultation et modification du profil
- Soumission de paiements avec upload de bordereaux
- Consultation de l'historique des paiements
- Changement d'année académique/promotion/filière (si frais payés)
- Gestion des notifications

### Module Facultad
**Fonctionnalités principales :**
- Authentification via email
- Gestion des filières (CRUD)
- Gestion des promotions (CRUD)
- Validation des paiements étudiants
- Consultation des étudiants par facultad
- Génération de rapports
- Recherche d'étudiants

### Module Comptabilité
**Fonctionnalités principales :**
- Authentification via email
- Validation définitive des paiements
- Génération de reçus automatiques
- Rejet de paiements avec justification
- Génération de rapports par période (quotidien, mensuel, annuel)
- Consultation des statistiques globales
- Recherche de paiements par étudiant

### Module Administration
**Fonctionnalités principales :**
- Authentification via username
- Gestion des années académiques
- Validation des comptes facultades et comptabilité
- Blocage/déblocage d'étudiants
- Configuration du système
- Gestion des types de frais
- Consultation des statistiques globales
- Système d'audit et traçabilité

## 🔄 Processus Métier Clés

### 1. Processus de Paiement Complet
```
Étudiant soumet paiement → Facultad valide → Comptabilité valide → Reçu généré
```

### 2. Processus d'Authentification
```
Sélection type utilisateur → Vérification credentials → Création session → Redirection dashboard
```

### 3. Processus de Validation
```
Vérification bordereau → Validation montant → Détection fraude → Validation finale → Archivage
```

## 🏗️ Architecture du Système

Le système suit une architecture en couches :

1. **Couche Présentation** : Interfaces web responsive
2. **Couche Application** : Services métier (Auth, Paiement, Notification, Rapport)
3. **Couche Logique Métier** : Gestionnaires (StudentMgr, FacultyMgr, PaymentMgr)
4. **Couche Accès Données** : DAO (Data Access Objects)
5. **Couche Données** : Base MySQL avec tables optimisées

## 👥 Acteurs du Système

| **Acteur** | **Rôle** | **Responsabilités** |
|------------|----------|-------------------|
| **Étudiant** | Paiement des frais | Soumettre paiements, consulter statut |
| **Facultad** | Validation académique | Gérer filières/promotions, valider paiements |
| **Comptabilité** | Validation financière | Validation définitive, génération reçus |
| **Administrateur** | Supervision système | Configuration, validation comptes, audit |

## 📊 Statistiques du Système

- **41 cas d'usage** identifiés et spécifiés
- **4 modules** principaux
- **15 tables** de base de données
- **3 processus** métier principaux modélisés
- **Architecture 7 couches** définie

## 🔒 Sécurité et Conformité

- **Chiffrement** : Mots de passe avec bcrypt
- **Sessions** : Régénération d'ID pour sécurité
- **Audit** : Traçabilité complète de toutes les actions
- **Validation** : Contrôles côté client et serveur
- **RBAC** : Contrôle d'accès basé sur les rôles

## 📈 Performance et Scalabilité

- **Temps de réponse** : < 3 secondes pour requêtes principales
- **Concurrence** : Support 1000+ utilisateurs simultanés
- **Indexation** : Optimisation base de données
- **Pagination** : Gestion des listes volumineuses

## 🛠️ Technologies Utilisées

- **Backend** : PHP 8.0+ avec architecture MVC
- **Base de données** : MySQL 8.0+
- **Frontend** : HTML5, CSS3, JavaScript
- **Sécurité** : bcrypt, sessions sécurisées
- **Upload** : Gestion fichiers avec hash SHA256

## 📋 Guide d'Utilisation des Diagrammes

### Pour visualiser les diagrammes PlantUML :
1. Utiliser un visualiseur PlantUML en ligne
2. Installer l'extension PlantUML dans votre IDE
3. Utiliser l'outil PlantUML local

### Pour modifier les diagrammes :
1. Éditer les fichiers .puml
2. Respecter la syntaxe PlantUML
3. Tester le rendu après modifications

## 📞 Support et Maintenance

Ce système de diagrammes est conçu pour être :
- **Maintenable** : Code propre et commenté
- **Évolutif** : Architecture modulaire
- **Documenté** : Spécifications détaillées
- **Testable** : Cas d'usage clairement définis

---

**Développé pour ULPGL Goma - République Démocratique du Congo**  
**Version : 1.0**  
**Date : Décembre 2025**