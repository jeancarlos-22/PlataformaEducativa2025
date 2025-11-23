<?php
require_once 'auth.php';
require_role(['profesor', 'estudiante']);
require_once 'config.php';

// Obtener el username de la sesión
$username = $_SESSION['username'] ?? null;

// Consultar datos del usuario
$stmt = $pdo->prepare("SELECT id, username, name, role FROM users WHERE username = ?");
$stmt->execute([$username]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("❌ Error: No se encontraron los datos del usuario.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil del Usuario</title>

<style>
    body {
        font-family: 'Poppins', Arial, sans-serif;
        background: linear-gradient(135deg, #4b6cb7, #182848);
        margin: 0;
        padding: 40px 15px;
        color: #fff;
    }

    .perfil-container {
        max-width: 450px;
        margin: auto;
        background: rgba(255, 255, 255, 0.12);
        padding: 30px;
        border-radius: 18px;
        backdrop-filter: blur(12px);
        box-shadow: 0 0 20px rgba(0,0,0,0.4);
        text-align: center;
    }

    .perfil-container:hover {
        transform: scale(1.01);
        transition: 0.3s ease-in-out;
    }

    .foto-perfil {
        width: 120px;
        height: 120px;
        background: #ffffff33;
        border-radius: 50%;
        margin: auto;
        margin-bottom: 18px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 50px;
        font-weight: bold;
        color: white;
        border: 3px solid #ffffff55;
        backdrop-filter: blur(6px);
    }

    h2 {
        margin-bottom: 25px;
        font-size: 28px;
        color: #fff;
        letter-spacing: 1px;
    }

    .dato {
        background: rgba(255,255,255,0.15);
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 12px;
        font-size: 17px;
        text-align: left;
        color: #fff;
    }

    .dato span {
        font-weight: bold;
    }

    .btn-volver {
        display: block;
        text-align: center;
        margin-top: 25px;
        padding: 12px;
        background: #00aaff;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-size: 17px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-volver:hover {
        background: #0088cc;
    }
</style>

</head>
<body>

<div class="perfil-container">

    <!-- Foto circular usando inicial -->
    <div class="foto-perfil">
        <?php echo strtoupper(substr($usuario["name"], 0, 1)); ?>
    </div>

    <h2>Perfil del Usuario</h2>

    <div class="dato"><span>Nombre de usuario:</span> <?php echo htmlspecialchars($usuario['username']); ?></div>
    <div class="dato"><span>Nombre completo:</span> <?php echo htmlspecialchars($usuario['name']); ?></div>
    <div class="dato"><span>Rol:</span> <?php echo htmlspecialchars($usuario['role']); ?></div>

    <a class="btn-volver" href="index.php">⬅ Volver al inicio</a>
</div>

</body>
</html>

