<?php
    require_once('../auth.php'); 
    require_once('../config.php');
    require_once '../new_header.php'; 
    //include_once('../approvalmatrixfunction.php');
?>

<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
?>

<title>Manage Stock Entry : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/letter/panel/common_css/common_css.css" rel="stylesheet">
<style>
    #alltab .table-responsive {
        overflow-x: auto !important;
    }

    #pro_id thead {
        position: sticky;
        top: 0px;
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

    #tab_head {
        max-height: 400px;
        overflow-y: auto;
    }

</style>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pt-1">
                <h4 class="alert-success p-3 fw-bolder text-center">Manage Stock Entry</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">

                        </div>
                        <input type="hidden" name="mngmaterial_inventory" id="mngmaterial_inventory" value="<?php echo $_GET['mngmaterial_inventory'] ?>">
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <button onClick='javascript:location.href="addmaterial_inventory.php"' class="btn btn-success btn-xs fw-bolder">ADD STOCK ENTRY</button>
                                <a onclick="downloadfile(1)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="downloadfile(2);" target="_blank"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a onclick="downloadfile(3)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date"   onChange="load_data('', 0)" onkeydown="return false"/>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" onChange="load_data('', 0)" onkeydown="return false;" onpaste="return false;"/>
                                                    </div>  
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="prj" id="prj" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Project Name--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT DISTINCT y.id AS req_id, y.pname AS prj_name, y.status FROM  `prj_project` y WHERE y.status = '1'");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->req_id . '">' . $fetch->prj_name . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="sprj" id="sprj" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Sub Project Name--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT  y.id AS req_id, y.spname AS sprj_name, y.status FROM `prj_subproject` y WHERE y.status = '1'");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->req_id . '">' . $fetch->sprj_name . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="orgn" id="orgn" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Organisation Name--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT  y.id AS req_id, y.organisation AS org_name, y.status FROM `prj_organisation` y WHERE y.status = '1'");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->req_id . '">' . $fetch->org_name . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="gdwn" id="gdwn" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Godown Name--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT y.id AS req_id, y.inventory_name AS gdwn_name FROM  `prj_inventory` y");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->req_id . '">' . $fetch->gdwn_name . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="mtrl" id="mtrl" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Material Name--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT y.id AS req_id, y.material_name AS mtrl_name FROM  `prj_material` y");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->req_id . '">' . $fetch->mtrl_name . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="uom" id="uom" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select UOM--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT DISTINCT y.uom FROM  `prj_material` y");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->uom . '">' . $fetch->uom . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="qnt" id="qnt" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Quantity--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT DISTINCT y.transac_receivedQty FROM  `prj_store_material_transaction_svp` y");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->transac_receivedQty . '">' . $fetch->transac_receivedQty . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="unit" id="unit" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Rate/Unit--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT DISTINCT y.openingStock_rate FROM  `prj_opening_stock_transaction_svp` y");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->openingStock_rate . '">' . $fetch->openingStock_rate . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="gst" id="gst" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select GST--- </option>
                                                            <?php
                                                                $result = mysqli_query($con, "SELECT DISTINCT y.openingStock_gst FROM  `prj_opening_stock_transaction_svp` y");
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    echo '<option value="' . $fetch->openingStock_gst . '">' . $fetch->openingStock_gst . '</option>';
                                                                }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="crt_prsn" id="crt_prsn" class="form-control select2" onChange="load_data('', 0)">
                                                            <option class="w3-opacity" value=""> ---Select Created By--- </option>
                                                            <?php
                                                                $query = "SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 UNION SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 ORDER BY id ASC";
                                                                $result = mysqli_query($con, $query);
                                                                while ($fetch = mysqli_fetch_object($result)) {
                                                                    $details = $fetch->name;
                                                                    if (!empty($fetch->dept_name) && !empty($fetch->position) && !empty($fetch->employee_id)) {
                                                                        $details .= ' (' . $fetch->dept_name . ', ' . $fetch->position . ', ' . $fetch->employee_id . ')';
                                                                    }
                                                                    if ($fetch->status == '0') {
                                                                        $details .= ' (Resigned)';
                                                                    }
                                                            ?>
                                                                <option value="<?=$fetch->name?>"><?=$details?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group">
                                                        <input type="text" name="altbsurch" id="altbsurch" onkeyup="load_data()" placeholder="Search.." class="form-control">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button"><i class="fa-duotone fa-magnifying-glass"></i></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                                                            <option value="10" >10</option>
                                                            <option value="25" >25</option>
                                                            <option value="50" >50</option>
                                                            <option value="100">100</option>
                                                            <option value="200" >200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 col-md-2 col-sm-4 col-xs-12">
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
                                    <div class="table-responsive" id="tab_head">
                                        <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th class="text-center" >Sl No.</th> 
                                                    <th class="text-center" id="trsn_dt">Transaction Date</th>
                                                    <th class="text-center" id="prj_name">Project Name</th>
                                                    <th class="text-center" id="sub_prj">Sub Project</th>
                                                    <th class="text-center" id="org_nm">Organisation Name</th>
                                                    <th class="text-center" id="gdwn_nm">Godown Name</th>
                                                    <th class="text-center" id="mtrl_nm">Material Name</th>
                                                    <th class="text-center" id="uom">UOM</th>
                                                    <th class="text-center" id="qnt">Quantity</th>
                                                    <th class="text-center" id="unit">Rate/Unit</th>
                                                    <th class="text-center" id="gst">GST</th>
                                                    <th class="text-center" id="crt_by">Created By</th>
                                                    <th class="text-center" id="crt_at">Created At</th>
                                                </tr>
                                            </thead>
                                            <?php 
                                                $result1 = "SELECT * FROM (SELECT A.*, B.pname, C.spname, D.organisation, E.inventory_name, F.material_name, F.uom, G.openingStock_rate, G.openingStock_gst, H.fullname FROM prj_store_material_transaction_svp A LEFT JOIN prj_project B ON B.id = A.transac_project LEFT JOIN prj_subproject C ON C.id = A.transac_subProject LEFT JOIN prj_organisation D ON D.id = A.transac_organisation LEFT JOIN prj_inventory E ON E.id = A.transac_store INNER JOIN prj_material F ON F.id = A.transac_material INNER JOIN prj_opening_stock_transaction_svp G ON G.openingStock_id = A.transac_refNo INNER JOIN mstr_emp H ON H.id = A.transac_createdBy WHERE A.transac_category = 'Add Opening Stock') AS X WHERE 1=1";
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
<?php require_once('../new_footer.php'); ?>

<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip()
  });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const fromDate = document.getElementById("from_date");
        const toDate = document.getElementById("to_date");
        const today = new Date().toISOString().split('T')[0];
        fromDate.max = today;
        toDate.max = today;

        fromDate.addEventListener("change", function() {
            const fromVal = fromDate.value;
            if (fromVal) {
                toDate.min = fromVal;
                if (toDate.value && toDate.value < fromVal) toDate.value = fromVal;
            } else {
                toDate.removeAttribute("min");
            }
        });

        toDate.addEventListener("change", function() {
            const toVal = toDate.value;
            if (toVal) {
                fromDate.max = toVal > today ? today : toVal;
                if (fromDate.value && fromDate.value > toVal) fromDate.value = toVal;
            } else {
                fromDate.max = today;
            }
        });
    });
