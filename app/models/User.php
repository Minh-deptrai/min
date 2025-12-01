<?php
/**
 * User Model
 */
class User extends Model {
    protected $table = 'users';

    public function login($username, $password) {
        $username = $this->escape($username);
        $password = $this->escape($password);
        $sql = "SELECT * FROM {$this->table} WHERE (username='{$username}' OR email='{$username}') LIMIT 1";
        $result = $this->query($sql);
        
        if ($this->num_rows($result) > 0) {
            $user = $this->fetch_assoc($result);
            if ($user['password'] === $password) {
                return $user;
            }
            return ['error' => 'Sai mật khẩu.'];
        }
        return ['error' => 'Tài khoản không tồn tại.'];
    }

    public function register($username, $email, $password) {
        $username = $this->escape($username);
        $email = $this->escape($email);
        $password = $this->escape($password);

        if (!$username || !$email || !$password) {
            return ['error' => 'Vui lòng điền đủ thông tin.'];
        }

        $check = $this->query("SELECT id FROM {$this->table} WHERE username='{$username}' OR email='{$email}' LIMIT 1");
        if ($this->num_rows($check) > 0) {
            return ['error' => 'Username hoặc email đã tồn tại.'];
        }

        $this->query("INSERT INTO {$this->table} (username, email, password) VALUES ('{$username}', '{$email}', '{$password}')");
        return ['success' => true];
    }

    public function getById($id) {
        $id = intval($id);
        $result = $this->query("SELECT * FROM {$this->table} WHERE id={$id} LIMIT 1");
        return $this->fetch_assoc($result);
    }

    public function updateProfile($id, $full_name, $address, $phone) {
        $id = intval($id);
        $full_name = $this->escape($full_name);
        $address = $this->escape($address);
        $phone = $this->escape($phone);

        $this->query("UPDATE {$this->table} SET full_name='{$full_name}', address='{$address}', phone='{$phone}' WHERE id={$id}");
        return ['success' => true];
    }

    public function getAll() {
        $result = $this->query("SELECT * FROM {$this->table}");
        return $this->fetch_all($result);
    }

    public function count() {
        $result = $this->query("SELECT COUNT(*) as c FROM {$this->table}");
        $data = $this->fetch_assoc($result);
        return $data['c'];
    }
}
?>
