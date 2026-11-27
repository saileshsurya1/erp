<?php 

    require_once('../config.php'); 

    require_once('../auth.php');
    require_once('collection_approver.php');
    include "function.php";

    $db = new collectionFun($con);

    $sessionid=$_SESSION['ERP_SESS_ID'];

?>

<!DOCTYPE html>

<html>

    <head>

        <title>PI VIEW</title>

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

        <script src="../js/bootstrap.min.js"></script>



        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.min.css">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.2.0/sweetalert2.all.min.js"></script>

        <!-- Data tables-->

        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

        <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

        <!-- // -->

        <!-- Custom CSS -->

        <link href="../css/startmin.css" rel="stylesheet">

        <link rel="shortcut icon" href="../images/favicon.png" />

        <!--Clock-->

        <script src="../js/clock.js" type="text/javascript"></script>

        <!--//Clock-->

    </head>

    <body>
        <style type="text/css">
            .float-end {
                float: right !important;
            }
            .pt-3 {
                padding-top: 8px!important;
            }
            .text-end {
                text-align: right!important;
            }
            .w-50{
                width:30% !important;
            }
            .w-100{
                width:100% !important;
            }
        </style>
        <?php

            if( isset($_GET['view_id']) )

            {

            	$view_id = $_GET['view_id'];

                $unique_id = $_GET['unique_id'];

                $tab_type = $_GET['tabtype'];



                if ( isset($_GET['msg']) ) 

                {

                    if ( $_GET['msg']=='1' ) 

                    {

                        ?>

                            <div class="alert alert-success alert-dismissible">

                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                                <strong>Successfully!</strong> Updated Status.

                            </div>

                        <?php

                    }



                    if ( $_GET['msg']=='2' ) 

                    {

                        ?>

                            <div class="alert alert-danger alert-dismissible">

                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                                <strong>Unable to !</strong> Updated Status.

                            </div>

                        <?php

                    }



                    if ( $_GET['msg']=='3' ) 

                    {

                        ?>

                            <div class="alert alert-warning">

                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>

                                <strong>Invoice Number!</strong> Already Exist.

                            </div>

                        <?php

                    }

                }

            }

        ?>



        <div id="page_print">

            <div id="print_header">

                <span style="float:right;">

                <!--<input type="button" value="Print"  class="btn btn-primary" onclick="printDiv('print')">--> 

                <input type="button" value="Download"  class="btn btn-info" onclick="printDiv('dwnload')"> 
                
                <?php
                if( isset($_GET['redirect_to']) )
                {
                    ?>
                    <a href="<?php echo SITE_URL ?>/basic/approvals/pendingapprovals.php" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</a>
                    <?php
                }
                else
                {
                    ?>
                    <button onClick="window.location.href='bill_list_approve.php'" class="btn btn-warning btn-xs" style="font-weight: bold;">Back To List</button>
                    <?php
                }
                ?>
                </span>	

            </div>



            <div id="print_body">

                <div class="full_page">

                    <div class="container">

                        <table width="100%">

                            <?php 

                            $sql_client = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id ='$view_id'");

                            $fetch_client = mysqli_fetch_object($sql_client);

                            

                            if( $sql_client->num_rows > 0 )

                            {

                            ?>

                                <tr>

                                    <td style="text-align:center;font-weight: bold;color:black;font-size:10px;">

                                        <h4>PROFORMA INVOICE</h4>

                                    </td>

                                </tr>

                            <?php 

                            }

                            ?>

                            <tr>

                                <?php

                                    $sql= mysqli_query($con,"SELECT x.*,y.organisation,y.stmp_id_pic FROM prj_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY y.organisation");

                                    $row = mysqli_fetch_object($sql);

                                ?>

                                <td style="text-align:center;font-weight:bold;color:black;">

                                    <p>

                                    <h5><?php echo $row->organisation;?> </h5>

                                    </p>

                                </td>

                            </tr>

                            <tr>

                                <td style="text-align:center;color:black;">

                                    <p style="font-size:90%;"><b>A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</b></p>

                                </td>

                            </tr>

                        </table>
                        <!-- <?php

                            $sql= mysqli_query($con,"SELECT x.*,y.organisation,y.stmp_id_pic,y.ltrhead_image FROM prj_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY y.organisation");

                            $row = mysqli_fetch_object($sql);

                        ?>
                        <div>

                        <img src="../master_fin/photo_id/<?php echo $row->ltrhead_image;?>" class="img-thumbnail" style="height:220px;width: 100%;"> 

                        </div> -->

                        <div style="border:1px solid black;">

                            <table width="100%" class="table table-striped">

                                <tr>

                                    <th>ORG NAME</th>

                                    <td><?php echo $row->organisation;?></td>

                                    <?php

                                    if( $sql_client->num_rows > 0 )

                                    {

                                    ?>

                                        <th>INV NO.</th>

                                        <td><?php echo $row->inv_no;?></td>

                                        <th> INV DATE</th>

                                        <td><?php echo $invoice_date = ($row->invoice_date=='0000-00-00')? "" : $row->invoice_date;?></td>

                                    <?php 

                                    } 

                                    ?>

                                </tr>

                                <tr>

                                    <?php

                                        $sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,prj_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND x.org_id=z.org_id AND z.id='$view_id'");

                                        $fetch_add = mysqli_fetch_object($sql_add);

                                        ?>

                                    <th>BILL ADDRESS</th>

                                    <td><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;?></td>

                                    <?php

                                        $sql_wono = mysqli_query($con,"SELECT x.*,z.sp_name,y.* FROM prj_billprint x,prj_order y,prj_order_details z  WHERE x.project_id=y.project_name AND y.unique_id=z.unique_id AND z.sp_name=x.sp_id AND x.id='$view_id'");

                                        $fetch_wono = mysqli_fetch_object($sql_wono);

                                    ?>

                                    <th>WO- NO.</th>

                                    <td><?php echo $fetch_wono->pono;?></td>

                                    <th> WO-DATE</th>

                                    <td><?php echo $fetch_wono->loa_date;?></td>

                                </tr>

                                <tr>

                                    <th>GSTIN NO.</th>

                                    <td><?php echo $fetch_add->gstn_no?></td>

                                    <th>AGMT NO.</th>

                                    <td></td>

                                    <th>AGMT DATE</th>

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

                        <div class="col-lg-12" style="border: 1px solid black;margin-top:5px;">

                            <div class="row">

                                <div class="col-lg-6">

                                    <table width="100%" class="table table-striped ">

                                        <tr>

                                            <th style="text-align: center;" colspan="6">BILL TO</th>

                                        </tr>

                                        <tr>

                                            <th>CLIENT NAME</th>

                                            <td>
                                                <?php 
                                                $prj_id = $fetch_client->project_id;
                                                $sub_prj_id = $fetch_client->sp_id;
                                                $client_sql = mysqli_query($con,"SELECT z.*, x.client_name, x.pono 
                                                FROM prj_order AS x
                                                LEFT JOIN `prj_order_details` AS y ON x.`unique_id` = y.`unique_id`
                                                LEFT JOIN fin_customers AS z ON (z.id = x.client_name OR  z.companynm = x.client_name)
                                                WHERE x.project_name = '".$prj_id."' AND y.`sp_name` = '".$sub_prj_id."' "); 

                                                $fetch_query = mysqli_fetch_object($client_sql); 
                                                
                                                echo $fetch_query->companynm;?>
                                            </td>

                                            <th>GSTIN NO.</th>

                                            <td><?php echo $fetch_client->client_gst_no;?></td>

                                            <th>PHONE NO.</th>

                                            <td><?php echo $fetch_client->cell;?></td>

                                        </tr>

                                         <tr>

                                            <th>ADDRESS</th>

                                            <td colspan="5"><?php echo $fetch_client->address;?></td>

                                        </tr>

                                    </table>

                                </div>

                                <div class="col-lg-6">

                                    <table width="100%" class="table table-striped">

                                        <tr>

                                            <th style="text-align: center;" colspan="6">SHIP TO</th>

                                        <tr>

                                            <th>CLIENT NAME</th>

                                            <td>
                                                <?php  
                                                $prj_id = $fetch_client->project_id;
                                                $sub_prj_id = $fetch_client->sp_id;
                                                $client_sql = mysqli_query($con,"SELECT z.*, x.client_name, x.pono 
                                                FROM prj_order AS x
                                                LEFT JOIN `prj_order_details` AS y ON x.`unique_id` = y.`unique_id`
                                                LEFT JOIN fin_customers AS z ON (z.id = x.client_name OR  z.companynm = x.client_name)
                                                WHERE x.project_name = '".$prj_id."' AND y.`sp_name` = '".$sub_prj_id."' "); 

                                                $fetch_query = mysqli_fetch_object($client_sql); 
                                                
                                                echo $fetch_query->companynm;?>
                                            </td>

                                            <th>GSTIN NO.</th>

                                            <td><?php echo $fetch_client->client_gst_no;?></td>

                                            <th>PHONE NO.</th>

                                            <td><?php echo $fetch_client->cell;?></td>

                                        </tr>

                                        <tr>

                                            <th>ADDRESS</th>

                                            <td colspan="5"><?php echo $fetch_client->address;?></td>

                                        </tr>

                                    </table>

                                </div>

                            </div>

                        </div>
                        <div class="clearfix"></div>
                        <div class="table-responsive" style="margin-top:5px;border:1px solid black;">

                            <table class="table table-bordered w-100">

                                <tr>

                                    <th >SL.NO</th>

                                    <th>BM/HABIT.</th>

                                    <th>BILL AGAINST</th>

                                    <th class="w-50">PARTICULARS</th>

                                    <th >HSN/SAC</th>

                                    <th >QTY</th>

                                    <th >UOM</th>

                                    <th >RATE</th>

                                    <th >IGST %</th>

                                    <th >CGST %</th>

                                    <th >SGST %</th>

                                    <!-- <th >BASIC REQ %</th> -->

                                    <th >TAXABLE AMOUNT</th>

                                    <th >GST AMT</th>

                                    <th >TOTAL AMT</th>

                                </tr>

                                <?php

                                    $i = 1;



                                    $WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;



                                    $WS_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id' AND x.unique_id='$unique_id' ");



                                    while($fetch_WS_amt = mysqli_fetch_object($WS_amt_details))

                                    {

                                        // echo "<pre>"; print_r($fetch_WS_amt);

                                        $basic_raise_id = $fetch_WS_amt->basic_raise_id;

                                        $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$fetch_WS_amt->bill_against."' ");
                                        $res_bms_billing = mysqli_fetch_object($prj_bms_billing);

                                        $basic_per = $res_bms_billing->billing_per;

                                        $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$fetch_client->project_id."' AND sproject_id='".$fetch_client->sp_id."' ");

                                        $res_mng_tow = mysqli_fetch_object($for_mng_tow);



                                        if ( $fetch_WS_amt->bill_against == '1' ) 

                                        {

                                            $bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc, bms_work_uom FROM  prj_bms_work_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");

                                            $res_bm_work = mysqli_fetch_object($bm_work);



                                            $bm_name = $res_bm_work->bms_work;

                                            $hsn = $res_bm_work->bms_work_ssc;

                                            $uom = $res_bm_work->bms_work_uom;

                                        }



                                        if ( $fetch_WS_amt->bill_against == '2' ) 

                                        {

                                            $bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc, bms_supply_uom FROM  prj_bms_supply_mstr WHERE id='".$fetch_WS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");

                                            $res_bm_supply = mysqli_fetch_object($bm_supply);



                                            $bm_name = $res_bm_supply->bms_supply;

                                            $hsn = $res_bm_supply->bms_supply_ssc;

                                            $uom = $res_bm_supply->bms_supply_uom;

                                        }



                                        $rate = $fetch_WS_amt->rate;

                                        $total_unit = $fetch_WS_amt->total_unit;

                                        $get_taxamount = $total_unit * $rate ;



                                        if ( $fetch_WS_amt->bill_against == '1') 

                                        {

                                           $bill_against = 'WORK';

                                        }



                                        if ( $fetch_WS_amt->bill_against == '2') 

                                        {

                                            $bill_against = 'SUPPLY';

                                        }

                                        ?>

                                        <tr>

                                            <td><?php echo $i;?></td>

                                            <td><?= $bm_name ?></td>

                                            <td><?= $bill_against ?></td>

                                            <td>

                                                <?php 

                                                $particular = $fetch_WS_amt->bms_desc;

                                                echo $particular;

                                                ?>

                                            </td>

                                            <td><?= $hsn ?></td>

                                            <td><?php echo $total_unit;?></td>

                                            <td><?= $uom ?></td>

                                            <td><?php echo $rate;?></td>

                                            <td><?php

                                                $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->igst'");

                                                $fetch_igst = mysqli_fetch_object($sql_gstslab);



                                                if( $sql_gstslab->num_rows>0 ){
                                                   echo trim($fetch_igst->gstslab,"IGST@");
                                                }

                                                ?>

                                            </td>

                                            <td>

                                                <?php

                                                $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->cgst'");

                                                $fetch_cgst = mysqli_fetch_object($sql_gstslab1);



                                                if( $sql_gstslab1->num_rows>0 ){
                                                   echo trim($fetch_cgst->gstslab,"CGST@");
                                                }

                                                

                                                ?>

                                            </td>

                                            <td>

                                                <?php

                                                $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_WS_amt->sgst'");

                                                $fetch_sgst = mysqli_fetch_object($sql_gstslab2);



                                                if( $sql_gstslab2->num_rows>0 ) {
                                                    echo trim($fetch_sgst->gstslab,"SGST@");
                                                }

                                                

                                                ?>

                                            </td>

                                            <!-- <td><?php echo $basic_per ;?></td> -->

                                            <td><span class="tax_amt"><?php echo number_format((float)$get_taxamount, 2, '.', '');?></span></td>

                                            <td>

                                                <?php 

                                                if ( $fetch_WS_amt->igst!=0 ) 

                                                {

                                                    $isgt_value = $fetch_igst->intstrate;

                                                    $gst_val = ($get_taxamount) * ($isgt_value/100);

                                                }



                                                if ( $fetch_WS_amt->cgst!=0 && $fetch_WS_amt->sgst!=0 ) 

                                                {

                                                    $cgst_value = $fetch_cgst->intstrate;

                                                    $sgst_value = $fetch_sgst->intstrate;

                                                    $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100);

                                                }

                                                ?>

                                                <span class="gst_val"><?php echo number_format((float)$gst_val, 2, '.', '');?></span>

                                            </td>

                                            <td>

                                                <?php 

                                                    $total_amount = $get_taxamount + $gst_val;

                                                ?>

                                                <span class="grand_total"><?php echo number_format((float)$total_amount, 2, '.', '');?></span>

                                            </td>

                                        </tr>

                                        <?php 

                                        $i++;



                                        $WStot_tax_amnt += $get_taxamount; 

                                        $WStotal_gst_val += $gst_val;

                                        $WSgrand_total += $total_amount; 

                                    } 



                                    $TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;



                                    $trial_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id' AND x.unique_id='$unique_id' ");

                                    while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) )

                                    {

                                        // echo "<pre>"; print_r($fetch_Trial_amt);



                                        $i = $WS_amt_details->num_rows; 
                                        $i++;

                                        $hsn = '-';

                                        $uom = '-';

                                        $habitate_name = $fetch_Trial_amt->habitate;

                                        $basic_per_trail = $fetch_Trial_amt->basic_raise_prcnt;

                                        $rate = $fetch_Trial_amt->rate;

                                        $total_unit = $fetch_Trial_amt->total_unit;

                                        $get_taxamount = $total_unit * $rate ;

                                        ?>

                                        <tr>

                                            <td><?php echo $i;?></td>

                                            <td><?= $habitate_name ?></td>

                                            <td>TRIAL RUN</td>

                                            <td>

                                                <?php 

                                                $particular = $fetch_Trial_amt->trial_desc;

                                                echo $particular;

                                                ?>

                                            </td>

                                            <td><?= $hsn ?></td>

                                            <td><?php echo $total_unit;?></td>

                                            <td><?= $uom ?></td>

                                            <td><?php echo $rate;?></td>

                                            <td><?php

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

                                            <!-- <td><?php echo $basic_per_trail ;?></td> -->

                                            <td><span class="tax_amt"><?php echo number_format((float)$get_taxamount, 2, '.', '');?></span></td>

                                            <td>

                                                <?php 

                                                if ( $fetch_Trial_amt->igst!=0 ) 

                                                {

                                                    $isgt_value = $fetch_igst->intstrate;

                                                    $gst_val = ($get_taxamount * $isgt_value / 100);

                                                }



                                                if ( $fetch_Trial_amt->cgst!=0 && $fetch_Trial_amt->sgst!=0 ) 

                                                {

                                                    $cgst_value = $fetch_cgst->intstrate;

                                                    $sgst_value = $fetch_sgst->intstrate;

                                                    $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100);

                                                }

                                                ?>

                                                <span class="gst_val"><?php echo number_format((float)$gst_val, 2, '.', '');?></span>

                                            </td>

                                            <td>

                                                <?php 

                                                    $total_amount = $get_taxamount + $gst_val;

                                                ?>

                                                <span class="grand_total"><?php echo number_format((float)$total_amount, 2, '.', '');?></span>

                                            </td>

                                        </tr>

                                        <?php 

                                        $i++;



                                        $TRLtot_tax_amnt += $get_taxamount; 

                                        $TRLtotal_gst_val += $gst_val;

                                        $TRLgrand_total += $total_amount; 

                                    }



                                    $tot_tax_amnt = $WStot_tax_amnt + $TRLtot_tax_amnt;

                                    $total_gst_val = $WStotal_gst_val + $TRLtotal_gst_val;

                                    $grand_total = $WSgrand_total + $TRLgrand_total;

                                ?>

                                <tr>

                                    <td colspan="11" style="text-align:right;"><b>TOTAL</b></td>

                                    <td>                 

                                        <b id="tot_tax_amt" style="float:right;"><?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?></b>

                                    </td>

                                    <td><b id="gst_amnt"><?= number_format((float)$total_gst_val, 2, '.', ''); ?></b></td>

                                    <td><b id="grandtot_amnt"><?= number_format((float)$grand_total, 2, '.', ''); ?></b></td>

                                </tr>

                                <tr>

                                    <td colspan="16"><b>AMOUNT IN WORDS :</b><?php echo $db->AmountInWords($grand_total);?></td>

                                </tr>

                            </table>
                        </div>

                        <div class="col-sm-12" style="margin-top:5px;border:1px solid black;">

                            <table>

                                <tbody>

                                    <tr>

                                        <th>Note : </th>

                                    </tr>

                                    <tr>

                                        <td><?php echo $fetch_client->msg;?></td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <div class="col-sm-12" style="margin-top: 5px;border: 1px solid black;">

                            <div class="row pt-3">

                                <div class="col-lg-4 col-md-4 col-sm-4">

                                    <h5>Terms & Conditions:</h5>

                                    <br>

                                    <!-- To get state -->

                                    <?php

                                        $prj_id = $fetch_client->project_id;

                                        $sub_prj_id = $fetch_client->sp_id;

                                        $billing_from = $fetch_client->billing_from;

                                        

                                        $get_state = mysqli_query($con,"SELECT * FROM prj_state WHERE id ='".$billing_from."' ");

                                        

                                        $get_result = mysqli_fetch_object($get_state);

                                        

                                        $statename = $get_result->sname;

                                        ?>

                                    <h6>1:All Disputes are subjected To Bhubaneswar,Odisha jurisdiction only.</h6>

                                    <h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>

                                </div>
                                <div class="col-lg-5 col-md-5 col-sm-5">
                                    <!--<img src="images/surya-barcode.png" class="img-thumbnail" alt="">-->
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3" style="position:relative;min-height:150px">
                                    
                                    <div style="position: absolute; bottom: 0;right:5; padding-right:10px;">
                                    <h6 class="text-end"><b>For <?php echo $row->organisation;?></b></h6>
                                    <div class="text-end">
                                        
                                            <img src="../master_fin/photo_id/<?php echo $row->stmp_id_pic;?>" class="img-thumbnail" alt="" style="width:90px">
                                            
                                    </div>
                                    <h6 class="text-end"><b>Authorised Signatory</b></h6>
                                    
                                    </div>
                                    
                                    <!-- <h5 style="padding-top: 40px;">Authorised Signatory</h5> -->
 
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



        </div>



        <?php

             if ( (in_array($sessionid, $first_approver['dept_head']) && $row->approve_status=='0') || (in_array($sessionid, $second_approver['dept_head']) && $row->approve_status=='1') || (in_array($sessionid, $third_approver['dept_head']) && $row->approve_status=='4') ) {

                if ( $tab_type=='pending_bill' ) {

                ?>

                    <div class="container" style="margin: 20px auto;">

                        <form method="POST" class="row" action="collection_webapi/update_sts_bpr.php">



                            <div class="col-lg-3">

                                <label>Status</label> 

                                <select name="bp_status" class="form-control" required >

                                    <option value="">--SELECT STATUS--</option>

                                    <?php

                                    if ( in_array($sessionid, $first_approver['dept_head']) && $row->approve_status=='0' ) {

                                        ?>

                                        <option value="1">Finance Approve</option>

                                        <option value="2">Finance Recheck</option>

                                        <option value="3">Finance Reject</option>

                                        <?php

                                    }


                                    if ( in_array($sessionid, $second_approver['dept_head']) && $row->approve_status=='1' ){

                                        ?>

                                        <option value="4">Commercial Approve</option>

                                        <option value="5">Commercial Recheck</option>

                                        <option value="6">Commercial Reject</option>

                                        <?php

                                    }



                                    if ( in_array($sessionid, $third_approver['dept_head']) && $row->approve_status=='4' ) {

                                        ?>

                                        <option value="7">K.K Approve</option>

                                        <option value="8">K.K Recheck</option>

                                        <option value="9">K.K Reject</option>

                                        <?php

                                    }

                                    ?>

                                </select>

                            </div>



                            <div class="col-lg-3">

                                <label>Message</label>

                                <textarea class="form-control" name="msg_vw_page"></textarea>

                            </div>



                            <input type="hidden" name="view_id" value="<?= $view_id; ?>">

                            <input type="hidden" name="unq_id" value="<?= $unique_id; ?>">

                            <input type="hidden" name="tab_type" value="<?= $tab_type; ?>">

                            <input type="hidden" name="bill_type_view" value="<?= $fetch_client->bill_type ?>">



                            <input class="btn btn-primary col-md-2" type="submit" name="update_status_view" value="UPDATE STATUS">

                        </form>

                    </div>

                <?php

                }

            }





            if ( $tab_type=='invoice_bill' ) {

                if ( (in_array($sessionid, $first_approver['dept_head']) && $row->approve_status=='7' && $row->inv_no=='') ) {

                ?>

                    <div class="container" style="margin: 20px auto;">

                        <form method="POST" class="row" action="collection_webapi/update_invoice_bpr.php">

                            

                            <?php 

                                $invoice_no = ($fetch_client->inv_no!='') ? $fetch_client->inv_no : '';

                                $invoice_date = ($fetch_client->invoice_date!='') ? $fetch_client->invoice_date : '';



                                $inv_no_read = ($fetch_client->inv_no!='') ? 'readonly' : '';

                                $inv_dt_read = ($fetch_client->invoice_date!='0000-00-00') ? 'readonly' : '';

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

                            <input type="hidden" name="unq_id" value="<?= $unique_id; ?>">

                            <input type="hidden" name="tab_type" value="<?= $tab_type; ?>">

                            <input type="hidden" name="bill_type_view" value="<?= $fetch_client->bill_type ?>">



                            <input class="btn btn-primary col-md-2" type="submit" name="update_invoice" value="UPDATE INVOICE">

                        </form>

                    </div>

                <?php

                }

            }

        ?>



        <div class="container approval_detail" >
            <?php
            $approve_detail = mysqli_query($con,"SELECT * FROM coll_billprint_aprv WHERE bilprnt_id='".$view_id."' AND bill_type='".$fetch_client->bill_type."' ");
            if( $approve_detail->num_rows>0 )
            {
                $rasised_by = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_client->prprd_by_id."' ");
                $fetch_rasised_by = mysqli_fetch_object($rasised_by); 
                ?>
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
                        <tr>
                            <td><b>Raised By</b></td>
                            <td><?php echo $fetch_rasised_by->fullname; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($fetch_client->created_date)); ?></td>
                            <td><?php  echo $fetch_client->msg; ?></td>
                            <td><?php  echo $fetch_client->bill_type; ?></td>
                        </tr>
                        <?php 
                            while( $fetch_appv_det=mysqli_fetch_object($approve_detail) )
                            { 
                                $emp_name = mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='".$fetch_appv_det->aprvr_id."' ");
                                $res_emp_name = mysqli_fetch_object($emp_name); 

                            ?>
                                <tr>
                                    <td>
                                        <?php
                                          if($fetch_appv_det->aprvr_stg=='1')
                                          { 
                                            $status='First Stage Approved';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='2')
                                          {
                                            $status='First Stage Recheck';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='3')
                                          { 
                                            $status='First Stage Rejected';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='4')
                                          { 
                                            $status='Second Stage Approved';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='5')
                                          {
                                            $status='Second Stage Recheck';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='6')
                                          { 
                                            $status='Second Stage Rejected';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='7')
                                          { 
                                            $status='Final Stage Approved';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='8')
                                          {
                                            $status='Final Stage Recheck';
                                          }

                                          if($fetch_appv_det->aprvr_stg=='9')
                                          { 
                                            $status='Final Stage Rejected';
                                          }

                                          echo  '<b>'.$status.'</b>';
                                        ?>
                                    </td>
                                    <td><?php  echo $res_emp_name->fullname; ?></td>
                                    <td><?php  echo date('d-m-Y', strtotime($fetch_appv_det->dt)); ?></td>
                                    <td><?php  echo $fetch_appv_det->msg; ?></td>
                                    <td><?php  echo $fetch_appv_det->bill_type; ?></td>
                                </tr>
                            <?php  
                            } 
                        ?>
                      </tbody>
                    </table>
                </div>
            <?php
            }   
            ?>
        </div>



        <!-- Modal -->

        

            <div class="modal fade" id="dummyModal" role="dialog">

                <div class="modal-dialog modal-md">

                    <!-- Modal content-->
                    <form method="POST" action="collection_webapi/download_billview.php" target="_blank">
                    <div class="modal-content">

                        <div class="modal-header">

                            <button type="button" class="close" data-dismiss="modal">&times;</button>

                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <input type="hidden" name="view_id" value="<?= $view_id ?>">

                                <input type="hidden" name="uniq_id" value="<?= $unique_id ?>">

                                <input type="hidden" name="bill_type" value="<?= $fetch_client->bill_type ?>">

                                &nbsp;<label>Please Select One of these:</label>

                                <label class="checkbox-inline">

                                    <input type="radio" name="with_ltr_head" id="with_ltr_head1" value="1" onclick="return Get_stmp();" required>&nbsp;With Letter Head

                                </label>

                                <label class="checkbox-inline">

                                    <input type="radio" name="with_ltr_head" id="with_ltr_head2" value="2" onclick="return Get_stmp();" required>&nbsp;With With Out Letter Head

                                </label>
                            </div>

                            <div class="row" id="wth_head">
                                
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="submit" class="btn btn-primary" name="bl_vw_dwnl">Submit</button>

                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                        </div>

                    </div>
                    </form>
                </div>

            </div>

        

        <!-- modal end -->



    </body>

