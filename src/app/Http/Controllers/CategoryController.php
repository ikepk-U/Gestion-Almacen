<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->all());
        return redirect()->route('categories.index');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($request->all());
        return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // Borrado en cascada de productos si definiste foreign key en la tabla
        return redirect()->route('categories.index');
    }
    
    public function inventory()
    {
        // Trae categorías con sus productos (EAGER LOADING)
        $categories = \App\Models\Category::with('products')->get();
        // Para crear producto desde la vista, necesitaremos la lista de categorías (ya la tenemos)
        return view('categories.inventory', compact('categories'));
    }
}
