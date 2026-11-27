<?php include("../../config.php"); ?>

<?php
error_reporting(0);
  $id = $_POST['hid'];
$subid = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];
if(isset($_POST['hid'])) {

 echo  "SELECT x.* , y.spname , z.distname , a.blockname,b.gpname,c.villagename, d.* FROM `prj_order_details` x , `prj_subproject` y , `prj_district` z , `prj_block` a, `prj_gpanchayat` b, `prj_village` c, `prj_order_add` d WHERE x.unique_id ='$fetch->unique_id' AND x.`unique_id` = d.`unique_id` AND x.sp_name = y.id AND d.did = z.id AND d.bid = a.id AND d.gid = b.id AND d.vid = c.id AND x.status='1'";

$sql =  mysqli_query($con,"SELECT DISTINCT y.qty FROM `prj_order` x, `prj_order_add` y, `prj_order_details` a WHERE  x.`unique_id` = a.`unique_id` AND x.`project_name` = '$s_id' AND a.`unique_id` = y.`unique_id` AND y.`habitatname` = '$id' AND a.`sp_name` = $subid AND y.status='1' ");

   
    while($row = mysqli_fetch_object($sql))
    {

      $get_habdata[] = $row->qty;
    }
// echo"SELECT qty  FROM  `main_prj_add`  WHERE  habitatname = $id AND  project_id=$s_id AND subprj_id= $subid AND status='1'";
   $sql1 = mysqli_query($con,"SELECT qty  FROM  `main_prj_add`  WHERE  habitatname = '$id' AND  project_id='$s_id' AND subprj_id= '$subid' AND status='1'");
   while($rows = mysqli_fetch_object($sql1))
    {

      $get_habdata[] = $rows->qty;
    }

  foreach($get_habdata as $val)

  {
    echo  $val;
  }

  

} 

  

?>
