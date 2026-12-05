<?php
class Totp
{
    /**
     * RFC 4648 base32 alphabet (no padding used).
     */
    const ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Default time step in seconds.
     */
    const STEP = 30;

    /**
     * Default number of digits.
     */
    const DIGITS = 6;

    /**
     * Generate a new random base32 secret.
     *
     * @param int $bytes
     */
    public static function generateSecret($bytes = 20)
    {
        return self::base32Encode(random_bytes($bytes));
    }

    /**
     * Build an otpauth:// provisioning URI for authenticator apps / QR codes.
     *
     * @param string $secret
     * @param string $label
     * @param string $issuer
     * @return string
     */
    public static function otpauthUri($secret, $label, $issuer = 'ezXSS')
    {
        $label = $issuer . ':' . $label;
        $query = http_build_query(array(
            'secret'    => $secret,
            'issuer'    => $issuer,
            'algorithm' => 'SHA1',
            'digits'    => self::DIGITS,
            'period'    => self::STEP,
        ));
        return 'otpauth://totp/' . rawurlencode($label) . '?' . $query;
    }

    /**
     * Verify a submitted code against a base32 secret with +/-$window tolerance.
     *
     * @param string $secret
     * @param string $code
     * @param int $window
     * @param int $time
     * @return bool
     */
    public static function verify($secret, $code, $window = 1, $time = null)
    {
        return self::matchedCounter($secret, $code, $window, $time) !== null;
    }

    /**
     * Time-step counter a submitted code matches within +/-$window, or null when it matches none.
     *
     * @param string $secret
     * @param string $code
     * @param int $window
     * @param int $time
     * @return int|null
     */
    private static function matchedCounter($secret, $code, $window = 1, $time = null)
    {
        $code = preg_replace('/\s+/', '', (string) $code);
        if (!preg_match('/^\d{' . self::DIGITS . '}$/', $code)) {
            return null;
        }
        $secret = strtoupper(preg_replace('/\s+/', '', (string) $secret));
        if ($secret === '' || preg_match('/[^A-Z2-7]/', $secret)) {
            return null;
        }

        $key = self::base32Decode($secret);
        if ($key === '') {
            return null;
        }
        $time = ($time === null) ? time() : $time;
        $current = (int) floor($time / self::STEP);

        for ($i = -$window; $i <= $window; $i++) {
            if (hash_equals(self::hotp($key, $current + $i), $code)) {
                return $current + $i;
            }
        }
        return null;
    }

    /**
     * Verify a code once: a passing code is recorded so it cannot be replayed within its window.
     *
     * @param string $secret
     * @param string $code
     * @param string $scopeKey
     * @param int $window
     * @return bool
     */
    public static function verifyOnce($secret, $code, $scopeKey, $window = 1)
    {
        $counter = self::matchedCounter($secret, $code, $window);
        if ($counter === null) {
            return false;
        }
        return Cache::increment('totp_used:' . $scopeKey . ':' . $counter) === 1;
    }

    /**
     * TOTP code for a RAW binary key at a given time (RFC 6238).
     *
     * @param string $key
     * @param int $time
     * @param int $step
     * @param int $digits
     */
    public static function totpAt($key, $time = null, $step = self::STEP, $digits = self::DIGITS)
    {
        $time = ($time === null) ? time() : $time;
        $counter = (int) floor($time / $step);
        return self::hotp($key, $counter, $digits);
    }

    /**
     * HOTP code for a RAW binary key and counter (RFC 4226).
     *
     * @param string $key
     * @param int $counter
     * @param int $digits
     */
    public static function hotp($key, $counter, $digits = self::DIGITS)
    {
        $binCounter = pack('N*', 0) . pack('N*', $counter);
        $hash = hash_hmac('sha1', $binCounter, $key, true);

        $offset = ord($hash[strlen($hash) - 1]) & 0x0F;
        $binary = ((ord($hash[$offset]) & 0x7F) << 24)
            | ((ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((ord($hash[$offset + 2]) & 0xFF) << 8)
            | (ord($hash[$offset + 3]) & 0xFF);

        $otp = $binary % pow(10, $digits);
        return str_pad((string) $otp, $digits, '0', STR_PAD_LEFT);
    }

    /**
     * base32-encode raw bytes.
     *
     * @param string $data
     * @return string
     */
    public static function base32Encode($data)
    {
        if ($data === '') {
            return '';
        }

        $binary = '';
        $len = strlen($data);
        for ($i = 0; $i < $len; $i++) {
            $binary .= str_pad(decbin(ord($data[$i])), 8, '0', STR_PAD_LEFT);
        }

        $output = '';
        foreach (str_split($binary, 5) as $chunk) {
            $chunk = str_pad($chunk, 5, '0', STR_PAD_RIGHT);
            $output .= self::ALPHABET[bindec($chunk)];
        }
        return $output;
    }

    /**
     * base32-decode a string into raw bytes.
     *
     * @param string $data
     * @return string
     */
    public static function base32Decode($data)
    {
        $data = strtoupper(rtrim((string) $data, '='));
        if ($data === '') {
            return '';
        }

        $binary = '';
        $len = strlen($data);
        for ($i = 0; $i < $len; $i++) {
            $position = strpos(self::ALPHABET, $data[$i]);
            if ($position === false) {
                return '';
            }
            $binary .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
        }

        $output = '';
        foreach (str_split($binary, 8) as $byte) {
            if (strlen($byte) === 8) {
                $output .= chr(bindec($byte));
            }
        }
        return $output;
    }
}
