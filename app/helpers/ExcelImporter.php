<?php
/**
 * Helper d'importation Excel/CSV pour les étudiants
 * UPay - ULPGL Goma
 * 
 * Supporte CSV et formats simples sans dépendance externe
 */

class ExcelImporter {
    
    /**
     * Lire un fichier Excel et retourner les données sous forme de tableau
     * 
     * @param string $filePath Chemin du fichier
     * @return array Tableau de données
     */
    public function readFile($filePath) {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        try {
            if ($extension === 'csv') {
                return $this->readCSV($filePath);
            } elseif (in_array($extension, ['xlsx', 'xls'])) {
                // Essayer d'abord avec PhpSpreadsheet si disponible
                if ($this->isPhpSpreadsheetAvailable()) {
                    return $this->readExcelWithPhpSpreadsheet($filePath);
                } else {
                    // Fallback: Convertir en CSV avec un outil externe ou lire en tant que CSV
                    return $this->readExcelAsCSV($filePath);
                }
            } else {
                throw new Exception('Format de fichier non pris en charge. Utilisez CSV, XLSX ou XLS.');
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
        
        // Ignorer la première ligne (en-têtes)
        if (!empty($rows)) {
            array_shift($rows);
        }
        
        return $rows;
    }
    
    /**
     * Lire un fichier Excel en tant que CSV (lecture basique)
     * Cette méthode est un fallback si PhpSpreadsheet n'est pas disponible
     */
    private function readExcelAsCSV($filePath) {
        // Si PhpSpreadsheet n'est pas disponible, essayer de lire le fichier ZIP interne
        // Cette méthode lit le fichier Excel en tant que fichier ZIP et extrait le XML
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new Exception('Impossible d\'ouvrir le fichier Excel. Veuillez convertir votre fichier en CSV.');
        }
        
        // Chercher le fichier worksheet dans le ZIP
        $worksheetXml = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (strpos($name, 'worksheet/sheet') !== false && strpos($name, '.xml') !== false) {
                $worksheetXml = $zip->getFromIndex($i);
                break;
            }
        }
        
        $zip->close();
        
        if (!$worksheetXml) {
            throw new Exception('Impossible de lire le contenu du fichier Excel. Veuillez convertir votre fichier en CSV.');
        }
        
        // Parser le XML
        return $this->parseExcelXML($worksheetXml);
    }
    
    /**
     * Parser le XML d'une feuille de calcul Excel
     */
    private function parseExcelXML($xml) {
        $rows = [];
        
        // Utiliser SimpleXML pour parser
        $xml = '<?xml version="1.0" encoding="UTF-8" ?>' . $xml;
        $sxml = simplexml_load_string($xml);
        
        if (!$sxml) {
            throw new Exception('Erreur lors du parsing du XML Excel');
        }
        
        // Naviguer vers les données
        $namespace = $sxml->getNamespaces(true);
        $sxml->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        
        $cells = $sxml->xpath('//s:row');
        
        $firstRow = true;
        foreach ($cells as $row) {
            $rowData = [];
            
            // Récupérer les cellules de la ligne
            $rowCells = $row->xpath('.//s:c');
            
            // Trier les cellules par colonne
            usort($rowCells, function($a, $b) {
                $aRef = (string)$a['r'];
                $bRef = (string)$b['r'];
                return $this->columnLetterToNumber($aRef) - $this->columnLetterToNumber($bRef);
            });
            
            foreach ($rowCells as $cell) {
                $value = '';
                if (isset($cell->v)) {
                    $value = (string)$cell->v;
                } elseif (isset($cell->is)) {
                    // Valeur inline
                    $value = (string)$cell->is->t;
                }
                
                // Obtenir la position de la colonne
                $ref = (string)$a['r']; // À corriger dans la boucle
                $colIndex = count($rowData);
                $rowData[$colIndex] = $value;
            }
            
            // Ignorer la première ligne (en-têtes)
            if ($firstRow) {
                $firstRow = false;
                continue;
            }
            
            if (!empty(array_filter($rowData))) {
                $rows[] = $rowData;
            }
        }
        
        return $rows;
    }
    
    /**
     * Convertir une lettre de colonne en numéro
     */
    private function columnLetterToNumber($ref) {
        $col = preg_replace('/[0-9]/', '', $ref);
        $col = strtoupper($col);
        
        $num = 0;
        for ($i = 0; $i < strlen($col); $i++) {
            $num = $num * 26 + (ord($col[$i]) - ord('A') + 1);
        }
        
        return $num - 1;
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
        
        // Lire la première ligne pour détecter le séparateur (en supprimant le BOM UTF-8)
        $firstLine = fgets($handle);
        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine); // Supprimer le BOM UTF-8
        rewind($handle);
        
        // Détecter le séparateur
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
        
        // Ignorer la première ligne (en-têtes)
        $headerLine = fgets($handle);
        
        // Lire les données
        while (($line = fgets($handle)) !== false) {
            // Nettoyer la ligne
            $line = trim($line);
            if (empty($line)) {
                continue;
            }
            
            // Traiter les guillemets doubles incorrects
            $line = str_replace('""', '"', $line);
            // Supprimer les guillemets autour de la ligne
            if (substr($line, 0, 1) === '"' && substr($line, -1) === '"') {
                $line = substr($line, 1, -1);
            }
            
            // Parser la ligne
            $row = [];
            $currentCell = '';
            $inQuotes = false;
            for ($i = 0; $i < strlen($line); $i++) {
                $char = $line[$i];
                
                if ($char === '"') {
                    $inQuotes = !$inQuotes;
                } elseif ($char === $separator && !$inQuotes) {
                    $row[] = trim($currentCell);
                    $currentCell = '';
                } else {
                    $currentCell .= $char;
                }
            }
            $row[] = trim($currentCell);
            
            // Ignorer les lignes vides
            if (!empty(array_filter($row))) {
                $rows[] = $row;
            }
        }
        
