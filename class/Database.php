<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /** Menjalankan prepared statement; mengembalikan objek mysqli_stmt. */
    protected function run($sql, $types = "", array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            throw new RuntimeException("Query tidak valid.");
        }
        if ($params) $stmt->bind_param($types, ...$params);
        if (!$stmt->execute()) {
            error_log($stmt->error);
            throw new RuntimeException("Query gagal dijalankan.");
        }
        return $stmt;
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---------- USERS ----------
    public function getAllUsers()
    {
        return $this->conn->query("SELECT id, nama, email FROM users")->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        return $this->run("INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email])->affected_rows > 0;
    }

    public function deleteUser($id)
    {
        return $this->run("DELETE FROM users WHERE id = ?", "i", [$id])->affected_rows > 0;
    }

    // ---------- ARTIKEL ----------
    public function getAllArtikel()
    {
        return $this->conn->query("SELECT id, judul, kategori, created_at FROM artikel ORDER BY id DESC")
                          ->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->run("SELECT id, judul, kategori, isi FROM artikel WHERE id = ?", "i", [$id]);
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $isi)
    {
        return $this->run("INSERT INTO artikel (judul, kategori, isi) VALUES (?, ?, ?)", "sss", [$judul, $kategori, $isi])->affected_rows > 0;
    }

    public function updateArtikel($id, $judul, $kategori, $isi)
    {
        $this->run("UPDATE artikel SET judul = ?, kategori = ?, isi = ? WHERE id = ?", "sssi", [$judul, $kategori, $isi, $id]);
        return true;
    }

    public function deleteArtikel($id)
    {
        return $this->run("DELETE FROM artikel WHERE id = ?", "i", [$id])->affected_rows > 0;
    }

    public function close()
    {
        $this->conn->close();
    }
}
