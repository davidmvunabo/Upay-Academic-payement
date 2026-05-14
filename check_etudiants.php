<?php
/**
 * Script pour vérifier la structure de la table etudiants et les valeurs de la colonne est_valide
 */
require_once 'config/database.php';

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Vérification de la table etudiants</h1>";
    
    // Vérifier la structure de la table
    echo "<h2>Structure de la table etudiants:</h2>";
    $stmt = $pdo->query('DESCRIBE etudiants');
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'>";
    echo "<tr><th>Champ</th><th>Type</th><th>Null</th><th>Clé</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Vérifier les valeurs de est_valide
    echo "<h2>Valeurs de la colonne est_valide:</h2>";
    $stmt = $pdo->query('SELECT COUNT(*) as total, COUNT(CASE WHEN est_valide = 0 THEN 1 END) as en_attente, COUNT(CASE WHEN est_valide = 1 THEN 1 END) as valides FROM etudiants');
    $stats = $stmt->fetch();
    echo "<p>Total d'étudiants: " . $stats['total'] . "</p>";
    echo "<p>Étudiants en attente: " . $stats['en_attente'] . "</p>";
    echo "<p>Étudiants validés: " . $stats['valides'] . "</p>";
    
    // Obtenir les 10 premiers étudiants
    echo "<h2>10 premiers étudiants:</h2>";
    $stmt = $pdo->query('SELECT id, matricule, nom_complet, email, est_valide FROM etudiants ORDER BY created_at DESC LIMIT 10');
    $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Matricule</th><th>Nom Complet</th><th>Email</th><th>est_valide</th></tr>";
    foreach ($etudiants as $etudiant) {
        echo "<tr>";
        echo "<td>" . $etudiant['id'] . "</td>";
        echo "<td>" . $etudiant['matricule'] . "</td>";
        echo "<td>" . $etudiant['nom_complet'] . "</td>";
        echo "<td>" . $etudiant['email'] . "</td>";
        echo "<td>" . $etudiant['est_valide'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}
?>