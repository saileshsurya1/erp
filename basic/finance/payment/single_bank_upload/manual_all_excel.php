<?php 
ob_start();

$filename = "bank_upload_all_excel.csv";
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
$output   = fopen('php://output', 'w');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';
    

    $result = mysqli_query($con, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($con));
    }
    //=================================================================
    $lineData = ["SL.NO","Unique Id", "Id","Matched Id","PR Number","Payment Mode","Organisation", "Project", "Sub Project", "Import Status","Bank Account Name", "Created by", "Created on","Status", "Stage"];
    fputcsv($output, $lineData);
    //=============================================================================

    $i      = 1;
    $url    = "finance/payment/single_bank_upload/manual_match_report_list.php?lo_type=all_pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $bank_id            = $fetch->bank_id?: 'NA';
        $bank_account_name  = $fetch->bank_account_name?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $utr_number         = $fetch->utr_number  ?: 'NA';
        $account_number     = $fetch->account_number  ?: 'NA';
        $to_account_number  = $fetch->to_account_number  ?: 'NA';
        $amount_type        = $fetch->amount_type  ?: 'NA';
        $amount             = $fetch->amount  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $description        = $fetch->description  ?: 'NA';
        $bulk_import        = $fetch->bulk_import == 1 ? 'No' : ($fetch->bulk_import == 2 ? 'Yes' : 'NA');
        $createdby          = strip_tags(getAllemployeedetails($con, $fetch->manual_created_by) ?: 'NA');
        $created_on         = !empty($fetch->manual_created_on) && strtotime($fetch->manual_created_on) ? date('d-m-Y H:i:s', strtotime($fetch->manual_created_on)) : '00-00-0000 00:00:00';

        $transaction_date   = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date)  ?  date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : '00-00-0000 00:00:00';
        $upload_file        = $fetch->upload_file ?: 'NA';
        $import_id          =  $fetch->import_id  ?: 'Not Found';
        $details_id         =  $fetch->details_id  ?:'na';
        $pr_num             =  $fetch->pr_num  ?: 'na';
        $payment_mode       =  $fetch->payment_mode  ?: 'na'; 
        $manual_unique_id  =  $fetch->manual_unique_id  ?: 'na'; 

                            
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat           = $fetch->manual_appr_status;
        $stage_no        = $fetch->manual_stage_no;
        $dt              = $fetch->manual_created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "single_manual_statement_history";
        $fieldname       = "manual_id";
        $refid           = $fetch->match_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->manual_created_by;
        $deptid          = getdeptid($con, $empid);
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;

        $maintable       = 'single_manual_statement';
        $maintbl_status  = 'manual_appr_status';
        $maintbl_stage   = 'manual_stage_no';

        
        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;       
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn); 


        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manual_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                : statuswithother($con, 'single_manual_statement_history', 'manual_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
        }
        
        $st_style    = $colors['style'];
        $stg_cl      = $colors['stage'];


        if ($pg_type == 'all_pending') {
            $approver_values = explode(',', $approver_array[0]);
           
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno,$manual_unique_id, $details_id, $import_id, $pr_num, $payment_mode, $organisation, $pname, $spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["","","Sl.No", "Transaction Date", "Reference Number", "From Account Number", "To Account Number", "Amount Type", "Amount", "Payee Name", "Description"]); // detail header

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM single_statement_details WHERE parent_id = '{$fetch->bank_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $transaction_date2 = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date)  ? '="' . date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) . '"' : '00-00-0000 00:00:00';
                        $account_number2    = $row->account_number ?: 'NA';
                        $to_account_number2 = $row->to_account_number ?: 'NA';
                        $amount_type2       = $row->amount_type ?: 'NA';
                        $amount2            = $row->amount ?: 'NA';
                        $description2       = $row->description ?: 'NA';
                        $payee_name         = $row->payee_name ?: 'NA';

                        fputcsv($output, ["","",$slno2++,$transaction_date2, $utr_number,$account_number2,$to_account_number2, $amount_type2, $amount2, $payee_name ,$description2]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                // add two blank lines to separate next record visually
                fputcsv($output, []);
                fputcsv($output, []);

                // ================= Modification History Section =================
                    fputcsv($output, []); // blank line
                    $history_title = array('', '', '', '', 'Modification History', '', '', '', '');
                    fputcsv($output, $history_title);

                    fputcsv($output, ["","","Sl. No","New Reference ","Old Reference ","Modified By","Modified On"]);

                    $sql_history = "SELECT ms.* FROM single_manual_statement ms  WHERE ms.single_deatils_id = '{$fetch->details_id}'  ORDER BY ms.id ASC";

                    $result_history = mysqli_query($con, $sql_history);
                    $slno3 = 1;
                    if (mysqli_num_rows($result_history) > 0) {
                        while ($row = mysqli_fetch_object($result_history)) {
                            $manual_created_on = (!empty($row->manual_created_on) && $row->manual_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manual_created_on)): 'NA';
                            $manual_created_by = strip_tags(getAllemployeedetails($con, $row->manual_created_by) ?: 'NA');

                            $old_utr = !empty($row->old_utr) ? $row->old_utr : 'NA';
                            $new_utr = !empty($row->new_utr) ? $row->new_utr : 'NA';
                            fputcsv($output, ["", "", $slno3++, $new_utr, $old_utr, $manual_created_by, $manual_created_on]);
                        }
                    } else {
                        fputcsv($output, ["","","No modification history found"]);
                    }

                    fputcsv($output, []);
                    fputcsv($output, []);
            }
        } else {
            $slno = $i++;
                $lineData = [$slno, $manual_unique_id, $details_id, $import_id, $pr_num, $payment_mode, $organisation, $pname, $spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); // blank line
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title);  // section title
                fputcsv($output, ["","","Sl.No", "Transaction Date", "Reference Number", "From Account Number", "To Account Number", "Amount Type", "Amount", "Payee Name", "Description"]); // detail header

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM single_statement_details WHERE parent_id = '{$fetch->bank_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $transaction_date2 = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date)  ? '="' . date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) . '"' : '00-00-0000 00:00:00';
                        $account_number2    = $row->account_number ?: 'NA';
                        $to_account_number2 = $row->to_account_number ?: 'NA';
                        $amount_type2       = $row->amount_type ?: 'NA';
                        $amount2            = $row->amount ?: 'NA';
                        $description2       = $row->description ?: 'NA';
                        $payee_name         = $row->payee_name ?: 'NA';

                        fputcsv($output, ["","",$slno2++,$transaction_date2, $utr_number ,$account_number2,$to_account_number2, $amount_type2,$amount2, $payee_name  $description2]);
                    }

                    ////////////////////modification histry
                    fputcsv($output, []); // blank line
                    $history_title = array('', '', '', '', 'Modification History', '', '', '', '');
                    fputcsv($output, $history_title);

                    fputcsv($output, ["","","Sl. No","New Reference","Old Reference ","Modified By","Modified On"]);

                    $sql_history = "SELECT ms.* FROM single_manual_statement ms 
                                    WHERE ms.single_deatils_id = '{$fetch->details_id}' 
                                    ORDER BY ms.id ASC";

                    $result_history = mysqli_query($con, $sql_history);
                    $slno3 = 1;
                    if (mysqli_num_rows($result_history) > 0) {
                        while ($row = mysqli_fetch_object($result_history)) {
                            $manual_created_on = (!empty($row->manual_created_on) && $row->manual_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manual_created_on)): 'NA';
                            $manual_created_by = strip_tags(getAllemployeedetails($con, $row->manual_created_by) ?: 'NA');

                            $old_utr = !empty($row->old_utr) ? $row->old_utr : 'NA';
                            $new_utr = !empty($row->new_utr) ? $row->new_utr : 'NA';
                            fputcsv($output, ["", "", $slno3++, $new_utr, $old_utr, $manual_created_by, $manual_created_on]);
                        }
                    } else {
                        fputcsv($output, ["","","No modification history found"]);
                    }
            }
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