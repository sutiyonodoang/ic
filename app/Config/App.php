<?php

namespace App\Config;

class App
{
    public static function init()
    {
        // Set timezone
        date_default_timezone_set('Asia/Jakarta');
        
        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Error reporting
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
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