<?php

namespace App\Http\Requests;

use App\Services\Product\DTO\ProductFilterDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class GetFilteredProductsRequest extends FormRequest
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
            'category' => 'nullable|string',
            'in_stock' => 'nullable|string',
        ];
    }

    public function getData(): ProductFilterDTO
    {
        return new ProductFilterDTO(
            $this->input('category'),
            $this->input('in_stock')
        );
    }
}
