<?php

namespace App\Services;

/**
 * TOTP (Time-based One-Time Password) implementation
 * Follows RFC 6238 / RFC 4226 — compatible with Google Authenticator, Authy, etc.
 */
class TwoFactorService
{
    private const PERIOD = 30;       // Time step in seconds
    private const DIGITS = 6;        // OTP length
    private const ALGORITHM = 'sha1'; // HMAC algorithm
    private const SECRET_LENGTH = 20; // Secret key length in bytes

    /**
     * Generate a new base32-encoded secret key.
     */
    public function generateSecretKey(): string
    {
        $bytes = random_bytes(self::SECRET_LENGTH);
        return $this->base32Encode($bytes);
    }

    /**
     * Verify a TOTP code against a secret.
     * Allows ±1 time window for clock drift tolerance.
     */
    public function verifyCode(string $secret, string $code, int $window = 1): bool
    {
        $code = str_pad($code, self::DIGITS, '0', STR_PAD_LEFT);
        $timestamp = time();

        for ($i = -$window; $i <= $window; $i++) {
            $timeSlice = intdiv($timestamp, self::PERIOD) + $i;
            $expected = $this->generateCode($secret, $timeSlice);
            if (hash_equals($expected, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate TOTP code for a given time slice.
     */
    private function generateCode(string $secret, int $timeSlice): string
    {
        $secretBytes = $this->base32Decode($secret);
        $time = pack('N*', 0, $timeSlice); // 8-byte big-endian

        $hmac = hash_hmac(self::ALGORITHM, $time, $secretBytes, true);
        $offset = ord($hmac[strlen($hmac) - 1]) & 0x0F;

        $value = (
            ((ord($hmac[$offset]) & 0x7F) << 24) |
            ((ord($hmac[$offset + 1]) & 0xFF) << 16) |
            ((ord($hmac[$offset + 2]) & 0xFF) << 8) |
            (ord($hmac[$offset + 3]) & 0xFF)
        );

        $otp = $value % (10 ** self::DIGITS);
        return str_pad((string) $otp, self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Build the provisioning URI for QR code generation.
     */
    public function getProvisioningUri(string $secret, string $email, string $issuer = 'SalesManagement'): string
    {
        $label = rawurlencode($issuer . ':' . $email);
        $params = http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => strtoupper(self::ALGORITHM),
            'digits' => self::DIGITS,
            'period' => self::PERIOD,
        ]);

        return "otpauth://totp/{$label}?{$params}";
    }

    /**
     * Generate 8 recovery codes.
     */
    public function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4))) . '-' . strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }

    /**
     * Generate a QR code as an SVG string using a simple implementation.
     */
    public function generateQrCodeSvg(string $uri): string
    {
        // Use a public QR code API to generate the image URL
        // For production, consider using a server-side QR library
        $encoded = urlencode($uri);
        $size = 200;
        return '<img src="https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&data=' . $encoded . '" 
                alt="QR Code" width="' . $size . '" height="' . $size . '" 
                class="rounded-lg border border-gray-200 dark:border-gray-600">';
    }

    // ── Base32 encoding/decoding ──

    private function base32Encode(string $data): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $binary = '';
        foreach (str_split($data) as $char) {
            $binary .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }

        $result = '';
        foreach (str_split($binary, 5) as $chunk) {
            $chunk = str_pad($chunk, 5, '0', STR_PAD_RIGHT);
            $result .= $alphabet[bindec($chunk)];
        }

        return $result;
    }

    private function base32Decode(string $data): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $data = strtoupper(rtrim($data, '='));
        $binary = '';

        foreach (str_split($data) as $char) {
            $index = strpos($alphabet, $char);
            if ($index === false) continue;
            $binary .= str_pad(decbin($index), 5, '0', STR_PAD_LEFT);
        }

        $result = '';
        foreach (str_split($binary, 8) as $byte) {
            if (strlen($byte) < 8) break;
            $result .= chr(bindec($byte));
        }

        return $result;
    }
}
