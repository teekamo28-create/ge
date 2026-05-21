<?php
require_once __DIR__ . '/../core/Controller.php';

class UserController extends Controller {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        if (($_SESSION['role'] ?? '') !== ROLE_ADMIN) {
            $_SESSION['error'] = 'Access denied. Admin only.';
            $this->redirect('dashboard');
        }
        $this->userModel = $this->model('User');
    }

    public function index() {
        $role = isset($_GET['role']) ? $this->sanitize($_GET['role']) : '';
        $users = $this->userModel->getAllUsers($role ?: null, 100, 0);
        $this->view('users/index', ['users' => $users, 'filterRole' => $role]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requireCsrf();
            $data = [
                'username' => $this->sanitize($_POST['username']),
                'email' => $this->sanitize($_POST['email']),
                'password' => $_POST['password'],
                'full_name' => $this->sanitize($_POST['full_name']),
                'phone' => $this->sanitize($_POST['phone'] ?? ''),
                'role' => $this->sanitize($_POST['role']),
            ];
            if ($data['role'] !== ROLE_ADMIN) {
                $_SESSION['error'] = 'Only admin accounts can be created here. Patients register on the public page.';
                $this->view('users/create');
                return;
            }
            if ($this->userModel->findByEmail($data['email'])) {
                $_SESSION['error'] = 'Email already exists.';
                $this->view('users/create');
                return;
            }
            if ($this->userModel->create($data)) {
                $_SESSION['success'] = 'User account created successfully.';
                $this->redirect('users');
                return;
            }
            $_SESSION['error'] = 'Failed to create user.';
        }
        $this->view('users/create');
    }
}
