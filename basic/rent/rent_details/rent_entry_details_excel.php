<?php
require_once('rent_export_common.php');

$query = rent_export_get_query();
$rows = rent_export_rows($con, $query);
rent_export_csv('rent_entry_details_Excel.csv', rent_export_headers(), $rows);
?>
