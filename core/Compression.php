<?php
class Compression
{
    /**
     * Whether blob compression is enabled globally.
     */
    public static function enabled()
    {
        return Setting::enabled('compress') && function_exists('gzdeflate');
    }

    /**
     * Whether a stored screenshot value is an on-disk filename rather than inline base64.
     *
     * @param string $value
     * @return bool
     */
    public static function isStoredScreenshotFile($value)
    {
        return (bool) preg_match('/^[0-9a-f]{52}$/', (string) $value);
    }

    /**
     * Compress a plain text blob; '' passes through.
     *
     * @param string $value
     * @return string
     */
    public static function pack($value)
    {
        $value = (string) $value;
        return $value !== '' ? base64_encode(gzdeflate($value, 9)) : '';
    }

    /**
     * Decompress a plain text blob; empty passes through.
     *
     * @param string $value
     * @return string
     */
    public static function unpack($value)
    {
        return !empty($value) ? gzinflate(base64_decode($value)) : '';
    }

    /**
     * Compress a JSON blob; '{}' and '' pass through.
     *
     * @param string $value
     * @return string
     */
    public static function packJson($value)
    {
        $value = (string) $value;
        if ($value === '{}') {
            return '{}';
        }
        return $value !== '' ? base64_encode(gzdeflate($value, 9)) : '';
    }

    /**
     * Decompress a JSON blob; '{}' and empty pass through.
     *
     * @param string $value
     * @return string
     */
    public static function unpackJson($value)
    {
        if ($value === '{}') {
            return '{}';
        }
        return !empty($value) ? gzinflate(base64_decode($value)) : '';
    }

    /**
     * Compress an inline base64 screenshot; stored-file names and '' pass through.
     *
     * @param string $value
     * @return string
     */
    public static function packScreenshot($value)
    {
        $value = (string) $value;
        if ($value === '' || self::isStoredScreenshotFile($value)) {
            return $value;
        }
        return base64_encode(gzdeflate(base64_decode($value), 9));
    }

    /**
     * Decompress an inline base64 screenshot; stored-file names and empty pass through.
     *
     * @param string $value
     * @return string
     */
    public static function unpackScreenshot($value)
    {
        if (empty($value) || self::isStoredScreenshotFile($value)) {
            return $value;
        }
        return base64_encode(gzinflate(base64_decode($value)));
    }
}
