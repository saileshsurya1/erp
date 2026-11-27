<?php

require_once('../../auth.php');
require_once('../../config.php');
include "securityfunctions.php";
$db = new securityfunctions($con);
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
?>
<?php require_once '../../new_header.php' ?>
<title>Register FD Details: Suryam Group</title>
<style>
    .panel-info {
        border-color: #5cb85c;
    }

    .panel-info>.panel-heading {
        background-color: #5cb85c;
        border-color: #5cb85c;
        color: white;
    }

    .panel-success {
        border-color: #5cb85c;
    }

    .panel-success>.panel-heading {
        background-color: #5cb85c;
        border-color: #5cb85c;
        color: white;
    }

    .form-group input[readonly] {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }

    .form-group.has-focus label {
        font-weight: bold;
        color: #5cb85c;
    }

    .interest-breakdown {
        background-color: #f9f9f9;
        border-left: 4px solid #5cb85c;
        padding: 10px;
        margin: 10px 0;
        border-radius: 4px;
    }

    .interest-breakdown-item {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .interest-breakdown-item:last-child {
        border-bottom: none;
        font-weight: bold;
        padding-top: 10px;
    }

    .btn-group-custom {
        margin-top: 15px;
    }

    .required-field {
        color: red;
    }
</style>
<?php
$history = "-1";
?>

<?php
$ip = $_SERVER['REMOTE_ADDR'];
if (isset($_POST['fcancel'])) {
    $field['fd_id'] = $_GET['id'];
    $field['message'] = $_POST['cncl_res'];
    $field['hold_days'] = 0;
    $field['remark'] = "Cancel";
    $field['stage_no'] = 11;
    $field['status'] = 0;
    $field['hold_end_date'] = "0000-00-00";
    $field['check_status'] = 9;
    $field['created_by'] = $_SESSION['ERP_SESS_ID'];
    $field['created_on'] = date('Y-m-d H:i:s');
    $field['ip_address'] = $ip;
    $field['type'] = 'live_register_cancel';

    $interest_received = !empty($_POST['interest_received']) ? floatval($_POST['interest_received']) : 0;
    $total_cancellation_amount = floatval($_POST['cancellation_amount'] ?? 0);
    $payment_reference = mysqli_real_escape_string($con, $_POST['payment_ref'] ?? '');

    $updstgc = mysqli_query($con, "UPDATE `fin_fddtls` SET `status`='9', `fd_intr_rcvd`='$interest_received',`fd_amnt_rcvd`='$total_cancellation_amount',`fd_ref_dtls`='$payment_reference' WHERE `id`='" . $_GET['id'] . "'");

    if ($updstgc) {
        $fd_msg_id = $db->addRecordtoDatabase($field, "fin_fd_enquiry_msgs");

        /* notification section */
        $last_id = $_GET['id'];
        $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='" . $_GET['id'] . "'");
        $row = mysqli_fetch_object($sqlctqu);
        $fd_no = $row->fd_no;
        $notificationmsg = "FD Number :" . $fd_no . " has been cancelled (Principal: ₹" . number_format($row->fd_amt, 2) . ", Interest: ₹" . number_format($interest_received, 2) . ") By " . $_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con, $notificationmsg, $last_id, "FD", '0', $row->fd_amt, $row->created_by, "finance/security/allfd.php", $created_by);
        /* notification section End */
        $msg = "FD Register Successfully Cancel after live with interest tracking";
    } else {
        $msg = "Problem Appears During The Cancel after live";
    }
    echo "<script>";
    echo "document.location='live_register.php?msg=" . $msg . "'";
    echo "</script>";
}
if (isset($_POST['encash'])) {
    $field1['fd_id'] = $_GET['id'];
    $field1['message'] = $_POST['encash_res'];
    $field1['hold_days'] = 0;
    $field1['remark'] = "Encashed";
    $field1['stage_no'] = 11;
    $field1['status'] = 0;
    $field1['hold_end_date'] = "0000-00-00";
    $field1['check_status'] = 5;
    $field1['created_by'] = $_SESSION['ERP_SESS_ID'];
    $field1['created_on'] = date('Y-m-d H:i:s');
    $field1['ip_address'] = $ip;
    $field1['type'] = 'live_register_encashed';

    $interest_received = !empty($_POST['interest_received_encash']) ? floatval($_POST['interest_received_encash']) : 0;
    $total_encashment_amount = floatval($_POST['encashment_amount'] ?? 0);
    $payment_reference_encash = mysqli_real_escape_string($con, $_POST['payment_ref_encash'] ?? '');
    $updstgcs = mysqli_query($con, "UPDATE `fin_fddtls` SET `status`='5',`fd_intr_rcvd`='$interest_received',`fd_amnt_rcvd`='$total_encashment_amount',`fd_ref_dtls`='$payment_reference_encash' WHERE `id`='" . $_GET['id'] . "'");
    if ($updstgcs) {
        $fd_msg_id = $db->addRecordtoDatabase($field1, "fin_fd_enquiry_msgs");

        /* notification section */
        $last_id = $_GET['id'];
        $sqlctqu = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='" . $_GET['id'] . "'");
        $row = mysqli_fetch_object($sqlctqu);
        $fd_no = $row->fd_no;
        $notificationmsg = "FD Number :" . $fd_no . " has been encashed (Principal: ₹" . number_format($row->fd_amt, 2) . ", Interest: ₹" . number_format($interest_received, 2) . ") By " . $_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con, $notificationmsg, $last_id, "FD", '0', $row->fd_amt, $row->created_by, "finance/security/allfd.php", $created_by);
        /* notification section End */
        $msg = "FD Register Successfully Encashed with interest tracking";
    } else {
        $msg = "Problem Appears During The Encashed";
    }
    echo "<script>";
    echo "document.location='live_register.php?msg=" . $msg . "'";
    echo "</script>";
}
?>


