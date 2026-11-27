<?php require_once('../auth.php'); ?>
<?php require_once('../config.php');
require_once('mpdf/mpdf.php');


    $id=$_GET['id'];
   $result = mysqli_query($con,"SELECT x.*,d.*,z.`fullname`,z.`contact`,z.`uemail`,c.`companynm`,c.`prmcontnm`,l.`dispatch_no` as do_no,l.`date` as do_date,l.`organasation_id`,l.`company_address` FROM `crmwtp_return_inward` x,`mstr_emp` z,fin_customers c,crmwtp_return_dispatch_details d,crmwtp_dispatch_warranty l WHERE  x.`created_by`=z.`id` AND x.`status`='1'  AND c.`id`=x.`customer_id`  AND x.`return_inward_no`=d.`so_no` AND l.`return_id`=x.`id` AND d.`id`=".$id." ORDER BY x.`id` DESC ");

  $row=mysqli_fetch_object($result);

if($row->challan_status==0){ $tite='CHALLAN '; } else if($row->challan_status==1){ $tite='TAX  INVOICE'; }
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
            <span style="font-size: 18px;font-weight: 600;"><?php echo strtoupper(getCompanyName($con,$row->organasation_id)); ?></span>
            <?php if($row->organasation_id=='1'){ $logo='surya_internationa_logo.png';}else{ $logo='surya_industry_logo.png';}?><br>
            <!-- <span align="left"> <img src="images/<?php echo $logo;?>" width="170px"></span> -->
             <p><?php echo strtoupper(getCompanyAddress($con,$row->company_address)); ?></p>
          </td>
        </tr>
        
        <tr>
          <td colspan="4" class="bordn"><span style=" font-weight: 600;">COMPANY NAME: </span><?php echo strtoupper(getCompanyName($con,$row->organasation_id)); ?></td>
          <td colspan="5"><span style=" font-weight: 600;">INVOICE NO</span> : <?php echo $row->invoice_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">INVOICE DATE </span>: <?php echo $row->invoice_date; ?></td>
        </tr>
        <tr>
          <td colspan="4" rowspan="4" valign="top" class="bordn"><span style=" font-weight: 600;">COMPANY ADDRESS</span>: <?php echo strtoupper(getCompanyAddress($con,$row->company_address)); ?></td>
          <td colspan="5"><span style=" font-weight: 600;">CHALLAN NO </span>: <?php echo $row->challan_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">CHALLAN DATE</span>: <?php echo $row->challan_date; ?></td>
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">DO NO </span>: <?php echo $row->do_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">DO DATE</span>: <?php echo $row->do_date; ?></td>

          
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">SO NO</span>: <?php echo $row->ref_id; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">SO DATE </span>: <?php echo $row->date; ?></td>

          
         
        </tr> 
        <tr>
          <td colspan="5"><span style=" font-weight: 600;">TRANSPORTER</span>: <?php echo $row->transporter; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">LR NO </span>: <?php echo $row->lr_no; ?></td>

        </tr>
        <tr>
            <td colspan="4" class="bordn"><span style=" font-weight: 600;">GSTIN</span>: <?php echo getCompanyGstin($con,$row->company_address); ?>
          </td>

          <td colspan="5"><span style=" font-weight: 600;">VEHICLE NO</span>: <?php echo $row->vehicle_no; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">MODE</span>: <?php echo $row->mode; ?></td>

        </tr>
         <tr>
            <td colspan="4" class="bordn"> <span style=" font-weight: 600;">Contact No</span>: <?php //echo $row->contact; ?>
          </td>

             <td colspan="5"><span style=" font-weight: 600;">DRIVER NAME</span> : <?php echo $row->driver_name; ?></td>
          <td colspan="4"><span style=" font-weight: 600;">DRIVER NO</span>: <?php echo $row->driver_contno; ?> ,<?php echo $row->driver_altno; ?></td>
           
        </tr>
         <tr>
            <td colspan="4">
            <span style=" font-weight: 600;">Email</span>: <?php //echo $row->uemail; ?>
            </td>
             <td colspan="5"><span style=" font-weight: 600;">CUSTOMER PO</span>: <?php echo $row->po_no; ?></td>
            <td colspan="4"><span style=" font-weight: 600;">PO DATE</span>: <?php echo $row->po_date; ?></td>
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
            <th align="left" colspan="2" style="width: 150px;">MATERIAL&nbsp;</th>
            <th>HSN</th>
            <th>QTY</th>
            <th>UOM</th>
            <th>RATE</th>
            <th>BASIC</th>
            <th>GST</th>
            <th>IGST</th>
            <th>CGST</th>
            <th>SGST</th>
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
          $total_basic = 0;
    $result2 = mysqli_query($con,"SELECT x.*,y.* FROM `crmwtp_dispatch_warranty_items` x,crmwtp_return_dispatch_items y ,crmwtp_dispatch_warranty z WHERE   x.`status`='1'  AND z.`id`=x.`dispatch_warranty_id` AND  z.`id`=y.`do_id`  AND  y.`material_id`=x.`material_id` AND y.`dispatch_id`='$id' ORDER BY x.`id` ASC ");
             while($row2=mysqli_fetch_object($result2))
             {
               $amount=$row2->dispatch_qty*$row2->rate;
                $igst=($amount*$row2->igst)/100;
                $cgst=($amount*$row2->cgst)/100;
                $sgst=($amount*$row2->sgst)/100;
                $tot_gst=$igst+$cgst+$sgst;
                $tot_amount=$amount+$tot_gst;
           ?>
            <tr> 
              <td colspan="2"><?php echo $i; ?>) <?php if($row2->material_type==2){ echo  $row2->material_id;}else{ echo  getMaterialName($con,$row2->material_id);} ?></td>
                <td><?php echo  $row2->hsn; ?></td>
                <td><?php echo  $row2->dispatch_qty; ?></td>
                <td><?php echo  $row2->uom; ?></td>
                <td align="right"><?php echo  $row2->rate; ?></td>
                <td align="right"><?php echo  $bastic_total=$row2->dispatch_qty*$row2->rate; ?></td>
                <td><?php echo  ($row2->igst)?$row2->igst:$row2->cgst*2; ?> %</td>
               <td align="right"><?php echo  number_format($igst,2); ?></td>
                <td align="right"><?php echo  number_format($cgst,2); ?></td>
                <td align="right"><?php echo  number_format($sgst,2); ?></td>
                <td align="right"><?php echo  number_format($tot_gst,2); ?></td>
                <td align="right" colspan="2"><?php echo  number_format($tot_amount,2); ?></td>

            </tr> 
         <?php 
         $total_basic+=$bastic_total;
                $total_igst+=$igst;
                $total_cgst+=$cgst;
                $total_sgst+=$sgst;
                $total_gst+=$tot_gst;
                $total_amt+=$tot_amount;
            $i++;
            }
            //$total_amt=number_format($total_amt,2);
             ?>
             <?php
          $result2 = mysqli_query($con,"SELECT y.*,z.subtypenm FROM crmwtp_return_dispatch_otheritems y ,fin_grouping_subtype z WHERE    y.`material_id`=z.`id` AND y.`dispatch_id`='$id' ORDER BY y.`id` ASC ");
          
                   while($row2=mysqli_fetch_object($result2))
                   {
                      $amount=$row2->qty*$row2->rate;
                      $igst=($amount*$row2->igst)/100;
                      $cgst=($amount*$row2->cgst)/100;
                      $sgst=($amount*$row2->sgst)/100;
                      $tot_gst=$igst+$cgst+$sgst;
                      $tot_amount=$amount+$tot_gst;
                 ?>
                  <tr> 
                      <td colspan="2"><?php  echo $row2->subtypenm; ?></td>
                      <td><?php echo  $row2->hsn; ?></td>
                      <td><?php echo  $row2->qty; ?></td>
                      <td><?php echo  $row2->uom; ?></td>
                      <td style="text-align: right;"><?php echo  $row2->rate; ?></td>
                      <td style="text-align: right;"><?php echo  $bastic_total=$row2->amount; ?></td>
                      <td ><?php echo  ($row2->igst)?$row2->igst:$row2->cgst*2; ?> %</td>
                      <td style="text-align: right;"><?php echo  number_format($igst,2); ?></td>
                      <td style="text-align: right;"><?php echo  number_format($cgst,2); ?></td>
                      <td style="text-align: right;"><?php echo  number_format($sgst,2); ?></td>
                      <td style="text-align: right;"><?php echo  number_format($tot_gst,2); ?></td>
                      <td style="text-align: right;"><?php echo  number_format($tot_amount,2); ?></td>

                  </tr> 
               <?php 
                    $total_basic+=$bastic_total;
                    $total_igst+=$igst;
                    $total_cgst+=$cgst;
                    $total_sgst+=$sgst;
                    $total_gst+=$tot_gst;
                    $total_amt+=$tot_amount;
                  
                  } 
                  //$total_amt='681.00';
                  ?>
        
     
     <tr>
        <th colspan="6" ><span style=" font-weight: 600;"> TOTAL</span>   </th>
        <th align="right">INR <?php echo number_format($total_basic,2); ?></th>
        <th align="right"></th>
        <th align="right">INR <?php echo number_format($total_igst,2); ?></th>
        <th align="right">INR <?php echo number_format($total_cgst,2); ?></th>
        <th align="right">INR <?php echo number_format($total_sgst,2); ?></th>
        <th align="right">INR <?php echo number_format($total_gst,2); ?></th>
        <th align="right">INR <?php echo number_format($total_amt,2); ?></th>
     </tr>
     <?php if($row->is_tcs==1){ ?>
      <tr>
        <td colspan="2" ><span style="float: right;">Tcs on sales @ <?php echo getSubgroupName($con,$row->tcs_id);?></span>   </td>
        <td colspan="10"><?php echo $row->tcs_per ?> % </td>
        <td align="right">INR <?php echo $row->tcs_amt ?> </td>
     </tr>
      <tr>
        <td colspan="2" ><span style="float: right;">Grand Total</span>   </td>
        <td colspan="10"></td>
        <td align="right">INR <?php echo $total_amt= $total_amt+$row->tcs_amt; ?></td>
     </tr>
   <?php } ?>
     <tr>
        <td colspan="2" ><span style=" font-weight: 600;"> AMOUNT IN WORDS</span>   </td>
        <td colspan="11">  <?php  $convert=strtoupper(getIndianCurrency($total_amt)); echo strtoupper($convert);?> </td>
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
       <p>5. Any dispute subject to the <b><?php echo getStateName($con,$row->shipping_state); ?></b> Jurisdiction only.  </p>
       <p>
        <b> Declaration</b> <br>      
