-- =====================================================
-- UPay - Système de gestion des paiements académiques
-- ULPGL Goma - République Démocratique du Congo
-- Base de données MySQL
-- =====================================================

CREATE DATABASE IF NOT EXISTS upay_ulpgl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE upay_ulpgl;

-- =====================================================
-- Table des années académiques
-- =====================================================
CREATE TABLE IF NOT EXISTS annees_academiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    annee VARCHAR(20) NOT NULL UNIQUE COMMENT 'Ex: 2024-2025',
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    est_active TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table des facultés
-- =====================================================
CREATE TABLE IF NOT EXISTS facultes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    sigle VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    description TEXT,
    est_valide TINYINT(1) DEFAULT 0 COMMENT 'Validé par admin',
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table des filières
-- =====================================================
CREATE TABLE IF NOT EXISTS filieres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculte_id INT NOT NULL,
    nom VARCHAR(255) NOT NULL,
    code VARCHAR(20) NOT NULL,
    description TEXT,
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (faculte_id) REFERENCES facultes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_filiere_faculte (faculte_id, code)
) ENGINE=InnoDB;

-- =====================================================
-- Table des promotions
-- =====================================================
CREATE TABLE IF NOT EXISTS promotions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filiere_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL COMMENT 'Ex: L1, L2, L3, M1, M2',
    niveau INT NOT NULL COMMENT '1=L1, 2=L2, etc.',
    description TEXT,
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (filiere_id) REFERENCES filieres(id) ON DELETE CASCADE,
    UNIQUE KEY unique_promotion_filiere (filiere_id, nom)
) ENGINE=InnoDB;

-- =====================================================
-- Table des types de frais
-- =====================================================
CREATE TABLE IF NOT EXISTS types_frais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL COMMENT 'Ex: Frais académiques, Frais de laboratoire',
    code VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table des frais par promotion
-- =====================================================
CREATE TABLE IF NOT EXISTS frais_promotion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    promotion_id INT NOT NULL,
    type_frais_id INT NOT NULL,
    annee_academique_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL COMMENT 'Montant en USD',
    nombre_tranches INT DEFAULT 1 COMMENT 'Nombre de tranches autorisées',
    date_limite DATE,
    description TEXT,
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (promotion_id) REFERENCES promotions(id) ON DELETE CASCADE,
    FOREIGN KEY (type_frais_id) REFERENCES types_frais(id) ON DELETE CASCADE,
    FOREIGN KEY (annee_academique_id) REFERENCES annees_academiques(id) ON DELETE CASCADE,
    UNIQUE KEY unique_frais (promotion_id, type_frais_id, annee_academique_id)
) ENGINE=InnoDB;

-- =====================================================
-- Table des étudiants
-- =====================================================
CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL UNIQUE,
    nom_complet VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    faculte_id INT NOT NULL,
    filiere_id INT NOT NULL,
    promotion_id INT NOT NULL,
    annee_academique_id INT NOT NULL,
    adresse TEXT,
    telephone VARCHAR(20),
    photo VARCHAR(255),
    est_actif TINYINT(1) DEFAULT 1,
    est_bloque TINYINT(1) DEFAULT 0,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (faculte_id) REFERENCES facultes(id),
    FOREIGN KEY (filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (promotion_id) REFERENCES promotions(id),
    FOREIGN KEY (annee_academique_id) REFERENCES annees_academiques(id)
) ENGINE=InnoDB;

-- =====================================================
-- Table de la comptabilité
-- =====================================================
CREATE TABLE IF NOT EXISTS comptabilite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    sigle VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    est_valide TINYINT(1) DEFAULT 0 COMMENT 'Validé par admin',
    est_actif TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table des administrateurs
-- =====================================================
CREATE TABLE IF NOT EXISTS administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE DEFAULT 'admin',
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL DEFAULT 'Administrateur',
    email VARCHAR(255),
    derniere_connexion TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table des paiements
