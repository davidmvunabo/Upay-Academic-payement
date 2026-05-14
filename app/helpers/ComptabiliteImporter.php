<?php
/**
 * Helper d'importation et de réconciliation comptable
 * UPay - ULPGL Goma
 * 
 * Cette classe permet d'importer un fichier de transactions comptables
 * et de les réconcilier avec les paiements en attente du système.
 */

class ComptabiliteImporter {
    
    /**
     * Lire un fichier comptable (CSV/Excel) et retourner les transactions
     * 
     * @param string $filePath Chemin du fichier
     * @return array Tableau des transactions
     */
    public function readComptabilityFile($filePath) {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        try {
            if ($extension === 'csv') {
                return $this->readCSV($filePath);
            } elseif (in_array($extension, ['xlsx', 'xls'])) {
                if ($this->isPhpSpreadsheetAvailable()) {
                    return $this->readExcelWithPhpSpreadsheet($filePath);
                } else {
                    throw new Exception('PhpSpreadsheet n\'est pas disponible. Utilisez un fichier CSV.');
                }
            } else {
                throw new Exception('Format de fichier non pris en charge. Utilisez CSV ou Excel.');
            }
        } catch (Exception $e) {
            throw new Exception('Erreur lors de la lecture du fichier: ' . $e->getMessage());
        }
    }
    
    /**
     * Vérifier si PhpSpreadsheet est disponible
     */
    private function isPhpSpreadsheetAvailable() {
        return class_exists('PhpOffice\PhpSpreadsheet\IOFactory');
    }
    
    /**
     * Lire un fichier Excel avec PhpSpreadsheet
     */
    private function readExcelWithPhpSpreadsheet($filePath) {
        require_once 'vendor/autoload.php';
        
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
        
        if (!empty($rows)) {
            array_shift($rows);
        }
        
        return $this->parseTransactionData($rows);
    }
    
    /**
     * Lire un fichier CSV
     */
    private function readCSV($filePath) {
        $rows = [];
        $handle = fopen($filePath, 'r');
        
        if ($handle === false) {
            throw new Exception('Impossible d\'ouvrir le fichier CSV.');
        }
        
        $firstLine = fgets($handle);
        rewind($handle);
        
        $separator = ',';
        if ($firstLine !== false) {
            $semicolonCount = substr_count($firstLine, ';');
            $tabCount = substr_count($firstLine, "\t");
            $commaCount = substr_count($firstLine, ',');
            
            if ($semicolonCount > $commaCount && $semicolonCount > $tabCount) {
                $separator = ';';
            } elseif ($tabCount > $commaCount && $tabCount > $semicolonCount) {
                $separator = "\t";
            }
        }
        
        while (($data = fgetcsv($handle, 0, $separator)) !== false) {
            // Si la ligne n'a qu'une cellule, c'est probablement mal formée (toute la ligne entourée de guillemets)
            if (count($data) === 1) {
                $cell = $data[0];
                if (substr($cell, 0, 1) === '"' && substr($cell, -1) === '"') {
                    $cell = substr($cell, 1, -1);
                }
                $cell = str_replace('""', '"', $cell);
                
                // Parser la ligne manuellement
                $parts = [];
                $currentPart = '';
                $inQuotes = false;
                
                for ($i = 0; $i < strlen($cell); $i++) {
                    $char = $cell[$i];
                    
                    if ($char === '"') {
                        $inQuotes = !$inQuotes;
                    } elseif ($char === $separator && !$inQuotes) {
                        $parts[] = trim($currentPart);
                        $currentPart = '';
                    } else {
                        $currentPart .= $char;
                    }
                }
                
                if (!empty($currentPart)) {
                    $parts[] = trim($currentPart);
                }
                
                $data = $parts;
            }
            
            $cleanRow = array_map(function($cell) {
                $cell = trim($cell);
                $cell = str_replace('""', '"', $cell);
                if (substr($cell, 0, 1) === '"' && substr($cell, -1) === '"') {
                    $cell = substr($cell, 1, -1);
                }
                return trim($cell);
            }, $data);
            
            if (!empty(array_filter($cleanRow))) {
                $rows[] = $cleanRow;
            }
        }
        
        fclose($handle);
        
        // Vérifier si le premier élément est un en-tête
        if (!empty($rows)) {
            $firstRow = $rows[0];
            if (!empty($firstRow[0]) && strtolower(trim($firstRow[0])) === 'montant') {
                array_shift($rows);
            }
        }
        
        return $this->parseTransactionData($rows);
    }
    
