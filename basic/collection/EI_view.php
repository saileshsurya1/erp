<?php 
    require_once('../config.php'); 
    require_once('../auth.php');
    require_once('collection_approver.php'); 
    include "function.php";
    $db = new collectionFun($con);
    $sessionid=$_SESSION['ERP_SESS_ID'];
    
    $apprv_qry = $db->collection_approver(); //from function.php
    //echo "<pre>";print_r($apprv_qry);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>VIEW</title>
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
        <link href="https://kit-pro.fontawesome.com/releases/v6.2.0/css/pro.min.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/custom-menu.css" rel="stylesheet">
        <link href="<?php echo SITE_URL; ?>/basic/css/responsive.css" rel="stylesheet">
        <!-- jQuery -->
        <script src="../js/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="../js/bootstrap.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>
        <!-- Data tables-->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
        <!-- // -->
        <link rel="shortcut icon" href="../images/favicon.png" />
        <!--Clock-->
        <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    </head>
    <body>
        <?php 
            if( isset($_GET['view_id']) ){
                $view_id = $_GET['view_id'];
                $tab_type = $_GET['tabtype'];
             
                if ( isset($_GET['msg']) ) {
                    if ( $_GET['msg']=='1' ) { ?>
                        <div class="alert alert-success alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Successfully!</strong> Updated Status.
                        </div>
                    <?php }
                    if ( $_GET['msg']=='2' ) { ?>
                        <div class="alert alert-danger alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Unable to !</strong> Updated Status.
                        </div>
                    <?php }
                    if ( $_GET['msg']=='3' ) { ?>
                        <div class="alert alert-warning">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>Invoice Number!</strong> Already Exist.
                        </div>
                    <?php }
                }
            }  
            
            $sql_client = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE id ='".$view_id."' ");
            $fetch_client = mysqli_fetch_object($sql_client);
            
            $ei_invno = $fetch_client->EI_inv_no;
            $prj_id = $fetch_client->project_id;
            $sub_prj_id = $fetch_client->sp_id;
            $sql_client_det= mysqli_query($con,"SELECT cust.* , p_ord.orgn_name
                   FROM fin_customers AS cust
                   LEFT JOIN prj_order AS p_ord ON (cust.id = p_ord.client_name OR  cust.companynm = p_ord.client_name)
                   LEFT JOIN prj_order_details AS p_ord_det ON p_ord.`unique_id` = p_ord_det.`unique_id`
                   WHERE cust.id='".$fetch_client->client_id."' AND p_ord.project_name = '".$prj_id."' AND p_ord_det.`sp_name` = '".$sub_prj_id."'");
            $row_clnt_det = mysqli_fetch_object($sql_client_det);
            $org_id = $row_clnt_det->orgn_name;
            
            $sql= mysqli_query($con,"SELECT id,organisation FROM `prj_organisation` WHERE id='".$org_id."' ");
            $row = mysqli_fetch_object($sql);
        ?>
        <section class="top-sec">
            <!-- container start-->
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div id="print_header" class="text-right">
                            <!-- <input type="button" value="Print"  class="btn btn-primary" onclick="printDiv_EI('print')">  -->
                            <input type="button" value="Download"  class="btn btn-info" onclick="printDiv_EI('dwnload')"> 
                            <?php if( isset($_GET['redirect_to']) ){ ?>
                            <a href="<?php echo SITE_URL ?>/basic/approvals/pendingapprovals.php" class="btn btn-warning btn-xs fw-bolder">Back To List</a>
                            <?php }else { ?>
                            <button onClick="window.location.href='EI_list.php'" class="btn btn-warning btn-xs fw-bolder">Back To List</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- print_body_EI start -->
                    <div id="print_body_EI">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder" style="text-align: center;margin-bottom: 0px;">TAX INVOICE</h4>
                            <h5 class="fw-bolder" style="text-align: center;margin: 0px;"><?php echo $row->organisation;?></h5>
                            <p class="fw-bolder" style="text-align: center; margin-bottom: 0px;">A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</p>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div style="border:1px solid black;">
                            
                                <table class="table table-striped">
                                    <tr>
                                        <th>ORG NAME</th>
                                        <td><?php echo $row->organisation;?></td>
                                        <?php if( $sql_client->num_rows > 0 ) { ?>
                                            <th>INV NO.</th>
                                            <td><?php if ( $fetch_client->EI_inv_no!='' ) { echo $fetch_client->EI_inv_no; } ?></td>
                                            <th>DATE</th>
                                            <td>
                                                <?php if ( $fetch_client->EI_invoice_date!='0000-00-00' ) { echo $fetch_client->EI_invoice_date; }?>
                                            </td>
                                        <?php } ?>
                                    </tr>
                                    <tr>
                                        <?php
                                            $sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,prj_billprint_ei z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
                                            $fetch_add = mysqli_fetch_object($sql_add);
                                        ?>
                                        <th>BILL ADDRESS</th>
                                        <td><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;?></td>
                                        <?php
                                            $sql_wono = mysqli_query($con,"SELECT x.*,z.sp_name,y.* FROM prj_billprint_ei x,prj_order y,prj_order_details z  WHERE x.project_id=y.project_name AND y.unique_id=z.unique_id AND z.sp_name=x.sp_id AND x.id='$view_id'");
                                            $fetch_wono = mysqli_fetch_object($sql_wono);
                                        ?>
                                        <th>WO- NO.</th>
                                        <td><?php echo $fetch_wono->pono;?></td>
                                        <th>DATE</th>
                                        <td><?php echo $fetch_wono->loa_date;?></td>
                                    </tr>
                                    <tr>
                                        <th>GSTIN NO.</th>
                                        <td><?php echo $fetch_add->gst_no?></td>
                                        <th>AGMT NO.</th>
                                        <td></td>
                                        <th>DATE</th>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <th>CONTACT NO.</th>
                                        <td></td>
                                        <th>Email:</th>
                                        <td colspan="3"></td>
                                    </tr>
                                </table>
                            </div>
                            <div style="border: 1px solid black;margin-top:5px;">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <table width="100%" class="table table-striped ">
                                            <tr>
                                                <th style="text-align: center;" colspan="6">BILL TO</th>
                                            </tr>
                                            <tr>
                                                <th>CLIENT NAME</th>
                                                <td><?php echo $row_clnt_det->companynm;?></td>
                                                <th>GSTIN NO.</th>
                                                <td><?php echo $row_clnt_det->gstin;?></td>
                                                <th>PHONE NO.</th>
                                                <td><?php echo $row_clnt_det->mobileno;?></td>
                                            </tr>
                                            <tr>
                                                <th>ADDRESS</th>
                                                <td colspan="5"><?php echo $row_clnt_det->biladd;?></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        <table width="100%" class="table table-striped">
                                            <tr>
                                                <th style="text-align: center;" colspan="6">SHIP TO</th>
                                            <tr>
                                                <th>CLIENT NAME</th>
                                                <td><?php echo $row_clnt_det->companynm;?></td>
                                                <th>GSTIN NO.</th>
                                                <td><?php echo $row_clnt_det->gstin;?></td>
                                                <th>PHONE NO.</th>
                                                <td><?php echo $row_clnt_det->mobileno;?></td>
                                            </tr>
                                            <tr>
                                                <th>ADDRESS</th>
                                                <td colspan="5"><?php echo $row_clnt_det->biladd;?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div style="margin-top:5px;border:1px solid black;" class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="bg-dark">
                                            <th>SL.NO</th>
                                            <th>PI Invoice</th>
                                            <th>BM/HABIT.</th>
                                            <th>BILL AGAINST</th>
                                            <th>PARTICULARS</th>
                                            <th>HSN/SAC</th>
                                            <th>QTY</th>
                                            <th>UOM</th>
                                            <th>RATE</th>
                                            <th>IGST %</th>
                                            <th>CGST %</th>
                                            <th>SGST %</th>
                                            <th>BASIC REQ %</th>
                                            <th>TAXABLE AMOUNT</th>
                                            <th>GST AMT</th>
                                            <th>TOTAL AMT</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            $i = 0;
                                            $WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;
                                            $TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;
                                            
                                            $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$prj_id."' AND sproject_id='".$sub_prj_id."' ");
                                            $res_mng_tow = mysqli_fetch_object($for_mng_tow);
                                            
                                            if($ei_invno==''){
                                                $billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE bill_id='".$view_id."' AND bill_type='EI' AND EI_inv_no='' "); //for direct EI when EI inv no is null
                                            }else{
                                                $billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_invno."' ");
                                                $billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_invno."' ");                   
                                            }                                 
                                            
                                            foreach ($billprint_ei_dtl as $key => $bpr_ei_dtl) {
                                                // echo "<pre>"; print_r($bpr_ei_dtl);
                                                $EIunique_id = $bpr_ei_dtl['unique_id'];
                                                $PI_inv_no = $bpr_ei_dtl['PI_inv_no'];
                                                //echo "SELECT * FROM prj_amt_details_ei WHERE unique_id='".$EIunique_id."' ";
                                                $WS_amt_details = mysqli_query($con,"SELECT * FROM prj_amt_details_ei WHERE unique_id='".$EIunique_id."' ");                                         
                                                
                                                while( $fetch_WS_amt = mysqli_fetch_object($WS_amt_details) ) {
                                                    // echo "<pre>"; print_r($fetch_WS_amt);  
                                                    $i++;
                                            
                                                    if ( $fetch_WS_amt->bill_against == '1' ) {

                                                        $bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc, bms_work_uom FROM  prj_bms_work_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
                                            
                                                        $res_bm_work = mysqli_fetch_object($bm_work);
                                            
                                                        $bm_name = $res_bm_work->bms_work;
                                            
                                                        $hsn = $res_bm_work->bms_work_ssc;
                                            
                                                        $uom = $res_bm_work->bms_work_uom;
                                                    }   
                                            
                                                    if ( $fetch_WS_amt->bill_against == '2' ) {

                                                        $bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc, bms_supply_uom FROM  prj_bms_supply_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
                                            
                                                        $res_bm_supply = mysqli_fetch_object($bm_supply);
                                            
                                                        $bm_name = $res_bm_supply->bms_supply;
                                            
                                                        $hsn = $res_bm_supply->bms_supply_ssc;
                                            
                                                        $uom = $res_bm_supply->bms_supply_uom;
                                                    }
                                            
                                                    $rate = $fetch_WS_amt->rate;
                                                    $total_unit = $fetch_WS_amt->total_unit;
                                                    $basic_req_id = $fetch_WS_amt->basic_req_prcnt;
                                            
                                                    $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_req_id."' AND type='".$fetch_WS_amt->bill_against."' ");
                                                    $res_bms_billing = mysqli_fetch_object($prj_bms_billing);
                                            
                                                    $basic_per = $res_bms_billing->billing_per;
                                            
                                                    $get_taxamount = $total_unit * $rate ;
                                            
                                                    if ( $fetch_WS_amt->bill_against == '1') {
                                                        $bill_against = 'WORK';
                                                    }
                                            
                                                    if ( $fetch_WS_amt->bill_against == '2') {
                                                        $bill_against = 'SUPPLY';
                                                    } ?>
                                                    <tr>
                                                        <td><?php echo $i;?></td>
                                                        <td><?= $PI_inv_no ?></td>
                                                        <td><?= $bm_name ?></td>
                                                        <td><?= $bill_against ?></td>
                                                        <td><?php $particular = $fetch_WS_amt->bms_desc;echo $particular;?></td>
                                                        <td><?= $hsn ?></td>
                                                        <td><?php echo $total_unit;?></td>
                                                        <td><?= $uom ?></td>
                                                        <td><?php echo $rate;?></td>
                                                        <td>
                                                            <?php
                                                                $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->igst'");
                                                                $fetch_igst = mysqli_fetch_object($sql_gstslab);
                                                                
                                                                $IGST = ( $sql_gstslab->num_rows>0 ) ? $fetch_igst->gstslab : '';
                                                                echo $IGST;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->cgst'");
                                                                $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                                                
                                                                $CGST = ( $sql_gstslab1->num_rows>0 ) ? $fetch_cgst->gstslab : '';
                                                                echo $CGST;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");
                                                                $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                                                
                                                                $SGST = ( $sql_gstslab2->num_rows>0 ) ? $fetch_sgst->gstslab : '';
                                                                echo $SGST;
                                                            ?>
                                                        </td>
                                                        <td><?php echo $basic_per ;?></td>
                                                        <td><span class="tax_amt"><?php echo number_format((float)$get_taxamount, 2, '.', '');?></span></td>
                                                        <td>
                                                            <?php 
                                                                if ( $fetch_WS_amt->igst!=0 ) {
                                                                    $isgt_value = $fetch_igst->intstrate;
                                                                    $gst_val = ($get_taxamount * $isgt_value / 100) ;
                                                                }
                                                                
                                                                if ( $fetch_WS_amt->cgst!=0 && $fetch_WS_amt->sgst!=0 ) {
                                                                    $cgst_value = $fetch_cgst->intstrate;
                                                                    $sgst_value = $fetch_sgst->intstrate;
                                                                    $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100) ;
                                                                }
                                                                ?>
                                                            <span class="gst_val"><?php echo number_format((float)$gst_val, 2, '.', '');?></span>
                                                        </td>
                                                        <td>
                                                            <?php $total_amount = $get_taxamount + $gst_val; ?>
                                                            <span class="grand_total"><?php echo number_format((float)$total_amount, 2, '.', '');?></span>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $WStot_tax_amnt += $get_taxamount; 
                                                    $WStotal_gst_val += $gst_val;
                                                    $WSgrand_total += $total_amount; 
                                                }
                                            
                                                $trial_amt_details =mysqli_query($con,"SELECT * FROM prj_amt_trial_details_ei WHERE unique_id='".$EIunique_id."' ");
                                            
                                                while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) ) {
                                                    // echo "<pre>"; print_r($fetch_Trial_amt);
                                            
                                                    //$i = $WS_amt_details->num_rows; 
                                                    $i++;
                                                    
                                                    $hsn = '-';
                                                    
                                                    $uom = '-';
                                                    
                                                    $habitate_name = $fetch_Trial_amt->habitate;
                                                    
                                                    $rate = $fetch_Trial_amt->rate;
                                                    
                                                    $total_unit = $fetch_Trial_amt->total_unit;
                                                    
                                                    $basic_req_prcnt = $fetch_Trial_amt->basic_req_prcnt;
                                                    
                                                    // $gst_req_prcnt = $fetch_Trial_amt->gst_req_prcnt ;
                                                    
                                                    $get_taxamount = $total_unit * $rate ; ?>
                                                    <tr>
                                                        <td><?php echo $i;?></td>
                                                        <td><?= $PI_inv_no ?></td>
                                                        <td><?= $habitate_name ?></td>
                                                        <td>TRIAL RUN</td>
                                                        <td><?php $particular = '-';echo $particular; ?></td>
                                                        <td><?= $hsn ?></td>
                                                        <td><?php echo $total_unit;?></td>
                                                        <td><?= $uom ?></td>
                                                        <td><?php echo $rate;?></td>
                                                        <td>
                                                            <?php
                                                                $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_Trial_amt->igst'");
                                                                $fetch_igst = mysqli_fetch_object($sql_gstslab);
                                                                
                                                                $IGST = ( $sql_gstslab->num_rows>0 ) ? $fetch_igst->gstslab : '';
                                                                echo $IGST;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_Trial_amt->cgst'");
                                                                $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                                                
                                                                $CGST = ( $sql_gstslab1->num_rows>0 ) ? $fetch_cgst->gstslab : '';
                                                                echo $CGST;
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_Trial_amt->sgst'");
                                                                $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                                                
                                                                $SGST = ( $sql_gstslab2->num_rows>0 ) ? $fetch_sgst->gstslab : '';
                                                                echo $SGST;
                                                            ?>
                                                        </td>
                                                        <td><?php echo $basic_req_prcnt ;?></td>
                                                        <td><span class="tax_amt"><?php echo number_format((float)$get_taxamount, 2, '.', '');?></span></td>
                                                        <td>
                                                            <?php 
                                                                if ( $fetch_Trial_amt->igst!=0 ) {
                                                                    $isgt_value = $fetch_igst->intstrate;
                                                                    $gst_val = ($get_taxamount * $isgt_value / 100) ;
                                                                }
                                                                
                                                                if ( $fetch_Trial_amt->cgst!=0 && $fetch_Trial_amt->sgst!=0 ) {
                                                                    $cgst_value = $fetch_cgst->intstrate;
                                                                    $sgst_value = $fetch_sgst->intstrate;
                                                                    $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100);
                                                                }
                                                            ?>
                                                            <span class="gst_val"><?php echo number_format((float)$gst_val, 2, '.', '');?></span>
                                                        </td>
                                                        <td><?php $total_amount = $get_taxamount + $gst_val;?>
                                                            <span class="grand_total"><?php echo number_format((float)$total_amount, 2, '.', '');?></span>
                                                        </td>
                                                    </tr>
                                                    <?php                                             
                                                    $TRLtot_tax_amnt += $get_taxamount; 
                                                    $TRLtotal_gst_val += $gst_val;
                                                    $TRLgrand_total += $total_amount; 
                                                }
                                            }
                                            
                                            $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;
                                            $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;
                                            $grand_total = $WSgrand_total + $TRLgrand_total;
                                            ?>
                                        <tr>
                                            <td colspan="13" style="text-align:right;"><b>TOTAL</b></td>
                                            <td>                 
                                                <b id="tot_tax_amt" style="float:right;"><?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?></b>
                                            </td>
                                            <td><b id="gst_amnt"><?= number_format((float)$total_gst_val, 2, '.', ''); ?></b></td>
                                            <td><b id="grandtot_amnt"><?= number_format((float)$grand_total, 2, '.', ''); ?></b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="16"><b>AMOUNT IN WORDS :</b><?php echo $db->AmountInWords($grand_total);?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div style="margin-top:5px;border:1px solid black;">
                                <table>
                                    <tbody>
                                        <tr>
                                            <th>Note : </th>
                                        </tr>
                                        <tr>
                                            <td><?php echo $fetch_client->EI_msg;?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div style="margin-top: 5px;border: 1px solid black;">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-4">
                                        <h5>Terms & Conditions:</h5>
                                        <br>
                                        <!-- To get state -->
                                        <?php
                                            $billing_from = $fetch_client->billing_from;

                                            $get_state = mysqli_query($con,"SELECT * FROM prj_state WHERE id ='".$billing_from."' ");
                                            $get_result = mysqli_fetch_object($get_state);
                                            $statename = $get_result->sname;
                                            ?>
                                        <h6>1:All Disputes are subjected To <?=$statename?> jurisdiction only.</h6>
                                        <h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>
                                    </div>
                                    <div class="col-lg-4 col-md-5 col-sm-5">
                                        <img src="images/surya-barcode.png" class="img-thumbnail" alt="">
                                    </div>
                                    <div class="col-lg-4 col-md-3 col-sm-3">
                                        <h6 class="text-center"><b>For <?php echo $row->organisation;?></b></h6>
                                        <div class="text-center">
                                            <?php if ($org_id=='4') { //surya international enterprise ?>
                                                <img src="images/surya-international-entrp-stamp.png" class="img-thumbnail" style="width:90px">
                                            <?php }
                                                
                                            if ($org_id=='2') { //suryam international ?>
                                                <img src="images/suryam-international-stamp.png" class="img-thumbnail" style="width:90px">
                                            <?php } ?>
                                        </div>
                                        <h6 class="text-center"><b>Authorised Signatory</b></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- print_body_EI End -->
                </div>
                <div class="row">
                    <div class="col-lg-12 mt-2">
                        <div class="alert alert-info">
                            <h3>PI Details</h3>
                        </div>
                    </div>
                    <?php 
                        $project = mysqli_query($con, "SELECT * FROM prj_project WHERE id='".$prj_id."' ");
                        $res_prj_name = mysqli_fetch_object($project);
                        
                        $subproject = mysqli_query($con, "SELECT * FROM prj_subproject WHERE id='".$sub_prj_id."' ");
                        $res_subprj_name = mysqli_fetch_object($subproject);
                        
                        $prj_name = $res_prj_name->pname;
                        $subprj_name = $res_subprj_name->spname;                    
                        ?>
                    <div class="col-lg-12">
                        <div class="col-lg-3">
                            <label>PROJECT :</label>
                            <?=$prj_name ?>
                        </div>
                        <div class="col-lg-3">
                            <label>SUB PROJECT :</label>
                            <?=$subprj_name ?>
                        </div>
                        <div class="col-lg-3">
                            <label>ORGANIZATION :</label>
                            <?=$row->organisation ?>
                        </div>
                        <div class="col-lg-3">
                            <label>CLIENT :</label>
                            <?=$row_clnt_det->companynm ?>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <th>Sl.no</th>
                                <th>Invoice No.</th>
                                <th>Invoice Date</th>
                                <th>Total Qty</th>
                                <th>Total PI Amount</th>
                            </thead>
                            <tbody>
                                <?php 
                                    $pi=0;
                                    foreach ($billprint_ei_dtl as $key => $bpr_ei_dtl) {

                                        $pi++;
                                        $PIunique_id = $bpr_ei_dtl['unique_id'];
                                        $PI_inv_no = $bpr_ei_dtl['PI_inv_no'];
                                        $PI_inv_dt = $bpr_ei_dtl['PI_inv_dt'];
                                    
                                        if ($PI_inv_no!='') {
                                        
                                            $work_qty_qry = mysqli_query($con,"SELECT SUM(total_unit) AS work_qty FROM `prj_amt_details` WHERE unique_id = '".$PIunique_id."' AND bill_against=1 ");
                                            $res_work_qty = mysqli_fetch_object($work_qty_qry);
                                    
                                            $supply_qty_qry = mysqli_query($con,"SELECT SUM(total_unit) AS supply_qty FROM `prj_amt_details` WHERE unique_id = '".$PIunique_id."' AND bill_against=2 ");
                                            $res_supply_qty = mysqli_fetch_object($supply_qty_qry);
                                    
                                            $trail_qty_qry = mysqli_query($con,"SELECT SUM(total_unit) AS trl_unt FROM `prj_amt_trial_details` WHERE unique_id = '".$PIunique_id."' AND bill_against=3 ");
                                            $res_trail_qty = mysqli_fetch_object($trail_qty_qry);
                                    
                                            $Work_qty = ($res_work_qty->work_qty!='') ? $res_work_qty->work_qty : 0 ;
                                            $Supply_qty = ($res_supply_qty->supply_qty!='') ? $res_supply_qty->supply_qty : 0 ;
                                            $trail_qty = ($res_trail_qty->trl_unt!='') ? $res_trail_qty->trl_unt : 0 ;
                                    
                                            $sql_WSPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS WSPI_amount FROM `prj_amt_details` WHERE unique_id = '".$PIunique_id."' ");
                                            $res_WSPI_amount = mysqli_fetch_object($sql_WSPI_amount);
                                            $WS_PIamnt = ($res_WSPI_amount->WSPI_amount !='') ? $res_WSPI_amount->WSPI_amount : 0;
                                    
                                            $sql_trlPI_amount = mysqli_query($con,"SELECT SUM( amount ) AS trailPI_amount FROM `prj_amt_trial_details` WHERE unique_id = '".$PIunique_id."' ");
                                            $res_trlPI_amount = mysqli_fetch_object($sql_trlPI_amount); 
                                            $trl_PIamnt = ($res_trlPI_amount->trailPI_amount !='') ? $res_trlPI_amount->trailPI_amount : 0;
                                    
                                            $total_PIamont = $WS_PIamnt + $trl_PIamnt; ?>
                                            <tr>
                                                <td><?= $pi; ?></td>
                                                <td><?= $PI_inv_no ?></td>
                                                <td><?= date('d-m-Y',strtotime($PI_inv_dt)); ?></td>
                                                <td>
                                                    <?= $Work_qty + $Supply_qty + $trail_qty ?>
                                                    <br>
                                                    (<span style="color: blue;">Work = <?=$Work_qty?></span>, <span style="color: blue;">Supply = <?=$Supply_qty?></span>, <span style="color: blue;">Trial = <?=$trail_qty?></span> )   
                                                </td>
                                                <td><?= $total_PIamont; ?></td>
                                            </tr>
                                        <?php } else { ?>
                                            <tr>
                                                <td colspan="5" style="text-align:center; color: blue;"><b>DIRECT EI</b></td>
                                            </tr>
                                        <?php }
                                    } 
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- FOR APPROVE PROCESS DIV START-->
                <?php 
                    if ( (in_array($sessionid, $first_approver['dept_head']) && $fetch_client->approve_status=='0') || (in_array($sessionid, $second_approver['dept_head']) && $fetch_client->approve_status=='1') || (in_array($sessionid, $third_approver['dept_head'] ) && $fetch_client->approve_status=='4') ) {

                        if ( $tab_type=='pending_bill' ) { ?>

                            <div class="row" style="margin: 20px auto;">
                                <form method="POST" class="row" action="collection_webapi/update_sts_bpr.php">
                                    <div class="col-lg-3">
                                        <label>Status</label> 
                                        <select name="bp_status" class="form-control" required >
                                            <option value="">--SELECT STATUS--</option>
                                            <?php if ( in_array($sessionid, $first_approver['dept_head']) && $fetch_client->approve_status=='0' ) { ?>

                                                <option value="1">Approve</option>
                                                <option value="2">Recheck</option>
                                                <option value="3">Reject</option>
                                            <?php }

                                            if ( in_array($sessionid, $second_approver['dept_head']) && $fetch_client->approve_status=='1' ) {?>

                                                <option value="4">Approve</option>
                                                <option value="5">Recheck</option>
                                                <option value="6">Reject</option>
                                            <?php }

                                            if ( in_array($sessionid, $third_approver['dept_head']) && $fetch_client->approve_status=='4' ) {?>

                                                <option value="7">Approve</option>
                                                <option value="8">Recheck</option>
                                                <option value="9">Reject</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-lg-3">
                                        <label>Message</label>
                                        <textarea class="form-control" name="msg_vw_page"></textarea>
                                    </div>
                                    <input type="hidden" name="ei_inv_no" value="<?= $ei_invno; ?>">
                                    <input type="hidden" name="view_id" value="<?= $view_id; ?>">
                                    <input type="hidden" name="tab_type" value="<?= $tab_type; ?>">
                                    <input type="hidden" name="bill_type_view" value="EI">
                                    <input class="btn btn-primary col-md-2" type="submit" name="update_status_view_EI" value="UPDATE STATUS">
                                </form>
                            </div>

                        <?php }
                    }
                ?>
                <!-- FOR APPROVE PROCESS DIV END-->

                <!-- FOR INVOICE ENTRY DIV START-->
                <?php 
                    if ( $tab_type=='invoice_bill' ) {

                        if ( (in_array($sessionid, $first_approver['dept_head']) && $fetch_client->approve_status=='7' && $fetch_client->EI_inv_no=='') ) { ?>

                            <div class="row" style="margin: 20px auto;">
                                <form method="POST" class="row" action="collection_webapi/update_invoice_bpr.php">
                                    <?php 
                                    $invoice_no = ($fetch_client->EI_inv_no!='') ? $fetch_client->EI_inv_no : '';
                                    $invoice_date = ($fetch_client->EI_invoice_date!='') ? $fetch_client->EI_invoice_date : '';
                                    $inv_no_read = ($fetch_client->EI_inv_no!='') ? 'readonly' : '';
                                    $inv_dt_read = ($fetch_client->EI_invoice_date!='0000-00-00') ? 'readonly' : '';
                                    ?>
                                    <div class="col-lg-3" id="inv_no_div">
                                        <label>Invoice No.</label> 
                                        <input type="text" name="inv_no" class="form-control" value="<?= $invoice_no ?>" <?= $inv_no_read ?> autocomplete="off" required>
                                    </div>

                                    <div class="col-lg-3" id="inv_dt_div">
                                        <label>Invoice Date</label> 
                                        <input type="date" name="inv_dte" class="form-control" value="<?= $invoice_date ?>" <?= $inv_dt_read ?> autocomplete="off" required>
                                    </div>

                                    <input type="hidden" name="view_id" value="<?= $view_id; ?>">
                                    <input type="hidden" name="tab_type" value="<?= $tab_type; ?>">
                                    <input type="hidden" name="bill_type_view" value="EI">

                                    <input class="btn btn-primary col-md-2" type="submit" name="update_invoice_EI" value="UPDATE INVOICE">
                                </form>
                            </div>
                        <?php }
                    }
                ?>
                <!-- FOR INVOICE ENTRY DIV END-->

                <!-- FOR Approval Details DIV START-->
                <div class="row">
                    <div class="col-lg-12">
                        <legend><h5><b>Approval Details: </b></h5></legend>
                        <table class="table table-bordered table-striped table-hover">
                            <thead style="background: #c3c3c3;">
                                <tr>
                                    <th>Action</th>
                                    <th>Actions By</th>
                                    <th>Actions On</th>
                                    <th>Message</th>
                                    <th>Bill Type</th>
                                </tr>
                            </thead>
                            <tbody> 
                            <?php $rasised_by = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_client->prprd_by_id."' ");
                                $fetch_rasised_by = mysqli_fetch_object($rasised_by); ?>
                                <tr>
                                    <td><b>Raised By</b></td>
                                    <td><?php echo $fetch_rasised_by->fullname; ?></td>
                                    <td><?php echo date('d-m-Y', strtotime($fetch_client->created_date)); ?></td>
                                    <td><?php  echo $fetch_client->EI_msg; ?></td>
                                    <td>EI</td>
                                </tr>

                                <?php $approve_detail = mysqli_query($con,"SELECT * FROM coll_ei_aprv WHERE ei_id='".$view_id."' AND bill_type='EI' ");
                                if( $approve_detail->num_rows>0 ){
                                    while( $fetch_appv_det=mysqli_fetch_object($approve_detail) ){ 

                                        $emp_name = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_appv_det->aprvr_id."' ");
                                        $res_emp_name = mysqli_fetch_object($emp_name); ?>

                                        <tr>
                                            <td>
                                                <?php

                                                  if($fetch_appv_det->aprvr_stg=='1'){ 
                                                    $status='First Approved';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='2'){
                                                    $status='First Recheck';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='3'){ 
                                                    $status='First Rejected';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='4'){ 
                                                    $status='Second Approved';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='5'){
                                                    $status='Second Recheck';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='6'){ 
                                                    $status='Second Rejected';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='7'){ 
                                                    $status='Final Approved';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='8'){
                                                    $status='Final Recheck';
                                                  }

                                                  if($fetch_appv_det->aprvr_stg=='9'){ 
                                                    $status='Final Rejected';
                                                  }

                                                  echo  '<b>'.$status.'</b>';
                                                ?>

                                            </td>
                                            <td><?php  echo $res_emp_name->fullname; ?></td>
                                            <td><?php  echo date('d-m-Y', strtotime($fetch_appv_det->dt)); ?></td>
                                            <td><?php  echo $fetch_appv_det->msg; ?></td>
                                            <td><?php  echo $fetch_appv_det->bill_type; ?></td>
                                        </tr>
                                <?php  } 
                                }   ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- FOR Approval Details DIV START-->

                <!-- Modal -->
                <form method="POST" action="collection_webapi/download_billview.php" target="_blank">
                    <div class="modal fade" id="dummyModal" role="dialog">
                        <div class="modal-dialog modal-md">

                            <!-- Modal content-->
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>

                                <div class="modal-body">
                                    <input type="hidden" name="view_id" value="<?= $view_id ?>">
                                    <input type="hidden" name="ei_inv_no" value="<?= $ei_invno ?>">
                                    <input type="hidden" name="bill_type" value="EI">

                                    <label>Want to hide column ?</label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="basic_hide_prnt" value="BASIC CONTRIBUTION">BASIC CONTRIBUTION
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="gst_hide_prnt" value="GST CONTRIBUTION">GST CONTRIBUTION
                                    </label>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" name="bl_vw_dwnl">Submit</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
                <!-- modal end -->

            </div>
            <!-- container end-->
        </section>
    </body>
</html>
<style type="text/css">
    .tax_amt, .amount, .gst_val, .grand_total,
    #tot_tax_amt, #tot_amnt, #gst_amnt, #grandtot_amnt {
    float: right;
    }
</style>
<script>
    function printDiv_EI(type) {

        if ( type == 'print' ) {

            var divContents = document.getElementById("print_body_EI").innerHTML;
            var a = window.open('', '', 'height=500, width=500');
            a.document.write('<html>');
            a.document.write('<body > <h1><br>');
            a.document.write(divContents);
            a.document.write('</body></html>');
            a.document.close();
            a.print();
        }

        if ( type == 'dwnload' ) {
            // alert();
            $('#dummyModal').modal();
        }
    }

    $(document).ready(function(){
    
        $('select[name="bp_status"]').on('change',function() {
            let status_id = $('select[name="bp_status"]').val();
    
            if ( status_id == '1' ) {

                // $('#inv_no_div, #inv_dt_div').show();
                $('input[name="inv_no"], input[name="inv_dte"]').prop('required',true);
            }else{
    
                // $('#inv_no_div, #inv_dt_div').hide();
                $('input[name="inv_no"], input[name="inv_dte"]').prop('required',false);
            }
        });

    });
</script>