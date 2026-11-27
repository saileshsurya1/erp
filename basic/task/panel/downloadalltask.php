<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
if (isset($_GET['colname']))
{
$colname = mysqli_real_escape_string($con,$_GET['colname']);
$tname = mysqli_real_escape_string($con,$_GET['tname']);

$filename = "alltask-".date('d-m-Y(g-i-s)').".csv";
// file creation
$file = fopen($filename,"w");

// Set column headers
    $lineData = array("Task By","Task To","Task [ID] Name","Start Date","Expected Completion Date","Status");
    fputcsv($file,$lineData);

// Mysql query to get records from database.
// You can customize the query to filter from particular.

/******* Exceptional Query For Download... "cancelled" and "completed" status records will not come...  *******/
//$sql = mysqli_query($con,"SELECT * FROM `vw_task` WHERE `$colname` LIKE '%$tname%' AND `p_status` NOT IN ('4','5') AND `status`='1' ORDER BY `id` DESC");

$sql = mysqli_query($con,"SELECT * FROM `vw_task` WHERE `$colname` LIKE '%$tname%' AND `status`='1' ORDER BY `id` DESC");


// Return the number of rows in result set
  $count=mysqli_num_rows($sql);
  if($count > 0)
  {
	 
// While loop to fetch the records
while($fetch = mysqli_fetch_object($sql))
	{
		$taskby = $fetch->fullname;
		////
		
							$ftch_qry = mysqli_query($con, "SELECT x.*,y.fullname FROM `task_task_to` x, `mstr_emp` y where x.taskto_id = y.id AND x.taskto_id != ".$fetch->taskby_id." AND x.taskto_match_id = ".$fetch->taskto_match_id);
												
																				
										$k = 1;
										while($fch_taskto = mysqli_fetch_object($ftch_qry))
												{											
												
												$hold_datas[] = '('.$k.') '.$fch_taskto->fullname;
												
												$k++;
												} 
		$taskto = implode("  ", $hold_datas); // Implode with comma value and insert into the column.
		
		$taskname = '['.$fetch->id.']'.$fetch->task;
		$startdate = $fetch->sdate;
		$completedate = $fetch->cdate;
		$status = $fetch->sname;
		
		
		
		
		////
		
			$lineData = array($taskby,$taskto,$taskname,$startdate,$completedate,$status);
			fputcsv($file,$lineData);
			
			unset($hold_datas); // Emptying an Array before start a new loop.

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

  } else { 
?>
  <script type="text/javascript">location.href="alltask.php?msg=404"</script>
<?php }
}
?>