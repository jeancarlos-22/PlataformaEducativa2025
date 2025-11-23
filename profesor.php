<?php
require_once 'auth.php';
require_role(['profesor']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Profesor</title>
    <style>
        /* 🔹 Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #003D73, #00A8CC);
            color: #fff;
            min-height: 100vh;
        }

        /* 🔹 Barra de navegación */
        nav {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.85);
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
            font-size: 1.6rem;
            font-weight: bold;
            color: #FFD700;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
        }

        nav .nav-links {
            display: flex;
            align-items: center;
            position: relative;
        }

        nav .nav-links a {
            margin-left: 18px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        nav .nav-links a:hover {
            color: #FFD700;
        }

        /* 🔹 Dropdown */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: rgba(0,0,0,0.9);
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
            border-radius: 8px;
            top: 40px;
            left: 0;
            z-index: 2000;
        }

        .dropdown-content.show {
            display: block;
        }

        .dropdown-content a {
            color: #fff;
            padding: 10px 15px;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
        }

        .dropdown-content a:hover {
            background-color: #003D73;
            color: #FFD700;
        }

        /* 🔹 Contenedor */
        .container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 40px 60px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            max-width: 450px;
            width: 90%;
            margin: 120px auto;
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 20px;
            color: #FFD700;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }

        p {
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .btn-logout {
            display: inline-block;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: bold;
            color: #003D73;
            background-color: #FFD700;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            margin-left: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-logout:hover {
            background-color: #FFC107;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

    </style>
</head>
<body>
    <nav>
        <div class="logo">La Base del Conocimiento</div>
        <div class="nav-links">
            <a href="profesor.php">Inicio</a>
            <a href="perfil.php">Mi Perfil</a>
            
            

            

            <a href="usuariosregistrados.php" class="btn-logout">Usuarios registrados</a>
            <a href="registrar_materias.php" class="btn-logout">Registrar Materias</a>
            <a href="ver_materias.php" class="btn-logout">Ver Materias</a>
            <a href="logout.php" class="btn-logout">Cerrar sesión 🔒</a>
        </div>
    </nav>

    <div class="container">
        <h1>Panel Profesor</h1>
        <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Profesor'); ?></strong></p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('aulas-btn');
            const menu = document.getElementById('aulas-menu');

            btn.addEventListener('click', (e) => {
                e.preventDefault();
                menu.classList.toggle('show');
            });

            document.addEventListener('click', (e) => {
                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>




