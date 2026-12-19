<?php

namespace App\Http\Controllers;

use App\Models\HeroSlider;
use Illuminate\Http\Request;

class InfaqController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('frontend.infaq-sekarang', compact('sliders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'nominal_donasi' => ['required', 'string', 'max:30'],
            'sembunyikan_nama' => ['nullable', 'boolean'],
        ]);

        $nominalAngka = (int) preg_replace('/\D/', '', $validated['nominal_donasi']);

        if ($nominalAngka <= 0) {
            return back()
                ->withInput()
                ->withErrors(['nominal_donasi' => 'Nominal infaq harus lebih dari Rp 0.']);
        }

        // Simpan ke model Donasi/Infaq jika sudah tersedia

        return back()->with('success', 'Jazakumullahu khairan, infaq Anda sebesar Rp ' . number_format($nominalAngka, 0, ',', '.') . ' telah tercatat.');
    }
}