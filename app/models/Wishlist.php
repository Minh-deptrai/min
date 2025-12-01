<?php
/**
 * Wishlist Model
 */
class Wishlist extends Model {
    protected $table = 'wishlist';

    public function add($user_id, $product_id) {
        $user_id = intval($user_id);
        $product_id = intval($product_id);

        $check = $this->query("SELECT id FROM {$this->table} WHERE user_id={$user_id} AND product_id={$product_id} LIMIT 1");
        if ($this->num_rows($check) > 0) {
            return $this->remove($user_id, $product_id);
        }

        $this->query("INSERT INTO {$this->table} (user_id, product_id) VALUES ({$user_id}, {$product_id})");
        return true;
    }

    public function remove($user_id, $product_id) {
        $user_id = intval($user_id);
        $product_id = intval($product_id);
        $this->query("DELETE FROM {$this->table} WHERE user_id={$user_id} AND product_id={$product_id}");
        return true;
    }

    public function getByUserId($user_id) {
        $user_id = intval($user_id);
        $result = $this->query("SELECT w.*, p.* FROM {$this->table} w JOIN products p ON w.product_id=p.id WHERE w.user_id={$user_id}");
        return $this->fetch_all($result);
    }

    public function exists($user_id, $product_id) {
        $user_id = intval($user_id);
        $product_id = intval($product_id);
        $result = $this->query("SELECT id FROM {$this->table} WHERE user_id={$user_id} AND product_id={$product_id} LIMIT 1");
        return $this->num_rows($result) > 0;
    }
}
?>
