<?php include("../../config.php"); 
session_start();?>

<?php 
$po_term_typ = $_SESSION['ptrm_type'];
$unique_id   =  $_SESSION['UNQ']; // session value;


if($po_term_typ == 'EPC' || $po_term_typ == 'CORPORATE') {


$query = "SELECT DISTINCT x.`pr_no` as zz,z.`spname` FROM `prj_quote_material_vitual_table` x,`prj_requisition` y,`prj_subproject` z     where x.`pr_no`=y.`reqno` and y.`sp_id`=z.`id` and x.`unique_id`=".$unique_id;
$result = mysqli_query($con, $query);


while($ftch = mysqli_fetch_object($result)){ ?>
 <div class="col-lg-3" style="margin-left: 10px;margin-top: 10px;">
 <div class="form-group">
 <button type="button" id="pr_no_btn<?php echo $ftch->zz;?>" name="pr_no_btn" class="btn btn-primary" value="<?php echo $ftch->zz;?>" style="margin-top: 10px;" data-toggle="modal" data-target="#modalfollowup<?php echo $ftch->zz;?>"><?php echo $ftch->zz.'    '.'('.$ftch->spname.')'; ?></button>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" id="del_btn<?php echo $ftch->zz;?>" name="del_btn" class="btn btn-danger" style="margin-top: 10px;" value="<?php echo $ftch->zz;?>">X</button>
</div>

<script>
$(document).ready(function() {
$("#del_btn<?php echo $ftch->zz;?>").click(function(){
var pr_del_no = $(this).val();
var u_id = '<?php echo $unique_id; ?>';
           $.ajax({
                    url:"pr_del_check.php",
                    data:{pr_del:pr_del_no,unq_id:u_id},
                    type:'POST',
                    success:function(e) {
                    alert('PR Deleted Successfully.');
                        $("#add_bttn_pr").load("pr_bttn.php");
						$("#pr_no").load("getupdpo.php");						
                        $('body').removeClass('modal-open');
                    }
                  });
            $("#view_mtrl").html('');
})   
              });
</script>


<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $ftch->zz;?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Choose Material</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  

  <div class="modal-body">
<div id="material_dtls<?php echo $ftch->zz;?>">
     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr> 
  <input type="hidden" name="pr" id="pr" class="form-control" value="<?php echo  $ftch->zz; ?>" readonly>
                        
                         
                                    <th>Materials</th>									
									<th>Qty Raised</th>
                                    <th>Previously Ordered</th>	
									<th>Qty Pending</th>
									<th>Qty Order</th>
                                      
                 
                                           </tr> 

                                        </thead> 


                                        <?php

                                        $pr_nw = $ftch->zz;
 $mtrl_query = mysqli_query($con,"SELECT DISTINCT `material_id` FROM prj_quote_material_vitual_table WHERE pr_no='$pr_nw' AND `unique_id`=".$unique_id." ");



while($mtrl=mysqli_fetch_object($mtrl_query)){

  $mat_id_ss[] = $mtrl->material_id;

$mat_id_nw = implode(",",$mat_id_ss);
                                ?>
                                        <tbody>
 <?php $ft_qry = mysqli_query($con,"SELECT sum(x.`qty`)as `nw_qnty`,x.`material_id`,x.`pr_no`,y.`material_name` FROM `prj_quote_material_vitual_table` x,`prj_material` y WHERE x.`material_id` = y.`id` AND x.`unique_id`=".$unique_id." AND x.`pr_no`='$pr_nw' AND x.`material_id` =".$mtrl->material_id." ");


while($fetch = mysqli_fetch_object($ft_qry)) {
	
	$sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`final_qty`)as `all_fnl` FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z WHERE x.`reqno` = '$pr_nw' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = ".$mtrl->material_id." AND y.`material_name` = z.`id` GROUP BY y.`material_name`");
	$show = mysqli_fetch_object($sql_fetchm);
	
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$mtrl->material_id."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);	
	
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show->all_fnl - ($tot_ord + $fetch->nw_qnty);
	$act_pend = $show->all_fnl - $tot_ord;
	?> 
                                         
                                          <tr>
                                            
                              
                                  <td>  <input type="checkbox" class="form-check-input" checked id="choose_mat<?php echo $mtrl->material_id; ?>" name="choose_mat[]" value=""> <?php echo $fetch->material_name; ?> <input type="hidden" class="form-control" id="material_id<?php echo $fetch->material_id; ?>" name="material_id[]" value="<?php echo $fetch->material_id; ?>" enabled> 
                               <input type="hidden" name="pr_no[]" id="pr_no<?php echo $fetch->material_id; ?>" value="<?php echo $fetch->pr_no; ?>" enabled> 
                                 </td>
								 
								 <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $show->all_fnl; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $fetch->material_id; ?>"  value="<?php echo $act_pend; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->nw_qnty; ?>" onkeyup="nwgetValues(<?php echo $fetch->material_id; ?>)"  enabled></td>
<script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $fetch->material_id; ?>').click(function() {
    $('#material_id<?php echo $fetch->material_id; ?>,#pr_no<?php echo $fetch->material_id; ?>,#qty_vrtl<?php echo $fetch->material_id; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $fetch->material_id; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $fetch->material_id; ?>").val();
 var pend_q = $("#calc_pending<?php echo $fetch->material_id; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $fetch->material_id; ?>").val('');
 
  $("#qty_pend<?php echo $fetch->material_id; ?>").val('<?php echo $act_pend; ?>');
 }
});
       });
