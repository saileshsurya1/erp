<?php
include('../../auth.php');
include('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
include('../../new_header.php');
include('dbFuncation.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: pfrreport.php
# About Page: This page is used for PFR reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 16-08-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 
# Linked Page(s): 
# Database Tables: pfr, pfr_details,fin_payment_request_other,pfr_history, etc
//======================================================================================

$db = new dbFuncation($con);
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $previous = $_GET['prv'];
} else { ?>
    <script>
        document.getElementById('backButton').addEventListener('click', function(event) {
            event.preventDefault();
            var previousPageURLs = sessionStorage.getItem('previousPageURLsPFR');
            if (previousPageURLs) {
                window.location.href = previousPageURLs;
            } else {
                alrt('There is a some problem ! Try again...')
                <?php
                $redirectUrl = '';
                $redirectUrl = 'pfrreport_ph.php';
                echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                ?>
            }
        });
    </script>
<?php echo "Invalid ID parameter.";
}
?>
<title>PFR Approval</title>
<style>
    .table-responsive {
        overflow-y: auto;
        max-height: 400px;
        border: 1px solid #dcd3d3;

    }

    .sticky-thead {
        position: sticky;
        top: -1px;
        z-index: 1;

    }


    /* for firefox and other bowser table border style  */
    table {
        width: 100%;
        /* text-align: center; */
        border-collapse: separate;
        /* Don't collapse */
        border-spacing: 0;
    }

    table th {
        /* Apply both top and bottom borders to the <th> */
        border-top: 2px solid;
        border-bottom: 2px solid;
        border-right: 2px solid;
        text-align: center;
    }

    table td {
        /* For cells, apply the border to one of each side only (right but not left, bottom but not top) */
        border-bottom: 2px solid;
        border-right: 2px solid;
    }

    table th:first-child,
    table td:first-child {
        border-left: 2px solid;
    }

    table thead th {
        position: sticky;
        top: 0;
        background-color: #e0cfb0;
    }

    .table>thead>tr>th,
    .table>tbody>tr>td {
        vertical-align: middle;
    }
</style>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success p-2 fw-bolder text-center">PFR Update Details
                <span class="float-right list_icon " style="margin-top:2px">
                    <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list "></i> Payment Reqest Details:</h5>
                </div>
                <div class="panel-body p-1">
                    <?php
                    $query = $db->getRecordsfromDatabase('', "", "AND b.id='$id'");
                    $row = mysqli_fetch_assoc($query);

                    $pay_request_id = $row['pay_request_id'];
                    $pr_num = $row['pr_num'];
                    $payreq_dt = $row['payreq_dt'];
                    $org_id = $row['organisation_id'];
                    $orgn_name = $db->ShowNamefromid("organisation", "prj_organisation", "id='$org_id'");
                    $prjid = $row['prjid'];
                    $project_name = $db->ShowNamefromid("pname", "prj_project", "id='$prjid'");
                    $subprj_id = $row['subprj_id'];
                    $sub_prj_name = $db->ShowNamefromid("spname", "prj_subproject", "id='$subprj_id'");
                    $othrhead = $row['othrhead'];
                    $otherHeadName = $db->ShowNamefromid("subtypenm", "fin_grouping_subtype", "id='$othrhead' AND lnkwith !='Indivisual' AND lnkwith !=''");
                    $col_nm = $db->ShowNamefromid("col_nm", "fin_grouping_subtype", "id='$othrhead' AND lnkwith !='Indivisual' AND lnkwith !=''");
                    $lnkwith = $db->ShowNamefromid("lnkwith", "fin_grouping_subtype", "id='$othrhead' AND lnkwith !='Indivisual' AND lnkwith !=''");
                    $prtclr = $row['prtclr'];
                    $prtclrname = $db->ShowNamefromid("$col_nm", "$lnkwith", "id='$prtclr'");
                    $payreq_amt = $row['payreq_amt'];
                    $pfr_comp_time = $row['pfr_comp_time'];
                    $payreq_by_id = $row['payreq_by_id'];
                    $payreq_by_name = $db->getFullName("mstr_emp", "id='$payreq_by_id'");
                    $res_person_id = $row['res_person'];
                    $res_person_name = $db->getFullName("mstr_emp", "id='$res_person_id'");
                    $attachments = $row['attachments'];
                    $payreq_message = $db->ShowNamefromid("reqmsg", "fin_payment_request_others", "payreq_id = '" . $pay_request_id . "'");
                    $file_url = '../payment/' . $attachments;
                    $otherid = $row['otherid'];
                    ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="form-row mt-1">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cmpny_nme">Payment Req. No : </label>
                                        <?php echo  $pr_num ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cmpny_nme">Organisation : </label>
                                        <?php echo  $orgn_name ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Head : </label>
                                        <?php echo $otherHeadName ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Project Name : </label>
                                        <?php echo $project_name ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="cmpny_nme">Sub Project Name : </label>
                                        <?php echo $sub_prj_name ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Payment to be Credit to : </label>
                                        <?php echo $prtclrname ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Request Date : </label>
                                        <?php
                                        $dt = new DateTime($payreq_dt);
                                        echo date_format($dt, 'd-M-Y') ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Request By : </label>
                                        <?php echo $payreq_by_name ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Request Amount : </label>
                                        <?php echo $payreq_amt ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">PFR Responsible Person : </label>
                                        <?php echo $res_person_name ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">PFR Completetion Date : </label>
                                        <?php
                                        $dt = new DateTime($pfr_comp_time);
                                        echo  date_format($dt, "d-M-Y"); ?>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <label for="Product">Attachments: </label><br>
                                    <?php
                                    $paths = explode(",", $attachments);
                                    $images = array();
                                    $pdfs = array();
                                    $otherDocs = array();

                                    foreach ($paths as $path) {
                                        $path = trim($path);
                                        if (!empty($path)) {
                                            $fileInfo = pathinfo($path);
                                            $extension = strtolower($fileInfo['extension']);

                                            // Check if it's an image file (jpeg, jpg, png, gif)
                                            if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
                                                $images[] = $path;
                                            } elseif (in_array($extension, array('pdf'))) {
                                                $pdfs[] = $path;
                                            } elseif (in_array($extension, array('xls', 'xlsx', 'doc', 'docx'))) {
                                                $otherDocs[] = $path;
                                            }
                                        }
                                    }

                                    // Display images in one line  sreedhar
                                    echo '<div class="form-group" style="display: flex;">';
                                    foreach ($images as $path) {
                                        echo '<div class="m-0" style="height:100px;width:150px" id="imgDiv">';
                                        echo '<img src="../payment/' . $path . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100">';
                                        echo '</div>';
                                    }
                                    echo '</div>';

                                    // Display PDFs and other documents with a label in a separate line
                                    if (!empty($pdfs) || !empty($otherDocs)) {
                                        echo '<div class="">';
                                        if (!empty($pdfs)) {
                                            echo '<label for="pdfLabel">PDF: </label>';
                                            foreach ($pdfs as $path) {
                                                echo '<a href="../payment/' . $path . '" target="_blank" style="color:blue">Downlod</a><br>';
                                            }
                                        }
                                        if (!empty($otherDocs)) {
                                            echo '<label for="otherDocsLabel">Other Documents: </label>';
                                            foreach ($otherDocs as $path) {
                                                echo '<a href="../payment/' . $path . '" target="_blank" style="color:blue">Downlod</a><br>';
                                            }
                                        }
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="po_no">Payment Request Message : </label>
                                        <?php echo  $payreq_message; ?>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- table Design -->
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class=" panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Trail:</h5>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body" style="max-height: fit-content; padding:5px">
                    <div class="table-responsive" style="max-height: 200px;">
                        <table class="table table-striped table-bordered m-0 table-hover">
                            <thead>
                                <tr class="bg-success">
                                    <th style="width: 73px;">Sl.NO</th>
                                    <th>Status</th>
                                    <th>By</th>
                                    <th>Date</th>
                                    <th>Remark</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <?php
                            $query = $db->FatchData('fin_payreq_aprvl_msg', "payreqid= $pay_request_id");
                            $sl = 0;
                            while ($row4 = mysqli_fetch_assoc($query)) {
                                $message = $row4['reqaprvlmsg'];
                                $created_at = $row4['created_on'];
                                $created_by =  $row4['stat_msg_by'];
                                $remarks = $row4['stage_remark'];
                                $act_status = $row4['payreq_status'];
                                if ($act_status == 1) {
                                    $messg = "Finally Approved";
                                    $color = "Green";
                                } else if ($act_status == 0) {
                                    $messg =  "Raised";
                                    $color = "#ffb019";
                                } else if ($act_status == 6) {
                                    $messg = "Rejected";
                                    $color = "darkred";
                                } else if ($act_status == 4) {
                                    $messg = "Hold";
                                    $color = "#fb506e";
                                } else {
                                    $messg = "passed";
                                    $color = "darkblue";
                                }
                                $sl++;
                            ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $sl; ?></td>
                                        <td style="color:<?= $color ?>"><b><i><?php echo $messg; ?></i></b></td>
                                        <td><?php echo $created_by = $db->getFullName('mstr_emp', "id=$created_by"); ?></td>
                                        <td><?php echo $created_at; ?></td>
                                        <td><?php echo $remarks; ?></td>
                                        <td><?php echo $message; ?></td>
                                    </tr>
                                <?php
                            }
                                ?>
                                </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class=" panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Spend Details:</h5>
                </div>
                <div class="panel-body" style="max-height: fit-content; padding:5px">
                    <div class="table-responsive" style="text-align: center; max-height: 400px; overflow-y: auto;">
                        <table class="table table-striped table-bordered m-0 table-hover order_teb mytable">
                            <thead class="bg-success" style="position: sticky; top: 0; z-index: 1;">
                                <tr class="bg-warning">
                                    <th style="width: 53px;">Sl. No</th>
                                    <th width="">Payment Request No.</th>
                                    <th width="">Payment Request Date</th>
                                    <th width="">Payment Assign Date</th>
                                    <th width="">Amount Spend Date</th>
                                    <th width="">Amount Spend Purpose</th>
                                    <th width="">Attachment</th>
                                    <th width="">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query1 = $db->getRecordsfromDatabase('', "", "AND b.id='$id'");
                                $row = mysqli_fetch_assoc($query1);

                                $payreq_dt = $row['payreq_dt'];
                                $pay_req_no = $row['pr_num'];

                                $pfrid = $db->ShowNamefromid("id", "pfr", "fin_oth_req_id = $id");
                                $total_amnt = $db->ShowNamefromid("total_amnt", "pfr", "pr_num = '$pay_req_no'");
                                $amnt_asign = $db->ShowNamefromid("amnt_asign", "pfr", "pr_num = '$pay_req_no'");
                                // echo $pfrid ;
                                $query2 = $db->FatchData("pfr_details", "pfr_id = '$pfrid' AND pr_num ='$pay_req_no'");
                                $total_amount = 0;
                                $sl = 0;
                                while ($row2 = mysqli_fetch_assoc($query2)) {
                                    // $pfr_id = $row3['id'];
                                    $amnt_spen_dt = $row2['amnt_spen_dt'];
                                    $amnt_spen_pur = $row2['amnt_spen_pur'];
                                    $amount = $row2['amount'];
                                    $attachment23 = $row2['attachments'];

                                    $total_amount = $total_amount + $amount;
                                    $sl++;

                                ?>
                                    <tr>
                                        <td> <?= $sl ?></td>
                                        <td><?php echo $pay_req_no ?></td>
                                        <td><?php echo $payreq_dt ?></td>
                                        <td><?php echo "Not Availble"; ?></td>
                                        <td><?php echo $amnt_spen_dt ?></td>
                                        <td><?php echo $amnt_spen_pur ?></td>
                                        <td><?php if ($attachment23) { ?><a href="<?php echo $attachment23; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
                                            <?php } ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($amount, '1');  ?></td>
                                    </tr>
                                <?php

                                }

                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="7" style="text-align: right;"> <b>Grand Total</b></td>
                                    <td class="text-right"><input type="hidden" name="pfr_id" value="<?php echo $pfrid; ?>">
                                        <input type="hidden" name="asignamount" class="form-control asignamount" id="asignamount" value="<?php echo $payreq_amt ?>" readonly> <!--- for now checking purpose i have added hear request amount forther it have to change assign amount-->
                                        <label for=""><?php echo $db->formatIndianCurrencySP($total_amount, '1'); ?></label>
                                        <input type="hidden" name="total" id="total" class="form-control" value="<?php echo $total_amount; ?>" readonly>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>


                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="panel panel-default">
                <div class="panel-heading bg-dark">
                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>PFR Details Action Trail:</h5>
                </div>
                <div class="panel-body" style="max-height: fit-content; padding:5px">
                    <div class="table-responsive" style="max-height: 200px;">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr class="bg-success">
                                    <th style="width: 73px;">Sl.NO</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Created Date</th>
                                    <th>Remark</th>
                                    <th>Message</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($con, "SELECT * FROM pfr_history WHERE pfr_id='$pfrid' ORDER BY id ASC");
                                $sl = 0;
                                while ($row4 = mysqli_fetch_assoc($query)) {
                                    $message = $row4['message'];
                                    $created_at = $row4['created_at'];
                                    $created_by = $row4['created_by'];
                                    $remarks = $row4['remarks'];
                                    $act_status = $row4['act_status'];
                                    $IP_Adds = $row4['IP_Adds'];
                                    if (empty($IP_Adds)) $IP_Adds = 'Not Available';

                                    // Determine the message and color based on act_status
                                    if ($act_status == '1') {
                                        $messg = "Finally Approved";
                                        $color = "Green";
                                    } elseif ($act_status == '0') {
                                        $messg = "Raised";
                                        $color = "#ffb019";
                                    } elseif ($act_status == '2') {
                                        $messg = "Initial Approve";
                                        $color = "#ffb019";
                                    } elseif ($act_status == '6') {
                                        $messg = "Rejected";
                                        $color = "darkred";
                                    } elseif ($act_status == '4') {
                                        $messg = "Hold";
                                        $color = "#fb506e";
                                    } elseif ($act_status == '1001') { // Handles NULL or empty values
                                        $messg = "Partial Submitted";
                                        $color = "darkblue";
                                    } elseif ($act_status == '319') { // Handles NULL or empty values
                                        $messg = "Reassigned";
                                        $color = "darkblue";
                                    } else {
                                        $messg = "";
                                        $color = "black";
                                    }

                                    $sl++;
                                ?>
                                    <tr>
                                        <td><?php echo $sl; ?></td>
                                        <td style="color:<?= $color ?>"><b><i><?php echo $messg; ?></i></b></td>
                                        <td><?php echo $created_by = $db->getFullName('mstr_emp', "id=$created_by"); ?></td>
                                        <td><?php echo $created_at; ?></td>
                                        <td><?php echo $remarks; ?></td>
                                        <td><?php echo $message; ?></td>
                                        <td><?php echo $IP_Adds; ?></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <?php
        $created_by = $res_person_id;
        $url = "finance/pfr/pfrapproval.php";
        $menuid = getMenuById($con, $url);
        $stage_no = $db->ShowNamefromid("current_aprvl_stage", "pfr", "fin_oth_req_id =$otherid");
        $status = $db->ShowNamefromid('apv_status', "pfr", "fin_oth_req_id=$otherid");
        $deptid = getdeptid($con, $created_by); // to get dept id
        $total_amnt = $db->ShowNamefromid("total_amnt", "pfr", "fin_oth_req_id =$otherid");
        $gettable = 'pfr_history'; //refference table
        $colfield1 = 'pfr_id'; //refference table  ref_id column name
        $refdata1 = $db->ShowNamefromid('id', "pfr", "fin_oth_req_id=$otherid"); //main table id
        $colfield2 = 'created_by'; //reffernece tbale column name
        $colfield3 = 'act_status'; //reffernce table status column name

        $approver =  checkbutton($con, $menuid, $stage_no, $status, '', '', $deptid, $total_amnt, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by);

        $approvers_array = explode(",", $approver);
        $cntapprvrs = count($approvers_array);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        // print_r($approvers_array);echo "<br>";
        // echo $sessionid;
        //print_r($approvers_array);
        if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="panel panel-default">

                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                            <div class="nav nav-pills">
                                <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                                <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                            </div>
                        </div>

                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">
                            <?php if ($status != 4) { ?>
                                <div class="tab-pane fade active in" id="approvel-pills">
                                    <div class="row">
                                        <form action="util_approve.php" method="post" enctype="multipart/form-data" id="approveformdata">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="approve">
                                                        <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                    </label>
                                                    <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" name="previous" value="<?php echo $previous; ?>" id="previous">
                                                <input type="hidden" name="pfr_id" value="<?php echo $refdata1; ?>" id="pfr_id">
                                                <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                <button type="submit" name="approve_submit" id="approve_Submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="reject-pills">
                                    <form action="util_approve.php" method="post" enctype="multipart/form-data" id="cancelformdata">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <label for="cancel_rf">
                                                        <h5 class="fw-bolder m-0">Reject Reason</h5>
                                                    </label>
                                                    <textarea class="form-control" name="cancel_rf" id="cancel_rf" rows="3" style="resize: none;" placeholder="Mention briefly why you want to Cancel it"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" name="previous" value="<?php echo $previous; ?>" id="previous">
                                                <input type="hidden" name="pfr_id" value="<?php echo $refdata1; ?>" id="pfr_id">
                                                <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>" id="menu_id">
                                                <input type="hidden" name="status" value="<?php echo $status; ?>" id="status">
                                                <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>" id="stage_no">
                                                <input type="hidden" name="creator" value="<?php echo $created_by; ?>" id="creator">
                                                <button type="submit" name="cancel_submit" id="cancel_submit" class="btn btn-success mr-2 mt-4">Submit</button>
                                            </div>
                                    </form>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- /.panel-body -->

                </div>
            </div>
        <?php } ?>
    </div>


   

</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>



<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>

<script>
    $(document).ready(function() {

        document.getElementById('backButton').addEventListener('click', function(event) {
            event.preventDefault();
            var previousPageURLs = sessionStorage.getItem('previousPageURLsPFR');
            if (previousPageURLs) {
                window.location.href = previousPageURLs;
            } else {
                <?php
                $redirectUrl = '';
                if ($previous == 'lst1') {
                    $redirectUrl = 'pfrreport_ph.php';
                } else if ($previous == 'lst2') {
                    $redirectUrl = 'mypfrreport.php';
                } else if ($previous == 'lst3') {
                    $redirectUrl = 'pfrapproval.php';
                } else if ($previous == 'lst4') {
                    $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
                } else {
                    $redirectUrl = 'pfrapproval.php';
                }
                echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                ?>
            }
        });

        $('#approve_Submit').on('click', function(event) {
            var msg = $('#appr_msg').val().trim();
            var pfr_id = $("#pfr_id").val();
            var menu_id = $("#menu_id").val();
            var status = $("#status").val();
            var stage_no = $("#stage_no").val();
            var creator = $("#creator").val();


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
                $("#approveformdata").submit();
            }

        });
        $('#cancel_submit').on('click', function(event) {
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
                $('#cancelformdata').submit(); // Submit the form if user confirms
            }
        });

        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
        document.addEventListener('keydown', function(e) {
            if (e.keyCode === 123) {
                e.preventDefault();
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode === 73) {
                e.preventDefault();
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode === 74) {
                e.preventDefault();
            }
            if (e.ctrlKey && e.keyCode === 85) {
                e.preventDefault();
            }
            if (e.ctrlKey && e.shiftKey && e.keyCode === 67) {
                e.preventDefault();
            }
        });

    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });
</script>