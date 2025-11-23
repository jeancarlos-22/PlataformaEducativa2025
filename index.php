<?php
require_once 'config.php';

// Si ya está logueado redirige según rol
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'] ?? 'estudiante';
    if ($role === 'admin') header('Location: admin.php');
    elseif ($role === 'profesor') header('Location: profesor.php');
    else header('Location: estudiante.php');
    exit;
}

$message = $_GET['msg'] ?? '';
$csrf = $_SESSION['csrf_token'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inicio de Sesión - Aula Virtual</title>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        animation: gradientBG 10s infinite alternate ease-in-out;
        background: linear-gradient(130deg, #002f6c, #00509d, #6a00f4);
        background-size: 300%;
        color: white;
        overflow: hidden;
        flex-direction: column;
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

    @keyframes gradientBG {
        0% { background-position: left; }
        100% { background-position: right; }
    }

    #clock {
        position: fixed;
        top: 10px;
        right: 15px;
        font-size: 15px;
        font-weight: bold;
        padding: 6px 10px;
        background: #00000055;
        border-radius: 6px;
        backdrop-filter: blur(4px);
    }

    .title {
        position: absolute;
        top: 7%;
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
        width: 330px;
        border-radius: 18px;
        text-align: center;
        box-shadow: 0 0 25px rgba(0,0,0,0.25);
        animation: fadeIn .8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        font-size: 22px;
        margin-bottom: 15px;
    }

    input {
        width: 90%;
        padding: 12px;
        margin: 7px 0;
        border-radius: 8px;
        border: 1px solid #b0c4de;
        font-size: 14px;
        outline: none;
        transition: .3s;
    }
    input:focus {
        border-color: #00eaff;
        box-shadow: 0 0 10px #00eaff;
    }

    button {
        width: 95%;
        padding: 12px;
        margin-top: 10px;
        background: linear-gradient(90deg, #00eaff, #007bb5);
        border: none;
        border-radius: 8px;
        font-weight: bold;
        color: #001f3d;
        cursor: pointer;
        transition: .3s;
        font-size: 16px;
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

    /* 📱 Ajustes responsivos para celulares */
    @media (max-width: 480px) {

        .card {
            width: 90%;
            padding: 20px;
        }

        .title {
            font-size: 26px;
            top: 5%;
        }

        input,
        button {
            width: 100%;
            font-size: 15px;
        }

        h2 {
            font-size: 20px;
        }

        #clock {
            font-size: 12px;
            right: 10px;
            top: 8px;
        }
    }

</style>
</head>

<body>

    <video autoplay muted loop id="bg-video">
        <source src="https://cdn.pixabay.com/video/2020/03/13/33632-398856307_large.mp4" type="video/mp4">
    </video>

    <div id="clock"></div>

    <div class="title">La Base del Conocimiento</div>

    <div class="card">

        <h2>Iniciar sesión</h2>

        <?php if ($message): ?>
            <p style="color:#00ffae; font-size:14px;"><?= e($message) ?></p>
        <?php endif; ?>

        <form action="login.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
            <input type="text" name="username" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>

        <br>

        <a href="register.php">Crear cuenta</a><br><br>

        <a href="terminos.php">Términos y Condiciones</a> |
        <a href="politicas.php">Políticas de Privacidad</a>

    </div>

    <footer>
        © 2025 | La Base del Conocimiento | Todos los derechos reservados
    </footer>

<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').innerText =
            now.toLocaleString('es-CO', { hour12: false });
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

</body>
</html>








