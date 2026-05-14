-- =====================================================
-- Tables d'historique et traçabilité des étudiants
-- =====================================================

CREATE TABLE IF NOT EXISTS historique_inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    faculte_id INT NOT NULL,
    faculte_nom VARCHAR(255) NOT NULL,
    filiere_id INT NOT NULL,
    filiere_nom VARCHAR(255) NOT NULL,
    promotion_id INT NOT NULL,
    promotion_nom VARCHAR(100) NOT NULL,
    promotion_niveau INT NOT NULL,
    annee_academique_id INT NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    date_debut_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_fin_inscription TIMESTAMP NULL,
    statut ENUM('active', 'terminee', 'suspendue') DEFAULT 'active',
    motif_changement TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
    FOREIGN KEY (faculte_id) REFERENCES facultes(id),
    FOREIGN KEY (filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (promotion_id) REFERENCES promotions(id),
    FOREIGN KEY (annee_academique_id) REFERENCES annees_academiques(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS synthese_paiements_historique (
    id INT AUTO_INCREMENT PRIMARY KEY,
    historique_inscription_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    faculte_nom VARCHAR(255) NOT NULL,
    filiere_nom VARCHAR(255) NOT NULL,
    promotion_nom VARCHAR(100) NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    total_frais DECIMAL(10,2) DEFAULT 0.00,
    total_paye DECIMAL(10,2) DEFAULT 0.00,
    reste_a_payer DECIMAL(10,2) DEFAULT 0.00,
    nombre_paiements INT DEFAULT 0,
    nombre_paiements_valides INT DEFAULT 0,
    nombre_paiements_rejetes INT DEFAULT 0,
    nombre_paiements_en_attente INT DEFAULT 0,
    tous_frais_payes TINYINT(1) DEFAULT 0,
    date_derniere_maj TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (historique_inscription_id) REFERENCES historique_inscriptions(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id),
    UNIQUE KEY unique_historique_etudiant (historique_inscription_id, etudiant_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS historique_changements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    etudiant_id INT NOT NULL,
    matricule VARCHAR(50) NOT NULL,
    type_changement ENUM('changement_filiere', 'changement_promotion', 'changement_faculte', 'changement_annee', 'transfert') NOT NULL,
    ancienne_faculte_id INT,
    ancienne_faculte_nom VARCHAR(255),
    ancienne_filiere_id INT,
    ancienne_filiere_nom VARCHAR(255),
    ancienne_promotion_id INT,
    ancienne_promotion_nom VARCHAR(100),
    ancienne_annee_academique_id INT,
    ancienne_annee_academique VARCHAR(20),
    nouvelle_faculte_id INT,
    nouvelle_faculte_nom VARCHAR(255),
    nouvelle_filiere_id INT,
    nouvelle_filiere_nom VARCHAR(255),
    nouvelle_promotion_id INT,
    nouvelle_promotion_nom VARCHAR(100),
    nouvelle_annee_academique_id INT,
    nouvelle_annee_academique VARCHAR(20),
    motive_changement TEXT,
    est_paye_tous_frais TINYINT(1) DEFAULT 0,
    effectue_par ENUM('etudiant', 'admin', 'systeme') NOT NULL,
    commentaire TEXT,
    date_changement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
    FOREIGN KEY (ancienne_faculte_id) REFERENCES facultes(id),
    FOREIGN KEY (ancienne_filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (ancienne_promotion_id) REFERENCES promotions(id),
    FOREIGN KEY (nouvelle_faculte_id) REFERENCES facultes(id),
    FOREIGN KEY (nouvelle_filiere_id) REFERENCES filieres(id),
    FOREIGN KEY (nouvelle_promotion_id) REFERENCES promotions(id)
) ENGINE=InnoDB;

-- =====================================================
-- Index pour optimisation
-- =====================================================
CREATE INDEX idx_historique_inscriptions_etudiant ON historique_inscriptions(etudiant_id);
CREATE INDEX idx_historique_inscriptions_statut ON historique_inscriptions(statut);
CREATE INDEX idx_synthese_paiements_historique ON synthese_paiements_historique(historique_inscription_id);
CREATE INDEX idx_historique_changements_etudiant ON historique_changements(etudiant_id);
CREATE INDEX idx_historique_changements_date ON historique_changements(date_changement);