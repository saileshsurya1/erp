<?php
//======================================================================================
# Module Name: Finance Module
# Page Name: pfrreport.php
# About Page: This page is used for PFR reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 
# Linked Page(s): 
# Database Tables: fin_all_pay_request, fin_payment_request,fin_payment_request_other, etc
//======================================================================================

require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
// require_once('../../new_footer.php');
include('dbFuncation.php');

$db = new dbFuncation($con);
$sessionid = $_SESSION['ERP_SESS_ID'];


?>

<style type="text/css">
  .toggles {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
  }

  .table_column_filter {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
  }

  .table_column_filter.open {
    display: block;
  }

  .table>tbody>tr:hover {
    box-shadow: inset 2px 1px 8px 2px wheat;
    /* box-shadow: inset 1px 1px 4px 1px black; */
  }

  #listing_tableID th.actv,
  #listing_tableID td.actv {
    display: table-cell;
  }

  /**.table_column_filter */
  .table_column_filter .toggles input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter .toggles span {
    font-size: 12px;
  }

  .toggles1 {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
  }

  .table_column_filter1 {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
  }

  .table_column_filter1.open {
    display: block;
  }


  #listing_tableID1 th.actv,
  #listing_tableID1 td.actv {
    display: table-cell;
  }

  /**.table_column_filter */
  .table_column_filter1 .toggles1 input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter1 .toggles1 span {
    font-size: 12px;
  }

  .toggles2 {
    display: flex;
    flex-direction: column;
    position: absolute;
    background: #efefef;
    min-width: 200px;
    padding: 10px 20px;
    border-radius: 10px;
    right: 0;
    box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
  }

  .table_column_filter2 {
    right: 0;
    padding: 0;
    box-shadow: unset;
    border: unset;
    top: 60px;
    position: absolute;
    z-index: 9999;
    display: none;
  }

  .table_column_filter2.open {
    display: block;
  }



  #listing_tableID th.actv,
  #listing_tableID td.actv {
    display: table-cell;
  }

  .table_column_filter2 .toggles2 input {
    margin: 0;
    margin-right: 10px;
  }

  .table_column_filter2 .toggles2 span {
    font-size: 12px;
  }


  .col-lg-2 {
    padding-bottom: 10px;
  }
</style>
<script>
  function toggleColumnFilter() {
    var crname = $('#crname').val();
    var pnam = $('#pnam').val();
    var spnam = $('#spnam').val();
    var reqby = $('#reqby').val();
    var resperson = $('#resperson').val();
    var reqnumber = $('#reqnumber').val();
    var sessionid = $('#sessionid').val();
    var id_1 = $('#id_1').val();
    var id_0 = $('#id_0').val();
    if ((id_1 != '' && id_0 != '') || (id_0 == '' && id_1 == '')) {
      $.ajax({
        url: "pfr_filter_utility.php",
        type: "post",
        data: {
          action: "getFltrList",
          crname: crname,
          pnam: pnam,
          spnam: spnam,
          reqby: reqby,
          resperson: resperson,
          reqnumber: reqnumber,
          sessionid: sessionid,
          id_1: id_1,
          id_0: id_0
        },
        success: function(res) {
          console.log(res);
          $('#listing_tableID').html(res);
        }
      });

    } else {
      alert("Please provide both From date and To Date")
    }
  }
</script>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("deselectAllBtn").addEventListener("click", function() {
      var selectElements = document.querySelectorAll("select");
      selectElements.forEach(function(select) {
        select.selectedIndex = 0;
      });
    });
  });
</script>