"We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.
"
       </p>

     </td>
       <td colspan="5">
        
         For <b><?php echo strtoupper(getCompanyName($con,$row->organasation_id)); ?></b><br><br><br><br><br>
        <b>Authorised Signatory</b> 
       </td>
     </tr>
 </table>
 <p style="text-align: center;">This is a Computer Generated Invoice.</p>
 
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
       /*function getIndianCurrency($number){
              $words = array('0' => '', '1' => 'one', '2' => 'two',
              '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
              '7' => 'seven', '8' => 'eight', '9' => 'nine',
              '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
              '13' => 'thirteen', '14' => 'fourteen',
              '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
              '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
              '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
              '60' => 'sixty', '70' => 'seventy',
              '80' => 'eighty', '90' => 'ninety');
              $digits = array('', '', 'hundred', 'thousand', 'lakh', 'crore');
             
              $number = explode(".", $number);
              $result = array("","");
              $j =0;
              foreach($number as $val){
                  // loop each part of number, right and left of dot
                  for($i=0;$i<strlen($val);$i++){
                      // look at each part of the number separately  [1] [5] [4] [2]  and  [5] [8]
                      
                      $numberpart = str_pad($val[$i], strlen($val)-$i, "0", STR_PAD_RIGHT); // make 1 => 1000, 5 => 500, 4 => 40 etc.
                      if($numberpart < 20){
                          $numberpart = 1*substr($val, $i,2);
                          $i++;
                          $result[$j] .= $words[$numberpart] ." ";
                      }else{
                          //echo $numberpart . "<br>\n"; //debug
                          if($numberpart > 90){  // more than 90 and it needs a $digit.
                              $result[$j] .= $words[$val[$i]] . " " . $digits[strlen($numberpart)-1] . " "; 
                          }else if($numberpart != 0){ // don't print zero
                              $result[$j] .= $words[str_pad($val[$i], strlen($val)-$i, "0", STR_PAD_RIGHT)] ." ";
                          }
                      }
                  }
                  $j++;
              }
               if(trim($result[0]) != "")  $numbertoword= "Rupees ".$result[0]  ;
              if(trim($result[1]) != "") $numbertoword.= ($result[1])?" & ".$result[1] . "Paise":'';
             return  $numbertoword.= " Only";
          }*/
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
           function getSubgroupName($con,$subid)
          {
            $splyqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `id`='$subid'");
            $fthst = mysqli_fetch_object($splyqr);
            return $fthst->subtypenm;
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