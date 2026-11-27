<?php
require_once('../../config.php');
require_once('../../auth.php');
include_once('../../approvalmatrixfunction.php');

$filename = 'allbg_allexcel.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Organisation", "Prepared By", "Prepared Date", "Doc No.", "BG Date", "Bank Name", "BG Amount", "Expiry Date", "Department", "Issued To", "State", "Purpose", "In Favour Of", "claim Date", "Total Amount", "Sanction id", "Status", "Approval Details");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "mngbg") {
  $url = "finance/security/allbg.php";
  $menuid = getMenuById($con, $url);

  if ($total_data > 0) {
    $i = $start + 1;
    while ($fetch = mysqli_fetch_object($statement)) {
      $stat = $fetch->status;
      $stage_no = $fetch->stage_no;
      $dt1 = $fetch->created_on;
      $datefomat = getdateformat($con); //D-M-Y
      $dts = date($datefomat, strtotime($dt1));
      $dt2 = $fetch->bgexpr_dt;
      $datefomatx = getdateformat($con); //D-M-Y
      $dtx = date($datefomatx, strtotime($dt2));
      $dt3 = $fetch->bgclaim_dt;
      $datefomaty = getdateformat($con); //D-M-Y
      $dty = date($datefomaty, strtotime($dt1));
      $table = "fin_bg_enquiry_msgs";
      $fieldname = "bg_id";
      $refid = $fetch->id;
      $refcolmn = "bg_status";
      $empid = $fetch->created_by;
      $deptid = getdeptid($con, $empid);
      $project_id = '';
      $subproj_id = '';
      $request_amount = $fetch->bg_amnt;
      $approver_array = [];
      $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
      $approver_array[] = $employeeid;

      if ($stat == 0) {
        $status = 'Request Raised';
        $color = 'color:orange';
      } else {
        $getfield = "remarks";
        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
        $color = 'color:green';
      }
      if ($stat == 0 || $stat == 2) {
        $data = payliststatuswith($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
        $color1 = 'color:Red';
      } else {
        $data = statuswithother($con, 'fin_bg_enquiry_msgs', 'bg_id', $fetch->id, $stat, 'created_by');
        $color1 = 'color:Green';
      }

      $data = array($i, $fetch->orgn, $fetch->raiser, $dt1, $fetch->bgdoc_no, $fetch->bgd_dt, $fetch->bg_bnknm, $fetch->bg_amnt, $dtx, $fetch->dept_bg, $fetch->isuedto, $fetch->stte, $fetch->purpose_bg, $fetch->in_favour_of, $dty, $fetch->totl_amnt, $fetch->sanction_name, $status, $data);
      fputcsv($file, $data);
      $i++;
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

