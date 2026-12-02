<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'name' => ['sometimes', 'string' ,'min:3'],
            'description' => ['sometimes', 'string', 'min:10'],
            'stock' => ['sometimes', 'numeric', 'min:1'],
            'price' => ['sometimes', 'numeric', 'min:1'],
            'file' => ['sometimes', 'file', 'mimes:png,jpg,jpeg']
        ];
    }

        public function messages()
    {
        return [
            'name.string' => 'Product name only string.',
            'name.min' => 'Product name to short',

            'description.string' => 'Product description only string.',
            'description.min' => 'Product description to short.',

            'price.numeric' => 'Product price only numeric',
            'price.min' => 'Product price to be more 0',

            'stock.numeric' => 'Product stock only number',
            'stock.min' => 'Product stock to be more 0',

            'picture.file' => 'Product picture only file',
            'picture.mimes' => 'Product picture only file format .jpg, .png, and .jpeg'
        ];
    }
}
