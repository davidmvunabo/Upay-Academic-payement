<?php
$file = 'uploads/imports/import_1771105740_modele_import_etudiants.csv';
if (file_exists($file)) {
    echo "File content:\n";
    echo file_get_contents($file);
} else {
    echo "File not found";
}
?>