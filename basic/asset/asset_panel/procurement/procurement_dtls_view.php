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
$url = 'asset/asset_panel/procurement/procurement_list.php';
$menuid = getMenuById($con,$url);// provide menu id   
$id=$_GET['id'];
/*
$query = mysqli_query($con,"SELECT x.*,y.fullname, z.pname,a.spname  FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id");
$ftch = mysqli_fetch_object($query);
*/
$query = mysqli_query($con,"SELECT x.*,y.fullname,y.id,z.pname,a.spname  FROM aset_pr x, mstr_emp y, prj_project z,prj_subproject a WHERE x.id = '$id' AND x.req_by = y.id AND x.project = z.id AND x.sub_prj = a.id");
$ftch = mysqli_fetch_object($query);
$fetch_id = $ftch->id;
$req_by = getemployeedetails($con,$fetch_id);

$status = $ftch->status;
$pr_no  =$ftch->aset_pr_no;
?>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <h4 class="alert-success p-3 fw-bolder text-center">Procurement Request Details
                     <span class="float-right list_icon mt-1">
                         <a href="procurement_list.php" onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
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
                            <input type="hidden" name="hid_no" id="hid_no" value="<?php echo $ftch->req_by;?>">
                            <label for="arrear">Asset PR No:</label>
                             <?php echo $ftch->aset_pr_no; ?>                          
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="arrear_cal">Date:</label>
                              <?php echo $date = date('d-m-Y',strtotime($ftch->created_on)); ?> 

                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Requested By:</label>
                             <?php echo $ftch->fullname; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Project:</label>
                             <?php echo $ftch->pname; ?>                       
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="creator">Sub Project:</label>
                             <?php echo $ftch->spname; ?>                       
                         </div>
                      </div>
                       <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Location:</label>
                           <?php echo $ftch->godown; ?>               
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Purpose:</label>
                        <?php echo $ftch->purpose ; ?>                           
                         </div>
                      </div>
                      <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                         <div class="form-group">
                            <label for="date">Message:</label>
                        <?php 
                        $qry=mysqli_query($con,"SELECT x.id,y.pr_id,y.message FROM aset_pr x,aset_pr_req_to y WHERE x.id=y.pr_id AND y.pr_id='$id' GROUP BY y.pr_id");
                        $fetch=mysqli_fetch_object($qry);
                        echo $fetch->message ; ?>                           
                         </div>
                      </div>
                  </div>
                  <h5 class="fw-bolder border-bottom">Required For:</h5>
                  <div class="row">
                      <div class="col-lg-12">
                        <table class="table table-striped">
                          <thead> 
                            <tr> 
                              <th>Slno</th>
                              <th> Required For</th>
                              <th>Department</th>
                            </tr> 
                          </thead>
                          <tbody>
                            <?php
                            //   $query1 = mysqli_query($con,"SELECT x.*,y.fullname,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND  x.req_for = y.id AND x.dept = z.id");
                            $query1 = mysqli_query($con,"SELECT x.*,y.fullname,y.id,y.designation,z.dept_name FROM aset_pr_to x, mstr_emp y, hr_department z WHERE x.last_id = '$id' AND  x.req_for = y.id AND x.dept = z.id");
                              $i=1;
                              while ($ftch_req = mysqli_fetch_object($query1)) {
                                $fetch_id = $ftch_req->id;
                                $required_for = getemployeedetails($con,$fetch_id);
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td> <?php echo $required_for; ?></td>
                              <td><?php echo $ftch_req->dept_name; ?></td>
                            </tr>
                            <?php $i++; } ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <h5 class="fw-bolder border-bottom">Asset Details:</h5>
                    <div class="row">
                      <div class="col-lg-12">
                        <table class="table table-striped">
                          <thead> 
                            <tr> 
                              <th>Slno</th>
                              <th> Name</th>
                              <th>UOM</th>
                              <th>QTY</th>
                              <th>Rate</th>
                              <th>LPP</th>
                              <th>Specification</th>
                            </tr> 
                          </thead>
                          <tbody>
                            <?php
                              // $query1 = mysqli_query($con,"SELECT x.*,y.name 
                              //                               FROM aset_pr_detail as x
                              //                               LEFT JOIN aset_item_creation as y on x.aset_name = y.prj_matid
                              //                               WHERE x.last_id = '$id' GROUP BY x.id");
                             $query1 = mysqli_query($con,"SELECT x.*,y.name,z.pr_id,z.amount FROM aset_pr_detail as x LEFT JOIN aset_item_creation as y on x.aset_name = y.id LEFT JOIN aset_pr_req_to as z on x.last_id=z.pr_id WHERE z.pr_id = '$id' GROUP BY x.id");
                              $i=1;
                              while ($ftch_dtl = mysqli_fetch_object($query1)) {
                            ?>
                            <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $ftch_dtl->name; ?></td>
                              <td><?php echo $ftch_dtl->uom; ?></td>
                              <td ><?php echo $ftch_dtl->qty; ?></td>
                              <td ><?php echo $ftch_dtl->rate; ?></td>
                              <td><?php echo $ftch_dtl->lpp_amount; ?></td>
                              <td><?php echo $ftch_dtl->description; ?></td>
                            </tr>
                            <?php $i++; } ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <?php
                    $query1 = mysqli_query($con,"SELECT * FROM aset_pr_comment WHERE last_id = '$id'");
                    if(mysqli_num_rows($query1) > 0) {
                  ?>
                <h5 class="fw-bolder border-bottom">Message:</h5>
                <div class="row">
                  <div class="col-lg-12">
                    <table class="table table-striped">
                      <thead> 
                        <tr> 
                          <th>Slno</th>
                          <th> message</th>
                          <th>Updated By</th>
                          <th>Approved Date & Time</th>  
                        </tr> 
                      </thead>
                      <tbody>
                        <?php
                          $i=1;
                          while ($ftch_msg = mysqli_fetch_object($query1)) {
                        ?>
                        <tr>
                          <td><?php echo $i; ?></td>
                          <td><?php echo $ftch_msg->message; ?></td>
                            <?php if($ftch_msg->message_by =='0') {
                              $query2 = mysqli_query($con,"SELECT x.*,y.* , z.fullname,z.designation FROM aset_pr x,aset_pr_comment y, mstr_emp z WHERE x.id='$id' AND x.id = y.last_id AND x.req_by = z.id");
                              $ftch_msg_data = mysqli_fetch_object($query2);
                            ?>
                          <td><?php echo $ftch_msg_data->fullname."(".$ftch_msg_data->designation.")"; ?></td>
                          <?php } else { 
                       
                            $query2 = mysqli_query($con,"SELECT y.* , z.fullname,z.designation FROM aset_pr_comment y, mstr_emp z WHERE y.id='".$ftch_msg->id."'AND y.message_by = z.id");
                            while ($ftch_msg_data = mysqli_fetch_object($query2)) {
                          ?>
                          <td><?php echo $ftch_msg_data->fullname."(".$ftch_msg_data->designation.")"; ?></td>
                            <?php } } ?>
                          <td><?php echo $ftch_msg->created_on; ?></td>
                        </tr>
                        <?php $i++; } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
             <?php } ?>
             <?php
                $puy = "SELECT x.id,x.req_to,x.pr_id,x.amount,x.total_lpp_amount, y.fullname,y.designation  FROM aset_pr_req_to x, mstr_emp y WHERE x.req_to = y.id AND x.pr_id = '$id' AND y.fullname != 'Others' ORDER BY x.id DESC LIMIT 1";
                $puyconn=mysqli_query($con,$puy);
                $i=1;
                $ftch_req_rate = mysqli_fetch_object($puyconn);
                if ($ftch_req_rate->amount != null) {
              ?>
          <h5><b>Total Cost:</b></h5>
          <div class="row">
              <div class="col-lg-12">
                <table class="table table-striped">
                  <thead> 
                    <tr> 
                      <th>Slno</th>
                      <th>Amount</th>
                      <th>LPP Amount</th>
                    </tr> 
                  </thead>
                  <tbody>
                    <tr>
                      <td><?php echo $i; ?></td>
                      <td><?php echo $ftch_req_rate->amount;?></td>
                      <td><?php echo $ftch_req_rate->total_lpp_amount;?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <?php }?>
       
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
                                                    $query_action = mysqli_query($con ,"SELECT * FROM  aset_pr_req_to WHERE pr_id = '$id' ORDER BY `id` DESC");
                                                    $i=1;
                                                     while($fatch=mysqli_fetch_object($query_action)){
                                               
                                                     ?>
                                                   <tr>
                                                      <td><?php echo $i;?></td>
                                                      <td class="text-warning2 fw-bolder"><?php
                                                       if($fatch->status == 4){ echo "Hold";
                                                            }else if($fatch->status == 6){ echo "Reject";
                                                            }else if($fatch->status == 3){ echo "Recheck Request";
                                                         }else if($fatch->status == 0){ echo " Raised";
                                                            } 
                                                      echo $fatch->stage_remark;?>
                                                      </td>
                                                      <td>
                                                         <?php
                                                         /*
                                                         $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fatch->req_to'");
                                                         $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;
                                                         */
                                        $empdtlsm = getAllemployeedetails($con,$fatch->req_to);
                                        echo $empdtlsm;
                                                          ?>
                                                          </td>
                                                      <td><?php echo $date = date('d-m-Y H:i:s',strtotime($fatch->time));;?> 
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
                 <div class="row">
                    <div class="col-lg-12">
                       <input type="button" name="history" id="history" value="Procurement Request History" class="btn btn-success mb-1 mr-2" style="float:left;">
                    </div>
                 </div>
                 <div class="row">
                    <div id='procurement_history'></div>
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
           $.ajax({
               url: "histry_procurement.php",
               data: { s_d: asset_name },
               type: 'POST',
               success: function(data) { 
                   var sd = $.trim(data);
                   $('#procurement_history').html(sd);
               }
           });
       });
   }); 
</script>