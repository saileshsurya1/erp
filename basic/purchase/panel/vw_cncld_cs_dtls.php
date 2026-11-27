<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>View Quotation Details: Suryam Group</title>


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

<style>table > tbody > tr.no-border > td, table > tbody > tr.no-border > th { border:0}</style>

<script>
$(document).ready(function() { 
  startclock ();
})
</script>
    </head>
    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;"  >
               
         <?php require_once('../../header.php'); // include Header Portion ?>
               
         <?php require_once('../../menu.php'); // include Menu Portion ?>
              
            </nav>

            <div id="page-wrapper">
         <div class="row">
                    <div class="col-lg-12">
                        <h4 class="page-header">Quotatiton Details</h4>


<span style="float:right;">
    
    <a href="canceled_cs.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back</a>
    </span> 
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
  
                <!-- /.row -->
                <div class="row">
                <!-- Body Starts Here -->    
    
<?php



    if(isset($_GET['rfq_no'])) { 
$rfrnc_unq_id = $_GET['rfrnc_unq_id'];
      $rfq = $_GET['rfq_no'];
        $newpp = mysqli_query($con, "SELECT x.*,y.`pname` FROM `prj_cs_cncl_rfrnc` x,`prj_project` y,`prj_cs_quotation_rfrnc` z WHERE x.`rfq_no`=z.`rfq_no` AND x.`prjct_id` = y.`id` AND x.`rfq_no`='$rfq' AND x.`refrnc_unq_id`='$rfrnc_unq_id'");
        $fets = mysqli_fetch_object($newpp);
         
        }
?>

<fieldset>
        

        <!-- Nav tabs -->

        <div class="col-lg-12">
		<div class="col-lg-3">
            <label for="prj">Project Type: </label>
            <?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fets->rfq_no);

                  $rfqftch = mysqli_fetch_object($rfqqry);
				  $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                  $ptypeftch = mysqli_fetch_object($ptypeqry);
                  echo $ptypeftch->prj_type; ?></span> 
            
          </div>
          <div class="col-lg-4">
            <label for="prj">Project Name: </label>
            <span><?php echo $fets->pname; ?></span>
            <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets->prj_id; ?>">
          </div>

        </div>

        <div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">
          <div class="col-lg-3">
            <label for="req">Req No</label>
            <span><?php echo $fets->req_no; ?></span>
            <input type="hidden" name="req_no" id="req_no" value="<?php echo $fets->req_no; ?>">
          </div>
          <div class="col-lg-3">
            <label for="req">Req Date</label>
            <span><?php echo $fets->req_date; ?></span>
            <input type="hidden" name="req_date" id="req_date" value="<?php echo $fets->req_date; ?>">
          </div>
          <div class="col-lg-3">
            <label for="req">RFQ No</label>
            <span><?php echo $fets->rfq_no; ?></span>
             <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $fets->rfq_no; ?>">
          </div>
          <div class="col-lg-3">
            <label for="req">RFQ Date</label>
            <span><?php echo $fets->rfq_date; ?></span>
            <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets->rfq_date; ?>">
          </div>
        </div>  
<!--  <div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">

               <span style="float: right;">
                <a href="rfq_quote.php?rfq_no=<?php //echo $rfq; ?>" class="btn btn-xs btn-warning" target="blank
                  "><b style="color:black;">ADD SUPPLIER</b></a>
            </span>
