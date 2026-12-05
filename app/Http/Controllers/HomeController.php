<?php

namespace App\Http\Controllers;

use App\Support\Landing;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Welcome', [
            'copy' => Landing::copy(),
            'links' => Landing::links(),
            'languages' => Landing::switcher(''),
        ]);
    }
}
