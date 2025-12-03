<?php
session_start();

$usersFile = __DIR__ . "/json/user.json"; // 

if (!file_exists($usersFile)) {
    die("Error: archivo de usuarios no encontrado.");
}

$usersData = file_get_contents($usersFile);
$users = json_decode($usersData, true);

if (!$users) {
    die("Error al leer usuarios.");
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$found = false;

foreach ($users as $user) {
    if ($user['username'] === $username && $user['password'] === $password) {
        // ✅ Guarda el nombre del usuario en la sesión
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $found = true;
        header("Location: ../pagina.php");
        exit;
    }
}

if (!$found) {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location.href='../login.php';</script>";
}
?>