    /**
     * Parser les données des transactions
     */
    private function parseTransactionData($rawData) {
        $transactions = [];
        
        foreach ($rawData as $index => $row) {
            $rowNum = $index + 2;
            
            if (count($row) < 3) {
                continue;
            }
            
            $transaction = [
                'row_num' => $rowNum,
                'montant' => $this->parseMontant($row[0]),
                'nom_deposant' => trim($row[1]),
                'numero_transaction' => trim($row[2]),
                'date_transaction' => $this->parseDate($row[3]) ?? null,
                'reference' => trim($row[4]) ?? '',
                'banque' => trim($row[5]) ?? '',
                'agence' => trim($row[6]) ?? ''
            ];
            
            if ($this->validateTransaction($transaction)) {
                $transactions[] = $transaction;
            }
        }
        
        error_log('Transactions parsées: ' . count($transactions));
        return $transactions;
    }
    
    /**
     * Parser un montant
     */
    private function parseMontant($montant) {
        $montant = trim(str_replace([' ', ','], ['', '.'], $montant));
        return floatval($montant);
    }
    
    /**
     * Parser une date
     */
    private function parseDate($dateString) {
        if (empty($dateString)) {
            return null;
        }
        
        $dateString = trim($dateString);
        
        // Pour les dates comme "5/03/2026"
        if (preg_match('/^(\d{1,2})[\/](\d{1,2})[\/](\d{4})$/', $dateString, $matches)) {
            $jour = intval($matches[1]);
            $mois = intval($matches[2]);
            $annee = intval($matches[3]);
            
            if ($jour <= 31 && $mois <= 12) {
                return sprintf('%04d-%02d-%02d', $annee, $mois, $jour);
            }
        }
        
        // Formats prioritaires pour les dates du Burundi (j/m/Y)
        $formats = [
            'j/n/Y', 'j/n/y',
            'd/m/Y', 'd/m/y',
            'd-m-Y', 'd-m-y',
            'd.m.Y', 'd.m.y',
            'Y/m/d', 'Y/m/y',
            'Y-m-d', 'Y-m-y',
            'm/d/Y', 'm/d/y',
            'm-d-Y', 'm-d-y'
        ];
        
        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $dateString);
            if ($date && $date->format($format) === $dateString) {
                return $date->format('Y-m-d');
            }
        }
        
        // Tentative de parsing avec strtotime
        $timestamp = strtotime($dateString);
        if ($timestamp !== false) {
            return date('Y-m-d', $timestamp);
        }
        
        return null;
    }
    
    /**
     * Valider une transaction
     */
    private function validateTransaction($transaction) {
        error_log('Validating transaction: ' . print_r($transaction, true));
        
        if ($transaction['montant'] <= 0) {
            error_log('Invalid montant: ' . $transaction['montant']);
            return false;
        }
        
        if (empty($transaction['nom_deposant']) && empty($transaction['numero_transaction'])) {
            error_log('No nom_deposant or numero_transaction');
            return false;
        }
        
        error_log('Transaction valid');
        return true;
    }
    
    /**
     * Réconcilier les transactions comptables avec les paiements en attente
     */
    public function reconciliate($transactions, $paiementsEnAttente) {
        $resultats = [
            'correspondances' => [],
            'non_correspondants' => [],
            'doublons' => [],
            'fraudes_suspectes' => []
        ];
        
        $paiementsUtilises = [];
        
        foreach ($transactions as $transaction) {
            $correspondances = $this->trouverCorrespondances($transaction, $paiementsEnAttente, $paiementsUtilises);
            
            if (count($correspondances) === 1) {
                $resultats['correspondances'][] = [
                    'transaction' => $transaction,
                    'paiement' => $correspondances[0]
                ];
                $paiementsUtilises[] = $correspondances[0]['id'];
            } elseif (count($correspondances) > 1) {
                $resultats['doublons'][] = [
                    'transaction' => $transaction,
                    'paiements' => $correspondances
                ];
            } else {
                if ($this->estTransactionSuspicieuse($transaction)) {
                    $resultats['fraudes_suspectes'][] = $transaction;
                } else {
                    $resultats['non_correspondants'][] = $transaction;
                }
            }
        }
        
        return $resultats;
    }
    
    /**
     * Trouver les correspondances entre une transaction et un paiement
     */
    private function trouverCorrespondances($transaction, $paiements, $paiementsUtilises) {
        $correspondances = [];
        
        foreach ($paiements as $paiement) {
            if (in_array($paiement['id'], $paiementsUtilises)) {
                continue;
            }
            
            if ($this->correspondanceExacte($transaction, $paiement)) {
                $correspondances[] = $paiement;
            } elseif ($this->correspondancePartielle($transaction, $paiement)) {
                $correspondances[] = $paiement;
            }
        }
        
        return $correspondances;
    }
    
    /**
     * Vérifier une correspondance exacte
     */
    private function correspondanceExacte($transaction, $paiement) {
        $montantExact = abs($transaction['montant'] - $paiement['montant']) < 0.01;
        $transactionMatch = !empty($transaction['numero_transaction']) && 
                          !empty($paiement['numero_transaction']) && 
                          $this->stringsSimilaires($transaction['numero_transaction'], $paiement['numero_transaction']);
        $deposantMatch = !empty($transaction['nom_deposant']) && 
                       !empty($paiement['etudiant_nom']) && 
                       $this->stringsSimilaires($transaction['nom_deposant'], $paiement['etudiant_nom']);
        
        return $montantExact && ($transactionMatch || $deposantMatch);
    }
    
    /**
     * Vérifier une correspondance partielle
     */
    private function correspondancePartielle($transaction, $paiement) {
        $montantTolere = abs($transaction['montant'] - $paiement['montant']) < 5.00;
        $nomDeposantMatch = !empty($transaction['nom_deposant']) && 
                         !empty($paiement['etudiant_nom']) && 
                         $this->nomPartiellementSimilaire($transaction['nom_deposant'], $paiement['etudiant_nom']);
        
        return $montantTolere && $nomDeposantMatch;
    }
    
    /**
     * Calculer la similarité entre deux chaînes (Levenshtein)
     */
    private function stringsSimilaires($str1, $str2, $seuil = 80) {
        $str1 = $this->nettoyerString($str1);
        $str2 = $this->nettoyerString($str2);
        
        if (empty($str1) || empty($str2)) {
            return false;
        }
        
        $longueur = max(strlen($str1), strlen($str2));
        $distance = levenshtein($str1, $str2);
        $similarite = (1 - $distance / $longueur) * 100;
        
        return $similarite >= $seuil;
    }
    
    /**
     * Vérifier la similarité partielle entre noms
     */
    private function nomPartiellementSimilaire($nom1, $nom2) {
        $nom1 = $this->nettoyerString($nom1);
        $nom2 = $this->nettoyerString($nom2);
        
        $mots1 = explode(' ', $nom1);
        $mots2 = explode(' ', $nom2);
        
        foreach ($mots1 as $mot1) {
            if (strlen($mot1) < 3) {
                continue;
            }
            foreach ($mots2 as $mot2) {
                if (strlen($mot2) < 3) {
                    continue;
                }
                if ($this->stringsSimilaires($mot1, $mot2, 75)) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Nettoyer une chaîne
     */
    private function nettoyerString($str) {
        $str = strtolower($str);
        $str = preg_replace('/[^\w\s]/', '', $str);
        $str = preg_replace('/\s+/', ' ', $str);
        $str = trim($str);
        
        return $str;
    }
    
    /**
     * Vérifier si une transaction est suspecte
     */
    private function estTransactionSuspicieuse($transaction) {
        if ($transaction['montant'] > 5000) {
            return true;
        }
        
        if (empty($transaction['nom_deposant'])) {
            return true;
        }
        
        $motsSuspicieux = ['test', 'fraude', 'fake', 'demo', 'exemple', 'void'];
        foreach ($motsSuspicieux as $mot) {
            if (stripos($transaction['nom_deposant'], $mot) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Générer un modèle de fichier CSV pour la réconciliation
     */
    public function generateReconciliationTemplate($outputPath) {
        $handle = fopen($outputPath, 'w');
        
        fputcsv($handle, [
            'Montant', 
            'Nom du deposant', 
            'Numero de transaction', 
            'Date de transaction', 
            'Reference', 
            'Banque', 
            'Agence'
        ]);
        
        fputcsv($handle, [
            '250.00', 
            'MUSHAGALUSA CISHUGUDWA David', 
            'TRX123456789', 
            '15/11/2024', 
            'FRAIS_2024', 
            'BCA', 
            'Goma Centre'
        ]);
        
        fclose($handle);
    }
    
    /**
     * Exporter les résultats de réconciliation
     */
    public function exportReconciliationResults($results, $outputPath) {
        $handle = fopen($outputPath, 'w');
        
        fputcsv($handle, [
            'Type', 
            'Montant', 
            'Nom Deposant', 
            'Numero Transaction', 
            'Date Transaction', 
            'Reference', 
            'Banque', 
            'Agence', 
            'Matricule Etudiant', 
            'Nom Etudiant', 
            'Faculte', 
            'Filiere', 
            'Promotion'
        ]);
        
        foreach ($results['correspondances'] as $item) {
            fputcsv($handle, [
                'Correspondance',
                $item['transaction']['montant'],
                $item['transaction']['nom_deposant'],
                $item['transaction']['numero_transaction'],
                $item['transaction']['date_transaction'],
                $item['transaction']['reference'],
                $item['transaction']['banque'],
                $item['transaction']['agence'],
                $item['paiement']['matricule'],
                $item['paiement']['etudiant_nom'],
                $item['paiement']['faculte_nom'],
                $item['paiement']['filiere_nom'],
                $item['paiement']['promotion_nom']
            ]);
        }
        
        foreach ($results['non_correspondants'] as $transaction) {
            fputcsv($handle, [
                'Non Correspondant',
                $transaction['montant'],
                $transaction['nom_deposant'],
                $transaction['numero_transaction'],
                $transaction['date_transaction'],
                $transaction['reference'],
                $transaction['banque'],
                $transaction['agence'],
                '', '', '', '', ''
            ]);
        }
        
        foreach ($results['doublons'] as $item) {
            fputcsv($handle, [
                'Doublon',
                $item['transaction']['montant'],
                $item['transaction']['nom_deposant'],
                $item['transaction']['numero_transaction'],
                $item['transaction']['date_transaction'],
                $item['transaction']['reference'],
                $item['transaction']['banque'],
                $item['transaction']['agence'],
                'Multiple correspondances', '', '', '', ''
            ]);
        }
        
        foreach ($results['fraudes_suspectes'] as $transaction) {
            fputcsv($handle, [
                'Fraude Suspecte',
                $transaction['montant'],
                $transaction['nom_deposant'],
                $transaction['numero_transaction'],
                $transaction['date_transaction'],
                $transaction['reference'],
                $transaction['banque'],
                $transaction['agence'],
                '', '', '', '', ''
            ]);
        }
        
        fclose($handle);
    }
    
    /**
     * Calculer les statistiques de réconciliation
     */
    public function calculateStatistics($results) {
        $totalTransactions = count($results['correspondances']) + 
                           count($results['non_correspondants']) + 
                           count($results['doublons']) + 
                           count($results['fraudes_suspectes']);
        
        $montantTotal = 0;
        $montantCorrespondant = 0;
        
        foreach ($results['correspondances'] as $item) {
            $montantTotal += $item['transaction']['montant'];
            $montantCorrespondant += $item['transaction']['montant'];
        }
        
        foreach ($results['non_correspondants'] as $transaction) {
            $montantTotal += $transaction['montant'];
        }
        
        foreach ($results['doublons'] as $item) {
            $montantTotal += $item['transaction']['montant'];
        }
        
        foreach ($results['fraudes_suspectes'] as $transaction) {
            $montantTotal += $transaction['montant'];
        }
        
        return [
            'total_transactions' => $totalTransactions,
            'correspondances' => count($results['correspondances']),
            'non_correspondants' => count($results['non_correspondants']),
            'doublons' => count($results['doublons']),
            'fraudes_suspectes' => count($results['fraudes_suspectes']),
            'montant_total' => $montantTotal,
            'montant_correspondant' => $montantCorrespondant,
            'taux_correspondance' => $totalTransactions > 0 ? round((count($results['correspondances']) / $totalTransactions) * 100, 2) : 0,
            'montant_correspondance' => $montantTotal > 0 ? round(($montantCorrespondant / $montantTotal) * 100, 2) : 0
        ];
    }
}
