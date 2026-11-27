<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include('dbFuncation.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: PFR all list. 
# About Page: This page is used for All payment request listing.
# Creation By: Sreedhar Panigrahi
# Creation Date: 20-09-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2023 
# Linked Page(s): get_pfr_list.php
# Database Tables: pfr,pfr_details,pfr_history,fin_payment_request_other
//======================================================================================

$sessionid = $_SESSION['ERP_SESS_ID'];

$edt = date('Y-m-d');
?>
<?php $ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';
$db = new dbFuncation($con);
?>
<title>PFR Report: Suryam Group</title>

<link rel="stylesheet" href="pfr_style.css">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<div id="page-wrapper">
      <section class="top-sec animatePageIn" id="pageContent">
            <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="alert-success my-1 p-1 text-center">Purpose Fullfillment Report List </h4>
                  </div>
            </div>
            <div class="row">

                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">

                        <div class="panel tabbed-panel panel-info">

                              <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                          <?php
                                          if (!isset($_GET['tab_type'])) {
                                                $bgc = '#007BFF; color:black';
                                                $atv = 'active';
                                          } else {
                                                $bgc = 'white';
                                                $atv = '';
                                          }
                                          ?>
                                          <?php
                                          if (isset($ttype) && $ttype == "pending") {
                                                $pgc = '#007BFF; color:black';
                                                $patv = 'active';
                                          } else {
                                                $pgc = 'white ';
                                                $patv = '';
                                          }
                                          ?>
                                          <?php
                                          if (isset($ttype) && $ttype == "complet") {
                                                $rbgc = '#007BFF; color:black';
                                                $ratv = 'active';
                                          } else {
                                                $rbgc = 'white';
                                                $ratv = '';
                                          }

                                          $sljj = mysqli_query($con, "SELECT COUNT(*) AS result_count FROM fin_payment_request_others x INNER JOIN fin_all_pay_request y ON x.payreq_id = y.pay_request_id LEFT JOIN pfr p ON x.id = p.fin_oth_req_id WHERE y.payreq_status = '1' AND (p.apv_status NOT IN (0, 1) OR p.apv_status IS NULL)  ");
                                          $result = mysqli_fetch_object($sljj);
                                          $count = $result->result_count;



                                          ?>
                                          <ul class="nav nav-tabs">
                                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="pfrReassignListing.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">All Report <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $count; ?> </span></a></li>
                                          </ul>
                                    </div>
                                    <div class=" col-lg-8 col-md-8 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div style="margin-left: auto; width:fit-content;">
                                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel list fields"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel all fields"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                          </div>
                                    </div>
                              </div>
                              <div class="panel-body p-0">
                                    <div class="tab-content">
                                          <div class="tab-pane fade active in" id="listing_reqtab">
                                                <div class="panel-heading">
                                                      <div class="row">
                                                            <div class="form-row">
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1">
                                                                              <input type="date" name="ddate" class="form-control" id="fdate" value="" placeholder="Form Date" oninput="handleDateSelection()">

                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">

                                                                        <div class="form-group mb-1">
                                                                              <input type="date" name="ddate" class="form-control" id="todate" value="" placeholder="To Date" oninput="handleDateSelection()">


                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1">

                                                                              <select name="crname" id="crname" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Creditor</option>
                                                                                    <?php $result = mysqli_query($con, "SELECT organisation,id FROM prj_organisation WHERE status ='1'");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $id = $row['id'];
                                                                                                $values = $row['organisation']
                                                                                    ?><option value="<?= $id ?>"><?= $values ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1 ">

                                                                              <select name="pnam" id="pnam" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Project</option>
                                                                                    <?php $result = mysqli_query($con, "SELECT pname,id FROM prj_project WHERE status ='1'");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $id = $row['id'];
                                                                                                $values = $row['pname'];
                                                                                    ?><option value="<?= $id ?>"><?= $values ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1 ">

                                                                              <select name="spname" id="spname" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Sub-Project</option>
                                                                                    <?php $result = mysqli_query($con, "SELECT spname,id FROM prj_subproject WHERE status ='1'");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $id = $row['id'];
                                                                                                $values = $row['spname'];
                                                                                    ?><option value="<?= $id ?>"><?= $values ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1 ">
                                                                              <select name="prnum" id="prnum" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Request Number</option>
                                                                                    <?php $result = mysqli_query($con, "SELECT DISTINCT(x.oreqnum) AS preqnum FROM `fin_payment_request_others` x INNER JOIN fin_all_pay_request y ON(x.payreq_id = y.pay_request_id) WHERE y.payreq_status ='1'  ORDER BY `x`.`oreqnum` DESC");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $values = $row['preqnum'];
                                                                                    ?><option value="<?= $values ?>"><?= $values ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1 ">
                                                                              <select name="reqby" id="reqby" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Request Person</option>
                                                                                    <?php $result = mysqli_query($con, "SELECT fullname,id FROM mstr_emp WHERE status ='1'");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $id = $row['id'];
                                                                                                $values =  $row['fullname'];
                                                                                    ?><option value="<?= $id ?>"><?= $values ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                                        <div class="form-group mb-1 ">
                                                                              <select name="resperson" id="resperson" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Responsible Person</option>
                                                                                    <?php $result = mysqli_query($con, "SELECT fullname,id FROM mstr_emp WHERE status ='1'");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $id = $row['id'];
                                                                                                $values =  $row['fullname'];
                                                                                    ?><option value="<?= $id ?>"><?= $values ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                                                                        <div class="form-group mb-1 ">
                                                                              <select name="reqamnt" id="reqamnt" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                    <option value="">Select Number</option>
                                                                                    <?php $result = $db->getRecordsfromDatabase("DISTINCT a.payreq_amt", "", "");
                                                                                    if ($result->num_rows > 0) {
                                                                                          while ($row = $result->fetch_assoc()) {
                                                                                                $id = $row['payreq_amt'];
                                                                                    ?><option value="<?= $id ?>"><?= $id ?></option>
                                                                                    <?php }
                                                                                    }
                                                                                    ?>
                                                                              </select>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                                        <div class="form-group mb-1 input-group ">
                                                                              <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                                              <span class="input-group-btn">
                                                                                    <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                                    </button>
                                                                              </span>
                                                                        </div>
                                                                  </div>
                                                                  <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 p-0">
                                                                        <div class="col-lg-12 p-0 m-0">
                                                                              <div class="col-lg-6 col-md-6 col-xs-6" style="padding-right:0px">
                                                                                    <select class="form-control" name="maxRow" id="maxRows" onChange="load_data('', '')">
                                                                                          <option value="10" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '10') ? 'selected' : ''; ?>>10</option>
                                                                                          <option value="25" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '25') ? 'selected' : ''; ?>>25</option>
                                                                                          <option value="50" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '50') ? 'selected' : ''; ?>>50</option>
                                                                                          <option value="100" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '100') ? 'selected' : ''; ?>>100</option>
                                                                                          <option value="200" <?php echo (isset($_SESSION['maxRow']) && $_SESSION['maxRow'] == '200') ? 'selected' : ''; ?>>200</option>
                                                                                    </select>
                                                                              </div>
                                                                              <div class="col-lg-3 col-md-3 col-xs-3">
                                                                                    <div class="">
                                                                                          <button id="deselectAllBtn" class="btn btn-danger" onclick="clearForm()">Clear</button>
                                                                                    </div>
                                                                              </div>
                                                                              <div class="col-lg-3 col-md-3 col-xs-3">
                                                                                    <div class="dropdown">
                                                                                          <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                                          </span>
                                                                                          <div class="table_column_filter">
                                                                                                <div class="toggles">
                                                                                                      <label name="label">
                                                                                                            <input type="checkbox" value="all">
                                                                                                            <span>All</span>
                                                                                                      </label>
                                                                                                </div>
                                                                                          </div>
                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                            </div>
                                                      </div>
                                                </div>
                                                <div class="table-responsive mystys" role="region" aria-labelledby="HeadersCol" tabindex="0" class="rowheaders">
                                                      <table class="table table-striped table-bordered table-hover w-100" id='AllPFRtable' style="overflow-x:auto;">
                                                            <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                                  <tr>
                                                                        <th id="sn" class="sn">SN</th>
                                                                        <!-- <th id="hreqno" class="text-center reqno">Req. No.</th> -->
                                                                        <th id="hcrname" class="text-center crname">Organisation Name</th>
                                                                        <th id="hpname" class="text-center pname">Project</th>
                                                                        <th id="Shpname" class="text-center pname">Sub-Project</th>
                                                                        <th id="prnumhead" class="text-center subname">Pr. Number</th>
                                                                        <th id="hreqdt" class="text-center reqdt">Request Dt.</th>
                                                                        <th id="hreqamnt" class="text-center reqamnt">Reqest Amount</th>
                                                                        <th id="hamntasi" class="text-center reqamntasign">Amount Assigned.</th>
                                                                        <th id="hpfrt" class="text-center pfrtime">PFR Time</th>
                                                                        <th id="hreqby" class="text-center reqby">Req. By</th>
                                                                        <th id="hresper" class="text-center respnp">Responsible Person</th>
                                                                        <th id="hsts" class="text-center sts">Status</th>
                                                                        <th id="hstsd" class="text-center stsdt">Status Details</th>
                                                                        <th id="hup" class="text-center upd">Update</th>
                                                                  </tr>
                                                            </thead>
                                                            <tbody>
                                                                  <?php
                                                                  if (!(isset($_GET['tab_type']))) {
                                                                        $result1 = "SELECT x.id AS OtherTabId, x.reqmsg, x.oreqnum, x.res_person, x.reqst_amt, x.pfr_comp_time, x.prjid, x.subprj_id,x.othrhead,x.prtclr, y.pay_request_id, y.payreq_dt, y.payreq_by_id, y.pr_num, y.organisation_id, y.payreq_status,  p.id AS pfrid, p.fin_oth_req_id, p.pr_num AS p_pr_num, p.res_person AS p_res_person, p.apv_status,p.current_aprvl_stage,p.total_amnt, creatorEmp.fullname AS creator,  responsibleEmp.fullname AS responsiblePerson, project.pname AS projectName, org.organisation, u.spname FROM fin_payment_request_others x INNER JOIN  fin_all_pay_request y ON x.payreq_id = y.pay_request_id INNER JOIN  mstr_emp creatorEmp ON y.payreq_by_id = creatorEmp.id LEFT JOIN  pfr p ON x.id = p.fin_oth_req_id  LEFT JOIN  mstr_emp responsibleEmp ON x.res_person = responsibleEmp.id LEFT JOIN  prj_project project ON x.prjid = project.id LEFT JOIN prj_subproject u ON (x.subprj_id = u.id) LEFT JOIN  prj_organisation org ON  y.organisation_id = org.id WHERE y.payreq_status = '1' AND (p.apv_status NOT IN (0, 1) OR p.apv_status IS NULL)    ";
                                                                  }

                                                                  ?>

                                                            </tbody>
                                                      </table>


                                                </div>
                                                <div id="rows_count"></div>
                                          </div>


                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
      </section>
      <!-- Modal -->


      <div class="modal fade" id="ReAssignModal" role="dialog" aria-labelledby="ReAssignModalLabel">
            <div class="modal-dialog" role="document" style="min-height: 100px;">
                  <div class="modal-content">
                        <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                              <h4 class="modal-title" id="ReAssignModalLabel">PFR Reassign</h4>
                        </div>
                        <form name="pfrRespersonForm" id="pfrRespersonForm" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
                              <div class="modal-body">
                                    <div class="row">
                                          <input type="hidden" name="otherid" id="otherid" value="">
                                          <input type="hidden" name="pfr_id" id="pfr_id" value="">
                                          <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                <div class="form-group">
                                                      <label for="resPerson">PFR Responsible Person</label>
                                                      <select class="form-control select2" name="resPerson" id="resPerson">
                                                            <option value="">---Select Employee---</option>
                                                            <?php
                                                            $sqs = mysqli_query($con, "SELECT DISTINCT mstr_emp.id, mstr_emp.fullname, mstr_emp.designation, hr_employee_service_register.position, hr_department.dept_name FROM `mstr_emp` LEFT JOIN `hr_employee_service_register` ON (mstr_emp.mstr_ref_id = 0 AND mstr_emp.id = hr_employee_service_register.emp_name) OR (mstr_emp.mstr_ref_id != 0 AND hr_employee_service_register.ref_id = mstr_emp.mstr_ref_id) LEFT JOIN hr_department ON hr_employee_service_register.department_id = hr_department.id WHERE mstr_emp.id != 0 ORDER BY mstr_emp.fullname ASC") or die(mysqli_error($con)); 
                                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                                  $idds = $rsm['id'];
                                                                  $fullname = $rsm['fullname'];
                                                                  $position = $rsm['position'];
                                                                  $designation = $rsm['designation'];
                                                                  $dept_name = $rsm['dept_name'];
                                                            ?>
                                                                  <option value="<?php echo $idds; ?>"><?php echo "$fullname - $designation" . ' (' . $dept_name . ')'; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                      </select>
                                                </div>
                                          </div>
                                          <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <div class="form-group">
                                                      <label for="pfrTargetTime">PFR Target Time</label>
                                                      <input type="date" class="form-control" name="pfrTargetTime" id="pfrTargetTime" min="" onchange="validateDate()">

                                                </div>
                                          </div>
                                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <div class="form-group">
                                                      <label for="descpp">Description.</label>
                                                      <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                              <div class="modal-footer">
                                    <div class="col-lg-12" id="errordid" style="color:red"></div>
                                    <button type="button" class="btn btn-default" id="closebtn" data-dismiss="modal">Close</button>
                                    <button type="button" name="ReAsignsubmit" id="ReAsignsubmit" class="btn btn-primary">Save changes</button>
                              </div>
                        </form>
                  </div>
            </div>
      </div>
