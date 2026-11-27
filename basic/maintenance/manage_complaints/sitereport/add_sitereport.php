<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php'); //-  for header 
include_once("../../../erp_reports/all_activity/function.php");
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Complaints To Me : Suryam Group</title>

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

    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }

    @media (min-width: 320px) and (max-width: 480px) {
        #listing_tableID thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }

        .top-sec {
            margin-top: 30%;
        }
    }

    .side {
        display: flex;
        justify-content: flex-end;
    }

    th#act {
        width: 7%;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Complaints To Me</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <?php
                            // Get tab selection from URL
                            $val_tab_list = isset($_GET['tab_list']) ? $_GET['tab_list'] : '';

                            // Set active class for the tab
                            if ($val_tab_list != '') {
                                $acive_class1 = ($val_tab_list == 'all_tab') ? 'active' : '';
                            } else {
                                $acive_class1 = 'active';
                            }
                            $count_query = mysqli_query($con, " SELECT COUNT(DISTINCT x.ticket_number) AS total
                                                            FROM main_complaints x
                                                            LEFT JOIN prj_project y ON x.costcent = y.id
                                                            LEFT JOIN mstr_status z ON x.complaint_status = z.id
                                                            LEFT JOIN prj_subproject c ON x.sub_proj = c.id
                                                            LEFT JOIN main_complain_mstr b ON x.cid = b.id
                                                            LEFT JOIN mstr_emp m ON x.complaintby_id = m.id
                                                            LEFT JOIN main_complaints_assigned_to a ON x.ticket_number = a.ticket_number
                                                            LEFT JOIN prj_organisation o ON y.ptype_org = o.id
                                                            LEFT JOIN mstr_emp ms ON a.cmplnt_assignedto = ms.id
                                                            WHERE x.status = '1' 
                                                            AND x.complaint_status IN (1,2,3,6) 
                                                            AND x.ticket_number IN ( SELECT ticket_number FROM main_complaints_assigned_to 
                                                          WHERE cmplnt_assignedto = '$sessionid')
                                                        ");

                            $count_row = mysqli_fetch_assoc($count_query);
                            $total_count = $count_row['total'];
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?= $acive_class1 ?>">
                                    <a href="givencomplaints.php?tab_list=all_tab">
                                        Total Count<span id="all_tab" class="badge badge-light"><?= $total_count; ?></span>
                                    </a>
                                </li>
                            </ul>

                            <input type="hidden" name="menuid" id="menuid" value="<?php echo $menuid; ?>"> <!--menu-->
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <!-- <button onclick="javascript:location.href='check_valuation.php'" class="btn btn-success btn-xs" style="font-weight: bold;">ADD Project Valuation</button> -->

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(3)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="from_date" class="form-control" id="from_date" value="" placeholder="From Date" onblur="load_data('',0);" autocomplete="off">

                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <div class="input-group">
                                            <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0);">
                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="created_id" id="created_id" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getemp = mysqli_query($con, "SELECT  m.id,m.fullname FROM  `mstr_emp` m  GROUP BY m.id ORDER BY m.fullname ASC");
                                            echo "<option value='' >--Select Created By--</option>";
                                            if ($getemp->num_rows > 0) {
                                                while ($ftch_emp = $getemp->fetch_object()) {
                                                    echo "<option value='" . $ftch_emp->id . "'>" . $ftch_emp->fullname . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="cmplnt_assignto" id="cmplnt_assignto" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getprj = mysqli_query($con, "SELECT y.id,y.fullname FROM `main_complaints_assigned_to` x, `mstr_emp` y WHERE x.`cmplnt_assignedto`= y.`id` GROUP BY y.id");
                                            echo "<option value='' >--Select Assign To--</option>";
                                            if ($getprj->num_rows > 0) {
                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->fullname . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="comp_type" id="comp_type" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getcomp = mysqli_query($con, "SELECT cname FROM `main_complain_mstr` ");
                                            echo "<option value='' >--Select Complain Type--</option>";
                                            if ($getcomp->num_rows > 0) {
                                                while ($ftch_comp = $getcomp->fetch_object()) {
                                                    echo "<option value='" . $ftch_comp->cname . "'>" . $ftch_comp->cname . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="ticket_num" id="ticket_num" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getticket = mysqli_query($con, "SELECT x.ticket_number FROM `main_complaints` x ");
                                            echo "<option value='' >--Select Ticket Number--</option>";
                                            if ($getticket->num_rows > 0) {
                                                while ($ftch_ticket = $getticket->fetch_object()) {
                                                    echo "<option value='" . $ftch_ticket->ticket_number . "'>" . $ftch_ticket->ticket_number . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="p_id" id="p_id" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                            $getprj = mysqli_query($con, "SELECT * FROM `prj_project`  WHERE status = '1' ");
                                            echo "<option value='' >--Select Project--</option>";
                                            if ($getprj->num_rows > 0) {
                                                while ($ftch_prj = $getprj->fetch_object()) {
                                                    echo "<option value='" . $ftch_prj->pname . "'>" . $ftch_prj->pname . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="sub_id" id="sub_id" class="form-control select2" onchange="load_data('',0);">
                                            <option value=""> -- Select Sub Project -- </option>
                                            <?php
                                            $qryprj = mysqli_query($con, "SELECT * FROM prj_subproject WHERE status = '1' ");
                                            while ($subprj = mysqli_fetch_object($qryprj)) {
                                                echo "<option value='" . $subprj->spname . "' " . $sel . ">" . $subprj->spname . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="input-group mb-1 custom-search-form">
                                        <input type="text" class="form-control" id="search_input_all" onkeyup="load_data('',0)" placeholder="Search..." autocomplete="off">
                                        <span class="input-group-btn">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                    <div class="num_rows mb-1">
                                        <!--Show Numbers Of Rows -->
                                        <select class="form-control select2 " name="state" id="maxRows" onChange="load_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="5000">Show ALL Rows</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-10 col-sm-3 col-xs-6">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                        <span class="pull-left table_filtericon" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                        </div>
                    </div>
                    <div class="panel-body p-0" id="resultDetails">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="tab-info-1">
                                <div class="table-responsive">
                                    <table class="table table-bordered w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="x.id" class="text-center sorting">SlNO</th>
                                                <th id="x.id" class="text-center sorting">Created By</th>
                                                <th id="a.cmplnt_assignedto" class="text-center sorting">Assigned To</th>
                                                <th id="x.id" class="text-center sorting">Ticket Number</th>
                                                <th id="y.pname" class="text-center sorting">Project Name</th>
                                                <th id="c.sname" class="text-center sorting">SubProject Name</th>
                                                <th id="x.id" class="text-center sorting">Registered Date</th>
                                                <th id="b.cname" class="text-center sorting">Complain Type</th>
                                                <th id="z.sname" class="text-center sorting">Status</th>
                                                <th id="x.id" class="text-center sorting">Closing Status</th>
                                                <th id="x.id" class="text-center sorting">Actions</th>
                                                <input type="hidden" id="col" name="col" value="">
                                                <input type="hidden" id="ord" name="ord" value="desc">
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="rows_count"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
        </div>
    </section>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php');

?>
<!-- ============================================================
     RESCHEDULE MODAL — paste just before new_footer.php include
     ============================================================ -->
<!-- RESCHEDULE MODAL -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" role="dialog"
     aria-labelledby="rescheduleModalLabel" aria-hidden="true"
     data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border:none; border-radius:10px; overflow:hidden;">

     <!-- NEW header -->
<div style="background:#c98689; padding:16px 22px;
            display:flex; align-items:center; justify-content:space-between;">
  <div style="display:flex; align-items:center; gap:12px;">
    <div style="width:38px; height:38px; border-radius:50%;
                background:rgba(255,255,255,0.2); border:1px solid rgba(255,255,255,0.35);
                display:flex; align-items:center; justify-content:center;">
      <i class="fa fa-calendar" style="color:#fff; font-size:16px;"></i>
    </div>
    <div>
      <div style="color:#fff; font-size:15px; font-weight:700; letter-spacing:.2px;">
        Reschedule Complaint
      </div>
      <div style="color:rgba(255,255,255,0.75); font-size:11px;" id="modal_dpr_subtitle">
        Auto-calculated due date from buffer days
      </div>
    </div>
  </div>
  <button type="button" data-dismiss="modal"
          style="background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.3);
                 color:#fff; font-size:18px; line-height:1; cursor:pointer; padding:0;
                 width:28px; height:28px; border-radius:50%; display:flex;
                 align-items:center; justify-content:center;">
    &times;
  </button>
</div>

      <!-- DPR State banner (shown conditionally) -->
      <div id="dpr_state_banner" style="display:none; padding:8px 22px;
           font-size:12px; font-weight:600;"></div>

      <div class="modal-body" style="padding:20px 22px; background:#fff;">

        <!-- Hidden fields -->
        <input type="hidden" id="reschedule_comp_id" />
        <input type="hidden" id="reschedule_tkt_no"  />

        <!-- Alert box -->
        <div id="reschedule_msg" style="display:none; margin-bottom:12px;
             border-radius:6px; padding:8px 14px; font-size:13px;"></div>

        <!-- Info cards row -->
        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; margin-bottom:18px;">

          <div style="background:#f8f9fa; border-radius:8px; padding:10px 14px;
                      border-left:3px solid #6c757d;">
            <div style="font-size:10px; color:#888; font-weight:700;
                        text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px;">
              Ticket No
            </div>
            <div id="reschedule_tkt_display"
                 style="font-size:13px; font-weight:700; color:#333;">—</div>
          </div>

          <div style="background:#fff8f0; border-radius:8px; padding:10px 14px;
                      border-left:3px solid #e67e22;">
            <div style="font-size:10px; color:#e67e22; font-weight:700;
                        text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px;">
              New Due Date
            </div>
            <div id="reschedule_due_dt_display"
                 style="font-size:13px; font-weight:700; color:#c0392b;">—</div>
            <input type="hidden" id="reschedule_due_dt" />
            <div id="buffer_info_label"
                 style="font-size:10px; color:#27ae60; font-weight:600;
                        margin-top:3px; display:none;"></div>
          </div>

          <div style="background:#f0f8ff; border-radius:8px; padding:10px 14px;
                      border-left:3px solid #3498db;">
            <div style="font-size:10px; color:#3498db; font-weight:700;
                        text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px;">
              Current Close Date
            </div>
            <div id="reschedule_closedt_display"
                 style="font-size:13px; font-weight:700; color:#333;">—</div>
          </div>

        </div>

        <!-- Reason textarea -->
        <div style="margin-bottom:16px;">
          <label style="font-size:12px; font-weight:700; color:#444;
                        text-transform:uppercase; letter-spacing:.5px; display:block; margin-bottom:6px;">
            Reschedule Reason <span style="color:red;">*</span>
          </label>
          <textarea id="reschedule_reason" class="form-control"
                    rows="3" maxlength="500"
                    style="border:1px solid #ddd; border-radius:6px; font-size:13px;
                           resize:none; padding:10px 12px;"
                    placeholder="Enter a detailed reason for rescheduling (min. 10 characters)..."></textarea>
          <div style="text-align:right; font-size:11px; color:#aaa; margin-top:3px;">
            <span id="char_count">0</span> / 500
          </div>
        </div>

        <!-- History section -->
        <div style="background:#fafafa; border-radius:8px; border-top:2px solid #e67e22;
                    padding:14px 16px;">
          <div style="font-size:11px; font-weight:700; color:#e67e22; margin-bottom:10px;
                      display:flex; align-items:center; gap:6px; text-transform:uppercase;
                      letter-spacing:.5px;">
            <i class="fa fa-history" style="font-size:12px;"></i>
            Reschedule History
          </div>
          <div id="reschedule_history_wrap">
            <p style="color:#bbb; font-size:13px; text-align:center; margin:8px 0;">
              History will appear here...
            </p>
          </div>
        </div>

      </div><!-- /modal-body -->

      <!-- Footer -->
      <div style="padding:12px 22px; background:#f8f9fa;
                  border-top:1px solid #eee; display:flex;
                  justify-content:flex-end; gap:8px;">
        <button type="button" data-dismiss="modal"
                style="background:#fff; border:1px solid #ddd; padding:8px 18px;
                       border-radius:6px; font-size:13px; color:#555; cursor:pointer;">
          <i class="fa fa-times"></i>&nbsp; Cancel
        </button>
        <button type="button" id="btnSubmitReschedule"
                style="background:#e67e22; border:none; padding:8px 20px;
                       border-radius:6px; font-size:13px; color:#fff;
                       font-weight:700; cursor:pointer;">
          <i class="fa fa-save"></i>&nbsp; Submit Reschedule
        </button>
      </div>

    </div>
  </div>
</div>
<!-- END RESCHEDULE MODAL -->
<!-- ============================================================
     END RESCHEDULE MODAL
     ============================================================ -->
<script>
    $('#from_date,#to_date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD/MM/YYYY',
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
</script>
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>

<script>
    // Table column filter dynamic             
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#listing_tableID th').map(function() {
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO filterR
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
<script>
    $('#listing_tableID th.sorting').on("click", function() {
        var col = $('#col').val();
        var ord = $('#ord').val();
        if (col == "") {
            // Reset sorting classes for all headers
            $('#listing_tableID th').removeClass('desc asc');
            // Add ascending class to the clicked header
            $(this).addClass('asc');
            // Set column and order values
            var col = $(this).attr("id");
            var ord = "asc";
            $('#col').val(col);
            $('#ord').val(ord);
        } else {
            if ($(this).hasClass('asc')) {
                // Reset sorting classes for all headers
                $('#listing_tableID th').removeClass('desc asc');
                // Add descending class to the clicked header
                $(this).addClass('desc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "desc";
                $('#col').val(col);
                $('#ord').val(ord);
            } else {
                // Reset sorting classes for all headers
                $('#listing_tableID th').removeClass('desc asc');
                // Add ascending class to the clicked header
                $(this).addClass('asc');
                // Set column and order values
                var col = $(this).attr("id");
                var ord = "asc";
                $('#col').val(col);
                $('#ord').val(ord);
            }
        }
        load_data();
    });

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var cmplnt_assignto = $('#cmplnt_assignto').val();
        var comp_type = $('#comp_type').val();
        var p_id = $('#p_id').val();
        var sub_id = $('#sub_id').val();
        var created_id = $('#created_id').val();
        var ticket_num = $('#ticket_num').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";

        var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }

        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        $.ajax({
            url: "add_sitereport_ajax.php",
            method: "POST",
            data: {
                action: "add_sitereport",
                page: current,
                limit: limit,
                start: start,
                sts: sts,
                ticket_num: ticket_num,
                cmplnt_assignto: cmplnt_assignto,
                comp_type: comp_type,
                p_id: p_id,
                sub_id: sub_id,
                created_id: created_id,
                col: col,
                ord: ord,
                searchall: searchall,
                from_dt: from_dt,
                to_dt: to_dt,
                tab_listdata: tab_listdata,

            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tableID tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        load_data();
        //$('#listing_tableID th').addClass('sorting');            

    });
</script>
<script>
    // This Script is Dynamic Hide/Show for "Tracking Report" Table
    $(document).ready(function() {
        $("#showtrack<?php echo $fetch->id; ?>").hide();

        $("#track<?php echo $fetch->id; ?>").click(function() {
            $("#showtrack<?php echo $fetch->id; ?>").show();
        });

        $("#ctrack<?php echo $fetch->id; ?>").click(function() {
            $("#showtrack<?php echo $fetch->id; ?>").hide();
        });
    });
</script>
<script type="text/javascript">
   var module = "Maintenance";
   var sub_module = "Complaints To Me";
   var sts_dtls = "Download Excel/PDF";
   var module_dtls = "maintenance/manage_complaints/complaints_to_me.php";
   var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
   var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    function download_excelpdf(option) {
        var limit = $('#maxRows').val();
        var cmplnt_assignto = $('#cmplnt_assignto').val();
        var comp_type = $('#comp_type').val();
        var project = $('#p_id').val();
        var subproject = $('#sub_id').val();
        var created_id = $('#created_id').val();
        var ticket_num = $('#ticket_num').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var tab_listdata = "<?php if (isset($_GET['tab_list'])) {
                                echo $val_tab_list;
                            } else {
                                echo '';
                            } ?>";

        var from_dt = $('#from_date').val().replace(/-/g, '/');
        if (from_dt) {
            var parts = from_dt.split('/');
            from_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        var to_dt = $('#to_date').val().replace(/-/g, '/');
        if (to_dt) {
            var parts = to_dt.split('/');
            to_dt = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
        }
        if (option == 1) {
            var comp_to_me = 'comp_to_me';
            window.location.replace("complaints_to_me_pdf.php?action=" + comp_to_me + "&cmplnt_assignto=" + cmplnt_assignto + "&comp_type=" + comp_type + "&project=" + project + "&subproject=" + subproject + "&created_id=" + created_id + "&ticket_num=" + ticket_num + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&searchall=" + searchall + "&tab_listdata=" + tab_listdata);
            allActivity('PDF Data');
        }
        if (option == 2) {
            var comp_to_me = 'comp_to_me';
            window.location.replace("complaints_to_me_excel.php?action=" + comp_to_me + "&cmplnt_assignto=" + cmplnt_assignto + "&comp_type=" + comp_type + "&project=" + project + "&subproject=" + subproject + "&created_id=" + created_id + "&ticket_num=" + ticket_num + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&searchall=" + searchall + "&tab_listdata=" + tab_listdata);
            allActivity('Excel Data');
        }
        if (option == 3) {
            var comp_to_me = 'comp_to_me';
            window.location.replace("complaints_to_me_allexcel.php?action=" + comp_to_me + "&cmplnt_assignto=" + cmplnt_assignto + "&comp_type=" + comp_type + "&project=" + project + "&subproject=" + subproject + "&created_id=" + created_id + "&ticket_num=" + ticket_num + "&from_dt=" + from_dt + "&to_dt=" + to_dt + "&sts=" + sts + "&searchall=" + searchall + "&tab_listdata=" + tab_listdata);
            allActivity('Excel All Data');
        }

    }
    // AJAX function to all activity
      function allActivity(action) {
         $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
               module: module,
               sub_module: sub_module,
               sts_dtls: action,
               module_dtls: module_dtls,
               ip_address: ip_address,
               sessionid: sessionid
            },
            success: function(response) {
               console.log('All Activity:', response);
            },
            error: function(xhr, status, error) {
               console.error('Error in All Activity AJAX request:', error);
            }
         });
      }

</script>
<script>
/* ============================================================
   RESCHEDULE MODULE
   ============================================================ */

/* ---- 1. Open modal ---- */
$(document).on('click', '.btnReschedule', function () {
    var compId     = $(this).data('id');
    var tktNo      = $(this).data('tkt');
    var closedt    = $(this).data('closedt');
    var autoDueDt  = $(this).data('autoduedt');   // YYYY-MM-DD
    var bufferDays = $(this).data('bufferdays');
    var dprState   = $(this).data('dprstate');    // blocked | future | normal

    // Hidden + display fields
    $('#reschedule_comp_id').val(compId);
    $('#reschedule_tkt_no').val(tktNo);
    $('#reschedule_tkt_display').text(tktNo);
    $('#reschedule_closedt_display').text(closedt || 'N/A');
    $('#reschedule_due_dt').val(autoDueDt);
    $('#reschedule_due_dt_display').text(formatDateDMY(autoDueDt));

    // Buffer label
    if (bufferDays > 0) {
        $('#buffer_info_label').text('Today + ' + bufferDays + ' buffer day(s)').show();
    } else {
        $('#buffer_info_label').text('No buffer days set').show();
    }

    // DPR state banner
    var banner = $('#dpr_state_banner');
    var subtitle = $('#modal_dpr_subtitle');
    banner.hide().removeClass();

    if (dprState === 'blocked') {
        banner.show()
              .css({'background':'#dc3545','color':'#fff'})
              .html('<i class="fa fa-lock"></i>&nbsp; DPR is BLOCKED — due date has passed. Rescheduling is required.');
        subtitle.text('Due date has passed — immediate action needed');
       subtitle.css('color','rgba(255,255,255,0.8)');
    } else if (dprState === 'future') {
        banner.show()
              .css({'background':'#d1ecf1','color':'#0c5460'})
              .html('<i class="fa fa-info-circle"></i>&nbsp; Due date is more than 15 days away. You can still reschedule if needed.');
        subtitle.text('Due date is comfortably in the future');
        subtitle.css('color','rgba(255,255,255,0.45)');
    } else {
        subtitle.text('Auto-calculated due date from buffer days');
        subtitle.css('color','rgba(255,255,255,0.45)');
    }

    // Reset
    $('#reschedule_reason').val('');
    $('#char_count').text('0');
    $('#reschedule_msg').hide().html('');
    $('#btnSubmitReschedule').prop('disabled', false)
        .html('<i class="fa fa-save"></i>&nbsp; Submit Reschedule')
        .css('background','#e67e22');

    $('#rescheduleModal').modal('show');
    loadRescheduleHistory(compId);
});

/* ---- 2. Character counter ---- */
$(document).on('input', '#reschedule_reason', function () {
    var len = $(this).val().length;
    $('#char_count').text(len);
    $('#char_count').css('color', len >= 490 ? '#dc3545' : '#aaa');
});

/* ---- 3. Submit AJAX ---- */
$(document).on('click', '#btnSubmitReschedule', function () {
    var comp_id = $('#reschedule_comp_id').val();
    var tkt_no  = $('#reschedule_tkt_no').val();
    var due_dt  = $('#reschedule_due_dt').val();
    var reason  = $.trim($('#reschedule_reason').val());

    if (due_dt === '') {
        showRescheduleMsg('<i class="fa fa-warning"></i> Requested due date is missing.', 'danger');
        return;
    }
    if (reason === '') {
        showRescheduleMsg('<i class="fa fa-warning"></i> Please enter the reschedule reason.', 'danger');
        $('#reschedule_reason').focus();
        return;
    }
    if (reason.length < 10) {
        showRescheduleMsg('<i class="fa fa-warning"></i> Reason must be at least 10 characters.', 'danger');
        $('#reschedule_reason').focus();
        return;
    }

    $('#btnSubmitReschedule').prop('disabled', true)
        .html('<i class="fa fa-spinner fa-spin"></i> Submitting...')
        .css('background','#aaa');

    $.ajax({
        url      : 'add_sitereport_ajax.php',
        type     : 'POST',
        dataType : 'json',
        data     : {
            action            : 'reschedule_complaint',
            comp_id           : comp_id,
            tkt_no            : tkt_no,
            req_Due_dt        : due_dt,
            reschedule_reason : reason
        },
        success: function (res) {
            if (res.status === 'success') {
                showRescheduleMsg(
                    '<i class="fa fa-check-circle"></i> ' + res.message, 'success'
                );
                $('#reschedule_reason').val('');
                $('#char_count').text('0');
                loadRescheduleHistory(comp_id);
                setTimeout(function () {
                    $('#rescheduleModal').modal('hide');
                    load_data(); // refresh table
                }, 2000);
            } else {
                showRescheduleMsg(
                    '<i class="fa fa-times-circle"></i> ' + res.message, 'danger'
                );
            }
        },
        error: function () {
            showRescheduleMsg('<i class="fa fa-times-circle"></i> Server error. Please try again.', 'danger');
        },
        complete: function () {
            $('#btnSubmitReschedule').prop('disabled', false)
                .html('<i class="fa fa-save"></i>&nbsp; Submit Reschedule')
                .css('background','#e67e22');
        }
    });
});

/* ---- 4. Load history ---- */
function loadRescheduleHistory(compId) {
    $('#reschedule_history_wrap').html(
        '<p style="color:#aaa;font-size:13px;text-align:center;margin:8px 0;">' +
        '<i class="fa fa-spinner fa-spin"></i> Loading...</p>'
    );
    $.ajax({
        url      : 'add_sitereport_ajax.php',
        type     : 'POST',
        dataType : 'json',
        data     : { action: 'get_reschedule_list', comp_id: compId },
        success: function (res) {
            if (res.status === 'success' && res.data.length > 0) {
                var html = '<div style="max-height:190px;overflow-y:auto;">'
                         + '<table class="table table-condensed" style="font-size:11px;'
                         + 'margin-bottom:0;border-collapse:collapse;">'
                         + '<thead><tr style="background:#f0f0f0;">'
                         + '<th style="padding:5px 8px;color:#666;">#</th>'
                         + '<th style="padding:5px 8px;color:#666;">Updated By</th>'
                         + '<th style="padding:5px 8px;color:#666;">New Due Date</th>'
                         + '<th style="padding:5px 8px;color:#666;">Remarks</th>'
                         + '<th style="padding:5px 8px;color:#666;">On</th>'
                         + '</tr></thead><tbody>';

                $.each(res.data, function (i, row) {
                    var isReschedule = row.descp && row.descp.indexOf('Rescheduled') !== -1;
                    var bg           = isReschedule ? '#fff8f0' : '#fff';
                    var badge        = isReschedule
                        ? '<span style="background:#e67e22;color:#fff;font-size:9px;'
                          + 'padding:1px 5px;border-radius:3px;margin-right:4px;">Rescheduled</span>'
                        : '';
                    html += '<tr style="background:' + bg + ';border-bottom:1px solid #f0f0f0;">'
                          + '<td style="padding:5px 8px;">' + (i+1) + '</td>'
                          + '<td style="padding:5px 8px;">' + (row.created_by_name||'-') + '</td>'
                          + '<td style="padding:5px 8px;"><b style="color:#e67e22;">'
                          +   formatDateDMY(row.req_Due_dt) + '</b></td>'
                          + '<td style="padding:5px 8px;">' + badge
                          +   (row.descp ? row.descp.replace(/\n/g,'<br>') : '-') + '</td>'
                          + '<td style="padding:5px 8px;color:#888;">'
                          +   formatDateTimeDMY(row.createdOn) + '</td>'
                          + '</tr>';
                });
                html += '</tbody></table></div>';
                $('#reschedule_history_wrap').html(html);
            } else {
                $('#reschedule_history_wrap').html(
                    '<p style="color:#bbb;font-size:12px;text-align:center;margin:8px 0;">'
                    + 'No reschedule history for this complaint.</p>'
                );
            }
        },
        error: function () {
            $('#reschedule_history_wrap').html(
                '<p style="color:#dc3545;font-size:12px;text-align:center;">Failed to load history.</p>'
            );
        }
    });
}

/* ---- 5. Alert helper ---- */
function showRescheduleMsg(msg, type) {
    var colors = {
        success : { bg:'#d4edda', color:'#155724', border:'#c3e6cb' },
        danger  : { bg:'#f8d7da', color:'#721c24', border:'#f5c6cb' },
        warning : { bg:'#fff3cd', color:'#856404', border:'#ffeeba' }
    };
    var c = colors[type] || colors.danger;
    $('#reschedule_msg')
        .css({ background: c.bg, color: c.color,
               border: '1px solid ' + c.border, 'border-radius': '6px',
               padding: '8px 14px', 'font-size': '13px' })
        .html(msg).show();
    if (type !== 'success') {
        setTimeout(function () { $('#reschedule_msg').fadeOut(); }, 4000);
    }
}

/* ---- 6. Date helpers ---- */
function formatDateDMY(s) {
    if (!s || s === '0000-00-00') return '-';
    var p = s.split('-');
    return p.length === 3 ? p[2]+'-'+p[1]+'-'+p[0] : s;
}
function formatDateTimeDMY(s) {
    if (!s || s === '0000-00-00 00:00:00') return '-';
    var p = s.split(' ');
    return formatDateDMY(p[0]) + (p[1] ? ' ' + p[1] : '');
}
</script>