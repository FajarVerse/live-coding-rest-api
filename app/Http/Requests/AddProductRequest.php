<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class AddProductRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:3'],
            'description' => ['required', 'string', 'min:10'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'numeric', 'min:1'],
            'picture' => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:2048'],
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'name.required' => 'Product name is required.',
            'name.string' => 'Product name only string.',
            'name.min' => 'Product name to short',

            'description.required' => 'Product description is required.',
            'description.string' => 'Product description only string.',
            'description.min' => 'Product description to short.',

            'price.required' => 'Product price is required',
            'price.numeric' => 'Product price only numeric',
            'price.min' => 'Product price to be more 0',

            'stock.required' => 'Product stock is required',
            'stock.numeric' => 'Product stock only number',
            'stock.min' => 'Product stock to be more 0',

            'picture.required' => 'Product picture is required',
            'picture.file' => 'Product picture only file',
            'picture.mimes' => 'Product picture only file format .jpg, .png, and .jpeg'
        ];
    }
}
