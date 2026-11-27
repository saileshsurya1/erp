<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	$ptm_typ = $_POST['ptm_typ'];
$spid = $_POST['sp_id'];
	if(isset($_POST['sp_id'])) { 
	    echo '<option value="">------- Select PR--------</option>';

if($ptm_typ == 'EPC'){
 
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT y.`reqno` FROM `prj_order` x, `prj_requisition` y, `prj_req_approval` a WHERE x.`project_name` = '$id' AND y.`sp_id`= '$spid' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' ");


	        
	    ?>
				
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) {
				 echo "<option value='" . $row['reqno'] ."'>" . $row['reqno']."</option>";
				} ?>		
			 
		
<?php } else if($ptm_typ == 'CMC'){

 $nw_qr = mysqli_query($con,"SELECT x.* FROM `main_pr_req` x WHERE  x.`approval`= '2'  AND x.`project_id`=".$id." AND x.`subprj_id` = ".$spid);
?>

				<?php while ($nw_ft = mysqli_fetch_object($nw_qr)) {
 echo "<option value='" . $nw_ft->cmcpr_no ."'>" .$nw_ft->cmcpr_no ."</option>";
				} ?>	
<?php }else if($ptm_typ == 'RESCOCMC'){
  
  $rsc_qry = mysqli_query($con,"SELECT x.* FROM `resco_pr_req` x WHERE  x.`approval`= '2' AND x.`project_id`=".$id." AND x.`subprj_id` = ".$spid);


	?>
	
				<?php while ($rsco_ft = mysqli_fetch_object($rsc_qry)) {
 echo "<option value='" . $rsco_ft->rescopr_no ."'>" .$rsco_ft->rescopr_no ."</option>";
				} ?>	

<?php }else if($ptm_typ == 'ASSETS'){
  
  $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$id);


	?>
	
				<?php while ($aset_ft = mysqli_fetch_object($aset_qry)) {
 echo "<option value='" . $aset_ft->aset_pr_no ."'>" .$aset_ft->aset_pr_no ."</option>";
				} ?>	

<?php }  else if($ptm_typ == 'CORPORATE'){
 
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT y.`reqno` FROM  `prj_requisition` y,`prj_project` z, `prj_req_approval` a WHERE y.`project_name` = '$id' AND y.`sp_id`= '$spid' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`project_name`=z.`id` AND y.`status` = '1' AND y.`project_type` = 'Office' ");


	        
	    ?>
				
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) {
				 echo "<option value='" . $row['reqno'] ."'>" . $row['reqno']."</option>";
				} ?>		
			 
		
<?php }
}
else if(isset($_POST['p_id'])) { 
   echo '<option value="">------- Select Sub Project--------</option>';

if($ptm_typ == 'EPC'){
 
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT z.`spname`, z.`id` FROM `prj_subproject` z WHERE z.`pid` = '$id' ");


	        
	    ?>
				
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) {
				 echo "<option value='" . $row['id'] ."'>" . $row['spname']."</option>";
				} ?>		
			 
		
<?php } else if($ptm_typ == 'CMC'){

 $nw_qr = mysqli_query($con,"SELECT y.`id`,y.`spname` FROM `prj_subproject` y WHERE y.`pid`=".$id);
?>

				<?php while ($nw_ft = mysqli_fetch_object($nw_qr)) {
 echo "<option value='" . $nw_ft->id ."'>" .$nw_ft->spname ."</option>";
				} ?>	
<?php }else if($ptm_typ == 'RESCOCMC'){
  
  $rsc_qry = mysqli_query($con,"SELECT y.`id`,y.`spname` FROM `prj_subproject` y WHERE y.`pid`=".$id);


	?>
	
				<?php while ($rsco_ft = mysqli_fetch_object($rsc_qry)) {
 echo "<option value='" . $rsco_ft->id ."'>" .$rsco_ft->spname ."</option>";
				} ?>	

<?php }  else if($ptm_typ == 'ASSETS'){
  
  


	?>
	
	<?php }else if($ptm_typ == 'CORPORATE'){
 
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT z.`spname`, z.`id` FROM  `prj_subproject` z WHERE z.`pid` = '$id' ");


	        
	    ?>
				
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) {
				 echo "<option value='" . $row['id'] ."'>" . $row['spname']."</option>";
				} ?>		
			 
		
<?php }
}

	if(isset($_POST['sp1_id'])) { 



$subproid = $_POST['sp1_id'];

			$sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.* FROM `prj_sub_bms` z,`prj_order` w, `prj_project` e WHERE w.`project_name` = e.`id` AND z.`sproject_id` = '$subproid' AND e.`id` = '$id' ORDER BY z.id DESC  ");
			

	        
	    ?>
	      
				<option value="">------- Select Sub BMS--------</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) {
				 echo "<option value='" . $row['id'] ."'>" . $row['sub_bms']."</option>";
				} ?>		
			 
		
<?php } 

?>


