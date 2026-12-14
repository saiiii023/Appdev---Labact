<?php
require 'db.php';

$stmt = $pdo->query('SELECT id, product_code, product_name, category, price, quantity, created_at
                     FROM products ORDER BY id DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Store Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <span class="navbar-brand">Store Inventory</span>
        <a class="btn btn-light btn-sm" href="create.php">+ Add Product</a>
    </div>
</nav>

<div class="container">
    <h2 class="mb-3">Product List</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Product saved successfully!</div>
    <?php endif; ?>

    <?php if (empty($products)): ?>
        <div class="alert alert-info">No products found.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Date Added</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['id']) ?></td>
                            <td><?= htmlspecialchars($p['product_code']) ?></td>
                            <td><?= htmlspecialchars($p['product_name']) ?></td>
                            <td><?= htmlspecialchars($p['category']) ?></td>
                            <td>₱<?= number_format($p['price'], 2) ?></td>
                            <td>
                                <?= htmlspecialchars($p['quantity']) ?>
                                <?php if ($p['quantity'] <= 5): ?>
                                    <span class="badge bg-danger">Low stock</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
