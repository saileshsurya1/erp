<?php include("../../config.php"); ?>


        
        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>

        <script>
		    $(document).ready(function() {
		      $("#material_name").change(function() { 
		        var m_id = $(this).val();
		        var prjct = $("#prj").val();
		        //alert(prjct);
		        //var project_id = $("#project_name").val();
		        if(m_id != "") {
		        	//alert(m_id);
		          $.ajax({
		           url:"getbom_details.php", 
		            data:{mat_id:m_id,prj_id:prjct},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#addbomnew").html(resp);
		            }
		          });
		        }

		      });
		    });
		</script>




	<?php
		$id = $_POST['s_id'];
		$pid = $_POST['p_id'];
		$spj = $_POST['spj'];
		$bms_nm = $_POST['bms_nm'];
		if(isset($_POST['s_id']) && ($_POST['bms_nm']) == 'BM (Supply)') {

	?>

	<div class="col-lg-12">
		<fieldset>
			<legend><h5><b>Material Details</b></h5></legend>
		</fieldset>
					<table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Sl. No</th>
                            <th>
                            	<input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat" style="float: left;"> Material Name
                            </th>
                            <th>UOM</th>
							<th>No of Sites</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>GST</th>
                            <th>Total GST Value</th>
                            <th>Total Value</th>
                          </tr>
                        </thead>

	<?php   
                          
        $sql_fetchs = mysqli_query($con,"SELECT x.*, TRIM('%' FROM x.gst_percent) AS gstnew,y.`material_name` as mname FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pid AND x.`sub_id` = $spj AND x.`sub_work` = $id AND x.`material_name` = y.`id`");


        $i=1;
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
    ?>
	
	
<script>
	$(document).ready(function(){
		$("#site_name").change(function(){
			
			var slct = $("#site_name :selected").length;
			$("#testd").text(slct);
	
		});
	});
</script>

<script>

$(document).ready(function(){
	$("#nos<?php echo $i; ?>").keyup(function(){
		var ft_id = '<?php echo $i; ?>';	
		var nos = $("#nos"+ft_id).val();
		var qty = $("#qty"+ft_id).val();
		var unit = $("#unit_price"+ft_id).val();
		var new_qty = $("#qtyn"+ft_id).val();
		var gst = $("#gst"+ft_id).val();
		
		var dew = new_qty*nos;
		//alert(dew);
		
		if(dew != '0'){
			$("#qty"+ft_id).val(dew);
			var ttl = dew*unit;
			$("#total_amnt"+ft_id).val(ttl);
			
			var gstv = (ttl*gst)/100;
			$("#total_gst"+ft_id).val(gstv);
			
			var mix = ttl+gstv;
			$("#total_value"+ft_id).val(mix);
		}else{
			$("#qty"+ft_id).val(new_qty);
			var ttl = new_qty*unit;
			$("#total_amnt"+ft_id).val(ttl);
			
			var gstv = (ttl*gst)/100;
			$("#total_gst"+ft_id).val(gstv);
			
			var mix = ttl+gstv;
			$("#total_value"+ft_id).val(mix);
		}
	});
});
</script>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->material_name; ?>">

            	<input type="hidden" name="material_name<?php echo $fetchs->material_name; ?>" id="material_name" class="form-control" value="<?php echo $fetchs->material_name; ?>" readonly>
            	<?php echo $fetchs->mname; ?>
            </td>
            <td>
            	<input type="text" name="uom<?php echo $fetchs->material_name; ?>" id="uom<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly>
            </td>
			<td>
            	<input type="text" name="nos<?php echo $fetchs->material_name; ?>" id="nos<?php echo $i; ?>" class="form-control">
            </td>			
            <td>
            	<input type="text" name="qty<?php echo $fetchs->material_name; ?>" id="qty<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->qty; ?>" readonly>
				<input type="hidden" name="qtyn<?php echo $fetchs->material_name; ?>" id="qtyn<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->qty; ?>" readonly>
            	<input type="hidden" name="specs<?php echo $fetchs->material_name; ?>" id="specs" value="<?php echo $fetchs->tech_spec; ?>">
            </td>
            <td>
            	<input type="text" name="unit_price<?php echo $fetchs->material_name; ?>" id="unit_price<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->per_pc; ?>" readonly>
            </td>
            <td>
            	<input type="text" name="total_amnt<?php echo $fetchs->material_name; ?>" id="total_amnt<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->total_pc; ?>" readonly>
            </td>
            <td>
            	<input type="text" name="gst<?php echo $fetchs->material_name; ?>" id="gst<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->gstnew; ?>" readonly>
            </td>
            <td>
            	<input type="text" name="total_gst<?php echo $fetchs->material_name; ?>" id="total_gst<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->gst_value; ?>" readonly>
            </td>
            <td>
            	<input type="text" name="total_value<?php echo $fetchs->material_name; ?>" id="total_value<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->total_amount; ?>" readonly>
            </td>
            
        </tr>
    </tbody>

	
                        <?php
                            $i++; 
                            } 
                        ?>
                    </table>
				</div>

		<?php } ?>
	
	<script>
	    $(document).ready(function() {
	      $('#choose_all_mat').click(function() {
	        $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
	      });
	    });
	</script>

	    

<input type="hidden" name="prj" id="prj" value="<?php echo $pid; ?>">
