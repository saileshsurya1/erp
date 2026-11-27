<?php
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
?>
<?php
if (session_id() == "") {
    session_start();
}
$filename = 'pendingConfirmation.csv';
$file = fopen($filename, 'w');
$column_headers = array("SN", "Organisation",  "Account Name", "Account No",  "Transaction Date","Bank Reference", "Request For", "Request No","Description" ,"Sub Type", "Payee Name", "Account No", "Transaction Type", "Deposits", "Withdrawals", "Status", "Status Details");
fputcsv($file, $column_headers);
$pageName = $_POST['pageName'];
$query = $_POST['query'];
$tabName = $_POST['tabName'];
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$excel_data = "";
if ($pageName == "PendingConfirmation") {
    if ($tabName == 'all') {
        if ($total_data > 0) {
            $url = "finance/bankassign/confirmation_approval.php";
            $menuid = getMenuById($con, $url);
            $i = 1;
            $mArray = [];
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
                    $bnk_qry = mysqli_query($con,"SELECT accnm FROM fin_bankaccount WHERE id='$fetch->bankacc_id'");
                    $bnk_rlt = mysqli_fetch_object($bnk_qry);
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
                    $sPaRy = [
                        'sl' => $i,
                        'id' => $fetch->payentid,
                        'organisation' => $organisation,
                        'accnm'        => $bnk_rlt->accnm,
                        'accnum'       => $accnum,
                        'tdt'          => $tdt,
                        'reference'    => $reference,
                        'trnsc_to'     => $trnsc_to,                                               
                        'prnum'        => $prnum,
                        'dscrptn'      => $dscrptn,
                        'subtypenm'    => $sub_type,
                        'pynm'         => $pynm,                       
                        'trtype'       => $trtype,
                        'amt'          => $amt,
                        'amt2'         => $amt2,
                        'status' => $status,
                        'color' => $color,
                        'status_details' => $data
                    ];
                    $mArray[] = $sPaRy;
                    $i++;
                }
            }
            // Generate output rows
            $total_data = count($mArray);
            for ($i = 0; $i < $total_data; $i++) {
                $sArray = $mArray[$i];
                $excel_data = array($i + 1, $sArray['organisation'], $sArray['accnm'], $sArray['accnum'], $sArray['tdt'], $sArray['reference'], $sArray['trnsc_to'], $sArray['prnum'],
                $sArray['dscrptn'], $sArray['subtypenm'],$sArray['pynm'], $sArray['trtype'], $sArray['amt'],$sArray['amt2'], $sArray['status'], $sArray['status_details']);
                fputcsv($file, $excel_data);
            }
        }
    } else if ($tabName == 'hld') {
        if ($total_data > 0) {
            $url = 'finance/bankassign/confirmation_approval.php';
            $menuid = getMenuById($con, $url);
            $i = 1;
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
                $bnk_qry = mysqli_query($con,"SELECT accnm FROM fin_bankaccount WHERE id='$fetch->bankacc_id'");
                $bnk_rlt = mysqli_fetch_object($bnk_qry);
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
                    $data1 =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
                } else {
                    $data1 = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $fetch->payentid, $stat, 'stat_msg_by');
                }
                $data = array($i, $organisation, $bnk_rlt->accnm, $accnum, $tdt, $reference,$trnsc_to,$prnum, $dscrptn, $sub_type,$pynm,$trtype,$amt,$amt2,$status,$data1);
                fputcsv($file, $data);
                $i++;
            }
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
