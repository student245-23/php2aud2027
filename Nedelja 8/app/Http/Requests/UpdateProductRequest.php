<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $productId = $this->route()->parameter('id'); //citanje parametra iz rute
        //Ako bi slali hidden polje kroz formu $this->request->get("productId");

        return [
            "naziv" =>  ["required", "min:3", Rule::unique("products", "name")->ignore($productId)],
            "brand_id" => ["required","exists:brands,id"],
            "category_id" => ["required","exists:categories,id"],
            "cena" => ["required", "numeric", "min:1"],
            "stara_cena" => ["nullable","numeric", "gt:cena"],
            "kolicina" => ["numeric", "min:0"],
            "kratak_opis" => ["required"],
            "slika" => ["nullable", "image", "mimes:jpg,jpeg,png", "max:2048"],
        ];
    }
}
