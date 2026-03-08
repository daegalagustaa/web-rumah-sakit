<?php

namespace App\Contracts;

/**
 * Interface GuestRepositoryInterface
 * Mendefinisikan kontrak operasi CRUD untuk data tamu.
 * Implementasi konkret dapat menggunakan PDO, Eloquent, dsb.
 *
 * @package App\Contracts
 */
interface GuestRepositoryInterface
{
    /**
     * Simpan data tamu baru ke database.
     *
     * @param array $data Associative array berisi field tamu
     * @return int ID record yang baru dibuat
     */
    public function create(array $data): int;

    /**
     * Cari tamu berdasarkan ID.
     *
     * @param int $id
     * @return array|null Data tamu, atau null jika tidak ditemukan
     */
    public function find(int $id): ?array;

    /**
     * Ambil semua tamu dengan paginasi.
     *
     * @param int $page   Halaman saat ini (mulai dari 1)
     * @param int $perPage Jumlah item per halaman
     * @return array ['data' => [...], 'total' => int]
     */
    public function paginate(int $page = 1, int $perPage = 10): array;

    /**
     * Perbarui data tamu.
     *
     * @param int   $id
     * @param array $data
     * @return bool True jika berhasil
     */
    public function update(int $id, array $data): bool;

    /**
     * Hapus data tamu berdasarkan ID.
     *
     * @param int $id
     * @return bool True jika berhasil
     */
    public function delete(int $id): bool;
}
