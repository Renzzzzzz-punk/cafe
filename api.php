<?php
// Este es el código de la API RESTful.
header("Content-Type: application/json");
$method = $_SERVER['REQUEST_METHOD'];
$dataFile = 'pedidos_cafeteria.json'; // Asegúrate de que esta ruta sea correcta

$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

function saveData($dataFile, $data) {
    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
}

switch ($method) {

    case 'GET':
        // Lógica de GET (sin cambios)
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            foreach ($data as $item) {
                if ($item['id'] == $id) {
                    echo json_encode($item);
                    exit;
                }
            }
            http_response_code(404);
            echo json_encode(["error" => "Dato no encontrado"]);
        } else {
            echo json_encode($data);
        }
        break;

    // ... código anterior de la API ...

    case 'POST':
        $input = json_decode(file_get_contents("php://input"), true);
        
        // Validamos usando 'cliente' (ya corregido)
        if (!$input || !isset($input['cliente'])) { 
            http_response_code(400);
            echo json_encode(["error" => "Datos inválidos. Falta la clave 'cliente'."]);
            exit;
        }
        
        // ------------------------------------------------------------------
        // LÓGICA DE CORRECCIÓN: GENERAR ID NUMÉRICO SECUENCIAL
        // ------------------------------------------------------------------
        
        $lastId = 0;
        
        // Recorre todos los datos para encontrar el ID numérico más alto.
        foreach ($data as $item) {
            // Se usa is_numeric() y (int) para convertir los IDs antiguos (1, 2, etc.)
            // y evitar errores con los IDs largos alfanuméricos existentes (68e88bd1b6ed).
            // Si el ID no es numérico, lo ignoramos para no interrumpir la secuencia.
            if (is_numeric($item['id'])) {
                 $currentId = (int)$item['id'];
                 if ($currentId > $lastId) {
                     $lastId = $currentId;
                 }
            }
        }
        
        // El nuevo ID es el último ID numérico + 1
        $newId = $lastId + 1;
        
        // Convertimos el ID a string para mantener la consistencia con tu estructura JSON
        $input['id'] = (string)$newId;
        
        // ------------------------------------------------------------------
        
        $data[] = $input;
        saveData($dataFile, $data);
        
        echo json_encode(["mensaje" => "Dato guardado", "dato" => $input]);
        break;

// ... resto del código de la API ...

   case 'PUT':
        parse_str($_SERVER['QUERY_STRING'], $query);
        // El ID debe venir en la URL: api.php?id=11
        if (!isset($query['id'])) {
            http_response_code(400);
            echo json_encode(["error" => "ID requerido en la URL"]);
            exit;
        }
        $id = $query['id'];
        $input = json_decode(file_get_contents("php://input"), true);
        $updated = false;

        foreach ($data as &$item) {
            if ((string)$item['id'] === (string)$id) {
                // array_merge mezcla los nuevos datos con los viejos, actualizando solo lo enviado
                $item = array_merge($item, $input);
                $updated = true;
                break;
            }
        }
        
        if ($updated) {
            saveData($dataFile, $data);
            echo json_encode(["mensaje" => "Dato actualizado"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Dato no encontrado"]);
        }
        break;
    case 'DELETE':
        // Lógica de DELETE (corregida para leer el cuerpo JSON)
        $input = json_decode(file_get_contents("php://input"), true); 
        $id = $input['id'] ?? null;
        
        if (!$id) {
             parse_str($_SERVER['QUERY_STRING'], $query);
             $id = $query['id'] ?? null;
        }
        
        if (!$id) {
            http_response_code(400);
            echo json_encode(["error" => "ID requerido para eliminar"]);
            exit;
        }
        
        $found = false;
        foreach ($data as $index => $item) {
            if ($item['id'] == $id) {
                array_splice($data, $index, 1);
                $found = true;
                break;
            }
        }
        if ($found) {
            saveData($dataFile, $data);
            echo json_encode(["mensaje" => "Dato eliminado"]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Dato no encontrado"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método no permitido"]);
        break;
}