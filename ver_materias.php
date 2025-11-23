<?php
// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos
include("config.php");

// ---------- OBTENER ROL DEL USUARIO ----------
$username = $_SESSION['username'] ?? null;

$stmtUser = $conn->prepare("SELECT id, role FROM users WHERE username = ?");
$stmtUser->bind_param("s", $username);
$stmtUser->execute();
$user = $stmtUser->get_result()->fetch_assoc();

$usuario_id = $user['id'] ?? 0;
$rol = $user['role'] ?? '';

// ---------- CONSULTA SEGÚN EL ROL ----------
if ($rol === "profesor") {
    $sql = "SELECT * FROM materias ORDER BY id DESC";
} else {
    $sql = "
        SELECT m.*
        FROM materias m
        INNER JOIN inscripciones i ON m.id = i.id_materia
        WHERE i.id_estudiante = $usuario_id
        ORDER BY m.id DESC
    ";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Materias Registradas</title>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #6EE2F5, #6454F0);
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        backdrop-filter: blur(4px);
    }

    .container {
        width: 100%;
        max-width: 1050px;
        background: rgba(255, 255, 255, 0.15);
        padding:72px;
        border-radius: 40px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.25);
        backdrop-filter: blur(14px);
        color: #fff;
        animation: fadeIn 0.9s ease;
    }

    h1 {
        text-align: center;
        font-size: 34px;
        margin-bottom: 25px;
        font-weight: 700;
        text-shadow: 0 3px 6px rgba(0,0,0,0.25);
    }

    .btn {
        display: inline-block;
        padding: 12px 22px;
        margin-right: 10px;
        background: linear-gradient(135deg, #00c6ff, #0072ff);
        color: white;
        font-weight: 600;
        border-radius: 12px;
        text-decoration: none;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.3);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
        border-radius: 20px;
        overflow: hidden;
        background: rgba(255,255,255,0.07);
        backdrop-filter: blur(10px);
        color: #fff;
    }

    th {
        background: rgba(0,0,0,0.3);
        padding: 14px;
        text-align: left;
        font-weight: 600;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid rgba(255,255,255,0.15);
    }

    tr:hover {
        background: rgba(255,255,255,0.12);
        transition: 0.3s;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .action-buttons a {
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: transform 0.15s ease, box-shadow 0.25s ease;
    }

    .btn-edit {
        background: linear-gradient(135deg, #4cd964, #28a745);
        color: white;
    }

    .btn-edit:hover {
        transform: scale(1.05);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff6b6b, #dc3545);
        color: white;
    }

    .btn-delete:hover {
        transform: scale(1.05);
    }

    .btn-aula {
        background: linear-gradient(135deg, #17a2b8, #5ac8fa);
        color: white;
    }

    .btn-aula:hover {
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }

    /* Ajuste responsive */
    @media(max-width: 768px) {
        table, tr, td, th {
            font-size: 13px;
        }
        .btn {
            margin-bottom: 10px;
            display: block;
            width: fit-content;
        }
    }
</style>
</head>

<body>
<div class="container">

    <?php if ($rol === "profesor"): ?>
        <a href="registrar_materias.php" class="btn">➕ Registrar materia</a>
        <a href="profesor.php" class="btn">🏠 Inicio</a>
    <?php else: ?>
        <a href="estudiante.php" class="btn">🏠 Inicio</a>
    <?php endif; ?>

    <h1>📚 Materias Registradas</h1>

    <?php
    if ($result && $result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Título</th>
                <th>Objetivo</th>
                <th>Producto</th>
                <th>Instrucciones</th>
                <th>Entrega</th>";

        if ($rol === "profesor") {
            echo "<th>Acciones</th>";
        }

        echo "</tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['titulo']."</td>
                    <td>".$row['objetivo']."</td>
                    <td>".$row['producto']."</td>
                    <td>".$row['instrucciones']."</td>
                    <td>".$row['entrega']."</td>";

            if ($rol === "profesor") {
                echo "<td>
                        <div class='action-buttons'>
                            <a href='editar_materia.php?id=".$row['id']."' class='btn-edit'>✏️ Editar</a>
                            <a href='eliminar_materia.php?id=".$row['id']."' class='btn-delete'
                                onclick='return confirm(\"¿Seguro que deseas eliminar esta materia?\")'>🗑️ Eliminar</a>
                            <a href='aula_materia.php?id=".$row['id']."' class='btn-aula'>🏫 Aula</a>
                        </div>
                      </td>";
            }

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p style='text-align:center; font-size:18px; padding:20px;'>❌ No hay materias registradas aún.</p>";
    }

    $conn->close();
    ?>
</div>
</body>
</html>





