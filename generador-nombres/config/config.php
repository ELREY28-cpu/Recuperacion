<?php
/**
 * Configuración Central - Generador de Nombres
 * Este archivo contiene todas las configuraciones del proyecto
 */

return [
    // Información de la aplicación
    'app' => [
        'name' => 'Generador de Nombres',
        'version' => '2.0.0',
        'description' => 'Herramienta profesional para generar nombres aleatorios del Ecuador',
        'author' => 'Dev Team',
        'timezone' => 'America/Guayaquil',
    ],

    // Configuración de base de datos
    'database' => [
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'name_generator',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],

    // Configuración de seguridad y desarrollo
    'debug' => true, // Cambiar a false en producción
    'error_reporting' => E_ALL,
    'display_errors' => true, // Cambiar a false en producción

    // Configuración de generación de nombres
    'generator' => [
        'max_names_per_request' => 5,
        'default_save' => true,
        'min_letter_length' => 1,
        'max_letter_length' => 1,
    ],

    // Rutas del proyecto
    'paths' => [
        'root' => dirname(dirname(__FILE__)),
        'public' => dirname(dirname(__FILE__)) . '/public',
        'src' => dirname(dirname(__FILE__)) . '/src',
        'config' => dirname(dirname(__FILE__)) . '/config',
        'database' => dirname(dirname(__FILE__)) . '/database',
        'assets' => dirname(dirname(__FILE__)) . '/assets',
        'docs' => dirname(dirname(__FILE__)) . '/docs',
    ],
];
