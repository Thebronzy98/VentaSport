<?php

session_start();

$productos = [
    1 => ["nombre" => "Balón de fútbol", "precio" => 350, "imagen" => "img/balonFutbol.jpg"],
    2 => ["nombre" => "Raqueta de tenis", "precio" => 1200, "imagen" => "img/raquetaTenis.jpg"],
    3 => ["nombre" => "Guantes de box", "precio" => 800, "imagen" => "img/guantesBox.jpg"],
    4 => ["nombre" => "Tenis deportivos", "precio" => 1500, "imagen" => "img/TenisDeportivo2.jpg"],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Deportiva</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    
</head>
<body class="bg-light">


<nav class="navbar navbar-dark bg-success mb-4 shadow">
    <div class="container">
        <span class="navbar-brand fw-bold fs-4">
            🏆 SportStore
        </span>
        <a href="carrito.php" class="btn btn-outline-light">
            🛒 Ver carrito
        </a>
    </div>
</nav>

<div class="container">


    <div class="text-center mb-5">
        <h1 class="fw-bold">Tienda de Productos Deportivos</h1>
        <p class="text-muted">
            Todo lo que necesitas para entrenar, competir y ganar 💪
        </p>
    </div>
     <script>
        console.log("ruta encontrada");
    </script>


    <div class="row">
        <?php foreach ($productos as $id => $p): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card h-100 card-producto shadow-sm">

                    <img src="<?= $p['imagen'] ?>"
                         class="card-img-top img-producto"
                         alt="<?= $p['nombre'] ?>">

                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title titulo-producto">
                            <?= $p['nombre'] ?>
                        </h5>

                        <p class="precio-producto">
                            $<?= $p['precio'] ?> MXN
                        </p>

                        <form action="carrito.php" method="POST" class="mt-auto">
                            <input type="hidden" name="id_producto" value="<?= $id ?>">
                            <input type="hidden" name="nombre" value="<?= $p['nombre'] ?>">
                            <input type="hidden" name="precio" value="<?= $p['precio'] ?>">
                            <button type="submit" class="btn btn-success w-100">
                                Agregar al carrito
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-light text-center py-3 mt-5">
    <small>© 2025 SportStore | Proyecto académico</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>


</html>

<!-- ===================== -->


