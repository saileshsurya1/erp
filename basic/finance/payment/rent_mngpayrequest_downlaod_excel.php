<?php
ob_start();
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
include('payfunction.php');
?>
<?php

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];

// Unique temp file per request (outside the web folder, so two users never overwrite each other)
$filename = 'RentExcel.csv'; // name the user sees on download
$tempfile = tempnam(sys_get_temp_dir(), 'rentcsv_');
$file = fopen($tempfile, 'w');
fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows €, £, ¥ correctly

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
fputcsv($file, $column_headers);
//   23-09-2026 end sailesh

$pageName = isset($_POST['pageName']) ? $_POST['pageName'] : '';
$query = isset($_POST['query']) ? $_POST['query'] : '';
$statement = mysqli_query($con, $query);
$total_data = $statement ? mysqli_num_rows($statement) : 0; // query failure no longer crashes on PHP 8
$datefomat = getdateformat($con); //D-M-Y

if ($pageName == "RentExcel") {
    if ($total_data > 0) {
        $i = 1;
        while ($result = mysqli_fetch_object($statement)) {
            $stat = $result->payreq_status;
            $bankstat = $result->rnt_bank_payment_sts;

            // Currency (default value so it never carries over from the previous row)
            $currency = $result->currency;
            if ($result->currency == '' || $result->currency == 'INR') {
                $currency = 'Rs';
            } else if ($result->currency == 'USD') {
                $currency = '$';
            } else if ($result->currency == 'EURO') {
                $currency = '€';
            } else if ($result->currency == 'GBP') {
                $currency = '£';
            } else if ($result->currency == 'CNY') {
                $currency = '¥';
            }

            // get creditor name (skipped when client is empty, so no SQL error / TypeError)
            $cre_to = '';
            $clientid = (int)$result->client;
            if ($clientid > 0) {
                $ownerdetaisl = mysqli_query($con, "SELECT companynm FROM `prj_creditor` WHERE id = " . $clientid);
                $ownerdet = $ownerdetaisl ? mysqli_fetch_object($ownerdetaisl) : null;
                if ($ownerdet) {
                    $cre_to = $ownerdet->companynm;
                }
            }

            $prjname = getDtls($con, 'pname', 'prj_project', 'id', $result->p_id);
            $organisation_id = $result->organisation_id;
            $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $result->p_id);
            $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
            if ($bussinesdet != '') {
                $bussinessname = $bussinesdet;
            } else {
                $bussinessname = 'Not Available';
            }
            $subprjname = !empty($result->sp_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $result->sp_id) : "Not Available";
            $organ_name = !empty($organisation_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $organisation_id) : 'Not Available';
            if ($result->is_multiple_prnum == 0) {
                $pr_num = $result->pr_num;
            } else {
                $prnums = explode('#', $result->pr_num);
                $pr_num = $prnums[0] . ' - ' . end($prnums);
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

            // Reset on every row so values never carry over from the previous row
            $data = '';
            $message = '';
            $bankdatat = '';

            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory);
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
                } elseif ($bankstat == '0' && $stat == '3') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                } elseif ($bankstat == '0' && $stat == '4') {
                    $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                    $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                }

                $data = $message . "(" . $bankdatat . ")";
            }

            $data1 = array($i, $organ_name, $result->rnt_rqst_num . '(' . $pr_num . ')', $result->fullname, $prjname, $subprjname, $bussinessname, $cre_to, date($datefomat, strtotime($result->payreqdt)), $currency . " " . $result->rate, $status, $data);

            // Approval columns
            $approver_array = getApprover_delay($con, 'fin_payreq_aprvl_msg', 'payreqid', 'payreq_status', 'reqaprvstg', 'stat_msg_by', 'created_on', $result->pay_request_id);
            $approvalData = getApprovalCsvData($approver_array, $maxApprover);
            $row_data = array_merge($data1, $approvalData);

            // Keep every row exactly as wide as the header row
            $row_data = array_slice(array_pad($row_data, count($column_headers), ''), 0, count($column_headers));

            // Stop Excel running a cell as a formula if it starts with = + - @
            foreach ($row_data as $k => $v) {
                if (is_string($v) && $v !== '' && strpos("=+-@", $v[0]) !== false) {
                    $row_data[$k] = "'" . $v;
                }
            }

            fputcsv($file, $row_data); // was $data1, which dropped the approval columns
            $i++;
        }
    }
}

fclose($file);


ob_end_clean();

header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($tempfile));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

readfile($tempfile);

unlink($tempfile);

exit;