</div> -->

                            <table class="table table-bordered table-hover" style="margin-top: 20px;" >
                 
 
                            
                            <tbody>
                              <tr>

                                <td colspan="3"><b>Supplier Name</b></td>
                                                  <?php
                   
                    $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchmX = mysqli_fetch_object($new)){?>
                <td colspan="2"> <?php echo $fetchmX->supl_name; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                 

                              <tr><td colspan="3"><b>Mail ID</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> <?php echo $fetchml->supl_mail; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                                            <tr><td colspan="3"><b>Address</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> <?php echo $fetchml->supl_address; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                              <tr><td colspan="3"><b>Contact No</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> <?php echo $fetchml->supl_contact; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                              <tr><td colspan="3"><b>Quote No</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> <?php echo $fetchml->quote_no; ?></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                     <tr class="no-border">

                             
        <th style="
    width: 500px;
">Mat name</th>
                <th style="
    width: 80px;
">Qnty</th>
                <th style="
    width: 80px;
">UOM</th>

               
				<?php    $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    //$fetchmX1 = mysqli_fetch_object($new);
                    while($fetchmX = mysqli_fetch_object($new)){ ?> 
                   
				
				<th style="width: 300px; border-left: 1px solid #ddd;">Rate</th>
                <th style="width: 300px;">Amount</th>
				<?php } ?>
        </tr>

        <?php  $new2 = mysqli_query($con, "SELECT z.`material_name`,z.`uom`,y.`qty`,y.`material_id` FROM `prj_material` z,`prj_rfq_rfrnc` x,`prj_item_req_all_rfrnc` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$rfq AND y.`material_id`=z.`id` AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new2)){  ?>

                      <tr class="no-border">

        <td><?php echo $fetchml->material_name?></td>
         <td><?php echo $fetchml->qty; ?></td>
        <td><?php echo $fetchml->uom; ?></td>


       
<?php    $new3 = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    //$fetchmX1 = mysqli_fetch_object($new);
                    while($fetchmX3 = mysqli_fetch_object($new3)){ ?>
                                                            
<?php 
                      $newPa = mysqli_query($con, "SELECT y.`material_name`,x.* FROM `prj_cs_quotation_material_rfrnc` x,`prj_material` y  WHERE x.`matid`=".$fetchml->material_id." AND x.`refrnc_unq_id`='$rfrnc_unq_id' AND x.`unique_id` =".$fetchmX3->unique_id);
                       // $k = 1;
					   $cnt = mysqli_affected_rows($con);
					   if($cnt > 0){
                       $fetchmPa = mysqli_fetch_object($newPa);?> 
                     
        <td style="border-left:1px solid #ddd;"><?php echo "<b>RS. </b>".$fetchmPa->rate ?></td>
        <td><?php echo "<b>RS. </b>".$fetchmPa->amount ?></td>
   
					   <?php } else {?>
					   <td style="border-left:1px solid #ddd;"></td>
        <td></td>
					   <?php }?>

                  
<?php } ?>

</tr> <?php } ?>
                                                        <tr><td colspan="3"><b>Transporter Details</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id'  ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> Transport Amount : Rs. <?php echo "<b>".$fetchml->transport_amount."</b>"; ?><br>
                  Transport GST : Rs. <?php echo "<b>".$fetchml->transport_gst_amount."</b>"; ?><br>
                  Transport Total : Rs. <?php echo "<b>".$fetchml->transport_total."</b>"; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                 <tr><td colspan="3"><b>Inspection Details</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id'");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> Inspection Amount : Rs. <?php echo "<b>".$fetchml->inspection_amount."</b>"; ?><br>
                  Inspection GST : Rs. <?php echo "<b>".$fetchml->inspection_gst_amount."</b>"; ?><br>
                  Inspection Total : Rs. <?php echo "<b>".$fetchml->inspection_total."</b>"; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                     <tr><td colspan="3"><b>Total Amount</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"> Sum Amount : Rs. <?php echo "<b>".$fetchml->total_sum_amount."</b>"; ?><br>
                  Total GST : Rs. <?php echo "<b>".$fetchml->total_sum_gst."</b>"; ?><br>
                  Total Amount : Rs. <?php echo "<b>".$fetchml->total_sum_all."</b>"; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                                                   <tr><td colspan="3"><b>Warranty</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"><?php echo $fetchml->warranty; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                              <tr><td colspan="3"><b>Delivery Schedule</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"><?php echo $fetchml->delivery_schedule; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>
                                                        <tr><td colspan="3"><b>Pay Terms</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation_rfrnc` WHERE  `rfq_no` = $rfq AND status='1' AND `refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"><!-- <?php //echo $fetchml->unique_id; ?>
 -->                  
                  <?php $nw_qry = mysqli_query($con,"SELECT * FROM `prj_cs_quotation_payterm_rfrnc` WHERE `refrnc_unq_id`='$rfrnc_unq_id' AND `unique_id`=".$fetchml->unique_id);
                  while($nw_ft= mysqli_fetch_object($nw_qry)) {?>

                    <?php echo "<li>".$nw_ft->pay_terms."</li>"; }?>
                </td>

                
                <?php  }?>
                                
       
                      
                              </tr>


                               <tr><td colspan="3"><b>Other Conditions</b></td>
                                                  <?php
                   
                 $new = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_rfrnc` x,`prj_cs_cncl_rfrnc` y WHERE x. `rfq_no` = $rfq AND x.`rfq_no` =y.`rfq_no` AND x.`status`='1' AND x.`refrnc_unq_id`='$rfrnc_unq_id' ");
                    while($fetchml = mysqli_fetch_object($new)){?>
                <td colspan="2"><?php echo $fetchml->other_terms; ?><br></td>

                
                <?php } ?>
                                
       
                      
                              </tr>


                            </tbody>

                    
                    </table>





          



    
 <table class="table table-bordered table-hover table-responsive" style="border: 2px solid grey;">
    

  
  <tr style="background-color:#a2fc8b;">
    <th>Sl. No</th>
     <th>Quote No.</th>
    <th>Status</th>
    <th>By</th>
    <th>Date</th>
    <th>Supplier</th>
    <th>Messgae</th>
     
    
  </tr>

<?php
 $sql_fetchm = mysqli_query($con,"SELECT *,y.`fullname`, z.`supl_name` FROM `prj_cs_cncl_msg_rfrnc` x,`mstr_emp` y, z.`supl_name` WHERE x.`prsn_id`=y.`id` AND x.`rfq_no`='$rfq' AND z.`quote_no` = x.`quote_no` AND x.`refrnc_unq_id`='$rfrnc_unq_id'");

    $j = 1;
  while($show = mysqli_fetch_object($sql_fetchm)){
 ?>

  <tr>
    <td><?php echo $j; ?></td>
    <td><?php echo $show->quote_no; ?></td>
    <td><?php   

    if($show->cs_status == '1'){

      echo 'INITIATED';

    }
    else if($show->cs_status == '2'){
      echo 'CHECKED';
    }
    else if($show->cs_status == '3'){
      echo 'PASSED';
    }
    else{
      echo 'APPROVED';
    }?>
      
    </td>
    <td><?php echo $show->fullname; ?></td>
    <td><?php echo $show->status_dt; ?></td>
    <td><?php echo $show->supl_name; ?></td>
    <td><?php echo $show->dtls_msg; ?></td>
  </tr>


    <?php $j++; } ?>
</table>
   <!-- </div> -->
</fieldset> 
              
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