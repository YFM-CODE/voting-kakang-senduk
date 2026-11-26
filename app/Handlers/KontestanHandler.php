<?php

namespace App\Handlers;

use App\Interfaces\KontestanInterface;
use App\Models\Kontestan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KontestanHandler
{
    public function __construct(
        protected KontestanInterface $kontestanRepo
    ) {}

    public function store(array $data, UploadedFile $foto): Kontestan
    {
        $data['foto'] = $this->simpanFoto($foto);

        return $this->kontestanRepo->create($data);
    }

    public function update(Kontestan $kontestan, array $data, ?UploadedFile $foto = null): bool
    {
        if ($foto) {
            if ($kontestan->foto && Storage::disk('public')->exists($kontestan->foto)) {
                Storage::disk('public')->delete($kontestan->foto);
            }
            $data['foto'] = $this->simpanFoto($foto);
        } else {
            unset($data['foto']);
        }

        return $this->kontestanRepo->update($kontestan, $data);
    }

    public function destroy(Kontestan $kontestan): bool
    {
        if ($kontestan->foto && Storage::disk('public')->exists($kontestan->foto)) {
            Storage::disk('public')->delete($kontestan->foto);
        }

        return $this->kontestanRepo->delete($kontestan);
    }

    /**
     * Kompres dan perkecil resolusi foto kontestan agar ringan saat dimuat di jaringan/browser.
     */
    protected function simpanFoto(UploadedFile $foto): string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return $foto->store('kontestan', 'public');
        }

        $contents = @file_get_contents($foto->getRealPath());
        if ($contents === false) {
            return $foto->store('kontestan', 'public');
        }

        $sourceImage = @imagecreatefromstring($contents);
        if ($sourceImage === false) {
            return $foto->store('kontestan', 'public');
        }

        $width = imagesx($sourceImage);
        $height = imagesy($sourceImage);
        $maxDimension = 800;

        if ($width > $maxDimension || $height > $maxDimension) {
            $ratio = min($maxDimension / $width, $maxDimension / $height);
            $newWidth = max(1, (int) round($width * $ratio));
            $newHeight = max(1, (int) round($height * $ratio));

            $targetImage = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
            imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($sourceImage);
        } else {
            $targetImage = $sourceImage;
        }

        ob_start();
        $berhasil = imagewebp($targetImage, null, 80);
        $webpData = ob_get_clean();
        imagedestroy($targetImage);

        if (! $berhasil || ! $webpData) {
            return $foto->store('kontestan', 'public');
        }

        $path = 'kontestan/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, $webpData);

        return $path;
    }
}
