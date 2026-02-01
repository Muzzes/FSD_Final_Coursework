<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireUser();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'order') {
    $menu_id = $_POST['menu_id'];
    $table_id = $_POST['table_id'];
    $quantity = $_POST['quantity'] ?? 1;

    $user_id = $_SESSION['user']['id'];


    $stmt = $pdo->prepare("SELECT id, quantity FROM app_orders WHERE user_id = ? AND menu_id = ? AND table_id = ? AND status = 'pending'");
    $stmt->execute([$user_id, $menu_id, $table_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $new_qty = $existing['quantity'] + $quantity;
        $pdo->prepare("UPDATE app_orders SET quantity = ? WHERE id = ?")
            ->execute([$new_qty, $existing['id']]);
    } else {
        $pdo->prepare("INSERT INTO app_orders (user_id, menu_id, quantity, table_id, status) VALUES (?,?,?,?, 'pending')")
            ->execute([$user_id, $menu_id, $quantity, $table_id]);
    }
    
    echo json_encode(['status' => 'success']);
    exit;
}

$categories = $pdo->query("SELECT DISTINCT category FROM app_menu WHERE available = 1")->fetchAll(PDO::FETCH_COLUMN);
$items = $pdo->query("SELECT * FROM app_menu WHERE available = 1 ORDER BY category, name")->fetchAll();
$restaurant_tables = $pdo->query("SELECT * FROM app_tables ORDER BY table_number ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Food - Restaurant</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.4">

</head>
<body>
    <div class="container">
        <header class="flex-between p-20">
            <h1>Restaurant Ordering</h1>
            <div class="nav-links">
                <a href="dashboard.php" class="btn btn-secondary btn-small">Dashboard</a>
                <a href="orders.php" class="btn btn-secondary btn-small">My Orders</a>
            </div>
        </header>

        <section id="step1">
            <h3 class="text-center mb-20">Step 1: Select Your Table</h3>
            <div class="table-selector">
                <?php foreach($restaurant_tables as $table): ?>
                    <div class="dining-table-btn" onclick="selectTable('<?= htmlspecialchars($table['table_number']) ?>', this)">
                        <?= htmlspecialchars($table['table_number']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="step2" class="order-panel">
            <div class="flex-between mb-20">
                <h3 class="kitchen-header">Step 2: Add Items for Table <span id="display-table" style="color:var(--primary)"></span></h3>
                <button class="btn btn-secondary btn-small" onclick="resetTable()">Change Table</button>
            </div>

            <!-- Category Filter -->
            <div class="category-pills mb-20">
                <div class="category-pill active" onclick="filterCategory('All', this)">All</div>
                <?php foreach($categories as $cat): ?>
                    <div class="category-pill" onclick="filterCategory('<?= htmlspecialchars($cat) ?>', this)"><?= htmlspecialchars($cat) ?></div>
                <?php endforeach ?>
            </div>

            <div class="menu-list">
                <?php foreach($items as $item): ?>
                    <div class="dining-menu-item" data-category="<?= htmlspecialchars($item['category']) ?>">
                        <div class="menu-row-info">
                            <h4><?= htmlspecialchars($item['name']) ?></h4>
                            <span>Rs <?= number_format($item['price'], 2) ?> • <?= htmlspecialchars($item['category']) ?></span>
                        </div>
                        <div class="add-action">
                            <input type="number" value="1" min="1" class="qty-input" id="qty-<?= $item['id'] ?>">
                            <button class="btn" onclick="placeOrder(<?= $item['id'] ?>)">Add</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <div id="toast" class="toast"></div>
    </div>

    <script>
        let selectedTable = null;

        function selectTable(id, el) {
            selectedTable = id;
            document.querySelectorAll('.dining-table-btn').forEach(b => b.classList.remove('active'));
            el.classList.add('active');
            
            document.getElementById('display-table').innerText = id;
            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').classList.add('active');
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetTable() {
            selectedTable = null;
            document.getElementById('step1').style.display = 'block';
            document.getElementById('step2').classList.remove('active');
        }

        function filterCategory(cat, el) {
            document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
            el.classList.add('active');

            document.querySelectorAll('.dining-menu-item').forEach(row => {
                if (cat === 'All' || row.dataset.category === cat) {
                    row.style.display = 'flex';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.innerText = msg;
            t.style.display = 'block';
            setTimeout(() => t.style.display = 'none', 3000);
        }

        function placeOrder(menuId) {
            if (!selectedTable) {
                alert("Please select a table first!");
                return;
            }

            const qty = document.getElementById('qty-' + menuId).value;
            
            const formData = new FormData();
            formData.append('action', 'order');
            formData.append('menu_id', menuId);
            formData.append('table_id', selectedTable);
            formData.append('quantity', qty);
            formData.append('csrf_token', '<?= csrf_token() ?>');

            fetch('tables.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast("Added to order!");
                }
            })
            .catch(err => {
                console.error(err);
                showToast("Error placing order");
            });
        }
    </script>
</body>
</html>
