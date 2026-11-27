<?php
require_once('../../auth.php');
require_once('../../config.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include('../../approvalmatrixfunction.php');
include('payfunction.php');

include('../commonFunctReflctLedger.php');

if (session_id() == "") {
      session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if ($_POST['page']) {
      if ($_POST['page'] > 1) {
            $start = (($_POST['page'] - 1) * $limit);
            $page = $_POST['page'];
      } else {
            $start = 0;
      }
} else if (isset($_SESSION['pgNum'])) {
      if ($_POST['start'] == 0) {
            $start = 0;
      } else {
            $start = (($_SESSION['pgNum'] - 1) * $limit);
            $page = $_SESSION['pgNum'];
      }
} else {
      $start = 0;
}
$response = array();
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$payreqfor = $_POST['payreqfor'];
$crid = $_POST['crid'];
$h_nme = $_POST['headname'];
$cr_otheName = $_POST['cr_otheName'];
$_SESSION['maxRow'] = $limit;
$_SESSION['pgNum'] = $page;
$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output2 = "";
$output3 = "";
$datefomat = getdateformat($con); //D-M-Y


if ($pageName == "all" || $pageName == "unassigned") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            $stageColumnHistory = "reqaprvstg";
            $dtlstable = "fin_payreq_aprvl_msg";
            $maxStage=getmaxStage($con,$dtlstable,$stageColumnHistory);  //   23/09/2026 sailesh
            while ($result = mysqli_fetch_object($statement)) {
                  $stat = $result->payreq_status;
                  $bankstat = $result->rnt_bank_payment_sts;
                  $requestfor = $result->payreqfor;
                  
                  $reflectLedger = getBobPendingPayments($result->payreqfor, $con,$payentid = ''); //-- Reflect in Ledger
                  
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
                  $prjname = $fthtrns->pname;
                  $organisation_id = $result->organisation_id;
                  $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                  $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                  if($bussinesdet !=''){
                        $bussinessname = $bussinesdet;   
                  }else{
                        $bussinessname = 'Not Available';
                  }
                  $ordernumber = 'Not Available';
                  $subprjname = 'Not Available';
                  $org_data = getDtls($con, 'org_id', 'fin_payment_request_rent', 'payreq_id', $result->payreq_id);
                  $organ_name = !empty($org_data) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $org_data): 'Not Available';
                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  }
                   if($result->emergency_pay == '1'){
                        $output .= '<tr class="emgncy">';
                  }else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
                        $output .= '<tr class="bg-org">';
                  }else{
                        $output .= '<tr class="">';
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
            if ($bankstat == '1' && $stat == '1'){
                $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                $bdatet = mysqli_fetch_object($btdate);
                $approveTime = $bdatet->created_on;
                $newapproveTime = date('h:i A', strtotime($approveTime));
                $newdate = date($datefomat, strtotime($approveTime));
                $blastapprovedate = $newdate." ".$newapproveTime;
            }else if ($bankstat == '1' && $result->rent_payment_status == '2'){
                $blastapprovedate = 'Online payment';
            }else{
                $blastapprovedate ='Not Available';
            }
            
            $output .= '<td>' . $i . '</td>';
            $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $result->rnt_rqst_num . '<br><span style="color:red">('.$pr_num.')</span></td>
            <td>' . date($datefomat, strtotime($result->payreqdt)) . '</td>
            <td>' . $currency . " " . $result->rate . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
                $output .= '<td class="text-center">';
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              }elseif ($stat != '1' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: Red';
                  $status = $status;
              }elseif ($stat == '1' && $bankstat == '0') {
                  
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: green';
                  $status = $status ."<br><br>". " First Stage Banking approval pending"."</b>";
              } elseif ($stat != '0' && $bankstat != '0') {
                  if ($bankstat == '2') {
                        $status = 'Second Stage Banking Approval Pending';
                  }elseif ($bankstat == '3') {
                        $status = 'Third Stage Banking Approval Pending';
                  }elseif ($bankstat == '1') {
                        $status = 'Banking Approval Approved';
                  } elseif ($stat == '6' && $bankstat == '4') {
                        $status = 'Reject By First Stage Banking Approver';
                  }elseif ($bankstat == '5') {
                        $status = 'Reject By Second Stage Banking Approver';
                  }elseif ($bankstat == '6') {
                        $status = 'Reject By Third Stage Banking Approver';
                  }
                  $color = 'color: blue';
              }
                $output .= '<span style="' . $color . '">' . $status . '</span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                $orgn_id = $result->organisation_id;
                $group_id_nm = "group_id";
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                $main_table_nm = "fin_all_pay_request";
                $main_table_stat_nm = "payreq_status";
                $main_table_stg_nm = "current_aprvl_stage";
                
                $approver_array = getApprover_delay($con,$dtlstable,$dtlsrefidcol,$dtlsstatuscol,$stageColumnHistory,$getfield_id,'created_on',$refid); //   23/09/2026  sailesh

                  if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        $color = 'color:Red';
                  } else {
                       if($result->rent_payment_status == '2'){
                         $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                         $bankdatat = 'Online Paid';
                         
                       }elseif ($bankstat == '0' && $stat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                        }elseif ($bankstat == '2') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }elseif ($bankstat == '3') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Babita Singh';
                        }elseif ($bankstat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Approved';
                        }elseif ($stat == '6' && $bankstat == '4') {
                              $message = '';
                              $bankdatat = 'Reject By First Stage Banking Approver';
                        }elseif ($stat == '6' && $bankstat == '0') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = '';
                        }elseif ($bankstat == '5') {
                              $message = '';
                              $bankdatat = 'Reject By Samarendra Sangram Singh';
                        }elseif ($bankstat == '6') {
                              $message = '';
                              $bankdatat = 'Reject By Babita Singh';
                        }elseif ($bankstat == '0' && $stat == '3') {
                            $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                            $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }elseif ($bankstat == '0' && $stat == '4') {
                            $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                            $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }

                      $data = $message ."<br><br><b>". $bankdatat."</b>";
                      $color = 'color:Green';
                }
                $output .= '<span style="' . $color . '"><b>' . $data .'</b></span>';
                $output .= '</td>';
                
                $output .= '<td >';
                $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '".$result->rnt_rqst_num."'");
                $getbank = mysqli_fetch_object($msgqr1);
                $totalCount = $getbank->total;
                if ($totalCount > 0) {
                    if($getbank->pay_approval_stat == '3'){
                       $status = 'payment Reject (Not Assigned)';
                    }else if($getbank->pay_approval_stat == '2'){
                        $status = 'payment completed (Assigned)';
                    }else if($getbank->pay_approval_stat == '6'){
                        $status = 'payment Reject (Not Assigned)';
                    }else{
                        $status = 'payment in process';
                    }
                  //$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                } else {
                    $status = 'Not At Assigned';
                }
                $online_qry = mysqli_query($con, "SELECT * FROM fin_online_payment_details WHERE request_num = '$result->reqid' AND request_for = 'Rent'");
                $result_online_qry = mysqli_fetch_object($online_qry);
                if($result->rent_payment_status == '2' && $result->payreq_status =='1'){
                    $output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color:Green;font-weight:800px;"><b>'.$status.' </b></span>';
                }elseif($totalCount > 0){
                    $output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color:Blue;font-weight:800px;"><b>'.$status.' </b></span>';
                }else{
                    $output .= '<span style="color: blue;"><b>Not Yet Started </b></span>';
                }
                  $output .= '</td>';
                  //   23/09/2026 start sailesh — Reflect in Ledger, then delay columns, then Operations
                  $output .= '<td>' . $reflectLedger . '</td>';
                  $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                  //   23/09/2026 end sailesh
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/NewrentPayment/rentpayreq_view.php?prv=lst2&id=' . $result->reqid . '&rnt_id=' .htmlspecialchars($result->rnt_id) . '" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()" style="text-decoration:none;" ><b>View</b></a>';
                  $output .= '</td>
    </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="13"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
}else if ($pageName == "p_assigned") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            $stageColumnHistory = "reqaprvstg";
            $dtlstable = "fin_payreq_aprvl_msg";
            $maxStage = getmaxStage($con, $dtlstable, $stageColumnHistory);
            while ($result = mysqli_fetch_object($statement)) {
                  $stat = $result->payreq_status;
                  $bankstat = $result->rnt_bank_payment_sts;
                  $requestfor = $result->payreqfor;
                  
                  $reflectLedger = getBobPendingPayments($result->payreqfor, $con); //-- Reflect in Ledger
                  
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
                  $prjname = $fthtrns->pname;
                  $organisation_id = $result->organisation_id;
                  $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                  $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                  if($bussinesdet !=''){
                        $bussinessname = $bussinesdet;   
                  }else{
                        $bussinessname = 'Not Available';
                  }
                  $ordernumber = 'Not Available';
                  $subprjname = 'Not Available';
                  $org_data = getDtls($con, 'org_id', 'fin_payment_request_rent', 'payreq_id', $result->payreq_id);
                  $organ_name = !empty($org_data) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $org_data): 'Not Available';
                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  }
                   if($result->emergency_pay == '1'){
                        $output .= '<tr class="emgncy">';
                  }else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
                        $output .= '<tr class="bg-org">';
                  }else{
                        $output .= '<tr class="">';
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
            if ($bankstat == '1' && $stat == '1'){
                $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                $bdatet = mysqli_fetch_object($btdate);
                $approveTime = $bdatet->created_on;
                $newapproveTime = date('h:i A', strtotime($approveTime));
                $newdate = date($datefomat, strtotime($approveTime));
                $blastapprovedate = $newdate." ".$newapproveTime;
            }else if ($bankstat == '1' && $result->rent_payment_status == '2'){
                $blastapprovedate = 'Online payment';
            }else{
                $blastapprovedate ='Not Available';
            }
            $output .= '<td>' . $i . '</td>';
            $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $result->rnt_rqst_num . '<br><span style="color:red">('.$pr_num.')</span></td>
            <td>' . date($datefomat, strtotime($result->payreqdt)) . '</td>
            <td>' . $currency . " " . $result->rate . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
                $output .= '<td class="text-center">';
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              }elseif ($stat != '1' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: Red';
                  $status = $status;
              }elseif ($stat == '1' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: green';
                  $status = $status;
              }
                $output .= '<span style="' . $color . '">' . $status . '</span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                $orgn_id = $result->organisation_id;
                $group_id_nm = "group_id";
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                $main_table_nm = "fin_all_pay_request";
                $main_table_stat_nm = "payreq_status";
                $main_table_stg_nm = "current_aprvl_stage";
                $approver_array = getApprover_delay($con,$dtlstable,$dtlsrefidcol,$dtlsstatuscol,$stageColumnHistory,$getfield_id,'created_on',$refid);
                  if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                        $color = 'color:Red';
                  } else {
                        if($result->rent_payment_status == '2'){
                         $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                         $bankdatat = 'Online Paid';
                         
                       }elseif ($bankstat == '0' && $stat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                        }elseif ($bankstat == '2') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }elseif ($bankstat == '3') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Pending by Babita Singh';
                        }elseif ($bankstat == '1') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = 'Banking Approval Approved';
                        }elseif ($stat == '6' && $bankstat == '4') {
                              $message = '';
                              $bankdatat = 'Reject By First Stage Banking Approver';
                        }elseif ($stat == '6' && $bankstat == '0') {
                              $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                              $bankdatat = '';
                        }elseif ($bankstat == '5') {
                              $message = '';
                              $bankdatat = 'Reject By Samarendra Sangram Singh';
                        }elseif ($bankstat == '6') {
                              $message = '';
                              $bankdatat = 'Reject By Babita Singh';
                        }elseif ($bankstat == '6') {
                              $message = '';
                              $bankdatat = 'Reject By Babita Singh';
                        }elseif ($bankstat == '0' && $stat == '3') {
                            $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                            $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }elseif ($bankstat == '0' && $stat == '4') {
                            $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                            $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                        }

                      $data = $message;
                      $color = 'color:Green';
                }
                $output .= '<span style="' . $color . '"><b>' . $data .'</b></span>';
                $output .= '</td>';
                
                
                $output .= '<td>';
                $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '".$result->rnt_rqst_num."'");
                $getbank = mysqli_fetch_object($msgqr1);
                $totalCount = $getbank->total;
                if ($totalCount > 0) {
                    if($getbank->pay_approval_stat == '3'){
                       $status = 'payment Reject (Not Assigned)';
                    }else if($getbank->pay_approval_stat == '2'){
                        $status = 'payment completed (Assigned)';
                    }else if($getbank->pay_approval_stat == '6'){
                        $status = 'payment Reject (Not Assigned)';
                    }else{
                        $status = 'payment in process';
                    }
                  //$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                } else {
                    $status = 'Not At Assigned';
                }
                $online_qry = mysqli_query($con, "SELECT * FROM fin_online_payment_details WHERE request_num = '$result->reqid' AND request_for = 'Rent'");
                $result_online_qry = mysqli_fetch_object($online_qry);
                if($result->rent_payment_status == '2' && $result->payreq_status =='1'){
                    $output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color:Green;font-weight:800px;"><b>'.$status.' </b></span>';
                }elseif($totalCount > 0){
                    $output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color:Blue;font-weight:800px;"><b>'.$status.' </b></span>';
                }else{
                    $output .= '<span style="color: blue;"><b>Not Yet Started </b></span>';
                }
                $output .= '</td>';
                  $output .= '<td> ' . $reflectLedger. ' </td>';
                  $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/NewrentPayment/rentpayreq_view.php?prv=lst2&id=' . $result->reqid . '&rnt_id=' .htmlspecialchars($result->rnt_id) . '" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>';
                  $output .= '</td>
    </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "apprv") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
            $stageColumnHistory = "reqaprvstg";
            $dtlstable = "fin_payreq_aprvl_msg";
            $maxStage = getmaxStage($con, $dtlstable, $stageColumnHistory);
            while ($result = mysqli_fetch_object($statement)) {

                  $stat = $result->payreq_status;
                  $bankstat = $result->rnt_bank_payment_sts;
                  $requestfor = $result->payreqfor;
                  
                  $reflectLedger = getBobPendingPayments($result->payreqfor, $con); //-- Reflect in Ledger
                  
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
                  $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $result->client);
                  $ownerdet = mysqli_fetch_object($ownerdetaisl);
                  $cre_to = $ownerdet->companynm;
                  $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($rentprtqr);
                  $prjname = $fthtrns->pname;
                  $organisation_id = $result->organisation_id;
                  $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                  $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                  if($bussinesdet !=''){
                  $bussinessname = $bussinesdet;   
                  }else{
                        $bussinessname = 'Not Available';
                  }
                  $ordernumber = 'Not Available';
                  $org_data = getDtls($con, 'org_id', 'fin_payment_request_rent', 'payreq_id', $result->payreq_id);
                  $organ_name = !empty($org_data) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $org_data): 'Not Available';
                  
                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  }


                  if($result->emergency_pay == '1'){
                        $output .= '<tr class="emgncy">';
                  }else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
                        $output .= '<tr class="bg-org">';
                  }else{
                        $output .= '<tr class="">';
                  }
                  $subprjname = 'Not Available';
                if ($stat == '1'){
                    $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                            $datet = mysqli_fetch_object($ltdate);
                            $approveTime = $datet->created_on;
    	                    $newapproveTime = date('h:i A', strtotime($approveTime));
    	                    $newdate = date('Y:m:d', strtotime($approveTime));
                            $lastapprovedate = $newdate." ".$newapproveTime;
                }else{
                    $lastapprovedate ='Not Available';
                }
                if ($bankstat == '1' && $stat == '1'){
                    $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                    $bdatet = mysqli_fetch_object($btdate);
                    $approveTime = $bdatet->created_on;
                    $newapproveTime = date('h:i A', strtotime($approveTime));
                    $newdate = date('Y:m:d', strtotime($approveTime));
                    $blastapprovedate = $newdate." ".$newapproveTime;
                }else if ($bankstat == '1' && $result->rent_payment_status == '2'){
                    $blastapprovedate = 'Online payment';
                }else{
                    $blastapprovedate ='Not Available';
                }
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $result->rnt_rqst_num . '<br><span style="color:red">('.$pr_num.')</span></td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->rate . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
            
                $output .= '<td class="text-center">';
            //     if ($stat == '0') {
            //           $status = 'Request Raised';
            //           $color = 'color: Orange';
            //     } else {
            //           $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
            //           $color = 'color: blue';
            //     }
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              } elseif ($stat != '0' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: blue';
                  $status = $status ."<br><br>". " First Stage Banking approval pending";
              } elseif ($stat != '0' && $bankstat != '0') {
                  if ($bankstat == '2') {
                        $status = 'Banking Approval Pending by Samarendra Sangram Singh ';
                  }elseif ($bankstat == '3') {
                        $status = 'Banking Approval Pending by Babita Singh';
                  }elseif ($bankstat == '1') {
                        $status = 'Banking Approval Approved';
                  } elseif ($stat == '6' && $bankstat == '4') {
                        $status = 'Reject By First Stage Banking Approver';
                  }elseif ($bankstat == '5') {
                        $status = 'Reject By Second Approver';
                  }elseif ($bankstat == '6') {
                        $status = 'Reject By Third Approver';
                  }
                  $color = 'color: blue';
              }
                $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                $orgn_id = $result->organisation_id;
                $group_id_nm = "group_id";
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                $main_table_nm = "fin_all_pay_request";
                $main_table_stat_nm = "payreq_status";
                $main_table_stg_nm = "current_aprvl_stage";
                $approver_array = getApprover_delay($con,$dtlstable,$dtlsrefidcol,$dtlsstatuscol,$stageColumnHistory,$getfield_id,'created_on',$refid);
                if ($stat == 0 || $stat == 2) {
                  $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                  $color = 'color:#1647d2';
              } else {
                      if($result->rent_payment_status == '2'){
                         $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                         $bankdatat = 'Online Paid';
                         
                       }elseif ($bankstat == '0' && $stat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                       $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                    }elseif ($bankstat == '2') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                    }elseif ($bankstat == '3') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Babita Singh';
                    }elseif ($bankstat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Approved';
                    }elseif ($stat == '6' && $bankstat == '4') {
                          $message = '';
                          $bankdatat = 'Reject By First Stage Banking Approver';
                    }elseif ($stat == '6' && $bankstat == '0') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = '';
                    }elseif ($bankstat == '5') {
                          $message = '';
                          $bankdatat = 'Reject By Samarendra Sangram Singh';
                    }elseif ($bankstat == '6') {
                          $message = '';
                          $bankdatat = 'Reject By Babita Singh';
                    }
                  $data = $message ."<br><br><b>". $bankdatat."</b>";
                  $color = 'color:Green';
            }
                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                $output .= '</td>';
                $output .= '<td>';
                $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '".$result->rnt_rqst_num."'");
                $getbank = mysqli_fetch_object($msgqr1);
                $totalCount = $getbank->total;
                if ($totalCount > 0) {
                    if($getbank->pay_approval_stat == '3'){
                       $status = 'payment Reject (Not Assigned)';
                    }else if($getbank->pay_approval_stat == '2'){
                        $status = 'payment completed (Assigned)';
                    }else if($getbank->pay_approval_stat == '6'){
                        $status = 'payment Reject (Not Assigned)';
                    }else{
                        $status = 'payment in process';
                    }
                  //$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                } else {
                    $status = 'Not At Assigned';
                }
                $online_qry = mysqli_query($con, "SELECT * FROM fin_online_payment_details WHERE request_num = '$result->reqid' AND request_for = 'Rent'");
                $result_online_qry = mysqli_fetch_object($online_qry);
                if($result->rent_payment_status == '2' && $result->payreq_status =='1'){
                    $output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color:Green;font-weight:800px;"><b>'.$status.' </b></span>';
                }elseif($totalCount > 0){
                    $output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color:Blue;font-weight:800px;"><b>'.$status.' </b></span>';
                }else{
                    $output .= '<span style="color: blue;"><b>Not Yet Started </b></span>';
                }
                $output .= '</td>';
                  $output .= '<td> ' . $reflectLedger. ' </td>';
                  $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/NewrentPayment/rentpayreq_view.php?prv=lst2&id=' . $result->reqid . '&rnt_id=' .htmlspecialchars($result->rnt_id) . '" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()" style="text-decoration:none;" ><b>View</b></a>';
                  $output .= '</td>
         </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
} else if ($pageName == "reject") {
      $url = "finance/payment/mngpayrequest.php";
      $menuid = getMenuById($con, $url);
      if ($total_data > 0) {
            $i = $start + 1;
                        $stageColumnHistory = "reqaprvstg";
            $dtlstable = "fin_payreq_aprvl_msg";
            $maxStage = getmaxStage($con, $dtlstable, $stageColumnHistory); // 23/09/2026 start sailesh
            while ($result = mysqli_fetch_object($statement)) {

                  $stat = $result->payreq_status;
                  $bankstat = $result->rnt_bank_payment_sts;
                  $requestfor = $result->payreqfor;
                  
                  $reflectLedger = getBobPendingPayments($result->payreqfor, $con); //-- Reflect in Ledger 
                  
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
                  $ownerdetaisl = mysqli_query($con, "SELECT * FROM `prj_creditor` WHERE id = " . $result->client);
                  $ownerdet = mysqli_fetch_object($ownerdetaisl);
                  $cre_to = $ownerdet->companynm;
                  $rentprtqr = mysqli_query($con, "SELECT x.*, z.pname, a.spname FROM `fin_payment_request_rent_details` x, `prj_project` z, `prj_subproject` a, `prj_sub_bms` b WHERE  x.`p_id`= z.`id` AND x.`sp_id`= a.`id` AND x.`payreq_id`='$result->pay_request_id'");
                  $fthtrns = mysqli_fetch_object($rentprtqr);
                  $prjname = $fthtrns->pname;
                  $organisation_id = $result->organisation_id;
                  $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                  $bussinessid = getDtls($con, 'bsnsunit_id', 'module_prj_assignment', 'prj_id', $fthtrns->p_id);
                  $bussinesdet = getDtls($con, 'unit_name', 'module_bsns_unit', 'id', $bussinessid);
                  if($bussinesdet !=''){
                        $bussinessname = $bussinesdet;   
                  }else{
                        $bussinessname = 'Not Available';
                  }
                  $ordernumber = 'Not Available';
                  $subprjname = 'Not Available';
                  $org_data = getDtls($con, 'org_id', 'fin_payment_request_rent', 'payreq_id', $result->payreq_id);
                  $organ_name = !empty($org_data) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $org_data): 'Not Available';
                  if ($result->is_multiple_prnum == 0) {
                        $pr_num = $result->pr_num;
                  } else {
                        $prnums = explode('#', $result->pr_num);
                        $pr_num =  $prnums[0] . ' - ' . end($prnums);
                  }


                  if($result->emergency_pay == '1'){
                        $output .= '<tr class="emgncy">';
                  }else if ($result->payreqfor == "Others" && $result->emergency_pay != '1') {
                        $output .= '<tr class="bg-org">';
                  }else{
                        $output .= '<tr class="">';
                  }
                  
                if ($stat == '1'){
                    $ltdate = mysqli_query($con, "SELECT x.created_on FROM `fin_payreq_aprvl_msg` x  WHERE x.`payreqid` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                            $datet = mysqli_fetch_object($ltdate);
                            $approveTime = $datet->created_on;
    	                    $newapproveTime = date('h:i A', strtotime($approveTime));
    	                    $newdate = date('Y:m:d', strtotime($approveTime));
                            $lastapprovedate = $newdate." ".$newapproveTime;
                }else{
                    $lastapprovedate ='Not Available';
                }
                if ($bankstat == '1' && $stat == '1'){
                    $btdate = mysqli_query($con, "SELECT x.created_on FROM `fin_all_payment_finapprv` x  WHERE x.`payreq_id` = '".$result->pay_request_id."' ORDER BY x.ID DESC LIMIT 1");
                    $bdatet = mysqli_fetch_object($btdate);
                    $approveTime = $bdatet->created_on;
                    $newapproveTime = date('h:i A', strtotime($approveTime));
                    $newdate = date('Y:m:d', strtotime($approveTime));
                    $blastapprovedate = $newdate." ".$newapproveTime;
                }else if ($bankstat == '1' && $result->rent_payment_status == '2'){
                    $blastapprovedate = 'Online payment';
                }else{
                    $blastapprovedate ='Not Available';
                }
                  $output .= '<td>' . $i . '</td>';
                  $output .= '<td >' . $organ_name . '</td>
            <td>' . $result->payreqfor . '</td>
            <td>' . $result->rnt_rqst_num . '<br><span style="color:red">('.$pr_num.')</span></td>
            <td>' . $result->payreqdt . '</td>
            <td>' . $currency . " " . $result->rate . '</td>
            <td>' . $result->fullname . '</td>
            <td>' . $cre_to . '</td>
            <td>' . $prjname . '</td>
            <td>' . $subprjname . '</td>
            <td>' . $bussinessname . '</td>
            <td>' . $ordernumber . '</td><td>' . $lastapprovedate . '</td><td>' . $blastapprovedate . '</td>';
            
                $output .= '<td class="text-center">';
            //     if ($stat == '0') {
            //           $status = 'Request Raised';
            //           $color = 'color: Orange';
            //     } else {
            //           $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
            //           $color = 'color: blue';
            //     }
            if ($stat == '0' && $bankstat == '0') {
                  $status = 'Request Raised';
                  $color = 'color: Orange';
              } elseif ($stat != '0' && $bankstat == '0') {
                  $status = getstatus($con, 'fin_payreq_aprvl_msg', 'allpayreqid', $result->id, 'stage_remark', 'payreq_status');
                  $color = 'color: blue';
                  $status = $status ."<br><br>". " First Stage Banking approval pending";
              } elseif ($stat != '0' && $bankstat != '0') {
                  if ($bankstat == '2') {
                        $status = 'Banking Approval Pending by Samarendra Sangram Singh ';
                  }elseif ($bankstat == '3') {
                        $status = 'Banking Approval Pending by Babita Singh';
                  }elseif ($bankstat == '1') {
                        $status = 'Banking Approval Approved';
                  } elseif ($stat == '6' && $bankstat == '4') {
                        $status = 'Reject By First Stage Banking Approver';
                  }elseif ($bankstat == '5') {
                        $status = 'Reject By Second Approver';
                  }elseif ($bankstat == '6') {
                        $status = 'Reject By Third Approver';
                  }
                  $color = 'color: blue';
              }
                $output .= '<span style="' . $color . '"><b>' . $status . '</b></span>';
                $output .= '</td>';

                $output .= '<td >';
                $empid = $result->created_by;
                $url = 'finance/Pending_apvl_payReq/Rent_pending_apvl/Rent_payRequest.php';
                $menuid = getMenuById($con, $url);
                $deptid = getdeptid($con, $empid);
                $stage_no = $result->current_aprvl_stage;
                $prjid = $result->project_id ? $result->project_id : '';
                $sprjid = $result->sub_prj ? $result->sub_prj : '';
                $request_amount = $result->payreq_amt ? $result->payreq_amt : '';
                $dtlstable = "fin_payreq_aprvl_msg";// history table name
                $dtlsrefidcol = "payreqid";// history table foreign key
                $getfield_id ="stat_msg_by";// history table approval id store feild
                $dtlsstatuscol = "payreq_status";// history table approval status
                $tblid = "id";// primary key of main table
                $refid = $result->pay_request_id;
                $stageColumnHistory = "reqaprvstg";
                $orgn_id = $result->organisation_id;
                $group_id_nm = "group_id";
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getDbResult($con, $group_id_nm, $dtlstable, $where);
                $main_table_nm = "fin_all_pay_request";
                $main_table_stat_nm = "payreq_status";
                $main_table_stg_nm = "current_aprvl_stage";
                $approver_array = getApprover_delay($con,$dtlstable,$dtlsrefidcol,$dtlsstatuscol,$stageColumnHistory,$getfield_id,'created_on',$refid); // 23/09/2026 start sailesh
                if ($stat == 0 || $stat == 2) {
                  //$data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                  $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id, $group_id_nm, $group_id, $main_table_nm, $main_table_stat_nm, $main_table_stg_nm);
                  $color = 'color:#1647d2';
              } else {
                    if ($bankstat == '0' && $stat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                       $bankdatat = 'Banking Approval Pending by Rohit Mallik,Vishwajeet Kumar,Umesh Chandra Rout,Rahul Sharma';
                    }elseif ($bankstat == '2') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Samarendra Sangram Singh';
                    }elseif ($bankstat == '3') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Pending by Babita Singh';
                    }elseif ($bankstat == '1') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = 'Banking Approval Approved';
                    }elseif ($stat == '6' && $bankstat == '4') {
                          $message = '';
                          $bankdatat = 'Reject By First Stage Banking Approver';
                    }elseif ($stat == '6' && $bankstat == '0') {
                          $message = statuswithother($con, 'fin_payreq_aprvl_msg', 'payreqid', $result->pay_request_id, $stat, 'stat_msg_by');
                          $bankdatat = '';
                    }elseif ($bankstat == '5') {
                          $message = '';
                          $bankdatat = 'Reject By Samarendra Sangram Singh';
                    }elseif ($bankstat == '6') {
                          $message = '';
                          $bankdatat = 'Reject By Babita Singh';
                    }
                  $data = $message ."<br><br><b>". $bankdatat."</b>";
                  $color = 'color:Green';
            }
                $output .= '<span style="' . $color . '"><b>' . $data . '</b></span>';
                $output .= '</td>';
                $output .= '<td>';
                $msgqr1 = mysqli_query($con, "SELECT COUNT(*) AS total,`pay_approval_stat` FROM `fin_payment_entry` WHERE `preqnum` = '".$result->rnt_rqst_num."'");
                $getbank = mysqli_fetch_object($msgqr1);
                $totalCount = $getbank->total;
                if ($totalCount > 0) {
                    if($getbank->pay_approval_stat == '3'){
                       $status = 'payment Reject (Not Assigned)';
                    }else if($getbank->pay_approval_stat == '2'){
                        $status = 'payment completed (Assigned)';
                    }else if($getbank->pay_approval_stat == '6'){
                        $status = 'payment Reject (Not Assigned)';
                    }else{
                        $status = 'payment in process';
                    }
                  //$status = ($getbank->pay_approval_stat == '2') ? 'payment completed (Assigned)' : 'payment in process';
                } else {
                    $status = 'Not At Assigned';
                }
                $online_qry = mysqli_query($con, "SELECT * FROM fin_online_payment_details WHERE request_num = '$result->reqid' AND request_for = 'Rent'");
                $result_online_qry = mysqli_fetch_object($online_qry);
                if($result->rent_payment_status == '2' && $result->payreq_status =='1'){
                    $output .= '<span style="color: Orange;"><b>Online</b></span></br><span style="color:Green;font-weight:800px;"><b>'.$status.' </b></span>';
                }elseif($totalCount > 0){
                    $output .= '<span style="color: Orange;"><b>Offline</b></span></br><span style="color:Blue;font-weight:800px;"><b>'.$status.' </b></span>';
                }else{
                    $output .= '<span style="color: blue;"><b>Not Yet Started </b></span>';
                }
                // 23/09/2026 start sailesh
                $output .= '</td>';
                  $output .= '<td> ' . $reflectLedger. ' </td>';
                  $output .= getApprover_delay_dynamic_td($approver_array, $maxStage);
                  $output .= '<td  style="vertical-align: middle;padding-left:5px;padding-right:0px">';
                  $output .= '<a href="' . SITE_URL . '/basic/finance/payment/NewrentPayment/rentpayreq_view.php?prv=lst2&id=' . $result->reqid . '&rnt_id=' .htmlspecialchars($result->rnt_id) . '" class="btn btn-primary btn-xs" onclick="storeCurrentPageURL()" style="text-decoration:none;" ><b>View</b></a>';
                  $output .= '</td>
    </tr>';
                  $i++;
            }
      }else{
            $output .= '<tr><td colspan="12"><p style="text-align:center;color:red"><i><b>No Data found </b></i></p></td></tr>';
      }
}
$end = $limit * $page;
$string = "Showing " . $start . " to " . $end . " of " . $total_data . " entries";

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">' . $string . '</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination">';

