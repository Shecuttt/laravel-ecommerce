<?php

// Hanya aturan yang dipakai aplikasi. Aturan lain memakai pesan bawaan (fallback locale).
return [
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi salah.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'image' => ':Attribute harus berupa gambar.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'lowercase' => ':Attribute harus memakai huruf kecil.',
    'max' => [
        'array' => ':Attribute maksimal :max item.',
        'file' => ':Attribute maksimal :max kilobita.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'array' => ':Attribute minimal :min item.',
        'file' => ':Attribute minimal :min kilobita.',
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah dipakai.',

    'attributes' => [
        'delivery_area_id' => 'kecamatan',
        'email' => 'email',
        'name' => 'nama',
        'password' => 'kata sandi',
        'phone' => 'nomor HP',
        'quantity' => 'jumlah',
        'recipient_name' => 'nama penerima',
        'search' => 'kata kunci',
        'shipping_address' => 'alamat pengiriman',
    ],
];
