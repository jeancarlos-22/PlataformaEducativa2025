<?php
require_once 'auth.php';
require_role(['estudiante']);
require_once 'config.php';

// 🔹 Obtener id del estudiante actual
$username = $_SESSION['username'] ?? null;
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);
$estudiante_id = $usuario['id'] ?? 0;

// 🔹 Obtener todas las materias
$stmt = $pdo->query("SELECT * FROM materias");
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Obtener las materias en las que ya está inscrito el estudiante
$stmt = $pdo->prepare("SELECT id_materia FROM inscripciones WHERE id_estudiante = ?");
$stmt->execute([$estudiante_id]);
$inscritas = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materias Disponibles</title>
    <style>
        /* 🎨 Fondo general */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #001F3F, #005F99);
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* 🔹 Barra de navegación más pegada a la izquierda */
        nav {
            width: 100%;
            background: rgba(0,0,0,0.25);
            padding: 15px 20px; /* más pegado */
            backdrop-filter: blur(6px);
            display: flex;
            justify-content: flex-start; /* antes space-between */
            align-items: center;
            gap: 20px; /* espacio entre logo y menú */
            position: sticky;
            top: 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 1000;
        }

        nav .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #FFD700;
            letter-spacing: 1px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 10px;
            margin-left: 0; /* pegado al logo */
            padding: 0;
        }

        nav ul li a {
            color: #fff;
            font-size: 1rem;
            text-decoration: none;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 6px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* 🔹 Encabezado */
        header {
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(8px);
            padding: 25px 0;
            text-align: center;
            color: #FFD700;
            font-size: 2rem;
            letter-spacing: 1px;
            font-weight: 600;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        /* 🔹 Contenedor de tarjetas */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            padding-bottom: 50px;
        }

        /* 📘 Tarjeta individual */
        .materia {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: fadeInUp 0.6s ease forwards;
        }

        .materia:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        /* 📚 Imagen del logo */
        .materia img {
            width: 400px;
            height: 350px;
            object-fit: contain;
            margin-bottom: 18px;
            border-radius: 25px; /* ovalado */
            background: rgba(255, 255, 255, 0.18);
            padding: 5px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        h2 {
            color: #FFD700;
            margin-bottom: 10px;
            font-size: 1.4rem;
        }

        p {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #f1f1f1;
            margin-bottom: 10px;
        }

        /* 🎓 Botones */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #FFD700, #FFC107);
            color: #003D73;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn:hover {
            background: linear-gradient(135deg, #FFEA00, #FFB300);
            transform: scale(1.05);
        }

        /* Botón aula */
        .btn-aula {
            background: linear-gradient(135deg, #00E676, #00C853);
            color: white;
        }

        .btn-aula:hover {
            background: linear-gradient(135deg, #00FF8A, #00B84F);
        }

        /* Animación */
        @keyframes fadeInUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* 📱 Responsive avanzado */
        @media (max-width: 600px) {

            /* Oculta el menú */
            nav ul {
                display: none;
            }

            /* Logo centrado */
            nav {
                justify-content: center;
                padding: 12px;
            }

            header {
                font-size: 1.5rem;
                padding: 20px 0;
            }

            .materia img {
                width: 90%;
                height: auto;
            }

            .materia {
                padding: 18px;
            }
        }
    </style>
</head>
<body>

    <!-- ⭐ BARRA DE NAVEGACIÓN -->
    <nav>
        <div class="logo">Aula Virtual</div>
        <ul>
            <li><a href="estudiante.php">🏠 Inicio</a></li>
            <li><a href="ver_materias.php">📘 Materias</a></li>
            <li><a href="https://planeador.page.gd/" target="_blank" rel="noopener noreferrer">PLANEADOR</a></li>
            <li><a href="perfil.php">👤 Perfil</a></li>
            <li><a href="logout.php">🚪 Salir</a></li>
        </ul>
    </nav>

    <header>🎓 Materias Disponibles</header>

    <div class="container">
        <?php foreach ($materias as $m): ?>
            <div class="materia">
                <img src="<?= htmlspecialchars($m['logo']) ?>" alt="Logo de <?= htmlspecialchars($m['titulo']) ?>">
                <h2><?= htmlspecialchars($m['titulo']) ?></h2>
                <p><strong>👨‍🏫 Profesor:</strong> <?= htmlspecialchars($m['docente']) ?></p>
                <p><strong>🎯 Objetivo:</strong> <?= htmlspecialchars($m['objetivo']) ?></p>

                <?php if (in_array($m['id'], $inscritas)): ?>
                    <a href="aula_materia.php?id=<?= $m['id'] ?>" class="btn btn-aula">Entrar al Aula Virtual 🚪</a>
                <?php else: ?>
                    <a href="inscribirse.php?id=<?= $m['id'] ?>" class="btn">Inscribirme ➕</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>



