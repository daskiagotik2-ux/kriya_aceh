<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Exception\ProcessStartFailedException;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'kriya:backup-database';

    protected $description = 'Membuat cadangan database ke disk backup yang dikonfigurasi';

    public function handle(): int
    {
        $disk = Storage::disk(config('backups.disk'));
        $directory = trim(config('backups.path'), '/');
        $disk->makeDirectory($directory);
        $driver = DB::connection()->getDriverName();
        $extension = match ($driver) {
            'mysql' => 'sql',
            'sqlite' => 'sqlite',
            default => null,
        };

        if ($extension === null) {
            $this->error("Driver database {$driver} tidak didukung untuk backup.");

            return self::FAILURE;
        }

        $filename = $directory.'/kriya-db-'.now()->format('Ymd-His').'.'.$extension;
        $stored = $driver === 'mysql'
            ? $this->backupMySql($disk, $filename)
            : $this->backupSqlite($disk, $filename);

        if (! $stored) {
            return self::FAILURE;
        }

        $this->removeExpiredBackups($disk, $directory);
        $this->info("Backup database tersimpan: {$filename}");

        return self::SUCCESS;
    }

    private function backupMySql($disk, string $filename): bool
    {
        $database = config('database.connections.'.config('database.default'));
        $temporaryFile = tempnam(sys_get_temp_dir(), 'kriya-db-');

        if ($temporaryFile === false) {
            $this->error('File sementara untuk backup tidak dapat dibuat.');

            return false;
        }

        try {
            $process = new Process([
                config('backups.mysql_dump_binary'),
                '--single-transaction',
                '--routines',
                '--triggers',
                '--host='.$database['host'],
                '--port='.$database['port'],
                '--user='.$database['username'],
                '--result-file='.$temporaryFile,
                $database['database'],
            ]);
            $process->setEnv(['MYSQL_PWD' => (string) ($database['password'] ?? '')]);
            $process->mustRun();

            return $this->storeTemporaryFile($disk, $temporaryFile, $filename);
        } catch (ProcessFailedException|ProcessStartFailedException $exception) {
            $this->error('mysqldump gagal dijalankan: '.$exception->getMessage());

            return false;
        } finally {
            if (is_file($temporaryFile)) {
                unlink($temporaryFile);
            }
        }
    }

    private function backupSqlite($disk, string $filename): bool
    {
        $database = DB::connection()->getDatabaseName();

        if ($database === ':memory:' || ! is_file($database)) {
            $this->error('File database SQLite tidak ditemukan atau menggunakan memori.');

            return false;
        }

        DB::statement('PRAGMA wal_checkpoint(FULL)');
        $stream = fopen($database, 'rb');

        if ($stream === false) {
            $this->error('File database SQLite tidak dapat dibaca.');

            return false;
        }

        try {
            $stored = $disk->put($filename, $stream);
        } finally {
            fclose($stream);
        }

        if (! $stored) {
            $this->error('File backup SQLite tidak dapat disimpan ke disk.');
        }

        return $stored;
    }

    private function storeTemporaryFile($disk, string $temporaryFile, string $filename): bool
    {
        $stream = fopen($temporaryFile, 'rb');

        if ($stream === false) {
            $this->error('File hasil mysqldump tidak dapat dibaca.');

            return false;
        }

        try {
            $stored = $disk->put($filename, $stream);
        } finally {
            fclose($stream);
        }

        if (! $stored) {
            $this->error('File backup tidak dapat disimpan ke disk.');
        }

        return $stored;
    }

    private function removeExpiredBackups($disk, string $directory): void
    {
        $cutoff = now()->subDays(max(1, (int) config('backups.retention_days')))->timestamp;

        foreach ($disk->files($directory) as $file) {
            if (! preg_match('/^kriya-db-\d{8}-\d{6}\.(sql|sqlite)$/', basename($file))) {
                continue;
            }

            if ($disk->lastModified($file) < $cutoff) {
                $disk->delete($file);
            }
        }
    }
}
