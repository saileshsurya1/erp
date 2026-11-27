<?php
//require_once('../auth.php');
require_once('../config.php');
require_once('../new_header.php');

if (isset($_GET['id'])) // Delete query
{
    $id = $_GET['id'];
    $del = "UPDATE `fin_bank` SET `status`='0' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
    if ($delsql) {
        $delmsg = "Bank Name Deleted Successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Manage Bank : Suryam Group</title>
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.12.1/datatables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css" />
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

    </script>
    <!-- script and css for search select box -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>

    <script>
        $(document).ready(function() {

            $('#allbank_table').DataTable({
                dom: 'lBfrtip',
                scrollY: 400,
                scrollX: true,
                buttons: [{
                        extend: 'copy'
                    },
                    {
                        extend: 'csv'
                    },
                    {
                        extend: 'excel'
                    },
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        pageSize: 'LEGAL'
                    },
                    {
                        extend: 'print',
                        customize: function(win) {
                            $(win.document.body).addClass('white-bg');
                            $(win.document.body).css('font-size', '10px');
                            $(win.document.body).find('table')
                                .addClass('compact')
                                .css('font-size', 'inherit');
                        }
                    }
                ]
            });
        });

        function tabfunction(val) {
            document.getElementById('currentstatus').value = val;
        }

        function downloadexcel() {
            var tabvalue = $('#currentstatus').val();
            var organisation = $('#organisation').val();
            var branch = $('#branch').val();
            var accnum = $('#accnum').val();
            var fullname = $('#fullname').val();
            if (tabvalue == '') {
                var tabid = '10';
            } else {
                var tabid = tabvalue;
            }
            window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/mngbankaccount_excel.php?id=" + tabid + "&organisation=" + organisation + "&branch=" + branch + "&accnum=" + accnum + "&fullname=" + fullname);
        }

        function downloadexcel_all() {
            var tabvalue = $('#currentstatus').val();
            if (tabvalue == '') {
                var tabid = '10';
            } else {
                var tabid = tabvalue;
            }
            window.location.replace("<?php echo SITE_URL; ?>/basic/master_fin/mngbankaccount_all_excel.php?id=" + tabid);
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
</head>

<?php
if (isset($_GET['id'])) // Status query
{
    $id = $_GET['id'];
    $status = $_GET['status'];
    $del = "UPDATE `fin_bank` SET `status`='$status' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
    if ($delsql) {
        //Telegram Notifacation for Customer Status update
        require_once('customer_notification.php');
        if ($status == 1) {
            CustomerApproveNotification($con, $id);
        } else {
            CustomerRejectNotification($con, $id);
        }
        $delmsg = "Customer Status updated Successfully.";
    }
}
?>

<body>
    <div id="page-wrapper">
        <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                    <div class="panel tabbed-panel panel-info">
                        <div class="panel-heading clearfix p-0">
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                                <ul class="nav nav-tabs">
                                    <li class="active"><a href="#tab-info-4" data-toggle="tab" aria-expanded="true" onclick="tabfunction('10')">All</a></li>
                                    <li class=""><a href="#tab-info-1" data-toggle="tab" aria-expanded="false" onclick="tabfunction('1')">Approved</a></li>
                                    <li class=""><a href="#tab-info-2" data-toggle="tab" aria-expanded="false" onclick="tabfunction('0')">pending</a></li>
                                    <li class=""><a href="#tab-info-3" data-toggle="tab" aria-expanded="false" onclick="tabfunction('3')">Cancelled</a></li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <h4 class="fw-bolder text-center">Manage Bank Account Number</h4>
                            </div>
                            <div lass=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                <div class="list_icon text-right mr-1">
                                    <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                    <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;" onclick="downloadexcel()"></i></a>
                                    <a href="addbank.php" class="btn btn-primary btn-xs fw-bolder">ADD BANK ACCOUNT</a>
                                    <a href="javascript:history.back(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>

                                    <?php if (isset($delmsg)) {
                                        echo "<i style=color:#D71313;>" . $delmsg . "</i>";
                                    } ?>
                                </div>
                            </div>
                        </div>

                        <div class="panel-body p-0">
                            <div class="tab-content">
                                <div class="panel-heading">

                                    <div class="row">
                                        <form name='search' method='get' action="">
                                            <input type="hidden" id="currentstatus" value="">

                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Organisation Name</label>
                                                    <select name="organisation" id="organisation" class="form-control">
                                                        <?php
                                                        ?>
                                                        <option value="">-- Select Bank Name-- </option>
                                                        <?php
                                                        $dptqry = "SELECT * FROM `prj_organisation` where `status`='1' AND id != 0 ORDER BY `organisation`";
                                                        $fetdptqry = mysqli_query($con, $dptqry);
                                                        while ($fetch = mysqli_fetch_object($fetdptqry)) {
                                                            echo '<option value="' . $fetch->organisation . '">' . $fetch->organisation . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Branch Name</label>
                                                    <input type='text' name='branch' id="branch" placeholder='Search Branch' autocomplete='off' class="form-control branch" value="<?php if (isset($_GET['branch'])) {
                                                                                                                                                                                        echo $_GET['branch'];
                                                                                                                                                                                    } ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Account Number</label>
                                                    <input type='text' name='accnum' id="accnum" placeholder='Search Account Number' autocomplete='off' class="form-control branch" value="<?php if (isset($_GET['accnum'])) {
                                                                                                                                                                                                echo $_GET['accnum'];
                                                                                                                                                                                            } ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="pname">Created By</label>

                                                    <select name="fullname" id="fullname" class="form-control ">
                                                        <option class="w3-opacity" value="">--- Select name ---</option>
                                                        <?php
                                                        $result = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `status`='1' order by `fullname` ASC");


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
                                        </form>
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
                                                        <th>Organisation</th>
                                                        <th>Bank Name</th>
                                                        <th>Branch</th>
                                                        <th>Account Number</th>
                                                        <th>Location</th>
                                                        <th>Account Opening Document</th>
                                                        <th>Status</th>
                                                        <th>Pending Status</th>
                                                        <th>Created By</th>
                                                        <th>Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation FROM fin_bank x,`fin_location` y, `prj_organisation` z WHERE x.`location`= y.`id` AND x.`orgname` = z.`id` ORDER BY x.id DESC");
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
                                                            <td><?php echo $fetch->organisation; ?></td>
                                                            <td><?php
                                                                $slctnkm = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                                                                $fetnknm = mysqli_fetch_object($slctnkm);
                                                                echo $fetnknm->bankname;
                                                                ?></td>
                                                            <td><?php echo $fetch->branch; ?></td>
                                                            <td><?php echo $fetch->accnum; ?></td>
                                                            <td><?php echo $fetch->lname; ?></td>
                                                            <td>
                                                                <?php
                                                                if (!empty($fetch->account_doc)) {
                                                                    $accfile = $fetch->account_doc;
                                                                    foreach (explode(',', $accfile) as $newaccfile) {
                                                                ?>
                                                                        <a href="uploads/<?php echo $newaccfile; ?>" target="_blank" p-3><?= $newaccfile; ?>
                                                                        </a>
                                                                        <br><br>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo "Not Available";
                                                                }
                                                                ?>
                                                            </td>

                                                            <td><?php if ($fetch->status == 1) {
                                                                    echo '<button href="" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button>';
                                                                } else if ($fetch->status == 0) {
                                                                    echo '<button href="" data-toggle="tab" aria-expanded="false" class="btn btn-warning">Waiting For Approval</button>';
                                                                } else if ($fetch->status == 2) {
                                                                    echo '<button href="" data-toggle="tab" aria-expanded="false" class="btn btn-warning">Waiting For Approval</button>';
                                                                } else {
                                                                    echo '<button href="" data-toggle="tab" aria-expanded="false" class="btn btn-danger">Cancelled</button>';
                                                                } ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($fetch->status == 0) {
                                                                    echo "Pending With Samarendra Sangram Singh";
                                                                } elseif ($fetch->status == 2) {
                                                                    echo "Pending With Kamlesh K Singh";
                                                                } elseif ($fetch->status == 1) {
                                                                    echo "Approved By Kamlesh K Singh";
                                                                } else {
                                                                    echo "Cancelled";
                                                                } ?>
                                                            </td>
                                                            <td><?php
                                                                if ($fetch->created_by != '') {
                                                                    $emps = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                                                    $fetche = mysqli_fetch_object($emps);
                                                                    echo $fetche->fullname;
                                                                } else {
                                                                    echo "Not Available";
                                                                }

                                                                ?>
                                                            </td>
                                                            <td class="d-flex">
                                                                <a href="viewbankaccount.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs mr-1"><b>View</b></a>
                                                                <?php
                                                                if ($fetch->created_by == $_SESSION['ERP_SESS_ID'] || $fetch->status == 0) { ?>
                                                                    <a href="addbank.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                    <?php $i++;
                                                    } ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
                                                    }
                                                    ?>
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
                                                        <th>Organisation</th>
                                                        <th>Bank Name</th>
                                                        <th>Branch</th>
                                                        <th>Account Number</th>
                                                        <th>Location</th>
                                                        <th>Account Opening Document</th>
                                                        <th>Status</th>
                                                        <th>Pending Status</th>
                                                        <th>Created By</th>
                                                        <th>Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $result = mysqli_query($con, "SELECT x.*,y.`lname`,z.`organisation` FROM `fin_bank` x, `fin_location` y, `prj_organisation` z WHERE x.`location`= y.`id` AND x.`orgname` = z.`id` AND x.`status`= '1' ORDER BY x.id DESC");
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
                                                            <td><?php echo $fetch->organisation; ?></td>
                                                            <td><?php
                                                                $slctnkm = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                                                                $fetnknm = mysqli_fetch_object($slctnkm);
                                                                echo $fetnknm->bankname;
                                                                ?></td>
                                                            <td><?php echo $fetch->branch; ?></td>
                                                            <td><?php echo $fetch->accnum; ?></td>
                                                            <td><?php echo $fetch->lname; ?></td>
                                                            <td>
                                                                <?php
                                                                if (!empty($fetch->account_doc)) {
                                                                    $accfile = $fetch->account_doc;
                                                                    foreach (explode(',', $accfile) as $newaccfile) {
                                                                ?>
                                                                        <a href="uploads/<?php echo $newaccfile; ?>" target="_blank" p-3><?= $newaccfile; ?>
                                                                        </a>
                                                                        <br><br>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo "Not Available";
                                                                }
                                                                ?>
                                                            </td>
                                                            <td><button href="#tab-info-1" data-toggle="tab" aria-expanded="true" class="btn btn-success">Approved</button></td>
                                                            <td>
                                                                <?php
                                                                if ($fetch->status == 0) {
                                                                    echo "Pending With Samarendra Sangram Singh";
                                                                } elseif ($fetch->status == 2) {
                                                                    echo "Pending With Kamlesh K Singh";
                                                                } elseif ($fetch->status == 1) {
                                                                    echo "Approved By Kamlesh K Singh";
                                                                } elseif ($fetch->status == 3) {
                                                                    echo "Cancelled";
                                                                } ?>
                                                            </td>
                                                            <td><?php
                                                                if ($fetch->created_by != '') {
                                                                    $emps = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                                                    $fetche = mysqli_fetch_object($emps);
                                                                    echo $fetche->fullname;
                                                                } else {
                                                                    echo "Not Available";
                                                                }

                                                                ?>
                                                            </td>
                                                            <td>
                                                                <a href="viewbankaccount.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs" style="margin-right:20px;"><b>View</b></a>
                                                                <?php
                                                                if ($fetch->created_by == $_SESSION['ERP_SESS_ID'] || $fetch->status == 0) { ?>
                                                                    <a href="addbank.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                    <?php $i++;
                                                    } ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
                                                    }
                                                    ?>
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
                                                        <th>Organisation</th>
                                                        <th>Bank Name</th>
                                                        <th>Branch</th>
                                                        <th>Account Number</th>
                                                        <th>Location</th>
                                                        <th> Account Opening Document</th>
                                                        <th>Status</th>
                                                        <th>Pending Status</th>
                                                        <th>Created By</th>
                                                        <th>Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation FROM `fin_bank` x, `fin_location` y, `prj_organisation` z WHERE x.`location`= y.`id` AND x.`orgname` = z.`id` AND x.`status`= '0' ORDER BY x.id DESC");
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
                                                            <td><?php echo $fetch->organisation; ?></td>
                                                            <td><?php
                                                                $slctnkm = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                                                                $fetnknm = mysqli_fetch_object($slctnkm);
                                                                echo $fetnknm->bankname;
                                                                ?></td>
                                                            <td><?php echo $fetch->branch; ?></td>
                                                            <td><?php echo $fetch->accnum; ?></td>
                                                            <td><?php echo $fetch->lname; ?></td>
                                                            <td>
                                                                <?php
                                                                if (!empty($fetch->account_doc)) {
                                                                    $accfile = $fetch->account_doc;
                                                                    foreach (explode(',', $accfile) as $newaccfile) {
                                                                ?>
                                                                        <a href="uploads/<?php echo $newaccfile; ?>" target="_blank" p-3><?= $newaccfile; ?>
                                                                        </a>
                                                                        <br><br>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo "Not Available";
                                                                }
                                                                ?>
                                                            </td>
                                                            <td><button href="#tab-info-2" data-toggle="tab" aria-expanded="false" class="btn btn-warning">Waiting For Approval</button></td>
                                                            <td>
                                                                <?php
                                                                if ($fetch->status == 0) {
                                                                    echo "Pending With Samarendra Sangram Singh";
                                                                } elseif ($fetch->status == 2) {
                                                                    echo "Pending With Kamlesh K Singh";
                                                                } elseif ($fetch->status == 1) {
                                                                    echo "Approved By Kamlesh K Singh";
                                                                } elseif ($fetch->status == 3) {
                                                                    echo "Cancelled";
                                                                } ?>
                                                            </td>
                                                            <td><?php
                                                                if ($fetch->created_by != '') {
                                                                    $emps = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                                                    $fetche = mysqli_fetch_object($emps);
                                                                    echo $fetche->fullname;
                                                                } else {
                                                                    echo "Not Available";
                                                                }

                                                                ?>
                                                            </td>
                                                            <td>
                                                                <a href="viewbankaccount.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs" style="margin-right:20px;"><b>View</b></a>
                                                                <?php
                                                                if ($fetch->created_by == $_SESSION['ERP_SESS_ID'] || $fetch->status == 0) { ?>
                                                                    <a href="addbank.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                    <?php $i++;
                                                    } ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!------------------- Pending Assignment End ------------------->

                                <!------------------- cancel Assignment Table ------------------->
                                <div class="tab-pane fade" id="tab-info-3">
                                    <div class="tab-content" id="filterdata3">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered" id="data_Tbl2">
                                                <thead>
                                                    <tr class="bg-dark">
                                                        <th>SL.NO</th>
                                                        <th>Organisation</th>
                                                        <th>Bank Name</th>
                                                        <th>Branch</th>
                                                        <th>Account Number</th>
                                                        <th>Location</th>
                                                        <th> Account Opening Document</th>
                                                        <th>Status</th>
                                                        <th>Pending Status</th>
                                                        <th>Created By</th>
                                                        <th>Operations</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $result = mysqli_query($con, "SELECT x.*,y.lname,z.organisation FROM fin_bank x,`fin_location` y, `prj_organisation` z WHERE x.`location`= y.`id` AND x.`orgname` = z.`id` AND x.`status`= '3' ORDER BY x.id DESC");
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
                                                            <td><?php echo $fetch->organisation; ?></td>
                                                            <td>
                                                                <?php
                                                                $slctnkm = mysqli_query($con, "SELECT `bankname` FROM `fin_bankname` WHERE `id`='$fetch->nickname'");
                                                                $fetnknm = mysqli_fetch_object($slctnkm);
                                                                echo $fetnknm->bankname; ?>
                                                            </td>
                                                            <td><?php echo $fetch->branch; ?></td>
                                                            <td><?php echo $fetch->accnum; ?></td>
                                                            <td><?php echo $fetch->lname; ?></td>
                                                            <td>
                                                                <?php
                                                                if (!empty($fetch->account_doc)) {
                                                                    $accfile = $fetch->account_doc;
                                                                    foreach (explode(',', $accfile) as $newaccfile) {
                                                                ?>
                                                                        <a href="uploads/<?php echo $newaccfile; ?>" target="_blank" p-3><?= $newaccfile; ?>
                                                                        </a>
                                                                        <br><br>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo "Not Available";
                                                                }
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <button href="#tab-info-3" data-toggle="tab" aria-expanded="false" class="btn btn-danger">Cancelled</button>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                if ($fetch->status == 0) {
                                                                    echo "Pending With Samarendra Sangram Singh";
                                                                } elseif ($fetch->status == 2) {
                                                                    echo "Pending With Kamlesh K Singh";
                                                                } elseif ($fetch->status == 1) {
                                                                    echo "Approved By Kamlesh K Singh";
                                                                } elseif ($fetch->status == 3) {
                                                                    echo "Cancelled";
                                                                } ?>
                                                            </td>
                                                            <td><?php
                                                                if ($fetch->created_by != '') {
                                                                    $emps = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                                                    $fetche = mysqli_fetch_object($emps);
                                                                    echo $fetche->fullname;
                                                                } else {
                                                                    echo "Not Available";
                                                                }

                                                                ?>
                                                            </td>
                                                            <td>
                                                                <a href="viewbankaccount.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-info btn-xs" style="margin-right:20px;"><b>View</b></a>
                                                                <?php
                                                                if ($fetch->created_by == $_SESSION['ERP_SESS_ID'] || $fetch->status == 0) { ?>
                                                                    <a href="addbank.php?id=<?php echo $fetch->id; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                    <?php $i++;
                                                    } ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='14'> $Error_message </td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!------------------- cancel Assignment End ------------------->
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
                // var from_date = $('#from_date').val();
                // var to_date = $('#to_date').val();
                var organisation = $('#organisation').val();
                var branch = $('#branch').val();
                var accnum = $('#accnum').val();
                var fullname = $('#fullname').val();
                $.ajax({
                    url: "mngbankaccount_filter.php",
                    method: "POST",
                    data: {

                        organisation: organisation,
                        branch: branch,
                        accnum: accnum,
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
                            } else if (currentstatus == 3) {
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

</body>

</html>