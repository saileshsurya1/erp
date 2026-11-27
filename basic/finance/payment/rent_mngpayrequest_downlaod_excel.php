<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include('../../approvalmatrixfunction.php');
include('payfunction.php');

?>
<?php

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'RentExcel.csv';
$file = fopen($filename, 'w');
// 23-09-2026 start sailesh
$histrytable = "fin_payreq_aprvl_msg";
$history_action_by = "stat_msg_by";
$history_refclmn_name = "payreqid";
$history_stage = "reqaprvstg";
$history_approve_status = "payreq_status";
$maxApprover = getmaxapprover($con, $histrytable, $history_action_by, $history_refclmn_name, $history_approve_status, $history_stage);
$column_headers = array("Sl.No.", "Organization", "Request Number", "Request By", "Project Name", "Sub Project Name", "Bussiness Unit", "Creditor Name", "Request Date", "Request Amount", "Status", "Status Details");
$approvalHeading = getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers, $approvalHeading);
// fputcsv($file, $column_headers);
fputcsv($file, $column_headers);
//   23-09-2026 end sailesh

$all_rows = array();
$max_action_count = 0;
$datefomat = getdateformat($con); //D-M-Y

$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$query = $_POST['query'];
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data1 = "";
// $datefomat = getdateformat($con); //D-M-Y
if ($pageName == "RentExcel"){
    if ($total_data > 0) {
        $i = 1;
        while ($result = mysqli_fetch_object($statement)) {
            $stat = $result->payreq_status;
            $bankstat = $result->rnt_bank_payment_sts;
            $requestfor = $result->payreqfor;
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
            // get creditor name
            $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $result->client);
            $ownerdet = mysqli_fetch_object($ownerdetaisl);
            $cre_to = $ownerdet->companynm;
            $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
            $fthtrns = mysqli_fetch_object($rentprtqr);
            $prjname =  getDtls($con, 'pname', 'prj_project', 'id', $result->p_id);
            $organisation_id = $result->organisation_id;
            $url = 'finance/payapproval_rent.php';
            $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $result->p_id);
            $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
            if ($bussinesdet != '') {
                $bussinessname = $bussinesdet;
            } else {
                $bussinessname = 'Not Available';
            }
            $ordernumber = 'Not Available';
            $subprjname = !empty($result->sp_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sp_id) : "Not Available";
            $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id) : 'Not Available';
            if ($result->is_multiple_prnum == 0) {
                $pr_num = $result->pr_num;
            } else {
                $prnums = explode('#', $result->pr_num);
                $pr_num =  $prnums[0] . ' - ' . end($prnums);
            }
            if ($result->emergency_pay == '1') {
                $payment_type = 'Urgent';
            } else if ($result->emergency_pay == '1') {
                $payment_type = 'Normal';
            } else {
                $payment_type = 'Not Defined';
            }
            if ($stat == '1') {
                $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '" . $result->pay_request_id . "' ORDER BY x.ID DESC LIMIT 1");
                $datet = mysqli_fetch_object($ltdate);
                $approveTime = $datet->created_on;
                $newapproveTime = date('h:i A', strtotime($approveTime));
                $newdate = date($datefomat, strtotime($approveTime));
                $lastapprovedate = $newdate . " " . $newapproveTime;
            } else {
                $lastapprovedate = 'Not Available';
            }
            if ($bankstat == '1' && $stat == '1') {
                $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '" . $result->pay_request_id . "' AND x.rent_id = '" . $result->rnt_id . "' ORDER BY x.ID DESC LIMIT 1");
                $bdatet = mysqli_fetch_object($btdate);
                $approveTime = $bdatet->created_on;
                $newapproveTime = date('h:i A', strtotime($approveTime));
                $newdate = date($datefomat, strtotime($approveTime));
                $blastapprovedate = $newdate . " " . $newapproveTime;
            } else if ($bankstat == '1' && $result->rent_payment_status == '2') {
                $blastapprovedate = 'Online payment';
            } else {
                $blastapprovedate = 'Not Available';
            }
            $status = '';
            if ($stat == '0' && $bankstat == '0') {
                $status = 'Request Raised';
            } elseif ($stat != '1' && $bankstat == '0') {
                $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
            } elseif ($stat == '1' && $bankstat == '0') {
                $status_s = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                $status = $status_s . "(" . " First Stage Banking approval pending" . ")";
            } elseif ($stat != '0' && $bankstat != '0') {
                if ($bankstat == '2') {
                    $status = 'Second Stage Banking Approval Pending';
                } elseif ($bankstat == '3') {
                    $status = 'Third Stage Banking Approval Pending';
                } elseif ($bankstat == '1') {
                    $status = 'Banking Approval Approved';
                } elseif ($stat == '6' && $bankstat == '4') {
                    $status = 'Reject By First Stage Banking Approver';
                } elseif ($bankstat == '5') {
                    $status = 'Reject By Second Stage Banking Approver';
                } elseif ($bankstat == '6') {
                    $status = 'Reject By Third Stage Banking Approver';
                }
            }
            $empid = $result->created_by;
            $url = 'finance/payapproval_rent.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $result->current_aprvl_stage;
            $prjid = $result->project_id ? $result->project_id : '';
            $sprjid = $result->sub_prj ? $result->sub_prj : '';
            $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
            $dtlstable = "fin_payreq_aprvl_msg"; // history table name
            $dtlsrefidcol = "payreqid"; // history table foreign key
            $getfield_id = "stat_msg_by"; // history table approval id store feild
            $dtlsstatuscol = "payreq_status"; // history table approval status
            $tblid = "id"; // primary key of main table
            $refid = $result->pay_request_id;
            $stageColumnHistory = "reqaprvstg";
            $orgn_id = $result->organisation_id;
            $group_id_nm = "group_id";
            $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
            $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
            $main_table_nm = "fin_all_pay_request";
            $main_table_stat_nm = "payreq_status";
            $main_table_stg_nm = "current_aprvl_stage";
            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
            } else {
                if ($bankstat == '0' && $stat == '1') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                } elseif ($bankstat == '2') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                } elseif ($bankstat == '3') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Babita Singh';
                } elseif ($bankstat == '1') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Approved';
                } elseif ($stat == '6' && $bankstat == '4') {
                    $message = '';
                    $bankdatat = 'Reject By First Stage Banking Approver';
                } elseif ($stat == '6' && $bankstat == '0') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = '';
                } elseif ($bankstat == '5') {
                    $message = '';
                    $bankdatat = 'Reject By Samarendra Sangram Singh';
                } elseif ($bankstat == '6') {
                    $message = '';
                    $bankdatat = 'Reject By Babita Singh';
                } elseif ($bankstat == '6') {
                    $message = '';
                    $bankdatat = 'Reject By Babita Singh';
                } elseif ($bankstat == '0' && $stat == '3') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                } elseif ($bankstat == '0' && $stat == '4') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                }

                $data = $message . "(" . $bankdatat . ")";
            }
            $data1 = array($i, $organ_name, $result->rnt_rqst_num.'('.$pr_num.')', $result->fullname, $prjname, $subprjname, $bussinessname, $cre_to, date($datefomat, strtotime($result->payreqdt)), $currency . " " . $result->rate, $status, $data);

            $approver_array = getApprover_delay($con, 'fin_payreq_aprvl_msg', 'payreqid', 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $result->pay_request_id);
            $approvalData = getApprovalCsvData($approver_array, $maxApprover);
            $row_data = array_merge($data1, $approvalData);
            fputcsv($file, $row_data);
            $i++;
        }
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



