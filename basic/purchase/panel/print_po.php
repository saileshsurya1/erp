<?php
require_once('../../config.php');
include_once('mpdf/mpdf/mpdf.php');

$mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 9,     // font size - default 0
 'Calibri',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait

// $mpdf=new mPDF('utf-8', 'A4', 0, '', 0, 0, 0, 0, 0, 'L');

 
// $stylesheet = file_get_contents('mpdf/mpdf/mpdf.css'); // external css
// $mpdf->WriteHTML($stylesheet,1);
//$mpdf->setFooter('{PAGENO}'); 

ob_start();
?>
<style>
table {
  border-collapse: collapse;

}
table, td, th {
  border: 1px solid black;
  
}

td.rate, .amount, .gst_rate, .total_amount, .transport_rate, .transport_amount, .transport_gst_rate, .transport_total, .inspection_rate, .inspection_amount, .inspection_gst_rate, .inspection_total, .total_sum_all{
text-align: right;
}
td.p_o, .p_m, .f_m, .m_p, .m_d, .s_a{
  text-align: center;
}
.noborder td{
  border:0;
}
td.material_name{
  width: 250px;
}
.sign td{
  padding-top: 80px;
}
</style>


<div id="page_print">
 <div id="print_header">
 </div>
 <div id="print_body">

  <div class="full_page">
    <table  width="100%">
        <?php
          $ide = $_GET['id'];
      $vw = mysqli_query($con,"SELECT x.*,y.`organisation`, y.`cin_no`, z.`suplr_pincode` FROM `prj_po_order` x, `prj_organisation` y,`prj_supplier` z WHERE x.`id`=$ide AND x.`supl_name`=z.`id` AND x.`org_id` = y.`id` AND x.`status`='1'");
          $fetchp = mysqli_fetch_object($vw); 
          if( $fetchp->currency == 'INR') { $currencycode = 'Rs.'; $currency1 = 'Rupees '; $currency = '';} 
          if( $fetchp->currency == 'USD') { $currencycode = '$'; $currency1 = 'US Dollar '; $currency = '(USD)';} 
          if( $fetchp->currency == 'GBP') { $currencycode = '&pound;'; $currency1 = 'Pound Sterling '; $currency = '(GBP)';}
          if( $fetchp->currency == 'CNY') { $currencycode = '&yen;'; $currency1 = 'Chinese Yuan '; $currency = '(CNY)';} 
          if( $fetchp->currency == 'EURO') { $currencycode = '&euro;'; $currency1 = 'Euro '; $currency = '(EURO)';}           
         if( $fetchp->currency == NULL) { $currencycode = 'Rs.'; $currency1 = 'Rupees '; $currency = '';} 
        ?>
        <tr >
          <td colspan="9" ><center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper($fetchp->organisation); ?></b></strong></center><center>CIN NO. <?php echo strtoupper($fetchp->cin_no); ?></center></td>
        </tr>
        <?php $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname` FROM `pur_address` x,`prj_state` z,`prj_district` a,`prj_po_order` b,`prj_organisation` c WHERE x.`id`= b.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id`  AND b.`id`='$ide'");
                                        $adftch = mysqli_fetch_object($adqry);?> 
        <tr>
          <td colspan="9"><!--<center>Regd. Office: H/O-M Shivaji, 2nd Lane Gandhi Nagar, Berhampur, Odisha, India</center style="margin-bottom: 2px;"><br>
          <center>Branch Office: A/24, BDA HIG DUPLEX, ANANTA VIHAR, PHASE II, POKHARIPUT - 751020</center style="margin-bottom: 2px;"><br>-->
          <center><?php echo $adftch->addrs_1.', '.$adftch->addrs_2.', '.$adftch->addrs_3.', '.$adftch->distname.', ('.$adftch->sname.'), PIN- '.$adftch->pin_code.', GST- '.$adftch->gst_no;?></center><br />
          <center>Email: surya.group114@gmail.com, paresh.tutu5@gmail.com, Mob: 7440012146,7440012105</center style="margin-bottom: 2px;">
        </td>
        </tr>
        <tr>
          <td colspan="9">
            <center>
              <b style="font-size: 14px;">
                 <?php
                  if($fetchp->po_type == 'po_order'){
                  echo "<strong><b>PURCHASE ORDER</b></strong>"; 
                } else if($fetchp->po_type == 'job_order'){
                  echo "<strong><b>JOB ORDER</b></strong>";
                }
                 else if($fetchp->po_type == 'asset_purchase_order'){
                   echo "<strong><b>ASSET PURCHASE ORDER</b></strong>";
                  }
                ?>



              </b>
            </center>
          </td>
        </tr>
         <tr >
          <td colspan="6"><b>
            <?php
              if($fetchp->po_type == 'po_order'){
                echo "PO No: ";
              }
              else if($fetchp->po_type == 'job_order'){
                  echo "JO No: ";
                }
                 else if($fetchp->po_type == 'asset_purchase_order'){
                   echo "PO No: ";
                  }
                  
            ?>
            </b><?php echo $fetchp->po_no; ?>
          </td>
          <td colspan="3"><b>Date: </b><?php  echo date('d-m-Y',strtotime($fetchp->created_on)) ?></td>
        </tr>
        <tr>
          <td colspan="9"><b>REF: </b><?php echo $fetchp->rfrnce; ?></td>
         
        </tr>
        <tr>
           <?php $nw_qry = mysqli_query($con,"SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`=".$fetchp->supl_name);

                    $new_ftch = mysqli_fetch_object($nw_qry); ?>
          <td colspan="9"><b>Supplier Name: </b><?php echo $new_ftch->supplier_name; ?></td>
        </tr>
        <tr>
          <td colspan="9">
            <b>
              Address: </b><?php echo $fetchp->supl_address; ?><br>
            <b>GST No: </b><?php echo $fetchp->supl_gst; ?><br>
             <b>Pin: </b><?php echo $fetchp->suplr_pincode; ?>
          </td>
        </tr>
        <tr class="noborder">
          <td colspan="5"><b>Supplier Point of Contact: </b><?php echo $new_ftch->contact_person; ?><br>
            <b>Email: </b><?php echo $new_ftch->supplier_mail; ?></td>
            <td colspan="4"><b>Contact No.: </b><?php echo $new_ftch->supplier_contact; ?><br>
            <b>Alt. Contact No.: </b><?php echo $new_ftch->supplier_altno; ?></td>
        </tr>
        <tr>

          <td colspan="5">
            <b> Billing Details: </b>
              <p> <?php $id = $_GET['id'];
                                        $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname`,c.`organisation` FROM `pur_address` x,`prj_state` z,`prj_district` a,`prj_po_order` b,`prj_organisation` c WHERE x.`id`= b.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id`  AND b.`id`='$id'");
                                        $adftch = mysqli_fetch_object($adqry);?>
                                        <?php echo $adftch->organisation; ?><br>
                                           State :<?php echo $adftch->sname;?> <br>
                                           District : <?php echo $adftch->distname; ?><br>
                                           <?php echo $adftch->addrs_1; ?><br>
                                           <?php echo $adftch->addrs_2; ?><br>
                                           <?php echo $adftch->addrs_3; ?><br>
                                           <?php echo $adftch->pin_code; ?><br>
                                          <b>GST No. : </b><?php echo $adftch->gst_no; ?></p>
                                        
          </td>
          <td colspan="5" >
            <b>Shipping Details:</b>
              <p style="margin-top: 10px;">                                  <?php $id = $_GET['id'];
                            $nw_org = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE `id`=".$fetchp->ship_org_id);
 $nw_org_ft = mysqli_fetch_object($nw_org); 
                                         $orgqry = mysqli_query($con,"SELECT y.* FROM `prj_state` y WHERE  y.`id`=".$fetchp->ship_addrss_id);

                    $orgfch = mysqli_fetch_object($orgqry); echo $nw_org_ft->organisation; ?><br> State :<?php echo $orgfch->sname; ?>,

                    <?php $dstqry = mysqli_query($con,"SELECT y.* FROM `prj_district` y WHERE  y.`id`=".$fetchp->dist_id);

                    $dstfch = mysqli_fetch_object($dstqry); ?>  District :<?php echo $dstfch->distname;?><br>

                    <?php  $adsqry = mysqli_query($con,"SELECT y.* FROM `pur_address` y WHERE  y.`id`=".$fetchp->address);

                    $adsfch = mysqli_fetch_object($adsqry); echo $adsfch->addrs_1;  ?><br><?php echo $adsfch->addrs_2; ?>,<?php echo $adsfch->addrs_3; ?>,<?php echo $adsfch->pin_code; ?>
                    <br>
                                          <b>GST No.</b><?php echo $adsfch->gst_no; ?><br>
                                           <?php $snqry =mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=".$fetchp->rspn_prsn_id);

            $ftprsn_id = mysqli_fetch_object($snqry);?>
           <b>Responsible Person : </b><?php echo $ftprsn_id->fullname; ?><br>
           <b>Contact No. : </b><?php echo $fetchp->rspnbl_cntct_no; ?>, <?php echo $fetchp->rspnbl_cntct_altrnt; ?>
           </p> 
          </td>
        </tr>
        <?php

