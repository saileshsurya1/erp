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
      <!-- <link href="../../css/bootstrap.min.css" rel="stylesheet"> -->
      <!-- MetisMenu CSS -->
      <!-- <link href="../../css/metisMenu.min.css" rel="stylesheet"> -->
      <!-- Timeline CSS -->
      <!-- <link href="../../css/timeline.css" rel="stylesheet"> -->
      <!-- Custom CSS -->
      <!-- <link href="../../css/startmin.css" rel="stylesheet"> -->
      <!-- Morris Charts CSS -->
      <!-- <link href="../../css/morris.css" rel="stylesheet"> -->
      <!-- Custom Fonts -->
      <!-- <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css"> -->
      <!-- <link href="../../css/custom-menu.css" rel="stylesheet" type="text/css"> -->
      <!-- <link href="../../css/responcive.css" rel="stylesheet" type="text/css"> -->
      <script src="../../js/jquery.min.js"></script>
      <!-- Bootstrap Core JavaScript -->
      <!-- <script src="../../js/bootstrap.min.js"></script> -->
      <link rel="shortcut icon" href="images/favicon.png"/>
      
      <style>
         *{
            margin: 0 !important;
            box-sizing: border-box;
            font-family: sans-serif;
         }
         table {
            font-size: 12px !important;
            font-family: sans-serif;
            vertical-align: top;
            border-collapse: collapse;
            width: 100%;
            text-align: left;
            border: 1px solid #000;
         }
         .bor-0{
            border: 0px !important;
         }

         th ,td{
            border: 1px solid #000 ;
            text-align: left;
            padding: 5px;
         }
         .wid-50{width: 50%;}
         .wid-100{width: 100% !important;}
         .text_right{text-align: right;}
         .text_center{text-align: center;}
         .gp_end{margin-top: 2px !important;margin-bottom: 2px !important;}
         .gp_top{margin-top: 70px !important;margin-bottom: 2px !important;}
         .mb-1 {
             margin-bottom: 4px !important;
         }
         .border-bottom-2 {
                border-bottom: 1px solid #cbcbcb !important;
         }
         .border-end {
             border-right:0px !important;
         }
          .border-lef {
             border-left: 0px !important;
         }
         .img_size{
            width:90px !important;
         }
         .img_head{
           height: 150px !important;
           width: 100% !important;
         }
         .mrgn_top{
           margin-top: 200px !important;
         }
          .page-break {
              page-break-before: always;
          }
      </style>
   </head>
   <?php 
      if ( $bill_type=='PI' ) //for PI
      {
        $unique_id = $_POST['uniq_id'];

        function AmountInWords($amount)
{
   $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
   // Check if there is any number after decimal
   $amt_hundred = null;
   $count_length = strlen($num);
   $x = 0;
   $string = array();
   $change_words = array(0 => '', 1 => 'One', 2 => 'Two',
     3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
     7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
     10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
     13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
     16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
     19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
     40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
     70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety');
    $here_digits = array('', 'Hundred','Thousand','Lakh', 'Crore');
    while( $x < $count_length ) {
      $get_divider = ($x == 2) ? 10 : 100;
      $amount = floor($num % $get_divider);
      $num = floor($num / $get_divider);
      $x += $get_divider == 10 ? 1 : 2;
      if ($amount) {
       $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
       $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
       $string [] = ($amount < 21) ? $change_words[$amount].' '. $here_digits[$counter]. $add_plural.' 
       '.$amt_hundred:$change_words[floor($amount / 10) * 10].' '.$change_words[$amount % 10]. ' 
       '.$here_digits[$counter].$add_plural.' '.$amt_hundred;
        }
   else $string[] = null;
   }
   $implode_to_Rupees = implode('', array_reverse($string));
   $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
   " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
   return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}

        ?>
   <body>
      <?php 
         $sql= mysqli_query($con,"SELECT x.*,y.organisation,y.stmp_id_pic,y.ltrhead_image FROM coll_cmc_billprint x,prj_organisation y WHERE x.id='$view_id' AND x.orgn=y.id ORDER BY y.organisation");
            $row = mysqli_fetch_object($sql);
            $sql_client = mysqli_query($con,"SELECT x.*,z.conprsnm FROM coll_cmc_billprint x,fin_customers z WHERE x.client_id=z.id AND x.id ='$view_id'");
            $fetch_client = mysqli_fetch_object($sql_client);
              $basic_req_display =  ( isset($_POST['basic_hide_prnt']) ) ? 'display: none !important;' : '';
      
              $gst_req_display =  ( isset($_POST['gst_hide_prnt']) ) ? 'display: none !important;' : '';
         ?>
      <div id="wrapper">
         <div id="page-wrapper">
            <div class="row">
               <!-- <div>
                  <?php 
                     if( $sql_client->num_rows > 0 )
                        {
                     
                        ?>
                  <h5 class="text_center">PROFORMA INVOICE </h5>
                  <?php
                     }
                     
                     ?>
                  <p class="text_center"> <?php echo $row->organisation;?></p>
                  <p class="text_center">A/24, BDA, ANANTA VIHAR, PHASE II, POKHARIPUT, BHUBANESWAR, ODISHA - 751020</p>
               </div> -->
               <div>
               <?php if(isset($_POST['with_ltr_head']) && $_POST['with_ltr_head']==1){ ?>
               <img src="../../master_fin/photo_id/<?php echo $row->ltrhead_image;?>" class="img-thumbnail img_head"> 
               <h5 class="text_center gp_end">PROFORMA INVOICE </h5>
               <?php }else{?>
               <br><br>
               <h5 class="text_center gp_top">PROFORMA INVOICE </h5>
               <?php }?>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <table class="table table-bordered border-secondary mb-1">
                     <tbody>
                        <tr class="success border_round">
                           <th class="bor-0 border-bottom-2">ORG NAME. : </th>
                           <td class="bor-0 border-bottom-2"><?php echo $row->organisation;?></td>
                           <th class="bor-0 border-bottom-2">INV NO.</th>
                           <td class="bor-0 border-bottom-2"><?php if( $sql_client->num_rows > 0 ){ echo $row->inv_no; }?> </td>
                           <th class="bor-0 border-bottom-2">DATE </th>
                           <td class="bor-0 border-bottom-2"><?php echo $invoice_date = ($row->invoice_date=='0000-00-00')? "" : $row->invoice_date;?></td>
                        </tr>
                        <tr class="success border_round">
                           <th class="bor-0 border-bottom-2"> BILL ADDRESS :</th>
                           <?php 
                              $sql_add = mysqli_query($con,"SELECT x.*,z.* FROM pur_address x,coll_cmc_billprint z  WHERE x.addrss_type='Billing Address' AND x.sid=z.billing_from AND z.id='$view_id'");
                              $fetch_add = mysqli_fetch_object($sql_add);

                              $sql_wono = mysqli_query($con,"SELECT x.*,z.sp_name,y.* FROM coll_cmc_billprint x,prj_order y,prj_order_details z  WHERE x.project_id=y.project_name AND y.unique_id=z.unique_id AND z.sp_name=x.sp_id AND x.id='$view_id'");
                              $fetch_wono = mysqli_fetch_object($sql_wono);
                              
                              ?>
                           <td class="bor-0 border-bottom-2"><?php echo $fetch_add->addrs_1.",". $fetch_add->addrs_2.",".$fetch_add->addrs_3;?></td>
                           <th class="bor-0 border-bottom-2">WO- NO.</th>
                           <td class="bor-0 border-bottom-2"><?php echo $fetch_wono->pono;?></td>
                           <th class="bor-0 border-bottom-2">DATE</th>
                           <td class="bor-0 border-bottom-2"><?php echo $fetch_wono->loa_date;?></td>
                        </tr>
                        <tr class="success border_round">
                           <th class="bor-0 border-bottom-2">GSTIN NO.</th>
                           <td class="bor-0 border-bottom-2"><?php echo $fetch_add->gstn_no?></td>
                           <th class="bor-0 border-bottom-2">AGMT NO.</th>
                           <td class="bor-0 border-bottom-2"></td>
                           <th class="bor-0 border-bottom-2">DATE</th>
                           <td class="bor-0 border-bottom-2"></td>
                        </tr>
                        <tr class="success border_round">
                           <th class="bor-0">CONTACT NO.</th>
                           <td class="bor-0"></td>
                           <th class="bor-0">Email:</th>
                           <td colspan="3" class="bor-0"></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <table class="mb-1">
                     <tr>
                        <td class="border-end">
                          <table class="bor-0">
                              <tr class="bor-0 border-bottom-2">
                                 <th colspan="2"><h3>CONSIGNEE BILLING DETAILS</h3></th>
                              </tr>
                              <tr class="success bor-0 border-bottom-2">
                                 <th class="p-2 bor-0">CLIENT NAME : </th>
                                 <td class="p-2 bor-0 wid-100"><?php echo $fetch_client->client_name;?></td>
                              </tr>
                              <tr class="success bor-0 border-bottom-2">
                                 <th class="p-2 bor-0">GSTIN NO.:</th>
                                 <td class="p-2 bor-0 wid-100"><?php echo $fetch_client->gst_no;?> </td>
                              </tr>
                              <tr class="success bor-0 border-bottom-2">
                                 <th class="p-2 bor-0">PHONE NO.:</th>
                                 <td class="p-2 bor-0 wid-100"><?php echo $fetch_client->cell;?></td>
                              </tr>
                              <tr>
                                 <th class="p-2 bor-0">ADDRESS :</th>
                                 <td class="bor-0 wid-100"><?php echo $fetch_client->address;?></td>
                              </tr>
                           </table>
                        </td>
                        <td class="border-lef">
                          <table class="bor-0">
                              <tr class="success bor-0 border-bottom-2">
                                 <th colspan="2"><h3>CONSIGNEE SHIPPING DETAILS</h3></th>
                              </tr>

                              <tr class="success bor-0 border-bottom-2">
                                 <th class="p-2 bor-0">CLIENT NAME : </th>
                                 <td class="p-2 bor-0 wid-100"><?php echo $fetch_client->client_name;?></td>
                              </tr>
                              <tr class="success bor-0 border-bottom-2">
                                 <th class="p-2 bor-0">GSTIN NO.:</th>
                                 <td class="p-2 bor-0 wid-100"><?php echo $fetch_client->gst_no;?> </td>
                              </tr>
                              <tr class="success bor-0 border-bottom-2">
                                 <th class="p-2 bor-0">PHONE NO. :</th>
                                 <td class="p-2 bor-0 wid-100"><?php echo $fetch_client->cell;?></td>
                              </tr>
                              <tr>
                                 <th class="p-2 bor-0">ADDRESS :</th>
                                 <td class="bor-0 wid-100"><?php echo $fetch_client->address;?></td>
                              </tr>
                           </table>
                        </td>
                     </tr>
                  </table>
               </div>
               
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <table class="table table-bordered border-secondary mb-1">
                     <tr class="success">
                        <th class="p-2"><label>Particulars</label></th>
                        <th class="p-2"><label>HSN/SAC</label></th>
                        <th class="p-2"><label>UOM</label></th>
                        <th class="p-2"><label>QTY</label></th>
                        <th class="p-2"><label>Rate</label></th>
                        <th class="p-2"><label>Taxable Amount</label></th>
                        <th class="p-2"><label>IGST</label></th>
                        <th class="p-2"><label>CGST</label></th>
                        <th class="p-2"><label>SGST</label></th>
                        
                        <?php
                           $colspan = 'colspan="9"';
                           
                           ?>
                        <th class="p-2"><label>GST Amount</label></th>
                        <th class="p-2"><label>Total Amount</label></th>
                     </tr>
                     <tr class="success">
                        <td class="p-1">
                           <?php
                           $query="SELECT x.project_id,x.sp_id,y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'";
                           $sql_rate = mysqli_query($con,$query);
                              $fetch_rate = mysqli_fetch_object($sql_rate);
                              $prj_id=$fetch_rate->project_id;
                              $prj_sp_id=$fetch_rate->sp_id;
                           $query1="SELECT manp_tow.*, bms_wm.bms_work, bms_wm.bms_work_desc, bms_wm.id AS bms_work_ID
                                                   FROM prj_manpower_tow AS manp_tow
                                                   LEFT JOIN prj_bms_work_mstr AS bms_wm ON manp_tow.unique_id = bms_wm.unique_id 
                                                   WHERE manp_tow.project_id='".$prj_id."' AND manp_tow.sproject_id='".$prj_sp_id."' ";
                           $all_bms_data = mysqli_query($con,$query1);
                           $fetch_bms = mysqli_fetch_object($all_bms_data);

                           $query2="SELECT z.uom,z.hsn_code FROM prj_bill_material x,prj_material_info y,prj_material z
                              WHERE x.project_name='$prj_id' AND x.sub_id='$prj_sp_id' AND x.unique_id=y.unique_id AND y.material_name=z.id";
                           $sql_ft = mysqli_query($con,$query2);
                           $fetch_prj = mysqli_fetch_object($sql_ft);

                           echo $fetch_bms->bms_work_desc;
                           ?>
                        </td>
                        <td class="p-1"><?php if(mysqli_num_rows($sql_ft)>0){echo $fetch_prj->hsn_code;}?></td>
                        <td class="p-1"><?php if(mysqli_num_rows($sql_ft)>0){echo $fetch_prj->uom;}?></td>
                        <td class="p-1"><span id="t_unit"><?php if(isset($_POST['ttl_qty_num'])){echo $_POST['ttl_qty_num'];}?></span></td>
                        <td class="p-1">
                           <?php
                              
                              echo $fetch_rate->rate;

                              $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$sql_rate->igst'");
                              if(mysqli_num_rows($sql_gstslab)>0){
                              $fetch_igst = mysqli_fetch_object($sql_gstslab);
                              }

                           ?>
                        </td>
                        <td class="p-1"><span id="amnt"><?php if(isset($_POST['ttl_qty_num'])){echo $_POST['ttl_qty_num']*$fetch_rate->rate;}?></span></td>
                        <td class="p-1">
                           <span id="i_gst">
                            <?php
                            $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_rate->igst'");
                                  if(mysqli_num_rows($sql_gstslab)>0){
                                  $fetch_igst = mysqli_fetch_object($sql_gstslab);
                                  echo trim($fetch_igst->gstslab,"IGST@");
                                  }else{
                                    $igst_per="0"."%";
                                    echo $igst_per;
                                  } 
                            ?>
                           </span>
                        </td>
                        <td class="p-1">
                           <span id="c_gst">
                               <?php 
                               $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_rate->cgst'");
                                  if(mysqli_num_rows($sql_gstslab1)>0){
                                  $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                                  echo trim($fetch_cgst->gstslab,"CGST@");
                                  }else{
                                    $cgst_per="0"."%";
                                    echo $cgst_per;
                                  } 
                               ?>
                           </span>
                        </td>
                        <td class="p-1">
                           <span id="s_gst">
                               <?php 
                               $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_rate->sgst'");
                                  if(mysqli_num_rows($sql_gstslab2)>0){
                                  $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                                  echo trim($fetch_sgst->gstslab,"SGST@");
                                  }else{
                                    $sgst_per="0"."%";
                                    echo $sgst_per;
                                  } 
                               ?>
                           </span>
                        </td>
                        <td class="p-1" id="tgstmm"><?php if(isset($_POST['ttl_gst_val'])){echo $_POST['ttl_gst_val'];}?></td>
                        <td class="p-1" id="tamt"><?php if(isset($_POST['ttl_amt'])){echo $_POST['ttl_amt'];}?></td>
                     </tr>
                  </table>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <table class="table table-bordered border-secondary mb-1">
                     <tr>
                        <td class="py-2">
                           <h5>Note:- <span><?php echo $fetch_client->msg; ?></span></h5>
                        </td>
                     </tr>
                  </table>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <table class="table table-bordered mb-1">
                     <tbody>
                        <tr class="bor-0">
                           <td class="bor-0 wid-50">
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
                              <h6>1:All Disputes are subjected to Bhubaneswar,Odisha jurisdiction only.</h6>
                              <h6>2:Our responsibility ceases after delivery if goods from our workshop.</h6>
                           </td>
                           <td class="bor-0 wid-50 text_right">
                              <?php if(isset($_POST['with_stamp']) && $_POST['with_stamp']==2){ ?>
                              <h5 class="text-end"><b>For <?php echo $row->organisation;?></b></h5>
                              
                              <div class="text-center">
                                
                                <img src="../../master_fin/photo_id/<?php echo $row->stmp_id_pic;?>" class="img-thumbnail img_size"> 
                                
                              </div>
                              <p>Authorised Signatory</p>
                           <?php }else{?>
                              <h5 class="text-end"><b>For <?php echo $row->organisation;?></b></h5>
                              <br><br><br><br><br>
                              <p class="mrgn_top">Authorised Signatory</p>
                           <?php }?>
                           </td>
                        </tr>
                     </tbody>
                  </table>
               </div>
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 page-break">
                  <table class="table table-bordered mb-1">
                     <tr>
                        <th rowspan="2">SL.NO</th>th
                        <th rowspan="2">BLOCK</th>
                        <th rowspan="2">GP</th>
                        <th rowspan="2">VILLAGE</th>
                        <th rowspan="2">FROM</th>
                        <th rowspan="2">TO</th>
                        <th rowspan="2">QTY</th>
                        <th rowspan="2">RATE</th>
                        <th rowspan="2">TAXABLE AMOUNT</th>
                        <th colspan="2">IGST</th>
                        <th colspan="2">CGST</th>
                        <th colspan="2">SGST</th>
                        <th rowspan="2">GST AMT</th>
                        <th rowspan="2">TOTAL AMT</th>
                     </tr>
                     <tr>
                        <th>%</td>
                        <th>AMT</td>
                        <th>%</td>
                        <th>AMT</td>
                        <th>%</td>
                        <th>AMT</td>
                     </tr>
                     <?php
                     $i = 1;
                  
                     $sql_amt_details = mysqli_query($con,"SELECT x.unique_id,x.project_id,x.sp_id,y.* FROM coll_cmc_billprint x,coll_cmc_amt_details y WHERE x.unique_id=y.unique_id AND x.id='$view_id'");
                
                     

               
                     while($fetch_amt = mysqli_fetch_object($sql_amt_details)){
                     ?>
                     <tr class="success">
                        <td class="p-1"><?php echo $i;?></td>
                        <td class="p-1"><?php 
                        $sql_block = mysqli_query($con,"SELECT blockname FROM prj_block WHERE id='$fetch_amt->block'");
                        $fetch_block = mysqli_fetch_object($sql_block);
                        echo $fetch_block->blockname;
                        ?></td>
                        <td class="p-1">
                           <?php 
                        $sql_gp = mysqli_query($con,"SELECT gpname FROM prj_gpanchayat WHERE id='$fetch_amt->gp'");
                        $fetch_gp = mysqli_fetch_object($sql_gp);
                        echo $fetch_gp->gpname;
                        ?>
                        </td>
                        <td class="p-1">
                        <?php 
                        $sql_vllg = mysqli_query($con,"SELECT villagename FROM prj_village WHERE id='$fetch_amt->village'");
                        $fetch_vllg = mysqli_fetch_object($sql_vllg);
                        echo $fetch_vllg->villagename;
                        ?> 
                        </td>
                        <td class="p-1">
                           <?php
                           $sql_date1 = mysqli_query($con,"SELECT * FROM coll_cmc_list_details WHERE habitate LIKE '%$fetch_amt->habitate%' AND unique_no='$fetch_amt->uniq_no' AND unique_id= '$fetch_amt->unique_id' ORDER BY id ASC LIMIT 1");
                           $fetch_date1 = mysqli_fetch_object($sql_date1);
                           $p_id=$fetch_amt->project_id;
                           $s_id=$fetch_amt->sp_id;
                           $first_period_dt=$fetch_date1->period;
                           //echo "SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'";
                           $fetch_main_v = mysqli_query($con,"SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");
                           if(mysqli_num_rows($fetch_main_v) >0)
                           {
                           $fetch_per = mysqli_fetch_object($fetch_main_v);
                           $main_v_mode=$fetch_per->mode;
                           if( $fetch_per->mode == 'Monthly')
                           {
                           $time_period = 1;
                           }
                           else if( $fetch_per->mode == 'Quarterly')
                           {
                           $time_period = 3;
                           }
                           else if( $fetch_per->mode == 'Half Yearly')
                           {
                           $time_period = 6;
                           }
                           else if( $fetch_per->mode == 'Yearly')
                           {
                           $time_period = 12;
                           }
                           $time_period;
                           $f_date=strtotime($first_period_dt);
                           echo $f_dt=date("Y-m-d",strtotime(-$time_period.'month',$f_date));
                           }

                           ?>
                        </td>
                        <td class="p-1">
                           <?php
                           $sql_date = mysqli_query($con,"SELECT period FROM coll_cmc_list_details WHERE habitate LIKE '%$fetch_amt->habitate%'  AND unique_no='$fetch_amt->uniq_no' AND unique_id= '$fetch_amt->unique_id' ORDER BY id DESC LIMIT 1");
                           $fetch_date = mysqli_fetch_object($sql_date);
                           echo $fetch_date->period;
                           ?> 
                        </td>
                        <td class="p-1" class="p-1">
                           <span class="qnty"> <?php echo $fetch_amt->total_unit; $ttl_amnt=$fetch_amt->rate * $fetch_amt->total_unit;?></span>
                        </td>

                        <td class="p-1"><?php echo $fetch_amt->rate;?></td>
                        <td class="p-1"><?php echo number_format("$ttl_amnt",2);?></td>
                        <td class="p-1">
                           <?php
                           $sql_gstslab = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->igst'");
                           $fetch_igst = mysqli_fetch_object($sql_gstslab);
                           ?>
                           <?php if($fetch_igst->gstslab!=""){echo trim($fetch_igst->gstslab,"IGST@");}else{$igst_per="0"."%";echo $igst_per; }?>
                        </td>
                           <?php
                           $sql_gstslab1 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->cgst'");

                           $fetch_cgst = mysqli_fetch_object($sql_gstslab1);
                           $sql_gstslab2 = mysqli_query($con,"SELECT gstslab,intstrate FROM fin_gst_slab  WHERE id='$fetch_amt->sgst'");

                           $fetch_sgst = mysqli_fetch_object($sql_gstslab2);
                           ?>
                        <td class="p-1" class="p-1">
                           <?php $am =  $fetch_amt->total_unit * $fetch_amt->rate * ($fetch_igst->intstrate / 100);
                           //echo $am;
                           ?>
                        <span id="ss<?php echo $i;?>" class="ss"><?php echo $am;?></span> 

                        </td class="p-1">
                        
                        <td class="p-1"><?php if($fetch_cgst->gstslab!=""){echo trim($fetch_cgst->gstslab,"CGST@");}else{$cgst_per="0"."%";echo $cgst_per; }?></td>
                        <td class="p-1">
                           <?php 
                           $am1 =  $fetch_amt->total_unit * $fetch_amt->rate * ($fetch_cgst->intstrate / 100);

                           ?>
                           <span  class="cg"><?php echo $am1;?></span>  
                        </td>
                        <td class="p-1"><?php if($fetch_sgst->gstslab!=""){echo trim($fetch_sgst->gstslab,"SGST@");}else{$sgst_per="0"."%";echo $sgst_per; }?></td>
                        <td class="p-1"><?php //echo $fetch_amt->sgst;
                           $am2 =  $fetch_amt->total_unit * $fetch_amt->rate * ($fetch_sgst->intstrate / 100);
                              //echo $am;
                        ?>
                           <span  class="sg"><?php echo $am2;?></span>  
                        </td>
                        <td class="p-1"><?php echo $fetch_amt->gst_val;?></td>
                        <td class="p-1"><?php echo $fetch_amt->amount;?></td>


                     </tr>
                     <?php $i++;} ?>
                     <tr>
                     <?php
                     $sql_total = mysqli_query($con,"SELECT SUM(x.igst) AS sum_igst,SUM(x.cgst) AS sum_cgst,SUM(x.sgst) AS sum_sgst,SUM(x.gst_val) AS sum_gst_amt,SUM(x.amount) AS sum_amt FROM coll_cmc_amt_details_temp x,coll_cmc_billprint y WHERE x.unique_id=y.unique_id AND y.id='$view_id'");

                     $fetch_total = mysqli_fetch_object($sql_total);
                     ?>
                        <td>TOTAL</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td colspan="2"><!-- <?php echo $fetch_total->sum_igst;?> -->
                           <span id="igs" style="float:right;"><?php if(isset($_POST['igst_val'])){echo $_POST['igst_val'];}?></span>
                        </td>
                           
                        <td colspan="2"><!-- <?php echo $fetch_total->sum_cgst;?> -->
                           <span id="cgs" style="float:right;"><?php if(isset($_POST['cgst_val'])){echo $_POST['cgst_val'];}?></span>
                        </td>
                        <td colspan="2"><!-- <?php echo $fetch_total->sum_sgst;?> -->
                           <span id="sgs" style="float:right;"><?php if(isset($_POST['sgst_val'])){echo $_POST['sgst_val'];}?></span>
                        </td>
                        <td>
                           <span id="t_sm_gst"><?php echo $fetch_total->sum_gst_amt;?></span></td>
                        <td>
                           <span id="t_sm_amt"><?php echo $fetch_total->sum_amt;$total=$fetch_total->sum_amt;?></span>
                        </td>
                        <script>
                           $(document).ready(function(){
                           var  total_gst_amt =    $('#t_sm_gst').text();
                              var total_amt_amout =$('#t_sm_amt').text();
                              $('#tgstmm').text(total_gst_amt);
                              $('#tamt').text(total_amt_amout);
                              var amnt=total_amt_amout-total_gst_amt;
                                 $('#amnt').text(amnt.toFixed(2));
                           })
                        </script>
                           
                     </tr>
                     <tr>
                        <td colspan="17">AMOUNT IN WORDS :<?php echo AmountInWords($total);?></td>

                     </tr>
                  </table>
               </div>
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