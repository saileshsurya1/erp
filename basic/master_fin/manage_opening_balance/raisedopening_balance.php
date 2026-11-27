<?php
require_once('../../auth.php');
require_once('../../authadmin.php');
require_once('../../config.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
$status_list_query = mysqli_query($con, "SELECT COUNT(id) AS all_rows,
        COUNT(CASE WHEN apv_status = 1 THEN id END) AS approve_rows,
        COUNT(CASE WHEN apv_status in(0,2) THEN id END) AS pending_rows,
        COUNT(CASE WHEN apv_status = 4 THEN id END) AS hold_rows,
        COUNT(CASE WHEN apv_status = 3 THEN id END) AS recheck_rows,
        COUNT(CASE WHEN apv_status = 6 THEN id END) AS reject_rows
    FROM fin_opening_balance
    WHERE created_by = '$sessionid'");
$status_list_result = mysqli_fetch_object($status_list_query);
?>
<link rel="stylesheet" href="styles.css">
<title>My Opening Balance</title>
<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <input type="hidden" name="pg_type" id="pg_type"
                                value="<?php echo $_GET['tab'];
                                        $tab = $_GET['tab']; ?>">
                            <ul class="nav nav-tabs">
                                <li class="<?php if ($tab == 'all' || $tab == '') echo 'active'; ?>">
                                    <a href="raisedopening_balance.php?tab=all">All <span
                                            class="badge"><?= $status_list_result->all_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'approved') ? 'active' : '' ?>">
                                    <a href="raisedopening_balance.php?tab=approved">Approved <span
                                            class="badge"><?= $status_list_result->approve_rows; ?></span></a>
                                </li>
                                <li class="<?php if ($tab == 'pending') echo 'active'; ?>">
                                    <a href="raisedopening_balance.php?tab=pending">Pending <span
                                            class="badge"><?= $status_list_result->pending_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'hold') ? 'active' : '' ?>">
                                    <a href="raisedopening_balance.php?tab=hold">Hold <span
                                            class="badge"><?= $status_list_result->hold_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'recheck') ? 'active' : '' ?>">
                                    <a href="raisedopening_balance.php?tab=recheck">Recheck <span
                                            class="badge"><?= $status_list_result->recheck_rows; ?></span></a>
                                </li>
                                <li class="<?= ($tab == 'reject') ? 'active' : '' ?>">
                                    <a href="raisedopening_balance.php?tab=reject">Reject <span
                                            class="badge"><?= $status_list_result->reject_rows; ?></span></a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">My Opening Balance</h5>
                            <marquee>
                                <p class="mb-0 text-danger">My Opening Balance My Opening Balance</p>
                            </marquee>
                        </div>
                        <div class=" col-lg-5 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadpdf()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                                    title="Download PDF"><i class="fa-solid fa-file-pdf"
                                        style="color: #c12f2f;"></i></a>
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download All Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="addopenbal.php" class="btn btn-primary btn-xs fw-bolder">Add Opening
                                    Balance</a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-2">
                        <div class="tab-content p-0">
                            <div class="tab-pane fade active in" id="listing_reqtab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <!-- <label for="pname">Form Date</label> -->
                                                        <input type="date" name="from_date" class="form-control"
                                                            id="from_date" title="From Date"
                                                            onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">

                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="to_date" class="form-control"
                                                            id="to_date" title="To Date" onChange="load_data('', 0)" onkeydown="return false"
                                                            onpaste="return false">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="org" class="form-control select2" id="orgnsn"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Organisation</option>
                                                            <?php
                                                            $org_query = mysqli_query($con, "SELECT distinct(orgnsn) FROM `fin_opening_balance`");
                                                            while ($org_object = mysqli_fetch_assoc($org_query)) {
                                                                $org = $org_object['orgnsn'];
                                                                $orgname_query = mysqli_query($con, "SELECT organisation FROM `prj_organisation` WHERE `id`='$org'");
                                                                $orgname_object = mysqli_fetch_assoc($orgname_query);
                                                                $org_name = $orgname_object['organisation'];
                                                                echo "<option value='$org'>$org_name</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2" id="prjctnm"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Project</option>
                                                            <?php
                                                            $prj_query = mysqli_query($con, "SELECT distinct(prj_name) FROM `fin_opening_balance`");
                                                            while ($prj_object = mysqli_fetch_assoc($prj_query)) {
                                                                $prj = $prj_object['prj_name'];
                                                                $prj_name_query = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`='$prj'");
                                                                $prj_name_object = mysqli_fetch_assoc($prj_name_query);
                                                                $prj_name = $prj_name_object['pname'];
                                                                echo "<option value='$prj'>$prj_name</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2" id="sbprjctnm"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Sub Project</option>
                                                            <?php
                                                            $subprj_query = mysqli_query($con, "SELECT distinct(sprj_name) FROM `fin_opening_balance`");
                                                            while ($subprj_object = mysqli_fetch_assoc($subprj_query)) {
                                                                $subprj = $subprj_object['sprj_name'];
                                                                $subprj_name_query = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='$subprj'");
                                                                $subprj_name_object = mysqli_fetch_assoc($subprj_name_query);
                                                                $subprj_name = $subprj_name_object['spname'];
                                                                echo "<option value='$subprj'>$subprj_name</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="assignto" class="form-control select2"
                                                            id="opnbalfor" onChange="load_data('', 0)">
                                                            <option value="">Type / Head</option>
                                                            <?php
                                                            $balfor_query = mysqli_query($con, "SELECT distinct(opnbalfor) FROM `fin_opening_balance`");
                                                            while ($balfor_object = mysqli_fetch_assoc($balfor_query)) {
                                                                $balfor_id = $balfor_object['opnbalfor'];
                                                                $balfor_name_query = mysqli_query($con, "SELECT id, subtypenm FROM fin_grouping_subtype WHERE id ='$balfor_id'");
                                                                if ($balfor_name_row = mysqli_fetch_assoc($balfor_name_query)) {
                                                                    $subtypenm = $balfor_name_row['subtypenm'];
                                                                    echo "<option value='$balfor_id'>$subtypenm</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2" id="head_name"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Head Name</option>
                                                            <?php
                                                            $headname_query = mysqli_query($con, "SELECT opnbalfor,seltypname FROM fin_opening_balance");
                                                            while ($fetch = mysqli_fetch_object($headname_query)) {

                                                                $nmid = $fetch->seltypname;

                                                                if ($fetch->opnbalfor == 1 || $fetch->opnbalfor == 73) { //Supplier
                                                                    $gtsplrqr = mysqli_query($con, "SELECT `supplier_name` FROM `prj_supplier` WHERE `id`='$nmid'");
                                                                    $fchsplr = mysqli_fetch_object($gtsplrqr);
                                                                    echo '<option value ="' . $nmid . '">' . $fchsplr->supplier_name . '</option>';
                                                                } else if ($fetch->opnbalfor == 2) { //Vendor
                                                                    $gtvndrqr = mysqli_query($con, "SELECT `vendor_name` FROM `prj_vendor` WHERE `id`='$nmid'");
                                                                    $fchvndr = mysqli_fetch_object($gtvndrqr);
                                                                    echo '<option value ="' . $nmid . '">' . $fchvndr->vendor_name . '</option>';
                                                                } else if ($fetch->opnbalfor == 3) { //Transporter
                                                                    $gttrnsprtqr = mysqli_query($con, "SELECT `transport_name` FROM `prj_transport` WHERE `id`='$nmid'");
                                                                    $fchtrnsprt = mysqli_fetch_object($gttrnsprtqr);
                                                                    echo '<option value ="' . $nmid . '">' . $fchtrnsprt->transport_name . '</option>';
                                                                } else if ($fetch->opnbalfor == 38 || $fetch->opnbalfor == 65 || $fetch->opnbalfor == 66 || $fetch->opnbalfor == 67 || $fetch->opnbalfor == 78) { //EMployee
                                                                    $gtemp = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$nmid'");
                                                                    $fchemp = mysqli_fetch_object($gtemp);
                                                                    echo '<option value ="' . $nmid . '">' . $fchemp->fullname . '</option>';
                                                                } else if ($fetch->opnbalfor == 11) { //Manufacture Debtors
                                                                    $gtdbtr = mysqli_query($con, "SELECT `companynm` FROM `fin_customers` WHERE `id`='$nmid'");
                                                                    $fchbtr = mysqli_fetch_object($gtdbtr);
                                                                    echo '<option value ="' . $nmid . '">' . $fchbtr->companynm . '</option>';
                                                                } else if ($fetch->opnbalfor == 10) { //GST
                                                                    $gtgst = mysqli_query($con, "SELECT `gstslab`,`iotyp` FROM `fin_gst_slab` WHERE `id`='$nmid'");
                                                                    $fchgst = mysqli_fetch_object($gtgst);
                                                                    echo '<option value ="' . $nmid . '">' . $fchgst->gstslab . " ($fchgst->iotyp)" . '</option>';
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="amt_type" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Amount Type</option>
                                                            <option value="Credit">Credit</option>
                                                            <option value="Debit">Debit</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select id="created_by" class="form-control select2"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Created By</option>
                                                            <?php
                                                            $created_by_query = mysqli_query($con, "SELECT distinct x.created_by,y.fullname FROM `fin_opening_balance` x, `mstr_emp` y WHERE  x.`created_by`=y.`id`");
                                                            while ($created_by_object = mysqli_fetch_assoc($created_by_query)) {
                                                                echo "<option value='" . $created_by_object['created_by'] . "'>" . $created_by_object['fullname'] . "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select class="form-control select2" id="status"
                                                            onChange="load_data('', 0)">
                                                            <option value="">Status</option>
                                                            <option value="0">Pending</option>
                                                            <option value="1">Approved</option>
                                                            <option value="4">Hold</option>
                                                            <option value="3">Recheck</option>
                                                            <option value="6">Reject</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-3 col-xs-9">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" id="search" placeholder="Search.." class="form-control" onkeyup="this.value = this.value.replace(/^\s+/, '')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button"><i
                                                                    class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-3 col-xs-6 mb-2">
                                                    <div class="Form-group mb-1">
                                                        <select class="form-control" name="state" id="maxRows"
                                                            onChange="load_data()">
                                                            <option value="10">10</option>
                                                            <option value="25">25</option>
                                                            <option value="50">50</option>
                                                            <option value="100">100</option>
                                                            <option value="200">200</option>
                                                            <option value="5000">Show ALL Rows</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-2 pull-left"
                                                            onClick="window.location.reload();"><i
                                                                class="fa-duotone fa-arrows-rotate"></i></a>
                                                        <span class="pull-left table_filtericon"
                                                            style="width: fit-content; margin-left: auto; display: block;"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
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
                                        </form>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100"
                                            id="listing_tableID1">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th class="sorting" id="sl_no">Sl No</th>
                                                    <th class="text-center sorting" id="org">Organisation</th>
                                                    <th class="text-center sorting" id="prj">Project</th>
                                                    <th class="text-center sorting" id="subprj">Sub Project</th>
                                                    <th class="text-center sorting" id="type_head">Type / Head</th>
                                                    <th class="text-center sorting" id="head">Head Name</th>
                                                    <th class="text-center sorting" id="amt_type">Amount Type</th>
                                                    <th class="text-center sorting" id="opn_bal">Opening Balance Amount
                                                    </th>
                                                    <th class="text-center sorting" id="bal_date">Balance As On Date
                                                    </th>
                                                    <th class="text-center sorting" id="crt_by">Created By</th>
                                                    <th class="text-center sorting" id="crt_on">Created On</th>
                                                    <th class="text-center sorting" id="stus">Status</th>
                                                    <th class="text-center sorting" id="stus_dtls">Status Details</th>
                                                    <th class="text-center sorting" id="stg_mrk">Stage Remark</th>
                                                    <th class="text-center sorting" id="oprtns">Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($tab == 'all' || $tab == '') {
                                                    $result = "SELECT x.*, y.fullname, z.organisation, w.subtypenm, prj.pname, sprj.spname, p.supplier_name, v.vendor_name, t.transport_name, c.companynm, g.gstslab, g.iotyp
                                                            FROM fin_opening_balance x
                                                            LEFT JOIN mstr_emp y ON x.created_by = y.id
                                                            LEFT JOIN prj_organisation z ON x.orgnsn = z.id
                                                            LEFT JOIN fin_grouping_subtype w ON x.opnbalfor = w.id
                                                            LEFT JOIN prj_project prj ON x.prj_name = prj.id
                                                            LEFT JOIN prj_subproject sprj ON x.sprj_name = sprj.id
                                                            LEFT JOIN prj_supplier p ON (p.id = x.seltypname and x.opnbalfor = p.group_subtype)
                                                            LEFT JOIN prj_vendor v ON (v.id = x.seltypname and x.opnbalfor = v.group_subtype) 
                                                            LEFT JOIN prj_transport t ON (t.id = x.seltypname and x.opnbalfor = t.group_subtype)
                                                            LEFT JOIN fin_customers c ON (c.id = x.seltypname and x.opnbalfor = c.group_subtype)
                                                            LEFT JOIN fin_gst_slab g ON (g.id = x.seltypname and x.opnbalfor = g.sbtyp)
                                                            WHERE x.created_by='$sessionid' ";
                                                } else if ($tab == 'pending') {
                                                    $result = "SELECT x.*, y.fullname, z.organisation, w.subtypenm, prj.pname, sprj.spname, p.supplier_name, v.vendor_name, t.transport_name, c.companynm, g.gstslab, g.iotyp
                                                            FROM fin_opening_balance x
                                                            LEFT JOIN mstr_emp y ON x.created_by = y.id
                                                            LEFT JOIN prj_organisation z ON x.orgnsn = z.id
                                                            LEFT JOIN fin_grouping_subtype w ON x.opnbalfor = w.id
                                                            LEFT JOIN prj_project prj ON x.prj_name = prj.id
                                                            LEFT JOIN prj_subproject sprj ON x.sprj_name = sprj.id
                                                            LEFT JOIN prj_supplier p ON (p.id = x.seltypname and x.opnbalfor = p.group_subtype)
                                                            LEFT JOIN prj_vendor v ON (v.id = x.seltypname and x.opnbalfor = v.group_subtype) 
                                                            LEFT JOIN prj_transport t ON (t.id = x.seltypname and x.opnbalfor = t.group_subtype)
                                                            LEFT JOIN fin_customers c ON (c.id = x.seltypname and x.opnbalfor = c.group_subtype)
                                                            LEFT JOIN fin_gst_slab g ON (g.id = x.seltypname and x.opnbalfor = g.sbtyp)
                                                            WHERE apv_status in (0,2) AND x.created_by='$sessionid' ";
                                                } else if ($tab == 'approved') {
                                                    $result = "SELECT x.*, y.fullname, z.organisation, w.subtypenm, prj.pname, sprj.spname, p.supplier_name, v.vendor_name, t.transport_name, c.companynm, g.gstslab, g.iotyp
                                                            FROM fin_opening_balance x
                                                            LEFT JOIN mstr_emp y ON x.created_by = y.id
                                                            LEFT JOIN prj_organisation z ON x.orgnsn = z.id
                                                            LEFT JOIN fin_grouping_subtype w ON x.opnbalfor = w.id
                                                            LEFT JOIN prj_project prj ON x.prj_name = prj.id
                                                            LEFT JOIN prj_subproject sprj ON x.sprj_name = sprj.id
                                                            LEFT JOIN prj_supplier p ON (p.id = x.seltypname and x.opnbalfor = p.group_subtype)
                                                            LEFT JOIN prj_vendor v ON (v.id = x.seltypname and x.opnbalfor = v.group_subtype) 
                                                            LEFT JOIN prj_transport t ON (t.id = x.seltypname and x.opnbalfor = t.group_subtype)
                                                            LEFT JOIN fin_customers c ON (c.id = x.seltypname and x.opnbalfor = c.group_subtype)
                                                            LEFT JOIN fin_gst_slab g ON (g.id = x.seltypname and x.opnbalfor = g.sbtyp)
                                                            WHERE x.apv_status='1' AND x.created_by='$sessionid' ";
                                                } else if ($tab == 'hold') {
                                                    $result = "SELECT x.*, y.fullname, z.organisation, w.subtypenm, prj.pname, sprj.spname, p.supplier_name, v.vendor_name, t.transport_name, c.companynm, g.gstslab, g.iotyp
                                                            FROM fin_opening_balance x
                                                            LEFT JOIN mstr_emp y ON x.created_by = y.id
                                                            LEFT JOIN prj_organisation z ON x.orgnsn = z.id
                                                            LEFT JOIN fin_grouping_subtype w ON x.opnbalfor = w.id
                                                            LEFT JOIN prj_project prj ON x.prj_name = prj.id
                                                            LEFT JOIN prj_subproject sprj ON x.sprj_name = sprj.id
                                                            LEFT JOIN prj_supplier p ON (p.id = x.seltypname and x.opnbalfor = p.group_subtype)
                                                            LEFT JOIN prj_vendor v ON (v.id = x.seltypname and x.opnbalfor = v.group_subtype) 
                                                            LEFT JOIN prj_transport t ON (t.id = x.seltypname and x.opnbalfor = t.group_subtype)
                                                            LEFT JOIN fin_customers c ON (c.id = x.seltypname and x.opnbalfor = c.group_subtype)
                                                            LEFT JOIN fin_gst_slab g ON (g.id = x.seltypname and x.opnbalfor = g.sbtyp)
                                                            WHERE x.apv_status=4 AND x.created_by='$sessionid' ";
                                                } else if ($tab == 'recheck') {
                                                    $result = "SELECT x.*, y.fullname, z.organisation, w.subtypenm, prj.pname, sprj.spname, p.supplier_name, v.vendor_name, t.transport_name, c.companynm, g.gstslab, g.iotyp
                                                            FROM fin_opening_balance x
                                                            LEFT JOIN mstr_emp y ON x.created_by = y.id
                                                            LEFT JOIN prj_organisation z ON x.orgnsn = z.id
                                                            LEFT JOIN fin_grouping_subtype w ON x.opnbalfor = w.id
                                                            LEFT JOIN prj_project prj ON x.prj_name = prj.id
                                                            LEFT JOIN prj_subproject sprj ON x.sprj_name = sprj.id
                                                            LEFT JOIN prj_supplier p ON (p.id = x.seltypname and x.opnbalfor = p.group_subtype)
                                                            LEFT JOIN prj_vendor v ON (v.id = x.seltypname and x.opnbalfor = v.group_subtype) 
                                                            LEFT JOIN prj_transport t ON (t.id = x.seltypname and x.opnbalfor = t.group_subtype)
                                                            LEFT JOIN fin_customers c ON (c.id = x.seltypname and x.opnbalfor = c.group_subtype)
                                                            LEFT JOIN fin_gst_slab g ON (g.id = x.seltypname and x.opnbalfor = g.sbtyp)
                                                            WHERE x.apv_status=3 AND x.created_by='$sessionid' ";
                                                } else if ($tab == 'reject') {
                                                    $result = "SELECT x.*, y.fullname, z.organisation, w.subtypenm, prj.pname, sprj.spname, p.supplier_name, v.vendor_name, t.transport_name, c.companynm, g.gstslab, g.iotyp
                                                            FROM fin_opening_balance x
                                                            LEFT JOIN mstr_emp y ON x.created_by = y.id
                                                            LEFT JOIN prj_organisation z ON x.orgnsn = z.id
                                                            LEFT JOIN fin_grouping_subtype w ON x.opnbalfor = w.id
                                                            LEFT JOIN prj_project prj ON x.prj_name = prj.id
                                                            LEFT JOIN prj_subproject sprj ON x.sprj_name = sprj.id
                                                            LEFT JOIN prj_supplier p ON (p.id = x.seltypname and x.opnbalfor = p.group_subtype)
                                                            LEFT JOIN prj_vendor v ON (v.id = x.seltypname and x.opnbalfor = v.group_subtype) 
                                                            LEFT JOIN prj_transport t ON (t.id = x.seltypname and x.opnbalfor = t.group_subtype)
                                                            LEFT JOIN fin_customers c ON (c.id = x.seltypname and x.opnbalfor = c.group_subtype)
                                                            LEFT JOIN fin_gst_slab g ON (g.id = x.seltypname and x.opnbalfor = g.sbtyp)
                                                            WHERE x.apv_status=6 AND x.created_by='$sessionid' ";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                        <div id="rows_count"></div>
                                    </div>
                                    <input type="hidden" id="excel_query">
                                </div>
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
    // For Filtration Santosh 12/07/2025 
    // Start
    //GET ALL COLUMN NAMES
    let th = $('#listing_tableID1 th').map(function() {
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
                $('#listing_tableID1 td, #listing_tableID1 th').show();
                $('.table_column_filter .toggles :checkbox').prop('checked', true);
            } else {
                $('#listing_tableID1 td, #listing_tableID1 th').hide();
                $('.table_column_filter .toggles :checkbox').prop('checked', false);
            }
            $('#listing_tableID1 td, #listing_tableID1 th').toggle(status);
        } else {
            $('#listing_tableID1 td:nth-child(' + (th.indexOf(value) + 1) + '), #listing_tableID1 th:nth-child(' + (th
                .indexOf(
                    value) + 1) + ')').toggle();
        }
    }
    $form.on('change', toggleColumn);
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
    $(function() {
        $('#from_date').on('change', function() {
            var from = $(this).val();
            $('#to_date').attr('min', from);
        });

        $('#to_date').on('change', function() {
            var to = $(this).val();
            $('#from_date').attr('max', to);
        });

        $('#search').on('keyup', function() {
            var search = $(this).val();
            if (search.length >= 3) {
                load_data('', 0);
            } else if (search.length === 0) {
                load_data('', 0);
            }
        });
    });
    var globalQuery = '';

    function load_data(current, start) {

        var limit = $('#maxRows').val();

        var pageName = "my opening balance";
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = `<?php echo $result; ?>`;

        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var orgnsn = $('#orgnsn').val();
        var opnbalfor = $('#opnbalfor').val();
        var head_name = $('#head_name').val();
        var amt_type = $('#amt_type').val();
        var created_by = $('#created_by').val();
        var prjctnm = $('#prjctnm').val();
        var sbprjctnm = $('#sbprjctnm').val();
        var status = $('#status').val();
        var search = $('#search').val();

        if (from_date !== '' && to_date !== '') {
            query += " AND DATE(x.`created_on`) BETWEEN '" + from_date + "' AND '" + to_date + "'";
        }
        if (orgnsn !== '') {
            query += " AND x.`orgnsn` = '" + orgnsn + "'";
        }
        if (opnbalfor !== '') {
            query += " AND x.`opnbalfor` = '" + opnbalfor + "'";
        }
        if (head_name !== '') {
            query += " AND x.`seltypname` = '" + head_name + "'";
        }
        if (amt_type !== '') {
            query += " AND x.`amt_type` = '" + amt_type + "'";
        }
        if (created_by !== '') {
            query += " AND x.`created_by` = '" + created_by + "'";
        }
        if (prjctnm !== '') {
            query += " AND x.`prj_name` = '" + prjctnm + "'";
        }
        if (sbprjctnm !== '') {
            query += " AND x.`sprj_name` = '" + sbprjctnm + "'";
        }
        if (status !== '') {
            query += " AND x.`apv_status` = '" + status + "'";
        }
        // Santosh 12/07/2025
        if (search != '') {
            let date_seacrh = dateFunction(search);
            let na_seacrh = normalizeInput(search);

            query += " AND (y.`fullname` LIKE '%" + search + "%' OR  z.`organisation` LIKE '%" + search +
                "%' OR  w.`subtypenm` LIKE '%" + search +
                "%' OR  prj.`pname` LIKE '%" + search +
                "%' OR  sprj.`spname` LIKE '%" + search + "%' OR  p.`supplier_name` LIKE '%" + search + "%' OR  v.`vendor_name` LIKE '%" + search + "%' OR  t.`transport_name` LIKE '%" + search + "%' OR  c.`companynm` LIKE '%" + search + "%' OR  g.`gstslab` LIKE '%" + search + "%' OR  g.`iotyp` LIKE '%" + search + "%'OR  x.`opnbalamt` LIKE '%" + search +
                "%'OR  x.`created_on` LIKE '%" + date_seacrh + "%'OR  x.`opnbal_date` LIKE '%" + date_seacrh +
                "%'OR  x.`amt_type` LIKE '%" + search + "%' OR  x.`seltypname` LIKE '%" + na_seacrh + "%')";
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
            sortby = " ORDER BY x.`created_on` DESC";
        }

        if (field == 'sl_no') {
            query += " ORDER BY x.`id` ";
        }
        if (field == 'org') {
            query += " ORDER BY z.`organisation` ";
        }
        if (field == 'prj') {
            query += " ORDER BY prj.`pname` ";
        }
        if (field == 'subprj') {
            query += " ORDER BY sprj.`spname` ";
        }
        if (field == 'type_head') {
            query += " ORDER BY w.`subtypenm` ";
        }
        if (field == 'head') {
            query += " ORDER BY x.`seltypname` ";
        }
        if (field == 'amt_type') {
            query += " ORDER BY x.`amt_type` ";
        }
        if (field == 'opn_bal') {
            query += " ORDER BY x.`opnbalamt` ";
        }
        if (field == 'bal_date') {
            query += " ORDER BY x.`opnbal_date` ";
        }
        if (field == 'crt_by') {
            query += " ORDER BY x.`created_by` ";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on` ";
        }
        if (field == 'stus') {
            query += " ORDER BY x.`apv_status` ";
        }
        if (field == 'stus_dtls') {
            query += " ORDER BY x.`stage_no` ";
        }
        if (field == 'stg_mrk') {
            query += " ORDER BY x.`req_no` ";
        }
        if (field == 'oprtns') {
            query += " ORDER BY x.`id` ";
        }

        query += sortby;
        $('#excel_query').val(query);
        // alert(query)
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/get_raisedopening_balance.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pageName,
                start: start,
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
    load_data();
    // For Pagination Santosh 10/07/2025
    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }
    $('#listing_tableID1 th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('asc');

        } else {
            $('#listing_tableID1 th').removeClass('desc');
            $('#listing_tableID1 th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
    // End
    var module = "Master Data";
    var sub_module = "Finance";
    var sub_sub_module = "Manage Opening Balance";
    var sub_sub_module2 = "My Opening Balance";
    var module_dtls = "master_fin/manage_opening_balance/raisedopening_balance.php";
    var sessionid = "<?= $sessionid; ?>";
    var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";

    function downloadexcel() {
        var query = $("#excel_query").val();

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/mngopenbal_excel.php",
            method: "POST",
            data: {
                query: query,
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'raisedopening_balance_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
        allActivity('Excel Data');
    }

    function downloadexcel_all() {
        var query = $("#excel_query").val();

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/mngopenbal_all_excel.php",
            method: "POST",
            data: {
                query: query,
            },
            responseType: 'blob',
            success: function(data) {
                var blob = new Blob([data], {
                    type: 'text/csv'
                });
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = 'raisedopening_balance_all_excel.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        });
        allActivity('All Excel Data');
    }

    function downloadpdf() {
        var query = $("#excel_query").val();
        var url = "<?php echo SITE_URL; ?>/basic/master_fin/manage_opening_balance/mngopenbal_pdf.php?query=" + encodeURIComponent(query);
        window.open(url, '_blank');
        allActivity('PDF Data');
    }

    function dateFunction(dateInput) {
        if (!/^\d{1,2}-\d{1,2}-\d{4}/.test(dateInput)) return dateInput;
        const [d, m, y, time = ''] = dateInput.replace(/\s+/, ' ').split(/[-\s]/);
        return `${y}-${m}-${d}${time ? ' ' + time : ''}`;
    }

    function normalizeInput(value) {
        if (typeof value === "string" && value.trim().toUpperCase() === "N/A") {
            return -1;
        }
    }

    // AJAX function to all activity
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
</script>