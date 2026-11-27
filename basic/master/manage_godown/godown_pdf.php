<?php
session_start();
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
include_once('../../approvalmatrixfunction.php');

// Warnings/notices printed into the output buffer create extra blank pages in mPDF.
// Log them instead of printing them.
error_reporting(E_ALL);
ini_set('display_errors', 0);

if (!isset($_GET['tabValue'])) {
    exit;
}

/* ---------- helpers ---------- */
function esc($con, $v) {
    return mysqli_real_escape_string($con, (string)$v);
}
// Safe single-value fetch: returns '' if no row (avoids "property on null" warnings)
function fetchVal($con, $sql, $col) {
    $res = mysqli_query($con, $sql);
    if (!$res) return '';
    $row = mysqli_fetch_object($res);
    return ($row && isset($row->$col)) ? $row->$col : '';
}

$mpdf = new mPDF('c',    // mode
    'A4-L',              // format
    11,                  // font size
    'Calibri',           // default font
    10,                  // margin_left
    10,                  // margin right
    25,                  // margin top (room for the HTML header so it doesn't push content to a new page)
    15,                  // margin bottom
    5,                   // margin header
    5,                   // margin footer
    'L');                // orientation

$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: 500;">
    <h4 align="center">Godown List Pdf</h4>
</div>');
$mpdf->setFooter('{PAGENO}');

/* ---------- build filters ---------- */
$tabId            = $_GET["tabValue"];
$query            = isset($_GET["query"]) ? $_GET["query"] : '';
$search_input_all = isset($_GET['search_input_all']) ? $_GET['search_input_all'] : '';
$sortby           = " ORDER BY x.`id` DESC";
$wherecon         = "";

if (!empty($_GET["godown"]))         $wherecon .= " AND x.id = '"              . esc($con, $_GET["godown"])         . "' ";
if (!empty($_GET["godowntype"]))     $wherecon .= " AND x.godown_type = '"     . esc($con, $_GET["godowntype"])     . "' ";
if (!empty($_GET["godowncategory"])) $wherecon .= " AND x.godown_category = '" . esc($con, $_GET["godowncategory"]) . "' ";
if (!empty($_GET["godownincharge"])) $wherecon .= " AND x.godown_incharge = '" . esc($con, $_GET["godownincharge"]) . "' ";
if (!empty($_GET["godownmanager"]))  $wherecon .= " AND x.godown_mngr = '"     . esc($con, $_GET["godownmanager"])  . "' ";
if (!empty($_GET["godownkeeper"]))   $wherecon .= " AND x.godown_keeper = '"   . esc($con, $_GET["godownkeeper"])   . "' ";
if (!empty($_GET["createby"]))       $wherecon .= " AND x.created_by = '"      . esc($con, $_GET["createby"])       . "' ";
if (!empty($_GET["status"]))         $wherecon .= " AND x.status = '"          . esc($con, $_GET["status"])         . "' ";

if (!empty($_GET["fromDate"]) && !empty($_GET["toDate"])) {
    $fdate = str_replace('/', '-', $_GET["fromDate"]);
    $tdate = str_replace('/', '-', $_GET["toDate"]);
    $date1 = date("Y-m-d", strtotime($fdate));
    $date2 = date("Y-m-d", strtotime($tdate));
    $wherecon .= " AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
}

if ($search_input_all != '') {
    // DateTime format letters (d/m/Y), not DD/MM/YYYY
    $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        $errs = DateTime::getLastErrors(); // false in PHP 8.2+ when there are no errors
        $clean = ($errs === false) || ($errs['warning_count'] == 0 && $errs['error_count'] == 0);
        if ($date !== false && $clean) {
            $query .= " AND DATE(x.created_on) = '" . $date->format('Y-m-d') . "'";
            $is_date = true;
            break;
        }
    }
    if (!$is_date) {
        $s = esc($con, $search_input_all);
        $query .= " AND (x.inventory_name LIKE '%$s%' || a.fullname LIKE '%$s%' || b.fullname LIKE '%$s%' || c.fullname LIKE '%$s%' || y.fullname LIKE '%$s%' || z.mstr_type_name LIKE '%$s%')";
    }
}

$query .= $wherecon;
$query .= $sortby;
$result = mysqli_query($con, $query);

