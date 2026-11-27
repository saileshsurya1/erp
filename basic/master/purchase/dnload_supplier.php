<?php
require_once('../../config.php');
include_once('../../purchase/panel/mpdf/mpdf/mpdf.php');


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
          <tr>
          <td colspan="12" ><center style="font-size: 25px;font-weight: 600;color: darkred;"><strong><b>View Supplier Details</b></strong></center></td>
        </tr>
         <tr>
        <?php
          $id = $_GET['id'];
          $row= mysqli_query($con,"SELECT x.*, a.`fullname` FROM `pur_supplier` x LEFT JOIN `mstr_emp` a ON a.`id` = x.`created_by`  WHERE  x.`status`='1' AND x.`id` = ".$id);
          $fetch = mysqli_fetch_object($row);?>
          
         <tr >
               
          <td colspan="4">
<b>Supplier Type: </b><?php 
    $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-suppliertype' AND `id` = '$fetch->supplier_type'");
        if(mysqli_num_rows($efq)>0){
            $egq = mysqli_fetch_object($efq);?>
            <?= $egq->mstr_type_name ?>
        <?php }
    ?><br>
          </td>
          <td colspan="4">
<b>Name of Supplier: </b><?php echo $fetch->supplier_name; ?> <br>
          </td>
          
          <td colspan="4">
<b>Name of Contact Person: </b>
          <?php echo $fetch->contact_person; ?> 
<br>
          </td>
          </tr>
        
        <tr>
          <td colspan="4">
<b>Designation: </b>
          <?php echo $fetch->dsgntn; ?>
<br>
          </td>
        
          <td colspan="4">
<b>Contact No.: </b><?php echo $fetch->supplier_contact; ?><br>
          </td>
          <td colspan="4">
<b>Alt. Contact No.: </b><?php echo $fetch->supplier_altno; ?><br>
          </td>
          </tr>
                        <tr>
        
          <td colspan="4">
<b>Supplier TIN No.: </b><?php echo $fetch->sup_tin_no; ?><br>
          </td>
          <td colspan="4">
<b>Supplier PAN No.: </b> <?php echo $fetch->supplier_pan; ?><br>
          </td>
          
        
          
          <td colspan="4">
<b>Source of the Supplier: </b> <?php 
        $efq = mysqli_query($con, "SELECT `id`,`mstr_type_name` FROM `master_type_dtls` WHERE `parent_name` = 'master-sourceofsupplier' AND `id` = '$fetch->supplier_source'");
                if(mysqli_num_rows($efq)>0){
                    $egq = mysqli_fetch_object($efq);
                    ?>
                    <?= $egq->mstr_type_name ?>
            <?php }
            ?><br>
          </td>
          </tr>
        
        <tr>
          <td colspan="4">
<b>+VE Review: </b><?php if (isset($_GET['id'])) {echo $fetch->positive_review;}?><br>
          </td>
          <td colspan="4">
<b>-VE Review: </b> <?php if (isset($_GET['id'])) {echo $fetch->negetive_review;}?><br>
          </td>
          
          <td colspan="4">
<b>Filing Regular: </b> <?php if (isset($_GET['id'])) {if($fetch->regular_file=='1'){echo 'Yes';}}?> 
                                      
                                   
                                      <?php if (isset($_GET['id'])) {if($fetch->regular_file=='0'){echo 'No';}}?> <br>
          </td>
          </tr>
        
        <tr>
        
             <td colspan="12">
            <b> Legal Matter with the Supplier: </b>
            <?php if (isset($_GET['id'])) {echo $fetch->legal_matter;}?>
                                        
          </td>
          </tr>
        
        <tr>
          <td colspan="12">
            <b> Financial Study of Supplier (Turnover): </b>
            <?php 
                                            $efqs = mysqli_query($con, "SELECT `year`,`amount` FROM `prj_supl_turnover` WHERE `supl_id` ='$fetch->id'");
                                                      while ($egqs = mysqli_fetch_object($efqs)) {?>
                                                        
                                                                
                                                                            <?php echo $egqs->year;?> Year - <?php echo $egqs->amount;?>
                  <br>
                  <?php }?>
                                        
          </td>
          </tr>
        
        <tr>
          <td colspan="12">
            <b> Customer Email ID: </b>
            <?php 
                                    $emailIds = explode(',',$fetch->supplier_mail);
                                    foreach($emailIds as $value){?>
                                    <?php echo $value;?>
                                
                  <br>
                 <?php }?>
                                        
          </td>
          </tr>
        
        
        
        
        
