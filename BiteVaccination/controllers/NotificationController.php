<?php
require_once __DIR__ . '/../core/Controller.php';

class NotificationController extends Controller {
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
    }

    public function index() {
        $query = "SELECT * FROM notifications WHERE user_id = :uid ORDER BY created_at DESC LIMIT 50";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':uid', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->view('notifications/index', ['notifications' => $notifications]);
    }
}
