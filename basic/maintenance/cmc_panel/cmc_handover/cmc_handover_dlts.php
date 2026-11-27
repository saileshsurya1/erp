<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once('../../../new_header.php'); //-  for header 
    include_once('../../../workflownotif.php');  // Workflow Notification 
    include_once('../../../approvalmatrixfunction.php');

   
    $sessionid = $_SESSION['ERP_SESS_ID'];

    $prj_id = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];

    $efq=mysqli_query($con,"SELECT id,pname FROM `prj_project` WHERE `status`='1' AND id = '$prj_id'"); 
    $egq = mysqli_fetch_object($efq);
    $prj_name = $egq->pname;

    $sub_project = mysqli_query($con,"SELECT id,spname FROM `prj_subproject` WHERE `pid` = '$prj_id' AND `id` = '$subprj_id' AND status='1'");
    $sub_prjnm=mysqli_fetch_object($sub_project);
    $sprj_name = $sub_prjnm->spname;

    $hand_over = mysqli_query($con,"SELECT sum(accept) as sum_accept,sum(review) as sum_review FROM `main_accept` WHERE  `p_id` = '$prj_id' AND`s_id` = '$subprj_id' AND status='1'");
    if(mysqli_num_rows($hand_over)>0){
        $fetch_handover = mysqli_fetch_object($hand_over);
        $total_handover =  $fetch_handover->sum_accept;
        $total_review = $fetch_handover->sum_review;
    }


