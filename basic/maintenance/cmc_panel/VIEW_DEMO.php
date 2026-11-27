<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php');
include_once('../../workflownotif.php');
// require_once('function.php')
error_reporting(0);
?>


<?php
$prsnid = $_SESSION['ERP_SESS_ID'];

if (isset($_POST['approve'])) {

    $getid = $_GET['id'];

    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls = mysqli_query($con, "SELECT * FROM main_valuation_add where id=$getid");
    $data = mysqli_fetch_object($sqls);
    $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id = '" . $data->project_id . "'  ");
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $esq = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='" . $data->subproject_id . "' ");
    $efqs = mysqli_fetch_object($esq);
    $prj_names = $efqs->spname;
    mysqli_query($con, "UPDATE main_valuation_add SET first_stage_approve='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','1')");
    $amount = "";
    $apprv_id = $data->create_by;
    $created_id = $prsnid;

    $msg = "This Request is  1st Stage Approved By " . $_SESSION['ERP_SESS_FULLNAME'] . " for Project " . $prj_name  . " And SubProject " . $prj_names;

    // $msg = "This Request is 1st Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
    $last_id = mysqli_insert_id($con);
    // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "maintenance/cmc_panel/valueevaluation.php";
    sendWfnotification($con, $msg, $getid, "Approve Message", "", $amount, $apprv_id, $page_url, $created_id);
    if (isset($_GET['ex'])) {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    } else {
        echo '<script>location.href="valueevaluation.php"</script>';
    }
}

if (isset($_POST['sec_approve'])) {

    $getid = $_GET['id'];


    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls = mysqli_query($con, "SELECT * FROM main_valuation_add where id=$getid");
    $data = mysqli_fetch_object($sqls);
    $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id = '" . $data->project_id . "'  ");
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $esq = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='" . $data->subproject_id . "' ");
    $efqs = mysqli_fetch_object($esq);
    $prj_names = $efqs->spname;
    mysqli_query($con, "UPDATE main_valuation_add SET second_stage_approve='1' WHERE id='$getid'");

    $squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','2')");
    $amount = "";
    $apprv_id =  $data->create_by;
    $created_id = $prsnid;
    $msg = "This Request is  Final Stage Approved by " . $_SESSION['ERP_SESS_FULLNAME'] . " for Project " . $prj_name  . " And SubProject " . $prj_names;

    // $msg = "This Request is Final Stage Approved by  ".$_SESSION['ERP_SESS_FULLNAME'];
    $last_id = mysqli_insert_id($con);
    // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "maintenance/cmc_panel/valueevaluation.php";
    sendWfnotification($con, $msg, $getid, "Approve Message", "", $amount, $apprv_id, $page_url, $created_id);
    if (isset($_GET['ex'])) {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    } else {
        echo '<script>location.href="valueevaluation.php"</script>';
    }
}


if (isset($_POST['reject'])) {
    $getid = $_GET['id'];

    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls = mysqli_query($con, "SELECT * FROM main_valuation_add where id=$getid");
    $data = mysqli_fetch_object($sqls);
    $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id = '" . $data->project_id . "'  ");
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $esq = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='" . $data->subproject_id . "' ");
    $efqs = mysqli_fetch_object($esq);
    $prj_names = $efqs->spname;
    if ($_SESSION['ERP_SESS_ID'] == '1075') {


        mysqli_query($con, "UPDATE main_valuation_add SET first_stage_approve='3' WHERE id='$getid'");
    } elseif ($_SESSION['ERP_SESS_ID'] == '89') {

        mysqli_query($con, "UPDATE main_valuation_add SET second_stage_approve='3' WHERE id='$getid'");
    }

    $squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','4')");
    $amount = "";
    $apprv_id = $data->create_by;
    $created_id =  $prsnid;
    $msg = "This Request is Rejected by " . $_SESSION['ERP_SESS_FULLNAME'] . " for Project " . $prj_name  . " And SubProject " . $prj_names;

    $last_id = mysqli_insert_id($con);
    // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "maintenance/cmc_panel/valueevaluation.php";
    sendWfnotification($con, $msg, $getid, "Reject Message", "", $amount, $apprv_id, $page_url, $created_id);
    if (isset($_GET['ex'])) {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    } else {
        echo '<script>location.href="valueevaluation.php"</script>';
    }
}


