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

    <title>View Non-Compliance: Suryam Group</title>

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
        $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.dept_name FROM `nc_noncompliance` x, `mstr_emp` y, `hr_department` z WHERE x.`ncbyperson`=y.`id` AND x.`ncbydept`=z.`id` AND x.`status`='1' AND x.`id`=".$id);
        $fetch = mysqli_fetch_object($sql_fetch);
      ?>

      <div id="page-wrapper">
    		<div class="row">
          <div class="col-lg-12">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">Non-Compliance Details</h3>
            </div>
          </div>
          <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row" style="margin: auto;">
        <!-- Body Starts Here -->

      		<span style="float:right;">
            <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button>
      		</span>
          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

          <div class="row">
            <fieldset>
              <legend><h5><b style="color: #148c98; margin-left: 20px;">Non-Compliance Issued By</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>NC Issued By Department: </label>
                      <?php echo $fetch->dept_name; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>NC Issued By Person: </label>
                      <?php echo $fetch->fullname; ?>
                    </div>
                  </div>
                </div>
              </div>
              <legend><h5><b style="color: #148c98; margin-left: 20px;">Non-Compliance Issued To</b></h5></legend>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>NC Issued To Department: </label>
                      <?php
                        $deptncto = $fetch->nctodept;
                        $dptqr = mysqli_query($con, "SELECT * FROM `hr_department` WHERE `id`='$deptncto'");
                        $fthdpt = mysqli_fetch_object($dptqr);
                        echo $fthdpt->dept_name;
                      ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>NC Issued To Person: </label>
                      <?php
                        $prsnncto = $fetch->nctoperson;
                        $prsnqr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$prsnncto'");
                        $fthprsn = mysqli_fetch_object($prsnqr);
                        echo $fthprsn->fullname;
                      ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>NC Issued To Person Mail ID: </label>
                      <?php echo $fetch->nctopmail; ?>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>Cost Impact: </label>
                      <?php echo $fetch->costimpact; ?>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label>NC Details: </label>
                      <?php echo $fetch->ncdetails; ?>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label>Future Suggestion: </label>
                      <?php echo $fetch->suggestion; ?>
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
