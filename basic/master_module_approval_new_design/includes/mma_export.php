<?php
/**
 * Pure Core PHP Export Helpers (Zero External Libraries)
 * 1. Excel-compatible UTF-8 CSV download (with BOM & formula-injection safety)
 * 2. Native PDF 1.4 binary generator with clean tables, headers, footers & pagination
 */

if (defined('MMA_EXPORT_LOADED')) {
    return;
}
define('MMA_EXPORT_LOADED', true);

require_once __DIR__ . '/mma_common.php';

/**
 * Stream a clean UTF-8 CSV file that opens cleanly in Microsoft Excel.
 */
function mma_output_excel_csv($filename, $headers, $rows, $metaLines = array())
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    $safeFile = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename);
    if (strtolower(substr($safeFile, -4)) !== '.csv') {
        $safeFile .= '.csv';
    }

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $safeFile . '"');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('X-Content-Type-Options: nosniff');

    $out = fopen('php://output', 'w');
    if ($out === false) {
        http_response_code(500);
        exit('Unable to generate export file.');
    }

    // UTF-8 BOM for proper Excel rendering
    fwrite($out, "\xEF\xBB\xBF");

    foreach ($metaLines as $line) {
        fputcsv($out, array(mma_csv_safe($line)));
    }
    if (!empty($metaLines)) {
        fputcsv($out, array());
    }

    $safeHeaders = array();
    foreach ($headers as $h) {
        $safeHeaders[] = mma_csv_safe($h);
    }
    fputcsv($out, $safeHeaders);

    foreach ($rows as $row) {
        $safeRow = array();
        foreach ($row as $cell) {
            $safeRow[] = mma_csv_safe($cell);
        }
        fputcsv($out, $safeRow);
    }

    fclose($out);
    exit();
}

/**
 * Lightweight Pure-PHP PDF 1.4 Generator (Type1 Helvetica / Helvetica-Bold).
 * Supports A4 / A3 Portrait or Landscape, multi-page tables, text wrapping,
 * repeated table headers, alternating row shading, and Page X of Y footer.
 */
class MmaSimplePdf
{
    private $pageW;
    private $pageH;
    private $marginL = 28;
    private $marginR = 28;
    private $marginT = 36;
    private $marginB = 34;
    private $pages = array();
    private $current = -1;
    private $y = 0;
    private $title = '';
    private $subtitle = '';

    public function __construct($size = 'A4', $orientation = 'L')
    {
        $sizes = array(
            'A4' => array(595.28, 841.89),
            'A3' => array(841.89, 1190.55),
        );
        $s = isset($sizes[strtoupper($size)]) ? $sizes[strtoupper($size)] : $sizes['A4'];
        if (strtoupper($orientation) === 'L') {
            $this->pageW = $s[1];
            $this->pageH = $s[0];
        } else {
            $this->pageW = $s[0];
            $this->pageH = $s[1];
        }
    }

    public function setTitle($title, $subtitle = '')
    {
        $this->title = $this->cleanText($title);
        $this->subtitle = $this->cleanText($subtitle);
    }

    public function getUsableWidth()
    {
        return $this->pageW - $this->marginL - $this->marginR;
    }

    public function addPage()
    {
        $this->pages[] = '';
        $this->current = count($this->pages) - 1;
        $this->y = $this->pageH - $this->marginT;
        $this->drawHeader();
    }

    private function drawHeader()
    {
        $uw = $this->getUsableWidth();
        // Top accent bar
        $this->setFillRgb(0.11, 0.36, 0.56);
        $this->rect($this->marginL, $this->pageH - 22, $uw, 6, 'F');

        // Title
        $this->setFillRgb(0.08, 0.22, 0.36);
        $this->text($this->marginL, $this->y, $this->title, 13, true);
        $this->y -= 15;

        // Subtitle / meta line
        if ($this->subtitle !== '') {
            $this->setFillRgb(0.35, 0.40, 0.45);
            $this->text($this->marginL, $this->y, $this->subtitle, 8.5, false);
            $this->y -= 12;
        }

        // Divider rule
        $this->setStrokeRgb(0.75, 0.80, 0.85);
        $this->line($this->marginL, $this->y + 3, $this->pageW - $this->marginR, $this->y + 3, 0.7);
        $this->y -= 8;
    }

