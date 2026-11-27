<?php 
   // error_reporting(0);
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once("../../mpdf/mpdf/mpdf.php");
   include "../function.php";

   $db = new collectionFun($con);
   ?>
<?php
   $WStotal_gst_val = $WStotal_amnt = $WStot_tax_amnt = 0;
   
   
   
   if( isset($_POST['bl_vw_dwnl']) ) // Add query
   
   {
   
    // echo "<pre>";print_r($_POST);exit;
   
    
   
    $view_id = $_POST['view_id'];
   
    $bill_type = $_POST['bill_type'];
   
   
   
     $mpdf = $mpdf = new mPDF('c',    // mode - default ''
   
     '',    // format - A4, for example, default ''
   
     0,     // font size - default 0
   
     '',    // default font family
   
     15,    // margin_left
   
     15,    // margin right
   
     16,    // margin top
   
     16,    // margin bottom
   
     9,     // margin header
   
     9,     // margin footer
   
     'P');  // L - landscape, P - portrait
   
     
   
     // Define the Header/Footer before writing anything so they appear on the first page
   
    $mpdf->SetHTMLHeader('');
   
    // Set a simple Footer including the page number
   
    $mpdf->setFooter('{PAGENO}');    
   
     ob_start();      
   
    ?>
<html lang="en">
   <head>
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
      <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css">
      <link href="../../css/responcive.css" rel="stylesheet" type="text/css">
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <script src="../../js/bootstrap.min.js"></script>
      <link rel="shortcut icon" href="images/favicon.png"/>
      <style type="text/css">
           .pl{
         padding-left: 4px!important;
         }
         .p-1 {
         padding:4px!important;
         }
         .p-2 {
         padding:8px!important;
         }
         tbody th
         {
         width: 15%;
         padding-left: 4px !important;
        
         }
         tbody th, tbody tbody{
         padding-top: 8px!important;
         padding-bottom: 8px !important;

         }
         .short-td{
           width: 25%;  
           padding: 4px !important;
         }
         .short-td2{
           width: 25%;  
           padding: 2px !important;
           vertical-align: bottom;
           text-align:center;
         }
         
         .long-td{
            width: 50%; 
         }
      </style>
   </head>
   <?php 
      if ( $bill_type=='PI' ) //for PI
      
      {
      
        $unique_id = $_POST['uniq_id'];
      
      
      
        ?>
   <body>
      <?php 
         $sql= mysqli_query($con,"SELECT x.*,y.organisation FROM prj_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY y.organisation");
         
                $row = mysqli_fetch_object($sql);
         
         
         
                 $sql_client = mysqli_query($con,"SELECT * FROM prj_billprint WHERE id ='$view_id'");
         
                 $fetch_client = mysqli_fetch_object($sql_client);
         
         
         
                 $basic_req_display =  ( isset($_POST['basic_hide_prnt']) ) ? 'display: none !important;' : '';
         
                 $gst_req_display =  ( isset($_POST['gst_hide_prnt']) ) ? 'display: none !important;' : '';
         
         ?>
      <div id="wrapper">
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12" >
                  <?php 
                     if( $sql_client->num_rows > 0 )
                     
                            {
                     
                                ?>
                  <h5 class="font-weight text-center">PROFORMA INVOICE </h5>
                  <?php
                     }
                     
                     ?>
                  <p class="text-center"> <?php echo $row->organisation;?></p>
                  <p class="text-center">A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</p>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel-body p-2">
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <th>ORG NAME. : </th>
                              <td><?php echo $row->organisation;?></td>
                              <th>INV NO.</th>
                              <td><?php if( $sql_client->num_rows > 0 ){ echo $row->inv_no; }?> </td>
                              <th >DATE </th>
                              <td ><?php if( $sql_client->num_rows > 0 ){ echo $row->dated; }?></td>
                           </tr>
                           <tr>
                              <th class="py-2">BILL ADDRESS :</th>
                              <?php 
                                 $sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,prj_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
                                 
                                 $fetch_add = mysqli_fetch_object($sql_add);
                                 
                                 ?>
                              <td class="py-2"><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;?></td>
                              <th class="py-2">WO- NO.</th>
                              <td class="py-2"><?php echo $fetch_wono->pono;?></td>
                              <th class="py-2">DATE</th>
                              <td class="py-2"><?php echo $fetch_wono->loa_date;?></td>
                           </tr>
                           <tr>
                              <th>GSTIN NO.</th>
                              <td><?php echo $fetch_add->gstn_no?></td>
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
                        </tbody>
                     </table>
                     <legend>
                        <h5><b>CONSIGNEE BILLING DETAILS</b></h5>
                     </legend>
                     <table class="table" style="width: 100%;">
                        <tbody>
                           <tr>
                              <th>CLIENT NAME : </th>
                              <td><?php echo $fetch_client->client_name;?></td>
                              <th>GSTIN NO.</th>
                              <td><?php echo $fetch_client->client_gst_no;?> </td>
                              <th>PHONE NO. </th>
                              <td><?php echo $fetch_client->cell;?></td>
                           </tr>
                           <tr>
                              <th>ADDRESS</th>
                              <td colspan="5"><?php echo $fetch_client->address;?></td>
                           </tr>
                        </tbody>
                     </table>
                     <legend>
                        <h5><b>CONSIGNEE SHIPPING DETAILS</b></h5>
                     </legend>
                     <table class="table" style="width: 100%;">
                        <tbody>
                           <tr>
                              <th>CLIENT NAME : </th>
                              <td><?php echo $fetch_client->client_name;?></td>
                              <th>GSTIN NO.</th>
                              <td><?php echo $fetch_client->client_gst_no;?> </td>
                              <th>PHONE NO. </th>
                              <td><?php echo $fetch_client->cell;?></td>
                           </tr>
                           <tr>
                              <th>ADDRESS</th>
                              <td colspan="5"><?php echo $fetch_client->address;?></td>
                           </tr>
                        </tbody>
                     </table>
                     <table class="table table-bordered border-secondary">
                        <tr class="success">
                           <th class="p-2"><label>Slno</label></th>
                           <th class="p-2"><label>Particulars</label></th>
                           <th class="p-2"><label>HSN/SAC</label></th>
                           <th class="p-2"><label>Qty</label></th>
                           <th class="p-2"><label>UOM</label></th>
                           <th class="p-2"><label>Rate</label></th>
                           <th class="p-2"><label>IGST %</label></th>
                           <th class="p-2"><label>CGST %</label></th>
                           <th class="p-2"><label>SGST %</label></th>
                           <?php
                              if ( !isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) ) 
                              
                              {
                              
                                  ?>
                           <th class="p-2" ><label>Basic Req %</label></th>
                           <?php
                              $colspan = 'colspan="10"';
                              
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && !isset($_POST['gst_hide_prnt'])) 
                              
                              {
                              
                              ?>
                           <th class="p-2" ><label>GST Req %</label></th>
                           <?php
                              $colspan = 'colspan="10"';
                              
                              }
                              
                              
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) )
                              
                              {
                              
                              $colspan = 'colspan="9"';
                              
                              }
                              
                              else
                              
                              {
                              
                              ?>
                           <th class="p-2" ><label>Basic Req %</label></th>
                           <th class="p-2" ><label>GST Req %</label></th>
                           <?php
                              $colspan = 'colspan="11"';
                              
                              }
                              
                              ?>
                           <th class="p-2"><label>Taxable Amount</label></th>
                           <th class="p-2"><label>GST Amount</label></th>
                           <th class="p-2"><label>Total Amount</label></th>
                        </tr>
                        <?php
                           $i = 1;
                           
                           
                           
                           $WS_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id' AND x.unique_id='$unique_id' ");
                           
                           
                           
                           while( $fetchWS_amt = mysqli_fetch_object($WS_amt_details) )
                           
                           {
                           
                               // echo "<pre>"; print_r($fetchWS_amt);
                           
                               $basic_raise_id = $fetchWS_amt->basic_raise_id;
                           
                           
                           
                                  $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_raise_id."' AND type='".$fetchWS_amt->bill_against."' ");
                           
                                  $res_bms_billing = mysqli_fetch_object($prj_bms_billing);
                           
                           
                           
                                  $basic_req_prcnt = $res_bms_billing->billing_per;
                           
                           
                           
                               $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$fetch_client->project_id."' AND sproject_id='".$fetch_client->sp_id."' ");
                           
                               $res_mng_tow = mysqli_fetch_object($for_mng_tow);
                           
                           
                           
                               if ( $fetchWS_amt->bill_against == '1' ) 
                           
                               {
                           
                                   $bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc, bms_work_uom FROM  prj_bms_work_mstr WHERE id='".$fetchWS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
                           
                                   $res_bm_work = mysqli_fetch_object($bm_work);
                           
                           
                           
                                   $bm_name = $res_bm_work->bms_work;
                           
                                   $hsn = $res_bm_work->bms_work_ssc;
                           
                                   $uom = $res_bm_work->bms_work_uom;
                           
                               }
                           
                           
                           
                               if ( $fetchWS_amt->bill_against == '2' ) 
                           
                               {
                           
                                   $bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc, bms_supply_uom FROM  prj_bms_supply_mstr WHERE id='".$fetchWS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
                           
                                   $res_bm_supply = mysqli_fetch_object($bm_supply);
                           
                           
                           
                                   $bm_name = $res_bm_supply->bms_supply;
                           
                                   $hsn = $res_bm_supply->bms_supply_ssc;
                           
                                   $uom = $res_bm_supply->bms_supply_uom;
                           
                               }
                           
                           
                           
                               $rate = $fetchWS_amt->rate;
                           
                               $total_unit = $fetchWS_amt->total_unit;
                           
                               
                           
                               $gst_req_prcnt = $fetchWS_amt->gst_req_prcnt ;
                           
                               $get_taxamount = $total_unit * $rate ;
                           
                               ?>
                        <tr>
                           <td class="p-1"><?php echo $i;?></td>
                           <td class="p-1">
                              <?php 
                                 if ( $fetchWS_amt->bill_against != '3' ) 
                                 
                                 {
                                 
                                     $particular = $fetchWS_amt->bms_desc." (".$bm_name.")";
                                 
                                 }
                                 
                                 echo $particular;
                                 
                                 ?>
                           </td>
                           <td class="p-1"><?= $hsn ?></td>
                           <td class="p-1"><?php echo $total_unit;?></td>
                           <td class="p-1"><?= $uom ?></td>
                           <td class="p-1"><?php echo $rate;?></td>
                           <td class="p-1"><?php
                              $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetchWS_amt->igst'");
                              
                              $fetch_igst = mysqli_fetch_object($sql_gstslab);
                              
                              
                              
                              $IGST = ( $sql_gstslab->num_rows>0 ) ? $fetch_igst->gstslab : '';
                              
                              echo $IGST;
                              
                              ?>
                           </td>
                           <td class="p-1">
                              <?php
                                 $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetchWS_amt->cgst'");
                                 
                                 $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                 
                                 
                                 
                                 $CGST = ( $sql_gstslab1->num_rows>0 ) ? $fetch_cgst->gstslab : '';
                                 
                                 echo $CGST;
                                 
                                 ?>
                           </td>
                           <td class="p-1">
                              <?php
                                 $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetchWS_amt->sgst'");
                                 
                                 $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                 
                                 
                                 
                                 $SGST = ( $sql_gstslab2->num_rows>0 ) ? $fetch_sgst->gstslab : '';
                                 
                                 echo $SGST;
                                 
                                 ?>
                           </td>
                           <?php
                              if ( !isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) ) 
                              
                              {
                              
                                  ?>
                           <td class="p-1"><?php echo $basic_req_prcnt ;?></td>
                           <?php
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && !isset($_POST['gst_hide_prnt'])) 
                              
                              {
                              
                                  ?>
                           <td class="p-1"><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) )
                              
                              {
                              
                                  ?>
                           <?php
                              }
                              
                              else
                              
                              {
                              
                                  ?>
                           <td class="p-1"><?php echo $basic_req_prcnt ;?></td>
                           <td class="p-1"><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              ?>
                           <td class="p-1"><span class="tax_amt"><?php echo number_format((float)$get_taxamount, 2, '.', '');?></span></td>
                           <td class="p-1">
                              <?php 
                                 if ( $fetchWS_amt->igst!=0 ) 
                                 
                                 {
                                 
                                     $isgt_value = $fetch_igst->intstrate;
                                 
                                     $gst_val = ($get_taxamount * $isgt_value / 100);
                                 
                                 }
                                 
                                 
                                 
                                 if ( $fetchWS_amt->cgst!=0 && $fetchWS_amt->sgst!=0 ) 
                                 
                                 {
                                 
                                     $cgst_value = $fetch_cgst->intstrate;
                                 
                                     $sgst_value = $fetch_sgst->intstrate;
                                 
                                     $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100) ;
                                 
                                 }
                                 
                                 ?>
                              <span class="gst_val"><?php echo number_format((float)$gst_val, 2, '.', '');?></span>
                           </td>
                           <td class="p-1">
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
                           
                           
                           
                           $tr_i = $WS_amt_details->num_rows;
                           
                           
                           
                           $trial_amt_details = mysqli_query($con,"SELECT x.unique_id,y.* FROM prj_billprint x,prj_amt_trial_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id' AND x.unique_id='$unique_id' ");
                           
                           while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) )
                           
                           {
                           
                           // echo "<pre>"; print_r($fetch_Trial_amt);
                           
                           
                           
                            
                           
                           $tr_i++;
                           
                           $hsn = '-';
                           
                           $uom = '-';
                           
                           $habitate_name = $fetch_Trial_amt->habitate;
                           
                           
                           
                           $rate = $fetch_Trial_amt->rate;
                           
                           $total_unit = $fetch_Trial_amt->total_unit;
                           
                           $basic_req_prcnt = $fetch_Trial_amt->basic_raise_prcnt;
                           
                           $gst_req_prcnt = $fetch_Trial_amt->gst_req_prcnt ;
                           
                           $get_taxamount = $total_unit * $rate ;
                           
                           ?>
                        <tr>
                           <td><?= $tr_i;?></td>
                           <td><?= $habitate_name ?></td>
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
                           <?php
                              if ( !isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) ) 
                              
                              {
                              
                                  ?>
                           <td><?php echo $basic_req_prcnt ;?></td>
                           <?php
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && !isset($_POST['gst_hide_prnt'])) 
                              
                              {
                              
                                  ?>
                           <td><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) )
                              
                              {
                              
                                  ?>
                           <?php
                              }
                              
                              else
                              
                              {
                              
                                  ?>
                           <td><?php echo $basic_req_prcnt ;?></td>
                           <td><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              ?>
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
                           <th  class="p-1" <?= $colspan ?> style="text-align:right;">TOTAL</th>
                           <th class="p-1"><?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?></th>
                           <th class="p-1"><?= number_format((float)$total_gst_val, 2, '.', ''); ?></th>
                           <th class="p-1"><?= number_format((float)$grand_total, 2, '.', ''); ?></th>
                        </tr>
                        <tr>
                           <th class="p-1" colspan="2">AMOUNT IN WORDS :</th>
                           <td class="p-1" colspan="13"><?php echo $db->AmountInWords($grand_total);?></td>
                        </tr>
                     </table>
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <td class="py-2">
                                 <h5 class="ml-1">Note:- <span><?php echo $fetch_client->msg; ?></span></h5>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <table class="table table-bordered"  style="width: 100%;">
                        <?php 
                           $sqlquery=mysqli_query($con,"SELECT * FROM `exp_journal_approval` WHERE `journal_id`='$jrnlid'");
                           
                           $check = mysqli_fetch_array($sqlquery);
                           
                           ?>
                        <tr class="last-tr">
                           <td class="short-td">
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
                              <h6>1:All Disputes are subjected <br> To <?=$statename?> jurisdiction <br> only.</h6>
                              <h6>2:Our responsibility ceases <br> after delivery if goods from <br> our workshop.</h6>
                           </td>
                           <td class="long-td">
                              <!--<img src="../images/surya-barcode.png" class="img-thumbnail" alt="">-->
                           </td>
                           <td class="short-td2">
                               
                              <p class="last-signature">Authorised Signatory</p>
                              
                              <h5 class="text-end"><b>For <?php echo $row->organisation;?></b></h5>
                              <div class="text-center">
                                 <?php 
                                    if ($fetch_client->orgn=='4') //surya international enterprise
                                    
                                    {
                                    
                                        ?>
                                 <!--<img src="../images/surya-international-entrp-stamp_pdf.png" class="img-thumbnail">-->
                                 <?php
                                    }

                                    if ($fetch_client->orgn=='2') //suryam international 
                                    
                                    {
                                    
                                       ?>
                                 <!--<img src="../images/suryam-international-stamp_pdf.png" class="img-thumbnail">-->
                                 <?php
                                    }
                                    
                                    ?>
                              </div>
                              
                           </td>
                        </tr>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </body>
   <?php 
      }   //PI statement END
      
      
      
      if ( $bill_type=='EI' ) //for EI
      
      {
      
        $ei_invno = $_POST['ei_inv_no'];
      
        ?>
   <body>
      <?php 
         $sql_client = mysqli_query($con,"SELECT * FROM prj_billprint_ei WHERE id ='$view_id'");
         
         $fetch_client = mysqli_fetch_object($sql_client);
         
         
         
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
         
         
         
         $basic_req_display =  ( isset($_POST['basic_hide_prnt']) ) ? 'display: none !important;' : '';
         
         $gst_req_display =  ( isset($_POST['gst_hide_prnt']) ) ? 'display: none !important;' : '';
         
         ?>
      <div id="wrapper">
         <div id="page-wrapper">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12">
                  <?php 
                     if( $sql_client->num_rows > 0 )
                     
                            {
                     
                                ?>
                  <h5 class="font-weight text-center">TAX INVOICE </h5>
                  <?php
                     }
                     
                     ?>
                  <p class="text-center"> <?php echo $row->organisation;?></p>
                  <p class="text-center">A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</p>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="panel-body p-2">
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <th>ORG NAME. : </th>
                              <td><?php echo $row->organisation;?></td>
                              <th>INV NO.</th>
                              <td>
                                 <?php 
                                    if( $sql_client->num_rows > 0 ){ echo $fetch_client->EI_inv_no; }
                                    
                                    ?> 
                              </td>
                              <th >DATE </th>
                              <td >
                                 <?php 
                                    if( $sql_client->num_rows > 0 ){ echo $fetch_client->EI_invoice_date; }
                                    
                                    ?>
                              </td>
                           </tr>
                           <tr>
                              <th class="py-2">BILL ADDRESS :</th>
                              <?php 
                                 $sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,prj_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
                                 
                                 $fetch_add = mysqli_fetch_object($sql_add);
                                 
                                 ?>
                              <td class="py-2"><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;?></td>
                              <th class="py-2">WO- NO.</th>
                              <td class="py-2"><?php echo $fetch_wono->pono;?></td>
                              <th class="py-2">DATE</th>
                              <td class="py-2"><?php echo $fetch_wono->loa_date;?></td>
                           </tr>
                           <tr>
                              <th>GSTIN NO.</th>
                              <td><?php echo $fetch_add->gstn_no?></td>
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
                        </tbody>
                     </table>
                     <legend>
                        <h5><b>CONSIGNEE BILLING DETAILS</b></h5>
                     </legend>
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <th>CLIENT NAME : </th>
                              <td><?php echo $row_clnt_det->companynm;?></td>
                              <th>GSTIN NO.</th>
                              <td><?php echo $row_clnt_det->gstin;?> </td>
                              <th>PHONE NO. </th>
                              <td><?php echo $row_clnt_det->mobileno;?></td>
                           </tr>
                           <tr>
                              <th>ADDRESS</th>
                              <td colspan="5"><?php echo $row_clnt_det->biladd;?></td>
                           </tr>
                        </tbody>
                     </table>
                     <legend>
                        <h5><b>CONSIGNEE SHIPPING DETAILS</b></h5>
                     </legend>
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <th>CLIENT NAME : </th>
                              <td><?php echo $row_clnt_det->companynm;?></td>
                              <th>GSTIN NO.</th>
                              <td><?php echo $row_clnt_det->gstin;?> </td>
                              <th>PHONE NO. </th>
                              <td><?php echo $row_clnt_det->mobileno;?></td>
                           </tr>
                           <tr>
                              <th>ADDRESS</th>
                              <td colspan="5"><?php echo $row_clnt_det->biladd;?></td>
                           </tr>
                        </tbody>
                     </table>
                     <table class="table table-bordered border-secondary">
                        <tr class="success">
                           <th class="p-2"><label>Slno</label></th>
                           <th class="p-2"><label>Particulars</label></th>
                           <th class="p-2"><label>HSN/SAC</label></th>
                           <th class="p-2"><label>Qty</label></th>
                           <th class="p-2"><label>UOM</label></th>
                           <th class="p-2"><label>Rate</label></th>
                           <th class="p-2"><label>IGST %</label></th>
                           <th class="p-2"><label>CGST %</label></th>
                           <th class="p-2"><label>SGST %</label></th>
                           <?php
                              if ( !isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) ) 
                              
                              {
                              
                                  ?>
                           <th class="p-2" ><label>Basic Req %</label></th>
                           <?php
                              $colspan = 'colspan="10"';
                              
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && !isset($_POST['gst_hide_prnt'])) 
                              
                              {
                              
                              ?>
                           <th class="p-2" ><label>GST Req %</label></th>
                           <?php
                              $colspan = 'colspan="10"';
                              
                              }
                              
                              
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) )
                              
                              {
                              
                              $colspan = 'colspan="9"';
                              
                              }
                              
                              else
                              
                              {
                              
                              ?>
                           <th class="p-2" ><label>Basic Req %</label></th>
                           <th class="p-2" ><label>GST Req %</label></th>
                           <?php
                              $colspan = 'colspan="11"';
                              
                              }
                              
                              ?>
                           <th class="p-2"><label>Taxable Amount</label></th>
                           <th class="p-2"><label>GST Amount</label></th>
                           <th class="p-2"><label>Total Amount</label></th>
                        </tr>
                        <?php
                           $i = 0;
                           
                           
                           
                           $WStot_tax_amnt = $WStotal_gst_val = $WSgrand_total = 0;
                           
                              $TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;
                           
                           
                           
                              $for_mng_tow = mysqli_query($con,"SELECT * FROM  prj_manpower_tow WHERE project_id='".$prj_id."' AND sproject_id='".$sub_prj_id."' ");
                           
                              $res_mng_tow = mysqli_fetch_object($for_mng_tow);
                           
                           
                           
                              if ($ei_invno=='') 
                           
                              {
                           
                                $billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE bill_id='".$view_id."' ");
                           
                              }
                           
                              else
                           
                              {
                           
                                $billprint_ei_dtl = mysqli_query($con,"SELECT * FROM  prj_billprint_ei_dtl WHERE EI_inv_no='".$ei_invno."' ");
                           
                              }
                           
                              
                           
                              foreach ($billprint_ei_dtl as $key => $bpr_ei_dtl) 
                           
                              {
                           
                                $EIunique_id = $bpr_ei_dtl['unique_id'];
                           
                                  $PI_inv_no = $bpr_ei_dtl['PI_inv_no'];
                           
                           
                           
                                  $WS_amt_details = mysqli_query($con,"SELECT * FROM prj_amt_details_ei WHERE unique_id='".$EIunique_id."' ");
                           
                            while( $fetchWS_amt = mysqli_fetch_object($WS_amt_details) )
                           
                            {
                           
                                // echo "<pre>"; print_r($fetchWS_amt);
                           
                                $i++;
                           
                                
                           
                                if ( $fetchWS_amt->bill_against == '1' ) 
                           
                                {
                           
                                    $bm_work = mysqli_query($con,"SELECT bms_work, bms_work_ssc, bms_work_uom FROM  prj_bms_work_mstr WHERE id='".$fetchWS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
                           
                                    $res_bm_work = mysqli_fetch_object($bm_work);
                           
                           
                           
                                    $bm_name = $res_bm_work->bms_work;
                           
                                    $hsn = $res_bm_work->bms_work_ssc;
                           
                                    $uom = $res_bm_work->bms_work_uom;
                           
                                }
                           
                           
                           
                                if ( $fetchWS_amt->bill_against == '2' ) 
                           
                                {
                           
                                    $bm_supply = mysqli_query($con,"SELECT bms_supply, bms_supply_ssc, bms_supply_uom FROM  prj_bms_supply_mstr WHERE id='".$fetchWS_amt->bms_id."' AND unique_id='".$res_mng_tow->unique_id."' ");
                           
                                    $res_bm_supply = mysqli_fetch_object($bm_supply);
                           
                           
                           
                                    $bm_name = $res_bm_supply->bms_supply;
                           
                                    $hsn = $res_bm_supply->bms_supply_ssc;
                           
                                    $uom = $res_bm_supply->bms_supply_uom;
                           
                                }
                           
                           
                           
                                $rate = $fetchWS_amt->rate;
                           
                                $total_unit = $fetchWS_amt->total_unit;
                           
                                $basic_req_id = $fetchWS_amt->basic_req_prcnt;
                           
                           
                           
                                      $prj_bms_billing = mysqli_query($con,"SELECT * FROM  prj_bms_billing WHERE id='".$basic_req_id."' AND type='".$fetchWS_amt->bill_against."' ");
                           
                                      $res_bms_billing = mysqli_fetch_object($prj_bms_billing);                                            
                           
                                      $basic_per = $res_bms_billing->billing_per;
                           
                           
                           
                                $gst_req_prcnt = 100 ;
                           
                                $get_taxamount = $total_unit * $rate ;
                           
                                ?>
                        <tr>
                           <td class="p-1"><?php echo $i;?></td>
                           <td class="p-1">
                              <?php 
                                 if ( $fetchWS_amt->bill_against != '3' ) 
                                 
                                 {
                                 
                                     $particular = $fetchWS_amt->bms_desc." (".$bm_name.")";
                                 
                                 }
                                 
                                 echo $particular;
                                 
                                 ?>
                           </td>
                           <td class="p-1"><?= $hsn ?></td>
                           <td class="p-1"><?php echo $total_unit;?></td>
                           <td class="p-1"><?= $uom ?></td>
                           <td class="p-1"><?php echo $rate;?></td>
                           <td class="p-1"><?php
                              $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetchWS_amt->igst'");
                              
                              $fetch_igst = mysqli_fetch_object($sql_gstslab);
                              
                              
                              
                              $IGST = ( $sql_gstslab->num_rows>0 ) ? $fetch_igst->gstslab : '';
                              
                              echo $IGST;
                              
                              ?>
                           </td>
                           <td class="p-1">
                              <?php
                                 $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetchWS_amt->cgst'");
                                 
                                 $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                 
                                 
                                 
                                 $CGST = ( $sql_gstslab1->num_rows>0 ) ? $fetch_cgst->gstslab : '';
                                 
                                 echo $CGST;
                                 
                                 ?>
                           </td>
                           <td class="p-1">
                              <?php
                                 $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetchWS_amt->sgst'");
                                 
                                 $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                 
                                 
                                 
                                 $SGST = ( $sql_gstslab2->num_rows>0 ) ? $fetch_sgst->gstslab : '';
                                 
                                 echo $SGST;
                                 
                                 ?>
                           </td>
                           <?php
                              if ( !isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) ) 
                              
                              {
                              
                                  ?>
                           <td class="p-1"><?php echo 123 ;?></td>
                           <?php
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && !isset($_POST['gst_hide_prnt'])) 
                              
                              {
                              
                                  ?>
                           <td class="p-1"><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) )
                              
                              {
                              
                                  ?>
                           <?php
                              }
                              
                              else
                              
                              {
                              
                                  ?>
                           <td class="p-1"><?php echo $basic_per ;?></td>
                           <td class="p-1"><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              ?>
                           <td class="p-1"><span class="tax_amt"><?php echo number_format((float)$get_taxamount, 2, '.', '');?></span></td>
                           <td class="p-1">
                              <?php 
                                 if ( $fetchWS_amt->igst!=0 ) 
                                 
                                 {
                                 
                                     $isgt_value = $fetch_igst->intstrate;
                                 
                                     $gst_val = ($get_taxamount * $isgt_value / 100);
                                 
                                 }
                                 
                                 
                                 
                                 if ( $fetchWS_amt->cgst!=0 && $fetchWS_amt->sgst!=0 ) 
                                 
                                 {
                                 
                                     $cgst_value = $fetch_cgst->intstrate;
                                 
                                     $sgst_value = $fetch_sgst->intstrate;
                                 
                                     $gst_val = ($get_taxamount * ($cgst_value + $sgst_value) / 100);
                                 
                                 }
                                 
                                 ?>
                              <span class="gst_val"><?php echo number_format((float)$gst_val, 2, '.', '');?></span>
                           </td>
                           <td class="p-1">
                              <?php 
                                 $total_amount = $get_taxamount + $gst_val;
                                 
                                 ?>
                              <span class="grand_total"><?php echo number_format((float)$total_amount, 2, '.', '');?></span>
                           </td>
                        </tr>
                        <?php                                           
                           $WStot_tax_amnt += $get_taxamount; 
                           
                           $WStotal_gst_val += $gst_val;
                           
                           $WSgrand_total += $total_amount; 
                           
                           } 
                           
                           
                           
                           $TRLtot_tax_amnt = $TRLtotal_gst_val = $TRLgrand_total = 0;
                           
                           
                           
                           $trial_amt_details =mysqli_query($con,"SELECT * FROM prj_amt_trial_details_ei WHERE unique_id='".$EIunique_id."' ");
                           
                           while( $fetch_Trial_amt = mysqli_fetch_object($trial_amt_details) )
                           
                           {
                           
                           // echo "<pre>"; print_r($fetch_Trial_amt);
                           
                           
                           
                           //$i = ($WS_amt_details->num_rows)+1; 
                           
                           $i++;
                           
                           $hsn = '-';
                           
                           $uom = '-';
                           
                           $habitate_name = $fetch_Trial_amt->habitate;
                           
                           
                           
                           $rate = $fetch_Trial_amt->rate;
                           
                           $total_unit = $fetch_Trial_amt->total_unit;
                           
                           $basic_req_prcnt = $fetch_Trial_amt->basic_req_prcnt;
                           
                           $gst_req_prcnt = 100 ;
                           
                           $get_taxamount = $total_unit * $rate ;
                           
                           ?>
                        <tr>
                           <td><?php echo $i;?></td>
                           <td><?= $habitate_name ?></td>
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
                           <!-- <td><?php echo $basic_req_prcnt ;?></td>
                              <td><?php echo $gst_req_prcnt ;?></td> -->
                           <?php
                              if ( !isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) ) 
                              
                              {
                              
                                  ?>
                           <td><?php echo $basic_req_prcnt ;?></td>
                           <?php
                              }
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && !isset($_POST['gst_hide_prnt'])) 
                              
                              {
                              
                                  ?>
                           <td><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              
                              
                              elseif ( isset($_POST['basic_hide_prnt']) && isset($_POST['gst_hide_prnt']) )
                              
                              {
                              
                                  ?>
                           <?php
                              }
                              
                              else
                              
                              {
                              
                                  ?>
                           <td><?php echo $basic_req_prcnt ;?></td>
                           <td><?php echo $gst_req_prcnt ;?></td>
                           <?php
                              }
                              
                              ?>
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
                           <th  class="p-1" <?= $colspan ?> style="text-align:right;">TOTAL</th>
                           <th class="p-1"><?= number_format((float)$tot_tax_amnt, 2, '.', ''); ?></th>
                           <th class="p-1"><?= number_format((float)$total_gst_val, 2, '.', ''); ?></th>
                           <th class="p-1"><?= number_format((float)$grand_total, 2, '.', ''); ?></th>
                        </tr>
                        <tr>
                           <th class="p-1" colspan="2">AMOUNT IN WORDS :</th>
                           <td class="p-1" colspan="13"><?php echo $db-> AmountInWords($grand_total);?></td>
                        </tr>
                     </table>
                     <table class="table bg-col" style="width: 100%;" >
                        <tbody>
                           <tr>
                              <td class="py-2">
                                 <h5 class="ml-1">Note:- <span><?php echo $fetch_client->EI_msg; ?></span></h5>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <table class="table table-borderless TermsConditions">
                        <?php 
                           $sqlquery=mysqli_query($con,"SELECT * FROM `exp_journal_approval` WHERE `journal_id`='$jrnlid'");
                           
                           $check = mysqli_fetch_array($sqlquery);
                           
                           ?>
                        <tr class="last-tr">
                           <td class="short-td">
                              <h5>Terms & Conditions:</h5>
                             
                              <!-- To get state -->
                              <?php
                                 $billing_from = $fetch_client->billing_from;
                                 
                                 $get_state = mysqli_query($con,"SELECT * FROM prj_state WHERE id ='".$billing_from."' ");
                                 
                                 $get_result = mysqli_fetch_object($get_state);
                                 
                                 $statename = $get_result->sname;
                                 
                                 ?>
                              <h6>1:All Disputes are subjected To <?=$statename?> jurisdiction only.</h6>
                              <h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>
                           </td>
                           <td class="long-td">
                              <!--<img src="../images/surya-barcode.png" class="img-thumbnail" alt="">-->
                           </td>
                           <td class="short-td2">
                               
                              <p class="last-signature">Authorised Signatory</p>
                              
                              <h5 class="text-end"><b>For <?php echo $row->organisation;?></b></h5>
                              <div class="text-end">
                                 <?php 
                                    if ($org_id=='4') //surya international enterprise
                                    
                                    {
                                    
                                        ?>
                                 <!--<img src="../images/surya-international-entrp-stamp_pdf.png" class="img-thumbnail" alt="" >-->
                                 <?php
                                    }

                                    if ($org_id=='2') //suryam international 
                                    
                                    {
                                    
                                       ?>
                                 <!--<img src="../images/suryam-international-stamp_pdf.png" class="img-thumbnail" alt="">-->
                                 <?php
                                    }
                                    
                                    ?>
                              </div>
                           </td>
                        </tr>
                     </table>
                  </div>
                  <!-- /.table-responsive -->
               </div>
               <!-- /.panel-body -->
            </div>
         </div>
      </div>
   </body>
   <?php 
      }   //EI statement END
      
         ?>
</html>
<?php
   //exit;
   
   $content = ob_get_contents();
   
   ob_end_clean();
   
   
   
   //call watermark content aand image
   
   $mpdf->SetWatermarkText('');
   
   $mpdf->showWatermarkText = true;
   
   $mpdf->watermarkTextAlpha = 0.1;
   
   $mpdf->WriteHTML($content);
   
   
   
   //save the file put which location you need folder/filname
   
   $mpdf->Output("$filename".date("Y-m-d").".pdf", 'I');
   
   
   
   //out put in browser below output function
   
   //$mpdf->Output();*/
   
   
   
   }
   
   
   
   ?>