<?php require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
date_default_timezone_set('Asia/Kolkata');
?>
<?php

// if (isset($_POST['usrsbmt'])) // Add query
// {
//   //print_r($_POST); exit;
//   $org_id = $_POST['org_id'];
//   $addrss_type = mysqli_real_escape_string($con, $_POST['addrss_type']);
//   $sid = $_POST['sid'];
//   $did = $_POST['did'];
//   $addrs_1 = mysqli_real_escape_string($con, $_POST['addrs_1']);
//   $addrs_2 = mysqli_real_escape_string($con, $_POST['addrs_2']);
//   $addrs_3 = mysqli_real_escape_string($con, $_POST['addrs_3']);
//   $pin_code = mysqli_real_escape_string($con, $_POST['pin_code']);
//   $gst_no = mysqli_real_escape_string($con, $_POST['gst_no']);
//   $created_on = date('Y-m-d H:i:s');
//   $sessionid = $_SESSION['ERP_SESS_ID'];
//   $approval_status = 0;
//   $stage = 0;
//   $remark = mysqli_real_escape_string($con, $_POST['remarks']);

//   $insquery = "INSERT INTO `pur_address`
//     (`org_id`,`addrss_type`,`sid`, `did`, `addrs_1`, `addrs_2`, `addrs_3`,`pin_code`,`gst_no`, `created_on`, `status` , `created_by`, `final_approval`, `approval_stage`, `remarks`) 
//     VALUES 
//     ('$org_id','$addrss_type','$sid', '$did', '$addrs_1', '$addrs_2', '$addrs_3','$pin_code','$gst_no', '$created_on', '0', '$sessionid', '$approval_status', '$stage', '$remark')";

//   $sql = mysqli_query($con, $insquery);

//   if ($sql) {
//     $last_id = mysqli_insert_id($con);

//     $ip_address = $_SERVER['REMOTE_ADDR'];
//     $approve_by = $_SESSION['ERP_SESS_ID'];
//     $approve_dt = date('Y-m-d H:i:s');
//     $apvl_stage = 0;
//     $rej_message = '';
//     $remark_val = 'Request Raised';

//     $hisory_table_insert = "INSERT INTO `pur_address_approval_history` 
//       (`rel_id`, `approve_by`, `approve_dt`, `rej_message`, `dtlmsg`, `remark`, `apvl_stage`, `ip_address`, `status`)
//       VALUES (
//           '$last_id',
//           '$approve_by',
//           '$approve_dt',
//           '$rej_message',
//           '$remark',
//           '$remark_val',
//           '$apvl_stage',
//           '$ip_address',
//           '0'
//       )";

//     $history_sql = mysqli_query($con, $hisory_table_insert);


//     if ($history_sql) {
//       $notifsend_variable = 0;
//       $created_on = date('Y-m-d H:i:s');
//       $page_url = "master/approve_mngaddress.php";
//       $menuid = getMenuById($con, $page_url);
//       $sessionid = $_SESSION['ERP_SESS_ID'];
//       $eqcr = "SELECT id, fullname FROM `mstr_emp` WHERE `id`=" . $_SESSION['ERP_SESS_ID'] . "";
//       $efqcr = mysqli_query($con, $eqcr);
//       $egqcr = mysqli_fetch_object($efqcr);
//       $created_by = $egqcr->fullname;

//       $status = 0;
//       $stage_no = 0;
//       $table = "pur_address_approval_history";
//       $fieldname = "rel_id";
//       $refid = $last_id;
//       $refcolmn = "status";
//       $hstg_nm = "apvl_stage";
//       $dtlsapprovercol = "approve_by";
//       $deptid = getdeptid($con, $sessionid);
//       $project_id = "";
//       $subproj_id = "";
//       $request_amount = "";

//       $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $table, $fieldname, $refid, $refcolmn, $hstg_nm, $dtlsapprovercol, $org_id);

//       $notificationmsg = "$addrss_type WITH PINCODE '$pin_code' AND GST NO '$gst_no' IS REQUEST BY " . $_SESSION['ERP_SESS_FULLNAME'] . " is Waiting for 1st Stage Approval on your side.";

//       // ✅ Show only notification msg and stop
//       // echo $notificationmsg;
//       // exit;
//       // $message = $remark;
//       // $ip_address = $_SERVER['REMOTE_ADDR']; //-ip address