$total_links = ceil($total_data / $limit);
$previous_link = '';
$next_link = '';
$page_link = '';
if ($total_links > 4) {
      if ($page < 5) {
            for ($count = 1; $count <= 5; $count++) {
                  $page_array[] = $count;
            }
            $page_array[] = '...';
            $page_array[] = $total_links;
      } else {
            $end_limit = $total_links - 5;
            if ($page > $end_limit) {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $end_limit; $count <= $total_links; $count++) {
                        $page_array[] = $count;
                  }
            } else {
                  $page_array[] = 1;
                  $page_array[] = '...';
                  for ($count = $page - 1; $count <= $page + 1; $count++) {
                        $page_array[] = $count;
                  }
                  $page_array[] = '...';
                  $page_array[] = $total_links;
            }
      }
} else {
      for ($count = 1; $count <= $total_links; $count++) {
            $page_array[] = $count;
      }
}

for ($count = 0; $count < count($page_array ?? []); $count++) {
      if ($page == $page_array[$count]) {
            $page_link .= '
    <li class="page-item active">
      <a class="page-link" href="#" data-page="' . $page_array[$count] . '">' . $page_array[$count] . ' <span class="sr-only">(current)</span></a>
    </li>
    ';
            $previous_id = $page_array[$count] - 1;
            if ($previous_id > 0) {
                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $previous_id . '" onClick="navPage(' . $previous_id . ')">Previous</a></li>';
            } else {
                  $previous_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Previous</a>
      </li>
      ';
            }
            $next_id = $page_array[$count] + 1;
            if ($next_id >= $total_links) {
                  $next_link = '
      <li class="page-item disabled">
        <a class="page-link" href="#">Next</a>
      </li>
        ';
            } else {
                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $next_id . '" onClick="navPage(' . $next_id . ')">Next</a></li>';
            }
      } else {
            if ($page_array[$count] == '...') {
                  $page_link .= '
      <li class="page-item disabled">
          <a class="page-link" href="#">...</a>
      </li>
      ';
            } else {
                  $page_link .= '
      <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="' . $page_array[$count] . '" onClick="navPage(' . $page_array[$count] . ')">' . $page_array[$count] . '</a></li>
      ';
            }
      }
}

$output1 .= $previous_link . $page_link . $next_link;
$output1 .= '</ul>
        </nav>
    </div>
</div>';
$response["tbl"] = $output;
$response["creditors"] = $output2;
$response["Othercreditors"] = $output3;
if ($pageName == "PTI Apprv") {
      $response["pgHtml"] = '';
} else {
      $response["pgHtml"] = $output1;
}
echo json_encode($response);
