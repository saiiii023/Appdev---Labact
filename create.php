<?php
require 'db.php';

$errors = [];
$data = ['product_code' => '', 'product_name' => '', 'category' => '', 'price' => '', 'quantity' => ''];
$categories = ['Beverages', 'Snacks', 'Canned Goods', 'Toiletries', 'Others'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $v) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if ($data['product_code'] === '') {
        $errors[] = 'Product code is required.';
    } elseif (!preg_match('/^[A-Z]{3}-\d{3}$/', $data['product_code'])) {
        $errors[] = 'Product code must look like BEV-001.';
    }
    if ($data['product_name'] === '') {
        $errors[] = 'Product name is required.';
    }
    if (!in_array($data['category'], $categories)) {
        $errors[] = 'Please choose a valid category.';
    }
    if ($data['price'] === '' || !is_numeric($data['price']) || $data['price'] <= 0) {
        $errors[] = 'Price must be a number greater than 0.';
    }
    if ($data['quantity'] === '' || !ctype_digit($data['quantity'])) {
        $errors[] = 'Quantity must be a whole number (0 or more).';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO products (product_code, product_name, category, price, quantity)
                 VALUES (:code, :name, :cat, :price, :qty)'
            );
            $stmt->execute([
                ':code'  => $data['product_code'],
                ':name'  => $data['product_name'],
                ':cat'   => $data['category'],
                ':price' => $data['price'],
                ':qty'   => (int)$data['quantity'],
            ]);
            header('Location: index.php?success=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() == 23000)
                ? 'That product code already exists.'
                : 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <span class="navbar-brand">Store Inventory</span>
        <a class="btn btn-light btn-sm" href="index.php">View Products</a>
    </div>
</nav>

<div class="container" style="max-width: 600px;">
    <h2 class="mb-3">Add New Product</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="create.php" novalidate>
        <div class="mb-3">
            <label class="form-label" for="product_code">Product Code *</label>
            <input type="text" class="form-control" id="product_code" name="product_code"
                   placeholder="BEV-001" value="<?= htmlspecialchars($data['product_code']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label" for="product_name">Product Name *</label>
            <input type="text" class="form-control" id="product_name" name="product_name"
                   value="<?= htmlspecialchars($data['product_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label" for="category">Category *</label>
            <select class="form-select" id="category" name="category">
                <option value="">-- Select category --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>" <?= $data['category'] === $c ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label" for="price">Price (PHP) *</label>
            <input type="text" class="form-control" id="price" name="price"
                   value="<?= htmlspecialchars($data['price']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label" for="quantity">Quantity in Stock *</label>
            <input type="text" class="form-control" id="quantity" name="quantity"
                   value="<?= htmlspecialchars($data['quantity']) ?>">
        </div>
        <button type="submit" class="btn btn-success">Save Product</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
