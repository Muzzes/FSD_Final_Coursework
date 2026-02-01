<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireUser();

$table_id = $_GET['table_id'] ?? 2;
$user_id = $_SESSION['user']['id'];

echo "<h1>Debug Mode</h1>";
echo "Table ID: " . $table_id . "<br>";
echo "User ID: " . $user_id . "<br>";

try {
    echo "Attempting query...<br>";
    $stmt = $pdo->prepare(
        "SELECT app_orders.*, app_menu.name AS item, app_menu.price 
        FROM app_orders 
        JOIN app_menu ON app_menu.id = app_orders.menu_id 
        WHERE app_orders.user_id = ? AND app_orders.table_id = ? AND app_orders.status != 'completed'
        ORDER BY created_at ASC"
    );
    $stmt->execute([$user_id, $table_id]);
    $orders = $stmt->fetchAll();
    echo "Query successful. Count: " . count($orders) . "<br>";
    
    foreach ($orders as $o) {
        echo "Item: " . $o['item'] . " | Status: " . $o['status'] . "<br>";
    }

} catch (Exception $e) {
    echo "<h2>ERROR:</h2>";
    echo $e->getMessage();
}
?>
