<?php

namespace App\Http\Controllers;

use App\Http\Requests\productRequest;
use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return  product::all();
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
    public function store(productRequest $request)
    {
        $validate =   $request->validated();

        product::create($validate);
        return response()->json([
            'data' => 'category created successfuly'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return $product;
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
    public function update(productRequest $request, product $product)
    {

        $validate =  $request->validated();
        $product->update($validate);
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
