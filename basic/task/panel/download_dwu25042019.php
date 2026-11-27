<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_POST['smtdown_dwu']))
{
$emp_id = $_POST['emp_id'];

$filename = "work_update_sheet.csv";
// file creation
$file = fopen($filename,"w");


// Set column headers
    $lineData = array("By","Work Update","Reported On");
    fputcsv($file,$lineData);

//Mysql query to get records from database.
//You can customize the query to filter from particular date and month etc...Which will depends your database structure.

if($emp_id == 'ALL') { $sql = mysqli_query($con,"SELECT * FROM `task_dailywu` WHERE `status`='1' ORDER BY `id` desc"); }
else { $sql = mysqli_query($con,"SELECT * FROM `task_dailywu` WHERE `wupdateby_id`='".$emp_id."' AND `status`='1' ORDER BY `id` desc"); }

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	//$user_arr = array();  
// While loop to fetch the records
while($row = mysqli_fetch_object($sql))
	{
$lineData = array($row->wupdateby,$row->wupdate,$row->created_on);
fputcsv($file,$lineData);
	}

fclose($file); 


// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
//unlink($filename);
exit();

  } else { 
?>
  <script type="text/javascript">location.href="mngdailywu.php?msg=404"</script>
<?php }
}
?>