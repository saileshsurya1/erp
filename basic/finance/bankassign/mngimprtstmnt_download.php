<?php
ob_start();
require_once('../../config.php');
include('../../approvalmatrixfunction.php');

if (session_id() == "") {
   session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'bankimprtstmnt.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Statement Upload Date", "Statement Upload Date", "Organization Name", "Bank Account Name", "Uploaded By", "Status", "Status Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "StatementImports") {

   if ($total_data > 0) {
      $i = 1;
      while ($fetch = mysqli_fetch_object($statement)) {
         $organ_name = !empty($fetch->orgnstn_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->orgnstn_id) : 'Not Available';
         $dt = $fetch->upload_dt;
         $datefomat = getdateformat($con); //D-M-Y
         $req_dts = date($datefomat, strtotime($dt));
         $req_dtsInWords = date('d-M-Y', strtotime($dt));
         $stat = $fetch->is_approved;
         if ($stat == '0') {
            $status = 'Request Raised';
            $color = 'color: Orange';
         } elseif ($stat == '6') {
            $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
            $color = 'color: Red';
            $status = $status;
         } elseif ($stat != '1') {
            $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
            $color = 'color: Red';
            $status = $status;
         } elseif ($stat == '1') {
            $status = 'Approved';
            $color = 'color: green';
         }
         //$message = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
         $url = 'finance/bankassign/mngbankacc.php';
         $menuid = getMenuById($con, $url);
         $deptid = getdeptid($con, $empid);
         $stage_no = $fetch->current_aprvl_stage;
         $prjid = '';
         $sprjid = '';
         $request_amount = '';
         $dtlstable = "bnkimp_req_aprvl_msg"; // history table name
         $dtlsrefidcol = "request_id"; // history table foreign key
         $getfield_id = "stat_msg_by"; // history table approval id store feild
         $dtlsstatuscol = "req_status"; // history table approval status
         $tblid = "id"; // primary key of main table
         $refid = $fetch->id;
         $stageColumnHistory = "reqaprvstg";
         $orgn_id = $fetch->orgnstn_id;
         if ($stat == 0 || $stat == 2) {
            $data1 =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id);
         } else {
            $data1 = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
         }
         $data = array($i, $req_dts,$req_dtsInWords, $organ_name, $fetch->accnm, $fetch->fullname, $status, $data1);
         fputcsv($file, $data);
         $i++;
      }
   }
}
fclose($file);
ob_clean();
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
   $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
   while ($fetchs = mysqli_fetch_object($sqlqry)) {
      $returnfld = $fetchs->$scrchfld;
   }
   return $returnfld;
}
