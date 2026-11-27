<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
include('../../../approvalmatrixfunction.php');
?>
<title>All Internal Fund Transfer : Suryam Group</title>
<style>
    #listing_reqtab .table-responsive {
    overflow-x: auto;
    }
    #listing_tableID thead {
    position: sticky;
    top: 0px; 
    z-index: 999;
    background: #f9f9f9;
}
</style>
<link rel="stylesheet" href="inf.css">
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-left p-0">
                            </div>  
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h5 class="fw-bolder m-0 pt-1 text-center">All Internal Fund Transfer</h5>
                                <marquee>
                                    <p class="mb-0 text-danger">All Internal Fund Transfer</p>
                                </marquee>
                            </div>
                            <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="d-flex align-items-center float-left mt-1 ml-1">
                                        <span class="legend-box1 me-2 mr-1"></span>
                                        <span class="coltext"><b>Urgent Payment</b></span>
                                </div>
                                <div class="list_icon text-right">
                                    <a onclick="downloadexcel()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a onclick="downloadpdf()" class="btn btn-social-icon mt-1" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-pdf fa-lg" style="color: #f33c09ff;"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <?php
                        //approve
                        $all_count = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(id) as cnt FROM internal_fund_transfer WHERE `status` = '1'"))->cnt;
                        $approve_count = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(id) as cnt FROM internal_fund_transfer WHERE `status` = '1' AND approval_status = '1'"))->cnt;
                        //reject 
                        $reject_count = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(id) as cnt FROM internal_fund_transfer WHERE `status` = '1' AND approval_status = '6'"))->cnt;
                        //recheck
                        $recheck_count = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(id) as cnt FROM internal_fund_transfer WHERE `status` = '1' AND approval_status = '3'"))->cnt;
                        //hold
                        $hold_count = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(id) as cnt FROM internal_fund_transfer WHERE `status` = '1' AND approval_status = '4'"))->cnt;
                        //pending
                        $pending_count = mysqli_fetch_object(mysqli_query($con, "SELECT COUNT(id) as cnt FROM internal_fund_transfer WHERE `status` = '1' AND approval_status IN ('0','2')"))->cnt;
                        ?>
                        <ul class="nav nav-tabs" role="tablist" style="margin-bottom: 10px;">
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo SITE_URL; ?>/basic/finance/payment/mngpayrequest.php">
                                    <i class="fas fa-list-ul"></i> All
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (!isset($_GET['tab_type']) || $_GET['tab_type'] === 'all') ? 'active' : ''; ?>" href="?tab_type=all">
                                    <i class="fa-solid fa-right-left"></i> Internal Fund Transfer <span class="badge tbc bg-info"><?php echo $all_count; ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] === 'approve') ? 'active' : ''; ?>" href="?tab_type=approve">
                                    <i class="fas fa-check-circle text-success"></i> Approved <span class="badge tbc bg-info"><?php echo $approve_count; ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] === 'pending') ? 'active' : ''; ?>" href="?tab_type=pending">
                                    <i class="fas fa-clock text-warning"></i> Pending <span class="badge tbc bg-info"><?php echo $pending_count; ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] === 'reject') ? 'active' : ''; ?>" href="?tab_type=reject">
                                    <i class="fas fa-times-circle text-danger"></i> Rejected <span class="badge tbc bg-info"><?php echo $reject_count; ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] === 'recheck') ? 'active' : ''; ?>" href="?tab_type=recheck">
                                    <i class="fas fa-rotate-right text-warning"></i> Rechecked <span class="badge tbc bg-info"><?php echo $recheck_count; ?></span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo (isset($_GET['tab_type']) && $_GET['tab_type'] === 'hold') ? 'active' : ''; ?>" href="?tab_type=hold">
                                    <i class="fas fa-pause-circle text-info"></i> Hold <span class="badge tbc bg-info"><?php echo $hold_count; ?></span>
                                </a>
                            </li>
                        </ul>
                        <?php 
                        $tab_type = isset($_GET['tab_type']) ? $_GET['tab_type'] : '';
                        $whereClause = ""; // Default: show all
                        if ($tab_type == 'approve') {
                            $whereClause = "AND x.approval_status = '1'";
                        } else if ($tab_type == 'reject') {
                            $whereClause = "AND x.approval_status = '6'";
                        } else if ($tab_type == 'recheck') {
                            $whereClause = "AND x.approval_status = '3'";
                        } else if ($tab_type == 'hold') {
                            $whereClause = "AND x.approval_status = '4'";
                        } else if ($tab_type == 'pending') {
                            $whereClause = "AND x.approval_status IN ('0','2')";
                        } else {
                            $whereClause = "";
                        }
                        ?>
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="date" name="from_date" id="from_date" class="form-control" onchange="validateDates(); load_data('', 0);" placeholder="From Date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="date" name="to_date" id="to_date" class="form-control" onchange="validateDates(); load_data('', 0);" placeholder="To Date">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="intrn_ReqNo" id="intrn_ReqNo" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Request No</option>
                                                            <?php $reqnum = mysqli_query($con, "SELECT DISTINCT request_num FROM `internal_fund_transfer` x LEFT JOIN `mstr_emp` y ON x.created_by = y.id WHERE y.`status`='1' ");
                                                            while ($fetch_reqnum = mysqli_fetch_object($reqnum)) { ?>
                                                                <option value="<?php echo $fetch_reqnum->request_num; ?>"><?php echo $fetch_reqnum->request_num; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Organization</option>
                                                            <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="prj_project" class="form-control select2" id="prj_project" onChange="load_data('', 0)">
                                                            <option value="">Select Project</option>
                                                            <?php $fetchpro = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE status = '1'");
                                                            while ($fetchprjproject = mysqli_fetch_object($fetchpro)) { ?>
                                                                <option value="<?php echo $fetchprjproject->id; ?>"><?php echo $fetchprjproject->pname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="sub_project" id="sub_project" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Sub Project name</option>
                                                            <?php $fetchsubpro = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE status = '1'");
                                                            while ($fetchprjsubproject = mysqli_fetch_object($fetchsubpro)) { ?>
                                                                <option value="<?php echo $fetchprjsubproject->id; ?>"><?php echo $fetchprjsubproject->spname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="res_prsn" id="res_prsn" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Responsible Person</option>
                                                            <?php $quryaccnum = mysqli_query($con, "SELECT x.id,x.fullname FROM `mstr_emp` x WHERE x.`status`='1'");
                                                            while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                                <option value="<?php echo $fetchaccnum->id; ?>"><?php echo $fetchaccnum->fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="created_by" id="created_by" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Created By</option>
                                                            <?php $quryaccnum = mysqli_query($con, "SELECT DISTINCT y.id,y.fullname FROM `internal_fund_transfer` x LEFT JOIN `mstr_emp` y ON x.created_by = y.id WHERE y.`status`='1' ");
                                                            while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                                <option value="<?php echo $fetchaccnum->id; ?>"><?php echo $fetchaccnum->fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="trnf_amt" id="trnf_amt" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Transfer Amount</option>
                                                            <?php $quryamt = mysqli_query($con, "SELECT DISTINCT x.transfer_amt FROM `internal_fund_transfer` x");
                                                            while ($fetchamt = mysqli_fetch_object($quryamt)) { ?>
                                                                <option value="<?php echo $fetchamt->transfer_amt; ?>"><?php echo $fetchamt->transfer_amt; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="from_bnk_acc" id="from_bnk_acc" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select From Bank Account</option>
                                                            <?php
                                                            $quryaccnum = mysqli_query($con, "SELECT DISTINCT x.acc_name_id AS id, CASE WHEN x.account_type = '1' THEN z.accnm WHEN x.account_type = '2' THEN w.alies_name END AS accnm FROM `internal_fund_transfer_details` x LEFT JOIN `fin_bankaccount` z ON x.account_type = '1' AND x.acc_name_id = z.id LEFT JOIN `fin_work_capital` w ON x.account_type = '2' AND x.acc_name_id = w.id WHERE x.type = 'From' AND x.acc_name_id IS NOT NULL
                                                            AND x.acc_name_id!='' ");
                                                            while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                                <option value="<?php echo $fetchaccnum->id; ?>"><?php echo $fetchaccnum->accnm; ?></option>
                                                            <?php } ?>
                                                            <?php //$quryaccnum = mysqli_query($con, "SELECT DISTINCT z.id,z.accnm FROM `internal_fund_transfer_details` x LEFT JOIN `fin_bankaccount` z ON x.`acc_name_id`=z.`id` WHERE x.type = 'From'");
                                                            //while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                                <!-- <option value="<?php //echo $fetchaccnum->id; ?>"><?php //echo $fetchaccnum->accnm; ?></option> -->
                                                            <?php //} ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="bnkacc_id" id="bnkacc_id" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select To Bank Account</option>
                                                            <?php
                                                            $quryaccnum = mysqli_query($con, "SELECT DISTINCT x.acc_name_id AS id, CASE  WHEN x.account_type = '1' THEN z.accnm WHEN x.account_type = '2' THEN w.alies_name END AS accnm FROM `internal_fund_transfer_details` x LEFT JOIN `fin_bankaccount` z ON x.account_type = '1' AND x.acc_name_id = z.id LEFT JOIN `fin_work_capital` w  ON x.account_type = '2' AND x.acc_name_id = w.id WHERE x.type = 'To' AND x.acc_name_id IS NOT NULL AND x.acc_name_id!=''");
                                                            while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                                <option value="<?php echo $fetchaccnum->id; ?>"><?php echo $fetchaccnum->accnm; ?></option>
                                                            <?php } ?>
                                                            <?php /* $quryaccnum = mysqli_query($con, "SELECT DISTINCT z.id,z.accnm FROM `internal_fund_transfer_details` x LEFT JOIN `fin_bankaccount` z ON x.`acc_name_id`=z.`id` WHERE x.type = 'To'");
                                                            while ($fetchaccnum = mysqli_fetch_object($quryaccnum)) { ?>
                                                                <option value="<?php echo $fetchaccnum->id; ?>"><?php echo $fetchaccnum->accnm; ?></option>
                                                            <?php } */ ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <select name="status" id="status" class="form-control select2" onChange="load_data('', 0)">
                                                            <option value="">Select Status</option>
                                                            <?php if($tab_type == 'pending'){ ?>
                                                               <option value="0">Pending</option>
                                                            <?php }else if($tab_type == 'approve'){ ?>
                                                               <option value="1">Approve</option>
                                                            <?php }else if($tab_type == 'reject'){ ?>
                                                               <option value="6">Reject</option>
                                                            <?php }else if ($tab_type == 'recheck') { ?>
                                                                <option value="3">Recheck</option>
                                                            <?php } else if ($tab_type == 'hold') { ?>
                                                               <option value="4">Hold</option>
                                                            <?php } else { ?>
                                                                <option value="0">Pending</option>
                                                                <option value="1">Approve</option>
                                                                <option value="6">Reject</option>
                                                                <option value="3">Recheck</option>
                                                                <option value="4">Hold</option>
                                                            <?php } ?>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group input-group ">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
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
                                                <div class="col-lg-9 col-0">
                                                    <div class="num_rows mb-1 pull-right">
                                                        <a href="list.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
                                                            <i class="fa-duotone fa-arrows-rotate"></i>
                                                        </a>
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
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-condensed table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th>SN</th>
                                                <th id="req_no" class="text-center sorting">Request No</th>
                                                <th id="from_prj" class="text-center sorting">From Project</th>
                                                <th id="from_sbprj" class="text-center sorting">From Sub Project</th>
                                                <th id="from_org" class="text-center sorting">From Organization</th>
                                                <th id="from_type" class="text-center sorting">From Type</th>
                                                <th id="from_bnk" class="text-center sorting">From Bank Name</th>
                                                <th id="from_mainbnk" class="text-center sorting">From Main Bank Name</th>
                                                <th id="from_bnk_acc" class="text-center sorting">From Account Name</th>
                                                <th id="from_bnk_accno" class="text-center sorting">From Account Number</th>
                                                <th id="to_prj" class="text-center sorting">To Project</th>
                                                <th id="to_sbprj" class="text-center sorting">To Sub Project</th>
                                                <th id="to_org" class="text-center sorting">To Organization</th>
                                                <th id="to_type" class="text-center sorting">To Type</th>
                                                <th id="to_bnk" class="text-center sorting">To Bank Name</th>
                                                <th id="to_mainbnk" class="text-center sorting">To Main Bank Name</th>
                                                <th id="to_bnk_acc" class="text-center sorting">To Account Name</th>
                                                <th id="to_bnk_accno" class="text-center sorting">To Account Number</th>
                                                <th id="trnsf_amt" class="text-center sorting">Transfer Amount</th>
                                                <th id="res_prsn" class="text-center sorting">Respnsible Person</th>
                                                <th id="created_by" class="text-center sorting">Created By</th>
                                                <th id="date" class="text-center sorting">Creation Date</th>
                                                <th class="text-center sorting">Status</th>
                                                <th class="text-center sorting">Status Details</th>
                                                 <!---------------rani 23-09-2026--->
                                                <?php 
                                                    $histrytable = "internal_fund_aprvl_msg";
                                                    $stagenocol = "reqaprvstg";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $stagenocol);
                                                ?>
                                                <!---------------rani 23-09-2026---> 

                                                
                                                <th class="text-center sorting" style="width: 90px;">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result1 = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,x.banking_status,x.banking_approval_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type,tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.account_type AS toaccount_type,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE `status` = '1' $whereClause";
                                            ?>
                                        </tbody>
                                    </table>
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
<?php require_once('../../../new_footer.php'); ?>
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
    let th = $('#listing_tableID th').map(function() {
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

    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    function validateDates() {
        let fromDate = document.getElementById('from_date');
        let toDate = document.getElementById('to_date');

        // when from_date is picked, restrict to_date
        if (fromDate.value) {
            toDate.min = fromDate.value;
        } else {
            toDate.removeAttribute('min');
        }

        // when to_date is picked, restrict from_date
        if (toDate.value) {
            fromDate.max = toDate.value;
        } else {
            fromDate.removeAttribute('max');
        }

        // optional: reset invalid values automatically
        if (fromDate.value && toDate.value && fromDate.value > toDate.value) {
            toDate.value = fromDate.value;
        }
    }

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        var pgNm = "InternalFundTransfer";
        if (start != "") {
            var start = 0;
        }
        var query = "<?php echo $result1; ?>";
        /** ---------- FILTERS ---------- **/
        var intrn_ReqNo = $('#intrn_ReqNo').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var org_name = $('#org_name').val();
        var prj_project = $('#prj_project').val();
        var sub_project = $('#sub_project').val();
        var res_prsn = $('#res_prsn').val();
        var created_by = $('#created_by').val();
        var trnf_amt = $('#trnf_amt').val();
        var from_bnk_acc = $('#from_bnk_acc').val();
        var bnkacc_id = $('#bnkacc_id').val();
        var direction_filter = $('input[name="direction_filter"]:checked').val();
        var altbsurch = $('#altbsurch').val();
        var status = $('#status').val();
        // var is_approved = $('#is_approved').val();
        // Date range
        if (from_date != '') {
            query += " AND DATE(x.created_at) >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND DATE(x.created_at) <= '" + to_date + "'";
        }
        // Request No. filter
        if (intrn_ReqNo != '') {
            query += " AND x.request_num = '" + intrn_ReqNo + "' ";
        }
        // Organization filter
        if (org_name != '') {
            query += " AND (fromd.org_id = '" + org_name + "' OR tod.org_id = '" + org_name + "')";
        }
        // Project filter
        if (prj_project != '') {
            query += " AND (fromd.prjId = '" + prj_project + "' OR tod.prjId = '" + prj_project + "')";
        }
        // Subproject filter
        if (sub_project != '') {
            query += " AND (fromd.subprjId = '" + sub_project + "' OR tod.subprjId = '" + sub_project + "')";
        }
        // Responsible person
        if (res_prsn != '') {
            query += " AND x.respose_person = '" + res_prsn + "'";
        }
        // Created by
        if (created_by != '') {
            query += " AND x.created_by = '" + created_by + "'";
        }
        // Transfer amount
        if (trnf_amt != '') {
            query += " AND x.transfer_amt = '" + trnf_amt + "'";
        }
        // From Bank Account
        if (from_bnk_acc != '') {
            query += " AND fromd.acc_name_id = '" + from_bnk_acc + "'";
        }
        // To Bank Account
        if (bnkacc_id != '') {
            query += " AND tod.acc_name_id = '" + bnkacc_id + "'";
        }
        if (status != '') {
            if (status === '0') {
                query += " AND x.approval_status IN (0,2)";
            } else {
                query += " AND x.approval_status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (";
            query += " x.request_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.transfer_amt LIKE '%" + altbsurch + "%' ";
            query += " OR DATE(x.created_at) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT organisation FROM prj_organisation WHERE id = fromd.org_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT organisation FROM prj_organisation WHERE id = tod.org_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT pname FROM prj_project WHERE id = fromd.prjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT pname FROM prj_project WHERE id = tod.prjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT spname FROM prj_subproject WHERE id = fromd.subprjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT spname FROM prj_subproject WHERE id = tod.subprjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT fullname FROM mstr_emp WHERE id = x.respose_person) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT fullname FROM mstr_emp WHERE id = x.created_by) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT accnm FROM fin_bankaccount WHERE id = fromd.acc_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT accnm FROM fin_bankaccount WHERE id = tod.acc_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT bnkname FROM fin_bank WHERE id = fromd.bank_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT bnkname FROM fin_bank WHERE id = tod.bank_name_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN fromd.account_type = '1' THEN (SELECT accnm FROM fin_bankaccount WHERE id = fromd.acc_name_id) WHEN fromd.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = fromd.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN tod.account_type = '1' THEN (SELECT accnm FROM fin_bankaccount WHERE id = tod.acc_name_id) WHEN tod.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = tod.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN fromd.account_type = '1' THEN (SELECT bnkname FROM fin_bank WHERE id = fromd.acc_name_id) WHEN fromd.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = fromd.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN tod.account_type = '1' THEN (SELECT bnkname FROM fin_bank WHERE id = tod.acc_name_id) WHEN tod.account_type = '2' THEN (SELECT bnkname FROM fin_work_capital WHERE id = tod.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            
            query += ")";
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
            sortby = " ORDER BY x.id DESC";
        }

        // only add custom order when a field is selected
        if (field == 'req_no') {
            query += " ORDER BY x.request_num";
        }
        if (field == 'from_prj') {
            query += " ORDER BY fromd.prjId";
        }
        if (field == 'from_sbprj') {
            query += " ORDER BY fromd.subprjId";
        }
        if (field == 'from_org') {
            query += " ORDER BY fromd.org_id";
        }
        if (field == 'from_bnk_acc') {
            query += " ORDER BY fromd.acc_name_id";
        }
        if (field == 'to_prj') {
            query += " ORDER BY tod.prjId";
        }
        if (field == 'to_sbprj') {
            query += " ORDER BY tod.subprjId";
        }
        if (field == 'to_org') {
            query += " ORDER BY tod.org_id";
        }
        if (field == 'from_bnk') {
            query += " ORDER BY fromd.bank_name_id";
        }
        if (field == 'to_bnk') {
            query += " ORDER BY tod.bank_name_id";
        }
        if (field == 'to_bnk_acc') {
            query += " ORDER BY tod.acc_name_id";
        }
        if (field == 'trnsf_amt') {
            query += " ORDER BY x.transfer_amt";
        }
        if (field == 'res_prsn') {
            query += " ORDER BY x.respose_person";
        }
        if (field == 'created_by') {
            query += " ORDER BY x.created_by";
        }
        if (field == 'date') {
            query += " ORDER BY x.created_at";
        }
        if (field == 'from_type') {
            query += " ORDER BY fromd.type";
        }
        if (field == 'to_type') {
            query += " ORDER BY tod.type";
        }
        if (field == 'from_mainbnk') {
            query += " ORDER BY fromd.bank_id";
        }
        if (field == 'to_mainbnk') {
            query += " ORDER BY tod.bank_id";
        }
        if (field == 'from_bnk_accno') {
            query += " ORDER BY fromd.acc_number";
        }
        if (field == 'to_bnk_accno') {
            query += " ORDER BY tod.acc_number";
        }

        query += sortby;
        console.log(query);
        $.ajax({
            url: "get_interfund_transfer.php",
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

    function downloadexcel() {
        var pgNm = "InternalFundTransfer";
        var query = "<?php echo $result1; ?>";
        /** ---------- FILTERS ---------- **/
        var intrn_ReqNo = $('#intrn_ReqNo').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var org_name = $('#org_name').val();
        var prj_project = $('#prj_project').val();
        var sub_project = $('#sub_project').val();
        var res_prsn = $('#res_prsn').val();
        var created_by = $('#created_by').val();
        var trnf_amt = $('#trnf_amt').val();
        var from_bnk_acc = $('#from_bnk_acc').val();
        var bnkacc_id = $('#bnkacc_id').val();
        var altbsurch = $('#altbsurch').val();
        var status = $('#status').val();
        // var is_approved = $('#is_approved').val();
        // Date range
        if (from_date != '') {
            query += " AND DATE(x.created_at) >= '" + from_date + "'";
        }
        if (to_date != '') {
            query += " AND DATE(x.created_at) <= '" + to_date + "'";
        }
        // Request No. filter
        if (intrn_ReqNo != '') {
            query += " AND x.request_num = '" + intrn_ReqNo + "' ";
        }
        // Organization filter
        if (org_name != '') {
            query += " AND (fromd.org_id = '" + org_name + "' OR tod.org_id = '" + org_name + "')";
        }
        // Project filter
        if (prj_project != '') {
            query += " AND (fromd.prjId = '" + prj_project + "' OR tod.prjId = '" + prj_project + "')";
        }
        // Subproject filter
        if (sub_project != '') {
            query += " AND (fromd.subprjId = '" + sub_project + "' OR tod.subprjId = '" + sub_project + "')";
        }
        // Responsible person
        if (res_prsn != '') {
            query += " AND x.respose_person = '" + res_prsn + "'";
        }
        // Created by
        if (created_by != '') {
            query += " AND x.created_by = '" + created_by + "'";
        }
        // Transfer amount
        if (trnf_amt != '') {
            query += " AND x.transfer_amt = '" + trnf_amt + "'";
        }
        // From Bank Account
        if (from_bnk_acc != '') {
            query += " AND fromd.acc_name_id = '" + from_bnk_acc + "'";
        }
        // To Bank Account
        if (bnkacc_id != '') {
            query += " AND tod.acc_name_id = '" + bnkacc_id + "'";
        }
        if (status != '') {
            if (status === '0') {
                query += " AND x.approval_status IN (0,2)";
            } else {
                query += " AND x.approval_status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (";
            query += " x.request_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.transfer_amt LIKE '%" + altbsurch + "%' ";
            query += " OR DATE(x.created_at) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT organisation FROM prj_organisation WHERE id = fromd.org_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT organisation FROM prj_organisation WHERE id = tod.org_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT pname FROM prj_project WHERE id = fromd.prjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT pname FROM prj_project WHERE id = tod.prjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT spname FROM prj_subproject WHERE id = fromd.subprjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT spname FROM prj_subproject WHERE id = tod.subprjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT fullname FROM mstr_emp WHERE id = x.respose_person) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT fullname FROM mstr_emp WHERE id = x.created_by) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT accnm FROM fin_bankaccount WHERE id = fromd.acc_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT accnm FROM fin_bankaccount WHERE id = tod.acc_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT bnkname FROM fin_bank WHERE id = fromd.bank_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT bnkname FROM fin_bank WHERE id = tod.bank_name_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN fromd.account_type = '1' THEN (SELECT accnm FROM fin_bankaccount WHERE id = fromd.acc_name_id) WHEN fromd.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = fromd.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN tod.account_type = '1' THEN (SELECT accnm FROM fin_bankaccount WHERE id = tod.acc_name_id) WHEN tod.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = tod.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN fromd.account_type = '1' THEN (SELECT bnkname FROM fin_bank WHERE id = fromd.acc_name_id) WHEN fromd.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = fromd.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN tod.account_type = '1' THEN (SELECT bnkname FROM fin_bank WHERE id = tod.acc_name_id) WHEN tod.account_type = '2' THEN (SELECT bnkname FROM fin_work_capital WHERE id = tod.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            
            query += ")";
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
            sortby = " ORDER BY x.id DESC";
        }
        query += sortby;
        $.ajax({
            url: "internalfundexcel.php",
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
                link.download = 'internalFundTransfer.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf() {
        var pgNm = "InternalFundTransfer";
        var query = "<?php echo $result1; ?>";

        // ---------- Filters ----------
        var intrn_ReqNo = $('#intrn_ReqNo').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var org_name = $('#org_name').val();
        var prj_project = $('#prj_project').val();
        var sub_project = $('#sub_project').val();
        var res_prsn = $('#res_prsn').val();
        var created_by = $('#created_by').val();
        var trnf_amt = $('#trnf_amt').val();
        var from_bnk_acc = $('#from_bnk_acc').val();
        var bnkacc_id = $('#bnkacc_id').val();
        var status = $('#status').val();
        var altbsurch = $('#altbsurch').val();
        // Apply filters to the query
        if (from_date !== '') query += " AND DATE(x.created_at) >= '" + from_date + "'";
        if (to_date !== '') query += " AND DATE(x.created_at) <= '" + to_date + "'";
        if (org_name !== '') query += " AND (fromd.org_id = '" + org_name + "' OR tod.org_id = '" + org_name + "')";
        // Request No. filter
        if (intrn_ReqNo != '') {
            query += " AND x.request_num = '" + intrn_ReqNo + "' ";
        }
        if (prj_project !== '') query += " AND (fromd.prjId = '" + prj_project + "' OR tod.prjId = '" + prj_project + "')";
        if (sub_project !== '') query += " AND (fromd.subprjId = '" + sub_project + "' OR tod.subprjId = '" + sub_project + "')";
        if (res_prsn !== '') query += " AND x.respose_person = '" + res_prsn + "'";
        if (created_by !== '') query += " AND x.created_by = '" + created_by + "'";
        if (trnf_amt !== '') query += " AND x.transfer_amt = '" + trnf_amt + "'";
        if (from_bnk_acc !== '') query += " AND fromd.acc_name_id = '" + from_bnk_acc + "'";
        if (bnkacc_id !== '') query += " AND tod.acc_name_id = '" + bnkacc_id + "'";
        if (status != '') {
            if (status === '0') {
                query += " AND x.approval_status IN (0,2)";
            } else {
                query += " AND x.approval_status = '" + status + "'";
            }
        }
        if (altbsurch != '') {
            query += " AND (";
            query += " x.request_num LIKE '%" + altbsurch + "%' ";
            query += " OR x.transfer_amt LIKE '%" + altbsurch + "%' ";
            query += " OR DATE(x.created_at) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT organisation FROM prj_organisation WHERE id = fromd.org_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT organisation FROM prj_organisation WHERE id = tod.org_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT pname FROM prj_project WHERE id = fromd.prjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT pname FROM prj_project WHERE id = tod.prjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT spname FROM prj_subproject WHERE id = fromd.subprjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT spname FROM prj_subproject WHERE id = tod.subprjId) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT fullname FROM mstr_emp WHERE id = x.respose_person) LIKE '%" + altbsurch + "%' ";
            query += " OR (SELECT fullname FROM mstr_emp WHERE id = x.created_by) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT accnm FROM fin_bankaccount WHERE id = fromd.acc_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT accnm FROM fin_bankaccount WHERE id = tod.acc_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT bnkname FROM fin_bank WHERE id = fromd.bank_name_id) LIKE '%" + altbsurch + "%' ";
            //query += " OR (SELECT bnkname FROM fin_bank WHERE id = tod.bank_name_id) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN fromd.account_type = '1' THEN (SELECT accnm FROM fin_bankaccount WHERE id = fromd.acc_name_id) WHEN fromd.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = fromd.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN tod.account_type = '1' THEN (SELECT accnm FROM fin_bankaccount WHERE id = tod.acc_name_id) WHEN tod.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = tod.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN fromd.account_type = '1' THEN (SELECT bnkname FROM fin_bank WHERE id = fromd.acc_name_id) WHEN fromd.account_type = '2' THEN (SELECT alies_name FROM fin_work_capital WHERE id = fromd.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            query += " OR (CASE WHEN tod.account_type = '1' THEN (SELECT bnkname FROM fin_bank WHERE id = tod.acc_name_id) WHEN tod.account_type = '2' THEN (SELECT bnkname FROM fin_work_capital WHERE id = tod.acc_name_id) END) LIKE '%" + altbsurch + "%' ";
            
            query += ")";
        }
        // Sorting
        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby = '',
            field = '';

        if (ascsortfield) {
            sortby = " ORDER BY " + ascsortfield + " ASC";
        } else if (descsortfield) {
            sortby = " ORDER BY " + descsortfield + " DESC";
        } else {
            sortby = " ORDER BY x.id DESC";
        }

        query += sortby;

        // Trigger PDF download via POST (invisible form method)
        var form = $('<form>', {
            method: 'POST',
            action: 'internal_fund_pdf.php',
            target: '_blank'
        });

        form.append($('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'pageName',
            value: pgNm
        }));
        $('body').append(form);
        form.submit();
        form.remove();
    }
</script>