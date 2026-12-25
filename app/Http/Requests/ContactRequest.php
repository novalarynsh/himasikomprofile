<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email:rfc,dns', 'max:255'],
            'phone'   => ['nullable', 'string', 'regex:/^[0-9+\-\(\)\s]{8,20}$/'],
            'subject' => ['required', 'string', 'min:5', 'max:200'],
            'message' => ['required', 'string', 'min:20', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'name.min'         => 'Nama minimal 2 karakter.',
            'email.required'   => 'Alamat email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'phone.regex'      => 'Format nomor telepon tidak valid.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'subject.min'      => 'Subjek minimal 5 karakter.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.min'      => 'Pesan minimal 20 karakter.',
            'message.max'      => 'Pesan maksimal 2000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name'    => 'Nama',
            'email'   => 'Email',
            'phone'   => 'Nomor Telepon',
            'subject' => 'Subjek',
            'message' => 'Pesan',
        ];
    }
}
