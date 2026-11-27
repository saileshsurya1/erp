<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
include_once('../../../workflownotif.php');
require_once('../../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
function allcount($con, $sessionid, $tabId)
{
    $count = 0;

    $result1 = "SELECT x.*, y.fullname AS raiser, b.id AS stid, b.sname, c.id AS cstpid, c.case_type, d.id AS crtid, d.court_name, GROUP_CONCAT(DISTINCT g.phone_no SEPARATOR ', ') AS prtyphno, GROUP_CONCAT(DISTINCT g.party_name SEPARATOR ', ') AS prtynm, GROUP_CONCAT(DISTINCT g.rspnsble_prsn SEPARATOR ', ') AS prtyrspns, GROUP_CONCAT(DISTINCT g.prty_email_id SEPARATOR ', ') AS prtymailid, GROUP_CONCAT(DISTINCT g.prty_addrss SEPARATOR ', ') AS prtyaddrss, GROUP_CONCAT(DISTINCT i.wtnss_name SEPARATOR ', ') AS witnesses, GROUP_CONCAT(DISTINCT i.wtnss_ph_no SEPARATOR ', ') AS witnsphno, GROUP_CONCAT(DISTINCT i.wtnss_email_id SEPARATOR ', ') AS wtnss_email, GROUP_CONCAT(DISTINCT i.wtnss_addrss SEPARATOR ', ') AS wtnssAddrss, f.id AS lawyer_id, f.lawyer_name, k.id AS mainId, k.created_by, q.case_status FROM leg_create_case_dtl x LEFT JOIN (SELECT cs_fllwup_no, MAX(id) AS latest_fup_id FROM leg_case_followup_dtls GROUP BY cs_fllwup_no) latest_k ON x.id = latest_k.cs_fllwup_no LEFT JOIN leg_case_followup_dtls k ON k.id = latest_k.latest_fup_id LEFT JOIN mstr_emp y ON k.created_by = y.id LEFT JOIN prj_state b ON x.state_id = b.id LEFT JOIN leg_case_type c ON x.case_typ_id = c.id LEFT JOIN leg_create_court d ON x.court_id = d.id LEFT JOIN leg_create_case_party e ON e.create_ref_id = x.id LEFT JOIN leg_create_party g ON e.party_id = g.id LEFT JOIN leg_crt_witness h ON h.cs_no = x.id LEFT JOIN leg_crt_witness_dtls i ON i.wtnss_dtls_id = h.id LEFT JOIN leg_create_lawyer f ON x.assign_lawyer_id = f.id LEFT JOIN leg_case_fllwup_outcome q ON k.id = q.cs_fllwup_ref_id WHERE x.`approve_status` = '1' GROUP BY x.id ORDER BY x.created_on DESC";

    $res = mysqli_query($con, $result1);
    if ($res) {
        $count = mysqli_num_rows($res);
    }

    return $count;
}

$atv = 'active';
?>
<style>
    .table-container {
        max-height: 400px;
        /* Adjust based on your layout */
        overflow-y: auto;
        border: 1px solid #ddd;
    }

    thead {
        position: sticky;
        top: 0;

        z-index: 10;

    }

    thead th {
        position: sticky;
        top: 0;

    }
</style>
<title>Case Follow-up : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master/legal/case_followup/case_fllwup.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left">
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $atv; ?>">
                                    <a href="<?php echo SITE_URL; ?>/basic/master/legal/case_followup/case_fllwup_list.php" onclick="tabfunction('10')">
                                        All
                                        <span class="badge">
                                            <?php echo $count = allcount($con, $sessionid, '10'); ?>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-center">
                            <h4 class="fw-bolder m-0 pt-1">Case Follow-up</h4>
                            <marquee behavior="scroll" direction="left">
                                <p class="mb-0 text-danger">Case Follow-up Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 text-right">
                            <div class="list_icon" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadpdf(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="">
                                <div class="form-row">
                                    <input type="hidden" id="currentstatus" value="">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group ">
                                            <select name="cs_no" id="cs_no" class="form-control select2" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value="">--- Select Case No ---</option>
                                                <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT `case_no` FROM `leg_create_case_dtl` WHERE case_no IS NOT NULL AND case_no != '' AND approve_status = '1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->case_no; ?>"><?php echo $fetchemprs->case_no; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group ">
                                            <select name="cs_id" id="cs_id" class="form-control select2" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value="">--- Select Case Id ---</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT case_id FROM leg_create_case_dtl WHERE case_id IS NOT NULL AND case_id != '' AND approve_status = '1'");

                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->case_id; ?>"><?php echo $fetchemprs->case_id; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="case_type" id="case_type" class="form-control select2" onChange="load_data('', 0)">
                                                <option value="">-- Select Case Type -- </option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT m.id, m.case_type FROM leg_case_type AS m LEFT JOIN leg_create_case_dtl AS f ON f.case_typ_id = m.id WHERE m.case_type IS NOT NULL AND m.case_type != '' AND f.approve_status = '1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                ?>
                                                    <option value="<?php echo $fetchemprs->case_type; ?>"><?php echo $fetchemprs->case_type; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="sectn_nm" id="sectn_nm" class="form-control select2" onChange="load_data('', 0)">
                                                <option value="">-- Select Section -- </option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT `section_name` FROM leg_create_case_dtl WHERE section_name IS NOT NULL AND section_name != '' AND approve_status = '1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                ?>
                                                    <option value="<?php echo $fetchemprs->section_name; ?>"><?php echo $fetchemprs->section_name; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="cs_state" id="cs_state" class="form-control select2" onChange="load_data('', 0)">
                                                <option value="">-- Select State -- </option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT b.id, b.`sname` FROM leg_create_case_dtl AS x LEFT JOIN `prj_state` b ON x.`state_id` = b.`id` WHERE b.`sname` IS NOT NULL AND b.`sname` != ''");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                ?>
                                                    <option value="<?php echo $fetchemprs->sname; ?>"><?php echo $fetchemprs->sname; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="cs_court" id="cs_court" class="form-control select2" onChange="load_data('', 0)">
                                                <option value="">-- Select Court Name --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT court_name FROM leg_create_court WHERE court_name IS NOT NULL AND court_name != '' AND status = '1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->court_name; ?>"><?php echo $fetchemprs->court_name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="party_name" id="party_name" class="form-control select2" onChange="load_data('', 0)">
                                                <option value="">-- Select Party Name --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT `party_name` FROM `leg_create_party` WHERE `party_name` IS NOT NULL AND `party_name` != '' AND status = '1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->party_name; ?>"><?php echo $fetchemprs->party_name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="lawyer_name" id="lawyer_name" class="form-control select2" onChange="load_data('', 0)">
                                                <option value="">-- Select Lawyer --</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT lawyer_name FROM leg_create_lawyer WHERE lawyer_name IS NOT NULL AND lawyer_name != '' AND status ='1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->lawyer_name; ?>"><?php echo $fetchemprs->lawyer_name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group ">
                                            <select name="wtnss_name" id="wtnss_name" class="form-control select2" onChange="load_data(this.value, 0)">
                                                <option class="w3-opacity" value="">--- Select Witness Name ---</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT x.wtnss_name FROM leg_crt_witness_dtls x LEFT JOIN leg_crt_witness y ON x.wtnss_dtls_id = y.id WHERE x.wtnss_name IS NOT NULL AND x.wtnss_name != '' AND y.status = '1'");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                ?>
                                                    <option value="<?php echo $fetchemprs->wtnss_name; ?>"><?php echo $fetchemprs->wtnss_name; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group ">
                                            <select name="fullname" id="fullname" class="form-control select2" onChange="load_data('', 0)">
                                                <option value=""> --- Select Created By --- </option>
                                                <?php echo getallEmployeeselectOption($con); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- From Date -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group ">
                                            <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                        </div>
                                    </div>
                                    <!-- To Date -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group ">
                                            <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                <option class="w3-opacity" value="">--- Select Case Status ---</option>
                                                <?php
                                                $fetchemp = mysqli_query($con, "SELECT DISTINCT case_status FROM leg_case_fllwup_outcome WHERE case_status IS NOT NULL AND case_status != ''");
                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                ?>
                                                    <option value="<?php echo $fetchemprs->case_status; ?>"><?php echo $fetchemprs->case_status; ?></option>
                                                <?php }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group input-group ">
                                            <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="num_rows">
                                            <!--Show Numbers Of Rows -->
                                            <select class="form-control" name="maxRows" id="maxRows" onChange="load_data('', 0)">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="10000">All</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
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
                                <div class="table-responsive table-container" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_idth'>
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th class="text-center" id="cs_no">Case Number</th>
                                                <th class="text-center" id="cs_id">Case Id</th>
                                                <th class="text-center" id="regd_dt">Registration Date</th>
                                                <th class="text-center" id="cs_type">Case Type</th>
                                                <th class="text-center" id="sctn">Section</th>
                                                <th class="text-center" id="state">State</th>
                                                <th class="text-center" id="court">Court</th>
                                                <th class="text-center" id="party_name">Party</th>
                                                <th class="text-center" id="assgn_lwyr">Assigned Lawyer</th>
                                                <th class="text-center" id="wtnss_cs">Witness In This Case</th>
                                                <th class="text-center" id="1st_hrng_dt">1st Hearing Date</th>
                                                <th class="text-center" id="cs_dscrptn">Case Description</th>
                                                <th class="text-center" id="lst_fllwp_byr">Last Followup By</th>
                                                <th class="text-center" id="lst_fllwp_dt">Last Followup Date</th>
                                                <th class="text-center" id="stts">Case Status</th>
                                                <th class="text-center" id="view">View</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            $result1 = "SELECT x.*, y.fullname AS raiser, b.id AS stid, b.sname, c.id AS cstpid, c.case_type, d.id AS crtid, d.court_name, GROUP_CONCAT(DISTINCT g.phone_no SEPARATOR ', ') AS prtyphno, GROUP_CONCAT(DISTINCT g.party_name SEPARATOR ', ') AS prtynm, GROUP_CONCAT(DISTINCT g.rspnsble_prsn SEPARATOR ', ') AS prtyrspns, GROUP_CONCAT(DISTINCT g.prty_email_id SEPARATOR ', ') AS prtymailid, GROUP_CONCAT(DISTINCT g.prty_addrss SEPARATOR ', ') AS prtyaddrss, GROUP_CONCAT(DISTINCT i.wtnss_name SEPARATOR ', ') AS witnesses, GROUP_CONCAT(DISTINCT j.`witness_type` SEPARATOR ', ') AS witnssType, GROUP_CONCAT(DISTINCT i.wtnss_ph_no SEPARATOR ', ') AS witnsphno, GROUP_CONCAT(DISTINCT i.wtnss_email_id SEPARATOR ', ') AS wtnss_email, GROUP_CONCAT(DISTINCT i.wtnss_addrss SEPARATOR ', ') AS wtnssAddrss, f.id AS lawyer_id, f.lawyer_name, k.id AS mainId, k.created_by as fllwupBy, k.`created_on` AS fllwupdt, q.case_status FROM leg_create_case_dtl x LEFT JOIN (SELECT cs_fllwup_no, MAX(id) AS latest_fup_id FROM leg_case_followup_dtls GROUP BY cs_fllwup_no) latest_k ON x.id = latest_k.cs_fllwup_no LEFT JOIN leg_case_followup_dtls k ON k.id = latest_k.latest_fup_id LEFT JOIN mstr_emp y ON k.created_by = y.id LEFT JOIN prj_state b ON x.state_id = b.id LEFT JOIN leg_case_type c ON x.case_typ_id = c.id LEFT JOIN leg_create_court d ON x.court_id = d.id AND d.`status` = '1' LEFT JOIN leg_create_case_party e ON e.create_ref_id = x.id LEFT JOIN leg_create_party g ON e.party_id = g.id AND g.`status` = '1' LEFT JOIN leg_crt_witness h ON h.cs_no = x.id AND h.`status` = '1' LEFT JOIN leg_crt_witness_dtls i ON i.wtnss_dtls_id = h.id LEFT JOIN `leg_witness_type` j ON i.`wtnss_type` = j.`id` LEFT JOIN leg_create_lawyer f ON x.assign_lawyer_id = f.id AND f.`status` = '1' LEFT JOIN leg_case_fllwup_outcome q ON k.id = q.cs_fllwup_ref_id WHERE x.`approve_status` = '1' ";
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
</div>
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_idth th').map(function() {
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
                    $('#pro_idth td, #pro_idth th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_idth td, #pro_idth th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_idth td, #pro_idth th').toggle(status);
            } else {
                $('#pro_idth td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_idth th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });

    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_idth td, #pro_idth th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "cs_fllwup";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var case_type = $('#case_type').val();
        var cs_court = $('#cs_court').val();
        var sectn_nm = $('#sectn_nm').val();
        var cs_state = $('#cs_state').val();
        var party_name = $('#party_name').val();
        var lawyer_name = $('#lawyer_name').val();
        var wtnss_name = $('#wtnss_name').val();
        var witness_type = $('#witness_type').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND ((CAST(x.regd_date AS date) >= '" + fdt + "' AND CAST(x.regd_date AS date) <= '" + tdt + "') OR (CAST(x.hearing_date AS date) >= '" + fdt + "' AND CAST(x.hearing_date AS date) <= '" + tdt + "') OR (CAST(k.created_on AS date) >= '" + fdt + "' AND CAST(k.created_on AS date) <= '" + tdt + "'))";
        } else if (fdt != '') {
            query += " AND ((CAST(x.regd_date AS date) = '" + fdt + "') OR (CAST(x.hearing_date AS date) = '" + fdt + "') OR (CAST(k.created_on AS date) = '" + fdt + "'))";
        } else if (tdt != '') {
            query += " AND ((CAST(x.regd_date AS date) = '" + tdt + "') OR (CAST(x.hearing_date AS date) = '" + tdt + "') OR (CAST(k.created_on AS date) = '" + tdt + "'))";
        }

        if (cs_no != '') {
            query += " AND x.`case_no` ='" + cs_no + "' ";
        }
        if (cs_id != '') {
            query += " AND x.`case_id` ='" + cs_id + "' ";
        }
        if (case_type != '') {
            query += " AND c.`case_type` ='" + case_type + "' ";
        }
        if (cs_court != '') {
            query += " AND d.`court_name` ='" + cs_court + "' ";
        }
        if (sectn_nm != '') {
            query += " AND x.`section_name` ='" + sectn_nm + "' ";
        }
        if (cs_state != '') {
            query += " AND b.`sname` ='" + cs_state + "' ";
        }
        if (party_name != '') {
            query += " AND g.`party_name` ='" + party_name + "' ";
        }
        if (lawyer_name != '') {
            query += " AND f.`lawyer_name` ='" + lawyer_name + "' ";
        }
        if (wtnss_name != '') {
            query += " AND i.`wtnss_name` ='" + wtnss_name + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            query += " AND q.`case_status` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.`case_no` LIKE '%" + altbsurch + "%' OR x.`case_id` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`regd_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.`assign_lawyer_id` LIKE '%" + altbsurch + "%' OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR g.`party_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`section_name` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`hearing_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(k.`created_on`, '%d-%m-%y %H:%i:%s') LIKE '%" + altbsurch + "%' OR x.`case_desc` LIKE '%" + altbsurch + "%' OR f.`lawyer_name` LIKE '%" + altbsurch + "%' OR i.`wtnss_name` LIKE '%" + altbsurch + "%' OR q.`case_status` LIKE '%" + altbsurch + "%')";
        }

        // Sorting logic
        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby = "";
        var field = "";

        // Map your display field names to actual DB columns
        var sortFieldMap = {
            'cs_no': 'x.case_no',
            'cs_id': 'x.case_id',
            'cs_type': 'c.case_type',
            'sctn': 'x.section_name',
            'state': 'b.sname',
            'court': 'd.court_name',
            'party_name': 'g.party_name',
            'assgn_lwyr': 'f.lawyer_name',
            'wtnss_cs': 'i.wtnss_name',
            '1st_hrng_dt': 'x.hearing_date',
            'cs_dscrptn': 'x.case_desc',
            'lst_fllwp_byr': 'x.id',
            'lst_fllwp_dt': 'x.id',
            'regd_dt': 'x.regd_date',
            'fullnme': 'y.fullname',
            'from_date': 'x.created_on',
            'stts': 'q.case_status',
            'view': 'x.id'
        };

        if (ascsortfield && sortFieldMap[ascsortfield]) {
            sortby = " ORDER BY " + sortFieldMap[ascsortfield] + " ASC";
        } else if (descsortfield && sortFieldMap[descsortfield]) {
            sortby = " ORDER BY " + sortFieldMap[descsortfield] + " DESC";
        } else {
            // Default sort
            sortby = " ORDER BY x.created_on DESC";
        }
        // Always group before ordering
        query += " GROUP BY x.id" + sortby;
        $.ajax({
            url: "get_case_follwp_table_data.php",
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

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        $('#pro_idth th').addClass('sorting');
    });
    $('#pro_idth th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_idth th').removeClass('desc');
            $('#pro_idth th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#pro_idth th').removeClass('desc');
            $('#pro_idth th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>

<script>
    function downloadexcel() {
        var pgNm = "cs_fllwup";
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var case_type = $('#case_type').val();
        var sectn_nm = $('#sectn_nm').val();
        var cs_state = $('#cs_state').val();
        var cs_court = $('#cs_court').val();
        var party_name = $('#party_name').val();
        var lawyer_name = $('#lawyer_name').val();
        var wtnss_name = $('#wtnss_name').val();
        var witness_type = $('#witness_type').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND ((CAST(x.regd_date AS date) >= '" + fdt + "' AND CAST(x.regd_date AS date) <= '" + tdt + "') OR (CAST(x.hearing_date AS date) >= '" + fdt + "' AND CAST(x.hearing_date AS date) <= '" + tdt + "') OR (CAST(k.created_on AS date) >= '" + fdt + "' AND CAST(k.created_on AS date) <= '" + tdt + "'))";
        } else if (fdt != '') {
            query += " AND ((CAST(x.regd_date AS date) = '" + fdt + "') OR (CAST(x.hearing_date AS date) = '" + fdt + "') OR (CAST(k.created_on AS date) = '" + fdt + "'))";
        } else if (tdt != '') {
            query += " AND ((CAST(x.regd_date AS date) = '" + tdt + "') OR (CAST(x.hearing_date AS date) = '" + tdt + "') OR (CAST(k.created_on AS date) = '" + tdt + "'))";
        }
        if (cs_no != '') {
            query += " AND x.`case_no` ='" + cs_no + "' ";
        }
        if (cs_id != '') {
            query += " AND x.`case_id` ='" + cs_id + "' ";
        }
        if (case_type != '') {
            query += " AND c.`case_type` ='" + case_type + "' ";
        }
        if (cs_court != '') {
            query += " AND d.`court_name` ='" + cs_court + "' ";
        }
        if (sectn_nm != '') {
            query += " AND x.`section_name` ='" + sectn_nm + "' ";
        }
        if (cs_state != '') {
            query += " AND b.`sname` ='" + cs_state + "' ";
        }
        if (party_name != '') {
            query += " AND g.`party_name` ='" + party_name + "' ";
        }
        if (lawyer_name != '') {
            query += " AND f.`lawyer_name` ='" + lawyer_name + "' ";
        }
        if (wtnss_name != '') {
            query += " AND i.`wtnss_name` ='" + wtnss_name + "' ";
        }
        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            query += " AND q.`case_status` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.`case_no` LIKE '%" + altbsurch + "%' OR x.`case_id` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`regd_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.`assign_lawyer_id` LIKE '%" + altbsurch + "%' OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR g.`party_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`section_name` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`hearing_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(k.`created_on`, '%d-%m-%y %H:%i:%s') LIKE '%" + altbsurch + "%' OR x.`case_desc` LIKE '%" + altbsurch + "%' OR f.`lawyer_name` LIKE '%" + altbsurch + "%' OR i.`wtnss_name` LIKE '%" + altbsurch + "%' OR q.`case_status` LIKE '%" + altbsurch + "%')";
        }

        // Sorting logic
        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby = "";
        var field = "";

        // Map your display field names to actual DB columns
        var sortFieldMap = {
            'cs_no': 'x.case_no',
            'cs_id': 'x.case_id',
            'cs_type': 'c.case_type',
            'sctn': 'x.section_name',
            'state': 'b.sname',
            'court': 'd.court_name',
            'party_name': 'g.party_name',
            'assgn_lwyr': 'f.lawyer_name',
            'wtnss_cs': 'i.wtnss_name',
            '1st_hrng_dt': 'x.hearing_date',
            'cs_dscrptn': 'x.case_desc',
            'lst_fllwp_byr': 'x.id',
            'lst_fllwp_dt': 'x.id',
            'regd_dt': 'x.regd_date',
            'fullnme': 'y.fullname',
            'from_date': 'x.created_on',
            'stts': 'q.case_status',
            'view': 'x.id'
        };

        if (ascsortfield && sortFieldMap[ascsortfield]) {
            sortby = " ORDER BY " + sortFieldMap[ascsortfield] + " ASC";
        } else if (descsortfield && sortFieldMap[descsortfield]) {
            sortby = " ORDER BY " + sortFieldMap[descsortfield] + " DESC";
        } else {
            // Default sort
            sortby = " ORDER BY x.created_on DESC";
        }
        query += " GROUP BY x.id" + sortby;
        $.ajax({
            url: "case_fllwup_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'case_fllwup_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadexcel_all() {
        var pgNm = "cs_fllwup";
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var case_type = $('#case_type').val();
        var sectn_nm = $('#sectn_nm').val();
        var cs_state = $('#cs_state').val();
        var cs_court = $('#cs_court').val();
        var party_name = $('#party_name').val();
        var lawyer_name = $('#lawyer_name').val();
        var wtnss_name = $('#wtnss_name').val();
        var witness_type = $('#witness_type').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND ((CAST(x.regd_date AS date) >= '" + fdt + "' AND CAST(x.regd_date AS date) <= '" + tdt + "') OR (CAST(x.hearing_date AS date) >= '" + fdt + "' AND CAST(x.hearing_date AS date) <= '" + tdt + "') OR (CAST(k.created_on AS date) >= '" + fdt + "' AND CAST(k.created_on AS date) <= '" + tdt + "'))";
        } else if (fdt != '') {
            query += " AND ((CAST(x.regd_date AS date) = '" + fdt + "') OR (CAST(x.hearing_date AS date) = '" + fdt + "') OR (CAST(k.created_on AS date) = '" + fdt + "'))";
        } else if (tdt != '') {
            query += " AND ((CAST(x.regd_date AS date) = '" + tdt + "') OR (CAST(x.hearing_date AS date) = '" + tdt + "') OR (CAST(k.created_on AS date) = '" + tdt + "'))";
        }
        if (cs_no != '') {
            query += " AND x.`case_no` ='" + cs_no + "' ";
        }
        if (cs_id != '') {
            query += " AND x.`case_id` ='" + cs_id + "' ";
        }
        if (case_type != '') {
            query += " AND c.`case_type` ='" + case_type + "' ";
        }
        if (cs_court != '') {
            query += " AND d.`court_name` ='" + cs_court + "' ";
        }
        if (sectn_nm != '') {
            query += " AND x.`section_name` ='" + sectn_nm + "' ";
        }
        if (cs_state != '') {
            query += " AND b.`sname` ='" + cs_state + "' ";
        }
        if (party_name != '') {
            query += " AND g.`party_name` ='" + party_name + "' ";
        }
        if (lawyer_name != '') {
            query += " AND f.`lawyer_name` ='" + lawyer_name + "' ";
        }
        if (wtnss_name != '') {
            query += " AND i.`wtnss_name` ='" + wtnss_name + "' ";
        }

        if (fullname != '') {
            query += " AND x.`created_by` = '" + fullname + "'";
        }
        if (status != '') {
            query += " AND q.`case_status` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (DATE_FORMAT(x.created_on, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.`case_no` LIKE '%" + altbsurch + "%' OR x.`case_id` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`regd_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR x.`assign_lawyer_id` LIKE '%" + altbsurch + "%' OR b.`sname` LIKE '%" + altbsurch + "%' OR c.`case_type` LIKE '%" + altbsurch + "%' OR d.`court_name` LIKE '%" + altbsurch + "%' OR g.`party_name` LIKE '%" + altbsurch + "%' OR y.`fullname` LIKE '%" + altbsurch + "%' OR x.`section_name` LIKE '%" + altbsurch + "%' OR DATE_FORMAT(x.`hearing_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(k.`created_on`, '%d-%m-%y %H:%i:%s') LIKE '%" + altbsurch + "%' OR x.`case_desc` LIKE '%" + altbsurch + "%' OR f.`lawyer_name` LIKE '%" + altbsurch + "%' OR i.`wtnss_name` LIKE '%" + altbsurch + "%' OR q.`case_status` LIKE '%" + altbsurch + "%')";
        }

        // Sorting logic
        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby = "";
        var field = "";

        // Map your display field names to actual DB columns
        var sortFieldMap = {
            'cs_no': 'x.case_no',
            'cs_id': 'x.case_id',
            'cs_type': 'c.case_type',
            'sctn': 'x.section_name',
            'state': 'b.sname',
            'court': 'd.court_name',
            'party_name': 'g.party_name',
            'assgn_lwyr': 'f.lawyer_name',
            'wtnss_cs': 'i.wtnss_name',
            '1st_hrng_dt': 'x.hearing_date',
            'cs_dscrptn': 'x.case_desc',
            'lst_fllwp_byr': 'x.id',
            'lst_fllwp_dt': 'x.id',
            'regd_dt': 'x.regd_date',
            'fullnme': 'y.fullname',
            'from_date': 'x.created_on',
            'stts': 'q.case_status',
            'view': 'x.id'
        };

        if (ascsortfield && sortFieldMap[ascsortfield]) {
            sortby = " ORDER BY " + sortFieldMap[ascsortfield] + " ASC";
        } else if (descsortfield && sortFieldMap[descsortfield]) {
            sortby = " ORDER BY " + sortFieldMap[descsortfield] + " DESC";
        } else {
            // Default sort
            sortby = " ORDER BY x.created_on DESC";
        }
        query += " GROUP BY x.id" + sortby;
        $.ajax({
            url: "case_fllwup_all_excel.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'case_fllwup_Allexcel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf(empid) {
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var cs_no = $('#cs_no').val();
        var cs_id = $('#cs_id').val();
        var case_type = $('#case_type').val();
        var sectn_nm = $('#sectn_nm').val();
        var cs_state = $('#cs_state').val();
        var cs_court = $('#cs_court').val();
        var party_name = $('#party_name').val();
        var lawyer_name = $('#lawyer_name').val();
        var wtnss_name = $('#wtnss_name').val();
        var fullname = $('#fullname').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        var empid = empid;

        window.location.replace("<?php echo SITE_URL; ?>/basic/master/legal/case_followup/case_followup_pdf_view.php?empid=" + empid + "&fdt=" + fdt + "&tdt=" + tdt + "&cs_no=" + cs_no + "&cs_id=" + cs_id + "&case_type=" + case_type + "&sectn_nm=" + sectn_nm + "&cs_state=" + cs_state + "&cs_court=" + cs_court + "&party_name=" + party_name + "&lawyer_name=" + lawyer_name + "&wtnss_name=" + wtnss_name + "&fullname=" + fullname + "&status=" + status + "&altbsurch=" + altbsurch);
    }

    // $(document).ready(function() {
    //     $('#cs_court').select2({
    //         placeholder: "-- Select Court Name --",
    //         allowClear: true,
    //         matcher: function(params, data) {
    //             // If there are no search terms, return all options
    //             if ($.trim(params.term) === '') {
    //                 return data;
    //             }

    //             // Do case-insensitive full-text match
    //             if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
    //                 return data;
    //             }

    //             // If no match, return `null`
    //             return null;
    //         }
    //     });
    // });
</script>