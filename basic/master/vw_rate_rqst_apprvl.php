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

    <title>View Rate Request Approval: Suryam Group</title>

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

      <div id="page-wrapper">
    		<div class="row">
          <div class="col-lg-12">
            <div class="col-lg-12">
              <h4 class="page-header" >Payment Approval Details</h4>
            </div>
          </div>
        </div>
        <!-- /.row -->

        <div class="row">
        <!-- Body Starts Here -->
      		<span style="float:right;">
            <a href="mng_rate_rqst_aaprvl.php"><button class="btn btn-warning btn-xs" style="font-weight: bold;">Back</button></a>
      		</span>

          <?php if(isset($msg)) { echo "<i style=color:#33D15B;>"."<strong>".$msg."</strong>"."</i>"; } ?>

          <div class="col-lg-12">
            <fieldset>
              <legend><h5><b>Details</b></h5></legend>
               <div class="row">
                      <?php   
        $id = $_GET['id'];
        $sql_fetch = mysqli_query($con,"SELECT * FROM `mstr_rate_rqst_type` WHERE `id`='$id'");
        $fetch = mysqli_fetch_object($sql_fetch);
      ?>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Project Type: </label>
                   <?php echo $fetch->prj_type; ?>
                  </div>
                </div>
                  <div class="col-lg-6">
                  <div class="form-group">
                    <label>Created On: </label>
                   <?php echo $fetch->created_on; ?>
                  </div>
                </div>
              
              </div>
            </fieldset>

            <fieldset>
              <legend><h5><b>Approval Details</b></h5></legend>

              <div class="row">
                <div class="col-lg-8">
                  <table class="table table-bordered">
                    <thead style="font-weight: bolder; text-align: center;">
                      <tr>
                        <td>Approval Stages</td>
                        <td>Employee Names</td>
                      </tr>
                    </thead>
                    <?php
                      if (isset($_GET['id'])) {
                        $id_nw = $_GET['id'];
                        $stgqr = mysqli_query($con, "SELECT DISTINCT x.`stage_nm` FROM `mstr_rate_rqst_stg_aaprvl` x,`mstr_rate_rqst_type` y WHERE x.`unique_id`=y.`unique_id` AND y.`id`='$id_nw'");
                     

                          while ($gtstg = mysqli_fetch_object($stgqr)) {
                    ?>
                    <tbody>
                      <tr>
                        <td>
                          <?php 
                            
                     

                              echo $gtstg->stage_nm ;
                  
                          ?>
                        </td>
                        <td>
                     <?php     $stg = $gtstg->stage_nm;  $ft_ch = mysqli_query($con, "SELECT  z.`fullname` FROM `mstr_rate_rqst_stg_aaprvl` x,`mstr_rate_rqst_type` y,`mstr_emp` z WHERE x.`unique_id`=y.`unique_id` AND x.`apprvl_emp_id`=z.`id` AND y.`id`='$id_nw' AND x.`stage_nm`='$stg'");
                     

                          while ($lg = mysqli_fetch_object($ft_ch)) {echo "<li>".$lg->fullname."</li>"; }?>
                        </td>
                      </tr>
                    </tbody>
                    <?php  } } ?>
                  </table>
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

