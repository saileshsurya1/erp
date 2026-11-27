<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');

if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $sup_status = $_GET['sup_status'];
    $by_id = $_SESSION['ERP_SESS_ID'];
    $del = "UPDATE `prj_supplier` SET `sup_status`='$sup_status',`sup_status_by`='$by_id' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
}

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "prj_supplier";
$histrytable = "prj_creditor_history_details";
$status = "sup_status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master/creditor/mngcreditor.php";
$menuid = getMenuById($con, $url);

//for pending count
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, '', $created_by,$histrytable);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<title>Manage Creditor</title>
<link href="<?php echo SITE_URL; ?>/basic/master/creditor/css/mngcreditor.css" rel="stylesheet">

<div id="page-wrapper">
    <section class="top-sec" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="../creditor/mngcreditor.php" class="btn btn-default btn-md active" style="margin-bottom: 5px;">Supplier</a></li>
                                <li class=""><a href="../creditor/mng_crdtr_vendor.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Vendor</a></li>
                                <li class=""><a href="../creditor/mng_crdtr_transport.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Transport</a></li>
                                <li class=""><a href="../creditor/mng_crdtr_other.php" class="btn btn-info btn-xs" style="margin-bottom: 5px;">Others</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage Creditor</h4>
                        </div>
                    </div>
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-8 col-md-8 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con,$maintable); ?></span></a></li>
                                <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checksuppliercount($con, $sessionid, '1'); ?></span></a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checksuppliercount($con, $sessionid, '6'); ?></a></li>
                                <li class=""><a href="#tab-info-5" data-toggle="tab" aria-expanded="false" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checksupplierholdcount($con, $sessionid, '4'); ?></a></li>
                                <li class=""><a href="#tab-info-6" data-toggle="tab" aria-expanded="false" onclick="tabfunction('3')">Recheck<span class="badge"><?php echo $count = checksuppliercount($con, $sessionid, '3'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel()"></i></a>
                                <a href="add_creditor.php" class="btn btn-primary btn-xs fw-bolder">ADD CREDITOR</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0 mt-1">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <input type="hidden" id="currentstatus" value="">
                                    <!-- From Date -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Created From</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                        </div>
                                    </div>
                                    <!-- To Date -->
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Created To</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                        </div>
                                    </div>

                                    <!-- Primary Contact -->
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <label for="Primary Contact"><b>Primary Contact:</b></label>
                                        <div class="form-group">
                                            <select name="contact_person" id="contact_person" class="form-control">
                                                <option class="w3-opacity" value="">--- Select Primary Contact ---</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    if ($fetch->contact_person != '') {

                                                        echo '<option value="' . $fetch->contact_person . '">' . $fetch->contact_person . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Company Name -->
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="Company Name"><b>Company Name:</b></label>
                                            <select name="supplier_name" id="supplier_name" class="form-control ">
                                                <option class="w3-opacity" value="">-- Select Company Name --</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->supplier_name . '">' . $fetch->supplier_name . '</option>';
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Sub-Type -->
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="Sub Type"><b>Sub Type :</b></label>
                                            <select class="form-control " name="subtypenm" id="subtypenm">
                                                <option value="">--- Select Sub Type---</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='3' and  `status`='1'");
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    $select = '';
                                                    echo "<option value='" . $fetch->subtypenm . "'" . $select . ">" . $fetch->subtypenm . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Work phone -->
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="Work Phone"><b>Work Phone :</b></label>
                                            <select name="supplier_contact" id="supplier_contact" class="form-control ">
                                                <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->supplier_contact . '">' . $fetch->supplier_contact . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- GST Treatment -->
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gsttreat"><b>GST Treatment :</b></label>
                                            <select class="form-control" name="gsttreat" id="gsttreat">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    echo "<option value='" . $fetch->gsttreat . "'>" . $fetch->gsttreat . "</option>";
                                                }
                                                ?>
                                                <option value="">--- Select GST Treatment---</option>
                                                <option value="Registered Business - Regular">Registered Business - Regular</option>
                                                <option value="Registered Business - Composition">Registered Business - Composition</option>
                                                <option value="Unregistered Business">Unregistered Business</option>
                                                <option value="Consumer">Consumer</option>
                                                <option value="Overseas">Overseas</option>
                                                <option value="Special Economic Zone">Special Economic Zone</option>
                                                <option value="Deemed Export">Deemed Export</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Created By -->
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fullname"><b>Created By :</b></label>
                                            <select name="fullname" id="fullname" class="form-control ">
                                                <option class="w3-opacity" value="">--- Select name ---</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `status`= '1' Group BY `fullname` ASC ");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->fullname . '">' . $fetch->fullname . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                        <div class="text-center">
                                            <input type="button" name="srcbtn" id="filter" value="Search" class="btn btn-success form-control">
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2">
                                        <div class="text-center">
                                            <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!------------------- All Assignment Table ------------------->
                            <div class="tab-pane fade active in" id="tab-info-4">
                                <div class="tab-content" id="filterdata4">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="data_Tbl3">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>Sl No.</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $qry = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY x.`id` DESC ");
                                                $i = 1;

                                                while ($fetch = mysqli_fetch_array($qry)) {
                                                    $stat = $fetch['sup_status'];
                                                    $stage_no = $fetch['stage_no'];
                                                    $dt = $fetch['created_on'];
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr style="background-color: #f9f9f9">
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch['contact_person']; ?></td>
                                                        <td><?php echo $fetch['supplier_name']; ?></td>
                                                        <td><?php echo $fetch['subtypenm']; ?></td>
                                                        <td><?php echo $fetch['supplier_contact']; ?></td>
                                                        <td><?php echo $fetch['gsttreat']; ?></td>
                                                        <td><?php echo $fetch['fullname']; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "prj_creditor_history_details"; //details table name
                                                            $fieldname = "parent_id"; // parent id coulmn name in details table
                                                            $refid = $fetch['id']; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            $getfield = "remarks"; //to fetch approved by id from details table
                                                            $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                            $color = 'color:green';
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch['created_by'];
                                                            $url = "master/creditor/mngcreditor.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch['stage_no'];
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        
                                                        <td>
                                                            <?php
                                                            if ($fetch['sup_status'] == 0 && $fetch['created_by'] == $sessionid) { ?>
                                                                <a href="add_creditor.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                            <?php } ?>
                                                                <a href="vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- All Assignment End ------------------->

                            <!------------------- Approval Assignment Table ------------------->
                            <div class="tab-pane fade" id="tab-info-1">
                                <div class="tab-content" id="filterdata">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="data_Tbl">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Sl No.</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $qry = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`sup_status`='1' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC ");
                                                $i = 1;

                                                while ($fetch = mysqli_fetch_array($qry)) {
                                                    $stat = $fetch['sup_status'];
                                                    $stage_no = $fetch['stage_no'];
                                                    $dt = $fetch['created_on'];
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr style="background-color: #f9f9f9">
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch['contact_person']; ?></td>
                                                        <td><?php echo $fetch['supplier_name']; ?></td>
                                                        <td><?php echo $fetch['subtypenm']; ?></td>
                                                        <td><?php echo $fetch['supplier_contact']; ?></td>
                                                        <td><?php echo $fetch['gsttreat']; ?></td>
                                                        <td><?php echo $fetch['fullname']; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "prj_creditor_history_details"; //details table name
                                                            $fieldname = "parent_id"; // parent id coulmn name in details table
                                                            $refid = $fetch['id']; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else{
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch['created_by'];
                                                            $url = "master/creditor/mngcreditor.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch['stage_no'];
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- Approval Assignment End ------------------->

                            <!------------------- Pending Assignment Table ------------------->
                            <div class="tab-pane fade " id="tab-info-2">
                                <div class="tab-content" id="filterdata2">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover w-100" id="data_Tbl1" ">
                                        <thead class=" bg-dark">
                                            <tr>
                                                <th>Sl No.</th>
                                                <th>Primary Contact</th>
                                                <th>Company Name</th>
                                                <th>Sub Type</th>
                                                <th>Work Phone</th>
                                                <th>GST Treatment</th>
                                                <th>Created By</th>
                                                <th>Created On</th>
                                                <th>Status</th>
                                                <th>Status Details</th>
                                                <th>Operations</th>
                                            </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                if ($pcount > 0) {
                                                $qry = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND (x.`sup_status`='0' OR x.`sup_status`='2') AND x.`stage_no`= '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_array($qry)) {
                                                    $stat = $fetch['sup_status'];
                                                    $stage_no = $fetch['stage_no'];
                                                    $dt = $fetch['created_on'];
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr style="background-color: #f9f9f9">
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch['contact_person']; ?></td>
                                                        <td><?php echo $fetch['supplier_name']; ?></td>
                                                        <td><?php echo $fetch['subtypenm']; ?></td>
                                                        <td><?php echo $fetch['supplier_contact']; ?></td>
                                                        <td><?php echo $fetch['gsttreat']; ?></td>
                                                        <td><?php echo $fetch['fullname']; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "prj_creditor_history_details"; //details table name
                                                            $fieldname = "parent_id"; // parent id coulmn name in details table
                                                            $refid = $fetch['id']; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else{
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch['created_by'];
                                                            $url = "master/creditor/mngcreditor.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch['stage_no'];
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- Pending Assignment End ------------------->

                            <!------------------- Reject Assignment Table ------------------->
                            <div class="tab-pane fade" id="tab-info-3">
                                <div class="tab-content" id="filterdata3">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl2">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Sl No.</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $qry = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`sup_status`='6' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                $total_results = mysqli_num_rows($qry);
                                                if ($total_results == 0) // Set For Record Not Found 
                                                {
                                                    $Error_message = "NO RECORDS FOUND.";
                                                }
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_array($qry)) {
                                                    $stat = $fetch['sup_status'];
                                                    $stage_no = $fetch['stage_no'];
                                                    $dt = $fetch['created_on'];
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr style="background-color: #f9f9f9">
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch['contact_person']; ?></td>
                                                        <td><?php echo $fetch['supplier_name']; ?></td>
                                                        <td><?php echo $fetch['subtypenm']; ?></td>
                                                        <td><?php echo $fetch['supplier_contact']; ?></td>
                                                        <td><?php echo $fetch['gsttreat']; ?></td>
                                                        <td><?php echo $fetch['fullname']; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "prj_creditor_history_details"; //details table name
                                                            $fieldname = "parent_id"; // parent id coulmn name in details table
                                                            $refid = $fetch['id']; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else{
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch['created_by'];
                                                            $url = "master/creditor/mngcreditor.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch['stage_no'];
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- Reject Assignment End ------------------->

                            <!------------------- Hold Assignment Table ------------------->
                            <div class="tab-pane fade" id="tab-info-5">
                                <div class="tab-content" id="filterdata5">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl4">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Sl No.</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $qry = mysqli_query($con,"SELECT a.*,d.id as detailsid,s.subtypenm,e.fullname as raiser,emp.fullname as approver 
                                                FROM prj_supplier as a 
                                                LEFT JOIN prj_creditor_history_details as d on a.id = d.parent_id 
                                                LEFT JOIN fin_grouping_subtype as s on a.group_subtype = s.id 
                                                LEFT JOIN mstr_emp as e on e.id = a.created_by 
                                                LEFT JOIN mstr_emp as emp on emp.id = d.created_by 
                                                WHERE a.sup_status = '4' AND d.created_by ='" . $sessionid . "'");
                                                $total_results = mysqli_num_rows($qry);
                                                if ($total_results == 0) // Set For Record Not Found 
                                                {
                                                    $Error_message = "NO RECORDS FOUND.";
                                                }
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_array($qry)) {
                                                    $stat = $fetch['sup_status'];
                                                    $stage_no = $fetch['stage_no'];
                                                    $dt = $fetch['created_on'];
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr style="background-color: #f9f9f9">
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch['contact_person']; ?></td>
                                                        <td><?php echo $fetch['supplier_name']; ?></td>
                                                        <td><?php echo $fetch['subtypenm']; ?></td>
                                                        <td><?php echo $fetch['supplier_contact']; ?></td>
                                                        <td><?php echo $fetch['gsttreat']; ?></td>
                                                        <td><?php echo $fetch['fullname']; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "prj_creditor_history_details"; //details table name
                                                            $fieldname = "parent_id"; // parent id coulmn name in details table
                                                            $refid = $fetch['id']; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else{
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch['created_by'];
                                                            $url = "master/creditor/mngcreditor.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch['stage_no'];
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- Hold Assignment End --------------------->

                            <!------------------- Recheck Assignment Table ------------------->
                            <div class="tab-pane fade" id="tab-info-6">
                                <div class="tab-content" id="filterdata6">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="data_Tbl5">
                                            <thead class="bg-dark">
                                                <tr>
                                                    <th>Sl No.</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                $qry = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `prj_supplier` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`sup_status`='3' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                $total_results = mysqli_num_rows($qry);
                                                if ($total_results == 0) // Set For Record Not Found 
                                                {
                                                    $Error_message = "NO RECORDS FOUND.";
                                                }
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_array($qry)) {
                                                    $stat = $fetch['sup_status'];
                                                    $stage_no = $fetch['stage_no'];
                                                    $dt = $fetch['created_on'];
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr style="background-color: #f9f9f9">
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch['contact_person']; ?></td>
                                                        <td><?php echo $fetch['supplier_name']; ?></td>
                                                        <td><?php echo $fetch['subtypenm']; ?></td>
                                                        <td><?php echo $fetch['supplier_contact']; ?></td>
                                                        <td><?php echo $fetch['gsttreat']; ?></td>
                                                        <td><?php echo $fetch['fullname']; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "prj_creditor_history_details"; //details table name
                                                            $fieldname = "parent_id"; // parent id coulmn name in details table
                                                            $refid = $fetch['id']; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else{
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch['created_by'];
                                                            $url = "master/creditor/mngcreditor.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch['stage_no'];
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'prj_creditor_history_details', 'parent_id', $fetch['id'], $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                        <?php
                                                            if ($fetch['sup_status'] == '3' && $fetch['created_by'] == $sessionid) { ?>
                                                                <a href="add_creditor.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                            <?php } ?>
                                                            <a href="vw_crdtr_suplier.php?id=<?php echo $fetch['id']; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- Recheck Assignment End ------------------->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<script src="<?php echo SITE_URL; ?>/basic/master/creditor/js/mngcreditor_supplier.js"></script>
<script>
    $(document).ready(function() {
        $('#data_Tbl,#data_Tbl1,#data_Tbl2,#data_Tbl3,#data_Tbl4,#data_Tbl5').DataTable({
            "aaSorting": []
        });
    });
    function tabfunction(val) {
    document.getElementById('currentstatus').value = val;
}
    function downloadexcel() {
        var tabvalue = $('#currentstatus').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var contact_person = $('#contact_person').val();
        var supplier_name = $('#supplier_name').val();
        var subtypenm = $('#subtypenm').val();
        var supplier_contact = $('#supplier_contact').val();
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/creditor/excels/mng_crdtr_supplier_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&contact_person=" + contact_person + "&supplier_name=" + supplier_name + "&subtypenm=" + subtypenm + "&supplier_contact=" + supplier_contact + "&gsttreat=" + gsttreat + "&fullname=" + fullname);
    }

    function downloadexcel_all() {
        var tabvalue = $('#currentstatus').val();
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var contact_person = $('#contact_person').val();
        var supplier_name = $('#supplier_name').val();
        var subtypenm = $('#subtypenm').val();
        var supplier_contact = $('#supplier_contact').val();
        var gsttreat = $('#gsttreat').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master/creditor/excels/mng_crdtr_supplier_all_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&contact_person=" + contact_person + "&supplier_name=" + supplier_name + "&subtypenm=" + subtypenm + "&supplier_contact=" + supplier_contact + "&gsttreat=" + gsttreat + "&fullname=" + fullname);
    }
    $(document).ready(function() {
        $('#contact_person,#supplier_name,#subtypenm,#supplier_contact,#gsttreat,#fullname').select2();
        $('.taskTable').DataTable({
            "aaSorting": []
        });
    });
    
</script>