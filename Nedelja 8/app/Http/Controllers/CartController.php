<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index() {
        $cart = session()->get('cart');
        dd($cart);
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

//        $cart = session()->get('cart') ?? [];
//
//        foreach($cart as $p) {
//            if($p['productId'] == $productId) {
//                $p['cart_quantity'] = $p['cart_quantity']++;
//            } else {
//
//            }
//        }

        return response()->json(["success" => true], 200);
    }
}
