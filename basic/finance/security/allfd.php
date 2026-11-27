<?php 
require_once('../../auth.php'); 
require_once('../../config.php');
//include('mng_loc_count_fuction.php'); 
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
require_once '../../new_header.php';
?>
<title>ALL FD : Suryam Group</title>
<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_fddtls";
$histrytable = "fin_fd_enquiry_msgs";
$status = "status";
$stage = "stage_no";
$created_by = "created_by";
$url = "finance/security/allfd.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by, $histrytable,'','');

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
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
                    <div class="clearfix p-1 panel-heading">
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type']?>">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12 p-0">
                            <?php 
                              $mycount = mysqli_query($con, "SELECT `id` FROM `fin_fddtls` WHERE `created_by` = '$sessionid'");
                              $cnt_my = mysqli_num_rows($mycount);

                              $allcount = mysqli_query($con, "SELECT `id` FROM `fin_fddtls`");
                              $count_rows = mysqli_num_rows($allcount);

                              $fd_apprv = mysqli_query($con, "SELECT `id` FROM `fin_fddtls` WHERE  `status`='1' AND  `created_by`= '" . $sessionid . " ' ");
                              $cntaprv = mysqli_num_rows($fd_apprv);

                              $fd_rechk = mysqli_query($con, "SELECT `id` FROM `fin_fddtls` WHERE `created_by`='" . $_SESSION['ERP_SESS_ID'] . "' AND `status`='3' ") ; 
                              $cntrchk = mysqli_num_rows($fd_rechk);

                              $fd_cancel = mysqli_query($con, "SELECT `id` FROM `fin_fddtls` WHERE (`status`='6' OR `status`='5' OR `status`='9')  AND  `created_by`= '" . $sessionid . " ' ");
                              $cnt_cancel = mysqli_num_rows($fd_cancel);

                              $fdhold = mysqli_query($con, "SELECT x.id as fdid, h.fd_id as foreingid, h.check_status, h.created_by as hc_by FROM fin_fddtls as x INNER JOIN fin_fd_enquiry_msgs as h ON x.id = h.fd_id WHERE h.check_status = '4' AND x.status= '4' AND h.created_by ='" . $sessionid . " '");
                              $fdhold_count = mysqli_num_rows($fdhold);

                            ?>
                            <ul class="nav nav-tabs" id="menu">
                                <li class="active" id="menu_all"><a href="allfd.php?pg_type=all"
                                        onclick="tabfunction('11')" class="btn btn-md">All FD <span
                                            class="badge"><?php if($count_rows != 0) { echo $count_rows; } ?></span></a>
                                </li>
                                <li class="" id="menu_my"><a href="allfd.php?pg_type=my"
                                        onclick="tabfunction('my')" class="btn btn-md">My FD <span
                                            class="badge"><?php if($cnt_my != 0) { echo $cnt_my; } ?></span></a>
                                </li>
                                <li class="" id="menu_pending"><a href="allfd.php?pg_type=pending"
                                        onclick="tabfunction('0')" class="btn btn-md ">Pending FD <span
                                            class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class="" id="menu_apprv"><a href="allfd.php?pg_type=approve"
                                        onclick="tabfunction('1')" class="btn btn-md">Approved <span
                                            class="badge"><?php if($cntaprv != 0) { echo $cntaprv; } ?></span></a></li>
                                <li class="" id="menu_cancel"><a href="allfd.php?pg_type=cancel"
                                        onclick="tabfunction('6')" class="btn btn-md ">Reject <span
                                            class="badge"><?php if($cnt_cancel != 0) { echo $cnt_cancel; } ?></span></a>
                                </li>
                                <li class="" id="menu_recheck"><a href="allfd.php?pg_type=recheck"
                                        onclick="tabfunction('3')" class="btn btn-md">Recheck <span
                                            class="badge"><?php if($cntrchk != 0) { echo $cntrchk; } ?></span></a></li>
                                <li class="" id="menu_hold"><a href="allfd.php?pg_type=hold" onclick="tabfunction('4')"
                                        class="btn btn-md">Hold <span
                                            class="badge"><?php if($fdhold_count != 0) { echo $fdhold_count; } ?></a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <h4 class="fw-bolder text-center">FD Processing</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Fixed Deposit Processing & Management</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <input type="hidden" id="current_status" name="current_status" value="">
                                <input type="hidden" name="session_id" id="session_id"
                                    value=<?php echo $_SESSION['ERP_SESS_ID'];?>>
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download PDF Report"><i
                                        class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #ea5455;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="<?php echo SITE_URL; ?>/basic/finance/security/addfd.php"
                                    class="btn btn-primary btn-xs fw-bolder">ADD FD</a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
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
                                                <input type="date" name="from_date" id="from_date" class="form-control"
                                                    placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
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
                                                <select name="fd_no" class="form-control select2" id="fd_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select FD No</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.fd_no FROM fin_fddtls as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->fd_no; ?>">
                                                        <?php echo $fetchemprs->fd_no; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="account_no" class="form-control select2" id="account_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Account No</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.accntno FROM fin_fddtls as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->accntno; ?>">
                                                        <?php echo $fetchemprs->accntno; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="bank_nm" class="form-control select2" id="bank_nm"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Bank Name</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT f.fd_banknm FROM fin_fddtls as f");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->fd_banknm; ?>">
                                                        <?php echo $fetchemprs->fd_banknm; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="assignby" class="form-control select2" id="emp_name"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Select Raised By</option>
                                                    <?php $fetchemp = mysqli_query($con, "SELECT m.id, m.fullname FROM  mstr_emp as m ");
                                                    while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                    <option value="<?php echo $fetchemprs->id; ?>">
                                                        <?php echo $fetchemprs->fullname; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <?php
                                        $tttype = $_GET['pg_type'] ;?>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <select name="status" class="form-control select2" id="status"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Status</option>
                                                    <option value="0">Pending</option>
                                                    <option value="1">Approved</option>
                                                    <option value="4">Hold</option>
                                                    <option value="3">Recheck</option>
                                                    <option value="6">Reject</option>
                                                    <option value="5">Encashed</option>
                                                    <option value="9">Cancel</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                      onkeyup="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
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

                                        <div class="col-lg-4 col-md-6 col-sm-2 col-xs-6 ">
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
                                                <th id="organisation" class="text-center">Organisation</th>
                                                <th class="text-center" id="fd_date">FD Date</th>
                                                <th class="text-center" id="fd_no">FD No</th>
                                                <th class="text-center" id="fd_no">Unique FD No</th>
                                                <th class="text-center" id="fd_amt">FD Amount</th>
                                                <th class="text-center" id="fd_accntno">Bank Ac</th>
                                                <th class="text-center" id="fd_banknm">Bank Name</th>
                                                <th class="text-center" id="fd_exp">Exp Date</th>
                                                <th class="text-center" id="fd_lien">Lien</th>
                                                <th class="text-center" id="fd_rby">Raised By</th>
                                                <th class="text-center" id="status">Status</th>
                                                <th class="text-center" id="status">Approved Status</th>
                                                                                                 <!---------------rani 22-09-2026--->
                                                <?php 
                                                    $histrytable = "fin_fd_enquiry_msgs";
                                                    $stagenocol = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                                ?>
                                                <!---------------rani 22-09-2026--->
                                                <th class="text-center">Operations</th>
                                            </tr>
                                        </thead>
                                        <?php
                                            if($_GET['pg_type'] == 'my') {
                                                $result1 = "SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname , o.organisation FROM `fin_fddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnist WHERE x.`created_by`= '" . $sessionid . "'";
                                            } else if($_GET['pg_type'] == 'approve') {
                                                $result1 = "SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname , o.organisation FROM `fin_fddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnist  WHERE x.`status` = '1' AND x.`created_by`= '" . $sessionid . "'";
                                            } else if($_GET['pg_type'] == 'pending'){
                                                $result1 = "SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname , o.organisation FROM `fin_fddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnist WHERE (x.`status` = '0' OR x.`status` = '2') ";
                                            }else if($_GET['pg_type'] == 'cancel'){
                                                $result1 = "SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname , o.organisation FROM `fin_fddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnist WHERE (x.`status` = '6' OR x.`status` = '5' OR x.`status` = '9') AND x.`created_by`= '" . $sessionid . "' ";
                                            }else if($_GET['pg_type'] == 'recheck'){
                                                $result1 ="SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname , o.organisation FROM `fin_fddtls` x INNER JOIN `mstr_emp` m ON x.`created_by` = m.`id` INNER JOIN prj_organisation o ON o.id = x.orgnist  WHERE x.`status` = '3'  AND x.`created_by`= '" . $sessionid . "' ";
                                            }else if($_GET['pg_type'] == 'hold'){
                                                $result1 = "SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, h.fd_id, h.check_status, h.created_by as hc_by , o.organisation FROM fin_fddtls as x INNER JOIN fin_fd_enquiry_msgs as h ON x.id = h.fd_id INNER JOIN mstr_emp as m on m.id = x.created_by INNER JOIN mstr_emp as emp on emp.id = h.created_by INNER JOIN prj_organisation o ON o.id = x.orgnist WHERE h.check_status = '4' AND x.status= '4' AND h.created_by ='" . $sessionid . "'";
                                            }
                                            else {
                                                $result1 = "SELECT x.`id`,x.unique_fd_id,x.`orgnist`,x.`accntno`,x.`bank_ifsc`,x.`fd_banknm`,x.`ciforcrn_no`,x.`fd_no`,x.`fd_amt`,x.`remaingfd_amt`,x.`fd_date`,x.`fdexpr_date`,x.`fd_days`,x.`instcrdfq`,x.`fb_rateint`,x.`matr_amt`,x.`autornw_fd`,x.`fd_lien`,x.`fd_attch`,x.`created_by`,x.`status`,x.`stage_no`, m.fullname, o.organisation FROM fin_fddtls x INNER JOIN mstr_emp m ON x.created_by = m.id INNER JOIN prj_organisation o ON o.id = x.orgnist WHERE x.status != '11'";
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
//tooltip mouseover PDF / xsl
$(function() {
    $('[data-toggle="tooltip"]').tooltip()
});
$(document).ready(function() {

    var tab_link = window.location.href;
    var tab = tab_link.split('=')[1];
    if (tab == 'my') {
        $('#menu_my').addClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_apprv').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');
        sessionStorage.setItem('current_status', 'my');

    } else if (tab == 'approve') {
        $('#menu_apprv').addClass('active');
        $('#menu_my').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');
        sessionStorage.setItem('current_status', 1);

    } else if (tab == 'pending') {
        sessionStorage.setItem('current_status', 0);
        $('#menu_apprv').removeClass('active');
        $('#menu_my').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').addClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'cancel') {
        sessionStorage.setItem('current_status', 6);
        $('#menu_apprv').removeClass('active');
        $('#menu_my').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').addClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'recheck') {
        sessionStorage.setItem('current_status', 3);
        $('#menu_apprv').removeClass('active');
        $('#menu_my').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').addClass('active');
        $('#menu_hold').removeClass('active');

    } else if (tab == 'hold') {
        sessionStorage.setItem('current_status', 4);
        $('#menu_apprv').removeClass('active');
        $('#menu_my').removeClass('active');
        $('#menu_all').removeClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').addClass('active');
    } else {
        sessionStorage.setItem('current_status', 11);
        $('#menu_apprv').removeClass('active');
        $('#menu_my').removeClass('active');
        $('#menu_all').addClass('active');
        $('#menu_pending').removeClass('active');
        $('#menu_cancel').removeClass('active');
        $('#menu_recheck').removeClass('active');
        $('#menu_hold').removeClass('active');

    }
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
    var pg_type = $('#pg_type').val();
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo $result1;?>";

    // Search panel section..............
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var status = $('#status').val();
    var org = $('#slctorg').val();
    var altbsurch = $('#altbsurch').val();
    var pcount = "<?php echo $pcount;?>";


    if (fdt != '' && tdt != '') {
        query += " AND CAST(x.`fd_date` AS DATE) >= '" + fdt + "' AND CAST(x.`fdexpr_date` AS DATE) <= '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND x.`fd_date` = '" + fdt + "'";
    } else if (tdt != '') {
        query += " AND x.`fdexpr_date` = '" + tdt + "'";
    }
    if (emp_name != '') {
        query += " AND x.`created_by` = '" + emp_name + "'";
    }
    if (fd_no != '') {
        query += " AND x.`fd_no` ='" + fd_no + "' ";
    }
    if (account_no != '') {
        query += " AND x.`accntno`  ='" + account_no + "'";
    }
    if (bank_nm != '') {
        query += " AND x.`fd_banknm`  ='" + bank_nm + "'";
    }
    if (org != '') {
        query += " AND o.`id`  ='" + org + "'";
    }
    if (status != '') {
        if (status == '0') {
            query += " AND (x.`status` ='" + 0 + "' OR x.`status` ='" + 2 + "') ";
        } else {
            query += " AND x.`status` ='" + status + "' ";
        }

    }
    if (altbsurch != '') {
        query += " AND (x.`fd_date` LIKE '%" + altbsurch + "%' OR  x.`fdexpr_date` LIKE '%" + altbsurch +
            "%' OR x.`fd_no` LIKE '%" + altbsurch + "%' OR x.`accntno` LIKE '%" + altbsurch +
            "%' OR x.`fd_banknm` LIKE '%" + altbsurch + "%' OR x.`fd_lien` LIKE '%" + altbsurch +
            "%' OR x.`fd_amt` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = "ORDER BY `x`.`id` DESC ";
    }

    if (field == 'sl_no') {
        query += " ORDER BY `x`.`id` ";
    }
    if (field == 'fd_date') {
        query += " ORDER BY `x`.`fd_date` ";
    }
    if (field == 'fd_no') {
        query += " ORDER BY `x`.`fd_no`";
    }
    if (field == 'fd_amt') {
        query += " ORDER BY `x`.`fd_amt`";
    }
    if (field == 'fd_accntno') {
        query += "ORDER BY `x`.`accntno`";
    }
    if (field == 'fd_banknm') {
        query += " ORDER BY `x`.`fd_banknm`";
    }
    if (field == 'fd_exp') {
        query += " ORDER BY `x`.`fdexpr_date`";
    }
    if (field == 'fd_lien') {
        query += " ORDER BY `x`.`fd_lien` ";
    }
    if (field == 'fd_rby') {
        query += " ORDER BY `x`.`created_by` ";
    }
    if (field == 'status') {
        query += " ORDER BY `x`.`status`";
    }
    if (field == 'organisation') {
        query += " ORDER BY `o`.`organisation`";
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
            start: start,
            pg_type: pg_type,
            pcount: pcount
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


function tabfunction(val) {
    var tabvalue = val;
    sessionStorage.setItem('current_status', tabvalue);
}

function downloadexcel() {
    var tabvalue = sessionStorage.getItem('current_status');
    var session_id = $('#session_id').val();
    var org = $('#slctorg').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var status = $('#status').val();
    var altbsurch = $('#altbsurch').val();

    if (tabvalue == '') {
        var tabid = '11';

    } else {
        var tabid = tabvalue;

    }
    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/fd_downlaod_excel.php?id=" + tabid +
        "&sesid=" + session_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&fd_no=" + fd_no + "&account_no=" + account_no +
        "&bank_nm=" + bank_nm + "&status=" + status + "&org=" + org + "&altbsurch=" + altbsurch);
    // All Activity Details Santosh
    allActivity('Excel Data');
    // End
}

function downloadexcel_all() {
    var tabvalue = sessionStorage.getItem('current_status');
    var session_id = $('#session_id').val();
    var org = $('#slctorg').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var status = $('#status').val();
    var altbsurch = $('#altbsurch').val();

    if (tabvalue == '') {
        var tabid = '11';
    } else {
        var tabid = tabvalue;

    }
    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/security/allfd_downlaod_excel.php?id=" + tabid +
        "&sesid=" + session_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&fd_no=" + fd_no + "&account_no=" + account_no +
        "&bank_nm=" + bank_nm + "&status=" + status + "&org=" + org + "&altbsurch=" + altbsurch);
    // All Activity Details Santosh
    allActivity('All Excel Data');
    // End
}

function downloadpdf() {
    var tabvalue = sessionStorage.getItem('current_status');
    var session_id = $('#session_id').val();
    var org = $('#slctorg').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var emp_name = $('#emp_name').val();
    var fd_no = $('#fd_no').val();
    var account_no = $('#account_no').val();
    var bank_nm = $('#bank_nm').val();
    var status = $('#status').val();
    var altbsurch = $('#altbsurch').val();
    var pg_type = $('#pg_type').val();

    if (tabvalue == '' || tabvalue == null) {
        var tabid = (pg_type == 'my') ? 'my' : ((pg_type == 'pending') ? '0' : '11');
    } else {
        var tabid = tabvalue;
    }
    window.open("<?php echo SITE_URL; ?>/basic/finance/security/fd_processing_pdf.php?id=" + tabid +
        "&sesid=" + session_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&fd_no=" + fd_no + "&account_no=" + account_no +
        "&bank_nm=" + bank_nm + "&status=" + status + "&org=" + org + "&altbsurch=" + altbsurch + "&pg_type=" + pg_type, '_blank');
    allActivity('PDF Data');
}

// AJAX function to all activity details Santosh 
var module = "Finance";
var sub_module = "All Security Type";
var sub_sub_module = "FD";
var sub_sub_module2 = "FD Processing";
var module_dtls = "finance/security/allfd.php";
var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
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
// End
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

