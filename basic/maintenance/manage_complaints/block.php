<?php include("../../config.php"); ?>

<?php
  $id = $_POST['did'];
 $subid = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];
if(isset($_POST['did'])) {
    $sql =  mysqli_query($con,"SELECT DISTINCT y.bid FROM `prj_order` x, `prj_order_add` y, `prj_block` z, `prj_order_details` a WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id' AND a.`unique_id` = y.`unique_id` AND y.`did` = '$id'  AND a.`sp_name` = $subid AND y.`bid` = z.`id` AND z.status='1'");
    while($row = mysqli_fetch_object($sql))
    {

      $get_sdata[] = $row->bid;
    }
   $sql1 = mysqli_query($con,"SELECT DISTINCT x.bid  FROM `main_prj_add` x , `prj_block` z WHERE x.project_id=$s_id AND x.subprj_id= $subid AND  x.bid = z.id AND x.did = $id AND x.status='1' GROUP BY x.bid");
          echo "<option value=''>---Select Block---</option>";

   while($rows = mysqli_fetch_object($sql1))
    {

      $get_sdata[] = $rows->bid;
    }

  foreach($get_sdata as $val)

  {
$sql3=mysqli_query($con,"SELECT DISTINCT `blockname` FROM `prj_block` WHERE `id` ='$val' "); 
    $rowss = mysqli_fetch_object($sql3);

       $get_sname = $rowss->blockname;

    echo "<option value='$val'>$get_sname</option>";
  }
} 
?>



