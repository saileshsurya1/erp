<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
 ?>
<?php 
if(isset($_POST['convert_pi'])){
    $id = $_POST['id'];
    $chek = mysqli_query($con,"SELECT pi_no,organisation  FROM crmmed_po_details WHERE id='$id';");
    $chkrow = mysqli_fetch_object($chek);
    if($chkrow->pi_no=='')
    {
    $last_id_qry = mysqli_query($con,"SELECT pi_no  FROM crmmed_po_details where pi_no !='' order by id DESC limit 1;");
    $count = mysqli_num_rows($last_id_qry);

    if($count >= 1) {
    $get_last_id = mysqli_fetch_object($last_id_qry);

    $q_no = $get_last_id->pi_no; 

    $get_last = explode("/", $q_no);

    $inc_id= $get_last[3]+1;

    } 
    else {

    $inc_id= 1;

    }
                              
     if (date('m') > 3) 
      { $year = date('Y')."-".(date('y') +1); } 
    else { $year = (date('Y')-1)."-".date('y'); } 

    if($chkrow->organisation=='SURYA INDUSTRIES'){ $q_com='Si';}else{ $q_com='SI';}

      
    $apprv_id = $_SESSION['ERP_SESS_ID'];
    $transporter=mysqli_real_escape_string($con, $_POST['transporter']);
    $lr_no=mysqli_real_escape_string($con, $_POST['lr_no']);
    $vehicle_no=mysqli_real_escape_string($con, $_POST['vehicle_no']);
    $mode=mysqli_real_escape_string($con, $_POST['mode']);
    $driver_name=mysqli_real_escape_string($con, $_POST['driver_name']);
    $driver_no=mysqli_real_escape_string($con, $_POST['driver_no']);
    $pi_no=$ref_id=$q_com.'/'.$year.'/PI/'.$inc_id;
    $process_date = date('Y-m-d H:i:s');
    $date=date('Y-m-d');
    $del="UPDATE `crmmed_po_details` SET `processed_by`='$apprv_id',`transporter`='$transporter',`lr_no`='$lr_no',`vehicle_no`='$vehicle_no',`mode`='$mode',`driver_name`='$driver_name',`driver_contno`='$driver_no',`pi_no`='$pi_no',`pi_date`='$date',`process_date`='$process_date' WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
    if($delsql) { $msg="PI Generated  Successfully."; }
  }
  else{
  $msg="PI Already Generated Please choose another PO."; 

  }
}


 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title><?php if(isset($_GET['id'])) { echo "create Proforma invoice :"; } else { echo "Add PO Details :" ;} ?> : Suryam Group</title>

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
  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,s.`subtypenm` FROM `crmmed_po_details` x,`mstr_emp` z,fin_customers c, fin_grouping_subtype s WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND s.`id`=x.`subtype` AND x.`id`=".$id." ORDER BY x.`id` DESC ");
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
                        <h4 class="page-header"><?php if(isset($_GET['id'])) { echo "View PI Details :"; } else { echo "Add PI Details :" ;} ?> </h4>
                        <span style="font-size:10px; color: #c23611;">* Kindly don't refresh the page while Entering the Details.</span>
               <span style="float:right;">
                            <a href="pidetails_list.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</a>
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
                                    <!-- <img src="images/<?php //echo $logo;?>" width="170px"> -->
                                </div>
                            </div>
                            <div class="col-lg-8 pull-left">
                                <div class="form-group">

                                   <span style="text-align:center;color:#2e5f77;"><h3>PROFORMA INVOICE</h3></span>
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
                                          <?php echo $row->driver_contno; ?>
                                        

                                    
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
                                       <?php echo $row->po_no; ?>

                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="po_date">PO Date</label>
                                        <?php echo $row->po_date; ?>

                                    
                                </div>
                            </div>
                            
                            
                          </div>
                           <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">PAY TERMS  </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $row->pay_terms; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">DELIVERY SCHEDULE </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $row->delivery_schedule; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="customer_id">OTHER TERMS & CONDITIONS  </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $row->terms_conditions; ?>
                                    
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
                              <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="group_subtype">Sub Type</label>
                                      <?php echo $row->subtypenm; ?>
                                    
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="customer_id">Customer Name</label>
                                     <?php echo $row->companynm; ?>
                                    
                                </div>
                            </div>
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
                                    $result2 = mysqli_query($con,"SELECT x.* FROM `crmmed_po_items` x WHERE   x.`status`='1'  AND  x.`po_id`=".$id." ORDER BY x.`id` ASC ");
                                             while($row2=mysqli_fetch_object($result2))
                                             {
                                           ?>
                                            <tr> 
                                                <th><?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></th>
                                                
                                                <th><?php echo  $row2->hsn; ?></th>
                                                <th><?php echo  $row2->qty; ?></th>
                                                <th><?php echo  $row2->uom; ?></th>
                                                <th><?php echo  $row2->rate; ?></th>
                                                <th><?php echo  $row2->igst; ?></th>
                                                <th><?php echo  $row2->cgst; ?></th>
                                                <th><?php echo  $row2->sgst; ?></th>
                                                <th><?php echo  $row2->total_gst; ?></th>
                                                <th><?php echo  $row2->total_amt; ?></th>

                                            </tr> 
                                         <?php 
                                              $total_igst+=$row2->igst_amt;
                                              $total_cgst+=$row2->cgst_amt;
                                              $total_sgst+=$row2->sgst_amt;
                                              $total_gst+=$row2->total_gst;
                                              $total_amt+=$row2->total_amt;
                                            
                                            }
                                             ?>
                                        
                                     
                                     <tr>
                                        <td colspan="7" ><span style="float: right;">TOTAL</span>   </td>
                                        <td></td>
                                        <td><?php echo $total_gst; ?></td>
                                        <td><?php echo number_format($total_amt,2); ?></td>
                                     </tr>
                                     <tr>
                                        <td colspan="2" ><span style="float: right;">AMOUNT IN WORDS</span>   </td>
                                        <td colspan="8"><?php echo $convert=getIndianCurrency($total_amt); ?></td>
                                     </tr>

                                             </tbody>
                                            </table>

                                    </div>

                                  </div>
                                  
                            
                            <div class="col-lg-12">
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="customer_id">IGST  </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $total_igst; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="customer_id">CGST</label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $total_cgst; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="customer_id">SGST </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $total_sgst; ?>
                                    
                                </div>
                            </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="customer_id">TOTAL GST </label>
                                    
                                </div>
                            </div>
                             <div class="col-lg-9">
                                <div class="form-group">
                                  <?php echo  $total_gst; ?>
                                    
                                </div>
                            </div>
                            </div>
                    
