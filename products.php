<?php
include 'includes/db.php';

try {
    $stmt = $conn->prepare("SELECT * FROM products");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        .product-box {
            border: 1px solid #ccc;
            padding: 15px;
            margin: 10px;
            width: 250px;
            display: inline-block;
        }
    </style>
</head>
<body>

<h1>Our Products</h1>

<?php if (count($products) > 0): ?>

    <?php foreach ($products as $p): ?>
        <div class="product-box">
            <h3><?php echo $p['name']; ?></h3>
            <p>Price: ₹<?php echo $p['price']; ?></p>
            <p><?php echo $p['description']; ?></p>
        </div>
    <?php endforeach; ?>

<?php else: ?>
    <p>No products found</p>
<?php endif; ?>

</body>
</html>