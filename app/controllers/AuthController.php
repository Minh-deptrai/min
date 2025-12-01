<?php
/**
 * Auth Controller - Handle Login & Register
 */
class AuthController extends Controller {
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect('index.php');
        }

        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user_model = new User();
            $result = $user_model->login($username, $password);

            if (isset($result['error'])) {
                $err = $result['error'];
            } else {
                $_SESSION['user_logged'] = true;
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['user_name'] = $result['username'];
                $this->redirect('index.php');
            }
        }

        $this->render('auth/login', ['error' => $err]);
    }

    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect('index.php');
        }

        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $user_model = new User();
            $result = $user_model->register($username, $email, $password);

            if (isset($result['error'])) {
                $err = $result['error'];
            } else {
                $this->redirect('login.php');
            }
        }

        $this->render('auth/register', ['error' => $err]);
    }

    public function logout() {
        session_unset();
        session_destroy();
        $this->redirect('index.php');
    }
}
?>
