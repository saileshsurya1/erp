<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
   if(isset($_POST['a_id'])) {
    $asset = $_POST['a_id'];
     $query = mysqli_query($con, "SELECT  x.*,y.*,z.*,w.* FROM aset_req_details x,aset_req_update y,aset_req_vechile z,aset_req_other w WHERE x.id = y.req_id AND x.id = z.req_id AND x.id = w.req_id AND x. asset_id = '$asset'");
     $ftch_dtl = mysqli_fetch_object($query);
   ?>
<div class="col-lg-12">
   <span style="float: right; margin: 10px;"> <input type="button" name="cancelmaintain"  id="cancelmaintain"
      value="Close" class="btn btn-danger mr-2" >
   </span>
</div>
<div class="panel panel-default">
   <div class="panel-body">
      <div class="col-lg-12">
         <div class="table-responsive">
         </div>
         <table class="table table-striped">
            <?php
               $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
                 $ftch_aset_no = mysqli_fetch_object($dueryer);
               
                if( $ftch_aset_no->sub_type == '6') {
            ?>
            <thead>
               <tr>
                  <th>Slno</th>
                  <th>Req No</th>
                  <th>Date</th>
                  <th>Particulars</th>
                  <th>Amount</th>
                  <th>Kms</th>
                  <th>Used By</th>
                  <th>Status</th>
               </tr>
            </thead>
            <?php } 
               else{
                   ?>
            <thead>
               <tr>
                  <th>Slno</th>
                  <th>Req No</th>
                  <th>Date</th>
                  <th>Particulars</th>
                  <th>Amount</th>
                  <th>Used By</th>
                  <th>Status</th>
               </tr>
            </thead>
            <?php
               }
               ?>
            <tbody>
               <?php
                  $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
                  $ftch_aset_no = mysqli_fetch_object($dueryer);
                  
                  if( $ftch_aset_no->sub_type == '6') {
                  $resultant = mysqli_query($con,"SELECT  x.*,y.*,y.status as ystatus,z.*,z.date as zdate FROM aset_req_details x,aset_req_update y,aset_req_vechile z WHERE x.id = y.req_id AND x.id = z.req_id  AND x.asset_id = '$asset' ORDER BY y.id DESC"); 
                  
                  $i=1; 
                  if(mysqli_num_rows($resultant) > 0)
                  {
                  while($fetch=mysqli_fetch_object($resultant))
                  {
                  ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch->asset_req_no; ?></td>
                  <td><?php echo$fetch->date; ?></td>
                  <td>
                     <?php if ($fetch->change_type == 1) 
                        {
                        echo "Oil Change";
                        }
                        else{
                         echo "Tyre Change";
                        }
                        
                        ?> 
                  </td>
                  <td><?php echo $fetch->amount; ?></td>
                  <td><?php echo $fetch->km_reading; ?></td>
                  <?php
                     $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
                     $ftch_name = mysqli_fetch_object($abs);
                     
                         ?>
                  <td><?php echo $ftch_name->fullname; ?></td>
                  <td><?php if ($fetch->ystatus == 1) 
                     {
                     echo "approved";
                     }
                     else if ($fetch->ystatus == 2) 
                     {
                      echo "rejected";
                     }
                     else{
                      echo "Pending";
                     }
                     
                     ?>
                  </td>
               </tr>
               <?php $i++; } }
                     $query1 = mysqli_query($con,"SELECT x.*,y.*,y.status as ystatus,z.* FROM aset_req_details x,aset_req_update y,aset_req_other z WHERE x.id = y.req_id AND x.id = z.req_id  AND x.asset_id = '$asset' ORDER BY y.id DESC"); 
                      $total_results = mysqli_num_rows($query1);
                    if($total_results == 0) // Set For Record Not Found 
                    {
                    $Error_message="NO RECORDS FOUND.";
                    }
                   while($fetch_data = mysqli_fetch_object($query1))
                   {
                   ?>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetch_data->asset_req_no; ?></td>
                  <td><?php echo $fetch_data->date; ?></td>
                  <td><?php echo $fetch_data->feildname; ?></td>
                  <td><?php echo $fetch_data->amount; ?></td>
                  <td></td>
                  <?php
                     $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
                     $ftch_name = mysqli_fetch_object($abs);
                     
                         ?>
                  <td><?php echo $ftch_name->fullname; ?></td>
                  <td><?php if ($fetch_data->ystatus == 1) 
                     {
                     echo "approved";
                     }
                     else if ($fetch_data->ystatus == 2) 
                     {
                      echo "rejected";
                     }
                     else{
                      echo "Pending";
                     }
                     ?>
                  </td>
               </tr>
               <?Php $i++;} }
                  else{
                  $result = mysqli_query($con,"SELECT x.*,y.*,y.status as ystatus,z.* FROM aset_req_details x,aset_req_update y,aset_req_other z WHERE x.id = y.req_id AND x.id = z.req_id  AND x.asset_id = '$asset' ORDER BY y.id DESC"); 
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
                  <td><?php echo $fetch->asset_req_no; ?></td>
                  <td><?php echo $fetch->date; ?></td>
                  <td><?php echo $fetch->feildname; ?></td>
                  <td><?php echo $fetch->amount; ?></td>
                  <?php
                     $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY y.id DESC LIMIT 1"); 
                     $ftch_name = mysqli_fetch_object($abs);
                     
                         ?>
                  <td><?php echo $ftch_name->fullname; ?></td>
                  <td><?php if ($fetch->ystatus == 1) 
                     {
                     echo "approved";
                     }
                     else if ($fetch->ystatus == 2) 
                     {
                      echo "rejected";
                     }
                     else{
                      echo "Pending";
                     }
                     ?>
                  </td>
               </tr>
               <?Php $i++;} }
                  ?>
               <?php // Error Message For Record Not Found.
                  if(isset($Error_message))
                  {
                  echo "<tr align='center'><td colspan='12'> $Error_message </td></tr>";
                  }
                  ?>
            </tbody>
         </table>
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
    $("#cancelmaintain").click(function(){
      $("#asset_history").html('');
       });
   });
</script>