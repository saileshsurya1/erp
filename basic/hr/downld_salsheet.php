<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if (isset($_POST['dwnld_sheet']))
{
$month = $_POST['month'];

$filename = "salary_sheet.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
$lineData = array("Name","Location","Basic","HRA","Conveyance","Medical Allowance","SPL Allowance","Gross","Payble Days","Payble Gross","PF","TDS","Salary Advance","Food Coupon","Employee Mobile Policy","Net Take Home","Net Salary","PF Employer","CTC");
fputcsv($file,$lineData);

//Mysql query to get records from database.
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.


	$sql = mysqli_query($con,"SELECT x.*,y.`fullname`,z.`lname` FROM `hr_salary_slip` x,`mstr_emp`y,`hr_location` z,`hr_salary_allocation` a, `hr_assign_department` d WHERE x.`employee_name_id`=a.`emp_name_id` AND x.`employee_name_id`=d.`empname_id` AND x.`employee_name_id`=y.`id` AND d.`costcenter_id`=z.`id` AND x.`status`='1' AND x.`month_name`='".$month."' ORDER BY x.`id` DESC"); 
	$res = mysqli_fetch_object($sql);
	$unique= $sql->employee_name_id;

	  $query = mysqli_query($con , "SELECT x.*,y.`emp_name_id`,z.`gross_deduction`,z.`deduction_type` FROM `hr_salary_slip` x , `hr_salary_allocation` y,`hr_salary_deduction` z WHERE y.`unique_id` = z.`unique_id` AND x.`employee_name_id` = y.`emp_name_id` AND x.`status` = '1' AND x.`month_name`='".$month."'");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	//$user_arr = array();  
// While loop to fetch the records
while($row = mysqli_fetch_object($sql))
	{
		$tkt_no = $row->ticket_number;
		$cmplntby = $row->complaint_by;

		//////
		// $fch = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `main_complaints_assigned_to` x, `main_emp` y WHERE x.`cmplnt_assignedto`=y.`id` AND x.`ticket_number` = '".$row->ticket_number."' AND x.`cmplnt_assignedto` != ".$row->complaintby_id);

		// $i = 1;
		// while ($fdtls = mysqli_fetch_object($fch)) {
		// 	$assigns[] = '('.$i.') '.$fdtls->fullname;
		// 	$i++;
		// }
		// $fullname = implode("  ", $assigns); // Implode with comma value and insert into the column.
		// //////

		// $prjname = $row->pname;
		// $cmplnt = $row->complaint;
		// $status = $row->sname;
		// $created_on = $row->created_on;		
		
		// $lineData = array($tkt_no,$cmplntby,$fullname,$prjname,$cmplnt,$status,$created_on);
		// fputcsv($file,$lineData);
		
		// Emptying an Array before start a new loop.
		unset($assigns);
	}

fclose($file); 

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv;"); 

readfile($filename);

// deleting file
//unlink($filename);
exit();

  } else { 
?>
  <script type="text/javascript">location.href="complaints.php?msg=404"</script>
<?php }
}
?>