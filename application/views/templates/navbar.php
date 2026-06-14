<?php
$nama    = $this->session->userdata('nama') ?? 'Operator';
$words   = explode(' ', trim($nama));
$initial = strtoupper(substr($words[0], 0, 1));
if (count($words) > 1) $initial .= strtoupper(substr($words[1], 0, 1));

$current = $this->uri->segment(1);
?>
<?php if (!in_array($title ?? '', ['Login','Register'])): ?>
<nav class="navbar">
    <a href="<?= site_url('dashboard') ?>" class="navbar-brand">
        <span>Smart<span class="accent">Parking</span> Report</span>
    </a>

    <ul class="navbar-nav">
        <li>
            <a href="<?= site_url('dashboard') ?>" class="<?= $current === 'dashboard' ? 'active' : '' ?>">
                Dashboard
            </a>
        </li>
        <li>
            <a href="<?= site_url('laporan') ?>" class="<?= $current === 'laporan' ? 'active' : '' ?>">
                Laporan
            </a>
        </li>
        <li>
            <a href="<?= site_url('laporan/tambah') ?>" class="<?= ($current === 'laporan' && $this->uri->segment(2) === 'tambah') ? 'active' : '' ?>">
                Tambah Laporan
            </a>
        </li>
    </ul>

    <div class="navbar-user">
        <div class="avatar"><?= htmlspecialchars($initial) ?></div>
        <span><?= htmlspecialchars($nama) ?></span>
        <a href="<?= site_url('logout') ?>" class="btn-logout">Logout</a>
    </div>
</nav>
<?php endif; ?>
