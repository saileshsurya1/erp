<?php 
ob_start();

$filename = "ManulMatch_payment_all_excel.csv";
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
    
    $lineData = ["SL.NO", "Unique Id", "Id","Matched Id","PR Number","Payment Mode","Organisation", "Bank Account Name", "Created by", "Created on","Status", "Stage"];
    
    fputcsv($output, $lineData);

    ////////////////////////////


    $i      = 1;
    $url = "finance/bankassign/manual_match_bankassign/manual_payment_report_list.php?lo_type=pending_all";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $manualpay_id       = $fetch->manualpay_id?: 'NA';
        $accnm              = $fetch->accnm?: 'NA';
        $organisation       = $fetch->organisation?: 'NA'; 
        $upload_file        = $fetch->upload_file  ?: 'NA';
        $reference          = $fetch->reference  ?: 'NA';
        $account_num        = $fetch->account_num  ?: 'NA';
        $transac_type       = $fetch->transac_type  ?: 'NA';
        $transac_amt        = $fetch->transac_amt  ?: 'NA';     
        $transac_dt         = !empty($fetch->transac_dt) && $fetch->transac_dt != '0000-00-00' && $fetch->transac_dt != '0000-00-00 00:00:00'? date('d-m-Y ', strtotime($fetch->transac_dt)): 'NA';
        
        $fbi_id             =  $fetch->fbi_id  ?: 'Not Found';
        $details_id         =  $fetch->details_id  ?:'-';
        $pr_num             =  $fetch->pr_num  ?: 'Not Found';
        $payment_mode       =  $fetch->payment_mode  ?: 'Not Found';
        $new_utr            =  $fetch->new_utr  ?: 'Not Found';       
        $createdby          = strip_tags(getAllemployeedetails($con, $fetch->manualpay_create_by) ?: 'NA');
        $created_on         = (!empty($fetch->manualpay_created_on) && $fetch->manualpay_created_on != '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($fetch->manualpay_created_on)) : '0000-00-00';
        $upload_file_link   = '<a href="' . SITE_URL . '/basic/finance/excel_upload/' . $fetch->upload_file . '" download>' . $fetch->upload_file . '</a>';
        $paymanual_unique_id =  $fetch->paymanual_unique_id  ?: 'Not Found';
                            
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->manualpay_appr_status;
        $stage_no        = $fetch->manualpay_stage_no;
        $dt              = $fetch->manualpay_created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_manual_payment_approval";
        $fieldname       = "manualpay_id";
        $refid           = $fetch->manualpay_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->manualpay_create_by;
        $deptid          = getdeptid($con, $empid);
        $project_id      = $fetch->prj_id;
        $subproj_id      = $fetch->sub_id;
        $request_amount  = $fetch->amount;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;

        $maintable       = 'fin_manual_payment';
        $maintbl_status  = 'manualpay_appr_status';
        $maintbl_stage   = 'manualpay_stage_no';
        
        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);
        $approver_array[] = $employeeid;       
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn); 


        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->manualpay_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
            $data = ($stat == 0 || $stat == 2)
                ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
                : statuswithother($con, 'fin_manual_payment_approval', 'manualpay_id', $fetch->match_id, $stat, 'act_prsn','appr_status');
        }
        
        $st_style    = $colors['style'];
        $stg_cl      = $colors['stage'];


        if ($pg_type == 'pending_all') {
            $approver_values = explode(',', $approver_array[0]);
            

            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $paymanual_unique_id, $fbi_id, $details_id, $pr_num, $payment_mode, $organisation,  $accnm, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["","","Sl.No", "Transaction Date", "UTR/Reference Number", "Account Number",  "Amount Type", "Amount", "Description"]); // detail header

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM fin_banking_imports WHERE id = '{$fetch->fbi_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $transac_dt     = !empty($fetch->transac_dt) && strtotime($fetch->transac_dt) ?  date('d-m-Y H:i:s', strtotime($fetch->transac_dt)) : '00-00-0000 00:00:00';
                        $account_num    = $row->account_number ?: 'NA';
                        $transac_type   = $row->transac_type ?: 'NA';
                        $transac_amt    = $row->transac_amt ?: 'NA';
                        
                        $dscrptn        = $row->dscrptn ?: 'NA';
                        $reference      = $row->reference ?: 'NA';

                        fputcsv($output, ["","",$slno2++,$transac_dt, $reference, $account_num, $transac_type, $transac_amt, $dscrptn]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                   // ================= Modification History Section =================
                    fputcsv($output, []); // blank line
                    $history_title = array('', '', '', '', 'Modification History', '', '', '', '');
                    fputcsv($output, $history_title);

                    fputcsv($output, ["","","Sl. No","New UTR","Old UTR","Modified By","Modified On"]);

                    $sql_history = "SELECT * FROM fin_manual_payment   WHERE id = '{$fetch->manualpay_id}'  ORDER BY ms.id ASC";

                    $result_history = mysqli_query($con, $sql_history);
                    $slno3 = 1;
                    if (mysqli_num_rows($result_history) > 0) {
                        while ($row = mysqli_fetch_object($result_history)) {
                            $manualpay_created_on  = (!empty($row->manualpay_created_on) && $row->manualpay_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manualpay_created_on)): 'NA';
                            $manualpay_create_by   = strip_tags(getAllemployeedetails($con, $row->manualpay_create_by) ?: 'NA');
                            $old_utr               = !empty($row->old_utr) ? $row->old_utr : 'NA';
                            $new_utr               = !empty($row->new_utr) ? $row->new_utr : 'NA';
                            fputcsv($output, ["", "", $slno3++, $new_utr, $old_utr, $manualpay_create_by, $manualpay_created_on]);
                        }
                    } else {
                        fputcsv($output, ["","","No modification history found"]);
                    }

                    fputcsv($output, []);
            }
        } else {
            $slno = $i++;
                $lineData = [$slno,$paymanual_unique_id, $details_id, $fbi_id, $pr_num, $payment_mode, $organisation,  $accnm, $createdby, $created_on, $status, $data];
                fputcsv($output, $lineData);

                fputcsv($output, []); // blank line
                $center_title = array('', '', '', '', 'Statement Details', '', '', '', '');
                fputcsv($output, $center_title);  // section title
                fputcsv($output, ["","","Sl.No", "Transaction Date", "UTR/Reference Number", "Account Number",  "Transaction Type", "Amount", "Description"]); // detail header

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM fin_banking_imports WHERE id = '{$fetch->fbi_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                        $transac_dt         = !empty($fetch->transac_dt) && strtotime($fetch->transac_dt)  ? date('d-m-Y', strtotime($fetch->transac_dt)) : '00-00-0000 ';
                        $account_num        = $row->account_num ?: 'NA';
                        $transac_type       = $row->transac_type ?: 'NA';
                        $transac_amt        = $row->transac_amt ?: 'NA';
                        
                        $dscrptn            = $row->dscrptn ?: 'NA';
                        $reference          = $row->reference ?: 'NA';

                        fputcsv($output, ["","",$slno2++,$transac_dt, $reference , $account_num,  $transac_type, $transac_amt, $dscrptn]);
                    }

                // ================= Modification History Section =================
                    fputcsv($output, []); // blank line
                    $history_title = array('', '', '', '', 'Modification History', '', '', '', '');
                    fputcsv($output, $history_title);

                    fputcsv($output, ["","","Sl. No","New UTR","Old UTR","Modified By","Modified On"]);

                    $sql_history = "SELECT * FROM fin_manual_payment WHERE id = '{$fetch->manualpay_id}' ORDER BY id ASC";

                    $result_history = mysqli_query($con, $sql_history);
                    $slno3 = 1;
                    if (mysqli_num_rows($result_history) > 0) {
                        while ($row = mysqli_fetch_object($result_history)) {
                            $manualpay_created_on  = (!empty($row->manualpay_created_on) && $row->manualpay_created_on !== '0000-00-00 00:00:00') ? date('d-m-Y H:i:s', strtotime($row->manualpay_created_on)): 'NA';
                            $manualpay_create_by   = strip_tags(getAllemployeedetails($con, $row->manualpay_create_by) ?: 'NA');
                            $old_utr               = !empty($row->old_utr) ? $row->old_utr : 'NA';
                            $new_utr               = !empty($row->new_utr) ? $row->new_utr : 'NA';
                            fputcsv($output, ["", "", $slno3++, $new_utr, $old_utr, $manualpay_create_by, $manualpay_created_on]);
                        }
                    } else {
                        fputcsv($output, ["","","No modification history found"]);
                    }

                    fputcsv($output, []);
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

