<?php
   require_once('../../../config.php');
   include('../../../approvalmatrixfunction.php');
?>
<?php
   
if (session_id() == "") {
	session_start();
}
function getDtlsMc($con, $scrchfld, $table, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $srchcndtn") or die(mysqli_error($con));
    while ($fetchs = mysqli_fetch_object($sqlqry)) {
        $returnfld = $fetchs->$scrchfld;
    }
    return $returnfld;
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'unassignedPayment.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organisation Name", "Account Name", "Account Number","Bank Name","Branch Name","Upload By","Transaction Date","PR No.","Payee Name","Transaction Type","Credit","Debit","Pending With");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "unassignedExport") {
	if ($total_data > 0) {
		$i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $bankresult = mysqli_query($con, "SELECT * FROM `fin_bankaccount` x WHERE `id`= " . $fetch->bnkacc_id);
            $fetchbank = mysqli_fetch_object($bankresult);
            if ($fetchbank->acc_type == '1') {
                $tablename = "fin_bank";
            } else if ($fetchbank->acc_type == '2') {
                $tablename = "fin_work_capital";
            }
            
            $bnkqr = mysqli_query($con, "SELECT x.*, y.organisation FROM " . $tablename . " x, `prj_organisation` y WHERE x.`orgname`=y.`id` AND x.`id`= '" . $fetchbank->bnkname . "'");
            $bankdetails = mysqli_fetch_object($bnkqr);
            $orgns = $bankdetails->organisation ? $bankdetails->organisation : 'Not Available';
            $bnkname = $bankdetails->bnkname ? $bankdetails->bnkname : 'Not Available';
            $branchname = $bankdetails->branch ? $bankdetails->branch : 'Not Available';
            $accntname = $fetchbank->accnm ? $fetchbank->accnm : 'Not Available'; //account name
            $accntnumber = $fetchbank->accntnum ? $fetchbank->accntnum : 'Not Available'; //account name
            if ($fetch->transac_type == 'Credit') {
                $credit = $fetch->transac_amt;
            } else {
                $credit = '0.00';
            }
            if ($fetch->transac_type == 'Debit') {
                $debit = $fetch->transac_amt;
            } else {
                $debit = '0.00';
            }
            
            $empresult = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`= " . $fetch->upload_by);
            $empdetails = mysqli_fetch_object($empresult);
            // $initial_approver = getDtlsMc($con, 'employees', 'fin_payment_access', "payment='initial payment assign' AND type='0'"); // get supplier id
            // $str = str_replace(' ', '', $initial_approver);
            // $array = explode(',', $str);
            // $inAppID = array_map('trim', $array);
            // $entry_qry = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE bnkimprt_id = '$fetch->paymntid'");
            // $entry_qry_result = mysqli_fetch_object($entry_qry);
            // $empid = $_SESSION['ERP_SESS_ID'];
            // $stat = $entry_qry_result->confirmation_status;
            // $url = "finance/bankassign/confirmation_approval.php";
            // $menuid = getMenuById($con, $url);
            // $deptid = getdeptid($con, $empid);
            // $stage_no = $entry_qry_result->confirmation_stage;
            // $prjid = '';
            // $sprjid = '';
            // $request_amount = '';
            // $dtlstable = "payment_assign_cnfm_htry"; // history table name
            // $dtlsrefidcol = "parent_id"; // history table foreign key
            // $getfield_id = "stat_msg_by"; // history table approval id store feild
            // $dtlsstatuscol = "status"; // history table approval status
            // $tblid = "id"; // primary key of main table
            // $refid = $entry_qry_result->id;
            // $stageColumnHistory = "aprvstg";
            // $org_id = '';

            // if ($stat == 0 || $stat == 2) {
            //     $pending_data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
            // } else {
            //     $pending_data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_qry_result->id, $stat, 'stat_msg_by');
            // }
            
            // if ($fetch->is_pay_aprvd == '0') {
            //     $names = [];
            //     foreach ($inAppID as $apid) {
            //         $emp_qry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$apid'");
            //         if ($emp_qry && mysqli_num_rows($emp_qry) > 0) {
            //             $pnd_nm = mysqli_fetch_object($emp_qry);
            //             $names[] = $pnd_nm->fullname;
            //         }
            //     }
            //     $pending_with_data = 'Pending With ' . implode(', ', $names);
            //     $stage = 'Initial Stage';
            //     $color = 'green';
            // } else if ($fetch->is_pay_aprvd != '0' && $entry_qry_result->pay_approval_stat != '0' && $entry_qry_result->pay_approval_stat != '2') {
            //     $pending_with_data = $pending_data;
            //     if ($stat == '0') {
            //         $status = 'Confirmation Stage (Request Raised)';
            //         $color = 'Orange';
            //     } elseif ($stat != '1') {
            //         $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_qry_result->id, 'stage_remark', 'status');
            //         $color = 'Red';
            //         $status = 'Confirmation Stage ('.$status.')';
            //     }
            //     $stage = $status;
            // }
            $qry = mysqli_query($con, "SELECT employees FROM fin_payment_access WHERE payment = 'initial payment assign' AND type = '0'");
            $resultqry = mysqli_fetch_object($qry);

            $initial_approver = $resultqry->employees;
            $str = str_replace(' ', '', $initial_approver);
            $array = explode(',', $str);
            $inAppID = array_map('trim', $array);
            $ids = implode(',', array_map('intval', $inAppID));

            $approverNames = [];
            if (!empty($ids)) {
                $empQry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id IN ($ids) ORDER BY FIELD(id, $ids)");
                while ($emp = mysqli_fetch_object($empQry)) {
                    $approverNames[] = $emp->fullname;
                }
            }
            $pending_with_data = implode(',', $approverNames);
            
            $data = array($i, $orgns, $accntname, $accntnumber, $bnkname,$branchname,$empdetails->fullname,$fetch->transac_dt,($fetch->pr_num ? $fetch->pr_num : "Not Given"),($fetch->payee_name ? $fetch->payee_name : "Not Given"),($fetch->transac_type ? $fetch->transac_type : "Not Given"),$credit,$debit,$pending_with_data);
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

   
