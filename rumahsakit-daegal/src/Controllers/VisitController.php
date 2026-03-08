<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

/**
 * Class VisitController
 * Mengelola daftar kunjungan pasien ke poli dan sistem antrian.
 *
 * Poin c: interface input (form kunjungan) dan output (tiket antrian).
 * Poin h: inheritance dari BaseController.
 *
 * @package App\Controllers
 */
class VisitController extends BaseController
{
    /**
     * GET /kunjungan
     * Tampilkan form daftar kunjungan (input dari pasien/tamu).
     * Poin c: interface input ke pengguna.
     */
    public function form(): void
    {
        // f: array daftar poli sebagai pilihan di form
        $poliList = [
            'Poli Umum',
            'Poli Gigi',
            'Poli Anak',
            'Poli Kandungan',
            'Poli Jantung',
            'Poli Mata',
            'Poli Bedah',
            'Poli Penyakit Dalam',
        ];

        $this->view('visit/form', [
            'pageTitle' => 'Daftar Kunjungan',
            'poliList'  => $poliList,  // f: array dikirim ke view
        ]);
    }

    /**
     * POST /kunjungan/store
     * Proses pendaftaran kunjungan dan generate nomor antrian.
     * Poin c: menerima input dan menampilkan output (tiket antrian).
     * Poin d: tipe data string, int; percabangan if/else.
     * Poin g: menyimpan dan membaca data ke/dari database.
     */
    public function store(): void
    {
        // c: input dari form POST
        $namaPasien = trim($_POST['nama_pasien']  ?? '');
        $noRm       = trim($_POST['no_rm']        ?? '');
        $poliTujuan = trim($_POST['poli_tujuan']  ?? '');
        $keluhan    = trim($_POST['keluhan']       ?? '');
        $tanggal    = date('Y-m-d');  // d: string tanggal

        // d: percabangan if — validasi input wajib
        if (empty($namaPasien) || empty($poliTujuan)) {
            $this->view('visit/form', [
                'pageTitle' => 'Daftar Kunjungan',
                'error'     => 'Nama pasien dan poli tujuan wajib diisi.',
                'poliList'  => $this->getPoliList(),
            ]);
            return;
        }

        $pdo = Database::getConnection();

        // g: baca nomor antrian terakhir hari ini untuk poli yang sama
        $stmt = $pdo->prepare(
            "SELECT MAX(no_antrian) as last_no FROM tb_kunjungan
             WHERE poli_tujuan = :poli AND tanggal = :tanggal"
        );
        $stmt->execute([':poli' => $poliTujuan, ':tanggal' => $tanggal]);
        $row = $stmt->fetch();

        // d: tipe data int — generate nomor antrian berikutnya
        $noAntrian = (int) ($row['last_no'] ?? 0) + 1;

        // g: simpan kunjungan ke database
        $ins = $pdo->prepare(
            "INSERT INTO tb_kunjungan (nama_pasien, no_rm, poli_tujuan, keluhan, no_antrian, tanggal)
             VALUES (:nama, :no_rm, :poli, :keluhan, :antrian, :tanggal)"
        );
        $ins->execute([
            ':nama'    => $namaPasien,
            ':no_rm'   => $noRm ?: null,
            ':poli'    => $poliTujuan,
            ':keluhan' => $keluhan,
            ':antrian' => $noAntrian,
            ':tanggal' => $tanggal,
        ]);

        $kunjunganId = (int) $pdo->lastInsertId();

        // c: output — tampilkan tiket nomor antrian ke pasien
        $this->view('visit/tiket', [
            'pageTitle'   => 'Tiket Antrian',
            'noAntrian'   => $noAntrian,   // d: int
            'namaPasien'  => $namaPasien,  // d: string
            'poliTujuan'  => $poliTujuan,
            'tanggal'     => $tanggal,
            'kunjunganId' => $kunjunganId,
        ]);
    }

    /**
     * GET /kunjungan/list (admin)
     * Tampilkan daftar seluruh kunjungan hari ini.
     * Poin g: membaca data dari database.
     */
    public function list(): void
    {
        $this->requireAuth();

        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT * FROM tb_kunjungan WHERE tanggal = :tanggal ORDER BY no_antrian ASC"
        );
        $stmt->execute([':tanggal' => date('Y-m-d')]);

        // f: fetchAll mengembalikan array of arrays
        $kunjunganList = $stmt->fetchAll();

        $this->view('visit/list', [
            'pageTitle'     => 'Daftar Kunjungan Hari Ini',
            'kunjunganList' => $kunjunganList,  // f: array
        ]);
    }

    /**
     * Kembalikan array daftar poli.
     * Poin f: method mengembalikan array.
     *
     * @return array<string>
     */
    private function getPoliList(): array
    {
        return [
            'Poli Umum', 'Poli Gigi', 'Poli Anak', 'Poli Kandungan',
            'Poli Jantung', 'Poli Mata', 'Poli Bedah', 'Poli Penyakit Dalam',
        ];
    }
}
