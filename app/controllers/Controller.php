<?php
/**
 * Base Controller Class
 */
class Controller {
    protected $view_data = [];

    protected function render($view, $data = []) {
        $this->view_data = array_merge($this->view_data, $data);
        extract($this->view_data);
        require __DIR__ . "/../views/{$view}.php";
        exit;
    }

    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function isLoggedIn() {
        return isset($_SESSION['user_logged']) && $_SESSION['user_logged'] === true;
    }

    protected function isAdminLoggedIn() {
        return isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
    }

    protected function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    protected function getCurrentUser() {
        if (!$this->isLoggedIn()) return null;
        $user_model = new User();
        return $user_model->getById($this->getCurrentUserId());
    }
}
?>
