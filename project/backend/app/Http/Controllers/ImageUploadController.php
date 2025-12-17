<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadController extends Controller
{
    /**
     * Maximum width for optimized images
     */
    const MAX_WIDTH = 1200;
    
    /**
     * Maximum height for optimized images
     */
    const MAX_HEIGHT = 1200;
    
    /**
     * JPEG quality (0-100, lower = smaller file size)
     */
    const JPEG_QUALITY = 80;

    /**
     * Handle image upload.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        if (!$request->hasFile('image')) {
            return response()->json(['error' => 'No image provided'], 400);
        }

        $image = $request->file('image');
        $originalSize = $image->getSize();
        
        // Optimize and resize the image
        $optimizedImage = $this->optimizeImage($image);
        
        if (!$optimizedImage) {
            return response()->json(['error' => 'Failed to process image'], 500);
        }
        
        $filename = Str::random(20) . '.jpg'; // Always save as JPG for consistency
        $path = 'images/' . $filename;
        
        // Save optimized image
        Storage::disk('public')->put($path, $optimizedImage);
        $optimizedSize = Storage::disk('public')->size($path);
        
        return response()->json([
            'message' => 'Image uploaded successfully',
            'path' => $path,
            'url' => '/storage/' . $path,
            'original_size' => $originalSize,
            'optimized_size' => $optimizedSize,
            'size_reduction' => round((1 - $optimizedSize / $originalSize) * 100, 2) . '%',
        ], 201);
    }
    
    /**
     * Optimize and resize image using GD library
     */
    private function optimizeImage($imageFile)
    {
        $imagePath = $imageFile->getRealPath();
        $mimeType = $imageFile->getMimeType();
        
        // Create image resource from file
        switch ($mimeType) {
            case 'image/jpeg':
            case 'image/jpg':
                $sourceImage = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $sourceImage = imagecreatefrompng($imagePath);
                break;
            case 'image/gif':
                $sourceImage = imagecreatefromgif($imagePath);
                break;
            default:
                return null;
        }
        
        if (!$sourceImage) {
            return null;
        }
        
        // Get original dimensions
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);
        
        // Calculate new dimensions maintaining aspect ratio
        $ratio = min(self::MAX_WIDTH / $originalWidth, self::MAX_HEIGHT / $originalHeight);
        $newWidth = (int)($originalWidth * $ratio);
        $newHeight = (int)($originalHeight * $ratio);
        
        // Only resize if image is larger than max dimensions
        if ($newWidth >= $originalWidth && $newHeight >= $originalHeight) {
            $newWidth = $originalWidth;
            $newHeight = $originalHeight;
        }
        
        // Create new image with calculated dimensions
        $optimizedImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG
        if ($mimeType === 'image/png') {
            imagealphablending($optimizedImage, false);
            imagesavealpha($optimizedImage, true);
            $transparent = imagecolorallocatealpha($optimizedImage, 255, 255, 255, 127);
            imagefilledrectangle($optimizedImage, 0, 0, $newWidth, $newHeight, $transparent);
        }
        
        // Resize image
        imagecopyresampled(
            $optimizedImage,
            $sourceImage,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $originalWidth, $originalHeight
        );
        
        // Output to buffer as JPEG (smaller file size)
        ob_start();
        imagejpeg($optimizedImage, null, self::JPEG_QUALITY);
        $optimizedData = ob_get_contents();
        ob_end_clean();
        
        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($optimizedImage);
        
        return $optimizedData;
    }

    /**
     * Delete an uploaded image.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $path = $request->input('path');

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['message' => 'Image deleted successfully']);
        }

        return response()->json(['error' => 'Image not found'], 404);
    }
}