-- =====================================================
CREATE TABLE IF NOT EXISTS paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    frais_promotion_id INT NOT NULL,
    montant DECIMAL(10,2) NOT NULL COMMENT 'Montant payé en USD',
    numero_transaction VARCHAR(100) NOT NULL UNIQUE,
    agent_paiement VARCHAR(255) NOT NULL COMMENT 'Agent Cash Express ou Facultaire',
    fichier_bordereau VARCHAR(255) NOT NULL COMMENT 'Chemin du fichier uploadé',
    fichier_original_name VARCHAR(255),
    fichier_hash VARCHAR(64) COMMENT 'Hash SHA256 du fichier',
    fichier_metadata JSON COMMENT 'Métadonnées du fichier',
    statut ENUM('en_attente', 'valide', 'rejete') DEFAULT 'en_attente',
    motif_rejet TEXT,
    date_limite_justification DATE COMMENT 'Date limite pour justification en cas de rejet',
    valide_par_faculte TINYINT(1) DEFAULT 0,
    faculte_validateur_id INT,
    date_validation_faculte TIMESTAMP NULL,
    valide_par_comptabilite TINYINT(1) DEFAULT 0,
    comptabilite_validateur_id INT,
    date_validation_comptabilite TIMESTAMP NULL,
    numero_recu VARCHAR(50) UNIQUE,
    analyse_fraude TEXT COMMENT 'Résultats de l\analyse de fraude',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
    FOREIGN KEY (frais_promotion_id) REFERENCES frais_promotion(id),
    FOREIGN KEY (faculte_validateur_id) REFERENCES facultes(id),
    FOREIGN KEY (comptabilite_validateur_id) REFERENCES comptabilite(id)
) ENGINE=InnoDB;

-- =====================================================
-- Table des notifications
-- =====================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destinataire_type ENUM('etudiant', 'faculte', 'comptabilite', 'admin') NOT NULL,
    destinataire_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'danger') DEFAULT 'info',
    lien VARCHAR(255),
    est_lu TINYINT(1) DEFAULT 0,
    envoye_par_email TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table des logs/historique
-- =====================================================
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_type ENUM('etudiant', 'faculte', 'comptabilite', 'admin') NOT NULL,
    utilisateur_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    donnees_avant JSON,
    donnees_apres JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Table d'archivage des paiements
-- =====================================================
CREATE TABLE IF NOT EXISTS archives_paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    paiement_id INT NOT NULL,
    etudiant_matricule VARCHAR(50) NOT NULL,
    etudiant_nom VARCHAR(255) NOT NULL,
    faculte_nom VARCHAR(255) NOT NULL,
    filiere_nom VARCHAR(255) NOT NULL,
    promotion_nom VARCHAR(100) NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    type_frais VARCHAR(255) NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    numero_transaction VARCHAR(100) NOT NULL,
    numero_recu VARCHAR(50),
    statut VARCHAR(20) NOT NULL,
    date_paiement TIMESTAMP NOT NULL,
    date_validation TIMESTAMP NULL,
    validateur_type VARCHAR(50),
    validateur_nom VARCHAR(255),
    fichier_bordereau VARCHAR(255),
    donnees_completes JSON,
    archived_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Insertion des données initiales
-- =====================================================

-- Administrateur par défaut (mot de passe: admin123)
INSERT INTO administrateurs (username, mot_de_passe, nom, email) VALUES 
('admin', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/X4.VTtYn.Pjjj.Kq2', 'Administrateur Système', 'admin@ulpgl.ac.cd');

-- Types de frais par défaut
INSERT INTO types_frais (nom, code, description) VALUES 
('Frais Académiques', 'ACAD', 'Frais académiques annuels'),
('Frais de Laboratoire', 'LABO', 'Frais pour les travaux pratiques en laboratoire'),
('Frais de Bibliothèque', 'BIBLIO', 'Frais daccès à la bibliothèque'),
('Frais dInscription', 'INSCR', 'Frais dinscription annuelle'),
('Frais de Mémoire/TFC', 'MEMOIRE', 'Frais pour le travail de fin de cycle'),
('Frais de Stage', 'STAGE', 'Frais de stage académique'),
('Frais dExamen', 'EXAM', 'Frais pour les sessions dexamens'),
('Frais de Carte dÉtudiant', 'CARTE', 'Frais pour la carte détudiant');

-- Années académiques
INSERT INTO annees_academiques (annee, date_debut, date_fin, est_active) VALUES 
('2023-2024', '2023-10-01', '2024-09-30', 0),
('2024-2025', '2024-10-01', '2025-09-30', 1),
('2025-2026', '2025-10-01', '2026-09-30', 0);

-- =====================================================
-- Index pour optimisation
-- =====================================================
CREATE INDEX idx_etudiants_matricule ON etudiants(matricule);
CREATE INDEX idx_etudiants_faculte ON etudiants(faculte_id);
CREATE INDEX idx_etudiants_filiere ON etudiants(filiere_id);
CREATE INDEX idx_etudiants_promotion ON etudiants(promotion_id);
CREATE INDEX idx_paiements_etudiant ON paiements(etudiant_id);
CREATE INDEX idx_paiements_statut ON paiements(statut);
CREATE INDEX idx_paiements_date ON paiements(created_at);
CREATE INDEX idx_notifications_destinataire ON notifications(destinataire_type, destinataire_id);
CREATE INDEX idx_logs_utilisateur ON logs(utilisateur_type, utilisateur_id);