</script>  
                                          </tr>
                                         <?php  }  }?>

                                          <?php 

 $sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`final_qty`)as `all_fnl`,z.`material_name`,z.`id` as matide,x.`reqno` FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z WHERE x.`reqno` = '$pr_nw' AND x.`unique_id` = y.`unique_id` AND z.`id` NOT IN ($mat_id_nw) AND z.`status`='1' AND y.`material_name` = z.`id` GROUP BY y.`material_name`");
if(mysqli_affected_rows($con)>0){
 while($show_nw = mysqli_fetch_object($sql_fetchm)){
	 
	 $pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show_nw->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show_nw->all_fnl - $tot_ord;
	?>

                    <tr>
                                            
                              
                                  <td> <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $show_nw->matide; ?>" name="choose_mat[]" value="" <?php if($pend_qty<1){ echo 'disabled';} ?>> <?php echo $show_nw->material_name; ?>
      <input type="hidden" id="material_id<?php echo $show_nw->matide; ?>" name="material_id[]" value="<?php echo $show_nw->matide; ?>" disabled> 
        
     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $show_nw->matide; ?>" value="<?php echo $show_nw->reqno; ?>" disabled></td>
	
	<td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $show_nw->all_fnl; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $show_nw->matide; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $show_nw->matide; ?>" class="form-control" value="" onkeyup="nwgetValues(<?php echo $show_nw->matide; ?>)" disabled></td>

                                                                    <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $show_nw->matide; ?>').click(function() {
    $('#material_id<?php echo $show_nw->matide; ?>,#pr_no<?php echo $show_nw->matide; ?>,#qty_vrtl<?php echo $show_nw->matide; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $show_nw->matide; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $show_nw->matide; ?>").val();
 var pend_q = $("#calc_pending<?php echo $show_nw->matide; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $show_nw->matide; ?>").val('');
 
  $("#qty_pend<?php echo $show_nw->matide; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script>   
                                          </tr>
<?php }} ?>
                             
                                         </tbody>

                                       </table>
                                   </div>
                                       <div class="form-group col-lg-6 col-md-6">
  <script>
$(document).on('click','#sbmt_nw<?php echo $ftch->zz;?>',function(e) {
 var prdt = $("#material_dtls<?php echo $ftch->zz;?>").find('input').serialize();

         $.ajax({
                    url:"add_nw_vrtl.php",
                    data:prdt,
                    type:'POST',
                    success:function(e) {
                        $("#add_bttn_pr").load("pr_bttn.php"); 
						$("#pr_no").load("getupdpo.php");
                        $('body').removeClass('modal-open');
                    }
                  });
          
               $("#view_mtrl").html('');
               $("#total_sum_amount").val('');
               $("#total_sum_gst").val('');
               $("#total_sum_all").val('');
               $("#chque_amnt").val('');
               $("#chque_days").val('');
               $("#crdt_amnt").val('');
               $("#crdt_days").val(''); 
               $("#advnc_amt").val('');
               $("#intrm_amt").val('');
               $("#final_amt").val('');

       
           });
</script>         
            

                <input type="button" name="sbmt_nw" value="UPDATE" class="btn btn-success" id="sbmt_nw<?php echo $ftch->zz;?>">

  </div>
          <div class="modal-footer">
       
      <!-- only for reference, not in use -->
 
  </div>
  </div>
</div>
</div>
</div> 



</div>
<?php unset($mat_id_nw); } } else if($po_term_typ == 'CMC'){


$result = mysqli_query($con,"SELECT DISTINCT x.`pr_no` as zz,z.`spname` FROM `prj_quote_material_vitual_table` x,`main_pr_req` y,`prj_subproject` z WHERE x.`pr_no` = y.`cmcpr_no` AND y.`subprj_id`= z.`id` AND x.`unique_id`=".$unique_id);
while($ftch = mysqli_fetch_object($result)){
?>
 <div class="col-lg-3" style="margin-left: 10px;margin-top: 10px;">
 <div class="form-group">
 <button type="button" id="pr_no_btn<?php echo $ftch->zz;?>" name="pr_no_btn" class="btn btn-primary" value="<?php echo $ftch->zz;?>" style="margin-top: 10px;" data-toggle="modal" data-target="#modalfollowup<?php echo $ftch->zz;?>"><?php echo $ftch->zz.'    '.'('.$ftch->spname.')'; ?></button>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" id="del_btn<?php echo $ftch->zz;?>" name="del_btn" class="btn btn-danger" style="margin-top: 10px;" value="<?php echo $ftch->zz;?>">X</button>
</div>

<script>
$(document).ready(function() {
$("#del_btn<?php echo $ftch->zz;?>").click(function(){
var pr_del_no = $(this).val();
var u_id = '<?php echo $unique_id; ?>';
           $.ajax({
                    url:"pr_del_check.php",
                    data:{pr_del:pr_del_no,unq_id:u_id},
                    type:'POST',
                    success:function(e) {
                    alert('PR Deleted Successfully.');
                        $("#add_bttn_pr").load("pr_bttn.php");
						$("#pr_no").load("getupdpo.php");
                        $('body').removeClass('modal-open'); 
                    }
                  });
            $("#view_mtrl").html('');
})   
              });
</script>


<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $ftch->zz;?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Choose Material</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  

  <div class="modal-body">
<div id="material_dtls<?php echo $ftch->zz;?>">
     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr> 
  <input type="hidden" name="pr" id="pr" class="form-control" value="<?php echo  $ftch->zz; ?>" readonly>
                        
                         
                                      <th>Materials</th>									
									<th>Qty Raised</th>
                                    <th>Previously Ordered</th>	
									<th>Qty Pending</th>
									<th>Qty Order</th>
                                      
                 
                                           </tr> 

                                        </thead> 


                                        <?php 
$pr_nw = $ftch->zz;
                                        $mtrl_query = mysqli_query($con,"SELECT DISTINCT `material_id` FROM prj_quote_material_vitual_table WHERE pr_no='$pr_nw' AND `unique_id`=".$unique_id." ");


while($mtrl=mysqli_fetch_object($mtrl_query)){

  $mat_id_ss[] = $mtrl->material_id;

$mat_id_nw = implode(",",$mat_id_ss);
                                ?>
                                        <tbody>
 <?php $ft_qry = mysqli_query($con,"SELECT sum(x.`qty`)as `nw_qnty`,x.`material_id`,x.`pr_no`,y.`material_name` FROM `prj_quote_material_vitual_table` x,`prj_material` y WHERE x.`material_id` = y.`id` AND x.`unique_id`=".$unique_id." AND x.`pr_no`='$pr_nw' AND x.`material_id` =".$mtrl->material_id." ");


while($fetch = mysqli_fetch_object($ft_qry)) {
	
	$sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`qty`)as `ttl_qty` FROM `main_pr_req` x, `main_pr_req_detail` y, `prj_material` z WHERE x.`cmcpr_no` = '$pr_nw' AND x.`unique_id` = y.`unique_id` AND y.`material` = ".$mtrl->material_id." AND y.`material` = z.`id` GROUP BY y.`material`");
	$show = mysqli_fetch_object($sql_fetchm);
	
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$mtrl->material_id."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);	
	
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show->ttl_qty - ($tot_ord + $fetch->nw_qnty);
	$act_pend = $show->ttl_qty - $tot_ord;?> 
                                         
                                          <tr>
                                            
                              
                                  <td>  <input type="checkbox" class="form-check-input" checked id="choose_mat<?php echo $mtrl->material_id; ?>" name="choose_mat[]" value="" <?php if($pend_qty<1){ echo 'disabled';} ?>> <?php echo $fetch->material_name; ?> <input type="hidden" class="form-control" id="material_id<?php echo $fetch->material_id; ?>" name="material_id[]" value="<?php echo $fetch->material_id; ?>" enabled> 
                               <input type="hidden" name="pr_no[]" id="pr_no<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->pr_no; ?>" enabled> 
                                 </td>
                                  <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $fetch->material_id; ?>"  value="<?php echo $act_pend; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->nw_qnty; ?>" onkeyup="nwgetValues(<?php echo $fetch->material_id; ?>)"  enabled></td>

                                  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $fetch->material_id; ?>').click(function() {
    $('#material_id<?php echo $fetch->material_id; ?>,#pr_no<?php echo $fetch->material_id; ?>,#qty_vrtl<?php echo $fetch->material_id; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $fetch->material_id; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $fetch->material_id; ?>").val();
 var pend_q = $("#calc_pending<?php echo $fetch->material_id; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $fetch->material_id; ?>").val('');
 
  $("#qty_pend<?php echo $fetch->material_id; ?>").val('<?php echo $act_pend; ?>');
 }
});
       });
