# Analyse des Besoins - Système UPay

## Description du Système
UPay (Université Payement) est un système de gestion des paiements académiques développé pour l'ULPGL Goma en République Démocratique du Congo. Il permet la gestion complète des paiements étudiants avec validation par les facultés et la comptabilité centrale.

## 1. Besoins Fonctionnels

### 1.1 Gestion des Utilisateurs et Authentification
- **UC001** : Authentification multi-rôles (Étudiant, Faculté, Comptabilité, Admin)
- **UC002** : Inscription des étudiants avec validation automatique
- **UC003** : Inscription des facultés avec validation par l'admin
- **UC004** : Inscription de la comptabilité avec validation par l'admin
- **UC005** : Gestion des profils utilisateurs
- **UC006** : Déconnexion sécurisée

### 1.2 Gestion des Étudiants
- **UC007** : Consultation du profil étudiant
- **UC008** : Modification des informations personnelles
- **UC009** : Changement d'année académique, filière et promotion (si frais payés)
- **UC010** : Consultation de l'historique des paiements
- **UC011** : Consultation des frais dus

### 1.3 Gestion des Facultés
- **UC012** : Gestion des filières (CRUD)
- **UC013** : Gestion des promotions (CRUD)
- **UC014** : Consultation des étudiants par faculté
- **UC015** : Validation des paiements étudiants
- **UC016** : Génération de rapports par faculté
- **UC017** : Recherche d'étudiants

### 1.4 Gestion des Paiements
- **UC018** : Soumission d'un paiement par l'étudiant
- **UC019** : Upload de bordereau de paiement
- **UC020** : Validation des paiements par la faculté
- **UC021** : Validation des paiements par la comptabilité
- **UC022** : Génération de reçus
- **UC023** : Rejet de paiement avec justification

### 1.5 Gestion de la Comptabilité
- **UC024** : Consultation globale des paiements
- **UC025** : Recherche de paiements par étudiant
- **UC026** : Génération de rapports par période
- **UC027** : Génération de rapports mensuels
- **UC028** : Génération de rapports annuels
- **UC029** : Consultation des statistiques globales

### 1.6 Gestion Administrative
- **UC030** : Gestion des années académiques
- **UC031** : Validation des comptes facultés
- **UC032** : Validation des comptes comptabilité
- **UC033** : Blocage/déblocage d'étudiants
- **UC034** : Configuration du système
- **UC035** : Consultation des statistiques globales

### 1.7 Système de Notifications
- **UC036** : Envoi de notifications par email
- **UC037** : Consultation des notifications
- **UC038** : Marquage des notifications comme lues

### 1.8 Système d'Audit
- **UC039** : Historique des actions utilisateurs
- **UC040** : Traçabilité complète des paiements
- **UC041** : Archivage des paiements validés

## 2. Besoins Non-Fonctionnels

### 2.1 Sécurité
- **NF001** : Chiffrement des mots de passe avec bcrypt
- **NF002** : Sessions sécurisées avec régénération d'ID
- **NF003** : Protection contre les attaques par injection SQL
- **NF004** : Validation et échappement des données utilisateur
- **NF005** : Contrôle d'accès basé sur les rôles (RBAC)
- **NF006** : Détection automatique de fraude sur les paiements

### 2.2 Performance
- **NF007** : Temps de réponse < 3 secondes pour les requêtes principales
- **NF008** : Support de 1000+ utilisateurs concurrents
- **NF009** : Indexation optimisée des bases de données
- **NF010** : Pagination pour les listes importantes

### 2.3 Disponibilité
- **NF011** : Uptime de 99% minimum
- **NF012** : Sauvegarde automatique quotidienne
- **NF013** : Gestion des erreurs avec messages explicites

### 2.4 Intégrité des Données
- **NF014** : Contraintes d'intégrité référentielle en base
- **NF015** : Transactions atomiques pour les opérations critiques
- **NF016** : Validation des données côté serveur et client

### 2.5 Audit et Traçabilité
- **NF017** : Logging complet de toutes les actions
- **NF018** : Historique horodaté des modifications
- **NF019** : Hash SHA256 pour l'intégrité des fichiers uploadés

### 2.6 Interface Utilisateur
- **NF020** : Interface responsive (mobile-friendly)
- **NF021** : Messages d'erreur en français
- **NF022** : Navigation intuitive
- **NF023** : Feedback visuel pour les actions utilisateur

### 2.7 Compatibilité
- **NF024** : Compatible PHP 8.0+
- **NF025** : Compatible MySQL 8.0+
- **NF026** : Compatible navigateurs modernes (Chrome, Firefox, Safari, Edge)

### 2.8 Maintenabilité
- **NF027** : Architecture MVC propre
- **NF028** : Code commenté et documenté
- **NF029** : Séparation des responsabilités
- **NF030** : Configuration externe (fichiers de config)

## 3. Contraintes du Système

### 3.1 Contraintes Techniques
- **CT001** : Développement en PHP avec architecture MVC
- **CT002** : Base de données MySQL
- **CT003** : Interface web responsive
- **CT004** : Upload de fichiers images pour les bordereaux

### 3.2 Contraintes Métier
- **CT005** : Validation des paiements en deux étapes (faculté puis comptabilité)
- **CT006** : Un étudiant ne peut changer de filière/promotion qu'après avoir payé tous ses frais
- **CT007** : Chaque paiement génère un numéro de transaction unique
- **CT008** : Archivage automatique des paiements validés

### 3.3 Contraintes Légales
- **CT009** : Conservation des données selon la législation congolaise
- **CT010** : Traçabilité complète pour audit financier

## 4. Acteurs du Système

### 4.1 Acteurs Principaux
- **Étudiant** : Utilise le système pour payer ses frais et consulter son statut
- **Faculté** : Gère les filières, promotions, valide les paiements étudiants
- **Comptabilité** : Valide définitivement les paiements et génère les rapports
- **Administrateur** : Gère le système et valide les comptes facultades/comptabilité

### 4.2 Acteurs Secondaires
- **Système** : Automatisation des notifications et archivage
- **Base de Données** : Stockage et intégrité des données

## 5. Diagramme de Contexte
Le système UPay interagit avec :
- Les étudiants (inscription, paiement, consultation)
- Les facultés (gestion académique, validation)
- La comptabilité (validation finale, rapports)
- L'administrateur (configuration, supervision)
- Le système d'email (notifications)
- Le système de fichiers (stockage des bordereaux)