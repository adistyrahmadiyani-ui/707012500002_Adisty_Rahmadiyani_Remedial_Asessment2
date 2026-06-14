<div class="auth-card">
    <div class="auth-logo">
        <h2>SmartParking Report</h2>
        <p>Daftarkan Akun Operator Baru</p>
    </div>

    <h3 class="auth-title">Buat Akun</h3>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= $success ?>
        <a href="<?= site_url('login') ?>" style="color:var(--success);font-weight:700;"> Login sekarang →</a>
    </div>
    <?php endif; ?>

    <?= form_open('register') ?>
        <div class="form-group mb-2">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama"
                   placeholder="Minimal 3 karakter"
                   value="<?= set_value('nama') ?>" required minlength="3">
        </div>
        <div class="form-group mb-2">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   placeholder="operator@smartparking.id"
                   value="<?= set_value('email') ?>" required>
        </div>
        <div class="form-group mb-2">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimal 6 karakter" required minlength="6">
        </div>
        <div class="form-group mb-2">
            <label for="konfirm_password">Konfirmasi Password</label>
            <input type="password" id="konfirm_password" name="konfirm_password"
                   placeholder="Ulangi password" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;justify-content:center;">
            Daftar
        </button>
    <?= form_close() ?>

    <div class="auth-footer">
        Sudah punya akun? <a href="<?= site_url('login') ?>">Login di sini</a>
    </div>
</div>
