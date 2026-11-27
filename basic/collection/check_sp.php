<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['s_id'])) {
  $sql = "SELECT * from `crmwtp_district` where `sid`=".$_POST['s_id'];
  $res = mysqli_query($con, $sql);
  if(mysqli_num_rows($res) > 0) {
    
    while($row = mysqli_fetch_object($res)) {
      echo "<option value='".$row->id."'>".$row->distname."</option>";
    }
  }
} 

 ?>

 <?php
if(isset($_POST['p_id'])) {
  $sqlp = "SELECT * from `coll_subproject` where `status`='1' AND `pid`=".$_POST['p_id'];
  $resp = mysqli_query($con, $sqlp);
  if(mysqli_num_rows($resp) > 0) {
    
    while($rowp = mysqli_fetch_object($resp)) {
    	
      echo "<option value='".$rowp->id."'>".$rowp->spname."</option>";
    }
  }
} 

 ?>