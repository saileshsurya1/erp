<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../../new_header.php' ?>
<?php
if(isset($_GET['id'])){
 $id = $_GET['id'];
 $a_id = $_GET['a_id'];


$query = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,y.fullname,y.id as mstr_id, z.* FROM aset_req_details x,mstr_emp y,aset_stock_entry z WHERE x.req_by = y.id AND x.id = '$id' AND z.auto_serial = x.asset_id AND z.auto_serial = '$a_id'");
$ftch = mysqli_fetch_object($query);
$fetch = $ftch->mstr_id;
$employee = getAllemployeedetails($con,$fetch);
$status = $ftch->xstatus;
}
?>
<style type="text/css">
   .w-70 {
    width: 67%!important;
}
</style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder text-center">Maintenance Request Details
                     <span class="float-right list_icon mt-1">
                         <a href="maintenance_list.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                      </span>
                  </h4>
               </div>
           </div>
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <input type="hidden" name="hid_id" id="hid_id" value="<?php echo $ftch->xid;?>">
                            <input type="hidden" name="hid_no" id="hid_no" value="<?php echo $a_id;?>">
                            <label for="arrear">Maintenance req no.:</label>
                             <?php if(mysqli_num_rows( $query) > 0) {echo $ftch->asset_req_no;} ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Date:</label>
                             <?php if(mysqli_num_rows($query) > 0) {echo $create = date('d-m-Y', strtotime($ftch->date));;}?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Requested By:</label>
                              <?php if(mysqli_num_rows($query)>0){echo $employee;}?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Asset Name:</label>
                             <?php if(mysqli_num_rows($query)>0){echo $ftch->description;}?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Serial No.:</label>
                             <?php if(mysqli_num_rows($query)>0){echo $ftch->serial_no;}?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Warrenty:</label>
                           <?php if(mysqli_num_rows($query)>0){echo $ftch->warrenty;}?>               
                         </div>
                      </div>
                      <?php
                        $query = mysqli_query($con,"SELECT x. *,y.fullname FROM aset_stock_assaignment x, mstr_emp y WHERE x.asset_no  = '$a_id' AND  x.assaign_to = y.id  ORDER BY x. id DESC LIMIT 1");

                        $ftch = mysqli_fetch_object($query);

                        ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Used By:</label>
                        <?php  if(mysqli_num_rows($query) > 0){ echo $ftch->fullname; }?>

                         </div>
                      </div>
                      <?php
                      $qry = mysqli_query($con,"SELECT message FROM aset_req_msg WHERE req_id='$id'");
                      $msg=mysqli_fetch_object($qry);
                      ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Message:</label>
                        <?php echo $msg->message; ?>                           
                         </div>
                      </div>
                  </div>
                <?php 
                  //if(mysqli_num_rows( $query) > 0){ 
                   ?>
                  <h5 class="fw-bolder border-bottom">Maintenance Required For:</h5>
                  <div class="row">
                      <div class="col-lg-12">
                        <table class="table table-striped">
                          <thead> 
                            <tr> 
                              <th>Slno</th>
                              <th> Field Name</th>
                              <th></th>
                               <th></th>
                              <th>Amount</th>
                            </tr> 
                          </thead>
                          <tbody>
                                <?php
                                   $query1 = mysqli_query($con,"SELECT x.id,y.id,y.aset_id,y.feild_name,y.amount FROM aset_req_details x, aset_feild_entry_maintain y WHERE x.id = '$id' AND  x.id = y.aset_id");
                                    $i=1;
                                     while ($ftch_req = mysqli_fetch_object($query1))
                                     {
                                       ?>
                                <tr>
                                   <td  style="width: 300px;"><?php echo $i; ?></td>
                                   <td style="width:380px;"> <?php echo $ftch_req->feild_name; ?></td>
                                   <td></td>
                                   <td></td>
                                   <!-- <td id="aset_amnt"><?php echo $ftch_req->total_amount; ?></td> -->
                                   <td id="aset_amnt"><?php echo $ftch_req->amount; ?></td>
                                </tr>
                                <?php
                                   $i++;
                                   }
                                   
                                    ?>
                             </tbody>
                        </table>
                    </div>
                </div>
            <?php
             if(mysqli_num_rows( $query) > 0){ 
            $dueryer = mysqli_query($con,"SELECT x.id,x.item_name,x.auto_serial,y.sub_type FROM aset_stock_entry x,aset_item_creation y WHERE x.item_name = y.id AND x.auto_serial = '$a_id'");
                  $ftch_aset_no = mysqli_fetch_object($dueryer);
          
                  if( $ftch_aset_no->sub_type == '6') {
                    ?>
            <h5 class="fw-bolder border-bottom">Vehicle maintenance:</h5>
            <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped" id="quantity">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                     <th> Change Type</th>
                     <th>Reading Km</th>
                     <th>Reading dt</th>
                     <th>Amount</th>
                    </tr> 
                  </thead>
                  <tbody>
                  <?php
                     $query1 = mysqli_query($con,"SELECT * FROM `aset_maintainance_req` WHERE asset_id = '$id' AND status = '1'");
                      $i=1;
                       while ($ftch_dtl = mysqli_fetch_object($query1))
                       {
                        
                       ?>
                          <tr>
                             <td><?php echo $i; ?></td>
                             <?php
                                if($ftch_dtl->change_type == '1')
                                {
                                  ?>
                             <td>Oil Change</td>
                             <?php
                                }
                                else if($ftch_dtl->change_type == '2')
                                {
                                  ?>
                             <td>Tyre Change</td>
                             <?php
                                }
                                
                                ?>
                             <td><?php echo $ftch_dtl->reading_km; ?></td>
                             <!-- <td><?php echo $ftch_dtl->amount_km; ?></td> -->
                             <td><?php echo $ftch_dtl->reading_dt; ?></td>
                             <td><?php echo $ftch_dtl->amount_dt; ?></td>
                          </tr>
                          <?php
                             $i++;
                             }
                             
                              ?>
                    </tbody>
                </table>
              </div>
            </div>
            <?php } } ?>
                  <div class="row">
                  <div class="col-lg-12">
                     <table class="table table-striped">
                        <thead>
                           <tr> 
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              $query1 = mysqli_query($con,"SELECT * FROM `aset_req_details` WHERE `id` = '$id'");
                                $ftch_amount = mysqli_fetch_object($query1);
                                 
                                ?>
                           <tr style="color: red;">
                              <td class="w-70">
                                 <h5>Total Cost:</h5>
                              </td>
                              <td>
                                 
                                    <?php 
                                       //  if(mysqli_num_rows( $query) > 0){
                                         $apprvl_matrix_qry = mysqli_query($con,"SELECT * FROM `asset_approval_matrix` WHERE `aprv_form`='Maintenance Request'");
                                         $apprvl_matrix_row = mysqli_fetch_object($apprvl_matrix_qry);
                                         $stock_count = 1; 
                                         $disabled = ($_SESSION['ERP_SESS_ID'] == '55') ? " " :"disabled='disabled'";
                                         // $disabled = ($apprvl_matrix_row->frstgemp == $_SESSION['ERP_SESS_ID']) ? " " :"disabled='disabled'";
                                        
                                         ?>
                                    <input type="text" class="form-control" id="total_amount" name="total_amount" id="total_amount" value="<?php
                                       echo $ftch_amount->total_amount; 
                                       ?>" <?php echo $disabled;?>>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
          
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
                                                    $query_action = mysqli_query($con ,"SELECT * FROM aset_req_to WHERE req_id = '$id' ORDER BY `id` DESC");
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                         }else if($fatch->app_status == 0){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                      <?php 
                                                        /*
                                                      $empdetailsm = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id='$fatch->req_by'");
                                                       $empdtlsm = mysqli_fetch_object($empdetailsm); 

                                                       if($fatch->req_to==55 && $fatch->status == 2){
                                                         echo "Sibun kumar Prusty"; 
                                                         }else{
                                                         echo $empdtlsm->fullname;
                                                       }
                                                       */
                                                        $empdtlsm = getAllemployeedetails($con,$fatch->req_by);
                                                        echo $empdtlsm;
                                                       ?>
                                                      </td>
                                                      <td><?php 
                                                      $msg = mysqli_query($con,"SELECT message,created_on FROM aset_req_msg WHERE req_id=$id ORDER BY id DESC LIMIT 1");
                                                      $msg_by = mysqli_fetch_object($msg);

                                                      if($fatch->req_to==55 && $fatch->status == 2){
                                                         echo $msg_by->created_on; 
                                                         }else{
                                                         echo date('d-m-Y h:i:s', strtotime($fatch->date));
                                                       }
                                                      ?> 
                                                         </td>
                                                      <td>
                                                         <?php
                                                         if($fatch->message ==''){
                                                          $qry = mysqli_query($con,"SELECT message FROM aset_req_msg WHERE req_id='$id' ORDER BY id DESC LIMIT 1");
                                                          $msgg=mysqli_fetch_object($qry);
                                                           echo $msgg->message;
                                                        }else{
                                                         echo $fatch->message;
                                                        }
                                                        ?></td>
                                                        <td><?php echo $fatch->ip_addrs;?> 
                                                         </td>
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
                 <div class="row">
                        <div class="col-lg-12">
                           <input type="button" name="history" id="history" value="Maintenance Request History" class="btn btn-success mb-1 mr-2" style="float:left;">
                           <input type="button" name="upmaintain"  id="upmaintain"
                              value="Updated Maintenance History" class="btn btn-primary m-0 mb-1 mr-2"  style="margin-left: 10px;">
                        </div>
                     </div>
                     <div class="row">
                        <div id='maintain_history'></div>
                     </div>
                  </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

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
   $(document).ready(function () {
    $("#history").click(function(){
       var asset_name = $("#hid_no").val();
        console.log(asset_name);
        $.ajax({
                url:"histry_maintain.php",
                data:{s_d:asset_name},
                type:'POST',
                success:function(data) { 
                  var sd = $.trim(data);
                  $('#maintain_history').html(sd);
                }
            });
        });
    $("#upmaintain").click(function(){
      var asset = $("#hid_no").val();
      if( asset != ''){
      $.ajax({
      url:"mainten_update.php",
      data:{a_id:asset},
      type:'POST',
      success:function(data) {
      var sd = $.trim(data);
      $("#maintain_history").html(sd);
      // $("#asset_history").show();
   
    }
});
}
});
}); 
</script>