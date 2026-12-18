<?php

namespace App\Http\Controllers;

use App\Models\Event;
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

        $nominalAngka = (int) preg_replace('/\D/', '', (string) ($validated['nominal_donasi'] ?? '0'));

        // Kalau sudah punya model PendaftaranEvent, simpan di sini:
        // PendaftaranEvent::create([
        //     'event_id' => $event->id,
        //     'nama_lengkap' => $validated['nama_lengkap'],
        //     'no_hp' => $validated['no_hp'],
        //     'alamat' => $validated['alamat'] ?? null,
        //     'nominal_donasi' => $nominalAngka,
        // ]);

        return back()->with('success', 'Pendaftaran untuk "' . $event->judul . '" berhasil dikirim.');
    }
}