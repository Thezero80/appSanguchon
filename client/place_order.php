<?php
session_start();
include '../includes/config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $result = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
    $row = mysqli_fetch_assoc($result);
    $total = $row['price'] * $quantity;
    mysqli_query($conn, "INSERT INTO orders (customer_name, customer_phone, total) VALUES ('$customer_name', '$customer_phone', $total)");
    $order_id = mysqli_insert_id($conn);
    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity) VALUES ($order_id, $product_id, $quantity)");
    echo "<div class='alert alert-success'>Pedido realizado. Número de pedido: $order_id</div>";
}
$product_id = $_GET['product_id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id"));
?>
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="text-center">Realizar Pedido</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <img src="../images/<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $product['name']; ?></h5>
                    <p class="card-text"><?php echo $product['description']; ?></p>
                    <p class="card-text">S/ <?php echo $product['price']; ?></p>
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_phone" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="customer_phone" name="customer_phone">
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Cantidad</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Confirmar Pedido</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>