<?php 
  require_once('../../auth.php'); 
  require_once('../../config.php'); 
  require_once('../../workflownotif.php'); //- notification
  include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
  require_once('../../new_header.php'); //- header
?>
<title>View Project Details: Suryam Group</title>
<?php

  $sessionid=$_SESSION['ERP_SESS_ID'];
 
  $id=$_GET['id'];
  //$menuid=$_GET['menuid']; //- menu id 

  $sql_fetch = mysqli_query($con,"SELECT * FROM `prj_project`  WHERE `id`='$id' ");
  $fetch = $sql_fetch->fetch_object();
  
  $prj_nm = $fetch->pname;
  $project_id = $fetch->id;
  $prj_type = $fetch->ptype;
  $ptype_org = $fetch->ptype_org; 
  $created_by = $fetch->created_by;
  $status = $fetch->status;
  $stage_no = $fetch->stage_no;
  $deptid = getdeptid($con, $created_by); //-department id 

  if($ptype_org!=''){
    $sorg = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE status='1' AND id='$ptype_org' ");
    $ftchorg = $sorg->fetch_object();
    $org_nm = $ftchorg->organisation;  
  }else{
    $org_nm= " ";
  }
  // created by 
  if($created_by=='0'){
    $emp_nm = '';
  }else{
    $get_emp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `status`='1'  AND id ='$created_by' ");
    $ftch_emp = $get_emp->fetch_object();
    $emp_nm = $ftch_emp->fullname;
  }
  $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));
  
