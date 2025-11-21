<?php
// Views/errorPedido.php
?>

<div class="container my-5 text-center">
    <div class="card p-5 shadow-lg border-danger">
        <h1 class="text-danger mb-4">Error al Procesar el Pedido 🛑</h1>
        <p class="lead">
            <?php echo $data['error'] ?? 'Hubo un error inesperado al intentar guardar tu pedido. Por favor, inténtalo de nuevo.'; ?>
        </p>
        <p class="mt-4">Si el problema persiste, contacta con soporte o revisa el stock de tus productos.</p>
        <a href="index.php?controller=CartController&action=viewCart" class="btn btn-warning mt-4 w-50 mx-auto">Volver al Carrito</a>
    </div>
</div>