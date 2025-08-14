<?= $this->include('admin/partials/header'); ?>

<main class="main-content">
    <header class="topbar">
        <h1>Manajemen Patterns</h1>
    </header>

    <section class="form-section compact-form">
        <form action="/admin/patterns/save" method="post">
            <input type="hidden" name="id_pattern" id="id_pattern">

            <label>Intent</label>
            <select name="id_intents" id="id_intents" required>
                <?php foreach ($intents as $intent): ?>
                    <option value="<?= $intent['id_intents']; ?>"><?= esc($intent['keyword']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Pattern</label>
            <textarea name="pattern" id="pattern" required></textarea>

            <button type="submit">💾 Simpan</button>
        </form>
    </section>

    <section class="table-section">
        <h2>Daftar Patterns</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Intent</th>
                    <th>Pattern</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($patterns)): ?>
                    <?php foreach ($patterns as $pattern): ?>
                        <tr>
                            <td><?= esc($pattern['id_pattern']); ?></td>
                            <td><span class="badge badge-blue"><?= esc($pattern['keyword']); ?></span></td>
                            <td><?= esc($pattern['pattern']); ?></td>
                            <td>
                                <button type="button" onclick="editPattern(<?= $pattern['id_pattern']; ?>, <?= $pattern['id_intents']; ?>, '<?= esc($pattern['pattern']); ?>')">✏ Edit</button>
                                <form action="/admin/patterns/delete" method="post" style="display:inline;" onsubmit="return confirm('Hapus pattern ini?')">
                                    <input type="hidden" name="id_pattern" value="<?= $pattern['id_pattern']; ?>">
                                    <button type="submit">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">Belum ada data pattern</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<script>
function editPattern(id, idIntent, pattern) {
    document.getElementById('id_pattern').value = id;
    document.getElementById('id_intents').value = idIntent;
    document.getElementById('pattern').value = pattern;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?= $this->include('admin/partials/footer'); ?>
