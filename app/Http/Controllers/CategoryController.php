<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        if (!auth()->user()->can('view-categories')) {
            abort(403);
        }
        
        $categories = Category::all();

        return view('category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('create-categories')) {
            abort(403);
        }
        
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-categories')) {
            abort(403);
        }
        
        $validated = $request->validate([
            'name' =>'required|string|max:225|unique:categories,name'
        ]);

         Category::create($validated);

        return redirect()->route('category.index')
            ->with('Success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        if (!auth()->user()->can('view-categories')) {
            abort(403);
        }
        
        return redirect()->route('category.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (!auth()->user()->can('edit-categories')) {
            abort(403);
        }
        
        $category = Category::findOrFail($id);

        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (!auth()->user()->can('edit-categories')) {
            abort(403);
        }
        
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:225|unique:categories,name,' . $category->id,
        ]);

        $category->update($validated);

        return redirect()->route('category.index')
            ->with('Success', 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!auth()->user()->can('delete-categories')) {
            abort(403);
        }
        
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()->route('category.index')
            ->with('Success', 'Category deleted successfully');
    }
}
