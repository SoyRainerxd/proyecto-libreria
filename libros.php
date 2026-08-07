<?php
require_once 'config/conexion.php';
$titulo_pagina = "Libros";

// Consulta con PDO: listado de libros, con el nombre de la editorial
$sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas, t.fecha_pub,
               p.nombre_pub
        FROM titulos t
        LEFT JOIN publicadores p ON t.id_pub = p.id_pub
        ORDER BY t.titulo ASC";

$consulta = $conexion->query($sql);
$libros   = $consulta->fetchAll();
$cantidadLibros = count($libros);

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-journal-bookmark"></i> Listado de Libros</h1>
    <span class="badge bg-primary fs-6"><?php echo $cantidadLibros; ?> libro(s)</span>
</div>

<?php if ($cantidadLibros === 0): ?>
    <div class="alert alert-info">No hay libros registrados en este momento.</div>
<?php else: ?>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas totales</th>
                    <th>Fecha de publicación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($libros as $libro): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($libro['tipo']); ?></span></td>
                        <td><?php echo htmlspecialchars($libro['nombre_pub'] ?? 'Sin editorial'); ?></td>
                        <td>
                            <?php echo $libro['precio'] !== null ? '$' . number_format($libro['precio'], 2) : 'N/D'; ?>
                        </td>
                        <td><?php echo $libro['total_ventas'] !== null ? number_format($libro['total_ventas']) : '0'; ?></td>
                        <td><?php echo $libro['fecha_pub'] ? date('d/m/Y', strtotime($libro['fecha_pub'])) : 'N/D'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
