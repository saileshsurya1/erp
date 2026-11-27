<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
$createdby = $_SESSION['ERP_SESS_ID'];
?>
<?php require_once '../../../new_header.php' ?>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'asset/asset_panel/recovery/recovery_list.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];


// $sql = mysqli_query($con, "SELECT x.id,x.auto_serial,x.description,y.*,z.fullname From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id AND y.`id`=".$id );
// $fetch = mysqli_fetch_object($sql);  // 05-06-2025




$sql = mysqli_query($con, "SELECT x.id,x.auto_serial,x.description,y.*,z.fullname,z.`id` as mstr_id From aset_stock_entry x,aset_recovery y, mstr_emp z WHERE x.auto_serial = y.asset_no  AND y.recovered_from = z.id AND y.`id`=".$id );
$fetch = mysqli_fetch_object($sql);

$fetch_id = $fetch->mstr_id;
$recovered_from = getemployeedetails($con,$fetch_id);

$status = $fetch->appr_status;
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder text-center">Recovery View
                     <span class="float-right list_icon mt-1">
                         <a href="recovery_list.php" ><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                            <label for="arrear">Asset No:</label>
                             <?php echo $fetch->auto_serial; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Recovery Date:</label>
                              <?php echo date('d-m-Y', strtotime($fetch->recovery_date)); ?> 

                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Present Location:</label>
                             <?php echo $fetch->location; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Asset Name:</label>
                             <?php echo $fetch->description; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Recovered From:</label>
                           <?php 
                              // echo $fetch->fullname; 
                                echo $recovered_from;
                            ?>                  
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Recovered By:</label>
                           <?php 

                               // $recov = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->recovered_by");
                               // $recov_by = mysqli_fetch_object($recov);
                               // echo $recov_by->fullname; 

                               $recov_by = getemployeedetails($con,$fetch->recovered_by);
                               echo $recov_by;

                          ?>                  
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Created On:</label>
                           <?php 
                           if($fetch->recovered_on == 0000-00-00){
                            echo $created = '0000-00-00';
                              }else{
                                 echo $created = date('d-m-Y H:i:s', strtotime($fetch->recovered_on)); 
                              }
                            ?>                   
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Quality:</label>
                        <?php echo $fetch->quality ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="status" >Reason:</label>
                            <?php echo $fetch->reson ; ?>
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
                                                      <th>Date & Time</th>
                                                      <th>Message</th>
                                                      <th>Ip Address</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_recovery_msg_dtls WHERE recovery_id = '$id' ORDER BY `id` DESC");
                                                    //echo "SELECT * FROM hr_arrear_mstr_dtls WHERE arrear_mstr_id = '$id' ORDER BY `id` DESC";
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

                                                             $empdtlsm = getemployeedetails($con,$fatch->approved_by);
                                                             echo $empdtlsm;
                                                        ?>   
                                                      </td>
                                                      <td><?php 
                                                         if($fatch->created_on == 0000-00-00){
                                                          echo $created = '0000-00-00';
                                                            }else{
                                                               echo $created = date('d-m-Y H:i:s', strtotime($fatch->created_on)); 
                                                            }
                                                          ?>  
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