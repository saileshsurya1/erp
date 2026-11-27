<?php
   require_once('../../auth.php');
   require_once('../../config.php');
   require_once '../../new_header.php';
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
?>

<?php
   $ip_address = $_SERVER['REMOTE_ADDR'];
   $id=$_GET['id'];
   $query = mysqli_query($con,"SELECT * FROM `po_replan_amount`  WHERE id=$id ORDER BY id DESC LIMIT 1");
   $fetch = mysqli_fetch_object($query);

   if (isset($_POST['apprrepo'])) {
      $reqaprvlmsg =$_POST['reqaprvlmsg'];
      $stat_msg_by = $_SESSION['ERP_SESS_ID'];
      $stageno = $fetch->approval_stage;
      $status = $fetch->approval_status;
      $created_on = date('Y-m-d H:i:s');
      $menuid = $_POST['menuid'];
      $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
      $getapproval=mysqli_fetch_object($approval_sqry);
      $parent_id = $getapproval->id;
      $financial_status = $getapproval->financial_status;
      $cash_range = $getapproval->cash_range_req;

      if($financial_status == '0'){
         $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");
         $stage_count = mysqli_num_rows($approval_sqrydtls);
         $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);
      }
      else if($financial_status == '1' && $cash_range == '1')
      {
         $amount_fatch = mysqli_query($con,"SELECT * FROM fin_all_pay_request WHERE `id`='$allpayreqid'");

         $amount_data = $getapproval=mysqli_fetch_object($amount_fatch);

         $request_amount = $amount_data->payreq_amt;

         $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stageno' ORDER BY stage_no ASC LIMIT 1");

         $stage_count = mysqli_num_rows($approval_sqrydtls);

         $getapproval_emp=mysqli_fetch_object($approval_sqrydtls);

      }

      $newstage = $getapproval_emp->stage_no;

      $remarksdetails = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '".$newstage."'");

      $stageremarks=mysqli_fetch_object($remarksdetails);

      $stage_remarks = $stageremarks->remarks;

      if ($stage_count == '0') {
         $updstat = mysqli_query($con, "UPDATE `po_replan_amount` SET `approval_stage` = '$stage_count',`approval_status`='1',`approve_by` = '$stat_msg_by' WHERE `id`='$id'");

         $sql = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$id', '$stat_msg_by', '1', '$stage_count', '$stage_remarks', '$reqaprvlmsg', '$ip_address', '$created_on', '1')";
         $updpohstry = mysqli_query($con,$sql);

         $ftchpo = mysqli_fetch_object(mysqli_query($con, "SELECT `quote_no` FROM `prj_po_order` WHERE `po_no`='$fetch->po_no'"));
         if($fetch->lc_amnt != '0.00'){$lc_type = 'Yes';}else {$lc_type = 'No';}
         $up_fnl_po = mysqli_query($con, "UPDATE `pur_po_terms` SET `lc` = '$lc_type',`lc_amnt` = '$fetch->lc_amnt',`lc_days`='$fetch->lc_days',`chque_amnt` = '$fetch->chque_amnt',`chque_days` = '$fetch->chque_days',`crdt_amnt` = '$fetch->crdt_amnt',`crdt_days` = '$fetch->crdt_days',`advnc_amt` = '$fetch->advnc_amt',`intrm_amt` = '$fetch->intrm_amt',`final_amt` = '$fetch->final_amt' WHERE `quotn_id`='$ftchpo->quote_no'");

      }else{
         $updstat = mysqli_query($con, "UPDATE `po_replan_amount` SET  `approval_stage` = '".$newstage."', `approval_status`='2',`approve_by` = '$stat_msg_by' WHERE `id`='$id'");

         $sql = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$id', '$stat_msg_by', '2', '$newstage', '$stage_remarks', '$reqaprvlmsg', '$ip_address', '$created_on', '1')";
         $updpohstry = mysqli_query($con,$sql);

      }
     //workflow notification.......
      if($updstat){
         $vendordetails = mysqli_query($con, "SELECT * FROM `po_replan_amount` WHERE `id` = '".$id."'");

         $final_req = mysqli_fetch_object($vendordetails);
         if($final_req->approval_status == 1){

               /*********** *//////////////

             $sessionid = $_SESSION['ERP_SESS_ID'];
             $approval_date = date("Y-m-d H:i:s");
             $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
             $efqcr = mysqli_query($con, $eqcr);
             $egqcr = mysqli_fetch_object($efqcr);
             $created_by = $egqcr->fullname;
             $employeeid = $final_req->created_by;
             $last_id = $final_req->id;
             $notificationmsg = "Replan PO(".$fetch->po_no.") amount Approved By ".$_SESSION['ERP_SESS_FULLNAME'];

             saveNotice($con, $last_id,"PO Replan", '', "purchase/panel/po_amount_list.php", '', $notificationmsg, $employeeid, $sessionid, $approval_date);

               /*******************/////////////
         }elseif($final_req->approval_status == 2){
             $vendordetails = mysqli_query($con, "SELECT * FROM `po_replan_amount` WHERE `id` = '".$id."'");

             $final_req = mysqli_fetch_object($vendordetails);
             $last_ins_id = $final_req->id;
             $created_on = date('Y-m-d H:i:s');
             $sessionid = $_SESSION['ERP_SESS_ID'];
             $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
             $fetch = mysqli_fetch_object($qry);
             $created_by = $fetch->fullname;
             $deptid = getdeptid($con, $sessionid);
             $apprvrqry = mysqli_fetch_object(mysqli_query($con, "SELECT `created_by` FROM `po_replan_amount` WHERE `id` = '$last_ins_id'"));
             $reciever = getapprover($con, $menuid, $final_req->approval_stage, $final_req->approval_status, '', '', $deptid, '',$sessionid);
             $notificationmsg = "New Replan PO(".$fetch->po_no.") amount is Approved  by :  " . $created_by . " and is pending for Next stage approval from your side";
             //notification msg
             saveNotice($con, $last_ins_id,"PO Replan", '', "purchase/panel/po_replan_approval.php", '', $notificationmsg, $reciever, $sessionid, $created_on);
         }
      }
      if(isset($_GET['page'])){
         echo "<script>window.location.href='pendingapprovals.php';</script>";
      }else {
         echo "<script>window.location.href='po_amount_list.php';</script>";
      }

   }

   if (isset($_POST['rejectrepo'])) {
      $reqaprvlmsg =$_POST['reqaprvlmsg'];
      $stageno = $fetch->approval_stage;
      $status = $fetch->approval_status;
      $created_on = date('Y-m-d H:i:s');
      $menuid = $_POST['menuid'];
      $sessionid = $_SESSION['ERP_SESS_ID'];

      $updstat = mysqli_query($con, "UPDATE `po_replan_amount` SET `approval_status`='6',`approve_by` = '$sessionid' WHERE `id`='$id'");

      $sql = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$id', '$sessionid', '6', '$stageno', 'Rejected', '$reqaprvlmsg', '$ip_address', '$created_on', '1')";
      $updpohstry = mysqli_query($con,$sql);

     $date = date('Y-m-d H:i:s');
     $supplierdetails = mysqli_query($con, "SELECT id,created_by FROM `po_replan_amount` WHERE `id` = '".$id."'");
     $final_req = mysqli_fetch_object($supplierdetails);
     $last_id = $final_req->id;
     $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
     $empdtls = mysqli_fetch_object($empdetails);
     $created_by = $empdtls->fullname;
     $requestbyid = $final_req->created_by;//created by this person
     $notificationmsg = "Replan PO(".$fetch->po_no.") amount is Rejected by ".$created_by;
     saveNotice($con, $last_id,"Replan PO amount", '', "purchase/panel/po_amount_list.php", '', $notificationmsg, $requestbyid, $sessionid, $date);
      echo "<script>window.location.href='po_amount_list.php';</script>";

   }

   if (isset($_POST['holdrepo'])) {
      $reqaprvlmsg =$_POST['reqaprvlmsg'];
      $stageno = $fetch->approval_stage;
      $status = $fetch->approval_status;
      $created_on = date('Y-m-d H:i:s');
      $menuid = $_POST['menuid'];
      $sessionid = $_SESSION['ERP_SESS_ID'];

      $updstat = mysqli_query($con, "UPDATE `po_replan_amount` SET `approval_status`='4',`approve_by` = '$sessionid' WHERE `id`='$id'");

      $sql = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$id', '$sessionid', '4', '$stageno', 'Hold', '$reqaprvlmsg', '$ip_address', '$created_on', '1')";
      $updpohstry = mysqli_query($con,$sql);

     $date = date('Y-m-d H:i:s');
     $supplierdetails = mysqli_query($con, "SELECT id,created_by FROM `po_replan_amount` WHERE `id` = '".$id."'");
     $final_req = mysqli_fetch_object($supplierdetails);
     $last_id = $final_req->id;
     $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
     $empdtls = mysqli_fetch_object($empdetails);
     $created_by = $empdtls->fullname;
     $requestbyid = $final_req->created_by;//created by this person
     $notificationmsg = "Replan PO(".$fetch->po_no.") amount is Hold by ".$created_by;
     saveNotice($con, $last_id,"Replan PO amount", '', "purchase/panel/po_amount_list.php", '', $notificationmsg, $requestbyid, $sessionid, $date);
      echo "<script>window.location.href='po_amount_list.php';</script>";

   }

   if (isset($_POST['rechkrepo'])) {
      $reqaprvlmsg =$_POST['reqaprvlmsg'];
      $stageno = $fetch->approval_stage;
      $status = $fetch->approval_status;
      $created_on = date('Y-m-d H:i:s');
      $menuid = $_POST['menuid'];
      $sessionid = $_SESSION['ERP_SESS_ID'];

      $updstat = mysqli_query($con, "UPDATE `po_replan_amount` SET `approval_status`='3',`approve_by` = '$sessionid' WHERE `id`='$id'");

      $sql = "INSERT INTO `po_replan_amount_history`(`replan_id`, `raise_prsn`, `approval_status`, `approval_stage`, `stage_remark`, `message`, `ip_address`, `created_on`, `status`) VALUES ('$id', '$sessionid', '3', '$stageno', 'Recheck', '$reqaprvlmsg', '$ip_address', '$created_on', '1')";
      $updpohstry = mysqli_query($con,$sql);

     $date = date('Y-m-d H:i:s');
     $supplierdetails = mysqli_query($con, "SELECT id,created_by FROM `po_replan_amount` WHERE `id` = '".$id."'");
     $final_req = mysqli_fetch_object($supplierdetails);
     $last_id = $final_req->id;
     $empdetails = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='".$sessionid."'");
     $empdtls = mysqli_fetch_object($empdetails);
     $created_by = $empdtls->fullname;
     $requestbyid = $final_req->created_by;//created by this person
     $notificationmsg = "Replan PO(".$fetch->po_no.") amount is Recheck by ".$created_by;
     saveNotice($con, $last_id,"Replan PO amount", '', "purchase/panel/po_amount_list.php", '', $notificationmsg, $requestbyid, $sessionid, $date);
      echo "<script>window.location.href='po_amount_list.php';</script>";

   }
