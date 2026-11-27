<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
if(isset($_POST['rqstsbmt'])) // Add query
{
  $createdby = $_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");
  $postnName = mysqli_real_escape_string($con, $_POST['postn']);
  $postn = strtoupper($postnName);

  $duplicateChk = mysqli_query($con, "SELECT * FROM dolr_postn WHERE UPPER(postn)='$postn' AND status='1'");
  $numrows = mysqli_num_rows($duplicateChk);

  if($numrows>0){
    $msg = "Data already exist.";
  }
  else{
    $datamove = mysqli_query($con,"INSERT INTO dolr_postn(postn,created_on,created_by,status) VALUES ('$postn','$current_date','$createdby','1')");
    if($datamove){
      $msg = "New Dollar Position added ...";
    }
    else{
      $msg = "No New Dollar Position created...";
    }
  }
}

if(isset($_POST['updatesbmt'])) // update query
{
  $id = $_GET['id'];
  $createdby = $_SESSION['ERP_SESS_ID'];
  $current_date = date("Y-m-d H:i:s");
  $postn = mysqli_real_escape_string($con, $_POST['postn']);
  $datamove = mysqli_query($con,"UPDATE dolr_postn SET `postn` = '$postn' WHERE `id` = '$id'");
  if($datamove){
    $msg = "Dollar Position Details Updated Successfully ...";
  }
  else{
    $msg = "Dollar Position Details failed to update ...";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dollar Position : Suryam Group</title>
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
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!-- Calendar -->
    <script type="text/javascript" src="../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css"/>
    <!-- //Calendar -->
    <!-- Used For Auto Typing Search -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <!-- // Used For Auto Typing Search-->
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
      $(document).ready(function() { 
        startclock ();
      });
    </script>

    <script>
      $(document).ready(function () {
        $('#state').selectize({
          sortField: 'text'
        });
      });
    </script>

    <script>
      // Form Validation
      $(document).ready(function(){          
        $("#rqstsbmt").click(function(){ 
        var postn= $("#postn").val();
        if( postn ==''){
          $('#postn').css("border","2px solid #ec1313");
          alert("Enter Position ...");
          $('#postn').focus();
          return false;
        }
        else {
          return true;
        }
        });
      });
    </script>
  </head>

    <body>
      <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">               
          <?php require_once('../header.php'); // include Header Portion ?>               
          <?php require_once('../menu.php'); // include Menu Portion ?> 
        </nav>
        <!-- EMPLOYEE DATA RETRIEVE FROM SESSION VARIABLE --------->
        <div id="page-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "Update Dollar Position :"; } else { echo "Dollar Position Entry :" ;} ?></h4>
              <?php if(isset($_GET['id'])) { ?>
                <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while updating Dollar head.</span><br>
              <?php }else { ?>
              <span style="font-size:10px; color: #c23611;">** Kindly don't refresh the page while entering Dollar head.</span><br>
              <?php } ?>                           
              <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            </div>
            <!-- /.col-lg-12 -->
          </div>

          <div class="row">
            <span style="float:right;">
              <?php if(isset($msg)) { ?>
                <a  href="dolrpositnlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;margin-right:30px;">Back</a>
              <?php }else { ?>
                <a href="dolrpositnlist.php" class="btn btn-warning btn-xs" style="font-weight: bold;margin-right:30px;">Back</a>
                <?php } ?>
            </span> 
          </div>

          <form name="form" method="POST" class="forms-sample">
            <fieldset>
              <legend><h5><b>Dollar Position Info:</b></h5></legend>
              <?php
              if(isset($_GET['id'])){
                $id=$_GET['id'];
                $query = mysqli_query($con,"select * from dolr_postn where id='$id'");
                $fetch = mysqli_fetch_object($query);
              }
              ?>
              <div class="col-lg-12">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label for="ltr_ctg_nm">  Position Name :</label>
                    <input type="text" class="form-control" name="postn" id="postn" value="<?php if(isset($_GET['id'])) { if($fetch->postn!=''){echo "$fetch->postn";} else{ echo "NA";} }  ?>" autocomplete="off" placeholder="Enter Position Name Here" >
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <input type="submit" name="<?php if(isset($_GET['id'])) { echo "updatesbmt"; } else { echo "rqstsbmt" ;} ?>" id="rqstsbmt" value="<?php if(isset($_GET['id'])) { echo  "UPDATE" ; } else { echo "ADD" ;} ?>" class="btn btn-success" style="margin-top:20px;">
                  </div>
                </div>
              </div>
            </fieldset>
          </form>
          <p style="padding-top:20px;">&nbsp;</p>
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