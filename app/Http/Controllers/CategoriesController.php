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


    // public function CategoriesStore(Request $request){
    //     $categories = Category::where('name',$request->name)->first();
    //     if ($categories == true) {
    //         return redirect()->back()->with('success', 'All Ready Available');
    //         }
    //         else{

    //     	$validatedData = $request->validate([
    //     		'name' => 'required|unique:designations,name',

    //     	]);

    //     	$data = new Category();
    //     	$data->name = $request->name;
    //     	$data->save();
    // 		}
    //     	$notification = array(
    //     		'message' => 'categories Inserted Successfully',
    //     		'alert-type' => 'success'
    //     	);
    //      return redirect()->route('categories.view')->with($notification);

    //     }

    public function CategorieStore(Request $request)
    {
        $categories = Category::where('name', $request->name)->first();

        if ($categories == true) {

            return redirect()
                ->back()
                ->with('success', 'Already Available');
        } else {



            $data = new Category();

            $data->name = $request->name;
            $data->slug = $request->slug;
            $data->description = $request->description;
            $data->is_active = $request->is_active;

            if ($request->hasFile('image')) {

                $image = $request->file('image');

                $imageName = time() . '.' . $image->getClientOriginalExtension();

                $image->move(
                    public_path('uploads/categories'),
                    $imageName
                );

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

        $categories = Category::where('name', $request->name)->first();

        if ($categories == true) {

            return redirect()
                ->back()
                ->with('success', 'Already Available');
        } else {

            $data->name = $request->name;
            $data->slug = $request->slug;
            $data->description = $request->description;
            $data->is_active = $request->is_active;

            if ($request->hasFile('image')) {

                // Purani image delete karega
                if (
                    !empty($data->image) &&
                    file_exists(public_path($data->image))
                ) {
                    unlink(public_path($data->image));
                }

                $image = $request->file('image');

                $imageName = time() . '_' . uniqid() . '.' .
                    $image->getClientOriginalExtension();

                $image->move(
                    public_path('uploads/categories'),
                    $imageName
                );

                $data->image = 'uploads/categories/' . $imageName;
            }

            $data->save();
        }
        $notification = [
            'message' => 'Category Updated Successfully',
            'alert-type' => 'success'
        ];

        return redirect()->route('categories.view')->with($notification);
    }
}
