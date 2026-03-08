<?php

namespace App\Core;

/**
 * Class BaseController
 * Controller dasar yang diwarisi seluruh controller aplikasi.
 * Menyediakan helper untuk redirect, render view, dan validasi sesi.
 *
 * @package App\Core
 */
abstract class BaseController
{
    /** @var array Data yang dikirim ke view */
    protected array $data = [];

    /**
     * Render view PHP dan injeksi data.
     *
     * @param string $view  Path relatif dari folder views/ (contoh: 'guest/index')
     * @param array  $data  Data yang diekstrak ke dalam view
     * @return void
     */
    protected function view(string $view, array $data = []): void
    {
        extract(array_merge($this->data, $data));
        $path = __DIR__ . '/../../views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($path)) {
            http_response_code(404);
            echo "View [{$view}] tidak ditemukan.";
            return;
        }

        require $path;
    }

    /**
     * Redirect ke URL lain.
     *
     * @param string $url
     * @return void
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Pastikan user sudah login; jika belum redirect ke /login.
     *
     * @return void
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    /**
     * Kembalikan response JSON.
     *
     * @param mixed $data
     * @param int   $status HTTP status code
     * @return void
     */
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
