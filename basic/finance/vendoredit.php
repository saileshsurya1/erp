<?php require_once('../auth.php'); ?>
<?php require_once('../config.php'); ?>
<?php require_once('function.php');  ?>
<?php require_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');
?>

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$user_ip = $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;


$dts = date('Y-m-d');

$igt = '';
$csgt = '';
$supinvid = $_GET['id'];
$url = "finance/VendorAll/VendorInvApv.php";
$menuid = getMenuById($con, $url);

$referrer = basename($_SERVER['HTTP_REFERER']);

$result = mysqli_query($con, "SELECT * FROM `fin_voucher` WHERE `id`='$supinvid'");

$tlvchr = mysqli_num_rows($result);
$cnttlvchr = $tlvchr;

while ($fet = mysqli_fetch_object($result)) {

    $idm = $fet->id;
    $refno = $fet->refno;
    $enterby = $fet->enterby;
    $cdt = $fet->cdt;
    $empcode = $fet->empcode;
    $invtype = $fet->invtype;
    $totalamount = $fet->totalamount;
    $invno = $fet->invno;
    $userdt = $fet->userdt;
    $vendornm = $fet->vendornm;
    $projnm = $fet->projnm;
    $joborder = $fet->joborder;
    $org = $fet->org;
    $uniqid = $fet->uniqid;
    $billstateee = $fet->billstate;
    $status = $fet->status;
    $descp_commer = $fet->descp_commer;
    $is_tds = $fet->is_tds;
    $trsm = $fet->trs;
    $tprsm = $fet->tprs;
    $stageNo = $fet->stageNo;
    if ($tprsm <= 0) $tprsm = '';
    $trspamntm = $fet->trspamnt;

    $doc_path = $fet->doc_path;
    if ($doc_path != "") $docelement = '<a href="' . $doc_path . '" style="text-decoration: none;font-weight: 600;" download>Download Voucher</a>';
    else {
        $docelement = "<span>N/A</span>";
    }


    $vndr = getDtls($con, 'vendor_name', 'prj_vendor', 'id', $vendornm);
    $ttt = getDtls($con, 'tin_no', 'prj_vendor', 'id', $vendornm);
    $tts = substr($ttt, 0, 2);

    $ma = "SELECT * FROM `pur_address` WHERE `sid`= '$billstateee'";
    $ft = mysqli_query($con, $ma);
    while ($ro = mysqli_fetch_object($ft)) {
        $gst_no = $ro->gst_no;
    }
    $billstate = substr($gst_no, 0, 2);

    if (is_numeric($tts)) {

        if ($billstate != $tts) {
            $igt = 'disabled="disabled";';
        } else {
            $csgt = 'disabled="disabled";';
        }
    }
}

?>

