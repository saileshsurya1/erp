<?php 
ob_start();

$filename =  "Bu_Finance_Duplicate_Statement_excel.csv";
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
    error_log("Database connection failed: " . mysqli_connect_error());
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

    $lineData = ["SL.NO", "Request No", "Statement Upload Date","Organisation","Bank Account Name", "Uploaded By", "Approval Status", "Pending With"];
    fputcsv($output, $lineData);

    $transactionHeader = [ "", "","SL.NO","Transaction Date","Account No.", "Amount Type", "Amount", "Payee Name", "Description","Reference", "Closing Balance","Duplicate Status"];

    //=============================================

    $i = 1;
    $url = "finance/payment/bu_duplicate_statement/all_bu_duplicate_sts_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {

        $previewId    = $fetch->preview_id ?? '';
        $organisation = $fetch->organisation ?: 'NA';
        $bankAccount  = $fetch->accnm ?: 'NA';
        $uploadDate   = !empty($fetch->upload_dt)? date(getdateformat($con), strtotime($fetch->upload_dt)): 'NA';

        $bankAccountNumber = $fetch->bank_account_number ?: 'NA';
        $status            = $fetch->dup_appr_status ?? 0;
        $uploadFile        = $fetch->upload_file ?: 'NA';
        $req_no            = $fetch->req_no ?: 'NA';

       $upload_by = !empty(getAllemployeedetails($con, $fetch->upload_by))? strip_tags(getAllemployeedetails($con, $fetch->upload_by)): "Not Available";
        
        //====================================================================
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->dup_appr_status;
        $stage_no        = $fetch->dup_stage_no;
        $dt              = $fetch->upload_dt;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_duplicate_stat_details_approval";
        $fieldname       = "dup_stat_id";
        $refid           = $fetch->dup_stat_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->upload_by;
        $deptid          = getdeptid($con, $empid);
        $stage_nm        = "stage_no";
        $statuscol       = "appr_status";
        $project_id      = $fetch->project_id;
        $subproj_id      = $fetch->subproject_id;
        $request_amount  = '';
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->orgnstn_id;
        $approver_array  = array();
        $main_tableid  = 'id';

        $maintable       = 'fin_dup_statement_preview';
        $maintbl_status  = 'dup_appr_status';
        $maintbl_stage   = 'dup_stage_no';

        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid     = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id,$group_id_nm,$group_id);                   
        $approver_array[] = $employeeid;

        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        
        if ($stat == 1) {
            $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->dup_approve_by'"));
            $data = "Approved By $upfetch->fullname";
        } else {
        $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, $main_tableid , $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
            : statuswithother($con, 'fin_duplicate_stat_details_approval', 'dup_stat_id', $fetch->dup_stat_id, $stat, 'act_prsn','appr_status');
        }
                        
        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $req_no, $uploadDate, $organisation, $bankAccount, $upload_by, $status, $data];
                fputcsv($output, $lineData);


                $centerHeading = array_fill( 0, count($transactionHeader), "");
                $centerHeading[intval(count($transactionHeader) / 2)] = "DUPLICATE TRANSACTION DETAILS";
                fputcsv($output, $centerHeading);

                fputcsv($output, $transactionHeader);

                $duplicatedupId = (int)$fetch->id;
                $duplicateQuery = mysqli_query(
                    $con,"SELECT *
                    FROM fin_duplicate_statement_details WHERE dup_preview_id = '$duplicatedupId'
                    ORDER BY
                        CASE
                            WHEN duplicate_type = '3' THEN 1
                            WHEN duplicate_type = '2' THEN 2
                            WHEN duplicate_type = '1' THEN 3
                            ELSE 4 END, id ASC");

                $rowNo = 1;
                $totalRecords = 0;
                if ($duplicateQuery) {
                    while ($row = mysqli_fetch_object($duplicateQuery)) {
                        $totalRecords++;
                        $displayDate = 'NA';
                        if (!empty($row->transac_dt)) {
                            $timestamp = strtotime($row->transac_dt);
                            if ($timestamp !== false) {
                                $displayDate = date( getdateformat($con),$timestamp);
                            }
                        }

                        $duplicateType = (string)($row->duplicate_type ?? '0');
                        switch ($duplicateType) {
                            case '1':
                                $duplicateStatus = 'Database Duplicate';
                                break;
                            case '2':
                                $duplicateStatus = 'Excel Duplicate';
                                break;
                            case '3':
                                $duplicateStatus = 'Excel + Database';
                                break;
                            default:
                                $duplicateStatus = 'Normal';
                                break;
                        }

                        $transactionRow = [ "", "",$rowNo++,$displayDate,$row->account_num ?? 'NA',
                        $row->transac_type ?? 'NA',
                        $row->transac_amt ?? 'NA',
                        $row->payee_name ?? 'NA',
                        $row->dscrptn ?? 'NA',
                        $row->reference ?? 'NA',
                        $row->closing_balance ?? 'NA', $duplicateStatus];
                        fputcsv($output, $transactionRow);
                    }
                    fputcsv($output, []);

                } else {
                    error_log("Duplicate transaction query failed: " . mysqli_error($con)
                    );
                }
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $req_no, $uploadDate, $organisation, $bankAccount, $upload_by, $status, $data];
            fputcsv($output, $lineData);

                $centerHeading = array_fill( 0, count($transactionHeader), "");
                $centerHeading[intval(count($transactionHeader) / 2)] = "DUPLICATE TRANSACTION DETAILS";
                fputcsv($output, $centerHeading);

                fputcsv($output, $transactionHeader);

                $duplicatedupId = (int)$fetch->id;
                $duplicateQuery = mysqli_query(
                    $con,"SELECT *
                    FROM fin_duplicate_statement_details WHERE dup_preview_id = '$duplicatedupId'
                    ORDER BY
                        CASE
                            WHEN duplicate_type = '3' THEN 1
                            WHEN duplicate_type = '2' THEN 2
                            WHEN duplicate_type = '1' THEN 3
                            ELSE 4 END, id ASC");

                $rowNo = 1;
                $totalRecords = 0;
                if ($duplicateQuery) {
                    while ($row = mysqli_fetch_object($duplicateQuery)) {
                        $totalRecords++;
                        $displayDate = 'NA';
                        if (!empty($row->transac_dt)) {
                            $timestamp = strtotime($row->transac_dt);
                            if ($timestamp !== false) {
                                $displayDate = date( getdateformat($con),$timestamp);
                            }
                        }

                        $duplicateType = (string)($row->duplicate_type ?? '0');
                        switch ($duplicateType) {
                            case '1':
                                $duplicateStatus = 'Database Duplicate';
                                break;
                            case '2':
                                $duplicateStatus = 'Excel Duplicate';
                                break;
                            case '3':
                                $duplicateStatus = 'Excel + Database';
                                break;
                            default:
                                $duplicateStatus = 'Normal';
                                break;
                        }

                        $transactionRow = [ "", "",$rowNo++,$displayDate,$row->account_num ?? 'NA',
                        $row->transac_type ?? 'NA',
                        $row->transac_amt ?? 'NA',
                        $row->payee_name ?? 'NA',
                        $row->dscrptn ?? 'NA',
                        $row->reference ?? 'NA',
                        $row->closing_balance ?? 'NA', $duplicateStatus];
                        fputcsv($output, $transactionRow);
                    }
                    fputcsv($output, []);

                } else {
                    error_log("Duplicate transaction query failed: " . mysqli_error($con)
                    );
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