<div id="page-wrapper">
  <section class="top-sec animatePageIn" id="pageContent">
    <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid ?>">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
        <div class="panel tabbed-panel panel-info">
          <div class="panel-heading clearfix p-0">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
              <ul class="nav nav-tabs">
                <li class="active"><a href="#listing_reqtab" data-toggle="tab" aria-expanded="true">All Report</a></li>
                <li class=""><a href="#listing_reqtab2" data-toggle="tab" aria-expanded="false">Update Pending Reports</a></li>
                <li class=""><a href="#listing_reqtab3" data-toggle="tab" aria-expanded="false">Update Completed Reports</a></li>
              </ul>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
              <h5 class="fw-bolder m-0 pt-1 text-center">Purpose Fulfillment Report</h5>
            </div>
            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
              <div class="list_icon text-right mr-1">
                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a> -->
              </div>
            </div>
          </div>
          <div class="panel-body p-0">
            <div class="tab-content">
              <div class="tab-pane fade active in" id="listing_reqtab">
                <div class="panel-heading">
                  <div class="row">
                    <form class="" name="search" id="filtering" method="get" action="">
                      <div class="form-row">
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                          <div class="form-group mb-1">
                            <label for="pname">Form Date</label>
                            <div class="input-group">
                              <input type="text" name="ddate" class="form-control" id="id_0" value="" placeholder="Form Date" onchange="toggleColumnFilter()">
                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                            <label for="pname">To Date</label>
                            <div class="input-group">
                              <input type="text" name="ddate" class="form-control" id="id_1" value="" placeholder="To Date" onchange="toggleColumnFilter()">
                              <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                            <label for="creditor">Creditor Name</label>
                            <select name="crname" id="crname" class="form-control select2" onchange="toggleColumnFilter()">
                              <option value="">Select Creditor</option>
                              <?php $result = $db->getRecordsfromDatabase("DISTINCT a.organisation_id", "", "");
                              if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                  $id = $row['organisation_id'];
                                  $values =  $db->ShowNamefromid("organisation", "prj_organisation", "id='$id'");
                              ?><option value="<?= $id ?>"><?= $values ?></option>
                              <?php }
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                            <label for="pname">Project</label>
                            <select name="pnam" id="pnam" class="form-control select2" onchange="toggleColumnFilter()">
                              <option value="">Select Project</option>
                              <?php $result = $db->getRecordsfromDatabase("DISTINCT b.prjid", "", "");
                              if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                  $id = $row['prjid'];
                                  $values =  $db->ShowNamefromid("pname", "prj_project", "id='$id'");
                              ?><option value="<?= $id ?>"><?= $values ?></option>
                              <?php }
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                            <label for="spname">Sub Project</label>
                            <select name="spnam" id="spnam" class="form-control select2" onchange="toggleColumnFilter()">
                              <option value="">Select Sub Project</option>
                              <?php $result = $db->getRecordsfromDatabase("DISTINCT b.subprj_id", "", "");
                              if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                  $id = $row['subprj_id'];
                                  $values =  $db->ShowNamefromid("spname", "prj_subproject", "id='$id'");
                              ?><option value="<?= $id ?>"><?= $values ?></option>
                              <?php }
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                          <div class="form-group mb-1">
                            <label for="reqby">Request By</label>
                            <select name="reqby" id="reqby" class="form-control select2" onchange="toggleColumnFilter()">
                              <option value="">Select Name</option>
                              <?php $result = $db->getRecordsfromDatabase("DISTINCT a.payreq_by_id", "", "");
                              if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                  $id = $row['payreq_by_id'];
                                  $values =  $db->ShowNamefromid("fullname", "mstr_emp", "id='$id'");
                              ?><option value="<?= $id ?>"><?= $values ?></option>
                              <?php }
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                          <div class="form-group mb-1">
                            <label for="resperson">Responsible Person</label>
                            <select name="resperson" id="resperson" class="form-control select2" onchange="toggleColumnFilter()">
                              <option value="">Select Name</option>
                              <?php $result = $db->getRecordsfromDatabase("DISTINCT b.res_person", "", "");
                              if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                  $id = $row['res_person'];
                                  $values =  $db->ShowNamefromid("fullname", "mstr_emp", "id='$id'");
                              ?><option value="<?= $id ?>"><?= $values ?></option>
                              <?php }
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                          <div class="form-group mb-1">
                            <label for="reqnumber">Request Number</label>
                            <select name="reqnumber" id="reqnumber" class="form-control select2" onchange="toggleColumnFilter()">
                              <option value="">Select Number</option>
                              <?php $result = $db->getRecordsfromDatabase("DISTINCT a.pay_request_id", "", "");
                              if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                  $id = $row['pay_request_id'];
                              ?><option value="<?= $id ?>"><?= $id ?></option>
                              <?php }
                              }
                              ?>
                            </select>
                          </div>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6" style="padding-top:20px">
                          <button id="deselectAllBtn" class="btn btn-danger">Deselect All</button>
                        </div>
                        <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6" style="padding-top:20px">
                          <div class="dropdown">
                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                            </span>
                            <div class="table_column_filter">
                              <div class="toggles">
                                <label>
                                  <input type="checkbox" value="all">
                                  <span>All</span>
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                    <thead class="" style="background-color:wheat;">
                      <tr>
                        <th class="sorting" style="width: 40px;">SN</th>
                        <th class="text-center sorting">Req. No.</th>
                        <th class="text-center sorting">Req. Dt.</th>
                        <th class="text-center sorting">Creditor Name</th>
                        <th class="text-center sorting">Project</th>
                        <th class="text-center sorting">Sub Project</th>
                        <th class="text-center sorting">Reqest Amount</th>
                        <th class="text-center sorting">Amount Assigned.</th>
                        <th class="text-center sorting">Assignment Pending</th>
                        <th class="text-center sorting">PFR Time</th>
                        <th class="text-center sorting">Req. By</th>
                        <th class="text-center sorting">Responsible Person</th>
                        <th class="text-center sorting">Status</th>
                        <th class="text-center sorting">Status Details</th>
                        <th class="text-center sorting">Update</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $query = $db->getRecordsfromDatabase('', '', '');

                      $sl = 0;
                      while ($row = mysqli_fetch_assoc($query)) {
                        $pay_request_id = $row['pay_request_id'];
                        $payreq_dt = $row['payreq_dt'];
                        $org_id = $row['organisation_id'];
                        $orgn_name = $db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
                        $prjid = $row['prjid'];
                        $project_name = $db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
                        $subprj_id = $row['subprj_id'];
                        $sub_prj_name = $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
                        $payreq_amt = $row['payreq_amt'];
                        $pfr_comp_time = $row['pfr_comp_time'];
                        $payreq_by_id = $row['payreq_by_id'];
                        $payreq_by_name = $db->getFullName("mstr_emp", "id='$payreq_by_id'");
                        $res_person_id = $row['res_person'];
                        $res_person_name = $db->getFullName("mstr_emp", "id='$res_person_id'");
                        $otherid = $row['otherid'];
                        $pr_num = $row['pr_num'];
                        $stat = $db->ShowNamefromid("apv_status", "pfr", "fin_oth_req_id=$otherid");
                        if ($stat == "") {
                          $stat = 101;
                        }
                        $pfr_id = $db->ShowNamefromid("id", "pfr", "fin_oth_req_id=$otherid");

                        $sl++;
                      ?>
                        <tr>
                          <td>
                            <?php echo !empty($sl) ? $sl : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($pay_request_id) ? $pay_request_id : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($payreq_dt) ? $payreq_dt : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($orgn_name) ? $orgn_name : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($project_name) ? $project_name : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($sub_prj_name) ? $sub_prj_name : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($payreq_amt) ? $payreq_amt : 'Not available'; ?>
                          </td>
                          <td>
                            <?php
                            if ($asignamnt = $db->ShowNamefromid('total_amnt', 'pfr', "pr_num = '$pr_num'"))
                              echo $asignamnt;
                            else echo '0.00';
                            ?>
                          </td>
                          <td>
                            <?php echo ($payreq_amt - $asignamnt)  ?>
                          </td>
                          <td>
                            <?php echo !empty($pfr_comp_time) ? $pfr_comp_time : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($payreq_by_name) ? $payreq_by_name : 'Not available'; ?>
                          </td>
                          <td>
                            <?php echo !empty($res_person_name) ? $res_person_name : 'Not available'; ?>
                          </td>
                          <td class="text-center">
                            <?php
                            $table = "pfr_history"; //details table name
                            $fieldname = "pfr_id"; // parent id coulmn name in details table
                            $refid = $pfr_id; //parent id of main table
                            $refcolmn = "act_status";
                            if ($stat == 101) {
                              $status = 'Not Submitted';
                              $color = 'color:black';
                            } else if ($stat == 0) {
                              $status = 'Request Raised';
                              $color = 'color:orange';
                            } else if ($stat == 2) {
                              $getfield = "remarks"; //to fetch approved by id from details table
                              $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                              $color = 'color:darkblue';
                            } else if ($stat == 1) {
                              $getfield = "remarks"; //to fetch approved by id from details table
                              $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                              $color = 'color:green';
                            } else if ($stat == 4) {
                              $getfield = "remarks"; //to fetch approved by id from details table
                              $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                              $color = 'color:#fb506e';
                            } else {
                              $getfield = "remarks"; //to fetch approved by id from details table
                              $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                              $color = 'color:darkred';
                            }
                            ?>
                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                          </td>
                          <td class="text-center">
                            <?php
                            $empid = $res_person_id;
                            $url = "finance/pfr/pfrapproval.php";
                            $menuid = getMenuById($con, $url);
                            $deptid = getdeptid($con, $empid);
                            $stage_no = $db->ShowNamefromid("current_aprvl_stage", "pfr", "fin_oth_req_id=$otherid");
                            if ($stat == 101) {
                              $data = "Responsible Persion Assigned Details not Submittid yet ";
                              $color = 'color:black';
                            } else if ($stat == 0 || $stat == 2) {
                              $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                              if ($stat == 0) $color = 'color:orange';
                              else $color = 'color:darkblue';
                            } else if ($stat == 1) {
                              $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
                              $color = 'color:Green';
                            } else if ($stat == 4) {
                              $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
                              $color = 'color:#fb506e';
                            } else {
                              $data = statuswithother($con, 'pfr_history', 'pfr_id', $pfr_id, $stat, 'created_by');
                              $color = 'color:darkred';
                            }
                            ?>
                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                          </td>
                          <td> <a class="btn btn-primary" style="font-weight: 600;" href="update_pfr_details.php?id=<?php echo $otherid ?>">Details</a></td>
                        </tr>
                      <?php
                      }
                      ?>
                    </tbody>
                  </table>
                  <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                    <div class="num_rows">
                      <!--Show Numbers Of Rows -->
                      <select class="form-control" name="state" id="maxRows">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="200">200</option>
                        <option value="5000">Show ALL Rows</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="rows_count p-2"></div>
                  </div>
                  <div class="col-lg-7 col-md-5 col-sm-5 col-xs-11 text-right">
                    <div class='pagination-container'>
                      <nav>
                        <ul class="pagination"></ul>
                        <ul class="pagination1"></ul>
                      </nav>
                    </div>
                  </div>

                </div>
              </div>
              <div class="tab-pane fade" id="listing_reqtab2">
                <?php include_once('util1.php'); ?> <!--- this is listing of Update Pending report page inluding hear---->
              </div>
              <div class="tab-pane fade" id="listing_reqtab3">
                <?php include_once('util2.php'); ?> <!-- - this is listing of Update Completed report page inluding hear-- -->
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>



