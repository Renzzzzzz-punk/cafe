<?php
session_start();

// Redirigir si no hay sesión
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit;
}

// Cargar los datos del JSON
$dataFile = "../config/json/pedidos_cafeteria.json";
if (file_exists($dataFile)) {
    $data = json_decode(file_get_contents($dataFile), true);
    // Aseguramos que $data sea un array en caso de que el JSON esté vacío o corrupto
    if (!is_array($data)) {
        $data = [];
    }
} else {
    $data = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Cafetería</title>
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard">
        <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        <h3>Rol: <?php echo htmlspecialchars($_SESSION['role']); ?></h3>
        
        <a href="register.php" class="actionBtn">Registrar Nuevo Pedido</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>P. Unitario</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): 
                    // Clase para estilizar la fila según el estado (similar a la interfaz de pedidos)
                    $rowClass = ($row['estado'] === 'Entregado') ? 'row-delivered' : '';
                ?>
                <tr class="<?php echo $rowClass; ?>">
                    <td data-label="ID"><?php echo htmlspecialchars($row['id'] ?? 'N/A'); ?></td>
                    <td data-label="Cliente"><?php echo htmlspecialchars($row['cliente'] ?? 'N/A'); ?></td>
                    <td data-label="Producto"><?php echo htmlspecialchars($row['producto'] ?? 'N/A'); ?></td>
                    <td data-label="Cantidad"><?php echo htmlspecialchars($row['cantidad'] ?? 'N/A'); ?></td>
                    <td data-label="P. Unitario"><?php echo htmlspecialchars($row['precio_unitario'] ?? 'N/A'); ?></td>
                    <td data-label="Total"><?php echo htmlspecialchars($row['total'] ?? 'N/A'); ?></td>
                    <td data-label="Estado"><?php echo htmlspecialchars($row['estado'] ?? 'N/A'); ?></td>
                    
                    <td data-label="Acciones">
                        <a href="update.php?id=<?php echo urlencode($row['id']); ?>" class="editBtn">Actualizar</a>
                        <a href="#" class="deleteBtn" data-id="<?php echo $row['id']; ?>">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="logout-container">
            <a href="/cafe/config/logout.php" class="logout">Cerrar Sesión</a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.onclick = function(e){
                e.preventDefault();
                if (confirm('¿Estás seguro de eliminar este pedido?')) {
                    const id = btn.getAttribute('data-id');
                    fetch('../config/JSON/api.php', {
                        method: 'DELETE',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: id }) // Envía el ID en el cuerpo JSON
                    })
                    .then(res => res.json())
                    .then(res => {
                        // Recarga la página después de la eliminación (independientemente del éxito)
                        location.reload();
                    })
                    .catch(error => {
                        console.error('Error al eliminar:', error);
                        alert('Error al comunicarse con el servidor para eliminar el pedido.');
                        location.reload();
                    });
                }
            };
        });
    </script>
</body>
</html>