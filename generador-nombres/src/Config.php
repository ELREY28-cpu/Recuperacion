<?php
/**
 * Clase Config - Gestor de configuración centralizado
 */
class Config {
    private static $config = null;
    private static $instance = null;

    private function __construct() {
        self::$config = require __DIR__ . '/../config/config.php';
        
        // Configurar timezone
        date_default_timezone_set(self::$config['app']['timezone']);
        
        // Configurar reporte de errores
        if (self::$config['debug']) {
            ini_set('display_errors', self::$config['display_errors'] ? '1' : '0');
            error_reporting(self::$config['error_reporting']);
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function get($key, $default = null) {
        self::getInstance();
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $k) {
            if (is_array($value) && isset($value[$k])) {
                $value = $value[$k];
            } else {
                return $default;
            }
        }

        return $value;
    }

    public static function all() {
        self::getInstance();
        return self::$config;
    }
}
