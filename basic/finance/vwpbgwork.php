<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php
  $history="-1";
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>View PBG Work Contract: Suryam Group</title>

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
    <script src="../js/bootstrap.min.js"></script>		

    <link rel="shortcut icon" href="../images/favicon.png" />

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->

    <script>
      $(document).ready(function() { 
        startclock ();
      })
    </script>

  </head>
  
  <body>
    <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <?php require_once('../header.php'); // include Header Portion ?>
        <?php require_once('../menu.php'); // include Menu Portion ?>
      </nav>

      <?php
        $id = $_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT x.*, y.bnkname, z.organisation, a.sname FROM `fin_pbgwork` x, `fin_bank` y, `prj_organisation` z, `prj_state` a WHERE x.`bnkname`=y.`id` AND x.`orgname`=z.`id` AND x.`state`=a.`id` AND x.`status`='1' AND x.`id`=".$id);
        $fetch = mysqli_fetch_object($sql_fetch);
      ?>

      <div id="page-wrapper">
    		<div class="row">
          <div class="col-lg-12">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">PBG Work Contract Details</h3>
            </div>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row">
        <!-- Body Starts Here -->

      		<span style="float:right;">
            <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
      		</span>

          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

          <div class="row" style="margin: auto;">
            <fieldset>
              <legend><h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label>Organisation Name: </label>
                      <?php echo $fetch->organisation; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Issued To: </label>
                      <?php echo $fetch->issuedto; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>State: </label>
                      <?php echo $fetch->sname; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>In Shape Of: </label>
                      <?php echo $fetch->inshapeof; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>BG Amount: </label>
                      <?php echo "₹ ".$fetch->bgamnt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>FD Amount Against BG: </label>
                      <?php echo "₹ ".$fetch->fdagnstbg; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Returned Amount: </label>
                      <?php echo "₹ ".$fetch->returnamt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Returned Credit Date: </label>
                      <?php echo $fetch->returndt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Purpose: </label>
                      <?php echo $fetch->purpose; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>DD/FD/BG No: </label>
                      <?php echo $fetch->ddfdbgno; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>FD No. Against BG: </label>
                      <?php echo $fetch->fdnoagstbg; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Bank Name: </label>
                      <?php echo $fetch->bnkname; ?>
                    </div>
                  </div><div class="col-lg-6">
                    <div class="form-group">
                      <label>Prepare Date: </label>
                      <?php echo $fetch->preparedt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Expire Date: </label>
                      <?php echo $fetch->expiredt; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Cancelled Date: </label>
                      <?php echo $fetch->canceldt; ?>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label>Remarks: </label>
                      <?php echo $fetch->remarks; ?>
                    </div>
                  </div>
                </div>
              </div>
            </fieldset>
          </div>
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

