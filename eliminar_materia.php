<?php
require_once 'config.php';
require_once 'auth.php';
require_role(['profesor']); // Solo los profesores pueden eliminar materias

// Verificar que el ID fue enviado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID de materia no proporcionado.");
}

$materia_id = intval($_GET['id']);

try {
    // Buscar la materia por ID
    $stmt = $pdo->prepare("SELECT id, titulo FROM materias WHERE id = ?");
    $stmt->execute([$materia_id]);
    $materia = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$materia) {
        die("❌ Materia no encontrada.");
    }

    // Eliminar la materia
    $delete = $pdo->prepare("DELETE FROM materias WHERE id = ?");
    if ($delete->execute([$materia_id])) {
        echo "
        <script>
            alert('✅ La materia \"{$materia['titulo']}\" fue eliminada correctamente.');
            window.location.href = 'ver_materias.php';
        </script>";
    } else {
        echo "
        <script>
            alert('❌ Error al eliminar la materia.');
            window.location.href = 'ver_materias.php';
        </script>";
    }

} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>


