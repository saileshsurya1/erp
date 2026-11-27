<?php include("../config.php"); ?>


<?php
if(isset($_POST['quote_id'])) {
    $quo_nm = $_POST['quote_id'];
  $sql1 = "SELECT * FROM `crmmed_quotation`  WHERE  `status`='1' AND `id`=".$quo_nm;
  $res1 = mysqli_query($con, $sql1);
  if(mysqli_num_rows($res1) > 0) {
 
    while($row1 = mysqli_fetch_object($res1)) {

        echo $row1->cmpny_nme.'*'.$row1->compny_addrss.'*'.$row1->address.'*'.$row1->calc_amnt.'*'.$row1->totl_trnsprt.'*'.$row1->totl_grs.'*'.$row1->totl_gst.'*'.$row1->amnt_in_totl.'*'.$row1->state_id.'*'.$row1->dist_id.'*'.$row1->phone.'*'.$row1->email; 
      
    }
  }
} 
?>