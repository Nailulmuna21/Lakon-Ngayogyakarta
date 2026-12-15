<?php

return [
    'between' => ['numeric' => ':attribute harus di antara :min dan :max.'],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah terdaftar.',
    'password' => [
        'min' => ':attribute minimal :min karakter.',
        'letters' => ':attribute harus mengandung huruf.',
        'numbers' => ':attribute harus mengandung angka.',
    ],
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.'],
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.'],
    'numeric' => ':attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'url' => ':attribute harus berupa URL yang valid.',
    'attributes' => [
        'daerah_id' => 'daerah', 'asal_usul' => 'asal-usul', 'gambar_url' => 'URL gambar', 'maps_url' => 'link Maps',
        'password' => 'kata sandi', 'name' => 'nama', 'email' => 'email',
    ],
];
