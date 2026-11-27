<?php
//require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
?>

<title>Manage Local Supplier: Suryam Group</title>

<!-- Data tables-->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
<script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
<!-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Custom CSS -->
<link href="../css/startmin.css" rel="stylesheet"><!-- // -->
<script>
    $(document).ready(function() {
        startclock();
    })
</script>

<script>
    $(document).ready(function() {
        $('#data_Tbl').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
        $('#data_Tbl1').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
        $('#data_Tbl2').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
        $('#data_Tbl3').DataTable({
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'csv'
                },
                {
                    extend: 'excel'
                }
            ]
        });
    });

    function tabfunction(val) {
        document.getElementById('currentstatus').value = val;
    }

    function downloadexcel() {
        var tabvalue = $('#currentstatus').val();
        var prmcontnm = $('#prmcontnm').val();
        var suplrtyp = $('#suplrtyp').val();
        var companynm = $('#companynm').val();     
        var sname = $('#sname').val();
        var fullname = $('#fullname').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/mng_lcl_supplier_excel.php?id=" + tabid + "&prmcontnm=" + prmcontnm + "&suplrtyp=" + suplrtyp + "&companynm=" + companynm + "&sname=" + sname + "&fullname=" + fullname);
    }

    function downloadexcel_all() {
        var tabvalue = $('#currentstatus').val();
        if (tabvalue == '') {
            var tabid = '10';
        } else {
            var tabid = tabvalue;
        }
        window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/mng_lcl_supplier_excel_all.php?id=" + tabid);
    }
</script>

<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .dropdown-menu {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
    }

    #listing_tableID th,
    #listing_tableID td {
        display: none;
    }

    #listing_tableID th.actv,
    #listing_tableID td.actv {
        display: table-cell;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        box-sizing: border-box;
        display: inline-block;
        min-width: 1.5em;
        padding: 0px !important;
        margin-left: 2px;
        text-align: center;
        cursor: pointer;
        color: #333 !important;
        border: 1px solid transparent;
        border-radius: 2px;
    }
