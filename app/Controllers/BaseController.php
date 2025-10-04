<?php

namespace App\Controllers;

class BaseController
{
    protected function view($view, $data = [])
    {
        extract($data);
        
        // Include header
        include __DIR__ . '/../Views/layouts/header.php';
        
        // Include view content
        include __DIR__ . "/../Views/{$view}.php";
        
        // Include footer
        include __DIR__ . '/../Views/layouts/footer.php';
    }
    
    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function redirect($url)
    {
        header("Location: {$url}");
        exit;
    }
}