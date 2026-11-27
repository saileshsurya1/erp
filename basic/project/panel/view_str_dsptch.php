<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Store to Site Dispatch Details: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
<!--Clock-->
<script src="../../js/clock.js" type="text/javascript"></script>
<!--//Clock-->
<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<style>
  #disp th{
    text-align: center;
  }
</style>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">   
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h5 class="page-header" style="color: brown;">STORE TO SITE DISPATCH DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                 
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span><br><br>
        <fieldset>
                    <legend><h5><b>Material Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Site Name</th>
                          <th>Billing Milestone</th>
                          <th>Material Name</th>
                          <th>No of Sites</th>
                          <th>Material Reqd. at Site</th>
                          <th>Material Transferred</th>
                          <th>Quantity Dispatched</th>
                          <th>Dispatched Location</th>
                          <th>Material Rcvd at Site</th>
                          <th>Material Used at Site</th>
                          <th>Pending</th>
                        </tr>
                      </thead>

                      <?php 
                        $id=$_GET['id'];

                        $sql_fetch = mysqli_query($con,"SELECT b.*,z.`type_of_work`,y.`material_name` FROM `prj_store_site_dsptch_main` x, `prj_store_site_dsptch` b, `prj_manpower_tow` z, `prj_material` y WHERE x.`id` = '$id' AND x.`unique_id` = b.`unique_id` AND b.`bm` = z.`id` AND b.`matid` = y.`id` ");
                        $i = 1;
                        while($fetchs = mysqli_fetch_object($sql_fetch)){
                      ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->site_name; ?></td>
                                <td><?php echo $fetchs->type_of_work; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->no_site. " Nos"; ?></td>
                                <td><?php echo $fetchs->mtrl_reqd_site." Nos"; ?></td>
                                <td><?php echo $fetchs->mtrl_trns_site." Nos"; ?></td>
                                <td><?php echo $fetchs->mat_qty." Nos"; ?></td>
                                <td><?php echo $fetchs->dsptch_loc; ?></td>
                                <td><?php echo $fetchs->mtrl_rcvd." Nos"; ?></td>
                                <td><?php echo $fetchs->mtrl_used." Nos"; ?></td>
                                <td><?php echo $fetchs->pndng_mtrl." Nos"; ?></td>
                              </tr>
                            </tbody>

                            <tr>
                
              </tr>

                        <?php
                          $i++; 
                          } ?>
                    
                    </table>
        </fieldset>

              
         <!-- //Body Ends Here -->      
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
