<?php
session_start();
require_once 'includes/db_connect.php';
$conn = conectarBaseDatos();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $sql = "DELETE FROM contacto WHERE contacto_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Contacto eliminado correctamente.";
        $_SESSION['tipoMensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "Error al eliminar el contacto: " . $stmt->error;
        $_SESSION['tipoMensaje'] = "error";
    }
    $stmt->close();
} else {
    $_SESSION['mensaje'] = "ID inválido.";
    $_SESSION['tipoMensaje'] = "error";
}

header("Location: index.php");
exit;
