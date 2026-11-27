<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include('../../../functions.php');
  include_once('../../../approvalmatrixfunction.php'); //-dynamic approval matrix
  $sessionid = $_SESSION['ERP_SESS_ID'];

  $url = "master/manage_project/mngsubproject.php";
  $menuid = getMenuById($con, $url);
  $maintable = "prj_subproject";
  $histrytable = "prj_subproject_apvl_histry"; //- history table
  $mainstatus = "status"; //= main table where store approval status 
  $mainstage = "stage_no"; //= main table
  $maincreated_by = "created_by";

  $pending_count = gettotal_pendingcount($con, $maintable, $mainstatus, $mainstage, $menuid, '', $maincreated_by, $histrytable);
 
  if($pending_count[0] > 0) {
    $totl_pcunt = $pending_count[0];
  }else{
    $totl_pcunt= 0;
  }

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
      $(document).ready(function() {
        $('#dlrtbl').DataTable({
          "pagingType": "simple_numbers"
        });
      });
    </script>
    <style>
      .head_style {
        background-color: #e7ecf3;
      }

      .table>thead>tr>th,
      .table>tbody>tr>td {
        text-align: center;
        vertical-align: middle;
      }
    </style>
  </head>

  <body>
    <div class="panel panel-default mt-1">
      <div class="panel-heading p-3" style="background-color: #6eaef2eb;color:black">
            <label class="">My Pendings(<?php echo $totl_pcunt; ?>)</label>
      </div>
      <div class="panel-body" style="padding:5px" style="background-color: #6aedf2;">
        <table id="dlrtbl" class="table table-hover table-bordered" width="100%">
          <thead class="head_style">
            <tr>
              <th>Sl No.</th>
              <th>Project Name</th>
              <th>Sub Project Name</th>
              <th>Sub Project ID</th>
              <th>Created By</th>
              <th>Created On</th>
              <th>Status</th>
              <th>Status Details</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 0;
            $result = mysqli_query($con, "SELECT x.*,y.pname FROM `prj_subproject` x LEFT JOIN `prj_project` y ON x.`pid` = y.`id` WHERE x.`status` IN ('0','2') ORDER BY x.`id` DESC");
            while($fetch = $result->fetch_object()){
              $i++;
              $projct_id = $fetch->pid;
              $prj_nm = $fetch->pname;
              $subprj_nm = $fetch->spname;
              $subproject_id = $fetch->id;
              $created_by = $fetch->created_by;
              $status = $fetch->status;
              $stage_no = $fetch->stage_no;
              $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

              // created by Name
              if($created_by=='0'){
                $emp_nm = '';
              }else{
                $get_emp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `status`='1'  AND id ='$created_by' ");
                $ftch_emp = $get_emp->fetch_object();
                $emp_nm = $ftch_emp->fullname;
              }

              $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

              //- status with
              $histrytable = "prj_subproject_apvl_histry"; //- history table 
              $history_fornid = "subprjid"; //- history table foreign id
              $maintbl_id = $subproject_id; // - main table id
              $histry_apvlid = "apvl_id"; //= history table approval by id
              $histry_act_status = 'approve_status'; //= history table where approval status store
              $histry_remrk = "remark"; //history table 

              $deptid = getdeptid($con, $created_by);
             
              $resultapp = mysqli_query($con,"SELECT id FROM `prj_subproject_apvl_histry` WHERE subprjid='$subproject_id' ORDER BY id DESC LIMIT 1");
              if($resultapp->num_rows == '0'){
                if($fetch->status == '1')$data = "Approved";
                if($fetch->status == '1')$color = 'color:Green';
              }else {
                if ($status == '0' || $status == '2') {
                  $data =  payliststatuswith($con, $menuid, $stage_no, $status, $subproject_id, '', $deptid, '', $created_by);
                  $color = 'color:Orange';
                } else {
                  $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $status, $histry_apvlid);
                  if($status == '1')$color = 'color:Green';
                  if($status == '3')$color = 'color:blue';
                  if($status == '6')$color = 'color:red';
                }
              }
              //= status
              if($status == '0'){
                $stat = 'Request Raised';
                $color = 'color:Orange';
              }else{
                if($resultapp->num_rows == 0){
                  if($status == 1)$stat = "Approved";
                  if($status == 1)$color = 'color:Green';
                }else {
                  $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
                  if($status == 1)$color = 'color:Green';
                  if($status == 2)$color = 'color:Orange';
                  if($status == 3)$color = 'color:blue';
                  if($status == 6)$color = 'color:red';
                }
              }

              $view_html = '<a href="../master/manage_project/view_subproject.php?id='.$subproject_id.'&menuid='.$menuid.'&types=pendings "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

              //- get total pending
              $approver =  checkbutton($con, $menuid, $stage_no, $status, $projct_id, $subproject_id, $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $created_by);

              $approvers_array = explode(",", $approver);
              $cntapprvrs = count($approvers_array);

              if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2)) {
                ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $prj_nm;;?></td>
                  <td><?php echo $subprj_nm;?></td>
                  <td><?php echo $subproject_id;?></td>
                  <td><?php echo $emp_nm;?></td>
                  <td><?php echo $creatn_dt;?></td>
                  <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
                  <td><span style="<?php echo $color;?>"><b><?php echo $data;?></b></span></td>
                  <td><?php echo $view_html; ?></td>
                </tr>
                <?php
              }
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>
