<?php
// 1. Verificar sesión y obtener el ID
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit;
}

// 2. Obtener el ID del pedido a actualizar
$id_to_update = $_GET['id'] ?? null;
if (!$id_to_update) {
    // Si no hay ID en la URL, redirigir al dashboard
    header("Location: dashboard.php");
    exit;
}

// 3. Cargar los datos del JSON y encontrar el pedido específico
$dataFile = "../config/json/pedidos_cafeteria.json";
$pedido = null;

if (file_exists($dataFile)) {
    $data = json_decode(file_get_contents($dataFile), true);
    if (is_array($data)) {
        foreach ($data as $item) {
            if ((string)$item['id'] === (string)$id_to_update) {
                $pedido = $item;
                break;
            }
        }
    }
}

if (!$pedido) {
    // Si el pedido no existe, mostrar un error o redirigir
    echo "Pedido no encontrado.";
    exit;
}

// 4. Los datos del pedido se usarán para rellenar el formulario (ej: $pedido['cliente'])
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Pedido #<?php echo htmlspecialchars($id_to_update); ?></title>
    <link rel="stylesheet" href="../CSS/register.css"> 
</head>
<body>
    <div class="dashboard">
        <h1>Actualizar Pedido</h1>
        <form id="updateform">
            <input type="hidden" name="id" id="id" value="<?php echo htmlspecialchars($pedido['id']); ?>">
            
            <label>cliente:
                <input type="text" name="cliente" id="cliente" required 
                       value="<?php echo htmlspecialchars($pedido['cliente'] ?? ''); ?>">
            </label>
            <label>producto:
                <input type="text" name="producto" id="producto" required 
                       value="<?php echo htmlspecialchars($pedido['producto'] ?? ''); ?>">
            </label>
            <label>cantidad:
                <input type="number" name="cantidad" id="cantidad" required 
                       value="<?php echo htmlspecialchars($pedido['cantidad'] ?? ''); ?>">
            </label>
            <label>precio_unitario:
                <input type="number" name="precio_unitario" id="precio_unitario" required 
                       value="<?php echo htmlspecialchars($pedido['precio_unitario'] ?? ''); ?>">
            </label>
            <label>total:
                <input type="number" name="total" id="total" required 
                       value="<?php echo htmlspecialchars($pedido['total'] ?? ''); ?>">
            </label>
            <label>estado:
                <input type="text" name="estado" id="estado" required 
                       value="<?php echo htmlspecialchars($pedido['estado'] ?? ''); ?>">
            </label>
            <button type="submit">Guardar Cambios</button>
        </form>
        <div id="msg"></div>
        <a href="dashboard.php" style="display: block; margin-top: 20px;">Volver al Dashboard</a>
    </div>

    <script>
        document.getElementById('updateform').onsubmit = function(e) {
            e.preventDefault();

            // Recoger todos los valores del formulario, incluyendo el ID
            const id = document.getElementById('id').value.trim();
            const cliente = document.getElementById('cliente').value.trim();
            const producto = document.getElementById('producto').value.trim();
            const cantidad = document.getElementById('cantidad').value.trim();
            const precio_unitario = document.getElementById('precio_unitario').value.trim();
            const total = document.getElementById('total').value.trim();
            const estado = document.getElementById('estado').value.trim();

            // Los datos a enviar (solo los campos que podrían haber cambiado)
            const updateData = { cliente, producto, cantidad, precio_unitario, total, estado };
            
            // La petición PUT requiere el ID en la URL de la API
            fetch(`../config/json/api.php?id=${encodeURIComponent(id)}`, {  
                method: "PUT",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(updateData)
            })
            .then(res => res.json())
            .then(res => {
                console.log("Respuesta del servidor:", res);  
                if (res.mensaje && res.mensaje.includes("Dato actualizado")) {
                    // Si es exitoso, mostrar mensaje y redirigir
                    document.getElementById('msg').innerHTML = 
                        "<span style='color:green;'>¡Pedido actualizado con éxito! Redirigiendo...</span>";
                    setTimeout(() => {
                         window.location.href = "dashboard.php";
                    }, 1500);
                } else {
                    // Mostrar mensaje de error de la API
                    const errorMessage = res.error || "Error desconocido al actualizar.";
                    document.getElementById('msg').innerHTML = 
                        `<span style='color:red;'>Error al actualizar: ${errorMessage}</span>`;
                }
            })
            .catch(err => {
                document.getElementById('msg').innerHTML = 
                    "<span style='color:red;'>Error en la conexión con el servidor.</span>";
                console.error("Error en fetch:", err);
            });
        };
    </script>
</body>
</html>