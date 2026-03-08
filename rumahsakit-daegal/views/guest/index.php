<?php
/**
 * views/guest/index.php
 * Poin C: Tampilan OUTPUT — daftar tamu
 */

$guests  = $guests  ?? [];
$total   = $total   ?? 0;
$page    = $page    ?? 1;
$perPage = $perPage ?? 10;
$totalPages = (int) ceil($total / $perPage);
?>

<div class="card">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem">
        <div class="card-title" style="margin-bottom:0">👥 Daftar Tamu</div>
        <a href="/guests/create" class="btn btn-primary">+ Tambah Tamu</a>
    </div>

    <p style="font-size:.85rem; color:#718096; margin-bottom:1rem">
        Total: <strong><?= $total ?></strong> tamu terdaftar
    </p>

    <?php if (empty($guests)): ?>
        <div style="text-align:center; padding:3rem; color:#a0aec0">
            Belum ada data tamu.
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>No HP</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // d: pengulangan foreach untuk menampilkan data
                $no = ($page - 1) * $perPage + 1;
                foreach ($guests as $guest):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($guest['nama']) ?></td>
                    <td><?= htmlspecialchars($guest['nik']) ?></td>
                    <td><?= htmlspecialchars($guest['no_hp'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($guest['keperluan'] ?? '-') ?></td>
                    <td>
                        <?php if ($guest['status'] === 'masuk'): ?>
                            <span class="badge badge-success">Masuk</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Keluar</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($guest['created_at'])) ?></td>
                    <td>
                        <a href="/guests/<?= $guest['id'] ?>" class="btn btn-secondary" style="padding:.3rem .7rem;font-size:.8rem">Detail</a>
                        <form method="POST" action="/guests/<?= $guest['id'] ?>/delete"
                              style="display:inline"
                              onsubmit="return confirm('Hapus tamu ini?')">
                            <button type="submit" class="btn btn-danger" style="padding:.3rem .7rem;font-size:.8rem">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Paginasi -->
        <?php if ($totalPages > 1): ?>
        <div style="margin-top:1rem; display:flex; gap:.5rem; justify-content:flex-end">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/guests?page=<?= $i ?>"
                   class="btn <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?>"
                   style="padding:.35rem .8rem">
                   <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
