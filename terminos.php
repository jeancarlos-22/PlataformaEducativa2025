<?php
// terms.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Términos y Condiciones - Aula Virtual</title>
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

    /* Logo con efectos */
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
</style>
</head>
<body>

<nav>
    <div class="logo">Aula Virtual</div>
</nav>

<div class="container">
    <!-- Logo Aula Virtual -->
    <img src="logo/terminos.jpeg" alt="Logo Aula Virtual" class="logo-aula">

    <h1>Términos y Condiciones del Aula Virtual</h1>
    <p>Por favor, lea atentamente los términos de uso de nuestra Aula Virtual antes de continuar.</p>

    <?php
    $terms = [
        "1. Objeto de la plataforma" => "La plataforma Aula Virtual 'La Base del Conocimiento' permite a los estudiantes acceder a materias, recursos educativos y actividades académicas de forma virtual.",
        "2. Registro y uso de cuenta" => "El usuario debe registrarse proporcionando información veraz. La cuenta es personal, intransferible y su contraseña no debe compartirse.",
        "3. Inscripción en materias" => "Solo los estudiantes registrados pueden inscribirse en materias. Cada inscripción es única y valida el acceso al contenido de la materia.",
        "4. Contenido educativo" => "Todo el contenido publicado en la plataforma es propiedad de la institución o de sus autores. Se permite únicamente para fines educativos y personales.",
        "5. Privacidad y seguridad" => "La plataforma protege la información personal de los usuarios según la normativa vigente. No se comparte información sin autorización.",
        "6. Conducta del usuario" => "El usuario debe respetar a docentes y compañeros, no publicar contenido ofensivo o ilegal y usar la plataforma solo con fines educativos.",
        "7. Limitación de responsabilidad" => "La plataforma no garantiza disponibilidad continua y no se responsabiliza por pérdidas de información o daños derivados del uso.",
        "8. Terminación de cuenta" => "La administración puede suspender cuentas que incumplan estos términos, proporcionen información falsa o hagan uso indebido de los servicios.",
        "9. Modificaciones" => "Estos términos pueden actualizarse en cualquier momento, siendo responsabilidad del usuario revisar las actualizaciones.",
        "10. Legislación aplicable" => "Estos términos se rigen por las leyes de Colombia. Cualquier conflicto será resuelto por tribunales competentes."
    ];
    ?>

    <?php foreach ($terms as $title => $content): ?>
        <h2><?= $title ?></h2>
        <div class="section-content">
            <p><?= $content ?></p>
        </div>
    <?php endforeach; ?>

    <!-- 🔹 BOTÓN VOLVER (AGREGADO) -->
    <div style="text-align:center; margin-top: 40px;">
        <a href="index.php" 
           style="padding: 12px 25px; 
                  background: #FFD700; 
                  color: #003D73; 
                  text-decoration: none; 
                  font-weight: bold; 
                  border-radius: 8px; 
                  font-size: 1.1rem;
                  box-shadow: 0 4px 10px rgba(0,0,0,0.3);
                  transition: 0.3s;">
           ⬅ Volver
        </a>
    </div>
    <!-- 🔹 FIN BOTÓN VOLVER -->

</div>

<script>
    // Secciones desplegables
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


