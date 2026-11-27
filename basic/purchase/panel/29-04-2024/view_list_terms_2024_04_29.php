<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>



<!DOCTYPE html>

<html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

       



        <title>PO Terms Details: Suryam Group</title>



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

                        <h5 class="page-header" style="color: brown;">PO TERMS DETAILS</h5>

                    </div>

                    <!-- /.col-lg-12 -->

                </div>

        <?php 

          $id=$_GET['id'];

          $sql_fetch = mysqli_query($con,"SELECT x.`maker_id`, x.`currency`, x.`lc`,x.`lc_amnt`,x.`lc_days`,x.`chque_amnt`,x.`chque_days`,x.`crdt_amnt`,x.`crdt_days`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`,x.`dsptch_dt`,x.`rate_apprvl`,x.`othr_cndtn`,y.`pname`,DATE(x.rfq_date) as rfdt,a.`supplier_name`,a.`supplier_address`,a.`sup_tin_no`,a.`supplier_pan`,b.*, x.`stg1_approve`, x.`id` as POId, x.`stg2_approve`, x.`final_approve`, x.`recheck_flag`, b.`po_term_type`  FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b WHERE x.`quotn_id` = '$id' AND x.`quotn_id`=b.`quote_no` AND x.`prj_id` = y.`id` AND x.`supl_name`=a.`id`  ");

          $fetch = mysqli_fetch_object($sql_fetch);

          if( $fetch->currency == 'INR') { $currencycode = 'Rs.'; $currency = '';} 

          if( $fetch->currency == 'USD') { $currencycode = '$'; $currency = '(USD)';} 

          if( $fetch->currency == 'GBP') { $currencycode = '&pound;'; $currency = '(GBP)';}

          if( $fetch->currency == 'CNY') { $currencycode = '&yen;'; $currency = '(CNY)';} 

          if( $fetch->currency == 'EURO') { $currencycode = '&euro;'; $currency = '(EURO)';}           

         if( $fetch->currency == NULL) { $currencycode = 'Rs.'; $currency = '';} 

        ?>         

                <!-- /.row -->

                <div class="row">

                <!-- Body Starts Here --> 

                   

    <span style="float:right;">

    

    <a onclick="history.back()" class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</a>

    </span>   

        <fieldset>

                    <legend>

                      <h5>

                        <b>PO Terms Details:-</b>

                      </h5>

                    </legend> 

                

                              <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="pname">Project Name: </label>

                                           <?php echo $fetch->pname; ?>

                                    </div>

                                </div>

                                <!--<div class="col-lg-6">

                                  <div class="form-group">

                                      <label for="rfq_no">RFQ No: </label>

                                        <?php echo $fetch->rfq_no; ?>

                                  </div>

                                </div>-->



              

                              </div>



                              <div class="col-lg-12">

                                                                <!--<div class="col-lg-6">

                                  <div class="form-group">

                                      <label for="rfq_date">RFQ Date: </label>

                                        <?php echo $fetch->rfdt; ?>

                                  </div>

                                </div>-->

                                <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="supl_name">Supplier Name: </label>

                                      <?php echo $fetch->supplier_name; ?>

                                  </div>

                                </div> 

                                <div class="col-lg-12">              

                                  <div class="form-group">

                                    <label for="supl_name">Full Address: </label>

                                      <?php echo $fetch->supplier_address; ?>

                                  </div>

                                </div> 

                                <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="supl_name">Supplier GST No: </label>

                                      <?php echo $fetch->sup_tin_no; ?>

                                  </div>

                                </div> 

                                <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="supl_name">Supplier PAN: </label>

                                      <?php echo $fetch->supplier_pan; ?>

                                  </div>

                                </div>            

                              </div>



   

        </fieldset><br>

         <fieldset>

                    <legend><h5><b>Address Details:-</b></h5></legend>

                                  <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="pname">Billing Address: </label>

                                        <?php $id = $_GET['id'];

                                        $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname`,c.`organisation` FROM `pur_address` x,`prj_quotation` y,`prj_state` z,`prj_district` a,`pur_po_terms` b,`prj_organisation` c WHERE x.`id`= y.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id` AND b.`quotn_id` = y.`quote_no` AND b.`quotn_id`='$id'");

                                        $adftch = mysqli_fetch_object($adqry);?>

                                        <?php echo $adftch->organisation; ?><br>

                                           <?php echo $adftch->sname;?> , <?php echo $adftch->distname; ?><br>

                                           <?php echo $adftch->addrs_1; ?>,<?php echo $adftch->addrs_2; ?>,<?php echo $adftch->addrs_3; ?>,<?php echo $adftch->pin_code; ?><br>

                                          <b>GST No.</b><?php echo $adftch->gst_no; ?><br>

                                           

                                           

                                    </div>

                                </div>

                       

                                </div>

                                                               <div class="col-lg-12">

                                <div class="col-lg-6">              

                                    <div class="form-group">

                                        <label for="pname">Shipping Address: </label>

                                        <?php $id = $_GET['id'];

 $nw_org = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`=".$fetch->ship_org_id);

 $nw_org_ft = mysqli_fetch_object($nw_org);                                       

 $orgqry = mysqli_query($con,"SELECT y.* FROM `prj_state` y WHERE  y.`id`=".$fetch->ship_addrss_id);

                    $orgfch = mysqli_fetch_object($orgqry); echo $nw_org_ft->organisation; ?><br><?php echo $orgfch->sname; ?>,



                    <?php $dstqry = mysqli_query($con,"SELECT y.* FROM `prj_district` y WHERE  y.`id`=".$fetch->dist_id);



                    $dstfch = mysqli_fetch_object($dstqry); echo $dstfch->distname;?><br>



                    <?php  $adsqry = mysqli_query($con,"SELECT y.* FROM `pur_address` y WHERE  y.`id`=".$fetch->address);



                    $adsfch = mysqli_fetch_object($adsqry); echo $adsfch->addrs_1;  ?>,<?php echo $adsfch->addrs_2; ?>,<?php echo $adsfch->addrs_3; ?>,<?php echo $adsfch->pin_code; ?>

                    <br>

                                          <b>GST No.</b><?php echo $adsfch->gst_no; ?><br>





                                          

                                    </div>

                                </div>

                       

                                </div>



              

                                                                 <div class="col-lg-12">

                                <div class="col-lg-4">              

                                    <div class="form-group">

                                        <label for="pname">Responsible Person: </label>

                                           <?php $snqry =mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=".$fetch->rspn_prsn_id);



            $ftprsn_id = mysqli_fetch_object($snqry);

             echo $ftprsn_id->fullname; ?>

                                    </div>

                                </div>

                                <div class="col-lg-4">

                                  <div class="form-group">

                                      <label for="rfq_no">Contact No.: </label>

                                        <?php echo $fetch->rspnbl_cntct_no; ?>

                                  </div>

                                </div>

                                 <div class="col-lg-4">

                                  <div class="form-group">

                                      <label for="rfq_no">Alternate Contact No.: </label>

                                        <?php echo $fetch->rspnbl_cntct_altrnt; ?>

                                  </div>

                                </div>



              

                              </div>

                  </fieldset>

        

        <fieldset>

                    <legend><h5><b>Material Details:-</b></h5></legend>



                    <table class="table table-bordered table-hover">

                      <thead>

                        <tr id="disp">

                          <th>Sl. No</th>

                          <th>Material Name</th>

                          <th>Description</th>

                         <th>HSN</th>

                         <th>UOM</th>

                          

                          <th>Qty</th>

                          <th>Rate</th>

                          <th>GST</th>

                            <th>GST Amount</th>

    <th>Total Amount</th>

                        </tr>

                      </thead>



                      <?php 

                        

                        $qid = $_GET['id'];

                        $sql_fetchs = mysqli_query($con,"SELECT  x.`quotn_id`,y.`material_name`,b.* FROM `pur_po_terms` x, `prj_quotation` a, `prj_quotation_material` b, `prj_material` y WHERE x.`quotn_id` = $qid AND x.`quotn_id` =a.`quote_no` AND a.`unique_id` = b.`unique_id` AND b.`matid` = y.`id` AND b.`status`='1' ");



                        $i = 1;

                        // $fetchs = mysqli_fetch_object($sql_fetchs);



                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>

                            

                            <tbody>

                              <tr>

                                <td><?php echo $i; ?></td>

                              

                                <td><?php echo $fetchs->material_name; ?></td>

                                <td><?php echo $fetchs->description; ?></td>

                                <td><?php echo $fetchs->hsn_code; ?></td>

                                <td><?php echo $fetchs->uom; ?></td>

                                <td><?php echo $fetchs->qty. ' '. $fetchs->uom; ?></td>

                                <td><?php echo $currencycode. ' ' .$fetchs->rate. ' ' .$currency; ?></td>

                                <td><?php echo $fetchs->gst_rate." %"; ?></td>

                                 <td><?php echo $currencycode. ' ' .$fetchs->gst_amount. ' ' .$currency; ?></td>

                                <td><?php echo $currencycode. ' ' .round($fetchs->total_amount, 2). ' ' .$currency; ?></td>

                              </tr>

                            </tbody>







                        <?php

                          $i++; 

                          } ?>

                    

                    </table>

<div class="col-lg-12">

               <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="trnsprt">Transportation Amount: </label>

                                      <?php echo $currencycode. ' ' .$fetch->transport_total. ' ' .$currency; ?>

                                  </div>

                                </div>

                                          <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="trnsprt">Inspection Amount: </label>

                                      <?php echo $currencycode. ' ' .$fetch->inspection_total. ' ' .$currency; ?>

                                  </div>

                                </div>

                <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="trnsprt">TCS Amount: </label>

                                      <?php echo $currencycode. ' ' .$fetch->tcs_total. ' ' .$currency; ?>

                                  </div>

                                </div>

</div>

<div class="col-lg-12">

               <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="trnsprt">Total Amount: </label>

                                      <?php echo $currencycode. ' ' .$fetch->total_sum_amount. ' ' .$currency; ?>

                                  </div>

                                </div>

                                          <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="trnsprt">Total GST Amount: </label>

                                      <?php echo $currencycode. ' ' .$fetch->total_sum_gst. ' ' .$currency; ?>

                                  </div>

                                </div>

                                                  <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="trnsprt">Final Amount: </label>

                                      <?php echo $currencycode. ' ' .$fetch->total_sum_all. ' ' .$currency; ?>

                                  </div>

                                </div>

</div>





        </fieldset><br>





        <fieldset>

                    <legend>

                      <h5>

                        <b>Other Details:-</b>

                      </h5>

                    </legend> 

                

                              <div class="col-lg-12">

                     <!--            <div class="col-lg-3">              

                                    <div class="form-group">

                                        <label for="pay_terms">Pay Terms: </label>

                                           <?php //echo $fetch->pay_terms; ?>

                                    </div>

                                </div> -->

                                     <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">LC: </label>

                                        <?php echo $fetch->lc; ?>

                                  </div>

                                </div>

                                 <?php if( $fetch->lc == 'Yes') {?>



                                            <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">LC Amount: </label>

                                        <?php echo $currencycode. ' ' .$fetch->lc_amnt. ' ' .$currency; ?>

                                  </div>

                                </div>



                                               <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Days: </label>

                                        <?php echo $fetch->lc_days; ?>

                                  </div>

                                </div>



                                 <?php } //else{?>



                                  <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Cheque Amount: </label>

                                        <?php echo "Rs. " .$fetch->chque_amnt. ' ' .$currency; ?>

                                  </div>

                                </div>

                                                  <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Days: </label>

                                        <?php echo $fetch->chque_days; ?>

                                  </div>

                                </div>

                                              <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Credit Amount: </label>

                                        <?php echo $currencycode. ' ' .$fetch->crdt_amnt. ' ' .$currency; ?>

                                  </div>

                                </div>

                                                  <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Days: </label>

                                        <?php echo $fetch->crdt_days; ?>

                                  </div>

                                </div>

                                                   <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Advance Amount: </label>

                                        <?php echo $currencycode. ' ' .$fetch->advnc_amt. ' ' .$currency; ?>

                                  </div>

                                </div>

                                                   <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Interim Payment: </label>

                                        <?php echo $currencycode. ' ' .$fetch->intrm_amt. ' ' .$currency; ?>

                                  </div>

                                </div>

                                                   <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Final Amount: </label>

                                        <?php echo $currencycode. ' ' .$fetch->final_amt. ' ' .$currency; ?>

                                  </div>

                                </div>





                                 <?php //} ?>

                                            

                              </div>



                              <div class="col-lg-12">

                                <div class="col-lg-3">

                                  <div class="form-group">

                                      <label for="dsptch_dt">Dispatch Date: </label>

                                        <?php echo $fetch->dsptch_dt; ?>

                                  </div>

                                </div>

                       <!--          <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="days_delivery">Days Of Delivery: </label>

                                      <?php //echo $fetch->days_delivery. " Days"; ?>

                                  </div>

                                </div> -->

                                

                                <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="warranty">Warranty: </label>

                                      <?php echo $fetch->warranty. " Yrs"; ?>

                                  </div>

                                </div>

                                <div class="col-lg-3">              

                                  <div class="form-group">

                                    <label for="rate_apprvl">Rate Approval: </label>

                                      <?php echo $fetch->rate_apprvl; ?>

                                  </div>

                                </div>            

                              </div>



                              <div class="col-lg-12">

                   



                                <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="othr_cndtn">Other Condition: </label>

                                      <?php echo str_replace('/', '<br />', $fetch->othr_cndtn); ?>
                                      <?php //echo stripslashes($fetch->othr_cndtn); ?>

                                  </div>

                                </div>

                                <div class="col-lg-6">              

                                  <div class="form-group">

                                    <label for="othr_cndtn">Delivery Schedule: </label>

                                      <?php echo $fetch->delivery_schedule; ?>

                                  </div>

                                </div>

                              </div>

                             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <div class="row">

<?php $sql_fetch_sup = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`=" . $fetch->supl_name);

    $fetch_sup1 = mysqli_fetch_object($sql_fetch_sup);
    ?>

    

