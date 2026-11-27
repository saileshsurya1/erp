<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php require_once "../../new_header.php"; ?>


       

        <title>View Dispatch Details: Suryam Group</title>

        


        
            <div id="page-wrapper">
            	 <section class="top_sec">
				 <div class="row">
				      <div class="col-lg-12">
				         <h5 class="alert-success fw-bolder p-3 text-center">DISPATCH DETAILS
				            <span class="pull-right">
				            	<a class="alert-success border-0" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
				            <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
				            </span>
				         </h5>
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
                   
		 	<div id="dispatchpdf">
				<fieldset>
                    <legend>
                      <h5><b>Dispatch Order info:-</b></h5>
                    </legend>	



                    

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
						    	  <?php echo date('d/m/Y', strtotime($fetres->invc_dte)); ?>
						    </div>
						</div>
<?php }?>
               </div>
               <div class="col-lg-12">
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Date">Transit Date :</label>
						    	<?php echo date('d/m/Y', strtotime($fetch->ordr_dte)); ?>
						    	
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
     					<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="No Of Bags">No Of Bags :</label>
						    	<?php echo $fetch->no_of_bags; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="No Of Bags">Organisation :</label>
						    	<?php echo $fetch->organisation; ?>
						    </div>
						</div>
						<div class="col-lg-4">
						    <div class="form-group">
						    	<label for="Dispatch Date">Godown Name :</label>
						    	  <?php echo $fetch->inventory_name; ?>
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
						    	  <?php echo date('d/m/Y', strtotime($fetch->dispatch_date)); ?>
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
						    	  <?php echo date('d/m/Y', strtotime($fetch->expctd_arrvl_date)); ?>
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
     					<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Transporter">Transporter :</label>
						    	<?php echo $fetch->transporter; ?>
						    </div>
						</div>
								<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Mode">Mode :</label>
						    	  <?php echo $fetch->trpt_mode; ?>
						    </div>
						</div>
						<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Vehicle">Vehicle :</label>
						    	<?php echo $fetch->vehicle; ?>
						    </div>
						</div>
								<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Consignment No.">Consignment No. :</label>
						    	  <?php echo $fetch->consgnmnt_no; ?>
						    </div>
						</div>

               </div>
               <div class="col-lg-12">
     					<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Dispatch From">Freight Amount :</label>
						    	Rs.<?php echo $fetch->freight_amnt; ?>
						    </div>
						</div>
						<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Dispatch Date">Freight Type :</label>
						    	  <?php echo $fetch->freight_type; ?>
						    </div>
						</div>
						<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Contact No">Advance Amount :</label>
						    	  Rs.<?php echo $fetch->advnce_amnt; ?>
						    </div>
						</div>
						<div class="col-lg-3">
						    <div class="form-group">
						    	<label for="Contact No">Final Amount :</label>
						    	  Rs.<?php echo $fetch->final_amnt; ?>
						    </div>
						</div>

               </div>
                    
				        
				</fieldset><br>
				
				<fieldset>
                    <legend><h5><b>Material Details info:-</b></h5></legend>
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered" width="100%" border="1" cellpadding="10" cellspacing="0">
                      <thead>
                        <tr class="bg-dark"> 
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
                  </div>
				</fieldset>
         </div> 
							
				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../../new_footer.php'); ?>
        <script type="text/javascript">
   $('#datapdfformat').click(function(){ 
            var divToPrint = document.getElementById("dispatchpdf");
            var content = '<html><head><title>Dispatch Order Info: Suryam Group</title></head><body><h1 style="text-align:center;">Dispatch Details</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        });

     

      </script>
        