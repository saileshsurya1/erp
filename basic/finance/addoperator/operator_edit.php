<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include_once('operatorajax.php');
include_once("../../erp_reports/all_activity/function.php");
?>
<?php
error_reporting(0);
$sesuserid = $_SESSION['ERP_SESS_ID'];
$currdate = date('Ymd');
$ip_addrs = $_SERVER['REMOTE_ADDR'];

#Code to Update Operator Details
if (isset($_POST['updatebtn'])) {
      $hid_optr_id = mysqli_real_escape_string($con, $_POST['hidoptrid']);

      # Basic Information
      $optrname = mysqli_real_escape_string($con, strtoupper($_POST['txtoptrname']));
      $fathername = mysqli_real_escape_string($con, strtoupper($_POST['txtfathername']));
      $optrdob = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txtdob'])));
      $optrcontno = mysqli_real_escape_string($con, $_POST['txtcontno']);
      $optraddrs = mysqli_real_escape_string($con, ucwords($_POST['txtaddrs']));
      $optrmsg = mysqli_real_escape_string($con, $_POST['txtmsg']);

      # Project Information
      $orgid = mysqli_real_escape_string($con, $_POST['org']);
      $projname = mysqli_real_escape_string($con, $_POST['selprojname']);
      $subprjname = mysqli_real_escape_string($con, $_POST['selsubprj']);
      $state = mysqli_real_escape_string($con, $_POST['selstate']);
      $dist = mysqli_real_escape_string($con, $_POST['seldist']);
      $block = mysqli_real_escape_string($con, ucwords($_POST['selblock']));
      $gp = mysqli_real_escape_string($con, strtoupper($_POST['selgp']));
      $village = mysqli_real_escape_string($con, strtoupper($_POST['selvillage']));
      $habitatname = mysqli_real_escape_string($con, $_POST['selhabitat']);
      $habitatid = explode("#", $habitatname);
      $habitat = $habitatid[0];

      $unitid = mysqli_real_escape_string($con, $_POST['txtunit']);
      $unithandover = mysqli_real_escape_string($con, $_POST['txtunithandover']);
      $unitassgn = mysqli_real_escape_string($con, $_POST['txtunitassgn']);
      $fromdate = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txtfromdt'])));
      $todate = mysqli_real_escape_string($con, date('Y-m-d', strtotime($_POST['txttodt'])));

      # File Uploads
      $upload_dir = "../images/operatorpayment/";
      $agrmnt_errors = $attachment_errors = [];

      // Fetch existing attachments from DB
      $existing_sql = mysqli_query($con, "SELECT x.agrmnt, y.attachment FROM prj_optr_prjdetails x, prj_optr_bankdetails y WHERE x.optrid = '$hid_optr_id' AND x.optrid = y.optrid");

      $existing_data = mysqli_fetch_assoc($existing_sql);

      $old_agrmnt_files = !empty($existing_data['agrmnt']) ? explode(",", $existing_data['agrmnt']) : [];
      $old_attachment_files = !empty($existing_data['attachment']) ? explode(",", $existing_data['attachment']) : [];

      // Handle new uploads
      $new_agrmnt_files = $new_attachment_files = [];
      handleFileUploads('txtagrmnt', $upload_dir, $new_agrmnt_files, $agrmnt_errors);
      handleFileUploads('txtattachment', $upload_dir, $new_attachment_files, $attachment_errors);

      // Merge old + new only if new files are uploaded
      $agrmnt_paths = !empty($new_agrmnt_files)
            ? implode(",", array_merge($old_agrmnt_files, $new_agrmnt_files))
            : implode(",", $old_agrmnt_files);

      $attachment_paths = !empty($new_attachment_files)
            ? implode(",", array_merge($old_attachment_files, $new_attachment_files))
            : implode(",", $old_attachment_files);

      // ---------- Fetch Existing Files ----------
      try {

            // ======================================= 
            // TRANSACTION START 
            // ======================================= 
            mysqli_begin_transaction($con);

            $fetch_files_sql = mysqli_query($con, "SELECT bankdetails_attach, bhimscrnshot_attch FROM prj_optr_bankdetails WHERE optrid = '$hid_optr_id'");
            if (!$fetch_files_sql) {
                  throw new Exception("Fetching Attachment Details Failed : " . mysqli_error($con));
            }
            $existing_files = mysqli_fetch_assoc($fetch_files_sql);


            $old_bnkdtls_attch = $existing_files['bankdetails_attach'] ? $existing_files['bankdetails_attach'] : '';
            $old_bhimscrnshot_attch = $existing_files['bhimscrnshot_attch'] ? $existing_files['bhimscrnshot_attch'] : '';

            // ---------- New Uploads ----------
            $bnkdtls_attch_file = '';
            $bhimscrnshot_attch_file = '';
            $bnkdtls_error = '';
            $bhimscrnshot_error = '';

            handleSingleFileUpload('bnkdtls_attch', $upload_dir, $bnkdtls_attch_file, $bnkdtls_error);
            handleSingleFileUpload('bhimscrnshot_attch', $upload_dir, $bhimscrnshot_attch_file, $bhimscrnshot_error);

            // ---------- If No New File, Keep Old ----------
            if (empty($bnkdtls_attch_file)) {
                  $bnkdtls_attch_file = $old_bnkdtls_attch;
            }
            if (empty($bhimscrnshot_attch_file)) {
                  $bhimscrnshot_attch_file = $old_bhimscrnshot_attch;
            }

            # Bank Information
            $paymode = mysqli_real_escape_string($con, $_POST['selpaymode']);
            $aadhar = mysqli_real_escape_string($con, $_POST['txtaadharno']);
            $aadharno = base64_encode($aadhar);
            $pannum = mysqli_real_escape_string($con, strtoupper($_POST['txtpanno']));
            $panno = base64_encode($pannum);
            $benfname = mysqli_real_escape_string($con, ucwords($_POST['txtbenfname']));
            $relation = mysqli_real_escape_string($con, ucwords($_POST['txtrelation']));
            $subtype = mysqli_real_escape_string($con, $_POST['selsubtype']);
            $acc_type = mysqli_real_escape_string($con, ucwords($_POST['selacctype']));

            if ($acc_type == 'Domestic') {
                  $bankname = mysqli_real_escape_string($con, strtoupper($_POST['domtic_banknm']));
                  $bankaccnum = mysqli_real_escape_string($con, $_POST['reenter_account_no']);
                  $bankaccno = base64_encode($bankaccnum);
                  $branch_nm = mysqli_real_escape_string($con, $_POST['domtic_branchnam']);
                  $ifscno = mysqli_real_escape_string($con, $_POST['domtic_ifsc']);
            } else if ($acc_type == 'International') {
                  $bankname = mysqli_real_escape_string($con, strtoupper($_POST['intrntnal_banknm']));
                  $bankaccnum = mysqli_real_escape_string($con, $_POST['reenter_intrnal_account_no']);
                  $bankaccno = base64_encode($bankaccnum);
                  $branch_nm = mysqli_real_escape_string($con, $_POST['intrntnal_branchnam']);
                  $ifscno = mysqli_real_escape_string($con, ucwords($_POST['swift_code']));
            }

            #-----------------Update Queries------------------

            $masterUpdate = "UPDATE `prj_optr_master` SET `operatorname`='$optrname', `operatorfathername`='$fathername', `operatordob`='$optrdob', `operatorcontact`='$optrcontno', `operatoraddrs`='$optraddrs', `operatormsg` = '$optrmsg', `orgid`='$orgid', `prjid` = '$projname', `subprjid` = '$subprjname', `enteredby`='$sesuserid', `approvalstatus`='0', `stage_no` = '0', `holdstatus`='0' WHERE `status`='1' AND `operatorid`='$hid_optr_id'";
            $mstr_updated = mysqli_query($con, $masterUpdate);
            if (!$mstr_updated) {
                  throw new Exception("Master Update Failed: " . mysqli_error($con));
            }

            $prjDetailsUpdate = "UPDATE `prj_optr_prjdetails` SET `orgid`='$orgid', `prjid`='$projname', `subprjid`='$subprjname', `stateid`='$state', `distid`='$dist', `blockid`='$block', `gpid`='$gp', `villageid`='$village', `habitatid`='$habitat', `unitid`='$unitid', `unithandover`='$unithandover', `unitassigned`='$unitassgn', `fromdate`='$fromdate', `todate`='$todate', `agrmnt` = '$agrmnt_paths' WHERE `optrid`='$hid_optr_id'";
            $proj_updated = mysqli_query($con, $prjDetailsUpdate);
            if (!$proj_updated) {
                  throw new Exception("Project Details Update Failed: " . mysqli_error($con));
            }


            $prjBankInsert = "UPDATE `prj_optr_bankdetails` SET `paymentmode` = '$paymode', `aadharno`='$aadharno', `pan`='$panno', `subtype` = '$subtype', `accunt_type` = '$acc_type', `bankname`='$bankname', `branchnam` = '$branch_nm', `bankaccntno`='$bankaccno', `bankifsc`='$ifscno', `beneficiaryname`='$benfname',`relationship`='$relation', `attachment` = '$attachment_paths', `bankdetails_attach` = '$bnkdtls_attch_file', `bhimscrnshot_attch` = '$bhimscrnshot_attch_file' WHERE `optrid`='$hid_optr_id'";
            $bank_updated = mysqli_query($con, $prjBankInsert);
            if (!$bank_updated) {
                  throw new Exception("Bank Details Update Failed: " . mysqli_error($con));
            }

            $sqlApproval = "INSERT INTO `prj_optr_approval_details`(`optrid`, `approvaldate`, `approvalstatus`, `stage_no`, `message`, `ip_addrs`, `approvedby`, `remarks`, `group_id`)  VALUES ('$hid_optr_id', NOW(), '0', '0','$optrmsg','$ip_addrs', '$sesuserid', 'Updated','1')";
            $insertApproval = mysqli_query($con, $sqlApproval);
            if (!$insertApproval) {
                  throw new Exception("History Insert Failed: " . mysqli_error($con));
            }

            $url = 'finance/addoperator/operator_pending.php';
            $menuid = getMenuById($con, $url);
            $deptid = getdeptid($con, $sesuserid);
            $stage_no = 0;
            $status = 0;
            $reqst_amt = '';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $projname, $subprjname, $deptid, $reqst_amt, $sesuserid);
            $notificationmsg = "New Operator with Reff No:" . $hid_optr_id . " Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " is pending for 1st stage approval";
            sendWfnotification($con, $notificationmsg, $hid_optr_id, "Operator Registration", '', '', $employeeid, "finance/addoperator/operator_view.php?opid=" . base64_encode($hid_optr_id) . "&pgnm=pending", $sesuserid);
            // All Activity Details | SANTOSH
            $module = "Finance";
            $sub_module = "Operator Payment";
            $sub_sub_module = "UPDATE OPERATOR";
            $sub_sub_module2 = "N/A";
            $sts_dtls = "Updated"; // put action status details
            $module_dtls = "finance/addoperator/operator_view.php?opid=" . $hid_optr_id;
            storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sesuserid, $sub_sub_module, $sub_sub_module2);
            //End
            mysqli_commit($con);
            echo "<script>alert('Operator Data Updated successfully!');window.location.replace('operator_list.php');</script>";
      } catch (Exception $e) {

            mysqli_rollback($con);

            echo "<script>
            alert('Transaction Failed : " . addslashes($e->getMessage()) . "');
            window.location = 'add_operator.php';
          </script>";
      }
}
?>

