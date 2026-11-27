<?php 
// Start output buffering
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
    if ($pg_type == 'pending' || $pg_type == 'recheck' || $pg_type == 'hold') {
        $lineData = ["SL.NO", "Organisation", "Project", "Sub Project", "Import Status", "Bank Account Name", "Created by", "Created on","Status", "Stage"];
    }elseif (in_array($pg_type, ['auto_matching'])) {
        $lineData = ["SL.NO", "Id","Matched Id","PR Number","Payment Mode","Type","Organisation", "Project", "Sub Project", "Import Status","Bank Account Name", "Created by", "Created on","Status", "Stage"];
    }
    elseif (in_array($pg_type, ['manual_matching'])) {
        $lineData = ["SL.NO", "Id","Matched Id","PR Number","Payment Mode","Organisation", "Project", "Sub Project", "Import Status","Bank Account Name", "Created by", "Created on","Status", "Stage"];
    } else {
        $lineData = ["SL.NO", "Organisation", "Project", "Sub Project", "Import Status","Bank Account Name", "Created by", "Created on","Status", "Stage"];

    }
    fputcsv($output, $lineData);
    //=================================================================

    $i      = 1;
    $url    = "finance/payment/single_bank_upload/all_bank_upload_list.php?lo_type=pending";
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
        $createdby          = strip_tags(getAllemployeedetails($con, $fetch->created_by) ?: 'NA');
        $created_on         = !empty($fetch->created_on) && strtotime($fetch->created_on) ?  date('d-m-Y H:i:s', strtotime($fetch->created_on)): '00-00-0000 00:00:00';
        $transaction_date   = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date) ? date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : '00-00-0000 00:00:00';
        $upload_file        = $fetch->upload_file ?: 'NA';
        $fbi_id             = $fetch->fbi_id  ?: 'na';
        $details_id         = $fetch->details_id  ?:'na';
        $pr_num             = $fetch->pr_num  ?: 'na';
        $payment_mode       = $fetch->payment_mode  ?: 'na'; 
        $type               = ($fetch->auto_manual_type == '1') ? 'Manual' : 'Auto';

                            
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->bank_statement_app_status;
        $stage_no        = $fetch->bank_statemen_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "single_statement_details_history";
        $fieldname       = "single_statement_id";
        $refid           = $fetch->bank_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        $approver_array  = array();
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->organization_id;
        $maintable       = 'single_statement_main_details';
        $maintbl_status  = 'bank_statement_app_status';
        $maintbl_stage   = 'bank_statemen_stage_no';

        $group_id_nm = "group_id";
        $where       = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id    = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;
        
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);

        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_statemen_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                : statuswithother($con, 'single_statement_details_history', 'single_statement_id', $fetch->bank_id, $stat, 'act_prsn','appr_status');
        }
        
        $st_style    = $colors['style'];
        $stg_cl      = $colors['stage'];


        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            

            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $organisation, $pname, $spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["","","Sl.No", "Unique ID", "Transaction Date", "Reference Number", "From Account Number", "To Account Number", "Amount Type", "Amount", "Payee Name", "Description"]);

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM single_statement_details WHERE parent_id = '{$fetch->bank_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $single_bank_unique_id = !empty($row->single_bank_unique_id) ? $row->single_bank_unique_id : 'NA';
                        $transaction_date2  = !empty($row->transaction_date) && strtotime($row->transaction_date) ? date('d-m-Y H:i:s', strtotime($row->transaction_date)): '00-00-0000 00:00:00';
                        $account_number2    = $row->account_number ?: 'NA';
                        $to_account_number2 = $row->to_account_number ?: 'NA';
                        $utr_number2        = !empty($row->utr_number) ? $row->utr_number : 'NA';
                        $amount_type2       = $row->amount_type ?: 'NA';
                        $amount2            = $row->amount ?: 'NA';                        
                        $description2       = $row->description ?: 'NA';
                        $payee_name         = $row->payee_name ?: 'NA';

                        fputcsv($output, ["","",$slno2++, $single_bank_unique_id, $transaction_date2, $utr_number2,$account_number2,$to_account_number2, $amount_type2,$amount2, $payee_name, $description2 ]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                // add two blank lines to separate next record visually
                fputcsv($output, []);
                fputcsv($output, []);
            }
        }elseif (in_array($pg_type, ['auto_matching'])) {
            $slno = $i++;
                $lineData = [$slno, $details_id, $fbi_id, $pr_num, $payment_mode,$type, $organisation, $pname, $spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["","","Sl.No", "Unique ID",  "Transaction Date", "Reference Number", "From Account Number", "To Account Number", "Amount Type", "Amount", "Payee Name", "Description"]); // detail header

                //========================================= fetch transaction details for this record
                $sql_details = "SELECT * FROM single_statement_details WHERE id = '{$fetch->details_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $single_bank_unique_id = !empty($row->single_bank_unique_id) ? $row->single_bank_unique_id : 'NA';
                        $transaction_date2     = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date) ?  date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : '00-00-0000 00:00:00';
                        $account_number2       = $row->account_number ?: 'NA';
                        $to_account_number2    = $row->to_account_number ?: 'NA';
                        $amount_type2          = $row->amount_type ?: 'NA';
                        $amount2               = $row->amount ?: 'NA';                   
                        $description2          = $row->description ?: 'NA';
                        $payee_name         = $row->payee_name ?: 'NA';

                        fputcsv($output, ["","",$slno2++, $single_bank_unique_id, $transaction_date2, $utr_number, $account_number2,$to_account_number2, $amount_type2, $amount2, $payee_name, $description2]);
                    }          
                fputcsv($output, []);
            }
        }
        elseif (in_array($pg_type, ['manual_matching'])) {
            $slno = $i++;
                $lineData = [$slno, $details_id, $fbi_id, $pr_num, $payment_mode, $organisation, $pname, $spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); // blank line
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title);  // section title
                fputcsv($output, ["","","Sl.No", "Unique ID",  "Transaction Date", "Reference Number", "From Account Number", "To Account Number", "Amount Type", "Amount", "Payee Name", "Description"]); // detail header

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM single_statement_details WHERE id = '{$fetch->details_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $single_bank_unique_id = !empty($row->single_bank_unique_id) ? $row->single_bank_unique_id : 'NA';
                        $transaction_date2     = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date) ?  date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : '00-00-0000 00:00:00';
                        $account_number2       = $row->account_number ?: 'NA';
                        $to_account_number2    = $row->to_account_number ?: 'NA';
                        $amount_type2          = $row->amount_type ?: 'NA';
                        $amount2               = $row->amount ?: 'NA';
                        $description2          = $row->description ?: 'NA';
                        $payee_name         = $row->payee_name ?: 'NA';

                        fputcsv($output, ["","",$slno2++, $single_bank_unique_id, $transaction_date2, $utr_number, $account_number2,$to_account_number2, $amount_type2,$amount2, $payee_name, $description2]);
                    }
                
                fputcsv($output, []);
            }
        }
         else {

            $slno = $i++;
                $lineData = [$slno, $organisation, $pname, $spname, $bulk_import, $bank_account_name, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); // blank line
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title);  // section title
                fputcsv($output, ["","","Sl.No","Unique ID",  "Transaction Date", "Reference Number", "From Account Number", "To Account Number", "Amount Type", "Amount", "Payee Name", "Description"]); // detail header

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM single_statement_details WHERE id = '{$fetch->details_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $single_bank_unique_id = !empty($row->single_bank_unique_id) ? $row->single_bank_unique_id : 'NA';
                        $transaction_date2     = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date)  ?  date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) : '00-00-0000 00:00:00';
                        $account_number2       = $row->account_number ?: 'NA';
                        $to_account_number2    = $row->to_account_number ?: 'NA';
                        $amount_type2          = $row->amount_type ?: 'NA';
                        $amount2               = $row->amount ?: 'NA';
                        $description2          = $row->description ?: 'NA';
                        $payee_name         = $row->payee_name ?: 'NA';

                        fputcsv($output, ["","",$slno2++, $single_bank_unique_id, $transaction_date2, $utr_number ,$account_number2,$to_account_number2, $amount_type2, $amount2, $payee_name, $description2]);
                    }              
                fputcsv($output, []);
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