<?php
/**
 * Product Model
 */
class Product extends Model {
    protected $table = 'products';

    public function getAll($cat = 0, $sort = '', $search = '') {
        $sql = "SELECT p.*, c.name as category_name FROM {$this->table} p LEFT JOIN categories c ON p.category_id=c.id";
        $where = [];
        
        if ($cat > 0) {
            $cat = intval($cat);
            $where[] = "p.category_id={$cat}";
        }

        if ($search !== '') {
            $search = $this->escape($search);
            $where[] = "(p.name LIKE '%{$search}%' OR p.description LIKE '%{$search}%')";
        }

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        if ($sort === 'price_asc') {
            $sql .= ' ORDER BY p.price ASC';
        } elseif ($sort === 'price_desc') {
            $sql .= ' ORDER BY p.price DESC';
        } else {
            $sql .= ' ORDER BY p.created_at DESC';
        }

        $result = $this->query($sql);
        return $this->fetch_all($result);
    }

    public function getById($id) {
        $id = intval($id);
        $result = $this->query("SELECT p.*, c.name as category_name FROM {$this->table} p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id={$id} LIMIT 1");
        return $this->fetch_assoc($result);
    }

    public function updateStock($id, $qty) {
        $id = intval($id);
        $qty = intval($qty);
        $this->query("UPDATE {$this->table} SET stock = GREATEST(0, stock - {$qty}) WHERE id={$id}");
    }

    public function count() {
        $result = $this->query("SELECT COUNT(*) as c FROM {$this->table}");
        $data = $this->fetch_assoc($result);
        return $data['c'];
    }

    public function create($category_id, $name, $description, $price, $size, $color, $image, $stock) {
        $category_id = intval($category_id);
        $name = $this->escape($name);
        $description = $this->escape($description);
        $price = floatval($price);
        $size = $this->escape($size);
        $color = $this->escape($color);
        $image = $this->escape($image);
        $stock = intval($stock);

        $this->query("INSERT INTO {$this->table} (category_id, name, description, price, size, color, image, stock) VALUES ({$category_id}, '{$name}', '{$description}', {$price}, '{$size}', '{$color}', '{$image}', {$stock})");
        return $this->insert_id();
    }

    public function update($id, $category_id, $name, $description, $price, $size, $color, $image, $stock) {
        $id = intval($id);
        $category_id = intval($category_id);
        $name = $this->escape($name);
        $description = $this->escape($description);
        $price = floatval($price);
        $size = $this->escape($size);
        $color = $this->escape($color);
        $image = $this->escape($image);
        $stock = intval($stock);

        $this->query("UPDATE {$this->table} SET category_id={$category_id}, name='{$name}', description='{$description}', price={$price}, size='{$size}', color='{$color}', image='{$image}', stock={$stock} WHERE id={$id}");
    }

    public function delete($id) {
        $id = intval($id);
        $this->query("DELETE FROM {$this->table} WHERE id={$id}");
    }

    public function getByIds($ids) {
        if (empty($ids)) return [];
        $ids_str = implode(',', array_map('intval', $ids));
        $result = $this->query("SELECT * FROM {$this->table} WHERE id IN ({$ids_str})");
        return $this->fetch_all($result);
    }
}
?>
