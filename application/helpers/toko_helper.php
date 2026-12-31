<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Mengubah 1250000 menjadi Rp 1.250.000
function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

// Alamat gambar produk, atau gambar default kalau tidak ada
function gambar_url($nama = null)
{
    if ($nama && is_file(FCPATH . 'assets/img/produk/' . $nama)) {
        return base_url('assets/img/produk/' . $nama);
    }
    return base_url('assets/img/default.svg');
}

// Pesan validasi berbahasa Indonesia
function val_message_id()
{
    return array(
        'required'              => '{field} wajib diisi.',
        'min_length'            => '{field} minimal {param} karakter.',
        'max_length'            => '{field} maksimal {param} karakter.',
        'is_unique'             => '{field} sudah digunakan.',
        'alpha_numeric'         => '{field} hanya boleh huruf dan angka.',
        'integer'               => '{field} harus berupa bilangan bulat.',
        'greater_than'          => '{field} harus lebih besar dari {param}.',
        'greater_than_equal_to' => '{field} minimal {param}.',
        'in_list'               => 'Pilihan {field} tidak valid.'
    );
}