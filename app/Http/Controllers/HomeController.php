<?php

namespace App\Http\Controllers;

use App\Models\HeroSlider;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = HeroSlider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.home', compact('sliders'));
    }
}
