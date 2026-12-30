<?php
/**
 * Pure-PHP PDF 1.4 Reservation Invoice Generator (no external dependencies).
 *
 * Uses built-in Helvetica / Helvetica-Bold Type1 fonts and optionally embeds
 * the villa logo when it is a baseline RGB JPEG.
 */

class AvSimplePdfInvoice {
    private float $pageW = 595.28; // A4 width in pt
    private float $pageH = 841.89; // A4 height in pt
    private string $stream = '';
    private ?array $logoImage = null;

    public function __construct(?string $logoPath = null) {
        if ($logoPath && is_file($logoPath)) {
            $this->logoImage = $this->loadBaselineJpeg($logoPath);
        }
    }

    /**
     * Load a baseline RGB JPEG safe for PDF /DCTDecode embedding.
     *
     * @return array{data:string,w:int,h:int}|null
     */
    private function loadBaselineJpeg(string $path): ?array {
        $data = @file_get_contents($path);
        if ($data === false || strlen($data) < 20) {
            return null;
        }
        $info = @getimagesize($path);
        if (!$info || ($info['mime'] ?? '') !== 'image/jpeg') {
            return null;
        }
        $channels = (int)($info['channels'] ?? 3);
        $bits = (int)($info['bits'] ?? 8);
        if ($channels !== 3 || $bits !== 8) {
            return null;
        }
        // Reject progressive JPEGs (SOF2 = 0xFFC2) which some viewers mishandle
        $len = strlen($data);
        $pos = 2;
        $isBaseline = false;
        while ($pos < $len - 8) {
            if (ord($data[$pos]) !== 0xFF) {
                $pos++;
                continue;
            }
            $marker = ord($data[$pos + 1]);
            if ($marker === 0xC0) {
                $isBaseline = true;
                break;
            }
            if ($marker === 0xC2 || $marker === 0xC1 || $marker === 0xC3) {
                return null;
            }
            if ($marker === 0xDA || $marker === 0xD9) {
                break;
            }
            $segLen = (ord($data[$pos + 2]) << 8) + ord($data[$pos + 3]);
            if ($segLen < 2) {
                break;
            }
            $pos += 2 + $segLen;
        }
        if (!$isBaseline) {
            return null;
        }
        return [
            'data' => $data,
            'w'    => (int)$info[0],
            'h'    => (int)$info[1],
        ];
    }

    private function rgb(array $c): string {
        return sprintf('%.3f %.3f %.3f', $c[0] / 255, $c[1] / 255, $c[2] / 255);
    }

