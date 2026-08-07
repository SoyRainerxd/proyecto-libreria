<?php
require_once 'config/conexion.php';
$titulo_pagina = "Contacto";

$mensaje = "";
$tipoMensaje = ""; // success | danger

// Procesamiento del formulario (método POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $asunto    = trim($_POST['asunto'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    if ($nombre === '' || $correo === '' || $asunto === '' || $comentario === '') {
        $mensaje = "Por favor completa todos los campos del formulario.";
        $tipoMensaje = "danger";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Por favor ingresa un correo electrónico válido.";
        $tipoMensaje = "danger";
    } else {
        try {
            $sql = "INSERT INTO contacto (fecha, nombre, correo, asunto, comentario)
                    VALUES (:fecha, :nombre, :correo, :asunto, :comentario)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':fecha'      => date('Y-m-d H:i:s'),
                ':nombre'     => $nombre,
                ':correo'     => $correo,
                ':asunto'     => $asunto,
                ':comentario' => $comentario,
            ]);

            $mensaje = "¡Gracias! Tu mensaje ha sido enviado correctamente.";
            $tipoMensaje = "success";

            // Limpiar campos tras el envío exitoso
            $nombre = $correo = $asunto = $comentario = "";
        } catch (PDOException $e) {
            $mensaje = "Ocurrió un error al guardar tu mensaje. Intenta nuevamente.";
            $tipoMensaje = "danger";
        }
    }
}

require_once 'includes/header.php';
?>

<h1 class="mb-4"><i class="bi bi-envelope"></i> Contáctanos</h1>

<?php if ($mensaje !== ""): ?>
    <div class="alert alert-<?php echo $tipoMensaje; ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($mensaje); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="contacto.php" id="formContacto" novalidate>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                               value="<?php echo htmlspecialchars($nombre ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo"
                               value="<?php echo htmlspecialchars($correo ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="asunto" class="form-label">Asunto</label>
                        <input type="text" class="form-control" id="asunto" name="asunto"
                               value="<?php echo htmlspecialchars($asunto ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="comentario" class="form-label">Comentario</label>
                        <textarea class="form-control" id="comentario" name="comentario" rows="5" required><?php echo htmlspecialchars($comentario ?? ''); ?></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Enviar mensaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
