<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Material Transfer Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">MATERIAL TRANSFER DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
             
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
    <span style="float:right;">
      <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
    </span>   
          
        <fieldset>
                    <legend><h5><b>Material Transfer Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>Stock</th>
                            <th>Issued Qty</th>
                            <th>Balance Qty</th>
                        </tr>
                      </thead>

                      <?php 
                        $gid = $_GET['id'];
                        $sql_fetchs = mysqli_query($con,"SELECT y.*, z.`material_name` FROM `prj_material_trnsfr` x, `prj_mtrl_trns_dtls` y, `prj_material` z WHERE x.`id` = $gid AND x.`unique_id` = y.`unique_id` AND y.`mat_id` = z.`id` ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->stock; ?></td>
                                <td><?php echo $fetchs->issued_qty; ?></td>
                                <td><?php echo $fetchs->blnc_qty; ?></td>
                              </tr>
                            </tbody>

                        <?php
                          $i++; 
                          } ?>

                    </table>

                    <legend><h5><b>Material Transfer Receive Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp1">
                            <th>Sl. No</th>
                            <th>Material Name</th>
                            <th>Issued Qty</th>
                            <th>Received Qty</th>
                            <th>Short/Exc Qty</th>
                            <th>BMS</th>
                        </tr>
                      </thead>

                      <?php 
                        $gid = $_GET['id'];
                        $sql_fetchs1 = mysqli_query($con,"SELECT y.`sub_bms`, z.`material_name`, x.* FROM `prj_mtrl_trns_rcv` x , `prj_material` z, `prj_sub_bms` y WHERE x.`tnsfr_match_id` = $gid AND x.`mat_id` = z.`id` AND x.`bms_rcv` = y.`id` ");

                        $it = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs1 = mysqli_fetch_object($sql_fetchs1)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $it; ?></td>
                                <td><?php echo $fetchs1->material_name; ?></td>
                                <td><?php echo $fetchs1->issued_qty; ?></td>
                                <td><?php echo $fetchs1->rcvd_qty; ?></td>
                                <td><?php echo $fetchs1->short_qty; ?></td>
                                <td><?php echo $fetchs1->sub_bms; ?></td>
                              </tr>
                            </tbody>

                        <?php
                          $it++; 
                          } ?>

                    </table>
        </fieldset><br><br>

              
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
