<?php
require_once 'config/conexion.php';
$titulo_pagina = "Inicio";

// Pequeñas estadísticas para la portada
$totalLibros  = $conexion->query("SELECT COUNT(*) AS total FROM titulos")->fetch()['total'];
$totalAutores = $conexion->query("SELECT COUNT(*) AS total FROM autores")->fetch()['total'];

require_once 'includes/header.php';
?>

<div class="p-5 mb-4 rounded-3 hero-section text-center">
    <h1 class="display-5 fw-bold"><i class="bi bi-book-half"></i> Bienvenido a la Librería Online</h1>
    <p class="col-lg-8 mx-auto fs-5">
        Consulta nuestro catálogo de libros y autores disponibles. Explora, descubre y contáctanos
        si tienes alguna pregunta.
    </p>
</div>

<div class="row g-4 text-center">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-journal-bookmark display-4 text-primary"></i>
                <h3 class="mt-3"><?php echo $totalLibros; ?></h3>
                <p class="text-muted">Libros disponibles</p>
                <a href="libros.php" class="btn btn-outline-primary btn-sm">Ver listado de libros</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-people display-4 text-primary"></i>
                <h3 class="mt-3"><?php echo $totalAutores; ?></h3>
                <p class="text-muted">Autores registrados</p>
                <a href="autores.php" class="btn btn-outline-primary btn-sm">Ver listado de autores</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <i class="bi bi-envelope display-4 text-primary"></i>
                <h3 class="mt-3">¿Dudas?</h3>
                <p class="text-muted">Escríbenos y te responderemos</p>
                <a href="contacto.php" class="btn btn-outline-primary btn-sm">Ir a contacto</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
