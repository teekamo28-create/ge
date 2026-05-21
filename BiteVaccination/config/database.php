<?php
class Database {
    private static $instance = null;
    private $host = 'localhost';
    private $db_name = 'bite_vaccination';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        if (self::$instance !== null) {
            return self::$instance;
        }

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            self::$instance = $this->conn;
        } catch (PDOException $exception) {
            if (strpos($exception->getMessage(), '1049') !== false) {
                die('<div style="padding: 20px; background-color: #fee; border: 1px solid #f99; border-radius: 5px; margin: 20px; font-family: Arial;">
                    <h2 style="color: #c00;">Database Not Found</h2>
                    <p>The database has not been set up yet.</p>
                    <p><strong>Please run the setup first:</strong></p>
                    <p><a href="http://localhost/BiteVaccination/setup.php" style="color: #0066cc; text-decoration: underline;">Click here to set up the database</a></p>
                    <p style="color: #666; font-size: 12px; margin-top: 20px;">Make sure Apache and MySQL are running in XAMPP.</p>
                </div>');
            }
            echo "Connection error: " . $exception->getMessage();
            return null;
        }

        return self::$instance;
    }
}
