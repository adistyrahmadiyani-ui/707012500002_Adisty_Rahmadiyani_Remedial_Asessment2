<?php
$isEdit    = isset($edit) && $edit === TRUE;
$actionUrl = $isEdit ? site_url('laporan/update/'.$row['id']) : site_url('laporan/simpan');
?>
<div class="main-wrap">
    <div class="page-header">
        <div class="breadcrumb">
            <a href="<?= site_url('laporan') ?>">Laporan</a>
            <span>›</span>
            <span><?= $isEdit ? 'Edit' : 'Tambah' ?></span>
        </div>
        <h1><?= $isEdit ? 'Edit' : 'Tambah' ?> Data Laporan Parkir Liar</h1>
        <p>Isi formulir berikut untuk <?= $isEdit ? 'memperbarui' : 'menambahkan' ?> data laporan parkir liar.</p>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <strong>Terdapat kesalahan:</strong>
        <ul style="margin:8px 0 0 16px;">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="card" style="max-width:700px;">
        <div class="card-title">Formulir Laporan Parkir Liar</div>

        <form method="POST" action="<?= $actionUrl ?>" enctype="multipart/form-data" class="form-grid mt-2">

            <!-- Lokasi -->
            <div class="form-group">
                <label for="lokasi">Lokasi Kejadian <span style="color:var(--danger)">*</span></label>
                <input type="text" id="lokasi" name="lokasi"
                       class="form-control"
                       placeholder="Contoh: Pasar Baleendah, RSUD, Terminal"
                       value="<?= htmlspecialchars($row['lokasi'] ?? '') ?>"
                       required>
            </div>

            <!-- Waktu Laporan -->
            <div class="form-group">
                <label for="waktu_laporan">Waktu Pelaporan <span style="color:var(--danger)">*</span></label>
                <?php
                $waktuVal = '';
                if (!empty($row['waktu_laporan'])) {
                    $waktuVal = date('Y-m-d\TH:i', strtotime($row['waktu_laporan']));
                }
                ?>
                <input type="datetime-local" id="waktu_laporan" name="waktu_laporan"
                       class="form-control"
                       value="<?= htmlspecialchars($waktuVal) ?>"
                       required>
            </div>

            <!-- Jumlah Kendaraan -->
            <div class="form-group">
                <label for="jumlah_kendaraan">Jumlah Kendaraan <span style="color:var(--danger)">*</span></label>
                <input type="number" id="jumlah_kendaraan" name="jumlah_kendaraan"
                       class="form-control"
                       placeholder="Contoh: 8"
                       min="1" max="9999" step="1"
                       value="<?= htmlspecialchars($row['jumlah_kendaraan'] ?? '') ?>"
                       oninput="previewStatus(this.value)"
                       required>
                <div id="statusPreview" class="status-preview" style="margin-top:6px;"></div>
            </div>

            <!-- Status Pelanggaran (auto, read-only info) -->
            <div class="form-group">
                <label>Status Pelanggaran</label>
                <div id="statusBox" style="padding:10px 14px;border-radius:var(--radius);border:1px solid var(--border);background:var(--card2);font-size:0.9rem;color:var(--text-dim);">
                    Otomatis ditentukan berdasarkan jumlah kendaraan
                </div>
                <small style="color:var(--text-dim);font-size:0.78rem;">
                    1–5 = Ringan &nbsp;|&nbsp; 6–15 = Sedang &nbsp;|&nbsp; &gt;15 = Berat
                </small>
            </div>

            <!-- Deskripsi -->
            <div class="form-group form-full" style="grid-column:1/-1;">
                <label for="deskripsi">Deskripsi Kondisi Lapangan</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"
                          placeholder="Penjelasan singkat kondisi parkir liar di lapangan (opsional)"><?= htmlspecialchars($row['deskripsi'] ?? '') ?></textarea>
            </div>

            <!-- Foto Bukti -->
            <div class="form-group form-full" style="grid-column:1/-1;">
                <label for="foto_bukti">
                    Foto Bukti <?= $isEdit ? '(kosongkan jika tidak ingin diganti)' : '<span style="color:var(--danger)">*</span>' ?>
                </label>

                <?php if ($isEdit && !empty($row['foto_bukti'])): ?>
                <div style="margin-bottom:10px;">
                    <p style="font-size:0.82rem;color:var(--text-dim);margin-bottom:6px;">Foto saat ini:</p>
                    <?php if (file_exists(FCPATH.'uploads/'.$row['foto_bukti'])): ?>
                    <img src="<?= base_url('uploads/'.$row['foto_bukti']) ?>"
                         style="max-width:160px;max-height:120px;border-radius:8px;border:1px solid var(--border);"
                         alt="Foto saat ini">
                    <?php else: ?>
                    <span style="font-size:0.85rem;"><?= htmlspecialchars($row['foto_bukti']) ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="file-upload-area" id="dropArea"
                     style="border:2px dashed var(--border);border-radius:var(--radius);padding:20px;text-align:center;cursor:pointer;">
                    <input type="file" id="foto_bukti" name="foto_bukti"
                           accept=".jpg,.jpeg,.png"
                           onchange="previewFoto(this)"
                           style="display:none;">
                    <div id="uploadLabel" onclick="document.getElementById('foto_bukti').click()">
                        <div style="font-size:2rem;">📷</div>
                        <p>Klik untuk memilih foto parkir liar</p>
                        <small>Format: JPG, JPEG, PNG · Maks 5MB</small>
                    </div>
                    <div id="fotoPreviewWrap" style="display:none;text-align:center;padding:10px 0;">
                        <img id="fotoPreview" src="" alt="Preview"
                             style="max-width:100%;max-height:200px;border-radius:8px;">
                        <p id="namaFile" style="font-size:0.8rem;color:var(--text-muted);margin-top:6px;"></p>
                        <button type="button" onclick="clearFoto()" class="btn btn-sm btn-outline" style="margin-top:6px;">✕ Hapus</button>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="form-group form-full form-actions" style="grid-column:1/-1;">
                <button type="submit" class="btn btn-primary">💾 <?= $isEdit ? 'Perbarui Laporan' : 'Simpan Laporan' ?></button>
                <a href="<?= site_url('laporan') ?>" class="btn btn-outline">✕ Batal</a>
            </div>

        </form>
    </div>
