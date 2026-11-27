<?php
  header("Cache-Control: no-cache, must-revalidate");
  header("Content-type: application/x-msdownload");
  header('Content-Type: application/vnd.ms-excel');
  header('Content-Type: application/x-msexcel');
  require_once('../../auth.php');
  require_once('../../config.php');
  include_once('../../approvalmatrixfunction.php');

  if(isset($_GET['tabValue'])) {
   $tabid = $_GET['id'];
   print_r($_GET); exit;
      //==============use function=========
 $filename="add_aset".time().".xls";
 //print_r($filename);
  header("Content-Disposition: attachment; filename=$filename"); 
  header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
  header("Expires: 0");
?>
<table>
      <thead class="bg-dark">
         <tr><td colspan='11' align='center'><strong>ASSET ITEM LIST EXCEL REPORT</strong></td></tr>
         <tr>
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
  <?php 
  } 
  ?>