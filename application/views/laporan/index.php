<?php
$msgs = [
    'tambah_ok' => ['type'=>'success','text'=>'Data laporan berhasil ditambahkan.'],
    'edit_ok'   => ['type'=>'success','text'=>'Data laporan berhasil diperbarui.'],
    'hapus_ok'  => ['type'=>'success','text'=>'Data laporan berhasil dihapus.'],
];
?>
<div class="main-wrap">
    <!-- Header -->
    <div class="page-header">
        <h1>Data Laporan Parkir Liar</h1>
        <p>Kelola seluruh laporan pelanggaran parkir liar di wilayah Kabupaten Bandung.</p>
    </div>

    <!-- Flash Message -->
    <?php if (!empty($flash) && isset($msgs[$flash])): $m = $msgs[$flash]; ?>
    <div class="alert alert-<?= $m['type'] ?>" id="flashAlert">
        <?= $m['text'] ?>
        <button onclick="document.getElementById('flashAlert').remove()" class="alert-close">✕</button>
    </div>
    <?php endif; ?>

    <!-- Action Bar -->
    <div class="action-bar" style="margin-bottom:20px;">
        <a href="<?= site_url('laporan/tambah') ?>" class="btn btn-primary">+ Tambah Laporan</a>
    </div>

    <!-- Tabel -->
    <div class="card">
        <div class="card-title">Daftar Laporan Parkir Liar</div>

        <?php if (!empty($laporans)): ?>
        <div class="table-wrap mt-2">
            <table>
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Lokasi</th>
                        <th>Waktu Laporan</th>
                        <th>Jumlah Kendaraan</th>
                        <th>Status Pelanggaran</th>
                        <th>Deskripsi</th>
                        <th>Foto Bukti</th>
                        <th style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($laporans as $row):
                    $status     = $row['status_pelanggaran'];
                    $badgeClass = strtolower($status);
                ?>
                    <tr>
                        <td class="mono"><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($row['lokasi']) ?></strong></td>
                        <td class="mono"><?= date('d/m/Y H:i', strtotime($row['waktu_laporan'])) ?></td>
                        <td class="mono" style="text-align:center;">
                            <strong><?= $row['jumlah_kendaraan'] ?></strong>
                            <small style="color:var(--text-dim)"> kendaraan</small>
                        </td>
                        <td><span class="badge badge-<?= $badgeClass ?>"><?= $status ?></span></td>
                        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?= htmlspecialchars($row['deskripsi'] ?? '—') ?>
                        </td>
                        <td>
                            <?php if (!empty($row['foto_bukti']) && file_exists(FCPATH.'uploads/'.$row['foto_bukti'])): ?>
                                <img src="<?= base_url('uploads/'.$row['foto_bukti']) ?>"
                                     class="foto-thumb"
                                     onclick="openModal(this.src)"
                                     alt="foto bukti">
                            <?php else: ?>
                                <a href="<?= base_url('uploads/'.$row['foto_bukti']) ?>" target="_blank"
                                   style="font-size:0.8rem;">Lihat File</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:nowrap;">
                                <a href="<?= site_url('laporan/edit/'.$row['id']) ?>"
                                   class="btn btn-sm btn-edit">Edit</a>
                                <button onclick="confirmHapus(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['lokasi'])) ?>')"
                                        class="btn btn-sm btn-danger">Hapus</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="no-data">
                <div class="no-data-icon">📋</div>
                <p>Belum ada laporan. <a href="<?= site_url('laporan/tambah') ?>">Tambah sekarang</a></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Foto -->
<div class="modal-overlay" id="modalFoto" onclick="closeModal()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <button class="modal-close" onclick="closeModal()">✕</button>
        <img id="modalImg" src="" alt="Foto Bukti">
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal-overlay" id="modalHapus" onclick="closeModalHapus()">
    <div class="modal-content modal-confirm" onclick="event.stopPropagation()"
         style="background:var(--card2);border:1px solid rgba(230,57,70,0.4);border-radius:var(--radius-lg);padding:32px;max-width:400px;width:90%;text-align:center;">
        <h3 style="color:var(--danger);margin-bottom:12px;">Hapus Laporan?</h3>
        <p id="confirmText">Apakah Anda yakin ingin menghapus laporan ini?</p>
        <p style="font-size:0.82rem;color:var(--danger);margin-top:6px;">File foto juga akan ikut dihapus.</p>
        <div style="display:flex;gap:12px;justify-content:center;margin-top:20px;">
            <button onclick="closeModalHapus()" class="btn btn-outline">Batal</button>
            <a id="hapusLink" href="#" class="btn btn-danger">Ya, Hapus</a>
        </div>
    </div>
</div>

<script>
function openModal(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('modalFoto').classList.add('open');
}
function closeModal() {
    document.getElementById('modalFoto').classList.remove('open');
}
function confirmHapus(id, lokasi) {
    document.getElementById('confirmText').textContent = 'Yakin hapus laporan "' + lokasi + '"?';
    document.getElementById('hapusLink').href = '<?= site_url('laporan/hapus/') ?>' + id;
    document.getElementById('modalHapus').classList.add('open');
}
function closeModalHapus() {
    document.getElementById('modalHapus').classList.remove('open');
}
setTimeout(() => {
    const el = document.getElementById('flashAlert');
    if (el) el.remove();
}, 4000);
</script>
