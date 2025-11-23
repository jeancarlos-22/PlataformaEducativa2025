<?php
// auth.php - protección simple por rol
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_role($roles = []) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php?msg=" . urlencode("Inicia sesión primero"));
        exit;
    }
    if (!empty($roles) && !in_array($_SESSION['role'], $roles)) {
        header("Location: no_autorizado.php");
        exit;
    }
}
