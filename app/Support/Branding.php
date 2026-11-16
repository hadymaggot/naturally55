<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class Branding
{
    private const DIRECTORY = 'branding';

    private const FAVICON_SIZES = [32, 180];

    public static function urls(): array
    {
        $disk = Storage::disk('public');
        $logo = Setting::value('logo');

        if ($logo && $disk->exists($logo)) {
            $version = '?v='.$disk->lastModified($logo);

            return [
                'custom' => true,
                'logo' => asset('storage/'.$logo).$version,
                'favicon' => asset('storage/'.self::DIRECTORY.'/favicon-32.png').$version,
                'apple' => asset('storage/'.self::DIRECTORY.'/favicon-180.png').$version,
            ];
        }

        return [
            'custom' => false,
            'logo' => asset('assets/img/logo.png'),
            'favicon' => asset('assets/img/favicon-32.png'),
            'apple' => asset('assets/img/logo.png'),
        ];
    }

    public static function save(UploadedFile $file): void
    {
        $disk = Storage::disk('public');

        $disk->deleteDirectory(self::DIRECTORY);

        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension());
        $path = $file->storeAs(self::DIRECTORY, 'logo.'.$extension, 'public');
        $source = self::open($disk->path($path), (string) $file->getMimeType());

        foreach (self::FAVICON_SIZES as $size) {
            self::square($source, $size, $disk->path(self::DIRECTORY.'/favicon-'.$size.'.png'));
        }

        imagedestroy($source);
        Setting::store('logo', $path);
    }

    public static function clear(): void
    {
        Storage::disk('public')->deleteDirectory(self::DIRECTORY);
        Setting::store('logo', null);
    }

    private static function open(string $path, string $mime)
    {
        $image = match ($mime) {
            'image/png' => imagecreatefrompng($path),
            'image/jpeg' => imagecreatefromjpeg($path),
            'image/webp' => imagecreatefromwebp($path),
            default => false,
        };

        if (! $image) {
            throw new RuntimeException('Format gambar tidak didukung.');
        }

        return $image;
    }

    private static function square($source, int $size, string $target): void
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = $size / max($width, $height);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($size, $size);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));

        imagecopyresampled(
            $canvas,
            $source,
            (int) (($size - $newWidth) / 2),
            (int) (($size - $newHeight) / 2),
            0,
            0,
            $newWidth,
            $newHeight,
            $width,
            $height
        );

        imagepng($canvas, $target);
        imagedestroy($canvas);
    }
}
