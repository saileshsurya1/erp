<?php 
require_once('../../config.php');
require_once('function.php'); 
error_reporting(0);
?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getworkdtls.php <self page name>
# About Page: This page is used to fetch all the BMS details after select the Project and Sub Project from job_order_rqst page.
        

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Modification By: Jyotirani Panda 
# Modification Date: 2022-02-1

# Linked Page(s): job_order_rqst.php
# Database Tables: 

-->
<script type="text/javascript">

  $("#update").click(function(){
    var checked = $(".chk3:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
        
    }
   
});

</script>
<?php
$proj = $_GET['proj'];
$subproj = $_GET['subproj'];

if(isset($_SESSION['UNIQUE']))
{
	$unqi = $_SESSION['UNIQUE'];
	$neval = '1';
}
if(isset($_GET['unqis']))
{
	$unqi = $_GET['unqis'];
	$neval = '2';
}

if(isset($_GET['unqidd']))
{
	$unqidd = $_GET['unqidd'];
}


 //qty uom unit_price total_amnt gst_percnt gst_val tot_val

$sql = mysqli_query($con,"select * from `prj_sub_bms` where project_id = '$proj' AND bms_type = 'Work' AND first_stage_aprrove='1' AND sec_stage_approve='1' AND FIND_IN_SET('$subproj',`sproject_id`) ORDER BY id ASC ") or die(mysqli_error($con));

 $vendor_id=$_GET['vendorname'];

 $currency=$_GET['currency_id'];

$get_cur=mysqli_query($con,"select * from mstr_currency where id ='$currency'");
$get_currency = mysqli_fetch_object($get_cur);

$spro = mysqli_query($con,"select * from `prj_project` where id = '$proj'") or die(mysqli_error($con));

$spro_res = mysqli_fetch_object($spro);
					$protype = $spro_res->ptype;
