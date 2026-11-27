<?php
 require_once('../../../config.php');

  if(isset($_POST['bnkaccno_id']))
  {
    $bnkaccno_id = $_POST['bnkaccno_id'];
    //echo $bnkaccno_id;
    $row1=array();
    $find=mysqli_query($con, "SELECT `bnkname`, `branch` FROM `fin_bank` WHERE `accnum`='$bnkaccno_id' AND `status`='1'");

    while($row=mysqli_fetch_object($find))
    {
      $row1['bankname']=$row->bnkname;
      $row1['branchname']=$row->branch;
    }
    // echo "<pre>";
    // print_r($row1); die;
    //echo json_encode($row1);
    // $query_values = implode(',', $row1);
    echo json_encode($row1);
  }
?>