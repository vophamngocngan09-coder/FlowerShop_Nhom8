<?php

namespace App\Http\Requests\Admin;

use App\Models\Flower;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFlowerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in([Flower::STATUS_ACTIVE, Flower::STATUS_INACTIVE])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'danh mục',
            'name' => 'tên sản phẩm',
            'description' => 'mô tả',
            'price' => 'giá bán',
            'stock' => 'tồn kho',
            'image' => 'hình ảnh',
            'status' => 'trạng thái',
        ];
    }
}
