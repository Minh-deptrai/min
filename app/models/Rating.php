<?php
/**
 * Rating Model
 */
class Rating extends Model {
    protected $table = 'ratings';

    public function add($user_id, $product_id, $rating, $comment = '') {
        $user_id = intval($user_id);
        $product_id = intval($product_id);
        $rating = intval($rating);
        $comment = $this->escape($comment);

        $this->query("INSERT INTO {$this->table} (user_id, product_id, rating, comment) VALUES ({$user_id}, {$product_id}, {$rating}, '{$comment}')");
    }

    public function getByProductId($product_id) {
        $product_id = intval($product_id);
        $result = $this->query("SELECT r.*, u.username FROM {$this->table} r JOIN users u ON r.user_id=u.id WHERE r.product_id={$product_id} ORDER BY r.created_at DESC");
        return $this->fetch_all($result);
    }

    public function getAverageRating($product_id) {
        $product_id = intval($product_id);
        $result = $this->query("SELECT AVG(rating) as avg_rating, COUNT(*) as count FROM {$this->table} WHERE product_id={$product_id}");
        $data = $this->fetch_assoc($result);
        return $data;
    }
}
?>
