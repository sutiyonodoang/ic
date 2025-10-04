<?php

namespace App\Models;

class Impact
{
    public static function getStats()
    {
        return [
            'lives_impacted' => 50000,
            'students_supported' => 2500,
            'medical_assistance' => 15000,
            'communities_served' => 500,
            'water_projects' => 125,
            'women_empowered' => 3500
        ];
    }
    
    public static function getRecentStories()
    {
        return [
            [
                'title' => 'New School Opens in Rural Village',
                'description' => 'Thanks to our education program, 200 children now have access to quality education.',
                'date' => '2024-03-15',
                'image' => '/assets/images/story1.jpg'
            ],
            [
                'title' => 'Clean Water Reaches 1,000 Families',
                'description' => 'Our latest water project brings safe drinking water to remote communities.',
                'date' => '2024-03-10',
                'image' => '/assets/images/story2.jpg'
            ],
            [
                'title' => 'Emergency Relief After Natural Disaster',
                'description' => 'Quick response team provides immediate aid to disaster-affected families.',
                'date' => '2024-03-05',
                'image' => '/assets/images/story3.jpg'
            ]
        ];
    }
}