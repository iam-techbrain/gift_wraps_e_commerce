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
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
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

            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            $image = $request->file('image');

            $imageName = time() . '_main_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move($imagePath, $imageName);

            $data->image = 'uploads/products/' . $imageName;
        }

        $galleryImages = [];

        if ($request->hasFile('gallery')) {

            $galleryPath = public_path('uploads/products/gallery');

            if (!file_exists($galleryPath)) {
                mkdir($galleryPath, 0777, true);
            }

            foreach ($request->file('gallery') as $galleryImage) {

                $galleryImageName = time() . '_gallery_' . uniqid() . '.' .
                    $galleryImage->getClientOriginalExtension();

                $galleryImage->move($galleryPath, $galleryImageName);

                $galleryImages[] =
                    'uploads/products/gallery/' . $galleryImageName;
            }

            $data->gallery = $galleryImages;
        }

        $data->save();

        $notification = [
            'message' => 'Product Inserted Successfully',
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
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'stock_quantity' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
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
        | Update main product image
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

            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            $image = $request->file('image');

            $imageName = time() . '_main_' . uniqid() . '.' .
                $image->getClientOriginalExtension();

            $image->move($imagePath, $imageName);

            $data->image = 'uploads/products/' . $imageName;
        }

        /*
        |--------------------------------------------------------------------------
        | Update product gallery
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

            if (!file_exists($galleryPath)) {
                mkdir($galleryPath, 0777, true);
            }

            $galleryImages = [];

            foreach ($request->file('gallery') as $galleryImage) {
                $galleryImageName = time() . '_gallery_' . uniqid() . '.' .
                    $galleryImage->getClientOriginalExtension();

                $galleryImage->move(
                    $galleryPath,
                    $galleryImageName
                );

                $galleryImages[] =
                    'uploads/products/gallery/' . $galleryImageName;
            }

            $data->gallery = $galleryImages;
        }

        $data->save();

        $notification = [
            'message' => 'Product Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('product.view')
            ->with($notification);
    }

    public function ProductDelete($id)
    {
        $data = Product::findOrFail($id);

        if (!empty($data->image) && file_exists(public_path($data->image))) {
            @unlink(public_path($data->image));
        }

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

        $data->delete();

        $notification = [
            'message' => 'Product Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('product.view')
            ->with($notification);
    }
}
