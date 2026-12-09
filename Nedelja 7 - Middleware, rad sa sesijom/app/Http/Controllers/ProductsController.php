<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Testing\Fluent\Concerns\Has;
use function Laravel\Prompts\table;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DB::table('products');

        if($request->filled('kategorija')) {
            $query->where('category_id', $request->input('kategorija'));
        }

        if($request->filled('brend')) {
            $query->whereIn('brand_id', $request->input('brend'));
        }

        if($request->filled('cena_od')) {
            $query->where('price', '>=', $request->input('cena_od'));
        }

        if($request->filled('cena_do')) {
            $query->where('price', '<=', $request->input('cena_do'));
        }

        if($request->filled('na_stanju')) {
            $query->where('is_active', '=', '1');
        }

        $brands = DB::table('brands')->get();
        $categories = DB::table('categories')->get();
        $count = $query->count();
        $products = $query->paginate(10)->withQueryString();
        return view('products.index',
        [
            'products' => $products,
            'brands' => $brands,
            'categories' => $categories,
            'page' => "Televizori",
            'productsCount' => $count,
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
