<?php 
ob_start();

$filename = "Gst_all_excel.csv";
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
$output   = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';
    

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }

    //////////////////////////////////////////////
    
    $lineData = ["SL.NO","Request No","GST No","Organisation","State", "Created by", "Created on", "Status Details", "Status", "Stage"];

    fputcsv($output, $lineData);
    ////////////////////////////


    $i      = 1;
    $url    = "finance/gst_input/all_gst_inout_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

       
        $gst_no          = $fetch->gst_no ?: 'NA';
        $organisation    = $fetch->organisation  ?: 'NA';
        $pname           = $fetch->pname  ?: 'NA';
        $spname          = $fetch->spname  ?: 'NA';
        $sname           = $fetch->sname  ?: 'NA';
        $req_no          = $fetch->req_no  ?: 'NA';  
        $createdby       = strip_tags(getAllemployeedetails($con, $fetch->created_by) ?: 'NA');
        $created_on      = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) : '0000-00-00';

                            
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
        $status           = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn); 
        $stageremark      = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, $stage_nm, $statuscol, $req_amount);



        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->gst_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                : statuswithother($con, 'fin_gst_inout_approval', 'gst_inout_id', $fetch->gst_inout_id, $stat, 'act_prsn','appr_status');
        }
        
        $st_style    = $colors['style'];
        $stg_cl      = $colors['stage'];


        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
           
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $req_no, $gst_no, $organisation, $sname, $createdby, $created_on, $stageremark, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '','', '', '', '', 'Gst Details', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["", "", "Sl.No", "GSTIN Of Supplier", "Trade/Legal Name", "Invoice Number","Invoice Type", "Invoice Date", "Invoice Value", "Place Of Supply","Reverse Charge", "Taxable Value", "IGST", "CGST", "SGST", "Cess","Return Period", "Filing Date", "ITC Availability", "Reason","Tax Rate", "Source", "IRN", "IRN Date"]); 

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM fin_gst_inout_bulkupl WHERE gst_inout_id  = '{$fetch->gst_inout_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $inv_date    = (!empty($row->invoice_date) && $row->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->invoice_date)) : 'NA';
                        $filing_date = (!empty($row->filing_date) && $row->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($row->filing_date)) : 'NA';
                        $irn_date    = (!empty($row->irn_date) && $row->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($row->irn_date)) : 'NA';

                        fputcsv($output, ["", "",$slno2++, $row->gstin_of_supplier, $row->trade_legal_name, $row->invoice_number, $row->invoice_type,
                                        $inv_date, $row->invoice_value, $row->place_of_supply, $row->reverse_charge,
                                        $row->taxable_value, $row->igst, $row->cgst, $row->sgst,$row->cess ,$row->return_period, $filing_date, $row->itc_availability,
                                        $row->reason, $row->tax_rate, $row->source, $row->irn, $irn_date]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                // add two blank lines to separate next record visually
                fputcsv($output, []);
                fputcsv($output, []);

                   
            }
        } else {
            $slno = $i++;
            $lineData = [$slno, $req_no, $gst_no, $organisation, $sname, $createdby, $created_on, $stageremark, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Gst Details', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["", "", "Sl.No", "GSTIN Of Supplier", "Trade/Legal Name", "Invoice Number","Invoice Type", "Invoice Date", "Invoice Value", "Place Of Supply","Reverse Charge", "Taxable Value", "IGST", "CGST", "SGST", "Cess","Return Period", "Filing Date", "ITC Availability", "Reason","Tax Rate", "Source", "IRN", "IRN Date"]); 

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM fin_gst_inout_bulkupl WHERE gst_inout_id  = '{$fetch->gst_inout_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $inv_date    = (!empty($row->invoice_date) && $row->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->invoice_date)) : 'NA';
                        $filing_date = (!empty($row->filing_date) && $row->filing_date != '0000-00-00') ? date('d-m-Y', strtotime($row->filing_date)) : 'NA';
                        $irn_date    = (!empty($row->irn_date) && $row->irn_date != '0000-00-00') ? date('d-m-Y', strtotime($row->irn_date)) : 'NA';

                        fputcsv($output, ["", "",$slno2++, $row->gstin_of_supplier, $row->trade_legal_name, $row->invoice_number, $row->invoice_type,
                                        $inv_date, $row->invoice_value, $row->place_of_supply, $row->reverse_charge,
                                        $row->taxable_value, $row->igst, $row->cgst, $row->sgst,$row->cess ,$row->return_period, $filing_date, $row->itc_availability,
                                        $row->reason, $row->tax_rate, $row->source, $row->irn, $irn_date]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                fputcsv($output, []);
                fputcsv($output, []);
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