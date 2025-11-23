<?php
require_once 'auth.php';
require_role(['admin']);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Admin</title></head>
<body>
    <h1>Panel administrador</h1>
    <p>Bienvenido, <?= e($_SESSION['username'] ?? ''); ?></p>
    <p><a href="logout.php">Cerrar sesión</a></p>
    <p><a href="users_list.php">Ver usuarios (ejemplo)</a></p>
</body>
</html>
