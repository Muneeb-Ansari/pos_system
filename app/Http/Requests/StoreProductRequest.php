<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       return auth()->user()->can('create', \App\Models\Product::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required',
            'sku'=>'required|unique:products,sku,NULL,id,tenant_id,'.auth()->user()->tenant_id,
            // 'price'=>'required|numeric|min:0',
            'stock_quantity'=>'required|integer|min:0',
            'low_stock_alert'=>'required|integer|min:0'
        ];
    }
}
