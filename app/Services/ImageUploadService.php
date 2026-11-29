<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    public function store(UploadedFile $file): string
    {
        $name = 'questions/'.Str::uuid()->toString().'.webp';
        $contents = file_get_contents($file->getRealPath());

        if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
            $image = @imagecreatefromstring($contents);

            if ($image !== false) {
                $width = imagesx($image);
                $height = imagesy($image);
                $scale = min(1, 1400 / max($width, 1), 1400 / max($height, 1));

                if ($scale < 1) {
                    $resized = imagecreatetruecolor((int) ($width * $scale), (int) ($height * $scale));
                    imagecopyresampled($resized, $image, 0, 0, 0, 0, (int) ($width * $scale), (int) ($height * $scale), $width, $height);
                    imagedestroy($image);
                    $image = $resized;
                }

                ob_start();
                imagewebp($image, null, 78);
                $contents = ob_get_clean();
                imagedestroy($image);

                Storage::disk('public')->put($name, $contents);

                return $name;
            }
        }

        $fallback = 'questions/'.Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        Storage::disk('public')->put($fallback, $contents);

        return $fallback;
    }
}
