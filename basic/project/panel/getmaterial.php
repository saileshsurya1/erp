<?php include("../../config.php"); ?>
<?php
	
	$id = $_POST['s_id'];
	$pid = $_POST['pid'];
	$sp_id = $_POST['sp_id'];
	$vndrn = $_POST['vndrn'];
	$hab_nmd = $_POST['hab_nmd'];

	if(isset($_POST['s_id'])) { ?>

		<div class="col-lg-12 table-responsive">
			<fieldset>
					<legend><h5 style="color: darkred;"><b>Material Consumption</b></h5></legend>
			</fieldset>
				<table class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>Sl. No</th>
                        <th>Material Name</th>
                        <th>UOM</th>   
                        <th>Total Qty</th>
                        <th>Available Qty</th>
                        <th>Used Qty</th>
                        <th>Damage</th>
                        <th>Theft</th>
                        <th>Pending</th>
                      </tr>
                    </thead>



		<?php

			$qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$hab_nmd' AND y.`bms` = '$id' ");

            $ftch_qry = mysqli_fetch_object($qry);

            if(isset($ftch_qry->asqty)){
            	$add_qt = $ftch_qry->asqty;
            }else{
            	$add_qt = "0";
            }
	                          
	        $sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.* FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z, `prj_order` a WHERE x.`project_name` = a.`id` AND a.`project_name` = $pid AND x.`sp_id` = $sp_id AND x.`sub_work_new` = $id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` ");

	        $i=1;
	        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
	        
	    ?>
		
		<tbody>
	        <tr>
	            <td><?php echo $i; ?></td>
	            <td>
	            	<input type="checkbox" class="form-check-input" id="choose_mat<?php echo $fetchs->id; ?>" name="choose_mat[]" value="<?php echo $fetchs->id; ?>">
	            	<input type="hidden" name="material_name<?php echo $fetchs->id; ?>" id="material_name" class="form-control" value="<?php echo $fetchs->id; ?>" readonly required>
	            	<?php echo $fetchs->material_name; ?>
	            </td>
	            <td>
	            	<input type="text" name="uom<?php echo $fetchs->id; ?>" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" style="width: 150px;" readonly required>
	            </td>
	            <td>
	            	<?php
	            		$mt_qry = mysqli_query($con,"SELECT qty FROM prj_material_info WHERE sub_id = '$sp_id' AND sub_work_new = '$id' AND material_name = '$fetchs->id' ");
	            		$ft_mt = mysqli_fetch_object($mt_qry);
	            		$aqty = $ft_mt->qty; 

	            		$mix_qty = $add_qt*$aqty;


	            		$dpr_mat = mysqli_query($con,"SELECT (SUM(y.`used_quantity`)+SUM(y.`quantity_dmg`)+SUM(y.`theft_qty`)+SUM(y.`pndng_qty`)) as mxt FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`project_name` = '$pid' AND x.`sub_prj_id` = '$sp_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetchs->id'");
	            		$ftc_mat = mysqli_fetch_object($dpr_mat);
	            		$al_use = $ftc_mat->mxt;

	            		$lft_mat = $mix_qty - $al_use;
	            	?>
	            	<input type="text" name="ttl_qty<?php echo $fetchs->id; ?>" id="ttl_qty<?php echo $fetchs->id; ?>" class="form-control" style="width: 150px;" value="<?php echo $mix_qty; ?>" readonly required>
	            </td>  
	            <td>
	            	<?php
		                $isuqry = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as isuq FROM `prj_mtrl_issue` x, `prj_mtrl_issue_details` y WHERE x.`vndr_nm` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`matid` = '$fetchs->id' ");
		                $isufth = mysqli_fetch_object($isuqry);
		                if(isset($isufth->isuq)){ $isu = $isufth->isuq; }
		                else{$isu = '0';}

		                $isuqry1 = mysqli_query($con,"SELECT SUM(y.`issued_qty`) as issue FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y WHERE x.`vndr_id` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = '$fetchs->id' ");
		                $isufth1 = mysqli_fetch_object($isuqry1);
		                if(isset($isufth1->issue)){ $isu1 = $isufth1->issue; }
		                else{$isu1 = '0';} 

		                $ttlisu = $isu+$isu1;
		                //echo $ttlisu;

		                $usedqry = mysqli_query($con,"SELECT SUM(y.`used_quantity`) as usq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetchs->id' ");
		                $usedfth = mysqli_fetch_object($usedqry);
		                if(isset($usedfth->usq)){ $used1 = $usedfth->usq; }
		                else{$used1 = '0';}

		                $thftqry = mysqli_query($con,"SELECT SUM(y.`theft_qty`) as thq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetchs->id' ");
		                $thftfth = mysqli_fetch_object($thftqry);
		                if(isset($thftfth->thq)){ $thft1 = $thftfth->thq; }
		                else{$thft1 = '0';}

		                $dmgqry = mysqli_query($con,"SELECT SUM(y.`quantity_dmg`) as dmgq FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`vendor_name` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetchs->id' ");
		                $dmgfth = mysqli_fetch_object($dmgqry);
		                if(isset($dmgfth->dmgq)){ $dmg1 = $dmgfth->dmgq; }
		                else{$dmg1 = '0';}

		                echo $ttlisu - ($used1+$thft1+$dmg1);
		            ?>
	            </td>                                
	            <td>
	            	<input type="text" name="used_quantity<?php echo $fetchs->id; ?>" id="used_quantity<?php echo $fetchs->id; ?>" class="form-control" required placeholder="Enter Used Quantity" style="width: 150px;" readonly>
	            </td>
	            <td>
	            	<input type="text" name="quantity_dmg<?php echo $fetchs->id; ?>" id="quantity_dmg<?php echo $fetchs->id; ?>" class="form-control" required placeholder="Enter Damaged Quantity" style="width: 150px;" readonly>
	            </td>
	            <td>
	            	<input type="text" name="theft_qty<?php echo $fetchs->id; ?>" id="theft_qty<?php echo $fetchs->id; ?>" class="form-control" placeholder="Enter Theft Quantity" style="width: 150px;" required readonly>
	            </td>
	            <td>
	            	<input type="text" name="pndng_qty<?php echo $fetchs->id; ?>" id="pndng_qty<?php echo $fetchs->id; ?>" class="form-control" placeholder="Enter Pending Quantity" style="width: 150px;" required readonly>
	            </td>
	            
	        </tr>
	    </tbody>

	    <script type="text/javascript">
	    	$("#theft_qty<?php echo $fetchs->id; ?>,#used_quantity<?php echo $fetchs->id; ?>,#quantity_dmg<?php echo $fetchs->id; ?>").keyup(function(){
	    		var ttl_qty = parseFloat($("#ttl_qty<?php echo $fetchs->id; ?>").val());
	    		var used_quantity = parseFloat($('#used_quantity<?php echo $fetchs->id; ?>').val());
			    var quantity_dmg = parseFloat($('#quantity_dmg<?php echo $fetchs->id; ?>').val());
			    var theft_qty = parseFloat($('#theft_qty<?php echo $fetchs->id; ?>').val());

			    var mxc = ttl_qty-(used_quantity+quantity_dmg+theft_qty);

			    $("#pndng_qty<?php echo $fetchs->id; ?>").val(mxc);

	    	});
	    </script>


	    <script>
      		$('#choose_mat<?php echo $fetchs->id; ?>').click(function(){
        		if ($("#choose_mat<?php echo $fetchs->id; ?>").is(":checked")) {
			        $('#used_quantity<?php echo $fetchs->id; ?>').removeAttr('readonly');
			        $('#quantity_dmg<?php echo $fetchs->id; ?>').removeAttr('readonly');
			        $('#theft_qty<?php echo $fetchs->id; ?>').removeAttr('readonly');

			        $('#used_quantity<?php echo $fetchs->id; ?>').val(0);
			        $('#quantity_dmg<?php echo $fetchs->id; ?>').val(0);
			        $('#theft_qty<?php echo $fetchs->id; ?>').val(0);
			        
        		} 
		        else{
		        	$('#used_quantity<?php echo $fetchs->id; ?>').attr('readonly', 'readonly');
		        	$('#quantity_dmg<?php echo $fetchs->id; ?>').attr('readonly', 'readonly');
		        	$('#theft_qty<?php echo $fetchs->id; ?>').attr('readonly', 'readonly');

		        	$('#used_quantity<?php echo $fetchs->id; ?>').val('');
			        $('#quantity_dmg<?php echo $fetchs->id; ?>').val('');
			        $('#theft_qty<?php echo $fetchs->id; ?>').val('');
		        	
		        }
      		});
		</script> 

		<script type="text/javascript">
			$('#dailysbmt').click(function(){
        		if ($("#choose_mat<?php echo $fetchs->id; ?>").is(":checked")) {

        			var usqty = $("#used_quantity<?php echo $fetchs->id; ?>").val();

        			if( usqty ==''){
						$("#used_quantity<?php echo $fetchs->id-1; ?>").css("border","2px solid #ec1313");
						
						alert("Enter Used Quantity");
						$("#used_quantity<?php echo $fetchs->id; ?>").focus();
						return false;
					}else {
						return true;
					}
        		}
      		});
		</script>
	                        <?php
	                            $i++; 
	                            } 
	                        ?>
                        </table>
					</div>

<?php } ?>


