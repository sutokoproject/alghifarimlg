<?php

namespace App\Http\Controllers;

use App\Models\DonaturTetapProgram;
use App\Models\HeroSlider;
use App\Models\PendaftarDonaturTetap;
use App\Models\PengaturanAdmin;
use App\Models\ProgramDonasi;
use Illuminate\Http\Request;

class PendaftarDonaturTetapController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $programs = DonaturTetapProgram::query()
            ->latest('id')
            ->get();

        $programAktif = $programs->first();

        $pendaftarTerbaru = PendaftarDonaturTetap::query()
            ->where('is_active', true)
            ->latest('id')
            ->take(8)
            ->get();

        return view('frontend.pendaftar-donatur-tetap', compact(
            'sliders',
            'programs',
            'programAktif',
            'pendaftarTerbaru'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'donatur_tetap_program_id' => ['nullable', 'integer', 'exists:donatur_tetap_programs,id'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'nominal_komitmen' => ['required', 'string', 'max:30'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $nominalAngka = (int) preg_replace('/\D/', '', $validated['nominal_komitmen']);

        if ($nominalAngka < 1000) {
            return back()
                ->withInput()
                ->withErrors(['nominal_komitmen' => 'Nominal komitmen minimal Rp 1.000.']);
        }

        $programInfaqAktif = ProgramDonasi::query()
            ->where('is_active', true)
            ->latest('id')
            ->first();

        $nama = trim($validated['nama_lengkap']);
        $alamat = filled($validated['alamat'] ?? null) ? trim($validated['alamat']) : null;
        $catatan = filled($validated['catatan'] ?? null) ? trim($validated['catatan']) : null;
        $nominalFormatted = 'Rp ' . number_format($nominalAngka, 0, ',', '.');
        $judulProgram = $programInfaqAktif?->judul ?? 'Program Donasi Masjid';

        PendaftarDonaturTetap::query()->create([
            'nama' => $nama,
            'no_handphone' => preg_replace('/\D/', '', $validated['no_hp']),
            'alamat' => $alamat,
            'nominal_komitmen' => $nominalAngka,
            'catatan' => $catatan ?? "Program: {$judulProgram}",
            'status' => 'draft',
            'is_active' => true,
        ]);

        $barisIdentitas = $alamat
            ? "Saya *{$nama}* dari *{$alamat}*"
            : "Saya *{$nama}*";

        $barisPesan = [
            '',
            'Bismillah',
            'Assalamu’alaikum Warahmatullahi Wabarakatuh Admin,',
            "{$barisIdentitas} ingin mendaftar sebagai *DONATUR TETAP* melalui layanan Donasi Online.",
            '',
            "• Program: {$judulProgram}",
            "• Dengan komitmen: *{$nominalFormatted}* setiap bulan, Insya Allah",
        ];

        if ($catatan) {
            $barisPesan[] = "• Catatan: {$catatan}";
        }

        $barisPesan[] = '';
        $barisPesan[] = 'Mohon informasi rekening tujuan serta langkah verifikasi selanjutnya.';
        $barisPesan[] = 'Jazakumullahu khairan';

        $pesan = implode("\n", $barisPesan);

        $waAdmin = PengaturanAdmin::nomorWa();
        $waUrl = 'https://wa.me/' . $waAdmin . '?text=' . rawurlencode($pesan);

        return back()
            ->with(
                'success',
                "Jazakumullahu khairan, pendaftaran donatur tetap ({$nominalFormatted}) telah tercatat (Draft). Mengarahkan ke WhatsApp..."
            )
            ->with('wa_url', $waUrl);
    }
}