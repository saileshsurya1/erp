<?php
require_once('rent_export_common.php');

$query = rent_export_get_query();
$rows = rent_export_rows($con, $query);
$headers = rent_export_headers();

$pg_type = isset($_POST['pg_type']) ? strtoupper(preg_replace('/[^a-z]/i', '', $_POST['pg_type'])) : '';

$html = '<html><head><meta charset="UTF-8"><style>
  body{font-family:DejaVu Sans,sans-serif;font-size:8px;}
  h3{text-align:center;margin:0 0 8px 0;}
  table{width:100%;border-collapse:collapse;}
  th{background:#343a40;color:#fff;border:1px solid #999;padding:4px;text-align:center;}
  td{border:1px solid #999;padding:3px;text-align:center;vertical-align:top;}
</style></head><body>';
$html .= '<h3>' . htmlspecialchars($pg_type) . ' Rent Details</h3><table><thead><tr>';
foreach ($headers as $h) {
  $html .= '<th>' . htmlspecialchars($h) . '</th>';
}
$html .= '</tr></thead><tbody>';

if (count($rows) > 0) {
  foreach ($rows as $r) {
    $html .= '<tr>';
    foreach ($r as $c) {
      $html .= '<td>' . htmlspecialchars((string) $c) . '</td>';
    }
    $html .= '</tr>';
  }
} else {
  $html .= '<tr><td colspan="' . count($headers) . '">No record found</td></tr>';
}
$html .= '</tbody></table></body></html>';

while (ob_get_level()) {
  ob_end_clean();
}

/* ---- PDF engine: uses whichever library your project already has via composer ---- */
require_once __DIR__ . '/../../mpdf/vendor/autoload.php';

try {
  $mpdf = new \Mpdf\Mpdf(array('orientation' => 'L', 'format' => 'A4'));
  $mpdf->WriteHTML($html);
  $mpdf->Output('rent_entry_details_pdf.pdf', 'D');
} catch (\Exception $e) {
  http_response_code(500);
  exit('PDF Error: ' . $e->getMessage());
}
exit;
?>