<?php


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Voucher Entry : Suryam Group</title>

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

    <!-- Custom Fonts -->
    <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- jQuery -->
    <script src="../js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

    <!-- DATETIMEPICKER CDNs -->
    <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
    <!-- DATETIMEPICKER CDNs -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />

    <link rel="shortcut icon" href="images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Calendar -->
    <script type="text/javascript" src="../calendar/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
    <!-- //Calendar -->

    <!-- select2 -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- select2 -->

    <!--Clock-->
    <script src="../js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <style>
        label {
            text-align: center;
        }
    </style>
    <script>
        $(document).ready(function() {
            startclock();
        })
    </script>


    <script>
        function getSubProj(vvvs, str) {


            document.getElementById('jbord').value = vvvs;
            var vndr = document.getElementById('vendnm').value;
            var pr_id = document.getElementById('pr_id').value;
            var bmstr = str;

            $('.loadsub' + str).load('get_subproj_edit.php?vendnm=' + vndr + '&jrqid=' + vvvs + '&prid=' + pr_id + '&bmstr=' + bmstr).fadeIn('fast');
            //$('#loadsubs').load('get_subproj.php?vendnm='+vndr+'&jrqid='+vvvs+'&prid='+pr_id).fadeIn('fast');
        }

        function projLoad(vv) {
            $('#loadproj').load('get_project_edit.php?id=' + vv).fadeIn('fast');
        }

        function jobordLoad(vvv) {
            var vndr = document.getElementById('vendnm').value;
            var org = document.getElementById('orgs').value;
            var cnttlvchr = document.getElementById('cnttlvchr').value;

            //alert(cnttlvchr);
            $('#loadjobord').load('get_joborder_edit.php?vendnm=' + vndr + '&pjid=' + vvv + '&org=' + org + '&cnttlvchr=' + cnttlvchr).fadeIn('fast');
        }

        function getbm(sbpjvl, strs) {
            var wrkstr = strs;
            $('.loadbm' + strs).load('get_bm_edit.php?sbpjvl=' + sbpjvl + '&wrkstr=' + wrkstr).fadeIn('fast');

        }

        function getbmwork(bmvl, strp) {

            $('.loadwork' + strp).load('get_work_edit.php?bmvl=' + bmvl).fadeIn('fast');


        }

        function getDetails() {
            var uniqidz = document.getElementById('uniqidz').value;

            $('#getdtll').load('get_details_edit.php?uniqidz=' + uniqidz + '&status=<?= $status ?>&trsm=<?= $trsm ?>&tprsm=<?= $tprsm ?>&trspamntm=<?= $trspamntm ?>').fadeIn('fast');
        }
    </script>



    <script>
        $(function() {
            $('#dtt').datetimepicker({
                format: 'DD-MM-YYYY'
            });
        });
    </script>

    <style>
        .glyphicon {
            line-height: 0 !important;
        }
    </style>


</head>