?>
<title>PO Replan Approval View Details: Suryam Group</title>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-3 text-center"> Approval of PO Replan Amount
               <span class="float-right list_icon mt-1">
                  <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class="row">

         <?php
           $created_by = $fetch->created_by;
           $url = 'purchase/panel/po_replan_approval.php';
           $menuid = getMenuById($con,$url);
           $deptid = getdeptid($con,$created_by);
           $stage = $fetch->approval_stage;
           $status = $fetch->approval_status;
           $action_button_show = checkbutton($con,$menuid,$stage,$status,'','',$deptid,'','','','','','',$created_by);
           $empdtls = explode(',',$action_button_show);
           if( $status != '3' && in_array($sessionid, $empdtls)){
         ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                  <div class="panel-heading bg-dark">
                     <h5 class="fw-bolder m-0">PO Replan Approval :</h5>
                  </div>
                  <div class="panel-body">
                     <form method="post">
                        <input type="hidden" name="menuid" value="<?= $menuid; ?>">
                        <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
                           <lable for="message"><b>Message:</b> </lable>
                           <textarea col="70" row="70" class="form-control" name="reqaprvlmsg" placeholder="Add any message here." style="margin-bottom:15px;" required=""></textarea>
                        </div>
                        <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
                           <input type="submit" name="holdrepo" value="Hold" class="btn btn-warning btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;">
                           <input type="submit" name="rejectrepo" value="Reject" class="btn btn-danger btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;">
                           <input type="submit" name="rechkrepo" value="Recheck" class="btn btn-info btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:70px;">
                           <input type="submit" name="apprrepo" value="Approve" class="btn btn-success btn-xs" style="font-weight: bold;float:right;margin-right:15px;margin-top:15px;height:30px;width:90px;">
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         <?php } ?>

         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <?php
                    $poid = mysqli_fetch_object(mysqli_query($con, "SELECT id FROM `prj_po_order` WHERE `po_no` = '$fetch->po_no'"));
                  ?>
                  <a href="#" class="text-primary fw-bolder" data-toggle="modal" data-id="<?= $poid->id ?>" data-target="#poopenmodal" onClick="openpomodal(<?= $poid->id ?>)"><h5 class="fw-bolder m-0">PO(<?= $fetch->po_no ?>) Replan Amount Details:</h5></a>
                  <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
                                 <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                       <div class="modal-header">
                                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                          <h5 class="modal-title"><p style="color: darkred;font-size:25px;">PO Details</p></h5>
                                       </div>
                                       <div class="modal-body">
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
                              <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                           </h4>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse in">
                           <div class="panel-body p-1">

                                 <div class="table-responsive">
                                    <table class="table table-striped table-bordered mb-0">
                                       <thead>
                                          <tr class="bg-success">
                                             <th style="width: 73px;">Sl.NO</th>
                                             <th>LC Amount</th>
                                             <th>LC Days</th>
                                             <th>Cheque Amount</th>
                                             <th>Cheque Days</th>
                                             <th>Credit Amount</th>
                                             <th>Credit Days</th>
                                             <th>Advance Amount</th>
                                             <th>Interim Amount</th>
                                             <th>Final Amount</th>
                                             <th>Total Cash</th>
                                             <th>Created Date</th>
                                             <th>Created By</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php
                                             $get_amount= mysqli_query($con,"SELECT x.*,y.`fullname` FROM `po_replan_amount` x,`mstr_emp` y WHERE `po_no` ='$fetch->po_no' AND x.`created_by`=y.`id` ORDER BY created_on DESC");
                                               $i=1;
                                               while($fetch_replan = mysqli_fetch_object($get_amount)){
                                             ?>
                                            <tr>
                                              <td><?= $i ;?></td>
                                              <td><?= $fetch_replan->lc_amnt ;?></td>
                                              <td><?= $fetch_replan->lc_days ;?></td>
                                              <td><?= $fetch_replan->chque_amnt ;?></td>
                                              <td><?= $fetch_replan->chque_days ;?></td>
                                              <td><?= $fetch_replan->crdt_amnt ;?></td>
                                              <td><?= $fetch_replan->crdt_days ;?></td>
                                              <td><?= $fetch_replan->advnc_amt ;?></td>
                                              <td><?= $fetch_replan->intrm_amt ;?></td>
                                              <td><?= $fetch_replan->final_amt ;?></td>
                                              <td><?= $fetch_replan->crdt_amnt+$fetch_replan->advnc_amt+$fetch_replan->intrm_amt+$fetch_replan->final_amt ;?></td>
                                              <td><?= date("d-m-Y g:i A", strtotime($fetch_replan->created_on)) ;?></td>
                                              <td><?= $fetch_replan->fullname ;?></td>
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
                              <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                           </h4>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in">
                           <div class="panel-body p-1">
                              <div class="table-responsive">
                                 <table class="table table-striped table-bordered mb-0">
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
                                          $query_action = mysqli_query($con , "SELECT * FROM po_replan_amount_history WHERE replan_id = '$id' ORDER BY `id` DESC");
                                             $i=1;
                                             while($fatch=mysqli_fetch_object($query_action)){
                                          ?>
                                       <tr>
                                          <td><?php echo $i;?></td>
                                          <td class="text-warning2 fw-bolder">
                                             <?php
                                                if($fatch->stage_remark == NULL){
                                                   if($fatch->approval_status == 4){ echo "Hold";
                                                   }else if($fatch->approval_status == 0){ echo "Initial";
                                                   }else if($fatch->approval_status == 6){ echo "Reject";
                                                   }else if($fatch->approval_status == 3){ echo "Recheck Request";
                                                   }else if($fatch->approval_status == 2){echo "Approve";
                                                   }else if($fatch->approval_status == 1){echo "Final Approval";
                                                   }else { echo $fatch->massages; }
                                                } else {
                                                   echo $fatch->stage_remark;
                                                }
                                             ?>
                                          </td>
                                          <td><?php  $empdetailsm = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$fatch->raise_prsn'");
                                             $empdtlsm = mysqli_fetch_object($empdetailsm); echo $empdtlsm->fullname;?>   </td>
                                          <td><?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on)); echo $new_date_created_on ?></td>
                                          <td><?php echo $fatch->message;?></td>
                                          <td><?php echo $fatch->ip_address;?></td>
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
   </section>
</div>

<!-- /# page wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<script>
  function openpomodal(poid){
    $.ajax({
          type: 'POST',
          url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
          data: { poid : poid },
          cache: false,
          success: function(html){
            $("#poopenmodal").find(".modal-body").empty();
            $("#poopenmodal").find(".modal-body").append(html);
        }
    });
  }
</script>