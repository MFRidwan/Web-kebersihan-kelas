<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($this->user),
            ],
            'role' => 'required|in:admin,penilai,guru',
            'nip' => 'nullable|string|max:20|unique:users,nip,' . $this->user,
            'is_active' => 'boolean',
            'kelas_id' => 'nullable|exists:kelas,id'
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = 'required|string|min:8';
        } else {
            $rules['password'] = 'nullable|string|min:8';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'role.required' => 'Role harus dipilih',
            'password.min' => 'Password minimal 8 karakter',
            'nip.unique' => 'NIP sudah terdaftar'
        ];
    }
}