<body onload="getDetails()">

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">

            <?php require_once('../header.php'); // include Header Portion 
            ?>

            <?php require_once('../menu.php'); // include Menu Portion 
            ?>

        </nav>

        <div id="page-wrapper" style="background-color: white;">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <h4 class="alert-success p-2 fw-bolder text-center">Voucher Details
                        <span class="float-right list_icon ">
                            <a href="#" class="btn btn-primary" onclick="javascript:history.go(-1)"><i class="fa-solid fa-arrow-left fa-sm"></i></a>

                        </span>
                    </h4>
                </div>
            </div>



            <!-- /.row -->
            <div class="row">
                <!-- Body Starts Here -->
                <?php
                if (isset($msg)) {
                    echo "<b style=color:#2e5f77;>" . $msg . "</b>";
                    echo "<br>";
                }
                ?>
                <form action="../finance/VendorAll/utlapprove.php" name="form" method="post" class="forms-sample">
                    <input type="hidden" name="uqid" id="uqid" value="<?php echo $uniqid; ?>">
                    <input type="hidden" name="tblid" id="tblid" value="<?php echo $idm; ?>">
                    <input type="hidden" name="orgs" id="orgs" value="<?php echo $org; ?>">
                    <input type="hidden" name="uniqidz" id="uniqidz" value="<?php echo $uniqid; ?>">
                    <input type="hidden" name="cnttlvchr" id="cnttlvchr" value="2">
                    <input type="hidden" name="jbord" id="jbord">
                    <input type="hidden" name="referrer" id="referrer" value="<?php echo $referrer ?>">
                    <input type="hidden" name="stageNo" id="stageNo" value="<?php echo $stageNo ?>">

                    <div class="fieldVendor">

                        <div class="col-lg-12" style="padding: 5px;">
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="invno">Invoice No.</label>
                                    <input type="text" name="invno" id="invno" class="form-control" placeholder="Invoice No. ....." value="<?php echo $invno; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="dtt">Invoice Date</label>
                                    <input type="text" name="dtt" id="dtt" class="form-control" value="<?php echo date('d-m-Y', strtotime($userdt)); ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="invtp">Invoice Type</label>
                                    <input type="text" name="invtp" id="invtp" class="form-control" value="<?php echo $invtype; ?>" style="pointer-events:none;" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="vendnm">Vendor Name</label>

                                    <?php
                                    //$matt = "SELECT * FROM `prj_vendor` WHERE `status`= '1'";
                                    $matt = "SELECT id,vendor_name FROM prj_vendor WHERE id=$vendornm";
                                    $ftchmatt = mysqli_query($con, $matt);
                                    while ($rowmt = mysqli_fetch_object($ftchmatt)) {
                                        $id = $rowmt->id;
                                        $vnm = $rowmt->vendor_name;
                                        $vnm = ucwords(strtolower($vnm));
                                    }
                                    ?>
                                    <input type="hidden" name="vendnm" id="vendnm" value="<?= $id ?>">
                                    <input type="text" class="form-control" value="<?= $vnm ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="jobordr">Organization</label>
                                    <div id="org">
                                        <select name="org" id="org" class="form-control" style="pointer-events:none;" readonly>
                                            <option value="">---Select Org---</option>
                                            <?php
                                            $sqs = mysqli_query($con, "select * from prj_organisation where status='1'") or die(mysqli_error($con));
                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                $idds = $rsm['id'];
                                                $organisation = $rsm['organisation'];
                                            ?>
                                                <option value="<?php echo $idds; ?>" <?php if ($idds == $org) {
                                                                                            echo 'selected';
                                                                                        } ?>><?php echo $organisation; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>



                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="billstate">Billing State</label>

                                    <select name="billstate" id="billstate" class="form-control" style="pointer-events:none;" readonly>
                                        <option value="">--- Select ---</option>
                                        <?php
                                        $matt11 = "SELECT x.*,y.sname FROM `pur_address` x, `prj_state` y WHERE x.sid = y.id AND x.org_id='$org' AND x.status= '1' AND y.status ='1' group by x.sid";

                                        //$matt11 = "SELECT * FROM `prj_state` WHERE `status`= '1'";
                                        $ftchmatt11 = mysqli_query($con, $matt11);
                                        while ($rowmt11 = mysqli_fetch_object($ftchmatt11)) {
                                            $sid = $rowmt11->sid;
                                            $sname = $rowmt11->sname;
                                        ?>
                                            <option value="<?php echo $sid; ?>" <?php if ($sid == $billstateee) {
                                                                                    echo 'selected';
                                                                                } ?>><?php echo $sname; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="pr_id">Project Name</label>
                                    <?php $mat = "SELECT id,pname FROM `prj_project` WHERE id=$projnm";
                                    $ftchmat = mysqli_query($con, $mat);
                                    while ($rowm = mysqli_fetch_object($ftchmat)) {
                                        $pjid = $rowm->id;
                                        $pname = $rowm->pname;
                                    } ?>
                                    <input type="hidden" name="pr_id" id="pr_id" value="<?= $pjid ?>">
                                    <input type="text" class="form-control" value="<?= $pname ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="jobordr">Job Order</label>
                                    <?php
                                    $matt = "SELECT id,jon FROM `prj_joborder_req` WHERE id=$joborder";
                                    $ftchmatt = mysqli_query($con, $matt);
                                    while ($rowms = mysqli_fetch_object($ftchmatt)) {
                                        $joid = $rowms->id;
                                        $jon = $rowms->jon;
                                    } ?>
                                    <input type="hidden" name="jobordr" id="jobordr" value="<?= $joid ?>">
                                    <input type="text" class="form-control" value="<?= $jon ?>" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="jobordr">Document</label>
                                    <div style="padding-top: 5px;"><?= $docelement ?></div>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="enteredby">Entered By</label>
                                    <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $enterby; ?>" style="pointer-events:none;" readonly>
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="empcode">Emp Code</label>
                                    <input type="text" name="empcode" id="empcode" class="form-control" value="<?php echo $empcode; ?>" style="pointer-events:none;" readonly>
                                    <input type="hidden" name="uniqid" value="<?php echo $uniqid; ?>">
                                </div>
                            </div>

                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label for="ddt">Created Date</label>
                                    <input type="text" name="ddt" id="ddt" class="form-control" value="<?php echo date('d-m-Y', strtotime($cdt)); ?>" style="pointer-events:none;" readonly>
                                </div>
                            </div>

                        </div>
                        <div id="getdtll"></div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                           <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
                           <div class="panel-body" style="padding: 5px;">
                              <table class="table table-bordered table-fixed thead" style="margin-bottom: 0px;">
                                 <thead>
                                            <tr>
                                                <th class="text-center">Sl. No</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">By</th>
                                                <th class="text-center">Message/ Instruction</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Time</th>
                                                <th class="text-center">IP Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $getbmsqr = mysqli_query($con, "Select b.*, a.fullname FROM fin_voucher_history b LEFT JOIN mstr_emp a ON a.id=b.created_by where b.voucher_id=$supinvid");
                                            $sl = 0;
                                            if (mysqli_num_rows($getbmsqr) > 0) {
                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                    $remark = $fthbms->remark;
                                                    $fullname = $fthbms->fullname;
                                                    $descp = $fthbms->descp;
                                                    $appv_ips = $fthbms->appv_ip;
                                                    $cret_date = date("d-m-Y", strtotime($fthbms->created));
                                                    $cret_time = date("H:i a", strtotime($fthbms->created));
                                                    $sl++;
                                            ?>
                                                    <tr>
                                                        <td><?php echo $sl; ?></td>
                                                        <td><?php echo $remark; ?></td>
                                                        <td><?php echo $fullname; ?></td>
                                                        <td><?php echo $descp; ?></td>
                                                        <td><?php echo $cret_date; ?></td>
                                                        <td><?php echo $cret_time; ?></td>
                                                        <td><?php echo $appv_ips; ?></td>
                                                    </tr>
                                                <?php }
                                            } else {
                                                ?><tr>
                                                    <td colspan="5"><strong style="color:red;">! No History Trail Found</strong></td>
                                                </tr><?php
                                                    } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                        <?php
                        $deptid = getdeptid($con, $empcode);
                        $gettable = 'fin_voucher_history'; //refference table
                        $colfield1 = 'voucher_id'; //refference table  ref_id column name
                        $colfield2 = 'created_by'; //reffernece tbale column name
                        $colfield3 = 'status'; //reffernce table status column name

                        $approver =  checkbutton($con, $menuid, $stageNo, $status, '', '', $deptid, $totalamount, $gettable, $colfield1, $idm, $colfield2, $colfield3, $empcode);

                        // $approvers_array = explode(",", $approver);

                        if (strpos($approver, ',') !== false) {
                            $approvers_array = array_map('trim', explode(',', $approver));
                        } else {
                            $approvers_array = array(trim($approver));
                        }

                        $cntapprvrs = count($approvers_array);
                        $sessionid = $_SESSION['ERP_SESS_ID'];
                        //  print_r($approvers_array);echo "<br>";
                        //  echo $sessionid;echo "<br>";
                        // print_r($approvers_array);
                        ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                                <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>

                                    <div class="panel-heading clearfix p-1 bg-dark">
                                        <div class="pull-left">
                                            <div class="nav nav-pills">
                                                <?php
                                                if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                                ?>
                                                    <ul class="nav nav-tabs ">
                                                        <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>

                                                        <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>

                                                        <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>

                                                        <li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
                                                    <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>

                                                        <li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
                                                    <?php } ?>
                                                    </ul>

                                            </div>
                                        </div>

                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body p-1">
                                        <div class="tab-content p-0" id="tab_cntent">
                                            <?php if ($status != 4) { ?>
                                                <div class="tab-pane fade active in" id="approvel-pills">
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="approve">
                                                                    <h5 class="fw-bolder m-0">Approver Message</h5>
                                                                </label>
                                                                <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                                            <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } else { ?>
                                                <div class="tab-pane fade active in" id="release-pills">
                                                    <div class="row">
                                                        <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Release Message</h5>
                                                                </label>
                                                                <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                            <button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                        </div>
                                                        <!-- </form> -->
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    <?php } ?>
                                    </div>

                            </div>
                </form>


            </div>
        </div>
    </div>

    <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->

    <!-- Metis Menu Plugin JavaScript -->
    <script src="../js/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="../js/startmin.js"></script>

    <script>
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            //if (charCode > 31 && (charCode < 48 || charCode > 57))//for disallowing Decimal
            if (charCode > 31 && (charCode != 46 && (charCode < 48 || charCode > 57))) //for allowing decimal
                return false;
            return true;
        }

        function cnfrmupdt() {
            var trs = $("#trs").val();
            var tprs = $("#tprs").val();
            var descp = $("#descp").val();
            if (tprs != '' && tprs > 0 && trs == '') {
                $("#errormsg").html("! Please Select TDS.");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#trs").focus();
                return false;
            } else if (trs != '' && tprs == '') {
                $("#errormsg").html("! Please Enter TDS Percent.");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#tprs").focus();
                return false;
            } else if (descp == '') {
                $("#errormsg").html("! Please Enter Narration.");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#descp").focus();
                return false;
            } else if (confirm("Are you sure to Approve this ?")) {
                return true;
            } else {
                return false;
            }
        }

        function cnfrmcncl() {
            var descp = $("#descp").val();
            if (descp == '') {
                $("#errormsg").html("! Please Enter Narration.");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#descp").focus();
                return false;
            } else if (confirm("Are you sure to Cancel the Voucher ?")) {
                return true;
            } else {
                return false;
            }
        }

        function cnfrmrechk() {
            var descp = $("#descp").val();
            if (descp == '') {
                $("#errormsg").html("! Please Enter Narration.");
                $("#errordiv").show().delay(6000).fadeOut();
                $("#descp").focus();
                return false;
            } else if (confirm("Are you sure to send the Voucher for Re-Check ?")) {
                return true;
            } else {
                return false;
            }
        }

        function getValues() {
            var qty = 0;
            var rate = 0;


            var obj = document.getElementsByTagName("input");

            for (var i = 0; i < obj.length; i++) {
                if (obj[i].name == "qty[]") {
                    var qty = obj[i].value;
                }

                if (obj[i].name == "rt[]") {
                    var rate = obj[i].value;
                }

                if (obj[i].name == "amnt[]") {
                    if (qty > 0 && rate > 0) {
                        obj[i].value = (qty * rate).toFixed(2);
                    } else {
                        obj[i].value = 0;
                    }
                }


            }

            getgValues();

        }



        function getgValues() {

            var igsts = 0;
            var cgsts = 0;
            var sgsts = 0;
            var amnts = 0;
            var totalamnt = 0;
            var igstamnts = 0;
            var cgstamnts = 0;
            var sgstamnts = 0;
            var valls = 0;
            var vallsq = 0;
            var totamt = 0;
            var totamts = 0;

            var obj = document.getElementsByTagName("*");
            //var objs = document.getElementsByTagName("select");

            for (var i = 0; i < obj.length; i++) {

                if (obj[i].name == "amnt[]") {
                    var amnts = obj[i].value;
                    totamts = (parseInt(totamts) + parseInt(amnts)).toFixed(2);
                }

                if (obj[i].name == "igst[]") {
                    var igsts = obj[i].value;
                }

                if (obj[i].name == "cgst[]") {
                    var cgsts = obj[i].value;
                }

                if (obj[i].name == "sgst[]") {
                    var sgsts = obj[i].value;
                }



                if (obj[i].name == "igstamnt[]") {

                    if (igsts > 0 && amnts > 0) {


                        var vall = (amnts * igsts) / 100;

                        obj[i].value = vall.toFixed(2);

                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "cgstamnt[]") {

                    if (cgsts > 0 && amnts > 0) {


                        var vall = (amnts * cgsts) / 100;

                        obj[i].value = vall.toFixed(2);

                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "sgstamnt[]") {

                    if (sgsts > 0 && amnts > 0) {


                        var vall = (amnts * sgsts) / 100;

                        obj[i].value = vall.toFixed(2);

                    } else {
                        obj[i].value = 0;
                    }
                }

                if (obj[i].name == "igstamnt[]") {
                    var igstamnts = obj[i].value;
                }

                if (obj[i].name == "cgstamnt[]") {
                    var cgstamnts = obj[i].value;
                }

                if (obj[i].name == "sgstamnt[]") {
                    var sgstamnts = obj[i].value;
                }

                if (obj[i].name == "gstamnt[]") {

                    obj[i].value = 0;

                    var vallsq = (parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);

                    obj[i].value = vallsq;

                }

                if (obj[i].name == "totalamnt[]") {

                    obj[i].value = 0;

                    var valls = (parseInt(amnts) + parseInt(igstamnts) + parseInt(cgstamnts) + parseInt(sgstamnts)).toFixed(2);

                    obj[i].value = valls;
                    totamt = (parseInt(totamt) + parseInt(valls)).toFixed(2);
                }
            }

            document.getElementById('amt').value = totamts; //amt
            document.getElementById('tam').value = totamt; //tam
        }

        function checkper() {


            var tprs = document.getElementById("tprs").value;
            var amt = document.getElementById("amt").value;

            var vas = (tprs * amt) / 100;

            document.getElementById("trspamnt").value = vas.toFixed(2);

        }
    </script>
    <script>
        function callme(type) {
            $.ajax({
                url: "../finance/VendorAll/modals.php",
                method: "POST",
                data: {
                    type: type
                },
                success: function(data) {
                    var $tabContent = $('#tab_cntent');
                    $tabContent.empty();
                    var obj = JSON.parse(data);
                    $tabContent.html(obj['pgHtml']);
                    console.log(obj['pgHtml']);
                }

            });
        }

        function aprve() {
            var msg = $('#appr_msg').val().trim();
            if (msg === '') {
                alert('Please provide the Message !')
                $("#appr_msg").css("border", 'red');
                $('#appr_msg').css("border", "1px solid red");
                $('#appr_msg').focus();
                return false;
            }
            var confirmAction = confirm("Are you sure you want to Approve ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the default action if user cancels
            } else {
                $("form").submit();
            }
        }

        function reck() {
            var msg = $('#rechk_msg').val().trim();
            if (msg === '') {
                alert('Please provide the Message !')
                $("#rechk_msg").css("border", 'red');
                $('#rechk_msg').css("border", "1px solid red");
                $('#rechk_msg').focus();
                return false;
            }
            var confirmAction = confirm("Are you sure you want to Recheck ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the default action if user cancels
            } else {
                $("form").submit();
            }
        }

        function cencel() {
            var msg = $('#cancel_rf').val().trim();
            if (msg === '') {
                $("#cancel_rf").css("border", 'red');
                $("#cancel_rf").css("border", "1px solid red");
                $('#cancel_rf').focus();
                alert('Please provide a reject reason.');
                return false;
            }
            var confirmAction = confirm("Are you sure you want to Reject ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the form submission if user cancels
            } else {
                $('form').submit(); // Submit the form if user confirms
            }
        }

        function hold() {
            var hold_days = $("#hold_days").val();
            var msg = $('#hold_msg').val().trim();
            if (hold_days == "") {
                $("#hold_days").css('border', '1px solid red');
                $("#hold_days").focus();
                return false;
            }
            if (msg === '') {
                $("#hold_msg").css("border", "1px solid red");
                $('#hold_msg').focus();
                alert('Please provide a Hold reason.');
                return false;
            }
            var confirmAction = confirm("Are you sure you want to Hold ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the form submission if user cancels
            } else {
                $('form').submit(); // Submit the form if user confirms
            }
        }

        function rels() {
            var msg = $('#release_msg').val().trim();
            if (msg === '') {
                $("#hold_msg").css("border", "1px solid red");
                $('#hold_msg').focus();
                alert('Please provide a Release reason.');
                return false;
            }
            var confirmAction = confirm("Are you sure you want to Release ?");
            if (!confirmAction) {
                event.preventDefault(); // Cancel the form submission if user cancels
            } else {
                $('form').submit(); // Submit the form if user confirms
            }
        }
    </script>

</body>

</html>