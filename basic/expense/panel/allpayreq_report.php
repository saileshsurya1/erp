<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');
?>
<title>Expense:All Payment Request: Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/expense/panel/css/common_css.css" rel="stylesheet">
<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 "></div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder  text-center">All Payment Request</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadpdf_alreqrpt();" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div id="listing_reqtab">
                                    <div class="panel-heading">
                                        <div class="row">
                                            <div class="form-row">
                                                <input type="hidden" id="currentstatus" value="">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Created From:</label>
                                                        <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="pname">Created To:</label>
                                                        <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" />
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="pid"><b>Request By:</b></label>
                                                        <select name="rqst_by" id="rqst_by" class="form-control select2" onChange="load_data('', 0)">
                                                            <?php echo getallEmployeeselectOption($con); ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="pid"><b>Request For:</b></label>
                                                        <select name="rqst_fr" id="rqst_fr" class="form-control select2" onChange="load_data('', 0)">
                                                            <?php echo getallEmployeeselectOption($con); ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="req_no">Request No:</label>
                                                        <select class="form-control select2" name="req_no" id="req_no" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Request No---</option>
                                                            <?php
                                                            $result =  mysqli_query($con, "SELECT x.`id`,x.`req_by`,x.`req_by_emp_code`,x.`req_no`,x.`req_time`,x.`req_for_emp_code`,x.`dr_cr_balnc`,x.`credit_limit` ,x.`purpose`,x.`sub_project_id`,x.`bill_milestone`,x.`is_approve_show`,x.`total_amount`,x.`created_on`,   a.`fullname`,    b.`pname` FROM `exp_payment_request` x, `mstr_emp` a,`prj_project` b WHERE x.`req_for`=a.`id` AND x.`project_id`=b.`id`  AND x.`status`='1'  ORDER BY x.`id` ASC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->req_no . '">' . $fetch->req_no . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="pname">Project:</label>
                                                        <select class="form-control select2" name="projectnm" id="projectnm" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Project --- </option>
                                                            <?php
                                                            $result =  mysqli_query($con, "SELECT y.`pname`, y.`id` FROM `exp_payment_request` x,`prj_project` y WHERE x.`project_id`=y.`id` AND  x.`status`='1' Group BY y.`pname` ");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->pname . '">' . $fetch->pname . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="pid"><b>Sub Project:</b></label>
                                                        <select id="subprojectid" name="subproject" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Sub Project --- </option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="purpose">Purpose:</label>
                                                        <select class="form-control select2" name="purpose" id="purpose" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Purpose---</option>
                                                            <?php
                                                            $result =  mysqli_query($con, "SELECT `purpose` FROM `exp_payment_request` WHERE `status`='1' GROUP BY `purpose` ");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->purpose . '">' . $fetch->purpose . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="orgname">Organisation:</label>
                                                        <select class="form-control select2" name="orgname" id="orgname" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Organisation---</option>
                                                            <?php
                                                            $result =  mysqli_query($con, "SELECT x.`id`,x.`prj_org_id`,b.`organisation` FROM `exp_payment_request` x,`prj_organisation` b WHERE x.`prj_org_id`=b.`id` AND x.`status`IN (0, 1, 2, 3, 4, 6)  GROUP BY b.`organisation` ORDER BY x.`id` DESC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->organisation . '">' . $fetch->organisation . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="tamnt">Total amount:</label>
                                                        <input type="text" class="form-control" id="searchTamnt" name="searchTamnt" placeholder="Search  Amount" onChange="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <label for="status">Status:</label>
                                                        <select name="status" class="form-control select2" id="status" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Status---</option>
                                                            <?php
                                                            $fetchsts = mysqli_query($con, "SELECT DISTINCT `is_approve_show` FROM exp_payment_request WHERE is_approve_show != 5  GROUP BY is_approve_show");
                                                            while ($fetchdapsts = mysqli_fetch_object($fetchsts)) {
                                                            ?>
                                                                <?php
                                                                if ($fetchdapsts->is_approve_show == 0) {
                                                                    $status =  "Request Raised";
                                                                } elseif ($fetchdapsts->is_approve_show == 2) {
                                                                    $status = "Pending";
                                                                } elseif ($fetchdapsts->is_approve_show == 1) {
                                                                    $status = "Approved";
                                                                } elseif ($fetchdapsts->is_approve_show == 6) {
                                                                    $status = "Reject";
                                                                } elseif ($fetchdapsts->is_approve_show == 3) {
                                                                    $status = "Recheck";
                                                                } elseif ($fetchdapsts->is_approve_show == 4) {
                                                                    $status = "Hold";
                                                                }
                                                                ?>
                                                                <option value="<?php echo $fetchdapsts->is_approve_show; ?>"><?php echo $status; ?></option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                                                    <label for="pname">Search:</label>
                                                    <div class="form-group input-group">
                                                        <input type="text" name="altbsurch" id="altbsurch" onkeyup="load_data('', 0)" placeholder="Search.." class="form-control">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-3 col-sm-2 col-xs-6 mt-2">
                                                    <div class="text-center">
                                                        <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                    </div>
                                                </div>
                                                <div class="col-lg-9 col-md-9 col-sm-4 col-xs-12 mt-2">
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
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th class="text-center">Sl No.</th>
                                                    <th class="text-center" id="reqst_no">Request No.</th>
                                                    <th class="text-center" id="fullname">Request By.</th>
                                                    <th class="text-center" id="reqst_for">Request for.</th>
                                                    <th class="text-center" id="tmtamt">Total amount</th>
                                                    <th class="text-center" id="purposed">Purpose</th>
                                                    <th class="text-center" id="prjct">Project</th>
                                                    <th class="text-center" id="subprjct">Sub Project</th>
                                                    <th class="text-center" id="orgname">Organisation</th>
                                                    <th class="text-center" id="reqst_dt">Request Date</th>
                                                    <th class="text-center" id="apstatus">Approval Status</th>
                                                    <th class="text-center" id="apsstatus">Approval Status Details</th>
                                                    <th class="text-center" id="apsstatus1">Payment Mode</th>
                                                    <th class="text-center">Operation</th>
                                                </tr>
                                            </thead>
                                            <?php
                                            $result1 = "SELECT x.id, x.req_for, x.req_by, x.req_by_emp_code, x.req_no, x.req_time, x.purpose, x.is_approve_show, x.nxt_aprvl_stage, x.amt_range_id, x.status, x.total_amount, x.created_on, x.stg_count_progrs, x.prj_org_id, x.req_for_emp_code, x.dr_cr_balnc, x.credit_limit, x.bill_milestone, x.dept_id, x.sub_project_id, x.pay_type, a.fullname, b.pname, o.organisation, dep.dept_name, sp.spname, x.created_by, x.bank_payment_sts,x.payment_status FROM exp_payment_request x INNER JOIN mstr_emp a ON x.req_for = a.id LEFT JOIN prj_project b ON x.project_id = b.id LEFT JOIN prj_subproject sp ON x.sub_project_id = sp.id LEFT JOIN prj_organisation o ON x.prj_org_id = o.id LEFT JOIN hr_department dep ON x.dept_id = dep.id WHERE x.`status` = '1'";

                                            ?>
                                            <tbody>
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
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    function FilterkeyWord_all_table() {
        // Count td if you want to search on all table instead of specific column
        var count = $('table').children('tbody').children('tr:first-child').children('td').length;
        // Declare variables
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != '') {
            var table = document.getElementById("pro_id");
            var tr = table.getElementsByTagName("tr");
            // Loop through all table rows, and hide those who don't match the search query
            for (i = 1; i < tr.length; i++) {
                var flag = 0;
                for (j = 0; j < count; j++) {
                    td = tr[i].getElementsByTagName("td")[j];
                    if (td) {
                        var td_text = td.innerHTML;
                        if (td.innerHTML.toLowerCase().indexOf(filter) > -1) {
                            flag = 1;
                        } else {
                            //DO NOTHING
                        }
                    }
                }
                if (flag == 1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        } else {
            //RESET TABLE
            $('#maxRows').trigger('change');
        }
    }
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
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
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            } else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function(menuItem) {
        menuItem.addEventListener('click', function() {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function(item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
    document.getElementById('searchTamnt').addEventListener('input', function() {
        // Get the search value
        var searchValue = this.value.toLowerCase();
        // Get all options in the select dropdown
        var options = document.getElementById('tamnt').options;
        // Iterate through each option and hide/show based on the search value
        for (var i = 0; i < options.length; i++) {
            var optionText = options[i].text.toLowerCase();
            var optionValue = options[i].value.toLowerCase();
            var option = options[i];
            if (optionText.includes(searchValue) || optionValue.includes(searchValue)) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        }
    });
</script>
<script>
    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var pgNm = "allpayment_req";
        var payment_type = $('#payment_type').val();
        //alert(payment_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";
        //alert(query);
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var purpose = $('#purpose').val();
        var total_amount = $('#searchTamnt').val();
        var req_no = $('#req_no').val(); //done  
        var orgname = $('#orgname').val();
        var status = $('#status').val();
        var pcount = "<?php echo $pcount; ?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (projectnm != '') {
            query += " AND b.`pname` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND sp.`spname` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR a.`fullname` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR x.`is_approve_show` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' OR b.`pname` LIKE '%" + altbsurch + "%' OR sp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`req_by` LIKE '%" + altbsurch +
                "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'prjct') {
            query += " ORDER BY b.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY sp.`spname`";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus1') {
            query += " ORDER BY x.is_approve_show";
        }
        query += sortby;
        //alert(query);
        console.log(query);
        $.ajax({
            url: "allpayreq_get_data_table.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                // payment_type: payment_type,
                // pcount: pcount
            },
            beforeSend: function() {
                $('tbody').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                console.log(obj['tbl']);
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
        $('#pro_id th').addClass('sorting');
    });
    $('#pro_id th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });

    //  live search of total amount 
    $('#searchTamnt').on('input', function() {
        var searchValue = $(this).val().toLowerCase();
        $('#pro_id tbody tr').each(function() {
            var totalAmount = $(this).find('td:eq(4)').text().toLowerCase();
            if (totalAmount.includes(searchValue)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
</script>

<script>
    function downloadexcel() {
        var query = "<?php echo $result1; ?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var purpose = $('#purpose').val();
        var total_amount = $('#searchTamnt').val();
        var req_no = $('#req_no').val(); //done  
        var orgname = $('#orgname').val();
        var status = $('#status').val();
        var pcount = "<?php echo $pcount; ?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (projectnm != '') {
            query += " AND b.`pname` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND sp.`spname` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR a.`fullname` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR x.`is_approve_show` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' OR b.`pname` LIKE '%" + altbsurch + "%' OR sp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`req_by` LIKE '%" + altbsurch +
                "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'prjct') {
            query += " ORDER BY b.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY sp.`spname`";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus1') {
            query += " ORDER BY x.is_approve_show";
        }
        query += sortby;
        //alert(query);
        $.ajax({
            url: "allpay_req_download_excel.php",
            method: "POST",
            data: {
                query: query
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'All_Payment_Request.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        // AJAX function to all activity || Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadexcel_all() {
        var query = "<?php echo $result1; ?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var purpose = $('#purpose').val();
        var total_amount = $('#searchTamnt').val();
        var req_no = $('#req_no').val(); //done  
        var orgname = $('#orgname').val();
        var status = $('#status').val();
        var pcount = "<?php echo $pcount; ?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (projectnm != '') {
            query += " AND b.`pname` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND sp.`spname` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR a.`fullname` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR x.`is_approve_show` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' OR b.`pname` LIKE '%" + altbsurch + "%' OR sp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`req_by` LIKE '%" + altbsurch +
                "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'prjct') {
            query += " ORDER BY b.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY sp.`spname`";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus1') {
            query += " ORDER BY x.is_approve_show";
        }
        query += sortby;
        //alert(query);
        $.ajax({
            url: "allpay_req_download_with_all_excel.php",
            method: "POST",
            data: {
                query: query
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'All_Payment_Request_download_with_all_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
        // AJAX function to all activity || Santosh
        allActivity('All Excel Data');
        // End
    }
</script>
<script>
    function downloadpdf_alreqrpt() {
        var query = "<?php echo $result1; ?>";
        // Search panel section..............
        var fdt = $('#from_date').val(); //done
        var tdt = $('#to_date').val(); //done
        var rqst_fr = $('#rqst_fr').val();
        var rqst_by = $('#rqst_by').val();
        var fullname = $('#fullname').val();
        var altbsurch = $('#altbsurch').val();
        var projectnm = $('#projectnm').val();
        var subprojectid = $('#subprojectid').val();
        var purpose = $('#purpose').val();
        var total_amount = $('#searchTamnt').val();
        var req_no = $('#req_no').val(); //done  
        var orgname = $('#orgname').val();
        var status = $('#status').val();
        var pcount = "<?php echo $pcount; ?>";
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (rqst_fr != '') {
            query += " AND x.`req_for` = '" + rqst_fr + "'";
        }
        if (fullname != '') {
            query += " AND a.`fullname`= '" + fullname + "'";
        }
        if (rqst_by != '') {
            query += " AND x.`req_by` = '" + rqst_by + "'";
        }
        if (req_no != '') {
            query += " AND x.`req_no` = '" + req_no + "'";
        }
        if (purpose != '') {
            query += " AND x.`purpose` = '" + purpose + "'";
        }
        if (projectnm != '') {
            query += " AND b.`pname` = '" + projectnm + "'";
        }
        if (subprojectid != '' && subprojectid != '0') {
            query += " AND sp.`spname` = '" + subprojectid + "'";
        }
        if (total_amount != '') {
            query += " AND x.`total_amount` = '" + total_amount + "'";
        }
        if (orgname != '') {
            query += " AND o.`organisation` = '" + orgname + "'";
        }
        if (status != '') {
            query += " AND x.`is_approve_show` = '" + status + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`created_on` LIKE '%" + altbsurch + "%' OR  x.`created_on` LIKE '%" + altbsurch +
                "%' OR a.`fullname` LIKE '%" + altbsurch + "%' OR x.`total_amount` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR x.`is_approve_show` LIKE '%" + altbsurch + "%' OR x.`purpose` LIKE '%" + altbsurch + "%' OR b.`pname` LIKE '%" + altbsurch + "%' OR sp.`spname` LIKE '%" + altbsurch + "%' OR x.`req_no` LIKE '%" + altbsurch + "%' OR x.`req_by` LIKE '%" + altbsurch +
                "%' )";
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
            sortby = " ORDER BY x.`id` DESC";
        }
        if (field == 'reqst_for') {
            query += " ORDER BY x.`req_for`";
        }
        if (field == 'reqst_no') {
            query += " ORDER BY x.`req_no`";
        }
        if (field == 'purposed') {
            query += " ORDER BY x.`purpose`";
        }
        if (field == 'status') {
            query += " ORDER BY x.status";
        }
        if (field == 'prjct') {
            query += " ORDER BY b.`pname`";
        }
        if (field == 'subprjct') {
            query += " ORDER BY sp.`spname`";
        }
        if (field == 'reqst_dt') {
            query += " ORDER BY x.req_time";
        }
        if (field == 'tmtamt') {
            query += " ORDER BY x.total_amount";
        }
        if (field == 'fullname') {
            query += " ORDER BY a.`fullname`";
        }
        if (field == 'orgname') {
            query += " ORDER BY o.`organisation`";
        }
        if (field == 'apstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus') {
            query += " ORDER BY x.is_approve_show";
        }
        if (field == 'apsstatus1') {
            query += " ORDER BY x.is_approve_show";
        }
        query += sortby;

        window.location.href = 'allpay_req_download_pdf.php?query=' + encodeURIComponent(query);
        // AJAX function to all activity || Santosh
        allActivity('PDF Data');
        // End
    }
</script>
<script type="text/javascript">
    $("#projectnm").change(function() {
        var projectnm = $("#projectnm").val();
        if (projectnm != '') {
            $.ajax({
                url: "sbprojectnm.php",
                data: {
                    prjnm: projectnm
                },
                type: 'POST',
                success: function(hulk) {
                    var pd = $.trim(hulk);
                    $("#subprojectid").html(pd);
                }
            });
        }
    })
    // AJAX function to all activity || Santosh
    var module = "Expense";
    var sub_module = "Expense Report";
    var sub_sub_module = "All Payment Requests";
    var sub_sub_module2 = "All Payment Request";
    var module_dtls = "expense/panel/allpayreq_report.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function allActivity(action) {
        $.ajax({
            url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
            method: 'POST',
            data: {
                module: module,
                sub_module: sub_module,
                sub_sub_module: sub_sub_module,
                sub_sub_module2: sub_sub_module2,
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
    // End
</script>