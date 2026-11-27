<?php
require_once('rent_export_common.php');

$query = rent_export_get_query();

$rs = mysqli_query($con, $query);
if (!$rs) {
  http_response_code(500);
  exit('Query Error: ' . mysqli_error($con));
}

/* Every column of rent_entry_details (x.*) + joined names, exactly as selected by the list query */
$fields = mysqli_fetch_fields($rs);
$headers = array('SL.NO');
foreach ($fields as $fl) {
  $headers[] = $fl->name;
}

$rows = array();
$i = 1;
while ($r = mysqli_fetch_row($rs)) {
  array_unshift($r, $i++);
  $rows[] = $r;
}

rent_export_csv('rent_entry_details_all_Excel.csv', $headers, $rows);
?>
