<?php
require_once 'auth.php';
require_role(['estudiante']);
require_once 'config.php';

// 🔹 Obtener datos del estudiante actual
$username = $_SESSION['username'];

$stmt = $pdo->prepare("SELECT username, name, role FROM users WHERE username = ?");
$stmt->execute([$username]);
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$estudiante) {
    die("Error: Estudiante no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil del Estudiante</title>
<style>
    body {
        font-family: 'Arial', sans-serif;
        background: linear-gradient(135deg, #003D73, #00A8CC);
        color: #fff;
        min-height: 100vh;
        margin: 0;
        padding-top: 80px;
    }
    nav {
        width: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }
    nav .logo {
        font-size: 1.5rem;
        font-weight: bold;
        color: #FFD700;
    }
    nav .nav-links a {
        margin-left: 20px;
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    nav .nav-links a:hover {
        color: #FFD700;
    }
    .container {
        max-width: 500px;
        width: 90%;
        margin: 0 auto;
        background: rgba(0,0,0,0.7);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        text-align: center;
    }
    h1 {
        color: #FFD700;
        margin-bottom: 20px;
    }
    p {
        font-size: 1.2rem;
        margin: 10px 0;
    }
</style>
</head>
<body>

<nav>
    <div class="logo">La Base Del Conocimiento</div>
    <div class="nav-links">
        <a href="estudiante.php">Inicio</a>
        <a href="perfilestudiante.php">Mi Perfil</a>
        <a href="logout.php">Cerrar sesión 🔒</a>
    </div>
</nav>

<div class="container">
    <h1>👤 Perfil del Estudiante</h1>
    <p><strong>Nombre:</strong> <?= htmlspecialchars($estudiante['name']) ?></p>
    <p><strong>Usuario:</strong> <?= htmlspecialchars($estudiante['username']) ?></p>
    <p><strong>Rol:</strong> <?= htmlspecialchars($estudiante['role']) ?></p>
</div>

</body>
</html>