<?php if($fetch->recheck_flag =='0'){ if ( $fetch->stg1_approve =='0' && ($_SESSION['ERP_SESS_ID'] ==16 || $_SESSION['ERP_SESS_ID'] ==6)){ ?>

    <form method="post" action="view_po_terms.php">
    
        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
          <div class="form-group">                                    
             <textarea class="form-control" name="up_msg" id="up_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly"></textarea>
          </div>
        </div>
        
        
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group">
         <input type="hidden" name="POId" value="<?php echo $fetch->POId; ?>" /> 
          <input type="submit" name="rmv" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');" value="CANCEL" />
        
        <input type="submit" name="rck" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Recheck?');" value="RECHECK" />
        <input type="submit" name="stg1" class="btn btn-success btn-xs" value="APPROVE" id="btn-confirm" <?php if($fetch_sup1->status =='0'){ echo "disabled"; }?> />
        <?php if($fetch_sup1->status =='0'){?>
        <input type="button" class="btn btn-success btn-xs" value="CONFIRM LEDGER" data-toggle="modal" data-target="#modalledger" />
      <?php }?>
    </div>
  </div>
</form>


    <?php } else if( $fetch->stg2_approve =='0' && $fetch->stg1_approve =='1' &&  $_SESSION['ERP_SESS_ID'] == 23){?>
      <form method="post" action="view_po_terms.php">
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group">                                    
           <textarea class="form-control" name="up_msg" id="up_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly"></textarea>
        </div>
      </div>

      
      
       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group">
   <input type="hidden" name="POId" value="<?php echo $fetch->POId; ?>" /> 
          <input type="submit" name="rmv" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');" value="CANCEL" />
        
        <input type="submit" name="rck" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Recheck?');" value="RECHECK" />
        <input type="submit" name="stg2" class="btn btn-success btn-xs" value="APPROVE" id="btn-confirm" <?php if($fetch_sup1->status =='0'){ echo "disabled"; }?> />
        <?php if($fetch_sup1->status =='0'){?>
        <input type="button" class="btn btn-success btn-xs" value="CONFIRM LEDGER" data-toggle="modal" data-target="#modalledger" />
      <?php }?>
</div>
</div>
</form>
    <?php } else if($fetch->final_approve =='0' && $fetch->stg2_approve =='1' && ($_SESSION['ERP_SESS_ID'] == 1 || $_SESSION['ERP_SESS_ID'] ==12)){?>
      <form method="post" action="view_po_terms.php">
      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
        <div class="form-group">                                    
           <textarea class="form-control" name="up_msg" id="up_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly"></textarea>
        </div>
      </div>
      
      
    
    
       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="form-group">
         <input type="hidden" name="POId" value="<?php echo $fetch->POId; ?>" /> 
          <input type="submit" name="rmv" class="btn btn-danger btn-xs" onClick="return confirm('Are you sure to Delete?');" value="CANCEL" />
        
        <input type="submit" name="rck" class="btn btn-warning btn-xs" onClick="return confirm('Are you sure to Recheck?');" value="RECHECK" />
        <input type="submit" name="fnl" class="btn btn-success btn-xs" value="APPROVE" id="btn-confirm" <?php if($fetch_sup1->status =='0'){ echo "disabled"; }?> />
        <?php if($fetch_sup1->status =='0'){?>
        <input type="button" class="btn btn-success btn-xs" value="CONFIRM LEDGER" data-toggle="modal" data-target="#modalledger" />
      <?php }?>
</div>
</div>
</form>

<?php }}  ?>                 

    </div>
