<?php
class User extends Model {
    protected $table = 'users';
    
    public function authenticate($identifier, $password) {
        $identifier = trim($identifier);
        $query = "SELECT * FROM {$this->table}
                  WHERE LOWER(email) = LOWER(:identifier)
                     OR LOWER(username) = LOWER(:identifier2)
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':identifier', $identifier);
        $stmt->bindParam(':identifier2', $identifier);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    public function authenticateByEmail($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    public function findByUsername($username) {
        $query = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findByEmail($email) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmailOrUsername($identifier) {
        $identifier = trim($identifier);
        $query = "SELECT * FROM {$this->table}
                  WHERE LOWER(email) = LOWER(:identifier)
                     OR LOWER(username) = LOWER(:identifier2)
                  LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':identifier', $identifier);
        $stmt->bindParam(':identifier2', $identifier);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function create($data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        try {
            return parent::create($data);
        } catch (PDOException $e) {
            if ((int) $e->errorInfo[1] === 1062) {
                throw new Exception('Email or username already exists.');
            }
            throw new Exception('Could not save user account: ' . $e->getMessage());
        }
    }
    
    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $query = "UPDATE {$this->table} SET password = :password, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':id', $userId);
        
        return $stmt->execute();
    }
    
    public function getAllUsers($role = null, $limit = null, $offset = 0) {
        $query = "SELECT id, username, email, full_name, role, phone, created_at FROM {$this->table}";
        
        if ($role) {
            $query .= " WHERE role = :role";
        }
        
        $query .= " ORDER BY created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->db->prepare($query);
        
        if ($role) {
            $stmt->bindParam(':role', $role);
        }
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countActive() {
        $query = "SELECT COUNT(*) as active_count FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? (int)$result['active_count'] : 0;
    }
    
    public function getMonthlyCounts($months = 12) {
        $query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as total
                  FROM {$this->table}
                  WHERE role IN ('admin', 'patient')
                  AND created_at >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                  GROUP BY period
                  ORDER BY period ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':months', (int) $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserStats() {
        $query = "SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
                    SUM(CASE WHEN role = 'patient' THEN 1 ELSE 0 END) as patient_count,
                    COUNT(*) as active_users
                  FROM {$this->table}
                  WHERE role IN ('admin', 'patient')";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    private function normalizeJsonValue($value) {
        if ($value === null) {
            return null;
        }

        // If the value is already valid JSON text, preserve it.
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $value;
            }
        }

        return json_encode($value);
    }

    public function logActivity($userId, $action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
        $query = "INSERT INTO activity_logs (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
                  VALUES (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent)";
        
        $oldValues = $this->normalizeJsonValue($oldValues);
        $newValues = $this->normalizeJsonValue($newValues);
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        try {
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':action', $action);
            $stmt->bindParam(':table_name', $tableName);
            $stmt->bindParam(':record_id', $recordId);
            $stmt->bindParam(':old_values', $oldValues);
            $stmt->bindParam(':new_values', $newValues);
            $stmt->bindParam(':ip_address', $ipAddress);
            $stmt->bindParam(':user_agent', $userAgent);

            return $stmt->execute();
        } catch (PDOException $e) {
            // Logging failure should not block the main workflow.
            return false;
        }
    }
}

?>
