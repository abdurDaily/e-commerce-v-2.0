<?php

namespace App\Http\Controllers\Backend\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    //* INDEX (top level categories with all nested sub categories)
    public function index()
    {
        $categories = Category::whereNull('category_id')->with('subcategories')->get();
        $total = Category::count();
        return view('backend.category.category', compact('categories', 'total'));
    }

    //* STORE (no parent = top level category, parent selected = sub category of that parent)
    public function store(Request $request)
    {
        $request->validate([
            'parent_id' => 'nullable|exists:categories,id',
            'name' => [
                'required',
                'string',
                'max:255',
                // same name not allowed twice under the same parent
                Rule::unique('categories', 'category_name')->where('category_id', $request->input('parent_id')),
            ],
        ]);

        Category::create([
            'category_name' => $request->name,
            'category_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Category added successfully!');
    }

    //* DELETE (also deletes all its sub categories via cascade)
    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Deleted successfully!');
    }
}
