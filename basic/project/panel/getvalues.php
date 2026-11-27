<?php include("../../config.php"); ?>


<?php
if(isset($_POST['bms_id'])) {
  $bms_id = $_POST['bms_id'];
  $pid = $_POST['pid'];
  $spid = $_POST['spid'];

  $sql1 = "SELECT SUM(total_amount) as tt FROM `prj_material_info` WHERE `project_id` = $pid AND `sub_id` = $spid AND (`sub_work` = $bms_id OR `sub_work_new` = $bms_id) ";
  $res1 = mysqli_query($con, $sql1);
  $row1 = mysqli_fetch_object($res1);

  if($row1->tt == ''){
    $mtt = '0';
  }else{
    $mtt = $row1->tt;
  }

  $sql2 = "SELECT SUM(vendor_rate) as vtt FROM `prj_bom_labour` WHERE `project_id` = $pid AND `sub_id` = $spid AND (`sub_work_lbr` = $bms_id OR `sub_work_supply` = $bms_id)";
  $res2 = mysqli_query($con, $sql2);
  $row2 = mysqli_fetch_object($res2);

  if($row2->vtt == ''){
    $vtt = '0';
  }else{
    $vtt = $row2->vtt;
  }
  
  echo $mtt.'*'.$vtt; 
} 
?>