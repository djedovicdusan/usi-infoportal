<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryStoreRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        return view('category.index', [
            'categories' => Category::withCount('articles')->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('category.create', [
            'category' => new Category,
        ]);
    }

    public function store(CategoryStoreRequest $request): RedirectResponse
    {
        Category::create($request->validated());

        return redirect()->route('categories.index')->with('poruka', 'Kategorija je dodata');
    }

    public function edit(Request $request, Category $category): View
    {
        return view('category.edit', [
            'category' => $category,
        ]);
    }

    public function update(CategoryUpdateRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('poruka', 'Kategorija je sačuvana');
    }

    // Kategorija sa clancima se ne brise: strani kljuc category_id nema cascade
    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return redirect()->route('categories.index')->with('greska', 'Kategorija ima članke i ne može da se obriše');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('poruka', 'Kategorija je obrisana');
    }
}
