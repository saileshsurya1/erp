<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Stock Entry Details: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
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
              <?php require_once('../header.php'); // include Header Portion ?>
              <?php require_once('../menu.php'); // include Menu Portion ?>
            </nav>

            <div id="page-wrapper">
              <div class="row">
                <div class="col-lg-12">
                  <h5 class="page-header" style="color: brown;">STOCK ENTRY DETAILS</h5>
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
                    
                    <table class="table table-bordered table-hover" style="margin-top: 55px;">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Material Name</th>
                          <th>UOM</th>
                          <th>Inventory Name</th>
                          <th>Entry Date</th>
                          <th>Qty</th>
                          <th>Rate</th>
                          <th>GST</th>
                          <th>Amount</th>
                        </tr>
                      </thead>

                      <?php 
                        $gid = $_GET['id'];
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_material_inventory` x, `prj_material` y WHERE x.`id` = $gid AND x.`material_name` = y.`id` ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->uom; ?></td>
                                <td>
                                    <?php
                                      $qtn = mysqli_query($con,"SELECT x.*,y.`inventory_name` as invnm FROM `prj_mtrl_inv_dtls` x, `prj_inventory` y WHERE x.`unique_id` = '$fetchs->unique_id' AND x.`inventory_name` = y.`id` ");
                                      while($ftcn = mysqli_fetch_object($qtn)){
                                        $rqst_qty = $ftcn->invnm ;
                                        echo "<li>" .$rqst_qty. "</li>";
                                      }
                                    ?>
                                          
                                </td>
                                <td>
                                    <?php
                                      $qtn1 = mysqli_query($con,"SELECT x.*,y.`inventory_name` as invnm FROM `prj_mtrl_inv_dtls` x, `prj_inventory` y WHERE x.`unique_id` = '$fetchs->unique_id' AND x.`inventory_name` = y.`id` ");
                                      while($ftcn1 = mysqli_fetch_object($qtn1)){
                                        $rqst_dt = $ftcn1->entry_date ;
                                        echo "<li>" .$rqst_dt. "</li>";
                                      }
                                    ?>   
                                </td>
                                <td>
                                    <?php
                                      $qtn2 = mysqli_query($con,"SELECT x.*,y.`inventory_name` as invnm FROM `prj_mtrl_inv_dtls` x, `prj_inventory` y WHERE x.`unique_id` = '$fetchs->unique_id' AND x.`inventory_name` = y.`id` ");
                                      while($ftcn2 = mysqli_fetch_object($qtn2)){
                                        $rqst_qty = $ftcn2->quantity ;
                                        echo "<li>" .$rqst_qty. "</li>";
                                      }
                                    ?>  
                                </td>
                                <td>
                                    <?php
                                      $qtn2 = mysqli_query($con,"SELECT x.*,y.`inventory_name` as invnm FROM `prj_mtrl_inv_dtls` x, `prj_inventory` y WHERE x.`unique_id` = '$fetchs->unique_id' AND x.`inventory_name` = y.`id` ");
                                      while($ftcn2 = mysqli_fetch_object($qtn2)){
                                        $rqst_qty = $ftcn2->rate ;
                                        echo "<li>" .$rqst_qty. "</li>";
                                      }
                                    ?>       
                                </td>

                                <td>
                                    <?php
                                      $qtn2 = mysqli_query($con,"SELECT x.*,y.`inventory_name` as invnm FROM `prj_mtrl_inv_dtls` x, `prj_inventory` y WHERE x.`unique_id` = '$fetchs->unique_id' AND x.`inventory_name` = y.`id` ");
                                      while($ftcn2 = mysqli_fetch_object($qtn2)){
                                        $rqst_qty = $ftcn2->gst ;
                                        echo "<li>" .$rqst_qty." %". "</li>";
                                      }
                                    ?>  
                                </td>

                                <td>
                                    <?php
                                      $qtn2 = mysqli_query($con,"SELECT x.*,y.`inventory_name` as invnm FROM `prj_mtrl_inv_dtls` x, `prj_inventory` y WHERE x.`unique_id` = '$fetchs->unique_id' AND x.`inventory_name` = y.`id` ");
                                      while($ftcn2 = mysqli_fetch_object($qtn2)){
                                        $rqst_qty = $ftcn2->amnt ;
                                        echo "<li>" .$rqst_qty. "</li>";
                                      }
                                    ?> 
                                </td>
                              </tr>
                            </tbody>

                        <?php
                          $i++; 
                        } ?>

                    </table>
        </fieldset><br><br>

              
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
