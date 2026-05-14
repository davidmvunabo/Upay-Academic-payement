-- =====================================================
-- Migration: Ajouter commentaire_revalidation aux paiements
-- Date: 2026-02-08
-- Description: Permet aux facultés de documenter les revalidations
-- =====================================================

-- Ajouter la colonne commentaire_revalidation à la table paiements
ALTER TABLE paiements
ADD COLUMN commentaire_revalidation TEXT NULL
COMMENT 'Commentaire lors de la revalidation dun paiement rejeté'
AFTER analyse_fraude;

-- Vérification de la migration
-- SELECT id, statut, commentaire_revalidation FROM paiements LIMIT 5;