<?php
$id = $_GET['id'];
$sql_fetch = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);
$fd_no = $fetch->fd_no;
?>
<div id="page-wrapper">

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">Register FD Details
                <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <!-- /.row -->
    <div class="row">
        <!-- Body Starts Here -->

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <div class="form-row mt-1">
                    <div class="col-lg-12">
                        <?php if ($fetch->status == 8) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn" style="text-decoration: underline;">Recheck Reason:
                                        </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->fstgrchk_rsn . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } else if ($fetch->status == 9) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Recheck Reason: </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->scnd_rechkres . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <?php if ($fetch->status == 6) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Cancel Reason: </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->fstg_cancelrsn . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } elseif ($fetch->status == 7) { ?>
                            <div class="col-lg-12">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="rchrsn">Cancel Reason: </label>
                                        <?php echo "<font color='Tomato'><b>" . $fetch->scnd_cancelres . "</b></font>"; ?>
                                    </div>
                                </div>
                            </div>
                        <?php  } ?>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="orgn">Organisation: </label>
                                <?php $slctor = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->orgnist'");
                                $fetorg = mysqli_fetch_object($slctor);

                                echo $fetorg->organisation;

                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="cifno">CIF No/ CRN No:</label>
                                <?php echo $fetch->ciforcrn_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="fno">FD No:</label>
                                <?php echo $fetch->fd_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Account No:</label>
                                <?php echo $fetch->accntno; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">FD Amount:</label>
                                <?php echo $fetch->fd_amt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="flrn">Amount In Words:</label>
                                <?php
                                $amount = amountInWordsINR($fetch->fd_amt);
                                echo $amount . " Only /-"; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Bank Name:</label>
                                <?php echo $fetch->fd_banknm; ?>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Bank IFSC:</label>
                                <?php echo $fetch->bank_ifsc; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">FD Date:</label>
                                <?php
                                $fd_date = $fetch->fd_date;
                                $fd_datefomat = getdateformat($con); //D-M-Y
                                $fd_dt = date($fd_datefomat, strtotime($fd_date));
                                echo $fd_dt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">FD Exp Date:</label>
                                <?php
                                $fdexp_date = $fetch->fdexpr_date;
                                $fdexp_datefomat = getdateformat($con); //D-M-Y
                                $fdexpr_date = date($fdexp_datefomat, strtotime($fdexp_date));
                                echo $fdexpr_date; ?>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Auto Renew:</label>
                                <?php echo $fetch->autornw_fd; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Days:
                                    <?php echo $fetch->fd_days;
                                    if ($fetch->fd_months != '') { ?> Months:
                                    <?php echo $fetch->fd_months;
                                    } ?></label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Annual Rate Of Interest:</label>
                                <?php echo $fetch->fb_rateint; ?>
                            </div>
                        </div>


                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="instcdf">Interest Credit Frequency:</label>
                                <?php echo $fetch->instcrdfq; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="fmta">Maturity Amount:</label>
                                <?php echo $fetch->matr_amt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="flrn">Lien:</label>
                                <?php echo $fetch->fd_lien; ?>
                            </div>
                        </div>


                        <!-- <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <strong><a style="text-decoration: none;"
                                        href="../dwnldfdatt.php?id=<?php echo $fetch->id; ?>&&download_file=<?php echo $fetch->fd_attch; ?>"><?php echo $fetch->fd_attch; ?></a></strong>
                            </div>
                        </div> -->

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <strong>
                                    <?php

                                    $supported_image = array(
                                        'gif',
                                        'jpg',
                                        'jpeg',
                                        'png',
                                        'jfif'
                                    );

                                    $src_file_name = $fetch->fd_attch;
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                        <img src="../images/fdattch/' . $fetch->fd_attch . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                    } else {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                        <img src="../images/logo2.png" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                        </div>';
                                    }


                                    ?>

                                </strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <?php if ($fetch->status == 5 || $fetch->status == 9) { ?>
                    
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h5 class="fw-bolder border-bottom">Encashed Or Canceled FD:</h5>
                            <div class="form-row mt-1">
                                <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="flrn">Interest Recieved:</label>
                                            <?php echo $fetch->fd_intr_rcvd; ?>
                                        </div>
                                    </div>                                    
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="flrn">Total Amount Recieved:</label>
                                            <?php echo $fetch->fd_amnt_rcvd; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="flrn">Reference:</label>
                                            <?php echo $fetch->fd_ref_dtls; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
            <?php } ?>
            
            

            <!-- Approval Trail -->
            <?php

            $get_fd_no = explode(" ", $fd_no);
            $Fd_Value = end($get_fd_no);

            $fdResult = mysqli_query($con, "SELECT `id`, `fd_no` FROM `fin_fddtls` WHERE `fd_no`  = '$Fd_Value' ORDER BY `id` DESC");

            if (mysqli_num_rows($fdResult) > 0) {

                while ($fdRow = mysqli_fetch_object($fdResult)) {
                    $id = $fdRow->id;
            ?>


                    <?php

                    $fdhistry = mysqli_query($con, "SELECT h.*, e.fullname FROM fin_fd_enquiry_msgs h LEFT JOIN mstr_emp e ON e.id = h.created_by WHERE h.fd_id = $id ORDER BY h.id DESC");

                    if (mysqli_num_rows($fdhistry) > 0) {
                    ?>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0">Approval Trail:</h5>
                                </div>
                                <div class="panel-body">
                                    <div class="panel-group" id="accordion">
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                                <h4 class="panel-title">
                                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                                        class="text-decoration-none"> <i
                                                            class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                                        :</a>
                                                </h4>
                                            </div>
                                            <div id="collapseOne" class="panel-collapse collapse in">
                                                <div class="panel-body">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped table-bordered table-hover">
                                                                <thead class="bg-success">
                                                                    <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                                    <th class="text-center">Status</th>
                                                                    <th class="text-center">Action By</th>
                                                                    <th class="text-center">Message</th>
                                                                    <th class="text-center">Trail Date</th>
                                                                    <th class="text-center">IP Address</th>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                    $i = 1;
                                                                    while ($row = mysqli_fetch_object($fdhistry)) {
                                                                        $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                                        $employee = mysqli_fetch_object($employeeQuery);
                                                                    ?>
                                                                        <tr>
                                                                            <td class="text-center"><?php echo $i; ?></td>
                                                                            <td class="text-center"><?php echo $row->remark; ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php echo $employee->fullname; ?></td>
                                                                            <td class="text-center"><?php echo $row->message; ?>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <?php
                                                                                $created_on = $row->created_on;
                                                                                $con_datefomat = getdateformat($con); //D-M-Y
                                                                                $con_dt = date($con_datefomat, strtotime($created_on));
                                                                                $your_array = explode(" ", $created_on);
                                                                                ?>
                                                                                <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                                                            <td class="text-center">
                                                                                <?php echo $row->ip_address; ?></td>
                                                                        </tr>
                                                                    <?php
                                                                        $i++;
                                                                    }
                                                                    ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

            <?php
                    } // history check
                } // fd loop
            } // fd check
            ?>

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Status:</h5>
                    </div>
                    <!-- .panel-heading -->
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOn">Activation
                                            Status</a>
                                    </h4>
                                </div>
                                <div id="collapseOn" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        <div class="col-lg-12">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                <label style="text-decoration: underline;">Activation
                                                    Status:</label>
                                                <div class="form-group">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr style="color: #900c09;">
                                                                <th>#</th>
                                                                <th>Start Date:</th>
                                                                <th>Expiry Date:</th>
                                                                <th>Created On:</th>
                                                            </tr>
                                                        </thead>
                                                        <?php
                                                        $sl = 1;
                                                        $fcrdlqury = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fetch->id'");
                                                        $cntclm = mysqli_num_rows($fcrdlqury);
                                                        if ($cntclm > 0) {
                                                            while ($getcrdlmt = mysqli_fetch_object($fcrdlqury)) {
                                                                $con_datefomat = getdateformat($con); //D-M-Y
                                                        ?>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><?php echo $sl; ?></td>
                                                                        <td>
                                                                            <?php
                                                                            $get_fddt_created_on = $getcrdlmt->fd_date;
                                                                            $con_fd_dt = date($con_datefomat, strtotime($get_fddt_created_on));
                                                                            $yours_fd_array = explode(" ", $get_fddt_created_on);
                                                                            ?>
                                                                            <?php echo $con_fd_dt . " " . $yours_fd_array[1]; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php
                                                                            $get_fddt_exp_on = $getcrdlmt->fdexpr_date;
                                                                            $exp_fd_dt = date($con_datefomat, strtotime($get_fddt_exp_on));
                                                                            $yours_fdexp_array = explode(" ", $get_fddt_exp_on);
                                                                            ?>
                                                                            <?php echo $exp_fd_dt . " " . $yours_fdexp_array[1]; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php
                                                                            $crd_created_on = $getcrdlmt->created_on;
                                                                            $con_crd_dt = date($con_datefomat, strtotime($crd_created_on));
                                                                            $yours_crd_array = explode(" ", $crd_created_on);
                                                                            ?>
                                                                            <?php echo $con_crd_dt . " " . $yours_crd_array[1]; ?>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            <?php $sl++;
                                                            }
                                                        } else { ?>
                                                            <tbody>
                                                                <tr>
                                                                    <td colspan="4" style="text-align: center;">
                                                                        <strong>No Records
                                                                            Found</strong>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        <?php } ?>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Used
                                            Status</a>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="form-group">
                                                <label>Used In</label>
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr style="color: #900c09;">
                                                            <th>#</th>
                                                            <th>Date:</th>
                                                            <th>Used In:</th>
                                                            <th>Used No.:</th>
                                                            <th>FD Amount:</th>
                                                            <th>Used Amount</th>
                                                            <th>Status:</th>
                                                        </tr>
                                                    </thead>
                                                    <?php
                                                    $sl = 1;

                                                    $slctbgu = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `fd_id` ='" . $fetch->id . "' ");

                                                    $count_bg = mysqli_num_rows($slctbgu);

                                                    if ($count_bg > 0) {
                                                        while ($fetchbgap = mysqli_fetch_object($slctbgu)) {

                                                    ?>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?php echo $sl; ?></td>
                                                                    <td>
                                                                        <strong>
                                                                            <?php
                                                                            $bgap_created_on = $fetchbgap->created_on;
                                                                            $con_datefomat = getdateformat($con); //D-M-Y
                                                                            $bgap_con_dt = date($con_datefomat, strtotime($bgap_created_on));
                                                                            $bgap_your_array = explode(" ", $bgap_con_dt);
                                                                            ?>
                                                                            <?php echo $bgap_con_dt . " " . $bgap_your_array[1]; ?>
                                                                        </strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->secrettype; ?></strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->security_no; ?></strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->fd_amount ?></strong>
                                                                    </td>
                                                                    <td><strong><?php echo $fetchbgap->fd_usedamt; ?></strong>
                                                                    </td>
                                                                    </td>
                                                                    <td><?php
                                                                        if ($fetchbgap->status == 1) {
                                                                            echo "Approved";
                                                                        } elseif ($fetchbgap->status == 2) {
                                                                            echo "Released";
                                                                        }

                                                                        ?></td>
                                                                </tr>
                                                            </tbody>
                                                        <?php
                                                            $sl++;
                                                        }
                                                    } else { ?>
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="7" style="text-align: center;">
                                                                    <strong>No Records
                                                                        Found</strong>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    <?php } ?>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <?php
            $fdid = $_GET['id'];
            $slctrfd = mysqli_query($con, "SELECT * FROM `fin_fd_useddetail` WHERE `fd_id`=' $fdid' AND `status`='1'");
            $cntrfd = mysqli_num_rows($slctrfd);
            if ($cntrfd == 0 && $fetch->status == 1) {
                $trfd = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`=' $fdid' AND (`status`='9' or `status`='5')");
                $rfd = mysqli_num_rows($trfd);
                if ($rfd == 0 && $_SESSION['ERP_SESS_ID'] == 43) { ?>
                    <button type="button" class="btn btn-primary btn-xs" name="fdencash" id="fdencash<?php echo $fetch->id; ?>"
                        style="margin-right:15px;float: right;"
                        onclick="return confirm('Are you sure you want to encash this item?');">Encashed</button>
                    <button type="button" class="btn btn-danger btn-xs" name="rfdcancel" id="rfdcancel<?php echo $fetch->id; ?>"
                        style="margin-right:15px;float: right;"
                        onclick="return confirm('Are you sure you want to cancel this item?');">Cancel</button>
            <?php }
            } ?>
            <script type="text/javascript">
                jQuery(document).ready(function() {
                    jQuery('#rfdcancel<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#cancelfd<?php echo $fetch->id; ?>').toggle('show');
                        jQuery('#enchasedfd<?php echo $fetch->id; ?>').hide();
                    });
                });
            </script>
            <script type="text/javascript">
                jQuery(document).ready(function() {
                    jQuery('#fdencash<?php echo $fetch->id; ?>').on('click', function(event) {
                        jQuery('#enchasedfd<?php echo $fetch->id; ?>').toggle('show');
                        jQuery('#cancelfd<?php echo $fetch->id; ?>').hide();
                    });
                });
            </script>

            <script>
                // Calculate total cancellation amount
                function calculateCancellationTotal() {
                    var principalAmount = parseFloat('<?php echo $fetch->fd_amt; ?>') || 0;
                    var interestReceived = parseFloat(document.getElementById('interest_received').value) || 0;
                    var totalAmount = principalAmount + interestReceived;

                    document.getElementById('cancellation_amount').value = totalAmount.toFixed(2);

                    console.log('Cancellation Breakdown:', {
                        principal: principalAmount,
                        interest: interestReceived,
                        total: totalAmount
                    });
                }

                // Calculate total encashment amount
                function calculateEncashmentTotal() {
                    var principalAmount = parseFloat('<?php echo $fetch->fd_amt; ?>') || 0;
                    var interestReceived = parseFloat(document.getElementById('interest_received_encash').value) || 0;
                    var totalAmount = principalAmount + interestReceived;

                    document.getElementById('encashment_amount').value = totalAmount.toFixed(2);

                    console.log('Encashment Breakdown:', {
                        principal: principalAmount,
                        interest: interestReceived,
                        total: totalAmount
                    });
                }

                // Initialize on page load
                jQuery(document).ready(function() {
                    jQuery('#interest_received, #interest_received_encash').on('focus', function() {
                        jQuery(this).parent().addClass('has-focus');
                    }).on('blur', function() {
                        jQuery(this).parent().removeClass('has-focus');
                    });

                    // Format number inputs to 2 decimal places
                    jQuery('#interest_received, #interest_received_encash').on('change', function() {
                        var value = parseFloat(jQuery(this).val());
                        if (!isNaN(value)) {
                            jQuery(this).val(value.toFixed(2));
                        }
                    });
                });
            </script>
        </div>
        <div id="cancelfd<?php echo $fetch->id; ?>" style="display: none; margin-top:10px;">
            <form method="post" class="forms-sample">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h4 class="panel-title">FD Cancellation - Interest & Payment Details</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>FD Principal Amount</label>
                                            <input type="text" class="form-control" value="<?php echo number_format($fetch->fd_amt, 2); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="interest_received">Interest Received <span style="color: red;">*</span></label>
                                            <input type="number" class="form-control" name="interest_received" id="interest_received"
                                                step="0.01" min="0" placeholder="0.00" required onchange="calculateCancellationTotal()">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>Total Cancellation Amount</label>
                                            <input type="text" class="form-control" name="cancellation_amount" id="cancellation_amount"
                                                value="<?php echo number_format($fetch->fd_amt, 2); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="payment_ref">Payment Reference / Cheque No.</label>
                                            <input type="text" class="form-control" name="payment_ref" id="payment_ref"
                                                placeholder="Enter bank reference or cheque number" maxlength="100">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="cncl_res" style="color: #de140e;">Cancellation Reason <span style="color: red;">*</span></label>
                                            <textarea class="form-control" name="cncl_res" id="cncl_res" rows="3" style="resize: none;"
                                                required placeholder="Mention briefly why you want to Cancel it"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12" style="text-align: right; margin-top: 15px;">
                                        <button type="submit" name="fcancel" id="fcancel" value="Submit & Cancel"
                                            class="btn btn-danger mr-2" style="font-weight: bolder;">
                                            <i class="fa fa-check"></i> Submit & Cancel FD
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="jQuery('#cancelfd<?php echo $fetch->id; ?>').hide();">
                                            <i class="fa fa-times"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div id="enchasedfd<?php echo $fetch->id; ?>" style="display: none; margin-top:10px;">
            <form method="post" class="forms-sample">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-success">
                            <div class="panel-heading">
                                <h4 class="panel-title">FD Encashment - Interest & Payment Details</h4>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>FD Principal Amount</label>
                                            <input type="text" class="form-control" value="<?php echo number_format($fetch->fd_amt, 2); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="interest_received_encash">Interest Received <span style="color: red;">*</span></label>
                                            <input type="number" class="form-control" name="interest_received_encash" id="interest_received_encash"
                                                step="0.01" min="0" placeholder="0.00" required onchange="calculateEncashmentTotal()">
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label>Total Encashment Amount</label>
                                            <input type="text" class="form-control" name="encashment_amount" id="encashment_amount"
                                                value="<?php echo number_format($fetch->fd_amt, 2); ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="payment_ref_encash">Payment Reference / Cheque No.</label>
                                            <input type="text" class="form-control" name="payment_ref_encash" id="payment_ref_encash"
                                                placeholder="Enter bank reference or cheque number" maxlength="100">
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="encash_res" style="color: #de140e;">Encashment Reason <span style="color: red;">*</span></label>
                                            <textarea class="form-control" name="encash_res" id="encash_res" rows="3"
                                                style="resize: none;" required
                                                placeholder="Mention briefly why you want to Encash it"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12" style="text-align: right; margin-top: 15px;">
                                        <button type="submit" name="encash" id="encash" value="Submit & Encash"
                                            class="btn btn-success mr-2" style="font-weight: bolder;">
                                            <i class="fa fa-check"></i> Submit & Encash FD
                                        </button>
                                        <button type="button" class="btn btn-secondary" onclick="jQuery('#enchasedfd<?php echo $fetch->id; ?>').hide();">
                                            <i class="fa fa-times"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- //Body Ends Here -->
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
</div>
<script>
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
<?php

function numToWordsRec($number)
{
    $words = array(
        0 => 'Zero',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );

    if ($number < 20) {
        return $words[$number];
    }

    if ($number < 100) {
        return $words[10 * floor($number / 10)] .
            ($number % 10 > 0 ? ' ' . $words[$number % 10] : '');
    }

    if ($number < 1000) {
        return $words[floor($number / 100)] . ' Hundred'
            . ($number % 100 > 0 ? ' ' . numToWordsRec($number % 100) : '');
    }

    if ($number < 100000) { // Less than 1 lakh
        return numToWordsRec(floor($number / 1000)) .
            ' Thousand' . ($number % 1000 > 0 ? ' ' . numToWordsRec($number % 1000) : '');
    }

    if ($number < 10000000) { // Less than 1 crore
        return numToWordsRec(floor($number / 100000)) .
            ' Lakh' . ($number % 100000 > 0 ? ' ' . numToWordsRec($number % 100000) : '');
    }

    return numToWordsRec(floor($number / 10000000)) .
        ' Crore' . ($number % 10000000 > 0 ? ' ' . numToWordsRec($number % 10000000) : '');
}

function amountInWordsINR($amount)
{
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));
    $rupees = (int)$amount_parts[0];
    $paisa = (int)$amount_parts[1];

    $rupees_part = numToWordsRec($rupees) . ' Rupees';
    $paisa_part = '';

    if ($paisa > 0) {
        $paisa_part = ' and ' . numToWordsRec($paisa) . ' Paisa';
    }

    return $rupees_part . $paisa_part;
}

?>