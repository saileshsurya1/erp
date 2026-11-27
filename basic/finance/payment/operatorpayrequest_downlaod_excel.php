<?php
require_once('../../auth.php');
require_once('../../config.php');

$filename = 'operatorpayrequest.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organization","Operator Name","Request Number","Request Date","Request By","Acc Number","IFSC","Request Amount","project name","Sub project","Status","Banking Approval Status");
fputcsv($file, $column_headers);
$tabid = $_GET['id'];
$sesid = $_GET['sesid'];


$date1 = $_GET['from_date'];
$date2 = $_GET['to_date'];
$emp_name =  $_GET['emp_name'];
$org_name = $_GET['org_name'];
$r_number = $_GET['r_number'];
$r_amount = $_GET['r_amount'];
$status =  $_GET['status'];
$payreqfor = $_GET['payreqfor'];

if ($date1 != '' && $date2 != '') {
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .= "  AND DATE(z.`payreq_dt`) BETWEEN '$date1' AND '$date2' ";
} else if ($date1) {
  $date1 = date("Y-m-d", strtotime($_GET['from_date']));
  $dates .= "  AND DATE(z.`payreq_dt`) = '$date1' ";
} else if ($date2) {
  $date2 = date("Y-m-d", strtotime($_GET['to_date']));
  $dates .= "  AND DATE(z.`payreq_dt`) = '$date2' ";
} else {
  $dates = "";
}

if ($tabid == '10') {
  $statement = mysqli_query($con, "SELECT u.*,z.*,s.organisation FROM prj_optr_payrqst u LEFT JOIN `fin_all_pay_request` z ON(u.`pay_request_id`= z.`pay_request_id`) LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN mstr_emp q ON (q.id = z.payreq_by_id) ORDER BY `z`.`id` DESC");
} 

$total_results = mysqli_num_rows($statement);

if ($total_results == 0) // Set For Record Not Found 
{
  $Error_message = "NO RECORDS FOUND.";
} else {

  $i = 1;
  while ($result = mysqli_fetch_object($statement)) {
    $requestnum = $result->rqstno;
    $rqst_date = $result->rqst_date;
    $organization = $result->organisation;
    $rqst_by = $result->rqst_by;
    $requestamount = $result->totalamnt;
    $optr_acntno = $result->optr_acntno;
    $operatorname = getDtls($con,'operatorname','prj_optr_master','operatorid',$result->operatorid);
    $bankifsc = getDtls($con,'bankifsc','prj_optr_bankdetails','optrid',$result->operatorid);
    $projectname = getDtls($con,'pname','prj_project','id',$result->projectid);
    $subproject = getDtls($con,'spname','prj_subproject','id',$result->subprojectid);
    $stat = $result->payreq_status;
    if ($stat == 1) {
          $status = "Request Raised";
    } elseif ($stat == 2) {
          $status = "Awaiting Approval";
    } elseif ($stat == 3) {
          $status = "Approved";
    } elseif ($stat == 4) {
          $status = "Hold";
    } elseif ($stat == 5) {
          $status = "Object";
    } else {
          $status = "Reject";
    }

    if ($result->bank_payment_sts != '1' && $result->bank_payment_sts != '4' && $result->bank_payment_sts != '5' && $result->bank_payment_sts != '6') {
                $bstatus = 'Banking Approval Pending';
            } elseif ($result->bank_payment_sts == '1') {
                $bstatus = 'Banking Approval Approved';
            } elseif ($result->bank_payment_sts == '4') {
                $bstatus = 'Reject By First Approver';
            } elseif ($result->bank_payment_sts == '5') {
                $bstatus = 'Reject By Second Approver';
            } elseif ($result->bank_payment_sts == '6') {
                $bstatus = 'Reject By Third Approver';
            }
    $data = array($i,$organization,$operatorname,$requestnum,$rqst_date,$rqst_by,$optr_acntno,$bankifsc,$requestamount,$projectname,$subproject,$status,$bstatus);
    fputcsv($file, $data);
    $i++;
  }
}
fclose($file);
// Download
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
