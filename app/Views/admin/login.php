<?php
// Google reCAPTCHA test keys (bisa dipakai di localhost & hosting)
$siteKey = "6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"; // Public
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DUO AI - Admin Panel</title>
<link rel="stylesheet" href="<?= base_url('css/admin-login.css') ?>">
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <img src="<?= base_url('img/logo.png') ?>" alt="Logo" class="logo">
            <p class="header-top">Admin Panel</p>
            <h1 class="header-main">DUO AI</h1>
            <p class="header-sub">Chatbot SMK Negeri 2 Padang</p>
        </div>

        <!-- Form Login -->
        <form method="POST" action="<?= site_url('/admin/login') ?>">
            <div class="input-group">
                <input type="text" name="username" placeholder="Nama Pengguna" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Kata Sandi" required>
            </div>
            <div class="recaptcha-wrapper">
                <div class="g-recaptcha" data-sitekey="<?= $siteKey ?>"></div>
            </div>
            <button type="submit" class="login-btn">MASUK</button>
        </form>
    </div>
</div>
</body>
</html>
