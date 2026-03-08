<?php
/**
 * views/guest/create.php
 * Poin C: Tampilan INPUT — form tambah tamu
 */

// Ambil data lama dan error jika ada
$errors = $errors ?? [];
$old    = $old    ?? [];
?>

<div class="card">
    <div class="card-title">➕ Tambah Data Tamu</div>

    <form method="POST" action="/guests/store">

        <div class="form-group">
            <label for="nama">Nama Lengkap <span style="color:red">*</span></label>
            <input type="text" id="nama" name="nama"
                   value="<?= htmlspecialchars($old['nama'] ?? '') ?>"
                   placeholder="Masukkan nama lengkap tamu">
            <?php if (!empty($errors['nama'])): ?>
                <div class="error-msg"><?= htmlspecialchars($errors['nama']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="nik">NIK (16 digit) <span style="color:red">*</span></label>
            <input type="text" id="nik" name="nik" maxlength="16"
                   value="<?= htmlspecialchars($old['nik'] ?? '') ?>"
                   placeholder="Nomor Induk Kependudukan">
            <?php if (!empty($errors['nik'])): ?>
                <div class="error-msg"><?= htmlspecialchars($errors['nik']) ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp"
                   value="<?= htmlspecialchars($old['no_hp'] ?? '') ?>"
                   placeholder="08xxxxxxxxxx">
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3"
                      placeholder="Alamat lengkap tamu"><?= htmlspecialchars($old['alamat'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="keperluan">Keperluan</label>
            <input type="text" id="keperluan" name="keperluan"
                   value="<?= htmlspecialchars($old['keperluan'] ?? '') ?>"
                   placeholder="Tujuan / keperluan kunjungan">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="masuk"  <?= ($old['status'] ?? '') === 'masuk'  ? 'selected' : '' ?>>Masuk</option>
                <option value="keluar" <?= ($old['status'] ?? '') === 'keluar' ? 'selected' : '' ?>>Keluar</option>
            </select>
        </div>

        <div style="display:flex; gap:.75rem; margin-top:1.5rem">
            <button type="submit" class="btn btn-primary">💾 Simpan Data</button>
            <a href="/guests" class="btn btn-secondary">← Kembali</a>
        </div>
    </form>
</div>