    public function addSectionHeading($heading)
    {
        if ($this->current < 0 || $this->y < $this->marginB + 36) {
            $this->addPage();
        }
        $uw = $this->getUsableWidth();
        $this->setFillRgb(0.91, 0.95, 0.98);
        $this->rect($this->marginL, $this->y - 14, $uw, 18, 'F');
        $this->setFillRgb(0.11, 0.36, 0.56);
        $this->text($this->marginL + 6, $this->y - 9, $this->cleanText($heading), 9.5, true);
        $this->y -= 20;
    }

    public function addKeyValueGrid($pairs, $cols = 2)
    {
        if (empty($pairs)) {
            return;
        }
        if ($this->current < 0) {
            $this->addPage();
        }
        $cols = max(1, (int)$cols);
        $colW = $this->getUsableWidth() / $cols;
        $rows = array_chunk($pairs, $cols);
        $fontSize = 8;
        $lineH = 10.5;

        foreach ($rows as $rowPairs) {
            $maxLines = 1;
            $wrappedCells = array();
            foreach ($rowPairs as $pair) {
                $lbl = $this->cleanText($pair[0]);
                $val = $this->cleanText($pair[1]);
                $lines = $this->wrapText($val, $colW - 16, $fontSize);
                if (count($lines) + 1 > $maxLines) {
                    $maxLines = count($lines) + 1;
                }
                $wrappedCells[] = array($lbl, $lines);
            }
            $rowH = max(24, $maxLines * $lineH + 8);
            if ($this->y - $rowH < $this->marginB) {
                $this->addPage();
            }
            $x = $this->marginL;
            foreach ($wrappedCells as $cell) {
                $this->setStrokeRgb(0.84, 0.87, 0.90);
                $this->rect($x, $this->y - $rowH, $colW, $rowH, 'S');
                $this->setFillRgb(0.35, 0.40, 0.46);
                $this->text($x + 6, $this->y - 11, $cell[0], 7, true);
                $this->setFillRgb(0.10, 0.14, 0.18);
                $ty = $this->y - 21;
                foreach ($cell[1] as $line) {
                    $this->text($x + 6, $ty, $line, $fontSize, false);
                    $ty -= $lineH;
                }
                $x += $colW;
            }
            $this->y -= $rowH;
        }
        $this->y -= 8;
    }

