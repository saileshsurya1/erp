<?php
  require_once('../../../auth.php');
  require_once('../../../config.php');
  include('../../../functions.php');
  include_once('../../../approvalmatrixfunction.php'); //-dynamic approval matrix
  $sessionid = $_SESSION['ERP_SESS_ID'];

  $url = "master/manage_project/mngproject.php";
  $menuid = getMenuById($con, $url);
  $maintable = "prj_project";
  $histrytable = "prj_project_apvl_histry";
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
              <th>Project ID</th>
              <th>Type</th>
              <th>Organization</th>
              <th>Created On</th>
              <th>Status</th>
              <th>Status Details</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 0;
            $result = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status` IN ('0','2') AND `status`!='11'  ORDER BY `id` DESC");
            while($fetch = $result->fetch_object()){
              
              $prj_nm = $fetch->pname;
              $project_id = $fetch->id;
              $prj_type = $fetch->ptype;
              $created_by = $fetch->created_by;
              $status = $fetch->status;
              $stage_no = $fetch->stage_no;
              // organization
              $ptype_org = $fetch->ptype_org; 
              if($ptype_org!=''){
                $sorg = mysqli_query($con,"SELECT organisation FROM prj_organisation WHERE status='1' AND id='$ptype_org' ");
                $ftchorg = $sorg->fetch_object();
                $org_nm = $ftchorg->organisation;  
              }else{
                $org_nm= " ";
              }

              $creatn_dt = date('d-m-Y H:i:s A', strtotime($fetch->created_on));

              //- status with
              $histrytable = "prj_project_apvl_histry"; //- history table 
              $history_fornid = "prj_id";
              $maintbl_id = $project_id; // - main table id
              $histry_apvlid = "apvl_id"; //= history table approval by id
              $histry_act_status = 'approve_status'; //= history table where approval status store
              $histry_remrk = "remark"; //history table 

              $deptid = getdeptid($con, $created_by);
              
              if ($status == '0' || $status == '2') {
                $data =  payliststatuswith($con, $menuid, $stage_no, $status, $project_id, '', $deptid, '', $created_by);
                $color = 'color:Orange';
              } else {
                $data = statuswithother($con, $histrytable, $history_fornid, $maintbl_id, $status, $histry_apvlid);
                if($status == '1')$color = 'color:Green';
                if($status == '3')$color = 'color:blue';
                if($status == '6')$color = 'color:red';
              }
              
              //= status
              if($status == '0'){
                $stat = 'Request Raised';
                $color = 'color:Orange';
              }else{
                $stat =  getstatus($con,$histrytable,$history_fornid,$maintbl_id,$histry_remrk,$histry_act_status);
                if($status == 1)$color = 'color:Green';
                if($status == 2)$color = 'color:Orange';
                if($status == 3)$color = 'color:blue';
                if($status == 6)$color = 'color:red';
              }

              $view_html = '<a href="view_proj.php?id='.$project_id.'&menuid='.$menuid.' "><button type="button" class="btn btn-primary btn-xs mb-1"><i class="fa-solid fa-eye"></i> View</button></a>';

              $approver =  checkbutton($con, $menuid, $stage_no, $status, $project_id, "", $deptid, "", $histrytable='', $history_fornid='', $maintbl_id='', $histry_apvlid='', $histry_act_status='', $created_by);

              $approvers_array = explode(",", $approver);
              $cntapprvrs = count($approvers_array);

              if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2)) {
                  $i++;
                ?>
                <tr>
                  <td><?php echo $i;?></td>
                  <td><?php echo $prj_nm;;?></td>
                  <td><?php echo $project_id;?></td>
                  <td><?php echo $prj_type;?></td>
                  <td><?php echo $org_nm;?></td>
                  <td><?php echo $creatn_dt;?></td>
                  <td><span style="<?php echo $color;?>"><b><?php echo $stat;?></b></span></td>
                  <td><span style="<?php echo $color;?>"><b><?php echo $data;?></b></span></td>
                  <td>
                    <a href="../master/manage_project/view_proj.php?id=<?php echo $project_id;?>&types=pendings " class="text-decoration-none">
                      <button type="button" class="btn btn-primary mb-1 mr-1"><i class="fa fa-eye"></i> View</button>
                    </a>
                  </td>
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
