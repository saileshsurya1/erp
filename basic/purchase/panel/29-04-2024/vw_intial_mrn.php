<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View MRN Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">MRN DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
         
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
        <span style="float:right;">
       
        <a href="mngmrn.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</a>
        </span>     
<fieldset> 
                    <legend><h5><b>Basic:</b></h5></legend>
<?php
$id = $_GET['id'];

$mrn_qry = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`  FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND x.`id`=".$id);

$mrn_ftch = mysqli_fetch_object($mrn_qry);


 ?>
<div class="col-lg-12">
                  <!--<div class="col-lg-3">
              <div class="form-group">
                <label for="mrn_no">MRN No.</label>
                  <input type="text" name="mrn_no" id="mrn_no" placeholder="MRN No." autocomplete="off" readonly="" class="form-control" value="<?php echo $mrn_ftch->mrn_no; ?>">
              </div>
            </div>-->
                              <div class="col-lg-3">
              <div class="form-group">
                <label for="inv_no">Invoice No.</label>
                  <input type="text" name="inv_no" id="inv_no" placeholder="MRN No." autocomplete="off" readonly="" class="form-control" value="<?php echo $mrn_ftch->inv_no; ?>">
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label>Supplier Name</label>
                  <input type="text" name="supplier" readonly="" class="form-control" value="<?php echo $mrn_ftch->supplier_name; ?>">
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label for="inv_no">Godown Name</label>
                  <input type="text" name="godown" readonly="" class="form-control" value="<?php echo $mrn_ftch->inventory_name; ?>">
              </div>
            </div>
</div>
<div class="col-lg-12"> <b>Material Details:</b>

            <table class="table table-bordered table-hover">
                      <thead>
                        <tr>
                                <th>Sl. No.</th>
                                <th>Materials</th>
                                <th>UOM</th>
                                <th>Quantity Dispatched</th>
                              
                        </tr>
                      </thead>

                <?php

                $id = $_GET['id'];

                //$ftqry = mysqli_query($con,"SELECT z.*,a.`material_name` FROM `prj_mrn` x,`prj_dispatch` y,`prj_dispatch_material` z,`prj_material` a WHERE x.`inv_no` = y.`inv_no` AND y.`unique_id`=z.`unique_id` AND z.`trnst_matid` = a.`id` AND x.`id`=".$id);
				$ftqry = mysqli_query($con, "SELECT z.`modl_id`,z.`uom`,z.`ref_inv_no`,a.`material_name` FROM `prj_mrn` x,`prj_dispatch_initial_po_material` z, `prj_material` a,`prj_dispatch` y WHERE  x.`inv_no` = z.`ref_inv_no` AND x.`suplr_name_id` = y.`suplr_name_id` AND z.`modl_id`=a.`id` AND y.`unique_id`= z.`unique_id` AND y.`ordr_dte`= x.`ordr_dt`  AND z.`dispatched_qty` <> 0 AND x.`id`=".$id." GROUP BY z.`modl_id`"); 
                $i = 1;
while ($fetch= mysqli_fetch_object($ftqry)) {
	
	$inv_mtrl_qry=mysqli_query($con, "SELECT SUM(o.total) as k FROM (SELECT x.`dispatched_qty` AS total FROM `prj_dispatch_initial_po_material` x,`prj_dispatch` z WHERE x.`ref_inv_no` = '".$fetch->ref_inv_no."' AND z.`status`='1' AND x.`unique_id`= z.`unique_id` AND x.`ref_inv_no`= z.`inv_no` AND x.`modl_id` = ".$fetch->modl_id.") AS o") ;
	$disp_qty_qry = mysqli_fetch_object($inv_mtrl_qry);

                 ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><input type="hidden" name="mrn_matid[]" id="mrn_matid" value="<?php echo $fetch->modl_id; ?>"><?php echo $fetch->material_name; ?></td>
                                <td><input type="text" name="mrn_uom[]" id="mrn_uom" value="<?php echo $fetch->uom; ?>" class="form-control" readonly></td>
                                <td><input type="text" name="mrn_qty_disp[]" id="mrn_qty_disp" value="<?php echo $disp_qty_qry->k; ?>" class="form-control" readonly></td>
                      
                              
                    </tbody>

      <?php $i++ ; }?>                 
                    
                    </table>

</div>

                      
                </fieldset>
                
<br><br>
        <!-- </div> -->
                            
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
