<?php

namespace App\Controllers;

class ContactController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Contact Us - Hope Foundation',
            'page' => 'contact'
        ];
        
        $this->view('contact', $data);
    }
    
    public function submit()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
        }
        
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';
        
        // Validation
        if (empty($name) || empty($email) || empty($message)) {
            $this->json(['error' => 'All fields are required'], 400);
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['error' => 'Invalid email address'], 400);
        }
        
        // In real application, save to database and send email
        // For now, just return success
        $this->json(['success' => 'Thank you for your message. We will get back to you soon!']);
    }
}