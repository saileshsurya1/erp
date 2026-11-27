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
 // $query = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_stock_entry_vechile z WHERE  y.id = z.name_id AND y.id = '$id'  order by z.id");

 $query = mysqli_query($con,"SELECT y.*,y.id as yid,z.* FROM  aset_stock_entry y,aset_update_ins z WHERE  y.id = z.name_id AND y.id = '$id' order by z.id DESC");
 $ftch = mysqli_fetch_object($query);
 $status = $ftch->xstatus;
}
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder text-center">Insurance Details
                     <span class="float-right list_icon mt-1">
                         <a href="insurance_list.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                            <input type="hidden" class="form-control" name="ins_id" id="ins_id" value="<?php echo $ftch->name_id;?>" >
                   
                            <label for="arrear">Asset No:</label>
                             <?php echo $ftch->auto_serial; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Item Name:</label>
                             <?php echo $ftch->description; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Serial No: </label>
                              <?php echo $ftch->serial_no; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Name of person assigned:</label>
                             <?php
                                $assaign = $ftch->auto_serial;
                                // echo $assaign;
                                $query1 = mysqli_query($con,"SELECT x.*,y.*,z.fullname,w.* FROM aset_stock_assaignment x,aset_stock_entry_vechile y,mstr_emp z,aset_stock_entry w WHERE x.assaign_to = z.id AND x.asset_no = w.auto_serial AND y.name_id = w.id AND w.auto_serial = '$assaign' ORDER BY x.id DESC LIMIT 1");

                                $fetch_name = mysqli_fetch_object($query1);
                                if(mysqli_num_rows($query1)>0 )
                                {
                                echo $fetch_name->fullname; 
                              }
                              else{
                                echo "Not assigned";
                              }
                        ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Renew Date: </label>
                             <?php echo date('d-m-y ',strtotime($ftch->date)); ?>                            
                         </div>
                      </div>
                      <?php
                       if($ftch->ins_comp != '')
                       {
                        ?> 
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Insurance No.: </label>
                           <?php
                            echo $ftch->ins_no;
                            ?>               
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Insurance Company: </label>
                           <?php
                            echo $ftch->ins_comp;
                            ?>               
                         </div>
                      </div>
                      <?php } ?> 
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Valid Upto:</label>
                             <?php echo date('d-m-y ',strtotime($ftch->valid_date)); ?>                        
                         </div>
                      </div>
                      <?php
                        if($ftch->attach != '')
                        {
                        ?>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Attached Document:</label>
                        <a href="ve_ins/<?php echo $ftch->attach; ?>" target="_blank"><?php echo $ftch->attach; ?></a>                            
                         </div>
                      </div>
                      <?php } ?>

                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear">Status:</label>
                             <?php 
                             $status = $ftch->appr_status;
                             if($status ==1){
                                echo "Approve";
                            }else if($status == 2){
                               echo "Inprogress"; 
                            }else if($status == 3){
                               echo "Recheck"; 
                            }else if($status == 4){
                               echo "Hold"; 
                            }else if($status == 6){
                               echo "Reject"; 
                            }else{
                                echo "Pending";
                            }
                              ?>                            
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
                                                    // $query_action = mysqli_query($con ,"SELECT x.*,y.message FROM aset_req_to x,aset_req_msg y WHERE x.req_id = '$id' AND x.req_id=y.req_id GROUP BY  x.req_id");

                                                    $query_action = mysqli_query($con ,"SELECT * FROM aset_update_ins_msg  WHERE ins_id = '$a_id' ORDER BY `id` DESC");

                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->app_status == 4){ echo "Hold";
                                                            }else if($fatch->app_status == 6){ echo "Reject";
                                                            }else if($fatch->app_status == 3){ echo "Recheck Request";
                                                            }else if($fatch->app_status == 0 && $fatch->stage_remark ==''){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->approved_by'");
                                                   
                                                          $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                                      <td><?php
                                                      if($fatch->created_on == '0000-00-00 00:00:00'){
                                                         $create = '';
                                                      }else{ 
                                                      echo $create = date('d-m-Y h:i:s', strtotime($fatch->created_on)); }
                                                      ?> 
                                                         </td>
                                                      <td>
                                                         <?php
                                                         echo $fatch->message;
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
                           <input type="button" name="insurance_history"  id="insurance_history" value="Insurance Histoty" class="btn btn-success mr-2"  class="btn btn-success mr-2" style="float: left;" >  
                        </div>
                     </div>
                     <div class="col-lg-12" style="margin-top: 10px;">
                           <div id="ins_history"></div>
                        </div>
                  </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script type="text/javascript">
   $(document).ready(function(){
   
     $("#insurance_history").click(function(){
       var idm = $("#ins_id").val();
       if( idm != '') {
         $.ajax({
           url:"insurance_history.php",
           data:{s_id:idm},
           type:'POST',
           success:function(data) {
             var sd = $.trim(data);
             $("#ins_history").html(sd);
           }
         });
         // $("#asset_history").show();
       }
     });
   
   });
</script>