<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllPublic();

        $seo = [
            'title'       => 'Kontak - ' . config('himasikom.organization.name'),
            'description' => 'Hubungi kami melalui formulir kontak, email, atau media sosial ' . config('himasikom.organization.name'),
            'canonical'   => route('contact.index'),
        ];

        return view('pages.contact.index', compact('settings', 'seo'));
    }

    public function send(ContactRequest $request)
    {
        ContactMessage::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'subject'    => $request->subject,
            'message'    => $request->message,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('contact.index')
            ->with('success', 'Pesan Anda telah berhasil terkirim! Kami akan segera merespons melalui email yang Anda berikan.');
    }
}
