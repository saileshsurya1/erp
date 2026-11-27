<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
   if(isset($_POST['s_d'])) // Delete query
   {
    $asset = $_POST['s_d'];
   ?>
<!--  <div class="col-lg-12"> -->
<div class="col-lg-12">
   <span style="float: right; margin: 10px;"> <input type="button" name="cancel"  id="cancel"
      value="Close" class="btn btn-danger mr-2" >
   </span>
</div>
<!-- <div class="panel panel-default"> -->
<!-- <div class="panel-body"> -->
<div class="col-lg-12">
   <div class="table-responsive">
   </div>
   <table class="table table-striped">
      <?php
         $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
           $ftch_aset_no = mysqli_fetch_object($dueryer);
         
          if( $ftch_aset_no->sub_type == '6')
          {
                     ?>
      <thead>
         <tr>
            <th>Slno</th>
            <th>Req No</th>
            <th>Date</th>
            <th>Particulars</th>
            <th>Amount</th>
            <th>Kms</th>
            <th>Req By</th>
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
            <th>Req By</th>
            <th>Status</th>
         </tr>
      </thead>
      <?php
         }
         ?>
      <tbody>
         <?php
            $i =1;
            $dueryer = mysqli_query($con,"SELECT x.* ,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$asset'");
            $ftch_aset_no = mysqli_fetch_object($dueryer);
            if( $ftch_aset_no->sub_type == '6') {
            $result = mysqli_query($con,"SELECT x.*,x.status as xstatus,y.* FROM aset_req_details x,aset_maintainance_req y  WHERE y.asset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id limit $start,$limit"); 

            while($fetch=mysqli_fetch_object($result)) {
            ?>
         <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch->asset_req_no; ?></td>
            <td><?php echo$fetch->current_date; ?></td>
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
            <td><?php echo $fetch->amount_dt; ?></td>
            <td><?php echo $fetch->reading_km; ?></td>
            <?php
               $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
               $ftch_name = mysqli_fetch_object($abs);
               
                   ?>
            <td><?php echo $ftch_name->fullname; ?></td>
            <td><?php if ($fetch->xstatus == 1) 
               {
               echo "approved";
               }
               else if ($fetch->xstatus == 6) 
               {
                echo "rejected";
               }
               else{
                echo "Pending";
               }
               
               ?>
            </td>
         </tr>
         <?php $i++; }
            $query1 = mysqli_query($con,"SELECT x.*,x.status as xstatus,y.* FROM aset_req_details x,aset_feild_entry_maintain y  WHERE y.aset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id DESC");
            
            while($fetch_data = mysqli_fetch_object($query1))
            {
            ?>
         <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $fetch_data->asset_req_no; ?></td>
            <td><?php echo $fetch_data->date; ?></td>
            <td><?php echo $fetch_data->feild_name; ?></td>
            <td><?php echo $fetch_data->amount; ?></td>
            <td></td>
            <?php
               $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
               $ftch_name = mysqli_fetch_object($abs);
               
                   ?>
            <td><?php echo $ftch_name->fullname; ?></td>
            <td><?php if ($fetch_data->xstatus == 1) 
               {
               echo "approved";
               }
               else if ($fetch_data->xstatus == 6) 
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
            // $result = mysqli_query($con,"SELECT x.*,x.status as xstatus ,y.* FROM aset_req_details x,aset_feild_entry_maintain y  WHERE y.aset_id  = x.id AND x.asset_id = '$asset' ORDER BY x.id DESC"); 
               $result = mysqli_query($con,"SELECT x.*,x.status as xstatus ,y.*,z.id,z.fullname FROM aset_req_details x,aset_feild_entry_maintain y,mstr_emp z WHERE y.aset_id  = x.id AND x.req_by = z.id AND x.asset_id = '$asset' ORDER BY x.id DESC");
            // }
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
            <td><?php echo $fetch->feild_name; ?></td>
            <td><?php echo $fetch->amount; ?></td>
            <?php
              // $abs = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC"); 

           // $ftch_name = mysqli_fetch_object($abs);
               
                   ?>
            <td><?php echo $fetch->fullname;?></td>
            <td><?php if ($fetch->appr_status == 1) 
               {
               echo "approved";
               }
               else if ($fetch->appr_status == 6) 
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
    $("#cancel").click(function(){
    $("#maintain_history").hide();
      $("#upmaintain").click(function(){
      $("#maintain_history").show();
      });
    });
 });
</script>