<?php 
ob_start();

$filename = "Gst_ManualAssignment_Excel.csv";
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
    
    $lineData = ["SL.NO","Request No","Gst Number","Bill type","Party name","Invoice number","Invoice Value", "Created on", "Created by", "Status Details", "Status", "Stage"];
    
    fputcsv($output, $lineData);

    ////////////////////////////


    $i = 1;
    $url ="finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {
        
       
        $erp_gst_num    = $fetch->erp_gst_num ?: 'NA';
        $bill_type      = $fetch->bill_type ?: 'NA';
        $party_name     = $fetch->party_name ?: 'NA';
        $spname         = $fetch->spname ?: 'NA';
        $sname          = $fetch->sname ?: 'NA';
        $erp_invoice_number = $fetch->erp_invoice_number ?: 'NA';
        $erp_invoice_value  = $fetch->erp_invoice_value ?: 'NA';
        $req_no         = $fetch->req_no ?: 'NA';
        $invoice_date       = (!empty($fetch->invoice_date) && $fetch->invoice_date != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->invoice_date)) : '0000-00-00';
        $bill_type_arr = [
            1 => 'Supplier',
            2 => 'Vendor',
            3 => 'Transporter'
        ];

        $bill_type = $bill_type_arr[$fetch->bill_type];  
        $createdby       = strip_tags(getAllemployeedetails($con, $fetch->created_by) ?: 'NA');
        $created_on      = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

        $maintable       = 'fin_manual_erpgst';
        $maintbl_status  = 'manual_gst_appr_status';
        $maintbl_stage   = 'manual_gst_stageno';


        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->manual_gst_appr_status;
        $stage_no        = $fetch->manual_gst_stageno;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_manual_erpgst_histry";
        $fieldname       = "gst_manual_id";
        $refid           = $fetch->gst_manual_id;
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
        $group_q          = mysqli_query($con, "SELECT group_id FROM fin_manual_erpgst_histry WHERE id = '$refid'");


        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);


        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);

                
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_gst_approveby'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                : statuswithother($con, 'fin_manual_erpgst_histry', 'gst_manual_id', $fetch->gst_manual_id, $stat, 'act_prsn','appr_status');
        }
        
        $st_style = $colors['style'];
        $stg_cl   = $colors['stage'];

        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
            $lineData = [$slno, $req_no, $erp_gst_num, $bill_type, $party_name, $erp_invoice_number, $erp_invoice_value,  $created_on, $createdby, $stageremark, $status, $data];
                fputcsv($output, $lineData);
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $req_no, $erp_gst_num, $bill_type, $party_name, $erp_invoice_number, $erp_invoice_value,  $created_on, $createdby, $stageremark, $status, $data];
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