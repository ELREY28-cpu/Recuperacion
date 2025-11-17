<?php
/**
 * Clase Database - Gestor de conexión a MySQL
 */
class Database {
    private static $instance = null;
    private $connection = null;

    private function __construct() {
        $this->connect();
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect() {
        try {
            $config = Config::get('database');
            $charset = $config['charset'];
            $dbName = $config['name'];
            
            // Primero intentar conectar a la BD específica
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$dbName};charset={$charset}";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            try {
                $this->connection = new PDO($dsn, $config['user'], $config['password'], $options);
            } catch (PDOException $e) {
                // Si falla, crear la BD y luego conectar
                if ($e->getCode() == 1049) {
                    $this->createDatabase($config);
                    // Reconectar después de crear la BD
                    $this->connection = new PDO($dsn, $config['user'], $config['password'], $options);
                } else {
                    throw $e;
                }
            }

            // Crear tabla si no existe
            $this->createTable($config);

        } catch (PDOException $e) {
            die(json_encode(['error' => 'Error de conexión a BD: ' . $e->getMessage()]));
        }
    }

    private function createDatabase($config) {
        try {
            $dsn = "mysql:host={$config['host']};port={$config['port']}";
            $pdo = new PDO($dsn, $config['user'], $config['password']);
            
            $dbName = $config['name'];
            $collation = $config['collation'];
            $charset = explode('_', $collation)[0]; // Extrae utf8mb4
            
            $sql = "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET {$charset} COLLATE {$collation}";
            $pdo->exec($sql);
            
        } catch (Exception $e) {
            die(json_encode(['error' => 'Error al crear BD: ' . $e->getMessage()]));
        }
    }

    private function createTable($config) {
        try {
            $sql = "CREATE TABLE IF NOT EXISTS `generated_names` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(255) NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                INDEX `idx_name` (`name`(100))
            ) ENGINE=InnoDB DEFAULT CHARSET={$config['charset']} COLLATE={$config['collation']}";
            
            $this->connection->exec($sql);
            
        } catch (Exception $e) {
            die(json_encode(['error' => 'Error al crear tabla: ' . $e->getMessage()]));
        }
    }

    public function getConnection() {
        return $this->connection;
    }

    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception('Error en query: ' . $e->getMessage());
        }
    }

    public function insert($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $this->connection->lastInsertId();
        } catch (PDOException $e) {
            throw new Exception('Error en insert: ' . $e->getMessage());
        }
    }
}
