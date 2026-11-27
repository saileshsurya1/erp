<?php
require_once("../../auth.php");
require_once("../../config.php");
require_once("../../new_header.php");
include_once("../../erp_reports/all_activity/function.php");
// error_reporting(0); 

if (isset($_GET['p_id']))
    $p_id = $_GET['p_id'];
//echo "hy". $p_id;exit;
if (isset($_GET['sub_id']))
    $s_id = $_GET['sub_id'];
// echo "hy". $s_id;exit;
?>
<title>CMC Project Bill Conversion : Suryam Group</title>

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
</style>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">Bill Conversion</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-xs-12">
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                                <?php
                                    ////-all-///
                                    $all_cunt = mysqli_query($con, "SELECT x.project_name AS prj_id, d.sp_name AS sprj_id
                                    FROM prj_order x 
                                    LEFT JOIN prj_order_details d ON d.unique_id = x.unique_id
                                    LEFT JOIN prj_order_add  a ON a.unique_id = x.unique_id
                                    WHERE x.status ='1' AND x.project_name ='$p_id' AND d.sp_name ='$s_id'
                                    UNION ALL
                                    SELECT m.project_id AS prj_id, m.subprj_id AS sprj_id
                                    FROM main_prj_add m 
                                    WHERE m.status ='1' AND m.project_id ='$p_id' AND m.subprj_id ='$s_id'");
                                ?>
                                <ul class="nav nav-tabs">
                                    <li class="active">
                                        <a href="bill_conversion.php?p_id=<?= $p_id ?>&sub_id=<?= $s_id  ?> ">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                    </li>
                                </ul>
                                <!-- <input type="hidden" name="menuid" id="menuid" value="<?php // echo $menuid; ?>"> menu -->
                            </div>
                        </div>
                        <div class="col-lg-4 col-xs-12">
                            <marquee>
                                <h5></h5>
                                <p class="mb-0 text-danger">Bill Conversion || Bill Conversion</p>
                                </h5>
                            </marquee>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(3)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a href="project_billing_details.php"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-body p-0">
            <div class="tab-content">
                <div class="panel-heading clearfix p-0">
                    <div class="form-row">
                        <div class="col-lg-12">

                            <div class="col-lg-3">

                                <label for='Project'><b>Project :</b></label>

                                <?php if (isset($_GET['p_id'])) {

                                    $p_id = $_GET['p_id'];

                                    $prj_name = mysqli_query($con, "SELECT * FROM `prj_project` WHERE id = '$p_id'");

                                    $f_prj_name = mysqli_fetch_object($prj_name);

                                    echo "<b>" . $f_prj_name->pname . "</b>";
                                } ?>

                            </div>

                            <div class="col-lg-3">

                                <label for='Subproject'><b>Sub-project :</b></label>

                                <?php

                                if (isset($_GET['sub_id'])) {

                                    $s_id = $_GET['sub_id'];

                                    $sub_prj_name = mysqli_query($con, "SELECT * FROM `prj_subproject` WHERE id = '$s_id'");

                                    $f_subprj_name = mysqli_fetch_object($sub_prj_name);

                                    echo "<b>" . $f_subprj_name->spname . "</b>";
                                }

                                ?>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-3">
                                <label for='CMCper'><b>CMC per :</b></label>
                                <?php
                                $fetch = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");

                                if (mysqli_num_rows($fetch) > 0) {

                                    $fetch_per = mysqli_fetch_object($fetch);

                                    echo "<b>" . $fetch_per->cmc_per . "</b>";
                                }
                                ?>
                            </div>

                            <div class="col-lg-3">

                                <label for='Mode'><b>Mode :</b></label>

                                <?php
                                $fetch = mysqli_query($con, "SELECT * FROM main_valuation_add WHERE `project_id`='$p_id' AND `subproject_id` = '$s_id'");

                                if (mysqli_num_rows($fetch) > 0) {

                                    $fetch_per = mysqli_fetch_object($fetch);

                                    echo "<b>" . $fetch_per->mode . "</b>";
                                }
                                ?>
                            </div>
                            <div class="col-lg-3">

                                <label for="No_period"><b>No.Of Period:</b></label>

                                <b><span id="no_period"></span></b>

                            </div>

                            <div class="col-lg-3">

                                <label for="total_ucbp"><b>Total UCBP:</b></label>

                                <b><span id="total_ucbp"></span></b>

                            </div>

                            <div class="col-lg-3">

                                <label for="total_ucp"><b>Total UCB:</b></label>

                                <b><span id="total_ucp"></span></b>

                            </div>

                            <div class="col-lg-3">

                                <label for="total_ubp"><b>Total UPB :</b></label>

                                <b><span id="total_ubp"></span></b>

                            </div>

                            <div class="col-lg-3">

                                <label for="total_amount"><b>Total Amount :</b></label>

                                <b><span id="total_amount"></span></b>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select id="dist_name" name="dist_name" class="form-control select2" onchange="load_data('',0);">

                                <option value=""> -- Select District -- </option>
                                <?php
                                
                                $qryorg = mysqli_query($con, "SELECT id,`distname` FROM prj_district WHERE `status` = '1' ");
                                while ($rorg = mysqli_fetch_object($qryorg)) {

                                    $sel = (isset($_POST['dist_name']) && $_POST['dist_name'] == $rorg->distname) ? "selected" : '';

                                    echo "<option value='" . $rorg->distname . "' " . $sel . ">" . $rorg->distname . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="block_id" id="block_id" class="form-control select2" onchange="load_data('',0);">

                                <option value=""> -- Select Block -- </option>
                                <?php
                                $qryprj = mysqli_query($con, "SELECT id,`blockname` FROM prj_block WHERE `status` = '1'");
                                while ($rprj = mysqli_fetch_object($qryprj)) {

                                    $sel = (isset($_POST['block_id']) && $_POST['block_id'] == $rprj->blockname) ? "selected" : '';

                                    echo "<option value='" . $rprj->blockname . "' " . $sel . ">" . $rprj->blockname . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="gp_id" id="gp_id" class="form-control select2" onchange="load_data('',0);">

                                <option value=""> -- Select Gramapanchyat -- </option>
                                <?php
                                $qryprj = mysqli_query($con, "SELECT `id`,`gpname` FROM prj_gpanchayat WHERE `status` = '1'");

                                while ($gpprj = mysqli_fetch_object($qryprj)) {

                                    $sel = (isset($_POST['gp_id']) && $_POST['gp_id'] == $gpprj->gpname) ? "selected" : '';

                                    echo "<option value='" . $gpprj->gpname . "' " . $sel . ">" . $gpprj->gpname . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select name="vlg_id" id="vlg_id" class="form-control select2" onchange="load_data('',0);">
                                <option value=""> -- Select Village -- </option>
                                <?php
                                $sql = "SELECT `id`,`villagename` FROM `prj_village` x WHERE `status` = '1'";

                                $res = mysqli_query($con, $sql);

                                if (mysqli_num_rows($res) > 0) {

                                    while ($row = mysqli_fetch_object($res)) {

                                        $sel = (isset($_POST['vlg_id']) && $_POST['vlg_id'] == $row->villagename) ? "selected" : '';

                                        echo "<option value='" . $row->villagename . "' " . $sel . ">" . $row->villagename . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group mb-1">
                            <select id="habitat_name" name="habitat_name" class="form-control select2" onchange="load_data('',0);">

                                <option value=""> -- Select Site Habitat -- </option>
                                <?php
                                $qryorg = mysqli_query($con, "SELECT `id`,`habitatname` FROM  main_prj_add  WHERE `status`='1'");

                                while ($ror = mysqli_fetch_object($qryorg)) {

                                    $sel = (isset($_POST['habitat_name']) && $_POST['habitat_name'] == $ror->habitatname) ? "selected" : '';

                                    echo "<option value='" . $ror->habitatname . "' " . $sel . ">" . $ror->habitatname . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                        <div class="num_rows mb-1">
                            <!--Show Numbers Of Rows -->
                            <select class="form-control select2" name="maxRows" id="maxRows" onChange="load_data()">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="200">200</option>
                                <option value="5000">Show ALL Rows</option>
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

                    <div class="col-lg-10 col-md-6 col-sm-4 col-xs-4">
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

        <input type="hidden" name="total_ucbp" id="total_ucbp" class="form-control ucbp" value="<?php echo $UCBP;  ?>">
        <input type="hidden" name="total_ucp" id="total_ucp" class="form-control ucp" value="<?php echo $UCP;  ?>">
        <input type="hidden" name="total_amount" id="total_amount" class="form-control amount" value=<?php echo $amount_total;  ?>>

        <div class="panel-body p-0" id="resultDetails">
            <div class="tab-content">
                <div class="tab-pane fade active in" id="tab-info-1">
                    <div class="table-responsive">
                        <table class="table table-bordered w-100" id="listing_tableID">
                            <thead class="bg-dark">
                                <tr>
                                    <th id="x.id" class="text-center sorting">SlNO</th>

                                    <th id="d.distname" class="text-center sorting">Dist</th>

                                    <th id="b.blockname" class="text-center sorting">Block</th>

                                    <th id="g.gpname" class="text-center sorting">GP</th>

                                    <th id="v.villagename" class="text-center sorting">Village</th>

                                    <th id="z.habitatname" class="text-center sorting">Habitat</th>

                                    <th id="z.qty" class="text-center sorting">Unit</th>

                                    <th id="z.id" class="text-center sorting">Comp Dt</th>

                                    <th id="z.id" class="text-center sorting">Comp Period</th>

                                    <th id="z.id" title="Unit Completed Billing Period" class="text-center sorting">UCBP</th>

                                    <th id="z.id" title="Unit Completed Billing" class="text-center sorting">UCB</th>

                                    <th id="z.id" title="Unit Pending Billing" class="text-center sorting">UPB</th>

                                    <th id="z.id" title="Amount Pending" class="text-center sorting">Amount</th>

                                    <th id="z.id" class="text-center sorting">Issue</th>

                                    <th id="z.id" class="text-center sorting">Pending From</th>

                                    <th id="z.id" class="text-center sorting">Due Date</th>

                                    <th id="z.id" class="text-center sorting">Next Date</th>

                                    <th id="z.id" class="text-center sorting">Lb Date</th>

                                    <th id="z.id" class="text-center sorting">Approve</th>

                                    <th id="z.id" class="text-center sorting">Issue</th>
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
</div>
</section>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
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
        //var org = $('#org').val();
        //var p_id = $('#p_id').val();
        var dist_name = $('#dist_name').val();
        // alert(dist_name);
        var block_id = $('#block_id').val();
        var gp_id = $('#gp_id').val();
        var vlg_id = $('#vlg_id').val();
        var habitat_name = $('#habitat_name').val();
        // alert(habitat_name);
        // var created_id = $('#created_id').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();

        var p_id = '<?= $p_id ?>';
        var s_id = '<?= $s_id ?>';

        $.ajax({
            url: "bill_conversion_ajax.php",
            method: "POST",
            data: {
                action: "conversion_billing",
                page: current,
                limit: limit,
                start: start,
                sts: sts,
                p_id: p_id,
                s_id: s_id,
                dist_name: dist_name,
                block_id: block_id,
                gp_id: gp_id,
                vlg_id: vlg_id,
                habitat_name: habitat_name,
                col: col,
                ord: ord,
                searchall: searchall,

            },

            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php  echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },

            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tableID tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);

                // IMPORTANT: Recalculate totals after table loads
                setTimeout(function() {
                    noperiod();
                    ucbp();
                    ucp();
                    ubp();
                    amount();
                }, 200); // Small del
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
<script type="text/javascript">
    function noperiod()

    {
        var amt = 0;
        $(".period").each(function() {
            amt += Number($(this).val());
            // alert(amt);
        });
        $('#no_period').text(amt);
    }

    function ucbp() {
        var ucbp = 0;
        $(".ucbp").each(function() {
            ucbp += Number($(this).val());
            // alert(amt);
        });
        $('#total_ucbp').text(ucbp);
    }

    function ucp() {
        var ucp = 0;
        $(".ucp").each(function() {
            ucp += Number($(this).val());
            // alert(amt);
        });
        $('#total_ucp').text(ucp);
    }

    function ubp() {
        var ubp = 0;
        $(".upb").each(function() {
            ubp += Number($(this).val());
        });
        $('#total_ubp').text(ubp);
    }

    function amount() {
        var amount = 0;
        $(".amount").each(function() {
            amount += parseFloat($(this).val());
            // alert(amt);
        });
        $('#total_amount').text(amount.toFixed(2));
    }
</script>

<script type="text/javascript">
    function noperiod() {
        let amt = 0;
        $(".period").each(function() {
            amt += Number($(this).val());
        });
        $('#no_period').text(amt);
    }

    function ucbp() {
        let ucbp = 0;
        $(".ucbp").each(function() {
            ucbp += Number($(this).val());
        });
        $('#total_ucbp').text(ucbp);
    }

    function ucp() {
        let ucp = 0;
        $(".ucp").each(function() {
            ucp += Number($(this).val());
        });
        $('#total_ucp').text(ucp);
    }

    function ubp() {
        let ubp = 0;
        $(".upb").each(function() {
            ubp += Number($(this).val());
        });
        $('#total_ubp').text(ubp);
    }

    function amount() {
        let amount = 0;
        $(".amount").each(function() {
            amount += parseFloat($(this).val()) || 0;
        });
        $('#total_amount').text(amount.toFixed(2));
    }
</script>
<!-- <script type="text/javascript">
    $(document).ready(function() {

        noperiod();

        ucbp();

        ucp();

        ubp();

        amount();

    });
</script> -->

<script type="text/javascript">
    var module = "Maintenance";
    var sub_module = "CMC Bill Conversion";
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "maintenance/cmc_project_bill/bill_conversion.php?p_id=<?php echo $p_id; ?>&sub_id=<?php echo $s_id; ?>";
    var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

    function download_excelpdf(option) {
        var limit = $('#maxRows').val();
        var dist_name = $('#dist_name').val();
        // alert(dist_name);
        var block_id = $('#block_id').val();
        var gp_id = $('#gp_id').val();
        var vlg_id = $('#vlg_id').val();
        var habitat_name = $('#habitat_name').val();
        var sts = $('#sts').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var p_id = '<?= $p_id ?>';
        // alert (p_id);
        var s_id = '<?= $s_id ?>';
        // alert (s_id);
        var searchall = $('#search_input_all').val();

        if (option == 1) {
            var conversion_billing = 'conversion_billing';
            window.location.replace("bill_conversion_pdf.php?action=" + conversion_billing + "&dist_name=" + dist_name + "&block_id=" + block_id + "&gp_id=" + gp_id + "&vlg_id=" + vlg_id + "&habitat_name=" + habitat_name + "&sts=" + sts + "&col=" + col + "&ord=" + ord + "&p_id=" + p_id + "&s_id=" + s_id + "&searchall=" + searchall);
            allActivity('PDF Data');
        }
        if (option == 2) {
            var conversion_billing = 'conversion_billing';
            window.location.replace("bill_conversion_excel.php?action=" + conversion_billing + "&dist_name=" + dist_name + "&block_id=" + block_id + "&gp_id=" + gp_id + "&vlg_id=" + vlg_id + "&habitat_name=" + habitat_name + "&sts=" + sts + "&col=" + col + "&ord=" + ord + "&p_id=" + p_id + "&s_id=" + s_id + "&searchall=" + searchall);
            allActivity('Excel Data');
        }
        if (option == 3) {
            var conversion_billing = 'conversion_billing';
            window.location.replace("bill_conversion_excel_all.php?action=" + conversion_billing + "&dist_name=" + dist_name + "&block_id=" + block_id + "&gp_id=" + gp_id + "&vlg_id=" + vlg_id + "&habitat_name=" + habitat_name + "&sts=" + sts + "&col=" + col + "&ord=" + ord + "&p_id=" + p_id + "&s_id=" + s_id + "&searchall=" + searchall);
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