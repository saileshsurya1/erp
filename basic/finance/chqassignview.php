<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>


<?php
if(isset($_POST['revcadd'])) // Add query      
{
  $id = $_GET['id'];
  $recvdby= mysqli_real_escape_string($con, $_POST['recvdby']);   
  $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET rcvdby = '$recvdby' WHERE  id='$id'");

  if($updatesql){
    $msg="Received By Updated";
    header("Location: cheqissuelist.php");
  }else{
    $msg="Failed to update Received By ";
  }
}

if(isset($_POST['approve'])) // Add query    ( Expire )   ( Cancel ) ( Return ) ( Completed )
{ 
  $id = $_GET['id'];
  $dolrpyrqid= $id;
  $modify_by=$_SESSION['ERP_SESS_ID'];
  $dt = date("Y-m-d H:i:s");
  $msge= mysqli_real_escape_string($con, $_POST['msg']);
  $apsts= mysqli_real_escape_string($con, $_POST['apsts']);
  
//echo "msge= $msg_queue_exists";
//exit();

  if($apsts=='Expire')       //chq_issue_id   aprvr_stg  aprvr_id  msg  updated_on
  { 
    $insertsql=mysqli_query($con,"INSERT INTO chq_issue_aprvl (chq_issue_id ,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','1','$modify_by','$msge','$dt')");
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='1' WHERE  id='$id' ");
    $msg="Cheque Expired ... ";
    header("Location: cheqissuelist.php");
  }
  if($apsts=='Cancel')
  {
     $insertsql=mysqli_query($con,"INSERT INTO chq_issue_aprvl (chq_issue_id ,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','2','$modify_by','$msge','$dt')");
     $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='2' WHERE  id='$id' ");
     $msg="Cheque Cancelled ...";
     header("Location: cheqissuelist.php");
  }
  if($apsts=='Return')
  {
    $insertsql=mysqli_query($con,"INSERT INTO chq_issue_aprvl (chq_issue_id ,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','3','$modify_by','$msge','$dt')");
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='3' WHERE  id='$id' ");
    $msg="Cheque Returned ...";
    header("Location: cheqissuelist.php");
  }
  if($apsts=='Completed')
  { 
    $insertsql=mysqli_query($con,"INSERT INTO chq_issue_aprvl (chq_issue_id ,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','4','$modify_by','$msge','$dt')");
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='4' WHERE  id='$id' ");
    $msg="Cheque Completed ...";
    header("Location: cheqissuelist.php");
  }
  if($apsts=='Recheck')       //chq_issue_id   aprvr_stg  aprvr_id  msg  updated_on
  { 
    $insertsql=mysqli_query($con,"INSERT INTO chq_issue_aprvl (chq_issue_id ,aprvr_stg,aprvr_id,msg,updated_on) VALUES ('$id','5','$modify_by','$msge','$dt')");
    $updatesql=mysqli_query($con,"UPDATE  chqissueentry  SET  approvestatus='5', rcvd_msg='$msge' WHERE  id='$id' ");
    $msg="Cheque Expired ... ";
    header("Location: cheqissuelist.php");
  }
} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cheque Entry View: Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />    
    <!-- // Used For Auto Typing Search-->

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <script>
    $(document).ready(function() { 
    startclock ();
    })
    </script>

<script>
  $(document).ready(function () {
    $('#recvdby').selectize({
      sortField: 'text'
    });
  });
