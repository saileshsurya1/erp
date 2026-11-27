<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');

$filename = 'operatorpayrequest.csv';
$file = fopen($filename, 'w');
// 23-09-2026 start sailesh
$histrytable = "fin_payreq_aprvl_msg";
$history_action_by = "stat_msg_by";
$history_refclmn_name = "payreqid";
$history_stage = "reqaprvstg";
$history_approve_status = "payreq_status";
$maxApprover = getmaxapprover($con, $histrytable, $history_action_by, $history_refclmn_name, $history_approve_status, $history_stage);
$column_headers = array("Sl.No.", "Organisation Name", "Request For", "Request Number","PO Number","PO Value", "Request Date", "Request Amount", "Request By", "Creditor Type", "Creditor Name", "Project Name","Sub Project","Bussiness Unit","Order Number","Last Approval Date","Last Banking Approval Date","Payment Type", "Status", "Status Details","Banking Approval Status");
$approvalHeading = getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers, $approvalHeading);
fputcsv($file, $column_headers);
//   23-09-2026 end sailesh
// fputcsv($file, $column_headers);

$all_rows = array();
$max_action_count = 0;
$datefomat = getdateformat($con); //D-M-Y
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

if ($tabid == '1') {
    $statement = mysqli_query($con, "SELECT opr.id AS opr_id,opr.rqstno,opr.pay_request_id,opr.totalamnt,opr.operatorid,opr.opr_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `prj_optr_payrqst` opr ON opr.pay_request_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND z.`request_for`='Operator' ORDER BY `opr`.`id` DESC");
  } else if ($tabid == '2') {
    $statement = mysqli_query($con, "SELECT opr.id AS opr_id,opr.rqstno,opr.pay_request_id,opr.totalamnt,opr.operatorid,opr.opr_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `prj_optr_payrqst` opr ON opr.pay_request_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '6' AND z.`request_for`='Operator' ORDER BY `opr`.`id` DESC");
  } else if ($tabid == '3') {
    $statement = mysqli_query($con, "SELECT opr.id AS opr_id,opr.rqstno,opr.pay_request_id,opr.totalamnt,opr.operatorid,opr.opr_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `prj_optr_payrqst` opr ON opr.pay_request_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`='Operator' AND z.`payreq_status` = '1' AND opr.opr_bank_payment_sts = '1' AND NOT EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = opr.rqstno) ORDER BY `opr`.`id` DESC");
  } if ($tabid == '4') {
    $statement = mysqli_query($con, "SELECT opr.id AS opr_id,opr.rqstno,opr.pay_request_id,opr.totalamnt,opr.operatorid,opr.opr_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `prj_optr_payrqst` opr ON opr.pay_request_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`='Operator' AND z.`payreq_status` = '1' AND EXISTS (SELECT 1 FROM fin_payment_entry f WHERE f.preqnum = opr.rqstno AND f.pay_approval_stat = '0' AND f.pay_assgn_stat = '1')' ORDER BY `opr`.`id` DESC");
  } if ($tabid == '10') {
  $statement = mysqli_query($con, "SELECT opr.id AS opr_id,opr.rqstno,opr.pay_request_id,opr.totalamnt,opr.operatorid,opr.opr_bank_payment_sts,x.*,x.id as reqid, y.fullname, z.*,s.organisation FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN `prj_optr_payrqst` opr ON opr.pay_request_id = z.pay_request_id WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`request_for`='Operator' ORDER BY `opr`.`id` DESC");
} 

$total_results = mysqli_num_rows($statement);

