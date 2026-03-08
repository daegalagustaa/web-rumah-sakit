<?php
/**
 * views/visit/form.php
 * Poin C: Tampilan INPUT — form daftar kunjungan / antrian
 */
$poliList = $poliList ?? [];
$error    = $error    ?? null;
?>

<div class="card" style="max-width:600px; margin:0 auto">
    <div class="card-title">🏥 Daftar Kunjungan Pasien</div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/kunjungan/store">

        <div class="form-group">
            <label for="nama_pasien">Nama Pasien <span style="color:red">*</span></label>
            <input type="text" id="nama_pasien" name="nama_pasien"
                   placeholder="Nama lengkap pasien">
        </div>

        <div class="form-group">
            <label for="no_rm">Nomor Rekam Medis (opsional)</label>
            <input type="text" id="no_rm" name="no_rm"
                   placeholder="Jika pasien lama">
        </div>

        <div class="form-group">
            <label for="poli_tujuan">Poli Tujuan <span style="color:red">*</span></label>
            <select id="poli_tujuan" name="poli_tujuan">
                <option value="">-- Pilih Poli --</option>
                <?php foreach ($poliList as $poli): ?>
                    <option value="<?= htmlspecialchars($poli) ?>">
                        <?= htmlspecialchars($poli) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="keluhan">Keluhan Utama</label>
            <textarea id="keluhan" name="keluhan" rows="3"
                      placeholder="Deskripsikan keluhan pasien..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%; padding:.8rem">
            🎫 Ambil Nomor Antrian
        </button>
    </form>
</div>
