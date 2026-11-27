<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php // (1) Top Task Given List
if (isset($_GET['type']) && $_GET['type']=="taskgiver")
{
$filename = "top_task_giver_list.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Employee Name","No. Task Given");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Query For Download  *******/
$sql = mysqli_query($con,"SELECT x.`taskby_id`, count(*) as `cnt`,y.`fullname` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND y.`status`='1' GROUP BY x.`taskby_id` HAVING count(*) > 0  ORDER BY count(*) DESC");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		
		////
							$fullname = $fetch->fullname;
							$count = $fetch->cnt;
		
		
		////
		
			$lineData = array($fullname,$count);
			fputcsv($file,$lineData);
			
	}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
// unlink($filename);
exit();

} }
?>
<?php // (2) Top Task Taker List
if (isset($_GET['type']) && $_GET['type']=="tasktaker")
{
$filename = "top_task_taker_list.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Employee Name","No. Task Taken");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Query For Download  *******/
$sql = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `cnt`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) DESC");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		
		////
							$fullname = $fetch->fullname;
							$count = $fetch->cnt;
		
		
		////
		
			$lineData = array($fullname,$count);
			fputcsv($file,$lineData);
			
	}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
// unlink($filename);
exit();

} }
?>
<?php // (3) Top Task Performer List
if (isset($_GET['type']) && $_GET['type']=="taskperformer")
{
$filename = "top_task_performer_list.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Employee Name","No. Task Performer");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Query For Download  *******/
$sql = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `cnt`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE y.`p_status`=5 AND x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) DESC");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		
		////
							$fullname = $fetch->fullname;
							$count = $fetch->cnt;
		
		
		////
		
			$lineData = array($fullname,$count);
			fputcsv($file,$lineData);
			
	}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
// unlink($filename);
exit();

} }
?>
<?php // (4) Bottom Task Giver List
if (isset($_GET['type']) && $_GET['type']=="bottomtaskgiver")
{
$filename = "bottom_task_giver_list.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Employee Name","No. Task Given");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Query For Download  *******/
$sql = mysqli_query($con,"SELECT x.`taskby_id`, count(*) as `cnt`,y.`fullname` FROM `task_task` x, `mstr_emp` y WHERE x.`taskby_id`=y.`id` AND y.`status`='1' GROUP BY x.`taskby_id` HAVING count(*) > 0  ORDER BY count(*) ASC");


// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		
		////
							$fullname = $fetch->fullname;
							$count = $fetch->cnt;
		
		
		////
		
			$lineData = array($fullname,$count);
			fputcsv($file,$lineData);
			
	}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
// unlink($filename);
exit();

} }
?>
<?php // (5) Bottom Task Taker List
if (isset($_GET['type']) && $_GET['type']=="bottomtasktaker")
{
$filename = "bottom_task_taker_list.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Employee Name","No. Task Taken");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Query For Download  *******/
$sql = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `cnt`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) ASC");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		
		////
							$fullname = $fetch->fullname;
							$count = $fetch->cnt;
		
		
		////
		
			$lineData = array($fullname,$count);
			fputcsv($file,$lineData);
			
	}

fclose($file);

// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv; "); 

readfile($filename);

// deleting file
// unlink($filename);
exit();

} }
?>
<?php // (6) Bottom Task Performers List
if (isset($_GET['type']) && $_GET['type']=="bottomtaskperformer")
{
$filename = "bottom_task_performer_list.csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Employee Name","No. Task Performer");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Query For Download  *******/
$sql = mysqli_query($con,"SELECT x.`taskto_id`, count(*) as `cnt`, z.`fullname` FROM `task_task_to` x, `task_task` y, `mstr_emp` z WHERE y.`p_status`=5 AND x.`taskto_id`=z.`id` AND x.`taskto_match_id` = y.`taskto_match_id` AND x.`taskto_id`!=y.`taskby_id` AND z.`status`='1' GROUP BY x.`taskto_id` HAVING count(*) > 0 ORDER BY count(*) ASC");

// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		
		////
							$fullname = $fetch->fullname;
							$count = $fetch->cnt;
		
		
		////
		
			$lineData = array($fullname,$count);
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

} }
?>