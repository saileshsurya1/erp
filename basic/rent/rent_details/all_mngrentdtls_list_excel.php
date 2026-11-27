<?php
ob_start();

$filename = "Rent_Details_Excel.csv";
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

    
    $lineData = ["SL.NO", "Rent Code", "Rent Rate", "Owner", "Organisation", "Project", "Sub Project", "Rent Start Date","Rent End Date","Created By", "Created On","Status","Approval Status Details"];


    fputcsv($output, $lineData);

    ////////////////////////////


    $i = 1;
    $url = "rent/rent_details/mng_rent_apprvl.php";
    $menuid = getMenuById($con, $url);
    while ($fetch = mysqli_fetch_object($result)) {
      $rent_code = $fetch->rent_code ?: 'Not Found';
      $rent_rate = $fetch->rent_rate ?: 'Not Found';
      $companynm = $fetch->companynm ?: 'Not Found';
      $organisation = $fetch->organisation ?: 'Not Found';
      $pname = $fetch->pname ?: 'Not Found';
      $spname = $fetch->spname ?: 'Not Found';
      $fullname = $fetch->fullname ?: 'Not Found';

       $rent_start_dt = $fetch->rent_start_dt;
      $rent_start_datefomat = getdateformat($con); //D-M-Y
      $rent_strt_dt = date($rent_start_datefomat, strtotime($rent_start_dt));


      $rent_end_dt = $fetch->rent_end_dt;
      $rent_end_datefomat = getdateformat($con); //D-M-Y
      $rent_ends_dt = date($rent_end_datefomat, strtotime($rent_end_dt));

      $rent_dtls_date = $fetch->created_on;
      $rent_dtls_datefomat = getdateformat($con); //D-M-Y
      $rent_dtls_dt = date($rent_dtls_datefomat, strtotime($rent_dtls_date));

      $refid = $fetch->id;
      $empid = $fetch->created_by;
      $url = "rent/rent_details/all_mng_rent_dtls.php";
      $stat = $fetch->ent_status;
      $stage_no = $fetch->stage_no;
      $dt = $fetch->created_at;
      $menuid = getmenubyid($con, $url);
      $stageno = $fetch->stage_no;
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $prj_id = $fetch->prj_id;
      $sp_id = $fetch->sp_id;
      $rent_rate = $fetch->rent_rate;
      $datefomat = getdateformat($con); //D-M-Y
      $dts = date($datefomat, strtotime($dt));
      $table = "rent_details_approval_history";
      $fieldname = "parent_id";
      $refid = $fetch->id;
      $refcolmn = "approve_status";
      $deptid = getdeptid($con, $empid);
      $approver_array = [];
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid);
      $approver_array[] = $employeeid;
      $getfield_id = "created_by";
      $statuscol = "approve_status";
      $tblid = "id";
      $orgn_id = $fetch->org_id;
      $stage_nm = "stage_no";

      $getfield = "remark";
      $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
      if ($stat == 1) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgeapproved';
        $bgColor = '#4ee1043d';
        $fontColor = '#419f0f';
        $color1 = 'primary';
      } elseif ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $prj_id, $sp_id, $deptid, $rent_rate, $empid, $table, $fieldname, $getfield_id, $statuscol, $tblid, $refid, $stage_nm, $orgn_id);
        $badgeClass = 'badgepending';
        $bgColor = '#fbb10f3d';
        $fontColor = '#cf8e09';
        $color1 = '#e8a807';
      } elseif ($stat == 6) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgecancelled';
        $bgColor = '#f5c0cd';
        $fontColor = '#ed063ed6';
        $color1 = 'red';
      } elseif ($stat == 4) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgereview';
        $bgColor = '#e7e7ff';
        $fontColor = '#696cff';
        $color1 = 'blue';
      } elseif ($stat == 3) {
        $data = statuswithother($con, 'rent_details_approval_history', 'parent_id', $refid, $stat, 'created_by');
        $badgeClass = 'badgereview';
        $bgColor = '#ffbe93';
        $fontColor = '#a74402';
        $color1 = '#fc5603';
      }
      $created_on = date('Y-m-d');
      $startdt = 60;
      $expdtt = date("Y-m-d", strtotime($fetch->rent_end_dt));
      $cdate = new DateTime($expdtt);
      $cdate->modify("-" . ($startdt) . " day");
      $bdate = $cdate->format('Y-m-d');
      $dbDate = $fetch->rent_end_dt;
        // $createdby = strip_tags(getAllemployeedetails($con, $fetch->created_by) ?: 'NA');

        // $created_on = !empty($fetch->created_on) && strtotime($fetch->created_on) 
        // ?  date('d-m-Y H:i:s', strtotime($fetch->created_on))
        // : '00-00-0000 00:00:00';

        // $transaction_date = !empty($fetch->transaction_date) && strtotime($fetch->transaction_date) 
        // ?  date('d-m-Y H:i:s', strtotime($fetch->transaction_date)) 
        // : '00-00-0000 00:00:00';
                            
        // $sessionid       = $_SESSION['ERP_SESS_ID'];
        // $stat            = $fetch->bank_statement_app_status;
        // $stage_no        = $fetch->bank_statemen_stage_no;
        // $dt              = $fetch->created_on;
        // $datefomat       = getdateformat($con); //D-M-Y
        // $dts             = date($datefomat, strtotime($dt));
        // $table           = "single_statement_details_history";
        // $fieldname       = "single_statement_id";
        // $refid           = $fetch->rent_code;
        // $refcolmn        = "appr_status";
        // $getfield        = "stage_remark";
        // $empid           = $fetch->created_by;
        // $deptid          = getdeptid($con, $empid);
        // $approver_array  = array();
        // $project_id      = $fetch->project_id;
        // $subproj_id      = $fetch->subproject_id;
        // $request_amount  = $fetch->amount;
        // $hstg_nm         = "stage_no";
        // $dtlsapprovercol = "act_prsn";
        // $organization_id = $fetch->organization_id;
        // $maintable       = 'single_statement_main_details';
        // $maintbl_status  = 'bank_statement_app_status';
        // $maintbl_stage   = 'bank_statemen_stage_no';

        // $group_id_nm = "group_id";
        // $where = "$fieldname = '$refid' ORDER BY id DESC LIMIT 1";
        // $group_id = getDbResult($con, $group_id_nm, $table, $where);

        // $employeeid       = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid , $table, $fieldname, $refid, $refcolmn, $hstg_nm,$dtlsapprovercol,$organization_id, $group_id_nm, $group_id);

        // $approver_array[] = $employeeid;
        
        // $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        

        // if ($stat == 1) {
        //     $upfetch = mysqli_fetch_object(mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->bank_statemen_approve_by'"));
        //     $data = "Approved By $upfetch->fullname";
        // } else {
        //      $data = ($stat == 0 || $stat == 2)
        //         ?payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $table, $fieldname, $dtlsapprovercol, $refcolmn, 'id', $refid, $hstg_nm, $organization_id, $group_id_nm, $group_id, $maintable, $maintbl_status, $maintbl_stage)
        //         : statuswithother($con, 'single_statement_details_history', 'single_statement_id', $fetch->rent_code, $stat, 'act_prsn','appr_status');
        // }


        $st_style = $colors['style'];
        $stg_cl = $colors['stage'];
            $slno = $i++;
            $lineData = [$slno, $rent_code,  $rent_rate, $companynm, $organisation, $pname, $spname, $rent_strt_dt,$rent_ends_dt, $fullname, $rent_dtls_dt, $status, $data];
            fputcsv($output, $lineData);
    }

    if (mysqli_num_rows($result) == 0) {
        error_log("No rows returned by query");
    }
}

fclose($output);
ob_end_flush();
exit();
?>