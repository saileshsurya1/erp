<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<!-- 
::Page Nomenclature::

# Module Name: Purchase Module 
# Page Name: all_comparison_statement.php 
# About Page: This page is to Manage All compairison statement list.
        
# Creation By: Abhishek Pradhan <who created the page>
# Creation Date: 2021-08-09

# Modification By: Abhishek Pradhan
# Modification Date: 2021-08-09
# Last Modification : Added Reopen Operation.

# Linked Page(s): viewprepairedcs.php
# Database Tables: 

-->
<?php
if(isset($_GET['rfq_no'])){
$rfq_no = $_GET['rfq_no'];
 $random = date('Ymdhis');

$qry = mysqli_query($con,"SELECT * FROM `prj_rfq` WHERE `rfq_no`='$rfq_no'  "); 
$ft_unq = mysqli_fetch_object($qry);

$u_id = $ft_unq->unique_id;


$qut_qry = mysqli_query($con,"SELECT * FROM `prj_cs_quotation` WHERE `rfq_no`='$rfq_no'  "); 
$ft_unq_qut = mysqli_fetch_object($qut_qry);

$qut_u_id = $ft_unq_qut->unique_id;



$rfq_qry = mysqli_query($con,"INSERT INTO `prj_rfq_rfrnc` ( `rfq_no`, `unique_id`, `maker_id`, `need_date`, `organisation`, `sup_loc`, `prj_id`, `sp_id`, `prjct_cntct_prsn_id`, `prjct_conact_no`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `sub_work_id`, `req_no`, `gst_no`, `created_on`, `status`, `rfq_type`, `refrnc_unq_id`) SELECT  `rfq_no`, `unique_id`, `maker_id`, `need_date`, `organisation`, `sup_loc`, `prj_id`, `sp_id`, `prjct_cntct_prsn_id`, `prjct_conact_no`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `sub_work_id`, `req_no`, `gst_no`, `created_on`, `status`, `rfq_type`,'$random' FROM `prj_rfq` WHERE rfq_no='$rfq_no' ");

if($rfq_qry){

     $rfq_mail_qry = mysqli_query($con,"INSERT INTO `prj_rfq_supl_mail_rfrnc` (`unique_id`, `supl_mail`, `cc_mail_id`, `bcc_mail_id`, `created_on`, `status`, `refrnc_unq_id`)  SELECT `unique_id`, `supl_mail`, `cc_mail_id`, `bcc_mail_id`, `created_on`, `status`,'$random' FROM `prj_rfq_supl_mail` WHERE unique_id='$u_id' ");


     $rfq_mtrl_qry = mysqli_query($con,"INSERT INTO `prj_item_req_all_rfrnc` (`unique_id`, `material_id`, `qty`, `remarks`, `created_on`, `status`, `refrnc_unq_id`)   SELECT `unique_id`, `material_id`, `qty`, `remarks`, `created_on`, `status`,'$random' FROM `prj_item_req_all` WHERE unique_id='$u_id' ");


     $rfq_qut_qry = mysqli_query($con,"INSERT INTO `prj_cs_quotation_rfrnc` (`unique_id`, `po_type`, `quote_no`, `rfq_no`, `prj_id`, `org_id`, `gst_no`, `project_contact`, `phone_no`, `mail_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `transport`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `warranty_days`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `other_terms`, `delivery_schedule`, `created_on`, `status`, `refrnc_unq_id`)  SELECT `unique_id`, `po_type`, `quote_no`, `rfq_no`, `prj_id`, `org_id`, `gst_no`, `project_contact`, `phone_no`, `mail_id`, `supl_name`, `supl_address`, `supl_gst`, `supl_mail`, `supl_contact`, `transport`, `transport_rate`, `transport_gst_rate`, `transport_amount`, `transport_gst_amount`, `transport_total`, `inspection`, `inspection_rate`, `inspection_gst_rate`, `inspection_amount`, `inspection_gst_amount`, `inspection_total`, `total_sum_amount`, `total_sum_gst`, `total_sum_all`, `warranty`, `warranty_days`, `billing_address_name`, `billing_address`, `shipping_address_name`, `shipping_address`, `other_terms`, `delivery_schedule`, `created_on`, `status`,'$random' FROM `prj_cs_quotation` WHERE rfq_no='$rfq_no' ");

           if($rfq_qut_qry){

            $qtn_mtrl_qry = mysqli_query($con,"INSERT INTO `prj_cs_quotation_material_rfrnc` (`unique_id`, `matid`, `specs`, `hsn_code`, `uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `status`, `refrnc_unq_id`)   SELECT `unique_id`, `matid`, `specs`, `hsn_code`, `uom`, `qty`, `rate`, `gst_rate`, `amount`, `gst_amount`, `total_amount`, `status`,'$random' FROM `prj_cs_quotation_material` WHERE unique_id='$qut_u_id' ");

            $qtn_ptrm_qry = mysqli_query($con,"INSERT INTO `prj_cs_quotation_payterm_rfrnc` ( `unique_id`, `pay_terms`, `status`, `refrnc_unq_id`)  SELECT `unique_id`, `pay_terms`, `status`,'$random' FROM `prj_cs_quotation_payterm` WHERE unique_id='$qut_u_id' ");

           }
    
     $rfq_cncl_qry = mysqli_query($con,"INSERT INTO `prj_cs_cncl_rfrnc` (`prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `canceled_flag`, `canceled_dt`, `canceled_resn`, `canceled_by`, `created_on`, `status`, `apprval_flag`, `raised_by_id`, `apprvl_flag_dt`, `refrnc_unq_id`)  SELECT `prjct_id`, `req_no`, `req_date`, `rfq_no`, `rfq_date`, `canceled_flag`, `canceled_dt`, `canceled_resn`, `canceled_by`, `created_on`, `status`, `apprval_flag`, `raised_by_id`, `apprvl_flag_dt`,'$random' FROM `prj_cs_approval` WHERE rfq_no='$rfq_no' ");


          if($rfq_cncl_qry){
            
            $rfq_cncl_msg = mysqli_query($con,"INSERT INTO `prj_cs_cncl_msg_rfrnc` ( `rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`, `refrnc_unq_id`)  SELECT `rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,'$random' FROM `prj_cs_approval_msg` WHERE rfq_no='$rfq_no' ");

             if($rfq_cncl_msg){

                $del_cncl = mysqli_query($con,"DELETE  FROM `prj_cs_approval` WHERE rfq_no='$rfq_no'  ");

                $del_cncl_msg = mysqli_query($con,"DELETE  FROM `prj_cs_approval_msg` WHERE rfq_no='$rfq_no'  ");
             }

          }
}

$msg = "Reopen Successful"; ?>

<script type="text/javascript">
    window.setTimeout(function () { 
        window.location = 'all_comparison_statement.php';
    }, 1500); 
  
  </script>
<?php

}


 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
       

        <title>Manage CS Details : Suryam Group</title>
  <!-- Bootstrap Core CSS -->

    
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


        <!-- jQuery -->
        <script src="../../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
         <script src="../../js/bootstrap.min.js"></script> 
        <link rel="shortcut icon" href="images/favicon.png" />
        <!--Clock-->
        <script src="../../js/clock.js" type="text/javascript"></script>




