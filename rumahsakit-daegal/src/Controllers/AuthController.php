<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

/**
 * Class AuthController
 * Menangani proses login dan logout admin / petugas RS.
 *
 * Poin c: interface input (form login) dan output (redirect/dashboard).
 * Poin h: inheritance dari BaseController.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * GET /login
     * Tampilkan halaman login.
     * Poin c: output form login ke pengguna.
     */
    public function loginForm(): void
    {
        // Jika sudah login, redirect ke dashboard
        if (!empty($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }

        $this->view('auth/login', ['pageTitle' => 'Login']);
    }

    /**
     * POST /login
     * Proses autentikasi user.
     * Poin c: menerima input email + password dari form.
     * Poin d: tipe data string, percabangan if/elseif/else.
     */
    public function login(): void
    {
        // c: ambil input dari form POST (tipe data string)
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        // d: percabangan — validasi input kosong
        if (empty($email) || empty($password)) {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'error'     => 'Email dan password wajib diisi.',
            ]);
            return;
        }

        $pdo  = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM tb_user WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        // d: percabangan if/else untuk cek password
        if ($user && password_verify($password, $user['password'])) {
            // Simpan sesi ke tb_session
            $sessionId = bin2hex(random_bytes(32));
            $payload   = json_encode(['user_id' => $user['id'], 'role' => $user['role']]);

            $ins = $pdo->prepare(
                "INSERT INTO tb_session (id, user_id, payload) VALUES (:id, :uid, :payload)"
            );
            $ins->execute([':id' => $sessionId, ':uid' => $user['id'], ':payload' => $payload]);

            // Simpan ke PHP session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_nama']  = $user['nama'];
            $_SESSION['user_role']  = $user['role'];
            $_SESSION['session_id_db'] = $sessionId;

            $this->redirect('/dashboard');
        } else {
            // c: output error ke pengguna
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'error'     => 'Email atau password salah.',
            ]);
        }
    }

    /**
     * GET /logout
     * Hapus sesi dan redirect ke login.
     */
    public function logout(): void
    {
        // Hapus sesi dari database
        if (!empty($_SESSION['session_id_db'])) {
            $pdo  = Database::getConnection();
            $stmt = $pdo->prepare("DELETE FROM tb_session WHERE id = :id");
            $stmt->execute([':id' => $_SESSION['session_id_db']]);
        }

        session_destroy();
        $this->redirect('/login');
    }
}
