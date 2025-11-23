<?php
require_once 'auth.php';
require_role(['profesor']);
require_once 'config.php';

// Obtener lista de profesores registrados
try {
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE role = 'profesor'");
    $stmt->execute();
    $profesores = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener profesores: " . $e->getMessage());
}

// 🔹 Cargar automáticamente las imágenes de la carpeta "logo"
$logos = [];
$carpeta_logos = 'logo'; // ✅ Tu carpeta se llama "logo"
if (is_dir($carpeta_logos)) {
    $archivos = scandir($carpeta_logos);
    foreach ($archivos as $archivo) {
        if (preg_match('/\.(jpg|jpeg|png|gif|svg)$/i', $archivo)) {
            $logos[] = $archivo;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Materias</title>
    <style>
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
            background-color: rgba(0, 0, 0, 0.7);
            padding: 40px 60px;
            border-radius: 15px;
            text-align: center;
            max-width: 600px;
            width: 90%;
            margin: 120px auto 0 auto;
        }

        h1 {
            font-size: 2rem;
            margin-bottom: 25px;
            color: #FFD700;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            text-align: left;
        }

        label {
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            outline: none;
            background-color: #fff;
            font-size: 1rem;
            color: #003D73;
        }

        .btn-submit {
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: bold;
            color: #003D73;
            background-color: #FFD700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-submit:hover {
            background-color: #FFC107;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">La Base Del Conocimiento</div>
        <div class="nav-links">
            <a href="profesor.php">Inicio</a>
            <a href="#">Mi Perfil</a>
            
            <a href="usuariosregistrados.php">Usuarios registrados</a>
            <a href="registrar_materias.php">Registrar Materias</a>
            <a href="logout.php">Cerrar sesión 🔒</a>
        </div>
    </nav>

    <div class="container">
        <h1>Registrar Materia</h1>

        <form method="POST" action="guardar_materia.php">
            <div>
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Escribe el título de la materia" required>
            </div>

            <div>
                <label for="objetivo">Objetivo:</label>
                <textarea id="objetivo" name="objetivo" rows="3" placeholder="Describe el objetivo de la materia" required></textarea>
            </div>

            <div>
                <label for="producto">Producto:</label>
                <input type="text" id="producto" name="producto" placeholder="Especifica el producto final del curso" required>
            </div>

            <div>
                <label for="instrucciones">Instrucciones:</label>
                <textarea id="instrucciones" name="instrucciones" rows="6" placeholder="Escribe las instrucciones o pasos para el desarrollo de la materia" required></textarea>
            </div>

            <div>
                <label for="entrega">Entrega:</label>
                <input type="text" id="entrega" name="entrega" placeholder="Indica cómo se debe entregar la materia" required>
            </div>

            <!-- DOCENTE -->
            <div>
                <label for="docente">Docente que dicta la materia:</label>
                <select id="docente" name="docente" required>
                    <option value="">Selecciona un docente</option>
                    <?php foreach ($profesores as $prof): ?>
                        <option value="<?= htmlspecialchars($prof['name']) ?>">
                            <?= htmlspecialchars($prof['name']) ?> – <?= ucfirst(htmlspecialchars($prof['role'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- LOGO -->
            <div>
                <label for="logo">Logo o imagen de la materia:</label>
                <select id="logo" name="logo" required>
                    <option value="">Selecciona un logo</option>
                    <?php foreach ($logos as $logo): ?>
                        <option value="<?= htmlspecialchars($carpeta_logos . '/' . $logo) ?>">
                            <?= htmlspecialchars($logo) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">Guardar Materia</button>
        </form>
    </div>
</body>
</html>






