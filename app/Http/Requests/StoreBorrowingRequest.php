<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['required', 'date', 'after:borrow_date'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $carts = auth()->user()->carts()->with('equipment')->get();

            if ($carts->isEmpty()) {
                $validator->errors()->add('cart', 'Keranjang pinjaman kosong.');
                return;
            }

            foreach ($carts as $cart) {
                if ($cart->quantity > $cart->equipment->available_stock) {
                    $validator->errors()->add('cart', "Stok {$cart->equipment->name} tidak mencukupi.");
                }
            }
        });
    }
}