</script>   
                                          </tr>
                                         <?php  }  }?>

                                          <?php 

 $sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`qty`)as `ttl_qty`,z.`material_name`,z.`id` as matide,x.`cmcpr_no` FROM `main_pr_req` x, `main_pr_req_detail` y, `prj_material` z WHERE x.`cmcpr_no` = '$pr_nw' AND x.`unique_id` = y.`unique_id` AND z.`id` NOT IN ($mat_id_nw) AND z.`status`='1' AND y.`material` = z.`id` GROUP BY y.`material` ");
if(mysqli_affected_rows($con)>0){
 while($show_nw = mysqli_fetch_object($sql_fetchm)){
	 
	 $pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show_nw->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show_nw->ttl_qty - $tot_ord;
	?>

                    <tr>
                                            
                              
                                  <td> <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $show_nw->matide; ?>" name="choose_mat[]" value="" <?php if($pend_qty<1){ echo 'disabled';} ?>> <?php echo $show_nw->material_name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $show_nw->matide; ?>" name="material_id[]" value="<?php echo $show_nw->matide; ?>" disabled> 
        
     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $show_nw->matide; ?>" class="form-control" value="<?php echo $show_nw->cmcpr_no; ?>" disabled></td>
                                  <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $show_nw->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $show_nw->matide; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $show_nw->matide; ?>" class="form-control" value="" onkeyup="nwgetValues(<?php echo $show_nw->matide; ?>)" disabled></td>

                                                                    <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $show_nw->matide; ?>').click(function() {
    $('#material_id<?php echo $show_nw->matide; ?>,#pr_no<?php echo $show_nw->matide; ?>,#qty_vrtl<?php echo $show_nw->matide; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $show_nw->matide; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $show_nw->matide; ?>").val();
 var pend_q = $("#calc_pending<?php echo $show_nw->matide; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $show_nw->matide; ?>").val('');
 
  $("#qty_pend<?php echo $show_nw->matide; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script>    
                                          </tr>
<?php }} ?>
                             
                                         </tbody>

                                       </table>
                                   </div>
                                       <div class="form-group col-lg-6 col-md-6">
  <script>
$(document).on('click','#sbmt_nw<?php echo $ftch->zz;?>',function(e) {
 var prdt = $("#material_dtls<?php echo $ftch->zz;?>").find('input').serialize();

         $.ajax({
                    url:"add_nw_vrtl.php",
                    data:prdt,
                    type:'POST',
                    success:function(e) {
                        $("#add_bttn_pr").load("pr_bttn.php"); 
						$("#pr_no").load("getupdpo.php");
                        $('body').removeClass('modal-open');
                    }
                  });
          
               $("#view_mtrl").html('');
               $("#total_sum_amount").val('');
               $("#total_sum_gst").val('');
               $("#total_sum_all").val('');
               $("#chque_amnt").val('');
               $("#chque_days").val('');
               $("#crdt_amnt").val('');
               $("#crdt_days").val(''); 
               $("#advnc_amt").val('');
               $("#intrm_amt").val('');
               $("#final_amt").val('');

       
           });
</script>         
            

                <input type="button" name="sbmt_nw" value="UPDATE" class="btn btn-success" id="sbmt_nw<?php echo $ftch->zz;?>">

  </div>
          <div class="modal-footer">
       
      <!-- only for reference, not in use -->
 
  </div>
  </div>
</div>
</div>
</div> 
</div>
<?php unset($mat_id_nw); } }else if($po_term_typ == 'RESCO CMC'){ 

    $result = mysqli_query($con,"SELECT DISTINCT x.`pr_no` as zz,z.`spname` FROM `prj_quote_material_vitual_table` x,`resco_pr_req` y,`prj_subproject` z WHERE x.`pr_no` = y.`rescopr_no` AND y.`subprj_id`= z.`id` AND x.`unique_id`=".$unique_id);
while($ftch = mysqli_fetch_object($result)){
?>
 <div class="col-lg-3" style="margin-left: 10px;margin-top: 10px;">
 <div class="form-group">
 <button type="button" id="pr_no_btn<?php echo $ftch->zz;?>" name="pr_no_btn" class="btn btn-primary" value="<?php echo $ftch->zz;?>" style="margin-top: 10px;" data-toggle="modal" data-target="#modalfollowup<?php echo $ftch->zz;?>"><?php echo $ftch->zz.'    '.'('.$ftch->spname.')'; ?></button>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" id="del_btn<?php echo $ftch->zz;?>" name="del_btn" class="btn btn-danger" style="margin-top: 10px;" value="<?php echo $ftch->zz;?>">X</button>
</div>

<script>
$(document).ready(function() {
$("#del_btn<?php echo $ftch->zz;?>").click(function(){
var pr_del_no = $(this).val();
var u_id = '<?php echo $unique_id; ?>';
           $.ajax({
                    url:"pr_del_check.php",
                    data:{pr_del:pr_del_no,unq_id:u_id},
                    type:'POST',
                    success:function(e) {
                    alert('PR Deleted Successfully.');
                        $("#add_bttn_pr").load("pr_bttn.php"); 
						$("#pr_no").load("getupdpo.php");
                        $('body').removeClass('modal-open');
                    }
                  });
            $("#view_mtrl").html('');
})   
              });
</script>


<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $ftch->zz;?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Choose Material</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  

  <div class="modal-body">
<div id="material_dtls<?php echo $ftch->zz;?>">
     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr> 
  <input type="hidden" name="pr" id="pr" class="form-control" value="<?php echo  $ftch->zz; ?>" readonly>
                        
                         
                                      <th>Materials</th>									
									<th>Qty Raised</th>
                                    <th>Previously Ordered</th>	
									<th>Qty Pending</th>
									<th>Qty Order</th>
                                      
                 
                                           </tr> 

                                        </thead> 


                                        <?php 
$pr_nw = $ftch->zz;
                                        $mtrl_query = mysqli_query($con,"SELECT DISTINCT `material_id` FROM prj_quote_material_vitual_table WHERE pr_no='$pr_nw' AND `unique_id`=".$unique_id." ");


while($mtrl=mysqli_fetch_object($mtrl_query)){

  $mat_id_ss[] = $mtrl->material_id;

$mat_id_nw = implode(",",$mat_id_ss);
                                ?>
                                        <tbody>
 <?php $ft_qry = mysqli_query($con,"SELECT sum(x.`qty`)as `nw_qnty`,x.`material_id`,x.`pr_no`,y.`material_name` FROM `prj_quote_material_vitual_table` x,`prj_material` y WHERE x.`material_id` = y.`id` AND x.`unique_id`=".$unique_id." AND x.`pr_no`='$pr_nw' AND x.`material_id` =".$mtrl->material_id." ");


while($fetch = mysqli_fetch_object($ft_qry)) {
	
	$sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`qty`)as `ttl_qty` FROM `resco_pr_req` x, `resco_pr_req_details` y, `prj_material` z WHERE x.`rescopr_no` = '$pr_nw' AND x.`unique_id` = y.`unique_id` AND y.`material` = ".$mtrl->material_id." AND y.`material` = z.`id` GROUP BY y.`material`");
	$show = mysqli_fetch_object($sql_fetchm);
	
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$mtrl->material_id."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);	
	
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show->ttl_qty - ($tot_ord + $fetch->nw_qnty);
	$act_pend = $show->ttl_qty - $tot_ord;
	?> 
                                         
                                          <tr>
                                            
                              
                                  <td>  <input type="checkbox" class="form-check-input" checked id="choose_mat<?php echo $mtrl->material_id; ?>" name="choose_mat[]" value=""> <?php echo $fetch->material_name; ?> <input type="hidden" class="form-control" id="material_id<?php echo $fetch->material_id; ?>" name="material_id[]" value="<?php echo $fetch->material_id; ?>" enabled> 
                               <input type="hidden" name="pr_no[]" id="pr_no<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->pr_no; ?>" enabled> 
                                 </td>
                                  <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $fetch->material_id; ?>"  value="<?php echo $act_pend; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->nw_qnty; ?>" onkeyup="nwgetValues(<?php echo $fetch->material_id; ?>)"  enabled></td>

                                  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $fetch->material_id; ?>').click(function() {
    $('#material_id<?php echo $fetch->material_id; ?>,#pr_no<?php echo $fetch->material_id; ?>,#qty_vrtl<?php echo $fetch->material_id; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $fetch->material_id; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $fetch->material_id; ?>").val();
 var pend_q = $("#calc_pending<?php echo $fetch->material_id; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $fetch->material_id; ?>").val('');
 
  $("#qty_pend<?php echo $fetch->material_id; ?>").val('<?php echo $act_pend; ?>');
 }
});
       });
