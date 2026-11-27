<?php include("../config.php"); ?>

<?php
  $id = $_POST['sub_proj'];
  $s_id = $_POST['s_id'];

if(isset($_POST['sub_proj'])) {
    $sql =  mysqli_query($con,"SELECT a.sid  FROM `prj_order_details` x , `prj_order` y, `prj_state` z,`prj_order_add` a WHERE x.unique_id =a.unique_id AND x.unique_id =y.unique_id AND  a.sid = z.id AND x.sp_name = $id AND y.`project_name` = $s_id AND x.status='1' GROUP BY a.sid");

   
    while($row = mysqli_fetch_object($sql))
    {

      $get_sdata[] = $row->sid;
    }
   $sql1 = mysqli_query($con,"SELECT x.sid  FROM `main_prj_add` x , `prj_state` z WHERE   x.sid = z.id AND x.project_id=$s_id AND x.subprj_id = $id AND x.status='1' GROUP BY x.sid");
          echo "<option value=''>---Select State---</option>";

   while($rows = mysqli_fetch_object($sql1))
    {

      $get_sdata[] = $rows->sid;
    }

  foreach($get_sdata as $val)

  {
    $sql3=mysqli_query($con,"SELECT sname FROM prj_state  WHERE  id =  $val "); 
    $rowss = mysqli_fetch_object($sql3);
    $get_sname = $rowss->sname;
    echo "<option value='$val'>$get_sname</option>";
  }

  
} 

  

?>



