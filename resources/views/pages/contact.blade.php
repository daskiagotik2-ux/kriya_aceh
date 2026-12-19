@extends('layouts.app')
@section('title', 'Kontak Kriya Aceh')
@section('description', 'Hubungi tim Kriya Aceh melalui formulir atau WhatsApp untuk pertanyaan seputar marketplace.')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8"><p class="eyebrow">Kami siap membantu</p><h1 class="section-title">Hubungi Kriya Aceh</h1><p class="mt-3 text-ink-muted">Kirim pertanyaan, saran, atau cerita Anda kepada tim kami.</p>
    <div class="mt-8 grid gap-8 md:grid-cols-[1.2fr_.8fr]">
        <form method="POST" action="{{ route('pages.contact.send') }}" class="card space-y-4">@csrf
            <div><label class="form-label" for="contact-name">Nama</label><input id="contact-name" class="field w-full" name="name" required value="{{ old('name') }}"></div>
            <div><label class="form-label" for="contact-email">Email</label><input id="contact-email" class="field w-full" type="email" name="email" required value="{{ old('email') }}"></div>
            <div><label class="form-label" for="contact-message">Pesan</label><textarea id="contact-message" class="field w-full" name="message" rows="5" required>{{ old('message') }}</textarea></div>
            <button class="btn-primary px-6 py-3">Kirim pesan</button>
        </form>
        <aside class="card h-fit"><h2 class="font-display text-xl font-semibold">Informasi layanan</h2><p class="mt-4 text-sm text-ink-muted"><strong>Jam layanan:</strong><br>Senin“Sabtu, 09.00“17.00 WIB</p><p class="mt-4 text-sm leading-6 text-ink-muted"><strong>Alamat:</strong><br>{{ $siteSettings->contactAddress() ?: 'Alamat layanan belum dikonfigurasi.' }}</p>
            @if($siteSettings->whatsappNumber())<a class="btn-primary mt-5 w-full px-5 py-3" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::link($siteSettings->whatsappNumber(), 'Halo Kriya Aceh, saya ingin bertanya...') }}">WhatsApp Admin</a>@else<p class="mt-4 text-sm text-ink-faint">Nomor WhatsApp admin belum diatur.</p>@endif
            @if($siteSettings->contactEmail())<p class="mt-4 text-sm text-ink-muted">Email: <a class="font-semibold text-brand" href="mailto:{{ $siteSettings->contactEmail() }}">{{ $siteSettings->contactEmail() }}</a></p>@endif
        </aside>
    </div>
</div>
@endsection
