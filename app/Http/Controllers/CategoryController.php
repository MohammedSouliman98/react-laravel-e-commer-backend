<?php

namespace App\Http\Controllers;

use App\Http\Requests\updateCategoryRequest;
use App\Http\Resources\categoryResource;
use App\Models\category;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return  categoryResource::collection(category::all());

        /**
         * Show the form for creating a new resource.
         */
    }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $request->validate([
            'name' => 'required|string|min:5',
            'images' => 'nullable|image|max:2048'
        ]);
        $category =  category::create([
            'name' => $request->name
        ]);
        if ($request->hasFile('images')) {
            $category->addMedia($request->file('images'))
                ->toMediaCollection();
        }
        return response()->json([
            'data' => 'category created successfuly'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        return new categoryResource($category);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateCategoryRequest $request, category $category)
    {

        $request->validated();
        $category->update([
            'name' => $request->name
        ]);
        if ($request->hasFile('images')) {
            $oldMedia = $category->getFirstMedia();

            if ($oldMedia) {
                $oldMedia->delete();
            }

            $category->addMedia($request->file('images'))
                ->toMediaCollection();
        }
        return response()->json([
            'data' => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {

        $category->delete();
        return response()->json([
            'message' => 'deleted successfuly'
        ]);
    }
}
