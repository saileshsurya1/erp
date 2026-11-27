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
		if(isset($_POST['s_id']) && ($_POST['bms_nm']) == 'Manually') {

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
                            	<input type="checkbox" class="form-check-input" id="choose_all_matr" name="choose_all_matr" style="float: left;"> Material Name
                            </th>
                            <th>UOM</th>                            
                            
                          </tr>
                        </thead>

	<?php   
                          
        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` as mname FROM `prj_material_info` x, `prj_material` y WHERE x.`project_id` = $pid AND x.`sub_id` = $spj AND x.`sub_work` = $id AND x.`material_name` = y.`id`");


        $i=1;
        while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
        
    ?>
	
	<tbody>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
            	<input type="checkbox" class="form-check-input" id="choose_matmnl<?php echo $i; ?>" name="choose_mat[]" value="<?php echo $fetchs->material_name; ?>">
            	<input type="hidden" name="mtrl_name<?php echo $fetchs->material_name; ?>" id="material_namemnl<?php echo $i; ?>" class="form-control" value="<?php echo $fetchs->material_name; ?>">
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
        </tr>
    </tbody>
    
	    <script>
	    	$("document").ready(function() {
		    	$('#choose_matmnl<?php echo $i; ?>').click(function(){ 
		    		$('#material_namemnl<?php echo $i; ?>,#uommnl<?php echo $i; ?>').attr('disabled', !this.checked);
		    		$('#material_namemnl<?php echo $i; ?>,#uommnl<?php echo $i; ?>').prop('readonly', true);
	        	});
	      	});
	    </script>
	
                        <?php
                            $i++; 
                            } 
                        ?>

                    </table>
                    
				</div>

		<?php } ?>
	
	<script>
	    $(document).ready(function() {
	      $('#choose_all_matr').click(function() {
	        $(this.form.elements).filter(':checkbox').prop('checked', this.checked);
	      });
	    });
	</script>

