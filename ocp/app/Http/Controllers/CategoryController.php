<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required'
        ]);

        Category::create([
            'nom' => $request->nom
        ]);

        return back()->with('success', 'Category added');
    }

   public function edit($id)
{
    $category = Category::findOrFail($id);

    return view('categories.edit', compact('category'));
}

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'nom' => $request->nom
        ]);

        return redirect('/categories')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return back()->with('success', 'Deleted');
    }
}