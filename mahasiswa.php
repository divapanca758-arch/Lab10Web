<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$m1 = new Mahasiswa("2024001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra", "Teknik Komputer");

echo "<h3>Sebelum perubahan</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();

$m2->ubahProgramStudi("Manajemen Informatika");
echo "<h3>Setelah mengubah prodi mahasiswa kedua saja</h3>";
$m1->tampilkanData(); $m2->tampilkanData(); $m3->tampilkanData();