    private function pdfEscape(string $str): string {
        // Normalize common Unicode punctuation to clean WinAnsi/ASCII equivalents
        $str = str_replace(
            ["\r\n", "\r", '—', '–', '→', '•', '·', '‘', '’', '“', '”', ' '],
            [' ', ' ', '-', '-', '->', '-', '-', "'", "'", '"', '"', ' '],
            $str
        );
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $str);
            if ($converted !== false) {
                $str = $converted;
            }
        }
        // Strip remaining non-printable control chars
        $str = preg_replace('/[\x00-\x1F\x7F]/', ' ', $str) ?? $str;
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $str);
    }

    private function py(float $top): float {
        return $this->pageH - $top;
    }

    /**
     * Draw a filled (and optionally stroked) rectangle using top-down coordinates.
     */
    public function rect(float $x, float $top, float $w, float $h, ?array $fill = null, ?array $stroke = null, float $lineWidth = 0.6): void {
        $y = $this->pageH - $top - $h;
        $this->stream .= "q\n";
        if ($fill !== null) {
            $this->stream .= $this->rgb($fill) . " rg\n";
        }
        if ($stroke !== null) {
            $this->stream .= $this->rgb($stroke) . " RG\n" . sprintf("%.2f w\n", $lineWidth);
        }
        $op = ($fill !== null && $stroke !== null) ? 'B' : ($fill !== null ? 'f' : 'S');
        $this->stream .= sprintf("%.2f %.2f %.2f %.2f re %s\n", $x, $y, $w, $h, $op);
        $this->stream .= "Q\n";
    }

    public function line(float $x1, float $top1, float $x2, float $top2, array $color, float $width = 0.6): void {
        $this->stream .= sprintf(
            "q\n%s RG\n%.2f w\n%.2f %.2f m %.2f %.2f l S\nQ\n",
            $this->rgb($color),
            $width,
            $x1,
            $this->py($top1),
            $x2,
            $this->py($top2)
        );
    }

    /**
     * Approximate string width for Helvetica / Helvetica-Bold (pt).
     */
    public function textWidth(string $text, float $size, bool $bold = false): float {
        $narrow = 'iIljtf.,:;|!\'"()[] ';
        $wide   = 'mwMW@%';
        $units  = 0.0;
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];
            if (strpos($narrow, $ch) !== false) {
                $units += $bold ? 0.30 : 0.27;
            } elseif (strpos($wide, $ch) !== false) {
                $units += $bold ? 0.84 : 0.78;
            } elseif ($ch >= 'A' && $ch <= 'Z') {
                $units += $bold ? 0.70 : 0.66;
            } elseif ($ch >= '0' && $ch <= '9') {
                $units += $bold ? 0.57 : 0.55;
            } else {
                $units += $bold ? 0.56 : 0.51;
            }
        }
        return $units * $size;
    }

    public function text(float $x, float $top, string $str, float $size = 10, bool $bold = false, array $color = [14, 36, 51], string $align = 'left'): void {
        $clean = str_replace(["\r\n", "\r", "\n"], ' ', $str);
        if ($align === 'right') {
            $x -= $this->textWidth($clean, $size, $bold);
        } elseif ($align === 'center') {
            $x -= $this->textWidth($clean, $size, $bold) / 2;
        }
        $font = $bold ? 'F2' : 'F1';
        $this->stream .= sprintf(
            "q\n%s rg\nBT /%s %.2f Tf %.2f %.2f Td (%s) Tj ET\nQ\n",
            $this->rgb($color),
            $font,
            $size,
            $x,
            $this->py($top),
            $this->pdfEscape($clean)
        );
    }

    /**
     * Wrap text to a maximum width in points.
     *
     * @return array<int,string>
     */
    public function wrapText(string $text, float $maxWidth, float $size, bool $bold = false, int $maxLines = 0): array {
        $paragraphs = preg_split('/\r\n|\r|\n/', trim($text)) ?: [''];
        $lines = [];
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if ($para === '') {
                continue;
            }
            $words = preg_split('/\s+/', $para) ?: [];
            $current = '';
            foreach ($words as $word) {
                $trial = $current === '' ? $word : $current . ' ' . $word;
                if ($this->textWidth($trial, $size, $bold) <= $maxWidth) {
                    $current = $trial;
                } else {
                    if ($current !== '') {
                        $lines[] = $current;
                    }
                    $current = $word;
                }
            }
            if ($current !== '') {
                $lines[] = $current;
            }
        }
        if (empty($lines)) {
            return [''];
        }
        if ($maxLines > 0 && count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
            $last = $lines[$maxLines - 1];
            $lines[$maxLines - 1] = rtrim(substr($last, 0, max(0, strlen($last) - 3))) . '...';
        }
        return $lines;
    }

    public function drawLogo(float $x, float $top, float $size): bool {
        if ($this->logoImage === null) {
            return false;
        }
        $w = $this->logoImage['w'];
        $h = $this->logoImage['h'];
        if ($w <= 0 || $h <= 0) {
            return false;
        }
        $ratio = min($size / $w, $size / $h);
        $drawW = $w * $ratio;
        $drawH = $h * $ratio;
        $dx = $x + ($size - $drawW) / 2;
        $dy = $this->pageH - $top - $drawH - ($size - $drawH) / 2;
        $this->stream .= sprintf("q\n%.2f 0 0 %.2f %.2f %.2f cm\n/Im1 Do\nQ\n", $drawW, $drawH, $dx, $dy);
        return true;
    }

    public function hasLogo(): bool {
        return $this->logoImage !== null;
    }

    public function output(): string {
        $objects = [];
        // 1: Catalog, 2: Pages, 3: Page, 4: F1 Helvetica, 5: F2 Helvetica-Bold, 6: Content, [7: Image XObject]
        $xObjRef = $this->logoImage !== null ? '/XObject << /Im1 7 0 R >>' : '';
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[3] = sprintf(
            "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> %s >> /Contents 6 0 R >>",
            $this->pageW,
            $this->pageH,
            $xObjRef
        );
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[5] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";
        $objects[6] = "<< /Length " . strlen($this->stream) . " >>\nstream\n" . $this->stream . "\nendstream";

        if ($this->logoImage !== null) {
            $imgData = $this->logoImage['data'];
            $objects[7] = sprintf(
                "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n",
                $this->logoImage['w'],
                $this->logoImage['h'],
                strlen($imgData)
            ) . $imgData . "\nendstream";
        }

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];
        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= $num . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 " . $count . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . $count . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefPos . "\n%%EOF";

        return $pdf;
    }
}

