<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
//FOR COUNTING.....
$recheck = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_c ON x.`id` = latest_c.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` c ON x.`id` = c.`bankerupdate_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '3' AND c.`approved_by` = '$sessionid' ORDER BY x.id DESC");
$hold = mysqli_query($con, "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_c ON x.`id` = latest_c.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` c ON x.`id` = c.`bankerupdate_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$sessionid' ORDER BY x.id DESC");

$tot_hold = mysqli_num_rows($hold);
$tot_recheck = mysqli_num_rows($recheck);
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

    /* #listing_tableID th,
    #listing_tableID td {
        display: none;
    } */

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

    .click {
        cursor: pointer;
        user-select: none;
        z-index: 1;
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

    #tab-info-1 .table-responsive {
        overflow-x: unset;
    }

    #data_Tbl thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    .side {
        display: flex;
        justify-content: flex-end;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs" id="tab">
                                <?php
                                $update_type = isset($_GET['update_type']) ? $_GET['update_type'] : 'pending';
                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                $url = 'finance/RXIL/banker_update/pending_bnk_update.php';
                                $menuid = getMenuById($con, $url);
                                $table = "fin_rxil_bankerupdate";
                                $field = "status";
                                $field2 = "stage";
                                $sub_prjvar = '';
                                $crt_empid = "created_by";
                                $historytable = "fin_rxil_bankerupdate_histry";
                                $typefield = '';
                                $typevalue = '';
                                $dtlstable = "fin_rxil_bankerupdate_histry";
                                $dtlsrefidcol = "bankerupdate_id";
                                $dtlsapprovercol = "approved_by";
                                $dtlsstatuscol = "app_status";
                                $tblid = 'id';
                                $amntfield = 'value';
                                $stageColNmHistory = "stage_no";
                                $totl = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $dtlstable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory);
                                ?>
                                <li class="<?php echo ($update_type == 'pending') ? 'active' : ''; ?>"><a href="pending_bnk_update.php" onclick="getPagination('0')" aria-expanded="true">Pending <span class="badge"><?php echo $totl[0]; ?></span></a></li>
                                <li class="<?php echo ($update_type == 'recheck') ? 'active' : ''; ?>"><a href="pending_bnk_update.php?update_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $tot_recheck; ?></span></a></li>
                                <li class="<?php echo ($update_type == 'hold') ? 'active' : ''; ?>"><a href="pending_bnk_update.php?update_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $tot_hold; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-3 col-sm-3 col-xs-12">
                            <h4 class="fw-bolder m-0 mt-1 pt-1 text-center">Pending Banker Update</h4>
                        </div>
                        <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <input type="hidden" name="update_type" id="update_type" value="<?php echo $_GET['update_type'] ?>">
                                <input type="hidden" id="tabValue" value="">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel With all Field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <form class="" name="search" method="get" action="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <div class="input-group date">
                                                        <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                        <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="reqno" id="reqno" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Request No.</option>
                                                        <?php
                                                        $request_no = mysqli_query($con, "SELECT x.id, x.discount_req_no FROM fin_rxil_discounting x,fin_rxil_bankerupdate y WHERE x.id=y.request_no  ORDER BY `id` ASC");
                                                        while ($req = mysqli_fetch_object($request_no)) {

                                                            echo "<option value='{$req->id}'>{$req->discount_req_no}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="financer" id="financer" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Financer</option>
                                                        <?php
                                                        // PHP to fetch financers from the database
                                                        $financer_list = mysqli_query($con, "SELECT x.finacer_id, x.id, y.companynm, y.id as sub_id FROM fin_rxil_discounting x INNER JOIN prj_creditor y ON x.finacer_id = y.id WHERE y.group_subtype = 141 GROUP BY x.finacer_id");
                                                        while ($org = mysqli_fetch_object($financer_list)) {
                                                            $selected = ($finacer_id === $org->sub_id) ? "selected" : "";
                                                            echo "<option value='$org->sub_id' $selected>$org->companynm</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="banker" id="banker" class="form-control select2" onchange="load_data('',0)">
                                                        <option class="w3-opacity" value="">Banker</option>
                                                        <?php
                                                        $banker_list = mysqli_query($con, "SELECT DISTINCT x.bank_id, o.bankname FROM fin_rxil_bankerupdate AS x INNER JOIN fin_bankname AS o ON o.id = x.bank_id ORDER BY `bankname` ASC");
                                                        while ($banker = mysqli_fetch_object($banker_list)) {
                                                            $selected = (isset($bank_id) && $banker->bank_id == $bank_id) ? 'selected' : '';
                                                            echo "<option value='{$banker->bank_id}' $selected>{$banker->bankname}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <select name="creatby" id="creatby" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Created By </option>
                                                        <?php
                                                        $gstqry = "SELECT id,fullname FROM mstr_emp GROUP BY fullname";
                                                        $fetchgstqry = mysqli_query($con, $gstqry);

                                                        while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                            echo '<option value="' .
                                                                $getgstin->id .
                                                                '">' .
                                                                $getgstin->fullname .
                                                                "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <!-- <label for="status"><b>Status :</b></label> -->
                                                    <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                                        <option value="">Status</option>
                                                        <option value="0,2">Pending</option>
                                                        <option value="1">Approved</option>
                                                        <option value="3">Recheck</option>
                                                        <option value="6">Reject</option>
                                                        <option value="4">Hold</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12"></div>
                                            <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                <div class="input-group mb-1 custom-search-form ">
                                                    <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-primary" type="button">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6">
                                                <div class="form-group mb-1">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                                <div class="pull-right">
                                                    <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                    </form>
                                </div>
                            </div>
                            <div class="panel-body p-0" id="resultDetails">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="tab-info-1">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                                <thead>
                                                    <tr class="bg-dark">
                                                        <th class="text-center" id="id">SL No</th>
                                                        <th class="text-center" id="creatby">Created By</th>
                                                        <th class="text-center" id="creaton">Created On</th>
                                                        <th class="text-center" id="reqno">Request No</th>
                                                        <th class="text-center" id="financer">Financer</th>
                                                        <th class="text-center" id="bank">Banker</th>
                                                        <th class="text-center" id="inv">Request Amount</th>
                                                        <th class="text-center" id="doa">Date Of Approval</th>
                                                        <th class="text-center" id="creditdays">Credit Days</th>
                                                        <th class="text-center" id="due_dt">Due Dates</th>
                                                        <th class="text-center" id="roi">Rate of interest</th>
                                                        <th class="text-center" id="interest">Interest Amount</th>
                                                        <th class="text-center" id="sts">Status</th>
                                                        <th class="text-center" id="stg">Status By</th>
                                                        <th class="text-center" id="act">Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="all_data">
                                                    <?php
                                                    if ($_GET['update_type'] == 'hold') {
                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname`,c.`discount_req_no` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`financer_id` = a.`id` JOIN `fin_rxil_discounting` c ON x.`request_no`=c.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_d ON x.`id` = latest_d.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` d ON x.`id` = d.`bankerupdate_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '4' AND d.`approved_by` = '$sessionid'";
                                                    } elseif ($_GET['update_type'] == 'recheck') {

                                                        $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname`,c.`discount_req_no` FROM `fin_rxil_bankerupdate` x JOIN `fin_bankname` y ON x.`bank_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `fin_rxil_discounting` c ON x.`request_no`=c.`id` JOIN `prj_creditor` a ON x.`financer_id` = a.`id` JOIN (SELECT `bankerupdate_id`, MAX(created_on) AS max_time FROM `fin_rxil_bankerupdate_histry` GROUP BY `bankerupdate_id`) latest_d ON x.`id` = latest_d.`bankerupdate_id` JOIN `fin_rxil_bankerupdate_histry` d ON x.`id` = d.`bankerupdate_id` AND latest_d.max_time = d.`created_on` WHERE x.`status` = '3' AND d.`approved_by` = '$sessionid'";
                                                    } else {

                                                        $stats = "(x.`status` = '0' OR x.`status` = '2')";
                                                        $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";

                                                        $result1 = mysqli_query($con, $sql);
                                                        $stage_details = mysqli_fetch_object($result1);
                                                        $stage_no = $stage_details->stage_no;
                                                        $prllel_id = $stage_details->is_parallel;
                                                        $min_amnt = $stage_details->min_amt;
                                                        $max_amnt = $stage_details->max_amt;
                                                        $totalapprovalstage = getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                                        if ($stage_no == 0) {
                                                            if ($prllel_id == '1') {
                                                                $stagevalue = $totalapprovalstage - 1;

                                                                $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname`,c.`discount_req_no` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a,`fin_rxil_discounting` c WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`request_no` = c.`id` AND $stats AND (x.`stage` = '" . $stagevalue . "' OR x.`stage` < '" . $stagevalue . "')";
                                                            } else {

                                                                $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname`,c.`discount_req_no` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a,`fin_rxil_discounting` c WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`request_no` = c.`id` AND $stats ";
                                                            }
                                                        } else {
                                                            if ($prllel_id == '1') {
                                                                $stagevalue = $stage_no - 1;
                                                                $stageval = $totalapprovalstage - 1;
                                                                $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname`,c.`discount_req_no` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a,`fin_rxil_discounting` c WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`request_no` = c.`id` AND $stats AND (x.stage = '" . $stagevalue . "' OR x.stage = '" . $stageval . "')";
                                                            } else {
                                                                $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`bankname`,a.`id`,a.`companynm`,b.`id`,b.`fullname`,c.`discount_req_no` FROM `fin_rxil_bankerupdate` x,`fin_bankname` y,`mstr_emp` b,`prj_creditor` a,`fin_rxil_discounting` c WHERE x.`bank_id`=y.`id` AND x.`created_by`=b.`id` AND x.`financer_id` = a.`id` AND x.`request_no` = c.`id` AND $stats";
                                                            }
                                                        }
                                                    }
                                                    $encodedSql = base64_encode($res);
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div id="rows_count"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

<script>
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
    $(document).on('click', function(e) {
        // $(".table_column_filter").removeClass("open");
    });
    $(document).ready(function() {
        var genType = getParameterByName('update_type') || 'all';
        var intValue = getTabValueByGenType(genType);

        getPagination(intValue);

        // Other code...

        function getPagination(intValue) {
            $("#tabValue").val(intValue);
            // Additional code related to pagination...
        }

        function getParameterByName(name, url) {
            if (!url) url = window.location.href;
            name = name.replace(/[\[\]]/g, '\\$&');
            var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                results = regex.exec(url);
            if (!results) return null;
            if (!results[2]) return '';
            return decodeURIComponent(results[2].replace(/\+/g, ' '));
        }

        function getTabValueByGenType(genType) {
            switch (genType) {
                case 'recheck':
                    return '3';
                case 'hold':
                    return '4';
                default:
                    return '0'; // Default to 'all'
            }
        }
    });
</script>
<script type="text/javascript">
    // All Activity Details Santosh
    var module = "Finance";
    var sub_module = "Bill Discounting";
    var sub_sub_module = "Banker Update";
    var sub_sub_module2 = "Pending Banker Update";
    var module_dtls = "finance/RXIL/banker_update/pending_bnk_update.php";
    var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
    // End
    function getPagination(intValue) {
        $("#tabValue").val(intValue);
    }

    function downloadexcel() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var financer = $("#financer").val();
        var banker = $("#banker").val();
        var creatby = $('#creatby').val();
        var reqno = $("#reqno").val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/banker_update/bankerupdae_excel.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&banker=" + banker + "&reqno=" + reqno + "&financer=" + financer + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('Excel Data');
        // End
    }

    function downloadpdf() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var financer = $("#financer").val();
        var banker = $("#banker").val();
        var creatby = $('#creatby').val();
        var status = $('#status').val();
        var reqno = $("#reqno").val();
        var search_input_all = $('#search_input_all').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/banker_update/bankerupdate_pdf.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&banker=" + banker + "&reqno=" + reqno + "&financer=" + financer + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('PDF Data');
        // End
    }

    function downloadexcel_all() {
        var query = "<?php echo $encodedSql; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var financer = $("#financer").val();
        var banker = $("#banker").val();
        var creatby = $('#creatby').val();
        var reqno = $("#reqno").val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();
        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/banker_update/bankerupdate_excel_all.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&banker=" + banker + "&reqno=" + reqno + "&financer=" + financer + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all);
        // All Activity Details Santosh
        allActivity('All Excel Data');
        // End
    }
    // AJAX function to all activity details Santosh 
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
    $('.date').datetimepicker({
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
</script>

<script>
    function load_data(current, start) {
        $('#listing_tableID td, #listing_tableID th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = "<?php echo $res; ?>";
        var tabValue = $('#tabValue').val();
        var date1 = $("#from_date").val();
        var fromDate = date1.split("-").reverse().join("/");
        var date2 = $("#to_date").val();
        var toDate = date2.split("-").reverse().join("/");
        var financer = $("#financer").val();
        var banker = $("#banker").val();
        var creatby = $('#creatby').val();
        var reqno = $("#reqno").val();
        var status = $('#status').val();
        var search_input_all = $('#search_input_all').val();

        if (fromDate != '' && toDate != '') {
            query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
        }
        if (financer) {
            query += " AND x.financer_id = '" + financer + "' ";
        }
        if (banker) {
            query += " AND x.bank_id = '" + banker + "' ";
        }
        if (creatby) {
            query += " AND x.created_by = '" + creatby + "' ";
        }
        if (status) {
            query += " AND x.status = '" + status + "' ";
        }
        if (reqno) {
            query += " AND x.request_no = '" + reqno + "' ";
        }
        if (search_input_all != '') {
            var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
            var is_date = false;
            for (var i = 0; i < possible_formats.length; i++) {
                var format = possible_formats[i];
                var date = moment(search_input_all, format, true);
                if (date.isValid()) {
                    var search_input_all1 = date.format('YYYY-MM-DD');
                    query += " AND (DATE(x.created_on) = '" + search_input_all1 + "' OR DATE(x.date_of_aprve) = '" + search_input_all1 + "' OR DATE(x.due_date) = '" + search_input_all1 + "')";

                    is_date = true;
                    break;
                }
            }
            if (!is_date) {
                query += " AND (y.bankname LIKE '%" + search_input_all + "%' " +
                    "OR a.companynm LIKE '%" + search_input_all + "%' " +
                    "OR b.fullname LIKE '%" + search_input_all + "%' " +
                    "OR x.status LIKE '%" + search_input_all + "%' " +
                    "OR x.credit_days LIKE '%" + search_input_all + "%' " +
                    "OR x.rate_of_interest LIKE '%" + search_input_all + "%' " +
                    "OR x.value LIKE '%" + search_input_all + "%' " +
                    "OR c.discount_req_no LIKE '%" + search_input_all + "%' " +
                    "OR x.interest_amount LIKE '%" + search_input_all + "%')";
            }
        }


        var limit = $('#maxRows').val();
        var pgNo = current;
        var tab_ID = $("#tabValue").val();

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
        if (field == 'creatby') {
            query += " ORDER BY x.created_by";
        }
        if (field == 'creaton') {
            query += " ORDER BY x.created_on";
        }
        if (field == 'financer') {
            query += " ORDER BY x.financer_id";
        }
        if (field == 'reqno') {
            query += " ORDER BY x.request_no";
        }
        if (field == 'bank') {
            query += " ORDER BY x.bank_id";
        }
        if (field == 'inv') {
            query += " ORDER BY x.value";
        }
        if (field == 'doa') {
            query += " ORDER BY x.date_of_aprve";
        }
        if (field == 'creditdays') {
            query += " ORDER BY x.credit_days";
        }
        if (field == 'due_dt') {
            query += " ORDER BY x.due_date";
        }
        if (field == 'roi') {
            query += " ORDER BY x.rate_of_interest";
        }
        if (field == 'interest') {
            query += " ORDER BY x.interest_amount";
        }
        if (field == 'sts') {
            query += " ORDER BY x.id";
        }
        if (field == 'stg') {
            query += " ORDER BY x.id";
        }
        if (field == 'id' || field == 'act') {
            query += " ORDER BY x.`id`";
        }

        query += sortby;
        console.log(query);
        $.ajax({
            url: "bnk_update_pagination.php",
            method: "POST",
            data: {
                query: query,
                page: pgNo,
                limit: limit,
                pageName: 'bnk_update_dtls',
                tab_ID: tab_ID,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //console.log(data);
                var obj = jQuery.parseJSON(data);
                $('#all_data').html(obj['tbl']);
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
        $('#listing_tableID th').addClass('sorting');
    });
    $('#listing_tableID th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#listing_tableID th').removeClass('desc');
            $('#listing_tableID th').removeClass('asc');
            $(this).addClass('desc');


        }
        load_data();
    });
</script>