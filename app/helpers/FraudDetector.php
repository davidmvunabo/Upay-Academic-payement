<?php
/**
 * Détecteur de fraude pour les bordereaux
 * UPay - ULPGL Goma
 * 
 * Cette classe analyse les fichiers uploadés pour détecter
 * d'éventuelles modifications ou falsifications.
 */

class FraudDetector {
    
    private $results = [];
    private $riskLevel = 'low';
    private $riskScore = 0;
    
    /**
     * Analyser un fichier
     */
    public function analyze($filePath) {
        // Vérifier si le chemin est déjà absolu
        if (!file_exists($filePath)) {
            $fullPath = __DIR__ . '/../../' . $filePath;
        } else {
            $fullPath = $filePath;
        }
         
        if (!file_exists($fullPath)) {
            return [
                'success' => false,
                'message' => 'Fichier non trouvé',
                'risk_level' => 'unknown',
                'details' => []
            ];
        }
         
        $this->results = [];
        $this->riskScore = 0;
         
        // Obtenir les informations du fichier
        $fileInfo = pathinfo($fullPath);
        $extension = strtolower($fileInfo['extension']);
         
        // Vérifications communes
        $this->checkFileIntegrity($fullPath);
        $this->checkFileSize($fullPath);
         
        // Vérifications spécifiques selon le type
        if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
            $this->analyzeImage($fullPath);
        } elseif ($extension === 'pdf') {
            $this->analyzePDF($fullPath);
        }
         
        // Calculer le niveau de risque
        $this->calculateRiskLevel();
         
