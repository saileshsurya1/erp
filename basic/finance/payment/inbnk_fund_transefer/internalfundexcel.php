<?php
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
?>
<?php
function getDtls($con, $scrchfld, $table, $tblcndtion, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'internalFundTransfer.csv';
$file = fopen($filename, 'w');

//==========rani start 23-09-2026 delay function 
$histrytable            = "internal_fund_aprvl_msg";
$history_action_by      = "stat_msg_by";
$history_refclmn_name   = "request_id";
$history_stage          = "reqaprvstg";
$history_approve_status = "req_status";

//================rani end  23-09-2026


$column_headers = array("SN", "Request No", "From Project", "From Sub Project", "From Organization", "From Type", "From Bank Name", "From Main Bank Name", "From Account Name", "From Account Number", "To Project", "To Sub Project", "To Organization", "To Type", "To Bank Name", "To Main Bank Name", "To Account Name", "To Account Number", "Transfer Amount", "Responsible Person", "Created By", "Creation Date","Payment Type", "Status", "Status Details");

//==========rani start 22-09-2026 delay function 
$maxApprover = getmaxapprover($con,$histrytable,$history_action_by,$history_refclmn_name,$history_approve_status,$history_stage);
$approvalHeading=getApprovalCsvHeaders($maxApprover);
$column_headers = array_merge($column_headers,$approvalHeading);
//================rani end  22-09-2026

fputcsv($file, $column_headers);
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$query = $_POST['query'];
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "InternalFundTransfer") {
    if ($total_data > 0) {
        $i = 1;
        //==========rani start 23-09-2026 delay function 
        $histrytable            = "internal_fund_aprvl_msg";
        $history_action_by      = "stat_msg_by";
        $history_refclmn_name   = "request_id";
        $history_stage          = "reqaprvstg";
        $history_approve_status = "req_status";

        //================rani end  23-09-2026
        
        while ($fetch = mysqli_fetch_object($statement)) {
            $from_acc_name_id= $fetch->from_acc_name_id;
            $to_acc_name_id  = $fetch->to_acc_name_id;
            $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
            $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';

            $from_project    = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
            $to_project      = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
            $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
            $to_subproject   = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
            $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
            $to_organ_name   = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
            $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
            $created_by      = !empty($fetch->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->created_by) : 'Not Available';
            //$from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
            //$to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $req_dts = date($datefomat, strtotime($dt));
            $stat = $fetch->approval_status;
            $bnk_stat = $fetch->banking_status;
            $empid = $fetch->created_by;

            //---Get From type and to type
            $accountTypes = [
                '1' => 'Bank',
                '2' => 'Working Capital',
            ];

            $defaultType = 'Not Available';

            $from_type = $accountTypes[$fetch->fromaccount_type] ?? $defaultType;
            $to_type   = $accountTypes[$fetch->toaccount_type] ?? $defaultType;
            
            // ==================== FROM DETAILS CHECK ====================
            if (empty($fetch->fromaccount_type) || $fetch->fromaccount_type == '0') {
                $from_bnk        = 'Not Available';
                $from_mainBnkNm  = 'Not Available';
                $from_bnk_acc    = 'Not Available';
            } else {
                //===== Get From Bank Name
                if ($fetch->fromaccount_type == '1') {
                    $from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
                } else if ($fetch->fromaccount_type == '2') {
                    $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->from_bank_name_id' LIMIT 1");
                    if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
                        $row = mysqli_fetch_object($sql_wc);
                        $from_bnk = $row->bnkname;
                    } else {
                        $from_bnk = 'Not Available';
                    }
                }

                //==== Get From main Bank name
                if ($fetch->fromaccount_type == '1') {
                    $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->from_bank_id'");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q); 
                        $from_mainBnkNm = $ftch_mnbnknm->bankname;
                    } else {
                        $mainBnkNm = "Not Available";
                    }
                } else if ($fetch->fromaccount_type == '2') {
                    $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x WHERE x.scndstg_apv='1' AND x.id ='$fetch->from_bank_id' ");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
                        $from_mainBnkNm = $ftch_mnbnknm->alies_name;
                    } else {
                        $from_mainBnkNm = "Not Available";
                    }
                }

                //==== Get From Account Name
                if ($fetch->fromaccount_type == '1') {
                    $from_bnk_acc = !empty($from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $from_acc_name_id) : 'Not Available';
                } else if ($fetch->fromaccount_type == '2') {
                    $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_acc_name_id' ");
                    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                        $row = mysqli_fetch_object($acno_sql); 
                        $from_bnk_acc = $row->alies_name;
                    }else {
                        $from_bnk_acc = "Not Available";
                    }
                }

                //==== Get To Account Name
                if ($fetch->toaccount_type == '1') {
                    $to_bnk_acc = !empty($to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';
                } else if ($fetch->toaccount_type == '2') {
                    $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_acc_name_id' ");
                    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                        $row = mysqli_fetch_object($acno_sql); 
                        $to_bnk_acc = $row->alies_name;
                    }else {
                        $to_bnk_acc = "Not Available";
                    }
                }
               
            }
            // ==================== TO DETAILS CHECK ====================
            if (empty($fetch->toaccount_type) || $fetch->toaccount_type == '0') {
                $to_bnk        = 'Not Available';
                $to_mainBnkNm  = 'Not Available';
                $to_bnk_acc    = 'Not Available';
            } else {
                //==== Get To Bank Name
                if ($fetch->toaccount_type == '1') {
                    $to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
                } else if ($fetch->toaccount_type == '2') {
                    $sql_wc = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND x.scndstg_apv='1' AND x.id = '$fetch->to_bank_name_id' LIMIT 1");
                    if ($sql_wc && mysqli_num_rows($sql_wc) > 0) {
                        $row = mysqli_fetch_object($sql_wc);
                        $to_bnk = $row->bnkname;
                    } else {
                        $to_bnk = 'Not Available';
                    }
                }

                //==== Get to main Bank name
                if ($fetch->toaccount_type == '1') {
                    $main_banknm_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$fetch->to_bank_id'");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q); 
                        $to_mainBnkNm = $ftch_mnbnknm->bankname;
                    } else {
                        $to_mainBnkNm = "Not Available";
                    }
                } else if ($fetch->toaccount_type == '2') {
                    $main_banknm_q = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$fetch->to_bank_id' ");
                    if ($main_banknm_q && mysqli_num_rows($main_banknm_q) > 0) {
                        $ftch_mnbnknm = mysqli_fetch_object($main_banknm_q);
                        $to_mainBnkNm = $ftch_mnbnknm->alies_name;
                    } else {
                        $to_mainBnkNm = "Not Available";
                    }
                }

                //==== Get To Account Name
                if ($fetch->toaccount_type == '1') {
                    $to_bnk_acc = !empty($to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $to_acc_name_id) : 'Not Available';
                } else if ($fetch->toaccount_type == '2') {
                    $acno_sql = mysqli_query($con, "SELECT x.id, x.alies_name FROM fin_work_capital x  WHERE x.scndstg_apv='1' AND x.id ='$to_acc_name_id' ");
                    if ($acno_sql && mysqli_num_rows($acno_sql) > 0) {
                        $row = mysqli_fetch_object($acno_sql); 
                        $to_bnk_acc = $row->alies_name;
                    }else {
                        $to_bnk_acc = "Not Available";
                    }
                }
            }
               
            //---From Account Name and to account name
            //$from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
            //$to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';

            if ($stat == '0') {
                $status = 'Request Raised';
                $color = 'color: Orange';
            } elseif ($stat == '6') {
                $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: red';
                $status = $status;
            } elseif ($stat != '1') {
                $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: purple';
                $status = $status;
            } elseif ($stat == '1') {
                $status = 'Approved';
                $color = 'color: green';
            }
            if($fetch->payment_type == '1'){
                $payment_type = 'Urgent';
            }else{
                $payment_type = 'Normal';
            }
            $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $fetch->current_aprvl_stage;
            $prjid = $fetch->from_project_id;
            $sprjid = $fetch->from_sub_project_id;
            $request_amount = $fetch->transfer_amt;
            $dtlstable = "internal_fund_aprvl_msg"; // history table name
            $dtlsrefidcol = "request_id"; // history table foreign key
            $getfield_id = "stat_msg_by"; // history table approval id store feild
            $dtlsstatuscol = "req_status"; // history table approval status
            $tblid = "id"; // primary key of main table
            $refid = $fetch->id;
            $stageColumnHistory = "reqaprvstg";
            $orgn_id = $fetch->from_org_id;
            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id);
            } else {
                $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
            }
            if ($stat == '1') {
                if ($bnk_stat == '0') {
                    $bnk_status = 'Banking Approval Pending';
                } elseif ($bnk_stat == '6') {
                    $bnk_status = 'Banking Approval '.getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                } elseif ($bnk_stat != '1') {
                    $bnk_status = 'Banking Approval '.getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                } elseif ($bnk_stat == '1') {
                    $bnk_status = 'Banking Approval Approved';
                }
                $bnk_url = 'finance/payment/inbnk_fund_transefer/banking_approval_list.php';
                $bnk_menuid = getMenuById($con, $bnk_url);
                $bnk_deptid = getdeptid($con, $empid);
                $bnk_stage_no = $fetch->banking_approval_stage;
                $bnk_dtlstable = "internal_fund_bnk_aprvl_msg"; // history table name
                $bnk_dtlsrefidcol = "request_id"; // history table foreign key
                $bnk_getfield_id = "stat_msg_by"; // history table approval id store feild
                $bnk_dtlsstatuscol = "req_status"; // history table approval status
                $bnk_stageColumnHistory = "reqaprvstg";
                if ($bnk_stat == 0 || $bnk_stat == 2) {
                    $bnk_data =  'Banking Approval '.payliststatuswith($con, $bnk_menuid, $bnk_stage_no, $bnk_stat, $prjid, $sprjid, $bnk_deptid, $request_amount, $empid, $bnk_dtlstable, $bnk_dtlsrefidcol, $bnk_getfield_id, $bnk_dtlsstatuscol, $tblid, $refid, $bnk_stageColumnHistory, $orgn_id);
                } else {
                    $bnk_data = 'Banking Approval '.statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, $bnk_stat, 'stat_msg_by');
                }
            } else {
                $bnk_status = '';
                $bnk_data = '';
            }
            $data = array($i, $fetch->request_num, $from_project, $from_subproject, $from_organ_name, $from_type,$from_bnk,$from_mainBnkNm, $from_bnk_acc, $from_acc_number, $to_project, $to_subproject, $to_organ_name,$to_type,$to_bnk, $to_mainBnkNm, $to_bnk_acc, $to_acc_number, $fetch->transfer_amt, $responsible_person, $created_by, $req_dts,$payment_type, $status . (!empty($bnk_status) ? ', ' . $bnk_status : ''), $data . (!empty($bnk_data) ? ', ' . $bnk_data : ''));
            //==========rani start 22-09-2026 delay function 
            $approver_array=getApprover_delay($con, $dtlstable, $dtlsrefidcol, $dtlsstatuscol, $stageColumnHistory, $getfield_id, 'created_on', $refid);
            $approvalData = getApprovalCsvData($approver_array, $maxApprover);
            $data = array_merge($data, $approvalData);
            //==========rani end 22-09-2026 delay function
            fputcsv($file, $data);
            $i++;
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
