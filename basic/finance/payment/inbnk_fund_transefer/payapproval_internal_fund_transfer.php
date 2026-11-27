<?php require_once('../../../auth.php'); ?>
<?php require_once('../../../authadmin.php'); // Set This Page For Only Admin Accessible 
?>
<?php require_once('../../../config.php');
require_once '../../../new_header.php';
include_once('../../../approvalmatrixfunction.php');
$ttype = isset($_GET['tab_type']) ? $_GET['tab_type'] : 'default_value';
?>
<title>Internal Fund Transfer : Suryam Group</title>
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
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            if (!isset($_GET['tab_type'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            ?>
                            <?php
                            if (isset($ttype) && $ttype == "hld") {
                                $hgc = '#007BFF; color:black';
                                $hatv = 'active';
                            } else {
                                $hgc = 'white ';
                                $hatv = '';
                            }
                            $url = "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php";
                            $menuid = getMenuById($con, $url);
                            $table = 'internal_fund_transfer';                // main table
                            $field = 'approval_status';                      // approval status column
                            $field2 = 'current_aprvl_stage';                 // current stage column
                            $crt_empid = 'created_by';                       // created_by field
                            $historytable = 'internal_fund_aprvl_msg';       // approval history table
                            $typefield = 'status';                                 // optional filter field
                            $typevalue = '1';                                 // optional filter value
                            $sub_prjvar = 'subprjId';                        // from child table
                            $dtlsrefidcol = "request_id";                    // reference id in history
                            $dtlsstatuscol = "req_status";                   // approval status in history
                            $dtlsapprovercol = "stat_msg_by";                // approver id in history
                            $tblid = 'id';                                   // main table primary key
                            $amntfield = '';                                 // optional amount field
                            $stageColNmHistory = "reqaprvstg";               // approval stage in history
                            $orgid_nm = 'org_id';                            // from child table
                            $group_id_nm = '';                               // not used in this context
                            $childtable = 'internal_fund_transfer_details';  // child table name
                            $child_parentcol = 'parent_id';                  // foreign key to main table
                            $child_subprjcol = 'subprjId';                   // subproject column
                            $child_orgcol = 'org_id';                        // org column
                            $child_typecol = 'type';                         // used to filter FROM/TO
                            $child_typeval = 'FROM';                         // only consider FROM rows
                            $ld = gettotal_pendingcount_fund($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgid_nm, $group_id_nm, $childtable, $child_parentcol, $child_subprjcol, $child_orgcol, $child_typecol, $child_typeval);
                            $count = $ld[0];
                            $sql = "SELECT z.* FROM internal_fund_transfer z LEFT JOIN internal_fund_aprvl_msg a ON (a.request_id = z.id)  WHERE z.status = '1' AND z.approval_status = '4' AND a.stat_msg_by = '$sessionid' AND a.req_status='4'";
                            $res3 = mysqli_query($con, $sql);
                            $Hldcount = mysqli_num_rows($res3);
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="payapproval_internal_fund_transfer.php" style="border: 1px solid <?php echo  $bgc; ?>;border-bottom: none;">Pending <span class="badge badge-pill badge-primary "> <?php echo $count; ?> </span></a></li>
                                <li class="p-1 pb-0 <?php echo $hatv; ?>"><a href="payapproval_internal_fund_transfer.php?tab_type=hld" style="border: 1px solid <?php echo  $hgc; ?>;border-bottom: none;">Hold <span class="badge badge-pill badge-primary "> <?php echo $Hldcount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Internal Fund Transfer</h5>
                            <marquee>
                                <p class="mb-0 text-danger">Internal Fund Transfer</p>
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
                    <div class="panel-body p-0">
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
                                                <div class="col-lg-11 col-0">
                                                    <div class="num_rows mb-1 pull-right">
                                                        <a href="payapproval_internal_fund_transfer.php" class="btn btn-bitbucket mr-2 pull-left" onclick="window.location.reload();">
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
                                    <table class="table table-striped table-bordered table-hover w-100" id="listing_tableID">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="sorting">SN</th>
                                                <th class="text-center sorting">Request No</th>
                                                <th class="text-center sorting">From Project</th>
                                                <th class="text-center sorting">From Sub Project</th>
                                                <th class="text-center sorting">From Organization</th>
                                                <th class="text-center sorting">From Type</th>
                                                <th class="text-center sorting">From Bank Name</th>
                                                <th class="text-center sorting">From Main Bank Name</th>
                                                <th class="text-center sorting">From Account Name</th>
                                                <th class="text-center sorting">From Account Number</th>
                                                <th class="text-center sorting">To Project</th>
                                                <th class="text-center sorting">To Sub Project</th>
                                                <th class="text-center sorting">To Organization</th>
                                                <th class="text-center sorting">To Type</th>
                                                <th class="text-center sorting">To Bank Name</th>
                                                <th class="text-center sorting">To Main Bank Name</th>
                                                <th class="text-center sorting">To Account Name</th>
                                                <th class="text-center sorting">To Account Number</th>
                                                <th class="text-center sorting">Transfer Amount</th>
                                                <th class="text-center sorting">Respnsible Person</th>
                                                <th class="text-center sorting">Created By</th>
                                                <th class="text-center sorting">Creation Date</th>
                                                <th class="text-center sorting">Status</th>
                                                <th class="text-center sorting">Status Details</th>
                                                <th class="text-center sorting">Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!(isset($_GET['tab_type']))) {
                                                $stats = "(x.`approval_status` = '0' OR x.`approval_status` = '2')";
                                                $url = "finance/payment/inbnk_fund_transefer/payapproval_internal_fund_transfer.php";
                                                $menuid = getMenuById($con, $url);
                                                $sessionid = $_SESSION['ERP_SESS_ID'];
                                                $sql = "select s.id as mainparentid,s.menu_id as menuid,m.id as detailstableid,m.is_parallel,m.stage_no as stage_no,d.id as employeetableid,d.emp_id as employeeid,m.min_amt,m.max_amt from module_approval_matrix s right join module_approval_matrix_details m on s.id = m.parent_id inner join module_approval_employee_details d on d.parent_id = m.id where s.menu_id = '" . $menuid . "' AND d.emp_id = '" . $sessionid . "'";
                                                $res = mysqli_query($con, $sql);
                                                $stage_details = mysqli_fetch_object($res);
                                                $stage_no = $stage_details->stage_no;
                                                $prllel_id = $stage_details->is_parallel;
                                                $min_amnt = $stage_details->min_amt;
                                                $max_amnt = $stage_details->max_amt;
                                                $totalapprovalstage =  getTotalapprovalstage($con, $menuid, $min_amnt, $max_amnt);
                                                if ($stage_no == 0) {
                                                    if ($prllel_id == '1') {
                                                        $stagevalue = $totalapprovalstage - 1;
                                                        $result1 = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type, tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,tod.account_type AS toaccount_type, x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE  $stats AND x.status = '1' AND  (x.current_aprvl_stage = '" . $stagevalue . "' OR x.current_aprvl_stage < '" . $stagevalue . "')";
                                                    } else {
                                                        $result1 = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type, tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,tod.account_type AS toaccount_type, x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE $stats AND x.status = '1'";
                                                    }
                                                } else {
                                                    if ($prllel_id == '1') {
                                                        $result1 = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type, tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,tod.account_type AS toaccount_type, x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE $stats AND x.status = '1'";
                                                    } else {
                                                        $result1 = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type, tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,tod.account_type AS toaccount_type, x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' WHERE $stats AND x.status = '1'";
                                                    }
                                                }
                                            } else if ($ttype == 'hld') {
                                                $result1 = "SELECT x.id,x.request_num,x.transfer_amt,x.respose_person,x.created_by,x.created_at,x.approval_status,x.status,x.current_aprvl_stage,fromd.prjId AS from_project_id,fromd.subprjId AS from_sub_project_id,fromd.org_id  AS from_org_id,fromd.bank_id AS from_bank_id,fromd.acc_number AS from_acc_number,fromd.avail_bal  AS from_avail_bal, fromd.acc_name_id AS from_acc_name_id,fromd.bank_name_id AS from_bank_name_id,fromd.account_type AS fromaccount_type, tod.prjId AS to_project_id,tod.subprjId AS to_sub_project_id,tod.org_id AS to_org_id,tod.bank_id AS to_bank_id,tod.acc_number AS to_acc_number,tod.avail_bal AS to_avail_bal,tod.acc_name_id AS to_acc_name_id,tod.bank_name_id AS to_bank_name_id,tod.account_type AS toaccount_type, x.payment_type FROM internal_fund_transfer x LEFT JOIN internal_fund_transfer_details fromd ON fromd.parent_id = x.id AND fromd.type = 'FROM' LEFT JOIN internal_fund_transfer_details tod ON tod.parent_id = x.id AND tod.type = 'TO' LEFT JOIN `internal_fund_aprvl_msg` b ON (b.request_id = x.id) WHERE x.`approval_status` = '4' AND x.status = '1' AND b.stat_msg_by = '$sessionid' AND b.req_status='4'";
                                            }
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
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all'
        }
        var limit = $('#maxRows').val();
        var pgNm = "PendingInternalFundTransfer";
        if (start != "") {
            var start = "0";
        }
        var query = "<?php echo $result1; ?>";
        /** ---------- FILTERS ---------- **/
        var intrn_ReqNo = $('#intrn_ReqNo').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var org_name = $('#org_name').val();
        var prj_project = $('#prj_project').val();
        var sub_project = $('#sub_project').val();
        var created_by = $('#created_by').val();
        var res_prsn = $('#res_prsn').val();
        var trnf_amt = $('#trnf_amt').val();
        var from_bnk_acc = $('#from_bnk_acc').val();
        var bnkacc_id = $('#bnkacc_id').val();
        var direction_filter = $('input[name="direction_filter"]:checked').val();
        var altbsurch = $('#altbsurch').val();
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
        console.log(query);
        $.ajax({
            url: "get_pending_internal_fund_transfer.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                tabName: ttype,
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {
                var obj = jQuery.parseJSON(data);
                //var obj = JSON.stringify(data);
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
</script>
<script>
    function downloadexcel() {
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all';
        }
        var pgNm = "InternalFundTransferExl";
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
            url: "excel_pending_internal_fund_transfer.php",
            method: "POST",
            data: {
                query: query,
                pageName: pgNm,
                tabName: ttype
            },
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'pendingInternalFundTransfer.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        })
    }

    function downloadpdf() {
        var ttype = "<?php echo isset($_GET['tab_type']) ? $_GET['tab_type'] : ''; ?>";
        if (ttype == "") {
            ttype = 'all';
        }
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
        var altbsurch = $('#altbsurch').val();

        // Apply filters to the query
        if (from_date !== '') query += " AND DATE(x.created_at) >= '" + from_date + "'";
        if (to_date !== '') query += " AND DATE(x.created_at) <= '" + to_date + "'";
        // Request No. filter
        if (intrn_ReqNo != '') {
            query += " AND x.request_num = '" + intrn_ReqNo + "' ";
        }
        if (org_name !== '') query += " AND (fromd.org_id = '" + org_name + "' OR tod.org_id = '" + org_name + "')";
        if (prj_project !== '') query += " AND (fromd.prjId = '" + prj_project + "' OR tod.prjId = '" + prj_project + "')";
        if (sub_project !== '') query += " AND (fromd.subprjId = '" + sub_project + "' OR tod.subprjId = '" + sub_project + "')";
        if (res_prsn !== '') query += " AND x.respose_person = '" + res_prsn + "'";
        // Created by
        if (created_by != '') {
            query += " AND x.created_by = '" + created_by + "'";
        }
        if (trnf_amt !== '') query += " AND x.transfer_amt = '" + trnf_amt + "'";
        if (from_bnk_acc !== '') query += " AND fromd.acc_name_id = '" + from_bnk_acc + "'";
        if (bnkacc_id !== '') query += " AND tod.acc_name_id = '" + bnkacc_id + "'";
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
            action: 'pdf_p_inf.php',
            target: '_blank'
        });

        form.append($('<input>', {
            type: 'hidden',
            name: 'query',
            value: query
        }));
        form.append($('<input>', {
            type: 'hidden',
            name: 'tabname',
            value: ttype
        }));
        $('body').append(form);
        form.submit();
        form.remove();
    }
</script>
<?php
/* 
parameter details used in gettotal_pendingcount_fund -
$table = main table name 
$field = main table field name in which status is stored (based on own table name)
$field2 = main table field name in which stage number is stored (based on own table name)
$menuid = menu id to which approver is set
$sub_prjvar = field name in which sub project id is stored in main table (if available)
$crt_empid = field name in which raised person id is stored in main table (mandatory)
$historytable = history table name 
$typefield = ""
$typevalue = ""
$dtlstable = History table name
$dtlsrefidcol = parent id column name in history details table
$dtlsapprovercol = approver id column name from history details table
$dtlsstatuscol = status column name from history details  
$tblid = primary key of main table 
$amntfield = amount column in main table 
$stageColNmHistory = History table stage column name
$orgnid_nm = organisation id column name (from child table if applicable)
$group_id_nm = group id column name (if applicable)
*/

function gettotal_pendingcount_fund($con, $table, $field, $field2, $menuid, $sub_prjvar = '', $crt_empid = '', $historytable = '', $typefield = "", $typevalue = "", $dtlstable = "", $dtlsrefidcol = "", $dtlsapprovercol = "", $dtlsstatuscol = "", $tblid = "", $amntfield = "", $stageColNmHistory = '', $orgnid_nm = '', $group_id_nm = '', $childtable = '', $child_parentcol = '', $child_subprjcol = '', $child_orgcol = '', $child_typecol = '', $child_typeval = '')
{
    $subprj_id_arr = array();
    $emp_id = $_SESSION['ERP_SESS_ID'];

    $whereCondition = "($field = '2' OR $field = '0')";
    if ($typefield != "" && $typevalue != "") {
        $whereCondition .= " AND $typefield = '$typevalue'";
    }

    $approval_sqrydtls = mysqli_query($con, "SELECT * FROM $table WHERE $whereCondition");
    $numchk = mysqli_num_rows($approval_sqrydtls);
    $k = 0;
    $c_stsge = 0;

    if ($numchk > 0) {
        while ($getapprovaldtls = mysqli_fetch_object($approval_sqrydtls)) {
            $refid = $getapprovaldtls->$tblid;
            $subprj_id = "";
            $prj_id = "";
            $orgn_id = "";
            $request_amount = ($amntfield != "" && isset($getapprovaldtls->$amntfield)) ? $getapprovaldtls->$amntfield : "";

            if ($sub_prjvar != "" && $childtable != "" && $child_parentcol != "" && $child_subprjcol != "" && $child_orgcol != "" && $child_typecol != "" && $child_typeval != "") {
                $childQry = mysqli_query($con, "
                    SELECT $child_subprjcol AS subprjId, $child_orgcol AS org_id 
                    FROM $childtable 
                    WHERE $child_parentcol = '$refid' AND $child_typecol = '$child_typeval' 
                    LIMIT 1
                ");
                if ($childRow = mysqli_fetch_object($childQry)) {
                    $subprj_id = $childRow->subprjId;
                    $orgn_id = $childRow->org_id;

                    $prj_sql = mysqli_query($con, "SELECT pid FROM prj_subproject WHERE id='$subprj_id' LIMIT 1");
                    $prj_res = mysqli_fetch_object($prj_sql);
                    if ($prj_res) {
                        $prj_id = $prj_res->pid;
                    }
                }
            }

            $stage_no = $getapprovaldtls->$field2;
            $apval_status = $getapprovaldtls->$field;

            $approval_sqry = mysqli_query($con, "SELECT id, financial_status, cash_range_req FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $financial_status = $getapproval->financial_status;
            $cash_range = $getapproval->cash_range_req;

            if ($financial_status == '1' && $cash_range == '1') {
                $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (mysqli_num_rows($amountQry) == 0) {
                    $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE '$request_amount' BETWEEN min_amt AND max_amt AND parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                }
            } else {
                $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                if (mysqli_num_rows($amountQry) == 0) {
                    $amountQry = mysqli_query($con, "SELECT emp_type, is_parallel FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                }
            }

            $getapproval_final = mysqli_fetch_object($amountQry);
            $dtls_emp_type = $getapproval_final->emp_type;
            $dtls_is_aprallel = $getapproval_final->is_parallel;

            $dept_id = '';
            $creat_by = ($crt_empid != "" && isset($getapprovaldtls->$crt_empid)) ? $getapprovaldtls->$crt_empid : '';

            if (in_array($dtls_emp_type, array('JP', 'SP')) && $creat_by != '') {
                $dept_id = getdeptid($con, $creat_by);
            }

            if ($dtls_emp_type == "SP") {
                $where = "$dtlsrefidcol = '$refid' ORDER BY `$tblid` DESC LIMIT 1";
                $group_id = getResult($con, $group_id_nm, $historytable, $where);
            }

            $approvar = getapprover($con, $menuid, $stage_no, $apval_status, $prj_id, $subprj_id, $dept_id, $request_amount, $creat_by, $dtlstable, $dtlsrefidcol, $refid, $dtlsstatuscol, $stageColNmHistory, $dtlsapprovercol, ($orgn_id != "" ? $orgn_id : ""), ($group_id_nm != "" ? $group_id_nm : ""), (isset($group_id) ? $group_id : ""));

            $appr_arr = explode(",", $approvar);
            if (in_array($emp_id, $appr_arr)) {
                $totalstage = getTotalapprovalstage($con, $menuid);
                $cond_stage = $totalstage - 1;
                if ($stage_no == $cond_stage) {
                    $c_stsge = $cond_stage;
                } else {
                    $c_stsge = $stage_no;
                }

                $subprj_id_arr[] = $subprj_id;
                $k++;

                if (in_array($dtls_is_aprallel, array('1', '2', '3'))) {
                    $addCond = ($stageColNmHistory != "") ? " AND $stageColNmHistory = $stage_no" : '';
                    $grpCond = ($dtls_is_aprallel == '3' && $group_id_nm != "") ? " AND $group_id_nm = '$group_id'" : '';
                    $statuses = array('1' => '99', '2' => '92', '3' => '91');
                    $sts = $statuses[$dtls_is_aprallel];

                    $approval_count = mysqli_query(
                        $con,
                        "SELECT id FROM $dtlstable WHERE $dtlsrefidcol = '$refid'
                         AND $dtlsapprovercol = '$emp_id' AND $dtlsstatuscol IN ('$sts','1','2')
                         $addCond $grpCond"
                    );

                    if (mysqli_num_rows($approval_count) > 0) {
                        $k--;
                    }
                }
            }
        }
    }

    $totpen_count = $k;
    $sub_project_string = implode(",", array_filter($subprj_id_arr));
    $subcond = ($sub_project_string != "") ? "AND $sub_prjvar IN ($sub_project_string)" : "";

    return array($totpen_count, $c_stsge, $subcond);
}


?>