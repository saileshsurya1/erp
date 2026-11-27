<?php 
require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php');
include_once('../download_right_function.php');
include_once('../approvalmatrixfunction.php'); 


if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $access_id = $_GET['access_id'];
  $menu_link = $_GET['menu_link'];

  
  $menu_lnk = substr($menu_link, strpos($menu_link, "/") + 1);

  $menu_id=getMenuById($con,$menu_link);

  $get_data1 = mysqli_query($con, "SELECT * FROM module_download_access  WHERE id = '$access_id'");
  $all_fetch = mysqli_fetch_object($get_data1);

   $emp_details_sql=mysqli_query($con,"SELECT * FROM hr_employee_service_register WHERE emp_name='$all_fetch->request_by'");
   if(mysqli_num_rows($emp_details_sql)>0){
    $emp_details_res=mysqli_fetch_object($emp_details_sql);
    $dept_id=$emp_details_res->department_id;
   }else{
    $dept_id="";
   }

  $get_data = mysqli_query($con, "SELECT * FROM module_inputter_matrix  WHERE id = '$id'");
  $fetch = mysqli_fetch_object($get_data);
}//exit;

?>
<?php require_once ('../new_header.php'); ?>
<?php 
if(isset($_GET['page']) && isset($_GET['tab'])){
    $page_name=$_GET['page'];
    $tab_name=$_GET['tab'];
    $page="../approvals/pendingapprovals.php";
}else{
    $page=$menu_lnk;
    $tab_name="";
}
?>
<script>
$(document).ready(function() {
  
  $('#audit_Submit').on('click', function(event) {
    var msg = $('#audit_msg').val();
    var aprform = $('#auditformdata');
    if (msg == '') {
        $('#audit_msg').css("border", "2px solid #ec1313");
        $('#audit_msg').focus();
        return false;
    }
    $.ajax({
        url: "ajax_dld_access_status_updt.php",
         //   data: {
         //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
         //   },
        data:aprform.serialize()+"&action=audit",
        type: 'POST',
        success: function(data) {
        //alert(data);
          if (data == 1) {
            swal({
              title: 'Download Right',
              text: 'Successfully Query Added!',
              type: 'success',
              confirmButtonColor: '#27934b'
             },function(){ 
               window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
  });
 
 });
function Rply_Submit(val1) {
    var msg = $('#audit_msg'+val1).val();
    var aprform = $('#audit_reply'+val1);
    //alert(msg);
    if (msg == '') {
        $('#audit_msg'+val1).css("border", "2px solid #ec1313");
        $('#audit_msg'+val1).focus();
        return false;
    }
    $.ajax({
        url: "ajax_dld_access_status_updt.php",
         //   data: {
         //     'msg': msg,'apprdate': apprdate,'foodid' : foodid,'menu_id':menu_id,'action': 'approve'
         //   },
        data:aprform.serialize()+"&action=audit_reply",
        type: 'POST',
        success: function(data) {
        alert(data);
          if (data == 1) {
            swal({
              title: 'Download Right',
              text: 'Successfully Replyed!',
              type: 'success',
              confirmButtonColor: '#27934b'
             },function(){ 
               window.location = "<?php echo $page; ?>";
            });
          }
        }
      });
  }
</script>

</style>
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
              <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                 <!-- <h6 class="fw-bolder m text-center text-danger">* Kindly don't refresh the page while Entering the Details.</h6> -->
              </div>
              <div class="col-lg-2 col-md-2 col-sm-1 col-xs-1">
                 <div class="list_icon text-right mt-1">
                     <!-- <a href="new_index.php"><i class="fa-solid fa-square-left fa-2xl"></i></a> -->
                   </div>
              </div>
           </div>
           <div class="row">
                 <?php if(isset($_GET['page']) && $_GET['page']=='pending_approval'){?>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                   <button onClick='javascript:location.href="<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php"' class="btn btn-warning btn-xs">Back</button>
                 </div>
                 <?php }else{?>
                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right">
                   <button onClick='javascript:location.href="<?php echo $menu_lnk;?>"' class="btn btn-warning btn-xs">Back</button>
                 </div>
                 <?php }?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> 
                   <h5 class="fw-bolder border-bottom">APPROVAL DETAILS:</h5>
                   <form name="form" method="post" class="forms-sample">
                      <div class="form-row mt-1">
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                              <label for="cmpny_nme">Module : </label>
                              <?php
                              $getmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->main_menu_id'");
                              $ftchmod = mysqli_fetch_object($getmod);
                              echo $ftchmod->menu_nme;
                              ?>                         
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Sub-Module </label>
                              <?php
                              $getsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->parent_menu_id'");
                              $ftchsubmod = mysqli_fetch_object($getsubmod);
                              echo $ftchsubmod->menu_nme;
                              ?>                     
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="cmpny_nme">Next Menu : </label>
                              <?php
                              $getsubsubmod = mysqli_query($con, "SELECT * FROM master_menu WHERE status='1' AND id = '$fetch->menu_id'");
                              $ftchsubsubmod = mysqli_fetch_object($getsubsubmod);
                              echo $ftchsubsubmod->menu_nme;
                              ?>                       
                            </div>
                         </div>
                          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_no">Category : </label>
                              <?php
                              $getcat = mysqli_query($con, "SELECT * FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                              if (mysqli_num_rows($getcat) > 0) {
                              $ftchcat = mysqli_fetch_assoc($getcat);
                              $cat = $ftchcat['category'];
                              echo $cat;
                              } else {
                              echo "Not Available";
                              }
                              ?>                      
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="date">Category Type : </label>
                              <?php
                              $getcattpe = mysqli_query($con, "SELECT category_type FROM module_inputter_matrix_details WHERE parent_id = '$fetch->id'");
                              $fetchdept = mysqli_fetch_assoc($getcattpe);
                              $dept = $fetchdept['category_type'];
                              if ($dept == 0) {
                              $getdept = mysqli_query($con, "SELECT dept_name FROM hr_department WHERE id = '$fetch->id'");
                              $ftchcattpe = mysqli_fetch_assoc($getdept);
                              $cattpe = $ftchcattpe['dept_name'];
                              echo $cattpe;
                              } elseif ($dept == 1) {

                              echo "OFFICE";
                              } elseif ($dept == 2) {

                              echo "SITE";
                              } else {
                              echo "Not Available";
                              }
                              ?>                      
                            </div>
                         </div>
                         <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Request By : </label>
                              <?php
                              $getcreator = mysqli_query($con, "SELECT * FROM mstr_emp WHERE id = '$all_fetch->request_by'");
                              // echo "SELECT * FROM mstr_emp WHERE id = '$fetch->created_by'";
                              if (mysqli_num_rows($getcreator) > 0) {
                              $fetch_creator = mysqli_fetch_assoc($getcreator);
                              $crtr = $fetch_creator['fullname'];
                              echo $crtr;
                              } else {
                              echo "Not Available";
                              }
                              ?>                        
                            </div>
                         </div>
                         <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                               <label for="po_date">Status : </label>
                           <?php
                           if($all_fetch->approve_status!=0 && $all_fetch->approve_status!=2 && $all_fetch->approve_status!=5 && $all_fetch->approve_status!=4){

                           $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id' AND status='1' ORDER BY id DESC LIMIT 0,1");
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;
                           echo "Approved by:" .$egqcr->fullname."(Stage-".$all_fetch->currentapprovalstage.")";
                           }else if($all_fetch->approve_status==5){

                           $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id' AND status='2' ORDER BY id DESC LIMIT 0,1");
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;
                           echo "Canceled by:".$egqcr->fullname."(Stage-".$all_fetch->currentapprovalstage.")";
                           }else if($all_fetch->approve_status==4){

                           $sql_query=mysqli_query($con,"SELECT * FROM master_hold_details WHERE table_id='$access_id' AND status_table='module_download_access' ORDER BY id DESC LIMIT 0,1");
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->hold_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;
                           $stage_no=$all_fetch->currentapprovalstage+1;
                           echo "Hold by:".$egqcr->fullname."(Stage-".$stage_no.")";
                           }else{

                           $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE da_id='$access_id' AND status='1' ORDER BY id DESC LIMIT 0,1");
                           if(mysqli_num_rows($sql_query)>0){
                           $dwnld_fetch=mysqli_fetch_object($sql_query);
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch->action_by";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $message=$dwnld_fetch->message;

                           }else{
                           $message="";
                           }
                           $pend_stage_no=$all_fetch->currentapprovalstage+1;
                           $currentstage=$all_fetch->currentapprovalstage;
                           $status=$all_fetch->approve_status;
                           echo "Pending at:"."Stage-".$pend_stage_no;
                           if($dept_id!=""){
                           $emp_ids = checkbutton($con,$menu_id,$currentstage,$status,"","",$dept_id);

                           if($emp_ids!=0){
                           $emp_array=explode(",", $emp_ids);

                           }else{
                           $emp_array=array();
                           }
                           }else{
                           $emp_ids=0;
                           $emp_array=array();
                           }
                           $count_employee=count($emp_array);
                           echo "(";
                           for($i=0;$i<$count_employee;$i++){
                           $emp_id=$emp_array[$i];
                           $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`='$emp_id'";
                           $efqcr = mysqli_query($con, $eqcr);
                           $egqcr = mysqli_fetch_object($efqcr);
                           $act_by = $egqcr->fullname;
                           $last_emp_cnt=$count_employee-1;
                           if($last_emp_cnt==$i){
                           echo $act_by;
                           }else{
                           echo $act_by." OR ";
                           }
                           }   
                           echo ")";
                           }
                           ?>                        
                            </div>
                         </div>
                         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                               <label for="customer_id">Message : </label>
                              <?php
                              if($all_fetch->currentapprovalstage!=""){
                              echo $all_fetch->access_message;
                              }
                              ?>                           
                            </div>
                         </div>
                      </div>
                   </form>
                </div>
               <?php
               $sessionid =  $_SESSION['ERP_SESS_ID'];

               $emptype =  '';
               $totalstage =  $all_fetch->totalapprovalstage;
               $stage_no =  $all_fetch->currentapprovalstage;
               $currentstage=$all_fetch->currentapprovalstage;
               $nextstage =  $all_fetch->nextapprovalstage;
               $status = $all_fetch->approve_status;
               $access_time = $all_fetch->access_time;
               $access_time_type = $all_fetch->access_time_type;
               $menuid=$menu_id;

               $sql_query=mysqli_query($con,"SELECT * FROM module_download_right_appr WHERE action_by='$sessionid' AND da_id='$access_id' AND (status='1' OR status='2' OR status='4' OR status='6')");
               $fetch_array_sts=array();
               if(mysqli_num_rows($sql_query)>0){
                while($sql_fetch_row=mysqli_fetch_object($sql_query)){
                    $fetch_array_sts[]=$sql_fetch_row->status;
                }
               }
               //print_r($fetch_array_sts);
               if(isset($_GET['tab'])){
                    if($_GET['tab']=='query'){
                        $stl_query="fade active in";
                        $updt_cnt=1;
                    }
                    elseif($_GET['tab']=='intimation' && !in_array(4, $fetch_array_sts)){
                        $stl_intimation="fade active in";
                        $updt_cnt=1;
                    }
                    elseif($_GET['tab']=='audit'){
                        $stl_audit="fade active in";
                        $updt_cnt=1;
                    }
                    elseif($_GET['tab']=='object' && !in_array(8, $fetch_array_sts)){
                        $stl_object="fade active in";
                        $updt_cnt=1;
                    }else{
                        $stl_query="fade";
                        $stl_intimation="fade";
                        $stl_audit="fade";
                        $stl_object="fade";
                        $updt_cnt=0;
                    }
                   }else{
                    $stl_query="fade";
                    $stl_intimation="fade";
                    $stl_audit="fade";
                    $stl_object="fade";
                    $updt_cnt=0;
                   }

               

               ?>
               <?php if($updt_cnt==1){?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">

                  <div class="panel-heading clearfix p-1 bg-dark">
                      <div class="pull-left">
                           <div class="nav nav-pills">
                              <?php if($_GET['tab']=='intimation' && !in_array(4, $fetch_array_sts)){?>
                              <a class="btn btn-primary" href="#intimation-pills" role="button" data-toggle="tab" aria-expanded="false">Intimation</a>
                              <?php }elseif($_GET['tab']=='query'){?>
                              <a class="btn btn-primary act2" href="#query-pills" role="button" data-toggle="tab" aria-expanded="false">Query</a>
                              <?php }elseif($_GET['tab']=='audit'){?>
                              <a class="btn btn-primary" href="#audit-pills" role="button" data-toggle="tab" aria-expanded="false">Audit</a>
                              <?php }elseif($_GET['tab']=='object'){?>
                              <a class="btn btn-primary" href="#objecter-pills" role="button" data-toggle="tab" aria-expanded="false">Object</a>
                              <?php }?>
                           </div>
                     </div>
                      <div class="panel-title pull-right p-0">
                        <div class="list_icon text-right">
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                             <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                      </div>
                  </div>
                  <!-- /.panel-heading -->

                  <div class="panel-body p-1">
                     <div class="tab-content p-0">
                        <?php if($_GET['tab']=='intimation' && !in_array(4, $fetch_array_sts)){?>
                        <div class="tab-pane <?php echo $stl_intimation;?>" id="intimation-pills">
                           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="intimationformdata">
                           <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf"><h5 class="fw-bolder m-0">Intimation Message</h5></label>
                                    <textarea class="form-control" name="intimation_msg" id="intimation_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="hidden" name="f_id" value="<?= $access_id; ?>" id="f_id">
                                 <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                 <input type="hidden" name="custage" value="<?= $all_fetch->currentapprovalstage; ?>" id="custage">
                                 <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                 <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                 <input type="hidden" name="access_time" value="<?= $access_time ?>" id="access_time">
                                 <input type="hidden" name="access_time_type" value="<?= $access_time_type ?>" id="access_time_type">
                                 <button type="button" name="intimation_Submit" id="intimation_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4" >SUBMIT</button>
                              </div>
                           </div>
                           </form>
                        </div>
                        <?php }else if($_GET['tab']=='audit'){?>
                        <div class="tab-pane <?php echo $stl_audit;?>" id="audit-pills">
                           <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" id="auditformdata">
                           <div class="row">
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                  <div class="form-group">
                                     <label>Employee Name</label>
                                     <select class="form-control select2" multiple="multiple" id="emp_id1" name="emp_id1[]">
                                          <option value="">---Select---</option>
                                          <?php
                                          $eq = "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC";
                                          $efq = mysqli_query($con, $eq);
                                          while ($egq = mysqli_fetch_object($efq)) {
                                          ?>
                                          <option value="<?php echo $egq->id;?>"><?php echo $egq->fullname;?></option>
                                          <?php } ?>
                                     </select>
                                  </div>
                              </div>
                              <script>
                                  $('#emp_id1').select2();
                              </script>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                 <div class="form-group">
                                    <label for="cancel_rf">Audit Message</label>
                                    <textarea class="form-control" name="audit_msg" id="audit_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                 </div>
                              </div>
                               <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                 <input type="hidden" name="f_id" value="<?= $access_id; ?>" id="f_id">
                                 <input type="hidden" name="menu_id" value="<?= $menuid; ?>" id="menu_id">
                                 <input type="hidden" name="custage" value="<?= $all_fetch->currentapprovalstage; ?>" id="custage">
                                 <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                 <input type="hidden" name="creator" value="<?= $all_fetch->request_by; ?>" id="creator">
                                 <button type="button" name="audit_Submit" id="audit_Submit" value="SUBMIT" class="btn btn-success mr-2 mt-4" >SUBMIT</button>
                              </div>
                           </div>
                           </form>
                        </div>
                        <?php }else{?>
                        <?php }?>
                     </div>
                  </div>
                  <!-- /.panel-body -->
               </div>
              </div>
              <?php }?>
              <?php if($tab_name=="audit" && $sessionid!=$all_fetch->request_by){
                //echo "SELECT * FROM master_query_details WHERE table_id='$access_id' AND menuid='$menuid' AND (query_by='$sessionid' OR query_to='$sessionid')";
              $sql_audit_q=mysqli_query($con,"SELECT * FROM master_audit_details WHERE table_id='$access_id' AND menuid='$menuid' AND (audit_by='$sessionid' OR audit_to='$sessionid')");
              if(mysqli_num_rows($sql_audit_q)>0){
              ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Query Details:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Date</th>
                                       <th>Audit By</th>
                                       <th>Audit To</th>
                                       <th>View</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 

                                    
                                    $sl=0;
                                    while($dwnld_fetch_q=mysqli_fetch_object($sql_audit_q)){

                                    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch_q->audit_by";
                                    $efqcr = mysqli_query($con, $eqcr);
                                    $egqcr = mysqli_fetch_object($efqcr);

                                    $eqcr2 = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch_q->audit_to";
                                    $efqcr2 = mysqli_query($con, $eqcr2);
                                    $egqcr2 = mysqli_fetch_object($efqcr2);

                                   
                                    ?>
                                    <tr>
                                       <td><?php echo ++$sl;?></td>
                                       <td><?php echo $dwnld_fetch_q->audit_date;?></td>
                                       <td><?php echo $egqcr->fullname;?></td>
                                       <td><?php echo $egqcr2->fullname;?></td>
                                       <td><button type="button" name="view" id="view<?php echo $dwnld_fetch_q->id;?>" class="btn btn-success btn-xs">View</button></td>
                                    </tr>
                                    <script>

                                    // This Script is Dynamic Hide/Show for "Message Box" Table.

                                    $(document).ready(function(){

                                    $("#cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>").hide();
                                    $("#cmc_showreply<?php echo $dwnld_fetch_q->id;?>").hide();

                                    $("#view<?php echo $dwnld_fetch_q->id;?>").click(function(){

                                    $("#cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>").slideToggle();

                                    });
                                    });

                                    </script>
                                    <tr>
                                        <td colspan="6">
                                        <table class="table table-striped" id="cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>"style="border: 3px double darkred;">
                                        <tr>
                                        <th>SL.NO</th>
                                        <th>DATE</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Message Type</th>
                                        <th>message</th>
                                        </tr>
                                        <?php 
                                        $q_id=$dwnld_fetch_q->id;
                                        $sql1="SELECT * FROM master_audit_conversation WHERE audit_id='$q_id'";
                                        $res1=mysqli_query($con,$sql1);
                                        $sl1=0;
                                        while($row1=mysqli_fetch_object($res1)){

                                            $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=$row1->audit_by";
                                            $efqcr1 = mysqli_query($con, $eqcr1);
                                            $egqcr1 = mysqli_fetch_object($efqcr1);


                                            $eqcr2 = "SELECT * FROM `mstr_emp` WHERE `id`=$row1->audit_to";
                                            $efqcr2 = mysqli_query($con, $eqcr2);
                                            $egqcr2 = mysqli_fetch_object($efqcr2);
                                        ?>
                                        <tr>
                                        <td><?php echo ++$sl1;?></td>
                                        <td><?php echo $row1->entry_date;?></td>
                                        <td><?php echo $egqcr1->fullname;?></td>
                                        <td><?php echo $egqcr2->fullname;?></td>
                                        <td><?php if($sessionid==$row1->audit_by && $row1->message_type==1){echo "Audit Send";}elseif($sessionid==$row1->audit_to && $row1->message_type==1){echo "Audit Recieve";}else{echo "Replyed";}?></td>
                                        <td><?php echo $row1->message;?></td>
                                        </tr>
                                        <?php }?>
                                        <?php if(($dwnld_fetch_q->status==0 && $dwnld_fetch_q->audit_to==$sessionid) || ($dwnld_fetch_q->status==1 && $dwnld_fetch_q->audit_by==$sessionid)){?>
                                        <tr>
                                            <td colspan="6">
                                                <button type="button" name="rply" id="rply<?php echo $dwnld_fetch_q->id;?>" class="btn btn-success btn-xs">Reply</button>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        <script>

                                        $(document).ready(function(){

                                        $("#rply<?php echo $dwnld_fetch_q->id;?>").click(function(){

                                        $("#cmc_showreply<?php echo $dwnld_fetch_q->id;?>").slideToggle();

                                        });
                                        });


                                        </script>
                                        <tr>
                                            <td colspan="6" id="cmc_showreply<?php echo $dwnld_fetch_q->id;?>">
                                            <form method="POST" name="audit_reply<?php echo $q_id;?>" id="audit_reply<?php echo $q_id;?>">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                    <label for="msg">Massage</label>
                                                    <textarea name="audit_msg<?php echo $q_id;?>" id="audit_msg<?php echo $q_id;?>" class="form-control"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                    <button type="button" name="rply_submit<?php echo $q_id;?>" id="rply_submit<?php echo $q_id;?>" value="Reply" onclick="Rply_Submit('<?php echo $q_id;?>')" class="btn btn-success mr-2 mt-4" >Reply</button>
                                                    <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id2">
                                                    <input type="hidden" name="custage" value="<?= $all_fetch->currentapprovalstage; ?>" id="custage">
                                                    <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                                    <?php if( $dwnld_fetch_q->status==1 && $sessionid==$dwnld_fetch_q->audit_by){?>
                                                    <input type="hidden" name="reply_to" value="<?= $dwnld_fetch_q->audit_to ?>" id="reply_to">
                                                    <?php }else{?>
                                                    <input type="hidden" name="reply_to" value="<?= $dwnld_fetch_q->audit_by ?>" id="reply_to">
                                                    <?php }?>
                                                    <input type="hidden" name="audit_id" value="<?php echo $dwnld_fetch_q->id;?>" id="audit_id">
                                                    <input type="hidden" name="sl_id" value="<?php echo $q_id;?>" id="sl_id">
                                                    </div>
                                                </div>
                                            </form>
                                            </td>
                                        </tr>
                                        
                                        </table>
                                        </td>
                                    </tr>
                                    <?php }?>
                                   
                                 </tbody>
                            
                              </table>
                           </div>
                        </div>
                        
                   </div>
               </div>
              </div>
              <?php }}else{
              $sql_audit_q=mysqli_query($con,"SELECT * FROM master_audit_details WHERE table_id='$access_id' AND menuid='$menuid' AND (audit_by='$sessionid' OR audit_to='$sessionid')");
              if(mysqli_num_rows($sql_audit_q)>0){
              ?>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
               <div class="panel panel-default">
                   <div class="panel-heading bg-dark">
                      <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Audit Details:</h5>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="table-responsive">
                              <table class="table table-striped table-bordered table-hover">
                                 <thead>
                                    <tr class="bg-success">
                                       <th style="width: 73px;">Sl.NO</th>
                                       <th>Date</th>
                                       <th>Audit By</th>
                                       <th>Audit To</th>
                                       <th>View</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    <?php 

                                    
                                    $sl=0;
                                    while($dwnld_fetch_q=mysqli_fetch_object($sql_audit_q)){
                                    $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch_q->audit_by";
                                    $efqcr = mysqli_query($con, $eqcr);
                                    $egqcr = mysqli_fetch_object($efqcr);

                                    $eqcr2 = "SELECT * FROM `mstr_emp` WHERE `id`=$dwnld_fetch_q->audit_to";
                                    $efqcr2 = mysqli_query($con, $eqcr2);
                                    $egqcr2 = mysqli_fetch_object($efqcr2);

                                   
                                    ?>
                                    <tr>
                                       <td><?php echo ++$sl;?></td>
                                       <td><?php echo $dwnld_fetch_q->audit_date;?></td>
                                       <td><?php echo $egqcr->fullname;?></td>
                                       <td><?php echo $egqcr2->fullname;?></td>
                                       <td><button type="button" name="view" id="view<?php echo $dwnld_fetch_q->id;?>" class="btn btn-success btn-xs">View</button></td>
                                    </tr>
                                    <script>

                                    // This Script is Dynamic Hide/Show for "Message Box" Table.

                                    $(document).ready(function(){

                                    $("#cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>").hide();
                                    $("#cmc_showreply<?php echo $dwnld_fetch_q->id;?>").hide();

                                    $("#view<?php echo $dwnld_fetch_q->id;?>").click(function(){

                                    $("#cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>").slideToggle();

                                    });
                                    });


                                    </script>
                                    <tr>
                                        <td colspan="6">
                                        <table class="table table-striped" id="cmc_showdetaili<?php echo $dwnld_fetch_q->id;?>"style="border: 3px double darkred;">
                                        <tr>
                                        <th>SL.NO</th>
                                        <th>DATE</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Message Type</th>
                                        <th>Message</th>
                                        </tr>
                                        <?php 
                                        $q_id=$dwnld_fetch_q->id;
                                        $sql1="SELECT * FROM master_audit_conversation WHERE audit_id='$q_id'";
                                        $res1=mysqli_query($con,$sql1);
                                        $sl1=0;
                                        while($row1=mysqli_fetch_object($res1)){

                                            $eqcr1 = "SELECT * FROM `mstr_emp` WHERE `id`=$row1->audit_by";
                                            $efqcr1 = mysqli_query($con, $eqcr1);
                                            $egqcr1 = mysqli_fetch_object($efqcr1);


                                            $eqcr2 = "SELECT * FROM `mstr_emp` WHERE `id`=$row1->audit_to";
                                            $efqcr2 = mysqli_query($con, $eqcr2);
                                            $egqcr2 = mysqli_fetch_object($efqcr2);
                                        ?>
                                        <tr>
                                        <td><?php echo ++$sl1;?></td>
                                        <td><?php echo $row1->entry_date;?></td>
                                        <td><?php echo $egqcr1->fullname;?></td>
                                        <td><?php echo $egqcr2->fullname;?></td>
                                        <td><?php if($sessionid==$row1->audit_by && $row1->message_type==1){echo "Audit Send";}elseif($sessionid==$row1->audit_to && $row1->message_type==1){echo "Audit Recieve";}else{echo "Replyed";}?></td>
                                        <td><?php echo $row1->message;?></td>
                                        </tr>
                                        <?php }?>
                                        <?php if(($dwnld_fetch_q->status==0 && $dwnld_fetch_q->audit_to==$sessionid) || ($dwnld_fetch_q->status==1 && $dwnld_fetch_q->audit_by==$sessionid)){?>
                                        <tr>
                                            <td colspan="6">
                                                <button type="button" name="rply" id="rply<?php echo $dwnld_fetch_q->id;?>" class="btn btn-success btn-xs">Reply</button>
                                            </td>
                                        </tr>
                                        <?php }?>
                                        <script>
                                        

                                    // This Script is Dynamic Hide/Show for "Message Box" Table.

                                    $(document).ready(function(){

                                    $("#rply<?php echo $dwnld_fetch_q->id;?>").click(function(){

                                    $("#cmc_showreply<?php echo $dwnld_fetch_q->id;?>").slideToggle();

                                    });
                                    });


                                    </script>
                                        <tr>
                                            <td colspan="6" id="cmc_showreply<?php echo $dwnld_fetch_q->id;?>">
                                            <form method="POST" name="audit_reply<?php echo $q_id;?>" id="audit_reply<?php echo $q_id;?>">
                                                <div class="col-lg-8">
                                                    <div class="form-group">
                                                    <label for="msg">Massage</label>
                                                    <textarea name="audit_msg<?php echo $q_id;?>" id="audit_msg<?php echo $q_id;?>" class="form-control"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                    <button type="button" name="rply_submit<?php echo $q_id;?>" id="rply_submit<?php echo $q_id;?>" value="Reply" onclick="Rply_Submit('<?php echo $q_id;?>')" class="btn btn-success mr-2 mt-4" >Reply</button>
                                                    <input type="hidden" name="f_id" value="<?= $_GET['access_id']; ?>" id="f_id">
                                                    <input type="hidden" name="menu_id" value="<?= $menu_id; ?>" id="menu_id2">
                                                    <input type="hidden" name="custage" value="<?= $all_fetch->currentapprovalstage; ?>" id="custage">
                                                    <input type="hidden" name="status" value="<?= $all_fetch->approve_status; ?>" id="status">
                                                    <?php if( $dwnld_fetch_q->status==1 && $sessionid==$dwnld_fetch_q->audit_by){?>
                                                    <input type="hidden" name="reply_to" value="<?= $dwnld_fetch_q->audit_to ?>" id="reply_to">
                                                    <?php }else{?>
                                                    <input type="hidden" name="reply_to" value="<?= $dwnld_fetch_q->audit_by ?>" id="reply_to">
                                                    <?php }?>
                                                    <input type="hidden" name="audit_id" value="<?php echo $dwnld_fetch_q->id;?>" id="audit_id">
                                                    <input type="hidden" name="sl_id" value="<?php echo $q_id;?>" id="sl_id">
                                                    </div>
                                                </div>
                                            </form>
                                            </td>
                                        </tr>
                                        
                                        </table>
                                        </td>
                                    </tr>
                                    <?php }?>
                                   
                                 </tbody>
                            
                              </table>
                           </div>
                        </div>
                        
                   </div>
               </div>
              </div>
                
              <?php }}?>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

  <!--  <div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
     <div class="modal-dialog">
       <div class="modal-content">              
         <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
           <img src="" class="imagepreview" style="width: 100%;" >
         </div>
       </div>
     </div>
   </div> -->
  
<script>
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   });

// modalimages js
// $(function() {
//       $('.pop').on('click', function() {
//          $('.imagepreview').attr('src', $(this).find('img').attr('src'));
//          $('#imagemodal').modal('show');   
//       });      
// });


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


