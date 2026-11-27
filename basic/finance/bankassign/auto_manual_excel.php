<?php 
ob_start();


$filename = "Payment_Assign_statement_excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');


// Check database connection
if (!$con) {
    die("Database connection failed");
}

$output = fopen('php://output', 'w');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';


    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    
    if ($pg_type == 'all_match')  {
        $lineData = ["SL.NO", "Id","Matched Id","Payment Request No","Payment Mode","Type","UTR / Reference Number", "Transaction Type","Amount", "Organisation", "Bank Account Name", "Transaction Date", "Account Number", "Created by","Created on","Status", "Stage"];
    } else {
        $lineData = ["SL.NO", "Id","Matched Id","Payment Request No","Payment Mode","UTR / Reference Number", "Transaction Type","Amount", "Organisation", "Bank Account Name", "Transaction Date", "Account Number", "Created by","Created on","Status", "Stage"];
    }
   

    fputcsv($output, $lineData);

    ////////////////////////////


    $i = 1;
    $j = 1;
    $url = 'finance/bankassign/mngbankacc.php';
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $fbi_id             = $fetch->fbi_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $upload_file        = $fetch->upload_file  ?: 'NA';
        $reference          = $fetch->reference  ?: 'NA';
        $accnm              = $fetch->accnm  ?: 'NA';
        $account_num        = $fetch->account_num  ?: 'NA';
        $transac_type       = $fetch->transac_type  ?: 'NA';
        $transac_amt        = $fetch->transac_amt  ?: 'NA';
        $transac_dt         = (!empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00') ? date('d-m-Y', strtotime($fetch->transac_dt)) : 'NA';
        $dscrptn            = $fetch->dscrptn  ?: 'NA';
        $detail_id          = $fetch->detail_id  ?:'-';
        $pr_num             = $fetch->pr_num  ?: 'Not Found';
        $payment_mode       = $fetch->payment_mode  ?: 'Not Found';
        $created_by_id      = $fetch->upload_by;
        $createdby          = !empty(getAllemployeedetails($con, $created_by_id,true)) ? getAllemployeedetails($con, $created_by_id , true) : "Not Available";
        // $created_on         = (!empty($fetch->upload_dt) && $fetch->upload_dt != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '0000-00-00';                           
        $upload_file_link   = '<a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a>'; 
        $created_on         = !empty($fetch->upload_dt) && strtotime($fetch->upload_dt) ?  date('d-m-Y H:i:s', strtotime($fetch->upload_dt)) : '00-00-0000 00:00:00';
        $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';
        
        $stat = $fetch->is_approved;
        if ($fetch->is_approved == 0) {
            $approval_status = "<span style='font-weight: bold; color: #0ebaa2;'>Not Reviewed</span>";
        }
        else if ($fetch->is_approved == 1) {
            $approval_status = "<span style='font-weight: bold; color: green;'>Approved</span>";
        }
        else {
            $approval_status = "<span style='font-weight: bold; color: red;'>Rejected</span>";
        }
        if (($fetch->is_approved == 0) && ($_SESSION['ERP_SESS_ID'] == '43' || $_SESSION['ERP_SESS_ID'] == '520') ) { 
            $operation = "Review"; 
        } else {  
            $operation = "View"; 
        } 
        if($stat == '0') {
            $status = 'Request Raised';
            $color = 'color: Orange';
        }elseif ($stat == '6') {
                $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: red';
                $status = $status;
        }elseif ($stat != '1') {
                $status = getstatus($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, 'stage_remark', 'req_status');
                $color = 'color: purple';
                $status = $status;
        }elseif ($stat == '1') {
                $status = 'Approved';
                $color = 'color: green';
        }

        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $empid);
        $stage_no = $fetch->current_aprvl_stage;
        $prjid = '';
        $sprjid = '';
        $request_amount = '';
        $dtlstable = "bnkimp_req_aprvl_msg";// history table name
        $dtlsrefidcol = "request_id";// history table foreign key
        $getfield_id ="stat_msg_by";// history table approval id store feild
        $dtlsstatuscol = "req_status";// history table approval status
        $tblid = "id";// primary key of main table
        $refid = $fetch->fbi_id;
        $stageColumnHistory = "reqaprvstg";
        $orgn_id = $fetch->orgnstn_id;
    if($stat == 0 || $stat == 2) {
        $data =  payliststatuswith($con, $menuid, $stage_no, $stat, $prjid, $sprjid, $deptid,$request_amount, $empid,$dtlstable, $dtlsrefidcol, $getfield_id, $dtlsstatuscol, $tblid, $refid, $stageColumnHistory,$orgn_id);
    }else{
        $data = statuswithother($con, 'bnkimp_req_aprvl_msg', 'request_id', $fetch->id, $stat, 'stat_msg_by');
    }

    $st_style = $colors['style'];
    $stg_cl = $colors['stage'];
        if ($pg_type == 'all_match') {
            $slno = $i++;
            $lineData = [$slno, $fbi_id, $detail_id, $pr_num, $payment_mode,$type, $reference, $transac_type,  $transac_amt, $organisation, $accnm, $transac_dt, $account_num, $createdby,  $created_on, $status, $data];
            fputcsv($output, $lineData);
        }
        elseif ($pg_type == 'manual_match') {
                $slno = $i++;
                $lineData = [$slno, $fbi_id, $detail_id, $pr_num, $payment_mode, $reference, $transac_type,  $transac_amt, $organisation, $accnm, $transac_dt, $account_num, $createdby,  $created_on, $status, $data];
                fputcsv($output, $lineData);
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $fbi_id, $detail_id,$pr_num, $payment_mode,$reference, $transac_type,  $transac_amt, $organisation, $accnm, $transac_dt, $account_num, $createdby,  $created_on, $status, $data];
            fputcsv($output, $lineData);
        }
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>