<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];

$_SESSION['user_ip'] = $user_ip;

?>


<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="table_style_newDesign.css">
<?php $ttype = $_GET['tab_t'];
// echo "<script>alert('$ttype');</script>";

?>
<title>JO Credit Limit : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php
                                if ($ttype == '') {
                                    $altb = 'active';
                                } else {
                                    $altb = '';
                                }
                                if ($ttype == 'mypen') {
                                    $mypen = 'active';
                                } else {
                                    $mypen = '';
                                }
                                if ($ttype == 'myreq') {
                                    $myreq = 'active';
                                } else {
                                    $myreq = '';
                                }
                                if ($ttype == 'appr') {
                                    $appr = 'active';
                                } else {
                                    $appr = '';
                                }
                                if ($ttype == 'rech') {
                                    $rech = 'active';
                                } else {
                                    $rech = '';
                                }

                                $all_list = mysqli_query($con, "SELECT COUNT(id) AS allcount FROM `prj_credit_lmt_vndr` WHERE `status` !='13' AND `credit_type`= 'Joborder'");
                                $resultsp1 = mysqli_fetch_object($all_list);

                                $my_request_list = mysqli_query($con, "SELECT COUNT(id) AS myreqcount FROM prj_credit_lmt_vndr WHERE  `credit_type`= 'Joborder' AND created_by='" . $sessionid . "' ");
                                $resultsp2 = mysqli_fetch_object($my_request_list);
                                $url = "finance/CreditLimit/vw_credit_limit_req.php";
                                $menuid = getMenuById($con, $url);

                                
                                $table              = 'prj_credit_lmt_vndr';  
                                $field              = 'status'; 
                                $field2             = 'stage'; 
                                $crt_empid          = 'created_by';  
                                $historytable       = 'prj_credit_lmt_vndr_approve';  
                                $typefield          = 'credit_type';
                                $typevalue          = 'Joborder';                                      
                                $sub_prjvar         = '';                                  
                                $dtlsrefidcol       = "prjm_id";                             
                                $dtlsstatuscol      = "status";                                  
                                $dtlsapprovercol    = "approve_by";                               
                                $tblid              = 'id';
                                $amntfield          = "gst_amount";
                                $stageColNmHistory  = "stage";                               
                                $orgColmnNme        = "";                           
    
                                // Keep the custom count logic intact
                                $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgColmnNme);
                                $pendingcaount = ($ld[0] == '') ? 0 : $ld[0];
                            
                            
                                $recheck_list = mysqli_query($con, "SELECT COUNT(id) AS rechk FROM prj_credit_lmt_vndr WHERE status='6' AND `credit_type`= 'Joborder' ");
                                $resultsp = mysqli_fetch_object($recheck_list);
                                ?>

                                <li class="<?php echo $altb; ?>"><a href=" vw_credit_limit_req.php">All <span class="badge badge-pill badge-primary   "> <?php echo $resultsp1->allcount; ?></span> </a></li>
                                <li class="<?php echo $mypen; ?>"><a href="vw_credit_limit_req.php?tab_t=mypen">My Pending <span class="badge badge-pill badge-primary"><?php echo $pendingcaount ?></span></a></li>
                                <li class="<?php echo $myreq; ?>"><a href="vw_credit_limit_req.php?tab_t=myreq">My Request <span class="badge badge-pill badge-primary   "> <?php echo $resultsp2->myreqcount; ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Job Order Credit Limit List</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right " style="padding: 5px 0 0 0 ;">
                            <div class="list_icon text-right mr-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                <!-- <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a> -->
                                <a href="credit_limit_req.php" class="btn btn-danger btn-xs fw-bolder ">JO Credit Limit</a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id=" lcentrylist.php">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="form-group">
                                                            <input type="date" name="fdate" class="form-control" id="fdate" value="" oninput="handleDateSelection()">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="form-group">
                                                            <input type="date" name="edate" class="form-control" id="todate" value=""  oninput="handleDateSelection()">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="vend_name" id="vend_name" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Vendor Name</option>
                                                            <?php
                                                            $fetchdept = mysqli_query($con, "SELECT id,vendor_name FROM `prj_vendor` ORDER BY `vendor_name` ASC ");

                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {

                                                                $vendor_name =  $fetchdeptrs->vendor_name;
                                                                $id =  $fetchdeptrs->id;


                                                            ?>
                                                                <option value="<?php echo $id; ?>"><?php echo $vendor_name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="jo_no" id="jo_no" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Job Order Number</option>
                                                            <?php
                                                            $fetchdept = mysqli_query($con, "SELECT a.jon,a.id FROM `prj_joborder_req`a WHERE a.second_stage_approve='1' ORDER BY a.id DESC ");
                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                $jon =  $fetchdeptrs->jon;
                                                                $id =  $fetchdeptrs->id;
                                                            ?>
                                                                <option value="<?php echo $jon; ?>"><?php echo $jon; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="inv_amnt" id="inv_amnt" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Credit Amount</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT gst_amount FROM `prj_credit_lmt_vndr` ORDER BY `gst_amount` DESC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->gst_amount; ?>"> &#8377 <?php echo $fetchemprs->gst_amount; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="cerp" id="cerp" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Credit Percentage</option>
                                                            <?php
                                                            $fetchdept = mysqli_query($con, "SELECT DISTINCT vendor_credit_prcnt as percentage FROM `prj_credit_lmt_vndr` ORDER BY percentage ASC ");
                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                $percentage =  $fetchdeptrs->percentage;
                                                            ?>
                                                                <option value="<?php echo $percentage; ?>"><?php echo $percentage; ?> &#37 </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="crBY" id="crBY" class="form-control select2" onChange="load_data('', 0,'')">
                                                            <option value="">Created By</option>

                                                            <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT id,fullname FROM `mstr_emp` ORDER BY `fullname` ASC ");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"> <?php echo $fetchemprs->fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="status" id="status" class="form-control select2" <?php if (isset($_GET['tab_type'])) {
                                                                                                                            echo 'disabled';
                                                                                                                        } ?> onChange="load_data('', 0,'')">
                                                            <option value="">Approval Status</option>
                                                            <option value="2" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'pending') {
                                                                                    echo 'selected';
                                                                                } ?>> Pending</option>
                                                            <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                                    echo 'selected';
                                                                                } ?>>Approved</option>
                                                            <option value="3" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'recheck') {
                                                                                    echo 'selected';
                                                                                } ?>>Recheck</option>
                                                            <option value="6" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'cancel') {
                                                                                    echo 'selected';
                                                                                } ?>>Cancel</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0,'')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div> -->

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                        <div class="text-center">
                                                            <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                        <div class="mr-3">
                                                            <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-5 ">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','')">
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

                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive" style="max-height: 589px; margin-bottom: 6px;">
                                    <table class="table table-striped table-bordered table-hover w-100" id="LCsEntlst" style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="text-center" id="id">Sl.no</th>
                                                <th class="text-center" id="vanme">Vendor Name</th>
                                                <th class="text-center" id="jono">JO No</th>
                                                <th class="text-center" id="jov">Job Order Value</th>
                                                <th class="text-center" id="cper">Credit %</th>
                                                <th class="text-center" id="camount">Credit Amount</th>
                                                <th class="text-center" id="crby">Created By</th>
                                                <th class="text-center" id="cron">Created On</th>
                                                <th class="text-center" id="expdt">CR. Limit Expiry Date</th>
                                                <th class="text-center" id="sts">Status</th>
                                                <th class="text-center" id="stg">Status Details</th>
                                                <!--dynamic th Start 22-09-2026-->
                                                 <?php 
                                                 if ($ttype != 'mypen') {
                                                    $histrytable = "prj_credit_lmt_vndr_approve";
                                                    $history_stage = "stage";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                 }
                                                 ?>
                                                 <!--dynamic th End 22-09-2026-->
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php


                                            if ($ttype == '') {

                                                $query = "SELECT x.*,y.vendor_name,z.fullname FROM `prj_credit_lmt_vndr` x LEFT JOIN `prj_vendor` y ON(x.vndr_id = y.id) LEFT JOIN mstr_emp z ON (x.created_by = z.id) WHERE  x.`credit_type`='Joborder' ";
                                            }

                                            if ($ttype == 'mypen') {
                                                $query = "SELECT x.*,y.vendor_name,z.fullname FROM `prj_credit_lmt_vndr` x LEFT JOIN `prj_vendor` y ON(x.vndr_id = y.id) LEFT JOIN mstr_emp z ON (x.created_by = z.id) WHERE  x.`credit_type`='Joborder' AND x.`status`  IN (0,2)  ";
                                            }

                                            if ($ttype == 'myreq') {
                                                $query = " SELECT x.*,y.vendor_name,z.fullname FROM `prj_credit_lmt_vndr` x LEFT JOIN `prj_vendor` y ON(x.vndr_id = y.id) LEFT JOIN mstr_emp z ON (x.created_by = z.id) WHERE  x.`credit_type`='Joborder' AND x.`created_by` = $sessionid  ";
                                            }
                                            ?>
                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="table_rows"></div>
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
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {

        let th = $('#LCsEntlst th').map(function() {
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
                    $('#LCsEntlst td, #LCsEntlst th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#LCsEntlst td, #LCsEntlst th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#LCsEntlst td, #LCsEntlst th').toggle(status);
            } else {
                $('#LCsEntlst td:nth-child(' + (th.indexOf(value) + 1) + '), #LCsEntlst th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(document).on('click', function(e) {
        $(".table_column_filter").removeClass("open");
    });
</script>


<script>
    var dk = "<?php echo $_GET['tab_t'] ?>";
    if (dk ==''){dk = 'all';}
    
    function srclear() {
        $("#fdate, #todate, #altbsurch").val("");
   

        $("#inv_amnt, #vend_name, #crBY,#jo_no,#status,#cerp")
            .prop("selectedIndex", 0).trigger("change");

        if (shouldTriggerChange) {
            load_data('', 0, '');
        }

    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '');
    }

    function load_data(current, start, caltype) {
        var query = "<?php echo $query; ?>";
        var limit = $('#maxRows').val();

        var fdate = $("#fdate").val();
        var todate = $("#todate").val();
        var vend_name = $("#vend_name").val();
        var jo_no = $("#jo_no").val();
        var inv_amnt = $("#inv_amnt").val();
        var cerp = $("#cerp").val();
        var crBY = $("#crBY").val();
        var status = $("#status").val();

        if (start === "") {
            start = "<?php echo $_SESSION['pgNum']; ?>";
        }

        if (fdate !== '' && todate !== '') {
            query += " AND (x.`todt_Expdt` BETWEEN '" + fdate + "' AND '" + todate + "')";
        } else if (fdate !== '') {
            query += " AND x.`todt_Expdt` = '" + fdate + "'";
        } else if (todate !== '') {
            query += " AND x.`todt_Expdt` = '" + todate + "'";
        }
        if (vend_name != '') {
            query += " AND x.`vndr_id` = '" + vend_name + "'";
        }
        if (jo_no != '') {
            query += " AND x.`jo_no` = " + jo_no + "";
        }
        if (inv_amnt != '') {
            query += " AND x.`gst_amount` = " + inv_amnt + "";
        }
        if (cerp != '') {
            query += " AND x.`vendor_credit_prcnt` = " + cerp + "";
        }
        if (crBY != '') {
            query += " AND x.`created_by` = " + crBY + "";
        }

        if (status != '' ) {
            if (status == 2) {
                query += " AND (x.`status` = '0' OR x.`status` = '2')";
            } else {
                query += " AND x.`status` = '" + status + "'";
            }
        }
        // if (altbsurch != "") {
        //     query += " AND ( a.`invno` LIKE '%" + altbsurch + "%' OR a.`totalamount` LIKE '%" + altbsurch + "%' OR b.`vendor_name` LIKE '%" + altbsurch + "%' OR c.pname LIKE '%" + altbsurch + "%' OR d.jon LIKE '%" + altbsurch + "%' OR a.`userdt` LIKE '%" + altbsurch + "%')"
        // }

        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby, field = '';

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC ";
        }
        if (field == 'id') {
            query += " ORDER BY x.`id`  ";
        } else if (field == 'vanme') {
            query += " ORDER BY `y`.`vendor_name` ";
        } else if (field == 'jono') {
            query += " ORDER BY `x`.`jo_no`   ";
        } else if (field == 'jov') {
            query += " ORDER BY `x`.`job_value`   ";
        } else if (field == 'cper') {
            query += " ORDER BY `x`.`vendor_credit_prcnt` ";
        } else if (field == 'camount') {
            query += " ORDER BY `x`.`gst_amount` ";
        } else if (field == 'crby') {
            query += " ORDER BY `z`.`fullname` ";
        } else if (field == 'cron') {
            query += "  ORDER BY `x`.`created_on` ";
        } else if (field == 'expdt') {
            query += " ORDER BY `x`.`todt_Expdt` ";
        } else if (field == 'sts') {
            query += " ORDER BY `x`.`status` ";
        } else if (field == 'stg') {
            query += " ORDER BY `x`.`stage` ";
        }


        query += sortby;
         //alert(query);
        if (caltype == '99' || caltype == '999') {
            var form = document.createElement('form');
            form.action = 'LCAssigntblExcelAjax.php';
            form.method = 'POST';
            form.target = '_blank';

            var queryInput = document.createElement('input');
            queryInput.type = 'hidden';
            queryInput.name = 'query';
            queryInput.value = query;
            var queryInput2 = document.createElement('input');
            queryInput2.type = 'hidden';
            queryInput2.name = 'type';
            queryInput2.value = caltype;
            form.appendChild(queryInput);
            form.appendChild(queryInput2);

            document.body.appendChild(form);

            form.submit();

        } else {
            $.ajax({
                url: "AjaxJOCrlimitList.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#table_rows').html(obj['pgHtml']);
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
        // alert('dkd');
        load_data();
        $('#LCsEntlst th').addClass('sorting');
        $("#entrybtn").click(function() {
            window.location.href = '../voucher_entrys.php';
        })
    });
    $('#LCsEntlst th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#LCsEntlst th').removeClass('desc');
            $('#LCsEntlst th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#LCsEntlst th').removeClass('desc');
            $('#LCsEntlst th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>