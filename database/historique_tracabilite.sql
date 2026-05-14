-- =====================================================
-- Amélioration de la traçabilité des paiements
-- UPay - ULPGL Goma
-- Tables pour l'historique et la traçabilité
-- =====================================================

USE upay_ulpgl;

-- =====================================================
-- Table d'historique des inscriptions étudiant
-- =====================================================
CREATE TABLE IF NOT EXISTS historique_inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    nom_complet VARCHAR(255) NOT NULL,
    faculte_id INT NOT NULL,
    faculte_nom VARCHAR(255) NOT NULL,
    filiere_id INT NOT NULL,
    filiere_nom VARCHAR(255) NOT NULL,
    filiere_code VARCHAR(20) NOT NULL,
    promotion_id INT NOT NULL,
    promotion_nom VARCHAR(100) NOT NULL,
    promotion_niveau INT NOT NULL,
    annee_academique_id INT NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    date_debut_inscription TIMESTAMP NOT NULL,
    date_fin_inscription TIMESTAMP NULL,
    motif_changement TEXT,
    statut ENUM('active', 'terminee', 'abandonnee') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_etudiant_id (etudiant_id),
    INDEX idx_annee_academique (annee_academique_id),
    INDEX idx_faculte (faculte_id),
    INDEX idx_filiere (filiere_id),
    INDEX idx_promotion (promotion_id),
    INDEX idx_matricule (matricule)
) ENGINE=InnoDB;

-- =====================================================
-- Table d'historique des changements
-- =====================================================
CREATE TABLE IF NOT EXISTS historique_changements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    type_changement ENUM('filiere', 'promotion', 'annee_academique', 'faculte') NOT NULL,
    
    -- Informations avant changement
    ancienne_faculte_id INT,
    ancienne_faculte_nom VARCHAR(255),
    ancienne_filiere_id INT,
    ancienne_filiere_nom VARCHAR(255),
    ancienne_promotion_id INT,
    ancienne_promotion_nom VARCHAR(100),
    ancienne_annee_academique_id INT,
    ancienne_annee_academique VARCHAR(20),
    
    -- Informations après changement
    nouvelle_faculte_id INT,
    nouvelle_faculte_nom VARCHAR(255),
    nouvelle_filiere_id INT,
    nouvelle_filiere_nom VARCHAR(255),
    nouvelle_promotion_id INT,
    nouvelle_promotion_nom VARCHAR(100),
    nouvelle_annee_academique_id INT,
    nouvelle_annee_academique VARCHAR(20),
    
    -- Informations du changement
    date_changement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    motive_changement TEXT,
    est_paye_tous_frais TINYINT(1) DEFAULT 1,
    effectue_par ENUM('etudiant', 'admin', 'faculte') DEFAULT 'etudiant',
    commentaire TEXT,
    
    INDEX idx_etudiant_id (etudiant_id),
    INDEX idx_type_changement (type_changement),
    INDEX idx_date_changement (date_changement),
    INDEX idx_matricule (matricule)
) ENGINE=InnoDB;

-- =====================================================
-- Modification de la table des paiements pour inclure l'historique
-- =====================================================
ALTER TABLE paiements 
ADD COLUMN historique_inscription_id INT NULL COMMENT 'ID de l\'historique d\'inscription au moment du paiement',
ADD COLUMN faculte_nom VARCHAR(255) NULL COMMENT 'Nom de la faculté au moment du paiement',
ADD COLUMN filiere_nom VARCHAR(255) NULL COMMENT 'Nom de la filière au moment du paiement',
ADD COLUMN filiere_code VARCHAR(20) NULL COMMENT 'Code de la filière au moment du paiement',
ADD COLUMN promotion_nom VARCHAR(100) NULL COMMENT 'Nom de la promotion au moment du paiement',
ADD COLUMN promotion_niveau INT NULL COMMENT 'Niveau de la promotion au moment du paiement',
ADD COLUMN annee_academique VARCHAR(20) NULL COMMENT 'Année académique au moment du paiement';

-- =====================================================
-- Index pour optimisation des nouvelles colonnes
-- =====================================================
CREATE INDEX idx_paiements_historique ON paiements(historique_inscription_id);
CREATE INDEX idx_paiements_annee_academique ON paiements(annee_academique);
CREATE INDEX idx_paiements_faculte_nom ON paiements(faculte_nom);
CREATE INDEX idx_paiements_filiere_nom ON paiements(filiere_nom);
CREATE INDEX idx_paiements_promotion_nom ON paiements(promotion_nom);

-- =====================================================
-- Table de synthèse des paiements par historique d'inscription
-- =====================================================
CREATE TABLE IF NOT EXISTS synthese_paiements_historique (
    id INT AUTO_INCREMENT PRIMARY KEY,
    historique_inscription_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    
    -- Informations académiques
    faculte_nom VARCHAR(255) NOT NULL,
    filiere_nom VARCHAR(255) NOT NULL,
    promotion_nom VARCHAR(100) NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    
    -- Statistiques de paiements
    total_frais DECIMAL(10,2) DEFAULT 0,
    total_paye DECIMAL(10,2) DEFAULT 0,
    reste_a_payer DECIMAL(10,2) DEFAULT 0,
    nombre_paiements INT DEFAULT 0,
    nombre_paiements_valides INT DEFAULT 0,
    nombre_paiements_rejetes INT DEFAULT 0,
    nombre_paiements_en_attente INT DEFAULT 0,
    
    -- Statut final
    tous_frais_payes TINYINT(1) DEFAULT 0,
    date_derniere_maj TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_synthese (historique_inscription_id),
    INDEX idx_etudiant_id (etudiant_id),
    INDEX idx_matricule (matricule),
    INDEX idx_annee_academique (annee_academique),
    INDEX idx_faculte (faculte_nom),
    INDEX idx_filiere (filiere_nom)
) ENGINE=InnoDB;

