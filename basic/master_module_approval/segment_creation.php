<?php
require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
?>
<link href="<?php echo SITE_URL; ?>/basic/master_module_approval/css/moduleapproval.css" rel="stylesheet">
<title>Segment Creation : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">

                    <!-- Alert on Insert-->
                    <?php if (isset($_GET['existmsg'])) { ?>
                        <script>
                            swal.fire({
                                title: "Saved Successfully",
                                text: "You clicked the button!",
                                icon: "success"
                            });
                        </script>
                    <?php } ?>
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 pull-left">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder m-0 pt-1 text-center">Segment Creation</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Segment Creation Segment Creation</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id" value=<?php echo $sessionid; ?>>
                                <a onclick="downloadexcel(<?php echo $sessionid; ?>)" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/master_module_approval/add_segment.php" class="btn btn-primary btn-xs fw-bolder">Add Segment</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="form-row">
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <label for="Primary Contact"><b>From Date:</b></label>
                                                <div class="form-group">
                                                    <input type="date" name="date1" id="date1" class="form-control" placeholder="From   YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date1']) ? $_GET['date1'] : '' ?>"  oninput="handleDateSelection();">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Company Name"><b>Created To:</b></label>
                                                    <input type="date" name="date2" id="date2" class="form-control" placeholder="To    YYYY-MM-DD " autocomplete="off" value="<?php echo isset($_GET['date2']) ? $_GET['date2'] : '' ?>"   oninput="handleDateSelection();">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Sub Type"><b>Select Segment :</b></label>
                                                    <select name="segment_name" id="segment_name" class="form-control" onChange="load_data('', 0)">
                                                        <option value="">--- Select Segment ---</option>
                                                        <?php
                                                        $srch_zone = mysqli_query($con, "SELECT * FROM `module_segment` WHERE `status` = '1' ORDER BY segment_name DESC");
                                                        while ($zname = mysqli_fetch_object($srch_zone)) {
                                                            $selected = ($zname->segment_name == $_GET['zname'] ? ' selected' : '');
                                                            echo '<option value="' . $zname->segment_name . '" ' . $selected . '>' . $zname->segment_name . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Work Phone"><b>Select Purpose :</b></label>
                                                    <select name="prps" id="prps" class="form-control" onChange="load_data('', 0)">
                                                        <option value="">--- Select Purpose ---</option>
                                                        <?php
                                                        $srch_prps = mysqli_query($con, "SELECT * FROM `module_segment` WHERE `status` = '1' ORDER BY purpose DESC");
                                                        while ($prps = mysqli_fetch_object($srch_prps)) {
                                                            $selected = ($prps->purpose == $_GET['prps'] ? ' selected' : '');
                                                            echo '<option value="' . $prps->purpose . '" ' . $selected . '>' . $prps->purpose . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                <div class="form-group mb-1">
                                                    <label for="Work Phone"><b>Created By :</b></label>
                                                    <select name="cby" id="cby" class="form-control" onChange="load_data('', 0)">
                                                        <option value="">--- Select Name ---</option>
                                                        <?php
                                                        $srch_cby = mysqli_query($con, "SELECT x.*, y.id AS yid, y.fullname FROM module_zone x, mstr_emp y WHERE y.status ='1' AND x.created_by=y.id GROUP BY y.id asc");
                                                        while ($cby = mysqli_fetch_object($srch_cby)) {
                                                            $selected = ($cby->yid == $_GET['cby'] ? ' selected' : '');
                                                            echo '<option value="' . $cby->yid . '" ' . $selected . '>' . $cby->fullname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4 mt-2">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                        <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                echo "selected";
                                                                            } ?>>10</option>
                                                        <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                                echo "selected";
                                                                            } ?>>25</option>
                                                        <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                                echo "selected";
                                                                            } ?>>50</option>
                                                        <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                                echo "selected";
                                                                            } ?>>100</option>
                                                        <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                                echo "selected";
                                                                            } ?>>200</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 col-md-2 col-sm-2 col-xs-6 mt-2">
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
                                <div class="table-responsive" id="listing_reqtab">
                                    <table class="table table-striped table-bordered table-hover" id='pro_id'>
                                        <thead class="bg-dark">
                                            <tr style=" background-color:#ADD8E6;">
                                                <th th class="text-center" id="sl_no">SlNO</th>
                                                <th th class="text-center" id="segname">Segment Name</th>
                                                <th th class="text-center" id="purps">Purpose</th>
                                                <th th class="text-center" id="crtdon">Created On</th>
                                                <th th class="text-center" id="crtdby">Created BY</th>
                                                <th th class="text-center" >Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result1 = "SELECT * FROM `module_segment` WHERE `status` = '1' ";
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
<!-- /#page-wrapper -->
<?php require_once('../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        //GET ALL COLUMN NAMES
        let th = $('#pro_id th').map(function() {
            return $(this).text();
        }).get();
        var tab_link = window.location.href;
        var tab = tab_link.split('=')[1];
        if (tab == 'approve') {
            sessionStorage.setItem('current_status', 2);
        } else if (tab == 'pending') {
            sessionStorage.setItem('current_status', 0);
        } else if (tab == 'reject') {
            sessionStorage.setItem('current_status', 6);
        } else if (tab == 'recheck') {
            sessionStorage.setItem('current_status', 8);
        } else if (tab == 'hold') {
            sessionStorage.setItem('current_status', 4);
        } else {
            sessionStorage.setItem('current_status', 10);
        }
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


    function handleDateSelection() {
        var startDate = document.getElementById("date1").value;
        var endDate = document.getElementById("date2").value;
        load_data('', 0);
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();

        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "segment";
        // alert(cust_type);
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result1; ?>";

        // Search panel section..............
        var date1 = $('#date1').val();
        var date2 = $('#date2').val();
        var segment_name = $('#segment_name').val();
        var prps = $('#prps').val();
        var cby = $('#cby').val();
        var altbsurch = $('#altbsurch').val();
        if (date1 != '' && date2 != '') {
            query += "AND CAST(created_on AS date) BETWEEN '"+ date1 +"' AND '"+ date2 +"'"
        }
        if (segment_name != '') {
            query += " AND segment_name  ='" + segment_name + "'";
        }
        if (prps != '') {
            query += " AND purpose  ='" + prps + "'";
        }
        if (cby != '') {
            query += " AND created_by ='" + cby + "' ";
        }
        query += " ORDER BY id DESC";

        var ascsortfield, descsortfield, sortby, field = '';
        ascsortfield = $(".asc").attr('id');
        descsortfield = $(".desc").attr('id');

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        }
        //  if (field == 'sl_no') {
        //      query += " ORDER BY `id` ";
        //  }
        //  if (field == 'segname') {
        //      query += " ORDER BY `segment_name` ";
        //  }
        //  if (field == 'purps') {
        //      query += " ORDER BY `purpose`";
        //  }
        //  if (field == 'crtdon') {
        //      query += " ORDER BY `created_on`";
        //  }
        //  if (field == 'crtdby') {
        //      query += " ORDER BY `created_by`";
        //  }
        //  query += sortby;
        $.ajax({
            url: "get_segment_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                // console.log(obj)
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        });
    }

    function mstrsearch() {
        var count = $('.table').children('tbody').children('tr:first-child').children('td').length;
        var input, filter, table, tr, td, i;
        input = document.getElementById("altbsurch");
        var input_value = document.getElementById("altbsurch").value;
        filter = input.value.toLowerCase();
        if (input_value != '') {
            table = document.getElementById("pro_id");
            tr = table.getElementsByTagName("tr");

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

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data();
        // tabfunction();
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

    function downloadexcel() {
        var tabvalue = sessionStorage.getItem('current_status');
        var sessid = $('#session_id').val();
        var date1 = $('#date1').val();
        var date2 = $('#date2').val();
        var segment_name = $('#segment_name').val();
        var prps = $('#prps').val();
        var cby = $('#cby').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        allActivity("Download Excel"); 
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_module_approval/segment_excel.php?id=" + tabid + "&date1=" + date1 + "&date2=" + date2 + "&segment_name=" + segment_name + "&prps=" + prps + "&cby=" + cby  + "&sessid=" + sessid);
    }

   /* function downloadexcel_all() {
        var tabvalue = sessionStorage.getItem('current_status');
        var sessid = $('#session_id').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer_all_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&prmcontnm=" + prmcontnm + "&companynm=" + companynm + "&subtypenm=" + subtypenm + "&workph=" + workph + "&gsttreat=" + gsttreat + "&gstin=" + gstin + "&fullname=" + fullname + "&sessid=" + sessid);
    }*/
    $(document).ready(function() {
        $('#cby,#prps,#segment_name').select2();
    });
    
        // Activity Functions Added By Abhilash , 06-07-2026
      var module          = "Master Data";
      var sub_module      = "Module Approval";
      var sub_sub_module  = "Segment Creation";
      var sub_sub_module2 = "";
      var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
      var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
      var module_dtls     = "master_module_approval/segment_creation.php";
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
          success: function (response) {
            console.log('All Activity logged:', response);
          },
          error: function (xhr, status, error) {
            console.error('Error in All Activity AJAX request:', error);
          }
        });
      }
</script>