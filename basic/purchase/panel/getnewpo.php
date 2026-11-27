<?php include("../../config.php"); ?>
<?php
	$id = $_POST['p_id'];
	if(isset($_POST['p_id'])) { 
$ptm_typ = $_POST['ptm_typ'];

if($ptm_typ == 'EPC'){
 
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT y.`reqno`,z.`spname` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE x.`project_name` = '$id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'EPC' ");


	        
	    ?>
				<option value="">------- Select --------</option>
				<?php while ($row = mysqli_fetch_array($sql_fetchs)) {
				$sql_fetchm = mysqli_query($con,"SELECT sum(y.`final_qty`) as `all_fnl` FROM `prj_requisition_bom` y WHERE  y.`reqno` = '".$row['reqno']."' GROUP BY y.`reqno`");
				$show = mysqli_fetch_object($sql_fetchm);
				$pr_nw_qry = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` ='".$row['reqno']."'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY  x.`pr_no`") ;
				$row1 = mysqli_fetch_object($pr_nw_qry);
				if(mysqli_affected_rows($con)>0){		
				$tot_ord= $row1->all_odr;
				}else{
					$tot_ord= 0;
					}
			    $pend_qty=$show->all_fnl - $tot_ord;				
				if($pend_qty>0){
					?>
					<?php echo "<option value='" . $row['reqno'] ."'>" . $row['reqno']."    (".$row['spname'].")"."</option>";
				}} ?>		
			 
		
<?php } else if($ptm_typ == 'CMC'){

 $nw_qr = mysqli_query($con,"SELECT x.*,y.`spname` FROM `main_pr_req` x,`prj_subproject` y WHERE x.`subprj_id`=y.`id` AND x.`approval`= '2'  AND x.`project_id`=".$id);
?>
<option value="">------- Select --------</option>
				<?php while ($nw_ft = mysqli_fetch_object($nw_qr)) {
$sql_fetchm = mysqli_query($con,"SELECT sum(y.`qty`) as `all_fnl` FROM `main_pr_req` x, `main_pr_req_detail` y WHERE  x.`cmcpr_no` = '".$nw_ft->cmcpr_no."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`cmcpr_no`");
				$show = mysqli_fetch_object($sql_fetchm);
				$pr_nw_qry = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` ='".$nw_ft->cmcpr_no."'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY  x.`pr_no`") ;
				$row1 = mysqli_fetch_object($pr_nw_qry);
				if(mysqli_affected_rows($con)>0){		
				$tot_ord= $row1->all_odr;
				}else{
					$tot_ord= 0;
					}
			    $pend_qty=$show->all_fnl - $tot_ord;
				if($pend_qty>0){	
				?>
					<?php echo "<option value='" . $nw_ft->cmcpr_no ."'>" .$nw_ft->cmcpr_no ." (".$nw_ft->spname.")"."</option>";
				}} ?>	
<?php }else if($ptm_typ == 'RESCO CMC'){
  
  $rsc_qry = mysqli_query($con,"SELECT x.*,y.`spname` FROM `resco_pr_req` x,`prj_subproject` y WHERE x.`subprj_id`=y.`id` AND x.`approval`= '2' AND x.`project_id`=".$id);


	?>
	<option value="">------- Select --------</option>
				<?php while ($rsco_ft = mysqli_fetch_object($rsc_qry)) {
$sql_fetchm = mysqli_query($con,"SELECT sum(y.`qty`) as `all_fnl` FROM `resco_pr_req` x, `resco_pr_req_details` y WHERE  x.`rescopr_no` = '".$rsco_ft->rescopr_no."' AND x.`unique_id` = y.`unique_id` GROUP BY x.`rescopr_no`");
				$show = mysqli_fetch_object($sql_fetchm);
				$pr_nw_qry = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` ='".$rsco_ft->rescopr_no."' AND a.`follow_up_status` NOT IN('4','8') GROUP BY  x.`pr_no`") ;
				$row1 = mysqli_fetch_object($pr_nw_qry);
				if(mysqli_affected_rows($con)>0){		
				$tot_ord= $row1->all_odr;
				}else{
					$tot_ord= 0;
					}
			    $pend_qty=$show->all_fnl - $tot_ord;
				if($pend_qty>0){
					?>
					<?php echo "<option value='" . $rsco_ft->rescopr_no ."'>" .$rsco_ft->rescopr_no ." (".$rsco_ft->spname.")"."</option>";
				}} ?>	

<?php }else if($ptm_typ == 'ASSETS'){
  
  $aset_qry = mysqli_query($con,"SELECT x.* FROM `aset_pr` x WHERE x.`status`= '1' AND x.`project`=".$id);


	?>
	<option value="">------- Select --------</option>
				<?php while ($aset_ft = mysqli_fetch_object($aset_qry)) {
$sql_fetchm = mysqli_query($con,"SELECT sum(y.`qty`) as `all_fnl` FROM `aset_pr` x, `aset_pr_detail` y WHERE  x.`aset_pr_no` = '".$aset_ft->aset_pr_no."' AND x.`id` = y.`last_id` GROUP BY x.`aset_pr_no`");
				$show = mysqli_fetch_object($sql_fetchm);
				$pr_nw_qry = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` ='".$aset_ft->aset_pr_no."'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY  x.`pr_no`") ;
				$row1 = mysqli_fetch_object($pr_nw_qry);
				if(mysqli_affected_rows($con)>0){		
				$tot_ord= $row1->all_odr;
				}else{
					$tot_ord= 0;
					}
			    $pend_qty=$show->all_fnl - $tot_ord;				
				if($pend_qty>0){
					?>
					<?php echo "<option value='" . $aset_ft->aset_pr_no ."'>" .$aset_ft->aset_pr_no ."</option>";
				}} ?>	

<?php }} 


?>


