<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Material Receive Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">MATERIAL RECEIVE DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
       $sql_fetch = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_material_receive` x , `prj_project` y WHERE x.id = $id AND x.project_id = y.id AND x.status='1' ");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		<button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
		</span>	 	
				<fieldset>
                    <legend>
                      <h5>
                        <b>Material Receive info:-</b>
                      </h5><br>
                    </legend>	
				        <div class="container">
                              <div class="col-lg-12">
                                <div class="col-lg-3">              
                                    <div class="form-group">
                                        <label for="pono">PO No: </label>
                                           <?php echo $fetch->po_no; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                  <div class="form-group">
                                      <label for="project_name">Project Name: </label>
                                      <b><?php echo $fetch->pname; ?></b>
                                  </div>
                                </div>            
                              </div>
				</fieldset><br>
				
				<fieldset>
                    <legend><h5><b>Material Receive Details:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                          <th>Sl. No</th>
                          <th>Items</th>
                          <th>Dispatch Qty</th>
                          <th>Receive Qty</th>
                          <th>Difference</th>
                          <th>Reason</th>
                          <th>Quality Issue</th>
                          <th>Delivery Time</th>
                          <th>Warranty Doc</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT * FROM `prj_material_receive_details`  WHERE `unique_id` ='$fetch->unique_id' AND `status`='1' ");

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->item; ?></td>
                                <td><?php echo $fetchs->disp_qty." Nos"; ?></td>
                                <td><?php echo $fetchs->rcv_qty." Nos"; ?></td>
                                <td><?php echo $fetchs->diff." Nos"; ?></td>
                                <td><?php echo $fetchs->reason; ?></td>
                                <td><?php echo $fetchs->quality; ?></td>
                                <td><?php echo $fetchs->delivery; ?></td>
                                <td><a href="downloadwrty.php?id=<?php echo $fetchs->id; ?>&&download_file=<?php echo $fetchs->warranty_doc; ?>"><?php echo $fetchs->warranty_doc; ?></a></td>
                              </tr>
                            </tbody>

                            <tr>
                <!-- <td colspan='6'>
                  <div id="collapse1-<?php echo $i;?>" class="panel-collapse collapse"><br>
                      <div class="col-lg-6">
                        <p><b>Vehicle No: </b> <?php echo $fetchs->vehicleno;?></p>
                        <p><b>Driver Name: </b> <?php echo $fetchs->driver_name; ?></p>
                        <p><b>DL No: </b> <?php echo $fetchs->dl_no; ?></p>
                        <p><b>Validity: </b> <?php echo $fetchs->validity ." Days"; ?></p>
                        <p><b>Vehicle Insurance: </b> <?php echo $fetchs->veh_ins; ?></p>
                      </div>
                      <div class="col-lg-6">
                        <p><b>Permit: </b> <?php echo $fetchs->permit; ?></p>
                        <p><b>Transport: </b> <?php echo $fetchs->transport; ?></p>
                        <p><b>Route: </b> <?php echo $fetchs->route; ?></p>
                        <p><b>Distance: </b> <?php echo $fetchs->distance. " Kms"; ?></p>
                      </div>
                  </div>
                </td> -->
              </tr>

                        <?php
                          $i++; 
                          } ?>
                    
                    </table>
				</fieldset><br><br>
        </div>
							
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