        fclose($handle);
        
        return $rows;
    }
    
    /**
     * Valider les données des étudiants
     * 
     * @param array $data Données à valider
     * @return array [success => bool, errors => array, validData => array]
     */
    public function validateStudentData($data) {
        $errors = [];
        $validData = [];
        
        // Vérifier si le tableau n'est pas vide
        if (empty($data)) {
            $errors[] = "Le fichier ne contient pas de données à valider";
            return [
                'success' => false,
                'errors' => $errors,
                'validData' => $validData,
                'total' => 0,
                'validCount' => 0,
                'errorCount' => count($errors)
            ];
        }
        
        foreach ($data as $index => $row) {
            $rowErrors = [];
            $rowNum = $index + 2; // +2 car on ignore la première ligne et on commence à 1
            
            // Vérifier que la ligne a au moins 5 colonnes
            if (count($row) < 5) {
                $rowErrors[] = "Ligne $rowNum: Nombre de colonnes insuffisant (attendu: 5, reçu: " . count($row) . ")";
                $errors = array_merge($errors, $rowErrors);
                continue;
            }
            
            // Les colonnes attendues:
            // 0: Matricule, 1: Nom complet, 2: Email, 3: Filière, 4: Promotion
            
            $matricule = isset($row[0]) ? trim($row[0]) : '';
            $nomComplet = isset($row[1]) ? trim($row[1]) : '';
            $email = isset($row[2]) ? trim($row[2]) : '';
            $filiere = isset($row[3]) ? trim($row[3]) : '';
            $promotion = isset($row[4]) ? trim($row[4]) : '';
            
            // Validation du matricule
            if (empty($matricule)) {
                $rowErrors[] = "Le matricule est obligatoire (ligne $rowNum)";
            }
            
            // Validation du nom complet
            if (empty($nomComplet)) {
                $rowErrors[] = "Le nom complet est obligatoire (ligne $rowNum)";
            }
            
            // Validation de l'email
            if (empty($email)) {
                $rowErrors[] = "L'email est obligatoire (ligne $rowNum)";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $rowErrors[] = "L'email n'est pas valide (ligne $rowNum)";
            }
            
            // Validation de la filière
            if (empty($filiere)) {
                $rowErrors[] = "La filière est obligatoire (ligne $rowNum)";
            }
            
            // Validation de la promotion
            if (empty($promotion)) {
                $rowErrors[] = "La promotion est obligatoire (ligne $rowNum)";
            }
            
            if (empty($rowErrors)) {
                $validData[] = [
                    'matricule' => $matricule,
                    'nom_complet' => $nomComplet,
                    'email' => $email,
                    'filiere' => $filiere,
                    'promotion' => $promotion
                ];
            } else {
                $errors = array_merge($errors, $rowErrors);
            }
        }
        
        return [
            'success' => empty($errors),
            'errors' => $errors,
            'validData' => $validData,
            'total' => count($data),
            'validCount' => count($validData),
            'errorCount' => count($errors)
        ];
    }
    
    /**
     * Générer un modèle de fichier CSV pour l'importation
     * Cette méthode fonctionne sans PhpSpreadsheet
     * 
     * @param string $outputPath Chemin de sortie
     */
    public function generateTemplate($outputPath) {
        // Générer un fichier CSV au lieu d'Excel si PhpSpreadsheet n'est pas disponible
        $this->generateCSVTemplate($outputPath);
    }
    
    /**
     * Créer un fichier CSV modèle
     * 
     * @param string $outputPath Chemin de sortie
     */
    public function generateCSVTemplate($outputPath) {
        $handle = fopen($outputPath, 'w');
        
        // Écrire l'en-tête sans BOM
        fwrite($handle, "Matricule,Nom complet,Email,Filière,Promotion\n");
        
        // Écrire l'exemple de données
        fwrite($handle, "2025-INF-L1-0001,MUSHAGALUSA CISHUGUDWA David,david.mushagalusa@ulpgl.ac.cd,Informatique,Licence 1\n");
        
        fclose($handle);
    }
    
    /**
     * Générer un fichier Excel modèles (nécessite PhpSpreadsheet)
     * 
     * @param string $outputPath Chemin de sortie
     */
    public function generateExcelTemplate($outputPath) {
        if (!$this->isPhpSpreadsheetAvailable()) {
            // Fallback to CSV
            $this->generateCSVTemplate($outputPath);
            return;
        }
        
        require_once 'vendor/autoload.php';
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // En-têtes
        $sheet->setCellValue('A1', 'Matricule');
        $sheet->setCellValue('B1', 'Nom complet');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Filière');
        $sheet->setCellValue('E1', 'Promotion');
        
        // Exemple de données
        $sheet->setCellValue('A2', '2025-INF-L1-0001');
        $sheet->setCellValue('B2', 'MUSHAGALUSA CISHUGUDWA David');
        $sheet->setCellValue('C2', 'david.mushagalusa@ulpgl.ac.cd');
        $sheet->setCellValue('D2', 'Informatique');
        $sheet->setCellValue('E2', 'Licence 1');
        
        // Styliser la première ligne
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        $sheet->getStyle('A1:E1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A1:E1')->getFill()->getStartColor()->setRGB('CCE5FF');
        
        // Ajuster la largeur des colonnes
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer->save($outputPath);
    }
}
