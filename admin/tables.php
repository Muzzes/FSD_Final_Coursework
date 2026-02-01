<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireAdmin();

// Handle AJAX Requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);

    if (!csrf_validate($input['csrf_token'] ?? '')) {
        echo json_encode(['status' => 'error', 'message' => 'CSRF failed']);
        exit;
    }

    if ($input['action'] === 'add') {
        $num = trim($input['table_number'] ?? '');
        if (!$num) {
            echo json_encode(['status' => 'error', 'message' => 'Table number required']);
            exit;
        }
        try {
            $stmt = $pdo->prepare("INSERT INTO app_tables (table_number) VALUES (?)");
            $stmt->execute([$num]);
            echo json_encode(['status' => 'success']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Duplicate or invalid table number']);
        }
        exit;
    }

    if ($input['action'] === 'delete') {
        $id = $input['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM app_tables WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success']);
        exit;
    }
}

$tables = $pdo->query("SELECT * FROM app_tables ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Tables - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">

</head>
<body>
    <div class="container">
        <header class="flex-center p-20" style="flex-direction: column; position: relative;">
            <div class="logout-top-right">
                <a href="../auth/logout.php" class="logout-link">Logout</a>
            </div>
            <h1>Manage Tables</h1>
            <a href="dashboard.php" class="btn btn-secondary btn-small" style="margin-top: 1rem;">Back to Dashboard</a>
        </header>

        <div class="add-table-form">
            <input type="text" id="new-table-num" placeholder="e.g., Table 12 or Booth A">
            <button class="btn" onclick="addTable()">Add Table</button>
        </div>

        <div class="table-list" id="table-list">
            <?php foreach ($tables as $t): ?>
                <div class="table-item" id="table-row-<?= $t['id'] ?>">
                    <div>
                        <strong style="font-size: 1.1rem;"><?= htmlspecialchars($t['table_number']) ?></strong>
                        <span class="status-badge" style="margin-left: 10px;"><?= $t['status'] ?></span>
                    </div>
                    <button class="btn btn-danger btn-small" onclick="deleteTable(<?= $t['id'] ?>)">Delete</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        const CSRF = "<?= csrf_token() ?>";

        function addTable() {
            const num = document.getElementById('new-table-num').value;
            if (!num) return;

            fetch('tables.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    action: 'add',
                    table_number: num,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
        }

        function deleteTable(id) {
            if (!confirm("Are you sure you want to delete this table?")) return;

            fetch('tables.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    action: 'delete',
                    id: id,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('table-row-' + id).remove();
                }
            });
        }
    </script>
</body>
</html>