<script>
  id_1 = id_5;
  id_0 = id_9;
  //tooltip mouseover PDF / xsl
  $(function() {
    $('[data-toggle="tooltip"]').tooltip()
  });


  // Table column filter dynamic 
  $(document).ready(function() {
    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID th').map(function() {
      return $(this).text();
    }).get();
    // APPEND COLUMN NAMES TO FILTER
    $('.table_column_filter .toggles').append(
      $.map(th, function(ele) {
        return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                  </label>`;
      }).join('')
    );
    // CHECK ALL CHECKBOXES WHEN PAGE LOAD
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    let $form = $('.table_column_filter .toggles :checkbox');

    function toggleColumn(event) {
      let value = event.target.value;
      let status = event.target.checked;
      // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
      if (value == 'all') {
        if (status) {
          $('#listing_tableID td, #listing_tableID th').show();
          $('.table_column_filter .toggles :checkbox').prop('checked', true);
        } else {
          $('#listing_tableID td, #listing_tableID th').hide();
          $('.table_column_filter .toggles :checkbox').prop('checked', false);
        }
        $('#listing_tableID td, #listing_tableID th').toggle(status);
      } else {
        $('#listing_tableID td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
      }
    }
    $form.on('change', toggleColumn);
  });

  $(".table_filtericon").click("on", function() {
    $(".table_column_filter").toggleClass("open");
  });
</script>