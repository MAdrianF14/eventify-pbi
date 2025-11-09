<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPenyelenggara();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'type' => 'required|in:seminar,workshop,pelatihan',
            'event_mode' => 'required|in:online,offline',
            'event_date' => 'required|date|after:now',
            'location' => 'required_if:event_mode,offline|nullable|string|max:255',
            'registration_link' => 'nullable|url|max:255',
            'organizer' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul event harus diisi.',
            'description.required' => 'Deskripsi event harus diisi.',
            'description.min' => 'Deskripsi minimal 50 karakter.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
            'event_date.after' => 'Tanggal event harus setelah hari ini.',
            'location.required_if' => 'Lokasi harus diisi untuk event offline.',
        ];
    }
}