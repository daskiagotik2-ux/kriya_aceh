<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IntroController extends Controller
{
    public function show(): View
    {
        return view('intro');
    }

    public function enter(): RedirectResponse
    {
        return redirect()->route('home');
    }
}
