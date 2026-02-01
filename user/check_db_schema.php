<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require '../config/db.php';

try {
    echo "<h1>Database Schema Check</h1>";
    $stmt = $pdo->query("DESCRIBE app_orders");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        foreach ($col as $val) {
            echo "<td>" . htmlspecialchars($val) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

} catch (Exception $e) {
    echo "<h2>DB ERROR:</h2>";
    echo $e->getMessage();
}
?>
