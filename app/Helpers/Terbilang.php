<?php

namespace App\Helpers;

class Terbilang
{
    /**
     * Konversi angka ke terbilang Bahasa Indonesia.
     * Contoh: 45000000 -> "Empat Puluh Lima Juta"
     */
    public static function make($number): string
    {
        $number = (float) $number;
        if ($number == 0) return 'Nol';

        $negative = $number < 0;
        $number   = abs($number);

        // Pisah ribuan/desimal
        $intPart = (int) floor($number);
        $result  = trim(self::convert($intPart));

        // Bersihkan double space yang muncul saat sub-angka = 0
        $result = preg_replace('/\s+/', ' ', $result);

        return ($negative ? 'Minus ' : '') . ucwords($result);
    }

    /**
     * Buat string terbilang lengkap dengan kata "Rupiah" di akhir.
     */
    public static function rupiah($number): string
    {
        return self::make($number) . ' Rupiah';
    }

    private static function convert(int $n): string
    {
        $satuan = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas',
        ];

        if ($n < 12) {
            return ' ' . $satuan[$n];
        } elseif ($n < 20) {
            return self::convert($n - 10) . ' belas';
        } elseif ($n < 100) {
            return self::convert(intdiv($n, 10)) . ' puluh' . self::convert($n % 10);
        } elseif ($n < 200) {
            return ' seratus' . self::convert($n - 100);
        } elseif ($n < 1000) {
            return self::convert(intdiv($n, 100)) . ' ratus' . self::convert($n % 100);
        } elseif ($n < 2000) {
            return ' seribu' . self::convert($n - 1000);
        } elseif ($n < 1_000_000) {
            return self::convert(intdiv($n, 1000)) . ' ribu' . self::convert($n % 1000);
        } elseif ($n < 1_000_000_000) {
            return self::convert(intdiv($n, 1_000_000)) . ' juta' . self::convert($n % 1_000_000);
        } elseif ($n < 1_000_000_000_000) {
            return self::convert(intdiv($n, 1_000_000_000)) . ' miliar' . self::convert($n % 1_000_000_000);
        } else {
            return self::convert(intdiv($n, 1_000_000_000_000)) . ' triliun' . self::convert($n % 1_000_000_000_000);
        }
    }
}
