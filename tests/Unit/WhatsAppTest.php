<?php

use App\Support\WhatsApp;

test('normalizes Indonesian WhatsApp numbers from zero and country-code formats', function () {
    expect(WhatsApp::normalize('0812-3456-7890'))->toBe('6281234567890')
        ->and(WhatsApp::normalize('+62 812 3456 7890'))->toBe('6281234567890');
});

test('encodes the message for a WhatsApp URL', function () {
    expect(WhatsApp::link('081234567890', 'Halo & Aceh?'))
        ->toBe('https://wa.me/6281234567890?text=Halo+%26+Aceh%3F');
});

test('rejects invalid Indonesian WhatsApp numbers', function () {
    expect(fn () => WhatsApp::normalize('12345'))->toThrow(InvalidArgumentException::class);
});
