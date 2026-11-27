<?php

require_once('../../config.php');
include_once('../../mpdf/mpdf/mpdf.php');
include('../../approvalmatrixfunction.php');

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
<h3 style="text-align:center">Payment Confirmation</h3>
<table>
    <thead>
        <tr>
           <th>SN</th>
           <th>Organisation</th>
           <th>Account Name</th>
           <th>Account No</th>
           <th>Transaction Date</th>
           <th>Bank Reference</th>
           <th>Request For</th>
           <th>Request No</th>
           <th>Description</th>
           <th>Sub Type</th>
           <th>Payee Name</th>          
           <th>Transaction Type</th>
           <th>Deposits</th>
           <th>Withdrawals</th>
           <th>Status</th>
           <th>Status Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($tabName == 'all') {
            if ($total_data > 0) {
                $url = "finance/bankassign/confirmation_approval.php";
                $menuid = getMenuById($con, $url);
                $i = $start + 1;
                $mArray = [];
                $statement = mysqli_query($con, $query);
                if (!$statement) {
                    die("Error executing query: " . mysqli_error($con));
                }
                while ($fetch = mysqli_fetch_object($statement)) {
                    $stage_no = $fetch->confirmation_stage; //stage no 
                    $stat = $fetch->confirmation_status;
                    $request_amount = '';
                    $gettable = 'payment_assign_cnfm_htry';
                    $colfield1 = 'parent_id';
                    $colfield2 = 'stat_msg_by';
                    $colfield3 = 'status';
                    $stageColumnHistory = 'aprvstg';
                    $created_by = $fetch->frst_apprv;
                    $dept_id = getdeptid($con, $created_by);
                    $project_id = '';
                    $subproj_id = '';
                    $cre_to = "";
                    $refid = $fetch->payentid;
                    $org_id = '';
                    $approvar = checkbutton($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1, $refid, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);
                    $approverIds = explode(',', $approvar);
                    //   echo $approvar;
                    //   exit;
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    $fullname = $fetch->fullname;
                    if (in_array($sessionid, $approverIds)) {
                        if ($fetch->trnscto == 'Others') {
                            $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fetch->payentid . "'");
                            $fetcho = mysqli_fetch_object($resultd);
                            $subgroupingtype = $fetcho->othrhd;
                            $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
                            $fetchor = mysqli_fetch_object($beneresult);
                            $sub_type = !empty($fetchor->subtypenm) ? $fetchor->subtypenm : 'Not Available';
                        }else{
                            $sub_type = 'Not Available';
                        }
                        $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
                        $trnsc_to = $fetch->trnscto ? $fetch->trnscto : "Not Given";
                        $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
                        $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
                        $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
                        $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
                        //=======================rani=========================
                        $organisation = $fetch->organisation ? $fetch->organisation : "Not Given";
                        $reference    = !empty($fetch->reference) ? $fetch->reference : "Not Given";
                        $dscrptn      = !empty($fetch->dscrptn) ? $fetch->dscrptn : "Not Given";

                        //=======================rani=========================
                        if ($fetch->transac_type == "Credit") {
                            $amt = "Rs. " . $fetch->transac_amt;
                            $amt2 = "Rs. " . "0.00";
                        } else {
                            $amt = "Rs. " . "0.00";
                            $amt2 = "Rs. " . $fetch->transac_amt;
                        }
                        $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                        $fthpay = mysqli_fetch_object($chckqr);
                        $empid = $empid = $fetch->frst_apprv;;
                        /* for temporary expense section*/
                        if ($fthpay->trnscto == 'Expense' || $fthpay->trnscto == 'expense') {
                            $tablenmmm = 'exp_payment_request';
                            $reqnum = 'req_no';
                        } elseif ($fthpay->trnscto == 'Supplier' || $fthpay->trnscto == 'Transporter' || $fthpay->trnscto == 'Vendor' || $fthpay->trnscto == 'Others') {
                            $tablenmmm = 'fin_all_pay_request';
                            $reqnum = 'pr_num';
                        } elseif ($fthpay->trnscto == 'HR' || $fthpay->trnscto == 'Hr') {
                            $tablenmmm = 'hr_employee_salary_report';
                            $reqnum = 'req_id';
                        }
                        if ($stat == '0') {
                            $status = 'Request Raised';
                            $color = 'color: Orange';
                        } elseif ($stat != '1') {
                            $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, 'stage_remark', 'status');
                            $color = 'color: Red';
                            $status = $status;
                        } elseif ($stat == '1') {
                            $status = 'Approved';
                            $color = 'color: green';
                        }
                        //$message = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                        $deptid = getdeptid($con, $empid);
                        $stage_no = $fetch->confirmation_stage;
                        $prjid = '';
                        $sprjid = '';
                        $request_amount = '';
                        $dtlstable = "payment_assign_cnfm_htry"; // history table name
                        $dtlsrefidcol = "parent_id"; // history table foreign key
                        $getfield_id = "stat_msg_by"; // history table approval id store feild
                        $dtlsstatuscol = "status"; // history table approval status
                        $tblid = "id"; // primary key of main table
                        $refid = $fetch->payentid;
                        $stageColumnHistory = "aprvstg";
                        $org_id = '';
                        if ($stat == 0 || $stat == 2) {
                            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                        } else {
                            $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
                        }
                        $bnk_qry = mysqli_query($con,"SELECT accnm FROM fin_bankaccount WHERE id='$fetch->bankacc_id'");
                        $bnk_rlt = mysqli_fetch_object($bnk_qry);
                        $sPaRy = [
                            'sl' => $i,
                            'id' => $fetch->payentid,
                            'accnm' => $bnk_rlt->accnm,
                            'organisation' => $organisation,
                            'reference'    => $reference,
                            'dscrptn'      => $dscrptn,
                            'tdt' => $tdt,
                            'trnsc_to' => $trnsc_to,
                            'prnum' => $prnum,
                            'subtypenm' => $sub_type,
                            'pynm' => $pynm,
                            'accnum' => $accnum,
                            'trtype' => $trtype,
                            'amt' => $amt,
                            'amt2' => $amt2,
                            'status' => $status,
                            'color' => $color,
                            'status_details' => $data
                        ];
                        $mArray[] = $sPaRy;
                        $i++;
                    }
                }
                // Generate output rows
                // Generate output rows
                $total_data1 = count($mArray);
                for ($l = 0; $l < $total_data1; $l++) {
                    $sArray = $mArray[$l];
                    echo "<tr>";
                    echo "<td>" . ($l + 1) . "</td>";
                    echo "<td>{$sArray['organisation']}</td>";
                    echo "<td>{$sArray['accnm']}</td>";
                    echo "<td>{$sArray['accnum']}</td>";
                    echo "<td>{$sArray['tdt']}</td>";
                    echo "<td>{$sArray['reference']}</td>";
                    echo "<td>{$sArray['trnsc_to']}</td>";
                    echo "<td style='word-wrap:break-word; white-space:normal; max-width:120px;'>{$sArray['prnum']}</td>";
                    echo "<td>{$sArray['dscrptn']}</td>";
                    echo "<td>{$sArray['subtypenm']}</td>";
                    echo "<td>{$sArray['pynm']}</td>";
                    
                    echo "<td>{$sArray['trtype']}</td>";
                    echo "<td>{$sArray['amt']}</td>";
                    echo "<td>{$sArray['amt2']}</td>";
                    echo '<td><span style="' . $sArray['color'] . '; font-weight:600;">' . $sArray['status'] . '</span></td>';
                    echo "<td>{$sArray['status_details']}</td>";
                    echo "</tr>";
                }
            }
        } else if ($tabName == 'hld') {
            if ($total_data > 0) {
                $url = 'finance/bankassign/confirmation_approval.php';
                $menuid = getMenuById($con, $url);
                $i = $start + 1;
                $statement = mysqli_query($con, $query);
                if (!$statement) {
                    die("Error executing query: " . mysqli_error($con));
                }
                while ($fetch = mysqli_fetch_object($statement)) {
                    $stat = $fetch->confirmation_status;

                    if ($fetch->trnscto == 'Others') {
                        $resultd = mysqli_query($con, "SELECT * FROM `fin_payment_entry_others` WHERE  `payent_id`='" . $fetch->payentid . "'");
                        $fetcho = mysqli_fetch_object($resultd);
                        $subgroupingtype = $fetcho->othrhd;
                        $beneresult = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE  `id`='" . $subgroupingtype . "'");
                        $fetchor = mysqli_fetch_object($beneresult);
                        $sub_type = !empty($fetchor->subtypenm) ? $fetchor->subtypenm : 'Not Available';
                    }else{
                        $sub_type = 'Not Available';
                    }
                    $tdt = $fetch->transac_dt ? $fetch->transac_dt : "Not Given";
                    $trnsc_to = $fetch->trnscto ? $fetch->trnscto : "Not Given";
                    $prnum = $fetch->pr_num ? $fetch->pr_num : "Not Given";
                    $pynm = $fetch->payee_name ? $fetch->payee_name : "Not Given";
                    $accnum = $fetch->account_num ? $fetch->account_num : "Not Given";
                    $trtype = $fetch->transac_type ? $fetch->transac_type : "Not Given";
                    if ($fetch->transac_type == "Credit") {
                        $amt = "Rs. " . $fetch->transac_amt;
                        $amt2 = "Rs. " . "0.00";
                    } else {
                        $amt = "Rs. " . "0.00";
                        $amt2 = "Rs. " . $fetch->transac_amt;
                    }
                    $chckqr = mysqli_query($con, "SELECT * FROM `fin_payment_entry` WHERE `statement_id`='$fetch->stmntid' AND `bnkimprt_id`='$fetch->paymntid' AND `status`='1'");
                    $fthpay = mysqli_fetch_object($chckqr);
                    $empid = $fetch->frst_apprv;
                    /* for temporary expense section*/
                    if ($fthpay->trnscto == 'Expense' || $fthpay->trnscto == 'expense') {
                        $tablenmmm = 'exp_payment_request';
                        $reqnum = 'req_no';
                    } elseif ($fthpay->trnscto == 'Supplier' || $fthpay->trnscto == 'Transporter' || $fthpay->trnscto == 'Vendor' || $fthpay->trnscto == 'Others') {
                        $tablenmmm = 'fin_all_pay_request';
                        $reqnum = 'pr_num';
                    } elseif ($fthpay->trnscto == 'HR' || $fthpay->trnscto == 'Hr') {
                        $tablenmmm = 'hr_employee_salary_report';
                        $reqnum = 'req_id';
                    }
                    if ($stat == '0') {
                        $status = 'Request Raised';
                        $color = 'color: Orange';
                    } elseif ($stat != '1') {
                        $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, 'stage_remark', 'status');
                        $color = 'color: Red';
                        $status = $status;
                    } elseif ($stat == '1') {
                        $status = 'Approved';
                        $color = 'color: green';
                    }
                    $bnk_qry = mysqli_query($con,"SELECT accnm FROM fin_bankaccount WHERE id='$fetch->bankacc_id'");
                    $bnk_rlt = mysqli_fetch_object($bnk_qry);
                    //$message = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
                    $deptid = getdeptid($con, $empid);
                    $stage_no = $fetch->confirmation_stage;
                    $prjid = '';
                    $sprjid = '';
                    $request_amount = '';
                    $dtlstable = "payment_assign_cnfm_htry"; // history table name
                    $dtlsrefidcol = "parent_id"; // history table foreign key
                    $getfield_id = "stat_msg_by"; // history table approval id store feild
                    $dtlsstatuscol = "status"; // history table approval status
                    $tblid = "id"; // primary key of main table
                    $refid = $fetch->payentid;
                    $stageColumnHistory = "aprvstg";
                    $org_id = '';
                    if ($stat == 0 || $stat == 2) {
                        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                    } else {
                        $data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
                    }
                    echo "<tr>";
                    echo "<td>{$i}</td>";
                    echo "<td>{$bnk_rlt->accnm}</td>";
                    echo "<td>{$tdt}</td>";
                    echo "<td>{$trnsc_to}</td>";
                    echo "<td style='word-wrap:break-word; white-space:normal; max-width:120px;'>{$prnum}</td>";
                    echo "<td>{$sub_type}</td>";
                    echo "<td>{$pynm}</td>";
                    echo "<td>{$accnum}</td>";
                    echo "<td>{$trtype}</td>";
                    echo "<td>{$amt}</td>";
                    echo "<td>{$amt2}</td>";
                    echo "<td><span style='{$color}; font-weight:600;'>{$status}</span></td>";
                    echo "<td>{$data}</td>";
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