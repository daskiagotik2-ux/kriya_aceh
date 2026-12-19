<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDOException;
use Symfony\Component\Process\ExecutableFinder;

class InstallCheck extends Command
{
    protected $signature = 'kriya:install-check';

    protected $description = 'Memeriksa konfigurasi dan prasyarat peluncuran Kriya Aceh';

    public function handle(Migrator $migrator): int
    {
        $this->info('Pemeriksaan instalasi Kriya Aceh');
        $failed = false;
        $this->report('APP_KEY telah dibuat', filled(config('app.key')), $failed);
        $this->report('Locale Bahasa Indonesia aktif', config('app.locale') === 'id', $failed);
        $this->report('Timezone Asia/Jakarta aktif', config('app.timezone') === 'Asia/Jakarta', $failed);
        $this->report('GD mendukung WebP', function_exists('imagewebp'), $failed);
        $this->report('Direktori storage dapat ditulis', is_writable(storage_path()), $failed);
        $publicDiskRoot = config('filesystems.disks.public.root');
        $storageTarget = is_string($publicDiskRoot) && $publicDiskRoot !== ''
            ? realpath($publicDiskRoot)
            : false;
        $publicStorageTarget = realpath(public_path('storage'));
        $this->report(
            'Penyimpanan media publik dapat ditulis',
            $storageTarget !== false && is_writable($storageTarget),
            $failed,
        );
        $this->report(
            'Tautan public/storage tersedia',
            $storageTarget !== false && $publicStorageTarget === $storageTarget,
            $failed,
        );

        try {
            DB::connection()->getPdo();
            $this->report('Koneksi database tersedia', true, $failed);

            if (Schema::hasTable('migrations')) {
                $paths = array_merge([database_path('migrations')], $migrator->paths());
                $pending = array_diff(
                    array_keys($migrator->getMigrationFiles($paths)),
                    $migrator->getRepository()->getRan(),
                );
                $this->report('Semua migrasi telah dijalankan', $pending === [], $failed);
                if ($pending) {
                    $this->line('Migrasi tertunda: '.implode(', ', $pending));
                }
            } else {
                $this->report('Tabel migrasi tersedia', false, $failed);
            }
        } catch (PDOException $exception) {
            $this->report('Koneksi atau status migrasi database tersedia', false, $failed);
            $this->line($exception->getMessage());
        }

        if (app()->environment('production')) {
            $this->report('APP_DEBUG nonaktif di produksi', ! config('app.debug'), $failed);
            $this->report('MAIL_MAILER bukan log di produksi', config('mail.default') !== 'log', $failed);
        } else {
            $this->comment('APP_ENV bukan production; pemeriksaan khusus produksi dilewati.');
        }

        if (config('database.default') === 'mysql') {
            $configuredBinary = config('backups.mysql_dump_binary');
            $dumpBinary = (new ExecutableFinder)->find($configuredBinary);
            $dumpAvailable = $dumpBinary !== null
                || (is_file($configuredBinary) && (PHP_OS_FAMILY === 'Windows' || is_executable($configuredBinary)));
            $this->report('mysqldump tersedia untuk backup', $dumpAvailable, $failed);
        }

        if ($failed) {
            $this->error('Pemeriksaan menemukan prasyarat yang belum terpenuhi.');

            return self::FAILURE;
        }

        $this->info('Semua pemeriksaan wajib lulus.');

        return self::SUCCESS;
    }

    private function report(string $label, bool $passed, bool &$failed): void
    {
        $this->line(($passed ? '<info>OK</info>' : '<error>GAGAL</error>').' '.$label);
        $failed = $failed || ! $passed;
    }
}
