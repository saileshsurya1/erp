<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../new_header.php' ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'asset/asset_panel/stock_assign.php';
$menuid = getMenuById($con,$url);// provide menu id   
$stock_id=$_GET['aset_no'];
$id=$_GET['id'];

$sql = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid,y.asset_no FROM aset_stock_entry  x, aset_stock_assaignment y WHERE  x.auto_serial = y.asset_no AND y.`asset_no`='$stock_id' GROUP BY y.`asset_no`");
$fetch = mysqli_fetch_object($sql);
$status = $fetch->appr_status;
?>

    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <h4 class="alert-success p-3 fw-bolder text-center">STOCK ASSIGNMENT VIEW
                 <span class="float-right list_icon mt-1">
                     <a href="manage_stock_assign.php"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                  </span>
              </h4>
           </div>
           </div>
           <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                  <?php 
                        if(isset($_GET['aset_no'])) {
                          $asset = $_GET['aset_no'];
                        ?>
                   <div class="form-row mt-1">
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                           <input type="hidden" class="form-control" name="ass_no" id="ass_no"  autocomplete="off" value="<?php echo $asset; ?>" readonly>
                            <label for="arrear">Asset No.:</label>
                             <?php echo $fetch->auto_serial; ?>                          
                         </div>
                      </div>
                   <?php }?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Serial No.:</label>
                              <?php echo $fetch->serial_no; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Name of asset:</label>
                             <?php echo $fetch->description; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Date of purchase:</label>
                             <?php echo $fetch->date_purchase; ?>                       
                         </div>
                      </div>
                      <?php
                       $serial = $fetch->auto_serial;
                       $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                       
                       if (mysqli_num_rows($ass_data) > 0) {
                           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                              //echo "<pre>";print_r($fetch_ass_data);exit;
                       ?>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">current location:</label>
                           <?php echo $fetch_ass_data->project_site; ?>                   
                         </div>
                      </div>
                      <?php
                       // $serial = $fetch->auto_serial;
                       // $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
                       
                       // if (mysqli_num_rows($ass_data) > 0) {
                       //     while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
                       ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Used By:</label>
                        <?php echo $fetch_ass_data->fullname ; ?>                           
                         </div>
                      </div>
                  
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >From Date:</label>
                            <?php echo $fetch_ass_data->assaign_dt ; ?>
                           </div>
                        </div>
                         <?php //} } ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Created By:</label>
                            <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch_ass_data->created_by'");
                                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>
                           </div>
                        </div>
         <?php } } ?>
            <!-- table Designa -->
           
       <!-----------------Collapsible Panel: ------------->
                    
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Approver Action Message:</h5>
                </div>
                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details :</a>
                                </h4>
                            </div>
                            <div id="collapseOne" class="panel-collapse collapse in">
                                 <div class="panel-body">
                                       <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                         <div class="table-responsive">
                                             <table class="table table-striped table-bordered table-hover">
                                                <thead>
                                                   <tr class="bg-success">
                                                      <th style="width: 73px;">Sl.NO</th>
                                                      <th>Status</th>
                                                      <th>Action By</th>
                                                      <th>Date</th>
                                                      <th>Message</th>
                                                      <th>Ip Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT x.*,y.ip_addrs,y.id FROM  aset_stock_assign_msg_dtls x,aset_stock_assaignment y WHERE x.stock_assign_id = '$id' AND x.stock_assign_id = y.id ORDER BY x.`id` DESC");
                                                    //echo "SELECT * FROM  aset_stock_assign_msg_dtls WHERE stock_assign_id = '$id' ORDER BY `id` DESC";
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->app_status == 0){ echo " pending";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php echo $fatch->created_on;?> 
                                                         </td>
                                                      <td><?php echo $fatch->message;?></td>
                                                      <td><?php echo $fatch->ip_addrs;?></td>
                                                   </tr>
                                                   <?php $i++; } ?>
                                                </tbody>
                                             </table>
                                          </div>
                                       </div>
                                    </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
