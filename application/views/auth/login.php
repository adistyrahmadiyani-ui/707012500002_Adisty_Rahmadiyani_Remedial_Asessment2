<div class="auth-card">
    <div class="auth-logo">
        <h2>smart parking report</h2>
        <p>Sistem Pelaporan Parkir Liar Smart City Kab. Bandung</p>
    </div>

    <h3 class="auth-title">Masuk ke Sistem</h3>

    <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?= form_open('login') ?>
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
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px;justify-content:center;">
            Login
        </button>
    <?= form_close() ?>

    <div class="auth-footer">
        Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a>
    </div>
</div>
