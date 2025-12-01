<?php
/**
 * Category Model
 */
class Category extends Model {
    protected $table = 'categories';

    public function getAll() {
        $result = $this->query("SELECT * FROM {$this->table} ORDER BY name");
        return $this->fetch_all($result);
    }

    public function getById($id) {
        $id = intval($id);
        $result = $this->query("SELECT * FROM {$this->table} WHERE id={$id} LIMIT 1");
        return $this->fetch_assoc($result);
    }

    public function create($name, $slug = '') {
        $name = $this->escape($name);
        $slug = $this->escape($slug);
        $this->query("INSERT INTO {$this->table} (name, slug) VALUES ('{$name}', '{$slug}')");
        return $this->insert_id();
    }

    public function update($id, $name, $slug = '') {
        $id = intval($id);
        $name = $this->escape($name);
        $slug = $this->escape($slug);
        $this->query("UPDATE {$this->table} SET name='{$name}', slug='{$slug}' WHERE id={$id}");
    }

    public function delete($id) {
        $id = intval($id);
        $this->query("DELETE FROM {$this->table} WHERE id={$id}");
    }
}
?>
