<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
 if (isset($_GET['id'])) {
    $tid = $_GET['id'];
    $tend_num = $_GET['tend_num'];
    $tstqry = mysqli_query($con, "SELECT * FROM `tend_testing` WHERE `status`='1' AND `id`=".$tid);
 $fthtst = mysqli_fetch_object($tstqry);
  }

 ?>
<?php
  $history="-1"; // Variable set for History back to just 1 recent page.

  if(isset($_POST['usrsbmt'])) // Add query
  {
   
    $tndrnum = $fthtst->tndrnum; 
    $tst_id = $fthtst->id;
    $unique_code = $fthtst->unique_code;
    $testfeng =  $_SESSION['ERP_SESS_ID'];
    $smpname= mysqli_real_escape_string($con, $_POST['smpname']);
   $disptdt = date("Y-m-d", strtotime($_POST['disptdt']));
   $sstr =  mysqli_real_escape_string($con, $_POST['sstr']);
   $dcktno = mysqli_real_escape_string($con, $_POST['dcktno']);
   $slab= mysqli_real_escape_string($con, $_POST['slab']);

    $rtnab = mysqli_real_escape_string($con, $_POST['rtnab']);
   
    $created_on = date('Y-m-d H:i:s');
$slqry=mysqli_query($con, "SELECT `smpname` FROM `tend_testing_matrial_sflowup` WHERE `smpname`='$smpname' AND tst_id=$tid");

   if(mysqli_num_rows($slqry) > 0){
 $msg = "<p style='color:#c40e0e;'><strong>Testing Follow up data can't be added or Similar data already exist</strong></p>";
}
  
  else{  // Main Table Insertion
    $insquery = "INSERT INTO `tend_testing_matrial_sflowup` (`tst_id`,`unq_code`,`tend_num`,`testfeng`,`smpname`,`disptdt`,`sstr`,`dcktno`,`slab`,`rtnab`,`created_on`,`status`) VALUES ('$tst_id','$unique_code','$tndrnum','$testfeng','$smpname','$disptdt','$sstr','$dcktno','$slab','$rtnab','$created_on','1')";
   
    $sql = mysqli_query($con, $insquery);
}

    if ($sql) {
      

      $msg = "<p style='color:#1578a5;'><strong>Tender Testing Follow up data has been added successfully</strong></p>";
    }
      
    else {
      $msg = "<p style='color:#c40e0e;'><strong>Testing Follow up data can't be added or Similar data already exist</strong></p>";
    }
  }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       
        <title>Add Supply : Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <!-- <script src="../js/bootstrap.min.js"></script> -->

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- DATETIMEPICKER CDNs -->
        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
     
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
        <!-- DATETIMEPICKER CDNs -->

        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="../js/clock.js" type="text/javascript"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-duration-format/2.3.2/moment-duration-format.js"></script>
        <!--//Clock-->
        <script>

        $(document).ready(function() { 
          startclock ();
        })
        </script>

<script>
   $(function () {
    $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
      format:'YYYY-MM-DD',
    });
  });
</script>
<!-- End of Script for DateTimepickers -->
<!-- tend_testing_matrial_sflowup -->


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
                  <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Add Supply</h3>
                </div>
                <!-- /.col-lg-12 -->
              </div>
    

                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->
                 <?php
 if (isset($_GET['id'])) {
    $tid = $_GET['id'];
    $tend_num = $_GET['tend_num'];
    ?>
                <span style="float:right;">
                  <a href="tsupply.php?id=<?php echo $tid;?>&tend_num=<?php echo $tend_num; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
                </span>
                <?php
              }
              ?>
                    <?php if(isset($msg)) { 
                  //$msg = $_GET['msg'];

                  echo "<i style=color:#33D15B;>".$msg."</i>"; 
                } ?>
                <br><br>
          <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <fieldset style="margin-left: 10px;">
              <lagend><h5><b style="color: #752c2c;">Follow Up Details:</b></h5></lagend>
               <div class="col-lg-12">

                <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="smpname">Sample Name</label>
                       <input type="text" class="form-control" name="smpname" id="smpname" placeholder="Sample Name" value="" autocomplete="off">
                    </div>
                  </div>
               
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="disptdt">Dispatch Date</label>
                      <div class='input-group date' id='datetimepicker1'>
                       <input type="text" class="form-control" name="disptdt" id="disptdt" placeholder="YYYY-MM-DD" autocomplete="off">
                       <span class="input-group-addon">
                      <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                   </div>
                 </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                      <label for="sstr">Tr</label>
                       <input type="text" class="form-control" name="sstr" id="sstr" placeholder="Tr" value="" autocomplete="off">
                    </div>
                  </div>
                    <div class="col-lg-3">
                    <div class="form-group">
                      <label for="dcktno">Docket No.</label>
                       <input type="text" class="form-control" name="dcktno" id="dcktno" placeholder="Docket No." value="" autocomplete="off">
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-3">
                    <div class="form-group">
                      <label for="slab">Lab</label>
                       <input type="text" class="form-control" name="slab" id="slab" placeholder="Lab" value="" autocomplete="off">
                    </div>
                  </div>
   
                    <div class="col-lg-3">
                    <div class="form-group">
                      <label for="rtnab">Returnable Or Not?</label>
                      <select name="rtnab" id="rtnab" class="form-control" autocomplete="off">
                         <?php
                      
                    ?>
                      <option value="">--- Select ---</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                    </div>
                  </div>
                </div>
                </div>

               </div>

            </fieldset>
            <br><br>
                   
           
                <div class="col-lg-12">
               <input type="submit" name="usrsbmt" id="usrsbmt" value="ADD" class="btn btn-success mr-2" style="float:right;">
               </div>       
          </form>
        
        <p style="padding-top:20px;">&nbsp;</p>
              
        <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->      

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

  </body>
</html>
