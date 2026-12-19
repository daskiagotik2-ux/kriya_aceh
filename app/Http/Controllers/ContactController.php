<?php

namespace App\Http\Controllers;

use App\Services\SiteSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request, SiteSettingsService $settings): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);
        $recipient = $settings->contactEmail();
        abort_unless(is_string($recipient) && $recipient !== '', 503, 'Alamat penerima pesan belum dikonfigurasi.');

        Mail::raw($data['message'], function ($mail) use ($data, $recipient) {
            $mail->to($recipient)
                ->replyTo($data['email'], $data['name'])
                ->subject('Pesan baru dari Kriya Aceh');
        });

        return back()->with('success', 'Pesan Anda telah dikirim kepada tim Kriya Aceh.');
    }
}
