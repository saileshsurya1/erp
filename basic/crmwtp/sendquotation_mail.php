<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');
require('sendemail.php');

 $mpdf = $mpdf = new mPDF('c',    // mode - default ''
 '',    // format - A4, for example, default ''
 '7',     // font size - default 0
 'Arial',    // default font family
 15,    // margin_left
 15,    // margin right
 16,    // margin top
 16,    // margin bottom
 9,     // margin header
 9,     // margin footer
 'P');  // L - landscape, P - portrait
 
 // Define the Header/Footer before writing anything so they appear on the first page
$mpdf->SetHTMLHeader('
<div style="text-align: center; font-weight: bold;">
    <h3>QUOTATION</h3>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
 ?>


<?php 
$id=$_GET['id'];
    $result = mysqli_query($con,"SELECT x.*,z.`fullname` FROM `crmwtp_quotation_list` x,`mstr_emp` z WHERE  x.`created_by`=z.`id` AND x.`status`='1'    AND x.`id`=".$id." ORDER BY x.`id` DESC ");
  $row=mysqli_fetch_object($result);
 ?>
<table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
          <td colspan="11" style="text-align: center;">
            <span style="font-size: 18px;font-weight: 600;"><?php echo strtoupper(getCompanyName($con,$row->organisation_id)); ?></span>
            <?php if($row->organisation_id=='1'){ $logo='surya_internationa_logo.png';}else{ $logo='surya_industry_logo.png';}?><br>
            <!-- <span align="left"> <img src="images/<?php echo $logo;?>" width="170px"></span> -->
             <p><?php echo strtoupper(getCompanyAddress($con,$row->company_address)); ?></p>
          </td>
        </tr>
        
        <tr>
          <td colspan="2" class="bordn"><span style=" font-weight: 600;">CUSTOMER NAME: </span><?php  if($row->customer_type==1){ echo getCustomerName($con,$row->customer_id);}else{ echo $row->customer_name; } ?></td>
          <td colspan="4"><span style=" font-weight: 600;">CREATED BY</span> : <?php echo $row->fullname; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">DATE </span>: <?php echo $row->date; ?></td>
        </tr>
        <tr>
          <td colspan="2" valign="top" class="bordn"><span style=" font-weight: 600;">CUSTOMER ADDRESS</span>: <?php echo $row->address; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">QT NO </span>: <?php echo $row->quotation_no; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">QT DATE</span>: <?php echo $row->quotation_date; ?></td>
        </tr> 
        <tr>
          <td colspan="2"><span style=" font-weight: 600;">GSTIN NO</span>: <?php echo $row->gstin_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">OFFER VALIDITY</span>:  <?php echo $row->offer_validity; ?> days</td>
          <td colspan="3"><span style=" font-weight: 600;">ENQUIRY THROUGH </span>: <?php echo $row->enquiry_through; ?></td>
        </tr> 
        <tr>
          <td colspan="2"><span style=" font-weight: 600;">KIND ATTN </span>: <?php echo $row->contact_person; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">TRANSPORTATION </span>: <?php  if($row->transportation==1){ echo'Including';}else{ echo 'Excluding';} ?></td>
          <td colspan="3"><span style=" font-weight: 600;">ENQUIRY DATE</span>: <?php echo ($row->enquiry_date!='0000-00-00')?$row->enquiry_date:''; ?></td>
        </tr> 
        <tr>
          <td colspan="2"><span style=" font-weight: 600;">CELL</span>: <?php echo $row->mobile; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">DELIVERY PERIOD</span>: <?php echo $row->delivery_periods; ?> days<!-- DISTANCE</span> : <?php //echo $row->distance; ?> --></td>
          <td colspan="3"><span style=" font-weight: 600;"></td>
        </tr>
        <tr>
            <td colspan="2" class="bordn"><span style=" font-weight: 600;">EMAIL</span>: <?php echo $row->email; ?>
          </td>
            <td colspan="4"></td>
            <td colspan="3"></td>
        </tr>
        
       
          <tr> 
            <th>Material</th>
            <th>Specification</th>
            <th>HSN</th>
            <th>Quantity</th>
            <th>UOM</th>
            <th>Rate</th>
            <th>GST</th>
            <th>GST Amount</th>
            <th>Total Amount</th>

        </tr>
          <?php
          $total_igst = 0;
          $total_cgst = 0;
          $total_sgst = 0;
          $total_gst = 0;
          $total_amt = 0;
    $result2 = mysqli_query($con,"SELECT x.* FROM `crmwtp_quotation_items` x WHERE   x.`status`='1'  AND  x.`quote_id`=".$id." ORDER BY x.`id` ASC ");
             while($row2=mysqli_fetch_object($result2))
             {
           ?>
            <tr> 
                <td><?php echo  getMaterialName($con,$row2->material); ?></td>
                <td><?php echo  $row2->specification; ?></td>
                <td><?php echo  $row2->hsn_code; ?></td>
                <td><?php echo  $row2->qty; ?></td>
                <td><?php echo  $row2->uom; ?></td>
                <td style="text-align: right;"><?php echo  $row2->rate; ?></td>
                <td style="text-align: right;"><?php echo  $row2->gst_rate; ?></td>
                
                <td style="text-align: right;"><?php echo  $row2->gst_amount; ?></td>
                <td style="text-align: right;"><?php echo  $row2->total_amount; ?></td>

            </tr> 
         <?php 
             
              $total_gst+=$row2->gst_amount;
              $total_amt+=$row2->total_amount;
            
            } ?>
        
    
     <tr>
        <td colspan="6" ><span style="float: right;">TOTAL</span>   </td>
        <td></td>
        <td style="text-align: right;"><?php echo $total_gst; ?></td>
        <td style="text-align: right;"><?php echo $total_amt; ?></td>
     </tr>

                                             
        
     
    
     <tr>
        <td colspan="1" ><span style=" font-weight: 600;"> AMOUNT IN WORDS</span>   </td>
        <td colspan="8"> <?php  $convert=getIndianCurrency($total_amt); echo strtoupper($convert);?> </td>
     </tr>
     <tr>
       <td colspan="9">
        <h3>TERMS & CONDITIONS </h3>
          <p>Goods once sold will not be taken back</p>
           <p>Loading of materials is in our (seller) scope , however unloading is in the scope of buyer at their cost.</p>
           <p>Rates are  <?php  if($row->transportation==1){ echo'FOR at site';}else{ echo 'In Ex- Factory basis';} ?>, .</p>
           <p>Delivery will be within <?php echo $row->delivery_periods; ?> days from the confirmed techno-commercial purchase order and payment.</p>
            <p>In case any changes in the tax norm by Govt. then same will be recovered/paid from the buyer.</p>
            <p>Transit Insurance and transit damage in the scope of buyer. However in case of FOR , the transit damage is in the scope of seller.</p>
            <p>Third Party inspection/involvement charges will be extra if required.</p>
            <p>Prices are subjected to change without prior notice.</p>
            <p>Interest of 24%PA will be charged extra on due payment bills, if not paid on time.</p>
             <h3>PAY TERMS  </h3>
              <?php
              $payterms=explode(',',$row->pay_terms);
              foreach ( $payterms as $key => $value) {
             
                $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_payment_terms` WHERE  `status`='1' and  id='$value'");
                while ($fthplc = mysqli_fetch_object($plcqr)) {
                   $select='';
                  
                  echo '<p>'.$fthplc->payment_terms."</p>";
                }
               }
              ?>
              <h3>OTHER TERMS & CONDITIONS   </h3>
               <?php
                  $other_terms=explode(',',$row->other_terms);
                  foreach ( $other_terms as $key => $value) {
                    $plcqr = mysqli_query($con, "SELECT * FROM `crmwtp_other_terms` WHERE  `status`='1' and  id='$value'");
                    while ($fthplc = mysqli_fetch_object($plcqr)) {
                       $select='';
                      
                      echo '<p>'.$fthplc->other_terms."</p>";
                    }
                  }
                  ?>
                  <br>
              <p>This offer is valid for <?php echo $row->offer_validity; ?> days only.</p>
       </td>
     </tr>
     
     
     
     <tr>
      <td colspan="6"></td>
       <td colspan="3">
         For <?php echo getCompanyName($con,$row->organisation_id); ?><br><br><br><br>
         Authorised Signatory
       </td>
     </tr>
 </table>
        <?php 
        function getMaterialName($con,$id)
        {

            $query = mysqli_query($con,"SELECT model_name  FROM crmwtp_product_details WHERE id='$id' order by id DESC limit 1;");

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
          function getCustomerName($con,$id)
          {

              $query = mysqli_query($con,"SELECT companynm  FROM fin_customers WHERE id='$id' order by id DESC limit 1;");

            $row = mysqli_fetch_object($query);
            return $row->companynm;

          }
        ?>


<?php 
 $content = ob_get_contents();
  ob_end_clean();
  $customCss = '
.table td, .table th {
        font-size: 11pt;
    }
';
$mpdf->WriteHTML($customCss, 1);
  // external css
  //$mpdf->WriteHTML($stylesheet,1);
//call watermark content aand image
/*$mpdf->SetWatermarkText($row->organisation);
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;*/
$mpdf->WriteHTML($content,2);



//save the file put which location you need folder/filname
$attch=$mpdf->Output("wb/quotation.pdf",'F');
$file_name ="quotation.pdf";

//out put in browser below output function
//$attch=$mpdf->Output();
file_put_contents($file_name, $attch);
$email=$row->email;
$sub='Quotation - '.$row->quotation_no;
$msg='Dear Sir <br/> Please Find here attached Quotation no '.$row->quotation_no.' QT Dt. '.$row->quotation_date.'<br> Thanks';
//echo $email;exit();
$result=send_mail($email,$sub,$msg,'wb/'.$file_name);
if($result)
{
  echo "<script>";
  echo "alert('Mail send Successully!');document.location='viewquotation_details.php?id=".$id."'";
  echo "</script>";
  //header('Location:view_pidetails_list.php?id='.$id);
}
else{
  echo "<script>";
  echo "alert('Mail sending  Failed!');document.location='viewquotation_details.php?id=".$id."'";
  echo "</script>";
}

 ?>
