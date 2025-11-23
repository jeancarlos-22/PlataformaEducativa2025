<?php
require_once 'auth.php';
require_role(['profesor']);

/* --- CONEXIÓN A LA BASE DE DATOS --- */
$servername = "sql313.infinityfree.com";
$username = "if0_40239206";
$password = "Ur2AdqdhxWmI5k";
$dbname = "if0_40239206_aulavirtual2025";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

/* --- CAPTURA DE DATOS DEL FORMULARIO --- */
$titulo = $_POST['titulo'] ?? '';
$objetivo = $_POST['objetivo'] ?? '';
$producto = $_POST['producto'] ?? '';
$instrucciones = $_POST['instrucciones'] ?? '';
$entrega = $_POST['entrega'] ?? '';
$docente = $_POST['docente'] ?? '';
$logo = $_POST['logo'] ?? ''; // ruta del logo, ejemplo: "logo/espanol.png"

/* --- VALIDACIÓN OPCIONAL --- */
if (empty($titulo) || empty($objetivo) || empty($producto) || empty($instrucciones) || empty($entrega) || empty($docente) || empty($logo)) {
    $mensaje = "❌ Todos los campos son obligatorios.";
} else {
    /* --- INSERTAR EN LA BASE DE DATOS --- */
    $sql = "INSERT INTO materias (titulo, objetivo, producto, instrucciones, entrega, docente, logo) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $titulo, $objetivo, $producto, $instrucciones, $entrega, $docente, $logo);

    if ($stmt->execute()) {
        $mensaje = "✅ La materia <b>$titulo</b> se ha registrado correctamente con el docente <b>$docente</b>.";
    } else {
        $mensaje = "❌ Error al registrar la materia: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Materias</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #003D73, #00A8CC);
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
            text-align: center;
            max-width: 500px;
            width: 90%;
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            color: #FFD700;
            margin-bottom: 25px;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background-color: #FFD700;
            color: #003D73;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn:hover {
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
    <div class="container">
        <h1>Resultado del Registro</h1>
        <p><?= $mensaje ?></p>

        <a href="registrar_materias.php" class="btn">Registrar otra materia</a>
        <a href="profesor.php" class="btn" style="margin-left: 10px;">Volver al Panel</a>
    </div>
</body>
</html>

