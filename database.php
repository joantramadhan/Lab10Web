<?php
class Database {
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct() {
        $this->getConfig();
        
        // Menggunakan try-catch agar error koneksi tertangkap rapi
        try {
            // Port 8111 ditaruh di parameter ke-5 (jika memang MySQL kamu di 8111)
            // Jika nanti masih error koneksi, hapus angka 8111 ini.
            $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name, 8111);
        } catch (Exception $e) {
            die("KONEKSI GAGAL: " . $e->getMessage());
        }

        if ($this->conn->connect_error) {
            die("Koneksi gagal (Connect Error): " . $this->conn->connect_error);
        }
    }

    private function getConfig() {
        // Pastikan file config.php kamu sudah benar isinya
        include_once("config.php"); 
        $this->host = $config['host'];
        $this->user = $config['username'];
        $this->password = $config['password'];
        $this->db_name = $config['db_name'];
    }

    public function query($sql) {
        if ($this->conn === null) {
            die("Koneksi Database belum terbentuk.");
        }
        return $this->conn->query($sql);
    }

    public function get($table, $where=null) {
        if ($where) {
            $where = " WHERE " . $where;
        }
        $sql = "SELECT * FROM " . $table . $where;
        $result = $this->conn->query($sql);
        if ($result) {
            return $result->fetch_assoc();
        } else {
            return null;
        }
    }

    public function insert($table, $data) {
        if (is_array($data)) {
            foreach($data as $key => $val) {
                $column[] = $key;
                $value[] = "'{$val}'";
            }
            $columns = implode(",", $column);
            $values = implode(",", $value);
        }

        $sql = "INSERT INTO " . $table . " (" . $columns . ") VALUES (" . $values . ")";
        
        $result = $this->conn->query($sql);

        if ($result == true) {
            return true;
        } else {
            // Menampilkan pesan error jika query gagal
            echo "<div style='color:red; font-weight:bold;'>Gagal Insert ke Database: " . $this->conn->error . "</div>"; 
            return false;
        }
    }

    public function update($table, $data, $where) {
        $update_value = array();
        if (is_array($data)) {
            foreach($data as $key => $val) {
                $update_value[] = "$key='{$val}'";
            }
            $update_value = implode(",", $update_value);
        }
        $sql = "UPDATE " . $table . " SET " . $update_value . " WHERE " . $where;
        return $this->conn->query($sql);
    }

    public function delete($table, $filter) {
        // PERBAIKAN: Menambahkan kata "WHERE" agar SQL-nya valid
        $sql = "DELETE FROM " . $table . " WHERE " . $filter;
        
        return $this->conn->query($sql);
    }
}
?>