</table> 
<p>&nbsp;</p>
 <table  width="100%">
          <tr>
           <td><center><b>Sl. No</b></center></td>
          <td><center><b>Material</b></center></td>
          <td><center><b>Category</b></center></td>
          <td><center><b>Sub Category</b></center></td>
          <td><center><b>Group</b></center></td>
         <td><center><b>Sub Group</b></center></td>
         <td><center><b>Brand</b></center></td>
          
         
        </tr>

        <?php
        $i=1;
 
               $new2 = mysqli_query($con, "SELECT x.*, y.`material_name` as matnm, a.`name` as catName, b.`name` as subCatName, c.`name` as grpName, d.`name` as subGrpName FROM `pur_supplier_material_info` x, `prj_material` y, `prj_category` a, `prj_subcategory` b, `prj_group` c, `prj_subgroup` d WHERE a.`id` = x.`category_name` AND b.`id` = x.`sub_category_name` AND c.`id` =x.`group_name` AND d.`id` = x.`sub_group_name` AND x.`supl_id` = $fetch->id AND x.`status`='1' AND x.`material_name` = y.`id`");
               $i = 1;
               
               while ($fetchmX1 = mysqli_fetch_object($new2)) { 
         ?>
         <tr>
   <td><?php echo $i; ?></td>
    <td><?php echo $fetchmX1->matnm;; ?></td>
    <td><?php echo $fetchmX1->catName; ?></td>
    <td><?php echo $fetchmX1->subCatName; ?></td>
    <td><?php echo $fetchmX1->grpName; ?></td>
    <td><?php echo $fetchmX1->subGrpName; ?></td>
    <td><?php echo $fetchmX1->brand_name; ?></td>
   
</tr>

           <?php $i++; } ?>

                 
      
     
    </table>
    <p>&nbsp;</p>
 <table  width="100%">
          <tr>
           <td style="width: 5%;"><center><b>Sl. No</b></center></td>
          <td><center><b>Status</b></center></td>
          <td><center><b>By</b></center></td>
          <td><center><b>Date & Time</b></center></td>
          <td><center><b>Message</b></center></td>
         <td><center><b>IP Address</b></center></td>
          
         
        </tr>

        <?php
        
 
               $suplr_id = $_GET['id'];
                                $nm_qry = mysqli_query($con,"SELECT x.*,y.`fullname` FROM `pur_supplier_details` x,`mstr_emp` y WHERE x.`suplr_id`='$suplr_id' AND x.`prsn_id`=y.`id` ");
               $j = 1;
               
              while($emp_ft=mysqli_fetch_object($nm_qry)) { 
         ?>
         <tr>
   <td style="width: 5%;"><?php echo $j; ?></td>
    <td class="fw-bolder text-success"><?php echo $emp_ft->remark;?></td>
                                      
                                      
    <td><?php echo $emp_ft->fullname; ?></td>
    <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->created_on)); ?></td>
    <td><?php echo $emp_ft->dtls_msg; ?></td>
    <td><?php echo $emp_ft->ip_address; ?></td>
   
</tr>

           <?php $j++; } ?>

                 
      
     
    </table>
    
            
      
  </div>
 </div>
</div>


<?php
$html = ob_get_contents();
ob_end_clean();

// $mpdf->WriteHTML($html);
$mpdf->WriteHTML(utf8_encode($html));

$mpdf->Output('Supplier-'.$fetch->id.'.pdf', 'D'); 
exit;
?>