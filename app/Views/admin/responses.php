<?= $this->include('admin/partials/header'); ?>

<main class="main-content">
    <header class="topbar">
        <h1>Manajemen Responses</h1>
    </header>

    <section class="form-section compact-form">
        <form action="/admin/responses/save" method="post">
            <input type="hidden" name="id_responses" id="id_responses">

            <label>Intent</label>
            <select name="id_intents" id="id_intents" required>
                <?php foreach ($intents as $intent): ?>
                    <option value="<?= $intent['id_intents']; ?>"><?= esc($intent['keyword']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Response</label>
            <textarea name="text" id="text" required></textarea>

            <button type="submit">💾 Simpan</button>
        </form>
    </section>

    <section class="table-section">
        <h2>Daftar Responses</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Intent</th>
                    <th>Response</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($responses)): ?>
                    <?php foreach ($responses as $response): ?>
                        <tr>
                            <td><?= esc($response['id_responses']); ?></td>
                            <td><span class="badge badge-blue"><?= esc($response['keyword']); ?></span></td>
                            <td><?= esc($response['text']); ?></td>
                            <td>
                                <button type="button" onclick="editResponse(<?= $response['id_responses']; ?>, <?= $response['id_intents']; ?>, '<?= esc($response['text']); ?>')">✏ Edit</button>
                                <form action="/admin/responses/delete" method="post" style="display:inline;" onsubmit="return confirm('Hapus response ini?')">
                                    <input type="hidden" name="id_responses" value="<?= $response['id_responses']; ?>">
                                    <button type="submit">🗑 Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4">Belum ada data response</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<script>
function editResponse(id, idIntent, text) {
    document.getElementById('id_responses').value = id;
    document.getElementById('id_intents').value = idIntent;
    document.getElementById('text').value = text;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?= $this->include('admin/partials/footer'); ?>
