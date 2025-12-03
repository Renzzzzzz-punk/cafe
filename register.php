<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de paciente</title>
    <link rel="stylesheet" href="../CSS/register.css">
</head>
<body>
    <div class="dashboard">
        <h1>Registro de Cliente</h1>
        <form id="registerform">
            <label>cliente:
                <input type="text" name="cliente" id="cliente" required>
            </label>
            <label>producto:
                <input type="text" name="producto" id="producto" required>
            </label>
            <label>cantidad:
                <input type="number" name="cantidad" id="cantidad" required>
            </label>
            <label>precio_unitario:
                <input type="number" name="precio_unitario" id="precio_unitario" required>
            </label>
            <label>total:
                <input type="number" name="total" id="total" required>
            </label>
            <label>estado:
                <input type="text" name="estado" id="estado" required>
            </label>
            <button type="submit">Registrar</button>
        </form>
        <div id="msg"></div>
    </div>
   <script>
        document.getElementById('registerform').onsubmit = function(e) {
            e.preventDefault();

            // 1. Obtención de valores
            const cliente = document.getElementById('cliente').value.trim();
            const producto = document.getElementById('producto').value.trim();
            const cantidad = document.getElementById('cantidad').value.trim();
            // Convertimos a números para operaciones futuras (aunque tu API lo toma como string)
            const precio_unitario = parseFloat(document.getElementById('precio_unitario').value.trim());
            const total = parseFloat(document.getElementById('total').value.trim());
            const estado = document.getElementById('estado').value.trim();

            // 2. Envío de la petición
            fetch("../config/json/api.php", {  
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                // ¡CORRECCIÓN AQUÍ! Se quitó la 'action' y la 'cantidad' duplicada
                body: JSON.stringify({ cliente, producto, cantidad, precio_unitario, total, estado })
            })
            .then(res => res.json())
            .then(res => {
                console.log("Respuesta del servidor:", res);  
                if (res.dato && res.dato.id) { // Verificamos si la API devuelve el ID dentro de 'dato'
                    // Registro exitoso, redirigir al dashboard
                    window.location.href = "dashboard.php";
                } else {
                    // Muestra el mensaje de error que pueda venir de la API (ej: falta 'nombre')
                    const errorMessage = res.error || "Error desconocido al registrar el producto.";
                    document.getElementById('msg').innerHTML = 
                        `<span style='color:red;'>Error: ${errorMessage}</span>`;
                }
            })
            .catch(err => {
                document.getElementById('msg').innerHTML = 
                    "<span style='color:red;'>Error en la conexión con el servidor.</span>";
                console.error("Error en fetch:", err);
            });
        };
    </script>