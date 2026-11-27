
<?php require_once('../../config.php'); ?>
<?php
  $godown_id = $_POST['godown_id'];
  if(isset($_POST['godown_id'])) { ?>
<?php
    // $sql = "SELECT ly.`material_name`,ly.`uom`,ly.`id` FROM (SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mrn` x, `prj_mrn_material_received` y, `prj_material` z WHERE x.`godwn_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mrn_matid` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_mrn` x, `prj_mtrl_mrn_dtl` y, `prj_material` z WHERE x.`godown_id` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` AND x.`status` = '1' UNION ALL SELECT DISTINCT z.`material_name`, z.`uom`, z.`id` FROM `prj_mtrl_inv_dtls` x, `prj_material_inventory` y, `prj_material` z WHERE x.`inventory_name` = $godown_id AND x.`unique_id` = y.`unique_id` AND y.`material_name` = z.`id` AND y.`status` = '1') as ly GROUP BY ly.`material_name` ORDER BY ly.`material_name` ASC";
 $sql="SELECT x.*,y.* FROM prj_material x,prj_godown_stock y WHERE y.godown_id=$godown_id AND y.material_id=x.id";
    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0) {
      echo "<option value=''>Select Material</option>";
      while($row = mysqli_fetch_object($res)) {
       echo "<option value='".$row->id."'>".$row->material_name."</option>";

      }
    }
  } 
  else {
    header('location: add_district.php');
  }
?>








