<?php
// Hanya menerima POST agar penghapusan tidak terpicu lewat link biasa
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo '<div class="pesan gagal">Metode tidak diizinkan.</div>';
    return;
}
$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
$ok = false; $msg = "ID tidak valid.";
if ($id) {
    try {
        $db = new Database();
        $ok = $db->deleteArtikel($id);
        $msg = $ok ? "Artikel berhasil dihapus." : "Artikel tidak ditemukan.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $msg = "Terjadi kesalahan saat menghapus data.";
    }
}
$_SESSION["flash"] = ["ok" => $ok, "msg" => $msg];
header("Location: " . $base . "/artikel/index");
exit;
