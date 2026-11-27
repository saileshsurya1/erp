<?php require_once('../../config.php'); ?>
<?php
if(isset($_POST['sub_proj'])) {
  $id = $_POST['sub_proj'];
   ?>
<?php
    $sql = "SELECT x.* , y.*,  z.*,a.*,z.id as zid  FROM `prj_order_details` x , `prj_order` y, `prj_state` z,`prj_order_add` a WHERE x.unique_id =y.unique_id AND x.unique_id =a.unique_id AND  a.sid = z.id AND x.sp_name = $id AND x.status='1' GROUP BY a.sid";
    $res = mysqli_query($con, $sql);
    if(mysqli_num_rows($res) > 0) {
      echo "<option value=''>------- Select --------</option>";
      while($row = mysqli_fetch_object($res)) {
        echo "<option value='".$row->zid."'>".$row->sname."</option>";
      }
    }
  } 
  
?>





