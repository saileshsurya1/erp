<?php include("../config.php"); ?>
<?php
  $id = $_POST['gid'];
$subid = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];
if(isset($_POST['gid'])) {
    $sql =  mysqli_query($con,"SELECT DISTINCT y.vid FROM `prj_order` x, `prj_order_add` y, `prj_village` z, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id'  AND a.`unique_id` = y.`unique_id` AND y.`gid` = '$id' AND a.`sp_name` = $subid AND y.`vid` = z.`id`");
    while($row = mysqli_fetch_object($sql))
    {

      $get_sdata[] = $row->vid;
    }
   $sql1 = mysqli_query($con,"SELECT DISTINCT x.vid FROM `main_prj_add` x , `prj_village` z WHERE  x.project_id=$s_id AND x.subprj_id= $subid AND x.vid = z.id AND x.gid = $id AND x.status='1' GROUP BY x.vid");
          echo "<option value=''>---Select Village---</option>";

   while($rows = mysqli_fetch_object($sql1))
    {

      $get_sdata[] = $rows->vid;
    }

  foreach($get_sdata as $val)

  {
   
$sql3=mysqli_query($con,"SELECT `villagename` FROM `prj_village` WHERE `id` ='$val' GROUP BY villagename "); 
    $rowss = mysqli_fetch_object($sql3);

       $get_sname = $rowss->villagename;

    echo "<option value='$val'>$get_sname</option>";
  }

  

} 

  

?>







