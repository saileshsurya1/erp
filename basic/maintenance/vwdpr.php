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

    <title>View Complaint Details: Suryam Group</title>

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
        $id=$_GET['id'];

        $sql_fetch = mysqli_query($con,"SELECT a.*,b.sname,c.distname,d.blockname,e.gpname,f.villagename,g.fullname FROM `main_dpr` a, `prj_state` b, `prj_district` c, `prj_block` d, `prj_gpanchayat` e, `prj_village` f, `mstr_emp` g WHERE a.`sid`= b.`id` AND a.`did`= c.`id` AND a.`bid`= d.`id` AND a.`gid`= e.`id` AND a.`vid`= f.`id` AND a.`created_by`= g.`id` AND a.`id`=".$id."");

        $fetch = mysqli_fetch_object($sql_fetch);
      ?>

      <div id="page-wrapper">
        <div class="row">
          <div class="col-lg-12">
            <div class="col-lg-12">
              <h3 class="page-header" style="font-weight: bolder; color: #900c09; text-transform: uppercase; text-align: center;">DPR BY <?php echo $fetch->fullname; ?> (<?php echo date("Y-m-d", strtotime($fetch->created_on)); ?>)</h3>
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

          <fieldset>
            <legend><h5><b style="color: #148c98; margin-left: 10px;">Details:</b></h5></legend>
            <div class="col-lg-12">
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="State">State: </label>
                  <?php echo $fetch->sname; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="District">District: </label>
                  <?php echo $fetch->distname; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="Block">Block: </label>
                  <?php echo $fetch->blockname; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="GramPanchayat">Gram Panchayat: </label>
                  <?php echo $fetch->gpname; ?>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="Village">Village: </label>
                  <?php echo $fetch->villagename; ?>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="form-group">
                  <label for="Work">Work Details: </label>
                  <?php echo $fetch->workdtls; ?>
                </div>
              </div>
            <?php
              if ($fetch->bfrwrkpic != '') {
            ?>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="BeforeWorkPic">Before Work Picture: </label><br />
                  <img src="images/dpr/<?php echo $fetch->bfrwrkpic; ?>" width="150px" height="150px">
                </div>
              </div>
            <?php } ?>
            <?php
              if ($fetch->aftrwrkpic != '') {
            ?>
              <div class="col-lg-6">
                <div class="form-group">
                  <label for="AfterWorkPic">After Work Picture: </label><br />
                  <img src="images/dpr/<?php echo $fetch->aftrwrkpic; ?>" width="150px" height="150px">
                </div>
              </div>
            <?php } ?>
            </div>
          </fieldset>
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
