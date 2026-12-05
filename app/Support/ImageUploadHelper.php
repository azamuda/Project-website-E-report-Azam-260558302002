<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ImageUploadHelper
{
    /**
     * Convert a validated uploaded image to a compact, portable data URI.
     * Works identically on local disks and read-only serverless deployments.
     */
    public static function toDataUri(UploadedFile $file, int $maxWidth = 1200): string
    {
        $realPath = $file->getRealPath();
        $contents = $realPath !== false ? file_get_contents($realPath) : false;

        if ($contents === false) {
            return '';
        }

        if (extension_loaded('gd')) {
            $resized = self::resizeWithGd($contents, $maxWidth);

            if ($resized !== null) {
                return $resized;
            }
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }

    private static function resizeWithGd(string $binary, int $maxWidth): ?string
    {
        $source = @imagecreatefromstring($binary);

        if ($source === false) {
            return null;
        }

        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= 0 || $height <= 0) {
            imagedestroy($source);

            return null;
        }

        $targetImage = $source;

        if ($width > $maxWidth) {
            $newHeight = (int) round($height * ($maxWidth / $width));
            $resized = imagecreatetruecolor($maxWidth, max(1, $newHeight));

            if ($resized !== false) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $source, 0, 0, 0, 0, $maxWidth, max(1, $newHeight), $width, $height);
                imagedestroy($source);
                $targetImage = $resized;
            }
        }

        ob_start();
        imagejpeg($targetImage, null, 80);
        $jpegBinary = ob_get_clean();
        imagedestroy($targetImage);

        if (! is_string($jpegBinary) || $jpegBinary === '') {
            return null;
        }

        return 'data:image/jpeg;base64,'.base64_encode($jpegBinary);
    }
}
