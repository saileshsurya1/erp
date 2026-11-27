<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'approve_reassig_pmnt_Allexcel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", 'Request Number', "Employee Code", "Payment Request For", "Party Name", "Project Name", "Sub Project Name", "Organization Name", "Order No", "Request By", "Request Date", "Pay request Date", "Assign Date", "Bank Account Name", "Assign Amount", "Message", "Status", "Status Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$pmnt_type = $_POST['pmnt_type'];
$pageName = $_POST['pageName'];
$_SESSION['pmnt_type'] = $pmnt_type;
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "apprv_pmnt") {
    $url = "finance/payment/payment_reassign/apprve_pmnt_reassgn.php?pmnt_type=pending";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;

        $tender = '';
        $status = '';

        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->approve_status;
            $stage_no = $fetch->stage_no;

            $dt1 = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt1));
            $dtntm = explode(" ", $dt1);

            $dt = $fetch->payreq_dt;
            $datefomat = getdateformat($con); //D-M-Y
            $dts1 = date($datefomat, strtotime($dt));

            $dts2 = $fetch->assgn_dt;
            $datefomat = getdateformat($con); //D-M-Y
            $assgn_dts = date($datefomat, strtotime($dts2));

            $table = "fin_payment_reassgn_hstry_dtls";
            $fieldname = "payment_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->request_by;
            $deptid = getdeptid($con, $empid);
            $project_id = $fetch->prjct_id;
			$subproj_id = $fetch->sbprjct_id;
			$request_amount = $fetch->reqst_amnt;
            $tblid = "id";
            $approver_array = [];
            $dtlsapprovercol = "approve_by";
            $hstg_nm = "stage_no";
            $stageColNmHistory = 'stage_no';
            $orgn_id = '';
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $orgn_id);
            $approver_array[] = $employeeid;

            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $tblid, $refid, $stageColNmHistory, $orgn_id);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'fin_payment_reassgn_hstry_dtls', 'payment_id', $refid, $stat, 'approve_by', 'check_status');
                $color1 = 'color:Green';
            }
            
            $bankAcc = '="' . $fetch->accnm . '"';

            if ($pmnt_type == 'pending') {
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values)) {
                    $data = array($i, $fetch->request_no, $fetch->emp_code, $fetch->request_for, $fetch->party_name, $fetch->pname, $fetch->spname, $fetch->organisation, $fetch->order_num, $fetch->fullname, $dts . " " . $dtntm[1], $dts1, $assgn_dts, $bankAcc, $fetch->assgn_amnt, $fetch->message, $status, $data);
                    fputcsv($file, $data);
                    $i++;
                }
            } else {
                $data = array($i, $fetch->request_no, $fetch->emp_code, $fetch->request_for, $fetch->party_name, $fetch->pname, $fetch->spname, $fetch->organisation, $fetch->order_num, $fetch->fullname, $dts . " " . $dtntm[1], $dts1, $assgn_dts, $bankAcc, $fetch->assgn_amnt, $fetch->message, $status, $data);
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
