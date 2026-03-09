<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\KriteriaPenilaian;

class PenilaianRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'kelas_id' => 'required|exists:kelas,id',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'catatan' => 'nullable|string|max:500'
        ];

        // Validasi dinamis untuk setiap kriteria
        $kriterias = KriteriaPenilaian::all();
        foreach ($kriterias as $kriteria) {
            $rules['kriteria_' . $kriteria->id] = 'required|numeric|min:0|max:100';
        }

        return $rules;
    }

    public function messages()
    {
        $messages = [
            'kelas_id.required' => 'Kelas harus dipilih.',
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.max' => 'Ukuran gambar maksimal 10MB.'
        ];

        $kriterias = KriteriaPenilaian::all();
        foreach ($kriterias as $kriteria) {
            $messages['kriteria_' . $kriteria->id . '.required'] = 'Nilai ' . $kriteria->nama_kriteria . ' harus diisi.';
            $messages['kriteria_' . $kriteria->id . '.numeric'] = 'Nilai harus berupa angka.';
            $messages['kriteria_' . $kriteria->id . '.min'] = 'Nilai minimal 0.';
            $messages['kriteria_' . $kriteria->id . '.max'] = 'Nilai maksimal 100.';
        }

        return $messages;
    }
}
