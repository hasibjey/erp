<?php

namespace App\Helpers;

use App\Models\VerificationCode;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Http\UploadedFile;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class Common
{
    public static function codeGenarate(string $identifier)
    {
        $code = random_int(10000, 99999);

        VerificationCode::updateOrInsert(
            ['identifier' => $identifier],
            [
                'code' => $code,
                'created_at' => Carbon::now()
            ]
        );

        return $code;
    }

    public static function ImageUpload(UploadedFile|TemporaryUploadedFile $image, string $folder, string $name)
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->decodeSplFileInfo($image);

        $folderPath = public_path('images/' . $folder);

        if (! file_exists($folderPath)) {
            mkdir($folderPath, 0755, true);
        }

        $filename = $name . '_' . uniqid() . '.webp';
        $path = $folderPath . '/' . $filename;

        $encoded = $image->encode(new WebpEncoder(75));
        file_put_contents($path, $encoded);

        return 'images/' . $folder . '/' . $filename;
    }


    public static function ImageDelete(?string $path): bool
    {
        if(is_null($path)) {
            return false;
        }

        $fullPath = public_path($path);

        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
}