</script>

<script>
    $(document).ready(function(){
       
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function (){
            return $(this).text();
        }).get();
        // APPEND COLUMN NAMES TO FILTER
        $('.table_column_filter .toggles').append(
           $.map(th, function (ele) {
               return `<label>
                           <input type="checkbox" value="${ele}">
                           <span>${ele}</span>
                       </label>`;
           }).join('')
        );
        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');
        function toggleColumn(event){
            let value = event.target.value;
            let status = event.target.checked;
            // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
            if (value == 'all'){
                if (status){
                    $('#pro_id td, #pro_id th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                }else{
                    $('#pro_id td, #pro_id th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#pro_id td, #pro_id th').toggle(status);
            }else {
                $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function(){
        $(".table_column_filter").toggleClass("open");
    });
    var menuItems = document.querySelectorAll('.nav.nav-tabs li');
    menuItems.forEach(function (menuItem){
        menuItem.addEventListener('click', function () {
            // Remove the 'active' class from all menu items
            menuItems.forEach(function (item) {
                item.classList.remove('active');
            });
            // Add the 'active' class to the clicked menu item
            this.classList.add('active');
        });
    });
</script>

<script>
    function load_data(current, start){
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mng_matrl_inv";
        if(start != ""){
            var start = "<?php echo $_SESSION['pgNumMI']; ?>";
        }
        var query = <?php echo json_encode($result1); ?>;
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var prj = $('#prj').val();
        var sprj = $('#sprj').val();
        var orgn = $('#orgn').val();
        var gdwn = $('#gdwn').val();
        var mtrl = $('#mtrl').val();
        var uom = $('#uom').val();
        var qnt = $('#qnt').val();
        var unit = $('#unit').val();
        var gst = $('#gst').val();
        var crt_prsn = $('#crt_prsn').val();
        var altbsurch = $('#altbsurch').val().trim();

        if(fdt != '' && tdt != '') {
            query += " AND CAST(X.transac_date AS date) >= '" + fdt + "' AND CAST(X.transac_date AS date) <= '" + tdt + "'";
        } else if(fdt != '') {
            var today = new Date().toISOString().slice(0, 10);
            query += " AND CAST(X.transac_date AS date) >= '" + fdt + "' AND CAST(X.transac_date AS date) <= '" + today + "'";
        } else if(tdt != '') {
            query += " AND CAST(X.transac_date AS date) <= '" + tdt + "'";
        }
        if(prj != '') {
            query += " AND X.transac_project = '" + prj + "'";
        }
        if(sprj != '') {
            query += " AND X.transac_subProject = '" + sprj + "'";
        }
        if(orgn != '') {
            query += " AND X.transac_organisation = '" + orgn + "'";
        }
        if(gdwn != '') {
            query += " AND X.transac_store = '" + gdwn + "'";
        }
        if(mtrl != '') {
            query += " AND X.transac_material = '" + mtrl + "'";
        }
        if(uom != '') {
            query += " AND X.uom = '" + uom + "'";
        }
        if(qnt != '') {
            query += " AND X.transac_receivedQty = '" + qnt + "'";
        }
        if(unit != '') {
            query += " AND X.openingStock_rate = '" + unit + "'";
        }
        if(gst != '') {
            query += " AND X.openingStock_gst = '" + gst + "'";
        }
        if(crt_prsn != '') {
            query += " AND X.fullname = '" + crt_prsn + "'";
        }
        if (altbsurch != '') {
            var possibleFormats = [
                'D/M/YYYY', 'D-M-YYYY', 'DD/MM/YYYY', 'DD-MM-YYYY',
                'YYYY-MM-DD', 'YYYY/MM/DD',
                'D/M/YYYY HH:mm', 'D-M-YYYY HH:mm', 'YYYY-MM-DD HH:mm',
                'D/M/YYYY HH:mm:ss', 'D-M-YYYY HH:mm:ss', 'YYYY-MM-DD HH:mm:ss', 'HH:mm:ss'
            ];
            var isDate = false;
            for (var i = 0; i < possibleFormats.length; i++) {
                var date = moment(altbsurch, possibleFormats[i], true);
                if (date.isValid()) {
                    if (altbsurch.includes(':') && altbsurch.includes('-')) {
                        var formattedDateTime = date.format('YYYY-MM-DD HH:mm:ss');
                        query += " AND X.transac_createdAt = '" + formattedDateTime + "'";
                    } else if (altbsurch.includes(':')) {
                        var formattedTime = date.format('HH:mm:ss');
                        query += " AND TIME(X.transac_createdAt) = '" + formattedTime + "'";
                    } else {
                        var formattedDate = date.format('YYYY-MM-DD');
                        query += " AND (DATE(X.transac_createdAt) = '" + formattedDate + "'" +
                                " OR DATE(X.transac_date) = '" + formattedDate + "')";
                    }
                    isDate = true;
                    break;
                }
            }
            // if (!isDate) {
            //     var dayMatch = altbsurch.match(/^([0-2]?[0-9]|3[0-1])$/);
            //     var monthMatch = altbsurch.match(/^(0?[1-9]|1[0-2])$/);
            //     var yearMatch = altbsurch.match(/^(19|20)\d{2}$/);
            //     var daysAgoMatch = altbsurch.match(/^(\d+)\s*(days?|d)$/i);

            //     if (yearMatch) {
            //         query += " AND (YEAR(X.transac_createdAt) = '" + altbsurch + "'" +
            //                 " OR YEAR(X.transac_date) = '" + altbsurch + "')";
            //         isDate = true;
            //     } else if (monthMatch) {
            //         var month = parseInt(altbsurch);
            //         query += " AND (MONTH(X.transac_createdAt) = '" + month + "'" +
            //                 " OR MONTH(X.transac_date) = '" + month + "')";
            //         isDate = true;
            //     } else if (dayMatch) {
            //         var day = parseInt(altbsurch);
            //         query += " AND (DAY(X.transac_createdAt) = '" + day + "'" +
            //                 " OR DAY(X.transac_date) = '" + day + "')";
            //         isDate = true;
            //     } 
            // }

            if (!isDate) {
                query += " AND ( X.pname LIKE '%" + altbsurch + "%' " +
                            "OR X.spname LIKE '%" + altbsurch + "%' " +
                            "OR X.organisation LIKE '%" + altbsurch + "%' " +
                            "OR X.inventory_name LIKE '%" + altbsurch + "%' " +
                            "OR X.material_name LIKE '%" + altbsurch + "%' " +
                            "OR X.uom LIKE '%" + altbsurch + "%' " +
                            "OR X.transac_receivedQty LIKE '%" + altbsurch + "%' " +
                            "OR X.openingStock_rate LIKE '%" + altbsurch + "%' " +
                            "OR X.openingStock_gst LIKE '%" + altbsurch + "%' " +
                            "OR X.fullname LIKE '%" + altbsurch + "%')";
            }
        }
        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY X.transac_createdAt DESC";
        }
        if(field == 'trsn_dt'){
            query += " ORDER BY X.transac_date";
        }
        if(field == 'prj_name'){
            query += " ORDER BY X.pname";
        }
        if(field == 'sub_prj'){
            query += " ORDER BY X.spname";
        }
        if(field == 'org_nm'){
            query += " ORDER BY X.organisation";
        }
        if(field == 'gdwn_nm'){
            query += " ORDER BY X.inventory_name";
        }
        if(field == 'mtrl_nm'){
            query += " ORDER BY X.material_name";
        }
        if(field == 'uom'){
            query += " ORDER BY X.uom";
        }
        if(field == 'qnt'){
            query += " ORDER BY X.transac_receivedQty";
        }
        if(field == 'unit'){
            query += " ORDER BY X.openingStock_rate";
        }
        if(field == 'gst'){
            query += " ORDER BY X.openingStock_gst";
        }
        if(field == 'crt_by'){
            query += " ORDER BY X.fullname";
        }
        if(field == 'crt_at'){
            query += " ORDER BY X.transac_createdAt";
        }
        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_mngmaterial_inventory.php",
            method: "POST",                   
            data: {query: query, page: current, limit: limit, pageName: pgNm, start: start},                    
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },                  
            success: function(data) {
                var obj = jQuery.parseJSON(data);         
               // console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#modals_container').html(obj['modals']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }
    function navPage(current){
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function(){
        load_data(); 
        $('#pro_id th[id]').addClass('sorting');            
    });

    $('#pro_id th[id]').on("click", function(){                 
        if ($(this).hasClass("desc")){
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('asc');
        } else{
            $('#pro_id th').removeClass('desc');
            $('#pro_id th').removeClass('asc');
            $(this).addClass('desc'); 
        }
        load_data();                                                                                                                                   
    });
</script>

<script>
    var module = "Master Data";
    var sub_module = "Project";
    var sub_sub_module = "Stock Entry";
    var sub_sub_module2 = null;
    var sts_dtls = "Download Excel/PDF";
    var module_dtls = "master/mngmaterial_inventory.php";
    var sessionid = "<?php echo $sessionid; ?>";
    var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
    function downloadfile(val) {
        var query = "<?php echo $result1;?>";
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var prj = $('#prj').val();
        var sprj = $('#sprj').val();
        var orgn = $('#orgn').val();
        var gdwn = $('#gdwn').val();
        var mtrl = $('#mtrl').val();
        var uom = $('#uom').val();
        var qnt = $('#qnt').val();
        var unit = $('#unit').val();
        var gst = $('#gst').val();
        var crt_prsn = $('#crt_prsn').val();
        var altbsurch = $('#altbsurch').val().trim();

        if(fdt != '' && tdt != '') {
            query += " AND CAST(X.transac_date AS date) >= '" + fdt + "' AND CAST(X.transac_date AS date) <= '" + tdt + "'";
        } else if(fdt != '') {
            var today = new Date().toISOString().slice(0, 10);
            query += " AND CAST(X.transac_date AS date) >= '" + fdt + "' AND CAST(X.transac_date AS date) <= '" + today + "'";
        } else if(tdt != '') {
            query += " AND CAST(X.transac_date AS date) <= '" + tdt + "'";
        }
        if(prj != '') {
            query += " AND X.transac_project = '" + prj + "'";
        }
        if(sprj != '') {
            query += " AND X.transac_subProject = '" + sprj + "'";
        }
        if(orgn != '') {
            query += " AND X.transac_organisation = '" + orgn + "'";
        }
        if(gdwn != '') {
            query += " AND X.transac_store = '" + gdwn + "'";
        }
        if(mtrl != '') {
            query += " AND X.transac_material = '" + mtrl + "'";
        }
        if(uom != '') {
            query += " AND X.uom = '" + uom + "'";
        }
        if(qnt != '') {
            query += " AND X.transac_receivedQty = '" + qnt + "'";
        }
        if(unit != '') {
            query += " AND X.openingStock_rate = '" + unit + "'";
        }
        if(gst != '') {
            query += " AND X.openingStock_gst = '" + gst + "'";
        }
        if(crt_prsn != '') {
            query += " AND X.fullname = '" + crt_prsn + "'";
        }
        if (altbsurch != '') {
            var possibleFormats = [
                'D/M/YYYY', 'D-M-YYYY', 'DD/MM/YYYY', 'DD-MM-YYYY',
                'YYYY-MM-DD', 'YYYY/MM/DD',
                'D/M/YYYY HH:mm', 'D-M-YYYY HH:mm', 'YYYY-MM-DD HH:mm',
                'D/M/YYYY HH:mm:ss', 'D-M-YYYY HH:mm:ss', 'YYYY-MM-DD HH:mm:ss', 'HH:mm:ss'
            ];
            var isDate = false;
            for (var i = 0; i < possibleFormats.length; i++) {
                var date = moment(altbsurch, possibleFormats[i], true);
                if (date.isValid()) {
                    if (altbsurch.includes(':') && altbsurch.includes('-')) {
                        var formattedDateTime = date.format('YYYY-MM-DD HH:mm:ss');
                        query += " AND X.transac_createdAt = '" + formattedDateTime + "'";
                    } else if (altbsurch.includes(':')) {
                        var formattedTime = date.format('HH:mm:ss');
                        query += " AND TIME(X.transac_createdAt) = '" + formattedTime + "'";
                    } else {
                        var formattedDate = date.format('YYYY-MM-DD');
                        query += " AND (DATE(X.transac_createdAt) = '" + formattedDate + "'" +
                                " OR DATE(X.transac_date) = '" + formattedDate + "')";
                    }
                    isDate = true;
                    break;
                }
            }
            // if (!isDate) {
            //     var dayMatch = altbsurch.match(/^([0-2]?[0-9]|3[0-1])$/);
            //     var monthMatch = altbsurch.match(/^(0?[1-9]|1[0-2])$/);
            //     var yearMatch = altbsurch.match(/^(19|20)\d{2}$/);
            //     var daysAgoMatch = altbsurch.match(/^(\d+)\s*(days?|d)$/i);

            //     if (yearMatch) {
            //         query += " AND (YEAR(X.transac_createdAt) = '" + altbsurch + "'" +
            //                 " OR YEAR(X.transac_date) = '" + altbsurch + "')";
            //         isDate = true;
            //     } else if (monthMatch) {
            //         var month = parseInt(altbsurch);
            //         query += " AND (MONTH(X.transac_createdAt) = '" + month + "'" +
            //                 " OR MONTH(X.transac_date) = '" + month + "')";
            //         isDate = true;
            //     } else if (dayMatch) {
            //         var day = parseInt(altbsurch);
            //         query += " AND (DAY(X.transac_createdAt) = '" + day + "'" +
            //                 " OR DAY(X.transac_date) = '" + day + "')";
            //         isDate = true;
            //     } 
            // }

            if (!isDate) {
                query += " AND ( X.pname LIKE '%" + altbsurch + "%' " +
                            "OR X.spname LIKE '%" + altbsurch + "%' " +
                            "OR X.organisation LIKE '%" + altbsurch + "%' " +
                            "OR X.inventory_name LIKE '%" + altbsurch + "%' " +
                            "OR X.material_name LIKE '%" + altbsurch + "%' " +
                            "OR X.uom LIKE '%" + altbsurch + "%' " +
                            "OR X.transac_receivedQty LIKE '%" + altbsurch + "%' " +
                            "OR X.openingStock_rate LIKE '%" + altbsurch + "%' " +
                            "OR X.openingStock_gst LIKE '%" + altbsurch + "%' " +
                            "OR X.fullname LIKE '%" + altbsurch + "%')";
            }
        }
        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');
        if(ascsortfield){
            sortby = " ASC";
            field = ascsortfield;
        }else if(descsortfield){
            sortby =  " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY X.transac_createdAt DESC";
        }
        if(field == 'trsn_dt'){
            query += " ORDER BY X.transac_date";
        }
        if(field == 'prj_name'){
            query += " ORDER BY X.pname";
        }
        if(field == 'sub_prj'){
            query += " ORDER BY X.spname";
        }
        if(field == 'org_nm'){
            query += " ORDER BY X.organisation";
        }
        if(field == 'gdwn_nm'){
            query += " ORDER BY X.inventory_name";
        }
        if(field == 'mtrl_nm'){
            query += " ORDER BY X.material_name";
        }
        if(field == 'uom'){
            query += " ORDER BY X.uom";
        }
        if(field == 'qnt'){
            query += " ORDER BY X.transac_receivedQty";
        }
        if(field == 'unit'){
            query += " ORDER BY X.openingStock_rate";
        }
        if(field == 'gst'){
            query += " ORDER BY X.openingStock_gst";
        }
        if(field == 'crt_by'){
            query += " ORDER BY X.fullname";
        }
        if(field == 'crt_at'){
            query += " ORDER BY X.transac_createdAt";
        }
        query += sortby;
        console.log(query);
        if (val == 1){
            $.ajax({
                url: "download_mng_mtrl_invtry_excel.php",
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
                    link.download = 'Manage Stock Entry.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
            allActivity('Excel Data');
        }else if(val == 3){
            $.ajax({
                url: "download_mng_mtrl_invtry_excel_all.php",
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
                    link.download = 'Material My Request All Excel.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
            allActivity('All Excel Data');
        }else if(val == 2){
            window.location.href = 'download_mng_mtrl_invtry_pdf.php?query=' + encodeURIComponent(query);
            allActivity('PDF Data');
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