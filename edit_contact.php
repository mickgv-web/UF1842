<?php
session_start();
require_once 'includes/db_connect.php';
$conn = conectarBaseDatos();

$mensaje = "";
$tipoMensaje = "";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['mensaje'] = "ID de contacto inválido.";
    $_SESSION['tipoMensaje'] = "error";
    header("Location: index.php");
    exit;
}

$sql = "SELECT nombre, telefono, email, direccion FROM contacto WHERE contacto_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$contacto = $result->fetch_assoc();
$stmt->close();

if (!$contacto) {
    $_SESSION['mensaje'] = "Contacto no encontrado.";
    $_SESSION['tipoMensaje'] = "error";
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');

    if (empty($nombre) || empty($telefono) || empty($email) || empty($direccion)) {
        $mensaje = "Todos los campos son obligatorios.";
        $tipoMensaje = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El formato del email no es válido.";
        $tipoMensaje = "error";
    } else {
        // SQL update
        $sql = "UPDATE contacto SET nombre = ?, telefono = ?, email = ?, direccion = ? WHERE contacto_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre, $telefono, $email, $direccion, $id);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Contacto actualizado correctamente.";
            $_SESSION['tipoMensaje'] = "success";
            header("Location: index.php");
            exit;
        } else {
            $mensaje = "Error al actualizar el contacto: " . $stmt->error;
            $tipoMensaje = "error";
        }
        $stmt->close();
    }

    // Si falla, mantengo valores en el formulario
    if ($tipoMensaje === "error") {
        $contacto['nombre']    = $nombre;
        $contacto['telefono']  = $telefono;
        $contacto['email']     = $email;
        $contacto['direccion'] = $direccion;
    }
}

include 'includes/header.php';
?>
<h2 class="ui header">Editar Contacto</h2>

<?php if (!empty($mensaje)): ?>
    <div class="ui <?php echo $tipoMensaje; ?> message">
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    </div>
<?php endif; ?>

<form class="ui form" method="post" action="">
    <div class="field">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($contacto['nombre']); ?>" required>
    </div>
    <div class="field">
        <label>Teléfono</label>
        <input type="text" name="telefono" value="<?php echo htmlspecialchars($contacto['telefono']); ?>" required>
    </div>
    <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($contacto['email']); ?>" required>
    </div>
    <div class="field">
        <label>Dirección</label>
        <textarea name="direccion" required><?php echo htmlspecialchars($contacto['direccion']); ?></textarea>
    </div>

    <button type="submit" class="ui primary button">
        <i class="save icon"></i> Guardar Cambios
    </button>
    <a href="index.php" class="ui button">Volver al listado</a>
</form>
<?php include 'includes/footer.php'; ?>
