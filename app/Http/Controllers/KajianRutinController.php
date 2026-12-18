<?php

namespace App\Http\Controllers;

use App\Models\JadwalKajian;
use App\Models\FotoThumbnail;
use Illuminate\View\View;

class KajianRutinController extends Controller
{
    public function index(): View
    {
        $jadwalKajians = JadwalKajian::query()
            ->orderByRaw("
                CASE hari
                    WHEN 'senin' THEN 1
                    WHEN 'selasa' THEN 2
                    WHEN 'rabu' THEN 3
                    WHEN 'kamis' THEN 4
                    WHEN 'jumat' THEN 5
                    WHEN 'sabtu' THEN 6
                    WHEN 'ahad' THEN 7
                END
            ")
            ->orderByRaw("
                CASE kategori
                    WHEN 'subuh' THEN 1
                    WHEN 'maghrib' THEN 2
                END
            ")
            ->get()
            ->groupBy('hari');

        $fotoThumbnails = FotoThumbnail::query()
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();

        return view('frontend.kajian-rutin', compact(
            'jadwalKajians',
            'fotoThumbnails'
        ));
    }
}
