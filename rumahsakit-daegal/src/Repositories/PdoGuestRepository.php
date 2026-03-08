<?php

namespace App\Repositories;

use App\Contracts\GuestRepositoryInterface;
use App\Core\Database;
use PDO;

/**
 * Class PdoGuestRepository
 * Implementasi GuestRepositoryInterface menggunakan PDO + MySQL.
 * Semua query menggunakan prepared statement untuk mencegah SQL Injection.
 *
 * Poin g: menyimpan dan membaca data di media penyimpan (database).
 * Poin k: menggunakan basis data MySQL via PDO.
 *
 * @package App\Repositories
 */
class PdoGuestRepository implements GuestRepositoryInterface
{
    private PDO $pdo;

    public function __construct()
    {
        // g & k: koneksi ke database MySQL via PDO
        $this->pdo = Database::getConnection();
    }

    /**
     * Simpan (INSERT) data tamu baru.
     * Poin g: menyimpan data ke media penyimpan.
     */
    public function create(array $data): int
    {
        // f: array $data digunakan sebagai payload INSERT
        $sql = "INSERT INTO tb_guest (nama, nik, no_hp, alamat, keperluan, status)
                VALUES (:nama, :nik, :no_hp, :alamat, :keperluan, :status)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nama'      => $data['nama'],
            ':nik'       => $data['nik'],
            ':no_hp'     => $data['no_hp']    ?? null,
            ':alamat'    => $data['alamat']   ?? null,
            ':keperluan' => $data['keperluan'] ?? null,
            ':status'    => $data['status']   ?? 'masuk',
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Baca (SELECT) satu tamu berdasarkan ID.
     * Poin g: membaca data dari media penyimpan.
     */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tb_guest WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Baca semua tamu dengan paginasi.
     * Poin g: membaca data dari media penyimpan.
     * Poin d: penggunaan tipe data int dan array.
     */
    public function paginate(int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;  // d: tipe data int

        // Hitung total
        $totalStmt = $this->pdo->query("SELECT COUNT(*) FROM tb_guest");
        $total     = (int) $totalStmt->fetchColumn();

        // Ambil data halaman ini
        $stmt = $this->pdo->prepare(
            "SELECT * FROM tb_guest ORDER BY created_at DESC LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $stmt->execute();

        // f: mengembalikan array asosiatif hasil fetch
        return [
            'data'  => $stmt->fetchAll(),   // array of arrays
            'total' => $total,
        ];
    }

    /**
     * Perbarui (UPDATE) data tamu.
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE tb_guest
                SET nama=:nama, nik=:nik, no_hp=:no_hp,
                    alamat=:alamat, keperluan=:keperluan, status=:status
                WHERE id=:id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id'        => $id,
            ':nama'      => $data['nama'],
            ':nik'       => $data['nik'],
            ':no_hp'     => $data['no_hp']    ?? null,
            ':alamat'    => $data['alamat']   ?? null,
            ':keperluan' => $data['keperluan'] ?? null,
            ':status'    => $data['status']   ?? 'masuk',
        ]);
    }

    /**
     * Hapus (DELETE) tamu berdasarkan ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM tb_guest WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
