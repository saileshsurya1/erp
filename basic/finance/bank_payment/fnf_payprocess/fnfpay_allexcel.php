<?php 
ob_start();

$filename = "GSTR2B_All_Excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../../auth.php');
require_once('../../../config.php'); 
include_once('../../../approvalmatrixfunction.php');

// Check database connection
if (!$con) {
    die("Database connection failed");
}
ob_clean();

$output = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    
    $lineData = ["SL.NO","Organisation Name","Request No","Request By","Request Date","Purpose","Request To","Project Name","Total Amount","Beneficiary Name","Beneficiary Account","Beneficiary Bank","Bank Branch","IFSC Code","Beneficiary Sub Type","Beneficiary Code"];
    
    fputcsv($output, $lineData);

    ////////////////////////////
    $i = 1;
    while ($fetch = mysqli_fetch_object($result)) {

        $settlement_unique_id = $fetch->settlement_unique_id ?: 'NA';
        $organisation         = $fetch->organisation ?: 'NA';
        $pname                = $fetch->pname ?: 'NA';
        $final_amount         = $fetch->final_amount ?: 'NA';
        $settlement_remark    = $fetch->settlement_remark ?: 'NA';
        $account_no           = $fetch->account_no ?: 'NA';
        $banknm               = $fetch->banknm ?: 'NA';
        $domtic_ifsc          = $fetch->domtic_ifsc ?: 'NA';
        $branchnam            = $fetch->branchnam ?: 'NA';
        $benecode             = $fetch->benecode ?: 'NA';
        $sub_type             = 'EMPLOYEE ADVANCE';

        $allowed_ids  = array(1, 5, 10, 25, 50,74);
        $login_emp_id =  $_SESSION['ERP_SESS_ID'];

        $empname       = !empty(getAllemployeedetails($con, $fetch->emp_id, true)) ? getAllemployeedetails($con, $fetch->emp_id, true) : "Not Available";
        $createdby     = !empty(getAllemployeedetails($con, $fetch->created_by, true)) ? getAllemployeedetails($con, $fetch->created_by, true) : "Not Available";
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

            
        //====================================
            
       $slno = $i++;
       $lineData = [$slno, $organisation, $settlement_unique_id, $createdby, $created_on, $settlement_remark, $empname, $pname, $final_amount, $empname, $account_no, $banknm, $branchnam, $domtic_ifsc, $sub_type, $benecode]; 
       fputcsv($output, $lineData);
            
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>