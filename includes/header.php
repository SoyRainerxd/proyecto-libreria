<?php
// Página actual, para resaltar el enlace activo en el menú
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librería Online - <?php echo isset($titulo_pagina) ? htmlspecialchars($titulo_pagina) : 'Inicio'; ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-book-half"></i> Librería Online
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $pagina_actual == 'index.php' ? 'active' : ''; ?>" href="index.php">
                        <i class="bi bi-house-door"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $pagina_actual == 'libros.php' ? 'active' : ''; ?>" href="libros.php">
                        <i class="bi bi-journal-bookmark"></i> Libros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $pagina_actual == 'autores.php' ? 'active' : ''; ?>" href="autores.php">
                        <i class="bi bi-people"></i> Autores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $pagina_actual == 'contacto.php' ? 'active' : ''; ?>" href="contacto.php">
                        <i class="bi bi-envelope"></i> Contacto
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">
