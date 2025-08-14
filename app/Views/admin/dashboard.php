<?= $this->include('admin/partials/header') ?>

<main class="main-content">
    <header class="topbar">
        <h1>Dashboard Admin</h1>
        <p>Halo, <strong><?= esc($username) ?></strong> 👋</p>
    </header>

    <!-- Statistik -->
    <section class="stats">
        <a href="/admin/intents" class="card yellow">
            <h3>Total Intents</h3>
            <p><?= $totalIntents ?? 0 ?></p>
        </a>
        <a href="/admin/patterns" class="card red">
            <h3>Total Patterns</h3>
            <p><?= $totalPatterns ?? 0 ?></p>
        </a>
        <a href="/admin/responses" class="card orange">
            <h3>Total Responses</h3>
            <p><?= $totalResponses ?? 0 ?></p>
        </a>
        <a href="/admin/logs" class="card pink">
            <h3>Total Logs</h3>
            <p><?= $totalLogs ?? 0 ?></p>
        </a>
    </section>

    <!-- Aktivitas Terbaru -->
    <section class="recent-logs">
        <h2>Aktivitas Terbaru</h2>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Intent</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th>Confidence</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= esc($log['created_at']) ?></td>
                            <td><?= esc($log['intent_keyword'] ?? '-') ?></td>
                            <td><?= esc($log['question']) ?></td>
                            <td><?= esc($log['answer']) ?></td>
                            <td>
                                <?php
                                    if (isset($log['confidence_score'])) {
                                        $confidence = $log['confidence_score'] * 100;
                                        if ($confidence >= 80) {
                                            $badgeClass = 'badge-green';
                                        } elseif ($confidence >= 50) {
                                            $badgeClass = 'badge-orange';
                                        } else {
                                            $badgeClass = 'badge-red';
                                        }
                                        echo '<span class="badge ' . $badgeClass . '">' . number_format($confidence, 2) . '%</span>';
                                    } else {
                                        echo '<span class="badge badge-grey">-</span>';
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada aktivitas</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<?= $this->include('admin/partials/footer') ?>