</script>   
                                          </tr>
                                         <?php  }  }?>

                                          <?php 

 $sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`qty`)as `ttl_qty,`z.`material_name`,z.`id` as matide,x.`rescopr_no` FROM `resco_pr_req` x, `resco_pr_req_details` y, `prj_material` z WHERE x.`rescopr_no` = '$pr_nw' AND x.`unique_id` = y.`unique_id` AND z.`id` NOT IN ($mat_id_nw) AND z.`status`='1' AND y.`material` = z.`id` GROUP BY y.`material` ");
if(mysqli_affected_rows($con)>0){
 while($show_nw = mysqli_fetch_object($sql_fetchm)){
	 
	 $pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show_nw->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show_nw->ttl_qty - $tot_ord;
	
	?>

                    <tr>
                                            
                              
                                  <td> <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $show_nw->matide; ?>" name="choose_mat[]" value="" <?php if($pend_qty<1){ echo 'disabled';} ?>> <?php echo $show_nw->material_name; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $show_nw->matide; ?>" name="material_id[]" value="<?php echo $show_nw->matide; ?>" disabled> 
        
     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $show_nw->matide; ?>" class="form-control" value="<?php echo $show_nw->rescopr_no; ?>" disabled></td>
                                 <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $show_nw->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $show_nw->matide; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $show_nw->matide; ?>" class="form-control" value="" onkeyup="nwgetValues(<?php echo $show_nw->matide; ?>)" disabled></td>

                                                                    <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $show_nw->matide; ?>').click(function() {
    $('#material_id<?php echo $show_nw->matide; ?>,#pr_no<?php echo $show_nw->matide; ?>,#qty_vrtl<?php echo $show_nw->matide; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $show_nw->matide; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $show_nw->matide; ?>").val();
 var pend_q = $("#calc_pending<?php echo $show_nw->matide; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $show_nw->matide; ?>").val('');
 
  $("#qty_pend<?php echo $show_nw->matide; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script>  
                                          </tr>
<?php }} ?>
                             
                                         </tbody>

                                       </table>
                                   </div>
                                       <div class="form-group col-lg-6 col-md-6">
  <script>
$(document).on('click','#sbmt_nw<?php echo $ftch->zz;?>',function(e) {
 var prdt = $("#material_dtls<?php echo $ftch->zz;?>").find('input').serialize();

         $.ajax({
                    url:"add_nw_vrtl.php",
                    data:prdt,
                    type:'POST',
                    success:function(e) {
                        $("#add_bttn_pr").load("pr_bttn.php"); 
						$("#pr_no").load("getupdpo.php");
                      $('body').removeClass('modal-open');  
                    }
                  });
          
               $("#view_mtrl").html('');
               $("#total_sum_amount").val('');
               $("#total_sum_gst").val('');
               $("#total_sum_all").val('');
               $("#chque_amnt").val('');
               $("#chque_days").val('');
               $("#crdt_amnt").val('');
               $("#crdt_days").val(''); 
               $("#advnc_amt").val('');
               $("#intrm_amt").val('');
               $("#final_amt").val('');

       
           });
</script>         
            

                <input type="button" name="sbmt_nw" value="UPDATE" class="btn btn-success" id="sbmt_nw<?php echo $ftch->zz;?>">

  </div>
          <div class="modal-footer">
       
      <!-- only for reference, not in use -->
 
  </div>
  </div>
</div>
</div>
</div> 
</div>
<?php unset($mat_id_nw); } }else if($po_term_typ == 'ASSETS'){ 

    $result = mysqli_query($con,"SELECT DISTINCT x.`pr_no` as zz FROM `prj_quote_material_vitual_table` x,`aset_pr` y WHERE x.`pr_no` = y.`aset_pr_no` AND x.`unique_id`=".$unique_id);
while($ftch = mysqli_fetch_object($result)){
?>
 <div class="col-lg-3" style="margin-left: 10px;margin-top: 10px;">
 <div class="form-group">
 <button type="button" id="pr_no_btn<?php echo $ftch->zz;?>" name="pr_no_btn" class="btn btn-primary" value="<?php echo $ftch->zz;?>" style="margin-top: 10px;" data-toggle="modal" data-target="#modalfollowup<?php echo $ftch->zz;?>"><?php echo $ftch->zz; ?></button>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" id="del_btn<?php echo $ftch->zz;?>" name="del_btn" class="btn btn-danger" style="margin-top: 10px;" value="<?php echo $ftch->zz;?>">X</button>
</div>

<script>
$(document).ready(function() {
$("#del_btn<?php echo $ftch->zz;?>").click(function(){
var pr_del_no = $(this).val();
var u_id = '<?php echo $unique_id; ?>';
           $.ajax({
                    url:"pr_del_check.php",
                    data:{pr_del:pr_del_no,unq_id:u_id},
                    type:'POST',
                    success:function(e) {
                    alert('PR Deleted Successfully.');
                        $("#add_bttn_pr").load("pr_bttn.php"); 
						$("#pr_no").load("getupdpo.php");
                        $('body').removeClass('modal-open');
                    }
                  });
            $("#view_mtrl").html('');
})   
              });
</script>


<!-- Modal -->
<div class="modal fade" id="modalfollowup<?php echo $ftch->zz;?>" tabindex="-1" role="dialog" aria-labelledby="followupmodal" aria-hidden="true">
 <div class="modal-dialog" role="document">
  <div class="modal-content" style="width: 850px;">
   <div class="modal-header">
    <h5 class="modal-title" id="followupmodal"><p style="color: darkred;font-size:25px;">Choose Material</p></h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
  

  <div class="modal-body">
<div id="material_dtls<?php echo $ftch->zz;?>">
     <table class="table table-striped"  style="table-layout: auto; width: 100%" border='2'>

                                        <thead> 

                                            <tr> 
  <input type="hidden" name="pr" id="pr" class="form-control" value="<?php echo  $ftch->zz; ?>" readonly>
                        
                         
                                      <th>Materials</th>									
									<th>Qty Raised</th>
                                    <th>Previously Ordered</th>	
									<th>Qty Pending</th>
									<th>Qty Order</th>
                                      
                 
                                           </tr> 

                                        </thead> 


                                        <?php 
$pr_nw = $ftch->zz;
                                        $mtrl_query = mysqli_query($con,"SELECT DISTINCT `material_id` FROM prj_quote_material_vitual_table WHERE pr_no='$pr_nw' AND `unique_id`=".$unique_id." ");


while($mtrl=mysqli_fetch_object($mtrl_query)){

  $mat_id_ss[] = $mtrl->material_id;

$mat_id_nw = implode(",",$mat_id_ss);
                                ?>
                                        <tbody>
 <?php $ft_qry = mysqli_query($con,"SELECT sum(x.`qty`)as `nw_qnty`,x.`material_id`,x.`pr_no`,y.`name` FROM `prj_quote_material_vitual_table` x,`aset_item_creation` y WHERE x.`material_id` = y.`prj_matid` AND x.`unique_id`=".$unique_id." AND x.`pr_no`='$pr_nw' AND x.`material_id` =".$mtrl->material_id." ");

while($fetch = mysqli_fetch_object($ft_qry)) {
	
	$sql_fetchm = mysqli_query($con,"SELECT y.*,sum(y.`qty`)as `ttl_qty` FROM `aset_pr` x, `aset_pr_detail` y, `aset_item_creation` z WHERE x.`aset_pr_no` = '$pr_nw' AND x.`id` = y.`last_id` AND z.`prj_matid` = ".$mtrl->material_id." AND y.`aset_name` = z.`id` GROUP BY y.`aset_name`");
	$show = mysqli_fetch_object($sql_fetchm);
	
	$pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$mtrl->material_id."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);	
	
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show->ttl_qty - ($tot_ord + $fetch->nw_qnty);
	$act_pend = $show->ttl_qty - $tot_ord;?>
                                         
                                          <tr>
                                            
                              
                                  <td>  <input type="checkbox" class="form-check-input" checked id="choose_mat<?php echo $mtrl->material_id; ?>" name="choose_mat[]" value=""> <?php echo $fetch->name; ?> <input type="hidden" class="form-control" id="material_id<?php echo $fetch->material_id; ?>" name="material_id[]" value="<?php echo $fetch->material_id; ?>" enabled> 
                               <input type="hidden" name="pr_no[]" id="pr_no<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->pr_no; ?>" enabled> 
                                 </td>
                                  <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $show->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $fetch->material_id; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $fetch->material_id; ?>"  value="<?php echo $act_pend; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $fetch->material_id; ?>" class="form-control" value="<?php echo $fetch->nw_qnty; ?>" onkeyup="nwgetValues(<?php echo $fetch->material_id; ?>)"  enabled></td>

                                  <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $fetch->material_id; ?>').click(function() {
    $('#material_id<?php echo $fetch->material_id; ?>,#pr_no<?php echo $fetch->material_id; ?>,#qty_vrtl<?php echo $fetch->material_id; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $fetch->material_id; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $fetch->material_id; ?>").val();
 var pend_q = $("#calc_pending<?php echo $fetch->material_id; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $fetch->material_id; ?>").val('');
 
  $("#qty_pend<?php echo $fetch->material_id; ?>").val('<?php echo $act_pend; ?>');
 }
});
       });
