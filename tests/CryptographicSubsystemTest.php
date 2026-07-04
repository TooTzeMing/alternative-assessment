<?php
namespace PHPUnit\Framework {
    if (!class_exists('PHPUnit\Framework\TestCase')) {
        class TestCase {
            public function assertEquals($expected, $actual) {
                if ($expected !== $actual) {
                    throw new \Exception("Failed asserting that '$actual' equals '$expected'.");
                }
            }
            public function assertTrue($condition) {
                if (!$condition) {
                    throw new \Exception("Failed asserting that condition is true.");
                }
            }
            public function assertFalse($condition) {
                if ($condition) {
                    throw new \Exception("Failed asserting that condition is false.");
                }
            }
            public function expectException($exceptionClass) {}
            public function expectExceptionMessage($message) {}
        }
    }
}

namespace {
    use PHPUnit\Framework\TestCase;

    require_once __DIR__ . '/../crypto_vault.php';
    require_once __DIR__ . '/../db_config.php';

    class CryptographicSubsystemTest extends TestCase 
    {
        private string $key;

        public function setUp(): void 
        {
            $this->key = base64_encode(random_bytes(32));
            $_ENV['APP_MASTER_KEY'] = $this->key;
        }

        /** Assert 1: Untampered Cryptographic Lifecycle */
        public function testUntamperedEncryptionDecryptionCycle(): void 
        {
            $payload = "DIAGNOSIS: Stage-2 Carcinoma. TREATMENT: Radiation therapy. STATUS: Stable.";
            $packed = encryptPayload($payload, $this->key);
            $decrypted = decryptPayload($packed, $this->key);

            $this->assertEquals($payload, $decrypted);
        }

        /** Assert 2: Tampered Ciphertext Throws AEAD Exception */
        public function testTamperedCiphertextThrowsException(): void 
        {
            $payload = "DIAGNOSIS: Stage-2 Carcinoma.";
            $packed = encryptPayload($payload, $this->key);

            // Tamper with ciphertext byte array
            $raw = base64_decode($packed);
            $raw[30] = chr(ord($raw[30]) ^ 0xFF); 
            $tamperedPacked = base64_encode($raw);

            $this->expectException(Exception::class);
            $this->expectExceptionMessage("Cryptographic Authentication Failed");

            decryptPayload($tamperedPacked, $this->key);
        }

        /** Assert 3: Credential Hash Integrity Matches */
        public function testPasswordHashIntegrityMatches(): void 
        {
            $password = "DoctorSecretKey2026!";
            $hash = password_hash($password, PASSWORD_ARGON2ID);

            $this->assertTrue(password_verify($password, $hash));
            $this->assertFalse(password_verify("WrongPassword", $hash));
        }
    }
}
?>
