<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isBuyer();
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s().]{8,20}$/'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'recipient_name.required' => 'Vui lòng nhập tên người nhận.',
            'recipient_name.max' => 'Tên người nhận tối đa 120 ký tự.',
            'phone.required' => 'Vui lòng nhập số điện thoại nhận hàng.',
            'phone.regex' => 'Số điện thoại nhận hàng chưa đúng định dạng.',
            'address.required' => 'Vui lòng nhập địa chỉ nhận hàng.',
            'address.max' => 'Địa chỉ nhận hàng tối đa 255 ký tự.',
            'note.max' => 'Ghi chú tối đa 500 ký tự.',
        ];
    }
}