//       // echo `$last_id, "$addrss_type WITH PINCODE '$pin_code' AND GST NO '$gst_no'", '', "master/approve_mngaddress.php", '', $notificationmsg, $employeeid, $sessionid, $created_on`;
//       echo $last_id, "$addrss_type WITH PINCODE '$pin_code' AND GST NO '$gst_no'", '', "master/approve_mngaddress.php", '', $notificationmsg, $employeeid, $sessionid, $created_on;
//       exit;
//       // exit;

//       saveNotice($con, $last_id, "$addrss_type WITH PINCODE '$pin_code' AND GST NO '$gst_no'", '', "master/approve_mngaddress.php", '', $notificationmsg, $employeeid, $sessionid, $created_on);
//       $notifsend_variable = 1;
//     }


//     if ($notifsend_variable == 1) {
//       echo "<script>
//       alert('Address added successfully');
//       window.location.href = 'mngaddress.php';
//       </script>";
//       exit;
//     } else {
//       echo "<script>
//       alert('Address added but history failed: " . mysqli_error($con) . "');
//       window.location.href = 'mngaddress.php';
//       </script>";
//       exit;
//     }
//   } else {
//     echo "<script>
//       alert('Failed to Add or Duplicate Address Found');
//       window.location.reload();
//     </script>";
//     // exit;
//   }
// }

?>

<?php
// if (isset($_POST['upusrsbmt'])) {

//   $id = $_GET['id'];
//   $org_id = $_POST['org_id'];
//   $addrss_type = mysqli_real_escape_string($con, $_POST['addrss_type']);
//   $sid = $_POST['sid'];
//   $did = $_POST['did'];
//   // $bid =   $_POST['bid'];
//   $addrs_1 = mysqli_real_escape_string($con, $_POST['addrs_1']);
//   $addrs_2 = mysqli_real_escape_string($con, $_POST['addrs_2']);
//   $addrs_3 = mysqli_real_escape_string($con, $_POST['addrs_3']);
//   $pin_code = mysqli_real_escape_string($con, $_POST['pin_code']);
//   $gst_no = mysqli_real_escape_string($con, $_POST['gst_no']);
//   $sessionid = $_SESSION['ERP_SESS_ID'];
//   $approval_status = 2; // which is status of dynamic approval (final_approval)
//   $stage = 0;
//   $remark = mysqli_real_escape_string($con, $_POST['remarks']);

//   $updqry = "UPDATE `pur_address` SET `org_id`='$org_id',`addrss_type`='$addrss_type' ,`sid`='$sid',`did`='$did',`addrs_1`='$addrs_1',`addrs_2`='$addrs_2',`addrs_3`='$addrs_3',`pin_code`='$pin_code',`gst_no`='$gst_no', `created_by`='$sessionid', `final_approval`='$approval_status', `approval_stage`='$stage', `remarks`='$remark' WHERE `id`=" . $id;

//   $updsql = mysqli_query($con, $updqry);

//   $ip_address = $_SERVER['REMOTE_ADDR'];
//   $approve_by = $_SESSION['ERP_SESS_ID'];
//   $approve_dt = date('Y-m-d H:i:s');
//   $apvl_stage = 0;
//   $rej_message = '';
//   $remark_val = 'updated';

//   $hisory_table_insert = "INSERT INTO `pur_address_approval_history` 
//             (`rel_id`, `approve_by`, `approve_dt`, `rej_message`, `dtlmsg`, `remark`, `apvl_stage`, `ip_address`, `status`)
//             VALUES (
//                 '$id',
//                 '$approve_by',
//                 '$approve_dt',
//                 '$rej_message',
//                 '$remark',
//                 '$remark_val',
//                 '$apvl_stage',
//                 '$ip_address',
//                 '0'
//             )";


//   $history_sql = mysqli_query($con, $hisory_table_insert);

//   if ($history_sql) {
//     echo "<script>
//     alert('Address details updated successfully');
//     window.location.href = 'mngaddress.php';
//     </script>";
//     exit;
//   }
// }
?>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
  $id = $_GET['id'];
  $fetch = mysqli_query($con, "SELECT x.*,y.`sname`,z.`distname`,a.`organisation` FROM `pur_address` x,`prj_state` y,`prj_district` z,`prj_organisation` a where x.`sid`=y.`id` AND x.`org_id`=a.`id` AND x.`did`=z.`id` AND x.`id`=" . $id);
  $row = mysqli_fetch_object($fetch);
}
?>





