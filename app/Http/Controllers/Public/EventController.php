<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'upcoming');

        $upcoming = Event::active()
            ->whereIn('status', ['upcoming', 'open'])
            ->orderBy('start_date')
            ->get();

        $done = Event::active()
            ->where(function ($q) {
                $q->where('status', 'done')
                  ->orWhere('end_date', '<', now());
            })
            ->orderBy('start_date', 'desc')
            ->paginate(9);

        $featured = Event::active()
            ->where('is_featured', true)
            ->orderBy('start_date')
            ->first();

        $seo = [
            'title'       => 'Daftar Event - HIMASIKOM',
            'description' => 'Daftar event, kegiatan, dan agenda terbaru dari HIMASIKOM.',
        ];

        return view('pages.events.index', compact('upcoming', 'done', 'tab', 'featured', 'seo'));
    }

    public function show(string $slug)
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();

        $registrationCount = $event->registrations()->whereIn('status', ['pending', 'confirmed'])->count();
        $isFull = $event->max_participants && $registrationCount >= $event->max_participants;
        $slotsLeft = $event->max_participants ? max(0, $event->max_participants - $registrationCount) : null;

        $related = Event::active()
            ->where('id', '!=', $event->id)
            ->where('type', $event->type)
            ->orderBy('start_date')
            ->limit(3)
            ->get();

        $seo = [
            'title'       => $event->title . ' - HIMASIKOM',
            'description' => strip_tags($event->description ?? 'Event HIMASIKOM: ' . $event->title),
        ];

        return view('pages.events.show', compact('event', 'registrationCount', 'isFull', 'slotsLeft', 'related', 'seo'));
    }

    public function register(Request $request, string $slug)
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();

        if (!$event->is_registration_open) {
            return back()->with('error', 'Pendaftaran untuk event ini sudah ditutup.');
        }

        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'student_id' => 'nullable|string|max:50',
            'major'      => 'nullable|string|max:100',
            'semester'   => 'nullable|string|max:10',
            'motivation' => 'nullable|string|max:1000',
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Cek sudah pernah daftar
        $exists = EventRegistration::where('event_id', $event->id)
            ->where('email', $request->email)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Email ini sudah terdaftar untuk event ini.')->withInput();
        }

        // Cek kuota
        $count = $event->registrations()->whereIn('status', ['pending', 'confirmed'])->count();
        if ($event->max_participants && $count >= $event->max_participants) {
            return back()->with('error', 'Maaf, kuota pendaftaran sudah penuh.');
        }

        $registration = EventRegistration::create([
            'event_id'   => $event->id,
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'student_id' => $request->student_id,
            'major'      => $request->major,
            'semester'   => $request->semester,
            'motivation' => $request->motivation,
            'status'     => 'pending',
        ]);

        return redirect()->route('events.success', ['slug' => $slug, 'code' => $registration->ticket_code])
            ->with('success', 'Pendaftaran berhasil! Kode tiket Anda: ' . $registration->ticket_code);
    }

    public function success(Request $request, string $slug)
    {
        $event = Event::active()->where('slug', $slug)->firstOrFail();
        $code  = $request->get('code');
        $registration = EventRegistration::where('ticket_code', $code)->first();

        return view('pages.events.success', compact('event', 'registration'));
    }
}
