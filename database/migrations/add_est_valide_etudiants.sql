-- Migration: Ajouter le champ est_valide à la table etudiants
-- Ce champ permettra aux facultés de valider les comptes étudiants

ALTER TABLE etudiants 
ADD COLUMN est_valide TINYINT(1) DEFAULT 0 COMMENT 'Validé par la faculté (0=en attente, 1=validé)' 
AFTER est_bloque;

-- Ajouter un index pour faciliter la recherche des étudiants en attente de validation
CREATE INDEX idx_etudiants_est_valide ON etudiants(est_valide);
