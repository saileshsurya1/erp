

 <?php
 if(isset($_POST['ab'])&&isset($_POST['bc'])&& isset($_POST['cd']))
 {
 	$from_date = $_POST['ab'];
 	$to_date = $_POST['bc'];
 	$tech_id = $_POST['cd'];

?>
 <a href="download_tecnician_details.php?from_date=<?php echo $from_date;?>&to_date=<?php echo $to_date;?>&tech_id=<?php echo $tech_id;?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; margin-top: 7px; height: 25px; text-decoration:none;" ><b>Download</b></a>
 <button onClick='javascript:location.href="technician_ticketstatus.php"' class="btn btn-warning mr-2" style="font-weight: bold; float: right;margin-bottom: 20px;">Back to List</button>

 <?php
}
?>