/**
 * Build a complete PDF invoice binary for an Affinity Villa reservation.
 *
 * @param array<string,mixed> $invoice
 * @param array<string,mixed> $booking
 * @param array<int,array<string,mixed>> $bankAccounts
 */
function generateInvoicePdf(array $invoice, array $booking, array $bankAccounts): string {
    $navy      = [11, 34, 57];
    $navyLight = [17, 54, 76];
    $green     = [53, 155, 36];
    $greenDark = [35, 114, 23];
    $greenBg   = [230, 246, 236];
    $mintBg    = [242, 247, 244];
    $border    = [215, 231, 220];
    $amberBg   = [255, 251, 235];
    $amberBdr  = [217, 119, 6];
    $amberText = [146, 64, 14];
    $textDark  = [14, 36, 51];
    $textBody  = [75, 94, 108];
    $textMuted = [120, 138, 150];
    $white     = [255, 255, 255];

    $logoPath = dirname(__DIR__) . '/assets/images/logo.jpg';
    $pdf = new AvSimplePdfInvoice($logoPath);

    $marginL = 40.0;
    $pageW   = 595.28;
    $contentW = $pageW - ($marginL * 2); // 515.28
    $rightX  = $pageW - $marginL;

    // Extract invoice & booking fields safely
    $invNo      = (string)($invoice['invoice_number'] ?? 'INV-0001');
    $issueDate  = !empty($invoice['created_at']) ? date('Y-m-d', strtotime((string)$invoice['created_at'])) : date('Y-m-d');
    $bookingRef = (string)($booking['booking_ref'] ?? '');
    $villaName  = (string)($booking['villa_name'] ?? 'Affinity Villa Dikoya');
    $checkIn    = (string)($booking['check_in'] ?? '');
    $checkOut   = (string)($booking['check_out'] ?? '');
    $nights     = max(1, (int)($booking['total_nights'] ?? 1));

    $guestName    = trim((string)($invoice['guest_name'] ?? 'Guest')) ?: 'Guest';
    $guestEmail   = trim((string)($invoice['guest_email'] ?? '')) ?: '-';
    $guestContact = trim((string)($invoice['guest_contact'] ?? '')) ?: '-';
    $guestIdNo    = trim((string)($invoice['guest_identity_no'] ?? '')) ?: '-';
    $adults       = max(0, (int)($invoice['adults'] ?? 1));
    $kids         = max(0, (int)($invoice['kids'] ?? 0));
    $totalPax     = $adults + $kids;

    $totalAmount   = (float)($invoice['total_amount'] ?? ($booking['total_price'] ?? 0));
    $advanceAmount = (float)($invoice['advance_amount'] ?? 0);
    $balanceAmount = (float)($invoice['balance_amount'] ?? max(0, $totalAmount - $advanceAmount));
    $dueHours      = max(1, (int)($invoice['payment_due_hours'] ?? 24));
    $nightlyRate   = $nights > 0 ? ($totalAmount / $nights) : $totalAmount;
    $notes         = trim((string)($invoice['notes'] ?? ''));

    // 1. Header Banner
    $pdf->rect(0, 0, $pageW, 102, $navy);
    $pdf->rect(0, 102, $pageW, 4, $green);

    $brandTextX = $marginL;
    if ($pdf->hasLogo()) {
        $pdf->rect($marginL, 21, 60, 60, $white);
        $pdf->drawLogo($marginL + 3, 24, 54);
        $brandTextX = $marginL + 72;
    }

    $pdf->text($brandTextX, 41, 'AFFINITY VILLA DIKOYA', 17, true, $white);
    $pdf->text($brandTextX, 57, 'Mandakini Lands, 53, Ottery Road, Dickoya, Hatton', 8.5, false, [215, 228, 236]);
    $pdf->text($brandTextX, 70, 'Phone / WhatsApp: +94 77 755 4542', 8.5, false, [215, 228, 236]);
    $pdf->text($brandTextX, 82, 'Email: info@affinityvilla.com', 8.5, false, [215, 228, 236]);

    $pdf->text($rightX, 39, 'RESERVATION INVOICE', 15, true, [140, 230, 124], 'right');
    $pdf->text($rightX, 57, 'Invoice No: ' . $invNo, 9, true, $white, 'right');
    $pdf->text($rightX, 70, 'Booking Ref: ' . $bookingRef, 9, false, [215, 228, 236], 'right');
    $pdf->text($rightX, 82, 'Issued Date: ' . $issueDate, 9, false, [215, 228, 236], 'right');

    // 2. Payment Due Ribbon
    $y = 118;
    $pdf->rect($marginL, $y, $contentW, 26, $amberBg, $amberBdr, 0.9);
    $pdf->text(
        $marginL + ($contentW / 2),
        $y + 16.5,
        'ADVANCE PAYMENT DUE WITHIN ' . $dueHours . ' HOURS  |  BANK TRANSFER ONLY  |  BALANCE ON ARRIVAL',
        8.4,
        true,
        $amberText,
        'center'
    );

    // 3. Two-column Guest & Reservation Details Boxes
    $y = 156;
    $colGap = 14.0;
    $colW = ($contentW - $colGap) / 2;
    $boxH = 120.0;

    // Guest Information Box
    $pdf->rect($marginL, $y, $colW, $boxH, $mintBg, $border, 0.8);
    $pdf->rect($marginL, $y, $colW, 24, $navyLight);
    $pdf->text($marginL + 12, $y + 15.5, 'GUEST INFORMATION', 8.5, true, $white);

    $gRows = [
        ['Guest Name', $guestName],
        ['Contact No', $guestContact],
        ['Identity No', $guestIdNo],
        ['Email', $guestEmail],
    ];
    $gy = $y + 40;
    foreach ($gRows as $row) {
        $pdf->text($marginL + 12, $gy, $row[0], 8.2, false, $textMuted);
        $valLines = $pdf->wrapText($row[1], $colW - 86, 8.8, true, 1);
        $pdf->text($marginL + 74, $gy, $valLines[0], 8.8, true, $textDark);
        $gy += 20;
    }

    // Reservation Details Box
    $rx = $marginL + $colW + $colGap;
    $pdf->rect($rx, $y, $colW, $boxH, $mintBg, $border, 0.8);
    $pdf->rect($rx, $y, $colW, 24, $navyLight);
    $pdf->text($rx + 12, $y + 15.5, 'RESERVATION DETAILS', 8.5, true, $white);

    $paxStr = $adults . ' Adult' . ($adults === 1 ? '' : 's') . ', ' . $kids . ' Kid' . ($kids === 1 ? '' : 's') . ' (Total: ' . $totalPax . ')';
    $rRows = [
        ['Check-in Date', $checkIn . '  (13:00 - 22:00)'],
        ['Check-out Date', $checkOut . '  (07:00 - 11:00)'],
        ['No. of Nights', $nights . ' Night' . ($nights === 1 ? '' : 's')],
        ['No. of Pax', $paxStr],
    ];
    $ry = $y + 40;
    foreach ($rRows as $row) {
        $pdf->text($rx + 12, $ry, $row[0], 8.2, false, $textMuted);
        $pdf->text($rx + 84, $ry, $row[1], 8.8, true, $textDark);
        $ry += 20;
    }

    // 4. Billing Breakdown Table
    $y = $y + $boxH + 18;
    $pdf->text($marginL, $y, 'BILLING SUMMARY', 9.5, true, $navy);
    $y += 8;

    // Table Header
    $pdf->rect($marginL, $y, $contentW, 26, $navy);
    $pdf->text($marginL + 12, $y + 16.5, 'DESCRIPTION', 8.2, true, $white);
    $pdf->text($marginL + 318, $y + 16.5, 'NIGHTS', 8.2, true, $white, 'center');
    $pdf->text($marginL + 408, $y + 16.5, 'RATE (LKR)', 8.2, true, $white, 'right');
    $pdf->text($rightX - 12, $y + 16.5, 'AMOUNT (LKR)', 8.2, true, $white, 'right');
    $y += 26;

    // Table Row: Accommodation
    $pdf->rect($marginL, $y, $contentW, 44, $white, $border, 0.7);
    $pdf->text($marginL + 12, $y + 18, $villaName . ' - Exclusive Full Villa Stay', 9.5, true, $textDark);
    $pdf->text($marginL + 12, $y + 32, 'Ref: ' . $bookingRef . '  |  ' . $checkIn . ' to ' . $checkOut, 7.8, false, $textMuted);
    $pdf->text($marginL + 318, $y + 24, (string)$nights, 9.2, true, $textDark, 'center');
    $pdf->text($marginL + 408, $y + 24, number_format($nightlyRate, 2), 9.2, false, $textBody, 'right');
    $pdf->text($rightX - 12, $y + 24, number_format($totalAmount, 2), 9.5, true, $textDark, 'right');
    $y += 44;

    // Totals block
    $totalsW = 290.0;
    $totalsX = $rightX - $totalsW;

    // Total Row
    $pdf->rect($totalsX, $y, $totalsW, 28, $mintBg, $border, 0.7);
    $pdf->text($totalsX + 12, $y + 18, 'TOTAL RESERVATION AMOUNT', 8.8, true, $navy);
    $pdf->text($rightX - 12, $y + 18, 'LKR ' . number_format($totalAmount, 2), 9.8, true, $navy, 'right');
    $y += 28;

    // Advance Row
    $pdf->rect($totalsX, $y, $totalsW, 30, $greenBg, $green, 0.9);
    $pdf->text($totalsX + 12, $y + 19, 'ADVANCE PAYMENT DUE (' . $dueHours . ' HRS)', 8.8, true, $greenDark);
    $pdf->text($rightX - 12, $y + 19, 'LKR ' . number_format($advanceAmount, 2), 10.5, true, $greenDark, 'right');
    $y += 30;

    // Balance Row
    $pdf->rect($totalsX, $y, $totalsW, 28, $navy);
    $pdf->text($totalsX + 12, $y + 18, 'BALANCE PAYABLE ON ARRIVAL', 8.8, true, $white);
    $pdf->text($rightX - 12, $y + 18, 'LKR ' . number_format($balanceAmount, 2), 9.8, true, $white, 'right');
    $y += 38;

    // 5. Payment Policy Notice Box
    $policyText = 'Please note that bookings are confirmed via BANK TRANSFER ONLY. The advance payment of LKR '
        . number_format($advanceAmount, 2) . ' must be paid within ' . $dueHours
        . ' hours of booking to hold your reservation. The remaining balance of LKR '
        . number_format($balanceAmount, 2) . ' is payable on arrival at Affinity Villa Dikoya. '
        . 'Please include your Booking Reference (' . $bookingRef . ') as the transfer reference and send the payment slip via WhatsApp (+94 77 755 4542) or reply to the invoice email.';
    $policyLines = $pdf->wrapText($policyText, $contentW - 28, 8.2, false, 5);
    $policyBoxH = 24 + (count($policyLines) * 11.5) + 7;

    $pdf->rect($marginL, $y, $contentW, $policyBoxH, $amberBg, $amberBdr, 0.9);
    $pdf->rect($marginL, $y, 4, $policyBoxH, $amberBdr);
    $pdf->text($marginL + 14, $y + 15, 'PAYMENT TERMS & IMPORTANT NOTICE', 8.5, true, $amberText);
    $py = $y + 28;
    foreach ($policyLines as $pLine) {
        $pdf->text($marginL + 14, $py, $pLine, 8.2, false, $textDark);
        $py += 11.5;
    }
    $y += $policyBoxH + 14;

    // 6. Bank Account Details Box
    $bankHeaderH = 22.0;
    if (!empty($bankAccounts)) {
        $displayAccounts = array_slice($bankAccounts, 0, 4);
        $accCols = count($displayAccounts) >= 2 ? 2 : 1;
        $accRowsCount = (int)ceil(count($displayAccounts) / $accCols);
        $cardH = 58.0;
        $cardGap = 8.0;
        $bankBoxH = $bankHeaderH + 10 + ($accRowsCount * $cardH) + (($accRowsCount - 1) * $cardGap) + 8;

        $pdf->rect($marginL, $y, $contentW, $bankBoxH, $mintBg, $border, 0.8);
        $pdf->rect($marginL, $y, $contentW, $bankHeaderH, $navy);
        $pdf->text($marginL + 12, $y + 15.5, 'BANK ACCOUNT DETAILS (BANK TRANSFER ONLY)', 8.4, true, $white);
        $pdf->text($rightX - 12, $y + 15.5, 'Ref: ' . $bookingRef, 8.2, true, [140, 230, 124], 'right');

        $innerW = $contentW - 24;
        $cardW = $accCols === 2 ? (($innerW - $cardGap) / 2) : $innerW;
        foreach ($displayAccounts as $idx => $acct) {
            $col = $idx % $accCols;
            $row = (int)floor($idx / $accCols);
            $cx = $marginL + 12 + ($col * ($cardW + $cardGap));
            $cy = $y + $bankHeaderH + 10 + ($row * ($cardH + $cardGap));

            $pdf->rect($cx, $cy, $cardW, $cardH, $white, $border, 0.7);
            $bName = trim((string)($acct['bank_name'] ?? 'Bank'));
            $branch = trim((string)($acct['branch'] ?? ''));
            $aName = trim((string)($acct['account_name'] ?? '-'));
            $aNum  = trim((string)($acct['account_number'] ?? '-'));
            $swift = trim((string)($acct['swift_code'] ?? ''));

            $title = $bName . ($branch !== '' ? ' - ' . $branch : '');
            $titleLines = $pdf->wrapText($title, $cardW - 16, 8.8, true, 1);
            $pdf->text($cx + 10, $cy + 15, $titleLines[0], 8.8, true, $navy);
            $pdf->text($cx + 10, $cy + 29, 'Account Name: ' . $aName, 8.1, false, $textBody);
            $pdf->text($cx + 10, $cy + 42, 'Account No: ' . $aNum, 8.8, true, $textDark);
            if ($swift !== '') {
                $pdf->text($cx + 10, $cy + 54, 'SWIFT / Code: ' . $swift, 7.8, false, $textMuted);
            }
        }
        $y += $bankBoxH + 14;
    } else {
        $bankBoxH = 54.0;
        $pdf->rect($marginL, $y, $contentW, $bankBoxH, $mintBg, $border, 0.8);
        $pdf->rect($marginL, $y, $contentW, $bankHeaderH, $navy);
        $pdf->text($marginL + 12, $y + 15.5, 'BANK ACCOUNT DETAILS (BANK TRANSFER ONLY)', 8.4, true, $white);
        $pdf->text($marginL + 12, $y + 41, 'Please contact +94 77 755 4542 or reply to this email for bank transfer account details.', 8.5, false, $textBody);
        $y += $bankBoxH + 14;
    }

    // 7. Special Requests / Notes (if space remains above footer)
    if ($notes !== '' && $y < 740) {
        $maxLines = (int)max(1, min(4, floor((758 - $y) / 11)));
        $noteLines = $pdf->wrapText($notes, $contentW - 24, 8.1, false, $maxLines);
        $noteH = 20 + (count($noteLines) * 11) + 6;
        $pdf->rect($marginL, $y, $contentW, $noteH, $white, $border, 0.7);
        $pdf->text($marginL + 12, $y + 13, 'SPECIAL REQUESTS / NOTES', 7.9, true, $greenDark);
        $ny = $y + 25;
        foreach ($noteLines as $nLine) {
            $pdf->text($marginL + 12, $ny, $nLine, 8.1, false, $textBody);
            $ny += 11;
        }
    }

    // 8. Footer
    $pdf->line($marginL, 788, $rightX, 788, $border, 0.8);
    $pdf->text($pageW / 2, 804, 'Thank you for choosing Affinity Villa Dikoya! We look forward to hosting you.', 8.8, true, $navy, 'center');
    $pdf->text($pageW / 2, 818, 'Mandakini Lands, 53, Ottery Road, Dickoya, Hatton, Sri Lanka  |  +94 77 755 4542  |  info@affinityvilla.com', 7.8, false, $textMuted, 'center');

    return $pdf->output();
}
