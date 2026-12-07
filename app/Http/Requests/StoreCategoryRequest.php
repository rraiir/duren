<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    /**
     * Tentukan apakah pengguna memiliki otorisasi untuk melakukan request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi nama, slug otomatis jika kosong, dan deskripsi sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $name = trim((string) $this->input('name', ''));
        $rawSlug = trim((string) $this->input('slug', ''));
        $description = trim((string) $this->input('description', ''));
        $pricePerKg = $this->filled('price_per_kg')
            ? rupiahToNumber((string) $this->input('price_per_kg'))
            : null;

        $this->merge([
            'name' => $name,
            'slug' => Str::slug($rawSlug !== '' ? $rawSlug : $name),
            'description' => $description !== '' ? $description : null,
            'price_per_kg' => $pricePerKg,
        ]);
    }

    /**
     * Dapatkan aturan validasi untuk penambahan kategori durian baru.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('categories', 'slug')],
            'price_per_kg' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'description' => ['nullable', 'string', 'max:1000'],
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
            'name.required' => 'Nama kategori durian wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'slug.required' => 'Slug kategori wajib diisi.',
            'slug.max' => 'Slug kategori maksimal 120 karakter.',
            'slug.unique' => 'Slug kategori ini sudah digunakan oleh kategori lain.',
            'price_per_kg.required' => 'Tarif per kilogram wajib diisi.',
            'price_per_kg.integer' => 'Tarif per kilogram harus berupa angka yang valid.',
            'price_per_kg.min' => 'Tarif per kilogram minimal Rp1.000.',
            'price_per_kg.max' => 'Tarif per kilogram maksimal Rp10.000.000.',
            'description.max' => 'Deskripsi kategori maksimal 1000 karakter.',
        ];
    }
}
