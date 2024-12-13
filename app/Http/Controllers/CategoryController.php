<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        // return $categories;
        return view('welcome', compact('categories'));
    }
    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'name.*' => 'required|unique_translation:categories,name',
        ]);

        $category = Category::create([
            'name' => $request->name,
        ]);

        if (!$category) {
            session()->flash('error', 'Error creating');
            return redirect()->back();
        }
        session()->flash('success', 'created successfully');
        return redirect()->back();
    }

    public function edit($id) {
        $category = Category::findOrFail($id);
        // return $category;
        return view('edit', compact('category'));
    }
}
