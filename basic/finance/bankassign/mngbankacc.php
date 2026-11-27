<?php 
require_once('../../auth.php'); 
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
require_once '../../new_header.php';
$session_id = $_SESSION['ERP_SESS_ID'];
?>
<title>Manage Bank Accounts : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<style type="text/css">
/*table sticky Deenabandhu*/
#pro_id thead {
    position: sticky;
    top: 50px;
    z-index: 999;
    background: #f9f9f9;
}

.table-responsive {
    overflow-x: unset;
}

@media (min-width: 320px) and (max-width: 767px) {
    #pro_id thead {
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
    }
}
/*table sticky End*/
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                           <a href="<?php echo SITE_URL; ?>/basic/finance/addbankacc.php" class="btn btn-primary btn-xs fw-bolder">ADD BANK ACCOUNT</a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Manage Bank Accounts</h5>
                            <marquee><p class="mb-0 text-danger">Bank Accounts Details</p></marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                           <div class="list_icon text-right mr-1"> 
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <?php if($session_id == 520){?>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/bank_import/mngledgerdetails.php" class="btn btn-primary btn-xs fw-bolder">GET LEDGER EXCEl</a>
                                <?php }?>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/bank_import/mngbankimportdetails.php" class="btn btn-primary btn-xs fw-bolder">GET IMPORT EXCEl</a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/bankassign/mngimprtstmnt.php" class="btn btn-primary btn-xs fw-bolder">Import Statements</a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/mngbankacc.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                     </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="hidden" name="session_id" id="session_id" value="<?php echo $session_id;?>">
                                                <select name="slctorg" class="form-control select2" id="slctorg"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Oraganisation</option>
                                                    <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation");
                                                    while ($fetchorg= mysqli_fetch_object($slctqry)) { ?>
                                                    <option value="<?php echo $fetchorg->id; ?>">
                                                        <?php echo $fetchorg->organisation; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="account_name" class="form-control select2" id="account_name"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Account Name</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT fb.accnm FROM fin_bankaccount as fb");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->accnm; ?>">
                                                        <?php echo $fetchemprs->accnm; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="account_no" class="form-control select2" id="account_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Account Number</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.accntnum FROM fin_bankaccount as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->accntnum; ?>">
                                                        <?php echo $fetchemprs->accntnum; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="acc_type" class="form-control select2" id="bank_nm"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Account Type</option>
                                                    <option value="1">Bank Account</option>
                                                    <option value="2">Working Capital</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                                            <div class="num_rows">
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    
                                                    <option value="10"
                                                        <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200
                                                    </option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6 ">
                                            <div class="pull-right">
                                                <a class="btn btn-bitbucket mr-2 pull-left"
                                                    onclick="window.location.reload();">
                                                    <i class="fa-duotone fa-arrows-rotate"></i>
                                                </a>
                                                <span class="pull-left table_filtericon"
                                                    style="width: fit-content; margin-left: auto; display: block; float:right;"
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
                                    <table class="table table-striped table-bordered" id='pro_id'>
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center" id="sl_no">Sl No.</th>
                                                <th>Account Name</th>
                                                <th>Account Number</th>
                                                <th>Bank & Branch</th>
                                                <th>Organisation</th>
                                                <th>Account Type</th>
                                                <th>Account Description</th>
                                                <th>Amount</th>
                                                <th>Running Amount</th>
                                                <th>Created By</th>
                                                <th>Created On</th>
                                            </tr>
                                        </thead>
                                        <?php
                                           // $result1 = "SELECT x.`id`,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, o.organisation FROM fin_fddtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnist WHERE x.status != '10'";
                                           $result1 = "SELECT x.*,y.organisation,y.id as orgid,z.fullname FROM fin_bankaccount x JOIN prj_organisation y ON y.id = x.orgid JOIN mstr_emp z ON x.created_by = z.id WHERE x.status = '1'";
                                            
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
//tooltip mouseover PDF / xsl
$(function() {
    $('[data-toggle="tooltip"]').tooltip()
});
$(document).ready(function() {

    var tab_link = window.location.href;
    var tab = tab_link.split('=')[1];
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
    var pgNm = "mngfd";
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo $result1;?>";
    // Search panel section..............
    var org = $('#slctorg').val();
    var accname = $('#account_name').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    if (org != '') {
        query += " AND x.`orgid`  ='" + org + "'";
    }
    if (accname != '') {
        query += " AND x.`accnm`  LIKE '" + accname + "'";
    }
    if (account_no != '') {
        query += " AND x.`accntnum`  ='" + account_no + "'";
    }
    if (bank_nm != '') {
        query += " AND x.`acc_type`  ='" + bank_nm + "'";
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
        sortby = " ORDER BY `x`.`id` DESC ";
    }
    if (field == 'org') {
        query += " ORDER BY `x`.`organisation`";
    }
    if (field == 'accname') {
        query += " ORDER BY `x`.`accnm`";
    }
    if (field == 'account_no') {
        query += " ORDER BY `x`.`account_no` ";
    }
    if (field == 'bank_nm') {
        query += " ORDER BY `x`.`bank_nm` ";
    }
    query += sortby;
    $.ajax({
        url: "get_table_data.php",
        method: "POST",
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start
        },
        beforeSend: function() {
            $('tbody').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            );
        },
        success: function(data) {
            var obj = jQuery.parseJSON(data);
            $('tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);
            
            // load date then update tableTable  
            //updateAllRunningBalances();
        }
    })
}

//======= Account id wise Running baance load
/*function updateAllRunningBalances() {
    $('.running_amt_cell').each(function() {
        var acc_id = $(this).data('id');
        var $span  = $('#running_amt_' + acc_id);

        // Loading spinner
        $span.html('<i class="fa fa-spinner fa-spin text-info"></i>');

        $.ajax({
            url: "update_running_balance.php",
            method: "POST",
            dataType: 'json', 
            data: { bankacc_id: acc_id },
            success: function(res) {
                if (res.status === 'success') {
                    $span.html('&#8377; ' + parseFloat(res.running_amount) .toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) );
                } else {
                    $span.html('<span style="color:red;">Failed</span>');
                }
            },
            error: function() {
                $span.html('<span style="color:red;">Error</span>');
            }
        });
    });
}*/   


function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
}
$(document).ready(function() {
    load_data();
    $('#pro_id th').addClass('sorting');
    
    $.ajax({
        url: "update_running_balance.php",
        method: "POST",
        beforeSend: function() {
            $('tbody').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            );
        },
        success: function(data) {
            load_data();  // Once balances are updated, load the table
        },
        error: function() {
            load_data(); // If update fails, still load the table
        }
    });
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
function downloadexcel(){
    var session_id = $('#session_id').val();
    var org = $('#slctorg').val();
    var accountname = $('#from_date').val();
    var accountnumber = $('#to_date').val();
    var accounttype = $('#emp_name').val();
    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/bankassign/mngbank_excel.php?id=" +
        "&session_id=" + session_id + "&accountname=" + accountname +
        "&accountnumber=" + accountnumber + "&accounttype=" + accounttype + "&org=" + org );
}

</script>
<script>
    // Success message
    <?php if(isset($_SESSION['msg'])): ?>
        swal({
            title: "Success",
            text: "<?php echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['msg']); ?> 
        });
    <?php endif; ?>

    // Error message
    <?php if(isset($_SESSION['existmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['existmsg']); ?>
        });
    <?php endif; ?>
</script>

