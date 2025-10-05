<?php
/**
 * Production Configuration
 * Copy this file to config.php and modify as needed
 */

return [
    // Environment
    'environment' => 'production', // development | production
    
    // Error Reporting
    'error_reporting' => false, // Set to true for development
    'display_errors' => false,
    
    // Site Configuration
    'site_url' => 'https://yourdomain.com', // Change to your domain
    'site_name' => 'Yayasan Insan Charity',
    
    // Contact Information
    'contact' => [
        'email' => 'info@insancharity.id',
        'phone' => '+62 812-2334-455',
        'address' => 'Jl. Patrol 4 RT10 RW08, Baleendah, Kec. Baleendah, Bandung, Jawa Barat 40375'
    ],
    
    // Social Media
    'social' => [
        'facebook' => 'https://facebook.com/insancharity',
        'twitter' => 'https://twitter.com/insancharity',
        'instagram' => 'https://instagram.com/insancharity',
        'whatsapp' => 'https://wa.me/628122334455'
    ],
    
    // Email Configuration (Optional - for contact forms)
    'mail' => [
        'enabled' => false, // Set to true to enable email
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_username' => 'your-email@gmail.com',
        'smtp_password' => 'your-app-password',
        'from_email' => 'noreply@insancharity.id',
        'from_name' => 'Yayasan Insan Charity'
    ],
    
    // Security
    'security' => [
        'csrf_protection' => true,
        'session_timeout' => 3600, // 1 hour
        'max_upload_size' => '10M'
    ],
    
    // Cache
    'cache' => [
        'enabled' => true,
        'duration' => 3600 // 1 hour
    ]
];