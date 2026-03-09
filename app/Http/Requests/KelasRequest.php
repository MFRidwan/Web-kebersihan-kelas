<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KelasRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nama_kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'wali_kelas' => 'required|string|max:100',
            'total_siswa' => 'nullable|integer|min:0|max:100'
        ];
    }

    public function messages()
    {
        return [
            'nama_kelas.required' => 'Nama kelas harus diisi',
            'jurusan.required' => 'Jurusan harus diisi',
            'wali_kelas.required' => 'Wali kelas harus diisi',
            'total_siswa.integer' => 'Total siswa harus berupa angka',
            'total_siswa.max' => 'Total siswa maksimal 100 orang'
        ];
    }
}
