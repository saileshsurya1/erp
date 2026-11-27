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
$url = 'master/manage_godown/pendinggodown.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
$sql = mysqli_query($con, "SELECT * FROM `prj_inventory` WHERE `id`=".$id );
$fetch = mysqli_fetch_object($sql);
//echo "<pre>";print_r($fetch);exit;
$status = $fetch->status;
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 fw-bolder text-center">Godown View
               <span class="float-right list_icon mt-1">
                   <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
         </div>
           </div>
           <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="form" method="post" class="forms-sample">
                   <div class="form-row mt-1">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Godown Name:</label>
                             <?php echo $fetch->inventory_name; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Godown Type:</label>
                             <?php 
                             $qry = mysqli_query($con,"SELECT parent_name,mstr_type_name FROM master_type_dtls WHERE id=$fetch->godown_type AND parent_name='master-godowntype'");
                             $qry1 = mysqli_fetch_object($qry);
                             echo $qry1->mstr_type_name; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Godown Incharge:</label>
                              <?php 
                             $qry = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->godown_incharge");
                             $qry1 = mysqli_fetch_object($qry);
                             echo $qry1->fullname; ?>                            
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Manager:</label>
                            <?php 
                             $qry = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->godown_mngr");
                             $qry1 = mysqli_fetch_object($qry);
                             echo $qry1->fullname; ?>                  
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Storekeeper:</label>
                             <?php 
                             $qry = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->godown_keeper");
                             $qry1 = mysqli_fetch_object($qry);
                             echo $qry1->fullname; ?>                      
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Created By:</label>
                             <?php 
                             $qry = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->created_by");
                             $qry1 = mysqli_fetch_object($qry);
                             echo $qry1->fullname; ?>                        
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
                                                      <th>IP Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' ORDER BY id DESC;");
                                                    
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
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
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
               </div>
<!--------------------------------------- /Collapsible Panel: ------------------------------->
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0">Modification Trail:GODOWN(<?php echo $fetch->inventory_name; ?>)
                    </h5>
                </div>
                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    Initial Godown Info:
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
                                                      <th>Godown Incharge</th>
                                                      <th>Manager</th>
                                                      <th>Storekeeper</th>
                                                      <th>Date</th>
                                                      <th>IP Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND status = '1' ORDER BY id DESC;");
                                                    
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                    <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td ><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->godown_incharge'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                                      </td>
                                                      <td ><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->godown_mngr'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                                      </td>
                                                      <td ><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->godown_keeper'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                                      </td>
                                                      <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
                                                         </td>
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

                <div class="panel-body">
                    <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    Modifiacation Godown Info:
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
                                                      <th>Godown Incharge</th>
                                                      <th>Manager</th>
                                                      <th>Storekeeper</th>
                                                      <th>Date</th>
                                                      <th>IP Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con , "SELECT * FROM prj_inventory_histry WHERE inventory_id = '$id' AND status = '2' ORDER BY id DESC;");
                                                    
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td ><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->godown_incharge'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                                      </td>
                                                      <td ><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->godown_mngr'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                                      </td>
                                                      <td ><?php  $empdetailsm = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` WHERE `id`='$fatch->godown_keeper'");

                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?> 
                                                      </td>
                                                      <td><?php echo $create = date('d-m-Y H:i:s A', strtotime($fatch->created_on));?> 
                                                         </td>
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