?> 
  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h5 class="alert-success p-3">Project Details</h5>
        <div class="list_icon text-right mb-2">
          <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
        </div>
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <legend><h5><b style="color: #148c98; margin-left: 20px;">Details</b></h5></legend>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">              
          <div class="form-group">
            <label for="pono">Project Name: </label>
            <?php echo $prj_nm; ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="req_date">Project ID: </label>
            <?php echo $project_id; ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="pname">Type: </label>
            <?php echo $prj_type;?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="spname">Organization: </label>
            <?php echo $org_nm; ?>
          </div>
        </div>            
      </div>
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">              
          <div class="form-group">
          <label for="sub_work">Created By: </label>
          <?php echo $emp_nm; ?>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
          <div class="form-group">
            <label for="billing">Created On: </label>
            <?php echo $creatn_dt; ?>
          </div>
        </div>
        <?php
        if($fetch->status == 1){
          ?>
          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
            <div class="form-group">
              <label for="billing">Status: </label>
              <?php
                $data = 'Approved';
                $color = 'color:Green';
                echo '<span style="'.$color.'"><b>'.$data.'</b></span>';
              ?>
            </div>
          </div>
          <?php
        }
        ?>          
      </div>
    </div>
    
    <?php
    //- status with
    $histrytable = "prj_project_apvl_histry";
    $history_fornid = "prj_id";
    $maintbl_id = $id; // - main table id
    $histry_apvlid = "apvl_id"; //= history table id apprval id 
    $histry_act_status = 'approve_status'; //= history table status column name
    $histry_remrk = "remark"; //history table
    $stagenocol        = "apvl_stage";
    
    $menulink_url = 'master/manage_project/mngproject.php';
    $menuid = getMenuById($con,$menulink_url);// provide menu id 
    
    //$approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, '', $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $created_by);
    $approver = checkbutton(
        $con, $menuid, $stage_no, $status,
        $project_id, '', $deptid, '',
        $histrytable, $history_fornid, $maintbl_id,
        $histry_apvlid, $histry_act_status,
        $created_by, $stagenocol,
        $ptype_org, '', ''
    );
    $approvers_array = explode(",", $approver);
    //print_r($approvers_array);
    $cntapprvrs = count($approvers_array);
    if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2)) {
      ?>
      <!----approval start---->
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading clearfix p-1 bg-dark">
              <div class="pull-left">
                <div class="nav nav-pills">
                  <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                  <a class="btn btn-primary" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                  <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                </div>
              </div>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body p-1">
              <div class="tab-content p-0">
                <div class="tab-pane fade active in" id="approvel-pills">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="apvl_msg">Approver Reason</label>
                        <textarea class="form-control" name="apvl_msg" id="apvl_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it"></textarea>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                      <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function('approval_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $status;?>','<?php echo $menuid;?>','<?php echo $created_by ;?>')">
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade" id="recheck-pills">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="reck_msg">Recheck Reason</label>
                        <textarea class="form-control" name="reck_msg" id="reck_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                      <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function2('recheck_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $status;?>','<?php echo $menuid;?>','<?php echo $created_by ;?>')">
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade" id="reject-pills">
                  <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                      <div class="form-group">
                        <label for="cancel_msg">Reject Reason</label>
                        <textarea class="form-control" name="cancel_msg" id="cancel_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Reject it"></textarea>
                      </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                      <input type="submit" value="Submit" id="submit" name="submit" class="btn btn-success mr-2 mt-4" onclick="actionbtn_function1('reject_btn','<?php echo $id;?>','<?php echo $stage_no;?>','<?php echo $status;?>','<?php echo $menuid;?>','<?php echo $created_by ;?>')">
                    </div>
                  </div>
                </div>
                <strong style="color:red;" class="reqaprvlmsgmsg"></strong>
              </div>
            </div>
            <!-- /.panel-body -->
          </div>
        </div>
      </div>
      <!----approval end---->
      <?php
    }
    ?>
    <!--action history start--->
    <?php 
    $resultapp = mysqli_query($con,"SELECT x.*,y.fullname from `prj_project_apvl_histry` x LEFT JOIN `mstr_emp` y ON x.apvl_id = y.id WHERE x.prj_id='$id' ORDER BY x.id DESC");
    if($resultapp->num_rows > 0){
      ?>
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <div class="panel panel-default">
            <div class="panel-heading bg-dark">
              <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-</h5>
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body scrollable-msg">
              <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                  <thead>
                    <tr class="bg-success">
                      <th style="width: 73px;">Sl.NO</th>
                      <th>Status</th>
                      <th>Action By</th>
                      <th>IP Address</th>
                      <th>Date Time</th>
                      <th>Message</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $a=0;
                    while($ftchappv = mysqli_fetch_object($resultapp)){
                      $a++;
                      $emp_name = $ftchappv->fullname;
                      $remark = $ftchappv->remark;
                      $ip_address = $ftchappv->ip_address;
                      $message_all = $ftchappv->message;
                      ?>
                      <tr>
                        <td><?php echo $a; ?></td>
                        <td><b><i><?php echo $remark; ?></i></b></td>
                        <td><?php echo $emp_name;?></td>
                        <td><?php echo $ip_address;?></td>
                        <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->created_on)); ?></td>
                        <td><?php echo $message_all;?></td>
                      </tr>
                      <?php
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php
    }
    ?>
    <!--action history end --->
  </div>
  <!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
  //-- APPROVE  
  function actionbtn_function(action,main_id,stage_no,status,menuid,creator ){
    //alert(action+','+main_id+','+stage_no+','+status+','+menuid+','+creator);
    if(action =='approval_btn'){
      var apvl_msg = $("#apvl_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var project_id = '<?php echo $project_id;?>';
      if(apvl_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#apvl_msg').css("border","1px solid #ec1313");
        $('#apvl_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'project_approval_ajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,status:status,menuid:menuid,creator:creator,apvl_msg:apvl_msg,prj_nm:prj_nm,project_id:project_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if (responese == 1) {
              swal({
                title: 'Project Details!',
                text: 'Successfully Approved !',
                type: 'success',
                confirmButtonColor: '#27934b',
                confirmButtonText: 'Ok'
              }, function() {
                //window.history.back();
                <?php
                if (isset($_GET['types']) && $_GET['types'] == 'pendings') {
                    echo 'window.location.href="../../approvals/pendingapprovals.php";';
                } else {
                    echo 'window.location.href="mngproject.php";';
                }
                ?>
              });
            }else{
              setTimeout(function() {
                swal({
                  icon: "error",
                  title: "Oops...",
                  text: "Something went wrong!",
                }, function() {
                    location.reload(); // this is your location reload.
                });
              }, 1000);

            }
          }
        })
      }
    }
  }
  //-- Reject
  function actionbtn_function1(action,main_id,stage_no,status,menuid,creator ){
    //alert(action+','+main_id+','+stage_no+','+status+','+menuid+','+creator);
    if(action =='reject_btn'){
      var cancel_msg = $("#cancel_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var project_id = '<?php echo $project_id;?>';
      if(cancel_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#cancel_msg').css("border","1px solid #ec1313");
        $('#cancel_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'project_approval_ajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,status:status,menuid:menuid,creator:creator,cancel_msg:cancel_msg,prj_nm:prj_nm,project_id:project_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if(responese==1){
              swal({
                title: 'Project Details!',
                text: 'Successfully Rejected !',
                type: 'success',
                confirmButtonColor: '#f12525',
                confirmButtonText: 'Ok'
              }, function() {
                //window.history.back();
                <?php
                if (isset($_GET['types']) && $_GET['types'] == 'pendings') {
                    echo 'window.location.href="../../approvals/pendingapprovals.php";';
                } else {
                    echo 'window.location.href="mngproject.php";';
                }
                ?>
              });
            }else{
              setTimeout(function() {
                swal({
                  icon: "error",
                  title: "Oops...",
                  text: "Something went wrong!",
                }, function() {
                    location.reload(); // this is your location reload.
                });
              }, 1000);

            }
          }
        })
      }
    }
  }
  //-- Recheck
  function actionbtn_function2(action,main_id,stage_no,status,menuid,creator ){
    //alert(action+','+main_id+','+stage_no+','+status+','+menuid+','+creator);
    if(action =='recheck_btn'){
      var reck_msg = $("#reck_msg").val();
      var prj_nm = '<?php echo $prj_nm;?>';
      var project_id = '<?php echo $project_id;?>';
      if(reck_msg =='') {
        $(".reqaprvlmsgmsg").html("! Kindly provide your desired instructions or message");
        $(".reqaprvlmsgmsg").delay(4000).fadeOut();
        $('#reck_msg').css("border","1px solid #ec1313");
        $('#reck_msg').focus();
        return false;
      }else{
        $.ajax({
          url:'project_approval_ajax.php',
          data:{action:action,main_id:main_id,stage_no:stage_no,status:status,menuid:menuid,creator:creator,reck_msg:reck_msg,prj_nm:prj_nm,project_id:project_id },
          type:'POST',
          success:function(responese){
            //console.log(responese);
            if(responese==1){
              swal({
                title: 'Project Details!',
                text: 'Successfully Rechecked !',
                type: 'success',
                confirmButtonColor: '#27934b',
                confirmButtonText: 'Ok'
              }, function() {
                //window.history.back();
                <?php
                if (isset($_GET['types']) && $_GET['types'] == 'pendings') {
                    echo 'window.location.href="../../approvals/pendingapprovals.php";';
                } else {
                    echo 'window.location.href="mngproject.php";';
                }
                ?>
              });
            }else{
              setTimeout(function() {
                swal({
                  icon: "error",
                  title: "Oops...",
                  text: "Something went wrong!",
                }, function() {
                    location.reload(); // this is your location reload.
                });
              }, 1000);

            }
          }
        })
      }
    }
  }
</script>
