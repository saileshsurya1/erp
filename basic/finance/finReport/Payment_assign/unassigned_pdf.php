<?php
require_once('../../../config.php');
include_once('../../../mpdf/mpdf/mpdf.php');
include('../../../approvalmatrixfunction.php');
function getDtlsMc($con, $scrchfld, $table, $srchcndtn)
{
    $sqlqry = mysqli_query($con, "select $scrchfld from $table where $srchcndtn") or die(mysqli_error($con));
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
<h3 style="text-align:center">All Payment Unassigned List</h3>
<table>
    <thead>
        <tr>
            <th id="srno" class="sorting">SL No</th>
            <th>Organisation Name</th>
            <th>Account Name</th>
            <th>Account Number</th>
            <th>Bank Name</th>
            <th>Branch Name</th>
            <th>Upload By</th>
            <th>Transaction Date</th>
            <th>PR No.</th>
            <th>Payee Name</th>
            <th>Transaction Type</th>
            <th>Credit</th>
            <th>Debit</th>
            <!-- <th>Stages</th> -->
            <th>Pending With</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($fetch = mysqli_fetch_object($sql)) {
            $bankresult = mysqli_query($con, "SELECT * FROM `fin_bankaccount` x WHERE `id`= " . $fetch->bnkacc_id);
            $fetchbank = mysqli_fetch_object($bankresult);
            if ($fetchbank->acc_type == '1') {
                $tablename = "fin_bank";
            } else if ($fetchbank->acc_type == '2') {
                $tablename = "fin_work_capital";
            }
            $bnkqr = mysqli_query($con, "SELECT x.bnkname,x.branch FROM " . $tablename . " x WHERE x.`id`= '" . $fetchbank->bnkname . "'");
            $bankdetails = mysqli_fetch_object($bnkqr);
            $org = mysqli_query($con, "SELECT y.organisation FROM `prj_organisation` y WHERE y.`id` = '$fetchbank->orgid'");
            $resultOrg = mysqli_fetch_object($org);
            $orgns = $resultOrg->organisation ? $resultOrg->organisation : 'Not Available';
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
            $initial_approver = getDtlsMc($con, 'employees', 'fin_payment_access', "payment='initial payment assign' AND type='0'"); // get supplier id
            $str = str_replace(' ', '', $initial_approver);
            $array = explode(',', $str);
            $inAppID = array_map('trim', $array);
            $entry_qry = mysqli_query($con, "SELECT * FROM fin_payment_entry WHERE bnkimprt_id = '$fetch->paymntid'");
            $entry_qry_result = mysqli_fetch_object($entry_qry);
            $empid = $_SESSION['ERP_SESS_ID'];
            $stat = $entry_qry_result->confirmation_status;
            $url = "finance/bankassign/confirmation_approval.php";
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $empid);
            $stage_no = $entry_qry_result->confirmation_stage;
            $prjid = '';
            $sprjid = '';
            $request_amount = '';
            $dtlstable = "payment_assign_cnfm_htry"; // history table name
            $dtlsrefidcol = "parent_id"; // history table foreign key
            $getfield_id = "stat_msg_by"; // history table approval id store feild
            $dtlsstatuscol = "status"; // history table approval status
            $tblid = "id"; // primary key of main table
            $refid = $entry_qry_result->id;
            $stageColumnHistory = "aprvstg";
            $org_id = '';

            if ($stat == 0 || $stat == 2) {
                $pending_data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid, $request_amount, $empid, $dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory, $org_id);
            } else {
                $pending_data = statuswithother($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_qry_result->id, $stat, 'stat_msg_by');
            }

            if ($fetch->is_pay_aprvd == '0') {
                $names = [];
                foreach ($inAppID as $apid) {
                    $emp_qry = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$apid'");
                    if ($emp_qry && mysqli_num_rows($emp_qry) > 0) {
                        $pnd_nm = mysqli_fetch_object($emp_qry);
                        $names[] = $pnd_nm->fullname;
                    }
                }
                $pending_with_data = 'Pending With ' . implode(', ', $names);
                $stage = 'Initial Stage';
                $color = 'green';
            } else if ($fetch->is_pay_aprvd != '0' && $entry_qry_result->pay_approval_stat != '0' && $entry_qry_result->pay_approval_stat != '2') {
                $pending_with_data = $pending_data;
                if ($stat == '0') {
                    $status = 'Confirmation Stage (Request Raised)';
                    $color = 'Orange';
                } elseif ($stat != '1') {
                    $status = getstatus($con, 'payment_assign_cnfm_htry', 'parent_id', $entry_qry_result->id, 'stage_remark', 'status');
                    $color = 'Red';
                    $status = 'Confirmation Stage ('.$status.')';
                }
                $stage = $status;
            }
            echo "<tr>";
            echo "<td>{$i}</td>";
            echo "<td>{$orgns}</td>";
            echo "<td>{$accntname}</td>";
            echo "<td>{$accntnumber}</td>";
            echo "<td>{$bnkname}</td>";
            echo "<td>{$branchname}</td>";
            echo "<td>{$empdetails->fullname}</td>";
            echo "<td>" . date('d-m-Y', strtotime($fetch->transac_dt)) . "</td>";
            echo "<td>" . ($fetch->pr_num ? $fetch->pr_num : 'Not Given') . "</td>";
            echo "<td>" . ($fetch->payee_name ? $fetch->payee_name : 'Not Given') . "</td>";
            echo "<td>" . ($fetch->transac_type ? $fetch->transac_type : 'Not Given') . "</td>";
            echo "<td>{$credit}</td>";
            echo "<td>{$debit}</td>";
            // echo "<td>{$stage}</td>";
            echo "<td>{$pending_with_data}</td>";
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
$mpdf->Output('UnassignedPayment.pdf', 'I');
exit;
?>