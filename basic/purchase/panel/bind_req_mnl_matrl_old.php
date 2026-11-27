<?php include("../../config.php");?>

<?php

if(isset($_POST['p_type'])) {
		$project_type = $_POST['p_type'];
		if($project_type==5) {			
	  	$sqlp = "SELECT  * FROM `prj_project` WHERE status= '1' ORDER BY `pname` ASC  ";
		$resp = mysqli_query($con, $sqlp); ?>
<option value="">--Select--</option>
<?php 
while ($row = mysqli_fetch_object($resp)) { 
					echo "<option value='" . $row->id ."'>" . $row->pname."</option>";
			
		}
		}elseif($project_type==3){
			$sqlp = "SELECT  * FROM `prj_project` WHERE `ptype` = 'EPC'  AND status= '1' ORDER BY `pname` ASC  ";
		$resp = mysqli_query($con, $sqlp); ?>
<option value="">--Select--</option>
<?php 
while ($row = mysqli_fetch_object($resp)) { 
					echo "<option value='" . $row->id ."'>" . $row->pname."</option>";

}
			
		}else{
		
		$sqlpt = "SELECT  * FROM `mstr_rate_rqst_type` WHERE `id` = '$project_type'";
		$respt = mysqli_query($con, $sqlpt); 
		$resfpt = mysqli_fetch_object($respt);
	  	$sqlp = "SELECT  * FROM `prj_project` WHERE `ptype` = '$resfpt->prj_type'  AND status= '1' ORDER BY `pname` ASC  ";
		$resp = mysqli_query($con, $sqlp); ?>
<option value="">--Select--</option>
<?php 
while ($row = mysqli_fetch_object($resp)) { 
					echo "<option value='" . $row->id ."'>" . $row->pname."</option>";

}
		}
}


	if(isset($_POST['prjj_id'])){
		$project_ref_id = $_POST['prjj_id'];
		$project_type = $_POST['ptype'];
		if($project_type==4) {
			$sqll = "SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id` FROM resco_material_add x,`prj_material_info` y,prj_material z WHERE x.project_id ='$project_ref_id' AND x.`project_id` =y.`project_id` AND x.material = z.id";
		}
		elseif($project_type==3) {		
			
			$sqll = "SELECT DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id` FROM `main_material_add` x,`prj_material_info` y,`prj_material` z WHERE x.`project_id` ='$project_ref_id' AND x.`project_id` =y.`project_id` AND x.`material` = z.`id` UNION SELECT DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id` FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name` = '$project_ref_id' AND x.`id` = y.`project_id` AND y.`material_name` = z.`id`";
		}
		elseif($project_type==5) {
		    $sqll = "SELECT x.*,x.`prj_matid` as `id`,x.`name`as `mtrl_nm`,x.`UOM` as `uom`,x.`hsn` as `hsn_code` FROM `aset_item_creation` x WHERE x.`status`='1' ORDER BY x.`name` ASC"; 
		}
		elseif($project_type==6) {
			$sqll = "SELECT x.*, a.`material_name` as `mtrl_nm`, a.`id` as `id`,a.`UOM` as `uom`,a.`hsn_code` as `hsn_code` FROM `prj_ofc_mat` x, `prj_ofc_bom` z, `prj_material` a WHERE z.`prj_id`= $project_ref_id AND z.`status`='1' AND x.`mat_id` = a.`id` AND x.`unique_id` = z.`unique_id` "; 
		    
		}
		else{
	  	$sqll = "SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id`  FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name`='$project_ref_id' AND x.`id` =y.`project_id` AND y.`material_name` = z.`id`";
		}
		
		$ress = mysqli_query($con, $sqll);
$j=1; 
	  	if(mysqli_num_rows($ress) > 0) {
	  		
		    ?>

		 <div class="panel-body">

                                 <div class="table-responsive">

                                    <table class="table table-bordered">
                                    	<thead> 
                                            <tr> 
                                                <th>Sl.No.</th>
                                                <th> <input type="checkbox" class="form-check-input" id="choose_all_mat" name="choose_all_mat">
                                                Materials</th>
                                                <th>HSN</th>
                                                <th>UOM</th>
                                                <th>Quantity</th>
                                            </tr> 
                                        </thead> 

                   <?php 
                    while($roww = mysqli_fetch_object($ress)) {?>             

                                         <tbody>

                        <tr>                            
                             <td> <?php echo $j; ?></td>
                             <td>  <input type="checkbox" class="form-check-input" id="choose_mat<?php echo $j; ?>" name="choose_mat[]" value="<?php echo $roww->id; ?>">
                             	<?php echo $roww->mtrl_nm; ?></td>
                             <td><input type="text" name="hsn<?php echo $roww->id; ?>" id="hsn<?php echo $j; ?>" class="form-control" value="<?php echo $roww->hsn_code; ?>" readonly> </td>
                             <td> <input type="text" name="uom<?php echo $roww->id; ?>" id="uom<?php echo $j; ?>" class="form-control" value="<?php echo $roww->uom; ?>" readonly></td>
                             <td><input type="text" name="qty<?php echo $roww->id; ?>" id="qty<?php echo $j; ?>" class="form-control qty" value="" autocomplete="off" readonly> </td>
                        </tr>

                                        </tbody>

          <script>

            $(document).ready(function() {

              $('#choose_all_mat').click(function() {


                $(this.form.elements).filter(':checkbox').prop('checked', this.checked);

                 if ($("#choose_all_mat").is(":checked")) { 
					 $('.qty').removeAttr('readonly');
					 $('.qty').attr('required', 'required');
					}else{
						$('.qty').attr('readonly', 'readonly');
						$('.qty').val('');
				 }
                 
              });
            });

          </script>

          <script>

      $('#choose_mat<?php echo $j; ?>').click(function(){


        if ($("#choose_mat<?php echo $j; ?>").is(":checked")) {
        $('#qty<?php echo $j; ?>').removeAttr('readonly');
        $('#qty<?php echo $j; ?>').attr('required', 'required');
       
        } 

        else{
        	$('#qty<?php echo $j; ?>').attr('readonly', 'readonly');
        	$('#qty<?php echo $j; ?>').val(' ');
            }
      });
     
</script>  
<?php $j++;} 	 ?>

                                            </table>

                                    </div>

                                  </div>       

<?php  } else{?>

  <div class="col-lg-12" >

<h4 style="color:darkred;text-shadow: 20px;">NO MATERIALS FOUND</h4>
  </div>

<?php }}?>