<?php
/**
 * crypto_vault.php - Patient Medical Records Symmetric Protection (AES-256-GCM AEAD)
 * SECR4483 / SCSR4483 Secure Programming Alternative Assessment
 */

// Load environment configuration helper
function getMasterKey(): string {
    $encodedKey = $_ENV['APP_MASTER_KEY'] ?? getenv('APP_MASTER_KEY') ?? '';
    if (empty($encodedKey)) {
        throw new RuntimeException("Fatal: APP_MASTER_KEY is not defined in environment.");
    }
    $decodedKey = base64_decode($encodedKey, true);
    if ($decodedKey === false || strlen($decodedKey) !== 32) {
        throw new RuntimeException("Fatal: APP_MASTER_KEY must be a valid Base64-encoded 256-bit (32-byte) key.");
    }
    return $decodedKey;
}

/**
 * Encrypts payload using AES-256-GCM AEAD
 */
function encryptPayload(string $plaintext, string $key): string {
    $iv = random_bytes(12); // Dynamic 96-bit IV
    $tag = ''; // 16-byte Authentication Tag passed by reference

    $ciphertext = openssl_encrypt(
        $plaintext,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag,
        '', // Additional Authenticated Data (AAD)
        16  // 128-bit Tag length
    );

    if ($ciphertext === false) {
        throw new RuntimeException("Encryption operation failed.");
    }

    // Binary Serialization: IV (12B) + Auth Tag (16B) + Ciphertext
    $packedBinary = $iv . $tag . $ciphertext;
    return base64_encode($packedBinary);
}

/**
 * Decrypts and verifies payload using AES-256-GCM AEAD
 */
function decryptPayload(string $base64Payload, string $key): string {
    $rawBinary = base64_decode($base64Payload, true);
    if ($rawBinary === false || strlen($rawBinary) < 28) {
        throw new Exception("Cryptographic Authentication Failed: Invalid payload length.");
    }

    // Unpack components via byte offsets
    $iv = substr($rawBinary, 0, 12);
    $tag = substr($rawBinary, 12, 16);
    $ciphertext = substr($rawBinary, 28);

    $plaintext = openssl_decrypt(
        $ciphertext,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($plaintext === false) {
        throw new Exception("Cryptographic Authentication Failed: Ciphertext tampered or tag mismatch.");
    }

    return $plaintext;
}

// Request Handler
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $medical_payload = $_POST['payload'] ?? '';
    
    if (empty($medical_payload)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Payload is required."]);
        exit;
    }

    try {
        $masterKey = getMasterKey();
        $encryptedData = encryptPayload($medical_payload, $masterKey);
        
        header('Content-Type: application/json');
        echo json_encode(["status" => "vaulted", "data" => $encryptedData]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
}
?>
