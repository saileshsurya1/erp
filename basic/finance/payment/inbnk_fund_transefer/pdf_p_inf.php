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
if (empty($query)) {
    die("No query received!");
}
$tabName = $_POST['tabname'];
if (empty($tabName)) {
    die("No tab received!");
}
// Execute query
$sql = mysqli_query($con, $query);
if (!$sql) {
    die("SQL Error: " . mysqli_error($con) . " | Query: " . $query);
}
$total_data = mysqli_num_rows($sql);


?>
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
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
            <th>From Bank Nme</th>
            <th>From Main Bank Name</th>
            <th>From Bank Account Name</th>
            <th>From Bank Account Number</th>
            <th>To Project</th>
            <th>To Sub Project</th>
            <th>To Organization</th>
            <th>To Type</th>
            <th>To Bank Nme</th>
            <th>To Main Bank Name</th>
            <th>To Bank Account Name</th>
            <th>To Bank Account Number</th>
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
        if ($tabName == 'all') {
            if ($total_data > 0) {
                $url = "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php";
                $menuid = getMenuById($con, $url);
                $i = 0;
                $mArray = [];
                $statement = mysqli_query($con, $query);
                if (!$statement) {
                    die("Error executing query: " . mysqli_error($con));
                }
                while ($fetch = mysqli_fetch_object($statement)) {
                    $from_acc_name_id= $fetch->from_acc_name_id;
                    $to_acc_name_id  = $fetch->to_acc_name_id;
                    $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
                    $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';

                    $stage_no = $fetch->current_aprvl_stage; //stage no 
                    $stat = $fetch->approval_status;
                    $request_amount = $fetch->transfer_amt;
                    $gettable = 'internal_fund_aprvl_msg';
                    $colfield1 = 'request_id';
                    $colfield2 = 'stat_msg_by';
                    $colfield3 = 'req_status';
                    $stageColumnHistory = 'reqaprvstg';
                    $created_by = $fetch->created_by;
                    $dept_id = getdeptid($con, $created_by);
                    $project_id = $fetch->from_project_id;
                    $subproj_id = $fetch->from_sub_project_id;
                    $refid = $fetch->id;
                    $org_id = $fetch->from_org_id;
                    $approvar = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refid, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
                    $approverIds = explode(',', $approvar);
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    if (in_array($sessionid, $approverIds)) {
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
                        $empid = $fetch->created_by;
                        $dt = $fetch->created_at;
                        $datefomat = getdateformat($con); //D-M-Y
                        $req_dts = date($datefomat, strtotime($dt));
                        $stat = $fetch->approval_status;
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

                        if ($stat == 0) {
                            $approval_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
                        } else if ($stat == 1) {
                            $approval_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
                        } else {
                            $approval_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
                        }
                        if ($stat == '0') {
                            $status = 'Request Raised';
                            $color = 'color: Orange';
                        } elseif ($stat != '1') {
                            $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                            $color = 'color: Red';
                            $status = $status;
                        } elseif ($stat == '1') {
                            $status = 'Approved';
                            $color = 'color: green';
                        }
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
                        $org_id = $fetch->from_org_id;
                        if($fetch->payment_type == '1'){
                            $payment_type = 'Urgent';
                        }else{
                            $payment_type = 'Normal'; 
                        }
                        if ($stat == 0 || $stat == 2) {
                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                        } else {
                            $data = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                        }
                        $sPaRy = [
                            'sl' => $i,
                            'id' => $fetch->id,
                            'request_number' => $fetch->request_num,
                            'from_project' => $from_project,
                            'to_project' => $to_project,
                            'from_subproject' => $from_subproject,
                            'to_subproject' => $to_subproject,
                            'from_organ_name' => $from_organ_name,
                            'to_organ_name' => $to_organ_name,
                            'from_type' => $from_type,
                            'from_bnk' => $from_bnk,
                            'from_mainBnkNm' => $from_mainBnkNm,
                            'from_acc_number' => $from_acc_number,
                            'to_type' => $to_type,
                            'to_bnk' => $to_bnk,
                            'to_mainBnkNm' => $to_mainBnkNm,
                            'to_acc_number' => $to_acc_number,
                            'from_bnk_acc' => $from_bnk_acc,
                            'to_bnk_acc' => $to_bnk_acc,
                            'requested_amt' => $request_amount,
                            'responsible_person' => $responsible_person,
                            'created_by' => $created_by,
                            'created_date' => $req_dts,
                            'payment_type' => $payment_type,
                            'status' => $status,
                            'color' => $color,
                            'status_details' => $data
                        ];
                        $mArray[] = $sPaRy;
                        $i++;
                    }
                }
                // Generate output rows
                $total_data1 = count($mArray);
                for ($l = 0; $l < $total_data1; $l++) {
                    $sArray = $mArray[$l];
                    echo "<tr>";
                    echo "<td>" . ($l + 1) . "</td>";
                    echo "<td>{$sArray['request_number']}</td>";
                    echo "<td>{$sArray['from_project']}</td>";
                    echo "<td>{$sArray['from_subproject']}</td>";
                    echo "<td>{$sArray['from_organ_name']}</td>";
                    echo "<td>{$sArray['from_type']}</td>";
                    echo "<td>{$sArray['from_bnk']}</td>";
                    echo "<td>{$sArray['from_mainBnkNm']}</td>";
                    echo "<td>{$sArray['from_bnk_acc']}</td>";
                    echo "<td>{$sArray['from_acc_number']}</td>";
                    echo "<td>{$sArray['to_project']}</td>";
                    echo "<td>{$sArray['to_subproject']}</td>";
                    echo "<td>{$sArray['to_organ_name']}</td>";
                    echo "<td>{$sArray['to_type']}</td>";
                    echo "<td>{$sArray['to_bnk']}</td>";
                    echo "<td>{$sArray['to_mainBnkNm']}</td>";
                    echo "<td>{$sArray['to_bnk_acc']}</td>";
                    echo "<td>{$sArray['to_acc_number']}</td>";
                    echo "<td>{$sArray['requested_amt']}</td>";
                    echo "<td>{$sArray['responsible_person']}</td>";
                    echo "<td>{$sArray['created_by']}</td>";
                    echo "<td>{$sArray['created_date']}</td>";
                    echo "<td>{$sArray['payment_type']}</td>";
                    echo "<td>{$sArray['status']}</td>";
                    echo "<td>{$sArray['status_details']}</td>";
                    echo "</tr>";
                }
            }
        } else if ($tabName == 'hld') {
            if ($total_data > 0) {
                $url = 'finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php';
                $menuid = getMenuById($con, $url);
                $i = 1;
                $statement = mysqli_query($con, $query);

                if (!$statement) {
                    die("Error executing query: " . mysqli_error($con));
                }
                while ($fetch = mysqli_fetch_object($statement)) {
                    $approverarray = [];
                    $from_acc_name_id= $fetch->from_acc_name_id;
                    $to_acc_name_id  = $fetch->to_acc_name_id;
                    $from_acc_number = !empty($fetch->from_acc_number) ? $fetch->from_acc_number : 'Not Available';
                    $to_acc_number   = !empty($fetch->to_acc_number) ? $fetch->to_acc_number : 'Not Available';
                    $stage_no = $fetch->current_aprvl_stage;
                    $stat = $fetch->approval_status;
                    $empid = $fetch->created_by;
                    $deptid = getdeptid($con, $empid);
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
                    $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
                    $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
                    $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
                    $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
                    $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
                    $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
                    //$from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
                    //$to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';
                    $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
                    $created_by = !empty($empid) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $empid) : 'Not Available';
                    //$from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
                    //$to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
                    $dt = $fetch->created_at;
                    $datefomat = getdateformat($con); //D-M-Y
                    $req_dts = date($datefomat, strtotime($dt));
                    $SpStatusFun = getStsandStsdtlsStyle($stat);
                    $org_id = $fetch->orgnstn_id;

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
                        $color = 'color: Orange';
                    } elseif ($stat == '6') {
                        $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: Red';
                        $status = $status;
                    } elseif ($stat != '1') {
                        $status = getstatus($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                        $color = 'color: purple';
                        $status = $status;
                    } elseif ($stat == '1') {
                        $status = 'Approved';
                        $color = 'color: green';
                    }
                    if ($stat == 0 || $stat == 2) {
                        $statusdetail =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                    } else {
                        $statusdetail = statuswithother($con, 'internal_fund_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                    }
                    if($fetch->payment_type == '1'){
                        $payment_type = 'Urgent';
                    }else{
                        $payment_type = 'Normal'; 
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
                    echo "<td>{$status}</td>";
                    echo "<td>{$statusdetail}</td>";
                    echo "</tr>";
                    $i++;
                }
            }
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