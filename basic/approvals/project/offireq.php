<?php 
  require_once('../../auth.php');
  require_once('../../config.php');
  include('../conditionsformatrix.php');
  require_once('../../workflownotif.php');//- Notification
  require_once('../../approvalmatrixfunction.php'); //-Dynamic Approval  
?>

<?php 
  $report = $_SESSION['ERP_SESS_FULLNAME'];
  error_reporting(0);
?>
  <!-- Custom CSS -->
  <script>
    $(document).ready(function() {  
      $('#req').DataTable();
    });
  </script>     
  <div class="row">
    <!-- Body Starts Here -->
    <?php //if(isset($delmsg)) { echo "<i style=color:#D71313;>".$delmsg."</i>"; } ?>   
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
            <table class="table table-striped" id="req">
              <thead>
                <tr class="bg-dark">
                  <th>Sl. No</th>
                  <th>Requisition No</th>
                  <th>Req Date</th>
                  <th>Project Name</th>
                  <th>Sub Project</th>
                  <th>Billing Milestone</th>
                  <th>Total Amount</th>
                  <th>Placed By</th>
                  <th>Placed Date</th>
                  <th>Status</th>
                  <th>Status With</th>
                  <th>Operations</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                //$test = "SELECT x.*,y.fullname,z.pname,c.spname,d.sub_bms FROM `prj_requisition` x, `mstr_emp` y, `prj_project` z, `prj_req_approval` a, `prj_subproject` c, `prj_sub_bms` d WHERE x.unique_id = a.unique_id AND a.approve = '0' AND x.placed_by = y.id AND x.project_name = z.id AND x.sp_id = c.id AND x.sub_work = d.id AND x.`project_type` = 'Office' AND x.status='1'";
                $query = "SELECT x.`unique_id`,x.`reqno`,x.`req_date`,x.`id` as req_id, y.`pname`,z.`spname`, c.`sub_bms`,a.`approve`,y.id as pid,a.`current_stage`,x.`sp_id`,x.`created_on` FROM `prj_requisition` x, `prj_req_approval` a, `prj_project` y, `prj_subproject` z, `prj_sub_bms` c WHERE x.`unique_id` = a.`unique_id` AND x.`sub_work` = c.`id` AND x.`project_name` = y.`id` AND x.`sp_id` = z.`id` AND a.`approve` IN ('0','2') AND x.`project_type` = 'Office' ORDER BY x.`created_on` DESC";
                  $result = mysqli_query($con,$query);
                  $i=0; 
                  if($result->num_rows > 0){
                    while($fetchp = $result->fetch_object()){
                      
                      $req_id = $fetchp->req_id;
                      $reqno = $fetchp->reqno;
                      $unique_id = $fetchp->unique_id;
                      $req_date= date('d-m-Y',strtotime($fetchp->req_date));
                      $prj_nm = $fetchp->pname;
                      $sub_prjnm = $fetchp->spname;
                      $approve = $fetchp->approve;
                      //- billing milstone
                      $billing_milestone = $fetchp->sub_bms;
                      //- BMS Amount 
                      $sql_fetchm = mysqli_query($con,"SELECT SUM(y.total_value) as tlvlu FROM `prj_requisition` x, `prj_requisition_bom` y, `prj_sub_bms` z, `mstr_emp` b, `prj_material` c WHERE x.reqno= '$reqno' AND x.unique_id = y.unique_id AND x.sub_work = z.id AND x.req_person = b.id AND y.material_name = c.id AND x.status='1'");
                      $tftch = mysqli_fetch_object($sql_fetchm);

                      $bms_amount = round($tftch->tlvlu, 2);
                      //- Placed By 
                      $place = mysqli_query($con, "SELECT x.placed_by,b.`fullname` FROM `prj_requisition` x, `mstr_emp` b WHERE x.`reqno` = '$reqno' AND x.`placed_by` = b.`id` ");
                      $placeby = mysqli_fetch_object($place);
                      $place_bynm = $placeby->fullname;
                      //- status with
                      $histrytable = "prj_req_aprrove";
                      $history_fornid = "prjm_id";
                      $maintbl_id = $fetchp->req_id; // - main table id
                      $histry_apvlid = "approve_by"; //= history table id apprval id 
                      $histry_act_status = 'status'; //= history table status column name
                      $histry_remrk = "approve_status"; //history table

                      $deptid = getdeptid($con, $placeby->placed_by); //-department id 
                      $menulink_url = "project/panel/Requisition/ofc_req_approve.php"; //- office requisition list page
                      $menuid = getMenuById($con,$menulink_url);// provide menu id 

                      if ($approve == 0 || $approve == 2) {
                        $data =  payliststatuswith($con, $menuid, $fetchp->current_stage, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, '', $placeby->placed_by);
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

                      //- get only for pending

                      //$approver =  checkbutton($con, $menuid, $fetchp->current_stage, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $placeby->placed_by);
                      $approver =  checkbutton($con, $menuid, $fetchp->current_stage, $approve, $fetchp->pid, $fetchp->sp_id, $deptid, "", $histrytable, $history_fornid, $maintbl_id, $histry_apvlid, $histry_act_status, $placeby->placed_by);

                      $approvers_array = explode(",", $approver);
                      $cntapprvrs = count($approvers_array);
                      //if (in_array($sessionid, $approvers_array) && ($approve == 0 || $approve == 2)) {
                      if (in_array($sessionid, $approvers_array)) {
                          $i++;
                        ?>
                        <tr>
                          <td><?php echo $i;?></td>
                          <td><?php echo $reqno;?></td>
                          <td><?php echo $req_date;?></td>
                          <td><?php echo $prj_nm;?></td>
                          <td><?php echo $sub_prjnm;?></td>
                          <td><?php echo $billing_milestone;?></td>
                          <td><?php echo $bms_amount;?></td>
                          <td><?php echo $place_bynm;?></td>
                          <td><?php echo date('d-m-Y h:i:sa', strtotime($place_dt));?></td>
                          <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
                          <td><span style="<?php echo $color;?>"><b><?php echo $data;?></b></span></td>
                          <td>
                            <a href="<?php echo SITE_URL;?>/basic/project/panel/Requisition/view_office_req.php?id=<?php echo $req_id; ?>&uni_id=<?php echo $unique_id; ?>&ex=1" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                            <!--<a href="project\offireq.php?uid=<?php echo $fetchp->unique_id;?>"> <button  class="btn btn-success btn-xs" style="font-weight: bold;">APPROVE</button></a>-->
                            <!--<a href="project\offireq.php?uiid=<?php echo $fetchp->unique_id; ?>"> <button  class="btn btn-danger btn-xs" style="font-weight: bold;">Cancel</button>-->

                          </td>
                        </tr>
                        <?php
                      }
                    }
                  }else{
                     echo '<tr><td colspan="12" style="color:red;"><center>Record Not Found</center></td></tr>';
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
  </div>
  <!-- /row ends here -->