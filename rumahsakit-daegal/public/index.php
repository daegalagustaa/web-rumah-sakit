<?php

/**
 * public/index.php
 * Entry point aplikasi — router sederhana tanpa framework.
 *
 * Poin i: autoload mencakup semua namespace (App\Controllers, App\Services, dll).
 * Poin j: library eksternal vlucas/phpdotenv dimuat di sini.
 */

// ------------------------------------------------------------------
// 1. Bootstrap
// ------------------------------------------------------------------
session_start();

// j: load library eksternal vlucas/phpdotenv
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

// ------------------------------------------------------------------
// 2. Routing sederhana
// ------------------------------------------------------------------
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Strip trailing slash (kecuali root)
if ($uri !== '/' && str_ends_with($uri, '/')) {
    $uri = rtrim($uri, '/');
}

// Helper routing
function route(string $routeMethod, string $pattern, callable $handler): bool
{
    global $uri, $method;

    // Ubah pattern ke regex: /guests/{id} → /guests/(\d+)
    $regex = preg_replace('/\{[a-z]+\}/', '(\d+)', $pattern);
    $regex = '#^' . $regex . '$#';

    if ($routeMethod === $method && preg_match($regex, $uri, $matches)) {
        array_shift($matches); // hapus full match
        call_user_func_array($handler, $matches);
        return true;
    }

    return false;
}

use App\Controllers\AuthController;
use App\Controllers\GuestController;
use App\Controllers\VisitController;

// ------------------------------------------------------------------
// 3. Daftar route
// ------------------------------------------------------------------

// Auth
route('GET',  '/login',   fn() => (new AuthController)->loginForm());
route('POST', '/login',   fn() => (new AuthController)->login());
route('GET',  '/logout',  fn() => (new AuthController)->logout());

// Dashboard
route('GET', '/', fn() => (new GuestController)->index());
route('GET', '/dashboard', fn() => (new GuestController)->index());

// Guest CRUD
route('GET',  '/guests',                 fn()      => (new GuestController)->index());
route('GET',  '/guests/create',          fn()      => (new GuestController)->create());
route('POST', '/guests/store',           fn()      => (new GuestController)->store());
route('GET',  '/guests/{id}',            fn($id)   => (new GuestController)->show((int)$id));
route('POST', '/guests/{id}/update',     fn($id)   => (new GuestController)->update((int)$id));
route('POST', '/guests/{id}/delete',     fn($id)   => (new GuestController)->destroy((int)$id));

// Kunjungan / Antrian
route('GET',  '/kunjungan',       fn() => (new VisitController)->form());
route('POST', '/kunjungan/store', fn() => (new VisitController)->store());
route('GET',  '/kunjungan/list',  fn() => (new VisitController)->list());

// 404 Fallback
http_response_code(404);
echo "<h2 style='font-family:sans-serif;text-align:center;margin-top:4rem'>404 — Halaman tidak ditemukan</h2>";
