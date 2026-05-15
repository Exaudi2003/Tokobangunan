<?php

namespace App\Http\Requests;

use App\Models\Cart;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return !Auth::user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'recipient_name' => 'required|string|max:100',
            'recipient_phone' => 'required|string|max:13|regex:/^[0-9]+$/',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();

            if ($cartItems->isEmpty()) {
                $validator->errors()->add('cart', 'Keranjang belanja kosong.');
                return;
            }

            foreach ($cartItems as $item) {
                if ($item->product->stock < $item->quantity) {
                    $validator->errors()->add(
                        'stock_' . $item->product_id,
                        'Stok ' . $item->product->name . ' tidak cukup. Tersedia: ' . $item->product->stock
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor telepon wajib diisi.',
            'recipient_phone.regex' => 'Nomor telepon hanya boleh angka.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
        ];
    }
}
