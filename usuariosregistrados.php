<?php
require_once 'config.php'; // conexión + session

// Verificar permisos
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'profesor'])) {
    die("⚠️ No tienes permisos para ver esta página.");
}

// Eliminar usuario cuando se envía delete_id
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Evitar que elimine a un administrador (opcional)
    $role_check = $conn->query("SELECT role FROM users WHERE id = $delete_id")->fetch_assoc();
    
    if ($role_check['role'] === 'admin') {
        echo "<script>alert('❌ No puedes eliminar a un administrador');</script>";
    } else {
        $conn->query("DELETE FROM users WHERE id = $delete_id");
        echo "<script>alert('✅ Usuario eliminado correctamente'); window.location='usuariosregistrados.php';</script>";
        exit;
    }
}

// Traer todos los usuarios
$sql = "SELECT id, name, username, role, created_at FROM users ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usuarios Registrados</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #1c92d2, #f2fcfe);
        margin: 0;
        padding: 0;
    }
    h1 {
        text-align: center;
        color: #003d73;
        margin: 25px 0;
        font-size: 2em;
        text-shadow: 1px 1px 2px #aaa;
    }
    .search-container {
        text-align: center;
        margin-bottom: 20px;
    }
    input[type="text"] {
        padding: 10px;
        width: 280px;
        border-radius: 8px;
        border: 1px solid #007BFF;
        font-size: 1em;
    }
    table {
        width: 90%;
        max-width: 1000px;
        margin: auto;
        border-collapse: collapse;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 30px;
    }
    th, td {
        padding: 12px 11px;
        text-align: center;
    }
    th {
        background: #007BFF;
        color: #fff;
    }
    tr:nth-child(even) { background: #eef7ff; }
    tr:hover { background: #d6ecff; transition: 0.3s; }
    
    .btn-delete {
        background: #e63946;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
    .btn-delete:hover {
        background: #b21f2d;
    }
    .back {
        display: block;
        width: 150px;
        margin: auto;
        padding: 12px;
        background: #28a745;
        color: #fff;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
        border-radius: 8px;
    }
    .back:hover { background: #1e7e34; }
</style>
</head>
<body>

<h1>👥 Usuarios Registrados</h1>

<div class="search-container">
    <input type="text" id="searchInput" placeholder="🔍 Buscar usuario..." onkeyup="filterTable()">
</div>

<table id="usersTable">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Usuario</th>
    <th>Rol</th>
    <th>Fecha</th>
    <th>Acciones</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td>📝 <?= $row['name'] ?></td>
    <td>👤 <?= $row['username'] ?></td>
    <td>🎯 <?= $row['role'] ?></td>
    <td>📅 <?= $row['created_at'] ?></td>
    <td>
        <a class="btn-delete" href="?delete_id=<?= $row['id'] ?>"
           onclick="return confirm('⚠️ ¿Seguro que deseas eliminar este usuario?');">
           🗑 Eliminar
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<a href="profesor.php" class="back">⬅ Volver</a>

<script>
function filterTable() {
    let filter = document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll("#usersTable tr:not(:first-child)").forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
    });
}
</script>

</body>
</html>


