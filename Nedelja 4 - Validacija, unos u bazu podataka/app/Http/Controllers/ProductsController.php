<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Laravel\Prompts\table;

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
        return view('products.create', [
            'categories' => DB::table('categories')->get(),
            'brands' => DB::table('brands')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateProductRequest $request)
    {
        try {
            $name = $request->input('naziv');
            $category_id = $request->input('category_id');
            $brand_id = $request->input('brand_id');
            $price = $request->input('cena');
            $oldPrice = $request->input('stara_cena');
            $quantity = $request->input('kolicina');
            $description = $request->input('opis');
            $shortDescription = $request->input('kratak_opis');

            DB::table('products')->insert([
                "name" => $name,
                "category_id" => $category_id,
                "brand_id" => $brand_id,
                "price" => $price,
                "old_price" => $oldPrice,
                "price" => $price,
                "quantity" => $quantity,
                "description" => $description,
                "short_description" => $shortDescription
            ]);

            return redirect()->route('products.index');
        } catch (\Exception $exception){
            $txt = uuid_create();
            Log::error($txt . " " . $exception->getMessage());
            return view('error_page', [
                'errorCode' => $txt
            ]);
        }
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
