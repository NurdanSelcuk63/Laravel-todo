<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    {
         $categories = \App\Models\Category::all();
         return view('pages.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        return view('pages.categories.create');    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
      $validatedData = $request->validated();
    

        Category::create($validatedData);
        return redirect () ->back()->with('success', 'Category created successfully.') ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category) : View
    {
        return view('pages.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category):View
    {
       
        return view('pages.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category) : RedirectResponse
    {
        $validatedData = $request->validated();

        $category->update($validatedData);
        return redirect() -> back() ->with('success', 'Category updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category) : RedirectResponse
    {
        $category->delete();
        return redirect(route('pages.categories.index'));
    }
}
