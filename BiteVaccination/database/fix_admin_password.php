<?php
// Script to fix admin password hash
require_once __DIR__ . '/../config/database.php';

try {
    // Database connection
    $host = 'localhost';
    $dbname = 'bite_vaccination';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Generate new password hash
    $plainPassword = 'admin123';
    $newHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    
    // Update the admin account with correct hash and default credentials
    $sql = "UPDATE users SET password = ?, email = 'admin@bitecenter.com', username = 'admin' WHERE role = 'admin'";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$newHash]);
    
    echo "✅ Admin credentials updated successfully!\n";
    echo "📧 Email: admin@bitecenter.com\n";
    echo "👤 Username: admin\n";
    echo "🔑 Password: admin123\n";
    echo "🔐 New Hash: $newHash\n\n";
    
    // Verify the update
    $verifySql = "SELECT password, email, username FROM users WHERE role = 'admin' LIMIT 1";
    $verifyStmt = $pdo->prepare($verifySql);
    $verifyStmt->execute();
    $storedAdmin = $verifyStmt->fetch(PDO::FETCH_ASSOC);
    $storedHash = $storedAdmin['password'];
    $storedEmail = $storedAdmin['email'];
    $storedUsername = $storedAdmin['username'];
    
    echo "📧 Stored Email: $storedEmail\n";
    echo "👤 Stored Username: $storedUsername\n";
    
    if (password_verify($plainPassword, $storedHash)) {
        echo "✅ Password verification successful! You can now login.\n";
    } else {
        echo "❌ Password verification failed.\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error updating password: " . $e->getMessage() . "\n";
}
?>
