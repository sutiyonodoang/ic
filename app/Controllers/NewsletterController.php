<?php

namespace App\Controllers;

class NewsletterController extends BaseController
{
    public function subscribe()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
        }
        
        $email = $_POST['email'] ?? '';
        
        // Validation
        if (empty($email)) {
            $this->json(['error' => 'Email is required'], 400);
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['error' => 'Invalid email address'], 400);
        }
        
        // In real application, save to database and send confirmation email
        // For now, just return success
        $this->json(['success' => 'Thank you for subscribing to our newsletter!']);
    }
}