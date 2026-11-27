<?php 
ob_start();

$filename = "Gst_Assignment_Report_Excel.csv";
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
    
    $lineData = ["SL.NO","GSTIN Of Supplier","Trade/Legal Name","Invoice Number","Invoice Type","Invoice Date ","Invoice Value", "Place Of Supply", "Taxable Value", "Integrated Tax", "Central Tax", "State/UT Tax", "Cess", "GSTR-1/1A/IFF/GSTR-5 Filing Date", "Created by","Created On", "Status", "Stage"];
    
    fputcsv($output, $lineData);

    ////////////////////////////


    $i = 1;
    $url = "finance/gst_input_output/all_gst_inout_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {
        

        $gstin_of_supplier  = $fetch->gstin_of_supplier?: 'NA';
        $trade_legal_name   = $fetch->trade_legal_name?: 'NA'; 
        $invoice_number     = $fetch->invoice_number  ?: 'NA';
        $invoice_type       = $fetch->invoice_type  ?: 'NA';
        $invoice_value      = $fetch->invoice_value  ?: 'NA';
        $place_of_supply    = $fetch->place_of_supply  ?: 'NA';
        $reverse_charge     = $fetch->reverse_charge  ?: 'NA';
        $taxable_value      = $fetch->taxable_value  ?: 'NA';
        $igst               = $fetch->igst  ?: 'NA';
        $cgst               = $fetch->cgst  ?: 'NA';
        $sgst               =  $fetch->sgst  ?: 'NA';
        $cess               =  $fetch->cess  ?:'-';
        $return_period      =  $fetch->return_period  ?: 'NA';
        $reason             =  $fetch->reason  ?: 'NA';
        $tax_rate           =  $fetch->tax_rate  ?: 'NA';

        $created_by_id = $fetch->created_by;
        $createdby     = !empty(getAllemployeedetails($con, $created_by_id, true)) ? getAllemployeedetails($con, $created_by_id, true) : "Not Available";
        $filing_date   = (!empty($fetch->filing_date) && $fetch->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->filing_date)) : '0000-00-00';
        $invoice_date  = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->invoice_date)) : '0000-00-00';
        $irn_date      = (!empty($fetch->irn_date) && $fetch->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($fetch->irn_date)) : '0000-00-00';
        $created_on    = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';
        ////////////////////////////////////////////////////

        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->gst_appr_status;
        $stage_no        = $fetch->gst_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_gst_inout_approval";
        $fieldname       = "gst_inout_id";
        $refid           = $fetch->gst_inout_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;  

        $maintable       = 'fin_gst_inout';
        $maintbl_status  = 'gst_appr_status';
        $maintbl_stage   = 'gst_stage_no';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);


        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

                
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->gst_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
        $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_gst_inout_approval', 'gst_inout_id', $fetch->gst_inout_id, $stat, 'act_prsn','appr_status');
        }
        
        $st_style = $colors['style'];
        $stg_cl   = $colors['stage'];

        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
            $lineData = [$slno, $gstin_of_supplier, $trade_legal_name, $invoice_number, $invoice_type, $invoice_date, $invoice_value, $place_of_supply, $taxable_value,  $igst, $cgst, $sgst, $cess, $filing_date,  $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $gstin_of_supplier, $trade_legal_name, $invoice_number, $invoice_type, $invoice_date, $invoice_value,$place_of_supply, $taxable_value, $igst, $cgst, $sgst, $cess, $filing_date, $createdby, $created_on, $status, $data];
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