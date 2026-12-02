<?php
/**
 * Clase Database: gestiona la conexión a MySQL mediante PDO.
 */

class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $pass;
    private string $charset;
    private ?PDO $conexion = null;

    public function __construct()
    {
        $config = require __DIR__ . '/config.php';

        $this->host    = $config['host'];
        $this->dbname  = $config['dbname'];
        $this->user    = $config['user'];
        $this->pass    = $config['pass'];
        $this->charset = $config['charset'];
    }

    // Devuelve la conexión PDO, creándola solo la primera vez
    public function getConnection(): PDO
    {
        if ($this->conexion === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $this->conexion = new PDO($dsn, $this->user, $this->pass, $opciones);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                die('Error: no fue posible conectar con la base de datos.');
            }
        }

        return $this->conexion;
    }
}