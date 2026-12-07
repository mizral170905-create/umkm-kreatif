<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IdeaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:8', 'max:120'],
            'topic' => ['required', 'string', 'max:40'],
            'excerpt' => ['required', 'string', 'min:20', 'max:300'],
            'content' => ['required', 'string', 'min:200', 'max:20000'],
            'cover' => ['nullable', 'string', 'max:500'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'cover_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:3072'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul ide wajib diisi.',
            'title.min' => 'Judul minimal 8 karakter.',
            'topic.required' => 'Pilih topik untuk ide kamu.',
            'excerpt.required' => 'Tulis ringkasan singkat agar pembaca tertarik.',
            'excerpt.min' => 'Ringkasan minimal 20 karakter.',
            'content.required' => 'Isi ide belum ditulis.',
            'content.min' => 'Isi ide minimal 200 karakter agar bermanfaat bagi pembaca.',
            'cover_upload.image' => 'Sampul harus berupa gambar (JPG, PNG, WebP, atau SVG).',
            'cover_upload.max' => 'Ukuran sampul maksimal 3 MB.',
            'cover_upload.mimes' => 'Format sampul harus JPG, PNG, WebP, atau SVG.',
        ];
    }
}
