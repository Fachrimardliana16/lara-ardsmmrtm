<?php

declare(strict_types=1);

namespace Ardson;

/**
 * AES-256-GCM for CVs at rest. Binary layout matches the Node service:
 * [12-byte IV][16-byte auth tag][ciphertext].
 */
final class Cipher
{
    /** @return array{encrypted:bool} */
    public static function encryptFile(string $path): array
    {
        $key = self::key('security.cv_key');
        if ($key === null) {
            throw new \RuntimeException('CV encryption is not configured; refusing to store a plaintext CV.');
        }

        $plain = file_get_contents($path);
        if ($plain === false) {
            throw new \RuntimeException('Could not read the uploaded CV.');
        }

        $iv = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt(
            $plain,
            'aes-256-gcm',
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            16
        );
        if ($ciphertext === false) {
            throw new \RuntimeException('Could not securely store the uploaded CV.');
        }

        if (file_put_contents($path, $iv . $tag . $ciphertext, LOCK_EX) === false) {
            throw new \RuntimeException('Could not securely store the uploaded CV.');
        }

        return ['encrypted' => true];
    }

    public static function decryptFile(string $path): string
    {
        $raw = file_get_contents($path);
        if ($raw === false) {
            throw new \RuntimeException('CV file missing on disk.');
        }

        // Legacy plaintext files written before encryption was enabled.
        $head8 = substr($raw, 0, 8);
        if (strncmp($raw, '%PDF-', 5) === 0
            || substr($raw, 0, 2) === 'PK'
            || $head8 === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1") {
            return $raw;
        }

        $key = self::key('security.cv_key');
        if ($key === null) {
            throw new \RuntimeException('CV encryption is not configured.');
        }

        if (strlen($raw) < 28) {
            throw new \RuntimeException('CV file is not a valid encrypted document.');
        }

        $iv = substr($raw, 0, 12);
        $tag = substr($raw, 12, 16);
        $ciphertext = substr($raw, 28);

        $plain = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($plain === false) {
            throw new \RuntimeException('Could not decrypt the CV.');
        }
        return $plain;
    }

    public static function enabled(): bool
    {
        return (string) App::cfg('security.cv_key', '') !== '';
    }

    /** Encrypt an arbitrary string for backup-at-rest storage. */
    public static function encryptBackup(string $plain): string
    {
        $key = self::key('security.backup_key');
        if ($key === null) {
            throw new \RuntimeException('Backup encryption is not configured; refusing to store a plaintext backup.');
        }
        $iv = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
        if ($ciphertext === false) {
            throw new \RuntimeException('Could not encrypt the backup.');
        }
        return 'enc:v1:' . base64_encode($iv . $tag . $ciphertext);
    }

    public static function decryptBackup(string $stored): string
    {
        if (strncmp($stored, 'enc:v1:', 7) !== 0) {
            return $stored; // Legacy plaintext backup created before encryption.
        }
        $key = self::key('security.backup_key');
        if ($key === null) {
            throw new \RuntimeException('Backup encryption is not configured.');
        }
        $raw = base64_decode(substr($stored, 7), true);
        if ($raw === false || strlen($raw) < 28) {
            throw new \RuntimeException('Backup payload is corrupt.');
        }
        $iv = substr($raw, 0, 12);
        $tag = substr($raw, 12, 16);
        $ciphertext = substr($raw, 28);
        $plain = openssl_decrypt($ciphertext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        if ($plain === false) {
            throw new \RuntimeException('Could not decrypt the backup.');
        }
        return $plain;
    }

    private static function key(string $configPath): ?string
    {
        $hex = (string) App::cfg($configPath, '');
        if ($hex === '') {
            return null;
        }
        if (!preg_match('/^[0-9a-fA-F]{64}$/', $hex)) {
            throw new \RuntimeException('Encryption key must be a 32-byte hex string (64 hex characters).');
        }
        return hex2bin($hex);
    }
}