function AmountInWords($amount, $currency_id)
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
   return ($implode_to_Rupees ? $currency_id. '' . $implode_to_Rupees : '') . $get_paise;
}

 ?>
        </table>
    <table width="100%">
        <tr>
          <td><center><b>Sl. No</b></center></td>
          <td><center><b>Description</b></center></td>
          <td><center><b>HSN</b></center></td>
          <td><center><b>Qty</b></center></td>
          <td><center><b>UOM</b></center></td>
          <td><center><b>Rate</b></center></td>
          <td><center><b>Amount</b></center></td>
          <td><center><b>GST</b></center></td>
          <td><center><b>Total Amount</b></center></td>
        </tr>
        <?php
          $i=1;
          $unq_id = $fetchp->unique_id;
          $ftch_mat = mysqli_query($con,"SELECT y.*,z.`material_name`,y.`matid` FROM `prj_quotation_material` y, `prj_material` z WHERE y.`unique_id` = $unq_id AND y.`matid` = z.`id` AND y.`status`='1'");
          while($fetchmat = mysqli_fetch_object($ftch_mat)){
        ?>
        <tr colspan="9">
          <td ><center><?php echo $i; ?></center></td>
          <td class="material_name"><?php echo $fetchmat->material_name.' ';  if($fetchmat->description != "") {echo '('.$fetchmat->description.')'; }?></td>
          <td><?php echo $fetchmat->hsn_code; ?></td>
          <td><?php echo $fetchmat->qty; ?></td>
          <td><?php echo $fetchmat->uom; ?></td>
          <td class="rate"><?php $rte = $fetchmat->rate; 
          $b = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $rte); echo $currencycode. ' ' .$b. ' ' .$currency; ?></td>
          <td class="amount"><?php $amnt = $fetchmat->amount; 
          $c = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $amnt); echo $currencycode. ' ' .$c. ' ' .$currency; ?></td>
          <td class="gst_rate"><?php echo $fetchmat->gst_rate.' %'; ?></td>
             <td class="total_amount"><?php $num = round($fetchmat->total_amount, 2);
