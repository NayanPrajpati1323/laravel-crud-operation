<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //Display a listing of the resource.
    public function index()
    {
        $categories = \App\Models\Category::all();
        return view('categories.index', ['categories' => $categories]);
    }

    //Show the form for creating a new resource.
    public function create()
    {
        return view('categories.create');
    }

    //Store a newly created resource in storage.
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'email' => 'required|email|unique:categories,email',
            'batch' => 'nullable|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        $category = new Category();
        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->email = $request->input('email');
        $category->batch = $request->input('batch');
        $category->status = $request->input('status');
        $category->save();

        return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    
    //Display the specified resource.
    public function show(Category $category)
    {
        return view('categories.show');
    }

    // Show the form for editing the specified resource.
    public function edit(Category $category)
    {

        $category = \App\Models\Category::find($category->id);
        return view('categories.edit', ['category' => $category]);      
    }

    // Update the specified resource in storage.
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'email' => 'required|email|unique:categories,email,' . $category->id,
            'batch' => 'nullable|string|max:255',
            'status' => 'required|in:0,1',
        ]);

        $category = \App\Models\Category::find($category->id);
        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->email = $request->input('email');
        $category->batch = $request->input('batch');
        $category->status = $request->input('status');
        $category->save();

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    // Remove the specified resource from storage.
    public function destroy(Category $category)
    {
        $category = Category::find($category->id);
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');

    }
}
