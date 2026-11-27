<?php
require_once('../../../config.php');
require_once('payfunction.php');
global $con;
?>
<?php

if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'internalFundTransfer.csv';
$file = fopen($filename, 'w');
$column_headers = array("SN", "Request No", "From Project", "From Sub Project", "From Organization", "From Bank", "From Bank Account", "To Project", "To Sub Project", "To Organization", "To Bank", "To Bank Account", "Transfer Amount", "Responsible Person", "Created By", "Creation Date");
fputcsv($file, $column_headers);
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$query = $_POST['query'];
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
if ($pageName == "iftreq") {
    if ($total_data > 0) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {
            $from_project = !empty($fetch->from_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->from_project_id) : 'Not Available';
            $to_project = !empty($fetch->to_project_id) ? getDtls($con, 'pname', 'prj_project', 'id', $fetch->to_project_id) : 'Not Available';
            $from_subproject = !empty($fetch->from_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->from_sub_project_id) : 'Not Available';
            $to_subproject = !empty($fetch->to_sub_project_id) ? getDtls($con, 'spname', 'prj_subproject', 'id', $fetch->to_sub_project_id) : 'Not Available';
            $from_organ_name = !empty($fetch->from_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->from_org_id) : 'Not Available';
            $to_organ_name = !empty($fetch->to_org_id) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetch->to_org_id) : 'Not Available';
            $from_bnk_acc = !empty($fetch->from_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->from_acc_name_id) : 'Not Available';
            $to_bnk_acc = !empty($fetch->to_acc_name_id) ? getDtls($con, 'accnm', 'fin_bankaccount', 'id', $fetch->to_acc_name_id) : 'Not Available';
            $responsible_person = !empty($fetch->respose_person) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->respose_person) : 'Not Available';
            $created_by = !empty($fetch->created_by) ? getDtls($con, 'fullname', 'mstr_emp', 'id', $fetch->created_by) : 'Not Available';
            $from_bnk = !empty($fetch->from_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->from_bank_name_id) : 'Not Available';
            $to_bnk = !empty($fetch->to_bank_name_id) ? getDtls($con, 'bnkname', 'fin_bank', 'id', $fetch->to_bank_name_id) : 'Not Available';
            $dt = $fetch->created_at;
            $datefomat = getdateformat($con); //D-M-Y
            $req_dts = date($datefomat, strtotime($dt));
            $stat = $fetch->approval_status;
            $bnk_stat = $fetch->banking_status;
            $empid = $fetch->created_by;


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


            $bnk_status = '';
            $bnk_data = '';

            $data = array($i, $fetch->request_num, $from_project, $from_subproject, $from_organ_name, $from_bnk, $from_bnk_acc, $to_project, $to_subproject, $to_organ_name, $to_bnk, $to_bnk_acc, $fetch->transfer_amt, $responsible_person, $created_by, $req_dts);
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
