<?php include("../../config.php"); ?>

<html>
<head>
	<link href='../js/jquery-ui.css' rel='stylesheet' type='text/css'>
        <script src='../js/jquery.min.js' type='text/javascript'></script>
        <script src='../js/jquery-ui.js' type='text/javascript'></script>
        <script src='../js/script.js' type='text/javascript'></script>

        <script>
		    $(document).ready(function() {
		      $("#material_name").change(function() { 
		        var m_id = $(this).val();
		        //var project_id = $("#project_name").val();
		        if(m_id != "") {
		          $.ajax({
		           url:"getbom_details.php", 
		            data:{mat_id:m_id},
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

		<script>
        	$("#material_name").change(function() {
        			
					$( ".godown" ).tooltip({
				        track:true,
				        //show: "fold",	        
				        open: function( event, ui ) {

						var id = $("#material_name").val();
				        	    // var id = m_id;
				             //alert(id);
				              $.ajax({
				                  url:'fetch_details.php',
				                  type:'post',
				                  data:{mr_id:id},
				                  success: function(response){
				                      
				                      // Setting content option
				                      $("#inventory_name").tooltip('option','content',response);
				                        
				                  }
				              });
				        }
				    });


				   	$(".godown").mouseover(function(){
				        // re-initializing tooltip
				        $(this).attr('title','Please wait...');
				        $(this).tooltip();
				        $('.ui-tooltip').hide();
				    });
			    });
     	</script>
</head>

<body>
	
	<?php
		$id = $_POST['s_id'];
		$pid = $_POST['p_id'];
		if(isset($_POST['s_id'])) {

			$new = mysqli_query($con, "SELECT x.* FROM `prj_material` x, `prj_material_info` y WHERE y.`project_id` = $pid AND y.`sub_work` = $id AND y.`material_name` = x.`id` AND y.`status` = '1' ");
	?>

	    <div class="fieldOrder">
	    	<div class="col-lg-12" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><br>
	                        	
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="material_name">Material Name</label>
	                        			<select name="material_name[]" id="material_name" required class="form-control">
	                        				<option value="">Select Material Name</option>
	                        				<?php while ($row = mysqli_fetch_object($new)) { 
												echo "<option value='" . $row->id ."'>" . $row->material_name."</option>";
											} ?>
	                        			</select>
	                        		</div>
	                        	</div>
	                        	<div class="addbomnew" id="addbomnew">
	                        		<input type="hidden" class="m_id" id="m_id">
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="UOM">UOM</label>
	                        			<input type="text" name="uom[]" id="uom" class="form-control" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="supplier_name">Supplier Name</label>
	                        			<input type="text" name="supplier_name[]" id="supplier_name" class="form-control" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="rate">Rate</label>
	                        			<input type="text" name="rate[]" id="rate" class="form-control" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="project_qty">Project Quantity</label>
	                        			<input type="text" name="project_qty[]" id="project_qty" class="form-control" readonly required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="specs">Specs</label>
	                        			<input type="text" name="specs[]" id="specs" class="form-control" readonly required>
	                        		</div>
	                        	</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="req_qty">Requisition Quantity</label>
	                        			<input type="text" name="req_qty[]" id="req_qty" class="form-control" required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="reqd_qty">Required Quantity</label>
	                        			<input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control" required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-3">
	                        		
	                        		<?php
										$sel = "SELECT * from prj_inventory WHERE status= '1'";
										$res = mysqli_query($con,$sel);
									?>
									<div class="form-group">
				                      <label for="inventory_name" id="user">Godown Name</label>
									  	<select name="inventory_name[]" id="inventory_name" class="form-control godown" required>
									  		<option value="">Select Godown Name</option>
											<?php while ($row = mysqli_fetch_array($res)) { ?>
												<?php echo "<option value='" . $row['id'] ."'>" . $row['inventory_name']."</option>";
											} ?>
										</select>
				                    </div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="material_qty">Material Quantity</label>
	                        			<input type="text" name="material_qty[]" id="material_qty" class="form-control" required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="final_qty">Final Order Quantity</label>
	                        			<input type="text" name="final_qty[]" id="final_qty" class="form-control" required>
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-1" style="margin-top: 25px;">
									<div class="form-group" id="add">
										<button id="addrem" class="btn btn-xs btn-primary add">+</button>
									</div>
								</div>
	                        </div>
	    </div>

<?php
	$newm = mysqli_query($con, "SELECT x.* FROM `prj_material` x, `prj_material_info` y WHERE y.`project_id` = $pid AND y.`sub_work` = $id AND y.`material_name` = x.`id` AND y.`status` = '1' "); 
?>

<script>
	$(document).ready(function() {
    var max_fields      = 10; //Maximum input boxes allowed
    var wrapper         = $(".fieldOrder"); //Fields wrapper
    var add_button      = $(".add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
   
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 append" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><br><div class="col-lg-2"><div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name'+y+'" required class="form-control"><option value="">Select Material Name</option><?php while ($rowm = mysqli_fetch_object($newm)) { echo '<option value="' . $rowm->id .'">' . $rowm->material_name.'</option>';} ?></select></div></div><div class="addbomnew" id="addbomnew'+y+'"> <input type="hidden" class="m_id" id="m_id"><div class="col-lg-2"><div class="form-group"> <label for="UOM">UOM</label> <input type="text" name="uom[]" id="uom" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="supplier_name">Supplier Name</label> <input type="text" name="supplier_name[]" id="supplier_name" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="rate">Rate</label> <input type="text" name="rate[]" id="rate" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="project_qty">Project Quantity</label> <input type="text" name="project_qty[]" id="project_qty" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="specs">Specs</label> <input type="text" name="specs[]" id="specs" class="form-control" readonly required></div></div></div><div class="col-lg-2"><div class="form-group"> <label for="req_qty">Requisition Quantity</label> <input type="text" name="req_qty[]" id="req_qty" class="form-control" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="reqd_qty">Required Quantity</label> <input type="text" name="reqd_qty[]" id="reqd_qty" class="form-control" required></div></div><div class="col-lg-3"><div class="form-group"> <label for="inventory_name" id="user">Godown Name</label> <select name="inventory_name[]" id="inventory_name'+y+'" class="form-control godown" required><option value="">Select Inventory Name</option> <?php while ($row = mysqli_fetch_array($res)) { ?> <?php echo '<option value="' . $row['id'] .'">' . $row['inventory_name'].'</option>'; } ?> </select></div></div><div class="col-lg-2"><div class="form-group"> <label for="material_qty">Material Quantity</label> <input type="text" name="material_qty[]" id="material_qty" class="form-control" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="final_qty">Final Order Quantity</label> <input type="text" name="final_qty[]" id="final_qty" class="form-control" required></div></div><button id="remove_field" class="btn btn-xs btn-danger remove_field">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
		

			$('#add').on('click',function() {
				var z = y-1;
		      	//alert(z);
		      $("#material_name"+z).change(function() { 
		      	//alert(z);
		        var m_id = $("#material_name"+z).val();

		        if(m_id != "") {
		          $.ajax({
		           url:"getbom_details.php", 
		            data:{mat_id:m_id},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#addbomnew"+z).html(resp);
		            }
		          });
		        }
		      });
		    });

		    $('#add').on('click',function() {
				var z = y-1;
		      	$("#material_name"+z).change(function() {

					$( ".godown" ).tooltip({
				        track:true,
				        open: function( event, ui ) {

						var id = $("#material_name"+z).val();
				        	    // var id = m_id;
				             //alert(id);
				              $.ajax({
				                  url:'fetch_details.php',
				                  type:'post',
				                  data:{mr_id:id},
				                  success: function(response){
				                      
				                      // Setting content option
				                      $("#inventory_name"+z).tooltip('option','content',response);
				                        
				                  }
				              });
				        }
				    });


				   	$(".godown").mouseover(function(){
				        // re-initializing tooltip
				        $(this).attr('title','Please wait...');
				        $(this).tooltip();
				        $('.ui-tooltip').hide();
				    });
			    });
		    });

		    y++;
		 
    });
  

    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault();
   
   	$(this).parent('.append').remove(); x--;

 
    });
});
	
</script>

	   <?php } ?>

</body>	                  
</html>