        return [
            'success' => true,
            'risk_level' => $this->riskLevel,
            'risk_score' => $this->riskScore,
            'details' => $this->results
        ];
    }
    
    /**
     * Vérifier l'intégrité du fichier
     */
    private function checkFileIntegrity($filePath) {
        // Vérifier que le fichier n'est pas corrompu
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filePath);
        finfo_close($finfo);
        
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        $validMimes = [
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'pdf' => ['application/pdf']
        ];
        
        if (isset($validMimes[$extension]) && in_array($mimeType, $validMimes[$extension])) {
            $this->addResult(true, 'Type de fichier valide', 'Le format du fichier correspond à son extension');
        } else {
            $this->addResult(false, 'Type de fichier suspect', 'Le format réel ne correspond pas à l\'extension');
            $this->riskScore += 30;
        }
    }
    
    /**
     * Vérifier la taille du fichier
     */
    private function checkFileSize($filePath) {
        $size = filesize($filePath);
        
        // Un fichier trop petit pourrait être suspect
        if ($size < 10000) { // Moins de 10KB
            $this->addResult(false, 'Fichier très petit', 'La taille du fichier est inhabituellement petite');
            $this->riskScore += 10;
        } else {
            $this->addResult(true, 'Taille de fichier normale', 'La taille du fichier est dans les normes');
        }
    }
    
    /**
     * Analyser une image
     */
    private function analyzeImage($filePath) {
        // Vérifier si l'image peut être lue
        $imageInfo = @getimagesize($filePath);
        
        if ($imageInfo === false) {
            $this->addResult(false, 'Image corrompue', 'Impossible de lire les informations de l\'image');
            $this->riskScore += 40;
            return;
        }
        
        $this->addResult(true, 'Image lisible', 'L\'image peut être lue correctement');
        
        // Vérifier les dimensions
        $width = $imageInfo[0];
        $height = $imageInfo[1];
        
        if ($width < 200 || $height < 200) {
            $this->addResult(false, 'Résolution très basse', 'L\'image a une résolution inhabituellement basse');
            $this->riskScore += 15;
        } else {
            $this->addResult(true, 'Résolution acceptable', "Dimensions: {$width}x{$height} pixels");
        }
        
        // Analyser les métadonnées EXIF
        $this->analyzeExifData($filePath);
        
        // Vérifier les signatures de logiciels d'édition
        $this->checkEditingSoftware($filePath);
    }
    /**
     * Analyser les données EXIF
     */
    private function analyzeExifData($filePath) {
        $exif = @exif_read_data($filePath, 'ANY_TAG', true);
        
        if ($exif === false) {
            $this->addResult(true, 'Pas de métadonnées EXIF', 'Aucune métadonnée EXIF trouvée (normal pour certains fichiers)');
            return;
        }
        
        // Vérifier le logiciel utilisé
        $software = $exif['IFD0']['Software'] ?? $exif['COMPUTED']['Software'] ?? null;
        
        $suspiciousSoftware = [
            'Adobe Photoshop',
            'GIMP',
            'Paint.NET',
            'Pixelmator',
            'Affinity Photo',
            'CorelDRAW',
            'Photopea'
        ];
        
        if ($software) {
            $isSuspicious = false;
            foreach ($suspiciousSoftware as $sw) {
                if (stripos($software, $sw) !== false) {
                    $isSuspicious = true;
                    break;
                }
            }
            
            if ($isSuspicious) {
                $this->addResult(false, 'Logiciel d\'édition détecté', "Le fichier a été modifié avec: {$software}");
                $this->riskScore += 25;
            } else {
                $this->addResult(true, 'Logiciel source identifié', "Créé avec: {$software}");
            }
        }
        
        // Vérifier la date de modification
        $dateTime = $exif['EXIF']['DateTimeOriginal'] ?? $exif['IFD0']['DateTime'] ?? null;
        
        if ($dateTime) {
            $this->addResult(true, 'Date de création trouvée', "Date: {$dateTime}");
        }
    }
    
    /**
     * Vérifier les signatures de logiciels d'édition dans le fichier
     */
    private function checkEditingSoftware($filePath) {
        $content = file_get_contents($filePath, false, null, 0, 65536); // Lire les premiers 64KB
        
        $signatures = [
            'Adobe' => 'Adobe',
            'Photoshop' => 'Photoshop',
            'GIMP' => 'GIMP',
            'Paint.NET' => 'Paint.NET'
        ];
        
        $found = [];
        foreach ($signatures as $name => $signature) {
            if (stripos($content, $signature) !== false) {
                $found[] = $name;
            }
        }
        
        if (!empty($found)) {
            $this->addResult(false, 'Traces de logiciel d\'édition', 'Signatures trouvées: ' . implode(', ', $found));
            $this->riskScore += 20;
        }
    }
    
    /**
     * Analyser un PDF
     *
     * Cette méthode effectue une analyse approfondie des fichiers PDF
     * pour détecter d'éventuelles modifications ou falsifications.
     */
    private function analyzePDF($filePath) {
        $content = file_get_contents($filePath, false, null, 0, 8192);
        
        // Vérifier la signature PDF
        if (strpos($content, '%PDF-') !== 0) {
            $this->addResult(false, 'Signature PDF invalide', 'Le fichier ne commence pas par une signature PDF valide');
            $this->riskScore += 40;
            return;
        }
        
        $this->addResult(true, 'Signature PDF valide', 'Le fichier est un PDF valide');
        
        // Extraire la version PDF
        if (preg_match('/%PDF-([\d.]+)/', $content, $matches)) {
            $version = $matches[1];
            $this->addResult(true, 'Version PDF détectée', "Version: {$version}");
        }
        
        // Vérifier le producteur du PDF
        if (preg_match('/\/Producer\s*\(([^)]+)\)/', $content, $matches)) {
            $producer = $matches[1];
            
            // Les producteurs "suspicious" dans le contexte sont ceux qui indiquent une création/modification
            // Ces logiciels sont LEGITIMES et non suspects
            $legitimateProducers = [
                'Adobe Acrobat',
                'Adobe PDF Library',
                'Foxit',
                'Microsoft',
                'Apple',
                'Google',
                'LibreOffice',
                'Apache OpenOffice',
                'iText',
                'PDFLib',
                'Prince',
                'WeasyPrint',
                'dompdf',
                'TCPDF',
                'FPDF',
                'mPDF',
                'Dompdf',
                'wkhtmltopdf',
                'Chromium',
                'Firefox',
                'Safari',
                'Edge'
            ];
            
            $isLegitimate = false;
            $producerName = '';
            
            foreach ($legitimateProducers as $lp) {
                if (stripos($producer, $lp) !== false) {
                    $isLegitimate = true;
                    $producerName = $lp;
                    break;
                }
            }
            
            if ($isLegitimate) {
                $this->addResult(true, 'Producteur PDF légitime', "Créé avec: {$producer}");
            } else {
                $this->addResult(false, 'Producteur PDF inhabituel', "Producteur: {$producer} - À vérifier");
                $this->riskScore += 10;
            }
        }
        
        // Vérifier le créateur (Creator)
        if (preg_match('/\/Creator\s*\(([^)]+)\)/', $content, $matches)) {
            $creator = $matches[1];
            $this->addResult(true, 'Application créatrice identifiée', "Créateur: {$creator}");
        }
        
        // Vérifier la date de création
        if (preg_match('/\/CreationDate\s*\(D:(\d{14})/', $content, $matches)) {
            $creationDate = $matches[1];
            $formattedDate = substr($creationDate, 0, 4) . '-' . substr($creationDate, 4, 2) . '-' . substr($creationDate, 6, 2) . ' ' . substr($creationDate, 8, 2) . ':' . substr($creationDate, 10, 2);
            $this->addResult(true, 'Date de création trouvée', "Créé le: {$formattedDate}");
        }
        
        // Vérifier la date de modification
        if (preg_match('/\/ModDate\s*\(D:(\d{14})/', $content, $matches)) {
            $modDate = $matches[1];
            $formattedDate = substr($modDate, 0, 4) . '-' . substr($modDate, 4, 2) . '-' . substr($modDate, 6, 2) . ' ' . substr($modDate, 8, 2) . ':' . substr($modDate, 10, 2);
            $this->addResult(true, 'Date de modification trouvée', "Dernière modification: {$formattedDate}");
        }
        
        // Vérifier si le PDF contient des scripts JavaScript
        if (preg_match('/\/JS\s*\/JavaScript/i', $content) || preg_match('/\/JavaScript/i', $content)) {
            $this->addResult(false, 'JavaScript détecté', 'Le PDF contient des scripts JavaScript - peut être suspect');
            $this->riskScore += 15;
        } else {
            $this->addResult(true, 'Pas de JavaScript', 'Le PDF ne contient pas de scripts suspects');
        }
        
        // Vérifier les actions transparentes (potentiellement suspect)
        if (preg_match('/\/AA\s*\/O/i', $content) || preg_match('/\/OpenAction/i', $content)) {
            $this->addResult(false, 'Actions automatiques détectées', 'Le PDF contient des actions automatiques');
            $this->riskScore += 10;
        }
        
        // Compter le nombre de pages (si disponible)
        if (preg_match('/\/Type\s*\/Pages.*?\/Count\s*(\d+)/i', $content, $matches)) {
            $pageCount = $matches[1];
            $this->addResult(true, 'Nombre de pages détecté', "Le PDF contient {$pageCount} page(s)");
            
            // Un bordereau devrait avoir un nombre raisonnable de pages
            if (intval($pageCount) > 5) {
                $this->addResult(false, 'Nombre de pages élevé', 'Un bordereau devrait contenir peu de pages');
                $this->riskScore += 10;
            }
        }
        
        // Vérifier les métadonnées personnalisées
        if (preg_match('/\/Metadata/i', $content)) {
            $this->addResult(true, 'Métadonnées présentes', 'Le PDF contient des métadonnées');
        }
        
        // Analyser les objets du PDF pour détecter des anomalies
        $objectCount = preg_match_all('/\d+\s+\d+\s+obj/', $content, $matches);
        if ($objectCount > 0) {
            $this->addResult(true, 'Structure PDF normale', "Nombre d'objets: {$objectCount}");
        }
        
        // Vérifier si le fichier est crypté/protégé
        if (preg_match('/\/Encrypt/i', $content)) {
            $this->addResult(false, 'PDF protégé par mot de passe', 'Le PDF est crypté');
            $this->riskScore += 20;
        } else {
            $this->addResult(true, 'PDF non crypté', 'Le PDF est accessible sans mot de passe');
        }
    }
    
    /**
     * Ajouter un résultat d'analyse
     */
    private function addResult($passed, $title, $message) {
        $this->results[] = [
            'passed' => $passed,
            'title' => $title,
            'message' => $message
        ];
    }
    
    /**
     * Calculer le niveau de risque global
     */
    private function calculateRiskLevel() {
        if ($this->riskScore >= 50) {
            $this->riskLevel = 'high';
        } elseif ($this->riskScore >= 25) {
            $this->riskLevel = 'medium';
        } else {
            $this->riskLevel = 'low';
        }
    }
    
    /**
     * Obtenir un résumé de l'analyse
     */
    public function getSummary() {
        $passed = count(array_filter($this->results, fn($r) => $r['passed']));
        $failed = count(array_filter($this->results, fn($r) => !$r['passed']));
        
        return [
            'total_checks' => count($this->results),
            'passed' => $passed,
            'failed' => $failed,
            'risk_level' => $this->riskLevel,
            'risk_score' => $this->riskScore
        ];
    }
}
