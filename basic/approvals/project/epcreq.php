<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include('../conditionsformatrix.php');
  require_once('../../workflownotif.php');//- Notification
  require_once('../../approvalmatrixfunction.php'); //-Dynamic Approval  
?>
<?php 
  $sessionid=$_SESSION['ERP_SESS_ID'];
  $prsnid = $_SESSION['ERP_SESS_ID'];
  $report = $_SESSION['ERP_SESS_FULLNAME'];
  error_reporting(0);
  if(isset($_REUEST['uid'])){ // This one for Approval 

    $uid = $_REQUEST['uid'];
    $apv_id = $_SESSION['ERP_SESS_ID'];
    $approval_date = date('Y-m-d H:i:s');
    $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '1', `approved_by` = $apv_id, `approval_date` = '$approval_date' WHERE `unique_id` =".$uid);
    $msg = "Requisition Approved Successfully.";
    //Notification added
    $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x  WHERE x.`unique_id` = $uid  AND x.`status` = '1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $reqno=$fetch->reqno;
    $req_date=$fetch->req_date;
    $placed_by=$fetch->placed_by;
    $notmsg = "Project Requisition No:". $reqno. " and Req date:".$req_date." is Successfully Approved by:".$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/req_approve.php",$apv_id);
    include_once('../../project/panel/Telegram/server/ReqApvTlgrm.php'); // Telegram Notificationecho '<script>location.href="../../approvals/pendingapprovals.php"</script>';
  }
  if (isset($_REQUEST['uiid'])) { // This one for Cancel 
    $uid = $_REQUEST['uiid'];
    $appupd = mysqli_query($con,"UPDATE `prj_req_approval` SET `approve` = '2' WHERE `unique_id` =".$uid);
    /*$delsite = mysqli_query($con,"DELETE FROM `prj_requisition_sites` WHERE `unique_id` = '$uid'");
    $delsite1 = mysqli_query($con,"DELETE FROM `prj_requisition` WHERE `unique_id` = '$uid'");
    $delsite2 = mysqli_query($con,"DELETE FROM `prj_requisition_bom` WHERE `unique_id` = '$uid'");*/
    $msg = "Requisition Canceled Successfully.";
    //Notification added
    $sql_fetch = mysqli_query($con,"SELECT x.* FROM `prj_requisition` x  WHERE x.`unique_id` = $uid  AND x.`status` = '1' ");
    $fetch = mysqli_fetch_object($sql_fetch);
    $reqno=$fetch->reqno;
    $req_date=$fetch->req_date;
    $placed_by=$fetch->placed_by;
    $notmsg = "Project Requisition No:". $reqno. " and Req date:".$req_date." is Cancelled by:".$_SESSION['ERP_SESS_FULLNAME'];
    sendWfnotification($con,$notmsg,$lstid,"Project Requisition",$reqno,'',$placed_by,"project/panel/req_approve.php",$apv_id);
    echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
  }

  if(isset($_GET['id'])){ // Delete query
    $id = $_GET['id'];
    $del="UPDATE `prj_requisition` SET `status`='0' WHERE `id`=".$id;
    $delsql = mysqli_query($con , $del);
    if($delsql) { $delmsg="Report Deleted Successfully."; }
    echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
  }
