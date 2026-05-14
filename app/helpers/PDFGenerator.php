<?php
/**
 * Générateur de PDF - UPay - ULPGL Goma
 * Emplacement : app/helpers/PDFGenerator.php
 */

// Chargement de l'autoloader depuis la racine (remonte de app/helpers)
$autoloadPath = dirname(__DIR__, 2) . '/vendor/autoload.php';

if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    die("Erreur critique : L'autoloader est introuvable à : " . $autoloadPath);
}

use Dompdf\Dompdf;
use Dompdf\Options;

class PDFGenerator {

    /**
     * Méthode centrale pour générer le flux PDF
     */
    private function renderPDF($html, $filename, $paper = 'A4', $orientation = 'portrait') {
        try {
            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true); // Permet de charger des images distantes
            $options->set('defaultFont', 'Helvetica');

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper($paper, $orientation);
            $dompdf->render();

            // Vider le tampon de sortie pour éviter de corrompre le fichier PDF
            if (ob_get_length()) ob_end_clean();

            // Envoi du vrai fichier PDF au navigateur
            $dompdf->stream($filename . ".pdf", ["Attachment" => true]);
            exit;
        } catch (Exception $e) {
            die("Erreur lors de la génération du PDF : " . $e->getMessage());
        }
    }

    /**
     * Générer un reçu de paiement
     */
    /**
     * Générer le rapport de la liste des étudiants 
     */
    public function generateRapportEtudiants($etudiants, $faculte, $filters) {
        $html = $this->getRapportEtudiantsHTML($etudiants, $faculte, $filters);
        $this->renderPDF($html, 'rapport_etudiants_' . date('Y-m-d'), 'A4', 'landscape');
    }

    /**
     * HTML pour le rapport de la liste des étudiants 
     */
    private function getRapportEtudiantsHTML($etudiants, $faculte, $filters) {
        $count = count($etudiants);
        $date = date('d/m/Y H:i');
        $rows = '';

        foreach ($etudiants as $index => $e) {
            $rows .= "<tr>
                <td>" . ($index + 1) . "</td>
                <td>{$e['matricule']}</td>
                <td>{$e['nom_complet']}</td>
                <td>{$e['email']}</td>
                <td>{$e['telephone']}</td>
                <td>{$e['filiere_nom']}</td>
                <td>{$e['promotion_nom']}</td>
                <td>{$e['annee_academique']}</td>
            </tr>";
        }

        return "<html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; font-size: 11px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
                th { background: #0d6efd; color: white; }
                tr:nth-child(even) { background: #f9f9f9; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h2>UPay - ULPGL Goma</h2>
                <h1>Rapport des Étudiants</h1>
                <p>{$faculte['nom']} ({$faculte['sigle']}) | Généré le {$date}</p>
                <p>Total : {$count} étudiants</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Matricule</th><th>Nom</th><th>Email</th>
                        <th>Téléphone</th><th>Filière</th><th>Promotion</th><th>Année</th>
                    </tr>
                </thead>
                <tbody>{$rows}</tbody>
            </table>
        </body></html>";
    }

    /**
     * Générer le rapport de situation pour un étudiant spécifique 
     */
    public function generateRapportEtudiant($etudiant, $paiements) {
        $html = $this->getRapportEtudiantHTML($etudiant, $paiements);
        $this->renderPDF($html, 'situation_' . $etudiant['matricule']);
    }

    private function getRapportEtudiantHTML($etudiant, $paiements) {
        $totalValide = array_sum(array_map(function($p) {
            return $p['statut'] === 'valide' ? $p['montant'] : 0;
        }, $paiements));

        $rows = '';
        foreach ($paiements as $index => $p) {
            $rows .= "<tr>
                <td>" . ($index + 1) . "</td>
                <td>{$p['type_frais_nom']}</td>
                <td>{$p['annee_academique']}</td>
                <td style='text-align: right;'>" . number_format($p['montant'], 2) . " $</td>
                <td>" . date('d/m/Y', strtotime($p['created_at'])) . "</td>
                <td>{$p['statut']}</td>
            </tr>";
        }

        return "<html>
        <head><style>body{font-family:Arial;font-size:12px;} th{background:#0d6efd;color:white;} td,th{border:1px solid #ddd;padding:8px;}</style></head>
        <body>
            <div style='text-align:center;'><h2>UPay - Situation Étudiant</h2></div>
            <div style='background:#f5f5f5;padding:10px;margin-bottom:20px;'>
                <p><strong>Nom:</strong> {$etudiant['nom_complet']} | <strong>Matricule:</strong> {$etudiant['matricule']}</p>
                <p><strong>Faculté:</strong> {$etudiant['faculte_nom']}</p>
            </div>
            <table style='width:100%;border-collapse:collapse;'>
                <thead><tr><th>#</th><th>Type Frais</th><th>Année</th><th>Montant</th><th>Date</th><th>Statut</th></tr></thead>
                <tbody>{$rows}</tbody>
            </table>
            <div style='text-align:right;margin-top:20px;'><strong>Total Validé : " . number_format($totalValide, 2) . " USD</strong></div>
        </body></html>";
    }
    public function generateRecu($paiement) {
        $html = $this->getRecuHTML($paiement);
        $filename = 'recu_' . $paiement['numero_recu'];
        $this->renderPDF($html, $filename);
    }

    /**
     * Générer un rapport global (en mode Paysage pour plus de clarté)
     */
    public function generateRapportGlobal($paiements, $filters) {
        $html = $this->getRapportGlobalHTML($paiements, $filters);
        $filename = 'rapport_global_' . date('Y-m-d_H-i');
        $this->renderPDF($html, $filename, 'A4', 'landscape');
    }
    /**
     * Générer un rapport de paiements
     */
    public function generateRapportPaiements($paiements, $faculte, $filters) {
        $html = $this->getRapportHTML($paiements, $faculte, $filters);

        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="rapport_paiements_' . date('Y-m-d') . '.html"');

        echo $html;
        exit;
    }
        /**
     * HTML du rapport
     */
    private function getRapportHTML($paiements, $faculte, $filters) {
        $total = array_sum(array_column($paiements, 'montant'));
        $count = count($paiements);
        $date = date('d/m/Y H:i');

        $rows = '';
        foreach ($paiements as $index => $p) {
            $rows .= "<tr>
                <td>" . ($index + 1) . "</td>
                <td>{$p['matricule']}</td>
                <td>{$p['etudiant_nom']}</td>
                <td>{$p['filiere_nom']}</td>
                <td>{$p['promotion_nom']}</td>
                <td>{$p['type_frais_nom']}</td>
                <td style='text-align: right;'>" . number_format($p['montant'], 2) . " $</td>
                <td>" . date('d/m/Y', strtotime($p['created_at'])) . "</td>
            </tr>";
        }

        return <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Rapport des Paiements - {$faculte['sigle']}</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: Arial, sans-serif; padding: 20px; font-size: 12px; }
            .header { text-align: center; margin-bottom: 30px; }
            .logo { font-size: 24px; font-weight: bold; color: #0d6efd; }
            h1 { font-size: 18px; margin: 10px 0; }
            .info { margin-bottom: 20px; }
            .info p { margin: 5px 0; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background: #0d6efd; color: white; }
            tr:nth-child(even) { background: #f9f9f9; }
            .total { font-size: 16px; font-weight: bold; text-align: right; margin-top: 20px; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 10px; }
            @media print { body { padding: 0; } }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="logo">UPay - ULPGL Goma</div>
            <h1>Rapport des Paiements</h1>
            <p>{$faculte['nom']} ({$faculte['sigle']})</p>
            <p>Généré le {$date}</p>
        </div>

        <div class="info">
            <p><strong>Nombre de paiements:</strong> {$count}</p>
            <p><strong>Total:</strong> " . number_format($total, 2) . " USD</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Filière</th>
                    <th>Promotion</th>
                    <th>Type de Frais</th>
                    <th>Montant</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                {$rows}
            </tbody>
        </table>

        <div class="total">
            Total: " . number_format($total, 2) . " USD
        </div>

        <div class="footer">
            <p>UPay - Système de Gestion des Paiements Académiques</p>
            <p>ULPGL Goma - République Démocratique du Congo</p>
        </div>
    </body>
    </html>
    HTML;
    }

    /**
     * Structure HTML du Reçu
     */
    private function getRecuHTML($paiement) {
        $date = date('d/m/Y H:i', strtotime($paiement['created_at']));
        $dateValidation = $paiement['date_validation_comptabilite'] 
            ? date('d/m/Y', strtotime($paiement['date_validation_comptabilite'])) 
            : date('d/m/Y', strtotime($paiement['date_validation_faculte'] ?? $paiement['created_at']));

        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: 'Helvetica', sans-serif; padding: 10px; color: #333; }
                .receipt { border: 2px solid #0d6efd; padding: 30px; border-radius: 10px; }
                .header { text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 15px; margin-bottom: 20px; }
                .logo { font-size: 28px; font-weight: bold; color: #0d6efd; }
                .receipt-number { font-weight: bold; font-size: 18px; margin-top: 10px; }
                .section { margin-bottom: 15px; }
                .label { color: #666; font-size: 12px; text-transform: uppercase; }
                .value { font-size: 16px; font-weight: bold; margin-bottom: 10px; }
                .amount-box { background: #f8f9fa; padding: 15px; text-align: center; border-radius: 8px; margin-top: 20px; }
                .amount { font-size: 32px; font-weight: bold; color: #0d6efd; }
                .footer { text-align: center; margin-top: 25px; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
            </style>
        </head>
        <body>
            <div class="receipt">
                <div class="header">
                    <div class="logo">UPay - ULPGL Goma</div>
                    <div class="receipt-number">REÇU DE PAIEMENT N° {$paiement['numero_recu']}</div>
                </div>
                
                <div class="section">
                    <div class="label">Étudiant</div>
                    <div class="value">{$paiement['etudiant_nom']} ({$paiement['matricule']})</div>
                    
                    <div class="label">Faculté / Promotion / Filière</div>
                    <div class="value">{$paiement['faculte_sigle']} - {$paiement['promotion_nom']} - {$paiement['filiere_nom']}</div>
                    
                    <div class="label">Motif du paiement</div>
                    <div class="value">{$paiement['type_frais_nom']} - {$paiement['annee_academique']}</div>
                </div>

                <div class="amount-box">
                    <div class="label">Montant Total Payé</div>
                    <div class="amount">{$paiement['montant']} USD</div>
                    <div style="color: green; font-weight: bold; margin-top: 5px;">✓ PAIEMENT VALIDÉ</div>
                </div>

                <div style="margin-top: 20px; font-size: 12px;">
                    <p><strong>Date opération :</strong> {$date}</p>
                    <p><strong>Date validation :</strong> {$dateValidation}</p>
                    <p><strong>N° Transaction :</strong> {$paiement['numero_transaction']}</p>
                </div>

                <div class="footer">
                    Document généré numériquement par le système UPay.<br>
                    Authenticité vérifiable via le matricule {$paiement['matricule']}.
                </div>
            </div>
        </body>
        </html>
HTML;
    }

    /**
     * Structure HTML du Rapport Global
     */
    private function getRapportGlobalHTML($paiements, $filters) {
        $total = array_sum(array_column($paiements, 'montant'));
        $rows = '';
        foreach ($paiements as $index => $p) {
            $dateP = date('d/m/Y', strtotime($p['created_at']));
            $rows .= "<tr>
                <td>" . ($index + 1) . "</td>
                <td>{$p['matricule']}</td>
                <td>{$p['etudiant_nom']}</td>
                <td>{$p['faculte_sigle']}</td>
                <td>{$p['type_frais_nom']}</td>
                <td style='text-align: right;'>{$p['montant']} $</td>
                <td>{$dateP}</td>
            </tr>";
        }

        return <<<HTML
        <html>
        <head>
            <style>
                body { font-family: Helvetica; font-size: 11px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
                th { background-color: #0d6efd; color: white; }
                .header { text-align: center; margin-bottom: 20px; }
                .total { text-align: right; font-size: 14px; font-weight: bold; margin-top: 15px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>UPay - ULPGL GOMA</h2>
                <h3>RAPPORT GLOBAL DES PAIEMENTS</h3>
                <p>Généré le : date('d/m/Y H:i')</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Matricule</th><th>Nom Étudiant</th><th>Faculté</th><th>Frais</th><th>Montant</th><th>Date</th>
                    </tr>
                </thead>
                <tbody>{$rows}</tbody>
            </table>
            <div class="total">MONTANT TOTAL : " . number_format($total, 2) . " USD</div>
        </body>
        </html>
HTML;
    }
}