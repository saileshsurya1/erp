<?php 
require_once('../auth.php'); 
require_once('../config.php');

$client_id=$_GET['client_id'];
$paymnt_id=$_GET['paymnt_id'];
$pay_collec_id=$_GET['pay_collec_id'];
$paid_val = (float)$_GET['paid_val'];

$paid_coll = mysqli_query($con,"SELECT * FROM `fin_payment_entry_collection` WHERE id='$pay_collec_id'");
$coll_row = mysqli_fetch_object($paid_coll);
$paid_amount=$coll_row->paid_col_amt;

$client_sql = mysqli_query($con,"SELECT * FROM `fin_customers` WHERE id='".$client_id."' ORDER BY id DESC");
$res_clnt = mysqli_fetch_object($client_sql);

$client_name = $res_clnt->companynm;
?>
<?php $empid = $_SESSION['ERP_SESS_ID']; ?>
<!--
   ::Page Nomenclature::
   # Module Name: APPROVAL MASTER
   # Page Name:  Approval Matrix (approval_matrix.php)
   # About Page: This page is used for Creating Approval Stage and messages for all modules.
   # Creation By: Sitesh
   # Creation Date: 20/09/2023
   # Modification By:    ---/.Not Yet./---
   # Modification Date: ---/.Not Yet./---
   # Linked Page(s):
   # Database Tables:
   -->
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Approval Matrix : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
   <!-- Custom CSS -->
   <!-- Morris Charts CSS -->
   <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
   <!-- <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script> -->
   <script type="text/javascript" charset="utf8" src="  https://code.jquery.com/jquery-3.5.1.js"></script>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
   <!-- DATETIMEPICKER CDNs -->
   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <!-- DATETIMEPICKER CDNs -->
   <!-- Used For Auto Typing Search -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <!-- Used For Auto Typing Search-->
   <link rel="shortcut icon" href="../images/favicon.png" />
   <!-- Swt.Alert-->
   <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   <!-- Clock-->
   <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
   <!-- Data tables-->
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
   <script type="text/javascript" charset="utf8" src="//cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
   <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
   <!-- Clock-->
   <script>
      $(document).ready(function() {
         startclock();
         $('.js-example-basic-multiple').select2();
      })
   </script>
  
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
         <?php
         require_once('../header.php'); // include Header Portion
         require_once('../menu.php');   // include Menu Portion
         ?>
      </nav>
      <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <legend>
                     <h3 class="page-header mark alert-success p-3"><strong>Client: <?php echo $client_name;?></strong></h3>
                  </legend>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <h5>Paid Value : <?php echo number_format((float)$paid_amount, 2, '.', '');?></h5>
               </div>
               <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="text-align:right;">
                  <button onClick="window.location.href='all_ei_paid_client.php'" class="btn btn-warning btn-xs">Back To List</button>
               </div>
            </div> 
            <div class="row">
                <!-- Body Starts Here -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                
                                                    <div class="form-row">

                                                        <div class="col-lg-5 col-md-5 col-sm-5 col-xs-5">
                                                        <input type="text" name="ei_no" id="ei_no" class="form-control" placeholder="Enter EI Number" />
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-5">
                                                         <input type="submit" name="srcbtn" value="Search" class="btn btn-success" onClick="load_data('', 0)">
                                                        </div>
                                                         <div class="col-lg-5 col-md-5 col-sm-5 col-xs-2"></div>
                                                    </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                                <form class="" name="search1" method="get" action="">
                                                    <div class="form-row">
                                                        <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9"></div>
                                                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-9">
                                                            <div class="num_rows">
                                                                <!--Show Numbers Of Rows -->
                                                                <select class="form-control" name="maxRow" id="maxRows" onChange="load_data()">
                                                                   <option value="10" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                                   <option value="25" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                                   <option value="50" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                                   <option value="100" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                                   <option value="200" <?php if(isset($_SESSION['maxRow']) && $_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                                   
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <form name="deduct_map_form" method="post" action="collection_webapi/deduction_map_collection_submit.php" onsubmit="return Check_coleection();">
                        
                                
                            <?php 
                            if( isset($_GET['client_id']) )
                            {
                            $i=0; $tot_colection = 0;
                            $client_id = $_GET['client_id'];
                            $paymnt_id = $_GET['paymnt_id'];
                            $pay_collec_id = $_GET['pay_collec_id'];
                            $paid_val = (float)$_GET['paid_val'];

                            $coll_collection_sql="SELECT * FROM coll_collection WHERE pay_collec_id='$pay_collec_id' GROUP BY pay_collec_id";
                            $coll_query=mysqli_query($con,$coll_collection_sql);
                            if(mysqli_num_rows($coll_query)>0){
                            $coll_fetch=mysqli_fetch_object($coll_query);
                              $created_by=$coll_fetch->created_by;
                            }else{
                              $created_by=""; 
                            }
                            ?>
                            <input type="hidden" name="client_id" id="client_id" value="<?php echo $client_id;?>">
                            <input type="hidden" name="paymnt_id" id="paymnt_id" value="<?php echo $paymnt_id;?>">
                            <input type="hidden" name="pay_collec_id" id="pay_collec_id" value="<?php echo $pay_collec_id;?>">
                            <input type="hidden" name="paid_val" id="paid_val" value="<?php echo $paid_amount;?>">  
                            <input type="hidden" name="created_by" id="created_by" value="<?php echo $created_by;?>">  
                            <?php }?>               
                            <!-- /.panel-heading -->

                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped w-100" id='pro_id'>
                                                <thead> 
                                                    <tr>
                                                       <th>sl no</th>
                                                       <th>Project</th>
                                                       <th>Sub Project</th>
                                                       <th>Type</th>
                                                       <th>EI No</th>
                                                       <th>EI Date</th>
                                                       <th>EI Amount</th>
                                                       <th>Received</th>
                                                       <th>Deduction</th>
                                                       <th>Operation</th>
                                                   </tr>
                                                </thead> 
                                                
                                                <tbody id="ei_dtl">
                                                <?php
                                                if( isset($_GET['client_id']) )
                                                {
                                                $i=0; $tot_colection = 0;
                                                $client_id = $_GET['client_id'];
                                                $paymnt_id = $_GET['paymnt_id'];
                                                $pay_collec_id = $_GET['pay_collec_id'];
                                                $paid_val = (float)$_GET['paid_val'];
                                                ?>
                                                
                                                <?php
                                                $result1="SELECT DISTINCT bpr_ei.id,bpr_ei.type, bpr_ei.EI_inv_no, bpr_ei.EI_invoice_date, bpr_ei.tot_EI_amnt, prj.pname, subprj.spname
                                                FROM coll_cmc_billprint_ei AS bpr_ei
                                                LEFT JOIN prj_project AS prj ON bpr_ei.project_id = prj.id
                                                LEFT JOIN prj_subproject AS subprj ON bpr_ei.sp_id = subprj.id
                                                WHERE bpr_ei.client_id='".$client_id."' AND bpr_ei.approve_status='7' AND bpr_ei.EI_inv_no!='' AND bpr_ei.collection_approve IN ('0','2','5','8') AND bpr_ei.final_coll_status='0' UNION SELECT DISTINCT pr_ei.id,pr_ei.type, pr_ei.EI_inv_no, pr_ei.EI_invoice_date, pr_ei.tot_EI_amnt, prj.pname, subprj.spname
                                                FROM prj_billprint_ei AS pr_ei
                                                LEFT JOIN prj_project AS prj ON pr_ei.project_id = prj.id
                                                LEFT JOIN prj_subproject AS subprj ON pr_ei.sp_id = subprj.id
                                                WHERE pr_ei.client_id='".$client_id."' AND pr_ei.approve_status='7' AND pr_ei.EI_inv_no!='' AND pr_ei.collection_approve IN ('0','2','5','8') AND pr_ei.final_coll_status='0'";

                                                $bprint_ei = mysqli_query($con,$result1);

                                                $limit = 10;
                                                $page = 1;
                                                if(isset($_GET['page'])){
                                                if($_GET['page'] > 1)
                                                {
                                                  $start = (($_GET['page'] - 1) * $limit);
                                                  $page = $_GET['page'];
                                                }else{
                                                  $start = 0;
                                                }
                                                } else if(isset($_SESSION['pgNum']) && isset($_GET['start'])){
                                                  if($_GET['start']==0){
                                                    $start = 0;
                                                  }else{
                                                  $start = (($_SESSION['pgNum'] - 1) * $limit);
                                                  $page = $_SESSION['pgNum'];
                                                }
                                                  
                                                }else{
                                                  $start = 0;
                                                }
                                                

                                                $_SESSION['maxRow']=$limit;
                                                $_SESSION['pgNum']=$page;

                                                $filter_query = $result1 . ' LIMIT '.$start.', '.$limit.'';

                                                $statement = mysqli_query($con, $result1);
                                                //$statement->execute(); 
                                                $total_data = mysqli_num_rows($statement);

                                                $statement = mysqli_query($con, $filter_query);
                                                //$statement->execute();

                                                if($total_data > 0)
                                                {
                                                while( $fetch_EI = mysqli_fetch_object($bprint_ei) )
                                                {
                                                $i++;

                                                $sql_collect =  mysqli_query($con,"SELECT * FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND type='".$fetch_EI->type."' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."'");
                                                $collect_num=mysqli_num_rows($sql_collect);

                                                

                                                

                                                if($fetch_EI->type==2){
                                                //for work supply total EI amount 
                                                $EI_inv_WS = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, amt_ei.*
                                                FROM coll_cmc_billprint_ei AS bpr_ei
                                                RIGHT JOIN coll_cmc_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
                                                WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' AND bpr_ei.collection_approve='0'");

                                                $EI_WSamt = $EI_trlamt = 0;

                                                foreach ($EI_inv_WS as $key => $EI_inv_WSval) 
                                                {
                                                // echo "<pre>";
                                                // print_r($EI_inv_val);
                                                $EI_WSamt += $EI_inv_WSval['amount'];
                                                }
                                                $tot_EI_amnt=$EI_WSamt;
                                                $invoice_amount=$EI_WSamt;
                                                }else{

                                                $tot_EI_amnt = $fetch_EI->tot_EI_amnt;
                                                $invoice_amount=$tot_EI_amnt;

                                                }
                                                // $val1=0;
                                                // $val2=0;


                                                $sq_rcv =  mysqli_query($con,"SELECT SUM(coll_amount) AS col_cash_amt FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND check_sts='1'");
                                                $col_num=mysqli_num_rows($sq_rcv);

                                                if($col_num>0){
                                                $col_row=mysqli_fetch_object($sq_rcv);
                                                $col_cash=$col_row->col_cash_amt;
                                                }else{
                                                $col_cash=0;
                                                }
                                                
                                                $sql_collect_temp =  mysqli_query($con,"SELECT * FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND check_sts='1'");
                                                foreach ($sql_collect_temp as $key => $collect_amt) 
                                                {
                                                $tot_colection += $collect_amt['cash_rcv'];
                                                }
                                                ?>
                                                <tr>
                                                    <td>
                                                    <label class="checkbox-inline">
                                                    <?php if(mysqli_num_rows($sql_collect_temp)>0){?>
                                                    <input type="checkbox" name="check_deduct[]" id="check_deduct<?= $i ?>" value="<?= $i ?>" onclick="enable_deduct_link('<?= $i ?>');" <?php echo "checked";?>> <?= $i ?>
                                                    <input type="hidden" name="ei_inv_no<?= $i ?>" value="<?= $fetch_EI->EI_inv_no;?>" id="ei_inv_no<?= $i ?>">

                                                    <?php }else{?>
                                                    <input type="checkbox" name="ncheck_deduct[]" id="check_deduct<?= $i ?>" value="<?= $i ?>" onclick="enable_deduct_link('<?= $i ?>');"> <?= $i ?>
                                                    <input type="hidden" name="ei_inv_no<?= $i ?>" value="<?= $fetch_EI->EI_inv_no;?>" id="ei_inv_no<?= $i ?>">
                                                    <?php }?>

                                                    </label>
                                                    </td>
                                                    <td><?= $fetch_EI->pname ?></td>
                                                    <td><?= $fetch_EI->spname ?></td>
                                                    <td>
                                                    <?php if($fetch_EI->type==1){echo "Regular";}else{echo "Maintenance";} ?>
                                                    </td>
                                                    <td><?= $fetch_EI->EI_inv_no ?></td>
                                                    <td><?= $fetch_EI->EI_invoice_date ?></td>
                                                    <td>
                                                    <?php 
                                                    if($fetch_EI->type==2){
                                                    //for work supply total EI amount 
                                                    $EI_inv_WS = mysqli_query($con,"SELECT bpr_ei.id AS bpr_ei_ID, bpr_ei.unique_id, amt_ei.*
                                                    FROM coll_cmc_billprint_ei AS bpr_ei
                                                    RIGHT JOIN coll_cmc_amt_details_ei AS amt_ei ON bpr_ei.unique_id = amt_ei.unique_id
                                                    WHERE bpr_ei.EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' AND bpr_ei.collection_approve='0'");

                                                    $EI_WSamt = $EI_trlamt = 0;

                                                    foreach ($EI_inv_WS as $key => $EI_inv_WSval) 
                                                    {
                                                    // echo "<pre>";
                                                    // print_r($EI_inv_val);
                                                    $EI_WSamt += $EI_inv_WSval['amount'];
                                                    }
                                                    $total_amt=$EI_WSamt;
                                                    echo $invoice_value=number_format($EI_WSamt,2);;
                                                    }else{

                                                    $tot_EI_amnt = $fetch_EI->tot_EI_amnt;
                                                    echo $invoice_value=number_format($tot_EI_amnt,2);

                                                    }



                                                    ?>
                                                    </td>
                                                    <td>
                                                    <?php 
                                                    if($fetch_EI->type==2){
                                                    $tot_rcvd = 0; $tot_deduct = 0;

                                                    //for received amount (first check in PI table to know direct EI or not)
                                                    $query_rcv="SELECT bpr_ei.*, bpr.unique_id
                                                    FROM coll_cmc_billprint_ei AS bpr_ei
                                                    RIGHT JOIN coll_cmc_billprint AS bpr ON bpr_ei.unique_id = bpr.unique_id
                                                    WHERE EI_inv_no='".$fetch_EI->EI_inv_no."' AND bpr_ei.approve_status='7' AND bpr_ei.collection_approve='0'";
                                                    $EI_rcvd_amt = mysqli_query($con,$query_rcv);

                                                    
                                                    //if EI is direct (not present in PI)
                                                    $sql_collect1 = mysqli_query($con,"SELECT cash_rcv, deduction FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."'");
                                                    foreach ( $sql_collect1 as $key => $tot_collect ) 
                                                    {
                                                    // echo "<pre>";
                                                    // print_r($tot_collect);
                                                    $tot_rcvd += $tot_collect['cash_rcv'];
                                                    $tot_deduct += $tot_collect['deduction'];
                                                    }
                                                    echo $total_rcvd = number_format((float)$tot_rcvd, 2, '.', '');

                                                    }else{
                                                    $tot_rcvd = 0; $tot_deduct = 0;

                                                    $rcvd_deduct_amt = mysqli_query($con,"SELECT EI_inv_no, SUM(EI_rcvd_amt) AS rcvd_amnt, SUM(EI_deduct_amt) AS deduct_amnt FROM prj_billprint_ei_dtl WHERE EI_inv_no='".$fetch_EI->EI_inv_no."' ");                    
                                                    $fetch_rd_amnt = mysqli_fetch_object($rcvd_deduct_amt);

                                                    $tot_rcvd = ($fetch_rd_amnt->rcvd_amnt!='') ? $fetch_rd_amnt->rcvd_amnt : 0 ;
                                                    $tot_deduct = ($fetch_rd_amnt->deduct_amnt!='') ? $fetch_rd_amnt->deduct_amnt : 0 ;

                                                    $total_rcvd=number_format((float)$tot_rcvd, 2, '.', '');

                                                    $sql_collect_cnt = "SELECT SUM(cash_rcv) AS rcvd_amnt, SUM(deduction) AS tot_deduct  FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."'";
                                                    $sql_coll = mysqli_query($con,$sql_collect_cnt);

                                                    $fetch_coll_amnt = mysqli_fetch_object($sql_coll);

                                                    echo $coll_rcvd = number_format((float)$fetch_coll_amnt->rcvd_amnt, 2, '.', '');

                                                    }
                                                    ?>
                                                    </td>
                                                    <td>
                                                    <?php 
                                                    if($collect_num>0 ){
                                                        if($fetch_EI->type!=2){
                                                        echo $totl_deduct= number_format((float)$fetch_coll_amnt->tot_deduct, 2, '.', ''); 
                                                        }else{
                                                        echo number_format((float)$tot_deduct, 2, '.', '');
                                                        }
                                                    }else{
                                                        echo "0.00";
                                                    }
                                                    ?>
                                                    </td>
                                                    <td>
                                                    <?php
                                                    $EI_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS tot_cashrcv_EI FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND check_sts='1'");
                                                    $res_collect_EI = mysqli_fetch_object($EI_collect);

                                                    $tot_cashrcv_EI = $res_collect_EI->tot_cashrcv_EI;

                                                    if($fetch_EI->type==2){


                                                    if ( $EI_rcvd_amt->num_rows>0 ) 
                                                    {
                                                    $tot_collection=0;
                                                    $sq="SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND type='".$fetch_EI->type."' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."'";
                                                    $EI_collect =  mysqli_query($con,$sq);
                                                    $res_collect_EI = mysqli_fetch_object($EI_collect);

                                                    $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
                                                    $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

                                                    $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;

                                                   
                                                    if(mysqli_num_rows($sql_collect_temp)>0){
                                                    ?>
                                                    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>&type='Edit_map'" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
                                                    <?php
                                                    }else{
                                                    ?>
                                                    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>">Deduct Mapping</a>
                                                    <?php
                                                        }
                                                    }
                                                    else
                                                    {
                                                    if ( $tot_colection == $paid_val ) 
                                                    {
                                                    echo "pending amount 0";
                                                    }
                                                    else
                                                    {
                                                    if(mysqli_num_rows($sql_collect_temp)>0){
                                                    ?>
                                                    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>&type='Edit_map'" class="btn btn-danger" id="link_id<?= $i ?>">Deduct Mapping</a>
                                                    <?php
                                                    }else{
                                                    ?>
                                                    <a href="cmc_collection_ei.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
                                                    <?php
                                                        }
                                                    }
                                                    }
                                                    }else{

                                                    $EI_collect =  mysqli_query($con,"SELECT SUM(cash_rcv) AS tot_cashrcv_EI, SUM(deduction) AS tot_deduction_EI FROM coll_collection_temp WHERE EI_invoice_no='".$fetch_EI->EI_inv_no."' AND collection_approve='0' AND type='".$fetch_EI->type."' AND payment_id='".$paymnt_id."' AND pay_collec_id='".$pay_collec_id."'");
                                                    $res_collect_EI = mysqli_fetch_object($EI_collect);

                                                    $tot_deduct_collec = $res_collect_EI->tot_deduction_EI;
                                                    $tot_cashrcv_collec = $res_collect_EI->tot_cashrcv_EI;

                                                    $tot_collection = $tot_deduct_collec + $tot_cashrcv_collec;

                                                    
                                                    if(mysqli_num_rows($sql_collect_temp)>0){
                                                    ?>
                                                    <a href="collection.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>&type='Edit_map'" class="btn btn-danger" id="link_id<?= $i ?>" disabled>Deduct Mapping</a>
                                                    <?php
                                                        }else{
                                                    ?>
                                                    <a href="collection.php?ei_inv_no=<?= $fetch_EI->EI_inv_no ?>&paymnt_id=<?= $paymnt_id?>&pay_collec_id=<?= $pay_collec_id ?>&client_id=<?= $client_id ?>&paid_val=<?php echo $paid_val;?>" class="btn btn-danger" id="link_id<?= $i ?>">Deduct Mapping</a>
                                                    <?php
                                                        }
                                                    }
                                                    ?>

                                                    </td>
                                                    <script type="text/javascript">
                                                    if ( $('#check_deduct<?php echo $i?>').is(':checked') ) 
                                                    {
                                                    $('#link_id<?php echo $i?>').removeAttr("disabled");
                                                    } 
                                                    else 
                                                    {
                                                    $('#link_id<?php echo $i?>').attr("disabled","disabled");
                                                    }
                                                    $("button[data-number=<?php echo $i;?>]").click(function(){
                                                    $('#exampleModal<?php echo $i;?>').modal('hide');
                                                    }); 

                                                    </script>
                                                </tr>
                                                <?php
                                                }
                                                ?>
                                                
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <tr>
                                                    <td colspan="9" style="color: red;font-weight: bold;">NO DATA FOUND</td>
                                                </tr>
                                                <?php
                                                }

                                                }
                                                ?>
                                                <script type="text/javascript">
                                                function enable_deduct_link(i)
                                                {
                                                    if ( $('#check_deduct'+i).is(':checked') ) 
                                                    {
                                                        $('#link_id'+i).removeAttr("disabled");
                                                        var ei_inv_no=$('#ei_inv_no'+i).val();
                                                        var pay_collec_id=$('#pay_collec_id').val();
                                                        //alert("2");
                                                        $.ajax({
                                                            url:"ajax_Collection/collect_rmv.php",
                                                            method:"POST",                   
                                                            data:{type:1,ei_inv_no:ei_inv_no,pay_collec_id:pay_collec_id},
                                                            dataType: 'text',
                                                            success:function(data)
                                                            {
                                                            $('#tot_colection').html(data);
                                                            }
                                                        });
                                                    } 
                                                    else 
                                                    {
                                                        $('#link_id'+i).attr("disabled","disabled");
                                                        var ei_inv_no=$('#ei_inv_no'+i).val();
                                                        var pay_collec_id=$('#pay_collec_id').val();
                                                        //alert("1");
                                                        $.ajax({
                                                            url:"ajax_Collection/collect_rmv.php",
                                                            method:"POST",                   
                                                            data:{type:2,ei_inv_no:ei_inv_no,pay_collec_id:pay_collec_id},
                                                            dataType: 'text',
                                                            success:function(data)
                                                            {
                                                                //alert(data);
                                                                $('#tot_colection').html(data);
                                                                load_data();
                                                                
                                                            }
                                                        });
                                                    } 
                                                }
                                                </script>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- /.table-responsive -->

                                        <div id="rows_count">
                                            <?php 
                                            $limit=$_SESSION['maxRow'];
                                            $start=$_SESSION['pgNum'];
                                            $end = $limit * $page;
                                            if($end<=$total_data){
                                            echo $string = "Showing ". $start ." to ". $end ." of ". $total_data ." records";
                                            }else if($total_data!=0){
                                            $start=1;
                                            $string = "Showing ". $start ." to ". $total_data ." of ". $total_data ." records"; 
                                            //$string = "";
                                            }else if($total_data==0){
                                            $start=0;
                                            $string = "Showing ". $start ." to ". $total_data ." of ". $total_data ." records"; 
                                            //$string = "";
                                            }

                                            $output1 = '
                                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">'.$string.'</div>
                                            <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                                <div class="pagination-container">
                                                    <nav>
                                                        <ul class="pagination">';

                                            $total_links = ceil($total_data/$limit);
                                            $previous_link = '';
                                            $next_link = '';
                                            $page_link = '';
                                            $page_array=array();
                                            //echo $total_links;

                                            if($total_links > 4)
                                            {
                                              if($page < 5)
                                              {
                                                for($count = 1; $count <= 5; $count++)
                                                {
                                                  $page_array[] = $count;
                                                }
                                                $page_array[] = '...';
                                                $page_array[] = $total_links;
                                              }
                                              else
                                              {
                                                $end_limit = $total_links - 5;
                                                if($page > $end_limit)
                                                {
                                                  $page_array[] = 1;
                                                  $page_array[] = '...';
                                                  for($count = $end_limit; $count <= $total_links; $count++)
                                                  {
                                                    $page_array[] = $count;
                                                  }
                                                }
                                                else
                                                {
                                                  $page_array[] = 1;
                                                  $page_array[] = '...';
                                                  for($count = $page - 1; $count <= $page + 1; $count++)
                                                  {
                                                    $page_array[] = $count;
                                                  }
                                                  $page_array[] = '...';
                                                  $page_array[] = $total_links;
                                                }
                                              }
                                            }
                                            else
                                            {
                                              for($count = 1; $count <= $total_links; $count++)
                                              {
                                                $page_array[] = $count;
                                              }
                                            }

                                            for($count = 0; $count < count($page_array); $count++)
                                            { 
                                              if($page == $page_array[$count])
                                              {
                                                $page_link .= '
                                                <li class="page-item active">
                                                  <a class="page-link" href="#" data-page="'.$page_array[$count].'">'.$page_array[$count].'<span class="sr-only">(current)</span></a>
                                                </li>
                                                ';

                                                $previous_id = $page_array[$count] - 1;
                                                if($previous_id > 0)
                                                {
                                                  $previous_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$previous_id.'" onClick="navPage('.$previous_id.')">Previous</a></li>';
                                                }
                                                else
                                                {
                                                  $previous_link = '
                                                  <li class="page-item disabled">
                                                    <a class="page-link" href="#">Previous</a>
                                                  </li>
                                                  ';
                                                }
                                                $next_id = $page_array[$count] + 1;
                                                if($next_id >= $total_links)
                                                {
                                                  $next_link = '
                                                  <li class="page-item disabled">
                                                    <a class="page-link" href="#">Next</a>
                                                  </li>
                                                    ';
                                                }
                                                else
                                                {
                                                  $next_link = '<li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$next_id.'" onClick="navPage('.$next_id.')">Next</a></li>';
                                                }
                                              }
                                              else
                                              {
                                                if($page_array[$count] == '...')
                                                {
                                                  $page_link .= '
                                                  <li class="page-item disabled">
                                                      <a class="page-link" href="#">...</a>
                                                  </li>
                                                  ';
                                                }
                                                else
                                                {
                                                  $page_link .= '
                                                  <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page_number="'.$page_array[$count].'" onClick="navPage('.$page_array[$count].')">'.$page_array[$count].'</a></li>
                                                  ';
                                                }
                                              }  
                                            }

                                            $output1 .= $previous_link . $page_link . $next_link;
                                            echo $output1 .= '</ul>
                                                    </nav>
                                                </div>
                                            </div>';
                                            ?>
                                        </div>
                                        
                                                    
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="panel-body">
                                        <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12" id="tot_colection">
                                        <p style="font-weight: bold;">Total Collect:<?= number_format((float)$tot_colection, 2, '.', ''); ?></p>
                                        <input type="hidden" name="total_collect" id="total_collect" value="<?php echo $tot_colection;?>">
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="text-align:right;">
                                        <input type="submit" name="mapping_submit" value="Submit" class="btn btn-success">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <script>
        function Check_coleection(){
           var total_collect = $('#total_collect').val(); 
           var paid_val = $('#paid_val').val();
           if(total_collect!=paid_val){
            alert("Paid Value And total collection is not same!");
            return false;
           }else{
            return true;
           }
        }

        function load_data(current, start){ 
                var limit = $('#maxRows').val();

                var start= "<?php echo $_SESSION['pgNum'];?>";
                // Search panel section..............
                var ei_no = $('#ei_no').val();
                var client_id = $('#client_id').val();
                var paymnt_id = $('#paymnt_id').val();
                var pay_collec_id = $('#pay_collec_id').val();
                var paid_val = $('#paid_val').val();
                
                if(ei_no!=''){
                    query1= " AND bpr_ei.`EI_inv_no` LIKE '%"+ei_no+"%'";
                    query2= " AND pr_ei.`EI_inv_no` LIKE '%"+ei_no+"%'";
                }else{
                    query1="";
                    query2= "";
                }
               
                //alert("hii");
                $.ajax({
                    url:"get_Ei_dtl_table_data.php",
                    method:"POST",                   
                    data:{type:1,query1:query1,query2:query2,client_id:client_id,paymnt_id:paymnt_id,pay_collec_id:pay_collec_id,paid_val:paid_val,page:current,limit:limit,start:start},
                    dataType: 'text',
                    success:function(data)
                    {
                        //alert(data);
                        $('#ei_dtl').html(data);

                        get_Pagination();
                    }
                });
            } 

            function get_Pagination(){

                var start= "<?php echo $_SESSION['pgNum'];?>";
                var ei_no = $('#ei_no').val();
                var client_id = $('#client_id').val();
                var paymnt_id = $('#paymnt_id').val();
                var pay_collec_id = $('#pay_collec_id').val();
                var paid_val = $('#paid_val').val();
                
                if(ei_no!=''){
                    query1= " AND bpr_ei.`EI_inv_no` LIKE '%"+ei_no+"%'";
                    query2= " AND pr_ei.`EI_inv_no` LIKE '%"+ei_no+"%'";
                }else{
                    query1="";
                    query2= "";
                }
               
                //alert("hii");
                $.ajax({
                    url:"get_Ei_dtl_table_data.php",
                    method:"POST",                   
                    data:{type:2,query1:query1,query2:query2,client_id:client_id,paymnt_id:paymnt_id,pay_collec_id:pay_collec_id,paid_val:paid_val,start:start},
                    dataType: 'text',
                    success:function(data)
                    {
                        //alert(data);
                        $('#rows_count').html(data);
                    }
                });

            }
            function navPage(current){
                  $('li.page-item').removeClass('active');
                  
                  $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
                load_data(current);
             }        
        </script>
   <?php require_once('../footer.php'); ?>
   </div>
   <script src="../js/metisMenu.min.js"></script>
   <script src="../js/startmin.js"></script>
</body>

</html>