if (isset($_POST['recheck'])) {

    $getid = $_GET['id'];

    //echo $reject_id;
    $approve_date = date('Y-m-d H:i:s');

    $dtls_msg = mysqli_real_escape_string($con, $_POST['reas']);
    $sqls = mysqli_query($con, "SELECT * FROM main_valuation_add where id=$getid");
    $data = mysqli_fetch_object($sqls);
    $eq = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE id = '" . $data->project_id . "'  ");
    $efq = mysqli_fetch_object($eq);
    $prj_name = $efq->pname;
    $esq = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `id`='" . $data->subproject_id . "' ");
    $efqs = mysqli_fetch_object($esq);
    $prj_names = $efqs->spname;
    if ($_SESSION['ERP_SESS_ID'] == '1075') {

        mysqli_query($con, "UPDATE main_valuation_add SET first_stage_approve='2' WHERE id='$getid'");
    } elseif ($_SESSION['ERP_SESS_ID'] == '89') {

        mysqli_query($con, "UPDATE main_valuation_add SET second_stage_approve='2' WHERE id='$getid'");
    }

    $squeryl = mysqli_query($con, "INSERT INTO `main_valuation_aprrove`(`prjm_id`,`dtlmsg`,`approve_by`,approve_date,status) VALUES ('$getid','$dtls_msg','$prsnid','$approve_date','3')");
    $amount = "";
    $apprv_id = $data->create_by;
    $created_id = $prsnid;
    $msg = "This Request is Rechecked by " . $_SESSION['ERP_SESS_FULLNAME'] . " for Project " . $prj_name  . " And SubProject " . $prj_names;
    $last_id = mysqli_insert_id($con);
    // // $con,$msg,$last_id,$req_no,$amount,$apprv_id,$page_url,$created_id,$created_on
    $page_url = "maintenance/cmc_panel/valueevaluation.php";
    sendWfnotification($con, $msg, $getid, "Recheck Message", "", $amount, $apprv_id, $page_url, $created_id);
    if (isset($_GET['ex'])) {
        echo '<script>location.href="../../approvals/pendingapprovals.php"</script>';
    } else {
        echo '<script>location.href="valueevaluation.php"</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <title>View Valuation Details: Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../../css/custom-menu.css">

    <!-- MetisMenu CSS -->
    <link href="../../css/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="../../css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="../../css/startmin.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="../../css/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">


    <!-- jQuery -->
    <script src="../../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../../js/bootstrap.min.js"></script>

    <link rel="shortcut icon" href="images/favicon.png" />
    <!--Clock-->
    <script src="../../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>


    <!-- To Fix table header -->
    <style>
        th {
            background: white;
            position: sticky;
            top: 50px;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.6);
        }
    </style>
    <!-- To Fix table header -->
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
                    <center>
                        <h3 class="page-header" style="color: brown;"><b><i>CMC VALUE EVALUATION DETAILS</i></b></h3>
                    </center>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <?php
            $id = $_GET['id'];
            if ($id != '') {
                $sql_fetch = mysqli_query($con, "SELECT x.*,y.`pname`,z.`spname` FROM `main_valuation_add` x, `prj_project` y, `prj_subproject` z WHERE x.`project_id` = y.`id` AND x.`subproject_id` = z.`id` AND x.`id` = $id AND x.`status` = '1' ORDER BY x.`id` DESC");
                $fetch = mysqli_fetch_object($sql_fetch);
            } else {
                $sid = $_GET['idp'];

                $sql_fetch1 = mysqli_query($con, "SELECT x.*, z.`pname`,a.`spname` FROM `prj_valuation` x , `prj_project` z, `prj_subproject` a WHERE x.`id` = $sid AND x.`project_id` = z.`id` AND x.`subprj_id` = a.`id` AND x.`status` = '1' ");
                $fetch1 = mysqli_fetch_object($sql_fetch1);
            }
            ?>
            <!-- /.row -->
            <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                    <button onClick='javascript:history.go(-1)' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to Profile</button>
                </span>
                <fieldset>
                    <legend>
                        <h5 style="color: brown;"><b><i>Valuation Details:-</i></b></h5>
                    </legend>
                    <div class="container" style="text-align: center;">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2">
                            <div class="bg-info form-row m-0 mb-2 pt-2 rounded-1">
                                <div class="col-lg-12">
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="pono">Project Name: </label>
                                            <?php if (isset($fetch1->pname)) {
                                                echo $fetch1->pname;
                                            } else {
                                                echo $fetch->pname;
                                            } ?>
                                            <!-- <?php if (isset($fetch->pname)) {
                                                        echo $fetch->pname;
                                                    } ?> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="loa_date">Sub Project Name: </label>
                                            <?php if (isset($fetch1->spname)) {
                                                echo $fetch1->spname;
                                            } else {
                                                echo $fetch->spname;
                                            } ?>
                                            <!-- <?php if (isset($fetch1->spname)) {
                                                        echo $fetch->spname;
                                                    } ?> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">Bill Name: </label>
                                            <?php if (isset($fetch1->main_bill_name)) {
                                                echo $fetch1->main_bill_name;
                                            } else {
                                                echo $fetch->billing_name;
                                            } ?>
                                            <!-- <?php if (isset($fetch->billing_name)) {
                                                        echo $fetch->billing_name;
                                                    } ?> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">Project Mainteance Cost: </label>
                                            <?php if (isset($fetch1->prjmco)) {
                                                echo "<b>Rs. " . number_format($fetch1->prjmco) . "</b>";
                                            } else {
                                                echo "<b>Rs. " . number_format($fetch->prjmco) . "</b>";
                                            } ?>
                                            <!-- <?php if (isset($fetch->unit_value)) {
                                                        echo "<b>Rs. " . number_format($fetch->unit_value) . "</b>";
                                                    } ?> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">Unit Cost: </label>
                                            <?php if (isset($fetch1->main_vlu)) {
                                                echo "<b>Rs. " . number_format($fetch1->main_vlu) . "</b>";
                                            } else {
                                                echo "<b>Rs. " . number_format($fetch->unit_value) . "</b>";
                                            } ?>
                                            <!-- <?php if (isset($fetch->unit_value)) {
                                                        echo "<b>Rs. " . number_format($fetch->unit_value) . "</b>";
                                                    } ?> -->
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">Basic Value: </label>
                                            <?php if (isset($fetch1->main_basic)) {
                                                echo "<b>Rs. " . number_format($fetch1->main_basic) . "</b>";
                                            } else {
                                                echo "<b>Rs. " . number_format($fetch->basic_amount) . "</b>";
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">GST Value: </label>
                                            <?php if (isset($fetch1->main_gst_val)) {
                                                echo "<b>Rs. " . number_format($fetch1->main_gst_val) . "</b>";
                                            } else {
                                                echo "<b>Rs. " . number_format($fetch->gst_amount) . "</b>";
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">GST: </label>
                                            <?php if (isset($fetch1->main_gst)) {
                                                echo $fetch1->main_gst . " %";
                                            } else {
                                                echo $fetch->gst . " %";
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="unit_value">Period: </label>
                                            <?php if (isset($fetch1->main_time)) {
                                                echo $fetch1->main_time;
                                            } else {
                                                echo $fetch->cmc_per;
                                            } ?>
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="unit_value">Mode: </label>
                                            <?php if (isset($fetch1->select_main_mode)) {
                                                echo $fetch1->select_main_mode;
                                            } else {
                                                echo $fetch->mode;
                                            } ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="unit_value">No Of Periods: </label>
                                            <?php if ($fetch->mode == 'Monthly') {
                                                $val = ($fetch->cmc_per * 12) / 1;
                                                echo $val;
                                            }
                                            if ($fetch->mode == 'Quarterly') {
                                                $val = ($fetch->cmc_per * 12) / 3;
                                                echo $val;
                                            }
                                            if ($fetch->mode == 'Half Yearly') {
                                                $val = ($fetch->cmc_per * 12) / 6;
                                                echo $val;
                                            }
                                            if ($fetch->mode == 'Yearly') {
                                                $val = ($fetch->cmc_per * 12) / 12;
                                                echo $val;
                                            }
                                            if ($fetch1->select_main_mode == 'Monthly') {
                                                $val = ($fetch1->main_time * 12) / 1;
                                                echo $val;
                                            }
                                            if ($fetch1->select_main_mode == 'Quarterly') {
                                                $val = ($fetch1->main_time * 12) / 3;
                                                echo $val;
                                            }
                                            if ($fetch1->select_main_mode == 'Half Yearly') {
                                                $val = ($fetch1->main_time * 12) / 6;
                                                echo $val;
                                            }
                                            if ($fetch1->select_main_mode == 'Yearly') {
                                                $val = ($fetch1->main_time * 12) / 12;
                                                echo $val;
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php if ($fetch->create_by != NULL) { ?>

                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="create_by">Created By: </label>

                                                <?php

                                                $crt_by = mysqli_query($con, "SELECT `fullname` FROM mstr_emp WHERE id=$fetch->create_by");
                                                $get_crt_by = mysqli_fetch_object($crt_by);
                                                if (isset($get_crt_by->fullname)) {
                                                    echo $get_crt_by->fullname;
                                                } else {
                                                    echo $get_crt_by->fullname;
                                                }

                                                ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <!-- <div class="col-lg-3">  
                          <div class="form-group">
                              <label for="unit_value">Operation&Maintenance Start date: </label>
                              <?php if (isset($fetch->completion_date)) {
                                    echo $fetch->completion_date;
                                } ?>
                          </div>
                        </div> -->
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="unit_value">Status: </label>
                                            <?php
                                            if ($fetch->first_stage_approve == '1' && $fetch->second_stage_approve == '1') {
                                                echo "<b style='color:green;'>Approved</b>";
                                            }
                                            if ($fetch->first_stage_approve == '2' || $fetch->second_stage_approve == '2') {
                                                echo "<b style='color:orange;'>Recheck</b>";
                                            }
                                            if ($fetch->first_stage_approve == '0' && $fetch->second_stage_approve == '0') {
                                                echo "<b style='color:red;'>Pending</b>";
                                            }
                                            if ($fetch->first_stage_approve == '1' && $fetch->second_stage_approve == '0') {
                                                echo "<b style='color:blue;'>Passed</b>";
                                            }
                                            if ($fetch->first_stage_approve == '3' || $fetch->second_stage_approve == '3') {
                                                echo "<b style='color:#5b6eb7;'>Rejected </b>";
                                            }
                                            if ($fetch1->first_stage_aprrove == '1' && $fetch1->second_stage_aprrove == '1') {
                                                echo "<b style='color:green;'>Approved</b>";
                                            }
                                            if ($fetch1->first_stage_aprrove == '2' || $fetch1->second_stage_aprrove == '2') {
                                                echo "<b style='color:orange;'>Recheck</b>";
                                            }
                                            if ($fetch1->first_stage_aprrove == '0' && $fetch1->second_stage_aprrove == '0') {
                                                echo "<b style='color:red;'>Pending</b>";
                                            }
                                            if ($fetch1->first_stage_aprrove == '1' && $fetch1->second_stage_aprrove == '0') {
                                                echo "<b style='color:blue;'>Passed</b>";
                                            }
                                            if ($fetch1->first_stage_aprrove == '3' || $fetch1->second_stage_aprrove == '3') {
                                                echo "<b style='color:#5b6eb7;'>Rejected </b>";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </fieldset>
            </div>
            <?php
            $get_appv = mysqli_query($con, "SELECT * FROM main_valuation_add where id='$id'");
            $appvstatus = mysqli_fetch_object($get_appv);
            $app_first  = $appvstatus->first_stage_approve;
            $app_second  = $appvstatus->second_stage_approve;
            if ($app_first == 0) {
                $appfirstid = array('1075');
                $appsecondid = array();
            } else {
                $appfirstid = array('1075');
                $appsecondid = array('89');
            }
            if ((in_array($prsnid, $appfirstid) && $app_first == 0) || (in_array($prsnid, $appsecondid) && $app_second == 0 && $app_first == 1 && $app_first != 3)) {
            ?>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-7">
                            <ul class="nav nav-tabs tabtop">
                                <li class="active"><a href="#tab_default1" style="font-weight: bold;" data-toggle="tab">APPROVE</a></li>
                                <li> <a href="#tab_default2" style="font-weight: bold;" data-toggle="tab">RECHECK </a></li>
                                <li> <a href="#tab_default3" style="font-weight: bold;" data-toggle="tab">REJECT </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="tab-content margin-tops">
                    <div class="tab-pane fade in active" id="tab_default1">
                        <div class="col-lg-12">
                            <form method="post">
                                <div class="col-lg-6">
                                    <div class="form-group"><br>
                                        <label for="pname">Message</label>
                                        <textarea class="form-control" name="reas" required> </textarea>
                                    </div>
                                    <?php
                                    if ($app_first  == '1') {
                                    ?>
                                        <button class="btn btn-success btn-xs" style="font-weight: bold;" name="sec_approve" type="submit">APPROVE</button>
                                    <?php
                                    } else {
                                    ?>
                                        <button class="btn btn-success btn-xs" style="font-weight: bold;" name="approve" type="submit">APPROVE</button>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="tab-pane fade in" id="tab_default2">
                        <div class="col-lg-12">
                            <form method="post" action="">
                                <div class="col-lg-6">
                                    <div class="form-group"><br>
                                        <label for="pname">Message</label>
                                        <textarea class="form-control" name="reas"> </textarea>
                                    </div>
                                    <button class="btn btn-success btn-xs" style="font-weight: bold;" name="recheck" type="submit">RECHECK</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="tab-pane fade in" id="tab_default3">
                        <div class="col-lg-12">
                            <form method="post" action="">
                                <div class="col-lg-6">
                                    <div class="form-group"><br>
                                        <label for="pname">Message</label>
                                        <textarea class="form-control" name="reas"> </textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-xs" style="font-weight: bold;" name="reject" type="submit">REJECT</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <table class="table table-bordered table-hover table-responsive">
                <tbody>
                    <tr id="disp1">
                        <th>Sl. No</th>
                        <th>Status</th>
                        <th>By</th>
                        <th>Date</th>
                        <th>Messgae</th>
                    </tr>
                    <?php
                    $resultapp = mysqli_query($con, "SELECT * from main_valuation_aprrove where prjm_id='$id'");
                    $a = 1;
                    while ($ftchappv = mysqli_fetch_object($resultapp)) {
                    ?>
                        <tr>
                            <td><?= $a; ?></td>
                            <td>
                                <?php
                                if ($ftchappv->status == '0') {
                                    echo "<b style='color:orange;'>Raised</b>";
                                }
                                if ($ftchappv->status == '2') {
                                    echo "<b style='color:green;'>Approved</b>";
                                }
                                if ($ftchappv->status == '3') {
                                    echo "<b style='color:orange;'>Recheck</b>";
                                }
                                if ($ftchappv->status == '1') {
                                    echo "<b style='color:blue;'>Passed</b>";
                                }
                                if ($ftchappv->status == '4') {
                                    echo "<b style='color:#5b6eb7;'>Rejected</b>";
                                }
                                ?>
                            </td>
                            <?php
                            $dpr_by = mysqli_query($con, "SELECT fullname FROM `mstr_emp`  WHERE id='" . $ftchappv->approve_by . "' ");
                            $fetch_dpr_by = mysqli_fetch_object($dpr_by);
                            ?>
                            <td><?= $fetch_dpr_by->fullname; ?></td>
                            <td><?= $ftchappv->approve_date; ?></td>
                            <td><?= $ftchappv->dtlmsg; ?></td>
                        </tr>
                    <?php
                        $a++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
    </div>
    <?php require_once('../../footer.php'); ?>
    </div>
    <!-- Metis Menu Plugin JavaScript -->
    <script src="../../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../../js/startmin.js"></script>
</body>

</html>