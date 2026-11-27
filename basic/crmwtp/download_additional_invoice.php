<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');


$sql = mysqli_query($con, "SELECT a.*,a.dispatch_status as dispatchStatus,a.is_tcs as isTcs,tc.subtypenm as tcsName,a.tcs_per as tcsPer,a.tcs_amt as tcsAmt,a.transporter as trans,a.mode as mDe,a.vehicle_no as vehicleNo,a.lr_no as lrNo,a.driver_name as driverName,a.driver_contno as driverContno,a.customer as customerId,p.*,s.*,e.companynm,emp.fullname as createdBy,o.organisation as orgName,ad.addrs_1 as orgAddress1,ad.addrs_2 as orgAddress2,ad.addrs_3 as orgAddress3,ad.pin_code as orgpincode,st.sname as orgStatename,f.factory_name as factoryName,a.shipping_contperson as shippingContperson,a.shipping_country as shippingCountry,a.shipping_address as shippAddress,a.shipping_city as shippingCity,sta.sname as shipState,a.shipping_pin as shippingPin,a.shipping_phone as shippingPhone,a.shipping_fax as shippingFax,o.cin_no,ste.sname as companyAddress
FROM crmwtp_dispatch_details as a 
LEFT JOIN crmwtp_po_details as p on a.direct_invoice_id = p.direct_invoice_id 
LEFT JOIN crmwtp_solist as s on a.direct_invoice_id = s.direct_invoice_id 
LEFT JOIN fin_customers as e on a.customer = e.id 
LEFT JOIN mstr_emp as emp on emp.id = a.created_by 
LEFT JOIN prj_organisation AS o on p.organisation = o.id 
LEFT JOIN pur_address as ad on ad.org_id = o.id 
LEFT JOIN prj_state as st on st.id = ad.sid
LEFT JOIN prj_state as sta on sta.id = a.shipping_state
LEFT JOIN prj_state as ste on ste.id = p.company_address
LEFT JOIN crmwtp_factory as f on f.id = s.factory 
LEFT JOIN fin_grouping_subtype as tc on a.tcs_id = tc.id
WHERE a.direct_invoice_id = '".$_GET['invoice_id']."'");
$row = mysqli_fetch_object($sql);

$getCustomerDetails = mysqli_query($con, "SELECT c.*,s.sname FROM fin_customers as c LEFT JOIN prj_state as s on c.bilstate = s.id WHERE c.id = '".$row->customerId."'");
$fetch = mysqli_fetch_object($getCustomerDetails);

if($row->challan_status==0){ $tite='INVOICE '; } else if($row->challan_status==1){ $tite='INVOICE'; }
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
<div style="text-align: center; font-weight: 600;">
    <h3> '.$tite.' </h3>
</div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');    
 ob_start();
 ?>


 <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse;font-family: Arial;" width="100%">
        <tr>
          <td colspan="13" style="text-align: center;">
            <span style="font-size: 18px;font-weight: 600;"><?php echo $row->orgName; ?></span>
            <?php if($row->organisation=='1'){ $logo='surya_internationa_logo.png';}else{ $logo='surya_industry_logo.png';}?><br>
             <p><?php echo $row->orgAddress1 . "," .$row->orgAddress2 . "," . $row->orgAddress3 . "," . $row->orgpincode . "" . $row->companyAddress; ?></p>
                          <p>CIN NO:<?php echo $row->cin_no; ?></p>

          </td>
        </tr>
        
        <tr>
          <td colspan="4" class="bordn"><span style=" font-weight: 600;">COMPANY NAME: </span><?php echo strtoupper($row->orgName); ?></td>
          <td colspan="5"><span style=" font-weight: 600;">INVOICE NO</span> : <?php echo $row->invoice_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">INVOICE DATE </span>: <?php echo $row->invoice_date; ?></td>
        </tr>
        <tr>
          <td colspan="4" rowspan="4" valign="top" class="bordn"><span style=" font-weight: 600;">COMPANY ADDRESS</span>: <?php echo strtoupper($row->orgAddress1 . "," .$row->orgAddress2 . "," . $row->orgAddress3 . "," . $row->orgpincode . "" . $row->orgStatename); ?></td>
          <td colspan="5"><span style=" font-weight: 600;">CHALLAN NO </span>: <?php //echo $row->challan_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">CHALLAN DATE</span>: <?php //echo $row->challan_date; ?></td>
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">DO NO </span>: <?php //echo $row->do_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">DO DATE</span>: <?php //echo $row->do_date; ?></td>

          
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">SO NO</span>: <?php //echo $row->ref_id; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">SO DATE </span>: <?php //echo $row->date; ?></td>

          
         
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">TRANSPORTER</span>: <?php echo $row->trans; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">LR NO </span>: <?php echo $row->lrNo; ?></td>

        </tr>
        <tr>
            <td colspan="4" class="bordn"><span style=" font-weight: 600;">GSTIN</span>: <?php echo $row->gstin_no; ?>
          </td>

          <td colspan="5"><span style=" font-weight: 600;">VEHICLE NO</span>: <?php echo $row->vehicleNo; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">MODE</span>: <?php echo $row->mDe; ?></td>

        </tr>
         <tr>
            <td colspan="4" class="bordn"> <span style=" font-weight: 600;">Contact No</span>: <?php //echo $row->contact; ?>
          </td>

             <td colspan="5"><span style=" font-weight: 600;">DRIVER NAME</span> : <?php echo $row->driverName; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">DRIVER NO</span>: <?php echo $row->driverContno; ?></td>
           
        </tr>
         <tr>
            <td colspan="4">
            <span style=" font-weight: 600;">Email</span>: <?php //echo $row->uemail; ?>
            </td>
             <td colspan="5"><span style=" font-weight: 600;">CUSTOMER PO</span>: <?php //echo $row->po_no; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">PO DATE</span>: <?php //echo $row->po_date; ?></td>
        </tr>
        
         
         <!-- <tr>
          <td colspan="1"><span style=" font-weight: 600;">RE ID</span>: <?php //echo $row->ref_id; ?></td>
          <td colspan="4"></td>
          <td colspan="5"><span style=" font-weight: 600;">CUSTOMER NAME</span> : <?php //echo $row->companynm; ?></td>
        </tr> --> 
         <tr>
           <td colspan="7" style="text-align: center;">
             <span style=" font-weight: 600;">CONSIGNEE BILLING DETAILS</span>
           </td>
           <td colspan="6" style="text-align: center;">
            <span style=" font-weight: 600;">CONSIGNEE SHIPPING DETAILS</span>
           </td>
         </tr>
         <tr>

           <td colspan="2"><span style="font-weight: 600;">CUS. NAME</span>  <br/>
            <span style="font-weight: 600;">COUNTRY</span> <br/>
            <span style="font-weight: 600;">ADDRESS</span> <br/>
            <span style="font-weight: 600;">CITY</span> <br/>
            <span style="font-weight: 600;">STATE</span> <br/>
            <span style="font-weight: 600;">ZIP CODE</span> <br/>
            <span style="font-weight: 600;">PHONE</span> <br/>
            <span style="font-weight: 600;">CONT. PER.</span> <br/>
            <span style="font-weight: 600;">CELL </span> <br/> 
            <span style="font-weight: 600;">GSTIN </span> <br/>
            <span style="font-weight: 600;">PAN</span> <br/>
           </td>
           <td colspan="5" valign="top"><?php echo $fetch->prmcontnm; ?><br/>
            <?php echo $fetch->bilcntry; ?><br/>
             <?php echo $fetch->biladd; ?><br/>
            <?php echo $fetch->bilcity; ?><br/>
           <?php echo $fetch->sname; ?><br/>
           <?php echo $fetch->bilzip; ?><br/>
             <?php echo $fetch->bilphone; ?><br/>
            <?php echo $fetch->prmcontnm; ?><br/>
             <?php echo $fetch->mobileno; ?><br/> 
             <?php echo $fetch->gstin; ?><br/>
             <?php echo $fetch->pan; ?><br/>
           </td>
           <td colspan="2" valign="top">
             <span style="font-weight: 600;">CUS. NAME</span><br/>
            <span style="font-weight: 600;">COUNTRY</span> <br/>
            <span style="font-weight: 600;">ADDRESS</span><br/>
            <span style="font-weight: 600;">CITY</span> <br/>
            <span style="font-weight: 600;">STATE</span> <br/>
            <span style="font-weight: 600;">ZIP CODE</span> <br/>
            <span style="font-weight: 600;">PHONE</span> <br/>
            
            <span style="font-weight: 600;">CONT. PER.</span> <br/>
           
            <span style="font-weight: 600;">CELL </span> <br/>
             <span style="font-weight: 600;">GSTIN </span> <br/>
             <span style="font-weight: 600;">PAN</span> <br/>
           </td>
           <td colspan="4" valign="top">
              <?php echo $fetch->companynm; ?><br/>
             <?php echo $row->shippingCountry; ?><br/>
             <?php echo $row->shippAddress; ?><br/>
             <?php echo $row->shippingCity; ?><br/>
             <?php echo $row->shipState; ?><br/>
             <?php echo $row->shippingPin; ?><br/>
            <?php echo $row->shippingPhone; ?><br/>
             
             <?php echo $row->shippingContperson; ?><br/>
             
             <?php echo $fetch->mobileno; ?><br/>
             <?php echo $fetch->gstin; ?><br/>
             <?php echo $row->pan; ?><br/>
           </td>
         </tr>
          <tr> 
            <th align="left" style="width: 150px;">MATERIAL&nbsp;</th>
            <th>HSN</th>
            <th>QTY</th>
            <th>UOM</th>
            <th>RATE</th>
            <th>BASIC</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
            <th>GST AMT.</th>
            <th>TOTAL AMT.</th>

        </tr> 
        <?php
            $material = mysqli_query($con, "SELECT d.*,i.*,p.model_name,i.material_id as materialId FROM crmwtp_dispatch_details as d LEFT JOIN crmwtp_po_items as i on d.direct_invoice_id = i.direct_invoice_id LEFT JOIN crmwtp_product_details as p on i.material_id = p.id WHERE d.direct_invoice_id = '".$_GET['invoice_id']."'");
            while($res_material=mysqli_fetch_object($material)) {
           ?>
            <tr> 
                <td><?php echo ($res_material->material_type == 2) ? ($res_material->materialId) : ($res_material->model_name);?></td>
                  <td><?php echo $res_material->hsn; ?></td>
                  <td><?php echo $res_material->qty; ?></td>
                  <td><?php echo $res_material->uom; ?></td>
                  <td><?php echo $res_material->rate; ?></td>
                  <td><?php echo $res_material->amount; ?></td>
                  <td><?php echo $res_material->igst; ?></td>
                  <td><?php echo $res_material->cgst; ?></td>
                  <td><?php echo $res_material->sgst; ?></td>
                  <td><?php echo $res_material->total_gst; ?></td>
                  <td><?php echo $res_material->total_amt; ?></td>
            </tr> 
         <?php 
         $total_amount+=$res_material->amount;
         $total_igst+=$res_material->igst_amt;
         $total_cgst+=$res_material->cgst_amt;
         $total_sgst+=$res_material->sgst_amt;
         $total_gst+=$res_material->total_gst;
         $total_amt+=$res_material->total_amt;
            }
             ?>
        
        <tr>
            <td colspan="4" ><span style="float: right;"></span>   </td>
            <td align="right">TOTAL </td>
            <td align="right">INR <?php echo number_format($total_amount,2); ?></td>
            <td align="right">INR <?php echo number_format($total_igst,2); ?></td>
            <td align="right">INR <?php echo number_format($total_cgst,2); ?></td>
            <td align="right">INR <?php echo number_format($total_sgst,2); ?></td>
            <td align="right">INR <?php echo number_format($total_gst,2); ?></td>
            <td align="right">INR <?php echo number_format($total_amt,2); ?></td>
        </tr>
        <?php if($row->isTcs==1) { ?>
      <tr>
        <td colspan="2" ><span style="float: right;">Tcs on sales @ <?php echo $row->tcsName ;?></span>   </td>
        <td colspan="8"><?php echo $row->tcsPer ?> % </td>
        <td align="right">INR <?php echo $row->tcsAmt ?> </td>
     </tr>
      <tr>
        <td colspan="2" ><span style="float: right;">Grand Total</span>   </td>
        <td colspan="8"></td>
        <td align="right">INR <?php echo $total_amt= $total_amt+$row->tcsAmt; ?></td>
     </tr>
   <?php } ?>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> AMOUNT IN WORDS</span>   </td>
        <td colspan="9">  <?php  $convert=strtoupper(getIndianCurrency($total_amt)); echo strtoupper($convert);?> </td>
     </tr>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> Company's Bank Details : </span>   </td>
        <td colspan="6"> </td>
        <td colspan="5" rowspan="5"> <img src="images/suryaupi.png"></td>
     </tr>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> Bank Name : </span>   </td>
        <td colspan="6">  </td>
     </tr>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> A/c No. : </span>   </td>
        <td colspan="6"></td>
     </tr>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> Branch  : </span>   </td>
        <td colspan="6"> </td>
     </tr>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;">IFS CODE : </span>   </td>
        <td colspan="6">  </td>
     </tr>
     
     <tr>
      <td colspan="8" valign="top"><b>TERMS OF DELIVERY</b> <br>
       <?php //echo  $row->delivery_schedule; ?>
       <p>1. Payment should be made by crossed cheque, Demand Draft/RTGS/NEFT.          </p>
       <p>2. Goods once sold will not be taken back.          </p>
       <p>3. Our responsibility cases on delivery of materials to your Authorised  person or carrier          </p>
       <p>4. Interest @24% PA will be charged if not paid on due date.          </p>
       <p>5. Any dispute subject to the <b><?php echo $row->shipState; ?></b> Jurisdiction only.  </p>
       <p>
        <b> Declaration</b> <br>      
"We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.
"
       </p>

     </td>
       <td colspan="5">
        
         For <b><?php echo strtoupper($row->orgName); ?></b><br><br><br><br><br>
        <b>Authorised Signatory</b> 
       </td>
     </tr>
 </table>
 <p style="text-align: center;">This is a Computer Generated Invoice.</p>
 
        <?php 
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
       
          
        ?>


<?php 
 $content = ob_get_contents();
  ob_end_clean();
 
$customCss = '
.table td, .table th {
        font-size: 11px;
    }
.bordn{
  border-bottom:none;
}
.allgnbrk{
    border-left:none;
  }
 
';
$mpdf->WriteHTML($customCss, 1);
//$mpdf->SetFontSize(20);
  // external css
  //$mpdf->WriteHTML($stylesheet,1);
//call watermark content aand image
/*$mpdf->SetWatermarkText($row->organisation);
$mpdf->showWatermarkText = true;
$mpdf->watermarkTextAlpha = 0.1;*/
$mpdf->WriteHTML($content,2);



//save the file put which location you need folder/filname
$mpdf->Output($row->invoice_no.".pdf", 'D');


//out put in browser below output function
$mpdf->Output(); ?>