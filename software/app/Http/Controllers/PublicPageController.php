<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('public.home');
    }

    public function howItWorks(): RedirectResponse
    {
        return redirect()->to(route('home') . '#how-it-works');
    }

    public function hardwarePackage(): RedirectResponse
    {
        return redirect()->to(route('home') . '#hardware-package');
    }

    public function pricing(): RedirectResponse
    {
        return redirect()->to(route('home') . '#package-pricing');
    }
}
