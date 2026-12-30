<?php

namespace App\Support;

class IdMessages
{
    public static function messages(): array
    {
        return [
            'required'    => ':attribute wajib diisi.',
            'string'      => ':attribute harus berupa teks.',
            'max.string'  => ':attribute maksimal :max karakter.',
            'max.file'    => ':attribute maksimal :max KB.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'integer'     => ':attribute harus berupa angka bulat.',
            'in'          => ':attribute tidak valid.',
            'unique'      => ':attribute sudah digunakan.',
            'image'       => ':attribute harus berupa gambar.',
            'mimes'       => ':attribute harus berformat :values.',
            'uploaded'    => ':attribute gagal diunggah (file terlalu besar untuk server). Coba foto yang lebih kecil.',
            'url'         => ':attribute harus berupa link lengkap (diawali https://).',
            'regex'       => ':attribute tidak valid.',
            'date_format' => ':attribute harus berformat jam:menit.',
        ];
    }

    public static function attributes(): array
    {
        return [
            'name'          => 'Nama',
            'category'      => 'Kategori',
            'price_type'    => 'Jenis harga',
            'price'         => 'Harga',
            'unit'          => 'Satuan',
            'description'   => 'Deskripsi',
            'sort_order'    => 'Urutan',
            'photo'         => 'Foto',
            'passkey'       => 'Passkey',
            'tagline'       => 'Slogan',
            'whatsapp'      => 'Nomor WhatsApp',
            'address'       => 'Alamat',
            'maps_url'      => 'Link Google Maps',
            'open'          => 'Jam buka',
            'close'         => 'Jam tutup',
            'announcement'  => 'Pengumuman',
            'delivery_note' => 'Info pengantaran',
        ];
    }
}
