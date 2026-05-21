<?php
/**
 * Security helpers: XSS escape, encryption for sensitive values.
 */
class Security {
    public static function e($value) {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function encrypt($plaintext) {
        if ($plaintext === '' || $plaintext === null) {
            return '';
        }
        $key = hash('sha256', ENCRYPTION_KEY, true);
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($plaintext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $encrypted);
    }

    public static function decrypt($ciphertext) {
        if ($ciphertext === '' || $ciphertext === null) {
            return '';
        }
        $raw = base64_decode($ciphertext, true);
        if ($raw === false || strlen($raw) < 17) {
            return '';
        }
        $key = hash('sha256', ENCRYPTION_KEY, true);
        $iv = substr($raw, 0, 16);
        $encrypted = substr($raw, 16);
        $decrypted = openssl_decrypt($encrypted, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return $decrypted !== false ? $decrypted : '';
    }
}
