<?php

namespace App\Http\Controllers;

use App\Models\HeroSlider;
use App\Models\ProgramDonasi;
use Illuminate\View\View;
use App\Models\Event;
use App\Models\JadwalKajian;
use App\Models\FotoThumbnail;
use App\Models\Berita;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = HeroSlider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $programDonasis = ProgramDonasi::query()
            ->where('is_active', true)
            ->withCount([
                'transaksis as jumlah_donatur' => fn ($q) => $q->where('status', 'verified'),
            ])
            ->withSum([
                'transaksis as saldo_masuk' => fn ($q) => $q->where('status', 'verified'),
            ], 'nominal')
            ->latest()
            ->get();

        $events = Event::query()
            ->latest('tanggal')
            ->take(10)
            ->get();
   

        $jadwalKajians = JadwalKajian::query()->get();

        $hariIndonesia = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            7 => 'ahad',
        ];

        $waktuSekarang = now('Asia/Jakarta');

        $jamSekarang = (int) $waktuSekarang->format('H');
        $menitSekarang = (int) $waktuSekarang->format('i');

        $mulaiPeriodeSubuh = $jamSekarang > 19
            || ($jamSekarang === 19 && $menitSekarang >= 30)
            || $jamSekarang < 6;

        $tanggalMulai = $mulaiPeriodeSubuh
            ? $waktuSekarang->copy()->addDay()->startOfDay()
            : $waktuSekarang->copy()->startOfDay();

        $kategoriPrioritas = $mulaiPeriodeSubuh
            ? ['subuh', 'maghrib']
            : ['maghrib', 'subuh'];

        $jadwalKajianMendatang = null;
        $tanggalKajian = null;

        for ($i = 0; $i < 60; $i++) {
            $tanggal = $tanggalMulai->copy()->addDays($i);

            $hari = $hariIndonesia[$tanggal->dayOfWeekIso];
            $pekan = 'pekan_' . (int) ceil($tanggal->day / 7);

            foreach ($kategoriPrioritas as $kategori) {
                $jadwal = $jadwalKajians->first(function ($item) use ($hari, $kategori, $pekan) {
                    $pekanTerpilih = $item->pekan ?? [];

                    return $item->hari === $hari
                        && $item->kategori === $kategori
                        && (
                            in_array('full', $pekanTerpilih)
                            || in_array($pekan, $pekanTerpilih)
                        );
                });

                if ($jadwal) {
                    $jadwalKajianMendatang = $jadwal;
                    $tanggalKajian = $tanggal;
                    break 2;
                }
            }
        }

        $folderFotoKajian = public_path('images/kajian-background');

        $fotoThumbnails = FotoThumbnail::query()
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $fotoThumbnails = FotoThumbnail::query()
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $fotoKajian = $fotoThumbnails->isNotEmpty()
            ? $fotoThumbnails->random()->image_path
            : null;

        $beritas = Berita::query()
            ->with('jenisBerita')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(10)
            ->get();


        return view('frontend.home', compact(
            'sliders',
            'programDonasis',
            'events',
            'jadwalKajianMendatang',
            'tanggalKajian',
            'fotoKajian',
            'beritas'
        ));
    }
}
