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

?>
<script>
    getPagination_sree('listing_tableID1')
    function toggleColumnFilter3() {
        var crname = $('#crname1').val();
        var pnam = $('#pnam1').val();
        var spnam = $('#spnam1').val();
        var reqby = $('#reqby1').val();
        var resperson = $('#resperson1').val();
        var reqnumber = $('#reqnumber1').val();
        var sessionid = $('#sessionid').val();
        var id_1 = $('#id_9').val();
        var id_0 = $('#id_5').val();
        var whe = 'AND a.payreq_amt != c.total_amnt';
        var left = 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)';

        // alert(id_0);
        // alert(id_1);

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
                    whe: whe,
                    left: left,
                    id_1: id_1,
                    id_0: id_0
                },
                success: function(res) {
                    // console.log(res);
                    $('#listing_tableID1').html(res);
                }
            });

        } else {
            alert("Please provide both From date and To Date")
        }
    }
</script>
<div class="tab-pane fade active in" id="listing_reqtab">
    <div class="panel-heading">
        <div class="row">
            <form class="" name="search" method="get" action="">
                <div class="form-row">
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <label for="fdate">Form Date</label>
                            <div class="form-group">
                                <input type="date" name="fdate" class="form-control" id="id_9" value="">

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <label for="tdate">To Date</label>
                            <div class="form-group">
                                <input type="date" name="tdate" class="form-control" id="id_5" value="">

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <label for="creditor1">Creditor Name</label>
                            <select name="crname1" id="crname1" class="form-control select2" onchange="toggleColumnFilter3()">
                                <option value="">Select Creditor</option>
                                <?php $result = $db->getRecordsfromDatabase("DISTINCT a.organisation_id", 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['organisation_id'];
                                        $values = $db->ShowNamefromid("organisation", "prj_organisation", "id='$id'");
                                ?>
                                        <option value="<?= $id ?>"><?= $values ?></option>
                                <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <label for="pname1">Project</label>
                            <select name="pnam1" id="pnam1" class="form-control select2" onchange="toggleColumnFilter3()">
                                <option value="">Select Project</option>
                                <?php $result = $db->getRecordsfromDatabase("DISTINCT b.prjid", 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['prjid'];
                                        $values = $db->ShowNamefromid("pname", "prj_project", "id='$id'");
                                ?>
                                        <option value="<?= $id ?>"><?= $values ?></option>
                                <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <label for="spname1">Sub Project</label>
                            <select name="spnam1" id="spnam1" class="form-control select2" onchange="toggleColumnFilter3()">
                                <option value="">Select Sub Project</option>
                                <?php $result = $db->getRecordsfromDatabase("DISTINCT b.subprj_id", 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['subprj_id'];
                                        $values = $db->ShowNamefromid("spname", "prj_subproject", "id='$id'");
                                ?>
                                        <option value="<?= $id ?>"><?= $values ?></option>
                                <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <label for="reqby1">Request By</label>
                            <select name="reqby1" id="reqby1" class="form-control select2" onchange="toggleColumnFilter3()">
                                <option value="">Select Name</option>
                                <?php $result = $db->getRecordsfromDatabase("DISTINCT a.payreq_by_id", 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['payreq_by_id'];
                                        $values = $db->ShowNamefromid("fullname", "mstr_emp", "id='$id'");
                                ?>
                                        <option value="<?= $id ?>"><?= $values ?></option>
                                <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="form-group mb-1">
                            <label for="resperson1">Responsible Person</label>
                            <select name="resperson1" id="resperson1" class="form-control select2" onchange="toggleColumnFilter3()">
                                <option value="">Select Name</option>
                                <?php $result = $db->getRecordsfromDatabase("DISTINCT b.res_person", 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['res_person'];
                                        $values = $db->ShowNamefromid("fullname", "mstr_emp", "id='$id'");
                                ?>
                                        <option value="<?= $id ?>"><?= $values ?></option>
                                <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12 ">
                        <div class="form-group mb-1">
                            <label for="reqnumber1">Request Number</label>
                            <select name="reqnumber1" id="reqnumber1" class="form-control select2" onchange="toggleColumnFilter3()">
                                <option value="">Select Number</option>
                                <?php $result = $db->getRecordsfromDatabase("DISTINCT a.pay_request_id", 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row['pay_request_id'];
                                ?>
                                        <option value="<?= $id ?>"><?= $id ?></option>
                                <?php }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-2 col-sm-3 col-xs-6" style="padding-top:20px">
                        <button id="deselectAllBtn" class="btn btn-danger">Clear</button>
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-6 col-xs-12" style="padding-top:20px">
                        <div class="dropdown">
                            <span class="table_filtericon1 mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                            </span>
                            <div class="table_column_filter1">
                                <div class="toggles1">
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
        <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID1">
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

                $query1 = $db->getRecordsfromDatabase('', 'LEFT JOIN pfr c ON (c.fin_oth_req_id = b.id)', 'AND a.payreq_amt != c.total_amnt');
                $sl = 0;
                while ($row1 = mysqli_fetch_assoc($query1)) {
                    $pay_request_id = $row1['pay_request_id'];
                    $payreq_dt = $row1['payreq_dt'];
                    $org_id = $row1['organisation_id'];
                    $orgn_name = $db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
                    $prjid = $row1['prjid'];
                    $project_name = $db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
                    $subprj_id = $row1['subprj_id'];
                    $sub_prj_name = $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
                    $payreq_amt = $row1['payreq_amt'];
                    $pfr_comp_time = $row1['pfr_comp_time'];
                    $payreq_by_id = $row1['payreq_by_id'];
                    $payreq_by_name = $db->getFullName("mstr_emp", "id='$payreq_by_id'");
                    $res_person_id = $row1['res_person'];
                    $res_person_name = $db->getFullName("mstr_emp", "id='$res_person_id'");
                    $otherid = $row1['otherid'];
                    $pr_num = $row1['pr_num'];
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
                            <?php echo  ($payreq_amt - $asignamnt)  ?>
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
                <select class="form-control" name="state" id="maxRows2">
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
<script>
    // Table column filter dynamic 
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th1 = $('#listing_tableID1 th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter1 .toggles1').append(
            $.map(th1, function(ele) {
                return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                  </label>`;
            }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter1 .toggles1 :checkbox').prop('checked', true);

        let $form1 = $('.table_column_filter1 .toggles1 :checkbox');

        function toggleColumn1(event) {
            let value1 = event.target.value;
            let status1 = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value1 == 'all') {
                if (status1) {
                    $('#listing_tableID1 td, #listing_tableID1 th').show();
                    $('.table_column_filter1 .toggles1 :checkbox').prop('checked', true);
                } else {
                    $('#listing_tableID1 td, #listing_tableID1 th').hide();
                    $('.table_column_filter1 .toggles1 :checkbox').prop('checked', false);
                }
                $('#listing_tableID1 td, #listing_tableID1 th').toggle(status1);
            } else {
                $('#listing_tableID1 td:nth-child(' + (th1.indexOf(value1) + 1) + '), #listing_tableID1 th:nth-child(' + (th1.indexOf(value1) + 1) + ')').toggle();
            }
        }
        $form1.on('change', toggleColumn1);
    });

    $(".table_filtericon1").click("on", function() {
        $(".table_column_filter1").toggleClass("open");
    });
</script>