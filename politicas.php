<?php
// privacy.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Políticas de Privacidad - Aula Virtual</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Arial', sans-serif;
        background: linear-gradient(135deg, #003D73, #00A8CC);
        color: #fff;
        min-height: 100vh;
    }

    nav {
        width: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        padding: 15px 30px;
        display: flex;
        justify-content: center;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }
    nav .logo { font-size: 1.8rem; font-weight: bold; color: #FFD700; text-shadow: 1px 1px 4px rgba(0,0,0,0.5); }

    .container {
        background-color: rgba(0,0,0,0.7);
        margin: 180px auto 50px auto;
        padding: 50px 60px;
        border-radius: 15px;
        max-width: 900px;
        animation: fadeIn 1s ease-in-out;
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        text-align: center;
    }

    /* Logo con efecto glow */
    .logo-aula {
        display: block;
        margin: 0 auto 30px auto;
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #FFD700;
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.7), 0 0 40px rgba(255, 215, 0, 0.5);
        animation: glow 2s infinite alternate;
    }
    @keyframes glow {
        from { box-shadow: 0 0 20px rgba(255, 215, 0, 0.7), 0 0 40px rgba(255, 215, 0, 0.5); }
        to { box-shadow: 0 0 40px rgba(255, 215, 0, 1), 0 0 60px rgba(255, 215, 0, 0.7); }
    }

    h1 { color: #FFD700; margin-bottom: 25px; text-shadow: 2px 2px 5px rgba(0,0,0,0.5); }
    h2 {
        margin-top: 25px;
        margin-bottom: 15px;
        color: #00FFC6;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    h2:hover { color: #FFD700; }

    p, li { margin-bottom: 15px; line-height: 1.6; text-align: left; }
    ul { margin-left: 20px; margin-bottom: 20px; }

    .section-content { display: none; }
    .active { display: block; }

    @keyframes fadeIn { from {opacity: 0; transform: translateY(-20px);} to {opacity: 1; transform: translateY(0);} }

    /* BOTÓN VOLVER */
    .back-btn {
        margin-top: 40px;
        display: inline-block;
        padding: 14px 28px;
        background-color: #FFD700;
        color: #000;
        font-weight: bold;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 0 10px rgba(255,255,0,0.7);
    }
    .back-btn:hover {
        background-color: #fff;
        box-shadow: 0 0 16px rgba(255,255,255,0.9);
    }
</style>
</head>
<body>

<nav>
    <div class="logo">Aula Virtual</div>
</nav>

<div class="container">
    <!-- Logo Aula Virtual -->
    <img src="logo/terminos.jpeg" alt="Logo Aula Virtual" class="logo-aula">

    <h1>Políticas de Privacidad</h1>
    <p>Por favor, lea atentamente nuestras políticas de privacidad para entender cómo manejamos su información personal.</p>

    <?php
    $policies = [
        "1. Información que recopilamos" => "Recopilamos información personal que usted proporciona al registrarse, como nombre, correo electrónico y datos académicos.",
        "2. Uso de la información" => "La información se utiliza únicamente para fines educativos, administración de materias y comunicación institucional.",
        "3. Protección de datos" => "Aplicamos medidas de seguridad técnicas y administrativas para proteger su información de accesos no autorizados.",
        "4. Compartir información" => "No compartimos su información personal con terceros sin su consentimiento, salvo por requerimiento legal.",
        "5. Cookies y tecnologías similares" => "Utilizamos cookies para mejorar la experiencia de usuario y personalizar contenidos, sin recopilar información sensible.",
        "6. Derechos del usuario" => "Usted puede acceder, rectificar, actualizar y eliminar sus datos personales conforme a la normativa vigente.",
        "7. Retención de datos" => "Los datos se conservan mientras la cuenta esté activa y según las necesidades legales o administrativas.",
        "8. Cambios en la política" => "Podemos actualizar nuestras políticas de privacidad en cualquier momento, siendo responsabilidad del usuario revisarlas.",
        "9. Contacto" => "Para consultas sobre privacidad, puede contactarnos mediante los canales oficiales de la institución.",
        "10. Legislación aplicable" => "Estas políticas se rigen por las leyes de Colombia y cualquier disputa será resuelta por tribunales competentes."
    ];
    ?>

    <?php foreach ($policies as $title => $content): ?>
        <h2><?= $title ?></h2>
        <div class="section-content">
            <p><?= $content ?></p>
        </div>
    <?php endforeach; ?>

    <!-- 🔹 BOTÓN VOLVER -->
    <a href="javascript:history.back()" class="back-btn">Volver</a>

</div>

<script>
    const headings = document.querySelectorAll('.container h2');
    headings.forEach(h => {
        h.addEventListener('click', () => {
            const content = h.nextElementSibling;
            content.classList.toggle('active');
        });
    });
</script>

</body>
</html>

