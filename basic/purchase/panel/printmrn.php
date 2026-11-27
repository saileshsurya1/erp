<?php
require_once('../../config.php');
include_once('mpdf/mpdf/mpdf.php');


$mpdf = $mpdf = new mPDF('c',    // mode - default ''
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
 
// $stylesheet = file_get_contents('mpdf/mpdf/mpdf.css'); // external css
// $mpdf->WriteHTML($stylesheet,1);
$mpdf->setFooter('{PAGENO}'); 
 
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
             $id=$_GET['id'];
     $result = mysqli_query($con,"SELECT x.*,y.`inventory_name`,z.`supplier_name`,a.`transporter`,a.`vehicle`,a.`consgnmnt_no`,c.`organisation`,d.`fullname` FROM `prj_mrn` x,`prj_inventory` y,`prj_supplier` z,`prj_dispatch` a, `prj_organisation` c,`mstr_emp` d WHERE x.`suplr_name_id` = z.`id` AND x.`godwn_id` = y.`id` AND a.`inv_no` = x.`inv_no` AND x.`suplr_name_id` = a.`suplr_name_id` AND x.`ordr_dt` = a.`ordr_dte` AND  x.`createdby_id`=d.`id` AND a.`org_name_id` = c.`id` AND x.`status`='1' AND x.`id`=".$id);
        $fetch = mysqli_fetch_object($result);

        ?>
           <tr >
          <td colspan="10" ><center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper($fetch->organisation); ?></b></strong></center></td>
        </tr>
               <tr >
          <td colspan="5" ><b>MRN -</b> <?php echo $fetch->mrn_no; ?></td>
          <td colspan="5"><b>MRN Date: </b><?php echo $fetch->mrn_dte; ?></td>
        </tr>
        <tr >
          <td colspan="5"><b>Supplier Name: </b> <?php echo $fetch->supplier_name; ?> </td>
          <td colspan="5"><b>Invoice No.: </b><?php echo $fetch->inv_no; ?></td>
        </tr>
         <tr >
          <td colspan="5"><b>Godown Name: </b> <?php echo $fetch->inventory_name; ?> </td>
          <td colspan="5"><b>Created By: </b><?php echo $fetch->fullname; ?></td>
        </tr>
            </tr>
         <tr >
          <td colspan="3"><b>Transporter: </b> <?php echo $fetch->transporter; ?> </td>
          <td colspan="3"><b>Vehicle: </b><?php echo $fetch->vehicle; ?></td>
           <td colspan="4"><b>Consignment No: </b><?php echo $fetch->consgnmnt_no; ?></td>
        </tr>

              <tr>
                            <th colspan="1"><center>Sl. No.</center></th>
                                <th colspan="2"><center>Materials</center></th>
                                <th colspan="2"><center>UOM</center></th>
                                <th colspan="2"><center>Quantity Dispatched</center></th>
                                <th colspan="2"><center>Quantity Received</center></th>
                                <th colspan="1"><center>Short / Excess</center></th>
                              
        </tr>
                              <?php 
                        
                        $sql_fetchs = mysqli_query($con,"SELECT x.*,y.`material_name` FROM `prj_mrn_material_received` x,`prj_material` y WHERE x.`mrn_matid`=y.`id` AND x.`unique_id`=".$fetch->id);

                        $i = 1;
                        // $fetchs = mysqli_fetch_object($sql_fetchs);

                        while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                            
                        
                              <tr>
                                <td  colspan="1"><?php echo $i; ?></td>
                                <td  colspan="2"><?php echo $fetchs->material_name; ?></td>
                                <td  colspan="2"> <?php echo $fetchs->mrn_uom; ?></td>
                                <td  colspan="2"><?php echo $fetchs->mrn_qty_disp; ?></td>
                                <td  colspan="2"><?php echo $fetchs->mrn_qty_recv; ?></td>
                                <td  colspan="1"><?php echo $fetchs->shrt_excs; ?></td>
                              </tr>
                          

                        <?php
                          $i++; 
                          } ?>

</table>               
      
  </div>
 </div>
</div>


<?php
$html = ob_get_contents();
ob_end_clean();
//echo $html;
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Po_No-'.$fetchp->po_no.'.pdf', 'I'); 
exit;
?>