<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class WebpImageService
{
    public function store(UploadedFile $file, string $directory): array
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Ekstensi GD dengan dukungan WebP wajib tersedia untuk mengunggah gambar produk.');
        }

        $source = imagecreatefromstring($file->getContent());
        if ($source === false) {
            throw new RuntimeException('Gambar produk tidak dapat dibaca.');
        }

        $filename = Str::uuid().'.webp';
        $path = trim($directory, '/').'/'.$filename;
        $thumbnailPath = trim($directory, '/').'/thumbnails/'.$filename;

        try {
            $image = $this->encode($source, 1600);
            $thumbnail = $this->encode($source, 640);

            if (! Storage::disk('public')->put($path, $image)) {
                throw new RuntimeException('Gambar produk gagal disimpan.');
            }

            if (! Storage::disk('public')->put($thumbnailPath, $thumbnail)) {
                Storage::disk('public')->delete($path);
                throw new RuntimeException('Thumbnail produk gagal disimpan.');
            }
        } finally {
            imagedestroy($source);
        }

        return [
            'path' => $path,
            'thumbnail_path' => $thumbnailPath,
        ];
    }

    private function encode(\GdImage $source, int $maxDimension): string
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, $maxDimension / max($width, $height));
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));
        $target = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($target === false) {
            throw new RuntimeException('Ruang pemrosesan gambar tidak dapat dibuat.');
        }

        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        ob_start();
        $success = imagewebp($target, null, 82);
        $contents = ob_get_clean();
        imagedestroy($target);

        if (! $success || ! is_string($contents) || $contents === '') {
            throw new RuntimeException('Gambar WebP tidak dapat dibuat.');
        }

        return $contents;
    }
}
