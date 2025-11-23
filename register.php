<?php
// Mostrar errores PHP para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

// Inicializar variables por seguridad
$errors = $errors ?? [];
$success = $success ?? '';
$rolesPermitidos = ['estudiante', 'profesor'];
$csrf = $_SESSION['csrf_token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $csrf) {
        $errors[] = "Token de seguridad inválido.";
    } else {
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = strtolower(trim($_POST['role'] ?? 'estudiante'));

        if ($name === '' || $username === '' || $password === '') {
            $errors[] = "Todos los campos obligatorios deben llenarse.";
        } elseif (!in_array($role, $rolesPermitidos)) {
            $errors[] = "Rol inválido.";
        } elseif (strlen($password) < 6) {
            $errors[] = "La contraseña debe tener al menos 6 caracteres.";
        } else {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, username, password, role) 
                                       VALUES (:name, :username, :password, :role)");
                $stmt->execute([
                    ':name' => $name,
                    ':username' => $username,
                    ':password' => $hash,
                    ':role' => $role
                ]);
                $success = "🎉 Cuenta creada con éxito. Ya puedes iniciar sesión.";
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $errors[] = "El nombre de usuario ya existe.";
                } else {
                    $errors[] = "Error en la base de datos: " . $e->getMessage();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro - Aula Virtual</title>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: linear-gradient(130deg, #002f6c, #00509d, #6a00f4);
        background-size: 300%;
        animation: gradientBG 10s infinite alternate ease-in-out;
        color: white;
        overflow: hidden;
    }
    @keyframes gradientBG {
        0% { background-position: left; }
        100% { background-position: right; }
    }

    /* 🎥 Video de fondo */
    #bg-video {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -1;
        opacity: 0.25;
    }

    .title {
        position: absolute;
        top: 4%;
        width: 100%;
        text-align: center;
        font-size: 38px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 3px;
        background: linear-gradient(90deg, #00eaff, #7afcff, #00b7ff);
        background-size: 300% 300%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: neonMove 4s infinite alternate ease-in-out, float 3s infinite ease-in-out;
        text-shadow: 0 0 18px rgba(0, 238, 255, .6);
    }
    @keyframes neonMove {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-8px) scale(1.05); }
    }

    .card {
        background: #ffffff15;
        backdrop-filter: blur(10px);
        padding: 25px;
        width: 350px;
        border-radius: 18px;
        text-align: center;
        margin-top: 120px;
        box-shadow: 0 0 25px rgba(0,0,0,0.25);
        animation: fadeIn .8s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    input, select {
        width: 90%;
        padding: 12px;
        margin: 7px 0;
        border-radius: 8px;
        border: 1px solid #b0c4de;
        font-size: 14px;
        outline: none;
        transition: .3s;
    }
    input:focus, select:focus {
        border-color: #00eaff;
        box-shadow: 0 0 10px #00eaff;
    }

    button {
        width: 95%;
        padding: 12px;
        background: linear-gradient(90deg, #00eaff, #007bb5);
        border: none;
        border-radius: 8px;
        font-weight: bold;
        color: #001f3d;
        cursor: pointer;
        transition: .3s;
        font-size: 16px;
        margin-top: 10px;
    }
    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 12px #00eaff;
    }

    a {
        color: #84e6ff;
        text-decoration: none;
        font-size: 13px;
    }
    a:hover {
        text-decoration: underline;
    }

    footer {
        position: absolute;
        bottom: 10px;
        width: 100%;
        text-align: center;
        font-size: 12px;
        color: #e3f2fd;
    }
</style>
</head>

<body>

<!-- 🎥 Video de fondo agregado -->
<video autoplay muted loop id="bg-video">
  <source src="https://cdn.pixabay.com/video/2017/07/23/10822-226624975_large.mp4" type="video/mp4">
</video>

<div class="title">La Base del Conocimiento</div>

<div class="card">
    <h2>Crear cuenta</h2>

    <?php foreach ($errors as $err): ?>
        <p style="color:#ff6b6b; font-size:14px;"><?= e($err) ?></p>
    <?php endforeach; ?>

    <?php if ($success): ?>
        <p style="color:#00ffae; font-size:14px;"><?= e($success) ?></p>
        <div style="margin-top: 12px; font-size:14px; background:#ffffff25;
                    padding:12px; border-radius:10px; border: 1px solid rgba(255,255,255,0.25);
                    text-align:left; color:white;">
            <strong>👋 ¡Hola, <?= e($name) ?>!</strong><br><br>
            🔹 Ya formas parte de <strong>La Base del Conocimiento</strong> 🚀<br><br>
            Aquí tienes tus datos de acceso:<br><br>
            • <strong>Usuario:</strong> <span id="userCopy"><?= e($username) ?></span><br>
            • <strong>Contraseña:</strong> <span id="passCopy"><?= e($password) ?></span><br><br>

            <button id="copyBtn" title="Copiar datos"
                style="cursor:pointer; padding:7px 10px; border:none; width:100%;
                       background:#00eaff; color:#001f3d; border-radius:6px;
                       font-weight:bold; display:flex; align-items:center; justify-content:center;">
                📋 Copiar datos de acceso
            </button>

            <button onclick="window.location.href='index.php'" 
                style="cursor:pointer; padding:7px 10px; border:none; width:100%;
                       background:#00b7ff; color:#001f3d; border-radius:6px;
                       font-weight:bold; margin-top:8px;">
                ➡️ Iniciar sesión
            </button>
        </div>

        <script>
        document.getElementById('copyBtn').addEventListener('click', function() {
            const user = document.getElementById('userCopy').innerText;
            const pass = document.getElementById('passCopy').innerText;
            const text = "Usuario: " + user + " | Contraseña: " + pass;

            navigator.clipboard.writeText(text)
                .then(() => alert("✅ Datos copiados correctamente"))
                .catch(() => alert("❌ No se pudo copiar, inténtalo de nuevo"));
        });
        </script>

    <?php else: ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <input type="text" name="name" placeholder="Nombre completo" required>
            <input type="text" name="username" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>

            <select name="role">
                <option value="estudiante">Estudiante</option>
                <option value="profesor">Profesor</option>
            </select>

            <button type="submit">Registrar</button>
        </form>
        <br>
        <a href="index.php">Volver al inicio</a>
    <?php endif; ?>
</div>

<footer>
    © 2025 | La Base del Conocimiento | Todos los derechos reservados
</footer>

</body>
</html>