</div>

<script>
      function setMinDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0'); // Months are zero-indexed
            const day = String(today.getDate()).padStart(2, '0');
            const todayDate = `${year}-${month}-${day}`;
            document.getElementById("pfrTargetTime").setAttribute("min", todayDate);
      }

      function validateDate() {
            const selectedDate = document.getElementById("pfrTargetTime").value;
            const today = new Date().toISOString().split("T")[0]; // Get today's date in YYYY-MM-DD format

            if (selectedDate < today) {
                  alert("The selected date cannot be in the past.");
                  document.getElementById("pfrTargetTime").value = ""; // Clear the date if invalid
            }
      }

      function getReassignDet(OthPayId, pfrId) {
            if (OthPayId && pfrId) {
                  $("#pfr_id").val(pfrId);
                  $("#otherid").val(OthPayId);
            } else {
                  alert('Unable to process at this moment, Please try Again!');
            }
      }
      $(document).ready(function() {
            setMinDate();
            $("#resPerson").select2();
            $('#resPerson').on('change', function() {
                  if ($(this).val().length > 1) {
                        return false;
                  }
            });
            $("#ReAsignsubmit").on("click", function(event) {
                  event.preventDefault();
                  $('#ReAsignsubmit').prop('disabled', true);

                  var pfrTargetTime = $("#pfrTargetTime").val();
                  var resPerson = $("#resPerson").val();
                  var descpp = $("#descpp").val();
                  var errorMessage = '';
                  if (resPerson === '') {
                        errorMessage = 'Please select a responsible person!';
                        $("#resPerson").select2('open');
                  } else if (pfrTargetTime === '') {
                        errorMessage = 'Please select a target time!';
                        $("#pfrTargetTime").focus();
                  } else if (descpp === '' || descpp.trim() === '') {
                        errorMessage = 'Please Provide the Description !';
                        $("#descpp").focus();
                  }

                  if (errorMessage) {
                        $("#errordid").html(errorMessage).show();
                        setTimeout(function() {
                              $("#errordid").html('').hide();
                              $("#ReAsignsubmit").prop('disabled', false);
                        }, 2000);
                        return false;
                  }

                  $.ajax({
                        url: 'pfrReAssignDtls.php',
                        type: 'POST',
                        data: $("#pfrRespersonForm").serialize(),
                        dataType: 'json', // Expecting JSON response from server
                        success: function(response) {
                              console.log("Form submitted successfully");
                              if (response.status === 'success') {
                                    alert(response.message);
                                    $("#errordid").html(response.message).show();
                                    setTimeout(function() {
                                          $('#ReAssignModal').trigger('hidden.bs.modal');
                                          window.location.reload(true);
                                    }, 1000);
                              } else {
                                    $("#errordid").html(response.message).show();
                                    setTimeout(function() {
                                          $('#ReAsignsubmit').prop('disabled', false);
                                          $('#ReAssignModal').trigger('hidden.bs.modal');
                                    }, 2000);
                              }
                        },
                        error: function(xhr, status, error) {
                              console.error("Form submission error:", error);
                              $("#errordid").html('Error saving changes.').show();
                              setTimeout(function() {
                                    $('#ReAssignModal').trigger('hidden.bs.modal');
                              }, 2000);
                        }
                  });
            });
            $('#ReAssignModal').on('hidden.bs.modal', function() {
                  $('#pfrRespersonForm').find('input[type="text"], input[type="date"], input[type="hidden"]').val('');
                  $('#pfrRespersonForm').find('select').val('').trigger('change');
                  $('#descpp').val('');
                  $('#errordid').text('');
                  $('#ReAsignsubmit').prop('disabled', false);
            });
      });
