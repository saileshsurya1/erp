<?php
require_once('../../auth.php'); 
require_once('../../config.php');
require_once '../../new_header.php';

?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Register FD : Suryam Group</title>

<style type="text/css">
#pro_id thead {
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
}

.table-responsive {
    overflow-x: unset;
}

@media (min-width: 320px) and (max-width: 767px) {
    #pro_id thead {
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
    }
}
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <!-- sailesh start 25-09-2026 -->
                        <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12" style="margin: 0px; padding: 5px;">
                            <?php 
                            $current_pg_type = isset($_GET['pg_type']) && $_GET['pg_type'] != "" ? $_GET['pg_type'] : "live";
                            if ($current_pg_type == "live") {
                              $abgc = '#28A745';
                              $atc = 'white';
                              $vatv = 'active';
                            } else {
                              $abgc = 'white';
                              $atc = '#28A745';
                              $vatv = "";
                            } 
                            if ($current_pg_type == "expiry") {
                              $ebgc = '#fd7e14';
                              $eatc = 'white';
                              $eatv = 'active';
                            } else {
                              $ebgc = 'white';
                              $eatc = '#fd7e14';
                              $eatv = "";
                            }
                            if ($current_pg_type == "closed") {
                              $cbgc = '#DC3545';
                              $catc = 'white';
                              $catv = 'active';
                            } else {
                              $cbgc = 'white';
                              $catc = '#DC3545';
                              $catv = "";
                            } ?>

                            <ul class="nav nav-tabs mt-1" style="display: flex; flex-wrap: wrap; gap: 3px;">
                                <li class="tablinks"><a href="live_register.php?pg_type=live"
                                        style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 12px;"
                                        class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="live_register.php?pg_type=expiry"
                                        style="border: 1px solid #fd7e14; background-color:<?php echo $ebgc ?> ; color: <?php echo $eatc ?>;padding: 6px 12px;"
                                        class="btn btn-md <?php echo $eatv ?>">Expiry <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="live_register.php?pg_type=closed"
                                        style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 12px;"
                                        class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a>
                                </li>
                                <li class="tablinks"><a href="fixed_deposit/fd_partial/fd_transactions_register.php"
                                        style="border: 1px solid #17a2b8; background-color:#17a2b8; color:white; padding: 6px 12px;"
                                        class="btn btn-md"><i class="fa fa-exchange"></i> Cancellation / Encashment Register</a>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo htmlspecialchars($current_pg_type); ?>">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center m-1">Register FD</h4>
                            <marquee>
                                <p class="mb-0 text-danger"><?php echo ($current_pg_type == 'closed' ? 'Closed' : ($current_pg_type == 'expiry' ? 'Expiry' : 'Live')); ?> Register FD Listing</p>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="padding: 5px; margin: 0px;">
                        <!-- 25-09-2026 end -->
                            <div class="list_icon text-right" id="currentstatus">
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download PDF"><i
                                        class="fa fa-file-pdf fa-lg" style="color: #dc3545;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content p-2">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <label>Total Amount: <font color='Red'><b><span id="sumval"></span></b></font></label>
                                    <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID'];?>>
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="from_date" id="from_date" class="form-control"
                                                    placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                
                                                <select name="slctorg" id="slctorg" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php 
                                                        $slctqry =mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_fddtls` x, `prj_organisation` y WHERE x.`orgnist`=y.`id`  Group By x.`orgnist`");
                                                        while ($fetchorg= mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="'.$fetchorg->orgnist.'">'.$fetchorg->organisation.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="fd_no" class="form-control select2" id="fd_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">FD NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.fd_no FROM fin_fddtls as f");
                                                  while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->fd_no; ?>">
                                                        <?php echo $fetchemprs->fd_no; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="account_no" class="form-control select2" id="account_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">ACCOUNT NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.accntno FROM fin_fddtls as f");
                                                  while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->accntno; ?>">
                                                        <?php echo $fetchemprs->accntno; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="bank_nm" class="form-control select2" id="bank_nm"
                                                    onChange="load_data('', 0)">
                                                    <option value="">BANK NAME</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.fd_banknm FROM fin_fddtls as f");
                                                  while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->fd_banknm; ?>">
                                                        <?php echo $fetchemprs->fd_banknm; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="assignby" class="form-control select2" id="emp_name"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Raised By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.created_by AS createBy, m.id, m.fullname FROM fin_fddtls as f INNER JOIN mstr_emp as m on f.created_by = m.id");
                                                  while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->id; ?>">
                                                        <?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows mb-1">
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    <option value="10"
                                                        <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onClick="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                                            <div class="pull-right">
                                                <a class="btn btn-bitbucket mr-2 pull-left"
                                                    onclick="window.location.reload();">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                                </a>
                                                <span class="pull-left table_filtericon"
                                                    style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-filter btn btn-success form-control"
                                                        aria-hidden="true"></i>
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

                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                                <th id="sl_no" class="text-center">#</th>
                                                <!-- sailesh start 25-09-2026 -->
                                                <th id="unique_fd_id" class="text-center">Unique FD ID</th>
                                                <!-- 25-09-2026 end -->
                                                <th id="organisation" class="text-center">Organisation</th>
                                                <th id="fd_date" class="text-center">FD Date</th>
                                                <th id="fd_no" class="text-center">FD No</th>
                                                <th id="fd_amt" class="text-center">FD Amount</th>
                                                <th id="fd_avail" class="text-center">Available Principal</th>
                                                <th id="fd_bnk" class="text-center">Bank Ac</th>
                                                <th id="fd_banknm" class="text-center">Bank Name</th>
                                                <th id="fd_exp" class="text-center">Exp Date</th>
                                                <th id="fd_lien" class="text-center">Lien</th>
                                                <th id="fd_rby" class="text-center">Raised By</th>
                                                <th id="status" class="text-center">Status</th>
                                                <th id="sl_no" class="text-center">Final Approved Date</th>
                                                <th id="sl_no" class="text-center">Final Approver Name</th>
                                                <th id="sl_no" class="text-center">Used At</th>
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            // sailesh start 25-09-2026
                                            if($_GET['pg_type'] == 'live') {
                                                $result1 = "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`,x.`is_renew`,o.organisation,m.`fullname` FROM `fin_fddtls` x INNER JOIN prj_organisation o ON o.id = x.orgnist INNER JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_fd_transactions p ON x.id = p.parent_fd_id WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND x.`status`='1' AND x.is_renew = '0' AND x.`fdexpr_date` > NOW() AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) ";
                                                
                                            }else if($_GET['pg_type'] == 'expiry') {
                                                $result1 = "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`,x.`is_renew`,o.organisation,m.`fullname` FROM `fin_fddtls` x INNER JOIN prj_organisation o ON o.id = x.orgnist INNER JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_fd_transactions p ON x.id = p.parent_fd_id WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND (x.`status`='1' or x.`status`='5' or x.`status`='9') AND x.is_renew = '0' AND x.`fdexpr_date` <= NOW() AND (p.is_partial IS NULL OR p.is_partial != '0') AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) AND x.`status` NOT IN ('5', '9') ";
                                            }else if($_GET['pg_type'] == 'closed'){
                                                $result1 = "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`,x.`is_renew`,o.organisation,m.`fullname` FROM `fin_fddtls` x INNER JOIN prj_organisation o ON o.id = x.orgnist INNER JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_fd_transactions p ON x.id = p.parent_fd_id WHERE ((x.`status`='5' or x.`status`='9') OR (p.id IS NOT NULL AND p.is_partial = '0' AND p.status = 1)) AND x.is_renew = '0' ";
                                            }
                                            else {
                                                $result1 = "SELECT DISTINCT x.`id`,x.`unique_fd_id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`,x.`is_renew`,o.organisation,m.`fullname` FROM `fin_fddtls` x INNER JOIN prj_organisation o ON o.id = x.orgnist INNER JOIN mstr_emp m ON m.id = x.created_by LEFT JOIN fin_fd_transactions p ON x.id = p.parent_fd_id WHERE x.`id` NOT IN (SELECT `fd_id` FROM `fin_fdregister_status` WHERE `status`='1') AND x.`status`='1' AND x.is_renew = '0' AND x.`fdexpr_date` > NOW() AND x.`id` NOT IN (SELECT parent_fd_id FROM fin_fd_transactions WHERE is_partial = '0' AND status = 1) ";
                                            }
                                            // 25-09-2026 end
                                            ?>
                                        <tbody id="result1">
                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count"></div>
                                <!-- /.table-responsive -->
                            </div>
                            <!-- /.panel-heading -->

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
            $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(
                value) + 1) + ')').toggle();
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

    $('#pro_id td, #pro_id th').show();
    $('.table_column_filter .toggles :checkbox').prop('checked', true);

    var pgNm = "regdfd"; 
    var pg_type = $('#pg_type').val();
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo $result1;?>";

    // Search panel section..............
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var orgnisation = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();

    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`fd_date` AS DATE) >= '" + fdt + "' AND CAST(x.`fdexpr_date` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`fd_date` = '" + fdt + "'";
    } else if (tdt != '') {
        query += " AND x.`fdexpr_date` = '" + tdt + "'";
    }
    if (emp_name != '') {
        query += " AND x.`created_by` = '" + emp_name + "'";
    }
    if (fd_no != '') {
        query += " AND x.`fd_no` ='" + fd_no + "' ";
    }
    if (account_no != '') {
        query += " AND x.`accntno`  ='" + account_no + "'";
    }
    if (bank_nm != '') {
        query += " AND x.`fd_banknm`  ='" + bank_nm + "'";
    }
    if (orgnisation != '') {
        query += " AND x.`orgnist` ='" + orgnisation + "'";
    }
    if (altbsurch != '') {
        query += " AND (x.`fd_date` LIKE '%" + altbsurch + "%' OR  x.`fdexpr_date` LIKE '%" + altbsurch +
            "%' OR x.`fd_no` LIKE '%" + altbsurch + "%' OR x.`accntno` LIKE '%" + altbsurch +
            "%' OR x.`fd_banknm` LIKE '%" + altbsurch + "%' OR x.`fd_lien` LIKE '%" + altbsurch +
            "%' OR x.`fd_amt` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = "ORDER BY x.`id` DESC";
    }

    if (field == 'sl_no') {
        query += " ORDER BY `x`.`id` ";
    }
    if (field == 'fd_date') {
        query += " ORDER BY `x`.`fd_date` ";
    }
    if (field == 'fd_no') {
        query += " ORDER BY `x`.`fd_no`";
    }
    if (field == 'fd_amt') {
        query += " ORDER BY `x`.`fd_amt`";
    }
    if (field == 'fd_bnk') {
        query += "ORDER BY `x`.`accntno`";
    }
    if (field == 'fd_banknm') {
        query += " ORDER BY `x`.`fd_banknm`";
    }
    if (field == 'fd_exp') {
        query += " ORDER BY `x`.`fdexpr_date`";
    }
    if (field == 'fd_lien') {
        query += " ORDER BY `x`.`fd_lien` ";
    }
    if (field == 'fd_rby') {
        query += " ORDER BY `x`.`created_by` ";
    }
    if (field == 'status') {
        query += " ORDER BY `x`.`status`";
    }
    if (field == 'organisation') {
        query += " ORDER BY `x`.`orgnist`";
    }

    query += sortby;
    // alert(query);
    $.ajax({
        url: "get_registerfd.php",
        method: "POST",
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start,
            pg_type: pg_type
        },
        beforeSend: function() {
            $('tbody').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            );
        },
        success: function(data) {
            var formatter = new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR',
                minimumFractionDigits: 2,
            });
            var obj = jQuery.parseJSON(data);
            $('tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
            $('#sumval').text(formatter.format(obj['toal']));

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


function downloadpdf() {
    var btn_id = $('#pg_type').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var orgnisation = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();

    window.open("<?php echo SITE_URL; ?>/basic/finance/security/live_register_pdf.php?btnid=" +
        btn_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&fd_no=" + fd_no + "&account_no=" + account_no +
        "&bank_nm=" + bank_nm + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch, "_blank");
}

function downloadexcel_all() {

    var btn_id = $('#pg_type').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var orgnisation = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/allregister_fd_downlaod_excel.php?btnid=" +
        btn_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&fd_no=" + fd_no + "&account_no=" + account_no +
        "&bank_nm=" + bank_nm + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch);
    // All Activity Details Santosh
    allActivity('All Excel Data');
    // End
}

function downloadexcel() {

    var btn_id = $('#pg_type').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var orgnisation = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/register_fd_downlaod_excel.php?btnid=" +
        btn_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&fd_no=" + fd_no + "&account_no=" + account_no +
        "&bank_nm=" + bank_nm + "&orgnisation=" + orgnisation + "&altbsurch=" + altbsurch);
        
    // All Activity Details Santosh
    allActivity('Excel Data');
    // End
}



// AJAX function to all activity details Santosh 

var module = "Finance";
var sub_module = "All Security Type";
var sub_sub_module = "FD";
var sub_sub_module2 = "Register FD";
var module_dtls = "finance/security/live_register.php";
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
</script>