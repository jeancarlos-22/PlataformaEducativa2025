<?php
include("config.php");

// Verificar si se recibió el ID
if (!isset($_GET['id'])) {
    die("ID de materia no especificado.");
}

$id = intval($_GET['id']);

// Obtener los datos actuales
$sql = "SELECT * FROM materias WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Materia no encontrada.");
}

$row = $result->fetch_assoc();

// Actualizar los datos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo']);
    $objetivo = trim($_POST['objetivo']);
    $producto = trim($_POST['producto']);
    $instrucciones = trim($_POST['instrucciones']);
    $entrega = trim($_POST['entrega']);

    $update = "UPDATE materias SET 
                titulo='$titulo', 
                objetivo='$objetivo', 
                producto='$producto', 
                instrucciones='$instrucciones', 
                entrega='$entrega'
                WHERE id=$id";

    if ($conn->query($update) === TRUE) {
        header("Location: ver_materias.php");
        exit();
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Materia</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #a8edea, #fed6e3);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        width: 90%;
        max-width: 600px;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }
    form label {
        display: block;
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
    }
    form input, form textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
    }
    button {
        width: 100%;
        background-color: #0078ff;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
        font-size: 15px;
    }
    button:hover {
        background-color: #005ecc;
    }
    a {
        display: block;
        text-align: center;
        margin-top: 10px;
        color: #0078ff;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
    <h2>✏️ Editar Materia</h2>
    <form method="POST">
        <label for="titulo">Título de la materia</label>
        <input type="text" id="titulo" name="titulo" placeholder="Título de la materia" value="<?= htmlspecialchars($row['titulo']) ?>" required>

        <label for="objetivo">Objetivo</label>
        <textarea id="objetivo" name="objetivo" rows="3" placeholder="Objetivo general o propósito de la materia" required><?= htmlspecialchars($row['objetivo']) ?></textarea>

        <label for="producto">Producto</label>
        <textarea id="producto" name="producto" rows="3" placeholder="Producto o resultado esperado" required><?= htmlspecialchars($row['producto']) ?></textarea>

        <label for="instrucciones">Instrucciones</label>
        <textarea id="instrucciones" name="instrucciones" rows="3" placeholder="Instrucciones o pasos a seguir" required><?= htmlspecialchars($row['instrucciones']) ?></textarea>

        <label for="entrega">Entrega</label>
        <input type="text" id="entrega" name="entrega" placeholder="Fecha o forma de entrega" value="<?= htmlspecialchars($row['entrega']) ?>" required>

        <button type="submit">💾 Guardar Cambios</button>
    </form>
    <a href="ver_materias.php">⬅️ Volver</a>
</div>
</body>
</html>


