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

		$project_option = $_POST['chkoption'];

		if($project_option == "regular"){

		if($project_type==4) {

			 $sqll = "SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id` FROM `resco_material_add` x,`prj_material_info` y,`prj_material` z WHERE x.`project_id` ='$project_ref_id' AND x.`project_id` =y.`project_id` AND x.material = z.id";

		}

		elseif($project_type==3) {		

			

			$sqll = "SELECT DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id` FROM `main_material_add` x,`prj_material_info` y,`prj_material` z WHERE x.`project_id` ='$project_ref_id' AND x.`project_id` =y.`project_id` AND x.`material` = z.`id` UNION SELECT DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id` FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name` = '$project_ref_id' AND x.`id` = y.`project_id` AND y.`material_name` = z.`id`";

		}

		elseif($project_type==5) {

		    $sqll = "SELECT x.*,x.`prj_matid` as `id`,x.`name`as `mtrl_nm`,x.`UOM` as `uom`,x.`hsn` as `hsn_code` FROM `aset_item_creation` x WHERE x.`status`='1' ORDER BY x.`name` ASC"; 

		}

		elseif($project_type==6) {

			$sqll = "SELECT x.*, a.`material_name` as `mtrl_nm`, a.`id` as `id`,a.`UOM` as `uom`,a.`hsn_code` as `hsn_code` FROM `prj_ofc_mat` x, `prj_ofc_bom` z, `prj_material` a WHERE z.`prj_id`= '$project_ref_id'  AND z.`status`='1' AND x.`mat_id` = a.`id` AND x.`unique_id` = z.`unique_id` "; 

		    

		}

		else{

	  	 $sqll = "SELECT  DISTINCT(z.`material_name`)as `mtrl_nm`,z.`uom`,z.`hsn_code`,z.`id`  FROM `prj_order` x,`prj_material_info` y,`prj_material` z WHERE x.`project_name`='$project_ref_id' AND x.`id` =y.`project_id` AND y.`material_name` = z.`id`";

		}

	} else{

		$sqll = "SELECT  DISTINCT(`material_name`)as `mtrl_nm`,`id`  FROM `prj_material`";

	}

		

		$ress = mysqli_query($con, $sqll);



	  	if(mysqli_num_rows($ress) > 0) {

	  		

		    ?>



		 <option value="">--Select--</option>



                   <?php 

                    while($roww = mysqli_fetch_object($ress)) {            

echo "<option value='" . $roww->id ."'>" . $roww->mtrl_nm."</option>";

                                       

                  ?>       

                                      



         



<?php  }	 ?>





<?php  } else{



  echo 0;



 }}?>



