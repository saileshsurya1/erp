<?php
   require_once('../../config.php');
?>
<?php
   function getDtls($con , $scrchfld , $table , $tblcndtion , $srchcndtn)
   {
      $sqlqry = mysqli_query($con,"select $scrchfld from $table where $tblcndtion='$srchcndtn'") or die(mysqli_error($con));
      while ($fetchs = mysqli_fetch_object($sqlqry)) 
      {
         $returnfld = $fetchs->$scrchfld;
      }
      return $returnfld;
   }
   function getdateformat($con)
{ // get currency form dynamic table

    $getdateformatdetails = mysqli_query($con, "SELECT value FROM site_setting_tbl WHERE  `code`= 'df'");

    $getdate = mysqli_fetch_assoc($getdateformatdetails);

    return $getdate['value'];
}
if (session_id() == "") {
	session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$filename = 'arrear_pending.csv';
$file = fopen($filename, 'w');
$column_headers = array("Sl.No.", "Date", "From Month", "To Month", "Organization", "Location", "Department", "No. Of Employee", "NET");
fputcsv($file, $column_headers);
$query = $_POST['query'];
$pageName = $_POST['pageName'];
$_SESSION['pgNum'] = $page;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
$data = "";
if ($pageName == "Arrearpendinglist") {

	if ($total_data > 0) {
		$i = 1;
        while ($fetchm = mysqli_fetch_object($statement)) {
                $organ_name = !empty($fetchm->org_nm) ? getDtls($con, 'organisation', 'prj_organisation', 'id', $fetchm->org_nm): 'Not Available'; 
                $location = !empty($fetchm->loc_id) ? getDtls($con, 'lname', 'hr_location', 'id', $fetchm->loc_id): 'Not Available'; 
                $department = !empty($fetchm->dept_id) ? getDtls($con, 'dept_name', 'hr_department', 'id', $fetchm->dept_id): 'Not Available'; 
                $datefomat = getdateformat($con); //D-M-Y
                $req_dts = date($datefomat, strtotime($fetchm->created_on));
                $from_month = date('M Y', strtotime($fetchm->frm_mnth));
                $to_month = date('M Y', strtotime($fetchm->to_month));
                $allquery1 = mysqli_query($con,"SELECT COUNT(*) as numemp FROM `hr_employee_salary_arrear_report` WHERE `unique_id`='$fetchm->id'");
                $result = mysqli_fetch_object($allquery1);
                $emp_no = $result->numemp;
              $data = array($i, $req_dts, $from_month, $to_month, $organ_name, $location, $department, $emp_no, 'Rs. '.$fetchm->total_ctc_arrear_pay);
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
