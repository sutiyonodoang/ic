<?php

namespace App\Config;

class App
{
    private static $config = null;
    
    public static function init()
    {
        // Load configuration first
        self::loadConfig();
        
        // Set timezone
        date_default_timezone_set('Asia/Jakarta');
        
        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Set error reporting based on environment
        if (self::get('environment') === 'production') {
            error_reporting(0);
            ini_set('display_errors', 0);
        } else {
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
        }
    }
    
    private static function loadConfig()
    {
        $configFile = __DIR__ . '/../../config.php';
        
        if (file_exists($configFile)) {
            self::$config = require $configFile;
        } else {
            // Default configuration
            self::$config = [
                'environment' => 'development',
                'error_reporting' => true,
                'display_errors' => true,
                'site_url' => 'http://localhost',
                'site_name' => 'Yayasan Insan Charity'
            ];
        }
    }
    
    public static function get($key, $default = null)
    {
        if (self::$config === null) {
            self::loadConfig();
        }
        
        return self::$config[$key] ?? $default;
    }
    
    public static function route($uri)
    {
        $routes = [
            '/' => ['HomeController', 'index'],
            '/about' => ['PageController', 'about'],
            '/programs' => ['ProgramController', 'index'],
            '/contact' => ['ContactController', 'index'],
            '/donate' => ['DonationController', 'index'],
            '/api/contact' => ['ContactController', 'submit'],
            '/api/newsletter' => ['NewsletterController', 'subscribe']
        ];
        
        $path = parse_url($uri, PHP_URL_PATH);
        
        if (isset($routes[$path])) {
            [$controller, $method] = $routes[$path];
            $controllerClass = "App\\Controllers\\{$controller}";
            
            if (class_exists($controllerClass)) {
                $instance = new $controllerClass();
                return $instance->$method();
            }
        }
        
        // 404 handler
        http_response_code(404);
        include __DIR__ . '/../Views/404.php';
    }
}