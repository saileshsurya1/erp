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
$user_ip = $_SERVER['REMOTE_ADDR'];
?>

<title>PFR Details & Update </title>
<style type="text/css">
    .iti {
        position: relative;
        display: block;
    }
</style>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_payment.js"></script>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $otherid = $_GET['id'];
    $previous = $_GET['prv'];
} else {
    echo "Invalid ID parameter.";
}

$query5 = $db->getRecordsfromDatabase('a.payreq_amt,a.pr_num,b.res_person', "", "AND b.id='$id'");
$row5 = mysqli_fetch_assoc($query5);
// echo '<br><br><br><br><br><br><br><br><br><br>';
$payreq_amt = $row5['payreq_amt'];
$pr_num = $row5['pr_num'];
$res_person = $row5['res_person'];

$sql29 = mysqli_query($con, "SELECT fin_oth_req_id FROM pfr WHERE `fin_oth_req_id` = '$id'");
$row = mysqli_fetch_row($sql29);
// print_r($row);
if (!($row > 0)) {
    $sql39 = mysqli_query($con, "INSERT INTO `pfr`(`pr_num`,`res_person`, `fin_oth_req_id`, `amnt_asign`, `status`) VALUES ('$pr_num','$res_person','$id','$payreq_amt',1)");
}
?>
<?php

if (isset($_POST['submit'])) {
    if (isset($_POST["spend_dt"], $_POST["purpose"], $_POST["amnt"])) {
        $spendDtArray = $_POST["spend_dt"];
        $purposeArray = $_POST["purpose"];
        $amntArray = $_POST["amnt"];
        $attachmentArray = $_FILES['attachment'];
        $amntasign = $_POST['total'];


        $pfr_id = $_POST["pfr_id"];
        $uploadsDir = "uploads/";
        $Totalamntasign = 0;

        $url = "finance/pfr/pfrapproval.php";
        $menuid = getMenuById($con, $url);
        $otherid = $_POST["otherid"];
        $created_on = date('Y-m-d H:i:s');

        // Start transaction
        mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);

        try {
            for ($i = 0; $i < count($spendDtArray); $i++) {
                $spendDt = mysqli_real_escape_string($con, $spendDtArray[$i]);
                $purpose = mysqli_real_escape_string($con, $purposeArray[$i]);
                $amnt = mysqli_real_escape_string($con, $amntArray[$i]);

                $fileName = $attachmentArray['name'][$i];
                $tempLocation = $attachmentArray['tmp_name'][$i];
                $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowedFileType = array("jpeg", "jpg", "jfif", "pjpeg", "pjp", "png", "pdf");

                if (in_array($fileType, $allowedFileType)) {
                    $fileDir = $uploadsDir . $pfr_id . "/";

                    if (!file_exists($fileDir)) {
                        mkdir($fileDir, 0755, true); // More secure permissions
                    }

                    $filePath = $fileDir . $fileName;

                    if (!move_uploaded_file($tempLocation, $filePath)) {
                        throw new Exception("Unable to move file $filePath");
                    }

                    // Insert into pfr_details
                    $sql = "INSERT INTO pfr_details (pfr_id, pr_num, amnt_spen_dt, amnt_spen_pur, amount, attachments) 
                            VALUES ('$pfr_id', '$pr_num', '$spendDt', '$purpose', '$amnt', '$filePath')";
                    if (!mysqli_query($con, $sql)) {
                        throw new Exception("Error: " . mysqli_error($con));
                    }

                    $Totalamntasign += $amnt;
                } else {
                    throw new Exception("Invalid file type for record with amount = $amnt. Allowed types: JPEG, JPG, PNG, PDF.");
                }
            }

            // Update PFR table with total and pending amount
            $akdf = mysqli_query($con, "SELECT SUM(amount) AS AssignSum FROM pfr_details WHERE pfr_id='$pfr_id' GROUP BY pfr_id");
            if (!$akdf) {
                throw new Exception("Error fetching assigned amount: " . mysqli_error($con));
            }

            $reor = mysqli_fetch_object($akdf);
            $AssignSum = $reor->AssignSum ?? 0;

            $RequestAmount = $db->ShowNamefromid('amnt_asign', 'pfr', "id='$pfr_id'");
            $pending_amt = ($RequestAmount - $AssignSum);

            $sql2t = "UPDATE `pfr` SET `total_amnt`=$AssignSum, `amnt_pending`=$pending_amt WHERE id=$pfr_id";
            if (!mysqli_query($con, $sql2t)) {
                throw new Exception("Error updating PFR table: " . mysqli_error($con));
            }

            // Final submission or partial update
            $payreq_amt = $db->ShowNamefromid('total_amnt', 'pfr', "id='$pfr_id'");
            $amnt_asign = $db->ShowNamefromid('amnt_asign', 'pfr', "id='$pfr_id'");
            if ($payreq_amt == $amnt_asign) {
               
                $last_id = $pfr_id;
                
                $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
                $fetch = mysqli_fetch_object($qry);
                $created_by = $fetch->fullname;

                $update = "UPDATE `pfr` SET `apv_status`=0, `current_aprvl_stage`=0, `is_sub`=1 WHERE `id`=$pfr_id";
                $insert = "INSERT INTO `pfr_history`(`pfr_id`, `fin_oth_req_id`, `message`, `created_at`, `created_by`, `remarks`,`stage_no`, `act_status`,`IP_Adds`) VALUES ($pfr_id, $otherid, 'Submitted', '$created_on', $sessionid, 'Submitted details', 0, 0, '$user_ip')";
                if (!mysqli_query($con, $update) || !mysqli_query($con, $insert)) {
                    throw new Exception("Error finalizing submission: " . mysqli_error($con));
                }
                $msg = 'PFR Report Update Completed and Final Submitted Successfully!';
            } else {
                $update_partial = "UPDATE `pfr` SET `apv_status`=NULL, `current_aprvl_stage`=NULL, `is_sub`=NULL WHERE `id`=$pfr_id";
                $history_partial = "INSERT INTO `pfr_history`(`pfr_id`, `fin_oth_req_id`, `message`, `created_at`, `created_by`, `remarks`, `stage_no`, `act_status`, `IP_Adds`) VALUES ($pfr_id, $otherid, 'The PFR details entries have been submitted.', '$created_on', $sessionid, 'Partially submitted', '', '1001', '$user_ip')";
                if (!mysqli_query($con, $update_partial) || !mysqli_query($con, $history_partial)) {
                    throw new Exception("Error updating partial submission: " . mysqli_error($con));
                }
                $msg = 'The PFR details entries have been Partially submitted, And Still ' .$pending_amt . 'is Pending to give update' ;
            }

            // Commit transaction
            mysqli_commit($con);
            ?>
            <script>
                alert('<?php echo $msg; ?>');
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
                            $redirectUrl = 'mypfrreport.php';
                        }
                        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                        ?>
                    }
            </script>
            <?php
        } catch (Exception $e) {
            // Rollback transaction in case of error
            mysqli_rollback($con);
            ?>
            <script>
                alert('Error: <?php echo $e->getMessage(); ?>');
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
                            $redirectUrl = 'mypfrreport.php';
                        }
                        echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                        ?>
                    }
            </script>
            <?php
        }
    }
}

