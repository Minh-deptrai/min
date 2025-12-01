<?php
/**
 * Database Configuration
 */
class Database {
    private $db_host = 'localhost:3307';
    private $db_user = 'root';
    private $db_pass = '';
    private $db_name = 'shop_noel';
    private static $instance = null;
    public $conn;

    private function __construct() {
        $this->conn = mysqli_connect($this->db_host, $this->db_user, $this->db_pass, $this->db_name);
        if (!$this->conn) {
            die('Database Connection Error: ' . mysqli_connect_error());
        }
        mysqli_set_charset($this->conn, 'utf8mb4');
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}

// Initialize database connection
$GLOBALS['db'] = Database::getInstance()->getConnection();
?>