</script>
  <!-- JS CHECK on submit starts ###### -->
  <!-- JS CHECK on submit ends ##### -->
  </head>
  <body>
    <div id="wrapper">
    <!-- Navigation -->
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <?php require_once('../header.php'); // include Header Portion ?>
    <?php require_once('../menu.php'); // include Menu Portion ?>
    </nav>
      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
          <h4 class="page-header">View Details</h4>
          </div>
        </div>
      <?php    
      $id=$_GET['id'];
      $query = mysqli_query($con,"SELECT x.*,y.`chquniqnm`,z.`bnkname`,a.`dept_name`, b.`fullname` FROM `chqissueentry` x,`chq_rqentry` y,`fin_bank` z,`hr_department` a,`mstr_emp` b   WHERE x.`reqno`=y.`id` and x.`issuebank`=z.`id` and x.`dprtmnt`=a.`id` and x.`status`='1' and x.`id`='$id' and x.`created_by`=b.`id`");
        $fetch = mysqli_fetch_object($query);
      ?>
        <div class="row">
        <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
        <span style="float:right;">
        <?php if(isset($msg)){ ?>
        <button onClick='javascript:history.go(-2)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        <?php }else{ ?>
        <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        <?php } ?>
        </span>    
          <div class="col-lg-12">
          <legend><h5><b>Basic Info:-</b></h5></legend>          
            <div class="panel-body">
              <div class="table-responsive">
                <div class="col-lg-6">
                  <div class="form-group">
                  <label>Request Number :</label>
                  <?php echo $fetch->chquniqnm; ?>
                  </div>
                </div>
              </div><!-- input here -->

<!-- Approval System Start here -->
                      
                      <!-- Received BY Start here -->

                    <div>
                      <div class="col-lg-12">
                        <form name="form" method="POST" class="forms-sample">

                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Cheque Number :</label>
                            <input type="text" class="form-control" placeholder="Enter Cheque Number" name="chqnumber" id="chqnumber" value="<?php  if(isset($_GET['id'])) { echo $fetch->chqno; } ?>" readonly>
                          </div>
                        </div>

                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Amount :</label>
                            <input type="text" class="form-control" placeholder="Enter Cheque Number" name="chqnumber" id="chqnumber" value="<?php  if(isset($_GET['id'])) { echo $fetch->amount; } ?>" readonly>
                          </div>
                        </div>


                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">Supplier. :</label>
                        <?php             $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                          $res = mysqli_query($con, $sql);
                          $fthsplr = mysqli_fetch_object($res);
                           $partynmshow=$fthsplr->supplier_name;
                        ?>
                            <input type="text" name="partyshow" id="partyshow" placeholder="Party Name Here" value="<?php if(isset($_GET['id']) ){ echo $partynmshow; } ?>"  class="form-control" readonly>
                          </div>
                        </div>


                        <div class="col-lg-4">
                          <div class="form-group">
                            <label for="ltr_ctg_nm">PO NO. :</label>
                            <select class="form-control"> 
                              <?php
                              $reqno=$fetch->chquniqnm;
                              $deptmntqry=mysqli_query($con,"SELECT * FROM `chq_rqentry` where `status`='1' AND `chquniqnm`='$reqno'");
                              $deptcnt=mysqli_num_rows($deptmntqry);
                              if($deptcnt>0)
                              { 
                                $data=mysqli_fetch_object($deptmntqry);
                                $data->id;                                
                                $polistqry=mysqli_query($con,"SELECT * FROM `chq_rqentry_apnd` where  `chq_rqentryid`='$data->id'");                               
                                $polistcnt=mysqli_num_rows($polistqry);
                                if($polistcnt>0)
                                {
                                  echo "<option value='".$podata->pono."'>--Choose PO Number--</option>";
                                  while($podata=mysqli_fetch_object($polistqry))
                                  { 
                                     
                                     echo "<option value='".$podata->pono."'>".$podata->pono."</option>";  
                                  }                                  
                                }
                              }else{
                                echo "<option>No PO Records Found</option>";
                              } ?>
                            </select>
                          </div>
                        </div>


                        <div class="col-lg-4">
                            <div class="form-group">
                              <input type="submit" name="revcadd" id="submit" value="<?php if($fetch->rcvdby!=0){ echo "UPDATE"; }else{ echo "ADD"; } ?>" class="btn btn-success" style="margin-top:20px">
                            </div>
                        </div>
                        </form>
                      </div>
                  </div>
<!-- Received BY Ends  here -->
          </div>
        <!-- /.panel -->
        </div>
      <!--// Body Ends Here -->
      </div>
    <!-- /.row -->
    </div>
  <!-- /#page-wrapper -->
  <?php require_once('../footer.php'); ?>
  </div>
  <!-- /#wrapper -->
  <!-- ############################################### -->
  <script type="text/javascript">
  </script>
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../js/startmin.js"></script>
  </body>
</html>