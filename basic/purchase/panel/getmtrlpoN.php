<?php include("../../config.php");

session_start(); ?>



<?php 
if(isset($_POST['emp_id'])){
	$sql_fetchm = mysqli_query($con,"SELECT x.* FROM `hr_mobile_entry` x, `hr_mobile_assignrecovry` y WHERE x.`id` = y.`mob_id` AND y.`used_by` = ".$_POST['emp_id']);
	$show = mysqli_fetch_object($sql_fetchm);
	echo $show->mob_no;
}
  if(isset($_POST['p_id'])){
    $rid = $_POST['p_id'];
    $pr = $_POST['pr_id'];
$ptm_typ = $_POST['ptm_typ'];
$unique_id   =  $_SESSION['UNQ'];
 $prj_id = $_POST['prjId'];
 $subprj_id = $_POST['subPrjId'];
 $suplr_id = $_POST['suplrId'];
if($ptm_typ == 'EPC' || $ptm_typ == 'CORPORATE'){
    $sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`final_qty`)as `all_fnl`,z.`material_name`,z.`uom`,z.`hsn_code`,z.`id` as matide,x.`reqno` FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z WHERE x.`reqno` = '$rid' AND x.`unique_id` = y.`unique_id` AND z.`status`='1' AND y.`material_name` = z.`id` GROUP BY y.`material_name`");


    $j = 1;
?>
<div class="table-responsive">
<table class="table table-bordered table-hover" id="pr_dtls<?php echo $pr; ?>" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
	<th>UOM</th>
  <th>HSN</th>
	<th>Qty Raised</th>
	<th>Previously Ordered</th>	
    <th>Qty Pending</th>
    <th>Max Limit Qty</th>
	<th>Qty Order</th>
    
  </tr>

  <?php
      
    while($show = mysqli_fetch_object($sql_fetchm)){
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$rid'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
			
			$pr_nw_qry3 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND x.`pr_no` = '$rid' AND z.`status` = '1'  GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row3 = mysqli_fetch_object($pr_nw_qry3);
        $tot_req= $row3->all_odr;
    }else{
      $tot_req= 0;
      }

      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='$rid' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
       $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
      
      $tot_ord = $tot_ord + $tot_disp + $tot_req + $tot_raise;
	$pend_qty=$show->all_fnl - $tot_ord;
  $hsn = $show->hsn_code;
  ?>
<?php $c_date = date('Y-m-d');

      $fetch = mysqli_query($con,"SELECT `duration` FROM `prj_po_llp_duration_master` WHERE `status`='1' ORDER BY `id` DESC");

      $row = mysqli_fetch_array($fetch);



      $lpp_end_dt = date ("Y-m-d", strtotime ($c_date ."-".$row['duration']." days"));

     $ftqry = "SELECT L.* FROM (SELECT a.`qty`, z.`created_on`, z.`rfq_no` AS req_no, IF(z.`status` = '1', 'CS Approval', '') AS approval FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a, `prj_rfq` b, `prj_supplier` c WHERE x.`rfq_no`=y.`rfq_no` AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND x.`status`='1' AND b.`rfq_no` = x.`rfq_no` AND z.`supl_name` = c.`id` AND a.`matid`='$show->matide' AND z.`created_on` > '$lpp_end_dt'  AND b.`prj_id` = '$prj_id' AND b.`sp_id` = '$subprj_id' AND c.`old_id` = '$suplr_id'  AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION ALL SELECT t.`qty`,s.`created_on`,s.`req_no_rr` AS req_no, IF(s.`status` = '1', 'Rate Request Approval', '') AS approval FROM `pur_rate_request` s,`pur_rate_request_materials` t, `prj_supplier` u WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND z.`supl_name` = u.`id` AND t.`material_id`='$show->matide' and s.`status`='1' AND s.`created_on` > '$lpp_end_dt' AND s.`prj_id` = '$prj_id' AND s.`sub_prjct` = '$subprj_id' AND u.`old_id` = '$suplr_id' ) as L  ORDER BY L.`created_on` DESC LIMIT 0, 1";

      $result = mysqli_query($con,$ftqry);

      if(mysqli_num_rows($result)>0){

      $fetchs = mysqli_fetch_object($result);

      
        $req_no = $fetchs->req_no;
      
      $pr_nw_qry1 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND a.`status`='1' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = a.`unique_id` AND y.`req_no` = '$req_no'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
  if(mysqli_affected_rows($con)>0){
    
    $row1 = mysqli_fetch_object($pr_nw_qry1);
    $tot_ord1= $row1->all_odr;
    }else{
      $tot_ord1= 0;
      }
      $pr_nw_qry31 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`req_no` = '$req_no' AND z.`status` = '1'  GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row31 = mysqli_fetch_object($pr_nw_qry31);
        $tot_req1= $row31->all_odr;
    }else{
      $tot_req1= 0;
      }
      $pr_nw_qry11 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z, `prj_quotation_material` a  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr` = a.`matid` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND a.`req_no` = '$req_no' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row21 = mysqli_fetch_object($pr_nw_qry11);
        $tot_disp1= $row21->all_odr;
    }else{
      $tot_disp1= 0;
      }


  

    $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
      $tot_ord1 = $tot_ord1 + $tot_disp1 + $tot_req1 + $tot_raise;
  $max_qty=$fetchs->qty - $tot_ord1;
}else{$max_qty = 0;}
      ?>
  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $j; ?>" name="choose_mat[]" value="" <?php if($pend_qty<=0 || $hsn=='' || $max_qty <=0){ echo 'disabled';} ?>> <?php echo $show->material_name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $j; ?>" name="material_id[]" value="<?php echo $show->matide; ?>" disabled> 
        <!-- <input type="hidden" name="unique_id" id="unique_id" value="<?php //echo $random; ?>"> -->
     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $j; ?>" class="form-control" value="<?php echo $show->reqno; ?>" disabled> 
  </td>
      <td>

      <input type="text" name="uom[]" id="uom<?php echo $j; ?>"  class="form-control" value="<?php echo $show->uom; ?>" disabled>
      
    </td>
    <td>

      <input type="text" name="hsn[]" id="hsn<?php echo $j; ?>"  class="form-control" value="<?php echo $show->hsn_code; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $j; ?>"  class="form-control" value="<?php echo $show->all_fnl; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $j; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $j; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $j; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
    
    <td>

      <input type="text" name="qty_max[]" id="qty_max<?php echo $j; ?>"  class="form-control" value="<?php echo $max_qty; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_vrtl[]" id="qty_vrtl<?php echo $j; ?>"  class="form-control" value="" onkeyup="nwgetValues(<?php echo $j; ?>)" disabled>
      
    </td>

  </tr>
  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	    var max_qty = $('#qty_max'+i).val();
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0 && max_qty >= ordr_qty){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
            
          }

</script>
<script>

$(document).ready(function(){
     $('#choose_mat<?php echo $j; ?>').click(function() {
    $('#material_id<?php echo $j; ?>,#pr_no<?php echo $j; ?>,#qty_vrtl<?php echo $j; ?>').attr('disabled', !this.checked);

  });
  
  $("#qty_vrtl<?php echo $j; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $j; ?>").val();
 var pend_q = $("#calc_pending<?php echo $j; ?>").val();
 var max_q = $("#qty_max<?php echo $j; ?>").val();
 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
 
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
 if( parseFloat(ordr_q) > parseFloat(max_q)){
  alert("Order Quantity Can't Be Greater Than Approval Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script> 


  <?php $j++; } ?>

  
</table>
</div>
<script>

$(document).ready(function(){

  $('.form-check-input').click(function(){
            if($(".form-check-input:checked").length == '0') { 
                 //if the length is same then untick 
                $("#add_matrl").attr("disabled", true);
            }else {
                //vise versa
                $("#add_matrl").removeAttr("disabled");            
            }
        });

});
</script>
<?php } else if($ptm_typ == 'CMC'){


  ?>
  <div class="table-responsive">
<table class="table table-bordered table-hover" id="pr_dtls<?php echo $pr; ?>" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
	<th>UOM</th>
  <th>HSN</th>
	<th>Qty Raised</th>
	<th>Previously Ordered</th>	
    <th>Qty Pending</th>
     <th>Max Limit Qty</th>
	<th>Qty Order</th>
    
  </tr>

  <?php
      
$new_qry = mysqli_query($con,"SELECT x.`cmcpr_no`,y.*,SUM(y.`qty`)as `ttl_qty`,z.`material_name`,z.`uom`,z.`hsn_code`,z.`id` as `matide` FROM  `main_pr_req` x,`main_pr_req_detail` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`cmcpr_no`='$rid' AND y.`material`= z.`id` GROUP BY y.`material` ");
$j =1;
    while($show = mysqli_fetch_object($new_qry)){
		$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$rid' AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
			$pr_nw_qry3 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND x.`pr_no` = '$rid'  AND z.`status` = '1' GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row3 = mysqli_fetch_object($pr_nw_qry3);
        $tot_req= $row3->all_odr;
    }else{
      $tot_req= 0;
      }

      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='$rid' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
      $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
	$tot_ord = $tot_ord + $tot_disp + $tot_req + $tot_raise;
	$pend_qty=$show->ttl_qty - $tot_ord;
  $hsn=$show->hsn_code;
  ?>
<?php $c_date = date('Y-m-d');

      $fetch = mysqli_query($con,"SELECT `duration` FROM `prj_po_llp_duration_master` WHERE `status`='1' ORDER BY `id` DESC");

      $row = mysqli_fetch_array($fetch);



      $lpp_end_dt = date ("Y-m-d", strtotime ($c_date ."-".$row['duration']." days"));

      $ftqry = "SELECT L.* FROM (SELECT a.`qty`, z.`created_on`, a.`rfq_no`, IF(z.`status` = '1', 'CS Approval', '') AS approval FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a, `prj_rfq` b, `prj_supplier` c WHERE x.`rfq_no`=y.`rfq_no` AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND x.`status`='1' AND b.`rfq_no` = x.`rfq_no` AND z.`supl_name` = c.`id` AND a.`matid`='$show->matide' AND z.`created_on` > '$lpp_end_dt'  AND b.`prj_id` = '$prj_id' AND b.`sp_id` = '$subprj_id' AND c.`old_id` = '$suplr_id' AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION ALL SELECT t.`qty`,s.`created_on`,s.`req_no_rr`, IF(s.`status` = '1', 'Rate Request Approval', '') AS approval FROM `pur_rate_request` s,`pur_rate_request_materials` t, `prj_supplier` u WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND z.`supl_name` = u.`id` AND t.`material_id`='$show->matide' and s.`status`='1' AND s.`created_on` > '$lpp_end_dt' AND s.`prj_id` = '$prj_id' AND s.`sub_prjct` = '$subprj_id' AND u.`old_id` = '$suplr_id') as L  ORDER BY L.`created_on` DESC LIMIT 0, 1";

      $result = mysqli_query($con,$ftqry);

      $fetchs = mysqli_fetch_object($result);

      if($fetchs->approval == 'Rate Request Approval'){
        $req_no = $fetchs->req_no_rr;
      }if($fetchs->approval == 'CS Approval'){
        $req_no = $fetchs->rfq_no;
      }
      $pr_nw_qry1 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND a.`status`='1' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = a.`unique_id` AND y.`req_no` = '$req_no'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
  if(mysqli_affected_rows($con)>0){
    
    $row1 = mysqli_fetch_object($pr_nw_qry1);
    $tot_ord1= $row1->all_odr;
    }else{
      $tot_ord1= 0;
      }
      $pr_nw_qry31 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`req_no` = '$req_no' AND z.`status` = '1'  GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row31 = mysqli_fetch_object($pr_nw_qry31);
        $tot_req1= $row31->all_odr;
    }else{
      $tot_req1= 0;
      }
      $pr_nw_qry11 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z, `prj_quotation_material` a  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr` = a.`matid` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND a.`req_no` = '$req_no' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row21 = mysqli_fetch_object($pr_nw_qry11);
        $tot_disp1= $row21->all_odr;
    }else{
      $tot_disp1= 0;
      }
      $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
      
      $tot_ord1 = $tot_ord1 + $tot_disp1 + $tot_req1 + $tot_raise;
  $max_qty=$fetchs->qty - $tot_ord1;
      ?>
  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $j; ?>" name="choose_mat[]" value="" <?php if($pend_qty<=0 || $hsn ='' || $max_qty <=0){ echo 'disabled';} ?>> <?php echo $show->material_name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $j; ?>" name="material_id[]" value="<?php echo $show->matide; ?>" disabled> 

     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $j; ?>" class="form-control" value="<?php echo $show->cmcpr_no; ?>" disabled> 
  </td>
      <td>

      <input type="text" name="uom[]" id="uom<?php echo $j; ?>"  class="form-control" value="<?php echo $show->uom; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="hsn[]" id="hsn<?php echo $j; ?>"  class="form-control" value="<?php echo $show->hsn_code; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $j; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $j; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $j; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      
    <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $j; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
    
    <td>

      <input type="text" name="qty_max[]" id="qty_max<?php echo $j; ?>"  class="form-control" value="<?php echo $max_qty; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_vrtl[]" id="qty_vrtl<?php echo $j; ?>"  class="form-control" value="" onkeyup="nwgetValues(<?php echo $j; ?>)" disabled>
      
    </td>

  </tr>
  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	    var max_qty = $('#qty_max'+i).val();
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0 && max_qty >= ordr_qty){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
<script>

$(document).ready(function(){
     $('#choose_mat<?php echo $j; ?>').click(function() {
    $('#material_id<?php echo $j; ?>,#pr_no<?php echo $j; ?>,#qty_vrtl<?php echo $j; ?>').attr('disabled', !this.checked);

  });
  
  $("#qty_vrtl<?php echo $j; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $j; ?>").val();
 var pend_q = $("#calc_pending<?php echo $j; ?>").val();
 var max_q = $("#qty_max<?php echo $j; ?>").val();
 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
 
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
 if( parseFloat(ordr_q) > parseFloat(max_q)){
  alert("Order Quantity Can't Be Greater Than Approval Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script>  


  <?php $j++; } ?>

  
</table>
</div>

<script>

$(document).ready(function(){

  $('.form-check-input').click(function(){
            if($(".form-check-input:checked").length == '0') { 
                 //if the length is same then untick 
                $("#add_matrl").attr("disabled", true);
            }else {
                //vise versa
                $("#add_matrl").removeAttr("disabled");            
            }
        });

});
</script>

<?php } else if($ptm_typ == 'RESCO CMC'){?>
<div class=" table-responsive">
<table class="table table-bordered table-hover" id="pr_dtls<?php echo $pr; ?>" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
	<th>UOM</th>
  <th>HSN</th>
	<th>Qty Raised</th>
	<th>Previously Ordered</th>	
    <th>Qty Pending</th>
    <th>Max Limit Qty</th>
	<th>Qty Order</th>
    
  </tr>

  <?php
      
$new_qry = mysqli_query($con,"SELECT x.`rescopr_no`,y.*,SUM(y.`qty`)as`ttl_qty`,z.`uom`,z.`hsn_code`,z.`material_name`,z.`id` as `matide` FROM  `resco_pr_req` x,`resco_pr_req_details` y,`prj_material`z WHERE x.`unique_id` = y.`unique_id` AND x.`rescopr_no`='$rid' AND y.`material`= z.`id`  GROUP BY y.`material` ");

$j =1;
    while($show = mysqli_fetch_object($new_qry)){
		
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$rid'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
			
			$pr_nw_qry3 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND x.`pr_no` = '$rid' AND z.`status` = '1'  GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row3 = mysqli_fetch_object($pr_nw_qry3);
        $tot_req= $row3->all_odr;
    }else{
      $tot_req= 0;
      }
      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='$rid' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
      $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
      $tot_ord = $tot_ord + $tot_disp + $tot_req;
	$pend_qty=$show->ttl_qty - $tot_ord;
  $hsn=$show->hsn_code;
  ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $j; ?>" name="choose_mat[]" value="" <?php if($pend_qty<=0 || $hsn = '' || $max_qty <=0){ echo 'disabled';} ?>> <?php echo $show->material_name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $j; ?>" name="material_id[]" value="<?php echo $show->matide; ?>" disabled> 

     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $j; ?>" class="form-control" value="<?php echo $show->rescopr_no; ?>" disabled> 
  </td>
  <td>

      <input type="text" name="uom[]" id="uom<?php echo $j; ?>"  class="form-control" value="<?php echo $show->uom; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="hsn[]" id="hsn<?php echo $j; ?>"  class="form-control" value="<?php echo $show->hsn_code; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $j; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $j; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $j; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      
    <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $j; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
    
    <td>

      <input type="text" name="qty_max[]" id="qty_max<?php echo $j; ?>"  class="form-control" value="<?php echo $max_qty; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_vrtl[]" id="qty_vrtl<?php echo $j; ?>"  class="form-control" value="" onkeyup="nwgetValues(<?php echo $j; ?>)" disabled>
      
    </td>

  </tr>
  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	     var max_qty = $('#qty_max'+i).val();
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0 && max_qty >= ordr_qty){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
          }

</script>
<script>

$(document).ready(function(){
     $('#choose_mat<?php echo $j; ?>').click(function() {
    $('#material_id<?php echo $j; ?>,#pr_no<?php echo $j; ?>,#qty_vrtl<?php echo $j; ?>').attr('disabled', !this.checked);

  });
  
  $("#qty_vrtl<?php echo $j; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $j; ?>").val();
 var pend_q = $("#calc_pending<?php echo $j; ?>").val();
var max_q = $("#qty_max<?php echo $j; ?>").val();
 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
 
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
 if( parseFloat(ordr_q) > parseFloat(max_q)){

  alert("Order Quantity Can't Be Greater Than Approval Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
 
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script>  


  <?php $j++; }?>

  
</table>
</div>
<script>

$(document).ready(function(){

  $('.form-check-input').click(function(){
            if($(".form-check-input:checked").length == '0') { 
                 //if the length is same then untick 
                $("#add_matrl").attr("disabled", true);
            }else {
                //vise versa
                $("#add_matrl").removeAttr("disabled");            
            }
        });

});
</script>
<?php } else if($ptm_typ == 'ASSETS'){?>
<div class="table-responsive">
<table class="table table-bordered table-hover" id="pr_dtls<?php echo $pr; ?>" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
	<th>UOM</th>
  <th>HSN</th>
	<th>Qty Raised</th>
	<th>Previously Ordered</th>	
    <th>Qty Pending</th>
	<th>Qty Order</th>
    
  </tr>

  <?php
      
$new_qry = mysqli_query($con,"SELECT x.`aset_pr_no`,y.*,SUM(y.`qty`)as`ttl_qty`,z.`UOM`,z.`hsn`,z.`name`,z.`prj_matid` as `matide` FROM  `aset_pr` x,`aset_pr_detail` y,`aset_item_creation`z WHERE x.`id` = y.`last_id` AND x.`aset_pr_no`='$rid' AND y.`aset_name`= z.`id`  GROUP BY y.`aset_name` ");

$j =1;
    while($show = mysqli_fetch_object($new_qry)){
		
	
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$rid' AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord = 0;
			}
			
			$pr_nw_qry3 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND x.`pr_no` = '$rid'  AND z.`status` = '1' GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row3 = mysqli_fetch_object($pr_nw_qry3);
        $tot_req= $row3->all_odr;
    }else{
      $tot_req= 0;
      }
      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='$rid' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
      $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
	$tot_ord = $tot_ord + $tot_disp + $tot_req + $tot_raise;
	$pend_qty= $show->ttl_qty - $tot_ord;
  $hsn= $show->hsn;
  ?>
<?php $c_date = date('Y-m-d');

      $fetch = mysqli_query($con,"SELECT `duration` FROM `prj_po_llp_duration_master` WHERE `status`='1' ORDER BY `id` DESC");

      $row = mysqli_fetch_array($fetch);



      $lpp_end_dt = date ("Y-m-d", strtotime ($c_date ."-".$row['duration']." days"));

      $ftqry = "SELECT L.* FROM (SELECT a.`qty`, z.`created_on`, a.`rfq_no`, IF(z.`status` = '1', 'CS Approval', '') AS approval FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a, `prj_rfq` b, `prj_supplier` c WHERE x.`rfq_no`=y.`rfq_no` AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND x.`status`='1' AND b.`rfq_no` = x.`rfq_no` AND z.`supl_name` = c.`id` AND a.`matid`='$show->matide' AND z.`created_on` > '$lpp_end_dt' AND b.`prj_id` = '$prj_id' AND b.`sp_id` = '$subprj_id' AND c.`old_id` = '$suplr_id'  AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION ALL SELECT t.`qty`,s.`created_on`,s.`req_no_rr`, IF(s.`status` = '1', 'Rate Request Approval', '') AS approval FROM `pur_rate_request` s,`pur_rate_request_materials` t, `prj_supplier` u WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND z.`supl_name` = u.`id` AND t.`material_id`='$show->matide' and s.`status`='1' AND s.`created_on` > '$lpp_end_dt' AND s.`prj_id` = '$prj_id' AND s.`sub_prjct` = '$subprj_id' AND u.`old_id` = '$suplr_id') as L  ORDER BY L.`created_on` DESC LIMIT 0, 1";

      $result = mysqli_query($con,$ftqry);

      $fetchs = mysqli_fetch_object($result);

      if($fetchs->approval == 'Rate Request Approval'){
        $req_no = $fetchs->req_no_rr;
      }if($fetchs->approval == 'CS Approval'){
        $req_no = $fetchs->rfq_no;
      }
      $pr_nw_qry1 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND a.`status`='1' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = a.`unique_id` AND y.`req_no` = '$req_no'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
  if(mysqli_affected_rows($con)>0){
    
    $row1 = mysqli_fetch_object($pr_nw_qry1);
    $tot_ord1= $row1->all_odr;
    }else{
      $tot_ord1= 0;
      }
      $pr_nw_qry31 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`req_no` = '$req_no' AND z.`status` = '1'  GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row31 = mysqli_fetch_object($pr_nw_qry31);
        $tot_req1= $row31->all_odr;
    }else{
      $tot_req1= 0;
      }
      $pr_nw_qry11 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z, `prj_quotation_material` a  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr` = a.`matid` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND a.`req_no` = '$req_no' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row21 = mysqli_fetch_object($pr_nw_qry11);
        $tot_disp1= $row21->all_odr;
    }else{
      $tot_disp1= 0;
      }
       $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
      
      $tot_ord1 = $tot_ord1 + $tot_disp1 + $tot_req1 + $tot_raise;
  $max_qty=$fetchs->qty - $tot_ord1;
      ?>
  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $j; ?>" name="choose_mat[]" value="" <?php if($pend_qty<=0 || $hsn == '' || $max_qty <=0){ echo 'disabled';} ?>> <?php echo $show->name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $j; ?>" name="material_id[]" value="<?php echo $show->matide; ?>" disabled> 

     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $j; ?>" class="form-control" value="<?php echo $show->aset_pr_no; ?>" disabled> 
  </td>
      <td>

      <input type="text" name="uom[]" id="uom<?php echo $j; ?>"  class="form-control" value="<?php echo $show->UOM; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="hsn[]" id="hsn<?php echo $j; ?>"  class="form-control" value="<?php echo $show->hsn; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $j; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $j; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $j; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      
    <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $j; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
	<td>

      <input type="text" name="qty_max[]" id="qty_max<?php echo $j; ?>"  class="form-control" value="<?php echo $max_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_vrtl[]" id="qty_vrtl<?php echo $j; ?>"  class="form-control" value="" onkeyup="nwgetValues(<?php echo $j; ?>)" disabled>
      
    </td>

  </tr>
  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
           var max_qty = $('#qty_max'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0 && max_qty >= ordr_qty){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
<script>

$(document).ready(function(){
     $('#choose_mat<?php echo $j; ?>').click(function() {
    $('#material_id<?php echo $j; ?>,#pr_no<?php echo $j; ?>,#qty_vrtl<?php echo $j; ?>').attr('disabled', !this.checked);

  });
  
  $("#qty_vrtl<?php echo $j; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $j; ?>").val();
 var pend_q = $("#calc_pending<?php echo $j; ?>").val();
var max_q = $("#qty_max<?php echo $j; ?>").val();
 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
 
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
 if( parseFloat(ordr_q) > parseFloat(max_q)){
  alert("Order Quantity Can't Be Greater Than Approval Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script> 


  <?php $j++; }?>

  
</table>
</div>
<script>

$(document).ready(function(){

  $('.form-check-input').click(function(){
            if($(".form-check-input:checked").length == '0') { 
                 //if the length is same then untick 
                $("#add_matrl").attr("disabled", true);
            }else {
                //vise versa
                $("#add_matrl").removeAttr("disabled");            
            }
        });

});
</script>
<?php }else if($ptm_typ == 'MANUFACTURING'){?>
<div class="table-responsive">
<table class="table table-bordered table-hover" id="pr_dtls<?php echo $pr; ?>" style="border: 2px solid grey;">
    

  
  <tr>
    <th>Sl. No</th>
    <th>Materials</th>
	<th>UOM</th>
  <th>HSN</th>
	<th>Qty Raised</th>
	<th>Previously Ordered</th>	
    <th>Qty Pending</th>
    <th>Max Limit Qty</th>
	<th>Qty Order</th>
    
  </tr>

  <?php
   
$new_qry = mysqli_query($con,"SELECT x.`Stock_Order_No`,y.*,SUM(y.`Total_QTY`)as`ttl_qty`,y.`UOM_Second`,y.`HSN_Code_Second`,z.`material_name`,z.`id` as `matide` FROM  `order_requirement_stock` x,`order_requirement_product_details` y,`prj_material` z, `materialmanagement_add_material` a WHERE x.`id` = y.`Stock_id` AND x.`Stock_Order_No`='$rid' AND a.`Material_Name`= z.`id` AND y.`Material_Name`= a.`id` GROUP BY y.`Material_Name` ");


$j =1;
    while($show = mysqli_fetch_object($new_qry)){
		

	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$rid' AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord = 0;
			}
			
			$pr_nw_qry3 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND x.`pr_no` = '$rid'  AND z.`status` = '1' GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row3 = mysqli_fetch_object($pr_nw_qry3);
        $tot_req= $row3->all_odr;
    }else{
      $tot_req= 0;
      }
      $pr_nw_qry1 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND x.`pr_no`='$rid' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row2 = mysqli_fetch_object($pr_nw_qry1);
        $tot_disp= $row2->all_odr;
    }else{
      $tot_disp= 0;
      }
      $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
	$tot_ord = $tot_ord + $tot_disp + $tot_req +  $tot_raise;
	$pend_qty= $show->ttl_qty - $tot_ord;
  $hsn= $show->HSN_Code_Second;
  ?>
<?php $c_date = date('Y-m-d');

      $fetch = mysqli_query($con,"SELECT `duration` FROM `prj_po_llp_duration_master` WHERE `status`='1' ORDER BY `id` DESC");

      $row = mysqli_fetch_array($fetch);



      $lpp_end_dt = date ("Y-m-d", strtotime ($c_date ."-".$row['duration']." days"));

     $ftqry = "SELECT L.* FROM (SELECT a.`qty`, z.`created_on`, z.`rfq_no` AS req_no, IF(z.`status` = '1', 'CS Approval', '') AS approval FROM `prj_cs_approval` x, `prj_cs_approval_msg` y, `prj_cs_quotation` z,`prj_cs_quotation_material` a, `prj_rfq` b, `prj_supplier` c WHERE x.`rfq_no`=y.`rfq_no` AND z.`quote_no`=y.`quote_no` AND z.`unique_id`=a.`unique_id` AND x.`status`='1' AND b.`rfq_no` = x.`rfq_no` AND z.`supl_name` = c.`id` AND a.`matid`='$show->matide' AND z.`created_on` > '$lpp_end_dt'  AND b.`prj_id` = '$prj_id' AND b.`sp_id` = '$subprj_id' AND c.`old_id` = '$suplr_id'  AND y.`id` IN(SELECT max(`id`) FROM  `prj_cs_approval_msg` GROUP BY `rfq_no`)  UNION ALL SELECT t.`qty`,s.`created_on`,s.`req_no_rr` AS req_no, IF(s.`status` = '1', 'Rate Request Approval', '') AS approval FROM `pur_rate_request` s,`pur_rate_request_materials` t, `prj_supplier` u WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` AND z.`supl_name` = u.`id` AND t.`material_id`='$show->matide' and s.`status`='1' AND s.`created_on` > '$lpp_end_dt' AND s.`prj_id` = '$prj_id' AND s.`sub_prjct` = '$subprj_id' AND u.`old_id` = '$suplr_id' ) as L  ORDER BY L.`created_on` DESC LIMIT 0, 1";

      $result = mysqli_query($con,$ftqry);

      if(mysqli_num_rows($result)>0){

      $fetchs = mysqli_fetch_object($result);

      
        $req_no = $fetchs->req_no;
      
      $pr_nw_qry1 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y,`prj_po_order` a  WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND a.`status`='1' AND x.`unique_id` = y.`unique_id` AND x.`unique_id` = a.`unique_id` AND y.`req_no` = '$req_no'  AND a.`follow_up_status` NOT IN('4','8') GROUP BY x.`material_id`") ;
  if(mysqli_affected_rows($con)>0){
    
    $row1 = mysqli_fetch_object($pr_nw_qry1);
    $tot_ord1= $row1->all_odr;
    }else{
      $tot_ord1= 0;
      }
      $pr_nw_qry31 = mysqli_query($con, "SELECT SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x, `prj_quotation_material` y, `pur_po_terms` z WHERE x.`material_id` ='".$show->matide."' AND x.`material_id` = y.`matid` AND x.`unique_id` NOT IN(SELECT `unique_id` FROM `prj_po_order`)  AND x.`unique_id` = y.`unique_id` AND y.`unique_id` = z.`unique_id` AND y.`req_no` = '$req_no' AND z.`status` = '1'  GROUP BY x.`material_id`") ;
      if(mysqli_affected_rows($con)>0){
        $row31 = mysqli_fetch_object($pr_nw_qry31);
        $tot_req1= $row31->all_odr;
    }else{
      $tot_req1= 0;
      }
      $pr_nw_qry11 = mysqli_query($con, "SELECT sum(x.`dispatched_qty_pr`) as `all_odr` FROM `prj_dispatch_initial_pr_material` x, `prj_po_order` y,`prj_dispatch` z, `prj_quotation_material` a  WHERE  x.`unique_id`=z.`unique_id` AND x.`ref_inv_no`=z.`inv_no` AND x.`ref_po_no` = y.`po_no` AND x.`matrl_id_pr` = a.`matid` AND x.`matrl_id_pr`='".$show->matide."' AND x.`status`='1' AND y.`follow_up_status` IN('8') AND z.`status`='1' AND a.`req_no` = '$req_no' GROUP BY x.`matrl_id_pr`") ;
      if(mysqli_affected_rows($con)>0){
        $row21 = mysqli_fetch_object($pr_nw_qry11);
        $tot_disp1= $row21->all_odr;
    }else{
      $tot_disp1= 0;
      }


  

    $sql_fetchm1 = mysqli_query($con,"SELECT sum(qty) as `all_raise` FROM `prj_quote_material_vitual_table` WHERE `unique_id`='".$unique_id."' AND `material_id` ='".$show->matide."' GROUP BY `material_id`");
      if(mysqli_affected_rows($con)>0){
        $row32 = mysqli_fetch_object($sql_fetchm1);
        $tot_raise= $row32->all_raise;
    }else{
      $tot_raise= 0;
      }
      $tot_ord1 = $tot_ord1 + $tot_disp1 + $tot_req1 + $tot_raise;
  $max_qty=$fetchs->qty - $tot_ord1;
}else{$max_qty = 0;}
      ?>
  <tr>
    <td><?php echo $j; ?></td>
    <td>
       <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $j; ?>" name="choose_mat[]" value="" <?php if($pend_qty<=0 || $hsn == '' || $max_qty <=0){ echo 'disabled';} ?>> <?php echo $show->material_name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $j; ?>" name="material_id[]" value="<?php echo $show->matide; ?>" disabled> 

     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $j; ?>" class="form-control" value="<?php echo $show->Stock_Order_No; ?>" disabled> 
  </td>
      <td>

      <input type="text" name="uom[]" id="uom<?php echo $j; ?>"  class="form-control" value="<?php echo $show->UOM_Second; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="hsn[]" id="hsn<?php echo $j; ?>"  class="form-control" value="<?php echo $show->HSN_Code_Second; ?>" disabled>
      
    </td>

    <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $j; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $j; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $j; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      
    <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $j; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
    <td>

      <input type="text" name="qty_max[]" id="qty_max<?php echo $j; ?>"  class="form-control" value="<?php echo $max_qty; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_vrtl[]" id="qty_vrtl<?php echo $j; ?>"  class="form-control" value="" onkeyup="nwgetValues(<?php echo $j; ?>)" disabled>
      
    </td>

  </tr>
  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	 var max_qty = $('#qty_max'+i).val();
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0 && max_qty >= ordr_qty){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
<script>

$(document).ready(function(){
     $('#choose_mat<?php echo $j; ?>').click(function() {
    $('#material_id<?php echo $j; ?>,#pr_no<?php echo $j; ?>,#qty_vrtl<?php echo $j; ?>').attr('disabled', !this.checked);

  });
  
  $("#qty_vrtl<?php echo $j; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $j; ?>").val();
 var pend_q = $("#calc_pending<?php echo $j; ?>").val();
 var max_q = $("#qty_max<?php echo $j; ?>").val();
 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
 
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
 if( parseFloat(ordr_q) > parseFloat(max_q)){
  alert("Order Quantity Can't Be Greater Than Approval Quantity.");
  $("#qty_vrtl<?php echo $j; ?>").val('');
  $("#qty_pend<?php echo $j; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script> 


  <?php $j++; }?>

  
</table>
</div>
<script>

$(document).ready(function(){

  $('.form-check-input').click(function(){
            if($(".form-check-input:checked").length == '0') { 
                 //if the length is same then untick 
                $("#add_matrl").attr("disabled", true);
            }else {
                //vise versa
                $("#add_matrl").removeAttr("disabled");            
            }
        });

});
</script>
<?php }} ?>


        