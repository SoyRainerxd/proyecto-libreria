<?php
require_once 'config/conexion.php';
$titulo_pagina = "Autores";

// Consulta con PDO: listado de autores
$sql = "SELECT id_autor, nombre, apellido, telefono, ciudad, estado, pais
        FROM autores
        ORDER BY apellido ASC";

$consulta = $conexion->query($sql);
$autores  = $consulta->fetchAll();
$cantidadAutores = count($autores);

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-people"></i> Listado de Autores</h1>
    <span class="badge bg-primary fs-6"><?php echo $cantidadAutores; ?> autor(es)</span>
</div>

<?php if ($cantidadAutores === 0): ?>
    <div class="alert alert-info">No hay autores registrados en este momento.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($autores as $autor): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-person-circle text-primary"></i>
                            <?php echo htmlspecialchars(trim($autor['nombre']) . ' ' . trim($autor['apellido'])); ?>
                        </h5>
                        <p class="card-text mb-1">
                            <i class="bi bi-telephone"></i> <?php echo htmlspecialchars($autor['telefono']); ?>
                        </p>
                        <p class="card-text mb-1">
                            <i class="bi bi-geo-alt"></i>
                            <?php echo htmlspecialchars($autor['ciudad']) . ', ' . htmlspecialchars($autor['estado']) . ' - ' . htmlspecialchars($autor['pais']); ?>
                        </p>
                        <p class="card-text">
                            <small class="text-muted">ID: <?php echo htmlspecialchars($autor['id_autor']); ?></small>
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
