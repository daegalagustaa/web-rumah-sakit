<?php
/**
 * views/visit/tiket.php
 * Poin C: Tampilan OUTPUT — tiket nomor antrian ke pasien
 */
?>

<div class="tiket">
    <p style="font-size:1rem; color:#718096; margin-bottom:.5rem">🏥 RS Daegal</p>
    <p style="font-size:1.1rem; font-weight:700; color:#2d3748">
        <?= htmlspecialchars($poliTujuan) ?>
    </p>

    <div style="margin: 1rem 0; border-top:1px dashed #cbd5e0; border-bottom:1px dashed #cbd5e0; padding:1rem 0">
        <p style="font-size:.85rem; color:#718096">NOMOR ANTRIAN ANDA</p>
        <div class="no-antrian"><?= str_pad($noAntrian, 3, '0', STR_PAD_LEFT) ?></div>
    </div>

    <p style="font-size:.9rem; color:#4a5568">
        <strong><?= htmlspecialchars($namaPasien) ?></strong>
    </p>
    <p style="font-size:.8rem; color:#718096; margin-top:.3rem">
        📅 <?= date('d F Y', strtotime($tanggal)) ?>
    </p>

    <div style="margin-top:1.5rem; display:flex; gap:.75rem; justify-content:center">
        <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Tiket</button>
        <a href="/kunjungan" class="btn btn-secondary">Kunjungan Baru</a>
    </div>

    <p style="margin-top:1rem; font-size:.75rem; color:#a0aec0">
        Harap menunggu hingga nomor Anda dipanggil. Terima kasih.
    </p>
</div>
