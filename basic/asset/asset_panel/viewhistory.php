<?php require_once('../../auth.php'); 
 require_once('../../config.php');
//require_once '../../new_header.php'; 
?>
<?php
   if(isset($_POST['s_id'])) // Delete query
   {
    $asset = $_POST['s_id'];
   ?>
<!--  <div class="col-lg-12"> -->
<div class="col-lg-12">
   <span style="float: right; margin: 10px;">
    <input type="button" name="cancel"  id="cancel" value="Close" class="btn btn-danger mr-2" >
   </span>
</div>
<div class="panel panel-default">
   <div class="panel-body">
      <div class="col-lg-12">
         <div class="table-responsive">
         </div>
         <table class="table table-striped">
            <thead>
               <tr>
                  <th>Slno</th>
                  <th> Assigned To</th>
                  <th>Current Location</th>
                  <th>Assigned Date</th>
                  <?php
                     $qut = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC limit 1");
                     $ftch_row = mysqli_fetch_object($qut);
                     if($ftch_row->sub_type == '6')
                     {
                     ?>
                  <th>Present Km Reading</th>
                  <th>Present KM Reading Date</th>
                  <?php
                     }
                     else{
                     }
                     ?>
                  <th>Recovery Date</th>
               </tr>
            </thead>
            <tbody>
               <?php
                  
                  $result = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC"); 
                  $total_results = mysqli_num_rows($result);
                  if($total_results == 0) // Set For Record Not Found 
                  {
                  $Error_message="NO RECORDS FOUND.";
                  }
                  
                  $i=1; 
                  while($fetch=mysqli_fetch_object($result))
                  {
                  ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch->fullname; ?></td>
                  <td><?php echo $fetch->project_site; ?></td>
                  <td><?php echo $fetch->assaign_dt; ?></td>
                  <?php
                     if($fetch->sub_type == '6' )
                     {
                     
                     $quest = mysqli_query($con, "SELECT * FROM aset_km_reading WHERE  asset_no_id = '".$fetch->id."' ");
                     if(mysqli_num_rows($quest) > 0)
                     {
                     while($ftch_data = mysqli_fetch_object($quest))
                     {
                     ?>
                  <td><?php echo $ftch_data->km_reading; ?></td>
                  <td><?php echo $ftch_data->reading_date; ?></td>
                  <?php } 
                     }
                     else
                     {
                     ?>
                  <td></td>
                  <td></td>
                  <?php
                     }
                     }
                     ?>
                  <td>
                     <?php
                        $id = $fetch->assaign_to;
                        $recovery = mysqli_query($con,"SELECT * FROM `aset_recovery` WHERE `recovered_from` = '$id' AND `asset_no`= '$asset' ORDER BY id DESC");
                        // echo"SELECT * FROM `aset_recovery` WHERE `recovered_from` = '$id' AND `asset_no`= '$asset' ORDER BY id DESC";
                        if(mysqli_num_rows($recovery)>0)
                        {
                          $recovery_fetch = mysqli_fetch_object($recovery);
                        
                          echo $recovery_fetch->recovery_date;
                        }
                        else{
                          $assaign = mysqli_query($con,"SELECT * FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$asset' AND `status` = '1'");
                          if(mysqli_num_rows($assaign) > 0)
                          {
                              echo "Using";
                          }
                          else{
                             $recovery_dt = mysqli_query($con,"SELECT * FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$asset' AND `status` = '0'");
                             $recovery_data = mysqli_fetch_object($recovery_dt);
                             if($recovery_data->recovery_date != '')
                             {
                              echo $recovery_data->recovery_date;
                             }
                          }
                        }
                        ?> 
                  </td>
               </tr>
               <?php $i++; }
                  ?>
               <?php // Error Message For Record Not Found.
                  if(isset($Error_message))
                  {
                  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
                  }
                  ?>
            </tbody>
         </table>
         <?php 
            //Displaying Pagination. 
            if(!isset($_GET['spname']))
            {
            echo $pagination;
            } 
            ?>
      </div>
      <!-- /.table-responsive -->
   </div>
   <!-- /.panel-body -->
</div>
<!-- /.panel -->
<?php
   }
   ?>
<script type="text/javascript">
   $(document).ready(function(){
    $("#cancel").click(function(){
      $("#asset_history").html('');
    });
   
   });
</script>
