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
</style>


<div id="page_print">
 <div id="print_header">
 </div>
 <div id="print_body">

  <div class="full_page">
      <table  width="100%">
        <?php
          $id = $_GET['id'];
          $vw = mysqli_query($con,"SELECT x.*,y.`pname`,z.`fullname` FROM `prj_cs_quotation_original` x,`prj_project` y,`mstr_emp` z WHERE x.`prj_id`=y.`id` AND x.`project_contact`= z.`id` AND x.`id`=".$id);
          $fetch = mysqli_fetch_object($vw); 
        ?>
   <tr >
          <td colspan="10" ><center style="font-size: 25px;font-weight: 600;color: darkred;"><strong><b>Quotation</b></strong></center></td>
        </tr>
                <tr>
          <td colspan="5">
<b>Quotation No: </b><?php echo $fetch->quote_no; ?><br>
          </td>
          <td colspan="5">
<b>Rfq No: </b><?php echo $fetch->rfq_no; ?><br>
          </td>
        </tr>
        <tr>
          <td colspan="5">
<b>Project Name: </b><?php echo $fetch->pname; ?><br>
          </td>
          <td colspan="5">
<b>Project Contact: </b><?php echo $fetch->fullname; ?><br>
          </td>
        </tr>
                <tr>
          <td colspan="5">
<b>Phone No: </b><?php echo $fetch->phone_no; ?><br>
          </td>
          <td colspan="5">
<b>Mail Id: </b><?php echo $fetch->mail_id; ?><br>
          </td>
        </tr>
                        <tr>
          <td colspan="5">
<b>Supplier Name </b><?php echo $fetch->supl_name; ?><br>
          </td>
          <td colspan="5">
<b>Mail Id: </b><?php echo $fetch->supl_mail; ?><br>
          </td>
        </tr>
        <tr>
             <td colspan="10">
            <b> Supplier Address: </b>
              <p> 
                    <?php echo $fetch->supl_address; ?><br>
                    <b>Phone No. : </b><?php echo $fetch->supl_contact; ?><br>
                    <b>GST No. : </b><?php echo $fetch->supl_gst; ?></p>
                                        
          </td>
        </tr>
        
</table>    
 <table  width="100%">
          <tr>
           <td><center><b>Sl. No</b></center></td>
          <td><center><b>Material</b></center></td>
           <td><center><b>Specification</b></center></td>
          <td><center><b>HSN</b></center></td>
          <td><center><b>UOM</b></center></td>
          <td><center><b>Qty</b></center></td>
          <td><center><b>Rate</b></center></td>
          <td><center><b>Amount</b></center></td>
          <td><center><b>GST</b></center></td>
          <td><center><b>Total Amount</b></center></td>
        </tr>

        <?php
        $i=1;
 $mtrl_qry = mysqli_query($con,"SELECT x.*,z.`material_name` FROM `prj_cs_quotation_material_original` x,`prj_cs_quotation_original` y,`prj_material` z WHERE x.`unique_id`=y.`unique_id` AND x.`matid`=z.`id` AND y.`id`=".$id);
 while($mtrl_ftch = mysqli_fetch_object($mtrl_qry)){

         ?>
         <tr>
   <td><?php echo $i; ?></td>
    <td><?php echo $mtrl_ftch->material_name; ?></td>
    <td><?php echo $mtrl_ftch->specs; ?></td>
    <td><?php echo $mtrl_ftch->hsn_code; ?></td>
    <td><?php echo $mtrl_ftch->uom; ?></td>
    <td><?php echo $mtrl_ftch->qty; ?></td>
    <td><?php echo $mtrl_ftch->rate; ?></td>
     <td><?php echo $mtrl_ftch->amount; ?></td>
      <td><?php echo $mtrl_ftch->gst_amount; ?></td>
       <td><?php echo $mtrl_ftch->total_amount; ?></td>
</tr>

           <?php $i++; } ?>

                 <tr>
        <td colspan="7"><b>Transportation Charges</b></td>
      
        <td class="transport_amount"><?php echo  $fetch->transport_amount;  ?></td>
        <td class="transport_gst_rate" ><?php echo $fetch->transport_gst_amount; ?></td>
        <td class="transport_total" ><?php echo $fetch->transport_total;?></td>
      </tr>
       <tr>
        <td colspan="7"><b>Inspection Charges</b></td>
      
        <td class="inspection_amount"><?php echo  $fetch->inspection_amount;  ?></td>
        <td class="inspection_gst_rate" ><?php echo $fetch->inspection_gst_amount; ?></td>
        <td class="inspection_total" ><?php echo $fetch->inspection_total;?></td>
      </tr>
             <tr>
              <td colspan="5"><b>Warranty: </b><?php if($fetch->warranty == "No"){ echo $fetch->warranty;} else{ echo $fetch->warranty_days.' Years';} ?></td>
        <td colspan="4"><b>Sub Total</b></td>
      

        <td class="inspection_total" ><?php echo $fetch->total_sum_all;?></td>
      </tr>
                   <tr>
        <td colspan="10"><b>Other Terms: </b><?php echo $fetch->other_terms;?></td>
      </tr>
                         <tr>
           
        <td colspan="10"><b>Delivery Schedule: </b><?php echo $fetch->delivery_schedule;?></td>
      

       
      </tr>
 </table>           
      
  </div>
 </div>
</div>


<?php
$html = ob_get_contents();
ob_end_clean();

// $mpdf->WriteHTML($html);
$mpdf->WriteHTML(utf8_encode($html));

$mpdf->Output('Quote_no-'.$fetch->quote_no.'.pdf', 'D'); 
exit;
?>