<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css"> 
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<!-- // -->

<script>
$(document).ready(function() { 
  startclock ();
})
</script>

<script>
$(document).ready(function() {
   $('#pro_id').DataTable({   
    pagingType: "full_numbers",
    stateSave: true
                         });
                             });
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
                        <h4 class="page-header" style="color: brown;">Manage CS Details</h4>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
               
                <!-- /.row -->
                <div class="row">



                <!-- Body Starts Here -->    
<script>
$(document).ready(function(){
    $("#msging").fadeOut(1000);
});
</script>
<script>
  
  if(window.history.replaceState){
    history.replaceState(null, null, window.location.href);
  }
</script>


<p id="msging"> 
    <?php 
                if(isset($_GET['msg'])) { echo "<b style=color:green;>".$_GET['msg']."</b>";echo "<br>"; }
            ?>
</p>
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                 <a href="comparison_statement_rqst.php" class="btn btn-info btn-xs" >All Request</a> 
                                  <a href="cs_initiate_pending_reqst.php" class="btn btn-info btn-xs">Pending Request</a>  
                                  <a href="recheck_cs_rqst.php" class="btn btn-info btn-xs">Recheck Request</a> 
                                 <a href="pnding_cs_stmnt_rqst.php" class="btn btn-info btn-xs" >Pending Approval</a>
                                 <a href="all_comparison_statement.php"  class="btn btn-default btn-md active">CS Details</a>
                                 <a href="canceled_cs.php" class="btn btn-info btn-xs">Reopened CS</a>
                                

                                
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id='pro_id' style="width:100%;" border='2'>

                                        <thead> 

                                            <tr style="background-color:#a2fc8b;"> 

                                             <th>Sl. No</th>
                            <th>CS No</th>
                            <th>CS Date</th>
                            <th>No. Of Quote</th>
							<th>Project Type</th>
                            <th>Project</th>
                            <th>RFQ No.</th>
                            <th>Status</th>
                             <th>Date</th>
                              <th>Operations</th>

                                                

                                            </tr> 

                                        </thead> 

                                         <tbody>