if($protype!='Corporate'){
 ?>


<div class="table-responsive">
	<table class="table table-bordered">
 		<thead>
 			<input type="hidden" name="currency" id="currency" value="<?php echo $currency; ?>">
 			<tr>
 				<th><input type="checkbox" class="form-check-input" id="choose_all" name="choose_all_mat1"></th>
 				<th>BMS</th>
 				<th>Work Desc</th>
 				<th>SAC Code</th>
 				<?php
					$ttlq = mysqli_query($con,"SELECT SUM(z.`qty`) as hb_qty FROM `prj_order` x, `prj_order_details` y, `prj_order_add` z WHERE x.`project_name` = '$proj' AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = '$subproj' AND x.`unique_id` = z.`unique_id` "); 
					
					$ftch_qt = mysqli_fetch_object($ttlq);
					$hbq = $ftch_qt->hb_qty;

				?>
 				<th>Qty</th>
 				<th>UOM</th>
 				<th>Unit Price</th>
 				<th>Total Amt</th>
 				<th>GST%</th>
 				<th>GST Val</th>
 				<th>Total Val</th>
 			</tr>
 		</thead>
 		<tbody>
 			<?php							
				$cnt =0;
				while($row = mysqli_fetch_object($sql)){
				$bm = $row->id;
				 $wdescp = $row->alias_name;
				$sac = $row->code;
				$uom = $row->uom;
				$bms = getDtls($con,'sub_bms','prj_sub_bms','id',$bm);			
			?>
			<tr>
				<?php


			  $getvenfin = mysqli_query($con,"SELECT z.* FROM `prj_rate_rqst_regular` x,`prj_rglr_rqst` z WHERE x.prj_id ='$proj' AND x.`subprj_id`='$subproj'   AND x.unique_id=z.unique_id and x.`v_name`='$vendor_id' AND x.`stg1_approve`='1' AND x.`stg2_approve`='1'");

			$getregven = mysqli_num_rows($getvenfin);

			if($getregven>0){

			    $getvendid = mysqli_query($con,"SELECT z.unit_rate as unit_rate FROM `prj_rate_rqst_regular` x,`prj_rglr_rqst` z WHERE x.prj_id ='$proj' AND x.`subprj_id`='$subproj' AND z.subbms_id='$bm'  AND x.unique_id=z.unique_id and x.`v_name`='$vendor_id' AND x.`stg1_approve`='1' AND x.`stg2_approve`='1' ");

						$getvnd = mysqli_fetch_object($getvendid);


			  }else{

					$getvn = mysqli_query($con,"SELECT z.unit_rate as unit_rate FROM prj_rate_rqst_prjct x,prj_rate_rqst_sp y,prj_rate_rqst z WHERE x.prj_id ='$proj' AND y.sp_id='$subproj' AND z.bms_id='$bm' AND x.unique_id=y.unique_id AND x.unique_id=z.unique_id and x.`stg1_approve`='1' AND x.`stg2_approve`='1' order by x.`id` desc limit 1");

					  $getvnd = mysqli_fetch_object($getvn);
				}

				// calculation total available qty

						 $job_ordr = mysqli_query($con,"SELECT SUM(y.`qty`) as jo_qty FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = '$proj' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$subproj' AND y.`bm` = '$bm' AND y.`status` = '1' AND (x.`first_stage_approve`!='3' AND  x.`second_stage_approve`!='3') ");

									$fo_ordr = mysqli_fetch_object($job_ordr);
									$foq = $fo_ordr->jo_qty;

									


						 $getbmsdetails = mysqli_query($con,"SELECT main_bms_id,bms_type from prj_sub_bms where id ='$bm'and bms_type='Work'");
             $resbm = mysqli_fetch_object($getbmsdetails);
             $get_count = mysqli_num_rows($getbmsdetails);
             $mainbm = $resbm->main_bms_id;

						  $getqty = mysqli_query($con,"SELECT bmqty_allvill,allbill_smqty,deviation_required_bmqty,id from prj_village_qty where project_id='$proj' and subprj_id='$subproj'and first_stage_aprrove='1' and second_stage_aprrove='1'");
							 $res = mysqli_fetch_object($getqty);
							 $get_check = mysqli_num_rows($getqty);
									if($get_check>0)
									{

										 $bmqtyallv = $res->bmqty_allvill;
										 $bmqtyallb = $res->allbill_smqty;
										 $reqdev    = $res->deviation_required_bmqty;


										 $get_same = mysqli_query($con,"SELECT SUM(`qty`) as tot_qty from prj_village_qty_detail where prj_vill_id ='$res->id' and bm='$mainbm' AND bm_type='Work'");

										$res_qty  = mysqli_fetch_object($get_same);
										  $avlnew= $res_qty->tot_qty;


									$gtsubq = mysqli_query($con,"SELECT `standard_qty` from prj_village_qty_deviation where prj_vill_id ='$res->id' and sub_bms_id ='$bm' AND bm_type='Work'");
                    $getsubqtys = mysqli_num_rows($gtsubq);
                    $getsubqty = mysqli_fetch_object($gtsubq);

									
									if($getsubqtys>0)
										 {

										 
												 	 $totavqt   = $getsubqty->standard_qty*$avlnew;



												 	 $avlblnc = $totavqt - $foq;


										 }else{

										     $avlblnc = $avlnew - $foq;
							  	   }

							  	  $set_format ="2";// This indicate for new format according to the village quantity.

							   }else{

										 $avlblnc = $hbq - $foq;
										 $set_format ="1";// This indicate for old  format according to the village quantity.
					   	  }
						//Add closed joborder qty


							$jobclse_qty = mysqli_query($con,"SELECT SUM(y.`jo_qty`) as jo_closeqty FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = '$proj' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$subproj' AND y.`bm` = '$bm' AND y.`status` = '1' AND (x.`first_stage_approve`!='3' AND  x.`second_stage_approve`!='3') ");
							if(mysqli_num_rows($jobclse_qty)>0){

								$getcloseqty = mysqli_fetch_object($jobclse_qty); 
								 $closeqty = $getcloseqty->jo_closeqty;

							 $blnc = $avlblnc+$closeqty;

						  	}else{

								$blnc = $avlblnc;

							 }


			 ?> 

			 <?php 


					$get_editqty = mysqli_query($con," SELECT * FROM prj_joborder_req_dtls where sub_proj_id ='$subproj' and bm ='$bm'  and uniqcode ='$unqidd'");

					$edit_qty = mysqli_fetch_object($get_editqty);

					  $edit_count = mysqli_num_rows($get_editqty); 

					$editqty = $edit_qty->qty;

					echo $editunit_price = $edit_qty->unit_price;
					$edittotal_amnt = $edit_qty->total_amnt;
					$editgst_percent = $edit_qty->gst_percent;
					$editgstval = $edit_qty->gstval;
					$edittotal = $edit_qty->total;

					?>

					<?php if(isset($unqidd)){?>

			   <td>
              <input type="checkbox" id="chk<?php echo $cnt; ?>" name="chk[]" value="<?php echo $cnt; ?>"  class="chk3" <?php if($edit_count>0 ){ ?> checked  <?php }?>>
              </td>


					<?php } else{ ?>

			     	<td>
          <input type="checkbox" id="chk<?php echo $cnt; ?>" name="chk[]" value="<?php echo $cnt; ?>"  class="chk3" <?php if($blnc>0 ){ }else{ ?> disabled <?php }?>>
              </td>

          <?php } ?>

				

				<td>
					<input type="text" name="bm<?php echo $cnt; ?>" id="bm<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $bms; ?>">
 					<input type="hidden" name="bm_id<?php echo $cnt; ?>" id="bm_id<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $bm; ?>">
				</td>

				<td>
				
					<textarea name="wdescp<?php echo $cnt; ?>" id="wdescp<?php echo $cnt; ?>" readonly class="form-control" value="<?php echo $wdescp; ?>"><?php echo $wdescp; ?></textarea>
				</td>

				<td>
					<input type="text" id="ssc_code<?php echo $cnt; ?>" name="ssc_code<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $sac; ?>">
				</td>
				
				<td>
				 <?php
					//Fetch Bom labour work expense  vendor qty
						 	/*
						 	$sql_work_qty = mysqli_query($con,"SELECT a.*  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$bm' AND b.`id`=a.`sub_work_lbr` AND b.first_stage_aprrove='1' AND b.sec_stage_approve='1'  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$proj' "); 
						 if(mysqli_num_rows($sql_work_qty)>0)
						 {
						 	$sql_work_qty = mysqli_query($con,"SELECT SUM(a.vendor_qty) as total_vendor_qty  FROM `prj_order` x, prj_order_details y, `prj_bom_labour` a ,`prj_sub_bms` b WHERE  a.`project_id`=x.`id` AND a.`sub_work_lbr` ='$bm'  AND b.`id`=a.`sub_work_lbr` AND b.first_stage_aprrove='1' AND b.sec_stage_approve='1'  and x.`unique_id`=y.`unique_id` AND y.`sp_name`='$subproj' AND  x.`project_name` = '$proj' "); 

						 	$row_work_qty=mysqli_fetch_object($sql_work_qty);
							 $work_qty=$row_work_qty->total_vendor_qty;
						 }
						 else
						 {
						 	 $work_qty=1;
						 } */


						
					?>
					<input type="text" name="qty<?php echo $cnt; ?>" id="qty<?php echo $cnt; ?>" class="form-control asqty<?php echo $cnt; ?> asqty1 chk31" readonly="" value="<?php echo isset($unqidd) ? $editqty : ''; ?>">
					<span style="color: green;"><b>(Total Avl Qty = <?php echo $blnc; ?>)</b></span>
					<input type="hidden" name="blnc_qty<?php echo $cnt; ?>" id="blnc_qty<?php echo $cnt; ?>" class="form-control" value="<?php echo $blnc; ?>">
				</td>

				<td>
					<input type="text" name="uom<?php echo $cnt; ?>" id="uom<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $uom; ?>">
				</td>

				<td>
					<div id="displayform" class="input-group">
					<span class="input-group-addon currency"> <i class="fa fa-<?php echo strtolower($get_currency->currency_code);?>"></i> </span>
					<input type="text" name="unit_price<?php echo $cnt; ?>" id="unit_price<?php echo $cnt; ?>" class="form-control chk31" readonly  value="<?php echo isset($unqidd) ? $editunit_price :''; ?>">
				</div>
				</td>

				<td>
					<input type="text" name="total_amnt<?php echo $cnt; ?>" id="total_amnt<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo isset($unqidd) ? $edittotal_amnt : ''; ?>">
				</td>

				<td>
	    <select name="gst_percnt<?php echo $cnt; ?>" id="gst_percnt<?php echo $cnt; ?>" class="form-control chk31" readonly>
					    <option value="">Select GST%</option>
					    <option value="0" <?php echo isset($editgst_percent) && $editgst_percent == "0" ? 'selected' : ''; ?>>0%</option>
					    <option value="5" <?php echo isset($editgst_percent) && $editgst_percent == "5" ? 'selected' : ''; ?>>5%</option>
					    <option value="12" <?php echo isset($editgst_percent) && $editgst_percent == "12" ? 'selected' : ''; ?>>12%</option>
					    <option value="18" <?php echo isset($editgst_percent) && $editgst_percent == "18" ? 'selected' : ''; ?>>18%</option>
					    <option value="28" <?php echo isset($editgst_percent) && $editgst_percent == "28" ? 'selected' : ''; ?>>28%</option>
					</select>
					<input type="hidden" name="unq" id="unq" value="<?php echo $unqi; ?>">
					<input type="hidden" name="neval" id="neval" value="<?php echo $neval; ?>">
				</td>

				<td>
					<input type="text" name="gst_val<?php echo $cnt; ?>" id="gst_val<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo isset($unqidd) ? $editgstval : ''; ?>">
				</td>

				<td>
					<input type="text" name="tot_val<?php echo $cnt; ?>" id="tot_val<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo isset($unqidd) ? $edittotal : ''; ?>">
					<input type="hidden" name="proj" id="proj" value="<?php echo $proj; ?>">
 					<input type="hidden" name="subproj" id="subproj" value="<?php echo $subproj; ?>">
 					<input type="hidden" name="set_format" id="set_format" value="<?php echo $set_format; ?>">
 					
				</td>

			</tr>

			<!-- <script>
				$("#save").click(function(){
					if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

						var qt = $('#qty<?php echo $cnt; ?>').val();
						var untp = $('#unit_price<?php echo $cnt; ?>').val();
						var gstp = $('#gst_percnt<?php echo $cnt; ?>').val();

						if(qt == ''){
							alert("Qty Required");
							$('#qty<?php echo $cnt; ?>').focus();
							return false;
						}

						if(untp == ''){
							alert("Unit Price Required");
							$('#unit_price<?php echo $cnt; ?>').focus();
							return false;
						}

						if(gstp == ''){
							alert("GST Percent Required");
							$('#gst_percnt<?php echo $cnt; ?>').focus();
							return false;
						}
		        

		      } 

	        
				});
			</script> -->

			<script>
				$('#chk<?php echo $cnt; ?>').click(function(){

			        if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

			        $('#qty<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#unit_price<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#gst_percnt<?php echo $cnt; ?>').removeAttr('readonly');

			        // $('#qty<?php echo $cnt; ?>').attr('required',true);
		        	// $('#unit_price<?php echo $cnt; ?>').attr('required',true);
		        	// $('#gst_percnt<?php echo $cnt; ?>').attr('required',true);

			        } 

			        else{
			          $('#qty<?php echo $cnt; ?>').attr('readonly', 'readonly');
			          $('#unit_price<?php echo $cnt; ?>').attr('readonly', 'readonly');
			          $('#gst_percnt<?php echo $cnt; ?>').attr('readonly', 'readonly');

			          // $('#qty<?php echo $cnt; ?>').removeAttr('required');
	          		// $('#unit_price<?php echo $cnt; ?>').removeAttr('required');
	          		// $('#gst_percnt<?php echo $cnt; ?>').removeAttr('required');

			        }
			      });
			</script>
			<script>
		      	$("#unit_price<?php echo $cnt; ?>,#qty<?php echo $cnt; ?>,#gst_percnt<?php echo $cnt; ?>").keyup(function(){
				 var qty = $("#qty<?php echo $cnt; ?>").val();
				 
				 var unit_price = $("#unit_price<?php echo $cnt; ?>").val();
				 
				 var ttl = qty*unit_price;
				 //alert(ttl);
				 
				 $("#total_amnt<?php echo $cnt; ?>").val(ttl);
			  	});
			  
			  	$("#gst_percnt<?php echo $cnt; ?>").change(function(){
				 var gst = $("#gst_percnt<?php echo $cnt; ?>").val();
				 
				 var ttlm = $("#total_amnt<?php echo $cnt; ?>").val();
				 
				 var test = (gst*ttlm)/100;
				 //alert(ttl);
				 var test1 = +ttlm+test;
				 $("#gst_val<?php echo $cnt; ?>").val(test);
				 $("#tot_val<?php echo $cnt; ?>").val(test1);
			  	});

			  	$("#unit_price<?php echo $cnt; ?>,#qty<?php echo $cnt; ?>").keyup(function(){
				 var gst = $("#gst_percnt<?php echo $cnt; ?>").val();
				 
				 var ttlm = $("#total_amnt<?php echo $cnt; ?>").val();
				 
				 var test = (gst*ttlm)/100;
				 //alert(ttl);
				 var test1 = +ttlm+test;
				 $("#gst_val<?php echo $cnt; ?>").val(test);
				 $("#tot_val<?php echo $cnt; ?>").val(test1);
			  	}); 		  
			</script>


			<script>
				$('#qty<?php echo $cnt; ?>').keyup(function(){

			       	var qt = parseInt($("#qty<?php echo $cnt; ?>").val());
			        var lft_qt = $("#blnc_qty<?php echo $cnt; ?>").val();

			        if(qt > lft_qt){
			        	alert("Given Qty cannot be greater than Available Qty");
			        	$("#qty<?php echo $cnt; ?>").focus();
			        	$("#qty<?php echo $cnt; ?>").val('');
			        	$("#save").hide();
			        }else{
			        	$("#save").show();
			        }

			      });
			</script>
			
