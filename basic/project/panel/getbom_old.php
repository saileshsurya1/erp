<?php include("../../config.php"); ?>

<html>
<head>
        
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


		         // Add tooltip
	            $('.godown').tooltip({
	                delay: 200,
	                track:true,
	                placement: "bottom",
	                title: userDetails,
	                html: true
	            });  
	       

	        function userDetails(){
	            var id = $("#material_name").val();
	            // var split_id = id.split('_');
	            // var userid = split_id[1];

	            var tooltipText = "";
	            $.ajax({
	                url: 'fetch_details.php',
	                type: 'post',
	                async: false,
	                data: {mr_id:id},
	                success: function(response){
	                    tooltipText = response;
	                }
	            });
	            return tooltipText;
	        }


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
		$cnt = mysqli_num_rows($new);
		for($no=0;$no<$cnt;$no++){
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
	                        			<!-- <input type="text" name="specs[]" id="specs" class="form-control" readonly required> -->
	                        			<textarea name="specs[]" id="specs" readonly class="form-control"></textarea>
	                        		</div>
	                        	</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="req_qty">Req Quantity</label>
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
									  		<option value="0">Select Godown Name</option>
											<?php while ($row = mysqli_fetch_array($res)) { ?>
												<?php echo "<option value='" . $row['id'] ."'>" . $row['inventory_name']."</option>";
											} ?>
										</select>
				                    </div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="material_qty">Material Quantity</label>
	                        			<input type="text" name="material_qty[]" id="material_qty" class="form-control" required value="0">
	                        		</div>
	                        	</div>
	                        	<div class="col-lg-2">
	                        		<div class="form-group">
	                        			<label for="final_qty">Final Quantity</label>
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
	<?php } ?>

<?php
	$newm = mysqli_query($con, "SELECT x.* FROM `prj_material` x, `prj_material_info` y WHERE y.`project_id` = $pid AND y.`sub_work` = $id AND  y.`material_name` = x.`id` AND y.`status` = '1' "); 

	
	$sel = "SELECT * from prj_inventory WHERE status= '1'";
	$res = mysqli_query($con,$sel);
									
?>

<script>
	$(document).ready(function() {
    var max_fields      = 200; //Maximum input boxes allowed
    var wrapper         = $(".fieldOrder"); //Fields wrapper
    var add_button      = $(".add"); //Add button ID
   
    var x = 1; //initlal text box count
    var y = 10;
   
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			
           $(wrapper).append('<div class="col-lg-12 append" style="border: 2px dashed darkgrey;padding: 10px;margin-bottom: 20px;"><br><div class="col-lg-2"><div class="form-group"> <label for="material_name">Material Name</label> <select name="material_name[]" id="material_name'+y+'" required class="form-control"><option value="">Select Material Name</option><?php while ($rowm = mysqli_fetch_object($newm)) { echo '<option value="' . $rowm->id .'">' . $rowm->material_name.'</option>';} ?></select></div></div><div class="addbomnew" id="addbomnew'+y+'"> <input type="hidden" class="m_id" id="m_id"><div class="col-lg-2"><div class="form-group"> <label for="UOM">UOM</label> <input type="text" name="uom[]" id="uom" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="supplier_name">Supplier Name</label> <input type="text" name="supplier_name[]" id="supplier_name" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="rate">Rate</label> <input type="text" name="rate[]" id="rate" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="project_qty">Project Quantity</label> <input type="text" name="project_qty[]" id="project_qty" class="form-control" readonly required></div></div><div class="col-lg-2"><div class="form-group"> <label for="specs">Specs</label> <input type="text" name="specs[]" id="specs" class="form-control" readonly required></div></div></div><div class="col-lg-2"><div class="form-group"> <label for="req_qty">Requisition Quantity</label> <input type="text" name="req_qty[]" id="req_qty" class="form-control" required></div></div><div class="col-lg-2"><div class="form-group"> <label for="reqd_qty">Required Quantity</label> <input type="text" name="reqd_qty[]" id="reqd_qty'+y+'" class="form-control" required></div></div><div class="col-lg-3"><div class="form-group"> <label for="inventory_name" id="user">Godown Name</label> <select name="inventory_name[]" id="inventory_name" class="form-control godown"><option value="">Select Godown Name</option> <?php while ($row = mysqli_fetch_array($res)) { ?> <?php echo '<option value="' . $row['id'] .'">' . $row['inventory_name'].'</option>'; } ?> </select></div></div><div class="col-lg-2"><div class="form-group"> <label for="material_qty">Material Quantity</label> <input type="text" name="material_qty[]" id="material_qty" class="form-control" value="0"></div></div><div class="col-lg-2"><div class="form-group"> <label for="final_qty">Final Order Quantity</label> <input type="text" name="final_qty[]" id="final_qty" class="form-control" required></div></div><button id="remove_field" class="btn btn-xs btn-danger remove_field">X</button></div>'); //add input box
		  
		}else{
			alert('Maximum '+max_fields+' groups are allowed.');
		}
		

		//	$('#add').on('click',function() {
				
		      	//alert(y);
		      $("#material_name"+y).change(function() { 
		      	var z = y-1;
		      	//alert(z);
		        var m_id = $("#material_name"+z).val();
		        //alert(m_id);
		        var prjct = $("#prj").val();
		        //alert(prjct);
		        if(m_id != "") {
		          $.ajax({
		           url:"getbom_details.php", 
		            data:{mat_id:m_id,prj_id:prjct},
		            type:'POST',
		            success:function(response) {
		              var resp = $.trim(response);
		              $("#addbomnew"+z).html(resp);
		            }
		          });
		        }

		             // Add tooltip
		            $('.godown').tooltip({
		                delay: 500,
		                placement: "bottom",
		                title: userDetails,
		                html:true,
		                track: true
		            });  
	       

			        function userDetails(){
			            var id = $("#material_name"+z).val();
			           // alert(id);
			            // var split_id = id.split('_');
			            // var userid = split_id[1];

			            var tooltipText = "";
			            $.ajax({
			                url: 'fetch_details.php',
			                type: 'post',
			                async: false,
			                data: {mr_id:id},
			                success: function(response){
			                    tooltipText = response;
			                }
			            });
			            return tooltipText;
			        }	



		      });
		    //});

		 

		    y++;
    });
  

    $(wrapper).on("click","#remove_field", function(e){ //user click on remove text
        e.preventDefault();
   
   	$(this).parent('.append').remove(); x--;

 
    });
});
	
</script>
<input type="hidden" name="prj" id="prj" value="<?php echo $pid; ?>">
	   <?php } ?>

	   

</body>	                  
</html>