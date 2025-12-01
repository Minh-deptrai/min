<?php
/**
 * Order Model
 */
class Order extends Model {
    protected $table = 'orders';

    public function create($user_id, $customer_name, $customer_email, $address, $phone, $total, $payment_method) {
        $user_id = intval($user_id);
        $customer_name = $this->escape($customer_name);
        $customer_email = $this->escape($customer_email);
        $address = $this->escape($address);
        $phone = $this->escape($phone);
        $total = floatval($total);
        $payment_method = $this->escape($payment_method);

        $this->query("INSERT INTO {$this->table} (user_id, customer_name, customer_email, address, phone, total, payment_method) VALUES ({$user_id}, '{$customer_name}', '{$customer_email}', '{$address}', '{$phone}', {$total}, '{$payment_method}')");
        return $this->insert_id();
    }

    public function addItem($order_id, $product_id, $qty, $price) {
        $order_id = intval($order_id);
        $product_id = intval($product_id);
        $qty = intval($qty);
        $price = floatval($price);

        $this->query("INSERT INTO order_items (order_id, product_id, qty, price) VALUES ({$order_id}, {$product_id}, {$qty}, {$price})");
    }

    public function getById($id) {
        $id = intval($id);
        $result = $this->query("SELECT * FROM {$this->table} WHERE id={$id} LIMIT 1");
        return $this->fetch_assoc($result);
    }

    public function getByUserId($user_id) {
        $user_id = intval($user_id);
        $result = $this->query("SELECT * FROM {$this->table} WHERE user_id={$user_id} ORDER BY created_at DESC");
        return $this->fetch_all($result);
    }

    public function getAll() {
        $result = $this->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $this->fetch_all($result);
    }

    public function count() {
        $result = $this->query("SELECT COUNT(*) as c FROM {$this->table}");
        $data = $this->fetch_assoc($result);
        return $data['c'];
    }

    public function updateStatus($id, $status) {
        $id = intval($id);
        $status = $this->escape($status);
        $this->query("UPDATE {$this->table} SET status='{$status}' WHERE id={$id}");
    }

    public function getItems($order_id) {
        $order_id = intval($order_id);
        $result = $this->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id={$order_id}");
        return $this->fetch_all($result);
    }
}
?>