</script>


<?php require_once('../../new_footer.php'); ?>

<script>
      $(document).ready(function() {
            let th = $('#AllPFRtable th').map(function() {
                  return $(this).text();
            }).get();
            $('.table_column_filter .toggles').append(
                  $.map(th, function(ele) {
                        return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
                  }).join('')
            );
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            let $form = $('.table_column_filter .toggles :checkbox');

            function toggleColumn(event) {
                  let value = event.target.value;
                  let status = event.target.checked;
                  if (value == 'all') {
                        if (status) {
                              $('#AllPFRtable td, #AllPFRtable th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);
                        } else {
                              $('#AllPFRtable td, #AllPFRtable th').hide();
                              $('.table_column_filter .toggles :checkbox').prop('checked', false);
                        }
                        $('#AllPFRtable td, #AllPFRtable th').toggle(status);
                  } else {
                        $('#AllPFRtable td:nth-child(' + (th.indexOf(value) + 1) + '), #AllPFRtable th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                  }
            }
            $form.on('change', toggleColumn);

      });
      $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
      });
</script>

<script>
      var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
      if (ttype == "") {
            ttype = 'all'
      }

      function mstSurp(current, start, typeS) {
            var altbsurch = $("#altbsurch").val();
            if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
                  load_data(current, start, typeS);
            } else {
                  var len = altbsurch.length;
                  if (len === 3 || len >= 3) {
                        load_data(current, start, typeS);
                  }
            }
      }

      function storeCurrentPageURL() {
            sessionStorage.setItem('previousPageURLsPFR', window.location.href);
      }

      function clearForm() {
            $("#fdate, #todate, #altbsurch").val("");
            $("#crname, #pnam, #prnum, #spname, #reqby,#resperson, #reqamnt, #status2")
                  .prop("selectedIndex", 0).trigger("change");

            if (shouldTriggerChange) {
                  load_data('', 0, '1');
            }
      }

      function handleDateSelection() {
            var startDate = document.getElementById("fdate").value;
            var endDate = document.getElementById("todate").value;
            load_data('', 0, '1');
      }

      function load_data(current, start, getType) {
            // alert( 'me')
            var limit = $('#maxRows').val();
            $('#AllPFRtable td, #AllPFRtable th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

            var pgNm = "al"
            if (start != "") {
                  var start = "<?php //echo $_SESSION['pgNum']; 
                                    ?>";
            }
            var query = "<?php echo $result1; ?>";
            var fdt = $('#fdate').val();
            var tdt = $('#todate').val();
            var crname = $('#crname').val();
            var pnam = $('#pnam').val();
            var spname = $('#spname').val();
            var prnum = $('#prnum').val();
            var reqby = $('#reqby').val();
            var resperson = $('#resperson').val();
            var reqamnt = $('#reqamnt').val();
            var altbsurch = $('#altbsurch').val();
            if (fdt != '' && tdt != '') {
                  query += " AND `y`.`payreq_dt` BETWEEN '" + fdt + "' AND '" + tdt + "' ";
            } else if (fdt != '') {
                  query += " AND `y`.`payreq_dt` = '" + fdt + "' ";
            } else if (tdt != '') {
                  query += " AND `y`.`payreq_dt` = '" + tdt + "' ";
            }
            if (crname != '') {
                  query += " AND y.`organisation_id` ='" + crname + "' ";
            }
            if (pnam != '') {
                  query += " AND x.`prjid`='" + pnam + "' ";
            }
            if (spname != '') {
                  query += " AND u.`id`='" + spname + "' ";
            }
            if (prnum != '') {
                  query += " AND x.oreqnum='" + prnum + "'";
            }
            if (reqby != '') {
                  query += " AND y.`payreq_by_id` = '" + reqby + "'";
            }
            if (resperson != '') {
                  query += " AND x.`res_person` = '" + resperson + "'";
            }
            if (reqamnt != '') {
                  query += " AND x.`reqst_amt` = '" + reqamnt + "'";
            }
            if (altbsurch != '') {
                  query += " AND (DATE_FORMAT(`y`.`payreq_dt`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR  org.organisation LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`pfr_comp_time`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.oreqnum LIKE '%" + altbsurch + "%' OR project.`pname` LIKE '%" + altbsurch + "%' OR u.`spname` LIKE '%" + altbsurch + "%' OR x.reqst_amt LIKE '%" + altbsurch + "%' OR responsibleEmp.fullname LIKE '%" + altbsurch + "%' OR creatorEmp.fullname LIKE '%" + altbsurch + "%' OR p.`total_amnt` LIKE '%" + altbsurch + "%' )";
            }

            var ascsortfield, ascsortfield, sortby, field = '';
            ascsortfield = $(".asc").attr('id');
            descsortfield = $(".desc").attr('id');
            if (ascsortfield) {
                  sortby = " ASC";
                  field = ascsortfield;
            } else if (descsortfield) {
                  sortby = " DESC";
                  field = descsortfield;
            } else {
                  sortby = " ORDER BY `x`.`id` DESC ";
            }
            if (field == 'sn') {
                  query += "  ORDER BY `x`.`id` ";
            }
            if (field == 'hcrname') {
                  query += " ORDER BY `org`.`organisation` ";
            }
            if (field == 'hpname') {
                  query += "  ORDER BY `project`.`pname` ";
            }
            if (field == 'Shpname') {
                  query += "  ORDER BY `u`.`spname` ";
            }
            if (field == 'prnumhead') {
                  query += "  ORDER BY x.oreqnum ";
            }
            if (field == 'hreqdt') {
                  query += "  ORDER BY `y`.`payreq_dt` ";
            }
            if (field == 'hreqamnt') {
                  query += " ORDER BY `x`.`reqst_amt` ";
            }
            if (field == 'hamntasi') {
                  query += " ORDER BY `p`.`total_amnt` ";
            }
            if (field == 'hpfrt') {
                  query += " ORDER BY `x`.`pfr_comp_time` ";
            }
            if (field == 'hreqby') {
                  query += " ORDER BY creatorEmp.fullname ";
            }
            if (field == 'hresper') {
                  query += " ORDER BY responsibleEmp.fullname ";
            }
            if (field == 'hsts') {
                  query += " ORDER BY `p`.`apv_status` ";
            }
            query += sortby;
            console.log(query);

            if (getType == '99' || getType == '999') { // 99 listting column excel  // 999 = all excel type
                  $.ajax({
                        url: "downExlpfrListReAssign.php",
                        method: "POST",
                        data: {
                              query: query,
                              caltype: getType
                        },
                        responseType: 'blob',
                        success: function(data) {
                              var blob = new Blob([data], {
                                    type: 'text/csv'
                              });
                              var link = document.createElement('a');
                              link.href = window.URL.createObjectURL(blob);
                              link.download = 'PFR Report List.csv';
                              document.body.appendChild(link);
                              link.click();
                              document.body.removeChild(link);
                        }
                  })
            } else {
                  $.ajax({
                        url: "get_pfr_reAssign_list.php",
                        method: "POST",
                        data: {
                              query: query,
                              page: current,
                              limit: limit,
                              pageName: pgNm,
                              start: start

                        },
                        beforeSend: function() {
                              $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                        },
                        success: function(data) {
                              var obj = jQuery.parseJSON(data);
                              $('tbody').html(obj['tbl']);
                              $('#rows_count').html(obj['pgHtml']);
                        }
                  })
            }

      }

      function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current, '');
      }
      $(document).ready(function() {
            load_data(1,'','');
            $('#AllPFRtable th').addClass('sorting');
      });
      $('#AllPFRtable th').on("click", function() {
            if ($(this).hasClass("desc")) {
                  $('#AllPFRtable th').removeClass('desc');
                  $('#AllPFRtable th').removeClass('asc');
                  $(this).addClass('asc');
            } else {
                  $('#AllPFRtable th').removeClass('desc');
                  $('#AllPFRtable th').removeClass('asc');
                  $(this).addClass('desc');
            }
            load_data(1,'','');
      });
</script>