<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
        return [
            "naziv" => "required|min:3|unique:products,name",
            "brand_id" => ["required","exists:brands,id"],
            "category_id" => ["required","exists:categories,id"],
            "cena" => ["required", "numeric", "min:1"],
            "stara_cena" => ["nullable","numeric", "gt:cena"],
            "kolicina" => ["numeric", "min:0"],
            "kratak_opis" => ["required"],
        ];
    }

    public function messages(): array {
        return [
            "naziv.required" => "Naziv je obavezno polje.",
            "brand_id.required" => "Proizvodjac je obavezan podatak.",
            "brand_id.exists" => "Proizvodjac ne postoji.",
            "naziv.min" => "Minimalna duzina za naziv je :min karaktera.",
            "naziv.unique" => "Naziv proizvoda je vec u upotrebi."
        ];
    }
}
