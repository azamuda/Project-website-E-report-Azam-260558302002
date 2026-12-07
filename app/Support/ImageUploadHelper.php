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
            return null;
        }

        $targetWidth = $width > $maxWidth ? $maxWidth : $width;
        $targetHeight = $width > $maxWidth
            ? max(1, (int) round($height * ($maxWidth / $width)))
            : $height;

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($canvas === false) {
            return null;
        }

        $white = imagecolorallocate($canvas, 255, 255, 255);
        if ($white !== false) {
            imagefill($canvas, 0, 0, $white);
        }

        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        ob_start();
        imagejpeg($canvas, null, 80);
        $jpegBinary = ob_get_clean();

        if (! is_string($jpegBinary) || $jpegBinary === '') {
            return null;
        }

        return 'data:image/jpeg;base64,'.base64_encode($jpegBinary);
    }
}
