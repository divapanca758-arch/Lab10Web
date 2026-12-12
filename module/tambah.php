<h2>Tambah Artikel</h2>
<?php
require_once __DIR__ . '/_form.php';

$form = buatFormArtikel("Simpan");
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $err] = validasiArtikel($_POST);
    $form->setValues($data);
    if ($err) {
        $form->setErrors($err);
    } else {
        try {
            $db = new Database();
            if ($db->insertArtikel($data["judul"], $data["kategori"], $data["isi"])) {
                $_SESSION["flash"] = ["ok" => true, "msg" => "Artikel berhasil ditambahkan."];
                header("Location: " . $base . "/artikel/index");
                exit;
            }
            $pesan = "Artikel gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
if ($pesan) echo '<div class="pesan gagal">' . htmlspecialchars($pesan) . '</div>';
$form->displayForm();
