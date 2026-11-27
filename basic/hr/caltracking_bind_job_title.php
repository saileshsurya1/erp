<?php include("../config.php"); ?>
<?php
if(isset($_POST['jd_no'])) {
  $jd = $_POST['jd_no'];
  //echo $jd;
  $sql = "SELECT * from hr_job_description where `status` = '1' AND `jdno` = ".$jd."";
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    while($row = mysqli_fetch_object($res)) {
      echo $row->job_title;
    }
  }
} 
?>