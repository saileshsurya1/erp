<?php include("../../config.php"); ?>

<?php
 
  if(isset($_POST['gid'])) { 
     $gid = $_POST['gid'];
     $prj_id = $_POST['prj_id'];
     $sub_prjid = $_POST['sub_project'];
     ?>
<?php
    $sql = "SELECT DISTINCT z.* FROM `prj_order` x, `prj_order_add` y, `prj_village` z, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND  a.`unique_id` = y.`unique_id` AND y.`gid` = '$gid' AND y.`vid` = z.`id` AND x.`project_name`='$prj_id' AND a.`sp_name`='$sub_prjid'";
    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0) {
      echo "<option value=''>------- Select --------</option>";
      while($row = mysqli_fetch_object($res)) {
        echo "<option value='".$row->id."'>".$row->villagename."</option>";
      }
    }
  } 
?>
