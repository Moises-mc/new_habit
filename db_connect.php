<?php
// Credenciales de la Base de Datos
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Usuario por defecto de XAMPP
define('DB_PASSWORD', '');     // Contraseña por defecto de XAMPP (vacía)
define('DB_NAME', 'raices_futuro');

/* Conexión a la base de datos MySQL */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if($link === false){
    die("ERROR: No se pudo conectar a la base de datos. " . mysqli_connect_error());
}
?>