<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Helpers\ExcelCsvParser;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductlistingController extends Controller
{
    public function Productview()
    {
        $data['allData'] = Product::with('categorynew')->latest()->get();
        $data['categories'] = Category::select('id', 'name')->orderBy('name')->get();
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2560',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2560',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
        ], [
            'description.max' => 'Description text is too long! Maximum 10,000 characters allowed.',
            'image.max' => 'Main image file size must not exceed 2.5 MB.',
            'gallery.*.max' => 'Gallery image file size must not exceed 2.5 MB per image.',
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
            ->with('success', 'Product Inserted Successfully')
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2560',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2560',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
        ], [
            'description.max' => 'Description text is too long! Maximum 10,000 characters allowed.',
            'image.max' => 'Main image file size must not exceed 2.5 MB.',
            'gallery.*.max' => 'Gallery image file size must not exceed 2.5 MB per image.',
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
            ->with('success', 'Product Updated Successfully')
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

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product Status ' . $statusText . ' Successfully',
                'is_active' => $data->is_active
            ]);
        }

        return redirect()
            ->route('product.view')
            ->with('success', 'Product Status ' . $statusText . ' Successfully')
            ->with($notification);
    }

    /**
     * Quick inline update from product catalog list (category, featured, stock, status).
     */
    public function ProductQuickUpdate(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($request->has('category_id')) {
            $request->validate(['category_id' => 'required|exists:categories,id']);
            $product->category_id = $request->category_id;
        }

        if ($request->has('is_featured')) {
            $product->is_featured = (bool) $request->is_featured;
        }

        if ($request->has('stock_quantity')) {
            $request->validate(['stock_quantity' => 'required|integer|min:0']);
            $product->stock_quantity = (int) $request->stock_quantity;
        }

        if ($request->has('is_active')) {
            $product->is_active = (bool) $request->is_active;
        }

        $product->save();
        $product->load('categorynew');

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'product' => $product
        ]);
    }

    public function ProductDelete($id)
    {
        $product = Product::findOrFail($id);

        if (!empty($product->image) && file_exists(public_path($product->image))) {
            @unlink(public_path($product->image));
        }

        if (!empty($product->gallery)) {
            $galleryImages = is_array($product->gallery)
                ? $product->gallery
                : json_decode($product->gallery, true);

            if (is_array($galleryImages)) {
                foreach ($galleryImages as $galleryImage) {
                    if (!empty($galleryImage) && file_exists(public_path($galleryImage))) {
                        @unlink(public_path($galleryImage));
                    }
                }
            }
        }

        $product->delete();

        $notification = [
            'message' => 'Product Deleted Successfully',
            'alert-type' => 'success'
        ];

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product Deleted Successfully'
            ]);
        }

        return redirect()
            ->route('product.view')
            ->with('success', 'Product Deleted Successfully')
            ->with($notification);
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

    /**
     * Show Excel Import upload page.
     */
    public function ProductImportIndex()
    {
        $categories = Category::all();
        return view('admin.product.product_import', compact('categories'));
    }

    /**
     * Download Sample CSV / Excel Template.
     */
    public function ProductImportDownloadTemplate()
    {
        $csvContent = ExcelCsvParser::generateSampleCsvContent();
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="sample_product_import_template.csv"');
    }

    /**
     * Parse uploaded Excel/CSV file and save rows into session staging.
     */
    public function ProductImportParse(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:csv,txt,xlsx,xls|max:10240',
        ], [
            'excel_file.required' => 'Please select an Excel or CSV file to import.',
            'excel_file.mimes' => 'The file must be a valid CSV or Excel file (.csv, .xlsx, .xls).',
            'excel_file.max' => 'File size must not exceed 10 MB.',
        ]);

        $file = $request->file('excel_file');
        $extension = $file->getClientOriginalExtension();
        $filePath = $file->getRealPath();

        $parsedProducts = ExcelCsvParser::parse($filePath, $extension);

        if (empty($parsedProducts)) {
            return redirect()
                ->back()
                ->with('error', 'No valid product rows were found in the uploaded file. Please check the sample template format.');
        }

        // Store in session
        session(['staged_import_products' => $parsedProducts]);

        return redirect()->route('product.import.staging');
    }

    /**
     * Display staging page with parsed products for image selection.
     */
    public function ProductImportStaging()
    {
        $stagedProducts = session('staged_import_products', []);

        if (empty($stagedProducts)) {
            return redirect()
                ->route('product.import.index')
                ->with('error', 'No staged import data found. Please upload an Excel file first.');
        }

        $categories = Category::all();
        return view('admin.product.product_import_staging', compact('stagedProducts', 'categories'));
    }

    /**
     * Process final import with uploaded images.
     */
    public function ProductImportProcess(Request $request)
    {
        $productsData = $request->input('products', []);

        if (empty($productsData)) {
            return redirect()
                ->route('product.import.index')
                ->with('error', 'No product data submitted.');
        }

        $importedCount = 0;
        $skippedCount = 0;

        foreach ($productsData as $index => $itemData) {
            $hasMainImage = $request->hasFile("products.{$index}.image");

            // Require main image to import product
            if (!$hasMainImage) {
                $skippedCount++;
                continue;
            }

            $name = trim($itemData['name'] ?? '');
            if (empty($name)) {
                $skippedCount++;
                continue;
            }

            // Generate unique slug
            $baseSlug = Str::slug($name);
            $slug = $baseSlug;
            $counter = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // SKU check/generation
            $sku = trim($itemData['sku'] ?? '');
            if (empty($sku) || Product::where('sku', $sku)->exists()) {
                $sku = 'SKU-' . strtoupper(Str::random(6)) . '-' . time();
            }

            $product = new Product();
            $product->category_id = $itemData['category_id'] ?? (Category::first()->id ?? 1);
            $product->name = $name;
            $product->slug = $slug;
            $product->sku = $sku;
            $product->description = $itemData['description'] ?? null;
            $product->price = isset($itemData['price']) && is_numeric($itemData['price']) ? (float)$itemData['price'] : 0.00;
            $product->sale_price = isset($itemData['sale_price']) && is_numeric($itemData['sale_price']) && $itemData['sale_price'] !== '' ? (float)$itemData['sale_price'] : null;
            $product->stock_quantity = isset($itemData['stock_quantity']) && is_numeric($itemData['stock_quantity']) ? (int)$itemData['stock_quantity'] : 0;
            $product->is_featured = isset($itemData['is_featured']) && $itemData['is_featured'] ? 1 : 0;
            $product->is_active = isset($itemData['is_active']) && $itemData['is_active'] ? 1 : 0;

            // Process main image
            $imageFile = $request->file("products.{$index}.image");
            $imagePath = public_path('uploads/products');
            $imageName = $this->compressAndSaveImage($imageFile, $imagePath, 'main', 1200, 80);
            $product->image = 'uploads/products/' . $imageName;

            // Process gallery images if present
            if ($request->hasFile("products.{$index}.gallery")) {
                $galleryFiles = $request->file("products.{$index}.gallery");
                $galleryPath = public_path('uploads/products/gallery');
                $galleryImages = [];

                foreach ($galleryFiles as $gFile) {
                    $gName = $this->compressAndSaveImage($gFile, $galleryPath, 'gallery', 1200, 80);
                    $galleryImages[] = 'uploads/products/gallery/' . $gName;
                }

                $product->gallery = $galleryImages;
            }

            $product->save();
            $importedCount++;
        }

        // Clear session staging
        session()->forget('staged_import_products');

        if ($importedCount === 0) {
            return redirect()
                ->route('product.import.staging')
                ->with('error', 'No products were imported. Primary Main Image is required for each imported product.');
        }

        $msg = "{$importedCount} Products Imported Successfully!";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} items skipped due to missing primary image).";
        }

        return redirect()
            ->route('product.view')
            ->with('success', $msg);
    }
}