    public function addTable($headers, $rows, $colWeights = array(), $fontSize = 7.5)
    {
        if ($this->current < 0) {
            $this->addPage();
        }
        $colCount = count($headers);
        if ($colCount === 0) {
            return;
        }

        $uw = $this->getUsableWidth();
        if (count($colWeights) !== $colCount) {
            $colWidths = array_fill(0, $colCount, $uw / $colCount);
        } else {
            $sum = array_sum($colWeights);
            $sum = $sum > 0 ? $sum : 1;
            $colWidths = array();
            foreach ($colWeights as $w) {
                $colWidths[] = ($w / $sum) * $uw;
            }
        }

        $padX = 4;
        $lineH = $fontSize + 2.6;

        $drawTableHeader = function () use ($headers, $colWidths, $fontSize, $padX, $lineH) {
            $wrapped = array();
            $maxLines = 1;
            for ($c = 0; $c < count($headers); $c++) {
                $lines = $this->wrapText($this->cleanText($headers[$c]), $colWidths[$c] - ($padX * 2), $fontSize, true);
                $wrapped[] = $lines;
                if (count($lines) > $maxLines) {
                    $maxLines = count($lines);
                }
            }
            $h = max(18, $maxLines * $lineH + 7);
            $x = $this->marginL;
            $this->setFillRgb(0.11, 0.36, 0.56);
            $this->rect($x, $this->y - $h, $this->getUsableWidth(), $h, 'F');
            $this->setStrokeRgb(0.09, 0.29, 0.46);
            for ($c = 0; $c < count($headers); $c++) {
                $this->rect($x, $this->y - $h, $colWidths[$c], $h, 'S');
                $this->setFillRgb(1, 1, 1);
                $ty = $this->y - $fontSize - 3.5;
                foreach ($wrapped[$c] as $line) {
                    $this->text($x + $padX, $ty, $line, $fontSize, true);
                    $ty -= $lineH;
                }
                $x += $colWidths[$c];
            }
            $this->y -= $h;
        };

        if ($this->y - 26 < $this->marginB) {
            $this->addPage();
        }
        $drawTableHeader();

        if (empty($rows)) {
            $h = 22;
            $this->setStrokeRgb(0.80, 0.84, 0.88);
            $this->rect($this->marginL, $this->y - $h, $uw, $h, 'S');
            $this->setFillRgb(0.68, 0.14, 0.14);
            $this->text($this->marginL + 10, $this->y - 14, 'No records found matching the applied filters.', $fontSize + 0.5, true);
            $this->y -= $h;
            return;
        }

        foreach ($rows as $rIdx => $row) {
            $wrapped = array();
            $maxLines = 1;
            for ($c = 0; $c < $colCount; $c++) {
                $cellText = isset($row[$c]) ? $this->cleanText($row[$c]) : '';
                $lines = $this->wrapText($cellText, $colWidths[$c] - ($padX * 2), $fontSize, false);
                $wrapped[] = $lines;
                if (count($lines) > $maxLines) {
                    $maxLines = count($lines);
                }
            }
            $h = max(16, $maxLines * $lineH + 6);

            if ($this->y - $h < $this->marginB) {
                $this->addPage();
                $drawTableHeader();
            }

            $x = $this->marginL;
            if ($rIdx % 2 === 1) {
                $this->setFillRgb(0.96, 0.97, 0.99);
                $this->rect($x, $this->y - $h, $uw, $h, 'F');
            }
            $this->setStrokeRgb(0.83, 0.86, 0.90);
            for ($c = 0; $c < $colCount; $c++) {
                $this->rect($x, $this->y - $h, $colWidths[$c], $h, 'S');
                $this->setFillRgb(0.12, 0.16, 0.22);
                $ty = $this->y - $fontSize - 3;
                foreach ($wrapped[$c] as $line) {
                    $this->text($x + $padX, $ty, $line, $fontSize, false);
                    $ty -= $lineH;
                }
                $x += $colWidths[$c];
            }
            $this->y -= $h;
        }
    }

