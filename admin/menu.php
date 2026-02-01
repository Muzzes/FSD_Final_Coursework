<?php
require '../config/auth.php';
require '../config/db.php';
require '../config/csrf.php';
requireAdmin();

// Handle New Item Addition (Traditional POST for simpler file uploads if added later)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    if (!csrf_validate($_POST['csrf_token'] ?? '')) die("CSRF failed");

    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'] ?? 'General';

    if ($name && $price > 0) {
        $pdo->prepare("INSERT INTO app_menu (name, price, category) VALUES (?, ?, ?)")
            ->execute([$name, $price, $category]);
        header("Location: menu.php?success=added");
        exit;
    }
}

$items = $pdo->query("SELECT * FROM app_menu ORDER BY category, name ASC")->fetchAll();
$categories = $pdo->query("SELECT DISTINCT category FROM app_menu")->fetchAll(PDO::FETCH_COLUMN);
// Ensure we have the standard categories if the DB is fresh
$standard_cats = ['Burgers', 'Pizzas', 'Momo', 'Pasta', 'Drinks', 'Desserts', 'General'];
$categories = array_unique(array_merge($standard_cats, $categories));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Menu - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=17.7">

</head>
<body>
    <div class="container">
        <header class="flex-center p-20" style="flex-direction: column; position: relative;">
            <div class="logout-top-right">
                <a href="../auth/logout.php" class="logout-link">Logout</a>
            </div>
            <div class="text-center">
                <h1 style="margin:0;">Menu Management</h1>
                <p style="margin:0; opacity: 0.6;">Create, update, and manage your restaurant menu.</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary btn-small" style="margin-top: 1rem;">Dashboard</a>
        </header>

        <div class="menu-manager-grid">
            <!-- Left: Add Item Form -->
            <div class="add-card">
                <h3 style="margin-top:0;">Add New Item</h3>
                <form method="POST" class="form-card" style="margin: 1rem 0; padding: 1.5rem; max-width: 100%;">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="add_item" value="1">
                    
                    <label>Item Name</label>
                    <input type="text" name="name" placeholder="e.g. Garlic Naan" required>
                    
                    <label>Category</label>
                    <select name="category" required>
                        <?php foreach($standard_cats as $cat): ?>
                            <option value="<?= $cat ?>"><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Price (Rs)</label>
                    <input type="number" name="price" step="0.01" placeholder="0.00" required>
                    
                    <button type="submit" class="btn" style="width:100%; margin-top: 1rem;">Add to Menu</button>
                </form>
            </div>

            <!-- Right: Item List -->
            <div class="item-list-card">
                <input type="text" id="menu-search" class="search-bar" placeholder="Search menu items..." onkeyup="filterItems()">

                <table class="admin-menu-table">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="menu-table-body">
                        <?php foreach ($items as $i): ?>
                            <tr class="menu-item-row" data-name="<?= strtolower(htmlspecialchars($i['name'])) ?>">
                                <td class="item-name-cell"><?= htmlspecialchars($i['name']) ?></td>
                                <td><span class="cat-badge"><?= htmlspecialchars($i['category']) ?></span></td>
                                <td style="font-weight: 600;">Rs <?= number_format($i['price'], 2) ?></td>
                                <td>
                                    <label class="switch">
                                        <input type="checkbox" <?= $i['available'] ? 'checked' : '' ?> onchange="toggleAvailability(<?= $i['id'] ?>, this.checked)">
                                        <span class="slider"></span>
                                    </label>
                                </td>
                                <td>
                                    <button class="btn-delete" onclick="deleteItem(<?= $i['id'] ?>, this)">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script>
        const CSRF = "<?= csrf_token() ?>";

        function showToast(msg) {
            const t = document.getElementById('toast');
            t.innerText = msg;
            t.style.display = 'block';
            setTimeout(() => t.style.display = 'none', 3000);
        }

        function filterItems() {
            const query = document.getElementById('menu-search').value.toLowerCase();
            document.querySelectorAll('.menu-item-row').forEach(row => {
                const name = row.dataset.name;
                row.style.display = name.includes(query) ? '' : 'none';
            });
        }

        function toggleAvailability(id, isAvailable) {
            fetch('../ajax/toggle_availability.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: id,
                    available: isAvailable,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(isAvailable ? "Item enabled" : "Item disabled");
                }
            });
        }

        function deleteItem(id, btn) {
            if (!confirm("Are you sure you want to delete this item?")) return;

            fetch('../ajax/delete_menu_item.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: id,
                    csrf_token: CSRF
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    btn.closest('tr').remove();
                    showToast("Item deleted");
                }
            });
        }
    </script>
</body>
</html>
