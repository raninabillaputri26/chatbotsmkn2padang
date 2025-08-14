<?= $this->include('admin/partials/header'); ?>

<main class="main-content">
    <header class="topbar">
        <h1>Manajemen Intents</h1>
    </header>

    <section class="form-section compact-form">
        <form action="/admin/intents/save" method="post">
            <input type="hidden" name="id_intents" id="id_intents">

            <label>Keyword</label>
            <input type="text" name="keyword" id="keyword" required>

            <label>Deskripsi</label>
            <textarea name="description" id="description"></textarea>

            <label>Kategori</label>
            <input type="text" name="category" id="category">

            <button type="submit">💾 Simpan</button>
        </form>
    </section>

    <section class="table-section">
        <h2>Daftar Intents</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Keyword</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($intents)): ?>
                    <?php foreach ($intents as $intent): ?>
                        <tr>
                            <td><?= esc($intent['id_intents']); ?></td>
                            <td><?= esc($intent['keyword']); ?></td>
                            <td><?= esc($intent['description']); ?></td>
                            <td><span class="badge badge-blue"><?= esc($intent['category']); ?></span></td>
                            <td><?= esc($intent['created_at']); ?></td>
                            <td>
                                <button type="button" onclick="editIntent(
                                    '<?= $intent['id_intents']; ?>',
                                    '<?= esc($intent['keyword']); ?>',
                                    '<?= esc($intent['description']); ?>',
                                    '<?= esc($intent['category']); ?>'
                                )">✏ Edit</button>
                                
                                <form action="/admin/intents/delete" method="post" style="display:inline;" onsubmit="return confirm('Hapus intent ini?')">
                                    <input type="hidden" name="id_intents" value="<?= $intent['id_intents']; ?>">
                                    <button type="submit">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">Belum ada data intent</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<script>
function editIntent(id, keyword, description, category) {
    document.getElementById('id_intents').value = id;
    document.getElementById('keyword').value = keyword;
    document.getElementById('description').value = description;
    document.getElementById('category').value = category;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?= $this->include('admin/partials/footer'); ?>
