<?php
/* ============================================================
   Shared helper for rent_entry_details_pdf.php / _excel.php / _all_excel.php
   Receives the SAME query the list page built (POST: query, pg_type)
   ============================================================ */
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
if (session_id() == "") {
  session_start();
}

/* Read + sanity check the query posted by the list page */
function rent_export_get_query()
{
  $query = isset($_POST['query']) ? trim($_POST['query']) : '';
  // only a single SELECT on rent_entry_details is allowed
  if (
    $query === '' ||
    stripos($query, 'select') !== 0 ||
    stripos($query, 'rent_entry_details') === false ||
    strpos($query, ';') !== false
  ) {
    http_response_code(400);
    exit('Invalid request');
  }
  return $query;
}

/* Clean approval-status HTML into plain text */
function rent_export_text($html)
{
  $html = preg_replace('#<br\s*/?>#i', ' | ', (string) $html);
  $txt = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
  return trim(preg_replace('/\s+/', ' ', $txt));
}

/* Rows shown in the list table (same columns, same status logic as pending_pagination.php) */
function rent_export_rows($con, $query)
{
  $pg_type = isset($_POST['pg_type']) ? $_POST['pg_type'] : '';
  $url = 'rent/rent_details/mng_rent_apprvl.php?lo_type=pending';
  $menuid = getMenuById($con, $url);
  $datefomat = getdateformat($con);

  $rs = mysqli_query($con, $query);
  if (!$rs) {
    http_response_code(500);
    exit('Query Error: ' . mysqli_error($con));
  }

  $rows = array();
  $i = 1;
  while ($f = mysqli_fetch_object($rs)) {
    $id = $f->id;
    $stat = (int) $f->ent_status;

    $table = "rent_details_approval_history";
    $fieldname = "parent_id";
    $getfield = "remark";
    $refcolmn = "approve_status";
    $stage_nm = "stage_no";
    $getfield_id = "created_by";
    $statuscol = "approve_status";
    $tblid = "id";

    $empid = $f->created_by;
    $deptid = getdeptid($con, $empid);
    $stage_no = ($f->stage_no === '' || $f->stage_no === null) ? 0 : (int) $f->stage_no;

    $remark = getstatus($con, $table, $fieldname, $id, $getfield, $refcolmn);

    $data = '';
    if ($stat == 0 || $stat == 2) {
      $data = payliststatuswith($con, $menuid, $stage_no, $stat, $f->prj_id, $f->sp_id, $deptid, $f->rent_rate, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $id, $stage_nm, $f->org_id);
    } else {
      $data = statuswithother($con, $table, $fieldname, $id, $stat, $getfield_id);
    }

    $rows[] = array(
      $i++,
      !empty($f->rent_code) ? $f->rent_code : 'Not Found',
      !empty($f->rent_rate) ? $f->rent_rate : 'Not Found',
      !empty($f->companynm) ? $f->companynm : 'Not Found',
      !empty($f->organisation) ? $f->organisation : 'Not Found',
      !empty($f->pname) ? $f->pname : 'Not Found',
      !empty($f->spname) ? $f->spname : 'Not Found',
      date($datefomat, strtotime($f->rent_start_dt)),
      date($datefomat, strtotime($f->rent_end_dt)),
      !empty($f->fullname) ? $f->fullname : 'Not Found',
      date($datefomat, strtotime($f->created_on)),
      rent_export_text($remark),
      rent_export_text($data),
    );
  }
  return $rows;
}

function rent_export_headers()
{
  return array('SL.NO', 'Rent Code', 'Rent Rate', 'Owner', 'Organisation', 'Project', 'Sub Project', 'Rent Start Date', 'Rent End Date', 'Created By', 'Created On', 'Status', 'Approval Status Details');
}

/* Send CSV (opens in Excel) */
function rent_export_csv($filename, $headers, $rows)
{
  while (ob_get_level()) {
    ob_end_clean();
  }
  header('Content-Type: text/csv; charset=UTF-8');
  header('Content-Disposition: attachment; filename="' . $filename . '"');
  header('Pragma: no-cache');
  header('Expires: 0');
  $out = fopen('php://output', 'w');
  fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads it correctly
  fputcsv($out, $headers);
  foreach ($rows as $r) {
    fputcsv($out, $r);
  }
  fclose($out);
  exit;
}
?>
