<?= $this->include('admin/partials/header'); ?>

<main class="main-content">
    <header class="topbar">
        <h1>Manajemen Synonyms</h1>
    </header>

    <section class="form-section compact-form">
        <form action="/admin/synonyms/save" method="post">
            <input type="hidden" name="id_synonym" id="id_synonym">

            <label>Intent</label>
            <select name="id_intents" id="id_intents" required>
                <?php foreach ($intents as $intent): ?>
                    <option value="<?= $intent['id_intents']; ?>"><?= esc($intent['keyword']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Synonym</label>
            <input type="text" name="synonym" id="synonym" required>

            <button type="submit">💾 Simpan</button>
        </form>
    </section>

    <section class="table-section">
        <h2>Daftar Synonyms</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Intent</th>
                    <th>Synonym</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($synonyms)): ?>
                    <?php foreach ($synonyms as $synonym): ?>
                        <tr>
                            <td><?= esc($synonym['id_synonym']); ?></td>
                            <td><span class="badge badge-blue"><?= esc($synonym['keyword']); ?></span></td>
                            <td><?= esc($synonym['synonym']); ?></td>
                            <td>
                                <button type="button" onclick="editSynonym(<?= $synonym['id_synonym']; ?>, <?= $synonym['id_intents']; ?>, '<?= esc($synonym['synonym']); ?>')">✏ Edit</button>
                                <form action="/admin/synonyms/delete" method="post" style="display:inline;" onsubmit="return confirm('Hapus synonym ini?')">
                                    <input type="hidden" name="id_synonym" value="<?= $synonym['id_synonym']; ?>">
                                    <button type="submit">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">Belum ada data synonym</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<script>
function editSynonym(id, idIntent, synonym) {
    document.getElementById('id_synonym').value = id;
    document.getElementById('id_intents').value = idIntent;
    document.getElementById('synonym').value = synonym;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?= $this->include('admin/partials/footer'); ?>
