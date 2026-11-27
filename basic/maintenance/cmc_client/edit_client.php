<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../new_header.php";
?>
<?php
$menulink_url = 'maintenance/cmc_client/client_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
$deptid = getdeptid($con, $prsnid); //- department id
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$history = "-1"; // Variable set for History back to just 1 recent page.
?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];
  $data = mysqli_query($con, "SELECT * FROM `main_client_add` WHERE  id ='$id'");
  $fetch = mysqli_fetch_object($data);
}
?>
<title>CMC Client Edit</title>

<?php
if (isset($_POST['unitupdate'])) {
  $project = $_POST['project_id'];
  $subproject = $_POST['sub_project'];
  $client = $_POST['client'];
  $msg = $_POST['msg'];
  $created_on = date('Y-m-d h:i:s A');
  $session_id = $_SESSION['ERP_SESS_ID'];
  $approve_status = 0;
  $approved_by = 0;
  $apprv_stage = 0;
  $remark = 'Request Updated';
  $message_his = "CMC Client request Updated Successfully";
  
  $prj_details_update = mysqli_query($con, "UPDATE `main_client_add` SET `project_id`= '$project', `subprj_id`= '$subproject',`client_id`='$client',`message`='$msg',`status`='1',`created_on`='$created_on', `create_by`= '$session_id',`approved_status`='0' WHERE `id` = '$id'");

  $squeryl = mysqli_query($con, "INSERT INTO `main_client_aprrove`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$message_his','$approve_status','$session_id','$created_on','$remark','$apprv_stage','$ip_address','','')");
  $last_id_1 = mysqli_insert_id($con);

  if ($prj_details_update) {
    //- for approval statust change---
    $ordmsg_sql =  "UPDATE `main_client_aprrove` SET `status`='94'  WHERE `id` =  '$last_id_1'";
    $sqlmsg = mysqli_query($con, $ordmsg_sql);

    $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project);
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $eqs = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`=" . $subproject);
    $efqs = mysqli_fetch_object($eqs);
    $sprj_name = $efqs->spname;

    $get_tbl = "main_client_aprrove";
    $frngky = "prjm_id";
    $main_id = "id";
    $frntbl_app = "approve_by";
    $frntbl_sts = "status";
    $frntbl_stg = "apvl_stage";

    $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $sub_project, $deptid, '', $session_id, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app);
    $approver_ids = explode(',', $employeeid);

    $notificationmsg = "New Client Request : " . $prj_name . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " & " . $sprj_name . " and is Pending for Approval from your Side";

    //  print_r($approver_ids);exit;
    foreach ($approver_ids as $approver_id) {
      saveNotice($con, $id, "CMC Client", "", "maintenance/cmc_client/client_approval.php", "", $notificationmsg, $approver_id, $session_id, $created_on);
    }

    if ($prj_details_update) {
      $msg = "Client request Updated successfully";
      echo '<script>  alert("Client request Updated successfully .!");
      location.href="client_user.php" </script>';
      $_SESSION['msg'] = $msg;
      $history = "-2";
    } else {
      $msgel = "Unsuccessfull Client request Updated...retry again";
    }
  }
}
?>

<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <h4 class="alert-success p-3 fw-bolder text-center">
        CMC Client ADD
        <span class="float-right list_icon mt-1">
          <a href="#" onClick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-xl"></i></a>
        </span>
      </h4>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
      <div class="panel panel-default">
        <div class="panel-body p-1">
          <form name="form" method="post" class="forms-sample"> <br>
            <div class="col-lg-12">
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="project">Project</label>
                  <select class="form-control select2" name="project_id" id="project_id">
                    <option value="">--Select Project--</option>
                    <?php
                    // Fetch all active EPC projects
                    $eq = "SELECT id, pname FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'";
                    $efq = mysqli_query($con, $eq);

                    // Loop through and mark the saved project as selected
                    while ($egq = mysqli_fetch_object($efq)) {
                      $selected = ($egq->id == $fetch->project_id) ? 'selected' : '';
                      echo '<option value="' . $egq->id . '" ' . $selected . '>' . $egq->pname . '</option>';
                    }
                    ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="sub_project">Sub Project</label>
                  <select class="form-control select2" name="sub_project" id="sub_project">
                    <option>--Select-Sub-Project--</option>
                          <?php if (isset($_GET['id'])) {
                              $eq = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$fetch->subprj_id'";
                              $efq = mysqli_query($con, $eq);
                              $select = "selected";
                              while ($egq = mysqli_fetch_object($efq)) {
                                  echo '<option value="' . $egq->id . '" ' . $select . '>' . $egq->spname . '</option>';
                              }
                          } ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group" id="assign">
                  <label for="client">Client</label>
                  <select name="client" id="client" class="form-control select2" required>
                      <option value="">--Select Client--</option>
                      <?php
                      // Fetch all active clients
                      $eq = "SELECT id, prmcontnm FROM `fin_customers` WHERE `status`='1'";
                      $efq = mysqli_query($con, $eq);

                      // Loop through and mark the saved one as selected
                      while ($egq = mysqli_fetch_object($efq)) {
                        $selected = ($egq->id == $fetch->client_id) ? 'selected' : '';
                        echo '<option value="' . $egq->id . '" ' . $selected . '>' . $egq->prmcontnm . '</option>';
                      }
                      ?>
                    </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label for="msg">Messsage</label>
                </div>
                <textarea name="msg" id="msg" class="form-control" rows="2" placeholder="Briefly mention the message details" style="resize: none;"><?php if (isset($_GET['id'])) { echo $fetch->message; } ?></textarea>
              </div>
            </div>
            <div class="col-lg-10" style="margin-top: 70px;">
              <div class="form-group">
                <input type="submit" name="unitupdate" value="UPDATE" class="btn btn-success mr-2" style="float: right;">
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
  $(document).ready(function() {
  // for creditor
  $('#project_id').on('change', function() {
    var projId = $(this).val();
    if (projId) {
      $.ajax({
        url: 'get_sub_project.php',
        type: 'POST',
        data: {
          proj_id: projId
        },
        success: function(response) {
          $('#sub_project').html(response);
        }
      });
    } else {
      $('#sub_project').html('<option value="">Select Sub-Project</option>');
    }
  });
  });
</script>
