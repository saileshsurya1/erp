<?php include("../../config.php"); ?>

<?php
if(isset($_POST['p_id'])) {
  $prid = $_POST['p_id'];
  /*$sql = "SELECT DISTINCT(x.`spname`),x.`id` from `prj_subproject` x,`rent_approval` y where y.`prj_id`=$prid AND y.`sub_prj_id`=x.`id` AND x.`status` = '1' AND y.`no_of_stgs`=y.`current_no_of_stages` "; As per pramod concept*/
  $sql = "SELECT DISTINCT(x.`spname`),x.`id` from `prj_subproject` x where x.`pid`= $prid AND x.`status` = '1'";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    echo "<option value=''>---Select Sub Project---</option>";
    while($row = mysqli_fetch_object($res)) {
      if($row){
        echo "<option value='".$row->id."'>".$row->spname."</option>";
      }else{
        echo "<option value=''>No Records Found</option>";
      }
      
    }
  }else{
    echo "<option value=''>No Records Found</option>";
  }
} 
?>