/* ---------- build HTML ---------- */
ob_start();
?>
<table border="1" cellpadding="10" cellspacing="0" width="100%" style="border-collapse: collapse; font-family: Arial;">
  <thead>
    <tr bgcolor="#bce8f1">
      <th>Slno</th>
      <th>Godown Name</th>
      <th>Godown Type</th>
      <th>Godown Category</th>
      <th>Godown Incharge</th>
      <th>Manager</th>
      <th>Storekeeper</th>
      <th>Created By</th>
      <th>Created On</th>
      <th>Status</th>
      <th>Pending with</th>
    </tr>
  </thead>
  <tbody>
<?php
$sl = 1;
if ($result) {
    while ($fetch = mysqli_fetch_object($result)) {

        // ---- lookups ----
        $godown = fetchVal($con,
            "SELECT mstr_type_name FROM master_type_dtls WHERE id='" . esc($con, $fetch->godown_type) . "' AND parent_name='master-godowntype'",
            'mstr_type_name');

        $xid = esc($con, $fetch->xid);
        $godown_in   = fetchVal($con, "SELECT y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id='$xid' AND x.godown_incharge = y.id", 'fullname');
        $godown_man  = fetchVal($con, "SELECT y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id='$xid' AND x.godown_mngr = y.id", 'fullname');
        $godown_keep = fetchVal($con, "SELECT y.fullname FROM prj_inventory x, mstr_emp y WHERE x.id='$xid' AND x.godown_keeper = y.id", 'fullname');

        $godown_category = '';
        if ($fetch->godown_category == '1') {
            $godown_category = "Primary";
        } elseif ($fetch->godown_category == '2') {
            $godown_category = "Sub Godown";
        }

        // ---- common variables for status / pending-with (ALWAYS computed) ----
        $empid            = $fetch->created_by;
        $deptid           = getdeptid($con, $empid);
        $stage_no         = $fetch->stage;
        $stat             = $fetch->status;
        $url              = 'master/manage_godown/pendinggodown.php';
        $menuid           = getMenuById($con, $url);
        $table            = "prj_inventory_histry";
        $fieldname        = "inventory_id";
        $refid            = $fetch->xid;
        $getfield_id      = 'approved_by';
        $refcolmn         = "app_status";
        $tblid            = 'id';
        $stage_nm         = "stage_no";
        $getfield         = "stage_remark";
        $maintable        = "prj_inventory";
        $maintable_status = "status";
        $maintable_stage  = "stage";
        $org_id           = $fetch->orgn_name;
        $group_id_name    = "group_id";
        $prj_id           = $fetch->prj_name;
        $sub_prj_id       = $fetch->sub_prj_name;
        $request_amount   = "";

        $where    = "$fieldname = '$refid' ORDER BY `id` DESC LIMIT 1";
        $group_id = getDbResult($con, 'group_id', $table, $where);

        if ($stat == '0') {
            $status = 'Raised';
        } else {
            $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        }

        if ($stat == 0 || $stat == 2) {
            $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $refcolmn, $tblid, $refid, $stage_nm, $org_id, $group_id_name, $group_id, $maintable, $maintable_status, $maintable_stage);
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $refcolmn);
        }

        // ---- only the Pending tab filters by approver ----
        $show = true;
        if ($tabId == '0') {
            $approvar = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sub_prj_id, $deptid, $request_amount, $empid);
            $show = in_array($_SESSION['ERP_SESS_ID'], explode(",", $approvar));
        }

        if ($show) { ?>
    <tr>
      <td><?php echo $sl++; ?></td>
      <td><?php echo $fetch->inventory_name; ?></td>
      <td><?php echo $godown; ?></td>
      <td><?php echo $godown_category; ?></td>
      <td><?php echo $godown_in; ?></td>
      <td><?php echo $godown_man; ?></td>
      <td><?php echo $godown_keep; ?></td>
      <td><?php echo $fetch->created; ?></td>
      <td><?php echo $fetch->created_on; ?></td>
      <td><b><?php echo $status; ?></b></td>
      <td><b><?php echo $data; ?></b></td>
    </tr>
<?php
        }
    }
}
?>
  </tbody>
</table>
<?php
$html = ob_get_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');

$stylesheet = '<style>
.table td, .table th { font-size: 11px; }
.bordn { border-bottom: none; }
tr { page-break-inside: avoid; }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html, 2);
// D = download, I = browser, F = save to file, S = return as string
$mpdf->Output('Godown List.pdf', 'D');
exit;
?>