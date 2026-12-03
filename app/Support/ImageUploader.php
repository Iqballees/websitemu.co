<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyimpan gambar portofolio ke disk "uploads".
 * Gambar besar diperkecil (maks. lebar 1600px) dan dikonversi ke WebP
 * agar website tetap cepat. Jika GD tidak mendukung, file asli disimpan apa adanya.
 */
class ImageUploader
{
    public const MAX_WIDTH = 1600;

    public static function store(UploadedFile $file, string $dir = 'portfolio'): string
    {
        $name = $dir.'/'.now()->format('Ymd').'-'.Str::random(10);

        $optimized = self::optimize($file->getRealPath());
        if ($optimized !== null) {
            Storage::disk('uploads')->put($name.'.webp', $optimized);

            return $name.'.webp';
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());

        return Storage::disk('uploads')->putFileAs($dir, $file, basename($name).'.'.$ext);
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('uploads')->delete($path);
        }
    }

    private static function optimize(string $path): ?string
    {
        if (! function_exists('imagewebp') || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $data = @file_get_contents($path);
        $img = $data !== false ? @imagecreatefromstring($data) : false;
        if (! $img) {
            return null;
        }

        $w = imagesx($img);
        $h = imagesy($img);
        if ($w > self::MAX_WIDTH) {
            $nh = (int) round($h * self::MAX_WIDTH / $w);
            $resized = imagecreatetruecolor(self::MAX_WIDTH, $nh);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, self::MAX_WIDTH, $nh, $w, $h);
            imagedestroy($img);
            $img = $resized;
        }

        imagepalettetotruecolor($img);
        ob_start();
        $ok = imagewebp($img, null, 82);
        $out = ob_get_clean();
        imagedestroy($img);

        return $ok && $out ? $out : null;
    }
}
