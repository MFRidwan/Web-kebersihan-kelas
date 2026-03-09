<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KriteriaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nama_kriteria' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'bobot' => 'required|integer|min:1|max:100',
            'tipe' => 'required|in:lantai,meja,jendela,papan_tulis,lemari,kebersihan_umum'
        ];
    }

    public function messages()
    {
        return [
            'nama_kriteria.required' => 'Nama kriteria harus diisi',
            'bobot.required' => 'Bobot harus diisi',
            'bobot.min' => 'Bobot minimal 1',
            'bobot.max' => 'Bobot maksimal 100',
            'tipe.required' => 'Tipe kriteria harus dipilih'
        ];
    }
}
