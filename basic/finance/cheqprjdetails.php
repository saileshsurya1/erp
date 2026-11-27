
<?php require_once('../config.php'); ?>

<?php
if(isset($_POST['ponum']) && isset($_POST['chqid'])) {
  $ponum = $_POST['ponum'];
  $chqid = $_POST['chqid'];

// For Sub Project SubPR
  $sql = "SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x , prj_project y WHERE x.`chq_rqentryid`='$chqid' and x.`project`=y.`id` and x.`pono`='$ponum' ";


  //   SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='5' and x.`project`=y.`id` and x.`pono`='B/2404'

    $res = mysqli_query($con, $sql);
    $cntres=mysqli_num_rows($res);
    if($cntres > 0)
    { 
      $row = mysqli_fetch_object($res);
      $prid=$row->project;
      $prnm=$row->pname;
    }
    else 
    {
      $prid="";
      $prnm="NA";
    }
    echo $prid."*".$prnm;
} 
?>