</div>    
                  
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                 <div class="chat-panel panel panel-default">
                     <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body">
                          
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                   <thead>
                                      <tr class="bg-success">
                                         <th style="width: 73px;">Sl.NO</th>
                                         <th>Status</th>
                                         <th>By</th>
                                         <th>Date</th>
                                         <th>Message</th>                                       
                                      </tr>
                                   </thead>
                                   <tbody>
                                    <tr>
                                         <td>1</td>
                                         <td class="fw-bolder">Raised</td>
                                         <td><?php $snqry =mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=".$fetch->maker_id);



            $ftprsn_id = mysqli_fetch_object($snqry);

             echo $ftprsn_id->fullname; ?></td>
                                         <td><?php echo $fetch->created_on ; ?></td>
                                         <td><?php echo $fetch->msg; ?></td>                                       
                                      </tr>
                                    <?php 
                                    $qid = $fetch->POId;

    $nm_qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `prj_po_term_approval_msg` x,`mstr_emp` y WHERE x.`quote_no`='$qid' AND x.`prsn_id`=y.`id`");

    $j = 2;

    while ($emp_ft = mysqli_fetch_object($nm_qry))

    { $text = ""; if($emp_ft->po_status=="Canceled"){ $text = "text-danger";}else if($emp_ft->po_status=="Rechecked"){ $text = "text-warning";}?>
                                      <tr>
                                         <td><?php echo $j; ?></td>
                                         <td class="<?php  echo $text;?> fw-bolder"><?php echo $emp_ft->po_status; ?></td>
                                         <td><?php echo $emp_ft->fullname; ?></td>
                                         <td><?php echo $emp_ft->created_on; ?></td>
                                         <td><?php echo $emp_ft->dtls_msg; ?></td>                                       
                                      </tr>
                                      <?php $j++;

    } ?>
                                                                  
                                   </tbody>                            
                                </table>
                             </div>
                          
                     </div>
                 </div>
              </div>
        </fieldset><br>

        <div class="modal fade" id="modalledger" tabindex="-1" role="dialog" aria-hidden="true">

                  <div class="modal-dialog" role="document">

                     <div class="modal-content">

                        <div class="modal-header">    

                           <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                           <span aria-hidden="true">&times;</span>

                           </button>

                        </div>

                        <div class="modal-body">

                          <iv class="row">

          <fieldset>
            <?php


