<?php
require_once 'config.php';

echo "<h2>🔍 Probando conexión con la base de datos...</h2>";

if ($conn->ping()) {
    echo "<p style='color:green;'>✅ Conexión exitosa a MySQL</p>";
} else {
    echo "<p style='color:red;'>❌ Error en la conexión</p>";
}
