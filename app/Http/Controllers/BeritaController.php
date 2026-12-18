<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\HeroSlider;
use App\Models\JenisBerita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $sliders = HeroSlider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $jenisBeritas = JenisBerita::query()
            ->orderBy('nama')
            ->get();

        $beritas = Berita::query()
            ->with('jenisBerita')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('frontend.berita', compact('sliders', 'jenisBeritas', 'beritas'));
    }

    public function show(Berita $berita)
    {
        $berita->load('jenisBerita');

        return view('frontend.berita-detail', compact('berita'));
    }
}