</script>  
                                          </tr>
                                         <?php  }  }?>

                                          <?php 

 $sql_fetchm = mysqli_query($con,"SELECT y.*,SUM(y.`qty`)as`ttl_qty`,z.`name`,z.`prj_matid` as matide,x.`aset_pr_no` FROM `aset_pr` x, `aset_pr_detail` y, `aset_item_creation` z WHERE x.`aset_pr_no` = '$pr_nw' AND x.`id` = y.`last_id` AND z.`prj_matid` NOT IN ($mat_id_nw) AND z.`status`='1' AND y.`aset_name` = z.`prj_matid` GROUP BY y.`material` ");
if(mysqli_affected_rows($con)>0){
 while($show_nw = mysqli_fetch_object($sql_fetchm)){
	 
	  $pr_nw_qry = mysqli_query($con, "SELECT x.*,SUM(x.`qty`)as`all_odr` FROM `prj_quote_material_vitual_table` x,`prj_po_order` a  WHERE x.`material_id` ='".$show_nw->matide."' AND a.`status`='1' AND x.`unique_id` = a.`unique_id` AND x.`pr_no` = '$pr_nw' GROUP BY x.`material_id`") ;
	if(mysqli_affected_rows($con)>0){
		
		$row1 = mysqli_fetch_object($pr_nw_qry);
		$tot_ord= $row1->all_odr;
		}else{
			$tot_ord= 0;
			}
	$pend_qty=$show_nw->ttl_qty - $tot_ord;
	
	?>

                    <tr>
                                            
                              
                                  <td> <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $show_nw->matide; ?>" name="choose_mat[]" value="" <?php if($pend_qty<1){ echo 'disabled';} ?>> <?php echo $show_nw->material; ?>
      <input type="hidden" class="form-control" id="material_id<?php echo $show_nw->matide; ?>" name="material_id[]" value="<?php echo $show_nw->matide; ?>" disabled> 
        
     
    <input type="hidden" name="pr_no[]" id="pr_no<?php echo $show_nw->matide; ?>" class="form-control" value="<?php echo $show_nw->rescopr_no; ?>" disabled></td>
                                 <td>

      <input type="text" name="qty_stk[]" id="qty_stk<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $show_nw->ttl_qty; ?>" disabled>
      
    </td>
	<td>

      <input type="text" name="qty_odr[]" id="qty_odr<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $tot_ord; ?>" disabled>
      
    </td>
	
	<td>

      <input type="text" name="qty_pend[]" id="qty_pend<?php echo $show_nw->matide; ?>"  class="form-control" value="<?php echo $pend_qty; ?>" disabled>
      <input type="hidden" name="calc_pending[]" id="calc_pending<?php echo $show_nw->matide; ?>"  value="<?php echo $pend_qty; ?>">
    </td>
	
	
                                  <td><input type="number" name="qty_vrtl[]" id="qty_vrtl<?php echo $show_nw->matide; ?>" class="form-control" value="" onkeyup="nwgetValues(<?php echo $show_nw->matide; ?>)" disabled></td>

                                                                    <script>
        
          function nwgetValues(i) {
            
       var ordr_qty = $('#qty_vrtl'+i).val();
	
           var p_qty = $('#qty_odr'+i).val();
		   
                var qty = $('#qty_stk'+i).val();
				if(qty > 0  && ordr_qty >= 0){
           var qty_pend = qty - (+ordr_qty+ + p_qty);
            $('#qty_pend'+i).val(qty_pend)
				}else {
                  $('#qty_pend'+i).val('0');
                }
					
              
                      
                   

                           
	
            
          }

</script>
                                  <script>

$(document).ready(function(){
     $('#choose_mat<?php echo $show_nw->matide; ?>').click(function() {
    $('#material_id<?php echo $show_nw->matide; ?>,#pr_no<?php echo $show_nw->matide; ?>,#qty_vrtl<?php echo $show_nw->matide; ?>').attr('disabled', !this.checked);

  });
    $("#qty_vrtl<?php echo $show_nw->matide; ?>").keyup(function(){
 var ordr_q = $("#qty_vrtl<?php echo $show_nw->matide; ?>").val();
 var pend_q = $("#calc_pending<?php echo $show_nw->matide; ?>").val();

 if( parseFloat(ordr_q) > parseFloat(pend_q)){

  alert("Order Quantity Can't Be Greater Than Pending Quantity.");
  $("#qty_vrtl<?php echo $show_nw->matide; ?>").val('');
 
  $("#qty_pend<?php echo $show_nw->matide; ?>").val('<?php echo $pend_qty; ?>');
 }
});
       });
</script>  
                                          </tr>
<?php }} ?>
                             
                                         </tbody>

                                       </table>
                                   </div>
                                       <div class="form-group col-lg-6 col-md-6">
  <script>
