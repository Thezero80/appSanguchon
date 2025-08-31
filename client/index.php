<?php
session_start();
include '../includes/config.php';
?>
<?php include '../includes/header.php'; ?>
<div class="header-bg">
    <h1 class="display-4">Bienvenidos a Sanguchería Miguelom</h1>
    <p class="lead">Disfruta de los mejores sánguches de la ciudad</p>
</div>
<div class="container mt-5">
    <h2 class="text-center">Nuestro Menú</h2>
    <div class="row mt-4">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM products");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='col-md-4 mb-3'>";
            echo "<div class='card'>";
            echo "<img src='../images/{$row['image']}' class='card-img-top' alt='{$row['name']}'>";
            echo "<div class='card-body'>";
            echo "<h5 class='card-title'>{$row['name']}</h5>";
            echo "<p class='card-text'>{$row['description']}</p>";
            echo "<p class='card-text'>S/ {$row['price']}</p>";
            echo "<a href='place_order.php?product_id={$row['id']}' class='btn btn-primary'>Pedir</a>";
            echo "</div></div></div>";
        }
        ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>