<?php

namespace App\Support;

/**
 * Menghasilkan berkas PDF sederhana yang valid untuk data contoh (seed).
 */
class SamplePdf
{
    public static function write(string $path, string $title, string $documentNumber, int $year): string
    {
        $title = self::escape(self::ascii($title));
        $number = self::escape(self::ascii($documentNumber));
        $year = (string) $year;

        $stream = "BT\n/F1 18 Tf\n50 760 Td\n({$title}) Tj\n/F1 12 Tf\n0 -30 Td\n(Nomor Dokumen: {$number}) Tj\n0 -24 Td\n(Tahun: {$year}) Tj\n0 -24 Td\n(Dokumen contoh Portal Penjaminan Mutu Perguruan Tinggi.) Tj\nET";

        $objects = [
            '1 0 obj'."\n".'<< /Type /Catalog /Pages 2 0 R >>'."\n".'endobj',
            '2 0 obj'."\n".'<< /Type /Pages /Kids [3 0 R] /Count 1 >>'."\n".'endobj',
            '3 0 obj'."\n".'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>'."\n".'endobj',
            '4 0 obj'."\n".'<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'."\n".'endobj',
            '5 0 obj'."\n".'<< /Length '.strlen($stream).' >>'."\n".'stream'."\n".$stream."\n".'endstream'."\n".'endobj',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object."\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref'."\n".'0 '.count($offsets)."\n".'0000000000 65535 f '."\n";

        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf('%010d 00000 n '."\n", $offset);
        }

        $pdf .= 'trailer'."\n".'<< /Size '.count($offsets).' /Root 1 0 R >>'."\n";
        $pdf .= 'startxref'."\n".$xref."\n".'%%EOF'."\n";

        file_put_contents($path, $pdf);

        return $path;
    }

    private static function ascii(string $text): string
    {
        return preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? 'Dokumen Mutu';
    }

    private static function escape(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
