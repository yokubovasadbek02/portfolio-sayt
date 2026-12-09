<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $this->view('home/index', [
            'title' => 'Portfolio',
        ]);
    }
}
