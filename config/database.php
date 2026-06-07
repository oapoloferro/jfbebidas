<?php
if (!class_exists("Database")) { class Database { private $host = "127.0.0.1"; private $user = "root"; private $pass = ""; private $dbname = "jfbebidas"; public function connect() { $conn = mysqli_connect( $this->host, $this->user, $this->pass, $this->dbname, ); if (!$conn) { die("Falha na conexão: ". mysqli_connect_error()); } mysqli_set_charset($conn, "utf8mb4"); return $conn; } }
}
