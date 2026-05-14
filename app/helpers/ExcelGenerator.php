<?php
/**
 * Générateur de fichiers Excel (CSV)
 * UPay - ULPGL Goma
 * 
 * Génère des fichiers CSV compatibles Excel
 */

class ExcelGenerator {
    
    private $filename;
    private $headers = [];
    private $data = [];
    
    /**
     * Constructeur
     */
    public function __construct($filename = 'export') {
        $this->filename = $filename . '_' . date('Y-m-d_His');
    }
    
    /**
     * Définir les en-têtes
     */
    public function setHeaders($headers) {
        $this->headers = $headers;
        return $this;
    }
    
    /**
     * Ajouter des données
     */
    public function addData($data) {
        $this->data = array_merge($this->data, $data);
        return $this;
    }
    
    /**
     * Générer et télécharger le fichier
     */
    public function download() {
        // Headers HTTP
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $this->filename . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // BOM UTF-8 pour Excel
        echo "\xEF\xBB\xBF";
        
        $output = fopen('php://output', 'w');
        
        // En-têtes
        if (!empty($this->headers)) {
            fputcsv($output, $this->headers, ';');
        }
        
        // Données
        foreach ($this->data as $row) {
            fputcsv($output, $row, ';');
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Sauvegarder dans un fichier
     */
    public function save($path) {
        $file = fopen($path, 'w');
        
        // BOM UTF-8
        fwrite($file, "\xEF\xBB\xBF");
        
        // En-têtes
        if (!empty($this->headers)) {
            fputcsv($file, $this->headers, ';');
        }
        
        // Données
        foreach ($this->data as $row) {
            fputcsv($file, $row, ';');
        }
        
        fclose($file);
        return $path;
    }
    
    /**
     * Générer un rapport global des paiements
     */
    public function generateRapportGlobal($paiements, $filters) {
        $generator = new self('rapport_global');
        
        $generator->setHeaders([
            'Matricule',
            'Nom Étudiant',
            'Faculté',
            'Filière',
            'Promotion',
            'Type de Frais',
            'Année Académique',
            'Montant (USD)',
            'Date'
        ]);
        
        $data = [];
        foreach ($paiements as $p) {
            $data[] = [
                $p['matricule'],
                $p['etudiant_nom'],
                $p['faculte_sigle'],
                $p['filiere_nom'],
                $p['promotion_nom'],
                $p['type_frais_nom'],
                $p['annee_academique'],
                number_format($p['montant'], 2),
                date('d/m/Y', strtotime($p['created_at']))
            ];
        }
        
        $generator->addData($data);
        return $generator;
    }
    
    /**
     * Générer un rapport pour un étudiant
     */
    public function generateRapportEtudiant($etudiant, $paiements) {
        $generator = new self('rapport_etudiant_' . $etudiant['matricule']);
        
        // Informations étudiant
        $generator->setHeaders(['RAPPORT DE PAIEMENTS - ' . $etudiant['nom_complet']]);
        $generator->addData([
            ['Matricule:', $etudiant['matricule']],
            ['Faculté:', $etudiant['faculte_nom'] ?? ''],
            ['Filière:', $etudiant['filiere_nom'] ?? ''],
            ['Promotion:', $etudiant['promotion_nom'] ?? ''],
            [''],
            ['HISTORIQUE DES PAIEMENTS'],
            ['Date', 'Type de Frais', 'Montant', 'N° Transaction', 'Statut']
        ]);
        
        foreach ($paiements as $p) {
            $statut = match($p['statut']) {
                'valide' => 'Validé',
                'rejete' => 'Rejeté',
                default => 'En attente'
            };
            
            $generator->addData([[
                date('d/m/Y', strtotime($p['created_at'])),
                $p['type_frais_nom'],
                number_format($p['montant'], 2) . ' $',
                $p['numero_transaction'],
                $statut
            ]]);
        }
        
        return $generator;
    }
    
    /**
     * Générer un rapport de la liste des étudiants
     */
    public static function generateRapportEtudiants($etudiants, $faculte, $filters) {
        $generator = new self('etudiants');
        
        $generator->setHeaders([
            'Matricule',
            'Nom Complet',
            'Email',
            'Téléphone',
            'Filière',
            'Promotion',
            'Année Académique'
        ]);
        
        $data = [];
        foreach ($etudiants as $e) {
            $data[] = [
                $e['matricule'],
                $e['nom_complet'],
                $e['email'],
                $e['telephone'],
                $e['filiere_nom'],
                $e['promotion_nom'],
                $e['annee_academique']
            ];
        }
        
        $generator->addData($data);
        return $generator;
    }
    
    /**
     * Générer un rapport de la liste des paiements
     */
    public static function generateRapportPaiements($paiements, $faculte, $filters) {
        $generator = new self('paiements');
        
        $generator->setHeaders([
            'Matricule',
            'Nom Étudiant',
            'Filière',
            'Promotion',
            'Type de Frais',
            'Année Académique',
            'Montant',
            'Date'
        ]);
        
        $data = [];
        foreach ($paiements as $p) {
            $data[] = [
                $p['matricule'],
                $p['etudiant_nom'],
                $p['filiere_nom'],
                $p['promotion_nom'],
                $p['type_frais_nom'],
                $p['annee_academique'],
                number_format($p['montant'], 2),
                date('d/m/Y', strtotime($p['created_at']))
            ];
        }
        
        $generator->addData($data);
        return $generator;
    }
}