$a = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $num);  echo $currencycode. ' ' .$a. ' ' .$currency; ?></td>
          </tr>
        <?php $i++; } ?>
        <tr>
        <td colspan="5"><b>TCS Charges@<?php echo $fetchp->tcs_rate;?></b></td>
         <td class="transport_rate"></td>
        <td class="transport_amount"></td>
        <td class="transport_gst_rate" ></td>
        <td class="transport_total" ><?php $tcs_ttl = $fetchp->tcs_total; 
          $c = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $tcs_ttl); echo $currencycode. ' ' .$c. ' ' .$currency; ?></td>
      </tr>
      <tr>
        <td colspan="5"><b>Transportation Charges</b></td>
         <td class="transport_rate"><?php $transport_rte = $fetchp->transport_rate; 
          $d = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $transport_rte); echo $currencycode. ' ' .$d. ' ' .$currency; ?></td>
        <td class="transport_amount"><?php $tpt_amnt = $fetchp->transport_amount; 
          $e = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $tpt_amnt); echo $currencycode. ' ' .$e. ' ' .$currency; ?></td>
        <td class="transport_gst_rate" ><?php echo $fetchp->transport_gst_rate.' %'; ?></td>
        <td class="transport_total" ><?php $trns_prt = $fetchp->transport_total; 
          $c = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $trns_prt); echo $currencycode. ' ' .$c. ' ' .$currency; ?></td>
      </tr>
      <tr>
        <td colspan="5"><b>Inspection Charges</b></td>
        
        <td class="inspection_rate"><?php $insp_rte = $fetchp->inspection_rate; 
          $f = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $insp_rte); echo $currencycode. ' ' .$f. ' ' .$currency; ?></td>
        <td class="inspection_amount"><?php $insp_amnt = $fetchp->inspection_amount; 
          $g = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $insp_amnt); echo $currencycode. ' ' .$g. ' ' .$currency; ?></td>
        <td class="inspection_gst_rate"><?php echo $fetchp->inspection_gst_rate.' %'; ?></td>
        <td class="inspection_total"><?php $insp_ttl = $fetchp->inspection_total; 
          $h = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $insp_ttl); echo $currencycode. ' ' .$h. ' ' .$currency; ?></td>
      </tr>
      <tr>
        <td colspan="5"><b>Warranty: </b><?php if(!is_numeric($fetchp->warranty)){ echo $fetchp->warranty;} else{ echo $fetchp->warranty.' Years';} ?></td>
        <td colspan="3"><b>Subtotal</b></td>
        <td  class="total_sum_all"><?php $ttl_sm_amnt = $fetchp->total_sum_all; 
          $j = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $ttl_sm_amnt); echo $currencycode. ' ' .$j. ' ' .$currency; ?></td>
      </tr>
      <tr>
        <td colspan="9">
          <b>
            Payment Terms:
          </b>

        </td>

      </tr>
      <tr>
        
        <td colspan="3">
         <?php  $ftch_term = mysqli_query($con,"SELECT * FROM  `pur_po_terms`  WHERE `unique_id` = ".$fetchp->unique_id);
    $fetcht = mysqli_fetch_object($ftch_term); ?>
            <b>Lc: </b><?php echo $fetcht->lc; ?>
          
        </td>
        <?php if($fetcht->lc == 'Yes') {?>
        <td colspan="3">
          <b>LC Amount: </b><?php $lc = $fetcht->lc_amnt; 
          $lc_amntt = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $lc); echo $currencycode. ' ' .($lc_amntt). ' ' .$currency; ?>
        </td>
         <td colspan="3">
          <b>LC Days: </b><?php echo $fetcht->lc_days; ?>
        </td>
        </tr><tr>
        <td colspan="3">
        
            <b>Cheque Amount: </b><?php $chq = $fetcht->chque_amnt; 
          $chq_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $chq); echo $currencycode. ' ' .($chq_am). ' ' .$currency; ?>
          
        </td>
        <td colspan="6">
          <b>Cheque Days: </b><?php echo $fetcht->chque_days; ?>
        </td>

      </tr>
      <tr>
        
        <td colspan="3">
        
            <b>Credit Amount: </b><?php $crdt = $fetcht->crdt_amnt; 
          $crdt_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $crdt); echo $currencycode. ' ' .($crdt_am). ' ' .$currency; ?>
          
        </td>
          <td colspan="6">
          <b>Credit Days: </b><?php echo $fetcht->crdt_days; ?>
        </td>
          
  
      </tr>
      <tr>
        
        <td colspan="3">
        
            <b>Advance Amount: </b><?php $advnc = $fetcht->advnc_amt; 
          $advnc_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $advnc); echo $currencycode. ' ' .($advnc_am). ' ' .$currency; ?>
          
        </td>
        <td colspan="3">
          <b>Interim Amount: </b><?php $intm = $fetcht->intrm_amt; 
          $intm_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $intm); echo $currencycode. ' ' .($intm_am). ' ' .$currency; ?>
        </td>
         <td colspan="3">
          <b>Final Amount: </b><?php $fnl = $fetcht->final_amt; 
          $fnl_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $fnl); echo $currencycode. ' ' .($fnl_am). ' ' .$currency; ?>
        </td>
  
      
        <?php } else {?>

            <td colspan="3">
        
            <b>Cheque Amount: </b><?php $chq = $fetcht->chque_amnt; 
          $chq_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $chq); echo $currencycode. ' ' .($chq_am). ' ' .$currency; ?>
          
        </td>
        <td colspan="3">
          <b>Cheque Days: </b><?php echo $fetcht->chque_days; ?>
        </td>
      </tr>
      <tr>
        
        <td colspan="3">
        
            <b>Credit Amount: </b><?php $crdt = $fetcht->crdt_amnt; 
          $crdt_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $crdt); echo $currencycode. ' ' .($crdt_am). ' ' .$currency; ?>
          
        </td>
          <td colspan="3">
          <b>Credit Days: </b><?php echo $fetcht->crdt_days; ?>
        </td>
          <td colspan="3">
          
        </td>
  
      </tr>
      <tr>
        
        <td colspan="3">
        
            <b>Advance Amount: </b><?php $advnc = $fetcht->advnc_amt; 
          $advnc_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $advnc); echo $currencycode. ' ' .($advnc_am). ' ' .$currency; ?>
          
        </td>
        <td colspan="3">
          <b>Interim Amount: </b><?php $intm = $fetcht->intrm_amt; 
          $intm_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $intm); echo $currencycode. ' ' .($intm_am). ' ' .$currency; ?>
        </td>
         <td colspan="3">
          <b>Final Amount: </b><?php $fnl = $fetcht->final_amt; 
          $fnl_am = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $fnl); echo $currencycode. ' ' .($fnl_am). ' ' .$currency; ?>
        </td>
  
      </tr>
      <?php } ?>

      <tr>
        <td colspan="9"><b>Other Terms: </b><br><?php $oterms = $fetchp->other_terms; 

       $abc = explode("/",$oterms);
       $c = count($abc);

       for ($i=0; $i< $c; $i++){

     echo $abc[$i].'<br>';
       } ?></td>
      
    
      </tr>
      <tr>
        <td colspan="9"><b>Expected Delivery Date: </b><?php echo $fetchp->delivery_schedule; ?></td>
       
       
      </tr>
      <tr>
        <td colspan="6"><b>Amount In Words: </b><span  class="word_amnt" id="word_amnt"> </span><?php echo AmountInWords(round($fetchp->total_sum_all, 2), $currency1); ?> Only</td>
        <td colspan="2"><b>Total</b></td>
        <td class="total_sum_all"><b></b><?php $ttl_sm_amnt = round($fetchp->total_sum_all, 2); 
          $k = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $ttl_sm_amnt); echo $currencycode. ' ' .($k). ' ' .$currency; ?></td>
      </tr>

      <tr>
        <td colspan="9">
          
            <b><u>Terms and Conditions :</u></b>
          
            
 - Suppliers Invoice indicating, description and specification of the goods, quantity, unit price, total value, date of delivery should strictly match with our order.<br>
 
 - Management reserves the right to inspect the Goods on or after the Delivery Date & Delivery Location. , at its sole discretion and may reject all or any portion of the Goods if detected defective or not conforming to the standard.<br>

 - The price of any item mentioned in this order should not exceed the PO price.<br>

 
 - Suppliers Invoice indicating, description and specification of the goods, quantity, unit price,total value, date of delivery.<br>
 
 - Material is subject to acceptance of the end client, incase rejected the same will be replaced by supplier at his cost.<br>
 
 - Please notify us immediately if you are unable to deliver as specified. All transit risk/Insurance is covered by supplier.<br>
 
 - Delay of delivery from the date of commencement without any prior intimation may lead to cancel P.O and charged interest @1% per month.<br>
 
 - Material should be as per specification mentioned in our Purchase Order pledge to the supplier.<br>
 
 - Our reserves the right to inspect the Goods on or after the Delivery Date & Delivery Location.,at its sole option, may reject all or any portion of the Goods if it determines the Goods are defective or nonconforming. If it requires replacement of the Goods.<br>

 
 - Unless otherwise specified in the Order, risk of loss of the Goods remains with Seller and title will not pass to Buyer until the Goods are delivered to and accepted by us at the Delivery Location.<br>

 
 - If Seller fails to deliver the Goods or Services in full, on the Delivery Date, we may terminate the Order immediately and Seller shall indemnify to us against any losses,damages, and reasonable costs and expenses attributable to Sellers failure to deliver.<br>

 
 - Material text Report/Warranty Certificate/Inspection Report will be submitted with each supply.<br>
 
 - Manufacturer’s warranty certificate should be with dispatched material.<br>
 
 - Please mention purchase order reference no. on your invoice / bills / challan.<br>
 
 - All statutory deductions will be applicable.<br>
 
 - Any sort of dispute, subject to Bhubaneswar, Odisha Jurisdiction only.<br>
 
        </td>
      </tr>
    <tr class="sign" >
        <td colspan="2" class="p_o">Purchase Officer</td>
        <td colspan="2" class="p_m">Purchase Manager</td>
        <td colspan="2" class="f_m">Finance Manager</td>
       <?php  if($fetchp->org_id == '1'){ ?>
        <td colspan="2" class="m_p">Managing Partner</td>
        <?php }else { ?>
           <td colspan="2" class="m_d">Managing Director</td>
         <?php }?>
        <td colspan="1" class="s_a">Supplier Acceptance</td>
      </tr>
</table>   
    </div>
 </div>
</div>


<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8'); // By Jitendra
//echo $html;
//$mpdf->autoPageBreak = false;

// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Po_No-'.$fetchp->po_no.'.pdf', 'I'); 
exit;
?>