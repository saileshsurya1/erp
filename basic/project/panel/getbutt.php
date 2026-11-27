
<?php include("../../config.php"); ?>


	<?php
	if(isset($_POST['prid'])) {
		  $prj = $_POST['prid'];
		 $sprj= $_POST['sprid'];

	  	$sql = "SELECT y.id FROM `prj_order` y, `prj_order_details` z  WHERE  y.project_name ='$prj' AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = '$sprj' AND y.status ='1'";
	  	$res = mysqli_query($con, $sql);
	    $row = mysqli_fetch_object($res); 
	     $id = $row->id;      	
	} 


$getpr_type = mysqli_query($con,"select ptype from prj_project where  id='$prj'");

	$gettype = mysqli_fetch_object($getpr_type); 

	$getprjtype = $gettype->ptype;

	if($getprjtype == 'RESCO' || $getprjtype == 'Powerplant')
	{
		 if($id!=''){
		 	$nqry = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE project_id = '$id'");
   $ftcq = mysqli_num_rows($nqry);
    if($ftcq == 0){ 
		?>

 <a href="bill_materialresco.php?id=<?=$id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b></a>

<?php
 }
 else{

 	?>

 	<a href="bill_materialresco.php?mat_id=<?=$id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b></a>	
<?php
 }
}
} 

else
{
	
 	$sql = "SELECT y.project_name,z.`sp_name`  FROM `prj_order` y, `prj_order_details` z  WHERE  y.project_name ='$prj' AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = '$sprj' AND y.status ='1' ";


 if($id!=''){

   $nqry = mysqli_query($con,"SELECT * FROM `prj_material_info` WHERE project_id = '$id'");
   $ftcq = mysqli_num_rows($nqry);
    if($ftcq == 0){ 

    $selvill = mysqli_query($con, "SELECT `project_id`,`subprj_id` FROM `prj_valuation` WHERE `project_id` = $prj AND `subprj_id` = $sprj AND `first_stage_aprrove`='1' and `second_stage_aprrove`='1' and  `status` = '1'");
	$countvill = mysqli_num_rows($selvill);
	if($countvill>0)
    {

   ?>   
  <a href="bill_material.php?id=<?=$id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b></a>
      
<?php
}
 else{
 	?>

<div class="col-lg-4">
		<div class="notes">
			<h5>No PROJECT VALUATION Found On this Sub-Project.Please Add PROJECT VALUATION in <a href="check_valuation.php" >PROJECT VALUATION </a> section.</h5>
		</div>
		
	</div>
	<?php
   }
  }
  

else{

/*$gqry = mysqli_query($con,"SELECT * FROM `prj_bill_material` WHERE `project_name` = '$id' and `first_aprv_status`!='0'");
   $ftcd = mysqli_num_rows($gqry);
   if($ftcd != '0'){ }*/
	?>
	 <a href="bill_material.php?mat_id=<?=$id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>ADD BOM</b></a>
<?php
  
 }
}
}
 
  ?>


