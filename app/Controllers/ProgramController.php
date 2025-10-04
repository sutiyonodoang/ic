<?php

namespace App\Controllers;

class ProgramController extends BaseController
{
    public function index()
    {
        $programs = \App\Models\Program::getAll();
        
        $data = [
            'title' => 'Our Programs - Hope Foundation',
            'programs' => $programs,
            'page' => 'programs'
        ];
        
        $this->view('programs', $data);
    }
}