?>
<title>CMC Handover Details </title>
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
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center">CMC Handover Request
                    <span class="pull-right">
                        <a href="handover_list.php"><i class="fa-solid fa-square-left fa-lg"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="panel tabbed-panel panel-info mt-1">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                            <?php
                                ////-all-///
                                $all_cunt = mysqli_query($con, "SELECT x.id FROM main_prj x LEFT JOIN main_prj_details y ON x.id = y.p_id WHERE x.project = '$prj_id' AND x.sub_project = '$subprj_id' AND y.status = '1' GROUP BY y.habitat");
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="active">
                                    <a href="cmc_handover_dlts.php?pid=<?php echo $prj_id;?>&sub_id=<?php echo $subprj_id;?>">
                                        All<span id="all_tab" class="badge badge-light"><?php echo $all_cunt->num_rows; ?></span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <span>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" data-original-title="Download PDF" onclick="download_excelpdf(1);"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>

                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="" onclick="download_excelpdf(2)" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-2">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label><strong>Project :</strong></label>
                                <?php echo $prj_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label><strong>Sub Project :</strong></label>
                            <?php echo $sprj_name; ?>
                            </div>
                        </div>
                        
                    </div>
                    <div class="tab-content">
                        <div class="panel-heading clearfix p-0">
                            <div class="form-row">
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="st" id="st" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getst = mysqli_query($con, "SELECT id,sname FROM prj_state  WHERE `status` = '1'GROUP BY sname");
                                                echo "<option value='' >--Select State--</option>";
                                                if ($getst->num_rows > 0) {
                                                    while ($ftch_st = $getst->fetch_object()) {
                                                        echo "<option value='" . $ftch_st->id . "'>" . $ftch_st->sname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="dist" id="dist" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getdist = mysqli_query($con, "SELECT id,distname FROM prj_district  WHERE `status` = '1'");
                                                echo "<option value='' >--Select District--</option>";
                                                if ($getdist->num_rows > 0) {
                                                    while ($ftch_dist = $getdist->fetch_object()) {
                                                        echo "<option value='" . $ftch_dist->id . "'>" . $ftch_dist->distname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="blk" id="blk" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getblk = mysqli_query($con, "SELECT id,blockname FROM prj_block  WHERE `status` = '1'");
                                                echo "<option value='' >--Select Block--</option>";
                                                if ($getblk->num_rows > 0) {
                                                    while ($ftch_blk = $getblk->fetch_object()) {
                                                        echo "<option value='" . $ftch_blk->id . "'>" . $ftch_blk->blockname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="gp" id="gp" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $getgp = mysqli_query($con, "SELECT id,gpname FROM prj_gpanchayat  WHERE `status` = '1'");
                                                echo "<option value='' >--Select Gramapanchayat--</option>";
                                                if ($getgp->num_rows > 0) {
                                                    while ($ftch_gp = $getgp->fetch_object()) {
                                                        echo "<option value='" . $ftch_gp->id . "'>" . $ftch_gp->gpname . "</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group mb-1">
                                        <select name="habit" id="habit" class="form-control select2" onchange="load_data('',0);">
                                            <?php
                                                $gethabit = mysqli_query($con, "SELECT id,habitat FROM main_prj_details WHERE `status` = '1' GROUP BY habitat");
                                                echo "<option value='' >--Select Habitat--</option>";
                                                if ($gethabit->num_rows > 0) {
                                                    while ($ftch_habit = $gethabit->fetch_object()) {
                                                        echo "<option value='" . $ftch_habit->habitat . "'>" . $ftch_habit->habitat . "</option>";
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
                                <div class="col-lg-12 col-md-4 col-sm-4 col-xs-4">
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
                                                <th id="x.id" class="text-center sorting">Sl.NO</th>
                                                <th id="s.sname" class="text-center sorting">State</th>
                                                <th id="d.distname" class="text-center sorting">District</th>
                                                <th id="b.blockname" class="text-center sorting">Block</th>
                                                <th id="g.gpname" class="text-center sorting">Gramapanchayat</th>
                                                <th id="y.habitat" class="text-center sorting">Habitat</th>
                                                <th id="y.unit_no" class="text-center sorting">Unit</th>
                                                <th id="y.complet_unit" class="text-center sorting">WC</th>
                                                <th id="x.id" class="text-center sorting">Raised Unit</th>
                                                <th id="x.id" class="text-center sorting">Handover <span class="badge"><?php echo $total_handover ;?></th>
                                                <th id="x.id" class="text-center sorting">Review <span class="badge"><?php echo $total_review ;?></th>
                                                <th id="x.id" class="text-center sorting">Acccept Pending</th>
                                                <th id="x.id" class="text-center sorting">Pending Raised</th>
                                                <th id="y.tr_st" class="text-center sorting">Tr St</th>
                                                <th id="y.tr_comp" class="text-center sorting">Tr Comp</th>
                                                <th id="x.id" class="text-center sorting">Status</th>
                                                <th id="x.id" class="text-center sorting">Operations</th>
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
<?php require_once('../../../new_footer.php'); ?>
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
        var state = $('#st').val();
        var dist = $('#dist').val();
        var block = $('#blk').val();
        var gp = $('#gp').val();
        var habit = $('#habit').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();

        var prj_id = '<?php echo $prj_id; ?>';
        var subprj_id = '<?php echo $subprj_id; ?>';

        $.ajax({
            url: "cmc_handover_dlts_ajax.php",
            method: "POST",
            data: {
                action: "handover_dlts",
                page: current,
                limit: limit,
                start: start,
                state: state,
                dist: dist,
                block: block,
                gp: gp,
                habit: habit,
                col: col,
                ord: ord,
                searchall: searchall,
                prj_id: prj_id,           
                subprj_id: subprj_id 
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
<script type="text/javascript">
    function download_excelpdf(option) {
        var limit = $('#maxRows').val();
        var state = $('#st').val();
        var dist = $('#dist').val();
        var block = $('#blk').val();
        var gp = $('#gp').val();
        var habit = $('#habit').val();
        var col = $('#col').val();
        var ord = $('#ord').val();
        var searchall = $('#search_input_all').val();
        var prj_id = '<?php echo $prj_id; ?>';
        var subprj_id = '<?php echo $subprj_id; ?>';
        
        if (option == 1) {
            var handover = 'handover';
            window.location.replace("handover_dlts_pdf.php?action=" + handover + "&prj_id=" + prj_id + "&subprj_id=" + subprj_id + "&state=" + state + "&dist=" + dist + "&block=" + block + "&gp=" + gp + "&habit=" + habit + "&searchall=" + searchall );
        }
        if (option == 2) {
            var handover = 'handover';
            window.location.replace("handover_dlts_excel.php?action=" + handover + "&prj_id=" + prj_id + "&subprj_id=" + subprj_id + "&state=" + state + "&dist=" + dist + "&block=" + block + "&gp=" + gp + "&habit=" + habit + "&searchall=" + searchall );
        }
    }
</script>