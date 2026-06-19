<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\PertanyaanKuesioner;

class StoreSiswaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nisn' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'asal_sekolah' => 'nullable|string|max:255',
            'asal_jurusan' => 'nullable|string|max:255',
            'semester_1' => 'required|numeric|min:0|max:100',
            'semester_2' => 'required|numeric|min:0|max:100',
            'semester_3' => 'required|numeric|min:0|max:100',
            'semester_4' => 'required|numeric|min:0|max:100',
            'semester_5' => 'required|numeric|min:0|max:100',
            'jawaban' => 'required|array',
            'jawaban.*' => 'required|integer|min:1|max:5',
        ];
    }

    public function messages()
    {
        return [
            'nisn.required' => 'NISN wajib diisi.',
            'nama.required' => 'Nama wajib diisi.',
            'semester_1.required' => 'Nilai semester wajib diisi.',
            'semester_2.required' => 'Nilai semester wajib diisi.',
            'semester_3.required' => 'Nilai semester wajib diisi.',
            'semester_4.required' => 'Nilai semester wajib diisi.',
            'semester_5.required' => 'Nilai semester wajib diisi.',
            'semester_*.numeric' => 'Nilai semester harus berupa angka antara 0 dan 100.',
            'jawaban.required' => 'Semua pertanyaan kuesioner harus dijawab.',
            'jawaban.*.required' => 'Pertanyaan ini wajib dijawab.',
            'jawaban.*.integer' => 'Jawaban harus berupa angka antara 1 sampai 5.',
            'jawaban.*.min' => 'Jawaban harus antara 1 sampai 5.',
            'jawaban.*.max' => 'Jawaban harus antara 1 sampai 5.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $questionIds = PertanyaanKuesioner::pluck('id')->map(fn($id) => (string)$id)->toArray();
            $answers = $this->input('jawaban', []);
            $answerKeys = array_map('strval', array_keys($answers));

            if (count($answerKeys) !== count($questionIds) || count(array_diff($questionIds, $answerKeys))) {
                $validator->errors()->add('jawaban', 'Semua pertanyaan kuesioner harus dijawab.');
            }
        });
    }
}
