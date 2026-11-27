<?php
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');
require_once('dbFunctions.php');
$db = new Dbfunctions($con);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voucher Show: Suryam Group</title>

    <!-- Bootstrap Core CSS -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="../css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="../css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="../css/morris.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="images/favicon.png" />
    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>

    <style>
        .table-fixed thead {
            position: sticky;
            top: 0;
            z-index: 1;
        }
    </style>

</head>

<body>
    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
            <?php require_once('../header.php'); // include Header Portion 
            ?>
            <?php require_once('../menu.php'); // include Menu Portion 
            ?>
        </nav>
        <div id="page-wrapper">

            <section class="top-sec">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                        <h4 class="alert-success p-2 fw-bolder text-center">Voucher Details
                            <span class="float-right list_icon ">
                                <a href="#" class="btn btn-primary" onclick="javascript:history.go(-1)"><i class="fa-solid fa-arrow-left fa-sm"></i></a>

                            </span>
                        </h4>
                    </div>
                </div>
                <?php
                $vchr_id = $_GET['vchr_id'];
                //$result = mysqli_query($con,"select * from fin_voucher where uniqid='$joid'");
                $result = mysqli_query($con, "SELECT a.*, b.fullname AS cancel_by_empname FROM fin_voucher a LEFT JOIN mstr_emp b ON a.cancel_by=b.id WHERE a.id='$vchr_id'");
                while ($fetchp = mysqli_fetch_object($result)) {
                    //$idd = $fetchp->id;
                    $org = $fetchp->org;
                    $enterby = $fetchp->enterby;
                    $cdt = $fetchp->cdt;
                    $empcode = $fetchp->empcode;
                    $invtype = $fetchp->invtype;
                    $invno = $fetchp->invno;
                    $is_tds = $fetchp->is_tds;
                    $cinvno = $fetchp->cinvno;
                    //$is_cancel = $fetchp->is_cancel;
                    $userdt = $fetchp->userdt;
                    $vendornm = $fetchp->vendornm;
                    $projnm = $fetchp->projnm;
                    $joborder = $fetchp->joborder;
                    $uniqid = $fetchp->uniqid;
                    $status = $fetchp->status;

                    if ($status == '6') {
                        $invno = $cinvno . " (Cancelled)";
                        $cancel_by_empname = $fetchp->cancel_by_empname;
                        $cancel_date = date("d-m-Y", strtotime($fetchp->cancel_date));
                    }
                    $descpp = $fetchp->descpp;
                    $descp_commer = $fetchp->descp_commer;
                    $descp_finance = $fetchp->descp_finance;

                    $modify_by_finance = $fetchp->modify_by_finance;
                    $comm_app_by = $fetchp->comm_app_by;

                    $fin_fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$modify_by_finance LIMIT 1");
                    $cmm_fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$comm_app_by LIMIT 1");

                    $modify_dt_commer = $fetchp->modify_dt_commer;
                    $modify_dt_commer = date("d-m-Y", strtotime($modify_dt_commer));
                    $modify_dt_financ = $fetchp->modify_dt_financ;
                    $modify_dt_financ = date("d-m-Y", strtotime($modify_dt_financ));

                    if ($status == 3) $stsname = '<div class="alert alert-danger mb-0" align="center"><strong>CANCELLED</strong></div>';
                    else if ($status == 0) $stsname = '<div class="alert alert-warning mb-0" align="center"><strong>RAISED</strong></div>';
                    else if ($status == 2) $stsname = '<div class="alert alert-info mb-0" align="center"><strong>PASSED</strong></div>';
                    else if ($status == 1) $stsname = '<div class="alert alert-success mb-0" align="center"><strong>APPROVED</strong></div>';
                    else if ($status == 4 && $descp_finance != '') {
                        $fin_fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$modify_by_finance LIMIT 1");
                        if ($fin_fullname) $finsts_fullname = " BY " . $fin_fullname;
                        else $finsts_fullname = '';
                        $stsname = '<div class="alert alert-success mb-0" align="center"><strong>RE-CHECK REQUEST</strong>' . $finsts_fullname . ' ON ' . $modify_dt_financ . '</div>';
                    } else if ($status == 4 && $descp_commer != '') {
                        $cmm_fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$comm_app_by LIMIT 1");
                        if ($cmm_fullname) $cmmsts_fullname = " BY " . $cmm_fullname;
                        else $cmmsts_fullname = '';
                        $stsname = '<div class="alert alert-success mb-0" align="center"><strong>RE-CHECK REQUEST</strong>' . $cmmsts_fullname . ' ON ' . $modify_dt_commer . '</div>';
                    }
                    $trs = $fetchp->trs;
                    $tprs = $fetchp->tprs;
                    $trspamnt = $fetchp->trspamnt;
                    $doc_path = $fetchp->doc_path;
                    if ($doc_path != "") $docelement = '<a href="' . $doc_path . '" style="text-decoration: none;font-weight: 600;" download>Voucher</a>';
                    else $docelement = "<strong>N/A</strong>";

                    $matt = mysqli_query($con, "SELECT * FROM `prj_joborder_req` WHERE id='$joborder'");
                    while ($rowms = mysqli_fetch_object($matt)) {
                        $jon = $rowms->jon;
                        $joborder_type = $rowms->joborder_type;
                        $uniqval = $rowms->uniqval;
                    }

                    $proj_nm = $db->shownamefromidAlt("pname", "prj_project", "id=$projnm LIMIT 1");
                    $vndr = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$vendornm LIMIT 1");
                    $orgnm = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$org LIMIT 1");


                    //$proj_nm = getDtls($con,'pname','prj_project','id',$projnm);
                    //$org = getDtls($con,'organisation','prj_organisation','id',$orgn);
                    //$st = getDtls($con,'sname','prj_state','id',$state);
                    //$vndr = getDtls($con,'vendor_name','prj_vendor','id',$vendornm);
                }

                ?>
                <!-- /.row -->
                <div class="row">
                    <!-- Body Starts Here -->
                    <div class="panel panel-default">


                        <div class="panel-body">
                            <div class="form-row pt-2">
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="invno">Invoice No. : </label>
                                        <?php echo $invno; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="userdt">Invoice Date: </label>
                                        <?php echo date('d-m-Y', strtotime($userdt)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="invtype">Invoice Type: </label>
                                        <?php echo $invtype; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="joborder">Document: </label>
                                        <?= $docelement ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="proj_nm">Organisation : </label>
                                        <?php echo $orgnm; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="vndr">Vendor Name: </label>
                                        <?php echo ucwords(strtolower($vndr)); ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="proj_nm">Project : </label>
                                        <?php echo $proj_nm; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="joborder" style="white-space:nowrap;">Job Order No : </label>

                                        <label id="jobodrnum" class="openjobordermodal" data-jobid="<?php echo $jon; ?>" style="white-space:nowrap; font-weight: bold; color: red; font-size: 1.5em;" title="">
                                            <?php echo $jon; ?>
                                        </label>


                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="enterby">Entered By: </label>
                                        <?= $enterby . " (" . date('d-m-Y', strtotime($cdt)) . ")" ?>
                                    </div>
                                </div>

                                <?php if ($is_cancel == '1' || $status == '6') { ?>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                                        <strong style="color:red;">CANCELLED BY <?= $cancel_by_empname ?> ON <?= $cancel_date ?></strong>
                                    </div>
                                <?php } ?>


                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h6 class="fw-bolder">Sub Project Details :</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-fixed thead ">
                                        <thead class="bg-dark">
                                            <tr id="disp">
                                                <th class="text-center">Sl. No</th>
                                                <th class="text-center">Sub Project</th>
                                                <th class="text-center">B.M.</th>
                                                <th class="text-center">Work Name</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-center">Unit Price</th>
                                                <th class="text-center">Total Amount</th>
                                                <th class="text-center">IGST</th>
                                                <th class="text-center">CGST</th>
                                                <th class="text-center">SGST</th>
                                                <th class="text-center">Total Value</th>
                                            </tr>
                                        </thead>
                                        <?php
                                        $i = 1;
                                        $gsttot = 0;
                                        $totam = 0;
                                        $totls = 0;
                                        $bmname = "";


                                        $sql = mysqli_query($con, "select * from fin_voucher_details where voucher_uniqid='$uniqid'") or die(mysqli_error($con));
                                        while ($row = mysqli_fetch_object($sql)) {
                                            $rcid = $row->id;
                                            $sub_proj_id = $row->subproj;
                                            $bm = $row->bm;
                                            $work_descp = $row->wnm;
                                            $qty = $row->qty;
                                            $unit_price = $row->rt;
                                            $total_amnt = $row->amnt;
                                            $igst = $row->igst;
                                            $cgst = $row->cgst;
                                            $sgst = $row->sgst;
                                            $totl = $row->totl;


                                            $totam += $total_amnt;
                                            $totls += $totl;

                                            $bmname = "";
                                            //========bms name============
                                            if ($joborder_type == 1) {
                                                $matt = mysqli_query($con, "SELECT sub_bms FROM prj_sub_bms WHERE id=$bm");
                                            } else {
                                                $matt = mysqli_query($con, "SELECT sub_bms FROM prj_sub_bms_rate WHERE id=$bm");
                                            }
                                            while ($rowms = mysqli_fetch_object($matt)) {
                                                //$bmid = $rowms->bmid;
                                                $bmname = $rowms->sub_bms;
                                            }
                                            //========bms name============


                                            $subprojnm = getDtls($con, 'spname', 'prj_subproject', 'id', $sub_proj_id);

                                        ?>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center"><?php echo $i; ?></td>
                                                    <td><?php echo $subprojnm; ?></td>
                                                    <td><?php echo $bmname; ?></td>
                                                    <td><?php echo $work_descp; ?></td>
                                                    <td><?php echo $qty; ?></td>
                                                    <td><?php echo $unit_price; ?></td>
                                                    <td><?php echo $total_amnt; ?></td>
                                                    <td><?php echo $igst; ?></td>
                                                    <td><?php echo $cgst; ?></td>
                                                    <td><?php echo $sgst; ?></td>
                                                    <td><?php echo $totl; ?></td>
                                                </tr>
                                            </tbody>
                                        <?php
                                            $i++;
                                        }
                                        ?>
                                        <tr>
                                            <td style="text-align:right;" colspan="6"><b>Total Amount :- </b></td>
                                            <td style="text-align:left;" colspan="5"><?php echo number_format($totam, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:right;" colspan="10"><b>Grand Total :- </b></td>
                                            <td style="text-align:left;" colspan=""><?php echo number_format($totls, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:right;" colspan="6"><b>Amount in words</b></td>
                                            <td style="text-align:left;" colspan="5"><?php echo AmountInWords($totls); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <?php if ($is_tds == 1) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="border:1px solid lightgray;margin-bottom: 10px;padding-top:10px;">
                                        <div class="form-row">
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label for="attchfile">TDS</label><br>
                                                    <?php
                                                    $getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype` where `id`='$trs'");
                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                        echo $fthbms->subtypenm;
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label for="invno">TDS Percentage (%).</label><br>
                                                    <?php echo $tprs; ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6">
                                                <div class="form-group">
                                                    <label for="invno">Amount.</label><br>
                                                    <?php echo $trspamnt; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                            <?php $getbmsqr = mysqli_query($con, "SELECT b.* FROM fin_voucher_history b LEFT JOIN fin_voucher a ON a.id=b.voucher_id where b.voucher_id=$vchr_id");
                            $rowCount = mysqli_num_rows($getbmsqr);
                            if (($rowCount >= 1) && ($cdt > '2024-01-01')) { ?>

                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="panel panel-default">
                                        <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-success">Status</th>
                                                        <th class="text-center bg-success">By</th>
                                                        <th class="text-center bg-success">Message/ Instruction</th>
                                                        <th class="text-center bg-success">Date</th>
                                                        <th class="text-center bg-success">Time</th>
                                                        <th class="text-center bg-success">IP Address</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $getbmsqr = mysqli_query($con, "SELECT b.* FROM fin_voucher_history b  where b.voucher_id=$vchr_id");
                                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                        $createdBy_type = $fthbms->createdBy_type;
                                                        $created_by = $fthbms->created_by;
                                                        $remark = $fthbms->remark;
                                                        
                                                        $descp = $fthbms->descp;
                                                        $appv_ips = $fthbms->appv_ip;
                                                        $cret_date = date("d-m-Y", strtotime($fthbms->created));
                                                        $cret_time = date("H:i a", strtotime($fthbms->created));
                                                        
                                                        if($createdBy_type == 'prj_vendor') {
                                                            $fullname = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$created_by LIMIT 1");
                                                            $fullname = $fullname . ' - (Vendor)';
                                                        } else if ($createdBy_type == 'mstr_emp'){
                                                            $fullname = $db->shownamefromidAlt("fullname", "mstr_emp", "id=$created_by LIMIT 1");
                                                            $fullname = $fullname . ' - (Employee)';
                                                        }
                                                        
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $remark; ?></td>
                                                            <td><?php echo $fullname; ?></td>
                                                            <td><?php echo $descp; ?></td>
                                                            <td><?php echo $cret_date; ?></td>
                                                            <td><?php echo $cret_time; ?></td>
                                                            <td><?php echo $appv_ips; ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            <?php } else { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <strong>Entry Narration : </strong><?php echo $descpp; ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <strong>Commerce Narration : </strong><?php echo $descp_commer; ?> 
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                        <strong>Finance Narration : </strong><?php echo $descp_finance; ?>
                                    </div>
                                </div>

                            <?php } ?>
                        </div>
                    </div>
                    <!-- //Body Ends Here -->
                </div>
            </section>
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <script src="../js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>
    <!-- Data tables-->

    <div class="modal fade" id="joborderopenmodal" tabindex="-1" role="dialog" aria-labelledby="joborderLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="joborderLabel">Job Order Details</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body jobodermodal">
                    <div class="loader" style="display: none;">
                        Your request is processing... please wait
                    </div>
                    <!-- Job order details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.openjobordermodal').on('click', function() {
                var jobid = $(this).data("jobid");
                var modal = $('#joborderopenmodal');

                // Ensure that the modal content is reset to loader each time
                modal.find(".jobodermodal").html('<div class="loader">Your request is processing... please wait</div>');

                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
                    data: {
                        jobid: jobid
                    },
                    cache: false,
                    beforeSend: function() {
                        modal.modal('show'); // Show modal before sending the request
                    },
                    success: function(html) {
                        // Load the response into the modal body
                        modal.find(".jobodermodal").html(html);
                    },
                    error: function(xhr, status, error) {
                        // Display error message in case of an error
                        modal.find(".jobodermodal").html('<p>Error loading data. Please try again later.</p>');
                    }
                });
            });
        });
    </script>


</body>

</html>