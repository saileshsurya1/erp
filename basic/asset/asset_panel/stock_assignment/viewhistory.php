<?php 
require_once('../../../auth.php'); 
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');

// Check if the asset ID is set in the POST request
if(isset($_POST['s_id']) && $_POST['stock'] == 1) {
    $asset = $_POST['s_id'];
?>
<div class="col-lg-12">
    <span style="float: right; margin: 10px;">
        <input type="button" name="cancel" id="cancel" value="Close" class="btn btn-danger mr-2">
    </span>
</div>
<div class="panel panel-default">
    <div class="panel-body">
        <div class="col-lg-12">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Slno</th>
                            <th>Assigned To</th>
                            <th>Current Location</th>
                            <th>Assigned Date</th>
                            <?php
                            // Fetch additional columns if sub_type is 6
                            $qut = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM aset_stock_entry x, aset_item_creation y, vw_aset_stock_assaignment z WHERE z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC limit 1");
                            $ftch_row = mysqli_fetch_object($qut);
                            if($ftch_row && $ftch_row->sub_type == '6') {
                                echo '<th>Present Km Reading</th>';
                                echo '<th>Present KM Reading Date</th>';
                            }
                            ?>
                            <th>Recovery Date</th>
                            <th>Approval History</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch data from database
                        $result = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM aset_stock_entry x, aset_item_creation y, vw_aset_stock_assaignment z WHERE z.asset_no = '$asset' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC"); 
                        if(mysqli_num_rows($result) == 0) {
                            echo "<tr><td colspan='7'>NO RECORDS FOUND.</td></tr>";
                        } else {
                            $i = 1; 
                            while($fetch = mysqli_fetch_object($result)) {
                                 $empnm = getemployeedetails($con, $fetch->assaign_to);
                                echo "<tr>";
                                echo "<td>{$i}</td>";
                                echo "<td>{$empnm}</td>";
                                echo "<td>{$fetch->project_site}</td>";
                                echo "<td>" . date('d-m-Y', strtotime($fetch->assaign_dt)) . "</td>";
                                if($fetch->sub_type == '6') {
                                    $quest = mysqli_query($con, "SELECT * FROM aset_km_reading WHERE asset_no_id = '{$fetch->id}' ");
                                    if(mysqli_num_rows($quest) > 0) {
                                        while($ftch_data = mysqli_fetch_object($quest)) {
                                            echo "<td>{$ftch_data->km_reading}</td>";
                                            echo "<td>{$ftch_data->reading_date}</td>";
                                        }
                                    } else {
                                        echo "<td></td>";
                                        echo "<td></td>";
                                    }
                                }
                                $id = $fetch->assaign_to;
                                $recovery = mysqli_query($con, "SELECT * FROM `aset_recovery` WHERE `recovered_from` = '$id' AND `asset_no`= '$asset' ORDER BY id DESC");
                                echo "<td>";
                                if(mysqli_num_rows($recovery) > 0) {
                                    $recovery_fetch = mysqli_fetch_object($recovery);
                                    echo $recovery_fetch->recovery_date; // Output the recovery date
                                  } else {
                                $assaign = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$asset' AND `appr_status` = '1'");
                                if(mysqli_num_rows($assaign) > 0) {
                                  echo "Using"; // Output "Using"
                                    } else {
                                        $recovery_dt = mysqli_query($con, "SELECT * FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$asset' AND `appr_status` = '0'");
                                        $recovery_data = mysqli_fetch_object($recovery_dt);
                                        
                                        if($recovery_data && $recovery_data->recovery_date != '') {
                                            echo $recovery_data->recovery_date; // Output the recovery date
                                        }
                                    }
                                }
                                echo '</td><td>
                                        <button type="button" class="btn btn-primary btn-xs mb-1" data-toggle="modal" onClick="openModal(' . $fetch->id . ')" data-target="#myModal"><i class="fa-solid fa-eye"></i> View Status</button>
                                    </td>';
                                echo "</tr>";
                                $i++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- /.table-responsive -->
        </div>
    </div>
    <!-- /.panel-body -->
</div>
<!-- /.panel -->
<?php } ?>
<?php
   if(isset($_POST['s_d']) && $_POST['stock'] ==2) // Delete query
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
               $abs = mysqli_query($con,"SELECT x.*,y.fullname,y.id as empIds FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
               $ftch_name = mysqli_fetch_object($abs);
               
                   ?>
            <td>
               <?php
                  // echo $ftch_name->fullname;
                  echo $empnm = getemployeedetails($con, $ftch_name->empIds);
               ?>
            </td>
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
               $abs = mysqli_query($con,"SELECT x.*,y.fullname,y.id as empIds FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
               $ftch_name = mysqli_fetch_object($abs);
               
                   ?>
            <td>
               <?php
                  echo $ftch_name->fullname;
                  echo $empnm = getemployeedetails($con, $ftch_name->empIds);
               ?>
            </td>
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
            <td>
               <?php
               // echo $fetch->fullname;
               echo $empnm = getemployeedetails($con, $fetch->id);
               ?>
            </td>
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
   <?php
   if(isset($_POST['a_id']) && $_POST['stock']==3) {
    $asset = $_POST['a_id'];
     $query = mysqli_query($con, "SELECT  x.*,y.*,z.*,w.* FROM aset_req_details x,aset_req_update y,aset_req_vechile z,aset_req_other w WHERE x.id = y.req_id AND x.id = z.req_id AND x.id = w.req_id AND x. asset_id = '$asset'");
     $ftch_dtl = mysqli_fetch_object($query);
   ?>
<div class="col-lg-12">
   <span style="float: right; margin: 10px;"> <input type="button" name="cancelmaintain"  id="cancel"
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
                     $abs = mysqli_query($con,"SELECT x.*,y.fullname,y.id as empIds FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
                     $ftch_name = mysqli_fetch_object($abs);
                     
                         ?>
                  <td>
                     <?php
                     // echo $ftch_name->fullname;
                     echo $empnm = getemployeedetails($con, $ftch_name->empIds);
                     ?>
                  </td>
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
                     $abs = mysqli_query($con,"SELECT x.*,y.fullname,y.id as empIds FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY x.id DESC LIMIT 1"); 
                     $ftch_name = mysqli_fetch_object($abs);
                     
                         ?>
                  <td>
                     <?php
                        // echo $ftch_name->fullname;
                        echo $empnm = getemployeedetails($con, $ftch_name->empIds);
                     ?>
                  </td>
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
                     $abs = mysqli_query($con,"SELECT x.*,y.fullname,y.id as empIds FROM aset_stock_assaignment x,mstr_emp y WHERE x.assaign_to =y.id AND x.asset_no = '$asset' ORDER BY y.id DESC LIMIT 1"); 
                     $ftch_name = mysqli_fetch_object($abs);
                     
                         ?>
                  <td>
                     <?php
                     // echo $ftch_name->fullname;
                     echo $empnm = getemployeedetails($con, $ftch_name->empIds);
                     ?>
                  </td>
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
    $("#cancel").click(function(){
        $("#asset_history").html('');
    });
});
</script>

<script>
   function openModal(id) {
     var parameter = 'stage_modal';
     $.ajax({
        url: "stock_assign_status.php",
        data: {
           id: id,
           parameter: parameter
        },
        type: 'POST',
        success: function(data) {
           //console.log(data);
           $('#myModal').modal('show');
           $('#record_details').html(data);
        }
     });
   }
</script>
