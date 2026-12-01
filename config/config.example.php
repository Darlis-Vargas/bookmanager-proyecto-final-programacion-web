<?php
/**
 * Plantilla de configuración de la base de datos.
 * Define los parámetros de conexión requeridos por config.php.
 */

return [
    'host'    => '127.0.0.1',   // Servidor MySQL
    'dbname'  => 'dblibreria',  // Base de datos
    'user'    => 'root',        // Usuario
    'pass'    => '',            // Contraseña
    'charset' => 'utf8mb4',     // Codificación de caracteres
  'base_url' => '/bookmanager/',  // Ruta base de la aplicación
];