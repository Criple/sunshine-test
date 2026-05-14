<?php

namespace App\Http\Requests;

use App\Services\Category\DTO\CategoryDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CategoryRequest extends FormRequest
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
            'name' => 'required',
            'slug' => 'required',
            'parent_id' => 'nullable|exists:categories,id',
        ];
    }

    public function getData(): CategoryDTO
    {
        return new CategoryDTO(
            $this->route('id'),
            $this->input('name'),
            $this->input('slug'),
            $this->input('parent_id'),
        );
    }
}
