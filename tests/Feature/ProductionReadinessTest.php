<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

it('uses Indonesian locale and Jakarta time with translated validation errors', function () {
    expect(config('app.locale'))->toBe('id')
        ->and(config('app.timezone'))->toBe('Asia/Jakarta')
        ->and(Validator::make([], ['name' => 'required'])->errors()->first('name'))->toBe('nama wajib diisi.');
});

it('adds security headers and exposes the install check command', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

    $this->artisan('kriya:install-check')
        ->expectsOutputToContain('Pemeriksaan instalasi Kriya Aceh')
        ->run();
});

it('reports when an in-memory SQLite database cannot be backed up', function () {
    Storage::fake('local');
    config(['backups.disk' => 'local', 'backups.path' => 'backups']);

    $this->artisan('kriya:backup-database')
        ->expectsOutputToContain('File database SQLite tidak ditemukan atau menggunakan memori.')
        ->assertExitCode(1);

    expect(Storage::disk('local')->files('backups'))->toBeEmpty();
});
