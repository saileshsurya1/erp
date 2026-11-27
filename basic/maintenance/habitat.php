<?php include("../config.php"); ?>

<?php
  $id = $_POST['vid'];
$subid = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];
if(isset($_POST['vid'])) {
$sql =  mysqli_query($con,"SELECT DISTINCT y.habitatname FROM `prj_order` x, `prj_order_add` y, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id' AND a.`unique_id` = y.`unique_id` AND y.`vid` = '$id' AND a.`sp_name` = $subid AND y.status='1' ");

   
    while($row = mysqli_fetch_object($sql))
    {

      $get_habdata[] = $row->habitatname;
    }

   $sql1 = mysqli_query($con,"SELECT habitatname  FROM  `main_prj_add`  WHERE  vid = $id AND  project_id=$s_id AND subprj_id= $subid AND status='1'");
          echo "<option value=''>---Select Habitat---</option>";

   while($rows = mysqli_fetch_object($sql1))
    {

      $get_habdata[] = $rows->habitatname;
    }

  foreach($get_habdata as $val)

  {

    echo "<option value='$val'> $val</option>";
  }

  

} 

  

?>