if ($total_results == 0) // Set For Record Not Found 
{
  $Error_message = "NO RECORDS FOUND.";
} else {

  $i = 1;
  while ($result = mysqli_fetch_object($statement)) {

    $stat = $result->payreq_status;
    $requestfor = $result->payreqfor;
    $payreqdt = date($datefomat, strtotime($result->payreqdt));
    $amnt = $currency . " " . $result->totalamnt;
    $fullname = $result->fullname;

    if ($result->is_multiple_prnum == 0) {
      $pr_num = $result->pr_num;
    } else {
      $prnums = explode('#', $result->pr_num);
      $pr_num =  $prnums[0] . ' - ' . end($prnums);
    }
    if ($result->currency == '' || $result->currency == 'INR') {
      $currency =  'Rs';
    } else if ($result->currency == 'USD') {
      $currency =  '$';
    } else if ($result->currency == 'EURO') {
      $currency = '€';
    } else if ($result->currency == 'GBP') {
      $currency = '£';
    } else if ($result->currency == 'CNY') {
      $currency = '¥';
    }
    $preapprovername = mysqli_query($con, "SELECT x.`id`,x.`payreqid`,x.`stat_msg_by` FROM `fin_payreq_aprvl_msg` x WHERE  x.`payreqid`='" . $result->pay_request_id . "' ORDER By x.`id` Desc LIMIT 1");
    $preapproverid = mysqli_fetch_object($preapprovername);

    // get creditor name
                $cre_to = "Operator";
                // $prjqry = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id ='$result->sub_prj'");
                // $fthtrns = mysqli_fetch_object($prjqry);
                // $prjname = $fthtrns->spname;
                $operatorprtqr = mysqli_query($con, "SELECT x.*, z.pname FROM `prj_optr_payrqst` x, `prj_project` z  WHERE  x.`projectid`= z.`id` AND x.`pay_request_id`='$result->pay_request_id'");
                $fthoperator = mysqli_fetch_object($operatorprtqr);
                $prjname = !empty($result->project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $result->project_id) : 'Not Available';
                if($result->sub_prj == '' || $result->sub_prj == 'NA' || $result->sub_prj == '0'){
                    $sbprname = 'Not Available';
                }else{
                    $sbprname = !empty($result->sub_prj) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sub_prj) : 'Not Available';
                }
                $url = 'finance/payapproval_operator.php';
                $projectid = getDtls($con, 'pid', 'prj_subproject', 'id', $result->sub_prj);
                $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $projectid);
                $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                if ($result->organisation_id == '0' || $result->organisation_id == '') {
                    $organisation_id = getDtls($con, 'ptype_org', 'prj_project', 'id', $projectid);
                } else {
                    $organisation_id = $result->organisation_id;
                }
                if ($bussinesdet != '') {
                    $bussinessname = $bussinesdet;
                } else {
                    $bussinessname = 'Not Available';
                }
                $ordernumber = 'Not Available';
                $po_num = '';
                $poamt = '';
                $cre_By = 'Operator';
    $organ_name = getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id); //get organisation name

    if ($result->payreqfor == "Operator") {

      $stat = $result->payreq_status;

      if ($stat == 0) {
        $statusmess = "Request Raised";
      } elseif ($stat == 2) {
        $statusmess = "Awaiting Approval";
      } elseif ($stat == 1) {
        $statusmess = "Approved";
      } elseif ($stat == 4) {
        $statusmess = "Hold";
      } elseif ($stat == 5) {
        $statusmess = "Object";
      } elseif ($stat == 6) {
        $statusmess = "Reject";
      }

      $current_aprvl_stage = $result->current_aprvl_stage;
      $total_aprv_stage = $result->total_aprv_stage;
      $nxt_aprvl_stage = $result->nxt_aprvl_stage;
      if ($stat == 1 || $stat == 2) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Pending With " . $empdtls->fullname;
      } elseif ($stat == 3 && $current_aprvl_stage == $total_aprv_stage) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $current_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Approved And Released By " . $empdtls->fullname;
      } elseif ($stat == 4) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Hold By " . $empdtls->fullname;
        $output .= "<span style='color: #0f6d69;'>Hold By " . $empdtls->fullname . "</span>";
      } elseif ($stat == 5) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Object By " . $empdtls->fullname;
      } elseif ($stat == 6) {
        $getapproval = mysqli_query($con, "SELECT `empnm` FROM fin_payaprv_emp_optr WHERE `stageid`=" . $nxt_aprvl_stage);
        $approvaldet = mysqli_fetch_object($getapproval);
        $empnm = $approvaldet->empnm;
        $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$empnm'");
        $empdtls = mysqli_fetch_object($empdetails);
        $pendingstatus = "Reject By " . $empdtls->fullname;
      }
    } else {
      if ($stat == '0') {
        $statusmess = 'Request Raised';
      } else {
        $statusmess = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
      }
       $empid   = $result->payreq_by_id;
      $menuid  = getMenuById($con, $url);
      $dept_id  = getdeptid($con, $empid);
      $stage_no = $result->current_aprvl_stage;
      $project_id   = $result->project_id ?: '';
      $subproj_id  = $result->sub_prj ?: '';
      $request_amount = $result->payreq_amt ?: '';
      $refid   = $result->pay_request_id;
      $tblid = "id";
      $stageColumnHistory = "reqaprvstg";
      $dtlstable = "fin_payreq_aprvl_msg";
      $dtlsrefidcol = "payreqid";
      $getfield_id = "stat_msg_by";
      $dtlsstatuscol = "payreq_status";
      $dtlsapprovercol = "stat_msg_by";
      if ($stat == 0 || $stat == 2) {
        $pendingstatus =  payliststatuswith($con, $menuid, $stage_no, $stat,  $project_id, $subproj_id, $dept_id, $request_amount, $creat_by = "", $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
      } else {
        $pendingstatus = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
      }
    }
    if ($result->opr_bank_payment_sts != '1' && $result->opr_bank_payment_sts != '4' && $result->opr_bank_payment_sts != '5' && $result->opr_bank_payment_sts != '6') {
                $bstatus = 'Banking Approval Pending';
            } elseif ($result->opr_bank_payment_sts == '1') {
                $bstatus = 'Banking Approval Approved';
            } elseif ($result->opr_bank_payment_sts == '4') {
                $bstatus = 'Reject By First Approver';
            } elseif ($result->opr_bank_payment_sts == '5') {
                $bstatus = 'Reject By Second Approver';
            } elseif ($result->opr_bank_payment_sts == '6') {
                $bstatus = 'Reject By Third Approver';
            }

    if ($stat == '1'){
        $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
            $datet = mysqli_fetch_object($ltdate);
            $approveTime = $datet->created_on;
            $newapproveTime = date('h:i A', strtotime($approveTime));
            $newdate = date($datefomat, strtotime($approveTime));
            $lastapprovedate = $newdate." ".$newapproveTime;
    }else{
        $lastapprovedate ='Not Available';
    }
    $bankstat = $result->opr_bank_payment_sts;
    if ($bankstat == '1' && $stat == '1'){
        $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
        $bdatet = mysqli_fetch_object($btdate);
        $approveTime = $bdatet->created_on;
        $newapproveTime = date('h:i A', strtotime($approveTime));
        $newdate = date($datefomat, strtotime($approveTime));
        $blastapprovedate = $newdate." ".$newapproveTime;
    }else if ($bankstat == '1' && $result->payment_status == '2'){
        $blastapprovedate = 'Online payment';
    }else{
        $blastapprovedate ='Not Available';
    }
    if($result->emergency_pay == '1'){
      $payment_type = 'Urgent';
    }else{
      $payment_type = 'Normal';
    }
    $data = array($i, $organ_name, $requestfor, $result->rqstno.'('.$pr_num.')',$po_num,$poamt, $payreqdt, $amnt, $fullname, $cre_By,$cre_to, $prjname,$sbprname,$bussinessname,$ordernumber,$lastapprovedate,$blastapprovedate, $payment_type,$statusmess, $pendingstatus,$bstatus);
    $approver_array = getApprover_delay($con, 'fin_payreq_aprvl_msg', 'payreqid', 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $result->pay_request_id);
    $approvalData = getApprovalCsvData($approver_array, $maxApprover);
    $row_data = array_merge($data, $approvalData);
    fputcsv($file, $row_data);
    $i++;
  }
}
fclose($file);


ob_end_clean();

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filename));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

readfile($filename);

unlink($filename);

exit;






function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
  $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
  while ($fetchs = mysqli_fetch_object($sqlqry)) {
    $returnfld = $fetchs->$scrchfld;
  }
  return $returnfld;
}

