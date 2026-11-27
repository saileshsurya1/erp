<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';

?>

<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Live_Register working capital : Suryam Group</title>

<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #pro_id thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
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
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">

                            <?php if (isset($_GET['pg_type']) && $_GET['pg_type'] == "live" || $_GET['pg_type'] == "") {
                                $abgc = '#28A745';
                                $atc = 'white';
                                $vatv = 'active';
                            } else {
                                $abgc = 'white';
                                $atc = '#28A745';
                                $vatv = "";
                            } ?>
                            <?php if (isset($_GET['pg_type']) && $_GET['pg_type'] == "closed") {
                                $cbgc = '#DC3545';
                                $catc = 'white';
                                $catv = 'active';
                            } else {
                                $cbgc = 'white';
                                $catc = '#DC3545';
                                $catv = "";
                            } ?>


                            <ul class="nav nav-tabs mt-2">
                                <li class="tablinks"><a href="wrkingcaptl_rgitr.php?pg_type=live" onclick="tabfunction('1')" style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="wrkingcaptl_rgitr.php?pg_type=closed" onclick="tabfunction('0')" style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 15px;" class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a>
                                </li>
                            </ul>
                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center"> working capital Register</h4>
                            <marquee>
                                <p class="mb-0 text-danger">All Register working capital Listing</p>
                            </marquee>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                                <?php
                                if (isset($_GET['msg'])) {
                                    $msg = $_GET['msg'];
                                    echo "<center><i style=color:#33D15B;><strong>" . $msg . "</strong></i></center>";
                                }
                                if (isset($_GET['existmsg'])) {
                                    $existmsg = $_GET['existmsg'];
                                    echo "<center><i style=color:Red;font-weight:bold><strong>" . $existmsg . "</strong></i></center>";
                                }
                                ?>
                            </div>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION[ERP_SESS_ID]; ?>>
                                    <div class="form-row">
                                         <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="slctorg">Oraganisation:</label>
                                                <select name="slctorg" id="slctorg" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">-- Select Oraganisation --</option>
                                                    <?php
                                                    $slctqry = mysqli_query($con, "SELECT x.*,y.`organisation` FROM `fin_work_capital` x, `prj_organisation` y WHERE x.`org_id`=y.`id`  Group By x.`org_id`");
                                                    while ($fetchorg = mysqli_fetch_object($slctqry)) {
                                                        echo '<option value="' . $fetchorg->org_id . '">' . $fetchorg->organisation . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                       <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="loantype">LOAN TYPE:</label>
                                                <select name="loantype" class="form-control select2" id="loantype"
                                                    onChange="load_data('', 0)">
                                                    <option value="">LOAN TYPE</option>
                                                    <?php  $fetchemp = mysqli_query($con, "SELECT DISTINCT loantype FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` ");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->loantype; ?>">
                                                        <?php echo $fetchemprs->loantype; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="fd_no">INST TYPE:</label>
                                                <select name="intitnfrom_typ" class="form-control select2" id="intitnfrom_typ"
                                                    onChange="load_data('', 0)">
                                                    <option value="">INST TYPE</option>
                                                    <?php  $fetchemp = mysqli_query($con, "SELECT DISTINCT intitnfrom_typ FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->intitnfrom_typ; ?>">
                                                        <?php echo $fetchemprs->intitnfrom_typ; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="fd_no">BANK NAME:</label>
                                                <select name="bnkname" class="form-control select2" id="bnkname"
                                                    onChange="load_data('', 0)">
                                                    <option value="">BANK NAME</option>
                                                    <?php  $fetchemp = mysqli_query($con, "SELECT DISTINCT bnkname FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->bnkname; ?>">
                                                        <?php echo $fetchemprs->bnkname; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="bank_nm">SANCTION ID:</label>
                                                <select name="sanc_id" class="form-control select2" id="sanc_id"
                                                    onChange="load_data('', 0)">
                                                    <option value="">SANCTION ID</option>
                                                    <?php  $fetchemp = mysqli_query($con, "SELECT DISTINCT sanc_id FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->sanc_id; ?>">
                                                        <?php echo $fetchemprs->sanc_id; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="emp_name">LOAN AC NO:</label>
                                                <select name="loanacno" class="form-control select2" id="loanacno"
                                                    onChange="load_data('', 0)">
                                                    <option value="">LOAN AC NO</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT bnkaccno FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->bnkaccno; ?>">
                                                        <?php echo $fetchemprs->bnkaccno; ?></option>
                                                    <?php } ?>
                                                </select>                                     
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="emp_name">LOAN SUB TYPE:</label>
                                                <select name="loansubtyp" class="form-control select2" id="loansubtyp"
                                                    onChange="load_data('', 0)">
                                                    <option value="">LOAN SUB TYPE</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT loansub_typ FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->loansub_typ; ?>">
                                                        <?php echo $fetchemprs->loansub_typ; ?></option>
                                                    <?php } ?>
                                                </select>                                     
                                            </div>
                                        </div> 
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <label for="pname">Search </label>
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
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows  mt-2 mb-1">
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    <option value="10"
                                                        <?php if ($_SESSION['maxRow'] == '10') {
                                                            echo "selected";
                                                        } ?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if ($_SESSION['maxRow'] == '25') {
                                                            echo "selected";
                                                        } ?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if ($_SESSION['maxRow'] == '50') {
                                                            echo "selected";
                                                        } ?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if ($_SESSION['maxRow'] == '100') {
                                                            echo "selected";
                                                        } ?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if ($_SESSION['maxRow'] == '200') {
                                                            echo "selected";
                                                        } ?>>200
                                                    </option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2 mb-2">
                                            <div class="text-center">
                                                <a class="btn btn-bitbucket" onClick="window.location.reload();"><i
                                                        class="fa-duotone fa-arrows-rotate"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                            <div class="mr-3">
                                                <span class="table_filtericon mb-1"
                                                    style="width: fit-content; margin-left: auto; display: block;"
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
                                    <table class="table table-striped table-bordered table-responsive w-100" id='pro_id'>
                                        <thead>
                                            <tr class="bg-info">
                                                <th id="sl_no" class="text-center">#</th>
                                                <th id="slctorg" class="text-center">ORGANISATION</th>
                                                <th id="loantype" class="text-center"> LOAN TYPE</th>
                                                <th id="intitnfrom_typ" class="text-center">INST TYPE</th>
                                                <th id="bnkname" class="text-center">BANK NAME</th>
                                                <th id="sanc_id" class="text-center">SANCTION ID</th>
                                                <th id="loanacno" class="text-center">LOAN AC NO</th>
                                                <th id="loansubtyp" class="text-center">LOAN SUB TYPE</th>
                                                <th id="primlimit" class="text-center">PRIMARY LIMIT</th>
                                                <th id="sanctnamnt" class="text-center">SANCTION AMOUNT</th>
                                                <th id="utilizlmt" class="text-center">UTILIZED LIMIT</th>
                                                <th id="avlblmt" class="text-center">AVAILABLE LIMIT</th>
                                                <th id="rtinst" class="text-center">RATE OF INT</th>
                                                <th id="creator" class="text-center">CREATED BY</th>
                                                <th id="status" class="text-center">LOAN STATUS</th>
                                            </tr>
                                        </thead>
                                        <?
                                        // if(isset($_GET['pg_type']) ){
                                        // if ($_GET['pg_type']=='live') { 
                                        //   $result = "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`  AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2'  ORDER BY y.`id` DESC";
                                        // }else if ($_GET['pg_type']=='closed') {
                                        //     $result = "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`  AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2'  ORDER BY y.`id` DESC";
                                        // }}else{
                                        //     $result = "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`  AND x.`firstg_apv`='1' AND x.`scndstg_apv`='2'  ORDER BY y.`id` DESC";
                                        // }
                                        ?>
                                        <tbody>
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

        var pgNm = "regdwrkcptl";
        var pg_type = $('#pg_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result;
         if(isset($_GET['pg_type']) ){
        if ($_GET['pg_type']=='live') { 
          echo "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`  AND y.`firstg_apv`='1' AND y.`scndstg_apv`='1' AND y.`status`='1' ";
        }else if ($_GET['pg_type']=='closed') {
            echo "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND  (y.`firstg_apv`='3' AND y.`scndstg_apv`='0') OR (y.`firstg_apv`='1' AND y.`scndstg_apv`='3') AND y.`status`='1' ";
        }}else{
            echo "SELECT x.*, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid`  AND y.`firstg_apv`='1' AND y.`scndstg_apv`='1' AND y.`status`='1'  ";
        }
        ?>";
    // Search panel section..............
    var orgnisation = $('#slctorg').val();
    var loantype = $('#loantype').val();
    var instype = $('#intitnfrom_typ').val();
    var bnkname = $('#bnkname').val();
    var sanc_id = $('#sanc_id').val();
    var loanacno = $('#loanacno').val();
    var loansubtyp = $('#loansubtyp').val();
    var altbsurch = $('#altbsurch').val();

    if (orgnisation != '') {
        query += " AND y.`org_id` ='" + orgnisation + "'";
    }
    if (loantype != '') {
        query += " AND y.`loantype` = '" + loantype + "'";
    }
    if (instype != '') {
        query += " AND y.`intitnfrom_typ` = '" + instype + "'";
    }
    if (sanc_id != '') {
        query += " AND x.`sanc_id` ='" + sanc_id + "' ";
    }
    if (bnkname != '') {
        query += " AND y.`bnkname`  ='" + bnkname + "'";
    }
    if (loanacno != '') {
        query += " AND y.`bnkaccno`  ='" + loanacno + "'";
    }
    if (loansubtyp != '') {
        query += " AND y.`loansub_typ`  ='" + loansubtyp + "'";
    }
    if (altbsurch != '') {
        query += " AND (y.`org_id` LIKE '%" + altbsurch + "%' OR  y.`loantype` LIKE '%" + altbsurch +
            "%' OR y.`intitnfrom_typ` LIKE '%" + altbsurch + "%' OR x.`sanc_id` LIKE '%" + altbsurch +
            "%' OR y.`bnkname` LIKE '%" + altbsurch + "%' OR y.`bnkaccno` LIKE '%" + altbsurch +
            "%' OR y.`loansub_typ` LIKE '%" + altbsurch + "%' )";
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
        sortby = "ORDER BY y.`id` DESC";
    }

    if (field == 'slctorg') {
        query += " ORDER BY y.`org_id` ";
    }
    if (field == 'loantype') {
        query += " ORDER BY y.`loantype` ";
    }
    if (field == 'intitnfrom_typ') {
        query += " ORDER BY y.`intitnfrom_typ`";
    }
    if (field == 'bnkname') {
        query += " ORDER BY y.`bnkname`";
    }
    if (field == 'sanc_id') {
        query += "ORDER BY x.`sanc_id`";
    }
    if (field == 'loanacno') {
        query += " ORDER BY y.`bnkaccno`";
    }
    if (field == 'loansubtyp') {
        query += " ORDER BY y.`loansub_typ`";
    }
    if (field == 'status') {
        query += " ORDER BY y.`status`";
    }

    // query += sortby;

        $.ajax({
            url: "get_registerworkcaptl.php",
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
                // $('#sumval').text(formatter.format(obj['toal']));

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

    $(document).ready(function() {
    load_data();
  });




    function downloadexcel_all() {
    var btn_id = $('#pg_type').val();
    var prepby = $('#assignby').val();
    var dept = $('#dept_emd').val();
    var state = $('#state_emd').val();
    var tender_no = $('#emd_tender_no').val();
    var date = $('#to_date').val();
    var orgnisation = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Working_capital/allregister_wrkngcptl_excel.php" );
    }

    function downloadexcel() {
    var btn_id = $('#pg_type').val();
    var orgnisation = $('#slctorg').val();
    var loantype = $('#loantype').val();
    var instype = $('#intitnfrom_typ').val();
    var bnkname = $('#bnkname').val();
    var sanc_id = $('#sanc_id').val();
    var loanacno = $('#loanacno').val();
    var loansubtyp = $('#loansubtyp').val();
    var altbsurch = $('#altbsurch').val();
    var orgnisation = $('#slctorg').val();

        window.location.replace("<?php echo SITE_URL; ?>/basic/finance/Working_capital/register_wrkngcptl_excel.php?btnid=" + btn_id + "&loantype=" + loantype + "&instype=" + instype + "&bnkname=" + bnkname + "&sanc_id=" + sanc_id + "&loanacno=" + loanacno + "&loansubtyp=" + loansubtyp +  "&altbsurch=" + altbsurch);
    }
</script>