@props(['instructions', 'deadlineLabel' => null, 'method' => null])

<section class="rounded-2xl border border-border-subtle bg-surface-muted p-4 sm:p-5" aria-labelledby="payment-instructions-title">
    <h3 id="payment-instructions-title" class="font-display text-lg font-semibold text-ink-strong">Instruksi pembayaran</h3>
    @if($deadlineLabel)
        <p class="mt-1 text-sm leading-6 text-ink-muted">Bayar sesuai total pesanan, lalu unggah bukti pembayaran. Batas pembayaran {{ $deadlineLabel }} sejak pesanan dibuat.</p>
    @endif
    <div class="mt-4 grid gap-4 {{ $method ? '' : 'sm:grid-cols-2' }}">
        @if(! $method || $method === 'transfer_bank')
            <div class="rounded-xl bg-surface-raised p-4">
                <h4 class="font-semibold text-ink">Transfer bank</h4>
                @if($instructions['bank']['name'] && $instructions['bank']['account_name'] && $instructions['bank']['account_number'])
                    <dl class="mt-3 space-y-2 text-sm">
                        <div><dt class="text-ink-faint">Bank</dt><dd class="font-medium">{{ $instructions['bank']['name'] }}</dd></div>
                        <div><dt class="text-ink-faint">Nama rekening</dt><dd class="font-medium">{{ $instructions['bank']['account_name'] }}</dd></div>
                        <div><dt class="text-ink-faint">Nomor rekening</dt><dd class="break-all font-semibold text-brand-strong">{{ $instructions['bank']['account_number'] }}</dd></div>
                    </dl>
                @else
                    <p class="mt-2 text-sm leading-6 text-amber-800">Instruksi rekening belum dikonfigurasi. Hubungi admin sebelum melakukan pembayaran.</p>
                @endif
            </div>
        @endif
        @if(! $method || $method === 'qris')
            <div class="rounded-xl bg-surface-raised p-4">
                <h4 class="font-semibold text-ink">QRIS</h4>
                @if($instructions['qris_image_url'])
                    @php
                        $qrisImageUrl = \Illuminate\Support\Str::startsWith($instructions['qris_image_url'], ['http://', 'https://', '/'])
                            ? $instructions['qris_image_url']
                            : asset($instructions['qris_image_url']);
                    @endphp
                    <img src="{{ $qrisImageUrl }}" alt="Kode QRIS Kriya Aceh" class="mt-3 max-h-48 w-full rounded-lg object-contain" loading="lazy">
                @else
                    <p class="mt-2 text-sm leading-6 text-amber-800">Kode QRIS belum dikonfigurasi. Hubungi admin sebelum melakukan pembayaran.</p>
                @endif
            </div>
        @endif
    </div>
</section>
