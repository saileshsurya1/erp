<?php
// Santosh 01/08/2025
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
include_once('function.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

$filename = 'vendor_credit_limit_excel.csv';

$file = fopen($filename, 'w');

    // <!--dynamic th Start 22-09-2026-->        
    $maxApprover = getmaxapprover($con, 'prj_credit_lmt_vndr_approve', 'approve_by', 'prjm_id', 'status', 'stage');
    $approvalHeading = getApprovalCsvHeaders($maxApprover);
    // <!--dynamic th End 22-09-2026-->

    // 1. Define your base headers
    $headers = array("Sl.No.", "Request No", "Vendor Name", "From Date", "To Date (Expiry Date)", "Amount", "Created By", "Created On", "Status", "Status Details", "Stage Remark");

    $finalHeaders = array_merge($headers, $approvalHeading);
    fputcsv($file, $finalHeaders);
    
    
    

$query = $_POST['query'];

$result = mysqli_query($con, $query);
$total_results = mysqli_num_rows($result);

$i = 1;
if ($total_results > 0) {
    while ($fetch = mysqli_fetch_object($result)) {
        $row_data = array();
        $req_no = $fetch->req_no;
        $vendor_name = renderVendorOptions($con, $fetch->vndr_id, '', 'text');
        $from_date = date("d-m-Y", strtotime($fetch->fromdt));
        $to_date = date("d-m-Y", strtotime($fetch->todt_Expdt));
        $created_on = date("d-m-Y" . ' H:i:s', strtotime($fetch->created_on));
        $created_by_name = $fetch->created_by_name;

        $table = 'prj_credit_lmt_vndr_approve';
        $fieldname = 'prjm_id';
        $refid = $fetch->id;
        $getfield = "sts_remark";
        $statuscol = 'status';
        /* function to get status */
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $statuscol);

        $menuurl = "finance/CreditLimit/VendorCrl/vw_my_credit_limit_req_overall.php";
        $menuid = getMenuById($con, $menuurl);
        $stage_no = $fetch->stage;
        $stat = $fetch->status;
        $empid = $fetch->created_by;
        $deptid = getdeptid($con, $empid);
        $request_amount = $fetch->vendor_amount;
        $getfield_id = 'approve_by';
        $tblid = 'id';
        $stage_nm = "stage";

        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, $request_amount, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, '');
        } else {
            $data = statuswithother($con, $table, $fieldname, $refid, $stat, $getfield_id, $statuscol);
        }

        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $request_amount);
        
        
       
            // <!--dynamic th Start 22-09-2026-->
            $approver_array = getApprover_delay($con, 'prj_credit_lmt_vndr_approve', 'prjm_id', 'status', 'stage', 'approve_by', 'approve_date', $refid);
            $approvalData = getApprovalCsvData($approver_array, $maxApprover);
            // <!--dynamic th End 22-09-2026-->

           
            

         $row_data = array(
            $i,
            $req_no,
            $vendor_name,
            $from_date,
            $to_date,
            $request_amount,
            $created_by_name,
            $created_on,
            $status,
            $data,
            $stageremark
        );


        // Add dynamic approval columns
        $finalLineData = array_merge(
            $row_data,
            $approvalData
        );


        // Write complete row
        fputcsv(
            $file,
            $finalLineData
        );

        $i++;
    }
} else {
    $Error_message = ["NO RECORDS FOUND."];
    fputcsv($file, $Error_message);
}


fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");

readfile($filename);

// deleting file
unlink($filename);
exit();
