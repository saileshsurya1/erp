<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible 
?>
<?php require_once('../../config.php');
require_once '../../new_header.php';
include('payfunction.php');
error_reporting(0);
global $con;
?>
<title>Arrear Payment</title>

<style>
    .redcls {
        color: blue;
        font-weight: 800px;
    }

    .wrap-text {
        word-wrap: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 150px;
        /* Adjust as needed */
    }
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Arrear Pending Payment</h5>
                            <marquee>
                                <p class="mb-0 text-danger">Arrear Pending Payment</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <input name="requestfor" value="<?php echo $requestfor ?? ''; ?>" id="requestfor" type="hidden">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Organisation</option>
                                                            <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <!-- <label for="pname">Assigned To</label> -->
                                                        <select name="dept" class="form-control select2" id="dept" onChange="load_data('', 0)">
                                                            <option value="">Select Department</option>
                                                            <?php $qrydept = mysqli_query($con, "SELECT id,`dept_name` FROM `hr_department` WHERE `status`='1'");
                                                            while ($fetchdept = mysqli_fetch_object($qrydept)) { ?>
                                                                <option value="<?php echo $fetchdept->id; ?>"><?php echo $fetchdept->dept_name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="location" id="location" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Location</option>
                                                            <?php $qrylocation = mysqli_query($con, "SELECT id,lname FROM `hr_location` WHERE `status` = '1'");
                                                            while ($fetchqrylocation = mysqli_fetch_object($qrylocation)) { ?>
                                                                <option value="<?php echo $fetchqrylocation->id; ?>"><?php echo $fetchqrylocation->lname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onChange="load_data('', 0)">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6">
                                                    <div class="num_rows mb-1">
                                                        <!-- <a href="./finance/bank_payment/manual_pending.php?requestfor=Supplier" class="btn" onClick="history.go(0);">Refresh</a> -->
                                                        <a href="payment_pending_arrear.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Date</th>
                                                <th class="text-center sorting">From Month</th>
                                                <th class="text-center sorting">To Month</th>
                                                <th class="text-center sorting">Organization</th>
                                                <th class="text-center sorting">Location</th>
                                                <th class="text-center sorting">Department</th>
                                                <th class="text-center sorting">No. Of Employee</th>
                                                <th class="text-center sorting">NET</th>
                                                <th class="text-center sorting">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT * FROM `hr_employee_salary_arrear_processing` WHERE f_appr = '3' AND `status` = '1' AND MONTH(created_on) = MONTH(CURRENT_DATE) AND YEAR(created_on) = YEAR(CURRENT_DATE)"
                                            // $query = "SELECT * FROM `hr_employee_salary_arrear_processing` WHERE f_appr = '3' AND `status` = '1'  AND MONTH(created_on) = 10 AND YEAR(created_on) = 2025"
                                            ?>
                                        </tbody>
                                    </table>
                                    <!-- <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12"> -->
                                    <div id="rows_count"></div>
                                </div>
                                <!-- <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                                    <div class='pagination-container'>
                                        <nav>
                                            <ul class="pagination">
                                            </ul>
                                            <ul class="pagination1"></ul>
                                        </nav>
                                    </div>
                                </div> -->
                                <!-- </div> -->
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
</div>
<!-- /#wrapper -->
<script type="text/javascript">
    $(document).ready(function() {
        $('#listing_tableID th').addClass('sorting');
        load_data();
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

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var pgNm = "Arrearpendinglist";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $query; ?>";
        var org_name = $('#org_name').val();
        var dept = $('#dept').val();
        var location = $('#location').val();
        if (org_name != '') {
            query += " AND  org_nm = '" + org_name + "'";
        }
        if (dept != '') {
            query += " AND  dept_id = '" + dept + "'";
        }
        if (location != '') {
            query += " AND  loc_id = '" + location + "'";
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
            sortby = " ORDER BY id ASC";
        }
        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_arrear_pending.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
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

    function downloadexcel_all() {
        var pgNm = "Arrearpendinglist";
        var query = "<?php echo $query; ?>";
        var org_name = $('#org_name').val();
        var dept = $('#dept').val();
        var location = $('#location').val();
        if (org_name != '') {
            query += " AND  org_nm = '" + org_name + "'";
        }
        if (dept != '') {
            query += " AND  dept_id = '" + dept + "'";
        }
        if (location != '') {
            query += " AND  loc_id = '" + location + "'";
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
            sortby = " ORDER BY id ASC";
        }
        query += sortby;
        $.ajax({
            url: "arrear_pending_download.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'arrear_pending.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }
</script>
<!-- script to disable right click -->
<script>
    // document.addEventListener("contextmenu", function(event) {
    //     event.preventDefault();
    // });
</script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        const tables = document.querySelectorAll(
            "#listing_tableID, #listing_vendor, #listing_transport, #listing_rent, #listing_operator, #listing_others"
        );

        tables.forEach((table) => {
            const thead = table.querySelector("thead");

            if (thead) {
                const tableContainer = table.closest(".table-responsive");

                tableContainer.addEventListener("scroll", function() {
                    let scrollTop = tableContainer.scrollTop;
                    thead.style.position = "sticky";
                    thead.style.top = "0"; // Stick to the top of the container
                    thead.style.zIndex = "999";
                    thead.style.background = "#f9f9f9"; // Ensure visibility
                });
            }
        });
    });

    function addToUrl(requestfor) {
        let url = new URL(window.location.href);
        url.searchParams.set('requestfor', requestfor);
        window.location.href = url.toString(); // Reloads the page with updated URL
    }
</script>