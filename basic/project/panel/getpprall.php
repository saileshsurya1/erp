<?php include("../../config.php"); ?>


<?php
if(isset($_POST['bms_id'])) {
  $bms_id = $_POST['bms_id'];
  $pid = $_POST['pid'];
  $spid = $_POST['spid'];


  $sql1 = "SELECT z.* FROM `prj_order` x, `prj_bms_plan` y, `prj_bms_bill` z  WHERE x.`project_name` = $pid AND x.`id` = y.`project_id` AND y.`sp_id` = $spid AND z.`bms_billing` = $bms_id";

  $res1 = mysqli_query($con, $sql1);
  $row1 = mysqli_fetch_object($res1);

  $sql2 = "SELECT z.*, a.`sub_bms` FROM `prj_order` x, `prj_bms_plan` y, `prj_bms_work` z, `prj_sub_bms` a  WHERE x.`project_name` = $pid AND x.`id` = y.`project_id` AND y.`sp_id` = $spid AND z.`bms_start` = $bms_id AND z.`bms_next` = a.`id` ";
  
  $res2 = mysqli_query($con, $sql2);
  $row2 = mysqli_fetch_object($res2);

  $sql3 = "SELECT SUM(amnt) as machine_total FROM `prj_machinary_tools` WHERE `prj_id` = $pid AND `sub_prj_id` = $spid AND `usedbm` = $bms_id ";

  $res3 = mysqli_query($con, $sql3);
  $row3 = mysqli_fetch_object($res3);

  
  echo $row1->work_durtn.'*'.$row1->bill_pln_dt.'*'.$row1->dept_billing_value.'*'.$row2->sequence.'*'.$row2->bms_next.'*'.$row2->sub_bms.'*'.$row1->work_value.'*'.$row1->mtrl_value.'*'.$row3->machine_total; 
} 
?>