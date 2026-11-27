<?php 
	require_once('../../config.php'); 
	if(!isset($_GET['unq'])){
		$unqd = $_POST['unqd'];
	}else{
		$unqd = $_GET['unq'];
	}
?>
<input type="button" name="refresh" id="refresh" style="float: right;margin-top: 10px;font-weight: bolder;" class="btn btn-warning mr-2" value="REFRESH">
<input type="hidden" name="drct" id="drct" value="<?php echo 'Direct'; ?>">
	<div class="col-lg-12" style="border:3px double cadetblue;margin-top: 10px;">
	  <legend><h5><b>Material Details:</b></h5></legend>
		<table class="table table-bordered table-hover">
	        <thead>
	          	<tr>
	               <th>Sl. No</th>
	               <th>
	                
	                Materials
	                <input type="hidden" name="unq" id="unq" value="<?php echo $unqd ?>">
	                
	              </th>
	              <th>Invoice No</th>
	               <th>UOM</th>
	               <th>Inv Qty</th>
	               <th>Return Qty</th>
	               <th>Operation</th>
	            </tr>
	        </thead>

	        <?php   
	          
	          	$sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name`,y.`id` as mtid FROM `prj_suplr_rtrn_dtls` x, `prj_material` y WHERE x.`unique_id` = '$unqd' AND x.`material_name` = y.`id` ");
	          	$i = 1;

	          	while ($fetchs = mysqli_fetch_object($sql_fetchs)) { 
	        ?>
	   
	            <tbody>
	              <tr>
	                <td><?php echo $i; ?></td>
	                <td>
	                  
	                  <?php echo $fetchs->material_name; ?>
	                	<input type="hidden" name="mat_id[]" id="mat_id" class="form-control" value="<?php echo $fetchs->mtid; ?>">
	                </td>
	                <td>
	                	<input type="text" name="invc_no[]" id="invc_no" value="<?php echo $fetchs->invc_no; ?>" class="form-control" readonly>
	                </td>
	                <td>
	                  <?php echo $fetchs->uom; ?>
	                  <input type="hidden" name="uom[]" id="uom" value="<?php echo $fetchs->uom; ?>">
	                </td>
	                <td>
	                	<input type="text" name="inv_qty[]" id="inv_qty<?php echo $i; ?>" class="form-control" readonly value="<?php echo $fetchs->invc_qty; ?>">
	                </td>
	                <td><input type="text" name="returned_qty[]" id="returned_qty<?php echo $i; ?>" class="form-control rtrn" value="<?php echo $fetchs->rtrn_qty; ?>" readonly></td>
	                <td align="center">
	                	<a href="javascript:rcDelete('<?php echo $fetchs->id; ?>')" >
							<i class="fa fa-trash" aria-hidden="true" style="color: orange;"></i>
						</a>
	                </td>
	              </tr>
	            </tbody>

	            <script>
	              $('#choose_mat<?php echo $i; ?>').click(function(){ 
	                if ($("#choose_mat<?php echo $i; ?>").is(":checked")) {
	                  $('#returned_qty<?php echo $i; ?>').removeAttr('readonly');
	                }else{
	                  $('#returned_qty<?php echo $i; ?>').attr('readonly', 'readonly');
	                }
	              });
	            </script>

	            <script>
	              $("#returned_qty<?php echo $i; ?>").keyup(function(){
	                var rtrnq = parseInt($(this).val());
	                var invq = parseInt($("#inv_qty<?php echo $i; ?>").val());

	                if(rtrnq > invq){
	                  alert("Return Qty should not be greater than Invoice Qty");
	                }
	              });
	            </script>


	        <?php
	          $i++; 
	          } 
	        ?>
	        
	    </table>
	</div>