<?php 
	$cnt++; } 
?>
 			
 		</tbody>
 	</table>
</div> 
<script>
    $(document).ready(function() {
      $('#choose_all').click(function() {
        $('.chk3').prop('checked', this.checked);

        if ($("#choose_all").is(":checked")) {
				$('.chk31').removeAttr('readonly');
		} 
		else{
				$('.chk31').attr('readonly', 'readonly');
		}
      });
    });
    $(document).ready(function() {	
					
				 if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

			        $('#qty<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#gst_percnt<?php echo $cnt; ?>').removeAttr('readonly');

			        } 
   
                });
</script>
<?php 
}else{
?>


<div class="table-responsive">
	<table class="table table-bordered">
 		<thead>
 			<input type="hidden" name="currency" id="currency" value="<?php echo $currency; ?>">
 			<tr>
 				<th><input type="checkbox" class="form-check-input" id="choose_all" name="choose_all_mat1"></th>
 				<th>BMS</th>
 				<th>Work Desc</th>
 				<th>SAC Code</th>
 				<?php
					$ttlq = mysqli_query($con,"SELECT SUM(z.`qty`) as hb_qty FROM `prj_order` x, `prj_order_details` y, `prj_order_add` z WHERE x.`project_name` = '$proj' AND x.`unique_id` = y.`unique_id` AND y.`sp_name` = '$subproj' AND x.`unique_id` = z.`unique_id` "); 
					$ftch_qt = mysqli_fetch_object($ttlq);
					$hbq = $ftch_qt->hb_qty;

				?>
 				<th>Qty</th>
 				<th>UOM</th>
 				<th>Unit Price</th>
 				<th>Total Amt</th>
 				<th>GST%</th>
 				<th>GST Val</th>
 				<th>Total Val</th>
 			</tr>
 		</thead>
 		<tbody>
 			<?php							
				$cnt =0;
				while($row = mysqli_fetch_object($sql)){
				$bm = $row->id;
				$wdescp = $row->alias_name;
				$sac = $row->code;
				$uom = $row->uom;
				$bms = getDtls($con,'sub_bms','prj_sub_bms','id',$bm);			
			?>
			<tr>
				<?php 

				$getvenfin = mysqli_query($con,"SELECT z.* FROM `prj_rate_rqst_regular` x,`prj_rglr_rqst` z WHERE x.prj_id ='$proj' AND x.`subprj_id`='$subproj'   AND x.unique_id=z.unique_id and x.`v_name`='$vendor_id' AND x.`stg1_approve`='1' AND x.`stg2_approve`='1'");

			$getregven = mysqli_num_rows($getvenfin);

			if($getregven>0){

			    $getvendid = mysqli_query($con,"SELECT z.unit_rate as unit_rate FROM `prj_rate_rqst_regular` x,`prj_rglr_rqst` z WHERE x.prj_id ='$proj' AND x.`subprj_id`='$subproj' AND z.subbms_id='$bm'  AND x.unique_id=z.unique_id and x.`v_name`='$vendor_id' AND x.`stg1_approve`='1' AND x.`stg2_approve`='1'");

						$getvnd = mysqli_fetch_object($getvendid);


			  }else{

					$getvn = mysqli_query($con,"SELECT z.unit_rate as unit_rate FROM prj_rate_rqst_prjct x,prj_rate_rqst_sp y,prj_rate_rqst z WHERE x.prj_id ='$proj' AND y.sp_id='$subproj' AND z.bms_id='$bm' AND x.unique_id=y.unique_id AND x.unique_id=z.unique_id and x.`stg1_approve`='1' AND x.`stg2_approve`='1'");

					  $getvnd = mysqli_fetch_object($getvn);
				}

				?>


     <?php 


					$get_editqty = mysqli_query($con," SELECT * FROM prj_joborder_req_dtls where sub_proj_id ='$subproj' and bm ='$bm'  and uniqcode ='$unqidd'");

					$edit_qty = mysqli_fetch_object($get_editqty);

					  $edit_count = mysqli_num_rows($get_editqty); 

					$editqty = $edit_qty->qty;

					$editunit_price = $edit_qty->unit_price;
					$edittotal_amnt = $edit_qty->total_amnt;
					$editgst_percent = $edit_qty->gst_percent;
					$editgstval = $edit_qty->gstval;
					$edittotal = $edit_qty->total;

					?>

					<?php if(isset($unqidd)){?>

			   <td>
              <input type="checkbox" id="chk<?php echo $cnt; ?>" name="chk[]" value="<?php echo $cnt; ?>"  class="chk3" <?php if($edit_count>0 ){ ?> checked  <?php }?>>
              </td>


					<?php } else{ ?>


				<td>
             <input type="checkbox" id="chk<?php echo $cnt; ?>" name="chk[]" value="<?php echo $cnt; ?>" class="chk3" >
              </td>

          <?php } ?>


			
				<td>
					<input type="text" name="bm<?php echo $cnt; ?>" id="bm<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $bms; ?>">
 					<input type="hidden" name="bm_id<?php echo $cnt; ?>" id="bm_id<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $bm; ?>">
				</td>

				<td>
					<input type="text" name="wdescp<?php echo $cnt; ?>" id="wdescp<?php echo $cnt; ?>" readonly class="form-control" value="<?php echo $wdescp; ?>">
				</td>

				<td>
					<input type="text" id="ssc_code<?php echo $cnt; ?>" name="ssc_code<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $sac; ?>">
				</td>
				
				<td>
					
					<input type="text" name="qty<?php echo $cnt; ?>" id="qty<?php echo $cnt; ?>" class="form-control asqty<?php echo $cnt; ?> asqty1 chk31" readonly="" value="<?php echo isset($unqidd) ? $editqty : ''; ?>">
					
					<input type="hidden" name="blnc_qty<?php echo $cnt; ?>" id="blnc_qty<?php echo $cnt; ?>" class="form-control" value="<?php echo $blnc; ?>">
				</td>

				<td>
					<input type="text" name="uom<?php echo $cnt; ?>" id="uom<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $uom; ?>">
				</td>

				<td>
					<div>
						<div id="displayform" class="input-group">
					<span class="input-group-addon currency"> <i class="fa fa-<?php echo strtolower($get_currency->currency_code);?>"></i> </span>
					<input type="text" name="unit_price<?php echo $cnt; ?>" id="unit_price<?php echo $cnt; ?>" class="form-control chk31"  value="<?php echo isset($unqidd) ? $editunit_price :''; ?>"></div>
				</td>

				<td>
					<input type="text" name="total_amnt<?php echo $cnt; ?>" id="total_amnt<?php echo $cnt; ?>" class="form-control" value="<?php echo isset($unqidd) ? $edittotal_amnt : ''; ?>" readonly>
				</td>

				<td>
					<select name="gst_percnt<?php echo $cnt; ?>" id="gst_percnt<?php echo $cnt; ?>" class="form-control chk31" readonly>
					    <option value="">Select GST%</option>
					    <option value="0" <?php echo isset($editgst_percent) && $editgst_percent == "0" ? 'selected' : ''; ?>>0%</option>
					    <option value="5" <?php echo isset($editgst_percent) && $editgst_percent == "5" ? 'selected' : ''; ?>>5%</option>
					    <option value="12" <?php echo isset($editgst_percent) && $editgst_percent == "12" ? 'selected' : ''; ?>>12%</option>
					    <option value="18" <?php echo isset($editgst_percent) && $editgst_percent == "18" ? 'selected' : ''; ?>>18%</option>
					    <option value="28" <?php echo isset($editgst_percent) && $editgst_percent == "28" ? 'selected' : ''; ?>>28%</option>
					</select>
					<input type="hidden" name="unq" id="unq" value="<?php echo $unqi; ?>">
					<input type="hidden" name="neval" id="neval" value="<?php echo $neval; ?>">
				</td>

				<td>
					<input type="text" name="gst_val<?php echo $cnt; ?>" id="gst_val<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo isset($unqidd) ? $editgstval : ''; ?>">
				</td>

				<td>
					<input type="text" name="tot_val<?php echo $cnt; ?>" id="tot_val<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo isset($unqidd) ? $edittotal : ''; ?>">
					<input type="hidden" name="proj" id="proj" value="<?php echo $proj; ?>">
 					<input type="hidden" name="subproj" id="subproj" value="<?php echo $subproj; ?>">
				</td>

			</tr>

			<!-- <script>
				$("#save").click(function(){
					if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

						var qt = $('#qty<?php echo $cnt; ?>').val();
						var untp = $('#unit_price<?php echo $cnt; ?>').val();
						var gstp = $('#gst_percnt<?php echo $cnt; ?>').val();

						if(qt == ''){
							alert("Qty Required");
							$('#qty<?php echo $cnt; ?>').focus();
							return false;
						}

						if(untp == ''){
							alert("Unit Price Required");
							$('#unit_price<?php echo $cnt; ?>').focus();
							return false;
						}

						if(gstp == ''){
							alert("GST Percent Required");
							$('#gst_percnt<?php echo $cnt; ?>').focus();
							return false;
						}
		        

		      } 

	        
				});
			</script> -->

			<script>
				$('#chk<?php echo $cnt; ?>').click(function(){

			        if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

			        $('#qty<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#unit_price<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#gst_percnt<?php echo $cnt; ?>').removeAttr('readonly');

			        // $('#qty<?php echo $cnt; ?>').attr('required',true);
		        	// $('#unit_price<?php echo $cnt; ?>').attr('required',true);
		        	// $('#gst_percnt<?php echo $cnt; ?>').attr('required',true);

			        } 

			        else{
			          $('#qty<?php echo $cnt; ?>').attr('readonly', 'readonly');
			          $('#unit_price<?php echo $cnt; ?>').attr('readonly', 'readonly');
			          $('#gst_percnt<?php echo $cnt; ?>').attr('readonly', 'readonly');

			          // $('#qty<?php echo $cnt; ?>').removeAttr('required');
	          		// $('#unit_price<?php echo $cnt; ?>').removeAttr('required');
	          		// $('#gst_percnt<?php echo $cnt; ?>').removeAttr('required');

			        }
			      });
			</script>
			<script>
		      	$("#unit_price<?php echo $cnt; ?>,#qty<?php echo $cnt; ?>,#gst_percnt<?php echo $cnt; ?>").keyup(function(){
				 var qty = $("#qty<?php echo $cnt; ?>").val();
				 
				 var unit_price = $("#unit_price<?php echo $cnt; ?>").val();
				 
				 var ttl = qty*unit_price;
				 //alert(ttl);
				 
				 $("#total_amnt<?php echo $cnt; ?>").val(ttl);
			  	});
			  
			  	$("#gst_percnt<?php echo $cnt; ?>").change(function(){
				 var gst = $("#gst_percnt<?php echo $cnt; ?>").val();
				 
				 var ttlm = $("#total_amnt<?php echo $cnt; ?>").val();
				 
				 var test = (gst*ttlm)/100;
				 //alert(ttl);
				 var test1 = +ttlm+test;
				 $("#gst_val<?php echo $cnt; ?>").val(test);
				 $("#tot_val<?php echo $cnt; ?>").val(test1);
			  	});

			  	$("#unit_price<?php echo $cnt; ?>,#qty<?php echo $cnt; ?>").keyup(function(){
				 var gst = $("#gst_percnt<?php echo $cnt; ?>").val();
				 
				 var ttlm = $("#total_amnt<?php echo $cnt; ?>").val();
				 
				 var test = (gst*ttlm)/100;
				 //alert(ttl);
				 var test1 = +ttlm+test;
				 $("#gst_val<?php echo $cnt; ?>").val(test);
				 $("#tot_val<?php echo $cnt; ?>").val(test1);
			  	}); 		  
			</script>


		
			
<?php 
	$cnt++; } 
?>
 			
 		</tbody>
 	</table>
</div> 
<script>
    $(document).ready(function() {
      $('#choose_all').click(function() {
        $('.chk3').prop('checked', this.checked);

        if ($("#choose_all").is(":checked")) {
				$('.chk31').removeAttr('readonly');
		} 
		else{
				$('.chk31').attr('readonly', 'readonly');
		}
      });
    });
    $(document).ready(function() {	
					
				 if ($("#chk<?php echo $cnt; ?>").is(":checked")) {

			        $('#qty<?php echo $cnt; ?>').removeAttr('readonly');
			        $('#gst_percnt<?php echo $cnt; ?>').removeAttr('readonly');

			        } 
   
                });
</script>

<?php } ?>
<!-- <div class="col-lg-12" style="text-align:right;">
<div class="form-group">

</div>
</div> -->



							
							