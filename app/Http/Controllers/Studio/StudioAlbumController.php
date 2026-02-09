<?php

namespace App\Http\Controllers\Studio;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class StudioAlbumController extends Controller
{
    /**
     * Maximum file size in bytes (2MB)
     */
    const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB

    /**
     * Show upload images page
     */
    public function uploadForm($albumId)
    {
        $studioId = session('studio_id');

        $album = DB::table('albums')
            ->where('album_id', $albumId)
            ->where('studio_id', $studioId)
            ->first();

        if (!$album) {
            return redirect()
                ->route('studio.dashboard')
                ->with('error', 'Album not found');
        }

        $images = DB::table('album_images')
            ->where('album_id', $albumId)
            ->orderByDesc('uploaded_at')
            ->get();

        return view('studio.albums.upload_images', compact('album', 'images'));
    }

    /**
     * Upload images and generate QR code (NO IMAGICK)
     */
    public function uploadImages(Request $request, $albumId)
    {
        $studioId = session('studio_id');

        $album = DB::table('albums')
            ->where('album_id', $albumId)
            ->where('studio_id', $studioId)
            ->first();

        if (!$album) {
            return back()->with('error', 'Invalid album');
        }

        $request->validate([
            'images'   => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif',
        ]);

        $uploadCount = 0;

        DB::beginTransaction();

        try {
            foreach ($request->file('images') as $image) {
                $originalName = $image->getClientOriginalName();
                $extension = $image->getClientOriginalExtension();
                $mimeType = $image->getMimeType();

                // Process and resize image if needed
                $processedImage = $this->processAndResizeImage($image);

                $filename = 'img_' . uniqid() . '.' . $extension;

                // Store the processed image
                Storage::disk('public')->put(
                    "albums/{$albumId}/{$filename}",
                    $processedImage['data']
                );

                // Save DB record
                DB::table('album_images')->insert([
                    'album_id'    => $albumId,
                    'image_path'  => $filename,
                    'uploaded_at' => now(),
                ]);

                $uploadCount++;
            }

            /**
             * Generate QR only once
             */
            if (!$album->qr_code) {

                $shareLink = url("/search?album={$albumId}");
                $qrPath = "qrcodes/album_{$albumId}.png";

                if (!Storage::disk('public')->exists('qrcodes')) {
                    Storage::disk('public')->makeDirectory('qrcodes');
                }

                $qr = Builder::create()
                    ->writer(new PngWriter())
                    ->data($shareLink)
                    ->size(300)
                    ->margin(10)
                    ->build();

                Storage::disk('public')->put($qrPath, $qr->getString());

                DB::table('albums')
                    ->where('album_id', $albumId)
                    ->update([
                        'qr_code'        => $qrPath,
                        'shareable_link' => $shareLink,
                    ]);
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Upload failed: ' . $e->getMessage());
        }

        return redirect()
            ->route('studio.albums.upload.form', $albumId)
            ->with('success', "{$uploadCount} images uploaded successfully!");
    }

    /**
     * Delete single image
     */
    public function destroyImage($imageId)
    {
        $studioId = session('studio_id');

        $image = DB::table('album_images')
            ->join('albums', 'album_images.album_id', '=', 'albums.album_id')
            ->where('album_images.image_id', $imageId)
            ->where('albums.studio_id', $studioId)
            ->select('album_images.*')
            ->first();

        if (!$image) {
            return back()->with('error', 'Image not found');
        }

        Storage::disk('public')->delete("albums/{$image->album_id}/{$image->image_path}");

        DB::table('album_images')
            ->where('image_id', $imageId)
            ->delete();

        return back()->with('success', 'Image deleted successfully');
    }

    /**
     * Process and resize/compress image to fit within max file size
     *
     * @param \Illuminate\Http\UploadedFile $image
     * @return array
     */
    protected function processAndResizeImage($image)
    {
        $maxSize = self::MAX_FILE_SIZE;
        $tempPath = $image->getRealPath();
        $mimeType = $image->getMimeType();

        // Get original image data
        $imageData = file_get_contents($tempPath);
        $originalSize = strlen($imageData);

        // If image is already under 5MB, return as is
        if ($originalSize <= $maxSize) {
            return [
                'data' => $imageData,
                'original_size' => $originalSize,
                'compressed' => false
            ];
        }

        // Get image dimensions
        list($width, $height) = getimagesize($tempPath);

        // Calculate target dimensions (start with 80% of original)
        $scale = 0.8;
        $quality = 85;
        $maxIterations = 10;

        // Resize and compress in a loop until under 5MB
        for ($i = 0; $i < $maxIterations; $i++) {
            $newWidth = (int)($width * $scale);
            $newHeight = (int)($height * $scale);

            // Create resampled image
            $resampledImage = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparency for PNG and GIF
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                imagealphablending($resampledImage, false);
                imagesavealpha($resampledImage, true);
                $transparent = imagecolorallocatealpha($resampledImage, 0, 0, 0, 127);
                imagefill($resampledImage, 0, 0, $transparent);
            }

            // Create source image based on type
            $sourceImage = null;
            switch ($mimeType) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($tempPath);
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($tempPath);
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($tempPath);
                    break;
                default:
                    $sourceImage = imagecreatefromjpeg($tempPath);
            }

            // Resample
            imagecopyresampled(
                $resampledImage,
                $sourceImage,
                0, 0, 0, 0,
                $newWidth,
                $newHeight,
                $width,
                $height
            );

            // Capture output
            ob_start();

            switch ($mimeType) {
                case 'image/jpeg':
                    imagejpeg($resampledImage, null, $quality);
                    break;
                case 'image/png':
                    imagepng($resampledImage, null, (int)(9 * (100 - $quality) / 100));
                    break;
                case 'image/gif':
                    imagegif($resampledImage, null);
                    break;
                default:
                    imagejpeg($resampledImage, null, $quality);
            }

            $compressedData = ob_get_clean();

            // Free memory
            imagedestroy($sourceImage);
            imagedestroy($resampledImage);

            // Check if size is acceptable
            $compressedSize = strlen($compressedData);

            if ($compressedSize <= $maxSize) {
                return [
                    'data' => $compressedData,
                    'original_size' => $originalSize,
                    'compressed' => true,
                    'final_size' => $compressedSize,
                    'compression_ratio' => round((1 - $compressedSize / $originalSize) * 100, 2)
                ];
            }

            // Reduce quality/scale for next iteration
            $quality -= 10;
            $scale *= 0.9;

            // Minimum quality check
            if ($quality < 10) {
                break;
            }
        }

        // If we still exceed, return original (or could throw exception)
        return [
            'data' => $imageData,
            'original_size' => $originalSize,
            'compressed' => false,
            'warning' => 'Could not compress to 5MB'
        ];
    }
}
