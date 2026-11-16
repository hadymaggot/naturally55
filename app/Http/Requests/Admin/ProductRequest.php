<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0|max:9999999999.99',
            'deskripsi' => 'required|string|max:255',
            'status' => 'required|in:ada,hampir_habis,habis',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000',
            'tokopedia_url' => 'nullable|url:http,https|max:2048',
            'kategori_id' => 'required|exists:categories,id_kategori',
        ];
    }

    public function messages(): array
    {
        return [
            'image.image' => 'Foto harus berupa gambar JPG, PNG, atau WEBP.',
            'image.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
            'image.dimensions' => 'Ukuran foto minimal 300x300 piksel dan maksimal 4000x4000 piksel.',
        ];
    }
}
