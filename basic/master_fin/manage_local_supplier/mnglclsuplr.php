<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include_once('../../approvalmatrixfunction.php');
    include('mng_localsplr_count_function.php');
?>
<title>Manage Local Supplier: Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/master_fin/manage_local_supplier/css/common_css.css" rel="stylesheet">
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $maintable = "fin_local_supplier";
    $histrytable = "fin_local_supplier_history_details";
    $status = "isapprove";
    $stage = "stage_no";
    $created_by = "created_by";
    $url = "master_fin/manage_local_supplier/mnglclsuplr.php";
    $menuid = getMenuById($con, $url);
    $pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable);
    if ($pending_count[0] > 0) {
        $pcount = $pending_count[0];
    } else {
        $pcount = 0;
    }
?>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php 
                                    if (!(isset($_GET['localsplr_type'])) && $_GET['localsplr_type'] == "") { 
                                        $atv = 'active';
                                    } else $atv = "";
                                    if ((isset($_GET['localsplr_type'])) && $_GET['localsplr_type'] == "approve") {
                                        $aatv = 'active';
                                    } else $aatv = "";
                                    if ((isset($_GET['localsplr_type'])) && $_GET['localsplr_type'] == "pending") {
                                        $patv = 'active';
                                    } else $patv = "";
                                    if ((isset($_GET['localsplr_type'])) && $_GET['localsplr_type'] == "reject") {
                                        $ratv = 'active';
                                    } else $ratv = "";
                                    if ((isset($_GET['localsplr_type'])) && $_GET['localsplr_type'] == "hold") {
                                        $hatv = 'active';
                                    } else $hatv = "";
                                    if ((isset($_GET['localsplr_type'])) && $_GET['localsplr_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else $reatv = "";  
                                ?>
                                <li class="<?php echo $atv; ?>"><a href="mnglclsuplr.php" >All <span class="badge"><?php echo $count = allsuppliercount($con); ?></span> </a> </li>
                                <li class="<?php echo $aatv; ?>"><a href="mnglclsuplr.php?localsplr_type=approve">Approved <span class="badge"><?php echo $count =  checksuppliercount($con, $sessionid, '1'); ?></span></a></li>
                                <li class="<?php echo $patv; ?>"><a href="mnglclsuplr.php?localsplr_type=pending">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="<?php echo $ratv; ?>"><a href="mnglclsuplr.php?localsplr_type=reject">Reject <span class="badge"><?php echo $count =  checksuppliercount($con, $sessionid, '6'); ?></span></a></li>
                                <li class="<?php echo $hatv; ?>"><a href="mnglclsuplr.php?localsplr_type=hold">Hold <span class="badge"><?php echo $count = checksupplierholdcount($con, $sessionid, '4'); ?></span></a></li>
                                <li class="<?php echo $reatv; ?>"><a href="mnglclsuplr.php?localsplr_type=recheck">Recheck <span class="badge"><?php echo $count =  checksuppliercount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <input type="hidden" name="localsplr_type" id="localsplr_type" value="<?php echo $_GET['localsplr_type']?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage Local Supplier</h4>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <a onclick="downloadexcel_all(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel(<?php echo $sessionid;?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="localsuplr.php" class="btn btn-primary btn-xs fw-bolder">Add Local Supplier</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <input type="hidden" id="currentstatus" value="">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created From:</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created To:</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="supplier_name">Supplier Name:</label>
                                                    <select name="prmcontnm" id="prmcontnm" class="form-control select2">
                                                        <option class="w3-opacity" value=""> ---Select Supplier Name--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT * FROM `fin_local_supplier`  WHERE `status`='1' ORDER BY id DESC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->prmcontnm . '">' . $fetch->prmcontnm . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Supplier_type">Supplier Type :</label>
                                                    <select class="form-control select2" name="suplrtyp" id="suplrtyp">
                                                        <option class="w3-opacity" value=""> ---Select Supplier Type--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT * FROM `fin_local_supplier`  WHERE `status`='1'  GROUP BY suplrtyp");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->suplrtyp . '">' . $fetch->suplrtyp . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Company_name">Company Name:</label>
                                                    <select class="form-control select2" name="companynm" id="companynm">
                                                        <option class="w3-opacity" value=""> ---Select Company Name--- </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT * FROM `fin_local_supplier`  WHERE `status`='1' ORDER BY id DESC");
                                                            while ($fetch = mysqli_fetch_object($result)) {
                                                                echo '<option value="' . $fetch->companynm . '">' . $fetch->companynm . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Supply_place">Supply place:</label>
                                                    <select class="form-control select2" name="sname" id="sname">
                                                        <option class="w3-opacity" value=""> ---Select Supply Place--- </option>
                                                        <?php
                                                            $result = mysqli_query($con,"SELECT prj_state.id, prj_state.sname FROM prj_state  JOIN fin_local_supplier ON prj_state.id = fin_local_supplier.supplyplace ORDER BY id DESC");

                                                            while ($fetch = mysqli_fetch_object($result))
                                                            {
                                                                echo '<option value="' . $fetch->sname  . '">' . $fetch->sname  . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="fullname">Created By:</label>
                                                    <select class="form-control select2" name="fullname" id="fullname">
                                                        <option class="w3-opacity" value=""> ---Select Created By---  </option>
                                                        <?php
                                                            $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `fin_local_supplier` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '1' Group BY z.`fullname`");
                                                            while ($fetch = mysqli_fetch_object($result)) 
                                                            {
                                                                echo '<option value="' . $fetch->fullname. '">' . $fetch->fullname . '</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="text-center">
                                                    <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                            </div>                
                                        </div>
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-9 col-md-9 col-sm-9 col-xs-3"></div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10" <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10</option>
                                                            <option value="25" <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25</option>
                                                            <option value="50" <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50</option>
                                                            <option value="100" <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100</option>
                                                            <option value="200" <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200</option>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3">
                                                    <div class="dropdown">
                                                        <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                        </span>
                                                        <div class="table_column_filter">
                                                            <div class="toggles">
                                                                <label>
                                                                    <input type="checkbox" value="all" >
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
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead>
                                            <tr style="background-color:#ADD8E6;">
                                                <th class="text-center"> Slno.</th>
                                                <th class="text-center" id="supplier"> Supplier Name </th>
                                                <th class="text-center" id="suppliler_typ"> Supplier Type </th>
                                                <th class="text-center" id="cmpny"> Company Name </th>
                                                <th class="text-center" id="splace"> Supply Place </th>
                                                <th class="text-center" id="fullname"> Created By </th>
                                                <th class="text-center"> Status</th>
                                                <th class="text-center"> Approval Status Details</th>
                                                <th class="text-center"> Operations </th>         
                                            </tr>
                                        </thead>
                                        <?php
                                            if(isset($_GET['localsplr_type']) && $_GET['localsplr_type'] == 'approve'){
                                                $result1 = "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`isapprove` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                            }else if($_GET['localsplr_type'] == 'pending'){
                                                $result1 = "SELECT x.*, y.sname,m.fullname FROM fin_local_supplier x LEFT JOIN prj_state y ON x.supplyplace = y.id LEFT JOIN mstr_emp m ON x.created_by = m.id WHERE (x.isapprove = '2' OR x.isapprove = '0')";
                                            }else if($_GET['localsplr_type'] == 'reject'){
                                                $result1 = "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`isapprove` = '6' AND x.`created_by`= '" . $sessionid . "'";
                                            }else if($_GET['localsplr_type'] == 'hold'){
                                                $result1 = "SELECT a.*, d.id as detailsid, s.sname, m.fullname as fullname, d.created_by as mesg_emp FROM fin_local_supplier as a LEFT JOIN fin_local_supplier_history_details as d on a.id = d.supplier_id LEFT JOIN prj_state as s on a.supplyplace = s.id LEFT JOIN mstr_emp as m on m.id = a.created_by WHERE a.isapprove = '4' AND d.status = '4' AND d.created_by ='" . $sessionid . "'";
                                            }else if($_GET['localsplr_type'] == 'recheck'){
                                                $result1 = "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` WHERE x.`isapprove` = '3' AND x.`created_by`= '" . $sessionid . "'";
                                            }else{
                                                $result1 = "SELECT x.*, y.sname, m.fullname FROM `fin_local_supplier` x INNER JOIN `prj_state` y ON x.`supplyplace` = y.`id` INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` AND x.`status`!='10' ";
                                            }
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
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>
<script>
    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mnglclsuplr";
        var localsplr_type = $('#localsplr_type').val();
        //alert(localsplr_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var suplrtyp = $('#suplrtyp').val();
        var companynm = $('#companynm').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.created_on AS date) >= '" + fdt + "' AND CAST(x.created_on AS date) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`created_on` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`created_on` = '" + tdt + "'";
        }
        if (prmcontnm != '') {
            query += " AND x.`prmcontnm` = '" + prmcontnm + "'";
        }
        if (suplrtyp != '') {
            query += " AND x.`suplrtyp` = '" + suplrtyp + "'";
        }
        if (companynm != '') {
            query += " AND x.`companynm` = '" + companynm + "'";
        }
        if (sname != '') {
            query += " AND y.`sname` = '" + sname + "'";
        }
        if (fullname != '') {
            query += " AND m.`fullname`= '" + fullname + "'";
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
            if (localsplr_type == "hold") {
                sortby = "GROUP BY id DESC"
            } else if (localsplr_type == "pending") {
                sortby = " ORDER BY `id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }

        }

        if (field == 'supplier') {
            query += " ORDER BY x.`prmcontnm`";
        }
        if (field == 'suppliler_typ') {
            query += " ORDER BY x.`suplrtyp`";
        }
        if (field == 'cmpny') {
            query += " ORDER BY x.`companynm`";
        }
        if (field == 'splace') {
            query += " ORDER BY y.`sname`";
        }
        if (field == 'fullname') {
            query += " ORDER BY x.`created_by`";
        }
        query += sortby;
        //alert(query);
        $.ajax({
            url: "mng_lcl_supplier_filter.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                localsplr_type: localsplr_type,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                //alert(data);
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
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
</script>

<script>
    function downloadexcel(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var suplrtyp = $('#suplrtyp').val();
        var companynm = $('#companynm').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var tabvalue = $('#localsplr_type').val();
        var empid = empid;
        
        if (tabvalue == '') {
            var tabid = 'all';
        } else if (tabvalue == 'approve') {
            var tabid = 'approve';
        }else if (tabvalue == 'pending') {
            var tabid = 'pending';
        }else if (tabvalue == 'reject') {
            var tabid = 'reject';
        }else if (tabvalue == 'hold') {
            var tabid = 'hold';
        }else if (tabvalue == 'recheck') {
            var tabid = 'recheck';
        }else{
            var tabid = tabvalue;
        }
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/manage_local_supplier/mng_lcl_supplier_excel.php?id=" + tabid + "&prmcontnm=" + prmcontnm + "&suplrtyp=" + suplrtyp + "&companynm=" + companynm + "&sname=" + sname + "&fullname=" + fullname +"&empid=" + empid);
    }

    function downloadexcel_all(empid) {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var suplrtyp = $('#suplrtyp').val();
        var companynm = $('#companynm').val();
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        var tabvalue = $('#localsplr_type').val();
        var empid = empid;
        if (tabvalue == '') {
            var tabid = 'all';
        } else if (tabvalue == 'approve') {
            var tabid = 'approve';
        }else if (tabvalue == 'pending') {
            var tabid = 'pending';
        }else if (tabvalue == 'reject') {
            var tabid = 'reject';
        }else if (tabvalue == 'hold') {
            var tabid = 'hold';
        }else if (tabvalue == 'recheck') {
            var tabid = 'recheck';
        }else{
            var tabvalue = tabvalue;
        }
        
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/manage_local_supplier/mng_lcl_supplier_excel_all.php?id=" + tabid + "&prmcontnm=" + prmcontnm + "&suplrtyp=" + suplrtyp + "&companynm=" + companynm + "&sname=" + sname + "&fullname=" + fullname +"&empid=" + empid);
    }
</script>