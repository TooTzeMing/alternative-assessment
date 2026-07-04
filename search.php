<?php
/**
 * search.php - Secure Patient & Medical Record Search Proxy
 * SECR4483 / SCSR4483 Secure Programming Alternative Assessment
 */
require_once __DIR__ . '/db_config.php';

$keyword = $_GET['keyword'] ?? '';

if (empty($keyword)) {
    echo "<div>Please enter a search keyword.</div>";
    exit;
}

try {
    // 1. PDO Prepared Statement (Data-Plane vs Command-Plane Isolation)
    $stmt = $pdo->prepare("SELECT id, name, illness_history FROM patient_records WHERE name LIKE :keyword");
    
    // Bind input strictly as literal parameter
    $searchPattern = "%" . $keyword . "%";
    $stmt->bindParam(':keyword', $searchPattern, PDO::PARAM_STR);
    $stmt->execute();

    $results = $stmt->fetchAll();

    if (count($results) > 0) {
        // 2. Context-Aware Output Encoding (XSS Prevention)
        echo "<div>Result found for keyword: " . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') . "</div><br>";
        foreach ($results as $row) {
            $safeName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
            $safeHistory = htmlspecialchars($row['illness_history'], ENT_QUOTES, 'UTF-8');
            echo "<div>Patient: {$safeName} | History: {$safeHistory}</div><hr>";
        }
    } else {
        // Safe output reflection on empty result
        echo "No records found for: " . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
    }
} catch (PDOException $e) {
    // Log error internally and output generic error message
    error_log("Database Error in search.php: " . $e->getMessage());
    echo "An unexpected error occurred. Please try again later.";
}
?>
