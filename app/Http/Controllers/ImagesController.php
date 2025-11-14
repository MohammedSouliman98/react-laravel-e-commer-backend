<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ImagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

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
    public function store(Request $request)
    {


        $product = product::find($request->product_id);
        if ($request->hasFile('image')) {
            $product->addMedia($request->file('image'))
                ->toMediaCollection();
        }
        return $request;
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return $product->getMedia('*');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Images $images)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Images $images)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Images $images)
    {
        //
    }
}
