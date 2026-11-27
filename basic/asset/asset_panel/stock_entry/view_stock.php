<?php
   require_once('../../../auth.php');
   require_once('../../../config.php');
   include_once('../../../workflownotif.php');
   include_once('../../../approvalmatrixfunction.php');
   require_once '../../../new_header.php'
   ?>
<?php
$url = 'asset/asset_panel/stock_entry/stock_list_appr.php';
$menuid = getMenuById($con,$url);
if(isset($_GET['id'])){
   $id = $_GET['id'];
   $query = mysqli_query($con,"SELECT * FROM `aset_stock_entry` WHERE  id = '$id'");
   $ftch = mysqli_fetch_object($query);
    $ider = $ftch->id;
    $stage = $ftch->stage;
    $status = $ftch->status;
    $asetname = $ftch->description;
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$ider'AND x.item_name = z.id AND z.sub_type = w.id");
     $ftch_dtl = mysqli_fetch_object($vw);
 }
?>

<div id="page-wrapper">
<section class="top-sec">
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Stock Entry View
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
      <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
      <input type="hidden" name="stage" id="stage" value="<?php echo $stage; ?>">
      <input type="hidden" name="asetname" id="asetname" value="<?php echo $asetname; ?>">
      
   </div>
   <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Information:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear">Serial No:</label>
                     <?php echo $ftch_dtl->auto_serial; ?>                         
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear_cal">Item Name:</label>
                     <?php echo $ftch_dtl->name; ?>                            
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="creator">Name Of Asset:</label>
                     <?php echo $ftch_dtl->description; ?>                       
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="creator">QTY:</label>
                     <?php echo $ftch_dtl->qty; ?>                       
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Sub Type:</label>
                     <?php echo $ftch_dtl->subtypenm; ?>                   
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Date Of Purchase:</label>
                     <?php echo $create = date('d-m-Y', strtotime($ftch_dtl->date_purchase)); ?>
                         
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Inv no:</label>
                     <?php echo $ftch_dtl->inv_no; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Amount:</label>
                     <?php if($ftch_dtl->amount != ''){ echo $ftch_dtl->amount; } ?>
                  </div>
               </div>
               <?PHP
                  if($ftch_dtl->att_inv != '') { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname"> Inv. No Attached Data:</label>
                        <a href="attinv/<?php echo $ftch_dtl->att_inv; ?>" target="_blank"><?php echo $ftch_dtl->att_inv; ?></a>
                     </div>
                  </div>
                  <?PHP }  ?>                          
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Supplier:</label>
                     <?php echo $ftch_dtl->supplier; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Godown:</label>
                     <?php echo $ftch_dtl->godowo; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Warranty:</label>
                     <?php echo $ftch_dtl->warrenty; ?>                          
                  </div>
               </div>
               <?PHP
                  if($ftch_dtl->att_war != '')
                  {
                    ?>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemname">Warranty Attached Data:</label>
                     <a href="attwar/<?php echo $ftch_dtl->att_war; ?>" target="_blank"><?php echo $ftch_dtl->att_war; ?></a>
                  </div>
               </div>
               <?PHP
                  }
                  ?>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Asset Serial No:</label>
                     <?php echo $ftch_dtl->serial_no; ?>                           
                  </div>
               </div>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="date">Message:</label>
                     <?php echo $ftch_dtl->reason; ?>                           
                  </div>
               </div>
            <?php //}?>
            </div>
         </form>
      </div>
      <?php
         $sub_type = $ftch_dtl->sub_type;
         
         if($ftch_dtl->sub_type == '6')
         {
             $que = "SELECT * FROM `aset_stock_entry_vechile` WHERE name_id = '$id'";
             $que_co = mysqli_query($con, $que);
             $ftch_vechile = mysqli_fetch_object($que_co);
         ?>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Additional Information:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear">RC Name:</label>
                     <?php echo $ftch_vechile->rc_name; ?>                         
                  </div>
               </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Chasis No.:</label>
                        <?php echo $ftch_vechile->chasis; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Engine No.:</label>
                        <?php echo $ftch_vechile->engie; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">RC date.:</label>
                        <?php echo $ftch_vechile->rc_date; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->rc_valid; ?>
                     </div>
                  </div>
                  <?php 
                     if($ftch_vechile->rc_file != "")
                     {
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">RC Attached File:</label>
                        <a href="ve_rc/<?php echo $ftch_vechile->rc_file; ?>" target="_blank"><?php echo $ftch_vechile->rc_file; ?></a>
                     </div>
                  </div>
                  <?php
                     }
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">INS No:</label>
                        <?php echo $ftch_vechile->ins_no; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->ins_valid; ?>
                     </div>
                  </div>
                  <?php 
                     if($ftch_vechile->ins_file != "")
                     {
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">INS Attached File:</label>
                        <a href="ve_ins/<?php echo $ftch_vechile->ins_file; ?>" target="_blank"><?php echo $ftch_vechile->ins_file; ?></a>
                     </div>
                  </div>
                  <?php
                     }
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Poc No:</label>
                        <?php echo $ftch_vechile->poc_no; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Valid Upto:</label>
                        <?php echo $ftch_vechile->poc_valid; ?>
                     </div>
                  </div>
                  <?php 
                     if($ftch_vechile->poc_file != "")
                     {
                     ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">POC Attached File:</label>
                        <a href="ve_poc/<?php echo $ftch_vechile->poc_file; ?>" target="_blank"><?php echo $ftch_vechile->poc_file; ?></a>
                     </div>
                  </div>
                  <?php
                     }
                     ?>
               </div>
            </form>
         </div>
         <?php 
            if($ftch_vechile->maintain == '2') {
                $query2 = "SELECT * FROM `aset_stock_entry_maintain` WHERE name_id = '$id'";
                $query_co = mysqli_query($con, $query2);
                $ftch_maintain = mysqli_fetch_object($query_co);
            }
         ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Maintainance Required:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="arrear">Maintainance:</label>
                     <?php if($ftch_vechile->maintain == '2'){ echo "Yes";} else { echo "No";} ?>
                  </div>
               </div>
               <?php 
                  if($ftch_vechile->maintain == '2') { ?>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Duration[In Days]:</label>
                        <?php echo $ftch_maintain->duration; ?>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                     <div class="form-group">
                        <label for="itemname">Reading[In Km]:</label>
                        <?php echo $ftch_maintain->km_interval; ?>
                     </div>
                  </div>
               <?php
                  }
                  ?> 
               </div>
            </form>
         </div>
            <?php 
               $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
               $fetching = mysqli_fetch_object($query);
                   if($fetching->consumable == 'Asset' || $fetching->consumable == '' )
                   {
                    $but = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
                    if(mysqli_num_rows($but) > 0)
                    {
                   ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Fields:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <?php
                  if(isset($_GET['id'])){
                     $id = $_GET['id'];
                     $sub_type = $ftch_dtl->sub_type;
                     $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
                  while($ftch_label = mysqli_fetch_object($vet)) {
                  ?> 
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
                     <?php echo $ftch_label->value; ?>
                  </div>
               </div>
               <?php } } ?>
            </div>
         </form>
      </div>
         <?php } } } else{
             if(isset($_GET['id'])){
               $id = $_GET['id'];
               $sub_type = $ftch_dtl->sub_type;
                  $query = mysqli_query($con, "SELECT x.*,y.* FROM aset_stock_entry x,aset_item_creation y WHERE y.id = x.item_name AND x.id = '$id'")   ;
               $fetching = mysqli_fetch_object($query);
                         
            if($fetching->consumable == 'Asset' or $fetching->consumable == '')
            {
             $qut = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id'AND x.id = y.feild_name");
             if(mysqli_num_rows($qut) > 0)
             {
          ?>
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <h5 class="fw-bolder border-bottom">Fields:</h5>
         <form name="form" method="post" class="forms-sample">
            <div class="form-row mt-1">
               <?php
                  if(isset($_GET['id'])){
                            $id = $_GET['id'];
                            $sub_type = $ftch_dtl->sub_type;
                     $vet = mysqli_query($con,"SELECT x.*, y.value FROM  aset_feild_entry x, aset_stock_entry_other y  WHERE y.stock_entry_id = '$id' AND y.feild_id='$sub_type' AND  x.id = y.feild_name"); 
                         while($ftch_label = mysqli_fetch_object($vet)) {
               ?>
               <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                  <div class="form-group">
                     <label for="itemname"><?php echo $ftch_label->feild_name; ?>:</label>
                     <?php echo $ftch_label->value; ?>
                  </div>
               </div>
               <?php } } ?>
            </div>
         </form>
      <?php } } } }?>
      </div>
           <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0"><?php echo $ftch_dtl->auto_serial."(".$ftch_dtl->description.")" ." ". "detailed history";?></h5>
               </div>
               <div class="panel-body">
                  <div class="panel-group" id="accordion">
                     <div class="panel panel-default">
                        
                        <div id="collapseOne" class="panel-collapse collapse in">
                           <div class="panel-body">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>Consumable</th>
                                             <th>Assign Date</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $query_action = mysqli_query($con , "SELECT id,aset_no,description,created_on FROM    aset_stock_entry WHERE id = '$id' AND aset_no!='' ORDER BY `id` DESC");
                                             $i=1;
                                              while($fatch=mysqli_fetch_object($query_action)){
                                              ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td><?php echo $fatch->description;?></td>
                                             </td>
                                             <td><?php echo $fatch->created_on;?> </td>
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
                                             <th>IP Address</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $query_action = mysqli_query($con , "SELECT * FROM asset_stock_entry_msg_dtls WHERE stock_entry_id = '$id' ORDER BY id DESC");
                                             $i=1;
                                              while($fatch=mysqli_fetch_object($query_action)){
                                             
                                              ?>
                                          <tr>
                                             <td><?php echo $i;?></td>
                                             <td class="text-warning2 fw-bolder"><?php
                                                if($fatch->app_status == 4){ echo "Hold";
                                                     }else if($fatch->app_status == 6){ echo "Reject";
                                                     }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                  }else if($fatch->app_status == 0){ echo " Raiser";
                                                     } 
                                                echo $fatch->stage_remark;?>
                                             </td>
                                             <td>
                                                <?php
                                                    // $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                    // $empdtlsm = mysqli_fetch_object($empdetailsm);
                                                    // echo $empdtlsm->fullname;
                                                    echo $empnm = getemployeedetails($con, $fatch->approved_by);
                                                ?>   
                                             </td>
                                            <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on)); ?></td>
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
          
          
         <!-----------------Collapsible Panel: ------------->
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