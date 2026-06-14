<div class="main-wrap">
    <!-- Header -->
    <div class="page-header">
        <h1>Dashboard SmartParking Report</h1>
        <p>Selamat datang, <strong style="color:var(--accent)"><?= htmlspecialchars($this->session->userdata('nama')) ?></strong></p>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <div class="stat-card total">
            <div>
                <div class="stat-value"><?= $total ?></div>
                <div class="stat-label">Total Laporan</div>
            </div>
        </div>
        <div class="stat-card aman">
            <div>
                <div class="stat-value" style="color:var(--success)"><?= $jRingan ?></div>
                <div class="stat-label">Pelanggaran Ringan</div>
            </div>
        </div>
        <div class="stat-card waspada">
            <div>
                <div class="stat-value" style="color:var(--warning)"><?= $jSedang ?></div>
                <div class="stat-label">Pelanggaran Sedang</div>
            </div>
        </div>
        <div class="stat-card bahaya">
            <div>
                <div class="stat-value" style="color:var(--danger)"><?= $jBerat ?></div>
                <div class="stat-label">Pelanggaran Berat</div>
            </div>
        </div>
    </div>

    <!-- Quick Action -->
    <div style="margin-bottom:28px;">
        <a href="<?= site_url('laporan/tambah') ?>" class="btn btn-primary">+ Tambah Laporan</a>
        <a href="<?= site_url('laporan') ?>" class="btn btn-outline" style="margin-left:10px;">Lihat Semua Laporan</a>
    </div>

    <!-- Data Terbaru -->
    <div class="card">
        <div class="card-title">Laporan Parkir Liar Terbaru</div>
        <?php if (!empty($recents)): ?>
        <div class="table-wrap mt-2">
            <table>
                <thead>
                    <tr>
                        <th>Lokasi</th>
                        <th>Waktu Laporan</th>
                        <th>Jumlah Kendaraan</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($recents as $row):
                    $status     = $row['status_pelanggaran'];
                    $badgeClass = strtolower($status);
                ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['lokasi']) ?></strong></td>
                        <td class="mono"><?= date('d/m/Y H:i', strtotime($row['waktu_laporan'])) ?></td>
                        <td class="mono" style="text-align:center;">
                            <strong><?= $row['jumlah_kendaraan'] ?></strong>
                            <small style="color:var(--text-dim)"> kendaraan</small>
                        </td>
                        <td><span class="badge badge-<?= $badgeClass ?>"><?= $status ?></span></td>
                        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            <?= htmlspecialchars($row['deskripsi'] ?? '—') ?>
                        </td>
                        <td>
                            <?php if (!empty($row['foto_bukti']) && file_exists(FCPATH.'uploads/'.$row['foto_bukti'])): ?>
                                <img src="<?= base_url('uploads/'.$row['foto_bukti']) ?>"
                                     class="foto-thumb"
                                     onclick="openModal(this.src)"
                                     alt="foto bukti">
                            <?php else: ?>
                                <span class="text-muted" style="font-size:0.8rem;">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="no-data">
                <div class="no-data-icon">🅿️</div>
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

<script>
function openModal(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('modalFoto').classList.add('open');
}
function closeModal() {
    document.getElementById('modalFoto').classList.remove('open');
}
</script>
