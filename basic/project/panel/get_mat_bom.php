<?php include("../../config.php"); ?>
<?php
if(isset($_POST['bms'])) {
	$bms_id = $_POST['bms'];
	$prjct = $_POST['prj'];
	$sbprj = $_POST['subprj'];

  $sql = "select x.`material_name` as mat_id, y.`material_name` FROM `prj_material_info` x, `prj_material` y WHERE x.`sub_work`= $bms_id AND x.`project_id` = $prjct AND x.`sub_id` = $sbprj AND x.`material_name` = y.`id` ";

  $res = mysqli_query($con, $sql);
    echo "<option value=''>------- Select --------</option>";
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->mat_id."'>".$row->material_name."</option>";
    }
} 
?>