-- =====================================================
-- Procédures pour initialiser l'historique
-- =====================================================

-- Insérer l'historique initial pour tous les étudiants existants
DELIMITER //
CREATE PROCEDURE InitialiserHistoriqueEtudiants()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE etudiant_id, faculte_id, filiere_id, promotion_id, annee_id INT;
    DECLARE matricule, nom_complet, faculte_nom, filiere_nom, filiere_code, promotion_nom, annee_academique VARCHAR(255);
    DECLARE niveau_promo INT;
    
    DECLARE cur CURSOR FOR 
        SELECT e.id, e.matricule, e.nom_complet, e.faculte_id, f.nom, 
               e.filiere_id, fi.nom, fi.code, e.promotion_id, p.nom, p.niveau,
               e.annee_academique_id, a.annee
        FROM etudiants e
        JOIN facultes f ON e.faculte_id = f.id
        JOIN filieres fi ON e.filiere_id = fi.id
        JOIN promotions p ON e.promotion_id = p.id
        JOIN annees_academiques a ON e.annee_academique_id = a.id;
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO etudiant_id, matricule, nom_complet, faculte_id, faculte_nom,
                         filiere_id, filiere_nom, filiere_code, promotion_id, promotion_nom, 
                         niveau_promo, annee_id, annee_academique;
        
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Insérer l'historique initial
        INSERT INTO historique_inscriptions 
        (etudiant_id, matricule, nom_complet, faculte_id, faculte_nom, filiere_id, 
         filiere_nom, filiere_code, promotion_id, promotion_nom, promotion_niveau,
         annee_academique_id, annee_academique, date_debut_inscription, statut)
        VALUES 
        (etudiant_id, matricule, nom_complet, faculte_id, faculte_nom, filiere_id,
         filiere_nom, filiere_code, promotion_id, promotion_nom, niveau_promo,
         annee_id, annee_academique, NOW(), 'active');
         
    END LOOP;
    
    CLOSE cur;
END //
DELIMITER ;

-- =====================================================
-- Exécuter l'initialisation de l'historique
-- =====================================================
CALL InitialiserHistoriqueEtudiants();

-- =====================================================
-- Vue pour les rapports de paiements par année académique
-- =====================================================
CREATE OR REPLACE VIEW vue_rapports_paiements AS
SELECT 
    -- Informations de l'étudiant
    hi.matricule,
    hi.nom_complet,
    hi.faculte_nom,
    hi.filiere_nom,
    hi.filiere_code,
    hi.promotion_nom,
    hi.annee_academique,
    
    -- Statistiques des paiements
    COALESCE(sp.total_frais, 0) as total_frais,
    COALESCE(sp.total_paye, 0) as total_paye,
    COALESCE(sp.reste_a_payer, 0) as reste_a_payer,
    COALESCE(sp.nombre_paiements, 0) as nombre_paiements,
    COALESCE(sp.nombre_paiements_valides, 0) as nombre_paiements_valides,
    COALESCE(sp.nombre_paiements_rejetes, 0) as nombre_paiements_rejetes,
    COALESCE(sp.nombre_paiements_en_attente, 0) as nombre_paiements_en_attente,
    
    -- Statut
    CASE 
        WHEN COALESCE(sp.tous_frais_payes, 0) = 1 THEN 'Tous frais payés'
        WHEN COALESCE(sp.total_paye, 0) = 0 THEN 'Aucun paiement'
        ELSE 'Paiement en cours'
    END as statut_paiement,
    
    -- Dates
    hi.date_debut_inscription,
    hi.date_fin_inscription,
    sp.date_derniere_maj
    
FROM historique_inscriptions hi
LEFT JOIN synthese_paiements_historique sp ON hi.id = sp.historique_inscription_id
WHERE hi.statut = 'active'
ORDER BY hi.annee_academique DESC, hi.faculte_nom, hi.filiere_nom, hi.promotion_nom, hi.nom_complet;

-- =====================================================
-- Vue pour l'historique complet des paiements d'un étudiant
-- =====================================================
CREATE OR REPLACE VIEW vue_historique_paiements_etudiant AS
SELECT 
    -- Informations du paiement
    p.id as paiement_id,
    p.montant,
    p.numero_transaction,
    p.numero_recu,
    p.statut,
    p.agent_paiement,
    p.created_at as date_paiement,
    p.date_validation_faculte,
    p.date_validation_comptabilite,
    
    -- Informations du frais
    tf.nom as type_frais_nom,
    tf.code as type_frais_code,
    fp.montant as montant_frais,
    
    -- Informations de l'inscription au moment du paiement
    hi.faculte_nom,
    hi.filiere_nom,
    hi.filiere_code,
    hi.promotion_nom,
    hi.annee_academique,
    hi.date_debut_inscription,
    
    -- Statut de l'inscription
    hi.statut as statut_inscription

FROM paiements p
JOIN frais_promotion fp ON p.frais_promotion_id = fp.id
JOIN types_frais tf ON fp.type_frais_id = tf.id
LEFT JOIN historique_inscriptions hi ON p.historique_inscription_id = hi.id
ORDER BY p.created_at DESC;

-- =====================================================
-- Supprimer la procédure temporaire
-- =====================================================
DROP PROCEDURE IF EXISTS InitialiserHistoriqueEtudiants;