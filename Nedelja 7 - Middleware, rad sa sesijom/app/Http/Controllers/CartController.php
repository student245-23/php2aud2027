<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index() {
        return view('cart');
    }

    public  function store(Request $request)
    {
        $productId = $request->input('productId');

        $product = DB::table("products")
            ->where("id", "=", $productId)
            ->first();

        if(!$product) {
            return response()->json([
                "error" => "Product not found."
            ], 404);
        }

        if(!session()->has("cart")) {
            session()->put("cart", []);
        }

        session()->push("cart", $product);

        return response()->json(["success" => true], 200);
    }
}
