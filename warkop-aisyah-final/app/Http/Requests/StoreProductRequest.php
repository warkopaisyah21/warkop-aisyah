<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $price = (string) $this->input('price', '');

        if (! preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)$/', $price)) {
            throw ValidationException::withMessages(['price' => 'Masukkan harga dengan angka, contoh: 10.000.']);
        }

        $coldPrice = (string) $this->input('cold_price', '');
        if ($this->input('category') === 'Minuman' && $coldPrice !== '' && ! preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)$/', $coldPrice)) {
            throw ValidationException::withMessages(['cold_price' => 'Masukkan harga dingin dengan angka, contoh: 10.000.']);
        }

        $this->merge([
            'price' => str_replace('.', '', $price),
            'cold_price' => $this->input('category') === 'Minuman' && $coldPrice !== '' ? str_replace('.', '', $coldPrice) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:120'],
            'category'     => ['required', Rule::in(['Minuman', 'Makanan'])],
            'description'  => ['nullable', 'string', 'max:500'],
            'price'        => ['required', 'integer', 'min:0', 'max:100000000'],
            'cold_price'   => [Rule::requiredIf($this->input('category') === 'Minuman'), 'nullable', 'integer', 'min:0', 'max:100000000'],
            'emoji'        => ['nullable', 'string', 'max:12'],
            'image'        => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_available' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Foto menu wajib diunggah.',
            'image.image'    => 'File harus berupa gambar.',
            'image.mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max'      => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
