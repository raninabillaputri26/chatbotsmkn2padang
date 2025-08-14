<?= $this->include('admin/partials/header'); ?>

<main class="main-content">
    <header class="topbar">
        <h1>Riwayat Logs Chatbot</h1>
    </header>

    <section class="table-section">
        <h2>Daftar Logs</h2>
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Intent</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th>Confidence</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= esc($log['created_at']); ?></td>
                            <td>
                                <?php if (!empty($log['intent_keyword'])): ?>
                                    <span class="badge badge-blue"><?= esc($log['intent_keyword']); ?></span>
                                <?php else: ?>
                                    <span class="badge badge-grey">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($log['user_input']); ?></td>
                            <td><?= esc($log['answer'] ?? '-'); ?></td>
                            <td>
                                <?php
                                    $confidence = isset($log['confidence_score']) ? $log['confidence_score'] * 100 : null;
                                    if ($confidence === null) {
                                        echo '<span class="badge badge-grey">-</span>';
                                    } else {
                                        if ($confidence >= 80) {
                                            $confClass = 'badge-green';
                                        } elseif ($confidence >= 50) {
                                            $confClass = 'badge-orange';
                                        } else {
                                            $confClass = 'badge-red';
                                        }
                                        echo '<span class="badge ' . $confClass . '">' . number_format($confidence, 2) . '%</span>';
                                    }
                                ?>
                            </td>
                            <td>
                                <form action="/admin/logs/delete" method="post" style="display:inline;" onsubmit="return confirm('Hapus log ini?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_logs" value="<?= $log['id_logs']; ?>">
                                    <button type="submit">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">Belum ada data log</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<?= $this->include('admin/partials/footer'); ?>