<?php
#Record Updating Block (Get Operator ID from URl)
if (isset($_GET['opid']) && $_GET['opid'] != "") {
      //$rowid = base64_decode($_GET['id']); 
      $optrid = base64_decode($_GET['opid']);

      #Fetching Operator Master Data from `prj_optr_master` Table
      $sqlmaster =  "SELECT * FROM `prj_optr_master` WHERE `operatorid`='$optrid'";
      $masterdata = mysqli_query($con, $sqlmaster);
      $rows = mysqli_num_rows($masterdata);
      if ($rows == 1) {
            while ($masterresult = mysqli_fetch_object($masterdata)) {
                  $operatorname = $masterresult->operatorname;
                  $operatorfathername = $masterresult->operatorfathername;
                  $operatordob = date('d-m-Y', strtotime($masterresult->operatordob));
                  $operatorcontact = $masterresult->operatorcontact;
                  $operatoraddrs = $masterresult->operatoraddrs;
            }
      }
      #-----------------------------------------------------

      #Fetching Operator Project Data from `prj_optr_prjdetails` Table
      $fetchsql =  "SELECT * FROM `prj_optr_prjdetails` WHERE `optrid`='$optrid'";
      $arrdata = mysqli_query($con, $fetchsql);
      $num_rows = mysqli_num_rows($arrdata);
      if ($num_rows == 1) {
            while ($results = mysqli_fetch_object($arrdata)) {

                  $orgid = $results->orgid;
                  $prjid = $results->prjid;
                  $subprjid = $results->subprjid;

                  $stateid = $results->stateid;
                  $distid = $results->distid;

                  $blockid = $results->blockid;
                  $gpid = $results->gpid;

                  $villageid = $results->villageid;
                  $habitatid = $results->habitatid;

                  $totalunit = $results->unitid;
                  $unithandover = $results->unithandover;
                  $unitassigned = $results->unitassigned;
                  $agrmnt = $results->agrmnt;

                  $fromdate = date('d-m-Y', strtotime($results->fromdate));
                  $todate = date('d-m-Y', strtotime($results->todate));
            }
      }
      #-----------------------------------------------------
      // for getting total unit assign and unit available
      $unitdata = getTotalUnitAssignAvailable($con, $prjid, $subprjid, $stateid, $distid, $blockid, $gpid, $villageid, $habitatid);

      #Fetching Operator Bank Accounts Details from `prj_optr_bankdetails` Table
      $sqlbank =  "SELECT * FROM `prj_optr_bankdetails` WHERE `optrid`='$optrid'";
      $bankdata = mysqli_query($con, $sqlbank);
      $numrows = mysqli_num_rows($bankdata);
      if ($numrows == 1) {
            while ($bankresult = mysqli_fetch_object($bankdata)) {
                  $paymentmode = $bankresult->paymentmode;

                  $aadharno = base64_decode($bankresult->aadharno);
                  $panno = base64_decode($bankresult->pan);
                  $attachment = $bankresult->attachment;
                  $subtypes = $bankresult->subtype;
                  $beneficiaryname = $bankresult->beneficiaryname;
                  $acctype = $bankresult->accunt_type;
                  $relationship = $bankresult->relationship;
                  $bankaccntno = base64_decode($bankresult->bankaccntno);
                  $bankname = $bankresult->bankname;
                  $branchnam = $bankresult->branchnam;
                  $bankifsc = $bankresult->bankifsc;
                  $attachment = $bankresult->attachment;
                  $bankdetailsattch = $bankresult->bankdetails_attach;
                  $bhimscrnattach = $bankresult->bhimscrnshot_attch;
            }
      }
      #-----------------------------------------------------
} ?>
<style type="text/css">
      .form-control {
            border-radius: 0px;
      }

      label {
            font-weight: 100
      }

      .bg-heading {
            background: #31708f;
            color: #fff;
            padding: 3px;
      }

      .password-wrapper {
            position: relative;
      }

      .password-wrapper input {
            padding-right: 40px;
            /* space for eye icon */
      }

      .toggle-eye {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
      }

      .toggle-eye:hover {
            color: #000;
      }

      .masked-input {
            -webkit-text-security: disc;
            text-security: disc;
            /* fallback */
      }
