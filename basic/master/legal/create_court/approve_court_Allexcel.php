<?php
require_once('../../../config.php');
require_once('../../../auth.php');
include_once('../../../approvalmatrixfunction.php');
if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'court_all_excel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Court Type", "Court Name", "State", "District", "Phone No", "Email Id", "Address", "Court Description", "Created By", "Creation Date", "Status", "Status Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "crt_apprv") {
    $url = "master/legal/create_court/approve_court_type.php?court_type=pending";
    $menuid = getMenuById($con, $url);

    if ($total_data > 0) {
        $i = 1;

        $tender = '';
        $status = '';

        while ($fetch = mysqli_fetch_object($statement)) {
            $stat = $fetch->status;
            $stage_no = $fetch->stage_no;
            $dt1 = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt1));
            $dtntm = explode(" ", $dt1);
            if ($dt == '') {
                $dtc = "Not available";
            } else {
                $dts = date($datefomat, strtotime($dt));
            }
            $histry_dtls = "leg_create_court_history_dtls";
            $refcol_nm = "crt_court_id";
            $refid = $fetch->id;
            $refcolmn = "check_status";
            $empid = $fetch->created_by;
            $deptid = getdeptid($con, $empid);
            $project_id = '';
            $subproj_id = '';
            $request_amount = '';
            $tblid = "id";
            $approver_array = [];
            $dtlsapprovercol = "created_by";
            $hstg_nm = "stage_no";
            $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
            //$employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $refid, $refcolmn, $hstg_nm);
            $approver_array[] = $employeeid;
            if ($stat == 0) {
                $status = 'Request Raised';
                $color = 'color:orange';
            } else {
                $getfield = "remarks";
                $status = getstatus($con, $histry_dtls, $refcol_nm, $refid, $getfield, $refcolmn);
                $color = 'color:green';
            }
            if ($stat == 0 || $stat == 2) {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid, $histry_dtls, $refcol_nm, $dtlsapprovercol, $refcolmn, $tblid, $refid, $hstg_nm);
                $color1 = 'color:Red';
            } else {
                $data = statuswithother($con, 'leg_create_court_history_dtls', 'crt_court_id', $refid, $stat, 'created_by', 'check_status');
                $color1 = 'color:Green';
            }


            $approver_values = explode(',', $approver_array[0]);
            if (in_array($sessionid, $approver_values)) {
                $data = array($i, $fetch->court_type, $fetch->court_name, $fetch->sname, $fetch->distname, $fetch->phone_no, $fetch->email_id, $fetch->address, $fetch->crt_dscrption, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $status, $data);
                fputcsv($file, $data);
                $i++;
            } else {
                $data = array($i, $fetch->court_type, $fetch->court_name, $fetch->sname, $fetch->distname, $fetch->phone_no, $fetch->email_id, $fetch->address, $fetch->crt_dscrption, getAllemployeedetails($con, $fetch->created_by, true), $dts . " " . $dtntm[1], $status, $data);
                fputcsv($file, $data);
                $i++;
            }
        }
    }
}

fclose($file);
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=" . $filename);
header("Content-Type: application/csv");
header("Content-Type: text/html");
readfile($filename);
unlink($filename);
exit();
