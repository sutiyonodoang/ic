<?php

namespace App\Controllers;

class PageController extends BaseController
{
    public function about()
    {
        $data = [
            'title' => 'About Us - Hope Foundation',
            'page' => 'about'
        ];
        
        $this->view('about', $data);
    }
}