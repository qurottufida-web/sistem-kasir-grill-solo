<?php
return [
    'required' => ':attribute wajib diisi.', 'email' => ':attribute harus berupa email yang valid.', 'unique' => ':attribute sudah dipakai.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.', 'integer' => ':attribute harus berupa angka bulat.', 'numeric' => ':attribute harus berupa angka.',
    'image' => ':attribute harus berupa gambar.', 'mimes' => ':attribute harus berformat: :values.', 'in' => ':attribute tidak valid.',
    'exists' => ':attribute tidak valid.', 'current_password' => 'Password saat ini salah.', 'array' => ':attribute tidak valid.',
    'string' => ':attribute tidak valid.', 'boolean' => ':attribute tidak valid.',
    'min' => ['numeric' => ':attribute minimal :min.', 'string' => ':attribute minimal :min karakter.', 'array' => ':attribute minimal :min item.'],
    'max' => ['numeric' => ':attribute maksimal :max.', 'string' => ':attribute maksimal :max karakter.', 'file' => ':attribute maksimal :max KB.', 'array' => ':attribute maksimal :max item.'],
    'attributes' => ['name' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'current_password' => 'Password saat ini', 'price' => 'Harga',
        'category' => 'Kategori', 'icon' => 'Ikon', 'store_name' => 'Nama toko', 'qris' => 'Gambar QRIS', 'items' => 'Pesanan', 'paid' => 'Uang diterima', 'discount' => 'Diskon'],
];
