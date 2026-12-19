<?php

namespace App\Http\Controllers;

use App\Models\DonasiOnline;
use App\Models\HeroSlider;
use App\Models\ProgramDonasi;
use Illuminate\Http\Request;

class InfaqController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $programDonasis = ProgramDonasi::query()
            ->where('is_active', true)
            ->withCount([
                'donasiOnlines as jumlah_donatur' => fn ($q) => $q->where('status', 'done'),
            ])
            ->withSum([
                'donasiOnlines as saldo_masuk' => fn ($q) => $q->where('status', 'done'),
            ], 'nominal_donasi')
            ->latest()
            ->get();

        $programAktif = $programDonasis->first();

        $donaturTerbaru = DonasiOnline::query()
            ->where('status', 'done')
            ->when($programAktif, fn ($q) => $q->where('program_donasi_id', $programAktif->id))
            ->latest('tanggal')
            ->latest('id')
            ->take(8)
            ->get();

        return view('frontend.infaq-sekarang', compact(
            'sliders',
            'programDonasis',
            'programAktif',
            'donaturTerbaru'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_donasi_id' => ['nullable', 'integer', 'exists:program_donasis,id'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'nominal_donasi' => ['required', 'string', 'max:30'],
            'sembunyikan_nama' => ['nullable', 'boolean'],
        ]);

        $nominalAngka = (int) preg_replace('/\D/', '', $validated['nominal_donasi']);

        if ($nominalAngka < 1000) {
            return back()
                ->withInput()
                ->withErrors(['nominal_donasi' => 'Nominal infaq minimal Rp 1.000.']);
        }

        // Prioritaskan program yang sedang aktif saat submit; fallback ke input tersembunyi jika ada
        $programId = ProgramDonasi::query()->where('is_active', true)->value('id')
            ?? ($validated['program_donasi_id'] ?? null);

        DonasiOnline::query()->create([
            'program_donasi_id' => $programId,
            'nama' => $validated['nama_lengkap'],
            'no_handphone' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
            'nominal_donasi' => $nominalAngka,
            'tanggal' => now()->toDateString(),
            'status' => 'draft',
            'sembunyikan_nama' => $request->boolean('sembunyikan_nama'),
        ]);

        return back()->with(
            'success',
            'Jazakumullahu khairan, infaq Anda sebesar Rp ' . number_format($nominalAngka, 0, ',', '.') . ' telah tercatat dan menunggu verifikasi.'
        );
    }
}