<div id="wrapper">
  <div id="page-wrapper">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h4 class="alert-success p-3 fw-bolder text-center">
          <?php if (isset($_GET['id'])) {
            echo "Update Address Details";
          } else {
            echo "Add Address";
          } ?>
          <span class="float-right list_icon mt-1">
            <a href="javascript:history.back();"><i class="fa-duotone fa-square-left fa-xl"></i></a>
          </span>
        </h4>
      </div>
      <!-- /.col-lg-12 -->
      <?php if (isset($msg)) {
        echo "<i style=color:#33D15B;>" . $msg . "</i>";
      } ?>
    </div>

    <!-- /.row -->
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
          <div class="panel-body p-1">

            <form id="addressForm" name="form" method="post" action="process_address.php" class="forms-sample">

              <?php if (isset($_GET['id'])) { ?>
                <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
              <?php } ?>

              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="">Organisation <span style="color:red">*</span></label>
                    <select name="org_id" id="org_id" class="form-control select2">
                      <?php if ($row) { ?>
                        <option value="<?php echo $row->org_id; ?>"><?php echo $row->organisation; ?></option>
                      <?php } ?>
                      <option value="">--Select--</option>
                      <?php
                      $orgn = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status` = '1'");
                      while ($roworg = mysqli_fetch_object($orgn)) {
                        echo "<option value='" . $roworg->id . "'>" . $roworg->organisation . "</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="addrss_type">Address Type <span style="color:red">*</span></label>
                    <select name="addrss_type" id="addrss_type" class="form-control select2">
                      <?php if ($row) { ?>
                        <option value="<?php echo $row->addrss_type; ?>"><?php echo $row->addrss_type; ?></option>
                      <?php } ?>
                      <option value="">--Select--</option>
                      <option value="Billing Address">Billing Address</option>
                      <option value="Shipping Address">Shipping Address</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-2">
                  <div class="form-group">
                    <label for="sname">State Name <span style="color:red">*</span></label>
                    <select name="sid" class="form-control select2" id="sid" onchange="checkBillingAddress()">

                      <?php
                      if (isset($_GET['id'])) { // Only for Update Purpose
                      
                        echo '<option value="' . $row->sid . '">' . $row->sname . '</option>';
                      }
                      ?>

                      <option value="">--Select State--</option>
                      <?php
                      $prjqry = "SELECT * FROM `prj_state` where `status`='1' ORDER BY `id`";
                      $fetprjqry = mysqli_query($con, $prjqry);

                      while ($getprj = mysqli_fetch_object($fetprjqry)) {
                        echo '<option value="' . $getprj->id . '">' . $getprj->sname . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                </div>

                <div class="col-lg-2">
                  <div class="form-group">
                    <label for="distname">District Name <span style="color:red">*</span></label>
                    <select name="did" class="form-control select2" id="did">
                      <?php
                      if (isset($_GET['id'])) {
                        $sid = $row->sid;
                        $did = $row->did;

                        $distqry = "SELECT * FROM `prj_district` WHERE `sid`='$sid' AND `status`='1' ORDER BY distname";
                        $fetdist = mysqli_query($con, $distqry);

                        while ($getdist = mysqli_fetch_object($fetdist)) {
                          $selected = ($getdist->id == $did) ? "selected" : "";
                          echo '<option value="' . $getdist->id . '" ' . $selected . '>' . $getdist->distname . '</option>';
                        }
                      }
                      ?>
                      <option value="">--Select District--</option>
                    </select>
                  </div>
                </div>

              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="addrs_1">Address Line 1 <span style="color:red">*</span></label>
                    <input type="text" name="addrs_1" value="<?php if (isset($_GET['id'])) {
                      echo $row->addrs_1;
                    } ?>" id="addrs_1" class="form-control" autocomplete="off" placeholder="Address Line 1">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="addrs_2">Address Line 2</label>
                    <input type="text" name="addrs_2" value="<?php if (isset($_GET['id'])) {
                      echo $row->addrs_2;
                    } ?>" id="addrs_2" class="form-control" autocomplete="off" placeholder="Address Line 2">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="addrs_3">Address Line 3</label>
                    <input type="text" name="addrs_3" value="<?php if (isset($_GET['id'])) {
                      echo $row->addrs_3;
                    } ?>" id="addrs_3" class="form-control" autocomplete="off" placeholder="Address Line 3">
                  </div>
                </div>
              </div>
              <div class="col-lg-12">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="pin_code">PIN Code <span style="color:red">*</span> <span id='verifyyy'></span></label>
                    <input type="text" name="pin_code" value="<?php if (isset($_GET['id'])) {
                      echo $row->pin_code;
                    } ?>" onkeyup="this.value=this.value.replace(/[^\d.]+/g,'')" autocomplete="off" id="pin_code"
                      class="form-control" autocomplete="off" placeholder="PIN Code" maxlength="6">
                  </div>
                </div>

                <script>
                  document.getElementById("pin_code").addEventListener("blur", function () {
                    let pincode = this.value.trim();
                    let verifySpan = document.getElementById("verifyyy");

                    // reset span
                    verifySpan.textContent = "";

                    // Step 1: check if exactly 6 digits
                    if (pincode.length !== 6 || isNaN(pincode)) {
                      verifySpan.textContent = "❌";
                      verifySpan.style.color = "red";
                      return;
                    }

                    // Step 2: validate with API
                    fetch("https://api.postalpincode.in/pincode/" + pincode)
                      .then(response => response.json())
                      .then(data => {
                        if (data[0].Status === "Success") {
                          verifySpan.textContent = "✔️";
                          verifySpan.style.color = "green";
                        } else {
                          verifySpan.textContent = "❌";
                          verifySpan.style.color = "red";
                        }
                      })
                      .catch(() => {
                        verifySpan.textContent = "⚠️";
                        verifySpan.style.color = "orange";
                      });
                  });
                </script>

                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="gst_no">GST No <span style="color:red">*</span></label>
                    <input type="text" name="gst_no" value="<?php if (isset($_GET['id'])) {
                      echo $row->gst_no;
                    } ?>" id="gst_no" class="form-control" autocomplete="off" placeholder="GST No."
                      style="text-transform:uppercase" maxlength="15">
                  </div>
                </div>

                <div class="col-lg-4">
                  <div class="form-group">
                    <label for="remarks">Remarks <span style="color:red">*</span></label>
                    <textarea name="remarks" id="remarks" class="form-control"><?php if (isset($_GET['id'])) {
                      echo $row->remarks;
                    } ?></textarea>
                  </div>
                </div>

              </div>
              <!--  -->

              <!-- <input type="hidden" name="form_type" value="<?php //echo isset($_GET['id']) ? 'upusrsbmt' : 'usrsbmt'; ?>"> -->

              <input type="submit" name="<?php echo isset($_GET['id']) ? 'upusrsbmt' : 'usrsbmt'; ?>" id="usrsbmt"
                value="<?php echo isset($_GET['id']) ? 'UPDATE' : 'SUBMIT'; ?>" class="btn btn-success mr-2"
                style="float:right;">
              <!-- END OF ADDRESS DETAILS -->
            </form>

          </div>
        </div>
        <!-- //Body Ends Here -->
      </div>
      <!-- /.row -->
    </div>
  </div>
</div>

<script>
  $(document).ready(function () {
    $("#gst_no").on("blur", function () {
      var gst_no = $(this).val().trim().toUpperCase();

      if (gst_no === "") {
        // alert("Please enter GST number");
        return;
      } else if (gst_no.length !== 15) {
        alert("GST number must be exactly 15 characters long");
        return;
      }

      var stateCode = gst_no.substring(0, 2);
      var panPart = gst_no.substring(2, 12);
      var entity = gst_no.charAt(12);
      var defaultZ = gst_no.charAt(13);
      var checksum = gst_no.charAt(14);

      // 1️⃣ State code validation
      if (!/^[0-9]{2}$/.test(stateCode)) {
        alert("First two characters must be numeric (state code)");
        return;
      } else if (parseInt(stateCode) < 1 || parseInt(stateCode) > 37) {
        alert("Invalid state code — must be between 01 and 37");
        return;
      }

      // 2️⃣ PAN format validation
      if (!/^[A-Z]{5}[0-9]{4}[A-Z]$/.test(panPart)) {
        alert("Invalid PAN format in GST number (positions 3–12)");
        return;
      }

      // 3️⃣ Entity number validation
      if (!/^[1-9A-Z]$/.test(entity)) {
        alert("13th character (entity number) must be alphanumeric (1–9 or A–Z)");
        return;
      }

      // 4️⃣ 14th character validation
      if (defaultZ !== 'Z') {
        alert("14th character must be 'Z'");
        return;
      }

      // 5️⃣ Checksum validation (format only)
      if (!/^[0-9A-Z]$/.test(checksum)) {
        alert("15th character (checksum) must be alphanumeric");
        return;
      }

      // ✅ All good
      // alert("Valid GST Number!");
    });
  });
</script>

<script>
  function checkBillingAddress() {
    var sid = $('#sid').val();
    var org_id = $('#org_id').val(); // assuming org_id is in a hidden field

    // Only check when address_type is 'Billing Address'
    var addrss_type = $('#addrss_type').val(); // assuming you have this select/input

    if (addrss_type === 'Billing Address' && sid && org_id) {
      $.ajax({
        url: 'check_billing_address.php',
        type: 'POST',
        data: { sid: sid, org_id: org_id },
        success: function (response) {
          if (response.trim() === 'exists') {
            alert('A Billing Address for this State and Organisation already exists!');
            $('#sid').val('').trigger('change'); // reset selection
          }
        }
      });
    }
  }
</script>


<script>
  // Form Validation
  $(document).ready(function () {
    $("#usrsbmt").click(function () {
      var org_id = $("#org_id").val();
      var addrss_type = $("#addrss_type").val();
      var sid = $("#sid").val();
      var did = $("#did").val();
      var gst_no = $("#gst_no").val().trim().toUpperCase();
      var pin_code = $("#pin_code").val();
      var remarks = $("#remarks").val();
      let add1 = document.getElementById("addrs_1").value.trim();
      let add2 = document.getElementById("addrs_2").value.trim();
      let add3 = document.getElementById("addrs_3").value.trim();


      // if(addrss_type == 'billing address'){
      //   org_id  and state id check from data base if exist in address type then return false 
      // }




      // if (gst_no === "") {
      //   alert("Please enter GST number");
      // } else if (gst_no.length !== 15) {
      //   alert("GST number must be exactly 15 characters long");
      // } else {
      //   // Step-by-step pattern checks
      //   var stateCode = gst_no.substring(0, 2);
      //   var panPart = gst_no.substring(2, 12);
      //   var entity = gst_no.charAt(12);
      //   var defaultZ = gst_no.charAt(13);
      //   var checksum = gst_no.charAt(14);

      //   // 1️⃣ State code check (must be numeric and 01–37)
      //   if (!/^[0-9]{2}$/.test(stateCode)) {
      //     alert("First two characters must be numeric (state code)");
      //   } else if (parseInt(stateCode) < 1 || parseInt(stateCode) > 37) {
      //     alert("Invalid state code — must be between 01 and 37");
      //   }

      //   // 2️⃣ PAN pattern check (5 letters + 4 digits + 1 letter)
      //   else if (!/^[A-Z]{5}[0-9]{4}[A-Z]$/.test(panPart)) {
      //     alert("Invalid PAN format in GST number (positions 3–12)");
      //   }

      //   // 3️⃣ Entity code check (13th char)
      //   else if (!/^[1-9A-Z]$/.test(entity)) {
      //     alert("13th character (entity number) must be alphanumeric (1–9 or A–Z)");
      //   }

      //   // 4️⃣ Default 'Z' check (14th char)
      //   else if (defaultZ !== 'Z') {
      //     alert("14th character must be 'Z'");
      //   }

      //   // 5️⃣ Checksum character check (15th char)
      //   else if (!/^[0-9A-Z]$/.test(checksum)) {
      //     alert("15th character (checksum) must be alphanumeric");
      //   }

      //   // ✅ Everything looks fine
      //   else {
      //     alert("Valid GST Number!");
      //   }
      // }


      // Checking for Blank Fields.
      if (org_id == '') {
        $("#org_id").next(".select2-container").find(".select2-selection").css("border", "2px solid #ec1313");
        alert("Select Organisation.");
        $("#org_id").focus();
        setTimeout(function () {
          $("#org_id").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      } else if (addrss_type == '') {
        $("#org_id").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");

        $("#addrss_type").next(".select2-container").find(".select2-selection").css("border", "2px solid #ec1313");
        alert("Select Address Type.");
        $("#addrss_type").focus();
        setTimeout(function () {
          $("#addrss_type").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      } else if (sid == '') {
        $("#org_id, #addrss_type").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");

        $("#sid").next(".select2-container").find(".select2-selection").css("border", "2px solid #ec1313");
        alert("Select State Name.");
        $("#sid").focus();
        setTimeout(function () {
          $("#sid").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      } else if (did == '') {
        $("#org_id, #addrss_type, #sid").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");

        $("#did").next(".select2-container").find(".select2-selection").css("border", "2px solid #ec1313");
        alert("Select District Name.");
        $("#did").focus();
        setTimeout(function () {
          $("#did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      }
      else if (add1 === "" && add2 === "" && add3 === "") {
        alert("Please fill at least one Address Line");
        return false;
      }


      else if (pin_code == '') {
        $("#org_id, #addrss_type, #sid, #did ,#id_addrs_1").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        $("#gst_no").css("border", "1px solid #D3D3D3");

        $("#pin_code").css("border", "2px solid #ec1313");
        alert("Enter Pin Code.");
        $("#pin_code").focus();
        setTimeout(function () {
          $("#pin_code").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      }


      else if (pin_code.length != 6) {
        $("#org_id, #addrss_type, #sid, #did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        $("#gst_no").css("border", "1px solid #D3D3D3");

        $("#pin_code").css("border", "2px solid #ec1313");
        alert("Pin Code Should be in 6 Numbers.");
        $("#pin_code").focus();
        setTimeout(function () {
          $("#pin_code").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      }



      else if (gst_no == '') {
        $("#org_id, #addrss_type, #sid, #did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        // Note: No need to reset address lines since they're commented out.

        $("#gst_no").css("border", "2px solid #ec1313");
        alert("Enter GST No.");
        $("#gst_no").focus();
        setTimeout(function () {
          $("#gst_no").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      }



      // else if (isNaN(gst_no.charAt(0))) {
      //   $("#org_id, #addrss_type, #sid, #did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");

      //   $("#gst_no").css("border", "2px solid #ec1313");
      //   alert("First Two Characters Should Be In Numbers.");
      //   $("#gst_no").focus();
      //   setTimeout(function () {
      //     $("#gst_no").css("border", "1px solid #D3D3D3");
      //   }, 3000);
      //   return false;
      // } 



      // else if (isNaN(gst_no.charAt(1))) {
      //   $("#org_id, #addrss_type, #sid, #did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");

      //   $("#gst_no").css("border", "2px solid #ec1313");
      //   alert("First Two Characters Should Be In Numbers.");
      //   $("#gst_no").focus();
      //   setTimeout(function () {
      //     $("#gst_no").css("border", "1px solid #D3D3D3");
      //   }, 3000);
      //   return false;
      // } 



      // else if (gst_no.length != 15) {
      //   $("#org_id, #addrss_type, #sid, #did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");

      //   $("#gst_no").css("border", "2px solid #ec1313");
      //   alert("Maximum 15 Characters Are Allowed");
      //   $("#gst_no").focus();
      //   setTimeout(function () {
      //     $("#gst_no").css("border", "1px solid #D3D3D3");
      //   }, 3000);
      //   return false;
      // } 


      else if ($.trim(remarks) == '' || /^\s/.test(remarks)) {
        $("#remarks").css("border", "2px solid #ec1313");
        alert("Enter valid Remarks (no leading spaces or only spaces).");
        $("#remarks").focus();
        setTimeout(function () {
          $("#remarks").css("border", "1px solid #D3D3D3");
        }, 3000);
        return false;
      }

      else {
        // Reset all borders on success (optional, but good to clean up before submit)
        $("#org_id, #addrss_type, #sid, #did").next(".select2-container").find(".select2-selection").css("border", "1px solid #D3D3D3");
        $("#gst_no, #pin_code").css("border", "1px solid #D3D3D3");
        return true;
      }
    });
  });
</script>
<script>
  $(document).ready(function () {
    $("#sid").change(function () {
      var state_id = $(this).val();
      if (state_id != "") {
        $.ajax({
          url: "get_districts.php",
          data: { s_id: state_id },
          type: 'POST',
          success: function (response) {
            var resp = $.trim(response);
            $("#did").html(resp);
          }
        });
      }
    });
  });
</script>

<script>
  $(document).ready(function () {
    $("#addressForm").on("submit", function (e) {
      e.preventDefault();

      var $form = $(this);
      var $btn = $("#usrsbmt");

      // store original button value FIRST
      var originalBtnVal = $btn.val();

      var formData = new FormData(this);

      // append submit button name/value correctly
      formData.append($btn.attr("name"), originalBtnVal);

      $.ajax({
        url: $form.attr("action"),
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,

        beforeSend: function () {
          $btn.prop("disabled", true).val("Please wait...");
        },

        success: function (res) {
          swal(
            {
              title: "Success",
              text: res,
              icon: "success",
              button: "OK"
            },
            function () {
              window.location.href = "mngaddress.php";
            }
          );
        },

        error: function () {
          swal({
            title: "Error",
            text: "Something went wrong. Please try again.",
            icon: "error",
            button: "OK"
          });

          // re-enable on failure
          $btn.prop("disabled", false).val(originalBtnVal);
        }
      });
    });
  });

</script>







<?php require_once('../new_footer.php'); ?>