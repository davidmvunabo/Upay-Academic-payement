<?php
/**
 * Modèle AnneeAcademique
 * UPay - ULPGL Goma
 */

require_once 'app/core/Model.php';

class AnneeAcademique extends Model {
    
    protected $table = 'annees_academiques';
    
    /**
     * Obtenir l'année académique active
     */
    public function getActive() {
        $sql = "SELECT * FROM annees_academiques WHERE est_active = 1 LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }
    
    /**
     * Obtenir toutes les années académiques
     */
    public function getAll() {
        $sql = "SELECT * FROM annees_academiques ORDER BY date_debut DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    /**
     * Définir une année comme active
     */
    public function setActive($id) {
        // Désactiver toutes les années
        $this->db->query("UPDATE annees_academiques SET est_active = 0");
        
        // Activer l'année sélectionnée
        return $this->update($id, ['est_active' => 1]);
    }
    
    /**
     * Créer une nouvelle année académique
     */
    public function createAnnee($data) {
        // Vérifier si l'année existe déjà
        if ($this->exists('annee', $data['annee'])) {
            return false;
        }
        
        return $this->create($data);
    }
    
    /**
     * Modifier une année académique
     */
    public function updateAnnee($id, $data) {
        // Vérifier si une autre année avec le même nom existe
        $sql = "SELECT id FROM annees_academiques WHERE annee = :annee AND id != :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'annee' => $data['annee'],
            'id' => $id
        ]);
        
        if ($stmt->fetch()) {
            return false; // Une autre année avec ce nom existe
        }
        
        return $this->update($id, $data);
    }
    
    /**
     * Supprimer une année académique
     */
    public function deleteAnnee($id) {
        // Vérifier si l'année est active
        $annee = $this->findById($id);
        if (!$annee) {
            return false;
        }
        
        if ($annee['est_active']) {
            // Ne pas supprimer une année active
            return false;
        }
        
        // Vérifier s'il y a des étudiants associés
        $sql = "SELECT COUNT(*) as count FROM etudiants WHERE annee_academique_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            // Il y a des étudiants associés, ne pas supprimer
            return false;
        }
        
        return $this->delete($id);
    }
}
