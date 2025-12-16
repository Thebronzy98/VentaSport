<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// 🔔 Bandera para SweetAlert
$productoAgregado = false;

if (isset($_POST['id_producto'])) {
    $id = $_POST['id_producto'];

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad']++;
    } else {
        $_SESSION['carrito'][$id] = [
            'nombre' => $_POST['nombre'],
            'precio' => $_POST['precio'],
            'cantidad' => 1
        ];
    }

    // ✅ Se activará la alerta
    $productoAgregado = true;
}


$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="bg-light">

<div class="container mt-4">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>🛒 Carrito de Compras</h1>
        <a href="index.php" class="btn btn-outline-primary">
            ⬅ Volver a la tienda
        </a>
    </div>
   

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="alert alert-warning text-center">
            El carrito está vacío.
        </div>
    <?php else: ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['carrito'] as $item): ?>
                                <tr>
                                    <td><?= $item['nombre'] ?></td>
                                    <td>$<?= $item['precio'] ?> MXN</td>
                                    <td><?= $item['cantidad'] ?></td>
                                    <td class="fw-bold">
                                        $<?= $item['precio'] * $item['cantidad'] ?> MXN
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <h4>
                        Total a pagar:
                        <span class="text-success fw-bold">
                            $<?= $total ?> MXN
                        </span>
                    </h4>
                </div>

            </div>
        </div>

    <?php endif; ?>
    <script>
        console.log("Ruta no encontrada");
    </script>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if ($productoAgregado): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Agregado al carrito!',
        text: 'El producto se agregó correctamente 🛒',
        showConfirmButton: false,
        timer: 1800
    });
</script>



<?php endif; ?>

</body>
</html>
