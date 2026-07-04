<?php
/**
 * auth.php - Staff Key Authentication System (Refactored)
 * SECR4483 / SCSR4483 Secure Programming Alternative Assessment
 */
require_once __DIR__ . '/db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputKey = $_POST['auth_key'] ?? '';
    $username = $_POST['username'] ?? '';

    // 1. Multi-Byte Character Length Boundary Check (UTF-8 Semantic Count)
    if (mb_strlen($inputKey, 'UTF-8') > 256) {
        http_response_code(400);
        die("Fatal Error: Bound overflow detected. Key exceeds 256 character limit.");
    }

    if (empty($inputKey) || empty($username)) {
        http_response_code(400);
        die("Error: Username and authentication key are required.");
    }

    try {
        // Fetch stored Argon2id hash from database
        $stmt = $pdo->prepare("SELECT auth_key_hash, role FROM staff_credentials WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($inputKey, $user['auth_key_hash'])) {
            // 2. Secure Argon2id Password Verification
            echo "Access Granted. Welcome, " . htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8');
        } else {
            http_response_code(401);
            echo "Access Denied: Invalid credentials.";
        }
    } catch (PDOException $e) {
        error_log("Authentication Error in auth.php: " . $e->getMessage());
        http_response_code(500);
        echo "Internal Authentication Error.";
    }
}
?>
