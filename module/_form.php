<?php
// Helper bersama untuk form artikel (dipakai tambah & ubah)
function buatFormArtikel($submitLabel)
{
    $form = new Form("", $submitLabel);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori", "Kategori", "select", artikelKategori(), ["required" => true]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    return $form;
}

function artikelKategori()
{
    return ["Berita" => "Berita", "Tutorial" => "Tutorial", "Opini" => "Opini"];
}

function validasiArtikel(array $in)
{
    $data = [
        "judul"    => trim($in["judul"] ?? ""),
        "kategori" => trim($in["kategori"] ?? ""),
        "isi"      => trim($in["isi"] ?? ""),
    ];
    $err = [];
    if ($data["judul"] === "" ) $err["judul"] = "Judul wajib diisi.";
    elseif (mb_strlen($data["judul"]) > 150) $err["judul"] = "Judul maksimal 150 karakter.";
    if (!array_key_exists($data["kategori"], artikelKategori())) $err["kategori"] = "Kategori tidak valid.";
    if ($data["isi"] === "") $err["isi"] = "Isi wajib diisi.";
    return [$data, $err];
}