function getStateName($con, $stid)

    {

      $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");

      $fthst = mysqli_fetch_object($splyqr);

      return $fthst->sname;

    }
   


    $sql_fetch = mysqli_query($con, "SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_supplier` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $fetch->supl_name);



    $fetch1 = mysqli_fetch_object($sql_fetch);

    ?>
            
            <div class="col-lg-12">

              <div class="row">

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Type: </label>

                    <?php echo $fetch1->typenm; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Sub Type: </label>

                    <?php echo $fetch1->subtypenm; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Type: </label>

                    <?php echo $fetch1->cstmrtype; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Primary Contact Name: </label>

                    <?php echo $fetch1->contact_person; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Company Name: </label>

                    <?php echo $fetch1->supplier_name; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Email ID: </label>

                    <?php echo $fetch1->supplier_mail; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Work Phone: </label>

                    <?php echo $fetch1->supplier_contact; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Mobile Number: </label>

                    <?php echo $fetch1->supplier_altno; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Designation: </label>

                    <?php echo $fetch1->dsgntn; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Department: </label>

                    <?php echo $fetch1->dprtmnt; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Website: </label>

                    <?php echo $fetch1->website; ?>

                  </div>

                </div>

              </div>

            </div>

          </fieldset>



          <fieldset>

            <legend>

              <h5><b style="color: #148c98; margin-left: 20px;">Other Details</b></h5>

            </legend>

            <div class="col-lg-12">

              <div class="col-lg-6">

                <div class="form-group">

                  <label>GST Treatment: </label>

                  <?php echo $fetch1->gsttreat; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>GSTIN / UIN: </label>

                  <?php echo $fetch1->sup_tin_no; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>PAN: </label>

                  <?php echo $fetch1->supplier_pan; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Place Of Supply: </label>

                  <?php echo $fetch1->sname; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Tax Preference: </label>

                  <?php echo $fetch1->taxprefer; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Exemption Reason (if mentioned): </label>

                  <?php echo $fetch1->exmrsn; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>GSTIN Attach: </label>

                  <a href="../../master/customer_attach/gst_attach/<?php echo $fetch1->gstin_attach;  ?>" target="_blank"><?php echo $fetch1->gstin_attach; ?></a>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Pan Attach: </label>

                  <a href="../../master/customer_attach/pan_attach/<?php echo $fetch1->pan_attach;  ?>" target="_blank"> <?php echo $fetch1->pan_attach; ?></a>

                </div>

              </div>

              <h5><strong style="text-decoration: underline; color: #465213;">Other Attachment</strong></h5>

              <?php

              $attachother = mysqli_query($con, "SELECT * FROM `prj_supplier_otherdocs` WHERE `unique_id`=" . $fetch1->unique_id);

              while ($fthother = mysqli_fetch_object($attachother)) {

              ?>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label><?php echo $fthother->document_name; ?>:</label>

                    <a href="../../master/customer_attach/other_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"> <?php echo $fthother->doc_attach; ?></a>

                  </div>

                </div>

              <?php } ?>



            </div>

          </fieldset>



          <fieldset>

            <legend>

              <h5><b style="color: #148c98; margin-left: 20px;">Address</b></h5>

            </legend>

            <div class="col-lg-12">

              <div class="col-lg-6">

                <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Attention: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilattn; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Country: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilcntry; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Address: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->supplier_address; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>City: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilcity; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>State: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo getStateName($con, $fetch1->bilstate); ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Zip Code: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->suplr_pincode; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Phone: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilphone; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Fax: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilfax; ?>

                  </div>

                </div>

              </div>

              <div class="col-lg-6">

                <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Attention: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpattn; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Country: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpcntry; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Address: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpadd; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>City: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpcity; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>State: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo getStateName($con, $fetch1->shpstate);  ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Zip Code: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpzip; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Phone: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpphone; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Fax: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpfax; ?>

                  </div>

                </div>

              </div>

            </div>

          </fieldset>

          





        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="modal-btn-yes">PROCESSED</button>
        <button type="button" class="btn btn-default" id="modal-btn-no">CANCEL</button>
      </div>
                           

                        </div>

                     </div>

                  </div>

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
        <script type="text/javascript">
          $(document).ready(function() {
            $('#checkbox1').click(function() { 
              if ($(this).is(':checked')) { 
                $('input[name="stg1"], input[name="stg2"], input[name="fnl"]').removeAttr('disabled');
              } else{
                $('input[name="stg1"], input[name="stg2"], input[name="fnl"]').attr('disabled','true');
              }
          });
            
  
              
              $("#modal-btn-yes").on("click", function(){
                $("#btn-confirm").removeAttr('disabled');
                $("#modalledger .modal-footer").hide();
                $("#modalledger").modal('hide');
              });
              
              $("#modal-btn-no").on("click", function(){
                //callback(false);
                
                $("#modalledger").modal('hide');
              });
            

            
           
        });
        </script>



    </body>

</html>

