<?php
/**
 * Base Model Class
 */
class Model {
    protected $conn;
    protected $table;

    public function __construct() {
        $this->conn = $GLOBALS['db'];
    }

    protected function query($sql) {
        return mysqli_query($this->conn, $sql);
    }

    protected function escape($str) {
        return mysqli_real_escape_string($this->conn, $str);
    }

    protected function fetch_assoc($result) {
        return mysqli_fetch_assoc($result);
    }

    protected function fetch_all($result) {
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    protected function num_rows($result) {
        return mysqli_num_rows($result);
    }

    protected function insert_id() {
        return mysqli_insert_id($this->conn);
    }
}
?>
