<?php 
ob_start();

error_log("Starting Petty_cash_Account_all_excel.php");
error_log("POST data: " . json_encode($_POST));

$filename = "Petty_cash_Account_all_excel.csv";
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/csv");
header("Pragma: no-cache");
header("Expires: 0");

require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');
include_once('function.php');



error_reporting(E_ALL);

// Check database connection
if (!$con) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed");
}

$output   = fopen('php://output', 'w');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $pg_type   = isset($_POST["pg_type"]) ? $_POST["pg_type"] : '';
    $query     = isset($_POST["query"]) ? $_POST["query"] : '';
    
    // Log POST parameters
    error_log("pg_type: $pg_type");
    error_log("Final query: $query");

    $result = mysqli_query($con, $query);
    if (!$result) {
        error_log("Query failed: " . mysqli_error($con));
        die("Query failed: " . mysqli_error($con));
    }

    error_log("Rows returned: " . mysqli_num_rows($result));

    //////////////////////////////////////////////
    
    $lineData = ["SL.NO", "Unique Id","Account Number","Account Name","Bank & Branch","Organisation", "Account Type", "Max Transaction Limit", "HOCP Name","Account Operator Name" ,"Created by", "Created on", "Approval Status", "Pending With", "Status","Remark"];
    

    fputcsv($output, $lineData);
    error_log("Header written for pg_type=$pg_type : " . json_encode($lineData));

    ////////////////////////////


    $i     = 1;
    $url   = "finance/patty_acc_mapping/all_patty_request_list.php?lo_type=pending";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {
        error_log("Processing row: " . json_encode($fetch));

        $patty_id           = $fetch->patty_id?: 'NA';    
        $acc_name           = $fetch->acc_name?: 'NA';
        $acc_number         = $fetch->acc_number?: 'NA';
        $bank_branch        = $fetch->bank_branch?: 'NA';
        $organisation       = $fetch->organisation  ?: 'NA';
        $pname              = $fetch->pname  ?: 'NA';
        $spname             = $fetch->spname  ?: 'NA';
        $unique_id          = $fetch->unique_id?: 'NA';
        //$remark             = $fetch->remark?: 'NA';
        $active_status      = ($fetch->active_status == '1') ? 'Active' : 'Deactive';

        if ($fetch->acc_type == 1) {
            $acc_type = 'Bank';
        } elseif ($fetch->acc_type == 2) {
            $acc_type = 'Working Capital';
        } else {
            $acc_type = 'NA';
        }

        $hist = null;   
        if ($fetch->patty_appr_status == 6) {
            $hist = getApprovedHistory($con, $fetch->patty_id);
        }

        //=================================show account opertor
        $operatorIds = ($hist && !empty($hist->old_acc_operator_name))? $hist->old_acc_operator_name: $fetch->acc_operator_name;
        $acc_operator_names = [];
        foreach (explode(',', $operatorIds) as $empId) {
            $empId = trim($empId);
            if (!empty($empId)) {
                $empName = getAllemployeedetails($con, $empId,true);
                if ($empName) {
                    $acc_operator_names[] = $empName;
                }
            }
        }
        $acc_operator_name = '';
        foreach ($acc_operator_names as $key => $name) {
            $acc_operator_name .= ($key + 1) . '. ' . strip_tags($name) . "\n";
        }

        //===================================================================
        //=================================show operator name (oper_nm)
        $operNmIds = ($hist && !empty($hist->old_oper_nm)) ? $hist->old_oper_nm : $fetch->oper_nm;
        $oper_nm_names = [];
        foreach (explode(',', $operNmIds) as $empId) {
            $empId = trim($empId);
            if (!empty($empId)) {
                $empName = getAllemployeedetails($con, $empId);
                if ($empName) {
                    $oper_nm_names[] = $empName;
                }
        }
        }
        $oper_nm = '';
        foreach ($oper_nm_names as $key => $name) {
            $oper_nm .= ($key + 1) . '. ' . strip_tags($name) . "\n";
        }
        //=========================================================

        // $raw_acc_operator_name = ($hist && !empty($hist->old_acc_operator_name))? getAllemployeedetails($con, $hist->old_acc_operator_name): getAllemployeedetails($con, $fetch->acc_operator_name);
        // $acc_operator_name     = strip_tags($raw_acc_operator_name);

        $raw_createdby = ($hist && !empty($hist->old_created_by))? getAllemployeedetails($con, $hist->old_created_by) : getAllemployeedetails($con, $fetch->created_by);
        $createdby     = strip_tags($raw_createdby);

        $maxtransit_limit  = ($hist && !empty($hist->old_maxtransit_limit))? $hist->old_maxtransit_limit : $fetch->maxtransit_limit;
        $created_on        = ($hist && !empty($hist->old_created_on)) ? date('d-m-Y H:i:s', strtotime($hist->old_created_on)) : date('d-m-Y H:i:s', strtotime($fetch->created_on));
        $remark            = ($hist && !empty($hist->old_remark))? $hist->old_remark : $fetch->remark;
            
        
        
        ////////////////////////////////////////////////////////////////////

                            
        $sessionid       = $_SESSION['ERP_SESS_ID'];
        $stat            = $fetch->patty_appr_status;
        $stage_no        = $fetch->patty_stage_no;
        $dt              = $fetch->created_on;
        $datefomat       = getdateformat($con); //D-M-Y
        $dts             = date($datefomat, strtotime($dt));
        $table           = "fin_patty_cash_approval";
        $fieldname       = "patty_id";
        $refid           = $fetch->patty_id;
        $refcolmn        = "appr_status";
        $getfield        = "stage_remark";
        $empid           = $fetch->created_by;
        $deptid          = getdeptid($con, $empid);
        
        // $approver_array  = array();
        $project_id      = $fetch->prj_id;
        $subproj_id      = $fetch->subprj_id;
        $request_amount  = $fetch->maxtransit_limit;
        $hstg_nm         = "stage_no";
        $dtlsapprovercol = "act_prsn";
        $organization_id = $fetch->org_id;

        $maintable       = 'fin_patty_cash';
        $maintbl_status  = 'patty_appr_status';
        $maintbl_stage   = 'patty_stage_no';
        
        $group_id_nm = "group_id";
        $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        $group_id = getDbResult($con, $group_id_nm, $table, $where);

        $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id,$maintable, $maintbl_status, $maintbl_stage);
        $approver_array[] = $employeeid;       
        
        $isRejected   = ($stat == 6);
        $hasEditTrail  = (!empty($fetch->edit_version) && (int)$fetch->edit_version !== 0); 
        
        if ($isRejected && $hasEditTrail) {
          $status = getLatestApprovedStatus($con, $refid);

        }else{
          $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);    
        }
        
        
        // For stage...
        if ($isRejected  && $hasEditTrail) {
          $empRes = mysqli_query($con,  "SELECT fullname FROM mstr_emp WHERE id = '{$hist->old_approve_by}' LIMIT 1");
            $empRow = mysqli_fetch_object($empRes);
            $data = "Approved By " . ($empRow->fullname);
        }

         // For stage...
        elseif  ($stat == 1) {
          $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->patty_approve_by'"));
          $data = "Approved By $upfetch->fullname";
        }
         else {
          $data = ($stat == 0 || $stat == 2)
            ? payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm,$organization_id, $group_id_nm, $group_id)
            : statuswithother($con, 'fin_patty_cash_approval', 'patty_id', $fetch->patty_id, $stat, 'act_prsn','appr_status');
        }

        
        $displayStat = ($isRejected && $hasEditTrail) ? 1 : $stat;

        $colors   = isset($ColorOptions[$displayStat]) ? $ColorOptions[$displayStat] : $default;

          $st_style = $colors['style'];
          $stg_cl = $colors['stage'];


        if ($pg_type == 'pending') {
            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $slno = $i++;
                $lineData = [$slno, $unique_id, $acc_number,$acc_name, $bank_branch, $organisation, $acc_type, $maxtransit_limit, $acc_operator_name, $oper_nm, $createdby, $created_on, $status, $data, $active_status, $remark];
                fputcsv($output, $lineData);

                fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Modification Trail', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["","",'Sl.No',  'Status','Modified By','Modified On', 'IP Address']);

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM fin_pattycash_status_histry WHERE patty_id  = '{$fetch->patty_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                       
                        $ip_address     = $row->ip_address ?: 'NA';
                        $action_by      = !empty($row->action_by)? getAllemployeedetails($con, $row->action_by,true):'Not Available';
                        $active_status  = ($row->active_status == 1) ? 'Active' : (($row->active_status == 0) ? 'Deactive' : 'NA');
                        $action_time    = (!empty($row->action_time) && $row->action_time != '0000-00-00 00:00:00')? '="' . date('d-m-Y H:i:s', strtotime($row->action_time)) . '"' : '';

                        fputcsv($output, ["","",$slno2++, $active_status, $action_by, $action_time, $ip_address]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                fputcsv($output, []);
                fputcsv($output, []);
            }
        }
        else {
            $slno = $i++;
            $lineData = [$slno, $unique_id, $acc_number,$acc_name, $bank_branch, $organisation, $acc_type, $maxtransit_limit, $acc_operator_name,$oper_nm,  $createdby, $created_on, $status, $data, $active_status,$remark];
            fputcsv($output, $lineData);

            fputcsv($output, []); 
                $center_title = array('', '', '', '', 'Modification Trail', '', '', '', '');
                fputcsv($output, $center_title); 
                fputcsv($output, ["","",'Sl.No', 'Status','Modified By','Modified On', 'IP Address']);

                // fetch transaction details for this record
                $sql_details = "SELECT * FROM fin_pattycash_status_histry WHERE patty_id  = '{$fetch->patty_id}' ORDER BY id ASC";
                $result_details = mysqli_query($con, $sql_details);
                $slno2 = 1;

                if (mysqli_num_rows($result_details) > 0) {
                    while ($row = mysqli_fetch_object($result_details)) {
                       
                        $ip_address     = $row->ip_address ?: 'NA';
                        $action_by      = !empty($row->action_by)? getAllemployeedetails($con, $row->action_by,true):'Not Available';
                        $active_status  = ($row->active_status == 1) ? 'Active' : (($row->active_status == 0) ? 'Deactive' : 'NA');
                        $action_time    = (!empty($row->action_time) && $row->action_time != '0000-00-00 00:00:00')? '="' . date('d-m-Y H:i:s', strtotime($row->action_time)) . '"' : '';

                        fputcsv($output, ["","",$slno2++, $active_status, $action_by, $action_time, $ip_address]);
                    }
                } else {
                    fputcsv($output, ['No transaction details found.']);
                }

                // add two blank lines to separate next record visually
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

