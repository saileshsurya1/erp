<?php
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once('../dbFun.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: VendorAnomalyScore Entry List. 
# About Page: This page is used for Detect proxy payment and transction.
# Creation By: Sreedhar Panigrahi
# Creation Date: 29-08-2024
# Modification By: Sreedhar Panigrahi
# Modification Date:  
# Linked Page(s): Ajax_Vndpayment_proxList.php
# Database Tables: 
//======================================================================================

$db = new Dbfun($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
$curentDate = date('Y-m-d');
?>
<?php $ttype = $_GET['tab_type']; ?>
<title>Vendor Payment Lifecycle Management : Suryam Group</title>
<link rel="stylesheet" href="table_style_newDesign.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    #DRrEntList thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #DRrEntList thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs ">
                                <?php if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                                    $atv = 'active';
                                } else {
                                    $atv = "";
                                }

                                $allcount = $db->noofRecordcheck('vendor_name', 'prj_vendor', "status='1'", '');
                                if ($allcount == '') $allcount = 0;

                                ?>
                                <li class="<?php echo $atv; ?>"><a href="VendorAnomalyScore.php">All <span class="badge badge-pill badge-primary   "> <?php echo $allcount; ?></span></a></li>



                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-2">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Vendor Payment Lifecycle Management</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                <!-- <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="ProjectCrLimitForm.php" class="btn btn-danger btn-xs fw-bolder">Add Limit</a> -->
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">

                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 p-0">
                                                <div class="forim-group mb-1">
                                                    <select name="vendor_name" id="vendor_name" class="form-control select2" onChange="load_data('', 0,'1')">
                                                        <option value="">Vendor Name</option>

                                                        <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id, vendor_name FROM `prj_vendor` ORDER BY `vendor_name` DESC ");
                                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                            $vendor_name = $fetchemprs->vendor_name;
                                                            $id = $fetchemprs->id;

                                                        ?>
                                                            <option value="<?php echo $id; ?>"> <?php echo $vendor_name; ?> </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                                <div class="input-group num_rows ml-1">
                                                    <!-- Input Group Addon with fa-list icon -->
                                                    <span class="input-group-addon"><i class="fa-solid fa-list"></i></span>
                                                    <select class="form-control" name="state" id="maxRows" style="width: 47px;padding: 1px;" onchange="load_data('1','0','1')">
                                                        <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                echo "selected";
                                                                            } ?>>10</option>
                                                        <option value="20" <?php if ($_SESSION['maxRow'] == '20') {
                                                                                echo "selected";
                                                                            } ?>>20</option>
                                                        <option value="30" <?php if ($_SESSION['maxRow'] == '30') {
                                                                                echo "selected";
                                                                            } ?>>30</option>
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
                                            <div class="col-lg-1 col-md-1 col-sm-4 col-xs-12">
                                                <div class="input-group">
                                                    <a class="btn btn-bitbucket mr-2" onclick="srclear()"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                            </div>


                                        </form>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="DRrEntList">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                <th id="v_name" class="text-center fw-bold">Vendor Name</th>
                                                <th id="pay_reqPng" class="text-center fw-bold">Pending Payment Request</th>
                                                <th id="pay_req" class="text-center fw-bold">Approved Payment Request</th>
                                                <th id="pay_assign" class="text-center fw-bold">Pending Payment Assign </th>
                                                <th id="pay_assign" class="text-center fw-bold">Approved Payment Assign </th>
                                                <th id="df" class="text-center fw-bold">Details</th>
                                               
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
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
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        let th = $('#DRrEntList th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#DRrEntList td, #DRrEntList th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#DRrEntList td, #DRrEntList th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#DRrEntList td, #DRrEntList th').toggle(status);
            } else {
                $('#DRrEntList td:nth-child(' + (th.indexOf(value) + 1) + '), #DRrEntList th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>


<script>
    function srclear() {
        $("#vendor_name").prop("selectedIndex", 0).trigger("change");
    }

    function load_data(current, start, typeS) {
        var caltype = typeS;
        var limit = $('#maxRows').val();

        var query = "SELECT x.id ,x.vendor_name FROM `prj_vendor` x WHERE x.status ='1'  ";
        var dk = '';
        dk = 'all'
        var vendor_name = $("#vendor_name").val();
        if (vendor_name != '') {
            query += " AND x.`id` = '" + vendor_name + "'";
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
            sortby = " ORDER BY x.`vendor_name` ASC ";
        }
        if (field == 'v_name') {
            query += " ORDER BY `x`.`vendor_name` ";
        }

    
        query += sortby;


        if (caltype == '99' || caltype == '999') { // 99 listting column excel  // 999 = all excel type

        } else {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/PayLifyCycle/Ajax_Vndpayment_proxList.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="path/to/logo.png" /></svg></div>');
                },
                success: function(data) {
                    try {
                        var obj = jQuery.parseJSON(data);
                        if (obj.error) {
                            console.error('Error: ' + obj.error);
                            alert('Error: ' + obj.error);
                        } else {
                            $('tbody').html(obj['tbl']);
                            $('#rows_count').html(obj['pgHtml']);
                        }
                    } catch (e) {
                        console.error('Invalid JSON: ' + data);
                        alert('Error: Invalid server response. Please try again later.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + status + ' - ' + error);
                    alert('AJAX Error: ' + status + ' - ' + error);
                }
            });

        }

    }


    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $(document).ready(function() {
        load_data(1, '', '');
        $('#maxRows').change(function() {
            load_data('1', '', '1');
        });

    });

</script>