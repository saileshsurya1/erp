<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "Challan Details :"; } else { echo "Add Challan Details :" ;} ?> : Suryam Group</title>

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
  $result = mysqli_query($con,"SELECT x.*,d.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,s.`subtypenm`,l.`so_no` as do_no,l.`so_date` as do_date,f.`factory_incharge` FROM `crmwtp_po_details` x,`mstr_emp` z,fin_customers c, fin_grouping_subtype s,crmwtp_dispatch_details d,crmwtp_solist l, crmwtp_factory f WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND s.`id`=x.`subtype` AND x.`ref_id`=d.`so_no` AND l.`po_no`=x.`po_no` AND f.`id`=l.`factory` AND d.`id`=".$id." ORDER BY x.`id` DESC ");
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View Challan Details :"; } else { echo "Add Challan Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="dispatch_details.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
                         </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
			           
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->  <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                        <fieldset><legend><h5><b>Basic:</b></h5></legend>

                           <?php if($row->organisation=='1'){ $logo='surya_internationa_logo.png';}else{ $logo='surya_industry_logo.png';}?>
                            <div class="col-lg-12">
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <!-- <img src="images/<?php echo $logo;?>" width="170px"> -->
                                </div>
                            </div>
                            <div class="col-lg-8 pull-left">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3><?php if($row->challan_status==0){ ?>CHALLAN <?php } else if($row->challan_status==1){ ?>TAX  INVOICE <?php } ?></h3></span>
                                    <span style="text-align:center;color:#2e5f77;"><h5><?php echo getCompanyName($con,$row->organisation); ?></h5></span>
                                     <span style="text-align:center;color:#2e5f77;"><h6><?php echo getCompanyAddress($con,$row->company_address); ?></h6></span>
                              
                                </div>
                            </div>
                            <div class="col-lg-2">&nbsp;</div>
                            
                          </div>
                           
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cmpny_nme">Company Name:</label>
                                      <?php echo getCompanyName($con,$row->organisation); ?>
                                    
                                </div>
                            </div>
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
                                    <label for="pi_no">PI No</label>
                                       <?php echo $row->pi_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="pi_date">PI Date</label>
                                        <?php echo $row->pi_date; ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">Transporter:</label>
                                          <?php echo $row->transporter; ?>
                                       


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="lr_no">LR No</label>
                                       <?php echo $row->lr_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="vehicle_no">Vehicle no</label>
                                      <?php echo $row->vehicle_no; ?>
                                         

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                          <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="mode">Mode:</label>
                                        <?php echo $row->mode; ?>
                                      


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="driver_name">Driver Name</label>
                                        <?php echo $row->driver_name; ?>
                                      

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="driver_no">Driver No</label>
                                          <?php echo $row->driver_contno; ?>,<?php echo $row->driver_altno; ?>
                                        

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                           <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="compny_addrss">GSTIN:</label>

                                        <?php echo getCompanyGstin($con,$row->company_address); ?>
                                        <br>
                                         <label for="compny_addrss">Contact No:</label>

                                        <?php //echo $row->contact; ?><br>
                                         <label for="compny_addrss">Email:</label>

                                        <?php //echo $row->uemail; ?>


                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_no">Customer PO </label>
                                       <?php echo $row->po_no; ?><br>
                                        <label for="po_no">DO No </label>
                                       <?php echo $row->do_no; ?>
                                      <?php if($row->challan_status==1){ ?> 
                                       <br>
                                        <label for="po_no">Challan No </label>
                                       <?php echo $row->challan_no; ?>
                                     <?php } ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">PO Date</label>
                                        <?php echo $row->po_date; ?><br>
                                         <label for="po_date">DO Date</label>
                                        <?php echo $row->do_date; ?>
                                        <?php if($row->challan_status==1){ ?> 
                                       <br>
                                        <label for="po_no">Challan Date </label>
                                       <?php echo $row->challan_date; ?>
                                     <?php } ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                           
                           
                          <div class="col-lg-12">
                             <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">SO NO:</label>
                                      <?php echo $row->ref_id; ?>
                                    
                                </div>
                            </div>
                            <?php if($row->challan_status==0){ ?>
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">Challan No</label>
                                      <?php echo $row->challan_no; ?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Challan Date</label>
                                     <?php echo $row->challan_date; ?>
                                    
                                </div>
                            </div>
                            <?php }
                            else if($row->challan_status==1){ ?> 
                               <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">Invoice No</label>
                                      <?php echo $row->invoice_no; ?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Invoice Date</label>
                                     <?php echo $row->invoice_date; ?>
                                    
                                </div>
                            </div>
                            <?php } ?>
                          </div>
                          <?php 
                          $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$row->customer);

                            $fetch = mysqli_fetch_object($sql_fetch);

                            
                           ?>
                         
                            <div class="col-lg-12" id="add_resp">
                             
                                <div class="form-group">

                                    <div class="col-lg-12">
                                        <div class="col-lg-6">
                                          <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>
                                         <div class="row">
                                            <div class="col-lg-3">
                                              <label>Customer Name: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->companynm; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Country: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->bilcntry; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Address: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->biladd; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>City: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->bilcity; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>State: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo getStateName($con,$fetch->bilstate); ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Zip Code: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->bilzip; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Phone: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->bilphone; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Fax: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->bilfax; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Contact Person: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->prmcontnm; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>GSTIN: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->gstin; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Cell: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->mobileno; ?>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="col-lg-6">
                                          <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Customer Name: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->companynm; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Country: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $row->shipping_country; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Address: </label>
                                            </div>
                                            <div class="col-lg-9">
                                             <?php echo $row->shipping_address; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>City: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $row->shipping_city; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>State: </label>
                                            </div>
                                            <div class="col-lg-9">
                                           <?php echo getStateName($con,$row->shipping_state); ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Zip Code: </label>
                                            </div>
                                            <div class="col-lg-9">
                                             <?php echo $row->shipping_pin; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Phone: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $row->shipping_phone; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Fax: </label>
                                            </div>
                                            <div class="col-lg-9">
                                            <?php echo $row->shipping_fax; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Contact Person: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $row->shipping_contperson; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>GSTIN: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->gstin; ?>
                                            </div>
                                          </div>
                                          <div class="row">
                                            <div class="col-lg-3">
                                              <label>Cell: </label>
                                            </div>
                                            <div class="col-lg-9">
                                              <?php echo $fetch->mobileno; ?>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                </div>
                            </div>
                            <div class="col-lg-12">

                                 <div class="table-responsive">
                                    <table class="table table-bordered" >
                                      <thead> 

                                            <tr> 
                                                <th>Material</th>
                                                <th>HSN</th>
                                                <th>Quantity</th>
                                                 <th>UOM</th>
                                                <th>Rate</th>
                                                <th>Basic</th>
                                                <th>GST</th>
                                                <th>IGST</th>
                                                <th>CGST</th>
                                                <th>SGST</th>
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
                                          $total_basic = 0;
                                    $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `crmwtp_po_items` x,crmwtp_dispatch_items y ,crmwtp_po_details z WHERE   x.`status`='1'  AND z.`id`=x.`po_id` AND  z.`ref_id`=y.`so_no`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$id' ORDER BY x.`id` ASC ");
                                             while($row2=mysqli_fetch_object($result2))
                                             {
                                                $amount=$row2->dispatch_qty*$row2->rate;
                                                $igst=($amount*$row2->igst)/100;
                                                $cgst=($amount*$row2->cgst)/100;
                                                $sgst=($amount*$row2->sgst)/100;
                                                $tot_gst=$igst+$cgst+$sgst;
                                                $tot_amount=$amount+$tot_gst;
                                           ?>
                                            <tr> 
                                                <th><?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></th>
                                                <th><?php echo  $row2->hsn; ?></th>
                                                <th><?php echo  $row2->dispatch_qty; ?></th>
                                                <th><?php echo  $row2->uom; ?></th>
                                                <th style="text-align: right;"><?php echo  $row2->rate; ?></th>
                                                <th style="text-align: right;"><?php echo  $bastic_total=$row2->rate*$row2->dispatch_qty; ?></th>
                                                <th ><?php echo  ($row2->igst)?$row2->igst:$row2->cgst*2; ?> %</th>
                                                <th style="text-align: right;"><?php echo  number_format($igst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($cgst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($sgst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($tot_gst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($tot_amount,2); ?></th>

                                            </tr> 
                                         <?php 
                                              $total_basic+=$bastic_total;
                                              $total_igst+=$igst;
                                              $total_cgst+=$cgst;
                                              $total_sgst+=$sgst;
                                              $total_gst+=$tot_gst;
                                              $total_amt+=$tot_amount;
                                            
                                            } 
                                            //$total_amt='681.00';
                                            ?>
                                             <?php
                                    $result2 = mysqli_query($con,"SELECT y.*,z.subtypenm FROM crmwtp_dispatch_otheritems y ,fin_grouping_subtype z WHERE    y.`material_id`=z.`id` AND y.`dispatch_id`='$id' ORDER BY y.`id` ASC ");
                                    
                                             while($row2=mysqli_fetch_object($result2))
                                             {
                                                $amount=$row2->qty*$row2->rate;
                                                $igst=($amount*$row2->igst)/100;
                                                $cgst=($amount*$row2->cgst)/100;
                                                $sgst=($amount*$row2->sgst)/100;
                                                $tot_gst=$igst+$cgst+$sgst;
                                                $tot_amount=$amount+$tot_gst;
                                           ?>
                                            <tr> 
                                                <th><?php  echo $row2->subtypenm; ?></th>
                                                <th><?php echo  $row2->hsn; ?></th>
                                                <th><?php echo  $row2->qty; ?></th>
                                                <th><?php echo  $row2->uom; ?></th>
                                                <th style="text-align: right;"><?php echo  $row2->rate; ?></th>
                                                <th style="text-align: right;"><?php echo  $bastic_total=$row2->amount; ?></th>
                                                <th ><?php echo  ($row2->igst)?$row2->igst:$row2->cgst*2; ?> %</th>
                                                <th style="text-align: right;"><?php echo  number_format($igst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($cgst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($sgst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($tot_gst,2); ?></th>
                                                <th style="text-align: right;"><?php echo  number_format($tot_amount,2); ?></th>

                                            </tr> 
                                         <?php 
                                              $total_basic+=$bastic_total;
                                              $total_igst+=$igst;
                                              $total_cgst+=$cgst;
                                              $total_sgst+=$sgst;
                                              $total_gst+=$tot_gst;
                                              $total_amt+=$tot_amount;
                                            
                                            } 
                                            //$total_amt='681.00';
                                            ?>
                                        
                                     
                                     <tr>
                                        <td colspan="5" ><span style="float: right;">TOTAL</span>   </td>
                                        <td align="right">INR <?php echo number_format($total_basic,2); ?></td>
                                        <td align="right"></td>
                                        <td align="right">INR <?php echo number_format($total_igst,2); ?></td>
                                        <td align="right">INR <?php echo number_format($total_cgst,2); ?></td>
                                        <td align="right">INR <?php echo number_format($total_sgst,2); ?></td>
                                        <td align="right">INR <?php echo number_format($total_gst,2); ?></td>
                                        <td align="right">INR <?php echo number_format($total_amt,2); ?></td>
                                     </tr>
                                     <?php if($row->is_tcs==1){ ?>
                                      <tr>
                                        <td colspan="2" ><span style="float: right;">Tcs on sales @ <?php echo getSubgroupName($con,$row->tcs_id);?></span>   </td>
                                        <td colspan="9"><?php echo $row->tcs_per ?> % </td>
                                        <td align="right">INR <?php echo $row->tcs_amt ?> </td>
                                     </tr>
                                      <tr>
                                        <td colspan="2" ><span style="float: right;">Grand Total</span>   </td>
                                        <td colspan="9"></td>
                                        <td align="right">INR <?php echo $total_amt= $total_amt+$row->tcs_amt; ?></td>
                                     </tr>
                                   <?php } ?>
                                     <tr>
                                        <td colspan="2" ><span style="float: right;">AMOUNT IN WORDS</span>   </td>
                                        <td colspan="10"><?php echo $convert=getIndianCurrency($total_amt); ?></td>
                                     </tr>
                                      <tr>
                                          <td colspan="2" ><span style=" font-weight: 600;"> Company's Bank Details : </span>   </td>
                                          <td colspan="5"> </td>
                                          <td colspan="5" rowspan="5">  <img src="images/suryaupi.png"></td>
                                       </tr>
                                       <tr>
                                          <td colspan="2" ><span style=" font-weight: 600;"> Bank Name : </span>   </td>
                                          <td colspan="5">  </td>
                                       </tr>
                                       <tr>
                                          <td colspan="2" ><span style=" font-weight: 600;"> A/c No. : </span>   </td>
                                          <td colspan="5"></td>
                                       </tr>
                                       <tr>
                                          <td colspan="2" ><span style=" font-weight: 600;"> Branch  : </span>   </td>
                                          <td colspan="5"> </td>
                                       </tr>
                                       <tr>
                                          <td colspan="2" ><span style=" font-weight: 600;">IFS CODE : </span>   </td>
                                          <td colspan="5">  </td>
                                       </tr>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div>
                                  
                            
                            
                           
                            <div class="col-lg-12">
                             
                             <div class="col-lg-7">
                                <div class="form-group">
                                    <b>TERMS OF DELIVERY</b> <br>
                                  <?php //echo  $row->delivery_schedule; ?>
                                  <p>1. Payment should be made by crossed cheque, Demand Draft/RTGS/NEFT.          </p>
                                   <p>2. Goods once sold will not be taken back.          </p>
                                   <p>3. Our responsibility cases on delivery of materials to your Authorised  person or carrier          </p>
                                   <p>4. Interest @24% PA will be charged if not paid on due date.          </p>
                                   <p>5. Any dispute subject to the <b><?php echo getStateName($con,$row->shipping_state); ?></b> Jurisdiction only.  </p>
                                   <p>
                                              <b> Declaration</b> <br>      
                                      "We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.
                                      "
                                    </p>
                                    
                                </div>
                            </div>
                            <div class="col-lg-5"> 
                              <div class="form-group">
                                  <label for="customer_id">For <?php echo getCompanyName($con,$row->organisation); ?> </label>
                                         <div>
                                          <br><br><br><br>
                                           Authorised Signatory
                                         </div>
                              </div>
                              
                            </div>
                            </div>
                           
                    
</fieldset>
                <?php if($row->dispatch_status==3){ ?>
                          <div class="col-lg-12">
                                  <div class="col-lg-3">
                                      <div class="form-group">
                                      
                                          
                                          
                                      </div>
                                  </div>
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                      <label for="customer_id">&nbsp; </label>
                                        <a href="download_attachfie.php?id=<?php echo $id; ?>&download_file=<?php echo $row->invoice_attach;?>&str=invoice"><button  type="button" name="download" class="btn btn-info">DOWNLOAD INVOICE</button></a> 
                                         <a href="download_attachfie.php?id=<?php echo $id; ?>&download_file=<?php echo $row->waybill_attach;?>&str=waybill"><button  type="button" name="download" class="btn btn-info">DOWNLOAD WAYBILL</button></a>   
                                        
                                    </div>
                                </div>
                             
                                  
                                  
                            </div> 
                           <?php } ?>
                        
                        <div class="col-lg-12">
                                 
                                  <?php if($row->dispatch_status==1 ){ ?>
                                  <div class="col-lg-9">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        <a href="download_challan.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-info">DOWNLOAD CHALLAN</button></a> 
                                          <!-- <a href="sendproforma_mail.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-success">SEND MAIL</button></a> -->
                                        
                                    </div>
                                </div>
                              <?php }
                              else if($row->dispatch_status==3){
                               ?>
                               <div class="col-lg-9">
                                <div class="form-group" style="float: right;">
                                    <label for="customer_id">&nbsp; </label>
                                        <a href="download_invoice.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-success">DOWNLOAD INVOICE</button></a> 
                                </div>
                              </div>

                               <?php
                                }
                               else{
                               ?>
                               <div class="col-lg-9">
                                <div class="form-group" style="float: right;">
                                    
                                </div>
                              </div>

                               <?php
                                }
                                $empappfinID = array("1", "2","215","216","74","13","316","219","14","352");
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappfinID)) { 
                                if($row->dispatch_status==0){ ?>
                                
                                <div class="col-lg-3">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                           <?php if($row->dispatch_status==0 and $row->challan_status==0){ ?>
                                           <a href="edit_dispatch.php?id=<?php echo $row->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                         <?php } ?>
                                          <a href="dispatch_details.php?dipatch_apprv=<?php echo $row->id?>"> <button type="button"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this Dispatch ?');">Accept</button></a>
                                         <a href="dispatch_details.php?dispatch_cancel=<?php echo $row->id?>">  <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this Dispatch ?');">Reject</button></a>
                                        
                                    </div>
                                </div>
                              <?php } } ?>
                               <?php

                                $empappfacID = array("1", "2","215","216","74","316","219","352","351","13","14");
                                array_push($empappfacID, $row->factory_incharge);
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappfacID)) { 
                                if($row->dispatch_status==1){ ?>
                                
                                <div class="col-lg-3">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                          <?php if($row->dispatch_status==0 and $row->challan_status==0){ ?>
                                           <a href="edit_dispatch.php?id=<?php echo $row->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                         <?php } ?>
                                          <a href="dispatch_details.php?challan_apprv=<?php echo $row->id?>"> <button type="button"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this Challan ?');">Accept</button></a>
                                         <a href="dispatch_details.php?challan_cancel=<?php echo $row->id?>">  <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this Challan ?');">Reject</button></a>
                                        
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
        function getIndianCurrency($number) {
          $no = round($number);
          $decimal = round($number - ($no = floor($number)), 2) * 100;    
          $digits_length = strlen($no);    
          $i = 0;
          $str = array();
          $words = array(
              0 => '',
              1 => 'One',
              2 => 'Two',
              3 => 'Three',
              4 => 'Four',
              5 => 'Five',
              6 => 'Six',
              7 => 'Seven',
              8 => 'Eight',
              9 => 'Nine',
              10 => 'Ten',
              11 => 'Eleven',
              12 => 'Twelve',
              13 => 'Thirteen',
              14 => 'Fourteen',
              15 => 'Fifteen',
              16 => 'Sixteen',
              17 => 'Seventeen',
              18 => 'Eighteen',
              19 => 'Nineteen',
              20 => 'Twenty',
              30 => 'Thirty',
              40 => 'Forty',
              50 => 'Fifty',
              60 => 'Sixty',
              70 => 'Seventy',
              80 => 'Eighty',
              90 => 'Ninety');
          $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
          while ($i < $digits_length) {
              $divider = ($i == 2) ? 10 : 100;
              $number = floor($no % $divider);
              $no = floor($no / $divider);
              $i += $divider == 10 ? 1 : 2;
              if ($number) {
                  $plural = (($counter = count($str)) && $number > 9) ? '' : null;            
                  $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
              } else {
                  $str [] = null;
              }  
          }
          
          $Rupees = implode(' ', array_reverse($str));
          $paise = ($decimal) ? "And Paise " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])  : '';
          return ($Rupees ? 'Rupees ' . $Rupees : '') . $paise . " Only";
      }
        /*function getIndianCurrency($number){
              $words = array('0' => '', '1' => 'one', '2' => 'two',
              '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
              '7' => 'seven', '8' => 'eight', '9' => 'nine',
              '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
              '13' => 'thirteen', '14' => 'fourteen',
              '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
              '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
              '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
              '60' => 'sixty', '70' => 'seventy',
              '80' => 'eighty', '90' => 'ninety');
              $digits = array('', '', 'hundred', 'thousand', 'lakh', 'crore');
             
              $number = explode(".", $number);
              $result = array("","");
              $j =0;
              foreach($number as $val){
                  // loop each part of number, right and left of dot
                  for($i=0;$i<strlen($val);$i++){
                      // look at each part of the number separately  [1] [5] [4] [2]  and  [5] [8]
                      
                      $numberpart = str_pad($val[$i], strlen($val)-$i, "0", STR_PAD_RIGHT); // make 1 => 1000, 5 => 500, 4 => 40 etc.
                      if($numberpart < 20){
                          $numberpart = 1*substr($val, $i,2);
                          $i++;
                          $result[$j] .= $words[$numberpart] ." ";
                      }else{
                          //echo $numberpart . "<br>\n"; //debug
                          if($numberpart > 90){  // more than 90 and it needs a $digit.
                              $result[$j] .= $words[$val[$i]] . " " . $digits[strlen($numberpart)-1] . " "; 
                          }else if($numberpart != 0){ // don't print zero
                              $result[$j] .= $words[str_pad($val[$i], strlen($val)-$i, "0", STR_PAD_RIGHT)] ." ";
                          }
                      }
                  }
                  $j++;
              }
              if(trim($result[0]) != "")  $numbertoword= "Rupees ".$result[0]  ;
              if(trim($result[1]) != "") $numbertoword.= ($result[1])?" & ".$result[1] . "Paise":'';
             return  $numbertoword.= " Only";
          }*/
     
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
           function getCompanyGstin($con,$addrid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `pur_address` WHERE `id`='$addrid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->gst_no;
          }
           function getSubgroupName($con,$subid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$subid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->subtypenm;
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
