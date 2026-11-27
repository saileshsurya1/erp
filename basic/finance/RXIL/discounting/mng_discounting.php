<?php
    require_once('../../../auth.php');
    require_once('../../../config.php');
    require_once '../../../new_header.php';
    $created_by = $_SESSION['ERP_SESS_ID'];
    
    error_reporting(E_ALL);
    ini_set('display_errors', '1');

    //FOR COUNTING.....
    $discount_type = isset($_GET['discount_type']) ? $_GET['discount_type'] : 'all';

    $all = mysqli_query($con, "SELECT x.id FROM `fin_rxil_discounting` x WHERE x.created_by='$created_by'");
    $approve = mysqli_query($con, "SELECT x.id FROM `fin_rxil_discounting` x WHERE x.`status`='1' AND x.created_by='$created_by'");
    $recheck = mysqli_query($con, "SELECT x.id FROM `fin_rxil_discounting` x WHERE x.`status`='3' AND x.created_by='$created_by'");
    $reject = mysqli_query($con, "SELECT x.id FROM `fin_rxil_discounting` x WHERE x.`status`='6' AND x.created_by='$created_by'");
    $hold = mysqli_query($con, "SELECT x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` JOIN (SELECT `discounting_id`, MAX(created_on) AS max_time FROM `fin_rxil_discounting_history` GROUP BY `discounting_id`) latest_c ON x.`id` = latest_c.`discounting_id` JOIN `fin_rxil_discounting_history` c ON x.`id` = c.`discounting_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$created_by' ORDER BY x.id DESC");


    $tot_all = mysqli_num_rows($all);
    $tot_approve = mysqli_num_rows($approve);
    // $tot_pending = mysqli_num_rows($pending);  // Never used this # sree commented on 20-07-2026
    $tot_hold = mysqli_num_rows($hold);
    $tot_recheck = mysqli_num_rows($recheck);
    $tot_reject = mysqli_num_rows($reject);
    ?>
    <link rel="stylesheet" type="text/css" href="../css/bill_discount.css">
    <div id="page-wrapper">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-5 col-md-6 col-sm-6 col-xs-12 pull-left px-2">
                                <ul class="nav nav-tabs" id="tab">
                                    <?php
                                    $discount_type = isset($_GET['discount_type']) ? $_GET['discount_type'] : 'all';
                                    ?>
                                    <li class="<?php echo ($discount_type == 'all') ? 'active' : ''; ?>"><a href="mng_discounting.php" onclick="getPagination('10')" aria-expanded="true">All <span class="badge"><?php echo $tot_all; ?></span></a></li>
                                    <li class="<?php echo ($discount_type == 'approve') ? 'active' : ''; ?>"><a href="mng_discounting.php?discount_type=approve" onclick="getPagination('1')" aria-expanded="false">Approved <span class="badge"><?php echo $tot_approve; ?></span></a>
                                    </li>
                                    <li class="<?php echo ($discount_type == 'reject') ? 'active' : ''; ?>"><a href="mng_discounting.php?discount_type=reject" onclick="getPagination('6')" aria-expanded="false">Reject<span class="badge"><?php echo $tot_reject; ?></span></a></li>
                                    <li class="<?php echo ($discount_type == 'recheck') ? 'active' : ''; ?>"><a href="mng_discounting.php?discount_type=recheck" onclick="getPagination('3')" aria-expanded="false">Recheck<span class="badge"><?php echo $tot_recheck; ?></span></a></li>
                                    <li class="<?php echo ($discount_type == 'hold') ? 'active' : ''; ?>"><a href="mng_discounting.php?discount_type=hold" onclick="getPagination('4')" aria-expanded="false">Hold<span class="badge"><?php echo $tot_hold; ?></span></a></li>
                                </ul>
                            </div>
                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <h4 class="fw-bolder m-0 mt-1 pt-1 text-center">Manage Discounting</h4>
                            </div>
                            <div class=" col-lg-4 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <input type="hidden" name="discount_type" id="discount_type" value="<?php echo $discount_type; ?>">
                                    <input type="hidden" id="tabValue" value="">
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <!--<a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel_all()" title="Download Excel With all Field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>-->
                                    <?php
                                    if ($discount_type == 'all') {
                                        ?>
                                        <a href="add_discounting.php" class="btn btn-primary btn-xs fw-bolder">Raise Discounting</a>
                                        <?php 
                                    } 
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="text" name="from_date" class="form-control " id="from_date" value="" placeholder="From Date">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <div class="input-group date">
                                                            <input type="text" name="to_date" class="form-control" id="to_date" value="" placeholder="To Date" onblur="load_data('',0)">
                                                            <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="reqno" id="reqno" class="form-control select2" onchange="load_data('',0)">
                                                            <option class="w3-opacity" value="">-- Request No. --</option>
                                                            <?php
                                                            $request_no = mysqli_query($con, "SELECT id, discount_req_no FROM fin_rxil_discounting  ORDER BY `id` ASC");
                                                            while ($req = mysqli_fetch_object($request_no)) {
                                                                echo "<option value='{$req->id}' $selected>{$req->discount_req_no}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="organ" id="organ" class="form-control select2" onchange="load_data('',0)">
                                                            <option class="w3-opacity" value="">-- Organisation --</option>
                                                            <?php
                                                            // PHP to fetch organisations from the database
                                                            $organisation_list = mysqli_query($con, "SELECT DISTINCT x.organ_id, o.organisation FROM fin_rxil_discounting AS x INNER JOIN prj_organisation AS o ON o.id = x.organ_id ORDER BY `organisation` ASC");
                                                            while ($org = mysqli_fetch_object($organisation_list)) {
                                                                echo "<option value='{$org->organ_id}' $selected>{$org->organisation}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="financer" id="financer" class="form-control select2" onchange="load_data('',0)">
                                                            <option class="w3-opacity" value="">-- Financer --</option>
                                                            <?php
                                                            // PHP to fetch financers from the database
                                                            $financer_list = mysqli_query($con, "SELECT x.finacer_id, x.id, y.companynm, y.id as sub_id FROM fin_rxil_discounting x INNER JOIN prj_creditor y ON x.finacer_id = y.id WHERE y.group_subtype = '141' GROUP BY x.finacer_id");
                                                            while ($org = mysqli_fetch_object($financer_list)) {
                                                                $selected = ($finacer_id === $org->sub_id) ? "selected" : "";
                                                                echo "<option value='$org->sub_id' $selected>$org->companynm</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prjId" id="prjId" required class="form-control select2" onchange="getSubProject(),load_data('',0);">
                                                            <option value=''>--Project--</option>
                                                            <?php
                                                            $getprj = mysqli_query($con, "SELECT x.`prj_id`,y.`id`, y.`pname` FROM `fin_rxil_discounting` x LEFT JOIN `prj_project` y ON x.`prj_id`=y.`id` WHERE x.`prj_id`>0 GROUP BY x.`prj_id` ORDER BY y.`pname` ASC");

                                                            if ($getprj->num_rows > 0) {
                                                                while ($ftch_prj = mysqli_fetch_object($getprj)) {
                                                                    echo "<option value='" . $ftch_prj->prj_id . "'>" . $ftch_prj->pname . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="subPrjId" id="subPrjId" required class="form-control select2" onchange="load_data('',0);">
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="reqamnt" id="reqamnt" class="form-control select2" onchange="load_data('',0)">
                                                            <option class="w3-opacity" value="">-- Request Amount --</option>
                                                            <?php
                                                            $request_amnt = mysqli_query($con, "SELECT id, request_amount FROM fin_rxil_discounting  ORDER BY `id` ASC");
                                                            while ($reqamnt = mysqli_fetch_object($request_amnt)) {

                                                                echo "<option value='{$reqamnt->id}' $selected>{$reqamnt->request_amount}</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="creatby" id="creatby" class="form-control select2" onchange="load_data('',0)">
                                                            <option value="">-- Created By --</option>
                                                            <?php
                                                            $gstqry = "SELECT id,fullname FROM mstr_emp GROUP BY fullname";
                                                            $fetchgstqry = mysqli_query($con, $gstqry);

                                                            while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                                echo '<option value="' .
                                                                    $getgstin->id .
                                                                    '">' .
                                                                    $getgstin->fullname .
                                                                    "</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="invocity_type" id="invocity_type" class="form-control select2" onchange="load_data('',0)">
                                                            <option value="">-- Invoice Type --</option>
                                                            <option value="1">Supplier</option>
                                                            <option value="2">Vendor</option>
                                                            <option value="3">Transporter</option>
                                                            
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <select name="prtyname" id="prtyname" class="form-control select2" onchange="load_data('',0)">
                                                            <option value="">-- Party Name --</option>
                                                            <?php
                                                            $qry_prty = mysqli_query($con, "SELECT x.`invoice_name`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name FROM `fin_rxil_discounting` x LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) GROUP BY x.`invoice_name`");
                                                            
                                                            while ($getprty = mysqli_fetch_object($qry_prty)) {
                                                                echo '<option value="' . $getprty->invoice_name .'">' . $getprty->party_name ."</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <!-- <label for="status"><b>Status :</b></label> -->
                                                        <select name="status" id="status" class="form-control select2" onchange="load_data('',0)">
                                                            <option value="">-- Status --</option>
                                                            <option value="0,2">Pending</option>
                                                            <option value="1">Approved</option>
                                                            <option value="3">Recheck</option>
                                                            <option value="6">Reject</option>
                                                            <option value="4">Hold</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-lg-2 col-md-4 col-sm-3 col-xs-6">
                                                    <div class="input-group mb-1 custom-search-form ">
                                                        <input type="text" id="search_input_all" placeholder="Search.." class="form-control" onkeyup="load_data('', 0);">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary" type="button">
                                                                <i class="fa fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 col-0"></div>
                                                <div class="col-lg-1 col-md-4 col-sm-3 col-xs-6">
                                                    <div class="form-group mb-1">
                                                        <div class="num_rows">
                                                            <!--Show Numbers Of Rows -->
                                                            <select class="form-control" name="state" id="maxRows" onclick="load_data()">
                                                                <option value="10">10</option>
                                                                <option value="25">25</option>
                                                                <option value="50">50</option>
                                                                <option value="100">100</option>
                                                                <option value="200">200</option>
                                                                <option value="5000">Show ALL Rows</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12">
                                                    <div class="pull-right">
                                                        <a class="btn btn-bitbucket mr-1 pull-left" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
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
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered w-100" id="listing_tableID">
                                                    <thead>
                                                        <tr class="bg-dark">
                                                            <th id="id" class="text-center">SL No</th>
                                                            <th id="reqno" class="text-center">Request No</th>
                                                            <th id="organisation" class="text-center">Organisation</th>
                                                            <th id="financer" class="text-center">Financer</th>
                                                            <th id="projectnm" class="text-center">Project Name</th>
                                                            <th id="subprojectnm" class="text-center">Sub Project Name</th>
                                                            <th class="text-center" id="req_amnt">Request Amount</th>
                                                            <th class="text-center" id="invType">Invoice Type</th>
                                                            <!-- <th class="text-center" id="invType">PO </th> -->
                                                            <th class="text-center" id="partyName">Party Name</th>
                                                            <th class="text-center" id="id">Invoice No</th>
                                                            <th class="text-center" id="id">PO No / JO Order No</th>
                                                            <th id="creatby" class="text-center">Created By</th>
                                                            <th id="creaton" class="text-center">Created On</th>
                                                            <th class="text-center" id="sts">Status</th>
                                                            <th class="text-center" id="stg">Status By</th>
                                                            <th class="text-center" id="act">Operations</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="all_data">
                                                        <?php
                                                        if (isset($_GET['discount_type']) && $_GET['discount_type'] == 'approve') {

                                                            //$res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x,`prj_organisation` y,`mstr_emp` b,`prj_creditor` a WHERE x.`organ_id`=y.`id` AND x.`created_by`=b.`id` AND x.`finacer_id` = a.`id` AND x.`status` ='1' AND x.created_by='$created_by'";
                                                            
                                                            $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name, prj.pname,sp.spname FROM `fin_rxil_discounting` x LEFT JOIN `prj_organisation` y ON x.`organ_id`=y.`id` LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` WHERE x.`status` ='1' AND x.created_by='$created_by'";
                                                        } elseif (isset($_GET['discount_type']) && $_GET['discount_type'] == 'all_pending') {

                                                            //$res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x,`prj_organisation` y,`mstr_emp` b,`prj_creditor` a WHERE x.`organ_id`=y.`id` AND x.`created_by`=b.`id` AND x.`finacer_id` = a.`id` AND x.`status` IN ( '0','2')";
                                                            
                                                            $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name, prj.pname,sp.spname FROM `fin_rxil_discounting` x LEFT JOIN `prj_organisation` y ON x.`organ_id`=y.`id` LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` WHERE x.`status` IN ( '0','2') AND x.created_by='$created_by'";
                                                        } elseif (isset($_GET['discount_type']) && $_GET['discount_type'] == 'hold') {
                                                            //$res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` JOIN (SELECT `discounting_id`, MAX(created_on) AS max_time FROM `fin_rxil_discounting_history` GROUP BY `discounting_id`) latest_c ON x.`id` = latest_c.`discounting_id` JOIN `fin_rxil_discounting_history` c ON x.`id` = c.`discounting_id` AND latest_c.max_time = c.`created_on` WHERE x.`status` = '4' AND c.`approved_by` = '$created_by'";
                                                      
                                                            $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name, prj.pname,sp.spname FROM `fin_rxil_discounting` x JOIN `prj_organisation` y ON x.`organ_id`=y.`id` JOIN `mstr_emp` b ON x.`created_by`=b.`id` JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` JOIN (SELECT `discounting_id`, MAX(created_on) AS max_time FROM `fin_rxil_discounting_history` GROUP BY `discounting_id`) latest_c ON x.`id` = latest_c.`discounting_id` JOIN `fin_rxil_discounting_history` c ON x.`id` = c.`discounting_id` AND latest_c.max_time = c.`created_on` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` WHERE x.`status` = '4' AND c.`approved_by` = '$created_by'";
                                                        } elseif (isset($_GET['discount_type']) && $_GET['discount_type'] == 'recheck') {

                                                            //$res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x,`prj_organisation` y,`mstr_emp` b,`prj_creditor` a WHERE x.`organ_id`=y.`id` AND x.`created_by`=b.`id` AND x.`finacer_id` = a.`id` AND x.`status`='3' AND x.created_by='$created_by'";
                                                            
                                                            $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name, prj.pname,sp.spname FROM `fin_rxil_discounting` x LEFT JOIN `prj_organisation` y ON x.`organ_id`=y.`id` LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` WHERE x.`status`='3' AND x.created_by='$created_by'";
                                                        } elseif (isset($_GET['discount_type']) && $_GET['discount_type'] == 'reject') {

                                                            //$res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x,`prj_organisation` y,`mstr_emp` b,`prj_creditor` a WHERE x.`organ_id`=y.`id` AND x.`created_by`=b.`id` AND x.`finacer_id` = a.`id` AND x.`status`='6' AND x.created_by='$created_by'";
                                                           
                                                            $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name, prj.pname,sp.spname FROM `fin_rxil_discounting` x LEFT JOIN `prj_organisation` y ON x.`organ_id`=y.`id` LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` WHERE x.`status`='6' AND x.created_by='$created_by'";
                                                        } else {
                                                            //$res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname` FROM `fin_rxil_discounting` x,`prj_organisation` y,`mstr_emp` b,`prj_creditor` a WHERE x.`organ_id`=y.`id` AND x.`created_by`=b.`id` AND x.`finacer_id` = a.`id` AND x.created_by='$created_by'";
                                                            
                                                            $res = "SELECT x.*,x.`id` as xid,y.`id`,y.`organisation`,a.`id`,a.`companynm`,b.`id`,b.`fullname`, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name, prj.pname,sp.spname FROM `fin_rxil_discounting` x LEFT JOIN `prj_organisation` y ON x.`organ_id`=y.`id` LEFT JOIN `mstr_emp` b ON x.`created_by`=b.`id` LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id) LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id) LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` WHERE x.created_by='$created_by'";
                                                        }
                                                        $encodedSql = base64_encode($res);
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
                </div>
            </div>
        </section>
    </div>
    <!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>

    <script>
        //tooltip mouseover PDF / xsl
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        });
        // Table column filter dynamic 
        $(document).ready(function() {
            //GET ALL COLUMN NAMES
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
        });

        $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
        });
        $(document).on('click', function(e) {
            // $(".table_column_filter").removeClass("open");
        });
        $(document).ready(function() {
            var genType = getParameterByName('discount_type') || 'all';
            var intValue = getTabValueByGenType(genType);

            getPagination(intValue);

            // Other code...

            function getPagination(intValue) {
                $("#tabValue").val(intValue);
                // Additional code related to pagination...
            }

            function getParameterByName(name, url) {
                if (!url) url = window.location.href;
                name = name.replace(/[\[\]]/g, '\\$&');
                var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
                    results = regex.exec(url);
                if (!results) return null;
                if (!results[2]) return '';
                return decodeURIComponent(results[2].replace(/\+/g, ' '));
            }

            function getTabValueByGenType(genType) {
                switch (genType) {
                    case 'approve':
                        return '1';
                    case 'reject':
                        return '6';
                    case 'recheck':
                        return '3';
                    case 'hold':
                        return '4';
                    default:
                        return '10'; // Default to 'all'
                }
            }
        });
    </script>
    <script>
        // All Activity Details Santosh
        var module = "Finance";
        var sub_module = "Bill Discounting";
        var sub_sub_module = "Discounting";
        var sub_sub_module2 = "Manage Discounting";
        var module_dtls = "finance/RXIL/discounting/mng_discounting.php";
        var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
        var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
        // End
        function getPagination(intValue) {
            $("#tabValue").val(intValue);
        }
        //----Only List Excel-----
        function downloadexcel() {
            var date1 = $("#from_date").val();
            var date2 = $("#to_date").val();
        
            var fields = {
                query            : "<?php echo $encodedSql; ?>",
                tabValue         : $('#tabValue').val(),
                from_date        : date1.split("-").reverse().join("/"),
                to_date          : date2.split("-").reverse().join("/"),
                reqno            : $("#reqno").val(),
                reqamount        : $("#reqamnt").val(),
                organisation     : $("#organ").val(),
                financer         : $("#financer").val(),
                prjId            : $("#prjId").val(),
                subprjId         : $("#subprjId").val(),
                creatby          : $('#creatby').val(),
                status           : $('#status').val(),
                invocity_type    : $('#invocity_type').val(),
                prtyname         : $('#prtyname').val(),
                search_input_all : $('#search_input_all').val()
            };
        
            var form = $('<form method="POST" action="discounting_excel.php"></form>');
            
            $.each(fields, function(name, value) {
                form.append($('<input type="hidden">').attr('name', name).val(value));
            });
        
            $('body').append(form);
            form.submit();
            form.remove();
            allActivity('Excel Data');
            
        }
        //----PDF-----
        function downloadpdf() {
            var query     = "<?php echo $encodedSql; ?>";
            var tabValue  = $('#tabValue').val();
            var date1     = $("#from_date").val();
            var fromDate  = date1.split("-").reverse().join("/");
            var date2     = $("#to_date").val();
            var toDate    = date2.split("-").reverse().join("/");
            var reqno     = $("#reqno").val();
            var reqamount = $("#reqamnt").val();
            var organisation   = $("#organ").val();
            var financer       = $("#financer").val();
            var prjId          = $("#prjId").val();
            var subprjId       = $("#subprjId").val();
            var creatby        = $('#creatby').val();
            var status         = $('#status').val();
            var invocity_type  = $('#invocity_type').val();
            var prtyname       = $('#prtyname').val();
            var search_input_all = $('#search_input_all').val();
        
            // Create a hidden form and submit it (triggers browser download)
            var form = $('<form>', {
                method: 'POST',
                action: 'discounting_pdf.php',
                target: '_blank'   // opens in new tab; remove for same-tab download
            });
        
            var fields = {
                query: query,
                tabValue: tabValue,
                from_date: fromDate,
                to_date: toDate,
                reqno: reqno,
                reqamount: reqamount,
                organisation: organisation,
                financer: financer,
                prjId:prjId,
                subprjId:subprjId,
                creatby: creatby,
                status: status,
                invocity_type: invocity_type,
                prtyname: prtyname,
                search_input_all: search_input_all
            };
        
            $.each(fields, function(name, value) {
                form.append($('<input>', { type: 'hidden', name: name, value: value }));
            });
        
            $('body').append(form);
            form.submit();
            form.remove();
            
            allActivity('PDF Data');
        }
        //----All List Excel-----
        function downloadexcel_all() {
            var date1 = $("#from_date").val();
            var date2 = $("#to_date").val();
        
            var fields = {
                query            : "<?php echo $encodedSql; ?>",
                tabValue         : $('#tabValue').val(),
                from_date        : date1.split("-").reverse().join("/"),
                to_date          : date2.split("-").reverse().join("/"),
                reqno            : $("#reqno").val(),
                reqamount        : $("#reqamnt").val(),
                organisation     : $("#organ").val(),
                financer         : $("#financer").val(),
                prjId            : $("#prjId").val(),
                subprjId         : $("#subprjId").val(),
                creatby          : $('#creatby').val(),
                status           : $('#status').val(),
                invocity_type    : $('#invocity_type').val(),
                prtyname         : $('#prtyname').val(),
                search_input_all : $('#search_input_all').val()
            };
        
            var form = $('<form method="POST" action="discounting_excel_all.php"></form>');
            
            $.each(fields, function(name, value) {
                form.append($('<input type="hidden">').attr('name', name).val(value));
            });
        
            $('body').append(form);
            form.submit();
            form.remove();
            allActivity('Excel Data');

            /* var query = "<?php echo $encodedSql; ?>";
            var tabValue = $('#tabValue').val();
            var date1 = $("#from_date").val();
            var fromDate = date1.split("-").reverse().join("/");
            var date2 = $("#to_date").val();
            var toDate = date2.split("-").reverse().join("/");
            var reqno = $("#reqno").val();
            var reqamount = $("#reqamnt").val();
            var organisation = $("#organ").val();
            var financer = $("#financer").val();
            var creatby = $('#creatby').val();
            var status = $('#status').val();
            var search_input_all = $('#search_input_all').val();
            window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/discounting/discounting_excel_all.php?query=" + query + "&tabValue=" + tabValue + "&fromDate=" + fromDate + "&toDate=" + toDate + "&reqno=" + reqno + "&reqamount=" + reqamount + "&organisation=" + organisation + "&financer=" + financer + "&creatby=" + creatby + "&status=" + status + "&search_input_all=" + search_input_all); */
            // All Activity Details 
            allActivity('All Excel Data');
           
        }
        // AJAX function to all activity details  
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

        $('.date').datetimepicker({
            allowInputToggle: true,
            showClose: true,
            showClear: true,
            showTodayButton: true,
            format: 'DD-MM-YYYY',
            icons: {
                time: 'fa-sharp fa-solid fa-alarm-clock',
                date: 'fa-duotone fa-trash-can',
                up: 'fa fa-chevron-up',
                down: 'fa fa-chevron-down',
                previous: 'fa fa-chevron-left',
                next: 'fa fa-chevron-right',
                today: 'fa fa-chevron-up',
                clear: 'fa fa-trash',
                close: 'fa fa-close'
            },
        });
    </script>
    <script>
        $(document).ready(function(){
            getSubProject();
        });
        //- get dynamic sub project 
        function getSubProject() {
            var prjId = $("#prjId").val();
            $("#subPrjId").val('');
            $.ajax({
                url: "getSubproject_ajax.php", 
                method: "POST",
                data: { p_id:prjId},
                dataType: "html",
                success: function (data) {
                    $("#subPrjId").html(data);
                }
            });
        }

    </script>  

    <script>
        function load_data(current, start) {
            $('#listing_tableID td, #listing_tableID th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            var query    = "<?php echo $res; ?>";
            var tabValue = $('#tabValue').val();
            var date1    = $("#from_date").val();
            var fromDate = date1.split("-").reverse().join("/");
            var date2    = $("#to_date").val();
            var toDate   = date2.split("-").reverse().join("/");
            var reqno    = $("#reqno").val();
            var reqamount= $("#reqamnt").val();
            var organisation = $("#organ").val();
            var financer = $("#financer").val();
            var prjId    = $("#prjId").val();
            var subprjId = $("#subprjId").val();
            var creatby  = $('#creatby').val();
            var status   = $('#status').val();
            var invocity_type = $('#invocity_type').val();
            var prtyname = $('#prtyname').val();
            var search_input_all = $('#search_input_all').val();

            if (fromDate != '' && toDate != '') {
                query += " AND DATE(x.created_on) BETWEEN '" + fromDate + "' AND '" + toDate + "' ";
            }
            if (reqno) {
                query += " AND x.id = '" + reqno + "' ";
            }
            if (reqamount) {
                query += " AND x.id = '" + reqamount + "' ";
            }
            if (organisation) {
                query += " AND x.organ_id = '" + organisation + "' ";
            }
            if (financer) {
                query += " AND x.finacer_id = '" + financer + "' ";
            }
            if (prjId) {
                query += " AND x.prj_id = '" + prjId + "' ";
            }
            if (subprjId) {
                query += " AND x.subprj_id = '" + subprjId + "' ";
            }
            if (creatby) {
                query += " AND x.created_by = '" + creatby + "' ";
            }
            if (status) {
                query += " AND x.status = '" + status + "' ";
            }
            if (invocity_type) {
                query += " AND x.invoice_type = '" + invocity_type + "' ";
            }

            if (prtyname) {
                query += ` AND (
                    x.invoice_name = '${prtyname}' OR
                    (
                        x.invoice_type = 1 AND sup.supplier_name LIKE '%${prtyname}%'
                    ) OR
                    (
                        x.invoice_type = 2 AND ven.vendor_name LIKE '%${prtyname}%'
                    ) OR
                    (
                        x.invoice_type = 3 AND trans.transport_name LIKE '%${prtyname}%'
                    )
                ) `;
            }

            if (search_input_all != '') {
                var possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
                var is_date = false;
                for (var i = 0; i < possible_formats.length; i++) {
                    var format = possible_formats[i];
                    var date = moment(search_input_all, format, true);
                    if (date.isValid()) {
                        var search_input_all1 = date.format('YYYY-MM-DD');
                        query += " AND DATE(x.created_on) = '" + search_input_all1 + "'";
                        is_date = true;
                        break;
                    }
                }
                if (!is_date) {
                    query += ` AND (
                        x.discount_req_no LIKE '%${search_input_all}%' OR
                        y.organisation LIKE '%${search_input_all}%' OR
                        a.companynm LIKE '%${search_input_all}%' OR
                        b.fullname LIKE '%${search_input_all}%' OR
                        x.status LIKE '%${search_input_all}%' OR
                        x.request_amount LIKE '%${search_input_all}%' OR
                        prj.pname LIKE '%${search_input_all}%' OR
                        sp.spname LIKE '%${search_input_all}%' OR
                        COALESCE(
                            sup.supplier_name,
                            ven.vendor_name,
                            trans.transport_name
                        ) LIKE '%${search_input_all}%' OR
                        (x.invoice_type = 1 AND 'Supplier'   LIKE '%${search_input_all}%') OR
                        (x.invoice_type = 2 AND 'Vendor'     LIKE '%${search_input_all}%') OR
                        (x.invoice_type = 3 AND 'Transporter' LIKE '%${search_input_all}%')
                    )`;
                    
                }
            }


            var limit = $('#maxRows').val();
            var pgNo = current;
            var tab_ID = $("#tabValue").val();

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
                sortby = " ORDER BY x.`id` DESC";
            }
            if (field == 'reqno') {
                query += " ORDER BY x.id";
            }
            if (field == 'organisation') {
                query += " ORDER BY x.organ_id";
            }
            if (field == 'financer') {
                query += " ORDER BY x.finacer_id";
            }
            if (field == 'projectnm') {
                query += " ORDER BY prj.pname";
            }
            if (field == 'subprojectnm') {
                query += " ORDER BY sp.spname";
            }
            if (field == 'req_amnt') {
                query += " ORDER BY x.request_amount";
            }
            if (field == 'creatby') {
                query += " ORDER BY x.created_by";
            }
            if (field == 'creaton') {
                query += " ORDER BY x.created_on";
            }
            if (field == 'sts') {
                query += " ORDER BY x.id";
            }
            if (field == 'stg') {
                query += " ORDER BY x.id";
            }
            if (field == 'id' || field == 'act') {
                query += " ORDER BY x.`id`";
            }
            if (field == 'stg') {
                query += " ORDER BY x.id";
            }
            if (field == 'invType') {
                query += " ORDER BY x.invoice_type";
            }
            if (field == 'partyName') {
                query += ` ORDER BY 
                    COALESCE(
                        sup.supplier_name,
                        ven.vendor_name,
                        trans.transport_name
                    ) `;
            }

            query += sortby;
            $.ajax({
                url: "discount_pagination.php",
                method: "POST",
                data: {
                    query: query,
                    page: pgNo,
                    limit: limit,
                    pageName: 'discount_dtls',
                    tab_ID: tab_ID,
                    start: start
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    //console.log(data);
                    var obj = jQuery.parseJSON(data);
                    $('#all_data').html(obj['tbl']);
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
            $('#listing_tableID th').addClass('sorting');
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
    </script>
    