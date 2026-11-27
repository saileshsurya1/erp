<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('function.php');
$empid = $_SESSION['ERP_SESS_ID'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <title>Job Order List: Suryam Group</title>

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
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->

    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>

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
            background-color: #e31837 !important;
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


    <!--//Clock-->
    <script>
        $(document).ready(function() {
            startclock();
        });
    </script>

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

            <?php require_once('../../header.php'); // include Header Portion 
            ?>

            <?php require_once('../../menu.php'); // include Menu Portion 
            ?>

        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header">Job Order Details List</h4>
                </div>
                <!-- /.col-lg-12 -->

            </div>

            <!-- /.row -->
            <div class="row">
                <!-- Body Starts Here -->

                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <ul class="nav nav-tabs tabtop">

                                <li class="active"> <a href="#tab_default1" data-toggle="tab">RUNNING &nbsp&nbsp&nbsp</a></li>
                                <li> <a href="#tab_default2" data-toggle="tab">CANCELLED &nbsp&nbsp&nbsp</a></li>
                                <li> <a href="#tab_default3" data-toggle="tab">CLOSED &nbsp&nbsp</a></li>
                                <li><a href="#tab_default4" data-toggle="tab">COMPLETED</a></li>

                            </ul>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <div class="tab-content margin-tops">
                                    <div class="tab-pane fade in active" id="tab_default1">
                                        <div class="col-md-12 table-responsive">
                                            <table id='proid' class="table table-striped" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th width="5%" style="text-align:center;">SL</th>
                                                        <th width="10%" style="text-align:center;">JO. Date</th>
                                                        <th width="10%" style="text-align:center;">JO. No</th>
                                                        <th width="10%" style="text-align:center;">Project</th>
                                                        <th width="10%" style="text-align:center;">Sub Project.</th>
                                                        <th width="15%" style="text-align:center;">Vendor Name</th>
                                                        <th width="20%" style="text-align:center;">Amount</th>
                                                        <th width="10%" style="text-align:center;">Approve status</th>
                                                        <th width="10%" style="text-align:center;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=0");

                                                    $total_results = mysqli_num_rows($result);
                                                    if ($total_results == 0) // Set For Record Not Found 
                                                    {
                                                        $Error_message = "NO RECORDS FOUND.";
                                                    }

                                                    $cnt = 1;
                                                    while ($fetchp = mysqli_fetch_object($result)) {
                                                        $jobid = $fetchp->id;
                                                        //$apv_dt = $fetchp->apv_dt;
                                                        $first_stage_approve = $fetchp->first_stage_approve;
                                                        $jon_cancel_first_stage = $fetchp->jon_cancel_first_stage;
                                                        $jon_cancel_sec_stage = $fetchp->jon_cancel_sec_stage;
                                                        $second_stage_approve = $fetchp->second_stage_approve;
                                                        $first_stage_approve_by = $fetchp->first_stage_approve_by;
                                                        $second_stage_approve_by = $fetchp->second_stage_approve_by;
                                                        $jon = $fetchp->jon;
                                                        $jondt = $fetchp->jondt;
                                                        $uniqval = $fetchp->uniqval;
                                                        $raise  = $fetchp->raise_reqs;

                                                        $jondts = date('d-m-Y', strtotime($jondt));

                                                        // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by

                                                        $ssq = mysqli_query($con, "select sub_proj_id,sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
                                                        while ($ro = mysqli_fetch_object($ssq)) {
                                                            $totval = $ro->tot;
                                                            $sub_id = $ro->sub_proj_id;

                                                            $get_subname = mysqli_query($con, "select * FROM prj_subproject where id='$sub_id'") or die($con);

                                                            $get_subprj = mysqli_fetch_object($get_subname);

                                                            $sub_name =  $get_subprj->spname;
                                                        }

                                                        $projnm = getDtls($con, 'pname', 'prj_project', 'id', $fetchp->proj_id);
                                                        $vendor = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fetchp->vendor);


                                                    ?>
                                                        <tr>
                                                            <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                            <td style="text-align:center;"><?php echo $jondts; ?></td>
                                                            <td style="text-align:center;"><?php echo $jon; ?></td>
                                                            <td style="text-align:center;"><?php echo $projnm; ?></td>
                                                            <td style="text-align:center;"><?php echo $sub_name; ?></td>
                                                            <td style="text-align:center;"><?php echo $vendor; ?></td>
                                                            <td style="text-align:center;"><?php echo number_format($totval, 2); ?></td>
                                                            <td style="text-align:center;">

                                                            <?php
                                                                $get_result = mysqli_query($con, "SELECT `work_value`  FROM `prj_dpr_subwork` WHERE  jo_no ='$jon'");
                                                                $get_data = mysqli_num_rows($get_result);
                                                                if ($get_data > 0) {
                                                                    $resw =  mysqli_query($con, "SELECT sum(`work_value`) as work FROM `prj_dpr_subwork` WHERE `jo_no`='$jon'");
                                                                    $reswq = mysqli_fetch_object($resw);
                                                                    $get_workv  = $reswq->work;
                                                                    if ($get_workv == $totval) {

                                                                ?>
                                                                        <span style="font-size:11px; color:green;">COMPLETE</span>
                                                                    <?php
                                                                    } else {
                                                                    ?>
                                                                        <span style="font-size:11px; color:green;">INPROGRESS</span>

                                                                    <?Php
                                                                    }
                                                                } else { ?>
                                                                    <span style="font-size:11px; color:red;">PENDING</span>

                                                                <?php  } ?>

                                                            </td>

                                                            <td nowrap style="text-align:center;">
                                                                <a href="job_order_report.php?id=<?= $jon; ?>" class="btn btn-success btn-xs"><b>View</b></a>
                                                                <?php
                                                                if ($raise != "0" &&  $jon_cancel_first_stage == '0' && $jon_cancel_sec_stage == '0') {
                                                                ?>
                                                                    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest generated</b></a>
                                                                <?php

                                                                } else if ($raise != "0" &&  $jon_cancel_first_stage == '1' && $jon_cancel_sec_stage == '1') {

                                                                ?>

                                                                    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest Aprrove</b></a>

                                                                <?php

                                                                } else if ($raise != "0" &&   $jon_cancel_first_stage == '2' || $jon_cancel_sec_stage == '2') {

                                                                ?>

                                                                    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest Rejected</b></a>

                                                                <?php

                                                                } else if ($raise != "0" &&  $jon_cancel_first_stage == '1' && $jon_cancel_sec_stage == '0') {

                                                                ?>

                                                                    <a href="javascript:void(0);" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel reuest Pass</b></a>

                                                                <?php

                                                                } else {
                                                                ?>

                                                                    <a href="job_order_cancelform.php?jid=<?= $jon; ?>" style="text-decoration:none;" class="btn btn-info btn-xs"><b>Cancel Reuest</b></a>

                                                                <?php
                                                                }
                                                                ?>

                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $cnt++;
                                                    }
                                                    ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!--- cancelled jo list -->
                                    <div class="tab-pane fade in" id="tab_default2">
                                        <div class="col-md-12 table-responsive">

                                            <table id='proid1' class="table table-striped" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th width="5%" style="text-align:center;">SL</th>
                                                        <th width="10%" style="text-align:center;">JO. Date</th>
                                                        <th width="10%" style="text-align:center;">JO. No</th>
                                                        <th width="10%" style="text-align:center;">Project</th>
                                                        <th width="10%" style="text-align:center;">Sub Project.</th>
                                                        <th width="15%" style="text-align:center;">Vendor Name</th>
                                                        <th width="20%" style="text-align:center;">Amount</th>
                                                        <th width="10%" style="text-align:center;">status</th>

                                                        <th width="10%" style="text-align:center;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=1");

                                                    $total_results = mysqli_num_rows($result);
                                                    if ($total_results == 0) // Set For Record Not Found 
                                                    {
                                                        //$Error_message="NO RECORDS FOUND.";
                                                    }

                                                    $cnt = 1;
                                                    while ($fetchp = mysqli_fetch_object($result)) {
                                                        $jobid = $fetchp->id;
                                                        //$apv_dt = $fetchp->apv_dt;
                                                        $first_stage_approve = $fetchp->first_stage_approve;
                                                        $second_stage_approve = $fetchp->second_stage_approve;
                                                        $first_stage_approve_by = $fetchp->first_stage_approve_by;
                                                        $second_stage_approve_by = $fetchp->second_stage_approve_by;

                                                        $jon = $fetchp->jon;
                                                        $jondt = $fetchp->jondt;
                                                        $uniqval = $fetchp->uniqval;


                                                        $jondts = date('d-m-Y', strtotime($jondt));

                                                        // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by

                                                        $ssq = mysqli_query($con, "select sub_proj_id,sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
                                                        while ($ro = mysqli_fetch_object($ssq)) {
                                                            $totval = $ro->tot;
                                                            $sub_id = $ro->sub_proj_id;

                                                            $get_subname = mysqli_query($con, "select * FROM prj_subproject where id='$sub_id'") or die($con);

                                                            $get_subprj = mysqli_fetch_object($get_subname);

                                                            $sub_name =  $get_subprj->spname;
                                                        }

                                                        $projnm = getDtls($con, 'pname', 'prj_project', 'id', $fetchp->proj_id);
                                                        $vendor = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fetchp->vendor);


                                                    ?>
                                                        <tr>
                                                            <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                            <td style="text-align:center;"><?php echo $jondts; ?></td>
                                                            <td style="text-align:center;"><?php echo $jon; ?></td>
                                                            <td style="text-align:center;"><?php echo $projnm; ?></td>
                                                            <td style="text-align:center;"><?php echo $sub_name; ?></td>
                                                            <td style="text-align:center;"><?php echo $vendor; ?></td>
                                                            <td style="text-align:center;"><?php echo number_format($totval, 2); ?></td>
                                                            <td style="text-align:center;"><span style="font-size:13px; color: #c23611;">Cancel</span> </td>
                                                            <td nowrap style="text-align:center;">
                                                                <a href="job_order_report.php?id=<?= $jon; ?>" class="btn btn-success btn-xs"><b>View</b></a>

                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $cnt++;
                                                    }
                                                    ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>

                                    <!---closed jo list -->
                                    <div class="tab-pane fade in" id="tab_default3">
                                        <div class="col-md-12 table-responsive">

                                            <table id='proid3' class="table table-striped" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th width="5%" style="text-align:center;">SL</th>
                                                        <th width="10%" style="text-align:center;">JO. Date</th>
                                                        <th width="10%" style="text-align:center;">JO. No</th>
                                                        <th width="10%" style="text-align:center;">Project</th>
                                                        <th width="10%" style="text-align:center;">Sub Project.</th>
                                                        <th width="15%" style="text-align:center;">Vendor Name</th>
                                                        <th width="20%" style="text-align:center;">Amount</th>
                                                        <th width="10%" style="text-align:center;">status</th>
                                                        <th width="10%" style="text-align:center;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $result = mysqli_query($con, "select * from prj_joborder_req where first_stage_approve='1' and second_stage_approve='1' and jon!='' and jo_status=2");

                                                    $total_results = mysqli_num_rows($result);
                                                    if ($total_results == 0) // Set For Record Not Found 
                                                    {
                                                        //$Error_message="NO RECORDS FOUND.";
                                                    }

                                                    $cnt = 1;
                                                    while ($fetchp = mysqli_fetch_object($result)) {
                                                        $jobid = $fetchp->id;
                                                        //$apv_dt = $fetchp->apv_dt;
                                                        $first_stage_approve = $fetchp->first_stage_approve;
                                                        $second_stage_approve = $fetchp->second_stage_approve;
                                                        $first_stage_approve_by = $fetchp->first_stage_approve_by;
                                                        $second_stage_approve_by = $fetchp->second_stage_approve_by;
                                                        $jon = $fetchp->jon;
                                                        $jondt = $fetchp->jondt;
                                                        $uniqval = $fetchp->uniqval;

                                                        $jondts = date('d-m-Y', strtotime($jondt));

                                                        // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by

                                                        $ssq = mysqli_query($con, "select sub_proj_id,sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);
                                                        while ($ro = mysqli_fetch_object($ssq)) {
                                                            $totval = $ro->tot;
                                                            $sub_id = $ro->sub_proj_id;

                                                            $get_subname = mysqli_query($con, "select * FROM prj_subproject where id='$sub_id'") or die($con);

                                                            $get_subprj = mysqli_fetch_object($get_subname);

                                                            $sub_name =  $get_subprj->spname;
                                                        }

                                                        $projnm = getDtls($con, 'pname', 'prj_project', 'id', $fetchp->proj_id);
                                                        $vendor = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fetchp->vendor);


                                                    ?>
                                                        <tr>
                                                            <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                            <td style="text-align:center;"><?php echo $jondts; ?></td>
                                                            <td style="text-align:center;"><?php echo $jon; ?></td>
                                                            <td style="text-align:center;"><?php echo $projnm; ?></td>
                                                            <td style="text-align:center;"><?php echo $sub_name; ?></td>
                                                            <td style="text-align:center;"><?php echo $vendor; ?></td>
                                                            <td style="text-align:center;"><?php echo number_format($totval, 2); ?></td>
                                                            <td style="text-align:center;"><span style="font-size:13px; color: #c23611;"> Closed</span> </td>
                                                            <td nowrap style="text-align:center;">
                                                                <a href="job_order_report.php?id=<?= $jon; ?>" class="btn btn-success btn-xs"><b>View</b></a>

                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $cnt++;
                                                    }
                                                    ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!---Complete jo list -->
                                    <div class="tab-pane fade in" id="tab_default4">
                                        <div class="col-md-12 table-responsive">

                                            <table id='proid2' class="table table-striped" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th width="5%" style="text-align:center;">SL</th>
                                                        <th width="10%" style="text-align:center;">JO. Date</th>
                                                        <th width="10%" style="text-align:center;">JO. No</th>
                                                        <th width="10%" style="text-align:center;">Project</th>
                                                        <th width="10%" style="text-align:center;">Sub Project.</th>
                                                        <th width="15%" style="text-align:center;">Vendor Name</th>
                                                        <th width="20%" style="text-align:center;">Amount</th>
                                                        <th width="10%" style="text-align:center;">status</th>
                                                        <th width="10%" style="text-align:center;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    <?php
                                                    $result = mysqli_query($con, "SELECT SUM(y.total) as tot,x.*,y.sub_proj_id FROM prj_joborder_req x,prj_joborder_req_dtls y WHERE x.first_stage_approve='1' and x.second_stage_approve='1' and x.jon!='' and x.jo_status='0' and x.uniqval = y.uniqcode group by x.uniqval HAVING tot =(SELECT SUM(z.work_value) FROM `prj_dpr_subwork` z WHERE z.jo_no=x.jon)");

                                                    $total_results = mysqli_num_rows($result);
                                                    if ($total_results == 0) // Set For Record Not Found 
                                                    {
                                                        //$Error_message="NO RECORDS FOUND.";
                                                    }

                                                    $cnt = 1;
                                                    while ($fetchp = mysqli_fetch_object($result)) {
                                                        $jobid = $fetchp->id;
                                                        //$apv_dt = $fetchp->apv_dt;
                                                        $first_stage_approve = $fetchp->first_stage_approve;
                                                        $second_stage_approve = $fetchp->second_stage_approve;
                                                        $first_stage_approve_by = $fetchp->first_stage_approve_by;
                                                        $second_stage_approve_by = $fetchp->second_stage_approve_by;
                                                        $jon = $fetchp->jon;
                                                        $jondt = $fetchp->jondt;
                                                        $uniqval = $fetchp->uniqval;
                                                        $sub_id = $fetchp->sub_proj_id;
                                                        $totval = $fetchp->tot;
                                                        $jondts = date('d-m-Y', strtotime($jondt));

                                                        // first_stage_approve, second_stage_approve, first_stage_approve_by, second_stage_approve_by

                                                        $ssq = mysqli_query($con, "select sub_proj_id,sum(total) as tot from prj_joborder_req_dtls where uniqcode='$uniqval'") or die($con);


                                                        $get_subname = mysqli_query($con, "select * FROM prj_subproject where id='$sub_id'") or die($con);

                                                        $get_subprj = mysqli_fetch_object($get_subname);

                                                        $sub_name =  $get_subprj->spname;


                                                        $projnm = getDtls($con, 'pname', 'prj_project', 'id', $fetchp->proj_id);
                                                        $vendor = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $fetchp->vendor);


                                                    ?>
                                                        <tr>
                                                            <td style="text-align:center;"><?php echo $cnt; ?></td>
                                                            <td style="text-align:center;"><?php echo $jondts; ?></td>
                                                            <td style="text-align:center;"><?php echo $jon; ?></td>
                                                            <td style="text-align:center;"><?php echo $projnm; ?></td>
                                                            <td style="text-align:center;"><?php echo $sub_name; ?></td>
                                                            <td style="text-align:center;"><?php echo $vendor; ?></td>
                                                            <td style="text-align:center;"><?php echo number_format($totval, 2); ?></td>
                                                            <td style="text-align:center;"><span style="font-size:13px; color: #c23611;"> COMPLETE</span> </td>
                                                            <td nowrap style="text-align:center;">
                                                                <a href="job_order_report.php?id=<?= $jon; ?>" class="btn btn-success btn-xs"><b>View</b></a>

                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $cnt++;
                                                    }
                                                    ?>
                                                    <?php // Error Message For Record Not Found.
                                                    if (isset($Error_message)) {
                                                        echo "<tr align='center'><td colspan='9'> $Error_message </td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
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

    <!-- Data tables-->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <!-- // -->

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">
    <script>
        $(document).ready(function() {

            $('#proid').DataTable();
            $('#proid1').DataTable();
            $('#proid2').DataTable();
            $('#proid3').DataTable();

        });
    </script>
</body>

</html>