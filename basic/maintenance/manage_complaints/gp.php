<?php include("../../config.php"); ?>
<?php
  $id = $_POST['bid'];
 $subid = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];
if(isset($_POST['bid'])) {
  
    $sql =  mysqli_query($con,"SELECT DISTINCT y.gid FROM `prj_order` x, `prj_order_add` y, `prj_gpanchayat` z, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id' AND a.`unique_id` = y.`unique_id` AND y.`bid` = '$id' AND a.`sp_name` = $subid AND y.`gid` = z.`id`");
    while($row = mysqli_fetch_object($sql))
    {

      $get_sdata[] = $row->gid;
    }
   $sql1 = mysqli_query($con,"SELECT DISTINCT x.gid FROM `main_prj_add` x , `prj_gpanchayat` z WHERE  x.project_id=$s_id AND x.subprj_id= $subid AND x.gid = z.id AND x.bid = $id AND x.status='1' GROUP BY x.gid");
          echo "<option value=''>---Select Grampanchayat---</option>";

   while($rows = mysqli_fetch_object($sql1))
    {

      $get_sdata[] = $rows->gid;
    }

  foreach($get_sdata as $val)

  {
$sql3=mysqli_query($con,"SELECT DISTINCT `gpname` FROM `prj_gpanchayat` WHERE `id` ='$val' "); 
    $rowss = mysqli_fetch_object($sql3);

       $get_sname = $rowss->gpname;

    echo "<option value='$val'>$get_sname</option>";
  }
} 
?>







