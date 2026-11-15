<?php

// V3.0.0 — pesan validasi bahasa Indonesia (konsisten dengan copywriting V2.6.6)
return [
    'required' => ':attribute wajib diisi.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
    ],
    'email' => ':attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
    ],
    'regex' => 'Format :attribute tidak sesuai ketentuan.',
    'string' => ':attribute harus berupa teks.',
    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Password',
        'password_confirmation' => 'Ulangi Password',
        'title' => 'Judul',
        'institution' => 'Institusi',
        'description' => 'Deskripsi',
        'action_note' => 'Tindakan konkret',
    ],
    'custom' => [
        'password' => [
            'regex' => 'Password minimal 8 karakter dan harus memiliki huruf besar, huruf kecil, serta angka.',
        ],
    ],
];
