<?php

namespace App\Http\Controllers;

use App\Models\DonasiOnline;
use App\Models\Event;
use App\Models\PengaturanAdmin;
use App\Models\ProgramDonasi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $events = Event::query()
            ->orderByDesc('tanggal')
            ->get()
            ->map(function ($event) use ($today) {
                $eventDate = $event->tanggal ? Carbon::parse($event->tanggal)->startOfDay() : null;
                $event->is_finished = $eventDate ? $eventDate->lt($today) : false;

                return $event;
            });

        return view('frontend.event', compact('events'));
    }

    public function create(Event $event)
    {
        $today = Carbon::today();
        $eventDate = $event->tanggal ? Carbon::parse($event->tanggal)->startOfDay() : null;
        $isFinished = $eventDate ? $eventDate->lt($today) : false;

        return view('frontend.event-daftar', compact('event', 'isFinished'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'nominal_donasi' => ['nullable', 'string', 'max:30'],
        ]);

        $nama = trim($validated['nama_lengkap']);
        $noHpBersih = preg_replace('/\D/', '', $validated['no_hp']);
        $alamat = filled($validated['alamat'] ?? null) ? trim($validated['alamat']) : null;
        $nominalAngka = (int) preg_replace('/\D/', '', (string) ($validated['nominal_donasi'] ?? '0'));

        if ($nominalAngka > 0 && $nominalAngka < 1000) {
            return back()
                ->withInput()
                ->withErrors(['nominal_donasi' => 'Nominal donasi minimal Rp 1.000 (atau kosongkan jika hanya daftar).']);
        }

        $barisIdentitas = $alamat
            ? "Saya *{$nama}* dari *{$alamat}*"
            : "Saya *{$nama}*";

        $tanggalEvent = $event->tanggal
            ? Carbon::parse($event->tanggal)->translatedFormat('d M Y')
            : '-';

        $barisPesan = [
            '',
            'Bismillah',
            'Assalamu’alaikum Warahmatullahi Wabarakatuh, Admin.',
            "{$barisIdentitas} ingin mendaftar event *{$event->judul}* ({$tanggalEvent}).",
            "• No. WhatsApp: {$noHpBersih}",
        ];

        $successMessage = "Pendaftaran untuk \"{$event->judul}\" berhasil dikirim. Mengarahkan ke WhatsApp...";

        // Jika ada nominal donasi -> simpan ke Draft Donasi Online
        if ($nominalAngka >= 1000) {
            $programAktif = ProgramDonasi::query()
                ->where('is_active', true)
                ->latest('id')
                ->first();

            DonasiOnline::query()->create([
                'program_donasi_id' => $programAktif?->id,
                'nama' => $nama,
                'no_handphone' => $noHpBersih,
                'alamat' => $alamat,
                'nominal_donasi' => $nominalAngka,
                'tanggal' => now()->toDateString(),
                'status' => 'draft',
                'sembunyikan_nama' => false,
                // Opsional jika kolom catatan/keterangan tersedia di tabel donasi_onlines:
                // 'keterangan' => "Donasi pendaftaran event: {$event->judul}",
            ]);

            $nominalFormatted = 'Rp ' . number_format($nominalAngka, 0, ',', '.');
            $barisPesan[] = "• Sekaligus donasi: *{$nominalFormatted}*";
            $barisPesan[] = '';
            $barisPesan[] = 'Mohon informasi rekening tujuan serta konfirmasi pendaftaran dan verifikasi donasinya.';

            $successMessage = "Pendaftaran \"{$event->judul}\" & draft donasi {$nominalFormatted} tersimpan. Mengarahkan ke WhatsApp...";
        } else {
            $barisPesan[] = '';
            $barisPesan[] = 'Mohon informasi lanjutan terkait pendaftaran event ini.';
        }

        $barisPesan[] = 'Jazakumullahu khairan';

        $pesan = implode("\n", $barisPesan);
        $waAdmin = PengaturanAdmin::nomorWa();
        $waUrl = 'https://wa.me/' . $waAdmin . '?text=' . rawurlencode($pesan);

        return back()
            ->with('success', $successMessage)
            ->with('wa_url', $waUrl);
    }
}