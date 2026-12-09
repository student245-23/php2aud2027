<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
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
    public function edit($id)
    {
        return view('products.edit', [
            "product" => Product::findOrFail($id),
            "categories" => Category::all(),
            "brands" => Brand::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->input('naziv');
        $product->category_id = $request->input('category_id');
        $product->brand_id = $request->input('brand_id');
        $product->price = $request->input('cena');
        $product->old_price = $request->input('stara_cena');
        $product->description = $request->input('opis');
        $product->short_description = $request->input('kratak_opis');

        if($request->has('slika')) {
            $path = $request->file('slika')->store('images', 'public');
            $product->image = $path;
        }

        $product->save();

        return redirect()->back()->with("success", "Uspesno izmenjen proizvod.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();
        return redirect()->back()->with('success', 'Product has been deleted');
    }
}
