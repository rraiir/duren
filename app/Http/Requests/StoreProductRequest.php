<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki otorisasi untuk melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Dapatkan aturan validasi untuk request penambahan durian baru.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'est_weight_gram' => ['required', 'integer', 'min:' . Product::MIN_WEIGHT_GRAM, 'max:10000'],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * Pesan error kustom berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori durian wajib dipilih.',
            'category_id.integer' => 'Kategori durian tidak valid.',
            'category_id.exists' => 'Kategori durian yang dipilih tidak ditemukan.',
            'est_weight_gram.required' => 'Berat timbang durian wajib diisi.',
            'est_weight_gram.integer' => 'Berat timbang harus berupa angka bulat dalam gram.',
            'est_weight_gram.min' => 'Berat timbang minimal ' . Product::MIN_WEIGHT_GRAM . ' gram.',
            'est_weight_gram.max' => 'Berat timbang maksimal 10.000 gram.',
        ];
    }
}
