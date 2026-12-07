<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //**INDEX */
    public function index(){
        $categoris = Category::get();
        // dd($categoris);
        return view('backend.category.category', compact('categoris'));
    }
}