</fieldset>

                         <div class="col-lg-12">
                                  <div class="col-lg-3">
                                      <div class="form-group">
                                      
                                          
                                          
                                      </div>
                                  </div>
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">For <?php echo getCompanyName($con,$row->organisation); ?> </label>
                                         <div>
                                          <br><br><br>
                                           Authorised Signatory
                                         </div>
                                        
                                    </div>
                                </div>
                             
                                  
                                  
                            </div>
                           
                        
                        <div class="col-lg-12">
                                  <div class="col-lg-3">
                                      <div class="form-group">
                                        <!--    <label for="customer_id">Attach PO  </label>
                                          <a href="upload/po_attachment/<?php echo  $row->attach_po; ?>">  <?php echo  $row->attach_po; ?></a> -->
                                          
                                          
                                      </div>
                                  </div>
                                  <?php if($row->pi_status==1){ ?>
                                  <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                        <a href="download_pi.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-info">DOWNLOAD</button></a> 
                                          <a href="sendproforma_mail.php?id=<?php echo $id;?>"><button  type="button" name="download" class="btn btn-success">SEND MAIL</button></a>
                                        
                                    </div>
                                </div>
                              <?php } ?>
                               <?php
                                $empappID = array("1", "2","215","216","74","13","316","219","352","280","337","272","19","70","33","34","35","14");
                            if (in_array($_SESSION['ERP_SESS_ID'], $empappID)) { 
                                if($row->pi_status==0){ ?>
                                
                                <div class="col-lg-8">
                                <div class="form-group" style="float: right;">
                                          <label for="customer_id">&nbsp; </label>
                                          <a href="pidetails_list.php?pi_apprv=<?php echo $row->id?>"> <button type="button"  class="btn btn-warning" onclick="return confirm('Are you sure to accept this SO ?');">Accept</button></a>
                                         <a href="pidetails_list.php?pi_cancel=<?php echo $row->id?>">  <button type="button"  class="btn btn-danger" onclick="return confirm('Are you sure to reject this SO ?');">Reject</button></a>
                                        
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

            $query = mysqli_query($con,"SELECT model_name  FROM crmmed_product_details WHERE id='$id' order by id DESC limit 1;");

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
        ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../js/startmin.js"></script>
        
    </body>
</html>
