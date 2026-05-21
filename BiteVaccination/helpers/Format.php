<?php
/**
 * Reusable data formatting helpers (dates, text, currency, percentages).
 */
class Format {
    public static function date($value, $format = 'M d, Y') {
        if (empty($value)) {
            return '—';
        }
        $ts = is_numeric($value) ? (int) $value : strtotime($value);
        return $ts ? date($format, $ts) : '—';
    }

    public static function time($value, $format = 'g:i A') {
        if (empty($value)) {
            return '—';
        }
        $ts = strtotime($value);
        return $ts ? date($format, $ts) : '—';
    }

    public static function datetime($value) {
        return self::date($value, 'M d, Y') . ' ' . self::time($value);
    }

    public static function text($value, $length = 0) {
        $text = trim((string) ($value ?? ''));
        if ($length > 0 && strlen($text) > $length) {
            return substr($text, 0, $length) . '…';
        }
        return $text;
    }

    public static function title($value) {
        return ucwords(str_replace('_', ' ', self::text($value)));
    }

    public static function currency($amount, $symbol = '₱') {
        return $symbol . number_format((float) $amount, 2);
    }

    public static function percent($value, $decimals = 1) {
        return number_format((float) $value, $decimals) . '%';
    }

    public static function number($value) {
        return number_format((int) $value);
    }
}