if (isset($_POST['fsubmit'])) {
    $url = "finance/pfr/pfrapproval.php";
    $menuid = getMenuById($con, $url);
    $pfr_id = $_POST["pfr_id"];
    $last_id = $pfr_id;
    $otherid = $_POST["otherid"];
    $status = 0;
    $created_on = date('Y-m-d H:i:s');

    // Start transaction
    mysqli_begin_transaction($con, MYSQLI_TRANS_START_READ_WRITE);

    try {
        // Fetch creator details
        $qry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$sessionid'");
        $fetch = mysqli_fetch_object($qry);
        $created_by = $fetch->fullname;

        // Update PFR table
        $update = mysqli_query($con, "UPDATE `pfr` SET `apv_status`=0, `current_aprvl_stage`=0, `is_sub`=1 WHERE `id`=$pfr_id");
        if (!$update) {
            throw new Exception("Failed to update PFR table.");
        }

        // Insert into PFR history
        $update1 = mysqli_query($con, "INSERT INTO `pfr_history`(`pfr_id`, `fin_oth_req_id`, `created_at`, `created_by`, `stage_no`, `act_status`,`IP_Adds`) VALUES ($pfr_id, $otherid, '$created_on', $sessionid, 0, 0, '$user_ip')");
        if (!$update1) {
            throw new Exception("Failed to insert into PFR history.");
        }

        // Workflow Notification
        $deptid = getdeptid($con, $sessionid);
        $requestdetails = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`=$sessionid");
        $requestrecord = mysqli_fetch_assoc($requestdetails);
        $creatornm = $requestrecord['fullname'];

        $employeeid = getapprover($con, $menuid, 0, 0, $project_id = '', $subproj_id = '', $deptid, $request_amount = '', $sessionid);
        $notificationmsg = "PFR Report Submitted by: " . $creatornm . " and pending for Approval from your side."; // Notification message to next approver

        $notificationSent = sendWfnotification($con, $notificationmsg, $last_id, "PFR", '', '', $employeeid, "finance/pfr/appv_pfr_report.php?id=$otherid", $sessionid);
        if (!$notificationSent) {
            throw new Exception("Failed to send workflow notification.");
        }

        // Commit transaction if everything succeeds
        mysqli_commit($con);

        ?>
        <script>
            alert('Error: <?php echo $e->getMessage(); ?>');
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
                        $redirectUrl = 'mypfrreport.php';
                    }
                    echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                    ?>
                }
        </script>
        <?php
    } catch (Exception $e) {
        // Rollback transaction in case of an error
        mysqli_rollback($con);

        ?>
        <script>
            alert('Error: <?php echo $e->getMessage(); ?>');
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
                        $redirectUrl = 'mypfrreport.php';
                    }
                    echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                    ?>
                }
        </script>
        <?php
    }
}

?>

<div id="page-wrapper">
    <section class="top-sec">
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
                        $payreq_message = $db->ShowNamefromid("reqmsg", "fin_payment_request_others", "payreq_id = '" . $pay_request_id . "'"); // get message for 
                        $file_url = '../payment/' . $attachments;

                        $otherid = $row['otherid'];

                        ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class=" panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Payment Request Trail:</h5>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" style="max-height: fit-content; padding:5px">
                        <div class="table-responsive" style="max-height: 200px;">
                            <table class="table table-striped table-bordered table-hover">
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
                            <form action="" name="myfromsri" id="myfromsri" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="otherid" value="<?php echo $otherid; ?>">
                                <table class="table table-striped table-bordered table-hover order_teb mytable">
                                    <thead class="bg-success" style="position: sticky; top: 0; z-index: 1;">
                                        <tr>
                                            <th class="text-center" width="10%" style="vertical-align: middle;">Payment Request No.</th>
                                            <th class="text-center" width="5%" style="vertical-align: middle;">Payment Request Date</th>
                                            <th class="text-center" width="5%" style="vertical-align: middle;">Payment Assign Date</th>
                                            <th class="text-center" width="5%" style="vertical-align: middle;">Sl. No.</th>
                                            <th class="text-center" width="10%" style="vertical-align: middle;">Amount Spend Date</th>
                                            <th class="text-center" width="35%" style="vertical-align: middle;">Amount Spend Purpose</th>
                                            <th class="text-center" width="10%" style="vertical-align: middle;">Attachment <br>
                                                <span class="text-danger text-left" style="font-size: 4px;">Supported Formats : (jpeg,jpg,pjpeg,pjp,png,pdf)</span>
                                            </th>
                                            <th class="text-center" width="20%" style="vertical-align: middle;">Amount</th>
                                            <th class="text-center" width="10%" style="vertical-align: middle;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query1 = $db->getRecordsfromDatabase('', "", "AND b.id='$id'");
                                        $row = mysqli_fetch_assoc($query1);

                                        $payreq_dt = $row['payreq_dt'];
                                        $pay_req_no = $row['pr_num'];

                                        $pfrid = $db->ShowNamefromid("id", "pfr", "fin_oth_req_id = $id");
                                        $isfsub = $db->ShowNamefromid("is_sub", "pfr", "fin_oth_req_id = $id");
                                        $total_amnt = $db->ShowNamefromid("total_amnt", "pfr", "fin_oth_req_id = $id");
                                        $amnt_asign = $db->ShowNamefromid("amnt_asign", "pfr", "fin_oth_req_id = $id");
                                        // echo $pfrid ;
                                        $query2 = $db->FatchData("pfr_details", "pfr_id = '$pfrid' AND pr_num ='$pay_req_no'");
                                        $total_amount = 0;
                                        $sl = 0;
                                        if ((mysqli_num_rows($query2) <= 0) && ($sessionid != $res_person)) {
                                            echo "<tr><td colspan='9' style='font-weight:bolder;color:red'>No Records Available</td></tr>";
                                        } else {
                                            while ($row2 = mysqli_fetch_assoc($query2)) {
                                                // $pfr_id = $row3['id'];
                                                $amnt_spen_dt = $row2['amnt_spen_dt'];
                                                $amnt_spen_pur = $row2['amnt_spen_pur'];
                                                $amount = $row2['amount'];
                                                $attachment23 = $row2['attachments'];

                                                $total_amount = $total_amount + $amount;
                                                $sl++; ?>
                                                <tr>
                                                    <td>
                                                        <input type="text" name="pay_req_no" class="form-control" value="<?php echo $pay_req_no ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="date" name="pay_req_dt" class="form-control" value="<?php echo $payreq_dt ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="date" name="pay_asign_dt" class="form-control" value="<?php  ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <?= $sl ?>
                                                    </td>
                                                    <td>
                                                        <input type="date" name="spend_dt" class="form-control " value="<?php echo $amnt_spen_dt ?>" readonly>
                                                    </td>
                                                    <td>
                                                        <textarea class="form-control align-left" name="purpose" disabled><?php echo $amnt_spen_pur; ?></textarea>
                                                        <!-- <input type="text" name="purpose"  class="form-control " value="<?php echo $amnt_spen_pur ?>" readonly> -->
                                                    </td>
                                                    <td>
                                                        <?php if ($attachment23) { ?><a href="<?php echo $attachment23; ?>" class="btn btn-info btn-xs" download style="text-decoration:none;margin-top:4px;"><b>Download Attachment</b></a>
                                                        <?php } ?>
                                                    </td>
                                                    <td align="right">
                                                        <input type="text" class="form-control amnt" name="amnt" value="<?php echo $amount ?>" readonly>

                                                    </td>
                                                    <td>
                                                        --
                                                    </td>

                                                </tr>
                                            <?php
                                            }
                                        }


                                        if (($isfsub != 1) && ($sessionid == $res_person) && ($total_amnt != $amnt_asign)) { ?>
                                            <tr>
                                                <td>
                                                    <input type="text" name="pay_req_no" class="form-control pay_req_no" value="<?php echo $pay_req_no ?>" readonly>
                                                </td>
                                                <td>
                                                    <input type="date" name="pay_req_dt" id="pay_req_dt" class="form-control" value="<?php echo $payreq_dt ?>" readonly>
                                                </td>
                                                <td>
                                                    <input type="date" name="pay_asign_dt" class="form-control pay_asign_dt" value="<?php  ?>" readonly>
                                                </td>
                                                <td>
                                                    1
                                                </td>
                                                <td>
                                                    <input type="date" name="spend_dt[]" class="form-control spend_dt" value="" max="<?php echo date("Y-m-d"); ?>">
                                                </td>
                                                <td>
                                                    <!-- <input type="text" name="purpose[]"  class="form-control purpose" value=""> -->
                                                    <textarea class="form-control align-left purpose" name="purpose[]"></textarea>
                                                </td>
                                                <td>
                                                    <input type="file" name="attachment[]" class="form-control attachment" value="">
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control amnt" name="amnt[]" id="amnt1" value="" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)">

                                                </td>
                                                <td>
                                                    <button type="button" name="add" id="add" class="btn btn-success"><i class="fa-solid fa-plus"></i></button>
                                                </td>

                                            </tr>
                                        <?php } ?>

                                        <tr>
                                            <td colspan="7" style="text-align: right;"> <b>Grand Total</b></td>
                                            <td align="center"><input type="hidden" name="pfr_id" value="<?php echo $pfrid; ?>">
                                                <input type="hidden" name="otherid" value="<?php echo $otherid; ?>">
                                                <input type="hidden" name="asignamount" class="form-control asignamount" id="asignamount" value="<?php echo $payreq_amt ?>" readonly> <!--- for now checking purpose i have added hear request amount forther it have to change assign amount-->
                                                <span id="totalVw" style="font-weight:bolder"><?php echo number_format($total_amount, 2) ?></span>
                                                <input type="hidden" name="total" id="total" class="form-control" value="<?php echo number_format($total_amount, 2) ?>" readonly>
                                            </td>
                                            <td><?php if ($isfsub == 1) {
                                                    echo "<span style='color:red'><b>Final Submited</b></span>";
                                                } else {
                                                    if ($sessionid == $res_person_id) {
                                                        if ($total_amnt == $amnt_asign) { ?>
                                                            <button type="submit" name="fsubmit" id="fsubmit" class="form-conrol btn btn-danger">Final Submit</button><?php
                                                            } else { ?>
                                                            <button type="submit" name="submit" id="submit" class="form-conrol btn btn-warning">Submit</button>
                                                <?php
                                                        }
                                                    }
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </form>
                            <div class="col-md-12" style="display:block;padding:none" align="right">
                                <strong style="color:red;" class="errormsg errordiv"></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $get = $db->ShowNamefromid('is_sub', 'pfr', "id=$pfrid");
        $getCount = $db->ShowNamefromid('COUNT(id)', 'pfr_history', "pfr_id=$pfrid");
        if ($get == 1 || $getCount > 0) { ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <div class="panel panel-default">
                        <div class="panel-heading bg-dark">
                            <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive" style="max-height:230px">
                                <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                    <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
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
                                            } else if ($act_status == '2') {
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
                                                $color = "yellowgreen";
                                            } elseif ($act_status == '319') { // Handles NULL or empty values
                                                $messg = "Reassigned";
                                                $color = "darkmagenta";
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
        <?php  }
        ?>
    </section>
</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />

<script>
    $(document).ready(function() {
        
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
        });
        document.addEventListener('keydown', function (e) {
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
                    $redirectUrl = 'mypfrreport.php';
                }
                echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                ?>
            }
        });

        $(document).on("input", ".amnt", function() {
            calculateTotalAmount();
        });

        $("#add").click(function() {
            var rowCount = $(".mytable tbody tr").length;
            var newRow = `
            <tr>
                <td><input type="text" name="pay_req_no[]" class="form-control pay_req_no" value="<?php echo $pay_req_no ?>" readonly></td>
                <td><input type="date" name="pay_req_dt[]" class="form-control" value="<?php echo $payreq_dt ?>" readonly></td>
                <td><input type="date" name="pay_asign_dt[]" class="form-control" value="<?php  ?>" readonly></td>
                <td>${rowCount}</td>
                <td><input type="date" name="spend_dt[]" class="form-control spend_dt" value=""></td>
                <td><textarea class="form-control align-left purpose" name="purpose[]"></textarea></td>
                <td><input type="file" name="attachment[]" class="form-control attachment"><input type="hidden" name="existing_attachment[]" class="existing_attachment" value=""></td>
                <td><input type="text" name="amnt[]" class="form-control amnt" value="" placeholder="9999.99" autocomplete="off" onkeypress="return isNumber(event)"></td>
                <td><button type="button" class="btn btn-danger remove"><i class="fa-solid fa-xmark"></i></button></td>
            </tr>`;
            $(".mytable tbody tr:last").before(newRow);
            updateRowCount();
            calculateTotalAmount();
        });

        // Remove Row
        $(document).on("click", ".remove", function() {
            $(this).closest("tr").remove();
            updateRowCount();
            calculateTotalAmount();
        });

        // Update row numbers
        function updateRowCount() {
            $(".mytable tbody tr").each(function(index) {
                $(this).find("td:nth-child(4)").text(index + 1);
            });
        }

        // Calculate total amount
        function calculateTotalAmount() {
            var total = 0;
            $(".mytable tbody tr").each(function() {
                var rowAmount = parseFloat($(this).find(".amnt").val()) || 0;
                total += rowAmount;
            });
            $("#total").val(total.toFixed(2));
            $("#totalVw").html(total.toFixed(2));
            checkforfinalamount(total); // Assuming you have a function named checkforfinalamount
        }

        // Initial calculation to set the total amount on page load
        calculateTotalAmount();
        updateRowCount();
    });

    function checkforfinalamount(subtotal) {
        var asignamnt = $('#asignamount').val();
        var inputamnt = subtotal;
        if (asignamnt < inputamnt) {
            $('#submit').css('display', 'none');
            $('.errormsg').html("! You have entered Higher Amount of Assign amount. Please Check it");
            $('.errordiv').show().delay(4000).fadeOut();


        } else {
            $('#submit').css('display', 'block');
        }
    }

    // Function to restrict input to numbers
    function isNumber(event) {
        var charCode = (event.which) ? event.which : event.keyCode;
        if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }
</script>

<script>
    $(document).ready(function() {
        $("#submit").click(function() {
            var isValid = true;
            $(".order_teb tbody tr").each(function(index) {
                var spendDate = $(this).find(".spend_dt");
                var purpose = $(this).find(".purpose");
                var amount = $(this).find(".amnt");
                var attachment = $(this).find(".attachment");

                if (spendDate.val() === '') {
                    highlightField(spendDate);
                    isValid = false;
                }

                if (purpose.val() === '') {
                    highlightField(purpose);
                    isValid = false;
                }

                var amountValue = parseFloat(amount.val());
                if (amount.val() === '' || amountValue <= 0) {
                    highlightField(amount);
                    isValid = false;
                }

                if (attachment.val() === '') {
                    highlightField(attachment);
                    isValid = false;
                }
            });


            if (!isValid) {
                return false;
            }

        });

        function highlightField(field) {
            field.addClass("invalid-field");
            setTimeout(function() {
                field.removeClass("invalid-field");
            }, 2000);
        }
    });
</script>

<style>
    .invalid-field {
        border: 1px solid red;
        transition: border-color 0.6s;
    }
</style>

<script>
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {},
            onRotate: function(result) {},
        });
    });
</script>
<?php require_once('../../new_footer.php'); ?>