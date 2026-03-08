<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'RS Daegal') ?> | RS Daegal</title>
    <style>
        /* ======================================================
           TAMPILAN UTAMA — Poin C: Interface output ke pengguna
           ====================================================== */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4f8;
            color: #1a202c;
        }

        /* ---- Navbar ---- */
        nav {
            background: #1a56db;
            color: #fff;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            height: 56px;
            gap: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
        }
        nav .brand { font-size: 1.2rem; font-weight: 700; text-decoration: none; color: #fff; }
        nav a { color: #c7d7fd; text-decoration: none; font-size: .9rem; }
        nav a:hover { color: #fff; }
        nav .spacer { flex: 1; }

        /* ---- Layout ---- */
        .container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* ---- Cards ---- */
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: .5rem;
            color: #1a56db;
        }

        /* ---- Tabel ---- */
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: #1a56db; color: #fff; }
        th, td { padding: .75rem 1rem; text-align: left; font-size: .9rem; }
        tbody tr:nth-child(even) { background: #f7fafc; }
        tbody tr:hover { background: #ebf4ff; }

        /* ---- Form ---- */
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .35rem; color: #4a5568; }
        input, select, textarea {
            width: 100%;
            padding: .6rem .9rem;
            border: 1.5px solid #cbd5e0;
            border-radius: 6px;
            font-size: .95rem;
            transition: border .2s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #1a56db;
            box-shadow: 0 0 0 3px rgba(26,86,219,.15);
        }
        .error-msg { color: #e53e3e; font-size: .8rem; margin-top: .2rem; }

        /* ---- Tombol ---- */
        .btn {
            display: inline-block;
            padding: .6rem 1.4rem;
            border-radius: 6px;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }
        .btn-primary { background: #1a56db; color: #fff; }
        .btn-primary:hover { background: #1e429f; }
        .btn-danger  { background: #e53e3e; color: #fff; }
        .btn-danger:hover  { background: #c53030; }
        .btn-secondary { background: #e2e8f0; color: #1a202c; }
        .btn-secondary:hover { background: #cbd5e0; }

        /* ---- Badge status ---- */
        .badge {
            display: inline-block;
            padding: .2rem .6rem;
            border-radius: 99px;
            font-size: .75rem;
            font-weight: 700;
        }
        .badge-success { background: #c6f6d5; color: #276749; }
        .badge-warning { background: #fefcbf; color: #744210; }
        .badge-info    { background: #bee3f8; color: #2a4365; }

        /* ---- Alert flash ---- */
        .alert { padding: .9rem 1.2rem; border-radius: 8px; margin-bottom: 1rem; font-size: .9rem; }
        .alert-success { background: #c6f6d5; color: #276749; }
        .alert-error   { background: #fed7d7; color: #9b2c2c; }

        /* ---- Tiket antrian ---- */
        .tiket {
            text-align: center;
            padding: 2rem;
            border: 3px dashed #1a56db;
            border-radius: 12px;
            max-width: 420px;
            margin: 2rem auto;
        }
        .tiket .no-antrian { font-size: 5rem; font-weight: 900; color: #1a56db; line-height: 1; }
    </style>
</head>
<body>
    <nav>
        <a class="brand" href="/dashboard">🏥 RS Daegal</a>
        <a href="/guests">Data Tamu</a>
        <a href="/kunjungan">Kunjungan</a>
        <a href="/kunjungan/list">Antrian</a>
        <div class="spacer"></div>
        <?php if (!empty($_SESSION['user_nama'])): ?>
            <span style="font-size:.85rem"><?= htmlspecialchars($_SESSION['user_nama']) ?></span>
            <a href="/logout">Keluar</a>
        <?php else: ?>
            <a href="/login">Login</a>
        <?php endif; ?>
    </nav>

    <div class="container">
        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="alert alert-<?= $_SESSION['flash']['type'] === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </div>
</body>
</html>