$(document).on('click','#sbmt_nw<?php echo $ftch->zz;?>',function(e) {
 var prdt = $("#material_dtls<?php echo $ftch->zz;?>").find('input').serialize();

         $.ajax({
                    url:"add_nw_vrtl.php",
                    data:prdt,
                    type:'POST',
                    success:function(e) {
                        $("#add_bttn_pr").load("pr_bttn.php"); 
						$("#pr_no").load("getupdpo.php");
                      $('body').removeClass('modal-open');  
                    }
                  });
          
               $("#view_mtrl").html('');
               $("#total_sum_amount").val('');
               $("#total_sum_gst").val('');
               $("#total_sum_all").val('');
               $("#chque_amnt").val('');
               $("#chque_days").val('');
               $("#crdt_amnt").val('');
               $("#crdt_days").val(''); 
               $("#advnc_amt").val('');
               $("#intrm_amt").val('');
               $("#final_amt").val('');

       
           });
</script>         
            

                <input type="button" name="sbmt_nw" value="UPDATE" class="btn btn-success" id="sbmt_nw<?php echo $ftch->zz;?>">

  </div>
          <div class="modal-footer">
       
      <!-- only for reference, not in use -->
 
  </div>
  </div>
</div>
</div>
</div> 
</div>
<?php unset($mat_id_nw); } } ?>