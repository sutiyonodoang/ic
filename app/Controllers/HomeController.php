<?php

namespace App\Controllers;

use App\Models\Program;
use App\Models\Impact;

class HomeController extends BaseController
{
    public function index()
    {
        $programs = Program::getFeatured(3);
        $impact = Impact::getStats();
        
        $data = [
            'title' => 'Home - Hope Foundation',
            'programs' => $programs,
            'impact' => $impact,
            'page' => 'home'
        ];
        
        $this->view('home', $data);
    }
}