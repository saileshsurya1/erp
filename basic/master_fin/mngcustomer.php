<?php
require_once('../auth.php');
require_once('../config.php');
require_once('../authadmin.php');
require_once('../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
include('mng_function.php');
?>
<title>Manage Customer</title>
<link href="<?php echo SITE_URL; ?>/basic/master_fin/customer/css/mngcustomer.css" rel="stylesheet">
<?php
if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $cust_status = $_GET['cust_status'];
    $del = "UPDATE `fin_customers` SET `cust_status`='$cust_status' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "fin_customers";
$status = "cust_status";
$stage = "stage_no";
$created_by = "created_by";
$url = "master_fin/customer/mngcustomer.php";
$menuid = getMenuById($con, $url);
$pending_count = gettotal_pendingcount($con, $maintable, $status, $stage, $menuid, $sessionid, '', '', '', '', $created_by);
if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All<span class="badge"><?php echo $count = allcount($con); ?></span></a></li>
                                <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Approved<span class="badge"><?php echo $count =  checkcustomercount($con, $sessionid, '1'); ?></span></a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">pending<span class="badge"><?php echo $pcount; ?></span></a></li>
                                <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false" onclick="tabfunction('6')">Reject<span class="badge"><?php echo $count = checkcustomercount($con, $sessionid, '6'); ?></span></a></li>
                                <li class=""><a href="#tab-info-5" data-toggle="tab" aria-expanded="false" onclick="tabfunction('4')">Hold<span class="badge"><?php echo $count = checkcustomercount($con, $sessionid, '4'); ?></span></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage Customer</h4>
                        </div>
                        <div lass=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel()"></i></a>
                                <a href="addcustomer.php" class="btn btn-primary btn-xs fw-bolder">Add Customer</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <input type="hidden" id="currentstatus" value="">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Created From</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Created To</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Primary Contact</label>
                                            <select name="prmcontnm" id="prmcontnm" class="form-control">
                                                <option value="">-- Select Primary Contact-- </option>
                                                <?php
                                                $dptqry = "SELECT * FROM `fin_customers` WHERE `status`= '1' GROUP BY `prmcontnm` ASC";
                                                $fetdptqry = mysqli_query($con, $dptqry);
                                                while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                    echo '<option value="' . $getdptj->prmcontnm . '">' . $getdptj->prmcontnm . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Company Name</label>
                                            <select name="companynm" id="companynm" class="form-control">
                                                <option value="">-- Select Company Name-- </option>
                                                <?php
                                                $dptqry = "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC";
                                                $fetdptqry = mysqli_query($con, $dptqry);
                                                while ($getdptj = mysqli_fetch_object($fetdptqry)) {
                                                    echo '<option value="' . $getdptj->companynm . '">' . $getdptj->companynm . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="group_subtype">Sub Type</label>
                                            <select name="subtypenm" id="subtypenm" class="form-control">
                                                <option value="">-- Select Sub Type-- </option>
                                                <?php
                                                $plcqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `undergrp`='Type' and `grptypnm`='5' and  `status`='1'");
                                                while ($fthplc = mysqli_fetch_object($plcqr)) {
                                                    $select = '';

                                                    echo "<option value='" . $fthplc->subtypenm . "'" . $select . ">" . $fthplc->subtypenm . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="workph"><b>Work Phone :</b></label>
                                            <select name="workph" id="workph" class="form-control ">
                                                <option class="w3-opacity" value="">--- Select Work Phone ---</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY x.`workph` DESC");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->workph . '">' . $fetch->workph . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gsttreat"><b>GST Treatment :</b></label>
                                            <select class="form-control" name="gsttreat" id="gsttreat">
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    echo "<option value='" . $row->gsttreat . "'>" . $row->gsttreat . "</option>";
                                                }
                                                ?>
                                                <option value="">--- Select ---</option>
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
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="gstin">GSTIN / UIN :</label>
                                            <select name="gstin" id="gstin" class="form-control">
                                                <option value="">-- Select GSTIN/UIN No-- </option>
                                                <?php
                                                $gstqry = "SELECT * FROM `fin_customers` WHERE `status`= '1' GROUP BY `gstin` ASC";
                                                $fetchgstqry = mysqli_query($con, $gstqry);
                                                while ($getgstin = mysqli_fetch_object($fetchgstqry)) {
                                                    echo '<option value="' . $getgstin->gstin . '">' . $getgstin->gstin . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fullname"><b>Created By :</b></label>
                                            <select name="fullname" id="fullname" class="form-control ">
                                                <option class="w3-opacity" value="">--- Select name ---</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY z.`fullname` DESC");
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
                            <!------------------- ALL Assignment Table ------------------->
                            <div class="tab-pane fade active in" id="tab-info-4">
                                <div class="tab-content" id="filterdata4">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="data_Tbl3">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>SL.NO</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>GSTIN / UIN</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' ORDER BY x.`id` DESC ");
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    $stat = $fetch->cust_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                                        <td><?php echo $fetch->subtypenm; ?></td>
                                                        <td><?php echo $fetch->workph; ?></td>
                                                        <td><?php echo $fetch->gsttreat; ?></td>
                                                        <td><?php echo $fetch->gstin; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "fin_customers_history_details"; //details table name
                                                            $fieldname = "fin_cust_id"; // parent id coulmn name in details table
                                                            $refid = $fetch->id; //parent id of main table
                                                            $refcolmn = "act_status";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else {
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch->created_by;
                                                            $url = "master_fin/customer/mngcustomer.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch->stage_no;
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php if ($fetch->cust_status == '0' && $fetch->created_by == $sessionid) { ?>
                                                                <a href="addcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                            <?php } ?>
                                                            <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                }  ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- ALL Assignment End ------------------->

                            <!------------------- Approval Assignment Table ------------------->
                            <div class="tab-pane fade" id="tab-info-1">
                                <div class="tab-content" id="filterdata">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="data_Tbl">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>SL.NO</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>GSTIN / UIN</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`cust_status`='1' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC ");
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    $stat = $fetch->cust_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                                        <td><?php echo $fetch->subtypenm; ?></td>
                                                        <td><?php echo $fetch->workph; ?></td>
                                                        <td><?php echo $fetch->gsttreat; ?></td>
                                                        <td><?php echo $fetch->gstin; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "fin_customers_history_details"; //details table name
                                                            $fieldname = "fin_cust_id"; // parent id coulmn name in details table
                                                            $refid = $fetch->id; //parent id of main table
                                                            $refcolmn = "stage_no";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else if ($stat == 1 || $stat == 2) {
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }else{
                                                                $getfield = "act_status"; //to fetch approved by id from details table
                                                                $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                                $status = $array[0];
                                                                $color = $array[1];
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch->created_by;
                                                            $url = "master_fin/customer/mngcustomer.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch->stage_no;
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
                            <div class="tab-pane fade" id="tab-info-2">
                                <div class="tab-content" id="filterdata2">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered" id="data_Tbl1">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>SL.NO</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>GSTIN / UIN</th>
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
                                                    $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND (x.`cust_status`='0' OR x.`cust_status`='2') AND x.`stage_no`= '" . $pending_count[1] . "' ORDER BY x.`id` DESC");
                                                    $i = 1;
                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        $stat = $fetch->cust_status;
                                                        $stage_no = $fetch->stage_no;
                                                        $dt = $fetch->created_on;
                                                        $datefomat = getdateformat($con); //D-M-Y
                                                        $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $fetch->prmcontnm; ?></td>
                                                            <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                                            <td><?php echo $fetch->subtypenm; ?></td>
                                                            <td><?php echo $fetch->workph; ?></td>
                                                            <td><?php echo $fetch->gsttreat; ?></td>
                                                            <td><?php echo $fetch->gstin; ?></td>
                                                            <td><?php echo $fetch->fullname; ?></td>
                                                            <td><?php echo $dts; ?></td>
                                                            <td>
                                                            <?php
                                                            $table = "fin_customers_history_details"; //details table name
                                                            $fieldname = "fin_cust_id"; // parent id coulmn name in details table
                                                            $refid = $fetch->id; //parent id of main table
                                                            $refcolmn = "stage_no";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else if ($stat == 1 || $stat == 2) {
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }else{
                                                                $getfield = "act_status"; //to fetch approved by id from details table
                                                                $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                                $status = $array[0];
                                                                $color = $array[1];
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                            <td>
                                                                <?php
                                                                $empid = $fetch->created_by;
                                                                $url = "master_fin/customer/mngcustomer.php";
                                                                $menuid = getMenuById($con, $url);
                                                                $deptid = getdeptid($con, $empid);
                                                                $stage_no = $fetch->stage_no;
                                                                if ($stat == 0 || $stat == 2) {
                                                                    $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                                                                    $color = 'color:Red';
                                                                } else {
                                                                    $data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
                                                                    $color = 'color:Green';
                                                                }
                                                                ?>
                                                                <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($fetch->cust_status == '0' && $fetch->created_by == $sessionid) { ?>
                                                                    <a href="addcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                <?php } ?>
                                                                <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                            </td>
                                                        </tr>
                                                <?php $i++;
                                                    }
                                                } ?>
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
                                        <table class="table table-striped table-bordered" id="data_Tbl2">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>SL.NO</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>GSTIN / UIN</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`cust_status`='6' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    $stat = $fetch->cust_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                                        <td><?php echo $fetch->subtypenm; ?></td>
                                                        <td><?php echo $fetch->workph; ?></td>
                                                        <td><?php echo $fetch->gsttreat; ?></td>
                                                        <td><?php echo $fetch->gstin; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "fin_customers_history_details"; //details table name
                                                            $fieldname = "fin_cust_id"; // parent id coulmn name in details table
                                                            $refid = $fetch->id; //parent id of main table
                                                            $refcolmn = "stage_no";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else if ($stat == 1 || $stat == 2) {
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }else{
                                                                $getfield = "act_status"; //to fetch approved by id from details table
                                                                $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                                $status = $array[0];
                                                                $color = $array[1];
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch->created_by;
                                                            $url = "master_fin/customer/mngcustomer.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch->stage_no;
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '');
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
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
                                        <table class="table table-striped table-bordered" id="data_Tbl4">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th>SL.NO</th>
                                                    <th>Primary Contact</th>
                                                    <th>Company Name</th>
                                                    <th>Sub Type</th>
                                                    <th>Work Phone</th>
                                                    <th>GST Treatment</th>
                                                    <th>GSTIN / UIN</th>
                                                    <th>Created By</th>
                                                    <th>Created On</th>
                                                    <th>Status</th>
                                                    <th>Status Details</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*,y.`subtypenm`,z.`fullname` FROM `fin_customers` x,`fin_grouping_subtype` y,`mstr_emp` z WHERE x.`group_subtype`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`cust_status`='4' AND x.`created_by`= '" . $sessionid . "' ORDER BY x.`id` DESC");
                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    $stat = $fetch->cust_status;
                                                    $stage_no = $fetch->stage_no;
                                                    $dt = $fetch->created_on;
                                                    $datefomat = getdateformat($con); //D-M-Y
                                                    $dts = date($datefomat, strtotime($dt));
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->companynm; ?> (<?php echo $fetch->cstmrtype; ?>)</td>
                                                        <td><?php echo $fetch->subtypenm; ?></td>
                                                        <td><?php echo $fetch->workph; ?></td>
                                                        <td><?php echo $fetch->gsttreat; ?></td>
                                                        <td><?php echo $fetch->gstin; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><?php echo $dts; ?></td>
                                                        <td>
                                                            <?php
                                                            $table = "fin_customers_history_details"; //details table name
                                                            $fieldname = "fin_cust_id"; // parent id coulmn name in details table
                                                            $refid = $fetch->id; //parent id of main table
                                                            $refcolmn = "stage_no";
                                                            if ($stat == 0) {
                                                                $status = 'Request Raised';
                                                                $color = 'color:orange';
                                                            } else if ($stat == 1 || $stat == 2) {
                                                                $getfield = "remarks"; //to fetch approved by id from details table
                                                                $status =  getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                                                                $color = 'color:green';
                                                            }else{
                                                                $getfield = "act_status"; //to fetch approved by id from details table
                                                                $array =  getstatusdetails($con, $table, $fieldname, $refid,$stat,$getfield);
                                                                $status = $array[0];
                                                                $color = $array[1];
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $status; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $empid = $fetch->created_by;
                                                            $url = "master_fin/customer/mngcustomer.php";
                                                            $menuid = getMenuById($con, $url);
                                                            $deptid = getdeptid($con, $empid);
                                                            $stage_no = $fetch->stage_no;
                                                            if ($stat == 0 || $stat == 2) {
                                                                $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '');
                                                                $color = 'color:Red';
                                                            } else {
                                                                $data = statuswithother($con, 'fin_customers_history_details', 'fin_cust_id', $fetch->id, $stat, 'created_by');
                                                                $color = 'color:Green';
                                                            }
                                                            ?>
                                                            <span style="<?php echo $color; ?>"><b><?php echo $data; ?></b></span>
                                                        </td>
                                                        <td>
                                                            <a href="vwcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!------------------- Hold Assignment End ------------------->
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>
<!-- /#page-wrapper -->
<?php
require_once('../new_footer.php');
?>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/customer/js/mngcustomer.js"></script>
<script>
    //tooltip mouseover PDF / xsl
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        $('#data_Tbl,#data_Tbl1,#data_Tbl2,#data_Tbl3,#data_Tbl4').DataTable({
            "aaSorting": []
        });
    });

    function downloadexcel() {
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var tabvalue = $('#currentstatus').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&prmcontnm=" + prmcontnm + "&companynm=" + companynm + "&subtypenm=" + subtypenm + "&workph=" + workph + "&gsttreat=" + gsttreat + "&gstin=" + gstin + "&fullname=" + fullname);
    }

    function downloadexcel_all() {
        var tabvalue = $('#currentstatus').val();
        var prmcontnm = $('#prmcontnm').val();
        var companynm = $('#companynm').val();
        var subtypenm = $('#subtypenm').val();
        var workph = $('#workph').val();
        var gsttreat = $('#gsttreat').val();
        var gstin = $('#gstin').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer_all_excel.php?id=" + tabid + "&from_date=" + from_date + "&to_date=" + to_date + "&prmcontnm=" + prmcontnm + "&companynm=" + companynm + "&subtypenm=" + subtypenm + "&workph=" + workph + "&gsttreat=" + gsttreat + "&gstin=" + gstin + "&fullname=" + fullname);
    }
    $(document).ready(function() {
        $('#prmcontnm,#companynm,#subtypenm,#workph,#gsttreat,#gstin,#fullname').select2();
        $('.taskTable').DataTable({
            "aaSorting": []
        });
    });
</script>
