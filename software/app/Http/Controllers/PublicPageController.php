<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('public.home');
    }

    public function howItWorks(): View
    {
        return view('public.how-it-works');
    }

    public function hardwarePackage(): View
    {
        return view('public.hardware-package');
    }

    public function pricing(): View
    {
        return view('public.pricing');
    }
}
