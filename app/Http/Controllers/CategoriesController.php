<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;


class CategoriesController extends Controller
{
    public function Categoriesview()
    {
        $data['allData'] = Category::withCount('products')->latest()->get();
        return view('admin.categories.categorie_view', $data);
    }

    public function CategoriesAdd()
    {
        return view('admin.categories.categorie_add');
    }

    public function CategorieStore(Request $request)
    {
        $categories = Category::where('name', $request->name)->first();

        if ($categories == true) {
            return redirect()
                ->back()
                ->with('error', 'Category name already exists!');
        } else {
            $data = new Category();
            $data->name = $request->name;
            $data->slug = $request->slug;
            $data->description = $request->description;
            $data->is_active = $request->is_active;

            if ($request->hasFile('image')) {
                $imagePath = public_path('uploads/categories');

                if (!file_exists($imagePath)) {
                    mkdir($imagePath, 0777, true);
                }

                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($imagePath, $imageName);

                $data->image = 'uploads/categories/' . $imageName;
            }

            $data->save();
        }

        $notification = [
            'message' => 'Category Inserted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('categories.view')
            ->with('success', 'Category Inserted Successfully')
            ->with($notification);
    }

    public function CategorieEdit($id)
    {
        $editData = Category::findOrFail($id);
        return view('admin.categories.categorie_edit', compact('editData'));
    }

    public function CategorieUpdate(Request $request, $id)
    {
        $data = Category::findOrFail($id);

        $data->name = $request->name;
        $data->slug = $request->slug;
        $data->description = $request->description;
        $data->is_active = $request->is_active;

        if ($request->hasFile('image')) {
            if (!empty($data->image) && file_exists(public_path($data->image))) {
                @unlink(public_path($data->image));
            }

            $imagePath = public_path('uploads/categories');

            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move($imagePath, $imageName);

            $data->image = 'uploads/categories/' . $imageName;
        }

        $data->save();

        $notification = [
            'message' => 'Category Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()
            ->route('categories.view')
            ->with('success', 'Category Updated Successfully')
            ->with($notification);
    }

    public function CategorieToggleStatus($id)
    {
        $data = Category::findOrFail($id);
        $data->is_active = !$data->is_active;
        $data->save();

        $statusText = $data->is_active ? 'Activated' : 'Deactivated';
        $notification = [
            'message' => 'Category Status ' . $statusText . ' Successfully',
            'alert-type' => 'success'
        ];

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category Status ' . $statusText . ' Successfully',
                'is_active' => $data->is_active
            ]);
        }

        return redirect()
            ->route('categories.view')
            ->with('success', 'Category Status ' . $statusText . ' Successfully')
            ->with($notification);
    }

    public function CategorieDelete($id)
    {
        $category = Category::findOrFail($id);

        $productCount = $category->products()->count();
        if ($productCount > 0) {
            $notification = [
                'message' => "Cannot delete category! It contains {$productCount} product(s). Please reassign or delete the products first.",
                'alert-type' => 'error'
            ];

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete category! It contains {$productCount} product(s). Please reassign or delete the products first."
                ], 422);
            }

            return redirect()
                ->route('categories.view')
                ->with('error', "Cannot delete category! It contains {$productCount} product(s). Please reassign or delete the products first.")
                ->with($notification);
        }

        if (!empty($category->image) && file_exists(public_path($category->image))) {
            @unlink(public_path($category->image));
        }

        $category->delete();

        $notification = [
            'message' => 'Category Deleted Successfully',
            'alert-type' => 'success'
        ];

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Category Deleted Successfully'
            ]);
        }

        return redirect()
            ->route('categories.view')
            ->with('success', 'Category Deleted Successfully')
            ->with($notification);
    }
}
