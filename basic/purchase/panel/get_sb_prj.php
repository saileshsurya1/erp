<?php include("../../config.php"); ?>

<?php



	if(isset($_POST['p_id'])) { 



$prj_id = $_POST['p_id']; 



	                          

	        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_subproject` WHERE `pid`='$prj_id' AND `status`='1' ");





	        

	    ?>

				<option value="">------- Select --------</option>

				<?php while ($row = mysqli_fetch_object($sql_fetchs)) { 

					 echo "<option value='" . $row->id ."'>" . $row->spname."</option>";

				} }?>		

























































<?php

	if(isset($_POST['project_id'])) { 
$ptm_typ = $_POST['ptm_typ'];


$prj_id_nw = $_POST['project_id']; 

$s_id =  $_POST['s_id'];

if($ptm_typ == "MANUFACTURING"){
    
    //$ss = mysqli_query($con,"SELECT y.`reqno`,z.`spname` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE y.`project_name` = '$prj_id_nw' AND `sp_id`='$s_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office'");
    $ss = mysqli_query($con,"SELECT y.`id`,y.`Stock_Order_No`,z.`spname` FROM  `order_requirement_stock` y,`prj_subproject` z WHERE y.`Unit_Name` = '$prj_id_nw' AND y.`Plant_Name`='$s_id' AND y.`Plant_Name`=z.`id`  AND y.`Approve_status` = 'APPROVE'");
    ?>

				<option value="">------- Select --------</option>

				<?php while ($ll = mysqli_fetch_object($ss)) { 



				$sql_fetchm = mysqli_query($con,"SELECT sum(`Total_QTY`) as `all_fnl` FROM `order_requirement_product_details` WHERE  `Stock_id` = '".$ll->id."' GROUP BY `Stock_id`");

				$show = mysqli_fetch_object($sql_fetchm);

				$pr_nw_qry = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` ='".$ll->reqno."'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY  x.`pr_no`") ;




				
	if(mysqli_affected_rows($con)>0){
				$row1 = mysqli_fetch_object($pr_nw_qry);

					

				$tot_ord= $row1->all_odr;

				}else{

					$tot_ord= 0;

					}
					
				
      
      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='".$ll->reqno."' GROUP BY x.`pr_no`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
$tot_ord = $tot_ord + $tot_disp;
			    $pend_qty=$show->all_fnl - $tot_ord;				

				if($pend_qty>0){

					

					 echo "<option value='" .$ll->Stock_Order_No."'>" .$ll->Stock_Order_No."</option>";

				} }
} else{

	        //$ss = mysqli_query($con,"SELECT * FROM `prj_requisition` WHERE `project_name`='$prj_id_nw' AND `sp_id`='$s_id' AND `status`='1' AND `project_type`= 'Office' ");

	        $ss = mysqli_query($con,"SELECT y.`reqno`,z.`spname` FROM `prj_order` x, `prj_requisition` y,`prj_subproject` z, `prj_req_approval` a WHERE y.`project_name` = '$prj_id_nw' AND `sp_id`='$s_id' AND y.`unique_id` = a.`unique_id` AND a.`approve` = '1' AND y.`sp_id`=z.`id` AND x.`id` = y.`project_name` AND y.`status` = '1' AND y.`project_type` = 'Office'");



	        // echo "SELECT * FROM `prj_requisition` WHERE `project_name`='$prj_id_nw' AND `sp_id`='$s_id' AND `status`='1' AND `project_type`= 'Office'";

	    ?>

				<option value="">------- Select --------</option>

				<?php while ($ll = mysqli_fetch_object($ss)) { 



				$sql_fetchm = mysqli_query($con,"SELECT sum(`final_qty`) as `all_fnl` FROM `prj_requisition_bom` WHERE  `reqno` = '".$ll->reqno."' GROUP BY `reqno`");

				$show = mysqli_fetch_object($sql_fetchm);

				$pr_nw_qry = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` ='".$ll->reqno."'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY  x.`pr_no`") ;




				//$pr_nw_qry = mysqli_query($con, "SELECT SUM(`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` WHERE `pr_no` ='".$ll->reqno."' GROUP BY  `pr_no`") ;
	if(mysqli_affected_rows($con)>0){
				$row1 = mysqli_fetch_object($pr_nw_qry);

					

				$tot_ord= $row1->all_odr;

				}else{

					$tot_ord= 0;

					}
					
				/*	$pr_nw_qry3 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `pur_po_terms` z WHERE z.`status` = '1' AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = z.`unique_id` AND x.`pr_no` = '".$ll->reqno."' AND z.`status` = '1'   GROUP BY x.`pr_no`") ;

      if(mysqli_affected_rows($con)>0){
        $row3 = mysqli_fetch_object($pr_nw_qry3);
        $tot_req= $row3->all_odr;
    }else{
      $tot_req= 0;
      }
      */
      
      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='".$ll->reqno."' GROUP BY x.`pr_no`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
$tot_ord = $tot_ord + $tot_disp;
			    $pend_qty=$show->all_fnl - $tot_ord;				

				if($pend_qty>0){

					

					 echo "<option value='" .$ll->reqno."'>" .$ll->reqno."</option>";

				} }}}?>		