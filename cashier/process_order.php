<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'cashier') {
    header('Location: ../index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_name = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $total = 0;
    $items = $_POST['items'];
    mysqli_query($conn, "INSERT INTO orders (customer_name, customer_phone, total) VALUES ('$customer_name', '$customer_phone', 0)");
    $order_id = mysqli_insert_id($conn);
    foreach ($items as $product_id => $quantity) {
        if ($quantity > 0) {
            $result = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
            $row = mysqli_fetch_assoc($result);
            $price = $row['price'];
            $total += $price * $quantity;
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity) VALUES ($order_id, $product_id, $quantity)");
        }
    }
    mysqli_query($conn, "UPDATE orders SET total = $total WHERE id = $order_id");
    echo "<div class='alert alert-success'>Pedido procesado correctamente</div>";
}
?>
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="text-center">Procesar Pedido</h2>
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label for="customer_name" class="form-label">Nombre del Cliente</label>
            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
        </div>
        <div class="mb-3">
            <label for="customer_phone" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="customer_phone" name="customer_phone">
        </div>
        <h3>Productos</h3>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='mb-3'>";
            echo "<label for='item_{$row['id']}' class='form-label'>{$row['name']} (S/ {$row['price']})</label>";
            echo "<input type='number' class='form-control' id='item_{$row['id']}' name='items[{$row['id']}]' min='0' value='0'>";
            echo "</div>";
        }
        ?>
        <button type="submit" class="btn btn-primary">Procesar Pedido</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>