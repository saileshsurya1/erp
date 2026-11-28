<?php
require_once('../../../config.php');
require_once('../../../workflownotif.php');
// Enable error reporting
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include('../../../approvalmatrixfunction.php');
include "clsOperatorPayment.php";

session_start();
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');



if (isset($_POST['stringDatas']) && !empty($_POST['stringDatas'])) {
    $jsonData = json_decode($_POST['stringDatas'], true);

    $rqstdate = $jsonData['request_date'];
    $rqstby = $jsonData['request_by'];
    $empcode = $jsonData['emp_code'];
    $orgn_id = $jsonData['orgn_id'];
    $projectid = $jsonData['project_id'];
    $subprojectid = $jsonData['subproject_id'];
    $states_id = $jsonData['states_id'];
    $districts_id = $jsonData['districts_id'];
    $blocks_id = $jsonData['blocks_id'];
    $grmps_id = $jsonData['grmps_id'];
    $noofmonth = $jsonData['totmonth'];
    // 11-10-2026 start by sailesh
    $fromdate = isset($jsonData['from_date']) ? mysqli_real_escape_string($con, trim($jsonData['from_date'])) : '';
    $todate = isset($jsonData['to_date']) ? mysqli_real_escape_string($con, trim($jsonData['to_date'])) : '';
    if (empty($rqstdate)) {
        $rqstdate = date('Y-m-d');
    } else {
        $rqstdate = date('Y-m-d', strtotime($rqstdate));
    }
    // 11-10-2026 end by sailesh
    $payment_year = (isset($jsonData['payment_year']) && $jsonData['payment_year'] !== '') ? intval($jsonData['payment_year']) : ((isset($jsonData['year']) && $jsonData['year'] !== '') ? intval($jsonData['year']) : null);
    $payment_month = (isset($jsonData['payment_month']) && $jsonData['payment_month'] !== '') ? mysqli_real_escape_string($con, trim($jsonData['payment_month'])) : null;
    $optr_msg = $jsonData['optr_msg'];
    $rqstamount = $jsonData['request_amount'];
    $reqbyid = $jsonData['reqbyid'];
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $totalopids = count($jsonData['opids']);
    $btnval = $jsonData['btnValue'];
    $eid = $jsonData['eid'];
    $multiple_prnum = $totalopids > 1 ? "1" : "0";

    if ($btnval == "ADD") {
        mysqli_query($con, "BEGIN");

        try {
            $masterqry = "INSERT INTO `fin_payment_request`(`payreqdt`, `reqbyid`, `reqby`, `empcode`, `payreqfor`, `created_on`, `status`)
            VALUES ('$rqstdate', '$reqbyid', '$rqstby', '$empcode', 'Operator', '$datetime', '1')";

            $insertmaster = mysqli_query($con, $masterqry);
            if ($insertmaster) {
                $last_id = mysqli_insert_id($con);
                # -------------Block Start for Creating Refference Number------------------
                $sql = mysqli_query($con, "SELECT * FROM prj_optr_payrqst ORDER BY id DESC LIMIT 1");
                $numrows = mysqli_num_rows($sql);
                if ($numrows == 0) {
                    $snmbr = 1;
                } else {
                    $sql1 = mysqli_query($con, "SELECT `rqstno` FROM prj_optr_payrqst ORDER BY id DESC LIMIT 1");
                    $rslt = mysqli_fetch_object($sql1);
                    $data = explode("/", $rslt->rqstno);
                    $opt2 = $data[1];
                    $lastno = filter_var($opt2, FILTER_SANITIZE_NUMBER_INT);
                    $snmbr = $lastno + 1;
                }
                # -------------Block End------------------
                # Block for Inserting data in `prj_optr_payrqst` Table
                $rnums = array();
                foreach ($jsonData['opids'] as $val) {
                    $opid = $val;
                    $prexpld = explode("#", $opid);
                    $op_id = $prexpld[0];
                    $op_amnt = $prexpld[1];
                    $op_acntno = $prexpld[2];
                    // 16-11-2026 start by sailesh
                    $totalamnt = (isset($prexpld[3]) && $prexpld[3] !== '') ? floatval($prexpld[3]) : ($noofmonth * $op_amnt);
                    $payment_type = (isset($prexpld[4]) && $prexpld[4] !== '') ? mysqli_real_escape_string($con, trim($prexpld[4])) : 'Full';
                    // 16-11-2026 end by sailesh
                    $op_reqnum = 'OP/PR' . $snmbr;
                    // 11-10-2026 start by sailesh
                    // 16-11-2026 start by sailesh
                    $subchildqry = "INSERT INTO `prj_optr_payrqst`(`pay_request_id`, `rqstno`, `rqst_date`, `rqstfor`, `operatorid`, `optr_acntno`, `noofmonth`, `optramount`, `payment_type`, `totalamnt`,`rqst_amount`, `rqst_by`, `creditor_name`, `projectid`, `subprojectid`,`states_id`,`districts_id`,`blocks_id`,`grmps_id`,`optr_msg`, `status`, `is_paid`,`month_paid`,`amount_paid`, `fromdate`, `todate`)
                                VALUES('$last_id', '$op_reqnum', '$rqstdate', 'Operator', '$op_id', '$op_acntno', '$noofmonth', '$op_amnt', '$payment_type', '$totalamnt',$rqstamount, '$rqstby', 'NA', '$projectid', '$subprojectid','$states_id','$districts_id','$blocks_id','$grmps_id','$optr_msg', '0', '0','0','0', '$fromdate', '$todate')";
                    // 16-11-2026 end by sailesh
                    // 11-10-2026 end by sailesh
    $payment_year = (isset($jsonData['payment_year']) && $jsonData['payment_year'] !== '') ? intval($jsonData['payment_year']) : ((isset($jsonData['year']) && $jsonData['year'] !== '') ? intval($jsonData['year']) : null);
    $payment_month = (isset($jsonData['payment_month']) && $jsonData['payment_month'] !== '') ? mysqli_real_escape_string($con, trim($jsonData['payment_month'])) : null;
                    $insertsubchild = mysqli_query($con, $subchildqry);
                    $rnums[] = $op_reqnum;
                    $snmbr++;
                }
                $all_op_reqno = implode('#', $rnums);
                if ($insertsubchild) {
                    $childqry = "INSERT INTO `fin_all_pay_request`(`pay_request_id`,`organisation_id`, `payreq_by_id`, `is_multiple_prnum`, `pr_num`, `payreq_dt`, 
                    `request_for`, `rqst_for_form_id`, `party_name`,`order_num`,`project_id`, `sub_prj`, `bms`, `payreq_amt`, `amt_range_id`, `amt_type`,`payreq_status`, `payment_status`,`current_aprvl_stage`,`status`)VALUES('$last_id','$orgn_id', '$reqbyid', '$multiple_prnum', '$all_op_reqno', '$rqstdate', 'Operator', '0', 'NA', 'NA', '$projectid' ,'$subprojectid', 'NA', '$rqstamount', '0', 'Credit', '0', '0', '0', '1')";
                    $insertchild = mysqli_query($con, $childqry);
                    if ($insertchild) {
                        $allpayreqid = mysqli_insert_id($con);
                        $msg_optr = "Operator No: $all_op_reqno Has Been Added Successfully.";
                        $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                    VALUES('$last_id', '$allpayreqid', '$msg_optr','0', 'Raised', '0', '$reqbyid', NOW(),'$ipaddress')";
                        $insertAprvl = mysqli_query($con, $insertAprvlQry);
                        if ($insertAprvl) {
                            $menuurl = "finance/Pending_apvl_payReq/Operator_payRequest.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $reqbyid;
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $rqstamount;
                            $project_id = $projectid;
                            $subproj_id = $subprojectid;
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $status_type = "Added";
                            $last_id = $last_id;
                            $notmsg = "Payment Request for Operator having Request Amount : Rs " . $rqstamount . " Raised By " . $rqstby . " is pending for 1st stage approval";
                            saveNotice($con, $last_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $reqamount, $notmsg, $employeeid, $empid, $datetime);
                        }
                    }
                }
            }
            mysqli_query($con, "COMMIT");
            echo "1";
        } catch (Exception $e) {
            mysqli_query($con, "ROLLBACK");
            echo "Failed: " . $e->getMessage();
        }
    } else if ($btnval == "UPDATE") {
        mysqli_query($con, "BEGIN");

        try {
            $update_id = $eid;
            $deleteqry1 = mysqli_query($con, "DELETE FROM `prj_optr_payrqst` WHERE `pay_request_id`='$update_id'");
            if ($deleteqry1) {
                # -------------Block Start for Creating Refference Number------------------
                $sql = mysqli_query($con, "SELECT * FROM prj_optr_payrqst ORDER BY id DESC LIMIT 1");
                $numrows = mysqli_num_rows($sql);
                if ($numrows == 0) {
                    $snmbr = 1;
                } else {
                    $sql1 = mysqli_query($con, "SELECT `rqstno` FROM prj_optr_payrqst ORDER BY id DESC LIMIT 1");
                    $rslt = mysqli_fetch_object($sql1);
                    $data = explode("/", $rslt->rqstno);
                    $opt2 = $data[1];
                    $lastno = filter_var($opt2, FILTER_SANITIZE_NUMBER_INT);
                    $snmbr = $lastno + 1;
                }
                # -------------Block End------------------
                # Block for Inserting data in `prj_optr_payrqst` Table
                $rnums = array();
                foreach ($jsonData['opids'] as $val) {
                    $opid = $val;
                    $prexpld = explode("#", $opid);
                    $op_id = $prexpld[0];
                    $op_amnt = $prexpld[1];
                    $op_acntno = $prexpld[2];
                    // 16-11-2026 start by sailesh
                    $totalamnt = (isset($prexpld[3]) && $prexpld[3] !== '') ? floatval($prexpld[3]) : ($noofmonth * $op_amnt);
                    $payment_type = (isset($prexpld[4]) && $prexpld[4] !== '') ? mysqli_real_escape_string($con, trim($prexpld[4])) : 'Full';
                    // 16-11-2026 end by sailesh
                    $op_reqnum = 'OP/PR' . $snmbr;
                    // 11-10-2026 start by sailesh
                    // 16-11-2026 start by sailesh
                    $subchildqry = "INSERT INTO `prj_optr_payrqst`(`pay_request_id`, `rqstno`, `rqst_date`, `rqstfor`, `operatorid`, `optr_acntno`, `noofmonth`, `optramount`, `payment_type`, `totalamnt`,`rqst_amount`, `rqst_by`, `creditor_name`, `projectid`, `subprojectid`,`states_id`,`districts_id`,`blocks_id`,`grmps_id`,`optr_msg`, `status`, `is_paid`,`month_paid`,`amount_paid`, `fromdate`, `todate`)
                            VALUES('$update_id', '$op_reqnum', '$rqstdate', 'Operator', '$op_id', '$op_acntno', '$noofmonth', '$op_amnt', '$payment_type', '$totalamnt',$rqstamount, '$rqstby', 'NA', '$projectid', '$subprojectid','$states_id','$districts_id','$blocks_id','$grmps_id','$optr_msg', '0', '0','0','0', '$fromdate', '$todate')";
                    // 16-11-2026 end by sailesh
                    // 11-10-2026 end by sailesh
    $payment_year = (isset($jsonData['payment_year']) && $jsonData['payment_year'] !== '') ? intval($jsonData['payment_year']) : ((isset($jsonData['year']) && $jsonData['year'] !== '') ? intval($jsonData['year']) : null);
    $payment_month = (isset($jsonData['payment_month']) && $jsonData['payment_month'] !== '') ? mysqli_real_escape_string($con, trim($jsonData['payment_month'])) : null;
                    $insertsubchild = mysqli_query($con, $subchildqry);
                    $rnums[] = $op_reqnum;
                    $snmbr++;
                }
                $all_op_reqno = implode('#', $rnums);
                if ($insertsubchild) {
                    $childqry = "UPDATE `fin_all_pay_request` SET `payreq_by_id` = '$reqbyid',`organisation_id` = '$orgn_id', `is_multiple_prnum` = '$multiple_prnum', `pr_num` = '$all_op_reqno', `payreq_dt` = '$rqstdate', `request_for` = 'Operator', `rqst_for_form_id` = '0', `party_name` = 'NA', `order_num` = 'NA',`project_id` = '$projectid', `sub_prj` = '$subprojectid', `bms` = 'NA', `payreq_amt` = '$rqstamount', `amt_range_id` = '0', `amt_type` = 'Credit', `payreq_status` = '0', `payment_status` = '0', `current_aprvl_stage` = '0', `status` = '1' WHERE `pay_request_id` = '$update_id'";
                    $insertchild = mysqli_query($con, $childqry);
                    if ($insertchild) {
                        $allpayreqid = mysqli_insert_id($con);
                        $msg_optr = "Operator No: $all_op_reqno Has Been Update Successfully.";
                        $insertAprvlQry = "INSERT INTO `fin_payreq_aprvl_msg`(`payreqid`, `allpayreqid`, `reqaprvlmsg`, `reqaprvstg`, `stage_remark`,`payreq_status`, `stat_msg_by`, `created_on`,`ipaddress`)
                VALUES('$update_id', '$allpayreqid', '$msg_optr','0', 'Update', '0', '$reqbyid', NOW(),'$ipaddress')";
                        $insertAprvl = mysqli_query($con, $insertAprvlQry);
                        if ($insertAprvl) {
                            $menuurl = "finance/Pending_apvl_payReq/Operator_payRequest.php";
                            $menuid = getMenuById($con, $menuurl);
                            $empid = $reqbyid;
                            $dept_id = getdeptid($con, $empid);
                            $stage_no = '0';
                            $status = '0';
                            $reqamount = $rqstamount;
                            $project_id = $projectid;
                            $subproj_id = $subprojectid;
                            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
                            $status_type = "Update";
                            $last_id = $update_id;
                            $notmsg = "Payment Request for Operator having Request Amount : Rs " . $rqstamount . " Update By " . $rqstby . " is pending for 1st stage approval";
                            saveNotice($con, $last_id, "Operator", '0', 'finance/payment/mngpayrequest.php', $reqamount, $notmsg, $employeeid, $empid, $datetime);
                        }
                    }
                }
                mysqli_query($con, "COMMIT");
                echo "1";
            }
        } catch (Exception $e) {
            mysqli_query($con, "ROLLBACK");
            echo "Failed: " . $e->getMessage();
        }
    }
}
