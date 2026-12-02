<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreAcademicCalendarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dibatasi lewat middleware route
    }

    public function rules(): array
    {
        return [
            'tahun_ajaran'     => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester'         => ['required', 'in:Ganjil,Genap'],
            'tanggal_mulai'    => ['required', 'date'],
            'tanggal_selesai'  => ['required', 'date', 'after:tanggal_mulai'],
            'hari_efektif'     => ['required', 'array', 'min:1'],
            'hari_efektif.*'   => ['integer', 'between:1,7'],
            'presensi_mulai'   => ['required', 'date_format:H:i'],
            'presensi_selesai' => ['required', 'date_format:H:i', 'after:presensi_mulai'],
            'is_active'        => ['nullable', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->has('tahun_ajaran')) {
                return;
            }
            [$awal, $akhir] = array_pad(explode('/', (string) $this->tahun_ajaran), 2, null);
            if ((int) $akhir !== (int) $awal + 1) {
                $v->errors()->add('tahun_ajaran', 'Tahun ajaran harus berurutan, contoh 2026/2027.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'tahun_ajaran.required'      => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran.regex'         => 'Format tahun ajaran tidak valid.',
            'semester.required'          => 'Semester wajib dipilih.',
            'tanggal_mulai.required'     => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required'   => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after'      => 'Tanggal selesai harus setelah tanggal mulai.',
            'hari_efektif.required'      => 'Pilih minimal satu hari efektif.',
            'hari_efektif.min'           => 'Pilih minimal satu hari efektif.',
            'presensi_mulai.required'    => 'Jam mulai presensi wajib diisi.',
            'presensi_selesai.required'  => 'Jam selesai presensi wajib diisi.',
            'presensi_selesai.after'     => 'Jam selesai presensi harus setelah jam mulai.',
        ];
    }
}