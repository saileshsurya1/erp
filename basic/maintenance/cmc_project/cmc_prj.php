<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); //-  for header 
    include_once('../../approvalmatrixfunction.php'); /// dynamic approval
?>
<?php
    $sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>CMC Project List</title>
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
                <h4 class="alert-success my-1 p-1 text-center"> CMC Project List</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <?php
                                ////-all-///
                                $all_cunt = mysqli_query($con, "SELECT 
                                    a.orgn_name        AS organisation_id,
                                    a.project_name     AS project_id,
                                    c.sp_name          AS subprj_id,
                                    po.organisation  AS orgnisation,
                                    pr.pname AS project_nm,
                                    ps.spname AS subprj_nm,
                                    SUM(b.qty) AS total_qty
                                FROM prj_order a
                                LEFT JOIN prj_order_add b 
                                    ON b.unique_id = a.unique_id
                                LEFT JOIN prj_order_details c 
                                    ON c.unique_id = a.unique_id
                                LEFT JOIN prj_project pr 
                                    ON pr.id = a.project_name
                                LEFT JOIN prj_subproject ps 
                                    ON ps.id = c.sp_name
                                LEFT JOIN prj_organisation po
                                    ON po.id = a.orgn_name
                                WHERE pr.ptype = 'EPC'
                                AND pr.status = '1'
                                AND ps.status = '1'
                                GROUP BY 
                                    a.orgn_name,
                                    a.project_name,
                                    c.sp_name

                                UNION ALL

                                SELECT 
                                    x.organisation     AS organisation_id,
                                    x.project_id       AS project_id,
                                    x.subprj_id        AS subprj_id,
                                    o.organisation  AS orgnisation,
                                    p.pname AS project_nm,
                                    sp.spname AS subprj_nm,
                                    SUM(x.raise_unit) AS total_qty
                                FROM main_prj_add x
                                LEFT JOIN prj_project p 
                                    ON p.id = x.project_id
                                LEFT JOIN prj_subproject sp 
                                    ON sp.id = x.subprj_id
                                LEFT JOIN prj_organisation o 
                                    ON o.id = x.organisation
                                WHERE p.ptype = 'EPC'
                                AND p.status = '1'
                                AND sp.status = '1'
                                $wherecon1 $wherecon
                                GROUP BY 
                                    x.organisation,
                                    x.project_id,
                                    x.subprj_id");
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="add_jo_acceptance.php">ALL <span id="all_tab" class="badge badge-light"><?= $all_cunt->num_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel All"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="org" id="org" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getorg = mysqli_query($con, "SELECT id,organisation FROM prj_organisation  WHERE `status` = '1'");
                                                echo "<option value='' >--Select Organisation--</option>";
                                                if ($getorg->num_rows > 0) {
                                                    while ($ftch_org = $getorg->fetch_object()) {
                                                        echo "<option value='" . $ftch_org->id . "'>" . $ftch_org->organisation . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="pid" id="pid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getprj = mysqli_query($con, "SELECT id,pname FROM prj_project  WHERE `status` = '1'");
                                                echo "<option value='' >--Select Project--</option>";
                                                if ($getprj->num_rows > 0) {
                                                    while ($ftch_prj = $getprj->fetch_object()) {
                                                        echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->pname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="spid" id="spid" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getprj = mysqli_query($con, "SELECT id,spname FROM prj_subproject  WHERE `status` = '1' GROUP BY spname");
                                                echo "<option value='' >--Select Subproject--</option>";
                                                if ($getprj->num_rows > 0) {
                                                    while ($ftch_prj = $getprj->fetch_object()) {
                                                        echo "<option value='" . $ftch_prj->id . "'>" . $ftch_prj->spname . "</option>";
                                                    }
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
                                        <select class="form-control select2" name="state" id="maxRows" onChange="load_data()">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                            <option value="200">200</option>
                                            <option value="500">ALL (Max 500)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-6">
                                    <div class="pull-right">
                                        <a class="btn btn-bitbucket mr-2 pull-left" id="refresh" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                                <th id="t.id" class="text-center sorting">Sl.NO</th>
                                                <th id="t.organisation_id" class="text-center sorting">Organisation Name</th>
                                                <th id="t.project_nm" class="text-center sorting">Project Name</th>
                                                <th id="t.subprj_nm" class="text-center sorting">Subproject Name</th>
                                                <th id="t.total_qty" class="text-center sorting">Unit Total</th>
                                                <th id="t.id" class="text-center sorting">Accepted</th>
                                                <th id="t.id" class="text-center sorting">Accept Pending</th>
                                                <th id="t.id" class="text-center sorting">Pending</th>
                                                <th id="t.id" class="text-center sorting">Start Date</th>
                                                <th id="t.id" class="text-center sorting">Complete Date</th>
                                                <th id="t.id" class="text-center sorting">Operations</th>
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

        // Function to save visible columns to sessionStorage
        function saveVisibleColumns() {
            let visible = $('.table_column_filter .toggles :checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            sessionStorage.setItem('visible_col', JSON.stringify(visible));
        }

        // Function to apply column visibility from sessionStorage
        function applyColumnVisibility() {
            let savedColumns = JSON.parse(sessionStorage.getItem('visible_col') || 'null');
            if (!savedColumns) {
                // If no saved state, check all checkboxes by default
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
                return;
            }
            
            savedColumns = savedColumns.filter(col => col !== "all");

            let th = $('#listing_tableID th').map(function() {
                return $(this).text().trim();
            }).get();

            th.forEach(function(columnName, index) {
                let isVisible = savedColumns.includes(columnName);
                $('#listing_tableID td:nth-child(' + (index + 1) + '), #listing_tableID th:nth-child(' + (index + 1) + ')')
                    .toggle(isVisible);
                $('.table_column_filter .toggles :checkbox[value="' + columnName + '"]').prop('checked', isVisible);
            });
            
            if (savedColumns.length === th.length) {
                $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', true);
            } else {
                $('.table_column_filter .toggles :checkbox[value="all"]').prop('checked', false);
            }
        }

        // CHECK ALL CHECKBOXES WHEN PAGE LOAD
        let savedState = sessionStorage.getItem('visible_col');
        if (!savedState) {
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
        }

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
            saveVisibleColumns();
        }
        $form.on('change', toggleColumn);

        // Apply saved column visibility on page load
        applyColumnVisibility();

        // Reset button click handler
        $('#refresh').on('click', function() {
            // Clear column visibility from sessionStorage
            sessionStorage.removeItem('visible_col');
            
            // Show all columns
            $('#listing_tableID td, #listing_tableID th').show();
            
            // Check all checkboxes
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            
            // Reload the page to reset all filters
            window.location.reload();
        });
    });
    $(".table_filtericon").click("on", function() {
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
        var org = $('#org').val();
        var project = $('#pid').val();
        var subp = $('#spid').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        
        $.ajax({
            url: "cmc_prj_ajax_list.php",
            method: "POST",
            data: {
                action: "cmc_prj",
                page: current,
                limit: limit,
                start: start,
                org: org,
                project: project,
                subp: subp,
                col: col,
                ord: ord,
                searchall: searchall,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },

            success: function(data) {
                var obj = jQuery.parseJSON(data);
                $('#listing_tableID tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
                // Reapply column visibility after loading new data
                applyColumnVisibility();
            }
        });
    }

    // Function to apply column visibility (needs to be accessible globally)
    function applyColumnVisibility() {
        let savedColumns = JSON.parse(sessionStorage.getItem('visible_col') || 'null');
        if (!savedColumns) return;
        
        savedColumns = savedColumns.filter(col => col !== "all");

        let th = $('#listing_tableID th').map(function() {
            return $(this).text().trim();
        }).get();

        th.forEach(function(columnName, index) {
            let isVisible = savedColumns.includes(columnName);
            $('#listing_tableID td:nth-child(' + (index + 1) + '), #listing_tableID th:nth-child(' + (index + 1) + ')')
                .toggle(isVisible);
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
    function download_excelpdf(option) {
        var org = $('#org').val();
        var project = $('#pid').val();
        var subp = $('#spid').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        
        if(option == 1){
            var prj_cmc = 'prj_cmc';
            window.location.replace("cmc_prj_pdf.php?action=" + prj_cmc + "&org=" + org + "&project=" + project + "&subp=" + subp  +  "&searchall=" + searchall );
            // allActivity('PDF Data');
        }
        if(option == 2){
            var prj_cmc = 'prj_cmc';
            window.location.replace("cmc_prj_excel.php?action=" + prj_cmc + "&org=" + org + "&project=" + project + "&subp=" + subp + "&searchall=" + searchall );
            // allActivity('Excel Data');
        }
        
    }
</script>
