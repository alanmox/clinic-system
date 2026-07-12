<?php
require_once __DIR__ . '/../config/config.php';

/**
 * DHANA YA ENCAPSULATION & SECURITY PRACTICE:
 * Class hii inaficha ugumu wa kiufundi wa usimbaji wa data (Encryption).
 * Kulingana na mahitaji ya assignment (CBE BIT 2):
 * - ENCRYPTION APPROACH: AES-256-CBC algorithm (Advanced Encryption Standard).
 * - KEY MANAGEMENT: Ufunguo umehifadhiwa kwa usalama kama constant kwenye config/config.php (ENCRYPTION_KEY).
 * - INITIALIZATION VECTOR (IV): Kila row inapata IV ya kipekee na ya nasibu (openssl_random_pseudo_bytes) 
 *   kuzuia mashambulizi ya kimtindo (pattern attacks), kisha inaunganishwa na data na kuhifadhiwa.
 */
class Encryptor {

    /**
     * Kusimba maandishi ya kawaida (Plain Text -> Cipher Text)
     */
    public static function encrypt(string $plainText): string {
        if (empty($plainText)) return '';
        // Hutengeneza IV ya nasibu ya urefu wa bytes 16 (kwa AES-256-CBC)
        $iv = openssl_random_pseudo_bytes(16);
        // Husimba data kwa kutumia algorithm ya AES-256-CBC na ufunguo wetu
        $encrypted = openssl_encrypt(
            $plainText, ENCRYPTION_CIPHER, ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv
        );
        if ($encrypted === false) throw new RuntimeException('Encryption failed.');
        
        // Tunaunganisha IV + encrypted data kisha tunabadilisha kuwa base64
        // (IV inahitajika baadaye ili ku-decrypt data hii)
        return base64_encode($iv . $encrypted);
    }

    /**
     * Kufumbua maandishi yaliyosimbwa (Cipher Text -> Plain Text)
     */
    public static function decrypt(string $encryptedText): string {
        if (empty($encryptedText)) return '';
        // Badilisha kutoka Base64 kurudi kwenye bytes mbichi
        $decoded = base64_decode($encryptedText);
        $ivLength = openssl_cipher_iv_length(ENCRYPTION_CIPHER); // Bytes 16
        
        // Tenga IV na Data yenyewe
        $iv = substr($decoded, 0, $ivLength);          // Sehemu ya kwanza = IV
        $encrypted = substr($decoded, $ivLength);       // Sehemu iliyobaki = data yenyewe
        
        // Fumbua data
        $decrypted = openssl_decrypt(
            $encrypted, ENCRYPTION_CIPHER, ENCRYPTION_KEY, OPENSSL_RAW_DATA, $iv
        );
        if ($decrypted === false) throw new RuntimeException('Decryption failed.');
        return $decrypted;
    }
}