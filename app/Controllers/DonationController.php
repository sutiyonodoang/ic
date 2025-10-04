<?php

namespace App\Controllers;

class DonationController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Donate - Hope Foundation',
            'page' => 'donate'
        ];
        
        $this->view('donate', $data);
    }
}