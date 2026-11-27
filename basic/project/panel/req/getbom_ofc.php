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
		//$bms_nm = $_POST['bms_nm'];
		if(isset($_POST['s_id'])) {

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
                <th style="width: 230px;">Specs</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total Amount</th>
                <th>GST</th>
                <th>Total GST Value</th>
                <th>Total Value</th>
              </tr>
            </thead>

	<?php   
                          
        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` as mname FROM `prj_ofc_mat` x, `prj_material` y, `prj_ofc_bom` z WHERE z.`prj_id` = $pid AND z.`sprj_id` = $spj AND x.`unique_id` = z.`unique_id` AND x.`bms_supply` = $id AND x.`mat_id` = y.`id`");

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
		$("#unit_price<?php echo $i; ?>").keyup(function(){
			var ft_id = '<?php echo $i; ?>';	
			var qty = $("#qty"+ft_id).val();
			var unit = $("#unit_price"+ft_id).val();
			var gst = $("#gst"+ft_id).val();
			var ttl = qty*unit;

			$("#total_amnt"+ft_id).val(ttl);

		});
		$("#gst<?php echo $i; ?>").change(function(){
			var ft_id = '<?php echo $i; ?>';	
			var qty = $("#qty"+ft_id).val();
			var unit = $("#unit_price"+ft_id).val();
			var gst = $("#gst"+ft_id).val();
			var ttl = qty*unit;

			//$("#total_amnt"+ft_id).val(ttl);

			var gstv = (ttl*gst)/100;
			$("#total_gst"+ft_id).val(gstv);
			
			var mix = ttl+gstv;
			$("#total_value"+ft_id).val(mix);
		});
	});
</script>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="checkbox" class="form-check-input" id="choose_mat<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->mat_id; ?>">

            	<input type="hidden" name="material_name<?php echo $fetchs->mat_id; ?>" id="material_name" class="form-control" value="<?php echo $fetchs->mat_id; ?>" readonly>
            	<?php echo $fetchs->mname; ?>
            </td>
            <td>
            	<input type="text" name="uom<?php echo $fetchs->mat_id; ?>" id="uom<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->uom; ?>" readonly>
            </td>
            <td>
            	<textarea name="specs<?php echo $fetchs->mat_id; ?>" id="specs<?php echo $i; ?>" class="form-control"></textarea>
            	
            </td>
            <td>
            	<input type="text" name="qty<?php echo $fetchs->mat_id; ?>" id="qty<?php echo $i; ?>" class="form-control">
            </td>
            <td>
            	<input type="text" name="unit_price<?php echo $fetchs->mat_id; ?>" id="unit_price<?php echo $i; ?>" class="form-control">
            </td>
            <td>
            	<input type="text" name="total_amnt<?php echo $fetchs->mat_id; ?>" id="total_amnt<?php echo $i; ?>" class="form-control" readonly>
            </td>
            <td>
            	<select class="form-control" name="gst<?php echo $fetchs->mat_id; ?>" id="gst<?php echo $i; ?>">
            		<option value="">Select GST</option>
            		<option value="0">0%</option>
            		<option value="5">5%</option>
            		<option value="12">12%</option>
            		<option value="18">18%</option>
            		<option value="28">28%</option>
            	</select>
            	
            </td>
            <td>
            	<input type="text" name="total_gst<?php echo $fetchs->mat_id; ?>" id="total_gst<?php echo $i; ?>" class="form-control" readonly>
            </td>
            <td>
            	<input type="text" name="total_value<?php echo $fetchs->mat_id; ?>" id="total_value<?php echo $i; ?>" class="form-control" readonly>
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
	        $(this.form.elements).filter('input').prop('required', this.checked);

	      });
	      $('input[name="choose_mat[]"]').click(function(){
		 	var str = $(this).val();
		 	//alert(str);
		        if($(this).is(':checked')){
		        	
		            $('input[name="qty'+str+'"]').attr('required',true);
		            $('input[name="unit_price'+str+'"]').attr('required',true);
		            $('select[name="gst'+str+'"]').attr('required',true);

		        }
		        else {
		           $('input[name="qty'+str+'"]').attr('required',false);
		            $('input[name="unit_price'+str+'"]').attr('required',false);
		            $('select[name="gst'+str+'"]').attr('required',false);
		        }
		    });
	    });
	</script>

	    

<input type="hidden" name="prj" id="prj" value="<?php echo $pid; ?>">
