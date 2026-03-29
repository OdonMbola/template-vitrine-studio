<?php
session_start();

// Configuration pour gérer le chemin de base
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

// Déterminer le chemin de base
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);
$basePath = str_replace('\\', '/', $scriptPath);
$basePath = ($basePath === '/public') ? '' : str_replace('/public', '', $basePath);

// Définir les constantes
define('BASE_URL', $protocol . '://' . $host . $basePath . '/');
define('ASSET_URL', BASE_URL . 'assets/');
define('ROOT_PATH', dirname(__DIR__));

// Autoloader amélioré
spl_autoload_register(function ($class) {
    $paths = [
        ROOT_PATH . '/core/',
        ROOT_PATH . '/controllers/',
        ROOT_PATH . '/models/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Initialiser l'application
try {
    $app = new App();
} catch (Exception $e) {
    die('Erreur application: ' . $e->getMessage());
}