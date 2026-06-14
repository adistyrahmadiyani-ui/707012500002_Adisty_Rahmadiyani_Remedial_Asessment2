<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) . ' — ' : '' ?>SMART PARKING REPORT</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body<?= (in_array($title ?? '', ['Login','Register'])) ? ' class="auth-body"' : '' ?>>
<?php if (in_array($title ?? '', ['Login','Register'])): ?>
<div class="auth-glow"></div>
<?php endif; ?>
