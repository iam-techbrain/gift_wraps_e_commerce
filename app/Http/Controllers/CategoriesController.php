<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;


class CategoriesController extends Controller
{
    public function Categoriesview()
    {
        $data['allData'] = Category::all();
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

        return redirect()->route('categories.view')->with($notification);
    }

    public function CategorieDelete($id)
    {
        $data = Category::findOrFail($id);

        if (!empty($data->image) && file_exists(public_path($data->image))) {
            @unlink(public_path($data->image));
        }

        $data->delete();

        $notification = [
            'message' => 'Category Deleted Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('categories.view')->with($notification);
    }
}
