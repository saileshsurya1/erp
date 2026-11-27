<?php include("../../config.php"); ?>
<?php
if(isset($_POST['sid'])) {
  $id = $_POST['sid'];
  $subid = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];
    $sql =  mysqli_query($con,"SELECT DISTINCT y.did FROM `prj_order` x, `prj_order_add` y, `prj_district` z, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id`  AND x.`project_name` = '$s_id' AND  a.`unique_id` = y.`unique_id` AND y.`sid` = $id AND a.sp_name = $subid AND y.`did` = z.`id`AND z.status='1'");
    while($row = mysqli_fetch_object($sql))
    {
      $get_sdata[] = $row->did;
    }
   $sql1 = mysqli_query($con,"SELECT DISTINCT x.did FROM `main_prj_add` x , `prj_district` z WHERE x.project_id=$s_id AND x.subprj_id= $subid AND  x.did = z.id AND x.sid = $id AND x.status='1' GROUP BY x.did");
          echo "<option value=''>---Select District---</option>";

   while($rows = mysqli_fetch_object($sql1))
    {
      $get_sdata[] = $rows->did;
    }

  foreach($get_sdata as $val)
  {
 $sql3=mysqli_query($con,"SELECT DISTINCT `distname` FROM `prj_district` WHERE `id` ='$val' "); 
    $rowss = mysqli_fetch_object($sql3);

       $get_sname = $rowss->distname;

    echo "<option value='$val'>$get_sname</option>";
  }
} 
?>



