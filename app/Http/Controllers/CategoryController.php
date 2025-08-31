<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRquest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRquest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return response()->json([
            'Message' => 'Category created successfully',
            'Category' => $category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return response()->json([
            'Category' => $category
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRquest $request, Category $category)
    {
        $category->update($request->validated());
        return response()->json([
            'Category updated' => $category
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
    }

    public function getCategoriesTasks($id)
    {
        $tasks = Category::findOrFail($id)->tasks;
        return response()->json(['Tasks' => $tasks], 200);
    }
}
