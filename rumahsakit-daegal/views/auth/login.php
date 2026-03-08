<?php
/**
 * views/auth/login.php
 * Poin C: Tampilan INPUT — form login admin/petugas
 */
$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RS Daegal</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a56db 0%, #0c2461 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 14px;
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        .logo { text-align: center; margin-bottom: 1.5rem; }
        .logo h1 { font-size: 1.5rem; color: #1a56db; }
        .logo p  { font-size: .85rem; color: #718096; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .35rem; color: #4a5568; }
        input {
            width: 100%; padding: .65rem .9rem;
            border: 1.5px solid #cbd5e0; border-radius: 6px;
            font-size: .95rem;
        }
        input:focus { outline: none; border-color: #1a56db; }
        .btn-login {
            width: 100%; padding: .75rem;
            background: #1a56db; color: #fff;
            border: none; border-radius: 8px;
            font-size: 1rem; font-weight: 700;
            cursor: pointer; margin-top: .5rem;
        }
        .btn-login:hover { background: #1e429f; }
        .alert-error {
            background: #fed7d7; color: #9b2c2c;
            padding: .7rem 1rem; border-radius: 6px;
            font-size: .85rem; margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <h1>🏥 RS Daegal</h1>
            <p>Sistem Informasi Rumah Sakit</p>
        </div>

        <?php if ($error): ?>
            <div class="alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="/login">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="admin@rsdaegal.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Masuk →</button>
        </form>
    </div>
</body>
</html>
