<?php
 require_once('../../../config.php');

  if(isset($_POST['nbfcaccnm_id']))
  {
    $nbfcaccnm_id = $_POST['nbfcaccnm_id'];
    //echo $bnkaccno_id;
    $row1=array();
    $find=mysqli_query($con, "SELECT `nbfcname` FROM `fin_nbfc` WHERE `loanaccnum`='$nbfcaccnm_id' AND `status`='1'");

    while($row=mysqli_fetch_object($find))
    {
     
     $row1['nbfcnm']=$row->nbfcname;
      //$row1[]=$row->nbfcname;
    }
    // echo "<pre>";
    // print_r($row1); die;
    echo json_encode($row1);
  }
  //7592048
?>
