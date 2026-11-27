<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Dispatch Details: Suryam Group</title>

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
                        <h5 class="page-header" style="color: brown;">DISPATCH DETAILS</h5>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
        <?php	
        $id=$_GET['id'];
       //$sql_fetch = mysqli_query($con,"SELECT x.*,y.`supplier_name`,z.`inventory_name` FROM `prj_dispatch` x,`prj_supplier` y,`prj_inventory` z WHERE x.`suplr_name_id`=y.`id` AND x.`godwn_id`=z.`id` AND x.`status`='1' AND x.`id`=".$id);
	   $sql_fetch = mysqli_query($con,"SELECT DISTINCT(x.unique_id),x.*,y.`supplier_name`,z.`inventory_name`,a.`organisation` FROM `prj_dispatch` x,`prj_supplier` y,`prj_inventory` z , `prj_organisation` a WHERE  x.`suplr_name_id`=y.`id` AND x.`godwn_id`=z.`id` AND x.`org_name_id`=a.`id` /*AND x.`status`='1'*/ AND x.`unique_id`=".$id." GROUP BY x.`unique_id`");
        $fetch = mysqli_fetch_object($sql_fetch);
        ?>			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here --> 
                   
		<span style="float:right;">
		
		<button onClick='javascript:location.href="view_dispatch.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
		</span>	 	
				<fieldset>
                    <legend>
                      <h5><b>Dispatch Order info:-</b></h5><br>
                    </legend>	



                    <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Date">Date :</label>
						    	<?php echo $fetch->ordr_dte; ?>
						    	
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Supplier Name">Supplier Name :</label>
						    	<?php echo $fetch->supplier_name; ?>
						    	
						    	  
						    </div>
						</div>
										<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Supplier Name">Project Name :</label>
						    	<?php if($fetch->prj_id == 0){ 
	echo 'Others';
 }else    {

$up_ft = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `id`='$fetch->prj_id' ");
							 $prj_up_ft = mysqli_fetch_object($up_ft); 
 echo $prj_up_ft->pname;
 } ?>
						    	
						    	  
						    </div>
						</div>

               </div>

                    <div class="col-lg-12">
					<?php $fetqry = mysqli_query($con,"SELECT x.* FROM `prj_dispatch` x WHERE  x.`status`='1' AND x.`unique_id`=".$id);
while($fetres = mysqli_fetch_object($fetqry)){	?>	


     					<div class="col-lg-4" style="clear: both;">
						    <div class="form-group">
						    	<label for="Invoice No.">Invoice No. :</label>
						    	<?php echo $fetres->inv_no; ?>
						    	
						    	
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Invoice Date">Invoice Date :</label>
						    	  <?php echo $fetres->invc_dte; ?>
						    </div>
						</div>
<?php }?>
               </div>
               <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="No Of Bags">No Of Bags :</label>
						    	<?php echo $fetch->no_of_bags; ?>
						    </div>
						</div>
				

               </div>
                <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Transporter">Transporter :</label>
						    	<?php echo $fetch->transporter; ?>
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Mode">Mode :</label>
						    	  <?php echo $fetch->trpt_mode; ?>
						    </div>
						</div>

               </div>
                               <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Vehicle">Vehicle :</label>
						    	<?php echo $fetch->vehicle; ?>
						    </div>
						</div>
								<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Consignment No.">Consignment No. :</label>
						    	  <?php echo $fetch->consgnmnt_no; ?>
						    </div>
						</div>

               </div>
               <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch From">Dispatch From :</label>
						    	<?php echo $fetch->dispatch_from; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch Date">Dispatch Date :</label>
						    	  <?php echo $fetch->dispatch_date; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Contact No">Contact No :</label>
						    	  <?php echo $fetch->dsptch_frm_cntct_no; ?>
						    </div>
						</div>

               </div>
                              <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch From">Dispatch To :</label>
						    	<?php echo $fetch->dispatch_to; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch Date">Expected Arrival Date :</label>
						    	  <?php echo $fetch->expctd_arrvl_date; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Contact No">Contact No :</label>
						    	  <?php echo $fetch->dsptch_to_cntct_no; ?>
						    </div>
						</div>

               </div>
               <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch From">Freight Amount :</label>
						    	Rs.<?php echo $fetch->freight_amnt; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch Date">Freight Type :</label>
						    	  <?php echo $fetch->freight_type; ?>
						    </div>
						</div>
						<div class="col-lg-2">
						    <div class="form-group">
						    	<label for="Contact No">Advance Amount :</label>
						    	  Rs.<?php echo $fetch->advnce_amnt; ?>
						    </div>
						</div>
						<div class="col-lg-2">
						    <div class="form-group">
						    	<label for="Contact No">Final Amount :</label>
						    	  Rs.<?php echo $fetch->final_amnt; ?>
						    </div>
						</div>

               </div>
                    <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch From">Arrival Date :</label>
						    	<?php echo $fetch->arrval_date; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch Date">Godown Name :</label>
						    	  <?php echo $fetch->inventory_name; ?>
						    </div>
						</div>
				

               </div>
				        
				</fieldset><br>
				
				<fieldset>
                    <legend><h5><b>Material Details info:-</b></h5></legend>

                    <table class="table table-bordered table-hover">
                      <thead>
                        <tr id="disp">
                                <th>Sl. No</th>
							    <th>Materials</th>
							    <th>UOM</th>
							    <th>Order Quantity</th>
							    <th>Dispatched Quantity</th>
                        </tr>
                      </thead>

                      <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_dispatch_material` x,`prj_material` y WHERE x.`trnst_matid`=y.`id` AND x.`unique_id`=".$fetch->unique_id);

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                            <tbody>
                              <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $fetchs->material_name; ?></td>
                                <td><?php echo $fetchs->trnst_uom; ?></td>
                                <td><?php echo $fetchs->trnst_ordr_qty; ?></td>
                                <td><?php echo $fetchs->trnst_dip_qty; ?></td>
                              </tr>
                            </tbody>

                        <?php
                          $i++; 
                          } ?>
                    
                    </table>
				</fieldset><br><br>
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
