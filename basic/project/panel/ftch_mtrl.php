<?php include("../../config.php"); ?>

<fieldset>
	<legend><h5><b>Requisition Material Details</b></h5></legend>
					</fieldset>
						<table class="table table-bordered table-hover">
	                        <thead>
	                          <tr>
	                            <th>Sl. No</th>
	                            <th>Site Name</th>
	                            <th>Material Name</th>
	                            <th>UOM</th>                            
	                            <th>Quantity</th>
	                            <th>Unit Price</th>
	                            <th>Total Amount</th>
	                            <th>GST</th>
	                            <th>Total GST Value</th>
	                            <th>Total Value</th>
	                          </tr>
	                        </thead>

							<?php   
						        
						        $unq = $_POST['unqi'];
						        $prid = $_POST['prjid'];
						        $subw = $_POST['subw'];
						        
						        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` as mname,z.`tech_spec`,z.* FROM `prj_req_temp` x, `prj_material` y, `prj_material_info` z WHERE x.`unique_id` = $unq AND x.`project_id` = $prid AND x.`material_id` = y.`id` AND x.`project_id` = z.`project_id` AND x.`sub_work` = $subw AND x.`sub_work` = z.`sub_work` AND x.`material_id` = z.`material_name`");
								//echo "SELECT x.*,y.`material_name` as mname,z.`tech_spec`,z.* FROM `prj_req_temp` x, `prj_material` y, `prj_material_info` z WHERE x.`unique_id` = $unq AND x.`project_id` = $prid AND x.`material_id` = y.`id` AND x.`project_id` = z.`project_id` AND x.`sub_work` = $subw AND x.`sub_work` = z.`sub_work` AND x.`material_id` = z.`material_name`";

						        $i=1;
						        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
						        
						    ?>
				
							<tbody>
						        <tr>
						            <td><?php echo $i; ?></td>
						            <td>
						            	<input type="hidden" name="site_namem[]" id="site_name" value="<?php echo $fetchs->site_name; ?>"><?php echo $fetchs->site_name; ?>
						            </td>
						            <td>
						            	<input type="hidden" name="material_name[]" id="material_name" class="form-control" value="<?php echo $fetchs->material_id; ?>" readonly>
						            	<?php echo $fetchs->mname; ?>
						            </td>
						            <td>
						            	<input type="text" name="uom[]" id="uom" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly>
						            </td>                                  
						            <td>
						            	<input type="text" name="qty[]" id="qty<?php echo $i; ?>" class="form-control" onkeyup="getValues();">
						            	<input type="hidden" name="specs[]" id="specs" value="<?php echo $fetchs->tech_spec; ?>">
						            </td>
						            <td>
						            	<input type="text" name="unit_price[]" id="unit_price" class="form-control" onkeyup="getValues();" value="<?php echo $fetchs->per_pc; ?>" readonly>
						            </td>
						            <td>
						            	<input type="text" name="total_amnt[]" id="total_amnt" class="form-control" readonly>
						            </td>
						            <td>
						            	<input type="text" name="gst[]" id="gst" class="form-control" onkeyup="getValues();" value="<?php echo $fetchs->gst_percent; ?>" readonly>
						            </td>
						            <td>
						            	<input type="text" name="total_gst[]" id="total_gst" class="form-control" readonly>
						            </td>
						            <td>
						            	<input type="text" name="total_value[]" id="total_value" class="form-control" readonly>
						            </td>
						            
						        </tr>
						    </tbody>

			                        <?php
			                            $i++; 
			                            } 
			                        ?>
			            </table>

		<script>
          
          function getValues() {
            var qty = 0;
            var unit_price = 0;
            var gst=0;
            var obj = document.getElementsByTagName("input");
            
            for(var i=0; i<obj.length; i++) {
              if(obj[i].name == "qty[]"){ 
                var qty = obj[i].value;
              }

              if(obj[i].name == "unit_price[]"){
                var rate = obj[i].value;
              }

              if(obj[i].name == "gst[]"){
                var gst_percent= obj[i].value;
              }
              if(obj[i].name == "total_amnt[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = (qty*rate).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "total_gst[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate*gst_percent)/100).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }

              if(obj[i].name == "total_value[]") {
                if(qty > 0 && rate > 0){
                  obj[i].value = ((qty*rate)+((qty*rate)*gst_percent/100)).toFixed(2);
                }
                else{
                  obj[i].value = 0;
                }
              }
            }
          }
        </script>
		
		<script src="chosen/chosen.jquery.js" type="text/javascript"></script>
  	<!-- init.js called after the DOM load -->
<script src="chosen/init.js" type="text/javascript" charset="utf-8"></script>