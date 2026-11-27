<?php 
require_once('../../config.php');
require_once('function.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Project Module <Module name for which is it used>
# Page Name: getworkdtls.php <self page name>
# About Page: This page is used to fetch all the BMS details after select the Project and Sub Project from job_order_rqst page.
        
# Creation By: Saheb Chakraborty 
# Creation Date: 2020-07-20

# Modification By: Prabhat Pani 
# Modification Date: 2021-08-11

# Linked Page(s): job_order_rqst.php
# Database Tables: 

-->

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


 //qty uom unit_price total_amnt gst_percnt gst_val tot_val

$sql = mysqli_query($con,"select * from `prj_sub_bms` where project_id = '$proj' AND bms_type = 'Work' AND FIND_IN_SET('$subproj',`sproject_id`) ORDER BY id ASC ") or die(mysqli_error($con));
 ?>

<div class="table-responsive">
	<table class="table table-bordered">
 		<thead>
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

				<td>
					<input type="checkbox" id="chk<?php echo $cnt; ?>" name="chk[]" value="<?php echo $cnt; ?>" class="chk3">
				</td>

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
					<?php
						$job_ordr = mysqli_query($con,"SELECT SUM(y.`qty`) as jo_qty FROM `prj_joborder_req` x, `prj_joborder_req_dtls` y WHERE x.`proj_id` = '$proj' AND x.`uniqval` = y.`uniqcode` AND y.`sub_proj_id` = '$subproj' AND y.`bm` = '$bm' AND y.`status` = '1' ");
						$fo_ordr = mysqli_fetch_object($job_ordr);

						$foq = $fo_ordr->jo_qty;
						$blnc = $hbq - $foq;
					?>
					<input type="text" name="qty<?php echo $cnt; ?>" id="qty<?php echo $cnt; ?>" class="form-control asqty<?php echo $cnt; ?> asqty1 chk31" readonly="">
					<span style="color: green;"><b>(Total Avl Qty = <?php echo $blnc; ?>)</b></span>
					<input type="hidden" name="blnc_qty<?php echo $cnt; ?>" id="blnc_qty<?php echo $cnt; ?>" class="form-control" value="<?php echo $blnc; ?>">
				</td>

				<td>
					<input type="text" name="uom<?php echo $cnt; ?>" id="uom<?php echo $cnt; ?>" class="form-control" readonly value="<?php echo $uom; ?>">
				</td>

				<td>
					<input type="text" name="unit_price<?php echo $cnt; ?>" id="unit_price<?php echo $cnt; ?>" class="form-control chk31" readonly="">
				</td>

				<td>
					<input type="text" name="total_amnt<?php echo $cnt; ?>" id="total_amnt<?php echo $cnt; ?>" class="form-control" readonly>
				</td>

				<td>
					<select name="gst_percnt<?php echo $cnt; ?>" id="gst_percnt<?php echo $cnt; ?>" class="form-control chk31" readonly="">
						<option value="">Select GST%</option>
						<option value="0">0%</option>
						<option value="5">5%</option>
						<option value="12">12%</option>
						<option value="18">18%</option>
						<option value="28">28%</option>
					</select>
					<input type="hidden" name="unq" id="unq" value="<?php echo $unqi; ?>">
					<input type="hidden" name="neval" id="neval" value="<?php echo $neval; ?>">
				</td>

				<td>
					<input type="text" name="gst_val<?php echo $cnt; ?>" id="gst_val<?php echo $cnt; ?>" class="form-control" readonly>
				</td>

				<td>
					<input type="text" name="tot_val<?php echo $cnt; ?>" id="tot_val<?php echo $cnt; ?>" class="form-control" readonly>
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


			<script>
				$('#qty<?php echo $cnt; ?>').keyup(function(){

			       	var qt = parseInt($("#qty<?php echo $cnt; ?>").val());
			        var lft_qt = $("#blnc_qty<?php echo $cnt; ?>").val();

			        if(qt > lft_qt){
			        	alert("Given Qty cannot be greater than Available Qty");
			        	$("#qty<?php echo $cnt; ?>").focus();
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
</script>



<!-- <div class="col-lg-12" style="text-align:right;">
<div class="form-group">

</div>
</div> -->



							
							