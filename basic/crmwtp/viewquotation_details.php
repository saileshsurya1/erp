<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "View Quotation Details :"; } else { echo "Add Quotation  Details :" ;} ?> : Suryam Group</title>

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

        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
   

        <!-- DATETIMEPICKER CDNs -->

        <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

       <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

     

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">

        <!-- DATETIMEPICKER CDNs -->
    
        <link rel="shortcut icon" href="../images/favicon.png" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous">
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
<?php 
$id=$_GET['id'];
  $result = mysqli_query($con,"SELECT x.*,z.`fullname` FROM `crmwtp_quotation_list` x,`mstr_emp` z WHERE  x.`created_by`=z.`id` AND x.`status`='1'    AND x.`id`=".$id." ORDER BY x.`id` DESC ");
  $row=mysqli_fetch_object($result);
 ?>
  <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
			   <?php require_once('../header.php'); // include Header Portion ?>
               
			   <?php require_once('../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
				 <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View Quotation Details :"; } else { echo "Add Quotation Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="quotation_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			   
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>


                            <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3><u>Quotation</u></h3></span>
                              
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                              
                                </div>
                            </div>
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="enter_by">Enter By :</label>
                                      <?php echo $row->fullname; ?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="date">Date:</label>

                                       <?php echo $row->date; ?>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name:</label>
                                      <?php echo getCompanyName($con,$row->organisation_id); ?>
                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Company Address:</label>

                                        <?php echo getCompanyAddress($con,$row->company_address); ?>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">Quotation No: </label>
                                       <?php echo $row->quotation_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">QT Date: </label>
                                        <?php echo $row->quotation_date; ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name: </label>
                                     <?php  if($row->customer_type==1){ echo getCustomerName($con,$row->customer_id);}else{ echo $row->customer_name; } ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Customer Address: </label>
                                     <?php echo $row->address; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">GSTIN NO: </label>
                                     <?php echo $row->gstin_no; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Kind Attn Mr.: </label>
                                     <?php echo $row->contact_person; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Cell: </label>
                                     <?php echo $row->mobile; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Email: </label>
                                     <?php echo $row->email; ?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="form-group">
                                    <label for="customer_id">Enquiry Through: </label>
                                     <?php echo $row->enquiry_through; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Enquiry Date: </label>
                                     <?php echo $row->enquiry_date; ?>
                                    
                                </div>
                                 <!-- <div class="form-group">
                                    <label for="customer_id">Valid Upto: </label>
                                     <?php //echo $row->valid_upto; ?>
                                    
                                </div> -->

                                <div class="form-group">
                                    <label for="customer_id">Delivery Period: </label>
                                     <?php echo $row->delivery_periods; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Offer Validity: </label>
                                     <?php echo $row->offer_validity; ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Transportation: </label>
                                     <?php  if($row->transportation==1){ echo'FOR';}else{ echo 'Ex-Price';} ?>
                                    
                                </div>
                                <div class="form-group">
                                    <label for="customer_id">Distance: </label>
                                     <?php echo $row->distance; ?>
                                    
                                </div>
                            </div>
                            
                          </div>
                         
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                                <th>Material</th>
                                                <th>Specification</th>
                                                <th>HSN</th>
                                                <th>Quantity</th>
                                                <th>UOM</th>
                                                <th>Min Rate</th>
                                                <th>Rate</th>
                                                <th>GST</th>
                                                <th>GST Amount</th>
                                                <th>Total Amount</th>

                                            </tr> 

                                            

                                        </thead> 


                                         <tbody>
                                          <?php
                                          $total_igst = 0;
                                          $total_cgst = 0;
                                          $total_sgst = 0;
                                          $total_gst = 0;
                                          $total_amt = 0;
                                    $result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_quotation_items` x WHERE   x.`status`='1'  AND  x.`quote_id`=".$id." ORDER BY x.`id` ASC ");
                                             while($row2=mysqli_fetch_object($result2))
                                             {
                                           ?>
                                            <tr> 
                                                <th><?php echo  getMaterialName($con,$row2->material); ?></th>
                                                <th><?php echo  $row2->specification; ?></th>
                                                <th><?php echo  $row2->hsn_code; ?></th>
                                                <th><?php echo  $row2->qty; ?></th>
                                                <th><?php echo  $row2->uom; ?></th>
                                                <th><?php echo  $row2->min_rate; ?></th>
                                                <?php if($row2->rate>$row2->min_rate){ ?>
                                                <th><?php echo  $row2->rate; ?></th>
                                              <?php }else{ ?>
                                                <th style="background:red;color: white;"><?php echo  $row2->rate; ?></th>
                                              <?php } ?>

                                                <th><?php echo  $row2->gst_rate; ?></th>
                                                
                                                <th><?php echo  $row2->gst_amount; ?></th>
                                                <th><?php echo  $row2->total_amount; ?></th>

                                            </tr> 
                                         <?php 
                                             
                                              $total_gst+=$row2->gst_amount;
                                              $total_amt+=$row2->total_amount;
                                            
                                            } ?>
                                        
                                    
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                        <td></td>
                                        <td><?php echo $total_gst; ?></td>
                                        <td><?php echo $total_amt; ?></td>
                                     </tr>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div> 
                            
                            <div class="col-lg-12">
                             
                             <div class="col-lg-12">
                                <div class="form-group">
                                     <label for="pay_terms">TERMS & CONDITIONS </label>
                                   <p>Goods once sold will not be taken back</p>
                                   <p>Loading of materials is in our (seller) scope , however unloading is in the scope of buyer at their cost.</p>
                                   <p>Rates are  <?php  if($row->transportation==1){ echo'FOR at site';}else{ echo 'In Ex- Factory basis';} ?>, .</p>
                                   <p>Delivery will be within <?php echo $row->delivery_periods; ?> days from the confirmed techno-commercial purchase order and payment.</p>
                                    <p>In case any changes in the tax norm by Govt. then same will be recovered/paid from the buyer.</p>
                                    <p>Transit Insurance and transit damage in the scope of buyer. However in case of FOR , the transit damage is in the scope of seller.</p>
                                    <p>Third Party inspection/involvement charges will be extra if required.</p>
                                    <p>Prices are subjected to change without prior notice.</p>
                                    <p>Interest of 24%PA will be charged extra on due payment bills, if not paid on time.</p>
                                </div>
                            </div>
                            </div> 
                            
                            <div class="col-lg-12">
                              <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="pay_terms">PAY TERMS  </label>
                                    <?php
                                    $payterms=explode(',',$row->pay_terms);
                                    foreach ( $payterms as $key => $value) {
                                   
                                      $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_payment_terms` WHERE  `status`='1' and  id='$value'");
                                      while ($fthplc = mysqli_fetch_object($plcqr)) {
                                         $select='';
                                        
                                        echo '<p>'.$fthplc->payment_terms."</p>";
                                      }
                                     }
                                    ?>
                                </div>
                            </div>
                             
                            </div>
                           
                            <div class="col-lg-12">
                              <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="terms_conditions">OTHER TERMS & CONDITIONS  </label>
                                    <?php
                                    $other_terms=explode(',',$row->other_terms);
                                    foreach ( $other_terms as $key => $value) {
                                      $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_other_terms` WHERE  `status`='1' and  id='$value'");
                                      while ($fthplc = mysqli_fetch_object($plcqr)) {
                                         $select='';
                                        
                                        echo '<p>'.$fthplc->other_terms."</p>";
                                      }
                                    }
                                    ?>
                                </div>
                            </div>
                             
                            </div>
                          <div class="col-lg-12">
                            <div class="col-lg-12">
                              <div class="form-group">
                              <p>This offer is valid for <?php echo $row->offer_validity; ?> days only.</p>
                              </div>
                            </div>
                        </div>
                    
</fieldset>

                         
                           
                        
                        <div class="col-lg-12">
                                  <div class="col-lg-3">
                                      
                                  </div>
                                 
                              <?php
                               $empappID = array("1", "2","215","216","74","13","316","219","8","14","352","280","337","272","19","70","33","34","35");
                               $empappAdminID = array("1");
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                               if($row->quote_status==1){
                                if($row->approved_no==0){
                                ?>
                                
                                <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                          <a href="quotation_list.php?accpt_id=<?php echo $row->id?>"> <button type="button"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this quotation ?');">Accept</button></a>
                                         <a href="quotation_list.php?rejct_id=<?php echo $row->id?>">  <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this quotation ?');">Reject</button></a>
                                        
                                    </div>
                                </div>
                              <?php 
                              }
                          else if($row->approved_no==1 and in_array($_SESSION['ERP_SESS_ID'], $empappAdminID)){
                                ?>
                                
                                <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                          <a href="quotation_list.php?accpt_id=<?php echo $row->id?>"> <button type="button"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this quotation ?');">Accept</button></a>
                                         <a href="quotation_list.php?rejct_id=<?php echo $row->id?>">  <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this quotation ?');">Reject</button></a>
                                        
                                    </div>
                                </div>
                              <?php 
                              }
                            } else{
                              ?>
                              <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        <a href="download_quotation.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-info">DOWNLOAD</button></a> 
                                          <a href="sendquotation_mail.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-success">SEND MAIL</button></a>
                                        
                                    </div>
                                </div>
                           <?php } } ?>
                                  
                                  
                            </div>
                    </form>

    
      


					

				 <!-- //Body Ends Here -->    	
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); 
        function getMaterialName($con,$id)
        {

            $query = mysqli_query($con,"SELECT model_name  FROM crmwtp_product_details WHERE id='$id' order by id DESC limit 1;");

          $row = mysqli_fetch_object($query);
          return $row->model_name;

        }
        function getStateName($con,$stid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->sname;
          }
          function getCompanyName($con,$comid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$comid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->organisation;
          }
          function getCompanyAddress($con,$addrid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$addrid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->addrs_1.' ,'.$fthst->addrs_2.' ,'.$fthst->addrs_2;
          }
          function getCustomerName($con,$id)
          {

              $query = mysqli_query($con,"SELECT companynm  FROM fin_customers WHERE id='$id' order by id DESC limit 1;");

            $row = mysqli_fetch_object($query);
            return $row->companynm;

          }
        ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        
    </body>
</html>
