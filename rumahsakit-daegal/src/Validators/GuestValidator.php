<?php

namespace App\Validators;

/**
 * Class GuestValidator
 * Memvalidasi input data tamu sebelum disimpan ke database.
 *
 * Poin d: menerapkan tipe data (string, int, array), percabangan (if/elseif),
 *         dan pengulangan (foreach).
 * Poin e: menerapkan penggunaan fungsi/method.
 *
 * @package App\Validators
 */
class GuestValidator
{
    /** @var array<string, string> Error messages per field */
    private array $errors = [];

    /**
     * Validasi data input tamu.
     *
     * @param array $data Input dari controller (f: menggunakan array)
     * @return bool True jika semua valid
     */
    public function validate(array $data): bool
    {
        // Reset error setiap kali validate dipanggil
        $this->errors = [];

        // d: daftar field wajib dengan tipe data string
        $required = ['nama', 'nik'];

        // d: pengulangan foreach untuk iterasi field wajib
        foreach ($required as $field) {
            if (empty($data[$field])) {
                // d: percabangan if untuk cek kosong
                $this->errors[$field] = "Field {$field} wajib diisi.";
            }
        }

        // Validasi khusus NIK: harus 16 digit angka
        if (!empty($data['nik'])) {
            if (!preg_match('/^\d{16}$/', $data['nik'])) {
                // d: percabangan if untuk validasi format
                $this->errors['nik'] = 'NIK harus terdiri dari 16 digit angka.';
            }
        }

        // Validasi no_hp: jika diisi, harus 10-15 digit
        if (!empty($data['no_hp'])) {
            if (!preg_match('/^\d{10,15}$/', $data['no_hp'])) {
                $this->errors['no_hp'] = 'Nomor HP harus 10–15 digit angka.';
            }
        }

        // Validasi status: harus nilai yang diizinkan
        $allowedStatus = ['masuk', 'keluar'];
        if (!empty($data['status']) && !in_array($data['status'], $allowedStatus, true)) {
            $this->errors['status'] = 'Status tidak valid.';
        }

        return empty($this->errors);
    }

    /**
     * Kembalikan semua error validasi.
     *
     * @return array<string, string>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Cek apakah satu field memiliki error.
     *
     * @param string $field
     * @return bool
     */
    public function hasError(string $field): bool
    {
        // d: tipe data bool
        return isset($this->errors[$field]);
    }
}