</style>

<title>Update Operator: Suryam Group</title>
<div id="page-wrapper">
      <section class="top-sec">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="alert-success p-1 fw-bolder text-center">UPDATE OPERATOR
                              <span class="float-right list_icon ">
                                    <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-sx"></i></a>
                              </span>
                        </h4>
                  </div>
            </div>
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                              <div class="panel-body p-1">
                                    <form class="well well-sm" method="POST" enctype="multipart/form-data" id="frmOptr">

                                          <div class="row">
                                                <div class="col-lg-12">
                                                      <h6 class="bg-heading">Basic Information</h6>
                                                </div>
                                          </div>

                                          <section style="border:1px solid #ddd; padding:5px">
                                                <div class="row">
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="project">Operator Name</label>
                                                                  <input type="text" class="form-control" placeholder="Operator Name" name="txtoptrname" id="txtoptrname" autocomplete="off" value="<?= $operatorname; ?>">
                                                                  <strong style="color:red;font-size: 12px;" id="oprtermsg"></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="subprj">Father's Name</label>
                                                                  <input type="text" class="form-control" placeholder="Father's Name" name="txtfathername" id="txtfathername" autocomplete="off" value="<?= $operatorfathername; ?>">
                                                                  <strong style="color:red;font-size: 12px;" id="fathermsg"></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Date of Birth</label>
                                                                  <div class="input-group date datetimepicker">
                                                                        <input type='text' name='txtdob' id='txtdob' class='form-control' placeholder='dd-mm-yyyy' value="<?= $operatordob; ?>" autocomplete='off'>
                                                                        <span class="input-group-addon">
                                                                              <span class="glyphicon glyphicon-calendar"></span>
                                                                        </span>
                                                                  </div>
                                                                  <strong style="color:red;font-size: 12px;" id="dobmsg"></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Contact No</label>
                                                                  <input type="text" class="form-control" placeholder="Contact No" name="txtcontno" id="txtcontno" maxlength="10" pattern="[1-9]{1}[0-9]{9}" autocomplete="off" value="<?= $operatorcontact; ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                                                                  <span style="color:#888; font-size:10px">Hint:10 digit number</span>
                                                                  <strong style="color:red;font-size: 12px;" id="contctmsg"></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-4">
                                                            <div class="form-group">
                                                                  <label for="rate">Permanent Address</label>
                                                                  <textarea class="form-control w-100" name="txtaddrs" id="txtaddrs" autocomplete="off"> <?= $operatoraddrs; ?> </textarea>
                                                                  <strong style="color:red;font-size: 12px;" id="addrsmsg"></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-12">
                                                            <div class="form-group">
                                                                  <label for="rate">Message</label>
                                                                  <textarea class="form-control w-100" name="txtmsg" id="txtmsg" value="" autocomplete="off" placeholder="Any Message" style="resize: none;"> </textarea>
                                                                  <strong style="color:red;font-size: 12px;" id="msgbox"></strong>
                                                            </div>
                                                      </div>
                                                </div>
                                          </section>

                                          <div class="row">
                                                <div class="col-lg-12">
                                                      <h6 class="bg-heading">Professional Information</h6>
                                                </div>
                                          </div>

                                          <section style="border:1px solid #ddd; padding:5px">
                                                <div class="row">
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="org">Organisation Name</label>

                                                                  <select class="form-control select2" name="org" id="org" required>
                                                                        <?php
                                                                        $sql2 = "SELECT DISTINCT x.orgn_name, y.organisation FROM `prj_order` x JOIN `prj_organisation` y ON x.`orgn_name` = y.`id` AND x.approve_status !=6 AND y.`status` = '1' ORDER BY y.organisation";
                                                                        $result1 = mysqli_query($con, $sql2);

                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($orgdata = mysqli_fetch_object($result1)) {
                                                                                    if ($orgid == $orgdata->orgn_name) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$orgdata->orgn_name' $selcted>$orgdata->organisation</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='orgmsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="project">Project Name</label>
                                                                  <select class='form-control select2' name='selprojname' id='selprojname' required onchange='getProjectName()'>
                                                                        <?php
                                                                        // $sql1 = "SELECT id, pname FROM `prj_project` WHERE id='$prjid' AND status='1'";
                                                                        // $result1 = mysqli_query($con, $sql1);
                                                                        // $selected_id = null;

                                                                        // if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                        //       while ($projdata = mysqli_fetch_object($result1)) {
                                                                        //             $selected_id = $projdata->id;
                                                                        //             echo "<option value='$projdata->id' selected>$projdata->pname</option>";
                                                                        //       }
                                                                        // }

                                                                        $sql1 = "SELECT DISTINCT x.project_name,y.pname FROM `prj_order` x JOIN `prj_project` y ON x.project_name = y.id  WHERE x.`orgn_name` = '$orgid' AND x.approve_status !=6 AND y.status='1' ORDER BY y.pname";
                                                                        $result1 = mysqli_query($con, $sql1);

                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($projdata = mysqli_fetch_object($result1)) {
                                                                                    if ($prjid == $projdata->project_name) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$projdata->project_name' $selcted>$projdata->pname</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <input type="hidden" name="hidprjname" id="hidprjname" readonly />
                                                                  <strong style='color:red;font-size: 12px;' id='projmsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="subprj">Sub Project</label>
                                                                  <select class='form-control select2' name='selsubprj' id='selsubprj' required onchange='getSubProjectName()'>
                                                                        <?php
                                                                        $unqidsql = mysqli_query($con, "SELECT unique_id FROM `prj_order` WHERE project_name = '$prjid'");
                                                                        $unique_ids = [];
                                                                        while ($row = mysqli_fetch_assoc($unqidsql)) {
                                                                              $unique_ids[] = "'" . mysqli_real_escape_string($con, $row['unique_id']) . "'";
                                                                        }

                                                                        if (!empty($unique_ids)) {
                                                                              $unique_ids_str = implode(",", $unique_ids);

                                                                              // Query subprojects with matching unique_ids
                                                                              $sql2 = "SELECT DISTINCT x.sp_name,y.spname FROM `prj_order_details` x,`prj_subproject` y WHERE x.`unique_id` IN ($unique_ids_str) AND x.sp_name=y.id AND x.status='1'";
                                                                              $result2 = mysqli_query($con, $sql2);

                                                                              if (mysqli_num_rows($result2) > 0) {
                                                                                    echo "<option value=''>--Select--</option>";

                                                                                    while ($subprojdata = mysqli_fetch_object($result2)) {
                                                                                          if ($subprjid == $subprojdata->sp_name) $selcted = 'selected';
                                                                                          else $selcted = '';
                                                                                          echo "<option value='{$subprojdata->sp_name}' $selcted>{$subprojdata->spname}</option>";
                                                                                    }
                                                                              } else {
                                                                                    echo "<option value=''>Not Available</option>";
                                                                              }
                                                                        } else {
                                                                              echo "<option value=''>No Unique IDs Found</option>";
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='subprojmsg'></strong>
                                                                  <input type="hidden" name="hidsbprjname" id="hidsbprjname" readonly />
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">State</label>
                                                                  <select class='form-control select2' name='selstate' id='selstate'>
                                                                        <?php
                                                                        $sql1 = "SELECT id, sname FROM `prj_state` WHERE  status='1' ORDER BY sname";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($statedata = mysqli_fetch_object($result1)) {
                                                                                    if ($stateid == $statedata->id) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$statedata->id' $selcted>$statedata->sname</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='statemsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">District</label>
                                                                  <select class='form-control select2' name='seldist' id='seldist'>
                                                                        <?php
                                                                        $sql1 = "SELECT id, distname FROM `prj_district` WHERE sid='$stateid' AND status='1' GROUP BY distname ORDER BY distname";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($distdata = mysqli_fetch_object($result1)) {
                                                                                    if ($distid == $distdata->id) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$distdata->id' $selected>$distdata->distname</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='distmsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Block</label>
                                                                  <select class='form-control select2' name='selblock' id='selblock'>
                                                                        <?php
                                                                        $sql1 = "SELECT id, blockname FROM `prj_block` WHERE did='$distid' AND status='1' GROUP BY blockname ORDER BY blockname";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($blockdata = mysqli_fetch_object($result1)) {
                                                                                    if ($blockid == $blockdata->id) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$blockdata->id' $selcted>$blockdata->blockname</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='blockmsg'></strong>
                                                            </div>
                                                      </div>
                                                </div>

                                                <div class="row">

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">GP</label>
                                                                  <select class='form-control select2' name='selgp' id='selgp'>
                                                                        <?php
                                                                        $sql1 = "SELECT id, gpname FROM `prj_gpanchayat` WHERE bid='$blockid' AND status='1' GROUP BY gpname ORDER BY gpname";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($gpdata = mysqli_fetch_object($result1)) {
                                                                                    if ($gpid == $gpdata->id) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$gpdata->id' $selcted>$gpdata->gpname</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='gpmsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="project">Village</label>
                                                                  <select class='form-control select2' name='selvillage' id='selvillage'>
                                                                        <?php
                                                                        $sql1 = "SELECT id, villagename FROM `prj_village` WHERE gid='$gpid' AND status='1' GROUP BY villagename ORDER BY villagename";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($villagedata = mysqli_fetch_object($result1)) {
                                                                                    if ($villageid == $villagedata->id) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$villagedata->id' $selcted>$villagedata->villagename</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='villagemsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="subprj">Habitat</label>
                                                                  <select class='form-control select2' name='selhabitat' id='selhabitat' onchange='getTotalUnit()'>
                                                                        <?php
                                                                        $sql1 = "SELECT id,habitatname FROM `prj_order_add` WHERE `vid` = '$villageid' AND status='1' GROUP BY habitatname ORDER BY habitatname";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($habitatdata = mysqli_fetch_object($result1)) {
                                                                                    if ($habitatid == $habitatdata->id) $selcted = 'selected';
                                                                                    else $selcted = '';
                                                                                    echo "<option value='$habitatdata->id' $selcted>$habitatdata->habitatname</option>";
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='habitatmsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Unit</label>
                                                                  <input type='text' class='form-control' name='txtunit' id='txtunit' value="<?php echo $totalunit; ?>" readonly />
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Unit Handover</label>
                                                                  <input type='text' class='form-control' name='txtunithandover' id='txtunithandover' value="<?php echo $unithandover; ?>" readonly />
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Unit Assigned</label>
                                                                  <input type='text' class='form-control' name='txtunitassgn' id='txtunitassgn' value="<?php echo $unitassigned; ?>" readonly />
                                                            </div>
                                                      </div>
                                                </div>

                                                <div class="row">

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Total Unit Assigned</label>
                                                                  <input type='text' class='form-control' name='txttotalunitassign' id='txttotalunitassign' value="<?php echo $unitdata['totalUnitassgn']; ?>" readonly />
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Unit Available</label>
                                                                  <input type='text' class='form-control' name='txtunitavailable' id='txtunitavailable' value="<?php echo $unitdata['totalUnitavlble']; ?>" readonly />
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Agreement <span style="color:blue;">(multiple attachment)</span></label><br />

                                                                  <?php
                                                                  // Assume $agrmnt is a comma-separated string of filenames, e.g. "file1.pdf,file2.jpg"
                                                                  $existingFiles = array_filter(explode(',', $agrmnt));
                                                                  if (!empty($existingFiles)) {
                                                                        foreach ($existingFiles as $file) {
                                                                              echo '<a href="' . SITE_URL . '/basic/finance/images/operatorpayment/' . htmlspecialchars($file) . '" target="_blank">' . htmlspecialchars($file) . '</a><br/>';
                                                                        }
                                                                  }
                                                                  ?>

                                                                  <input type="file" class="form-control" name="txtagrmnt[]" id="txtagrmnt" multiple />
                                                                  <span style="font-size:10px;" class="text-primary">Only JPG, JPEG, PNG, PDF files allowed.</span>
                                                                  <strong style='color:red;font-size: 12px;' id='attachmsg'></strong>
                                                            </div>
                                                      </div>
                                                </div>

                                          </section>

                                          <div class="row">
                                                <div class="col-lg-12">
                                                      <h6 class="bg-heading">Other Information</h6>
                                                </div>
                                          </div>

                                          <section style="border:1px solid #ddd; padding:5px">
                                                <div class="row">
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="project">From Date</label>
                                                                  <div class="input-group date datetimepicker">
                                                                        <input type='text' name='txtfromdt' id='txtfromdt' class='form-control' placeholder='dd-mm-yyyy' value="<?= $fromdate; ?>" autocomplete='off'>
                                                                        <span class="input-group-addon">
                                                                              <span class="glyphicon glyphicon-calendar"></span>
                                                                        </span>
                                                                  </div>
                                                                  <strong style="color:red; font-size: 12px;" id="fromdtmsg"></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="subprj">To Date</label>
                                                                  <div class="input-group date datetimepicker">
                                                                        <input type='text' name='txttodt' id='txttodt' class='form-control' placeholder='dd-mm-yyyy' value="<?= $todate; ?>" autocomplete='off'>
                                                                        <span class="input-group-addon">
                                                                              <span class="glyphicon glyphicon-calendar"></span>
                                                                        </span>
                                                                  </div>
                                                                  <strong style='color:red;font-size: 12px;' id='todtmsg'></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Payment Mode</label>
                                                                  <select class="form-control select2" name="selpaymode" id="selpaymode" style="pointer-events: none;">
                                                                        <option value="">Select</option>
                                                                        <option value="Monthly" <?php if ($paymentmode == "Monthly") echo 'selected'; ?>>Monthly</option>
                                                                        <option value="Quaterly" <?php if ($paymentmode == "Quaterly") echo 'selected'; ?>>Quarterly</option>
                                                                        <option value="Yearly" <?php if ($paymentmode == "Yearly") echo 'selected'; ?>>Yearly</option>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='paymodemsg'></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Aadhar No</label>
                                                                  <input type="text" class="form-control check" name="txtaadharno" id="txtaadharno" maxlength="12" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12);" value="<?= $aadharno; ?>">
                                                                  <span style="color:#888; font-size:10px">Hint:12 digit number</span>
                                                                  <strong style="color:red;font-size: 10px;" id="adhar_nomsg"></strong>
                                                            </div>
                                                      </div>

                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">PAN</label>
                                                                  <input type="text" class="form-control check" name="txtpanno" id="txtpanno" maxlength="10" autocomplete="off" value="<?= $panno; ?>">
                                                                  <span style="color:#888; font-size:10px">Hint:10 digit number</span>
                                                                  <strong style="color:red;font-size: 10px;" id="txtpannomsg"></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Attachment<span style="color:blue;">(multiple attachment) </span></label> <br />
                                                                  <input type="hidden" name="attchfile[]" value="<?= $attachment; ?>">
                                                                  <?php
                                                                  $existingFiles = array_filter(explode(',', $attachment));
                                                                  if (!empty($existingFiles)) {
                                                                        foreach ($existingFiles as $file) {
                                                                              echo '<a href="' . SITE_URL . '/basic/finance/images/operatorpayment/' . htmlspecialchars($file) . '" target="_blank">' . htmlspecialchars($file) . '</a><br/>';
                                                                        }
                                                                  }
                                                                  ?>
                                                                  <input type="file" class="form-control" name="txtattachment[]" id="txtattachment" />
                                                                  <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG,PDF file allowed.</span>
                                                            </div>
                                                      </div>
                                                </div>
                                          </section>
                                          <div class="row">
                                                <div class="col-lg-12">
                                                      <h6 class="bg-heading">Bank Detail Information</h6>
                                                </div>
                                          </div>
                                          <section style="border:1px solid #ddd; padding:5px">
                                                <div class="row">
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Subtypes</label>
                                                                  <!-- <input type="text" class="form-control" name="selsubtype" id="selsubtype" value="<?= $subtypes; ?>" autocomplete="off"> -->
                                                                  <select class='form-control select2' name='selsubtype' id='selsubtype'>
                                                                        <?php
                                                                        $sql1 = "SELECT id, subtypenm FROM `fin_grouping_subtype` WHERE id='$subtypes' AND status='1'";
                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        $selected_id = null;

                                                                        if ($result1 && mysqli_num_rows($result1) > 0) {
                                                                              while ($subtype = mysqli_fetch_object($result1)) {
                                                                                    $selected_id = $subtype->id;
                                                                                    echo "<option value='$subtype->id' selected>$subtype->subtypenm</option>";
                                                                              }
                                                                        }

                                                                        $sql1 = "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith !='' AND lnkwith != 'Indivisual'";

                                                                        $result1 = mysqli_query($con, $sql1);
                                                                        $numrows = mysqli_num_rows($result1);
                                                                        if ($numrows > 0) {
                                                                              while ($subtype = mysqli_fetch_object($result1)) {
                                                                                    if ($subtype->id != $selected_id) {
                                                                                          echo "<option value='$subtype->id'> $subtype->subtypenm </option>";
                                                                                    }
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='subtypemsg'></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="subprj">Beneficiary Name</label>
                                                                  <input type="text" class="form-control" name="txtbenfname" id="txtbenfname" value="<?= $beneficiaryname; ?>" autocomplete="off">
                                                                  <strong style='color:red;font-size: 12px;' id='benifmsg'></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Account Type</label>
                                                                  <select class='form-control select2' name='selacctype' id='selacctype'>
                                                                        <option value="">Select</option>
                                                                        <option value="Domestic" <?php if ($acctype == "Domestic") echo 'selected'; ?>>Domestic</option>
                                                                        <option value="International" <?php if ($acctype == "International") echo 'selected'; ?>>International</option>
                                                                  </select>
                                                                  <strong style='color:red;font-size: 12px;' id='acctypemsg'></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-sm-2">
                                                            <div class="form-group">
                                                                  <label for="rate">Relationship</label>
                                                                  <input type="text" class="form-control" name="txtrelation" id="txtrelation" value="<?= $relationship; ?>" autocomplete="off">
                                                                  <strong style='color:red;font-size: 12px;' id='relationmsg'></strong>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group imgDiv">
                                                                  <label for="bnkdtls_attch">Bank Details</label>
                                                                  <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?= $bankdetailsattch; ?>"><?= $bankdetailsattch; ?></a>
                                                                  <input type="file" name="bnkdtls_attch" id="bnkdtls_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="">
                                                                  <span style="font-size:12px;" class="text-primary">(Upload passbook and cheque book front page )Only JPG,JPEG,PNG Image allowed.</span>
                                                                  <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group imgDiv">
                                                                  <label for="bhimscrnshot_attch">Bhim Screenshot</label>
                                                                  <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?= $bhimscrnattach; ?>"><?= $bhimscrnattach; ?></a>
                                                                  <input type="file" name="bhimscrnshot_attch" id="bhimscrnshot_attch" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">
                                                                  <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                                                                  <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                                                                        <strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                      <!--- Start Domestic--->
                                                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls" style='display: none;'>
                                                            <div class="form-row">
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="domtic_account_no">Account Number</label>
                                                                              <div class="password-wrapper">
                                                                                    <input type="text" class="form-control numbr masked-input check" name="acc_num_masked" id="domtic_account_no" placeholder="Enter Account Number" maxlength="10" inputmode="numeric"
                                                                                          pattern="\d*"
                                                                                          autocomplete="new-password"
                                                                                          oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,18);"
                                                                                          oncopy="return false"
                                                                                          ondrag="return false"
                                                                                          ondrop="return false"
                                                                                          onpaste="return false" value="<?= $bankaccntno; ?>">
                                                                                    <span class="toggle-eye toggleaccunt">
                                                                                          <i class="fa fa-eye eye"></i>
                                                                                    </span>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="reenter_account_no">Re enter Account Number</label>
                                                                              <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" maxlength="10" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?= $bankaccntno; ?>">
                                                                        </div>
                                                                        <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                                                                        </div>
                                                                        <div class="accountMismatchError" style="color: red; font-size: 12px; display: none; text-align: center;">
                                                                              Domestic account numbers do not match.
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="domtic_banknm">Bank Name</label>
                                                                              <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?= $bankname; ?>" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="domtic_branchnam">Branch Name</label>
                                                                              <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" value="<?= $branchnam; ?>" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                                                                        <div class="form-group">
                                                                              <label for="domtic_ifsc">IFSC Code <span style="font-size:12px;" class="text-primary">(maximum 11 Alphanumeric)</span></label>
                                                                              <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" value="<?= $bankifsc; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^a-zA-Z0-9]/g, '')">
                                                                        </div>
                                                                        <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                                                                        </div>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                      <!---- end  Domestic--->
                                                      <!--- Start International--->
                                                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls" style='display: none;'>
                                                            <div class="form-row">
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="intrntnal_account_no">Account Number</label>
                                                                              <div class="password-wrapper">
                                                                                    <input type="text" class="form-control numbr masked-input check" name="intrntnal_account_no" id="intrntnal_account_no" placeholder="Enter Account Number" maxlength="10" autocomplete="off" oninput="this.value = this.value.toUpperCase();" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?= $bankaccntno; ?>">
                                                                                    <span class="toggle-eye toggleaccunt">
                                                                                          <i class="fa fa-eye eye"></i>
                                                                                    </span>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="reenter_intrnal_account_no">Re enter Account Number</label>
                                                                              <input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" maxlength="10" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false" value="<?= $bankaccntno; ?>">
                                                                        </div>
                                                                        <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                                                                        </div>
                                                                        <div class="accountMismatchError" style="color: red; font-size: 12px; display: none; text-align: center;">
                                                                              International account numbers do not match.
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="intrntnal_banknm">Bank Name</label>
                                                                              <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?= $bankname; ?>" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                                        <div class="form-group">
                                                                              <label for="intrntnal_branchnam">Branch Name</label>
                                                                              <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" value="<?= $branchnam; ?>" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                                                                        <div class="form-group">
                                                                              <label for="swift_code">SWIFT Code</label>
                                                                              <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" value="<?= $bankifsc; ?>" autocomplete="off">
                                                                        </div>
                                                                        <div class="col-md-12" id="errorswift_code," style="display:none;" align="center">
                                                                              <strong style="color:red;font-size: 12px;" id="swift_code,msg"></strong>
                                                                        </div>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                      <!--- End International--->
                                                </div>
                                          </section>

                                          <br />

                                          <div class="form-group text-right">
                                                <?php
                                                echo "<button type='submit' class='btn btn-success btn-xs' name='updatebtn' id='updatebtn'> Update </button>";
                                                echo "<input type='hidden' name='hidoptrid' id='hidoptrid' value='$optrid' readonly />";
                                                echo "<input type='hidden' name='hidrowid' id='hidrowid' value='$rowid' readonly />";
                                                ?>
                                          </div>

                                    </form>
                              </div>
                        </div>
                  </div>
            </div>
      </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
      // Form Validation
      $(document).ready(function() {
            $("#updatebtn").click(function() {
                  var oprtrnm = $("#txtoptrname").val();
                  var father_nm = $("#txtfathername").val();
                  var dob = $("#txtdob").val();
                  var contact_no = $("#txtcontno").val();
                  var permant_addrs = $("#txtaddrs").val().trim();
                  var message = $("#txtmsg").val().trim();

                  var org_nm = $("#org").val();
                  var prj_nm = $("#selprojname").val();
                  var subprj_nm = $("#selsubprj").val();
                  var state = $("#selstate").val();
                  var district = $("#seldist").val();
                  var block = $("#selblock").val();
                  var gampach = $("#selgp").val();
                  var village = $("#selvillage").val();
                  var habitat = $("#selhabitat").val();

                  var unitassgn = $("#txtunitassgn");
                  var handover = parseInt($("#txtunithandover").val()) || 0;
                  var avbleunit = parseInt($("#txtunitavailable").val()) || 0;
                  var assigned = parseInt($("#txtunitassgn").val()) || 0;

                  var attach = $("#txtagrmnt").val();
                  var existingAttachments = $("input[name='attchfile[]']").length;
                  var from_dt = $("#txtfromdt").val();
                  var to_dt = $("#txttodt").val();
                  var pay_mode = $("#selpaymode").val();
                  var txtpanno = $("#txtpanno").val();
                  var adhar_no = $("#txtaadharno").val();
                  var relation = $("#txtrelation").val();

                  var subtype = $("#selsubtype").val();
                  var beneficiary_nm = $("#txtbenfname").val();
                  var accunt_type = $("#selacctype").val();
                  var domtic_account_no = $("#domtic_account_no").val();
                  var domtic_banknm = $("#domtic_banknm").val();
                  var domtic_branchnam = $("#domtic_branchnam").val();
                  var domtic_ifsc = $("#domtic_ifsc").val();
                  var intrntnal_account_no = $("#intrntnal_account_no").val();
                  var intrntnal_banknm = $("#intrntnal_banknm").val();
                  var intrntnal_branchnam = $("#intrntnal_branchnam").val();
                  var swift_code = $("#swift_code").val();
                  var bnkdtls_attch = $("#bnkdtls_attch").val();
                  var bhimscrnshot_attch = $("#bhimscrnshot_attch").val();
                  var reqmsg = $("#reqmsg").val();
                  var domtic_reaccount_no = $("#reenter_account_no").val();
                  var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val();

                  function validatePAN(pan) {
                        const panPattern = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
                        return panPattern.test(pan);
                  }

                  function validateADHAR(adhar) {
                        const adharPattern = /^\d{12}$/;
                        return adharPattern.test(adhar);
                  }

                  if (oprtrnm == '') {
                        $('#txtoptrname').css("border", "2px solid #ec1313");
                        $('#oprtermsg').html("Enter operator name !").show().delay(4000).fadeOut();
                        return false;
                  } else if (father_nm == '') {
                        $('#txtfathername').css("border", "2px solid #ec1313");
                        $('#fathermsg').html("Enter Father's name !").show().delay(4000).fadeOut();
                        return false;
                  } else if (dob == '') {
                        $('#txtdob').css("border", "2px solid #ec1313");
                        $('#dobmsg').html("Enter dob !").show().delay(4000).fadeOut();
                        return false;
                  } else if (contact_no == '') {
                        $('#txtcontno').css("border", "2px solid #ec1313");
                        $('#contctmsg').html("Enter Valid contact no. !").show().delay(4000).fadeOut();
                        return false;
                  } else if (permant_addrs == '') {
                        $('#txtaddrs').css("border", "2px solid #ec1313");
                        $('#addrsmsg').html("Enter address here !").show().delay(4000).fadeOut();
                        return false;
                  } else if (message == '') {
                        $('#txtmsg').css("border", "2px solid #ec1313");
                        $('#msgbox').html("Write your message here !").show().delay(4000).fadeOut();
                        return false;
                  } else if (org_nm == '') {
                        $('#org').css("border", "2px solid #ec1313");
                        $('#orgmsg').html("Select Organisation !").show().delay(4000).fadeOut();
                        return false;
                  } else if (prj_nm == '') {
                        $('#selprojname').css("border", "2px solid #ec1313");
                        $('#projmsg').html("Select Project !").show().delay(4000).fadeOut();
                        return false;
                  } else if (subprj_nm == '') {
                        $('#selsubprj').css("border", "2px solid #ec1313");
                        $('#subprojmsg').html("Select Sub Project !").show().delay(4000).fadeOut();
                        return false;
                  } else if (state == '') {
                        $('#selstate').css("border", "2px solid #ec1313");
                        $('#statemsg').html("Select State !").show().delay(4000).fadeOut();
                        return false;
                  } else if (district == '') {
                        $('#seldist').css("border", "2px solid #ec1313");
                        $('#distmsg').html("Select District !").show().delay(4000).fadeOut();
                        return false;
                  } else if (block == '') {
                        $('#selblock').css("border", "2px solid #ec1313");
                        $('#blockmsg').html("Select Block !").show().delay(4000).fadeOut();
                        return false;
                  } else if (gampach == '') {
                        $('#selgp').css("border", "2px solid #ec1313");
                        $('#gpmsg').html("Select Grampanchayat !").show().delay(4000).fadeOut();
                        return false;
                  } else if (village == '') {
                        $('#selvillage').css("border", "2px solid #ec1313");
                        $('#villagemsg').html("Select Village !").show().delay(4000).fadeOut();
                        return false;
                  } else if (habitat == '') {
                        $('#selhabitat').css("border", "2px solid #ec1313");
                        $('#habitatmsg').html("Select Habitat !").show().delay(4000).fadeOut();
                        return false;
                  } else if (handover <= 0) {
                        if (unitassgn.val() === '' || isNaN(assigned) || assigned <= 0) {
                              unitassgn.css("border", "2px solid #ec1313");
                              $('#unitassgnmsg').html("Unit assign cannot be blank or negative!").show().delay(4000).fadeOut();
                              return false;
                        } else if (assigned > handover) {
                              alert("Assigned Unit is more than Handover Unit");
                              unitassgn.val('');
                              return false;
                        } else if (assigned > avbleunit) {
                              alert("Assigned Unit is more than Available Unit");
                              unitassgn.val('');
                              return false;
                        }
                  } else if (from_dt == '') {
                        $('#txtfromdt').css("border", "2px solid #ec1313");
                        $('#fromdtmsg').html("Provide From date !").show().delay(4000).fadeOut();
                        return false;
                  } else if (to_dt == '') {
                        $('#txttodt').css("border", "2px solid #ec1313");
                        $('#todtmsg').html("Provide To date !").show().delay(4000).fadeOut();
                        return false;
                  } else if (pay_mode == '') {
                        $('#selpaymode').css("border", "2px solid #ec1313");
                        $('#paymodemsg').html("Select Payment Mode !").show().delay(4000).fadeOut();
                        return false;
                  } else if (adhar_no == '' || !validateADHAR(adhar_no)) {
                        $("#adhar_nomsg").html("! Invalid Adhar Number Format.").show().delay(6000).fadeOut();
                        //$("#erroraad_no").show().delay(6000).fadeOut();
                        $('#txtaadharno').css("border", "1px solid #ec1313");
                        $('#txtaadharno').focus();
                        return false;
                  } else if (txtpanno == '' || !validatePAN(txtpanno)) {
                        $("#txtpannomsg").html("! Invalid Pan Number Format.").show().delay(6000).fadeOut();
                        //$("#errortxtpanno").show().delay(6000).fadeOut();
                        $('#txtpanno').css("border", "1px solid #ec1313");
                        $('#txtpanno').focus();
                        return false;
                  } else if (subtype == '') {
                        $('#selsubtype').css("border", "2px solid #ec1313");
                        $('#subtypemsg').html("Enter Subtypes !").show().delay(4000).fadeOut();
                        return false;
                  } else if (beneficiary_nm == '') {
                        $('#txtbenfname').css("border", "2px solid #ec1313");
                        $('#benifmsg').html("Enter Benificiary Name !").show().delay(4000).fadeOut();
                        return false;
                  } else if (accunt_type == '') {
                        $('#selacctype').css("border", "2px solid #ec1313");
                        $('#acctypemsg').html("Select Account Type !").show().delay(4000).fadeOut();
                        return false;
                  } else if (accunt_type == 'Domestic' && domtic_account_no == '') {
                        $('#domtic_account_nomsg').html("Enter The Account Number !");
                        $('#errordomtic_account_no').show().delay(6000).fadeOut();
                        $('#domtic_account_no').focus();
                        return false;
                  } else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
                        $('#reenter_account_nomsg').html("Enter The Account Number !");
                        $('#errorreenter_account_no').show().delay(6000).fadeOut();
                        $('#reenter_account_no').focus();
                        return false;
                  } else if (domtic_reaccount_no != domtic_account_no) {
                        $('#reenter_account_nomsg').html("Account number and Re-enter account number dose not match !");
                        $('#errorreenter_account_no').show().delay(6000).fadeOut();
                        $('#reenter_account_no').focus();
                        return false;
                  } else if (accunt_type == 'Domestic' && domtic_banknm == '') {
                        $('#domtic_banknmmsg').html("Enter The Bank Name !");
                        $('#errordomtic_banknm').show().delay(6000).fadeOut();
                        $('#domtic_banknm').focus();
                        return false;
                  } else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
                        $('#domtic_branchnammsg').html("Enter The Branch Name !");
                        $('#errordomtic_branchnam').show().delay(6000).fadeOut();
                        $('#domtic_branchnam').focus();
                        return false;
                  } else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
                        $('#domtic_ifscmsg').html("Enter The IFSC Code !");
                        $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                        $('#domtic_ifsc').focus();
                        return false;
                  } else if (accunt_type == 'International' && intrntnal_account_no == '') {
                        $('#intrntnal_account_nomsg').html("Enter The Account Number !");
                        $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                        $('#intrntnal_account_no').focus();
                        return false;
                  } else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
                        $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
                        $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                        $('#reenter_intrnal_account_no').focus();
                        return false;
                  } else if (intrntnal_reaccount_no != intrntnal_account_no) {
                        $('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number dose not match !");
                        $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                        $('#reenter_intrnal_account_no').focus();
                        return false;
                  } else if (accunt_type == 'International' && intrntnal_banknm == '') {
                        $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
                        $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
                        $('#intrntnal_banknm').focus();
                        return false;
                  } else if (accunt_type == 'International' && intrntnal_branchnam == '') {
                        $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
                        $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
                        $('#intrntnal_branchnam').focus();
                        return false;
                  } else if (accunt_type == 'International' && swift_code == '') {
                        $('#swift_codemsg').html("Enter The SWIFT Code !");
                        $('#errorswift_code').show().delay(6000).fadeOut();
                        $('#swift_code').focus();
                        return false;
                  } else if (relation == '') {
                        $('#txtrelation').css("border", "2px solid #ec1313");
                        $('#relationmsg').html("Fill this field !").show().delay(4000).fadeOut();
                        return false;
                  }
                  // else if (bnkdtls_attch == '') {
                  //   $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
                  //   $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
                  //   $('#bnkdtls_attch').focus();
                  //   return false;
                  // } else if (bhimscrnshot_attch == '') {
                  //   $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
                  //   $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
                  //   $('#bhimscrnshot_attch').focus();
                  //   return false;
                  // }
                  else {
                        return true;
                  }
            });
      });
</script>

<script language="javascript">
      $(document).ready(function() {
            var acctype = '<?php echo $acctype; ?>';

            if (acctype === 'Domestic') {
                  $('#domesticdtls').show();
                  $('#internationaldtls').hide();
            } else if (acctype === 'International') {
                  $('#internationaldtls').show();
                  $('#domesticdtls').hide();
            } else {
                  $('#domesticdtls').hide();
                  $('#internationaldtls').hide();
            }

            $('#selacctype').change(function() {
                  var selectedType = this.value;

                  $('#domesticdtls').hide().find('input, select, textarea').val('');
                  $('#internationaldtls').hide().find('input, select, textarea').val('');

                  if (selectedType === 'Domestic') {
                        $('#domesticdtls').show();
                  } else if (selectedType === 'International') {
                        $('#internationaldtls').show();
                  }
            });

            //Fetching Project Name
            $('#org').on('change', function() {
                  $("#selprojname,#selsubprj,#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var orgVal = $(this).val();
                  if (!orgVal) {
                        return;
                  }

                  $.ajax({
                        url: "operatorajax.php",
                        type: "GET",
                        data: {
                              org_id: orgVal
                        },
                        success: function(data) {

                              if (data && data.trim() !== '') {
                                    $("#selprojname").html(data);
                              } else {
                                    $("#selprojname").html('<option value="">No Project Available</option>');
                              }

                        },
                        error: function() {
                              $("#selprojname").html('<option value="">Error loading projects</option>');
                        }
                  });
            });

            //Fetching Sub Project Name
            $('#selprojname').on('change', function() {
                  $("#selsubprj,#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var prjVal = $("#selprojname").val();
                  var aarval = prjVal.split("#");
                  var optVal = aarval[0];

                  $.ajax({
                        url: "operatorajax.php",
                        type: "GET",
                        data: {
                              proj_id: optVal
                        },
                        success: function(data) {
                              if (data && data.trim() !== '') {
                                    $("#selsubprj").html(data);
                              } else {
                                    $("#selsubprj").html('<option value="">--Select--</option>');
                              }
                        }
                  });
            });

            //Fetching state name from sub project
            $('#selsubprj').on('change', function() {
                  $("#selstate,#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var subprjVal = $("#selsubprj").val();
                  var aarval = subprjVal.split("#");
                  var optVal = aarval[0];

                  $.ajax({
                        url: "operatorajax.php",
                        type: "GET",
                        data: {
                              subproj_id: optVal
                        },
                        success: function(data) {
                              $("#selstate").html(data);
                        }
                  });
            });

            //Fetching Project's State Name
            /* var state_name = "statename";
            $.get("operator_payment/operatorajax.php", {stnm:state_name} , function(data){
              $("#selstate").html(data);
            }); */

            //Fetching Project's District Name
            $('#selstate').on('change', function() {
                  $("#seldist,#selblock,#selgp,#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var stateid = $("#selstate").val();
                  $.get("operatorajax.php", {
                        dist_stid: stateid
                  }, function(data) {
                        $("#seldist").html(data);
                  });
            });

            //Fetching Project's Block Name
            $('#seldist').on('change', function() {
                  $("#selblock,#selgp,#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var distictid = $("#seldist").val();

                  if (distictid != "") {
                        $.get("operatorajax.php", {
                              blk_distid: distictid
                        }, function(data) {
                              $("#selblock").html(data);
                        });
                  }
            });

            //Fetching Project's GP Name
            $('#selblock').on('change', function() {
                  $("#selgp,#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var blockid = $("#selblock").val();

                  if (blockid != "") {
                        $.get("operatorajax.php", {
                              gp_blkid: blockid
                        }, function(data) {
                              $("#selgp").html(data);
                        });
                  }
            });

            //Fetching Project's Village Name
            $('#selgp').on('change', function() {
                  $("#selvillage,#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var gpid = $("#selgp").val();

                  if (gpid != "") {
                        $.get("operatorajax.php", {
                              vlg_gpid: gpid
                        }, function(data) {
                              $("#selvillage").html(data);
                        });
                  }
            });

            //Fetching Project's Habitat Name
            $('#selvillage').on('change', function() {
                  $("#selhabitat")
                        .html('<option value="">--Select--</option>');
                  var villageid = $("#selvillage").val();

                  if (villageid != "") {
                        $.get("operatorajax.php", {
                              hbit_villageid: villageid
                        }, function(data) {
                              $("#selhabitat").html(data);
                        });
                  }
            });

            //Auto setting Project name during operator replace case
            var selprojname = $("#selprojname option:selected").text();
            if (selprojname != "" || selprojname != null) {
                  $("#hidprjname").val(selprojname);
            }

            //Auto setting sub-project name during operator replace case
            var selsubprj = $("#selsubprj option:selected").text();
            if (selsubprj != "" || selsubprj != null) {
                  $("#hidsbprjname").val(selsubprj);
            }

      });

      function getProjectName() {
            var selprojname = $("#selprojname option:selected").text();
            $("#hidprjname").val(selprojname);
      }

      function getSubProjectName() {
            var selsubprj = $("#selsubprj option:selected").text();
            $("#hidsbprjname").val(selsubprj);
      }
      // (function() {
      function getTotalUnit() {
            $("#txtunit").val('');
            $("#txtunithandover").val('');
            $("#txttotalunitassign").val('');
            $("#txtunitavailable").val('');

            dataObj = new Object();
            dataObj.projectname = $("#selprojname").val();
            dataObj.subprojectname = $("#selsubprj").val();
            dataObj.state = $("#selstate").val();
            dataObj.district = $("#seldist").val();
            dataObj.block = $("#selblock").val();
            dataObj.panchayat = $("#selgp").val();
            dataObj.village = $("#selvillage").val();
            //dataObj.habitat = $("#selhabitat").val();
            var postData = $.param(dataObj);

            var habitatdata = $("#selhabitat").val();

            if ($("#selvillage").val() != "") {
                  $.ajax({
                        url: "operatorajax.php",
                        type: "POST",
                        data: {
                              post_data: postData,
                              habitatdetails: habitatdata
                        },
                        success: function(resp) {
                              var result = resp.split("#");
                              $("#txtunit").val(result[0]);
                              $("#txtunithandover").val(result[1]);
                              $("#txttotalunitassign").val(result[2]);
                              $("#txtunitavailable").val(result[3]);

                              var unithandover = result[1];
                              if (unithandover == 0) {
                                    $('#txtunitassgn').prop("readonly", true);
                              } else {
                                    $('#txtunitassgn').prop('readonly', false);
                              }
                              //updateUnitCalculations();
                        }
                  });
            }
      }
      $('.check').on('blur', function() {

            var field = $(this);
            var field_name = field.attr('name');
            var field_value = field.val();

            if (field_value !== '') {
                  $.ajax({
                        url: 'operatorajax.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                              field_name: field_name,
                              value: field_value,
                              action_validaion: 'check_exists',
                              optrid: $('#hidoptrid').val()
                        },
                        success: function(response) {
                              field.next('.error').remove();
                              if (response.status == 'errorMsg') {
                                    field.after('<strong class="error" style="color:red;">' + response.message + '</strong>');
                              }
                              if ($('.error').length > 0) {
                                    $('button[type="submit"]').prop('disabled', true);
                              } else {
                                    $('button[type="submit"]').prop('disabled', false);
                              }
                        }
                  });
            }

      });
      // });

      // function updateUnitCalculations() {
      //   var totalUnits = parseInt($("#txtunit").val()) || 0;
      //   var assignedUnits = parseInt($("#txttotalunitassign").val()) || 0;
      //   var availableUnits = totalUnits - assignedUnits;
      //   $("#txtunitavailable").val(availableUnits);
      // }

      function checkTotalAssign() {
            var handover = $("#txtunithandover").val();
            var avbleunit = $("#txtunitavailable").val();
            var assigned = $("#txtunitassgn").val();
            if (assigned > handover) {
                  alert("Assigned Unit is more than Handover Unit");
                  $('#txtunitassgn').val('');
            }
            if (handover === 0 && assigned > avbleunit) {
                  alert("Assigned Unit is more than Available Unit");
                  $('#txtunitassgn').val('');
            }
      }

      function blockManualInput(id) {
            document.getElementById(id).addEventListener('keypress', function(event) {
                  event.preventDefault(); // Blocks keyboard input
            });

            document.getElementById(id).addEventListener('keydown', function(event) {
                  event.preventDefault(); // Blocks arrow keys and other keyboard interactions
            });

            document.getElementById(id).addEventListener('paste', function(event) {
                  event.preventDefault(); // Blocks pasting text
            });
      }
      blockManualInput('txtdob');
      blockManualInput('txtfromdt');
      blockManualInput('txttodt');

      $(function() {
            function initializeDatePicker(selector) {
                  $(selector).datetimepicker({
                        allowInputToggle: true,
                        showClose: true,
                        showClear: true,
                        showTodayButton: true,
                        format: 'DD-MM-YYYY',
                        icons: {
                              time: 'fa-sharp fa-solid fa-alarm-clock',
                              date: 'fa-duotone fa-trash-can',
                              up: 'fa fa-chevron-up',
                              down: 'fa fa-chevron-down',
                              previous: 'fa fa-chevron-left',
                              next: 'fa fa-chevron-right',
                              today: 'fa fa-chevron-up',
                              clear: 'fa fa-trash',
                              close: 'fa fa-close'
                        },
                  });
            }

            initializeDatePicker('#txtfromdt');
            initializeDatePicker('#txttodt');
            initializeDatePicker('#txtdob');

            $('#txtfromdt').on('dp.change', function(e) {
                  var date1 = moment(e.date, 'DD/MM/YYYY HH:mm:ss'); // 24-hour format
                  if (date1.isValid()) {
                        $('#txttodt').data("DateTimePicker").minDate(date1);
                  } else {
                        $('#txttodt').data("DateTimePicker").maxDate(false);
                  }
            });
            var fromDate = $('#txtfromdt').val();
            if (fromDate) {
                  var parsedDate = moment(fromDate, 'DD-MM-YYYY');
                  if (parsedDate.isValid()) {
                        $('#txttodt').data('DateTimePicker').minDate(parsedDate);
                  }
            }
            // function to show the account number
            $('.toggleaccunt').on('click', function() {
                  const wrapper = $(this).closest('.password-wrapper');
                  const input = wrapper.find('input');
                  const icon = $(this).find('.eye');

                  if (input.hasClass('masked-input')) {
                        input.removeClass('masked-input');
                        icon.removeClass('fa-eye').addClass('fa-eye-slash');
                  } else {
                        input.addClass('masked-input');
                        icon.removeClass('fa-eye-slash').addClass('fa-eye');
                  }
            });
      });
</script>