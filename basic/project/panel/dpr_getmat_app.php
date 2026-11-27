<?php
// Set appropriate headers to prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.
?>
<?php include("../../config.php");

require_once('function.php');
error_reporting(0);


 ?>

<?php

	

	$id = $_POST['s_id'];

	$pid = $_POST['pid'];

	$sp_id = $_POST['sp_id'];

	$vndrn = $_POST['vndrn'];

	$hab_nmd = $_POST['hab_nmd'];

    $dynamicid=$_POST['dynamicid'];

	if(isset($_POST['s_id']) &&isset($_POST['vndrn'])) { ?>

<!-- <script type="text/javascript">
   // $('#dailysbmt').one('click', function() {

   $("#dailysbmt").click(function(){
    var checked = $(".mxchk<?php echo $hab_nmd . $vndrn . $id;?>:checked").length > 0;
    if (!checked){
        alert("Please check at least one checkbox");
        return false;
           }
   
});

</script> -->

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

                       <!--  <th>Available Qty</th> -->

                        <th>Used Qty</th>

                        <th>Damage</th>

                        <th>Theft</th>

                        <th>Pending</th>
                        
                        <th>LPP</th>


                      </tr>

                    </thead>
		<tbody>







		<?php



			$qry = mysqli_query($con,"SELECT SUM(y.`qty`) as asqty FROM `prj_vendor_assign` x, `prj_vndr_bms_assign` y WHERE x.`vendor_id` = '$vndrn' AND x.`unique_id` = y.`unique_id` AND y.`habitat` = '$hab_nmd' AND y.`bms` = '$id' ");



            $ftch_qry = mysqli_fetch_object($qry);



            if(isset($ftch_qry->asqty)){

            	$add_qt = $ftch_qry->asqty;

            }else{

            	$add_qt = "0";

            }

	                          
            //echo "SELECT DISTINCT z.*,x.`org_id` FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z, `prj_order` a WHERE x.`project_name` = a.`id` AND a.`project_name` = $pid AND x.`sp_id` = $sp_id AND x.`sub_work_new` = $id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` ";
	       // $sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.*,x.`org_id` FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_material` z, `prj_order` a WHERE x.`project_name` = a.`id` AND a.`project_name` = $pid AND x.`sp_id` = $sp_id AND x.`sub_work_new` = $id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` ");
	         $sql_fetchs = mysqli_query($con,"SELECT DISTINCT z.*,z.material_name FROM `prj_material_info` x, `prj_material` z, `prj_order` a WHERE x.`project_id` = a.`id` AND a.`project_name` = '$pid' AND x.`sub_id` = '$sp_id' AND x.`sub_work_new` = '$id' AND x.`material_name` = z.`id` AND x.aprv_status='1'");



	        $i=1;

	        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {

	        

	    ?>

		


	        <tr>

	            <td><?php echo $i; ?></td>

	            <td>

	            	<input type="checkbox" class="form-check-input mxchk<?php echo str_replace(' ', '', trim($hab_nmd)) . $vndrn . $id; ?>" id="choose_mat<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" name="choose_mat<?php echo str_replace(' ', '', trim($hab_nmd)) . $vndrn . $id; ?>[]" value="<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>">

	            	<input type="hidden" name="material_name<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="material_name" class="form-control" value="<?php echo $fetchs->id; ?>" readonly required>

	            	<?php echo $fetchs->material_name; ?>

	            </td>

	            <td>

	            	<input type="text" name="uom<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" style="width: 150px;" readonly required>

	            </td>

	            <td>

	            	<?php

	            		$mt_qry = mysqli_query($con,"SELECT qty FROM prj_material_info WHERE sub_id = '$sp_id' AND sub_work_new = '$id' AND material_name = '$fetchs->id' AND aprv_status='1' ");

	            		$ft_mt = mysqli_fetch_object($mt_qry);

	            		$aqty = $ft_mt->qty; 



	            		$mix_qty = $add_qt*$aqty;





	            		$dpr_mat = mysqli_query($con,"SELECT (SUM(y.`used_quantity`)+SUM(y.`quantity_dmg`)+SUM(y.`theft_qty`)+SUM(y.`pndng_qty`)) as mxt FROM `prj_dpr_subwork` x, `prj_dpr_material` y WHERE x.`project_name` = '$pid' AND x.`sub_prj_id` = '$sp_id' AND x.`unique_id` = y.`unique_id` AND y.`material_name` = '$fetchs->id'");

	            		$ftc_mat = mysqli_fetch_object($dpr_mat);

	            		$al_use = $ftc_mat->mxt;



	            		$lft_mat = $mix_qty - $al_use;
                   $mt_stock = mysqli_query($con,"SELECT (SUM(x.transac_receivedQty) - SUM(x.transac_issuedQty)) AS openingBalance FROM prj_vendor_material_transaction_svp x  WHERE x.transac_material = '$fetchs->id'  AND x.transac_stat ='1' AND x.transac_project='$pid' AND x.transac_subProject='$sp_id' AND x.transac_BMS='$id' AND x.transac_store='$vndrn'");


	            		$ft_stock = mysqli_fetch_object($mt_stock);

	            		$stock_qty = $ft_stock->openingBalance; 



	            		$vendor_stock=get_vendor_stock($con,$fetchs->org_id,$pid,$sp_id,$id,$vndrn,$fetchs->id);

	            	?>

	            	<input type="text" name="ttl_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="ttl_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" class="form-control" style="width: 150px;" value="<?php echo ($stock_qty)?$stock_qty:0;  ?>" readonly required>

	            </td>  

	            <td>

	            	<input type="text" name="used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" class="form-control" required placeholder="Enter Used Quantity" style="width: 150px;"  onKeyPress="return validateNumber(event)" readonly>

	            </td>

	            <td>

	            	<input type="text" name="quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" class="form-control" required placeholder="Enter Damaged Quantity" style="width: 150px;"  onKeyPress="return validateNumber(event)" readonly>

	            </td>

	            <td>

	            	<input type="text" name="theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" class="form-control" placeholder="Enter Theft Quantity" style="width: 150px;" required   onKeyPress="return validateNumber(event)" readonly>

	            </td>

	            <td>

	            	<input type="text" name="pndng_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" id="pndng_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>" class="form-control" placeholder="Enter Pending Quantity" style="width: 150px;" required readonly>

	            </td>
                 <td>
	               <?php
                     $mtrl_fetch = mysqli_query($con,"SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchs->id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchs->id' ) as L  ORDER BY L.created_on DESC ");  
                        if($rw = mysqli_num_rows($mtrl_fetch) > 0){
                           $fetchp2=mysqli_fetch_object($mtrl_fetch);
                           $rate_ft = mysqli_query($con,"SELECT a.`rate` FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$fetchs->id' UNION SELECT t.`rate` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$fetchs->id'");
                        if($rww = mysqli_num_rows($rate_ft) > 0){
                           $rt=mysqli_fetch_object($rate_ft);
                             $rat=$rt->rate; 
                          // echo " " .number_format($rat,2);

                          //   $sum=$sum+$rt->rate;

                        }else{
                            $rat=0;
                        
                        }
                        }
	                   ?>
	                   	<input type="text" name="mat_lpp<?php echo $fetchs->id; ?>" id="mat_lpp<?php echo $fetchs->id; ?>" class="form-control" style="width: 150px;" value="<?php echo $rat; ?>" readonly>

                   </td>
	            

	        </tr>

	    



	    <script type="text/javascript">

	    	$("#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>,#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>,#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").keyup(function(){

	    		var ttl_qty = parseFloat($("#ttl_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").val());

	    		var used_quantity = parseFloat($('#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val());

			    var quantity_dmg = parseFloat($('#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val());

			    var theft_qty = parseFloat($('#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val());



			    var mxc = ttl_qty-(used_quantity+quantity_dmg+theft_qty);



			    $("#pndng_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").val(mxc);



	    	});

	    </script>





	    <script>

      		$('#choose_mat<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').click(function(){

        		if ($("#choose_mat<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").is(":checked")) {

			        $('#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').removeAttr('readonly');

			        $('#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').removeAttr('readonly');

			        $('#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').removeAttr('readonly');



			        $('#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val(0);

			        $('#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val(0);

			        $('#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val(0);

			        

        		} 

		        else{

		        	$('#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').attr('readonly', 'readonly');

		        	$('#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').attr('readonly', 'readonly');

		        	$('#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').attr('readonly', 'readonly');



		        	$('#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val('');

			        $('#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val('');

			        $('#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val('');

		        	

		        }

      		});

		</script> 


<script type="text/javascript">
    $(document).ready(function () {
        $('#dailysbmt').click(function () {
            if ($("#choose_mat<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").is(":checked")) {
                var usqty = parseFloat($('#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val());
                var quantity_dmg = parseFloat($('#quantity_dmg<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val());
                var theft_qty = parseFloat($('#theft_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>').val());
                var ttl_qty = parseFloat($("#ttl_qty<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").val());

                var mxc = usqty + quantity_dmg + theft_qty;

                if (isNaN(usqty) || usqty <= 0) {
                    $("#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").css("border", "2px solid #ec1313");
                    alert("Enter a valid Used Quantity");
                    $("#used_quantity<?php echo $fetchs->id; ?><?php echo $dynamicid; ?>").focus();
                    return false;
                } else {
                    return true;
                }
            }
        });
    });
</script>

	                        <?php

	                            $i++; 

	                            } 

	                        ?>
</tbody>
                        </table>

					</div>



<?php } ?>