</div>

<script>
function previewStatus(val) {
    const el  = document.getElementById('statusPreview');
    const box = document.getElementById('statusBox');
    const v   = parseInt(val);
    if (isNaN(v) || v < 1) { el.innerHTML = ''; box.innerHTML = 'Otomatis ditentukan berdasarkan jumlah kendaraan'; return; }

    let saran, cls, color;
    if (v <= 5)       { saran = 'Ringan'; cls = 'ringan'; color = 'var(--success)'; }
    else if (v <= 15) { saran = 'Sedang'; cls = 'sedang'; color = 'var(--warning)'; }
    else              { saran = 'Berat';  cls = 'berat';  color = 'var(--danger)'; }

    el.innerHTML = `<small>Status yang akan disimpan: <span class="badge badge-${cls}">${saran}</span></small>`;
    box.innerHTML = `<span class="badge badge-${cls}" style="font-size:0.9rem;">${saran}</span>`;
}

function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('fotoPreview').src = e.target.result;
            document.getElementById('namaFile').textContent = input.files[0].name;
            document.getElementById('uploadLabel').style.display = 'none';
            document.getElementById('fotoPreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function clearFoto() {
    document.getElementById('foto_bukti').value = '';
    document.getElementById('fotoPreview').src = '';
    document.getElementById('namaFile').textContent = '';
    document.getElementById('uploadLabel').style.display = 'block';
    document.getElementById('fotoPreviewWrap').style.display = 'none';
}

// Trigger jika edit
const jumlahEl = document.getElementById('jumlah_kendaraan');
if (jumlahEl && jumlahEl.value) previewStatus(jumlahEl.value);
</script>
