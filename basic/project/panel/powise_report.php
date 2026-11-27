<?php require_once('../../auth.php'); ?>
 <!-- ../authadmin.php Set This Page For Only Admin Accessible -->
<?php require_once('../../config.php'); ?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>PO Detail Status: Suryam Group</title>

        <!-- Bootstrap Core CSS -->
        <link href="../../css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../../css/metisMenu.min.css" rel="stylesheet">

        <!-- Timeline CSS -->
        <link href="../../css/timeline.css" rel="stylesheet">

        <!-- Morris Charts CSS -->
        <link href="../../css/morris.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->
    
     <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../../js/bootstrap.min.js"></script>
    
    <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>
        <!--//Clock-->

        <!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<!-- Custom CSS -->
        <link href="../../css/startmin.css" rel="stylesheet">
         <script>
          $(document).ready(function() {
            startclock ();
          })
        </script>

        <script>
          $(document).ready(function() {
            startclock ();
            $('#proid').DataTable();
          })
        </script>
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
                        <h4 class="page-header">PO Number wise Status</h4>

                        
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->       
          <div class="col-lg-12">
                <div class="panel panel-default">
                
                    <div class="panel-body">
                        <div class="table-responsive">
                            <span style="float:right;">
                            <?php 
                                $po = $_GET['po'];
                                $dte = $_GET['dt'];
                                $pid = $_GET['pid'];
                                $history = -1;
                            ?>
                        </span>
                  
                  <span style="float:right; padding-right:10px;">
            <a href="download_po_report.php?po=<?php echo $po;?>&dte=<?php echo $dte; ?>&pid=<?php echo $pid; ?>" class="btn btn-primary btn-xs" style="float: right; height:20px; margin-left: 10px; text-decoration:none;"><b>Download</b></a>
        </span>      
                <span style="float:right;">
          <button onClick='javascript:history.go(<?php echo $history; ?>)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
        </span> <br>
        
        <fieldset>
          <legend><h5><b>Material Details:-</b></h5></legend>
          <div style="text-align: center;">
            <div class="col-lg-12">
                <div class="col-lg-4">         
                    <div class="form-group">
                        <label for="jon">PO No.: </label>
                            <?php
                                echo $po;
                            ?>
                    </div>
                </div>
                <div class="col-lg-4">  
                    <div class="form-group">
                        <label for="valu">Date: </label>
                            <?php
                                echo $dte;
                            ?>
                    </div>
                </div>
                <div class="col-lg-4">  
                    <div class="form-group">
                        <label for="valu">Project: </label>
                            <?php 
                                $pid = $_GET['pid'];
                                $qry = mysqli_query($con, "SELECT pname FROM prj_project WHERE id=".$pid);
                                $obj = mysqli_fetch_object($qry);
                                echo $obj->pname;
                            ?>
                    </div>
                </div>
            </div>
        </fieldset>


                            <table class="table table-striped" id="proid">
                                <thead> 
                                  <tr> 
                                        <th>Sl. No</th>
                                        <th>Material</th>
                                        <th>UOM</th>
                                        <th>Qty</th>
                                        <?php 
                                            $myqry = mysqli_query($con, "SELECT DISTINCT x.created_on as cdt FROM prj_dispatch x, prj_dispatch_initial_pr_material y WHERE x.unique_id=y.unique_id AND y.ref_po_no='$po' GROUP BY cdt");

                                            $i = 1;
                                            while($myobj = mysqli_fetch_object($myqry)){
                                                
                                                    $date = $myobj->cdt;        
                                        ?>
                                        <th><?php echo "LOT ".$i." Tr. No. Dt.-".$date; ?></th>
                                        <?php $i++; } ?>
                                        <th>Total Disp</th>
                                        <th>Pending</th>
                                  </tr> 
                                </thead> 
                                <tbody>


<?php
    $ftqry = mysqli_query($con, "SELECT y.*, z.material_name as mat FROM prj_po_order x, prj_dispatch_initial_po_material y, prj_material z WHERE y.po_no='$po' AND x.po_no=y.po_no AND y.modl_id=z.id GROUP BY y.modl_id");

    $i=1;
    while ($ftobj=mysqli_fetch_object($ftqry)) {
?>
  <tr> 
    <td><?php echo $i; ?></td>
    <td><?php echo $ftobj->mat; ?></td>
    <td><?php if(isset($ftobj->uom)){ echo $ftobj->uom; }else{ echo 'NA'; } ?></td>
    <td><?php if(isset($ftobj->ordr_qty)) { echo $ftobj->ordr_qty; } else { echo 0; } ?></td>
    <?php

    $myqry1 = mysqli_query($con, "SELECT DISTINCT x.created_on as cdt FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE x.unique_id=y.unique_id AND y.po_no='$po' GROUP BY cdt");

    $j = 1;
    while($myobj1 = mysqli_fetch_object($myqry1)){


        $nwqry = mysqli_query($con, "SELECT y.`dispatched_qty` FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE x.unique_id=y.unique_id AND y.modl_id='$ftobj->modl_id' AND y.po_no='$po' AND x.created_on='$myobj1->cdt' ");

        $nwobj=mysqli_fetch_object($nwqry);
    ?>  

    <td>
        <?php if(isset($nwobj->dispatched_qty)) { echo $nwobj->dispatched_qty; } else { echo 0; } ?>
    </td>

    <?php $j++; } ?>

    <td>
        <?php 
            $ttl = mysqli_query($con,"SELECT SUM(y.`dispatched_qty`) as smqty FROM prj_dispatch x, prj_dispatch_initial_po_material y WHERE x.unique_id=y.unique_id AND y.modl_id='$ftobj->modl_id' AND y.po_no='$po'");
            $ft_tl = mysqli_fetch_object($ttl);
            if(isset($ft_tl->smqty)) { echo $ft_tl->smqty; } else { echo 0; }
        ?>
    </td>

    <td>
        <?php
            $res = $ftobj->ordr_qty-$ft_tl->smqty;
            echo $res;
        ?>
    </td>
  </tr>
<?php $i++; } ?>

                                        </tbody>
                                    </table>

                                </div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>      
         <!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <center> <?php require_once('../../footer.php'); ?> </center>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
