<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php'); /// dynamic approval
require_once "../../new_header.php";
 include_once "../../erp_reports/all_activity/function.php";
?>
<?php
$menulink_url = 'maintenance/cmc_client/client_approval.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$prsnid = $_SESSION['ERP_SESS_ID']; //- session id 
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$deptid = getdeptid($con, $prsnid); //- department id
$history = "-1"; // Variable set for History back to just 1 recent page.
?>
<?php
if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $data = mysqli_query($con, "SELECT x.*, y.*,p.ptype_org,o.organisation , p.pname FROM `main_client_add` x LEFT JOIN fin_customers y  ON x.client_id = y.id LEFT JOIN prj_project p ON x.project_id = p.id  LEFT JOIN prj_organisation o ON p.ptype_org = o.id   WHERE  x.id ='$id'");
  $fetch = mysqli_fetch_object($data);
  //  echo "SELECT x.*, y.*,p.ptype_org,o.organisation , p.pname FROM `resco_add_client`x LEFT JOIN fin_customers y  ON x.client_id = y.id LEFT JOIN prj_project p ON x.prj_id = p.p.id  LEFT JOIN prj_organisation o ON p.ptype_org = o.id   WHERE  x.id ='$id'"; exit;
}
?>
<?php
if (isset($_POST['submit'])) {
  $project = $_POST['p_id'];
  $subproject = $_POST['sub_id'];
  $client = $_POST['client'];
  $created_on = date('Y-m-d H:i:s');
  //$created_on = date('Y-m-d h:i:s');
  $session_id = $_SESSION['ERP_SESS_ID'];
  $approve_status = 0;
  $approved_by = 0;
  $apprv_stage = 0;
  $remark = 'Request Raised';
  $message_his = "CMC Client request Added Successfully";
// echo  "SELECT id from main_client_add WHERE project_id='$project' AND subprj_id='$subproject' AND client_id='$client' AND approved_status!='6'";exit;
  $check = mysqli_query($con, "SELECT id FROM main_client_add WHERE project_id='$project' AND subprj_id='$subproject' AND client_id='$client' AND approved_status!='6'");
$checkrows = mysqli_num_rows($check);

if ($checkrows > 0) {
  $msg = "CMC Client Project already exists!..";
  echo "<script>
  alert('$msg');
  window.location.href = 'client_user.php';
</script>";

}else {

  $sql = "INSERT INTO main_client_add(`project_id`,`subprj_id`,`client_id`,`created_on`,`create_by`,`status`,`approved_status`) VALUES('$project','$subproject','$client','$created_on','$session_id','1','0')";
  $sql_qry = mysqli_query($con, $sql);
  $last_id = mysqli_insert_id($con);
  
    $module ="Maintenance";
    $sub_module = "CMC Client"; 
    $sts_dtls = "Raised"; // put action status details
    $module_dtls = "maintenance/cmc_client/view_client.php?id=" . $last_id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);

  $sql_his = mysqli_query($con, "INSERT INTO `main_client_aprrove`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$last_id','$message_his','$approve_status','$session_id','$created_on','$remark','$apprv_stage','$ip_address','','')");

  $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $project);
  $efq = mysqli_fetch_object($eq);
  $prj_name = $efq->pname;
  $eqs = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`=" . $subproject);
  $efqs = mysqli_fetch_object($eqs);
  $sprj_name = $efqs->spname;

  if ($sql_qry) {
    $get_tbl = "main_client_aprrove";
    $frngky = "prjm_id";
    $main_id = "id";
    $frntbl_app = "approve_by";
    $frntbl_sts = "remark";
    $frntbl_stg = "apvl_stage";

    $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $subproject, $deptid, '', $prsnid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app);

    $approver_ids = explode(',', $employeeid);
    //print_r( $approver_ids);die;
    $notificationmsg = "New CMC Client Number: " . " is Added By " . $_SESSION['ERP_SESS_FULLNAME'] . " for " . $prj_name . " & " . $sprj_name . " and is Pending for Approval from your Side";

    //  print_r($approver_ids);exit;
    foreach ($approver_ids as $approver_id) {
      saveNotice($con, $id, "CMC Client", "", "maintenance/cmc_client/client_approval.php", "", $notificationmsg, $approver_id, $prsnid, $created_on);
    }
  }
}
  if ($sql_qry) {
    $msg = "Client request created successfully";
    echo '<script>  alert("Client request submitted successfully .!");
      location.href="client_user.php" </script>';
    $_SESSION['msg'] = $msg;
    $history = "-2";
  } else {
    $existmsg = "Unsuccessful in creating client request...retry again";
    $_SESSION['existmsg'] = $existmsg;
  }
}
?>
<?php
if (isset($_POST['submitupdate'])) {
  $project = $_POST['p_id'];
  $subproject = $_POST['sub_id'];
  $client = $_POST['client'];
  $org = $_POST['org'];
  $created_on = date('Y-m-d H:i:s');
  $session_id = $_SESSION['ERP_SESS_ID'];
  $approve_status = 0;
  $approved_by = 0;
  $apprv_stage = 0;
  $remark = 'Request Updated';
  $message_his = "CMC Client request Updated Successfully";

  $prj_details_update = mysqli_query($con, "UPDATE `main_client_add` SET `project_id`= '$project', `subprj_id`= '$subproject',`client_id`='$client',`status`='1', `create_by`= '$session_id',`approved_status`='0' WHERE `id` = '$id'");

  $squeryl = mysqli_query($con, "INSERT INTO `main_client_aprrove`(`prjm_id`, `dtlmsg`,`status`, `approve_by`, `approve_date`,  `remark`, `apvl_stage`, `ip_address`,hold_days,hold_end_date) VALUES ('$id','$message_his','$approve_status','$session_id','$created_on','$remark','$apprv_stage','$ip_address','','')");
  $last_id_1 = mysqli_insert_id($con);
    // Activity log function  
    $module ="Maintenance";
    $sub_module = "CMC Client";
    $sts_dtls = "Updated"; // put action status details
    $module_dtls = "maintenance/cmc_client/view_client.php?id=" . $id;
    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $prsnid);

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

    $employeeid = getapprover($con, $menuid, $apprv_stage, $approve_status, $project, $subproject, $deptid, '', $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app);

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
  <section class="top-sec" id="pageContent">
    <div class="row">
      <div class="col-lg-12">
        <h4 class="alert-success my-1 p-1 text-center">Add CMC Client
          <span class="pull-right">
            <a href="client_user.php"><i class="fa-lg fa-duotone fa-square-left"></i></a>
          </span>
        </h4>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <div class="panel-body p-1">
            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" onsubmit="return validateForm()">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="p_id">Project</label>
                    <select name="p_id" id="p_id" class="form-control select2">
                      <option value="">--Select Project--</option>
                      <?php
                      $getprj = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `status`='1' AND `ptype`='EPC'");
                      while ($ftch_prj = $getprj->fetch_object()) {
                        $selected = ($ftch_prj->id == $fetch->project_id) ? 'selected' : '';
                        echo "<option value='" . $ftch_prj->id . "' $selected>" . $ftch_prj->pname . "</option>";

                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-12" id="errororg" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="orgmsg"></strong>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="org">Organisation</label>
                    <input type="text" id="org" name="org" class="form-control" placeholder="Organisation Name" value="<?= $fetch->organisation ?>" readonly>
                    <input type="hidden" id="org_id" name="org_id" value="<?= $fetch->ptype_org ?>">
                  </div>
                  <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="prjmsg"></strong>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group" id="sub">
                    <label for="sub_id">Sub Project</label>
                    <select name="sub_id" id="sub_id" class="form-control select2">
                      <option>--Select-Sub-Project--</option>
                      <?php if (isset($_GET['id'])) {
                        $subp = "SELECT id,spname FROM `prj_subproject` WHERE `id`='$fetch->subprj_id'";
                        $subpq = mysqli_query($con, $subp);
                        $select = "selected";
                        while ($subprlt = mysqli_fetch_object($subpq)) {
                          echo '<option value="' . $subprlt->id . '" ' . $select . '>' . $subprlt->spname . '</option>';
                        }
                      }
                      ?>
                      <?php
                      // $getprj = mysqli_query($con, "SELECT * FROM prj_subproject ");
                      // echo "<option value='' >--Select Sub Project--</option>";
                      // if ($getprj->num_rows > 0) {
                      //     while ($ftch_prj = $getprj->fetch_object()) {
                      //         echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->spname . "</option>";
                      //     }
                      // }
                      ?>

                    </select>
                  </div>
                  <div class="col-md-12" id="errorsubp" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="subpmsg"></strong>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="client">Client Name</label>
                    <select name="client" id="client" class="form-control select2">
                      <?php
                      $getclt = mysqli_query($con, "SELECT * FROM `fin_customers` WHERE `status`='1' AND cust_status='1'");
                      echo "<option value='' >--Select Client Name--</option>";
                      if ($getclt->num_rows > 0) {
                        while ($ftch_clt = $getclt->fetch_object()) {
                          $selected = ($ftch_clt->id == $fetch->client_id) ? 'selected' : '';
                          echo "<option value='" . $ftch_clt->id . "'' . $selected . '>" . $ftch_clt->prmcontnm . "</option>";
                        }
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-12" id="errorclint" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="clintmsg"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="gst">GST Number</label>
                    <input type="text" id="gst" name="gst" class="form-control" placeholder="gst Number" value="<?= $fetch->gstin ?>" readonly>
                  </div>
                  <div class="col-md-12" id="errorgst" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="gstmsg"></strong>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="mobile">mobile Number</label>
                    <input type="text" id="mobile" name="mobile" class="form-control" placeholder="mobile Number" value="<?= $fetch->mobileno ?>" readonly>
                  </div>
                  <div class="col-md-12" id="errormob" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="mobmsg"></strong>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="mail">Email Id</label>
                    <input type="text" id="mail" name="mail" class="form-control" placeholder=" Email Id" value="<?= $fetch->cusmail ?>" readonly>
                  </div>
                  <div class="col-md-12" id="errormail" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="mailmsg"></strong>
                  </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                  <div class="form-group">
                    <label for="address">Address Details</label>
                    <textarea id="address" name="address" class="form-control" placeholder=" Address Details" readonly><?= $fetch->biladd ?></textarea>
                  </div>
                  <div class="col-md-12" id="erroradd" style="display:none;" align="center">
                    <strong style="color:red;font-size: 14px;" id="addmsg"></strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <input type="submit" name="<?php if (isset($_GET["id"])) {
                    echo "submitupdate";
                } else {
                    echo "submit";
                                } ?>" id="submit" value="<?php if (isset($_GET["id"])) {
                    echo "UPDATE";
                } else {
                    echo "SUBMIT";
                } ?>" class="btn btn-success mr-2" style="float: right; margin-right: 20px;">
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script>
  $(document).ready(function() {
    $('#p_id').on('change', function() {
      var projectId = $(this).val();
      if (projectId != '') {
        $.ajax({
          url: 'get_subproject_ajax.php',
          type: 'POST',
          dataType: 'json',
          data: {
            p_id: projectId
          },
          success: function(response) {

            $('#sub_id').html(response.subproject);
            $('#org').val(response.organisation);
            $('#org_id').val(response.organisation_id);
          }
        });
      } else {
        $('#sub_id').html('<option value="">--Select Sub Project--</option>');
        $('#org').val('');
        $('#org_id').val('');
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $('#client').on('change', function() {
      var clientid = $(this).val();
      if (clientid != '') {
        $.ajax({
          url: 'get_clientajax.php',
          type: 'POST',
          dataType: 'json',
          data: {
            cid: clientid
          },
          success: function(response) {
            if (response && response.gstno) {
              $('#gst').val(response.gstno);
              $('#mobile').val(response.mobileno);
              $('#mail').val(response.mail);
              $('#address').val(response.address);
              //$('#clientDetails').show(); // Show the fields
            } else {
              $('#gst, #mobile, #mail, #address').val('');
              //$('#clientDetails').hide(); // Hide if data is invalid
            }
          }
          // ,
          // error: function() {
          //     $('#gst, #mobile, #mail, #address').val('');
          //     $('#clientDetails').hide(); // Hide on error
          // }
        });
      } else {
        $('#gst, #mobile, #mail, #address').val('');
        //$('#clientDetails').hide(); // Hide if nothing selected
      }
    });
  });
</script>
<script>
  $(document).ready(function() {
    $("#submit").click(function() {
      var project = $("#p_id").val();
      var sub_project = $("#sub_id").val();
      var client = $("#client").val();
      var org = $("#org").val();
      var gst = $("#gst").val();
      // alert("heelo");
      var mobile = $("#mobile").val();
      var mail = $("#mail").val();
      var address = $("#address").val();

      if (project == '') {
        $("#orgmsg").html("! Please Select The Project");
        $("#errororg").show().delay(6000).fadeOut();
        $('#p_id').css("border", "2px solid red");
        // alert("Select Organisation");
        $('#p_id').focus();
        return false;
      }

      if (org == '') {
        $('#p_id').css("border", "1px solid #D3D3D3");
        $("#prjmsg").html("! Please Select The organisation");
        $("#errorprj").show().delay(6000).fadeOut();
        $('#org').css("border", "2px solid #ec1313");
        $('#org').focus();
        return false;
      }
      if (sub_project == '') {
        $('#org,#p_id').css("border", "1px solid #D3D3D3");
        $("#subpmsg").html("! Please Select The Sub Project");
        $("#errorsubp").show().delay(6000).fadeOut();
        $('#sub_id').css("border", "2px solid #ec1313");
        $('#sub_id').focus();
        return false;
      }
      if (client == '') {
        $('#org,#p_id,#sub_id').css("border", "1px solid #D3D3D3");
        $("#clintmsg").html("! Please Select The Client name");
        $("#errorclint").show().delay(6000).fadeOut();
        $('#client').css("border", "2px solid #ec1313");
        $('#client').focus();
        return false;
      }
      if (gst == '') {
        $('#client').css("border", "1px solid #D3D3D3");
        $("#gstmsg").html("! GST Number ");
        $("#errorgst").show().delay(6000).fadeOut();
        $('#gst').css("border", "2px solid #ec1313").focus();
        return false;
      }

      if (mobile == '') {
        $('#gst').css("border", "1px solid #D3D3D3");
        $("#mobmsg").html("! Mobile Number ");
        $("#errormob").show().delay(6000).fadeOut();
        $('#mobile').css("border", "2px solid #ec1313").focus();
        return false;
      }

      if (mail == '') {
        $('#mobile').css("border", "1px solid #D3D3D3");
        $("#mailmsg").html("! Email ID ");
        $("#errormail").show().delay(6000).fadeOut();
        $('#mail').css("border", "2px solid #ec1313").focus();
        return false;
      }

      if (address == '') {
        $('#mail').css("border", "1px solid #D3D3D3");
        $("#addmsg").html("! Address ");
        $("#erroradd").show().delay(6000).fadeOut();
        $('#address').css("border", "2px solid #ec1313").focus();
        return false;
      }
    });
  });
</script>