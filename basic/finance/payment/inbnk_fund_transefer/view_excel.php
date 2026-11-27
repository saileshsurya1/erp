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
$column_headers = array("SN", "Request No", "From Project", "From Sub Project", "From Organization", "From Main Bank", "From Type", "From Bank", "From Bank Account","From Bank Account No.", "To Project", "To Sub Project", "To Organization", "From Main Bank", "To Type","To Bank", "To Bank Account", "From Bank Account No.","Transfer Amount", "Responsible Person", "Created By", "Creation Date", "Payment Type", "Status", "Status Details");
fputcsv($file, $column_headers);
$pageName = $_POST['pageName'];
$id = $_POST['id'];
$query = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,x.banking_status,x.banking_approval_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.bank_id AS frm_bank_id,fromd.account_type AS fromaccount_type, tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,tod.bank_id AS to_bank_id,tod.account_type AS toaccount_type,  x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE x.id = '$id'";
// echo $query;
// exit;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "InternalFundTransfer") {
    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $from_acc_name_id= $fetch->from_acc_name_id;
            $to_acc_name_id  = $fetch->to_acc_name_id;
            $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
            $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';

            $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
            $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
            $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
            $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
            $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
            $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
            //$from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
            //$to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';
            $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
            $created_by = !empty($fetch->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->created_by) : 'Not Available';
            //$from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
            //$to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
            //$from_main_bnk = !empty($fetch->frm_bank_id) ? getDtls($con, 'bankname', 'fin_bankname', 'id', $fetch->frm_bank_id) : 'Not Available';
            //$to_main_bnk = !empty($fetch->to_bank_id) ? getDtls($con, 'bankname', 'fin_bankname', 'id', $fetch->to_bank_id) : 'Not Available';
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $req_dts = date($datefomat, strtotime($dt));
            $stat = $fetch->approval_status;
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

            if ($stat == '0') {
                $status = 'Request Raised';
            } elseif ($stat == '6') {
                $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
            } elseif ($stat != '1') {
                $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: purple';
            } elseif ($stat == '1') {
                $status = 'Approved';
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
            if($fetch->payment_type == '1'){
                $payment_type = 'Urgent';
            }else{
                $payment_type = 'Normal';
            }
            if ($stat == 0 || $stat == 2) {
                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $orgn_id);
            } else {
                $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
            }
            //Start banking approval
            $bnk_url = 'finance/payment/inbnk_fund_transefer/banking_approval_list.php';
            $bnk_menuid = getMenuById($con, $bnk_url);
            $bnk_total_aprv_stage = getTotalapprovalstage($con, $bnk_menuid);
            // $bnk_parallel_stage =  $fetch->parallel_stage;
            // $bnk_parallel_approver_id =  $fetch->parallel_approver_id;
            $bnk_stage = $fetch->banking_approval_stage;
            $bnk_status_ap = $fetch->banking_status;
            $bnk_request_amount = $fetch->transfer_amt;
            $bnk_gettable = 'internal_fund_bnk_aprvl_msg';
            $bnk_colfield1 = 'request_id';
            $bnk_colfield2 = 'stat_msg_by';
            $bnk_colfield3 = 'req_status';
            $bnk_project_id = $from_data->prjId;
            $bnk_subproj_id = $from_data->subprjId;
            $bnk_stageColumnHistory = "reqaprvstg";
            $bnk_created_by = $fetch->created_by;
            $bnk_dept_id = getdeptid($con, $created_by);
            $bnk_refdata1 = $fetch->id;
            $bnk_approver_query = mysqli_query($con, "SELECT `stat_msg_by` FROM internal_fund_bnk_aprvl_msg WHERE  request_id = '$main_table_id' AND req_status = '4' ORDER BY `created_on` DESC LIMIT 1");
            $bnk_approver = mysqli_fetch_object($approver_query);
            $bnk_orgn_id = $from_data->org_id;

            $bnk_tblid = "id"; // primary key of main table
            $bnk_refid = $fetch->id;
            if ($bnk_status_ap == 0 || $bnk_status_ap == 2) {
                $bnk_data =  'Banking approval '.payliststatuswith($con, $bnk_menuid, $bnk_stage, $bnk_status_ap, $bnk_project_id, $bnk_subproj_id, $bnk_dept_id, $bnk_request_amount, $bnk_created_by, $bnk_gettable, $bnk_colfield1, $bnk_colfield2, $bnk_colfield3, $bnk_tblid, $bnk_refid, $bnk_stageColumnHistory, $bnk_orgn_id);
            } else {
                $bnk_data = 'Banking approval '.statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, $bnk_status_ap, 'stat_msg_by');
            }
            if ($bnk_status_ap == '0') {
                $bnk_status = 'Banking approval pending';
            } elseif ($bnk_status_ap != '1') {
                $bnk_status = 'Banking approval '.getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $bnk_status = $bnk_status;
            } elseif ($bnk_status_ap == '1') {
                $bnk_status = 'Banking approval Approved';
            }
            //End Banking approval
            $data = array($i, $fetch->request_num, $from_project, $from_subproject, $from_organ_name, $from_mainBnkNm,$from_type,$from_bnk,$from_bnk_acc, $from_acc_number, $to_project, $to_subproject, $to_organ_name,$to_mainBnkNm,$to_type,$to_bnk, $to_bnk_acc, $to_acc_number,$fetch->transfer_amt, $responsible_person, $created_by, $req_dts,$payment_type, $status . (!empty($bnk_status) ? ', ' . $bnk_status : ''), $data . (!empty($bnk_data) ? ', ' . $bnk_data : ''));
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
