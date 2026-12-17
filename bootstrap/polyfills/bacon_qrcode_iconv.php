<?php

namespace BaconQrCode\Encoder;

if (! \function_exists('iconv') && ! \function_exists(__NAMESPACE__.'\\iconv')) {
    /**
     * Fallback encoding converter untuk BaconQrCode saat ekstensi ext-iconv tidak aktif di runtime PHP.
     *
     * Didefinisikan khusus dalam namespace BaconQrCode\Encoder agar pustaka lain (seperti DomPDF)
     * tetap akurat mendeteksi status ext-iconv global melalui function_exists('iconv').
     */
    function iconv(string $from_encoding, string $to_encoding, string $string): string|false
    {
        $cleanSource = trim($from_encoding);
        $cleanTarget = preg_replace('/\/\/(?:TRANSLIT|IGNORE)/i', '', trim($to_encoding)) ?? trim($to_encoding);

        $asciiCompatibleEncodings = [
            'ASCII',
            'CP1252',
            'ISO-8859-1',
            'ISO8859-1',
            'LATIN1',
            'US-ASCII',
            'UTF-8',
            'UTF8',
            'WINDOWS-1252',
        ];

        if (
            preg_match('/^[\x00-\x7F]*$/', $string) === 1
            && in_array(strtoupper($cleanSource), $asciiCompatibleEncodings, true)
            && in_array(strtoupper($cleanTarget), $asciiCompatibleEncodings, true)
        ) {
            return $string;
        }

        if (\function_exists('mb_convert_encoding')) {
            $aliases = [
                'ISO-8859-1' => 'ISO-8859-1',
                'SHIFT-JIS' => 'SJIS',
                'US-ASCII' => 'ASCII',
                'UTF-8' => 'UTF-8',
                'WINDOWS-1252' => 'Windows-1252',
            ];

            $mbSource = $aliases[strtoupper($cleanSource)] ?? $cleanSource;
            $mbTarget = $aliases[strtoupper($cleanTarget)] ?? $cleanTarget;

            try {
                $converted = @mb_convert_encoding($string, $mbTarget, $mbSource);

                if ($converted !== false) {
                    return $converted;
                }
            } catch (\ValueError) {
                return false;
            }
        }

        return false;
    }
}
