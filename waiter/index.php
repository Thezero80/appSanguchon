<?php
session_start();
include '../includes/config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'waiter') {
    header('Location: ../index.php');
    exit;
}
?>
<?php include '../includes/header.php'; ?>
<div class="container mt-5">
    <h2 class="text-center">Panel de Mesero/Repartidor</h2>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Actualizar Estado de Pedidos</h5>
                    <p class="card-text">Cambiar el estado de los pedidos.</p>
                    <a href="update_status.php" class="btn btn-primary">Ir</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>