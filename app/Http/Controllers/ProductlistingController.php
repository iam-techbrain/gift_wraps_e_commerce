<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductlistingController extends Controller
{
    public function Productview()
    {
        $data['allData'] = Product::all();
        return view('admin.product.product_view', $data);
    }

    public function ProductAdd()
    {
        $data['allData'] = Category::all();
        return view('admin.product.product_add', $data);
    }



    public function ProductStore(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            'sku' => 'required|string|max:255|unique:products,sku',
            'description' => 'nullable|string|max:10000',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
        ], [
            'description.max' => 'Description text is too long! Maximum 10,000 characters allowed.',
            'image.max' => 'Main image file size must not exceed 10 MB.',
            'gallery.*.max' => 'Gallery image file size must not exceed 10 MB per image.',
        ]);

        $data = new Product();

        $data->category_id = $request->category_id;
        $data->name = $request->name;
        $data->slug = $request->slug;
        $data->sku = $request->sku;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->sale_price = $request->sale_price;
        $data->stock_quantity = $request->stock_quantity;
        $data->is_featured = $request->is_featured;
        $data->is_active = $request->is_active;

        if ($request->hasFile('image')) {
            $imagePath = public_path('uploads/products');
            $imageName = $this->compressAndSaveImage($request->file('image'), $imagePath, 'main', 1200, 80);
            $data->image = 'uploads/products/' . $imageName;
        }

        $galleryImages = [];

        if ($request->hasFile('gallery')) {
            $galleryPath = public_path('uploads/products/gallery');

            foreach ($request->file('gallery') as $galleryImage) {
                $galleryImageName = $this->compressAndSaveImage($galleryImage, $galleryPath, 'gallery', 1200, 80);
                $galleryImages[] = 'uploads/products/gallery/' . $galleryImageName;
            }

            $data->gallery = $galleryImages;
        }

        $data->save();

        $notification = [
            'message' => 'Product Inserted Successfully (Image Compressed & Optimized)',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('product.view')
            ->with($notification);
    }


    public function ProductEdit($id)
    {
        $editData = Product::findOrFail($id);
        $allData = Category::all();

        return view('admin.product.product_edit', compact('editData', 'allData'));
    }


    public function ProductUpdate(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $id,
            'sku' => 'required|string|max:255|unique:products,sku,' . $id,
            'description' => 'nullable|string|max:10000',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
        ], [
            'description.max' => 'Description text is too long! Maximum 10,000 characters allowed.',
            'image.max' => 'Main image file size must not exceed 10 MB.',
            'gallery.*.max' => 'Gallery image file size must not exceed 10 MB per image.',
        ]);

        $data = Product::findOrFail($id);

        $data->category_id = $request->category_id;
        $data->name = $request->name;
        $data->slug = $request->slug;
        $data->sku = $request->sku;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->sale_price = $request->sale_price;
        $data->stock_quantity = $request->stock_quantity;
        $data->is_featured = $request->is_featured;
        $data->is_active = $request->is_active;

        /*
        |--------------------------------------------------------------------------
        | Update main product image with compression
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {
            if (
                !empty($data->image) &&
                file_exists(public_path($data->image))
            ) {
                @unlink(public_path($data->image));
            }

            $imagePath = public_path('uploads/products');
            $imageName = $this->compressAndSaveImage($request->file('image'), $imagePath, 'main', 1200, 80);
            $data->image = 'uploads/products/' . $imageName;
        }

        /*
        |--------------------------------------------------------------------------
        | Update product gallery with compression
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('gallery')) {
            if (!empty($data->gallery)) {
                $oldGalleryImages = is_array($data->gallery)
                    ? $data->gallery
                    : json_decode($data->gallery, true);

                if (is_array($oldGalleryImages)) {
                    foreach ($oldGalleryImages as $oldGalleryImage) {
                        if (
                            !empty($oldGalleryImage) &&
                            file_exists(public_path($oldGalleryImage))
                        ) {
                            @unlink(public_path($oldGalleryImage));
                        }
                    }
                }
            }

            $galleryPath = public_path('uploads/products/gallery');
            $galleryImages = [];

            foreach ($request->file('gallery') as $galleryImage) {
                $galleryImageName = $this->compressAndSaveImage($galleryImage, $galleryPath, 'gallery', 1200, 80);
                $galleryImages[] = 'uploads/products/gallery/' . $galleryImageName;
            }

            $data->gallery = $galleryImages;
        }

        $data->save();

        $notification = [
            'message' => 'Product Updated Successfully (Image Compressed & Optimized)',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('product.view')
            ->with($notification);
    }

    public function ProductToggleStatus($id)
    {
        $data = Product::findOrFail($id);
        $data->is_active = !$data->is_active;
        $data->save();

        $statusText = $data->is_active ? 'Activated' : 'Deactivated';
        $notification = [
            'message' => 'Product Status ' . $statusText . ' Successfully',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('product.view')
            ->with($notification);
    }

    public function ProductDelete($id)
    {
        return $this->ProductToggleStatus($id);
    }

    /**
     * Resizes and compresses uploaded image using GD library to reduce file size.
     */
    private function compressAndSaveImage($file, $destinationDirectory, $prefix = 'img', $maxWidth = 1200, $quality = 80)
    {
        if (!file_exists($destinationDirectory)) {
            mkdir($destinationDirectory, 0777, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        $filename = time() . '_' . $prefix . '_' . uniqid() . '.' . $extension;
        $fullPath = $destinationDirectory . '/' . $filename;

        // Fallback to standard move if GD extension is not loaded
        if (!extension_loaded('gd')) {
            $file->move($destinationDirectory, $filename);
            return $filename;
        }

        $realPath = $file->getRealPath();
        $mime = $file->getMimeType();
        $imageInfo = @getimagesize($realPath);

        if (!$imageInfo) {
            $file->move($destinationDirectory, $filename);
            return $filename;
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];

        // Create GD resource from file based on mime type
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
            case 'image/pjpeg':
                $sourceImage = @imagecreatefromjpeg($realPath);
                break;
            case 'image/png':
                $sourceImage = @imagecreatefrompng($realPath);
                break;
            case 'image/webp':
                $sourceImage = @imagecreatefromwebp($realPath);
                break;
            default:
                $sourceImage = null;
                break;
        }

        if (!$sourceImage) {
            $file->move($destinationDirectory, $filename);
            return $filename;
        }

        // Calculate compressed/resized dimensions maintaining aspect ratio
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        $targetImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve alpha transparency for PNG / WEBP
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
            $transparent = imagecolorallocatealpha($targetImage, 255, 255, 255, 127);
            imagefilledrectangle($targetImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($targetImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Save image with reduced quality / size
        if ($extension === 'png') {
            // PNG quality scale is 0 (no compression) to 9
            $pngQuality = (int) round((100 - $quality) / 10);
            imagepng($targetImage, $fullPath, $pngQuality);
        } elseif ($extension === 'webp') {
            imagewebp($targetImage, $fullPath, $quality);
        } else {
            imagejpeg($targetImage, $fullPath, $quality);
        }

        imagedestroy($sourceImage);
        imagedestroy($targetImage);

        return $filename;
    }
}
