<h2>Ubah Artikel</h2>
<?php
require_once __DIR__ . '/_form.php';

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$pesan = "";
$artikel = null;

try {
    $db = new Database();
    if ($id) $artikel = $db->getArtikel($id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan saat memuat data.";
}

if (!$artikel) {
    http_response_code(404);
    echo '<div class="pesan gagal">' . htmlspecialchars($pesan ?: "Artikel tidak ditemukan.") . '</div>';
    return;
}

$form = buatFormArtikel("Perbarui");
$form->setValues($artikel);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $err] = validasiArtikel($_POST);
    $form->setValues($data);
    if ($err) {
        $form->setErrors($err);
    } else {
        try {
            $db->updateArtikel($id, $data["judul"], $data["kategori"], $data["isi"]);
            $_SESSION["flash"] = ["ok" => true, "msg" => "Artikel berhasil diperbarui."];
            header("Location: " . $base . "/artikel/index");
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat memperbarui data.";
        }
    }
}
if ($pesan) echo '<div class="pesan gagal">' . htmlspecialchars($pesan) . '</div>';
$form->displayForm();
