<?php
require_once('../../config.php');
include_once('download_excel_common_function.php');
//Rashmi's Activity Start
include_once("../../erp_reports/all_activity/function.php");
//Rashmi's Activity end
$filename = "manage_local_supplier.csv";
$file = fopen($filename, 'w');
$column_headers = array(
    "Sl.No.",
    "Supplier Name",
    "Supplier Type",
    "Company Name",
    "Supplier Email",
    "Work Phone",
    "Mobile Number",
    "Designation",
    "Department",
    "Website",
    "GST Treatment",
    "Supply Place",
    "Tax Preference",
    "GSTIN / UIN",
    "PAN",
    "Billing Attention",
    "Billing Country",
    "Billing Address",
    "Billing City",
    "Billing State",
    "Billing Zip",
    "Billing Phone",
    "Shipping Attention",
    "Shipping Country",
    "Shipping Address",
    "Shipping City",
    "Shipping State",
    "Shipping Zip Code",
    "Shipping Phone",
    "Created By",
    "Created On",
    "Approval Status",
    "Approval Status Details"
);
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sessionid = $_GET['empid'];

if (($_GET['from_date'] != '' || $_GET['to_date'] != '' || $_GET['prmcontnm'] != '' || $_GET['suplrtyp'] != '' || $_GET['companynm'] != '' || $_GET['sname'] != '' || $_GET['fullname'] != '')) {
    $prmcontnm = mysqli_real_escape_string($con, $_GET['prmcontnm']);
    $suplrtyp = mysqli_real_escape_string($con, $_GET['suplrtyp']);
    $companynm = mysqli_real_escape_string($con, $_GET['companynm']);
    $sname = mysqli_real_escape_string($con, $_GET['sname']);
    $fullname = mysqli_real_escape_string($con, $_GET['fullname']);

    if (isset($_GET['from_date']) && isset($_GET['to_date']) && $_GET['from_date'] != '' && $_GET['to_date'] != '') {
        $date1 = date("Y-m-d", strtotime($_GET['from_date']));
        $date2 = date("Y-m-d", strtotime($_GET['to_date']));
        $dates .= " AND CAST(x.`created_on` AS DATE) >= '$date1' AND CAST(x.`created_on` AS DATE) <= '$date2'";
    } else {
        $dates = "";
    }
    if ($tabid == 'all') {
        // echo "SELECT x.*,y.fullname, z.sname FROM `fin_local_supplier` x, `mstr_emp` y, `prj_state` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `suplrtyp` LIKE '%$suplrtyp%' AND `companynm` LIKE '%$companynm%' AND `sname` LIKE '%$sname%' AND `fullname` LIKE '%$fullname%'  AND x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` ".$dates." AND x.`status` !='10' x.`isapprove` !='10'  ORDER BY x.`companynm` ASC";exit;
        $result = mysqli_query($con, "SELECT x.*,y.fullname, z.sname FROM `fin_local_supplier` x, `mstr_emp` y, `prj_state` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `suplrtyp` LIKE '%$suplrtyp%' AND `companynm` LIKE '%$companynm%' AND `sname` LIKE '%$sname%' AND `fullname` LIKE '%$fullname%'  AND x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` " . $dates . " AND x.`status` !='10'  ORDER BY x.`companynm` ASC");
    } else if ($tabid == 'reject' || $tabid == 'hold' || $tabid == 'recheck' || $tabid == 'approve') {
        $result = mysqli_query($con, "SELECT x.*,y.fullname, z.sname FROM `fin_local_supplier` x, `mstr_emp` y, `prj_state` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `suplrtyp` LIKE '%$suplrtyp%' AND `companynm` LIKE '%$companynm%' AND `sname` LIKE '%$sname%' AND `fullname` LIKE '%$fullname%' AND x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` " . $dates . " AND x.`isapprove` IN (1,3,4,6) AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`companynm` ASC");
    } else {
        $result = mysqli_query($con, "SELECT x.*,y.fullname, z.sname FROM `fin_local_supplier` x, `mstr_emp` y, `prj_state` z WHERE `prmcontnm` LIKE '%$prmcontnm%' AND `suplrtyp` LIKE '%$suplrtyp%' AND `companynm` LIKE '%$companynm%' AND `sname` LIKE '%$sname%' AND `fullname` LIKE '%$fullname%' AND x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`!='10' " . $dates . "  ORDER BY x.`companynm` ASC");
    }
} else {
    if ($tabid == 'all') {
        $result = mysqli_query($con, "SELECT x.*,y.fullname, z.sname FROM `fin_local_supplier` x, `mstr_emp` y, `prj_state` z WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`!='10' AND x.`isapprove` !='10' ORDER BY x.`companynm` ASC");
    } else if ($tabid == 'hold') {
        $result = mysqli_query($con, "SELECT a.*, d.id as detailsid, s.sname, m.fullname as fullname, d.created_by as mesg_emp FROM fin_local_supplier as a LEFT JOIN fin_local_supplier_history_details as d on a.id = d.supplier_id LEFT JOIN prj_state as s on a.supplyplace = s.id LEFT JOIN mstr_emp as m on m.id = a.created_by WHERE a.isapprove = '4' AND d.status = '4' AND d.created_by ='" . $sessionid . "' GROUP BY id ASC");
    } else if ($tabid == 'pending') {
        $result = mysqli_query($con, "SELECT x.*, y.sname,m.fullname FROM fin_local_supplier x LEFT JOIN prj_state y ON x.supplyplace = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE x.isapprove = '2' OR x.isapprove = '0'");
    } else if ($tabid == 'reject') {
        $result = mysqli_query($con, "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`isapprove` = '6' AND x.`created_by`= '" . $sessionid . "'` ORDER BY x.`companynm` ASC");
    } else if ($tabid == 'recheck') {
        $result = mysqli_query($con, "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`isapprove` = '3' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`companynm` ASC");
    } else if ($tabid == 'approve') {
        $result = mysqli_query($con, "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`isapprove` = '1' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`companynm` ASC");
    } else {
        $result = mysqli_query($con, "SELECT x.*,y.fullname, z.sname FROM `fin_local_supplier` x, `mstr_emp` y, `prj_state` z WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`!='10' AND x.`isapprove` !='10' ORDER BY x.`companynm` ASC");
    }
}
$total_results = mysqli_num_rows($result);
if ($total_results == 0) {
    $Error_message = "NO RECORDS FOUND.";
}
//Rashmi's Activity start
$module          = "Master Data";
$sub_module      = "General";
$sub_sub_module  = "Manage Local Supplier";
$sub_sub_module2 = "Manage Local Supplier";
$sts_dtls        = "All Excel Data";
$module_dtls     = "master_fin/manage_local_supplier/mnglclsuplr.php";
$ip_address      = $_SERVER['REMOTE_ADDR'];

storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $sessionid, $sub_sub_module, $sub_sub_module2);
//Rashmi's Activity end
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
    $approval_status = ($fetch->isapprove == '1' ? 'Approved' : ($fetch->isapprove == '0' || $fetch->isapprove == '2' ? 'Pending' : ($fetch->isapprove == '3' ? 'Recheck' : ($fetch->isapprove == '4' ? 'Hold' : ($fetch->isapprove == '6' ? 'Reject' : 'Not Available')))));
    $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
    $menuid = getMenuById($con, $url);
    $stat = $fetch->isapprove;
    $stage_no = $fetch->stage_no;
    $table = "fin_local_supplier_history_details";
    $fieldname = "supplier_id";
    $refid = $fetch->id;
    $refcolmn = "status";
    $empid = $fetch->created_by;
    $deptid = getdeptid($con, $empid);
    $employeeid = getapprover($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
    if ($stat == 0 || $stat == 2) {
        $emp_data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
        $color1 = 'color:Red';
    } else {
        $emp_data = statuswithother($con, 'fin_local_supplier_history_details', 'supplier_id', $fetch->id, $stat, 'created_by');
        $color1 = 'color:Green';
    }
    $approver_values = explode(',', $employeeid);
    if (in_array($sessionid, $approver_values) && $tabid == 'pending') {
        $data = array(
            $i,
            $fetch->prmcontnm,
            $fetch->suplrtyp,
            $fetch->companynm,
            $fetch->cusmail,
            $fetch->workph,
            $fetch->mobileno,
            $fetch->dsgntn,
            $fetch->dprtmnt,
            $fetch->website,
            $fetch->gsttreat,
            $fetch->supplyplace,
            $fetch->taxprefer,
            $fetch->gstin,
            $fetch->pan,
            $fetch->bilattn,
            $fetch->bilcntry,
            $fetch->biladd,
            $fetch->bilcity,
            $fetch->billing_state,
            $fetch->bilzip,
            $fetch->bilphone,
            $fetch->shpattn,
            $fetch->shpcntry,
            $fetch->shpadd,
            $fetch->shpcity,
            $fetch->shipping_state,
            $fetch->shpzip,
            $fetch->shpphone,
            $fetch->fullname,
            $fetch->created_on,
            $approval_status,
            $emp_data
        );
        fputcsv($file, $data);
    } else if ($tabid == 'recheck' || $tabid == 'hold' || $tabid == 'reject' || $tabid == 'approve' || $tabid == 'all') {
        $data = array(
            $i,
            $fetch->prmcontnm,
            $fetch->suplrtyp,
            $fetch->companynm,
            $fetch->cusmail,
            $fetch->workph,
            $fetch->mobileno,
            $fetch->dsgntn,
            $fetch->dprtmnt,
            $fetch->website,
            $fetch->gsttreat,
            $fetch->supplyplace,
            $fetch->taxprefer,
            $fetch->gstin,
            $fetch->pan,
            $fetch->bilattn,
            $fetch->bilcntry,
            $fetch->biladd,
            $fetch->bilcity,
            $fetch->billing_state,
            $fetch->bilzip,
            $fetch->bilphone,
            $fetch->shpattn,
            $fetch->shpcntry,
            $fetch->shpadd,
            $fetch->shpcity,
            $fetch->shipping_state,
            $fetch->shpzip,
            $fetch->shpphone,
            $fetch->created_on,
            $fetch->fullname,
            $approval_status,
            $emp_data
        );
        fputcsv($file, $data);
    }

    $i++;
}
fclose($file);

header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);
unlink($filename);
exit();