?>
  <!-- Custom CSS -->
  <script>
    $(document).ready(function() {  
      $('#proid').DataTable();
    });
  </script>     
  <div class="row">
    <!-- Body Starts Here -->  
    <?php if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <span>
            <button onClick='javascript:location.href="daily_progress_report.php"' class="btn btn-success btn-xs" style="visibility: hidden;"></button> 
          </span>
        </div>
        <!-- /.panel-heading -->
        <div class="panel-body">
          <div class="table-responsive">
            <table class="table table-striped" id="proid">
              <thead>
                <tr>
                  <th>Sl.no</th>
                  <th>Requisition No</th>
                  <th>Req Date</th>
                  <th>Req Type</th>
                  <th>Placed By</th>
                  <th>Project Name</th>
                  <th>Sub Project</th>
                  <th>Billing Milestone</th>
                  <th>BMS Amount</th>
                  <th>Status</th>
                  <th>Pending With</th>
                  <th>Approval Remark</th>
                  <th>Placed Date</th>
                  <th>Operations</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  /*$appfirstid=array('599');
                  $appsecondid=array('82','53','288');
                  $appthirdid=array('1','12');
                  if((in_array($prsnid,$appfirstid))){
                    $approve='0';
                  }
                  if((in_array($prsnid,$appsecondid))){
                    $approve='3';
                  }
                  if((in_array($prsnid,$appthirdid))){
                    $approve='4';
                  }
                  $query = "SELECT x.*,y.fullname,z.pname,c.spname,d.sub_bms,d.`alias_name`,a.`approve` FROM `prj_requisition` x, `mstr_emp` y, `prj_project` z, `prj_req_approval` a, `prj_order` b, `prj_subproject` c, `prj_sub_bms` d WHERE x.unique_id = a.unique_id AND a.approve = '$approve' AND x.placed_by = y.id AND x.project_name = b.id AND b.project_name = z.id AND x.sp_id = c.id AND x.sub_work = d.id AND x.`project_type` = 'EPC' AND x.status='1'";*/

                  $query = "SELECT x.*, y.`pname`,z.`spname`, c.`sub_bms`,c.`alias_name`,a.`approve`,y.id as pid,a.`current_stage`,m.`fullname` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_order` b, `prj_sub_bms` c, `mstr_emp` m WHERE x.`unique_id` = a.`unique_id` AND x.`project_name` = b.`id` AND x.`sub_work` = c.`id` AND b.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND x.placed_by = m.id AND x.`project_type` = 'EPC' AND a.`approve` IN ('0','2') ORDER BY x.`id` DESC";
                  $result = mysqli_query($con,$query);
                  $i=0; 
                  while($fetchp=mysqli_fetch_object($result)){
                    if($fetchp->req_type=='Additional')$trcolor ="style='background-color:#ff6f005e;'";
                    else if($fetchp->req_type=='Manually')$trcolor ="style='background-color:#FAFAD2;'";
                    else $trcolor ='';

                    $reqno = $fetchp->reqno;
                    $unique_id = $fetchp->unique_id;
                    $req_date= date('d-m-Y',strtotime($fetchp->req_date));
                    $approve = $fetchp->approve;
                    $placed_by = $fetchp->placed_by;
                    $place_bynm = $fetchp->fullname;
                    $prj_nm = $fetchp->pname;
                    $sub_prjnm = $fetchp->spname;

                    //- stage no 
                    $stage_no = $fetchp->current_stage;

                    //- requsiton type
                    $req_type = $fetchp->req_type;
                    if($req_type == 'Additional')$req_type_view = "<b style='color:red;'>Additional</b>";
                    else if($req_type == 'Manually')$req_type_view ="<b style='color:red;'>Loose</b>";
                    else $req_type_view =$req_type;
                    //- billing milstone
                    $alias_nm = (($fetchp->alias_name!='') ? '('.$fetchp->alias_name.')' : '');
                    $billing_milestone = $fetchp->sub_bms.$alias_nm;
                    //- BMS Amount 
                    $sql_fetchs = mysqli_query($con,"SELECT SUM(x.total_value) as tlvlu FROM `prj_requisition_bom` x, `prj_material` y WHERE x.`unique_id` ='$unique_id' AND x.`material_name` = y.`id` AND x.`status`='1'");
                    $tftch = mysqli_fetch_object($sql_fetchs);
                    $bms_amount = round($tftch->tlvlu, 2);

                    //- status with
                    $histrytable = "prj_req_aprrove";
                    $history_fornid = "prjm_id";
                    $maintbl_id = $fetchp->id; // - main table id
                    $histry_apvlid = "approve_by"; //= history table id apprval id 
                    $histry_act_status = 'status'; //= history table status column name
                    $histry_remrk = "approve_status"; //history table
                    $stagenocol = "apprvstage_no"; //- history table stage no

                    $deptid = getdeptid($con, $placed_by); //-department id 
                    $menulink_url = "project/panel/Requisition/epc_reqlist_aproval.php";
                    $menuid = getMenuById($con,$menulink_url);// provide menu id 

                    if ($approve == 0 || $approve == 2) {
                      $data =  payliststatuswith($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, '', $placed_by);
                      $color = 'color:Orange';
                    }
                    //= status
                    if($approve == '0'){
                      $stat = 'Request Raised';
                      $color = 'color:Orange';
                    }else{
                      $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
                      if($approve == 2)$color = 'color:Orange';
                    }
                    //- Place date 
                    $place_dt = $fetchp->created_on;
                    //--Approval Remark 
                    $approval_remark = getapprovalremark($con,$menuid,$histrytable,$maintbl_id,$stage_no,$history_fornid,$stagenocol,$histry_act_status);

                    //- get only for pending

                    $approver =  checkbutton($con, $menuid, $stage_no, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placed_by);

                    $approvers_array = explode(",", $approver);
                    $cntapprvrs = count($approvers_array);
                    //if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
                    if (in_array($sessionid, $approvers_array)) {
                      $i++;
                      ?>
                      <tr <?php echo $trcolor;?>>
                        <td><?php echo $i;?></td>
                        <td><?php echo $reqno;?></td>
                        <td><?php echo $req_date;?></td>
                        <td><?php echo $req_type_view;?></td>
                        <td><?php echo $place_bynm;?></td>
                        <td><?php echo $prj_nm;?></td>
                        <td><?php echo $sub_prjnm;?></td>
                        <td><?php echo $billing_milestone;?></td>
                        <td><?php echo $bms_amount;?></td>
                        <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
                        <td><span style="<?php echo $color;?>"><b><?php echo $data;?></b></span></td>
                        <td><?php echo $approval_remark;?></td>
                        <td><?php echo date('d-m-Y h:i:sa', strtotime($place_dt));?></td>
                        <td>
                          <a href="../../basic/project/panel/Requisition/view_requisition.php?id=<?php echo $fetchp->id; ?>&types=pending" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                        </td>
                      </tr>
                      <?php
                    }
                  } 
                ?>
              </tbody>
            </table>
          </div>
          <!-- /.table-responsive -->
        </div>
        <!-- /.panel-body -->
      </div>
      <!-- /.panel -->
    </div>
    <!-- //Body Ends Here -->
  </div>
  <!-- //Body Ends Here -->      
