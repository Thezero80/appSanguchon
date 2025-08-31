<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="text-center">Panel de Administración</h2>
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Gestionar Productos</h5>
                    <p class="card-text">Añadir, editar o eliminar productos del menú.</p>
                    <a href="manage_products.php" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Ver Pedidos</h5>
                    <p class="card-text">Revisar todos los pedidos realizados.</p>
                    <a href="view_orders.php" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>