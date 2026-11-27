<?php
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include('../../../approvalmatrixfunction.php');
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
// Start mPDF
$mpdf = new mPDF('c', '', 9, 'Calibri', 15, 15, 16, 16, 9, 9, 'P');
ob_start();

// Fetch filters from POST or GET
$query = isset($_POST['query']) ? $_POST['query'] : '';

// Execute query
$sql = mysqli_query($con, $query);

?>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid #000;
        padding: 5px;
        font-size: 10px;
        text-align: center;
    }
    th {
        background-color: #f2f2f2;
    }
</style>
<h3 style="text-align:center">Internal Fund Transfer Report</h3>
<table>
    <thead>
        <tr>
            <th>SN</th>
            <th>Request No</th>
            <th>From Project</th>
            <th>From Sub Project</th>
            <th>From Organization</th>
            <th>From Type</th>
            <th>From Bank Name</th>
            <th>From Main Bank Name</th>
            <th>From Account Name</th>
            <th>From Account Number</th>
            <th>To Project</th>
            <th>To Sub Project</th>
            <th>To Organization</th>
            <th>To Type</th>
            <th>To Bank Name</th>
            <th>To Main Bank Name</th>
            <th>To Account Name</th>
            <th>To Account Number</th>
            <th>Transfer Amount</th>
            <th>Responsible Person</th>
            <th>Created By</th>
            <th>Creation Date</th>
            <th>Payment Type</th>
            <th>Status</th>
            <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($fetch = mysqli_fetch_object($sql)) {
            $from_acc_name_id= $fetch->from_acc_name_id;
            $to_acc_name_id  = $fetch->to_acc_name_id;
            $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
            $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';

            // Assuming you have logic to get these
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
            if ($stat == '1') {
                if ($bnk_stat == '0') {
                    $bnk_status = 'Pending';
                } elseif ($bnk_stat == '6') {
                    $bnk_status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                } elseif ($bnk_stat != '1') {
                    $bnk_status = getstatus($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                } elseif ($bnk_stat == '1') {
                    $bnk_status = 'Approved';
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
                    $bnk_data =  payliststatuswith($con, $bnk_menuid, $bnk_stage_no, $bnk_stat, $prjid, $sprjid, $bnk_deptid, $request_amount, $empid, $bnk_dtlstable, $bnk_dtlsrefidcol, $bnk_getfield_id, $bnk_dtlsstatuscol, $tblid, $refid, $bnk_stageColumnHistory, $orgn_id);
                } else {
                    $bnk_data = statuswithother($con, 'internal_fund_bnk_aprvl_msg', 'request_id', $fetch->id, $bnk_stat, 'stat_msg_by');
                }
            } else {
                $bnk_status = '';
                $bnk_data = '';
            }
            echo "<tr>";
            echo "<td>{$i}</td>";
            echo "<td>{$fetch->request_num}</td>";
            echo "<td>{$from_project}</td>";
            echo "<td>{$from_subproject}</td>";
            echo "<td>{$from_organ_name}</td>";
            echo "<td>{$from_type}</td>";
            echo "<td>{$from_bnk}</td>";
            echo "<td>{$from_mainBnkNm}</td>";
            echo "<td>{$from_bnk_acc}</td>";
            echo "<td>{$from_acc_number}</td>";
            echo "<td>{$to_project}</td>";
            echo "<td>{$to_subproject}</td>";
            echo "<td>{$to_organ_name}</td>";
            echo "<td>{$to_type}</td>";
            echo "<td>{$to_bnk}</td>";
            echo "<td>{$to_mainBnkNm}</td>";
            echo "<td>{$to_bnk_acc}</td>";
            echo "<td>{$to_acc_number}</td>";
            echo "<td>{$fetch->transfer_amt}</td>";
            echo "<td>{$responsible_person}</td>";
            echo "<td>{$created_by}</td>";
            echo "<td>{$req_dts}</td>";
            echo "<td>{$payment_type}</td>";
            echo "<td>" . $data;
            if (!empty($bnk_data)) {
                echo "<br><span style='color:blue'>Banking Approval " . $bnk_data;
            }
            echo "</span>";
            echo "</td>";
            echo "<td>" . $data;
            if (!empty($bnk_data)) {
                echo "<br>Banking Approval " . $bnk_data;
            }
            echo "</td>";
            echo "</tr>";
            $i++;
        }
        ?>
    </tbody>
</table>
<?php
$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$mpdf->WriteHTML($html);
$mpdf->Output('InternalFundTransfer.pdf', 'I');
exit;
?>

