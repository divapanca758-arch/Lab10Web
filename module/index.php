<h2>Daftar Artikel</h2>
<?php
if (!empty($_SESSION["flash"])) {
    $f = $_SESSION["flash"]; unset($_SESSION["flash"]);
    echo '<div class="pesan ' . ($f["ok"] ? '' : 'gagal') . '">' . htmlspecialchars($f["msg"]) . '</div>';
}
try {
    $db = new Database();
    $list = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo '<div class="pesan gagal">Tidak dapat memuat data artikel.</div>';
    $list = [];
}
?>
<p><a href="<?= htmlspecialchars($base) ?>/artikel/tambah">+ Tambah Artikel</a></p>
<table>
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Aksi</th></tr>
    <?php if (!$list): ?>
        <tr><td colspan="5">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($list as $i => $a): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($a["judul"]) ?></td>
        <td><?= htmlspecialchars($a["kategori"]) ?></td>
        <td><?= htmlspecialchars($a["created_at"]) ?></td>
        <td>
            <a href="<?= htmlspecialchars($base) ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a> |
            <form class="inline" method="post"
                  action="<?= htmlspecialchars($base) ?>/artikel/hapus"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
