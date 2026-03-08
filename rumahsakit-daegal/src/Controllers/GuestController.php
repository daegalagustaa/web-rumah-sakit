<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Repositories\PdoGuestRepository;
use App\Services\GuestService;

/**
 * Class GuestController
 * Menangani HTTP request untuk manajemen data tamu.
 *
 * Poin h: inheritance — extends BaseController.
 *         Properties private, hak akses sesuai visibilitas.
 * Poin i: namespace App\Controllers.
 * Poin c: interface input (form HTML) dan output (view daftar tamu).
 *
 * @package App\Controllers
 */
class GuestController extends BaseController  // h: inheritance
{
    /** @var GuestService */
    private GuestService $service;  // h: private property

    public function __construct()
    {
        // h: polymorphism — binding interface ke implementasi konkret
        $repository    = new PdoGuestRepository();
        $this->service = new GuestService($repository);
    }

    // ================================================================
    // INDEX — tampilkan daftar tamu (c: output/tampilan ke pengguna)
    // ================================================================

    /**
     * GET /guests
     * Menampilkan daftar tamu dengan paginasi.
     * Poin c: output — view daftar tamu ditampilkan ke pengguna.
     */
    public function index(): void
    {
        $this->requireAuth();

        // d: tipe data int untuk halaman
        $page = (int) ($_GET['page'] ?? 1);

        // e: memanggil method list() dari service
        $result = $this->service->list($page);

        // c: render view sebagai output ke pengguna
        $this->view('guest/index', [
            'guests'    => $result['data'],   // f: array data tamu
            'total'     => $result['total'],
            'page'      => $result['page'],
            'perPage'   => $result['perPage'],
            'pageTitle' => 'Data Tamu',
        ]);
    }

    // ================================================================
    // CREATE — tampilkan form input (c: input dari pengguna)
    // ================================================================

    /**
     * GET /guests/create
     * Tampilkan form tambah tamu.
     * Poin c: input — form HTML untuk input data tamu.
     */
    public function create(): void
    {
        $this->requireAuth();
        $this->view('guest/create', ['pageTitle' => 'Tambah Tamu']);
    }

    /**
     * POST /guests/store
     * Proses penyimpanan data tamu dari form.
     * Poin c: input — data diterima dari form POST.
     * Poin e: memanggil method create() di service.
     */
    public function store(): void
    {
        $this->requireAuth();

        // c & f: ambil data input dari POST ke array
        $data = $this->only(['nama', 'nik', 'no_hp', 'alamat', 'keperluan', 'status']);

        // e: method create() di service menangani validasi + simpan
        $result = $this->service->create($data);

        // d: percabangan if/else berdasarkan hasil operasi
        if ($result->isSuccess()) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => $result->getMessage()];
            $this->redirect('/guests');
        } else {
            // c: kembalikan ke form (output error ke pengguna)
            $this->view('guest/create', [
                'pageTitle' => 'Tambah Tamu',
                'errors'    => $result->getErrors(),  // f: array errors
                'old'       => $data,
            ]);
        }
    }

    /**
     * GET /guests/{id}
     * Detail satu tamu.
     * Poin c: output ke pengguna.
     */
    public function show(int $id): void
    {
        $this->requireAuth();

        $repository = new PdoGuestRepository();
        $guest      = $repository->find($id);

        // d: percabangan if — handle not found
        if ($guest === null) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Tidak Ditemukan']);
            return;
        }

        $this->view('guest/show', ['guest' => $guest, 'pageTitle' => 'Detail Tamu']);
    }

    /**
     * POST /guests/{id}/update
     * Proses update data tamu.
     */
    public function update(int $id): void
    {
        $this->requireAuth();

        $data   = $this->only(['nama', 'nik', 'no_hp', 'alamat', 'keperluan', 'status']);
        $result = $this->service->update($id, $data);

        if ($result->isSuccess()) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => $result->getMessage()];
            $this->redirect('/guests');
        } else {
            $this->view('guest/edit', [
                'id'        => $id,
                'pageTitle' => 'Edit Tamu',
                'errors'    => $result->getErrors(),
                'old'       => $data,
            ]);
        }
    }

    /**
     * POST /guests/{id}/delete
     * Hapus data tamu.
     */
    public function destroy(int $id): void
    {
        $this->requireAuth();

        $result = $this->service->delete($id);

        $_SESSION['flash'] = [
            'type' => $result->isSuccess() ? 'success' : 'error',
            'msg'  => $result->getMessage(),
        ];

        $this->redirect('/guests');
    }

    // ================================================================
    // HELPER
    // ================================================================

    /**
     * Ambil hanya field tertentu dari $_POST dan kembalikan sebagai array.
     *
     * Poin f: method ini mengembalikan data input dalam bentuk array asosiatif.
     *
     * @param array<string> $fields Daftar nama field
     * @return array<string, mixed>
     */
    private function only(array $fields): array  // h: private method
    {
        $result = [];

        // d: foreach untuk iterasi field yang dibutuhkan
        foreach ($fields as $field) {
            // d: penggunaan null coalescing operator (??)
            $result[$field] = $_POST[$field] ?? null;
        }

        return $result;  // f: kembalikan array asosiatif
    }
}
