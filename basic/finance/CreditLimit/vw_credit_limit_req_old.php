<?php
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php error_reporting(0);  ?>
<?php
if (isset($_GET['del_id'])) // Delete query
{
    $id = $_GET['del_id'];
    $del = "UPDATE `main_client_add` SET `status`='0' WHERE `id`=" . $id;
    $delsql = mysqli_query($con, $del);
    if ($delsql) {
        $delmsg = "Deleted Successfully.";
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <title>Manage Credit Limit : Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">



    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
        <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="../../images/favicon.png" />
    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- // -->

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>

    <script>
        $(document).ready(function() {
            $('#maintain_table1,#maintain_table2,#maintain_table3,#maintain_table4,#maintain_table5').DataTable({
                responsive: true,
                pagingType: "full_numbers",
                stateSave: true,
                "bDestroy": true
            });
        });
    </script>
    <style>
        @import url(https://fonts.googleapis.com/css?family=Lato:400,900,700,300);

        .heading4 {
            font-size: 18px;
            font-weight: 400;
            font-family: 'Lato', sans-serif;
            color: #111111;
            margin: 0px 0px 5px 0px;
        }

        .heading1 {
            font-size: 30px;
            line-height: 20px;
            font-family: 'Lato', sans-serif;
            text-transform: uppercase;
            color: #1b2834;
            font-weight: 900;
        }

        .content-quality {
            float: left;
            width: 193px;
        }

        .content-quality p {
            margin-left: 10px;
            font-family: 'Open Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            line-height: 17px;
        }

        .content-quality p span {
            display: block;
        }

        .tabtop li a {
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            color: #1b2834;
            border-radius: 0px;
            margin-right: 22.008px;
            border: 1px solid #ebebeb !important;
        }

        .tabtop .active a:before {
            content: "";
            position: absolute;
            top: 15px;
            left: 82px;
            color: #e31837;
            font-size: 30px;
        }

        .tabtop li a:hover {
            color: #e31837 !important;
            text-decoration: none;
        }

        .tabtop .active a:hover {
            color: #fff !important;
        }

        .tabtop .active a {
            background-color: #5cb85c !important;
            color: #FFF !important;
        }

        .margin-tops {
            margin-top: 30px;
        }

        .tabtop li a:last-child {
            padding: 10px 22px;
        }

        .thbada {
            padding: 10px 28px !important;
        }

        section p {
            font-family: 'Lato', sans-serif;
        }

        .margin-tops4 {
            margin-top: 20px;
        }

        .tabsetting {
            border-top: 5px solid #ebebeb;
            padding-top: 6px;
        }

        .services {
            background-color: #d4d4d4;
            min-height: 710px;
            padding: 65px 0 27px 0;
        }

        .services a:hover {
            color: #000;
        }

        .services h1 {
            margin-top: 0px !important;
        }

        .heading-container p {
            font-family: 'Lato', sans-serif;
            text-align: center;
            font-size: 16px !important;
            text-transform: uppercase;
        }
    </style>

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

            <?php require_once('../../header.php'); // include Header Portion 
            ?>

            <?php require_once('../../menu.php'); // include Menu Portion 
            ?>

        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header"><b>VENDOR JOBORDER CREDIT LIMIT</b></h4>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <div class="panel-heading">
                <span>
                    <a href="vw_credit_limit_req.php" class="btn btn-default btn-md active"><b>JOBORDER VALUE</b></a>
                    <a href="vw_credit_limit_req_overall.php" class="btn btn-info btn-xs"><b>OVERALL LIMIT</b></a>
                </span>
            </div>
            <div class="panel-heading" style="height: 40px;">
                <span>

                    <button onClick='javascript:location.href="credit_limit_req_new.php"' class="btn btn-success btn-xs" style="font-weight: bold;">RAISE JOBORDER LIMIT REQUEST</button>
                </span>
            </div>
            <div class="row" style="margin-top:5px;">
                <?php if (isset($delmsg)) {
                    echo "<i style=color:#D71313;>" . $delmsg . "</i>";
                } ?>
                <!-- Body Starts Here -->
                <div class="tabbable-panel">
                    <div class="tabbable-line">
                        <ul class="nav nav-tabs tabtop">
                            <li class="active"><a href="#tab_default1" data-toggle="tab">ALL</a></li>
                            <li> <a href="#tab_default2" data-toggle="tab">MY PENDING</a></li>
                            <li> <a href="#tab_default4" data-toggle="tab">MY REQUEST</a></li>

                            <li> <a href="#tab_default3" data-toggle="tab">APPROVED</a></li>
                            <li> <a href="#tab_default5" data-toggle="tab">RECHECK</a></li>
                        </ul>
                        <div class="tab-content margin-tops">
                            <!-- /.row -->
                            <div class="tab-pane fade in active " id="tab_default1">
                                <div class="col-lg-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                        </div>
                                        <!-- /.panel-heading -->
                                        <div class="panel-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="maintain_table1">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center;">Sl.no</th>
                                                            <th style="text-align:center;">Vendor Name</th>
                                                            <th style="text-align:center;">JO No</th>
                                                            <th style="text-align:center;">Job Order Value</th>
                                                            <th style="text-align:center;">Credit %</th>
                                                            <th style="text-align:center;">Credit Amount</th>
                                                            <th style="text-align:center;">Created By</th>
                                                            <th style="text-align:center;">Created On</th>
                                                            <th style="text-align:center;">Status</th>
                                                            <th style="text-align:center;">Status Details</th>
                                                            <th style="text-align:center;">Operations</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php
                                                        if (isset($_GET['project_name'])) // For Search
                                                        {
                                                            $project_name = mysqli_real_escape_string($con, $_GET['project_name']); // Prevent SQL-Injection

                                                            $result = mysqli_query($con, "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`");
                                                        } else 
                                                        {
                                                        
                                                            $test = "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.`credit_type`='Joborder'  ORDER BY x.`id` DESC";
                                                            $result = mysqli_query($con, $test); // Modified later


                                                        }

                                                        $total_results = mysqli_num_rows($result);
                                                        if ($total_results == 0) // Set For Record Not Found 
                                                        {
                                                            $Error_message = "NO RECORDS FOUND";
                                                        }

                                                        $cnt = 1;
                                                        while ($fetchp = mysqli_fetch_object($result)) {
                                                        ?>
                                                            <tr>
                                                                <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->jo_no; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->job_value; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_credit_prcnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->gst_amount; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php
                                                                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetchp->created_by . "' ");
                                                                    $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                                                    echo $fetch_dpr_by->fullname;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php

                                                                    if ($fetchp->is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                                                                    } else if ($fetchp->is_approve == '1' && $fetchp->second_is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->second_is_approve == '1' && $fetchp->is_approve == '1') {
                                                                        echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td>-
                                                                    
                                                                </td>
                                                                <td nowrap style="text-align:center;">
                                                                    <a href="vw_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                                </td>
                                                            </tr>
                                                        <?php $cnt++;
                                                        } ?>

                                                    </tbody>
                                                </table>

                                            </div>
                                            <!-- /.table-responsive -->
                                        </div>
                                        <!-- /.panel-body -->
                                    </div>
                                    <!-- /.panel -->
                                </div>
                            </div>

                            <!-- /.row -->
                            <div class="tab-pane fade in " id="tab_default2">
                                <div class="col-lg-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">

                                        </div>
                                        <!-- /.panel-heading -->
                                        <div class="panel-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="maintain_table2">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center;">Sl.no</th>
                                                            <th style="text-align:center;">Vendor Name</th>
                                                            <th style="text-align:center;">JO No</th>
                                                            <th style="text-align:center;">Job Order Value</th>
                                                            <th style="text-align:center;">Credit %</th>
                                                            <th style="text-align:center;">Credit Amount</th>
                                                            <th style="text-align:center;">Created By</th>
                                                            <th style="text-align:center;">Created On</th>
                                                            <th style="text-align:center;">Status</th>
                                                            <th style="text-align:center;">Operations</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php
                                                        // Pagination

                                                        if ($_SESSION['ERP_SESS_ID'] == '82') {
                                                            $result1 = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.`credit_type`='Joborder' AND `is_approve` ='0' AND `second_is_approve`='0'  AND x.status ='1' ORDER BY x.`id` DESC");
                                                            // $result1 = mysqli_query($con,$test); // Modified later
                                                            $total_results = mysqli_num_rows($result1);
                                                        } elseif ($_SESSION['ERP_SESS_ID'] == '1') {
                                                            $result1 = mysqli_query($con, "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.`credit_type`='Joborder' AND `is_approve` ='1' AND `second_is_approve`='0' AND x.status ='1' ORDER BY x.`id` DESC");
                                                            // $result1 = mysqli_query($con,$test); // Modified later
                                                            $total_results = mysqli_num_rows($result1);
                                                        }

                                                        $total_results = mysqli_num_rows($result1);
                                                        if ($total_results == 0) // Set For Record Not Found 
                                                        {
                                                            $Error_message = "NO RECORDS FOUND";
                                                        }



                                                        $cnt = 1;
                                                        while ($fetchp = mysqli_fetch_object($result1)) {

                                                        ?>
                                                            <tr>
                                                                <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->jo_no; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->job_value; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_credit_prcnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->gst_amount; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php
                                                                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetchp->created_by . "' ");
                                                                    $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                                                    echo $fetch_dpr_by->fullname;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php

                                                                    if ($fetchp->is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                                                                    } else if ($fetchp->is_approve == '1' && $fetchp->second_is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->second_is_approve == '1' && $fetchp->is_approve == '1') {
                                                                        echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td nowrap style="text-align:center;">
                                                                    <a href="vw_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                                </td>
                                                            </tr>
                                                        <?php $cnt++;
                                                        } ?>

                                                    </tbody>
                                                </table>

                                            </div>
                                            <!-- /.table-responsive -->
                                        </div>
                                        <!-- /.panel-body -->
                                    </div>
                                    <!-- /.panel -->
                                </div>
                            </div>
                            <!-- /.row -->
                            <div class="tab-pane fade in " id="tab_default4">
                                <div class="col-lg-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">

                                        </div>
                                        <!-- /.panel-heading -->
                                        <div class="panel-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="maintain_table4">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center;">Sl.no</th>
                                                            <th style="text-align:center;">Vendor Name</th>
                                                            <th style="text-align:center;">JO No</th>
                                                            <th style="text-align:center;">Job Order Value</th>
                                                            <th style="text-align:center;">Credit %</th>
                                                            <th style="text-align:center;">Credit Amount</th>
                                                            <th style="text-align:center;">Created By</th>
                                                            <th style="text-align:center;">Created On</th>
                                                            <th style="text-align:center;">Status</th>
                                                            <th style="text-align:center;">Operations</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php
                                                        $test = "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.`credit_type`='Joborder' AND x.status ='1' AND x.created_by='$_SESSION[ERP_SESS_ID]' ORDER BY x.`id` DESC";
                                                        $result = mysqli_query($con, $test); // Modified later  
                                                        $total_results = mysqli_num_rows($result);
                                                        if ($total_results == 0) // Set For Record Not Found 
                                                        {
                                                            $Error_message = "NO RECORDS FOUND";
                                                        }

                                                        $cnt = 1;
                                                        while ($fetchp = mysqli_fetch_object($result)) {
                                                        ?>
                                                            <tr>
                                                                <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->jo_no; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->job_value; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_credit_prcnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->gst_amount; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php
                                                                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetchp->created_by . "' ");
                                                                    $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                                                    echo $fetch_dpr_by->fullname;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php

                                                                    if ($fetchp->is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                                                                    } else if ($fetchp->is_approve == '1' && $fetchp->second_is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->second_is_approve == '1' && $fetchp->is_approve == '1') {
                                                                        echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td nowrap style="text-align:center;">
                                                                    <a href="vw_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                    <?php if ($fetchp->is_approve == '2' || $fetchp->second_is_approve == '2') { ?>
                                                                        <a href="chng_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php $cnt++;
                                                        } ?>

                                                    </tbody>
                                                </table>

                                            </div>
                                            <!-- /.table-responsive -->
                                        </div>
                                        <!-- /.panel-body -->
                                    </div>
                                    <!-- /.panel -->
                                </div>
                            </div>

                            <!-- /.row -->
                            <div class="tab-pane fade in " id="tab_default3">
                                <div class="col-lg-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">

                                        </div>
                                        <!-- /.panel-heading -->
                                        <div class="panel-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="maintain_table3">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center;">Sl.no</th>
                                                            <th style="text-align:center;">Vendor Name</th>
                                                            <th style="text-align:center;">JO No</th>
                                                            <th style="text-align:center;">Job Order Value</th>
                                                            <th style="text-align:center;">Credit %</th>
                                                            <th style="text-align:center;">Credit Amount</th>
                                                            <th style="text-align:center;">Created By</th>
                                                            <th style="text-align:center;">Created On</th>
                                                            <th style="text-align:center;">Status</th>
                                                            <th style="text-align:center;">Operations</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php
                                                        // Pagination
                                                        if (isset($_GET['project_name'])) // For Search
                                                        {
                                                            $project_name = mysqli_real_escape_string($con, $_GET['project_name']); // Prevent SQL-Injection

                                                            $result = mysqli_query($con, "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`");
                                                        } else // For Normal
                                                        {
                                                            // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                                                            $test = "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.`credit_type`='Joborder' AND x.status ='1' AND x.`is_approve` ='1' AND x.`second_is_approve`='1' ORDER BY x.`id` DESC";
                                                            $result = mysqli_query($con, $test); // Modified later

                                                            // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                                                            // $fetchp=mysqli_fetch_object($resultp);

                                                        }

                                                        $total_results = mysqli_num_rows($result);
                                                        if ($total_results == 0) // Set For Record Not Found 
                                                        {
                                                            $Error_message = "NO RECORDS FOUND";
                                                        }

                                                        $cnt = 1;
                                                        while ($fetchp = mysqli_fetch_object($result)) {
                                                        ?> <tr>
                                                                <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->jo_no; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->job_value; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_credit_prcnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->gst_amount; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php
                                                                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetchp->created_by . "' ");
                                                                    $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                                                    echo $fetch_dpr_by->fullname;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php

                                                                    if ($fetchp->is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                                                                    } else if ($fetchp->is_approve == '1' && $fetchp->second_is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->second_is_approve == '1' && $fetchp->is_approve == '1') {
                                                                        echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td nowrap style="text-align:center;">
                                                                    <a href="vw_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>

                                                                </td>
                                                            </tr>
                                                        <?php $cnt++;
                                                        } ?>
                                                    </tbody>
                                                </table>

                                            </div>
                                            <!-- /.table-responsive -->
                                        </div>
                                        <!-- /.panel-body -->
                                    </div>
                                    <!-- /.panel -->
                                </div>
                            </div>
                            <div class="tab-pane fade in " id="tab_default5">
                                <div class="col-lg-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">

                                        </div>
                                        <!-- /.panel-heading -->
                                        <div class="panel-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="maintain_table5">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align:center;">Sl.no</th>
                                                            <th style="text-align:center;">Vendor Name</th>
                                                            <th style="text-align:center;">JO No</th>
                                                            <th style="text-align:center;">Job Order Value</th>
                                                            <th style="text-align:center;">Credit %</th>
                                                            <th style="text-align:center;">Credit Amount</th>
                                                            <th style="text-align:center;">Created By</th>
                                                            <th style="text-align:center;">Created On</th>
                                                            <th style="text-align:center;">Status</th>
                                                            <th style="text-align:center;">Operations</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php
                                                        if (isset($_GET['project_name'])) // For Search
                                                        {
                                                            $project_name = mysqli_real_escape_string($con, $_GET['project_name']); // Prevent SQL-Injection

                                                            $result = mysqli_query($con, "SELECT x.pname,y.*,a.spname FROM `prj_project` x , `prj_order` y, `prj_order_details` z, `prj_subproject` a WHERE x.`pname` LIKE '%$project_name%' AND x.id = y.project_name AND y.`unique_id` = z.`unique_id` AND z.`sp_name` = a.`id` AND y.status ='1' ORDER BY y.`id`");
                                                        } else // For Normal
                                                        {
                                                            // $result = mysqli_query($con,"SELECT * FROM `prj_project` WHERE `status`='1' ORDER BY `client_name` ASC limit $start,$limit"); // Original one
                                                            $test = "SELECT x.*,y.vendor_name FROM `prj_credit_lmt_vndr` x , `prj_vendor` y WHERE x.vndr_id = y.id AND x.`credit_type`='Joborder' AND x.status ='1' AND x.created_by='$_SESSION[ERP_SESS_ID]' AND (x.`is_approve`='2' OR x.`second_is_approve`='2') ORDER BY x.`id` DESC";
                                                            $result = mysqli_query($con, $test); // Modified later

                                                            // $resultp = mysqli_query($con,"SELECT x.*,y.* FROM `prj_project` x , `prj_order` y WHERE x.id = y.project_name AND `status`='1'");
                                                            // $fetchp=mysqli_fetch_object($resultp);

                                                        }

                                                        $total_results = mysqli_num_rows($result);
                                                        if ($total_results == 0) // Set For Record Not Found 
                                                        {
                                                            $Error_message = "NO RECORDS FOUND";
                                                        }

                                                        $cnt = 1;
                                                        while ($fetchp = mysqli_fetch_object($result)) {
                                                        ?>
                                                            <tr>
                                                                <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_name; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->jo_no; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->job_value; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->vendor_credit_prcnt; ?></td>
                                                                <td style="text-align:center;"><?php echo $fetchp->gst_amount; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php
                                                                    $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $fetchp->created_by . "' ");
                                                                    $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                                                                    echo $fetch_dpr_by->fullname;
                                                                    ?>
                                                                </td>
                                                                <td style="text-align:center;"><?php echo $fetchp->created_on; ?></td>
                                                                <td style="text-align:center;">
                                                                    <?php

                                                                    if ($fetchp->is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Sumit kumar</b>";
                                                                    } else if ($fetchp->is_approve == '1' && $fetchp->second_is_approve == '0') {
                                                                        echo "<b style='color:orange;'>Pending Form Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->second_is_approve == '1' && $fetchp->is_approve == '1') {
                                                                        echo "<b style='color:green;'>Approved By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '2') {
                                                                        echo "<b style='color:orange;'>Rechecked By Kamlesh K Singh</b>";
                                                                    } else if ($fetchp->is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Sumit kumar</b>";
                                                                    } else if ($fetchp->second_is_approve == '3') {
                                                                        echo "<b style='color:red;'>Rejected By Kamlesh K Singh</b>";
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td nowrap style="text-align:center;">
                                                                    <a href="vw_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-primary btn-xs"><b>View</b></a>
                                                                    <?php if ($fetchp->is_approve == '2' || $fetchp->second_is_approve == '2') { ?>
                                                                        <a href="chng_limit_req.php?id=<?php echo $fetchp->id; ?>&type=<?php echo $fetchp->credit_type; ?>" style="text-decoration:none;" class="btn btn-warning btn-xs"><b>Edit</b></a>
                                                                    <?php } ?>
                                                                </td>
                                                            </tr>
                                                        <?php $cnt++;
                                                        } ?>

                                                    </tbody>
                                                </table>

                                            </div>
                                            <!-- /.table-responsive -->
                                        </div>
                                        <!-- /.panel-body -->
                                    </div>
                                    <!-- /.panel -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- //Body Ends Here -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /#page-wrapper -->
            <?php require_once('../../footer.php'); ?>
        </div>
        <!-- /#wrapper -->



        <!-- Metis Menu Plugin JavaScript -->
        <script src="../../js/metisMenu.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../../js/startmin.js"></script>

</body>

</html>