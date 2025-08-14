<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - DUO AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- CSS utama -->
    <link rel="stylesheet" href="/css/admin-dashboard.css">
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="toggle-btn" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>
            <img src="/img/logo.png" alt="Logo" class="logo">
            <h2 class="brand-text">DUO AI</h2>
        </div>

        <nav class="menu">
            <a href="/admin/dashboard" class="<?= service('uri')->getSegment(2) == 'dashboard' ? 'active' : '' ?>">
                <span class="icon">🏠</span><span class="label">Dashboard</span>
            </a>
            <a href="/admin/intents" class="<?= service('uri')->getSegment(2) == 'intents' ? 'active' : '' ?>">
                <span class="icon">💬</span><span class="label">Intents</span>
            </a>
            <a href="/admin/patterns" class="<?= service('uri')->getSegment(2) == 'patterns' ? 'active' : '' ?>">
                <span class="icon">📝</span><span class="label">Patterns</span>
            </a>
            <a href="/admin/responses" class="<?= service('uri')->getSegment(2) == 'responses' ? 'active' : '' ?>">
                <span class="icon">💡</span><span class="label">Responses</span>
            </a>
            <a href="/admin/synonyms" class="<?= service('uri')->getSegment(2) == 'synonyms' ? 'active' : '' ?>">
                <span class="icon">🔤</span><span class="label">Synonyms</span>
            </a>
            <a href="/admin/logs" class="<?= service('uri')->getSegment(2) == 'logs' ? 'active' : '' ?>">
                <span class="icon">📊</span><span class="label">Logs</span>
            </a>

            <a href="/admin/logout" class="logout">
                <span class="icon">🚪</span><span class="label">Logout</span>
            </a>
        </nav>
    </aside>