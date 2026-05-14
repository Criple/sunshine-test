<?php

namespace App\Http\Requests;

use App\Services\Product\DTO\ProductDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required',
            'description' => 'string',
            'price' => 'required|numeric',
            'categories' => 'required|array',
            'in_stock' => 'required|bool',
        ];
    }

    public function getData(): ProductDTO
    {
        return new ProductDTO(
            $this->route('id'),
            $this->input('title'),
            $this->input('description'),
            $this->input('price'),
            $this->input('categories'),
            $this->input('in_stock')
        );
    }
}