</style>
<?php
// if (isset($_GET['id'])) // Status query
// {
//     $id = $_GET['id'];
//     $cust_status = $_GET['cust_status'];
//     $del = "UPDATE `fin_customers` SET `cust_status`='$cust_status' WHERE `id`=" . $id;
//     $delsql = mysqli_query($con, $del);
//     if ($delsql) {
//         //Telegram Notifacation for Customer Status update
//         require_once('customer_notification.php');
//         if ($cust_status == 1) {
//             CustomerApproveNotification($con, $id);
//         } else {
//             CustomerRejectNotification($con, $id);
//         }
//         $delmsg = "Customer Status updated Successfully.";
//     }
// }
?>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <?php
                            // all tab count
                            $deptdetails = mysqli_query($con, "SELECT prj_state.sname, prj_state.id AS state_id, mstr_emp.fullname, mstr_emp.id AS emp_id FROM fin_local_supplier INNER JOIN prj_state ON fin_local_supplier.supplyplace = prj_state.id INNER JOIN mstr_emp ON fin_local_supplier.created_by = mstr_emp.id WHERE fin_local_supplier.status = '1' ");
                            $deptcount = mysqli_num_rows($deptdetails);
                            //approve tab count 
                            $aprvddetails = mysqli_query($con, "SELECT prj_state.sname, prj_state.id AS state_id, mstr_emp.fullname, mstr_emp.id AS emp_id FROM fin_local_supplier INNER JOIN prj_state ON fin_local_supplier.supplyplace = prj_state.id INNER JOIN mstr_emp ON fin_local_supplier.created_by = mstr_emp.id WHERE fin_local_supplier.status = '1' AND fin_local_supplier.isapprove IN ('1')");
                            $aprvcount = mysqli_num_rows($aprvddetails);
                            //pending tab count
                            $pendingdetails = mysqli_query($con, "SELECT prj_state.sname, prj_state.id AS state_id, mstr_emp.fullname, mstr_emp.id AS emp_id FROM fin_local_supplier INNER JOIN prj_state ON fin_local_supplier.supplyplace = prj_state.id INNER JOIN mstr_emp ON fin_local_supplier.created_by = mstr_emp.id WHERE fin_local_supplier.status = '1' AND fin_local_supplier.isapprove IN ('0')");
                            $pendcount = mysqli_num_rows($pendingdetails);

                            // reject tab count
                            $rejectdetails = mysqli_query($con, "SELECT prj_state.sname, prj_state.id AS state_id, mstr_emp.fullname, mstr_emp.id AS emp_id FROM fin_local_supplier INNER JOIN prj_state ON fin_local_supplier.supplyplace = prj_state.id INNER JOIN mstr_emp ON fin_local_supplier.created_by = mstr_emp.id WHERE fin_local_supplier.status = '1' AND fin_local_supplier.isapprove IN ('2')");
                            $rejectcount = mysqli_num_rows($rejectdetails);
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All<span class="badge"><?= $deptcount; ?></span></a></li>
                                <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Approved<span class="badge"><?= $aprvcount; ?></span></a></li>
                                <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">pending<span class="badge"><?= $pendcount; ?></a></li>
                                <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false" onclick="tabfunction('2')">Reject<span class="badge"><?= $rejectcount; ?></a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Manage Local Supplier</h4>
                        </div>
                        <div lass=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel()"></i></a>
                                <a href="addcustomer.php" class="btn btn-primary btn-xs fw-bolder">Add Local Supplier</a>
                                <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="panel-heading">
                                <div class="row">
                                    <input type="hidden" id="currentstatus" value="">

                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="pname">Supplier Name:</label>
                                            <select name="prmcontnm" id="prmcontnm" class="form-control">
                                                <option class="w3-opacity" value=""> Select Supplier Name </option>
                                                <?php
                                                $suplrnm = mysqli_real_escape_string($con, $_GET['lname']);
                                                $result = mysqli_query($con, "SELECT * FROM `fin_local_supplier`  WHERE `status`='1' GROUP BY prmcontnm ");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->prmcontnm . '">' . $fetch->prmcontnm . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="Supplier_type">Supplier Type :</label>
                                            <select class="form-control " name="suplrtyp" id="suplrtyp">
                                                <option class="w3-opacity" value=""> Supplier Type </option>
                                                <?php

                                                $result = mysqli_query($con, "SELECT * FROM `fin_local_supplier`  WHERE `status`='1'  GROUP BY suplrtyp");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->suplrtyp . '">' . $fetch->suplrtyp . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="Company_name">Company Name:</label>
                                            <select class="form-control " name="companynm" id="companynm">
                                                <option class="w3-opacity" value=""> Company Name </option>
                                                <?php

                                                $result = mysqli_query($con, "SELECT * FROM `fin_local_supplier`  WHERE `status`='1' GROUP BY companynm ");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->companynm . '">' . $fetch->companynm . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="Supply_place">Supply place:</label>
                                            <select class="form-control " name="sname" id="sname">
                                                <option class="w3-opacity" value="">Supply place</option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT prj_state.id, prj_state.sname FROM prj_state  JOIN fin_local_supplier ON prj_state.id = fin_local_supplier.supplyplace GROUP BY `sname`");

                                                while ($fetch = mysqli_fetch_object($result)) {
                                                    echo '<option value="' . $fetch->sname  . '">' . $fetch->sname  . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="fullname">Created By:</label>
                                            <select class="form-control " name="fullname" id="fullname">
                                                <option class="w3-opacity" value="">Created By </option>
                                                <?php
                                                $result = mysqli_query($con, "SELECT z.`fullname`,z.`id` FROM `fin_local_supplier` x,`mstr_emp` z WHERE x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY z.`fullname`");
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
                                                    <th> Sl NO. </th>
                                                    <th> Supplier Name </th>
                                                    <th> Supplier Type </th>
                                                    <th> Company Name </th>
                                                    <th> Supply Place </th>
                                                    <th> Created By </th>
                                                    <th> Approval Status </th>
                                                    <th> Operations </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' GROUP BY x.`id` ASC ");

                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->suplrtyp; ?></td>
                                                        <td><?php echo $fetch->companynm; ?></td>
                                                        <?php
                                                        $fetchcnt = mysqli_num_rows($result);
                                                        if ($fetchcnt != '') {
                                                            $pos = $fetch->sname;
                                                        } else {
                                                            $pos = "NA";
                                                        }
                                                        ?>
                                                        <td><?php echo $pos; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td>
                                                            <?php
                                                            if ($fetch->isapprove == '1') {
                                                                echo '<button href="" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button>';
                                                            } elseif ($fetch->isapprove == '0') {
                                                                echo '<button href="" data-toggle="tab" aria-expanded="false" class="btn btn-warning">Pending</button>';
                                                            } elseif ($fetch->isapprove == '2') {
                                                                echo '<button href="" data-toggle="tab" aria-expanded="false" class="btn btn-danger">Reject</button>';
                                                            } else {
                                                                echo "Not Defined";
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <a href="viewlocalsuplr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
                                                } ?>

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
                                                    <th> Sl NO. </th>
                                                    <th> Supplier Name </th>
                                                    <th> Supplier Type </th>
                                                    <th> Company Name </th>
                                                    <th> Supply Place </th>
                                                    <th> Created By </th>
                                                    <th> Approval Status </th>
                                                    <th> Operations </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`isapprove`='1' GROUP BY x.`id` ASC ");

                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->suplrtyp; ?></td>
                                                        <td><?php echo $fetch->companynm; ?></td>
                                                        <?php
                                                        $fetchcnt = mysqli_num_rows($result);
                                                        if ($fetchcnt != '') {
                                                            $pos = $fetch->sname;
                                                        } else {
                                                            $pos = "NA";
                                                        }
                                                        ?>
                                                        <td><?php echo $pos; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button></td>
                                                        <td>
                                                            <a href="viewlocalsuplr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>VIEW</b></a>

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
                                                    <th> Sl NO. </th>
                                                    <th> Supplier Name </th>
                                                    <th> Supplier Type </th>
                                                    <th> Company Name </th>
                                                    <th> Supply Place </th>
                                                    <th> Created By </th>
                                                    <th> Approval Status </th>
                                                    <th> Operations </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`isapprove`='0' GROUP BY x.`id` ASC ");

                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->suplrtyp; ?></td>
                                                        <td><?php echo $fetch->companynm; ?></td>
                                                        <?php
                                                        $fetchcnt = mysqli_num_rows($result);
                                                        if ($fetchcnt != '') {
                                                            $pos = $fetch->sname;
                                                        } else {
                                                            $pos = "NA";
                                                        }
                                                        ?>
                                                        <td><?php echo $pos; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><button href="#tab-info-2" data-toggle="tab" aria-expanded="false" class="btn btn-warning">Pending</button></td>
                                                        <td>
                                                            <a href="addcustomer.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                            <a href="viewlocalsuplr.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                        </td>
                                                    </tr>
                                                <?php $i++;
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
                                                    <th>Sl NO.</th>
                                                    <th>Supplier Name</th>
                                                    <th>Supplier Type</th>
                                                    <th>Company Name</th>
                                                    <th>Supply Place</th>
                                                    <th>Created By</th>
                                                    <th>Approval Status</th>
                                                    <th>Operations</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $result = mysqli_query($con, "SELECT x.*, y.`sname`, z.`fullname` FROM `fin_local_supplier` x, `prj_state` y, `mstr_emp` z WHERE x.`supplyplace`=y.`id` AND x.`created_by`=z.`id` AND x.`status`= '1' AND x.`isapprove`='2' GROUP BY x.`id` ASC");
                                                $total_results = mysqli_num_rows($result);

                                                if ($total_results == 0) // Set For Record Not Found 
                                                {
                                                    $Error_message = "NO RECORDS FOUND.";
                                                }

                                                $i = 1;
                                                while ($fetch = mysqli_fetch_object($result)) {
                                                ?>
                                                    <tr>
                                                    <td><?php echo $i; ?></td>
                                                        <td><?php echo $fetch->prmcontnm; ?></td>
                                                        <td><?php echo $fetch->suplrtyp; ?></td>
                                                        <td><?php echo $fetch->companynm; ?></td>
                                                        <?php
                                                        $fetchcnt = mysqli_num_rows($result);
                                                        if ($fetchcnt != '') {
                                                            $pos = $fetch->sname;
                                                        } else {
                                                            $pos = "NA";
                                                        }
                                                        ?>
                                                        <td><?php echo $pos; ?></td>
                                                        <td><?php echo $fetch->fullname; ?></td>
                                                        <td><button href="#tab-info-3" data-toggle="tab" aria-expanded="false" class="btn btn-danger">Reject</button></td>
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

<script type="text/javascript">
    $(document).ready(function() {
        $('#filter').click(function() { //for filter
            if ($('#currentstatus').val() == '') {
                var currentstatus = 10;
            } else {
                var currentstatus = $('#currentstatus').val();
            }
            var prmcontnm = $('#prmcontnm').val();
            var suplrtyp = $('#suplrtyp').val();
            var companynm = $('#companynm').val();
            var sname = $('#sname').val();
            var fullname = $('#fullname').val();
            $.ajax({
                url: "mnglclsuplrfilter.php",
                method: "POST",
                data: {
                    
                    prmcontnm: prmcontnm,
                    suplrtyp: suplrtyp,
                    companynm: companynm,
                    sname: sname,
                    fullname: fullname,
                    currentstatus: currentstatus
                },
                success: function(response) {
                    if (response == 5) {
                        alert('Please Select At least One option');
                    } else {
                        if (currentstatus == 1) {
                            $("#tab-info-1 #filterdata").html(response);
                            $('#data_Tbl').DataTable({
                                "pagingType": "full_numbers",
                                "searching": false
                            });
                        } else if (currentstatus == 0) {
                            $("#tab-info-2 #filterdata2").html(response);
                            $('#data_Tbl1').DataTable({
                                "pagingType": "full_numbers",
                                "searching": false
                            });
                        } else if (currentstatus == 2) {
                            $("#tab-info-3 #filterdata3").html(response);
                            $('#data_Tbl2').DataTable({
                                "pagingType": "full_numbers",
                                "searching": false
                            });
                        } else if (currentstatus == 10) {
                            $("#tab-info-4 #filterdata4").html(response);
                            $('#data_Tbl3').DataTable({
                                "pagingType": "full_numbers",
                                "searching": false
                            });
                        }
                    }

                }
            });
        });
    });
</script>