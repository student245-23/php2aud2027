<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proizvodi = [
          [
              "id" => 1,
              "name" => 'Samsung 43" Crystal UHD 8K Smart TV UE43CU7172',
              "desc" => '43" · 4K UHD · Tizen · HDR10+',
              "available" => false,
              "oldPrice" => 45000,
              "newPrice" => 38000
          ]
        ];
        return view('products.index',
        [
            'products' => $proizvodi,
            'page' => "Televizori"
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validacija
        //Unos u bazu
        //Redirekcija
        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
