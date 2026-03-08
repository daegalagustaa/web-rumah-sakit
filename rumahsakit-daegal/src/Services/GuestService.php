<?php

namespace App\Services;

use App\Contracts\GuestRepositoryInterface;
use App\Models\ServiceResult;
use App\Validators\GuestValidator;

/**
 * Class GuestService
 * Service layer untuk logika bisnis pengelolaan data tamu.
 *
 * Poin e: menerapkan penggunaan method (create, update, delete, list).
 * Poin f: menggunakan array sebagai payload dan return value.
 * Poin i: namespace App\Services.
 *
 * @package App\Services
 */
class GuestService
{
    private GuestRepositoryInterface $repository;  // h: private property
    private GuestValidator           $validator;

    public function __construct(GuestRepositoryInterface $repository)
    {
        $this->repository = $repository;
        $this->validator  = new GuestValidator();
    }

    /**
     * Simpan tamu baru setelah validasi.
     *
     * Poin e: method create() — menerapkan prosedur lengkap validasi + simpan.
     * Poin f: menerima $data sebagai array asosiatif.
     *
     * @param array $data Input dari form
     * @return ServiceResult
     */
    public function create(array $data): ServiceResult
    {
        // e: validasi melalui GuestValidator
        if (!$this->validator->validate($data)) {
            return ServiceResult::fail(
                'Data tidak valid, periksa kembali.',
                $this->validator->getErrors()  // f: array errors
            );
        }

        // e: simpan ke repository jika valid
        $id = $this->repository->create($data);

        return ServiceResult::success("Tamu berhasil ditambahkan (ID: {$id}).", ['id' => $id]);
    }

    /**
     * Perbarui data tamu.
     *
     * @param int   $id
     * @param array $data
     * @return ServiceResult
     */
    public function update(int $id, array $data): ServiceResult
    {
        // d: percabangan — cek keberadaan data
        $existing = $this->repository->find($id);
        if ($existing === null) {
            return ServiceResult::fail("Tamu dengan ID {$id} tidak ditemukan.");
        }

        if (!$this->validator->validate($data)) {
            return ServiceResult::fail('Data tidak valid.', $this->validator->getErrors());
        }

        $this->repository->update($id, $data);

        return ServiceResult::success('Data tamu berhasil diperbarui.');
    }

    /**
     * Hapus data tamu.
     *
     * @param int $id
     * @return ServiceResult
     */
    public function delete(int $id): ServiceResult
    {
        $existing = $this->repository->find($id);

        // d: percabangan if / else
        if ($existing === null) {
            return ServiceResult::fail("Tamu ID {$id} tidak ditemukan.");
        }

        $this->repository->delete($id);

        return ServiceResult::success('Data tamu berhasil dihapus.');
    }

    /**
     * Ambil daftar tamu dengan paginasi.
     *
     * @param int $page
     * @param int $perPage
     * @return array  ['data'=>[...], 'total'=>int, 'page'=>int, 'perPage'=>int]
     */
    public function list(int $page = 1, int $perPage = 10): array
    {
        // f: kembalikan array asosiatif hasil paginasi
        $result = $this->repository->paginate($page, $perPage);

        return array_merge($result, [
            'page'    => $page,
            'perPage' => $perPage,
        ]);
    }
}
