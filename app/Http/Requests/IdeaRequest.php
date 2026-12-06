<?php

namespace App\Http\Requests;

use App\Models\Idea;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'cover' => ['required', 'string', Rule::in(Idea::COVER_PRESETS)],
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
            'cover.required' => 'Pilih sampul untuk ide kamu.',
            'cover.in' => 'Sampul yang dipilih tidak tersedia.',
        ];
    }
}
