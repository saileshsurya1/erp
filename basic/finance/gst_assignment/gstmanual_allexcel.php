<?php 
ob_start();

$filename = "Gst_ManualAssignmnet_all_excel.csv";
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

    $i = 1;
    $url = "finance/gst_assignment/all_gstmanual_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);

    while ($fetch = mysqli_fetch_object($result)) {

        $bulk_excel_gstid = $fetch->bulk_excel_gstid ?: 'NA';
        $erp_gst_num    = $fetch->erp_gst_num ?: 'NA';
        $bill_type      = $fetch->bill_type ?: 'NA';
        $party_name     = $fetch->party_name ?: 'NA';
        $erp_invoice_number = $fetch->erp_invoice_number ?: 'NA';
        $erp_invoice_value  = $fetch->erp_invoice_value ?: 'NA';
        $req_no         = $fetch->req_no ?: 'NA';

        $bill_type_arr = [
            1 => 'Supplier',
            2 => 'Vendor',
            3 => 'Transporter'
        ];
        $bill_type = isset($bill_type_arr[$fetch->bill_type]) ? $bill_type_arr[$fetch->bill_type] : 'NA';

        $createdby  = strip_tags(getAllemployeedetails($con, $fetch->created_by) ?: 'NA');
        $created_on = (!empty($fetch->created_on) && $fetch->created_on != '0000-00-00 00:00:00') 
                        ? date('d-m-Y H:i:s', strtotime($fetch->created_on)) 
                        : '0000-00-00';

        $stat     = $fetch->manual_gst_appr_status;
        $stage_no = $fetch->manual_gst_stageno;
        $refid    = $fetch->gst_manual_id;

        $table      = "fin_manual_erpgst_histry";
        $fieldname  = "gst_manual_id";
        $refcolmn   = "appr_status";
        $getfield   = "stage_remark";

        $empid      = $fetch->created_by;
        $deptid     = getdeptid($con, $empid);
        $project_id = $fetch->project_id;
        $subproj_id = $fetch->subproject_id;
        $organization_id = $fetch->org_id;

        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, '', $empid , $table, $fieldname, $refid, $refcolmn, "stage_no","act_prsn",$organization_id, $group_id_nm, $group_id);

      
        $approver_values = explode(',', $employeeid);

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        $stageremark = getapprovalremark($con, $menuid, $table, $refid, $stage_no, $fieldname, '', '', '');

        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_gst_approveby'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, '', $empid, $table, $fieldname, "act_prsn", $refcolmn, 'id', $refid, "stage_no", $organization_id, $group_id_nm, $group_id, 'fin_manual_erpgst', 'manual_gst_appr_status', 'manual_gst_stageno')
                : statuswithother($con, 'fin_manual_erpgst_histry', 'gst_manual_id', $fetch->gst_manual_id, $stat, 'act_prsn','appr_status');
        }

        if ($pg_type == 'pending') {
            if (in_array($sessionid, $approver_values)) {

                $slno = $i++;
                fputcsv($output, [$slno, $req_no, $erp_gst_num, $bill_type, $party_name, $erp_invoice_number, $erp_invoice_value, $created_on, $createdby, $stageremark, $status, $data]);

                //  FIXED SUBHEADING
                fputcsv($output, []);
                fputcsv($output, ['===== Gst Upload Data =====']);

                fputcsv($output, ["", "", "Sl.No", "GSTIN Of Supplier", "Trade/Legal Name", "Invoice Number","Invoice Type", "Invoice Date", "Invoice Value", "Place Of Supply","Supply Attract Reverse Charge", "Taxable Value", "IGST", "CGST", "SGST", "Cess","GSTR Period"]);

                $sql_details = "SELECT * FROM fin_gst_inout_bulkupl WHERE id='{$fetch->bulk_excel_gstid}'";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                while ($row = mysqli_fetch_object($result_details)) {
                    $inv_date = (!empty($row->invoice_date) && $row->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->invoice_date)) : 'NA';

                    fputcsv($output, ["", "", $slno2++, $row->gstin_of_supplier, $row->trade_legal_name, $row->invoice_number, $row->invoice_type,
                        $inv_date, $row->invoice_value, $row->place_of_supply, $row->reverse_charge,
                        $row->taxable_value, $row->igst, $row->cgst, $row->sgst, $row->cess ,$row->return_period]);
                }

                //  ERP SUBHEADING FIXED
                fputcsv($output, []);
                fputcsv($output, ['===== Erp Data =====']);

                fputcsv($output, ["", "", "Gst Number", "Bill type", "Party name", "Invoice Number","Invoice Date", "Invoice Value", "Place Of Supply","Taxable Value", "IGST", "CGST", "SGST", "Cess"]);

                $sql_details = "SELECT * FROM fin_manual_erpgst WHERE bulk_excel_gstid='{$fetch->bulk_excel_gstid}'";
                $result_details = mysqli_query($con, $sql_details);

                while ($row = mysqli_fetch_object($result_details)) {
                    $inv_date = (!empty($row->invoice_date) && $row->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->invoice_date)) : 'NA';

                    fputcsv($output, ["", "", $row->gstin_of_supplier, $row->trade_legal_name, $row->invoice_number,
                        $inv_date, $row->invoice_value, $row->place_of_supply,
                        $row->taxable_value, $row->igst, $row->cgst, $row->sgst, $row->cess]);
                }
            }
        } else {
            $slno = $i++;
            fputcsv($output, [$slno, $req_no, $erp_gst_num, $bill_type, $party_name, $erp_invoice_number, $erp_invoice_value, $created_on, $createdby, $stageremark, $status, $data]);
            fputcsv($output, []);

            
            //*********************** */  FIXED SUBHEADING*******************//
            fputcsv($output, []);
            $center_title = array('', '', '', '', 'Gst Upload Data', '', '', '', '');
            fputcsv($output, $center_title);

            fputcsv($output, ["", "","GSTIN Of Supplier", "Trade/Legal Name", "Invoice Number","Invoice Type", "Invoice Date", "Invoice Value", "Place Of Supply","Supply Attract Reverse Charge", "Taxable Value", "IGST", "CGST", "SGST", "Cess","GSTR Period"]);

            $sql_details = "SELECT * FROM fin_gst_inout_bulkupl WHERE id='{$fetch->bulk_excel_gstid}'";
            $result_details = mysqli_query($con, $sql_details);
            $slno2 = 1;

            while ($row = mysqli_fetch_object($result_details)) {
                $inv_date = (!empty($row->invoice_date) && $row->invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->invoice_date)) : 'NA';

                fputcsv($output, ["", "", $row->gstin_of_supplier, $row->trade_legal_name, $row->invoice_number, $row->invoice_type,
                    $inv_date, $row->invoice_value, $row->place_of_supply, $row->reverse_charge,
                    $row->taxable_value, $row->igst, $row->cgst, $row->sgst, $row->cess ,$row->return_period]);
            }

            //********* */  ERP SUBHEADING FIXED**************************//
            fputcsv($output, []);

            $center_title = array('', '', '', '', 'Erp Data', '', '', '', '');
            fputcsv($output, $center_title);

            fputcsv($output, ["", "", "Gst Number", "Bill type", "Party name", "Invoice Number","Invoice Date", "Invoice Value", "Place Of Supply","Taxable Value", "IGST", "CGST", "SGST", "Cess"]);

            $sql_details = "SELECT * FROM fin_manual_erpgst WHERE bulk_excel_gstid='{$fetch->bulk_excel_gstid}'";
            $result_details = mysqli_query($con, $sql_details);

            while ($row = mysqli_fetch_object($result_details)) {
                $bill_type_arr = [
                    1 => 'Supplier',
                    2 => 'Vendor',
                    3 => 'Transporter'
                ];

                $bill_type = $bill_type_arr[$fetch->bill_type];  
                $inv_date = (!empty($row->erp_invoice_date) && $row->erp_invoice_date != '0000-00-00') ? date('d-m-Y', strtotime($row->erp_invoice_date)) : 'NA';

                fputcsv($output, ["", "", $row->erp_gst_num, $bill_type, $row->party_name,
                    $row->$erp_invoice_number, $inv_date,  $row->erp_invoice_value, $row->erp_pos,
                    $row->erp_taxable_value, $row->erp_igst, $row->erp_cgst, $row->erp_sgst, $row->erp_cess]);
            }
        }
    }
}

fclose($output);
ob_end_flush();
exit();
?>