</html>



<style type="text/css">

	.tax_amt, .amount, .gst_val, .grand_total,

	#tot_tax_amt, #tot_amnt, #gst_amnt, #grandtot_amnt

	{

		float: right;

	}



    #inv_no_div, #inv_dt_div

    {

        /*display: none;*/

    }

</style>



<script>
    function Get_stmp(){
        if( $('#with_ltr_head1').is(':checked') ){

            $.ajax({
            url:'collection_webapi/get_stamp_onbill.php',

                data:{stmp_type:1},

                type:'POST',

                dataType: 'html',

                success:function(stmp)
                {
                $('#wth_head').html(stmp);
                }
            });
        }else{
            $('#wth_head').html("");
        }
    }

    function printDiv(type) 

    {

        if ( type == 'print' ) 

        {

            var divContents = document.getElementById("print_body").innerHTML;

            var a = window.open('', '', 'height=500, width=500');

            a.document.write('<html>');

            a.document.write('<body > <h1><br>');

            a.document.write(divContents);

            a.document.write('</body></html>');

            a.document.close();

            a.print();

        }



        if ( type == 'dwnload' ) 

        {

            // alert();

            $('#dummyModal').modal();

        }

    }



    $(document).ready(function(){



        $('select[name="bp_status"]').on('change',function()

        {

            let status_id = $('select[name="bp_status"]').val();

            if ( status_id == '1' ) 

            {

                // $('#inv_no_div, #inv_dt_div').show();

                $('input[name="inv_no"], input[name="inv_dte"]').prop('required',true);

            }

            else

            {

                // $('#inv_no_div, #inv_dt_div').hide();

                $('input[name="inv_no"], input[name="inv_dte"]').prop('required',false);

            }

        });



    })



</script>