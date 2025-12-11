<?php
session_start();
require_once 'includes/db_connect.php';
$conn = conectarBaseDatos();

$mensaje = "";
$tipoMensaje = "";

// Inicializo variables del formulario (por si hay error)
$nombre    = "";
$telefono  = "";
$email     = "";
$direccion = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    // Validaciones servidor
    if (empty($nombre) || empty($telefono) || empty($email) || empty($direccion)) {
        $mensaje = "Todos los campos son obligatorios.";
        $tipoMensaje = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El formato del email no es válido.";
        $tipoMensaje = "error";
    } else {
        // Insertar
        $sql = "INSERT INTO contacto (nombre, telefono, email, direccion) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $telefono, $email, $direccion);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Contacto añadido correctamente.";
            $_SESSION['tipoMensaje'] = "success";
            header("Location: index.php");
            exit;
        } else {
            $mensaje = "Error al añadir el contacto: " . $stmt->error;
            $tipoMensaje = "error";
        }
        $stmt->close();
    }
}

include 'includes/header.php';
?>
<h2 class="ui header">Añadir Contacto</h2>

<?php if (!empty($mensaje)): ?>
    <div class="ui <?php echo $tipoMensaje; ?> message">
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    </div>
<?php endif; ?>

<form class="ui form" method="post" action="">
    <div class="field">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
    </div>
    <div class="field">
        <label>Teléfono</label>
        <input type="text" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>" required>
    </div>
    <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
    </div>
    <div class="field">
        <label>Dirección</label>
        <textarea name="direccion" required><?php echo htmlspecialchars($direccion); ?></textarea>
    </div>

    <button type="submit" class="ui primary button">
        <i class="plus icon"></i> Guardar
    </button>
    <a href="index.php" class="ui button">Volver</a>
</form>
<?php include 'includes/footer.php'; ?>
