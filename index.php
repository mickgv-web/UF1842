<?php
session_start();
require_once 'includes/db_connect.php';
$conn = conectarBaseDatos();

// Consulta de contactos, no uso prepared statements 
// ya que no hay parámetros de usuario
$sql = "SELECT contacto_id, nombre, telefono, email, direccion, fecha_creacion 
        FROM contacto ORDER BY contacto_id DESC";
$result = $conn->query($sql);
$contactos = $result->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<h2 class="ui header">Agenda de Contactos</h2>

<?php if (!empty($_SESSION['mensaje'])): ?>
    <div class="ui <?php echo $_SESSION['tipoMensaje']; ?> message">
        <p><?php echo htmlspecialchars($_SESSION['mensaje']); ?></p>
    </div>
    <?php unset($_SESSION['mensaje'], $_SESSION['tipoMensaje']); ?>
<?php endif; ?>

<a href="add_contact.php" class="ui primary button">
    <i class="plus icon"></i> Añadir Contacto
</a>

<table class="ui celled table">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Dirección</th>
            <th>Fecha creación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!empty($contactos)): ?>
        <?php foreach ($contactos as $c): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                <td><?php echo htmlspecialchars($c['telefono']); ?></td>
                <td><?php echo htmlspecialchars($c['email']); ?></td>
                <td><?php echo htmlspecialchars($c['direccion']); ?></td>
                <td><?php echo htmlspecialchars($c['fecha_creacion']); ?></td>
                <td>
                    <a href="edit_contact.php?id=<?php echo $c['contacto_id']; ?>" class="ui icon button blue" title="Editar">
                        <i class="edit icon"></i>
                    </a>
                    <a href="delete_contact.php?id=<?php echo $c['contacto_id']; ?>" class="ui icon button red" 
                       onclick="return confirm('¿Seguro que deseas eliminar este contacto?');" title="Eliminar">
                        <i class="trash icon"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="6" class="center aligned">No hay contactos registrados.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
