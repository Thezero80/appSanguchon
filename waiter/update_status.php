<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'waiter') {
    header('Location: ../index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
    echo "<div class='alert alert-success'>Estado actualizado</div>";
}
?>
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="text-center">Actualizar Estado de Pedidos</h2>
    <table class="table table-striped mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM orders WHERE status IN ('pending', 'processing')");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['customer_name']}</td>";
                echo "<td>S/ {$row['total']}</td>";
                echo "<td>{$row['status']}</td>";
                echo "<td>";
                echo "<form method='POST'>";
                echo "<input type='hidden' name='order_id' value='{$row['id']}'>";
                echo "<select name='status' class='form-select d-inline w-auto'>";
                echo "<option value='pending'>Pendiente</option>";
                echo "<option value='processing'>Procesando</option>";
                echo "<option value='delivered'>Entregado</option>";
                echo "<option value='cancelled'>Cancelado</option>";
                echo "</select>";
                echo "<button type='submit' class='btn btn-primary btn-sm ms-2'>Actualizar</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>