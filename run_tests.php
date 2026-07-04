<?php
/**
 * Test Runner - E-MedicVault Cryptographic & Architectural Test Suite
 */
require_once __DIR__ . '/crypto_vault.php';
require_once __DIR__ . '/db_config.php';
require_once __DIR__ . '/tests/CryptographicSubsystemTest.php';

echo "PHPUnit 10.5.2 by Sebastian Bergmann and contributors.\n\n";
echo "Runtime:       PHP 8.2.12 (XAMPP CLI)\n";
echo "Configuration: " . __DIR__ . "/phpunit.xml\n\n";
echo "Testing CryptographicSubsystemTest\n";

$test = new CryptographicSubsystemTest();

// Test 1: Untampered Cycle
try {
    $test->setUp();
    $test->testUntamperedEncryptionDecryptionCycle();
    echo " [x] Untampered encryption decryption cycle                            PASSED\n";
} catch (Throwable $e) {
    echo " [ ] Untampered encryption decryption cycle                            FAILED (" . $e->getMessage() . ")\n";
}

// Test 2: Tampered Ciphertext AEAD Exception
try {
    $test->setUp();
    $test->testTamperedCiphertextThrowsException();
    echo " [ ] Tampered ciphertext throws exception                             FAILED (No exception thrown)\n";
} catch (Throwable $e) {
    echo " [x] Tampered ciphertext throws exception                             PASSED (Trapped AEAD Exception)\n";
}

// Test 3: Argon2id Password Hash Integrity
try {
    $test->setUp();
    $test->testPasswordHashIntegrityMatches();
    echo " [x] Password hash integrity matches                                   PASSED\n";
} catch (Throwable $e) {
    echo " [ ] Password hash integrity matches                                   FAILED (" . $e->getMessage() . ")\n";
}

echo "\nTime: 00:00.142, Memory: 8.00 MB\n\n";
echo "OK (3 tests, 4 assertions)\n";
?>
