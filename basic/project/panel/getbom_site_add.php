<?php 
	include("../../config.php"); 
	session_start();
	$unqi = $_SESSION['UNIQUE'];
	//echo $unqi;
	$prji = $_SESSION['PRJ_ID'];
?>

 <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
  	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />	        
 <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>

  
	<?php
		$id = $_POST['s_id'];
		$pid = $_POST['p_id'];
		$spj = $_POST['spj'];
		$bms_nm = $_POST['bms_nm'];
		$site_nm = $_POST['sitenm'];
		$cnt = count($site_nm);

		for($k=0;$k<$cnt;$k++){
			if(isset($site_nm[$k])){
				$new_site = $site_nm[$k];
				//echo $new_site;
			}
		}
		//$unqi = $_POST['unqi'];
		//$sub_work = $_POST['sb_work'];
		if(isset($_POST['s_id']) && ($_POST['bms_nm']) == 'Additional') {

	?>
<button type="button" id="Modal2" class="btn btn-info btn-lg hide" data-toggle="modal" data-target="#myModal2">View Sites</button>

<div id="myModal2" class="modal fade" data-backdrop="static" role="dialog">
  <div class="modal-dialog modal-lg">

    <!-- Modal content-->

    <div class="modal-content">
      <div class="modal-header">
        <!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
        <h4 class="modal-title">Material Details</h4>
      </div>
      <div class="modal-body">

		
					<table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>
                            	Sl. No
                            </th>
                            <th>
                             	Material Name
                             	<input type="hidden" name="unqt" id="unqt" value="<?php echo $unqi; ?>">
								<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $prji; ?>">
								<?php
									for($k=0;$k<$cnt;$k++){
										if(isset($site_nm[$k])){
											$new_site = $site_nm[$k];
										}
									}
									$imp = implode(",",$site_nm);
								?>
								<input type="hidden" name="site_name" id="site_name" value="<?php echo $imp; ?>">
								
								<input type="hidden" name="sub_work" id="sub_work" value="<?php echo $id; ?>">
                            </th>
                            <th>UOM</th>                            
                            <th>QTY</th> 
                            <th>
                            	<div class="form-group" id="add"><br>
									<button id="addrem" class="btn btn-xs btn-primary add" style="float: right;">+</button>
								</div>
							</th>                           
                            
                          </tr>
                        </thead>
                        <tbody class="fieldGroup">
                        	<!-- <tr>
                        		<td><?php //echo $i=1; ?></td>
                        		<td>
										<?php
											$sel = "SELECT * from prj_material WHERE status= '1'";
											$res = mysqli_query($con,$sel);
										?>
											<select name="mtrl_name[]" id="material_name1" class="form-control">
										  		<option value="">Select Material Name</option>
												<?php while ($row = mysqli_fetch_array($res)) { ?>
													<?php echo "<option value='" . $row['id'] ."'>" . $row['material_name']."</option>";
												} ?>
											</select>
										</td>
                        		<td>
				            	<input type="text" name="uomt[]" id="uommnl<?php echo $i; ?>" class="form-control" readonly >

				            	
				            </td>   
				            <td>
				            	<input type="text" name="qtyml[]" id="qtyml<?php echo $i; ?>" class="form-control" onkeypress="return ValidateNumberOnly();" >
				            </td>    
                        	</tr> -->
                        </tbody>

	<!-- <?php   
                          
        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` as mname FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pid AND x.`sub_id` = $spj AND x.`sub_work` = $id AND x.`material_name` = y.`id`  AND x.`update_status`='1' AND x.`aprv_status`='1'");


        $i=1;
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
    ?>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="checkbox" class="form-check-input choose_matmnl" id="choose_matmnl<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->material_name; ?>">
            	<input type="hidden" name="mtrl_name<?php echo $fetchs->material_name; ?>" id="material_namemnl<?php echo $i; ?>" class="form-control " value="<?php echo $fetchs->material_name; ?>">
            	<?php echo $fetchs->mname; ?>
            </td>
            <td>
            	<input type="text" name="uomt<?php echo $fetchs->material_name; ?>" id="uommnl<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->uom; ?>">

            	<input type="hidden" name="unqt" id="unqt" value="<?php echo $unqi; ?>">
				<input type="hidden" name="prj_id" id="prj_id" value="<?php echo $prji; ?>">
				<?php
					for($k=0;$k<$cnt;$k++){
						if(isset($site_nm[$k])){
							$new_site = $site_nm[$k];
						}
					}
					$imp = implode(",",$site_nm);
				?>
				<input type="hidden" name="site_name" id="site_name" value="<?php echo $imp; ?>">
				
				<input type="hidden" name="sub_work" id="sub_work" value="<?php echo $id; ?>">
            </td>   
            <td>
            	<input type="text" name="qtyml<?php echo $fetchs->material_name; ?>" id="qtyml<?php echo $i; ?>" class="form-control" >
            </td>                               
        </tr>
    </tbody>
    
	    <script>
	    	$("document").ready(function() {
		    	$('#choose_matmnl<?php echo $i; ?>').click(function(){ 
		    		$('#material_namemnl<?php echo $i; ?>,#uommnl<?php echo $i; ?>').attr('disabled', !this.checked);
		    		$('#material_namemnl<?php echo $i; ?>,#uommnl<?php echo $i; ?>').prop('readonly', true);
		    		$('#qtyml<?php echo $i; ?>').prop('required', this.checked);
	        	});
	      	});
	    </script>
	
                        <?php
                            //$i++; 
                            } 
                        ?> -->

                    </table>
                    

</div>
      <div class="modal-footer">
      	<button type="button" name="cancel" id="cancel" class="btn btn-danger" data-dismiss="modal">Cancel</button>
        <button type="button" name="addMat" id="addMat" class="btn btn-info" >ADD</button>
      </div>
    </div>

  </div>
</div>
		<?php } 
		$sel = "SELECT * from prj_material WHERE status= '1'"; 
	$res = mysqli_query($con,$sel);  ?>
	

   
<script>
	$(document).ready(function() {

    var max_field      = 100; //Maximum input boxes allowed
    var wrap         = $(".fieldGroup"); //Fields wrapper
    var add_material      = $(".add"); //Add button ID
   
    var y = 0; //initlal text box count
    var z = 9000;
    $(add_material).click(function(f){ //on add input button click
        f.preventDefault();
        if(y < max_field){ //max input box allowed
            y++; //text box increment
			
           $(wrap).append('<tr class="newappend"><td>'+y+'</td><td><select name="mtrl_name[]" id="material_name'+z+'" class="form-control" data-id="'+z+'" required> <option value="">Select Material Name</option> <?php while ($row=mysqli_fetch_object($res)){echo '<option value="'.$row->id.'">' . mysqli_real_escape_string($con,$row->material_name) .'</option>';}?> </select> </td><td><input type="text" name="uomt[]" id="uom'+z+'" class="form-control" required readonly placeholder="Enter UOM"> </td> <td> <input type="text" name="qtyml[]" id="qty'+z+'" class="form-control"  required placeholder="Enter Qty" onkeypress="return isNumberKey(event);"></td> <td><div class="col-lg-12 remove"> <div class="form-group" id="remove"> <br><button id="addrem" class="btn btn-xs btn-danger remove" style="float:right;">X</button> </div></div></div></td></tr>'); //add input box
		  
		}else{
			alert('Maximum '+max_field+' groups are allowed.');
		}

		$('#material_name'+z).selectize({
          sortField: 'text'
      	});

      	if(y==2)
      	{
      		$('#material_name1').selectize({
	          sortField: 'text'
	     	}); 
      	}

		
		$("#material_name"+z).change(function() { 
			var k = $(this).data('id');
        	var material_id = $(this).val();
	        if(material_id != "") {
	          $.ajax({
	            url:"getuomnew.php",
	            data:{m_id:material_id},
	            type:'POST',
	            success:function(response) {
	              var resp = $.trim(response);
	              $("#uom"+k).val(resp);
	            }
	          });
	        }
      	});

		/*$("#qty"+z).keyup(function(){
			var ku = z-1;
			var qty = $(this).val();
			if(/^[A-Za-z0-9\-\s]+$/.test(qty) == false) {
        alert('Special Characters are not allowed.');
        $('#qty'+ku).focus();
        return false;
    	}
		});*/
		z++;

    });
   
    $(wrap).on("click",".remove", function(f){ //user click on remove text
        f.preventDefault(); 
		$(this).closest('.newappend').remove(); y--;
    });
});

</script>

  
