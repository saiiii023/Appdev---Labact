<?php
require 'db.php';

$categories = ['Beverages', 'Snacks', 'Canned Goods', 'Toiletries', 'Others'];
$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// 1. Validate the id
$id = filter_var(
    $isPost ? ($_POST['id'] ?? '') : ($_GET['id'] ?? ''),
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$id) {
    header('Location: index.php?error=invalid');
    exit;
}

// 2. Retrieve the selected record
try {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?error=db');
    exit;
}

if (!$data) {
    header('Location: index.php?error=notfound');
    exit;
}

// 3. Validate and save
if ($isPost) {
    foreach (['product_code', 'product_name', 'category', 'price', 'quantity'] as $key) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if (!preg_match('/^[A-Z]{3}-\d{3}$/', $data['product_code'])) {
        $errors[] = 'Product code is required and must look like BEV-001.';
    }

    if ($data['product_name'] === '' || mb_strlen($data['product_name']) > 100) {
        $errors[] = 'Product name is required (100 characters maximum).';
    }

    if (!in_array($data['category'], $categories, true)) {
        $errors[] = 'Please choose a valid category.';
    }

    if (!is_numeric($data['price']) || (float)$data['price'] <= 0 || (float)$data['price'] > 99999999.99) {
        $errors[] = 'Price must be a number greater than 0 and not too large.';
    }

    if (!ctype_digit($data['quantity']) || (int)$data['quantity'] > 2147483647) {
        $errors[] = 'Quantity must be a whole number (0 or more).';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE products
                 SET product_code = :code,
                     product_name = :name,
                     category = :cat,
                     price = :price,
                     quantity = :qty
                 WHERE id = :id'
            );
            $stmt->execute([
                ':code'  => $data['product_code'],
                ':name'  => $data['product_name'],
                ':cat'   => $data['category'],
                ':price' => $data['price'],
                ':qty'   => (int)$data['quantity'],
                ':id'    => $id,
            ]);

            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = ($e->getCode() == 23000)
                ? 'That product code already exists.'
                : 'Update failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <span class="navbar-brand">Store Inventory</span>
        <a class="btn btn-light btn-sm" href="index.php">View Records</a>
    </div>
</nav>

<div class="container" style="max-width: 600px;">
    <h2 class="mb-3">Edit Product #<?= htmlspecialchars((string)$id) ?></h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit.php" novalidate>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string)$id) ?>">

        <div class="mb-3">
            <label class="form-label" for="product_code">Product Code *</label>
            <input class="form-control" id="product_code" name="product_code"
                   value="<?= htmlspecialchars($data['product_code']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label" for="product_name">Product Name *</label>
            <input class="form-control" id="product_name" name="product_name"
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
            <input class="form-control" id="price" name="price"
                   value="<?= htmlspecialchars((string)$data['price']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label" for="quantity">Quantity in Stock *</label>
            <input class="form-control" id="quantity" name="quantity"
                   value="<?= htmlspecialchars((string)$data['quantity']) ?>">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
