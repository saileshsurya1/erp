<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once("../../mpdf/mpdf/mpdf.php");
//require_once("../finance/html2pdf/html2pdf.class.php");
include_once('../../approvalmatrixfunction.php');
if(isset($_GET['tabValue'])) {
  $mpdf = $mpdf = new mPDF('c','', 0,'Arial',5,5,8,8,5,5,'P');
  $mpdf->setFooter('{PAGENO}');      
  ob_start();
   $sl=1;
   $created_by = $_SESSION['ERP_SESS_ID'];
   $sql = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ORDER BY `id` DESC");
   $result = $con->query($sql);
?>
<style type='text/css'>
   table {
       border-collapse: collapse;
       font-size: 12px;
     }

     table, td, th {
       border: 1px solid lightgrey;
     }

     table>tbody>tr>td{
         padding-top: 15px !important;padding-bottom: 15px !important;
     }
</style>
<div id="page_print">
     <div id="print_header"></div>
        <div id="print_body">
            <div class="full_page">
                <table width="100%">
                   <thead class='bg-dark'>
                     <tr bgcolor="#bce8f1;" style="font-size:5%;">
                        <td colspan="15" align="center" ><strong >ASSET LIST PDF REPORT</strong></td>
                     </tr>
                      <tr bgcolor="#bce8f1;">
                         <th class="sn">Slno</th>
                         <th class="invoicenum px-2">Asset Name</th>
                         <th class="text-center rwqno px-2">UOM</th>
                         <th class="text-center pi px-2">HSN</th>
                         <th class="invoicenum px-2">Sub Type</th>
                         <th class="text-center rwqno px-2">Item Type</th>
                         <th class="text-center rwqno px-2">User Type</th>
                         <th class="text-center status px-2">Asset Code</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sl=1;
                    $created_by = $_SESSION['ERP_SESS_ID'];
                    if($_GET['tabValue']){
                    $result = mysqli_query($con,"SELECT a.*, b.subtypenm FROM aset_item_creation a,fin_grouping_subtype b WHERE a.sub_type=b.id ORDER BY `id` DESC");
                    }
                      while ($fetch = mysqli_fetch_object($result)) {
                       //echo"<pre>";print_r($row);
                    ?>
                    <tr>
                     <td><?php echo $sl++; ?></td>
                     <td><?php echo $fetch->name; ?></td>
                     <td><?php echo $fetch->UOM; ?></td>
                     <td><?php echo $fetch->hsn; ?></td>
                     <td><?php echo $fetch->subtypenm; ?></td>
                     <td><?php echo $fetch->consumable; ?></td>
                     <td><?php echo $fetch->asset_type; ?></td>
                     <td><?php echo $fetch->asset_code; ?></td>
                  </tr>
                  <?php
                   $i++;    
                      } 
                   ?> 
                   </tbody>
            </table>
            </div>
         </div>
      </div>
   </div>               
<?php
 $html = ob_get_contents();
 ob_end_clean();
 $mpdf->WriteHTML($html);
 //$mpdf->Output('wfh_report_list'.time().'.pdf','I'); 
 $mpdf->Output('add_aset_list'.time().'.pdf','D');
 exit();
?>
<?php
}
?>  