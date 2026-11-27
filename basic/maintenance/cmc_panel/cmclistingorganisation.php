<?php include("../../config.php"); ?>

<?php
 $id = $_POST['organisation_id'];
if(isset($_POST['organisation_id'])) {
    $sql =  mysqli_query($con,"SELECT x.* , y.*,  z.*  FROM `prj_order_details` x , `prj_order` y, `prj_project` z WHERE x.unique_id =y.unique_id AND  y.project_name = z.id AND y.orgn_name = $id  AND z.status='1'");
    while($row = mysqli_fetch_object($sql))
    {
      $get_sdata[] = $row->project_name;
    }
 $sql1 = mysqli_query($con,"SELECT x.* , z.*  FROM `main_prj_add` x , `prj_project` z WHERE   x.project_id = z.id AND x.organisation = $id AND z.status='1'");
          echo "<option value=''>---Select Project---</option>";
   while($rows = mysqli_fetch_object($sql1))
    {
      $get_sdata[] = $rows->project_id;
    }
  foreach($get_sdata as $val)
  {
       $sql3=mysqli_query($con,"SELECT *   FROM prj_project  WHERE  id =  $val "); 
       $rowss = mysqli_fetch_object($sql3);
       $get_sname = $rowss->pname;
    echo "<option value='$val'>$get_sname</option>";
  }  
} 
?>



