<?php

namespace App\Models;

/**
 * Class ServiceResult
 * Membungkus hasil operasi service layer.
 * Digunakan sebagai return type standar dari semua method service.
 *
 * Poin e: menerapkan penggunaan class/method.
 * Poin h: properties dengan hak akses (private/readonly).
 *
 * @package App\Models
 */
class ServiceResult
{
    /**
     * @param bool        $success Apakah operasi berhasil
     * @param string      $message Pesan untuk ditampilkan ke user
     * @param mixed       $data    Data hasil operasi (opsional)
     * @param array       $errors  Error validasi (opsional)
     */
    public function __construct(
        private readonly bool   $success,   // h: private property dengan readonly
        private readonly string $message,
        private readonly mixed  $data   = null,
        private readonly array  $errors = [],
    ) {}

    /** @return bool */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /** @return string */
    public function getMessage(): string
    {
        return $this->message;
    }

    /** @return mixed */
    public function getData(): mixed
    {
        return $this->data;
    }

    /** @return array */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Factory: buat hasil sukses.
     *
     * @param string $message
     * @param mixed  $data
     * @return static
     */
    public static function success(string $message, mixed $data = null): static
    {
        return new static(true, $message, $data);
    }

    /**
     * Factory: buat hasil gagal.
     *
     * @param string $message
     * @param array  $errors
     * @return static
     */
    public static function fail(string $message, array $errors = []): static
    {
        return new static(false, $message, null, $errors);
    }
}
