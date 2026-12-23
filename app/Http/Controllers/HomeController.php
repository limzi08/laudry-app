<?php

namespace App\Http\Controllers;

use App\Models\Service;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('welcome', [
            'services' => Service::where('is_active', true)->orderBy('price')->get(),
        ]);
    }
}