<?php




                $result = mysqli_query($con,"SELECT x.*,y.`pname` FROM `prj_cs_approval` x, `prj_project` y WHERE x.`prjct_id`=y.`id` AND x.`status`='1' ORDER BY x.`id` DESC");


                        $i=1;

                    while($fetch=mysqli_fetch_object($result))

                        {
                ?>

                <tr><td><?php echo $i; ?></td>
                  <td><?php echo $fetch->id; ?></td>
                  <td><?php  $date = $fetch->created_on;
                             $dt = new DateTime($date);
                               
                       echo $dt->format('Y-m-d');?></td>
                  <td><?php $cntqry = mysqli_query($con,"SELECT COUNT(*) as num from `prj_cs_quotation` where `rfq_no` =".$fetch->rfq_no);

                  $cntftch = mysqli_fetch_object($cntqry);
                  echo $cntftch->num; ?></td>
				  <td><?php $rfqqry = mysqli_query($con,"SELECT * from `prj_rfq` where `rfq_no` =".$fetch->rfq_no);

                  $rfqftch = mysqli_fetch_object($rfqqry);
				  $ptypeqry = mysqli_query($con,"SELECT * from `mstr_rate_rqst_type` where `id` =".$rfqftch->prj_type);

                  $ptypeftch = mysqli_fetch_object($ptypeqry);
                  echo $ptypeftch->prj_type; ?></td>
                  <td><?php echo $fetch->pname; ?></td>
                  <td><?php echo $fetch->rfq_no; ?></td>
                  <td><?php   if($fetch->canceled_flag != '0'){

                    echo 'CANCELED';
                  }
                  else if($fetch->rechecked_flag != '0'){

                    echo 'RECHECKED';
                  }
else{
    if($fetch->apprval_flag == '1'){

      echo 'INITIATED';

    }
    else if($fetch->apprval_flag == '2'){
      echo 'CHECKED';
    }
    else if($fetch->apprval_flag == '3'){
      echo 'PASSED';
    }
    else{
      echo 'APPROVED';
    } }?>
        


    </td>
                  <td><?php if($fetch->canceled_flag != 1){ echo $fetch->apprvl_flag_dt;}else{ echo $fetch->canceled_dt;} ?></td>
                  <td><a href="viewprepairedcs.php?rfq_no=<?php echo $fetch->rfq_no; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>View</b></a>
<!--                       <?php //if($fetch->canceled_flag == '1') 
   // { ?>

       <a href="all_comparison_statement.php?rfq_no=<?php //echo $fetch->rfq_no; ?>" style="text-decoration:none;" class="btn btn-success btn-xs" onClick="return confirm('Are you sure to Reopen?');" >
        <b>Reopen</b> 
   <?php //}?> --></td>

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
        <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->

       

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

    </body>
</html>
