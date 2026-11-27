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
    <h3>PROFORMA INVOICE</h3>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
 ?>


<?php 
$id=$_GET['id'];
  $result = mysqli_query($con,"SELECT x.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,s.`subtypenm` FROM `crmmed_po_details` x,`mstr_emp` z,fin_customers c, fin_grouping_subtype s WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer` AND s.`id`=x.`subtype` AND x.`id`=".$id." ORDER BY x.`id` DESC ");
  $row=mysqli_fetch_object($result);
 ?>
 <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
          <td colspan="11" style="text-align: center;">
            <span style="font-size: 18px;font-weight: 600;"><?php echo strtoupper(getCompanyName($con,$row->organisation)); ?></span>
            <?php if($row->organisation=='1'){ $logo='surya_internationa_logo.png';}else{ $logo='surya_industry_logo.png';}?><br>
            <!-- <span align="left"> <img src="images/<?php echo $logo;?>" width="170px"></span> -->
             <p><?php echo strtoupper(getCompanyAddress($con,$row->company_address)); ?></p>
          </td>
        </tr>
        
        <tr>
          <td colspan="3" class="bordn"><span style=" font-weight: 600;">COMPANY NAME: </span><?php echo strtoupper(getCompanyName($con,$row->organisation)); ?></td>
          <td colspan="5"><span style=" font-weight: 600;">CREATED BY</span> : <?php echo $row->fullname; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">DATE </span>: <?php echo $row->date; ?></td>
        </tr>
        <tr>
          <td colspan="3" rowspan="4" valign="top" class="bordn"><span style=" font-weight: 600;">COMPANY ADDRESS</span>: <?php echo strtoupper(getCompanyAddress($con,$row->company_address)); ?></td>
          <td colspan="5"><span style=" font-weight: 600;">PI NO </span>: <?php echo $row->pi_no; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">PI DATE</span>: <?php echo $row->pi_date; ?></td>
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">TRANSPORTER</span>: <?php echo $row->transporter; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">LR NO </span>: <?php echo $row->lr_no; ?></td>
        </tr> 
        <tr>
          
          <td colspan="5"><span style=" font-weight: 600;">VEHICLE NO</span>: <?php echo $row->vehicle_no; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">MODE</span>: <?php echo $row->mode; ?></td>
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">DRIVER NAME</span> : <?php echo $row->driver_name; ?></td>
          <td colspan="3"><span style=" font-weight: 600;">DRIVER NO</span>: <?php echo $row->driver_contno; ?></td>
        </tr>
        <tr>
            <td colspan="3" class="bordn"><span style=" font-weight: 600;">GSTIN</span>: <?php echo getCompanyGstin($con,$row->company_address); ?>
          </td>
            <td colspan="5"><span style=" font-weight: 600;">CUSTOMER PO</span>: <?php echo $row->po_no; ?></td>
            <td colspan="3"><span style=" font-weight: 600;">PO DATE</span>: <?php echo $row->po_date; ?></td>
        </tr>
         <tr>
            <td colspan="3" class="bordn"> <span style=" font-weight: 600;">Contact No</span>: <?php echo $row->contact; ?>
          </td>
            <td colspan="8"><span style=" font-weight: 600;">PAY TERMS</span>:<?php echo  $row->pay_terms; ?></td>
        </tr>
         <tr>
            <td colspan="3">
            <span style=" font-weight: 600;">Email</span>: <?php echo $row->uemail; ?>
            </td>
            <td colspan="8"><span style=" font-weight: 600;">DELIVERY SCHEDULE</span>: <?php echo  $row->delivery_schedule; ?></td>
        </tr>
        
         <tr>
          <td colspan="11"><span style=" font-weight: 600;">OTHER TERMS & CONDITIONS</span>: <?php echo  $row->delivery_schedule; ?></td>
        </tr>
         <!-- <tr>
          <td colspan="1"><span style=" font-weight: 600;">RE ID</span>: <?php echo $row->ref_id; ?></td>
          <td colspan="4"></td>
          <td colspan="5"><span style=" font-weight: 600;">CUSTOMER NAME</span> : <?php echo $row->companynm; ?></td>
        </tr> --> 
        <?php 
        $sql_fetch = mysqli_query($con,"SELECT x.*, y.fullname, z.sname,a.typenm,b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=".$row->customer);

          $fetch = mysqli_fetch_object($sql_fetch);
         ?>
         <tr>
           <td colspan="6" style="text-align: center;">
             <span style=" font-weight: 600;">CONSIGNEE BILLING DETAILS</span>
           </td>
           <td colspan="5" style="text-align: center;">
            <span style=" font-weight: 600;">CONSIGNEE SHIPPING DETAILS</span>
           </td>
         </tr>
         <tr>

           <td colspan="1"><span style="font-weight: 600;">CUSTOMER NAME</span>  <br/>
            <span style="font-weight: 600;">COUNTRY</span> <br/>
            <span style="font-weight: 600;">ADDRESS</span> <br/>
            <span style="font-weight: 600;">CITY</span> <br/>
            <span style="font-weight: 600;">STATE</span> <br/>
            <span style="font-weight: 600;">ZIP CODE</span> <br/>
            <span style="font-weight: 600;">PHONE</span> <br/>
            <span style="font-weight: 600;">CONTACT PERSON</span> <br/>
            <span style="font-weight: 600;">CELL </span> <br/> 
            <span style="font-weight: 600;">GSTIN </span> <br/>
            <span style="font-weight: 600;">PAN</span> <br/>
           </td>
           <td colspan="5" valign="top"><?php echo $fetch->companynm; ?><br/>
            <?php echo $fetch->bilcntry; ?><br/>
             <?php echo $fetch->biladd; ?><br/>
            <?php echo $fetch->bilcity; ?><br/>
           <?php echo getStateName($con,$fetch->bilstate); ?><br/>
           <?php echo $fetch->bilzip; ?><br/>
             <?php echo $fetch->bilphone; ?><br/>
            <?php echo $fetch->prmcontnm; ?><br/>
             <?php echo $fetch->mobileno; ?><br/> 
             <?php echo $fetch->gstin; ?><br/>
             <?php echo $fetch->pan; ?><br/>
           </td>
           <td colspan="2">
             <span style="font-weight: 600;">CUSTOMER NAME</span><br/>
            <span style="font-weight: 600;">COUNTRY</span> <br/>
            <span style="font-weight: 600;">ADDRESS</span><br/>
            <span style="font-weight: 600;">CITY</span> <br/>
            <span style="font-weight: 600;">STATE</span> <br/>
            <span style="font-weight: 600;">ZIP CODE</span> <br/>
            <span style="font-weight: 600;">PHONE</span> <br/>
            
            <span style="font-weight: 600;">CONTACT PERSON</span> <br/>
           
            <span style="font-weight: 600;">CELL </span> <br/>
             <span style="font-weight: 600;">GSTIN </span> <br/>
             <span style="font-weight: 600;">PAN</span> <br/>
           </td>
           <td colspan="3" valign="top">
              <?php echo $fetch->companynm; ?><br/>
             <?php echo $row->shipping_country; ?><br/>
             <?php echo $row->shipping_address; ?><br/>
             <?php echo $row->shipping_city; ?><br/>
             <?php echo getStateName($con,$row->shipping_state); ?><br/>
             <?php echo $row->shipping_pin; ?><br/>
           <?php echo $row->shipping_phone; ?><br/>
             
             <?php echo $row->shipping_contperson; ?><br/>
             
             <?php echo $fetch->mobileno; ?><br/>
             <?php echo $fetch->gstin; ?><br/>
             <?php echo $row->pan; ?><br/>
           </td>
         </tr>
          <tr> 
            <th></th>
            <th align="left">MATERIAL&nbsp;</th>
            <th>HSN</th>
            <th>QTY</th>
            <th>UOM</th>
            <th>RATE</th>
            <th>IGST(%)</th>
            <th>CGST(%)</th>
            <th>SGST(%)</th>
            <th>GST AMT.</th>
            <th>TOTAL AMT.</th>

        </tr> 
        <?php
        $i=1;
          $total_igst = 0;
          $total_cgst = 0;
          $total_sgst = 0;
          $total_gst = 0;
          $total_amt = 0;
    $result2 = mysqli_query($con,"SELECT x.* FROM `crmmed_po_items` x WHERE   x.`status`='1'  AND  x.`po_id`=".$id." ORDER BY x.`id` ASC ");
             while($row2=mysqli_fetch_object($result2))
             {
           ?>
            <tr> 
              <td colspan="2"><?php echo $i; ?>) <?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></td>
                <td><?php echo  $row2->hsn; ?></td>
                <td><?php echo  $row2->qty; ?></td>
                <td><?php echo  $row2->uom; ?></td>
                <td><?php echo  $row2->rate; ?></td>
                <td><?php echo  $row2->igst; ?></td>
                <td><?php echo  $row2->cgst; ?></td>
                <td><?php echo  $row2->sgst; ?></td>
                <td><?php echo  $row2->total_gst; ?></td>
                <td><?php echo  $row2->total_amt; ?></td>

            </tr> 
         <?php 
              $total_igst+=$row2->igst_amt;
              $total_cgst+=$row2->cgst_amt;
              $total_sgst+=$row2->sgst_amt;
              $total_gst+=$row2->total_gst;
              $total_amt+=$row2->total_amt;
            $i++;
            } 
            ?>
        
     
     <tr>
        <td colspan="8" ><span style=" font-weight: 600;"> TOTAL</span>   </td>
        <td></td>
        <td>INR <?php echo $total_gst; ?></td>
        <td>INR <?php echo number_format($total_amt,2); ?></td>
     </tr>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> AMOUNT IN WORDS</span>   </td>
        <td colspan="9">INR <?php  $convert=getIndianCurrency($total_amt); echo strtoupper($convert);?> </td>
     </tr>
     <tr>
       <td colspan="11"><span style=" font-weight: 600;"> IGST</span>:INR  <?php echo  $total_igst; ?></td>
     </tr>
      <tr>
       <td colspan="11"><span style=" font-weight: 600;"> CGST</span>: INR <?php echo  $total_cgst; ?></td>
     </tr>
      <tr>
       <td colspan="11"><span style=" font-weight: 600;"> SGST</span>: INR <?php echo  $total_sgst; ?></td>
     </tr>
      <tr>
       <td colspan="11"><span style=" font-weight: 600;"> TOTAL GST</span>: INR <?php echo  $total_gst; ?></td>
     </tr>
     <tr>
      <td colspan="8"></td>
       <td colspan="3">
         For <?php echo getCompanyName($con,$row->organisation); ?><br><br><br><br>
         Authorised Signatory
       </td>
     </tr>
 </table>
        <?php 
        function getMaterialName($con,$id)
        {

            $query = mysqli_query($con,"SELECT model_name  FROM crmmed_product_details WHERE id='$id' order by id DESC limit 1;");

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
$attch=$mpdf->Output("wb/PInvoice.pdf",'F');
$file_name ="PInvoice.pdf";

//out put in browser below output function
//$attch=$mpdf->Output();
file_put_contents($file_name, $attch);
$email=$fetch->cusmail;
$sub='Proforma Invoice - '.$row->pi_no;
$msg='Dear Sir <br/> Please Find here attached proforma invoice no '.$row->pi_no.' against PO '.$row->po_no.' Dt. '.$row->po_date.'<br> Thanks';
//echo $email;exit();
$result=send_mail($email,$sub,$msg,'wb/'.$file_name);
if($result)
{
  echo "<script>";
  echo "alert('Mail send Successully!');document.location='view_pidetails_list.php?id=".$id."'";
  echo "</script>";
  //header('Location:view_pidetails_list.php?id='.$id);
}
else{
  echo "<script>";
  echo "alert('Mail sending  Failed!');document.location='view_pidetails_list.php?id=".$id."'";
  echo "</script>";
}

 ?>