<!--------------------------------------- /Collapsible Panel: ------------------------------->
              </div>
              
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-group">
               <!--  <label>&nbsp;</label> -->
               <input type="button" name="hstryshow"  id="hstryshow"
                  value="View History" class="btn btn-primary mr-2 mb-1">
               <input type="button" name="matainshow"  id="matainshow"
                  value="View Maintenance Request" class="btn btn-success mr-2 mb-1">
               <input type="button" name="upmaintain"  id="upmaintain"
                  value="Updated Maintenance History" class="btn btn-primary mr-2 mb-1">
            </div>
            <div class="row">
         <div id="asset_history"></div>
      </div>
      <!--     <div class="row"> -->
      <div id="asset_maintainance"></div>
   </div>
           

            <!-- <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <?php
                     $quter = mysqli_query($con,"SELECT * FROM aset_stock_entry WHERE auto_serial = '$stock_id'");

                     $ftch_des = mysqli_fetch_object($quter);
                     ?>
                    <h5 class="fw-bolder m-0"><?php echo $ftch_des->description."(".$ftch_des->auto_serial.")" ." ". "detailed history";?></h5>
                </div>
                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                       <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover">
                              <thead>
                   <tr class="bg-primary">
                      <th>Slno</th>
                        <th> Assigned To</th>
                        <th>Current Location</th>
                        <th>Assigned Date</th>
                          <?php
                           $qut = mysqli_query($con,"SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, vw_aset_stock_assaignment z WHERE  z.asset_no = '$stock_id' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC limit 1");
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
                    $query_action = mysqli_query($con , "SELECT x.*, y.sub_type,z.* FROM  aset_stock_entry  x, aset_item_creation  y, aset_stock_assaignment z WHERE  z.asset_no = '$stock_id' AND x.item_name = y.id AND x.auto_serial = z.asset_no ORDER BY z.id DESC");
                    $total_results = mysqli_num_rows($query_action);
                    if($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message="NO RECORDS FOUND.";
                    }
                    $i=1;
                     while($fetch=mysqli_fetch_object($query_action)){
                     ?>
                   <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php //echo $fetch->assaign_to; ?>
                 <?php
                 $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->assaign_to'");
                $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;
                ?>
                 </td>
                    <td><?php echo $fetch->project_site; ?></td>
                    <td><?php echo $fetch->assaign_dt; ?></td>
                    <?php
                       if($fetch->sub_type == '6' ) {
                         $quest = mysqli_query($con, "SELECT * FROM aset_km_reading WHERE  asset_no_id = '".$fetch->id."' ");
                         if(mysqli_num_rows($quest) > 0) {
                         while($ftch_data = mysqli_fetch_object($quest)) {
                         ?>
                    <td><?php echo $ftch_data->km_reading; ?></td>
                    <td><?php echo $ftch_data->reading_date; ?></td>
                    <?php } 
                       } else { ?>
                    <td></td>
                    <td></td>
                    <?php } } ?>
                    <td><?php //echo $fetch->recovery_date; ?>
                    <?php
                    $rec_date=$fetch->recovery_date;
                    if ($rec_date=='0000-00-00'){
                    echo "using";
                 }else{
                  echo $rec_date;
                 }
                    ?>
                       <?php
                          // $id = $fetch->assaign_to;
                          // $recovery_dt = mysqli_query($con,"SELECT IF(`status` = '1', 'Using', '') AS used FROM `aset_stock_assaignment` WHERE `assaign_to` = '$id' AND `asset_no` = '$id' AND `status` = '1' UNION ALL SELECT x.recovery_date as used FROM `aset_recovery` x, `aset_stock_assaignment` y WHERE y.`assaign_to` = '$id' AND y.`asset_no` = '$id' AND x.`asset_no` = y.`asset_no` AND y.`status` = '0'");
                          //      $recovery_data = mysqli_fetch_object($recovery_dt);
                          //       echo $recovery_data->used;
                          ?> 
                    </td>
                 </tr>
                 <?php $i++; }
                    ?>
                 <?php // Error Message For Record Not Found.
                    if(isset($Error_message)) {
                    echo "<tr align='center'><td colspan='4'> $Error_message </td></tr>";
                      }
                    ?>
              </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
</div> -->
                   <!--------------------------------------- /Collapsible Panel: ------------------------------->
</div>
</div>
</section>
</div>
    <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
 $(document).ready(function(){
   ezoom.onInit($('#imgDiv img'), {
      hideControlBtn: false,
      onClose: function (result) {
         console.log(result);
      },
      onRotate: function (result) {
         console.log(result);
      },
   });

});
</script>

<script type="text/javascript">
   $(document).ready(function(){
       $("#hstryshow").click(function(){
       var asset = $("#ass_no").val();
       if( asset != ''){
   
           $.ajax({
           url:"viewhistory.php",
           data:{s_id:asset},
           type:'POST',
           success:function(data) {
   
           var sd = $.trim(data);
           $("#asset_history").html(sd);
           // $("#asset_history").show();
           }
           });
       }
       });
       $("#matainshow").click(function(){
           var asset = $("#ass_no").val();
           if( asset != ''){
           $.ajax({
           url:"viewmaintain.php",
           data:{s_d:asset},
           type:'POST',
           success:function(data) {
   
           var sd = $.trim(data);
           $("#asset_history").html(sd);
           // $("#asset_history").show();
   
           }
           });
           }
       });
       $("#upmaintain").click(function(){
           var asset = $("#ass_no").val();
   
           if( asset != ''){
   
           $.ajax({
           url:"aset_updated_mainten_history.php",
           data:{a_id:asset},
           type:'POST',
           success:function(data) {
   
           var sd = $.trim(data);
           $("#asset_history").html(sd);
           // $("#asset_history").show();
           }
           });
           }
       });
   });
</script>