<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\updateProductRequest;
use App\Http\Resources\productResource;
use App\Models\category;
use App\Models\product;

use function Laravel\Prompts\select;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = product::all();

        return productResource::collection($product);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        // dd($request->all());
        $product =  product::create($request->validated());
        return response()->json([
            'data' => $product,
            'message' => 'product created successfuly'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return new productResource($product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateProductRequest $request, product $product)
    {
        $product->update($request->validated());
        return response()->json([
            'data' => $product
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {

        $product->delete();
        return response()->json([
            'message' => 'deleted successfuly'
        ]);
    }
}
