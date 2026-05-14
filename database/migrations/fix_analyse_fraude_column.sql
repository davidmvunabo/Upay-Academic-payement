-- Migration: Modifier le type de la colonne analyse_fraude de JSON à TEXT
-- Cette modification est nécessaire pour MySQL 5.x qui a un support JSON limité
-- Date: 2026-02-16

ALTER TABLE paiements 
MODIFY COLUMN analyse_fraude TEXT COMMENT 'Résultats de l''analyse de fraude';

-- Vérifier que la modification a été appliquée
-- SHOW COLUMNS FROM paiements LIKE 'analyse_fraude';
