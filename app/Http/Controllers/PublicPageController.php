<?php

namespace App\Http\Controllers;

use App\Support\Landing;
use Inertia\Inertia;
use Inertia\Response;

class PublicPageController extends Controller
{
    public function __invoke(): Response
    {
        $slug = (string) Landing::currentKey();
        $copy = Landing::copy();

        return Inertia::render('PublicPage', [
            'page' => Landing::page($slug),
            'ui' => $copy['ui'],
            'links' => Landing::links(),
            'languages' => Landing::switcher($slug),
        ]);
    }
}