    private function cleanText($text)
    {
        $str = str_replace(array("\r\n", "\r"), "\n", (string)($text ?? ''));
        $str = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $str);
        // Transliterate UTF-8 to Latin-1 for standard Helvetica Type1 font
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $str);
            if ($converted !== false) {
                $str = $converted;
            }
        }
        return trim($str);
    }

    private function escapePdf($str)
    {
        return str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $str);
    }

    private function estimateCharWidth($fontSize, $bold = false)
    {
        return $fontSize * ($bold ? 0.56 : 0.52);
    }

    private function wrapText($text, $maxWidth, $fontSize, $bold = false)
    {
        if ($text === '') {
            return array('');
        }
        $avgW = max(1, $this->estimateCharWidth($fontSize, $bold));
        $maxChars = max(4, (int)floor($maxWidth / $avgW));
        $paragraphs = explode("\n", $text);
        $result = array();
        foreach ($paragraphs as $para) {
            $para = trim($para);
            if ($para === '') {
                $result[] = '';
                continue;
            }
            $wrapped = wordwrap($para, $maxChars, "\n", true);
            foreach (explode("\n", $wrapped) as $line) {
                $result[] = $line;
            }
        }
        return !empty($result) ? $result : array('');
    }

    private function append($cmd)
    {
        $this->pages[$this->current] .= $cmd . "\n";
    }

    private function setFillRgb($r, $g, $b)
    {
        $this->append(sprintf('%.3f %.3f %.3f rg', $r, $g, $b));
    }

    private function setStrokeRgb($r, $g, $b)
    {
        $this->append(sprintf('%.3f %.3f %.3f RG', $r, $g, $b));
    }

    private function rect($x, $y, $w, $h, $style = 'S')
    {
        $this->append(sprintf('0.5 w %.2f %.2f %.2f %.2f re %s', $x, $y, $w, $h, $style));
    }

    private function line($x1, $y1, $x2, $y2, $width = 0.5)
    {
        $this->append(sprintf('%.2f w %.2f %.2f m %.2f %.2f l S', $width, $x1, $y1, $x2, $y2));
    }

    private function text($x, $y, $str, $size = 9, $bold = false)
    {
        $font = $bold ? '/F2' : '/F1';
        $this->append(sprintf('BT %s %.2f Tf 1 0 0 1 %.2f %.2f Tm (%s) Tj ET', $font, $size, $x, $y, $this->escapePdf($str)));
    }

    public function output($filename, $disposition = 'D')
    {
        if (empty($this->pages)) {
            $this->addPage();
        }

        $totalPages = count($this->pages);
        $genText = 'Suryam Group ERP  |  Generated: ' . date('d-m-Y h:i A');
        for ($i = 0; $i < $totalPages; $i++) {
            $this->current = $i;
            $this->setStrokeRgb(0.80, 0.84, 0.88);
            $this->line($this->marginL, $this->marginB - 8, $this->pageW - $this->marginR, $this->marginB - 8, 0.6);
            $this->setFillRgb(0.42, 0.46, 0.52);
            $this->text($this->marginL, $this->marginB - 19, $this->cleanText($genText), 7.5, false);
            $pageLabel = 'Page ' . ($i + 1) . ' of ' . $totalPages;
            $this->text($this->pageW - $this->marginR - (strlen($pageLabel) * 4.1), $this->marginB - 19, $pageLabel, 7.5, true);
        }

        // Assemble PDF objects
        $objects = array();
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $kids = array();
        $nextId = 5;
        foreach ($this->pages as $stream) {
            $contentId = $nextId++;
            $pageId = $nextId++;
            $len = strlen($stream);
            $objects[$contentId] = "<< /Length $len >>\nstream\n$stream\nendstream";
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                $this->pageW,
                $this->pageH,
                $contentId
            );
            $kids[] = $pageId . ' 0 R';
        }
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . count($kids) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = array(0 => 0);
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($id = 1; $id <= $maxId; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", isset($offsets[$id]) ? $offsets[$id] : 0);
        }
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        $safeFile = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename);
        if (strtolower(substr($safeFile, -4)) !== '.pdf') {
            $safeFile .= '.pdf';
        }
        $mode = strtoupper($disposition) === 'I' ? 'inline' : 'attachment';
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $mode . '; filename="' . $safeFile . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('X-Content-Type-Options: nosniff');
        echo $pdf;
        exit();
    }
}

/**
 * Convenience helper to stream a single-table PDF report.
 */
function mma_output_pdf_table($filename, $title, $subtitle, $headers, $rows, $colWeights = array(), $size = 'A4', $orientation = 'L')
{
    $pdf = new MmaSimplePdf($size, $orientation);
    $pdf->setTitle($title, $subtitle);
    $pdf->addPage();
    $fontSize = count($headers) > 10 ? 6.5 : 7.5;
    $pdf->addTable($headers, $rows, $colWeights, $fontSize);
    $pdf->output($filename, 'D');
}
