<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
?>
<style>
    .required {
        color: red;
    }
</style>
<title>Add BG : Suryam Group</title>
<script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script>
<link rel="stylesheet" href="css/bg_style.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Add BG
                    <span class="float-right list_icon mt-1">
                        <a href="all_bg.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">
                    <form id="form_submit" class="form-row" method="post" enctype="multipart/form-data">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row mt-2 mb-2">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="orgnstion">Organisation</label><span class='required'>*</span>
                                                <select name="orgnstion" id="orgnstion" class="form-control select2" onchange="BG_sanctionID();">
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        if ($row->orgnstion != 0) {
                                                            $getbc = mysqli_query($con, "SELECT `id`, `status`, `organisation` FROM `prj_organisation` WHERE `status`='1' AND `id`='$row->orgnstion'");
                                                            $fthbc = mysqli_fetch_object($getbc);
                                                            echo '<option value="' . $fthbc->id . '">' . $fthbc->organisation . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                    <option value="">---Select---</option>
                                                    <?php
                                                    $sqlforg = mysqli_query($con, "SELECT `id`, `status`, `organisation` FROM `prj_organisation` WHERE `status`='1'");
                                                    while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                                        echo "<option value='$fthorg->id'>" . $fthorg->organisation . "</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errororg" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="orgmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="prj">Project Name</label><span class="span"> *</span>
                                                <select name="prj" id="prj" class="form-control select2" required>
                                                    <option value=''>--Select Project--</option>
                                                </select>
                                                <div class="col-md-12" id="errorprj" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="prjmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="subprj">Sub Project</label><span class="span"> *</span>
                                                <select name="subprj" id="subprj" class="form-control select2" required>
                                                    <option value=''>--Select Sub Project--</option>
                                                </select>
                                                <div class="col-md-12" id="errorsubprj" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="subprjmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="preprd_by">Prepared By</label>
                                                <input type="text" name="preprd_by" id="preprd_by" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                    $prdby = $row->created_by;

                                                                                                                                    $slctpby = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$prdby'");

                                                                                                                                    $fetflnm = mysqli_fetch_object($slctpby);

                                                                                                                                    echo $fetflnm->fullname;
                                                                                                                                } else {
                                                                                                                                    echo  $_SESSION['ERP_SESS_FULLNAME'];
                                                                                                                                } ?>" autocomplete="off" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bgpreprd_dt">Prepared Date</label>
                                                <input type="text" name="bgpreprd_dt" id="bgpreprd_dt" class="form-control" placeholder="DD-MM-YYYY" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->bgpreprd_dt;
                                                                                                                                                            } else {
                                                                                                                                                                echo date('d-m-Y');
                                                                                                                                                            } ?>" autocomplete="off" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bgdoc_no">Doc No.</label><span class='required'>*</span>
                                                <input type="text" name="bgdoc_no" id="bgdoc_no" class="form-control" placeholder="Doc No" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                        echo $row->bgdoc_no;
                                                                                                                                                    } ?>" autocomplete="off">
                                                <div class="col-md-12" id="errorbgdocno" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="bgdocnomsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bgd_dt">BG Date</label><span class='required'>*</span>
                                                <div class='form-group'>
                                                    <input type="date" name="bgd_dt" id="bgd_dt" class="form-control " placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->bgd_dt;
                                                                                                                                                        } ?>" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-md-12" id="errorbgddt" style="display:none;" align="center">
                                                <span style="color:red;font-size: 12px;" id="bgddtmsg"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 ">
                                            <div class="form-group">
                                                <label for="bgexpr_dt">Expiry Date</label><span class='required'>*</span>
                                                <div class='form-group date'>
                                                    <input type="date" name="bgexpr_dt" id="bgexpr_dt" class="form-control" placeholder="YYYY-MM-DD" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                echo $row->bgexpr_dt;
                                                                                                                                                            } ?>" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-md-12" id="errorbgexprdt" style="display:none;" align="center">
                                                <span style="color:red;font-size: 10px;" id="bgexprdtmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bg_sanction_id">Sanction ID</label><span class='required'>*</span>

                                                <select name="bg_sanction_id" id="bg_sanction_id" class="form-control select2" onchange="get_bank_name(this.value);">
                                                    <option value="">-Select Sanction ID-</option>
                                                </select>

                                                <input type="hidden" name="sanction_name" id="sanction_name" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $row->sanction_name;
                                                                                                                    } ?>">
                                                <div class="col-md-12" id="errorbg_sanction_id" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="bg_sanction_idmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bg_bnknm">Bank</label>
                                                <input type="text" name="bg_bnknm" id="bg_bnknm" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bg_amnt">Amount</label><span class='required'>*</span>
                                                <div class="input-group">
                                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                                    <input type="number" name="bg_amnt" id="bg_amnt" class="form-control" placeholder="Amount" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                            echo $row->bg_amnt;
                                                                                                                                                        } ?>" data-numrows="" autocomplete="off" step=".01">
                                                    <input type="hidden" id="hidden_bg_amnt" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                                echo $row->bg_amnt;
                                                                                                                            } ?>">
                                                </div>
                                                <div class="col-md-12" id="errorbgamnt" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 10px;" id="bgamntmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="available_limit">Total Limit</label>
                                                <input type="text" name="total_limit" id="total_limit" value="" class="form-control" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="available_limit">Available Limit</label>
                                                <input type="text" name="available_limit" value="" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="available_limit">Used Limit</label>
                                                <input type="text" name="all_used_limit" id="all_used_limit" value="" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="available_limit">Processed Limit</label>
                                                <input type="text" name="processed_limit" id="processed_limit" value="" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="dept_bg">Department</label><span class='required'>*</span>
                                                <?php
                                                if (isset($_GET['id'])) {
                                                    $dept_bg = $row->dept_bg;
                                                } else {
                                                    $dept_bg = '';
                                                }
                                                ?>
                                                <select name="dept_bg" id="dept_bg" class="form-control select2" onchange="get_issued_to();">
                                                    <option value="">---Select Department---</option>
                                                    <option value="Finance" <?php echo ($dept_bg == 'Finance') ? 'selected="selected"' : ''; ?>>Finance</option>
                                                    <option value="Purchase" <?php echo ($dept_bg == 'Purchase') ? 'selected="selected"' : ''; ?>>Purchase</option>
                                                    <option value="Project" <?php echo ($dept_bg == 'Project') ? 'selected="selected"' : ''; ?>>Project</option>
                                                    <option value="Tender" <?php echo ($dept_bg == 'Tender') ? 'selected="selected"' : ''; ?>>Tender</option>
                                                </select>
                                                <div class="col-md-12" id="errordeptbg" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="deptbgmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="isuedto">Issued To</label><span class='required'>*</span>
                                                <select name="isuedto" id="isuedto" class="form-control select2">
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        if ($row->isuedto != '') {
                                                            echo '<option value="' . $row->isuedto . '">' . $row->isuedto . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                    <option value="">---Select ---</option>
                                                </select>
                                                <div class="col-md-12" id="errorisuedto" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="isuedtomsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="state_bg">State</label><span class='required'>*</span>
                                                <select name="state_bg" id="state_bg" class="form-control select2">
                                                    <option value="">---Select State--</option>
                                                    <?php
                                                    $slctst = mysqli_query($con, "SELECT `id`, `sname`, `status` FROM `prj_state` WHERE `status`='1'");

                                                    while ($fetst = mysqli_fetch_object($slctst)) {

                                                        echo '<option value= "' . $fetst->id . '">' . $fetst->sname . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <div class="col-md-12" id="errorstatebg" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="statebgmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="purpose_bg">Purpose</label><span class='required'>*</span>
                                                <input type="text" name="purpose_bg" id="purpose_bg" class="form-control" placeholder="Purpose" value="" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errorpurposebg" style="display:none;" align="center">
                                                <span style="color:red;font-size: 12px;" id="purposebgmsg"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="isuedto">In Favour Of</label><span class='required'>*</span>
                                                <input type="text" name="in_favour_of" id="in_favour_of" class="form-control" autocomplete="off" value="">
                                                <div class="col-md-12" id="errorin_favour_of" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="in_favour_ofmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="bgd_dt">Claim Date</label><span class='required'>*</span>
                                                <div class='form-group'>
                                                    <input type="date" name="bgclaim_dt" id="bgclaim_dt" class="form-control" placeholder="YYYY-MM-DD" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-md-12" id="errorbgclaim_dt" style="display:none;" align="center">
                                                <span style="color:red;font-size: 12px;" id="bgclaim_dtmsg"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <label for="bg_attch">Attachment</label>
                                            <div class="form-group  mb-1">
                                                <?php if (isset($_GET['id'])) { ?>
                                                    <input type="hidden" class="form-control" name="old_bg_attch" id="old_bg_attch" value="" readonly>
                                                <?php } ?>
                                                <input type="file" name="bg_attch" id="bg_attch" class="form-control" accept=".pdf,.jpg,.jpeg,.png" autocomplete="off" onchange="validateBGAttachment(this)">
                                                <small class="text-muted">Allowed formats: PDF, JPG, JPEG, PNG. Maximum file size: 3 MB.</small>
                                            </div>
                                            <div class="col-md-12" id="errorbgattch" style="display:none;" align="center">
                                                <span style="color:red;font-size: 12px;" id="bgattchmsg"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="bg_status" id="bg_status" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo $row->status;
                                                                                                } ?>">
                                    <div class="row">
                                        <!-- <div class="col-xs-12 bg-sec"> -->
                                        <?php if (!isset($_GET['id'])) { ?>
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="hdslct">
                                                <div class="form-group">
                                                    <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                                    <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe select2">
                                                        <option value="">---Select---</option>
                                                        <option value="FD">FD</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="secmsg"></span>
                                                </div>
                                            </div>
                                            <div class="addDetails" id="addDetails">
                                                <div>
                                                    <div class="form-group">
                                                        <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                                        <div id="Addfdtls">
                                                            <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="getdetails" class="getdetails"></div>
                                                <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="typemsg"></span>
                                                </div>
                                            </div>
                                            <!-- edit section -->
                                            <?php } else if (isset($_GET['id'])) {
                                            $bgid = $_GET['id'];
                                            $sqlbgapd = mysqli_query($con, "SELECT x.`id`, x.`orgnstion`, y.`document_number`, y.`amount_used`, y.`bg_id` FROM `fin_bgdtls` x, `fin_bgapndtls` y WHERE x.`id`= y.`bg_id` AND y.`bg_id` ='$bgid'");
                                            $count_bg = mysqli_num_rows($sqlbgapd);
                                            if ($count_bg > 0) {
                                                $x = 1;
                                                while ($getbgapv = mysqli_fetch_array($sqlbgapd)) {
                                            ?>
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                                        <div class="table-responsive">
                                                            <?php if ($getbgapv['secrytpe'] == 'FD') {
                                                                $organisation = $getbgapv['orgnstion'];
                                                                $fdno = $getbgapv['document_number'];
                                                                $sqs = mysqli_query($con, "SELECT `fd_no`,`fd_amt`,`remaingfd_amt`, `fdusd_amt`, `fdexpr_date`, `fd_banknm`, `bank_ifsc`, `status`, `fd_attch`, `id` FROM `fin_fddtls` WHERE `id`='$fdno'") or die(mysqli_error($con));
                                                                while ($details = mysqli_fetch_array($sqs)) {
                                                                    $name = $details['fd_no'];
                                                                    $amount = $details['fd_amt'];
                                                                    $ramtfd_emd = $details['remaingfd_amt'];
                                                                    $usedamt = $getbgapv['amount_used'];
                                                            ?>
                                                                    <table id="aptbl" class="table table-striped table-bordered table-hover order_teb">
                                                                        <tr>
                                                                            <th>FD Doc No</th>
                                                                            <th>Amount</th>
                                                                            <th>Actual Remaining Amt</th>
                                                                            <th>Used Amount</th>
                                                                            <th>Expiry Date</th>
                                                                            <th>Bank Name</th>
                                                                            <th>Bank Ifsc</th>
                                                                            <th>Status</th>
                                                                            <th>Attach</th>
                                                                        </tr>
                                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                            <td>
                                                                                <div class="loadsub1">
                                                                                    <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" class="form-control tolval" id="usd_amt" placeholder="Amount Used" value="<?php echo $usedamt; ?>" readonly>
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div>
                                                                                    <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">
                                                                                </div>
                                                                            </td>

                                                                        </tr>
                                                                    </table>
                                                            <?php }
                                                            } ?>
                                                            <?php if ($getbgapv['secrytpe'] == 'Others') {
                                                                $docname = 'Others';
                                                            ?>
                                                                <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                                    <tr>
                                                                        <th><?php echo $docname; ?> Doc No</th>
                                                                        <th>Amount</th>
                                                                        <th>Attach</th>
                                                                    </tr>
                                                                    <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                        <td>
                                                                            <div>
                                                                                <input type="text" class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv['document_number']; ?>">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div>
                                                                                <input type="text" class="form-control tolval" id="oamnt" readonly placeholder="Actual Amount" value="<?php echo $getbgapv['amount_used']; ?>">
                                                                            </div>
                                                                        </td>
                                                                        <td>
                                                                            <div>
                                                                                <input type="file" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" value="<?php echo $details['attach_file']; ?>">
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            <?php } ?>
                                                        </div>
                                                    </div>
                                            <?php }
                                            } ?>
                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="hdslct">
                                                <div class="form-group">
                                                    <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                                    <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe select2">
                                                        <option value="">---Select---</option>
                                                        <option value="FD">FD</option>
                                                        <option value="Others">Others</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12" id="errorsecrytpe" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="secrytpemsg"></span>
                                                </div>
                                            </div>
                                            <div class="addDetails" id="addDetails">
                                                <div>
                                                    <div class="form-group">
                                                        <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                                        <div id="Addfdtls">
                                                            <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="getdetails" class="getdetails"></div>
                                                <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="typemsg"></span>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <!-- edit section end-->
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="totl_amnt">Total Amount</label>
                                                <input type="text" name="totl_amnt" id="totl_amnt" value="" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                                                <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                                    <span style="color:red;font-size: 12px;" id="totlamntmsg"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-3">
                                            <div class="form-group float-left">
                                                <button type="submit" name='bgsbmt' class="form-control btn btn-success float-left" id="bgsbmt"><?= isset($id) ? 'Update' : 'Submit';  ?></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- //Body Ends Here -->
                </div>
            </div>
        </div>
    </section>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 erp-loader">

    </div>
</div>
<?php require_once('../../../new_footer.php'); ?>
<script type="text/javascript">
    $(document).ready(function() {
        BG_sanctionID();
        get_bank_name();
        get_issued_to();
    });

    $('#orgnstion').change(function() {
        BG_sanctionID();
        get_bank_name();
        get_issued_to();
        $("#total_limit").val('');
        BG_prj();
    })

    function BG_sanctionID() {
        var orgnstion = $('#orgnstion').val();
        var sanc_name = $('#sanction_name').val();
        let bg_sanctionhtml = '';

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/BG_sanction_id.php",
            data: {
                orgid: orgnstion
            },
            dataType: "json",
            type: 'POST',
            beforeSend: function() {
                $(".erp-loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            },
            success: function(data) {
                bg_sanctionhtml += '<option value="">--Select Sanction ID--</option>';
                $.each(data.arr_sanctID_all, function() {
                    if (this.nody == "1") {
                        if (sanc_name == this.sanc_id_name) {
                            //for edit part
                            bg_sanctionhtml += '<option value="' + this.sanc_id_name + '" selected>' + this.sanc_id_name + '</option>';
                        } else {
                            bg_sanctionhtml += '<option value="' + this.sanc_id_name + '">' + this.sanc_id_name + '</option>';
                        }
                    }
                    if (this.nody == "0") {
                        bg_sanctionhtml += '<option value="">No Sanction ID...</option>';

                        $('#bg_bnknm, #sanction_name, input[name="available_limit"], input[name="all_used_limit"], #purpose_bg, #secrytpe, #totl_amnt').val('');
                        $('#fdamt_usdg').val(''); //security type field
                        $(".append").hide();
                    }
                    $('#bg_sanction_id').html(bg_sanctionhtml);
                });
            },
            error: function(xhr, status, error) {
                console.log('Sanction AJAX Error:', {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });

                $('#sanction_name').empty().html('Error Loading Projects');
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        });
    }

    function get_bank_name(sanct_id) {
        var organisation = $('#orgnstion').val();
        if (sanct_id == undefined) {
            sanct_id = $('#sanction_name').val(); //get hidden value for edit
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/security/getbg_bnknm.php",
            dataType: "json",
            data: {
                sanction_id: sanct_id,
                orgid: organisation
            },
            type: 'POST',
            beforeSend: function() {
                $(".erp-loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            },
            success: function(data) {
                $.each(data.loansanction_all, function() {
                    if (this.nody == "1") {
                        $('#bg_bnknm').val(this.institute_type);
                        $('#sanction_name').val(this.sanc_name);
                        $('input[name="total_limit"]').val(this.total_limit);
                        $('input[name="available_limit"]').val(this.available_limit);
                        $('input[name="all_used_limit"]').val(this.all_used_limit);
                        $('input[name="processed_limit"]').val(this.processed_limit);
                    }
                    if (this.nody == "0") {
                        $('#bg_bnknm').val('');
                        $('#sanction_name').val('');
                        $('input[name="available_limit"]').val('');
                        $('input[name="all_used_limit"]').val('');
                        $('input[name="processed_limit"]').val('');
                    }
                });
            },
            error: function(xhr, status, error) {
                console.log('Sanction AJAX Error:', {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        });
    }

    function get_issued_to() {
        var bgdtls_id = $('input[name="fin_bgdtls_id"]').val();
        var dpt = $('#dept_bg :selected').val();

        if (dpt != '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/getmstrdeptval.php",
                data: {
                    chkdept: dpt,
                    bgdtls_id: bgdtls_id
                },
                type: 'POST',
                beforeSend: function() {
                    $(".erp-loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
                },
                success: function(data) {
                    $('#isuedto').html(data);
                },
                error: function(xhr, status, error) {
                    console.log('Sanction AJAX Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                },
                complete: function() {
                    $('.erp-loader').html('');
                }
            })
        } else {
            $('#isuedto').html("<option value=''>---Select---</option>");
        }
    }

    function BG_prj() {
        var orgid = $('#orgnstion').val();

        if (!orgid) {
            $('#emipayaccnt').html('');
            $('#prj').html('<option value="">-- Select Project --</option>').trigger('change');
            return;
        }
        $.ajax({
            type: 'POST',
            url: '<?php echo SITE_URL; ?>/basic/finance/fin_loan/ajaxPrjSubprjDtls.php',
            data: {
                org_id: orgid,
                action: 'actionOrganisation'
            },
            dataType: 'json',
            beforeSend: function() {
                $(".erp-loader").html(`
                <div id="preloader-background">
                    <div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div>
                    <svg id="centre-logo" width="0.833in" height="0.931in">
                        <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                    </svg>
                </div>
            `);
            },
            success: function(data) {
                if (data.status === 'session_expired') {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }

                $('#prj').empty().append('<option value="">-- Select Project --</option>');

                if (data.status === 'success' && Array.isArray(data.data)) {
                    $.each(data.data, function(index, item) {
                        $('#prj').append(
                            $('<option>', {
                                value: item.id,
                                text: item.name
                            })
                        );
                    });
                } else {
                    console.log(data.message || 'No projects found.');
                }

                $('#prj').trigger('change');
            },
            error: function(xhr, status, error) {
                console.log('Organisation AJAX Error:', {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });

                $('#prj').empty().append('<option value="">Error Loading Projects</option>').trigger('change');
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        });
    }

    $('#prj').change(function() {
        var prj = $("#prj").val();
        if (prj == '') {
            $('#subprj').html('<option value="">-- Select Sub Project --</option>');
            return;
        }
        // Fetch projects based on selected organisation 
        $.ajax({
            type: 'POST',
            url: '<?php echo SITE_URL; ?>/basic/finance/fin_loan/ajaxPrjSubprjDtls.php',
            data: {
                prj_id: prj,
                action: 'actionProject'
            },
            dataType: 'json',
            beforeSend: function() {
                $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
            },
            success: function(data) {
                if (data.status === 'session_expired') {
                    window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                    return;
                }
                $('#subprj').empty().append('<option value="">--Select Sub Project--</option>');
                if (data.status === 'success' && Array.isArray(data.data) && data.data.length > 0) {
                    $.each(data.data, function(index, item) {
                        $('#subprj').append(
                            $('<option>', {
                                value: item.id,
                                text: item.name
                            })
                        );
                    });
                }
                $('#subprj').trigger('change');
            },
            error: function(xhr) {
                console.log('Project AJAX Error:', xhr.responseText);
                $('#subprj').empty().append('<option value="">Error Loading Sub Projects</option>').trigger('change');
            },
            complete: function() {
                $('.erp-loader').html('');
            }
        });
    });
</script>
<!--Start Of Validation -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#bgsbmt").click(function() {
            let orgns = $("#orgnstion").val();
            let prj = $("#prj").val();
            let subprj = $("#subprj").val();
            let bgdno = $("#bgdoc_no").val();
            let bgdt = $("#bgd_dt").val();
            let prddt = $("#bgpreprd_dt").val();
            let bgexpdt = $("#bgexpr_dt").val();
            let bg_sanction_id = $("#bg_sanction_id").val();
            let bgamt = $("#bg_amnt").val();
            let deptbg = $("#dept_bg").val();
            let isudto = $("#isuedto").val();
            let state_bg = $("#state_bg").val();
            let propsbg = $("#purpose_bg").val();
            let in_favour_of = $("#in_favour_of").val();
            let bgclaim_dt = $("#bgclaim_dt").val();
            let secrytpe = $("#secrytpe").val();
            let totl_amnt = $("#totl_amnt").val();
            let usedamount = $("#fdamt_usdg").val();

            let usd_amtfd = $("#usd_amt").val();
            let numbers = /^[0-9]+\.?[0-9]*$/;
            let total_limit = $("input[name='total_limit']").val();
            let available_limit = $("input[name='available_limit']").val();
            let all_used_limit = $("input[name='all_used_limit']").val();
            let processed_limit = $("input[name='processed_limit']").val();
            let used = parseFloat(all_used_limit) + parseFloat(processed_limit);

            if (orgns == '') {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(6000).fadeOut();
                $("#orgnstion")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#orgnstion")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (prj == '') {
                $("#prjmsg").html("! Please Select Project");
                $("#errorprj").show().delay(6000).fadeOut();
                $("#prj")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#prj")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (subprj == '') {
                $("#subprjmsg").html("! Please Select Sub Project");
                $("#errorsubprj").show().delay(6000).fadeOut();
                $("#subprj")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#subprj")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (bgdno == '') {
                $("#bgdocnomsg").html("! Please Provide The BG No");
                $("#errorbgdocno").show().delay(6000).fadeOut();
                $('#bgdoc_no').css("border", "1px solid #ec1313");
                $('#bgdoc_no').focus();
                return false;
            } else if (bgdt == '') {
                $("#bgddtmsg").html("! Please Provide The BG Date");
                $("#errorbgddt").show().delay(6000).fadeOut();
                $('#bgd_dt').css("border", "1px solid #ec1313");
                $('#bgd_dt').focus();
                return false;
            } else if (bgexpdt == '') {
                $("#bgexprdtmsg").html("! Provide The Expiry Date");
                $("#errorbgexprdt").show().delay(6000).fadeOut();
                $('#bgexpr_dt').css("border", "1px solid #ec1313");
                $('#bgexpr_dt').focus();
                return false;
            } else if ((Date.parse(bgdt) > Date.parse(bgexpdt))) {
                $("#bgexprdtmsg").html("! Expiry Date should be greater than BG Date");
                $("#errorbgexprdt").show().delay(6000).fadeOut();
                $('#bgexpr_dt').css("border", "1px solid #ec1313");
                $('#bgexpr_dt').focus();
                return false;
            } else if (bg_sanction_id == '') {
                $("#bg_sanction_idmsg").html("! Select Sanction Id");
                $("#errorbg_sanction_id").show().delay(6000).fadeOut();
                $("#bg_sanction_id")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#bg_sanction_id")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (bgamt == '' || bgamt == '0') {
                $("#bgamntmsg").html("! Provide The BG Amount");
                $("#errorbgamnt").show().delay(6000).fadeOut();
                $('#bg_amnt').css("border", "1px solid #ec1313");
                $('#bg_amnt').focus();
                return false;
            } else if (deptbg == '') {
                $("#deptbgmsg").html("! Provide The Department");
                $("#errordeptbg").show().delay(6000).fadeOut();
                $("#dept_bg")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#dept_bg")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (isudto == '') {
                $("#isuedtomsg").html("! Provide The Issued To");
                $("#errorisuedto").show().delay(6000).fadeOut();
                $("#isuedto")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#isuedto")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (state_bg == '') {
                $("#statebgmsg").html("! SELECT The State");
                $("#errorstatebg").show().delay(6000).fadeOut();
                $("#state_bg")
                    .next(".select2-container")
                    .find(".select2-selection")
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $("#state_bg")
                        .next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "");
                }, 6000);
                return false;
            } else if (propsbg == '') {
                $("#purposebgmsg").html("! Provide The Purpose");
                $("#errorpurposebg").show().delay(6000).fadeOut();
                $('#purpose_bg').css("border", "1px solid #ec1313");
                $('#purpose_bg').focus();
                return false;
            } else if (in_favour_of == '') {
                $("#in_favour_ofmsg").html("! Provide In Favour Of");
                $("#errorin_favour_of").show().delay(6000).fadeOut();
                $('#in_favour_of').css("border", "1px solid #ec1313");
                $('#in_favour_of').focus();
                return false;
            } else if (bgclaim_dt == '') {
                $("#bgclaim_dtmsg").html("! Provide Claim Date");
                $("#errorbgclaim_dt").show().delay(6000).fadeOut();
                $('#bgclaim_dt').css("border", "1px solid #ec1313");
                $('#bgclaim_dt').focus();
                return false;
            }
            let valid = true;

            $("select[name='secrytpe[]']").each(function() {

                var secrytpe = $(this).val();
                var row = $(this).closest("tr");

                // Validate Security Type
                if (secrytpe == '' || secrytpe == null) {
                    alert("! Please Select Security Type");

                    $(this).next(".select2-container")
                        .find(".select2-selection")
                        .css("border", "1px solid #ec1313");

                    setTimeout(() => {
                        $(this).next(".select2-container")
                            .find(".select2-selection")
                            .css("border", "");
                    }, 6000);

                    valid = false;
                    return false;
                }

                if (secrytpe == 'FD') {
                    // var valid = true;
                    $("select[name='doc_no[]']").each(function() {
                        if ($(this).val() == '') {
                            alert("Please Select Document Number");
                            $(this).next(".select2-container")
                                .find(".select2-selection")
                                .css("border", "1px solid #ec1313");

                            setTimeout(() => {
                                $(this).next(".select2-container")
                                    .find(".select2-selection")
                                    .css("border", "");
                            }, 6000);
                            valid = false;
                            return false;
                        }
                    });
                    if (!valid) return false;
                    $("input[name='fdamt_usdg[]']").each(function() {
                        if ($(this).val() == '' || parseFloat($(this).val()) <= 0) {
                            alert("Please Enter Used Amount");
                            $(this).css("border", "1px solid #ec1313").focus();
                            valid = false;
                            return false;
                        }
                    });
                    if (!valid) return false;
                    var fdFields = ['expirybd_date[]', 'bank_name[]', 'bank_ifsc[]', 'status[]', 'attach_file[]'];
                    $.each(fdFields, function(index, field) {
                        $("input[name='" + field + "']").each(function() {
                            if ($(this).val().trim() == '') {
                                alert("Please Enter " + field.replace('[]', '').replace(/_/g, ' '));
                                $(this).css("border", "1px solid #ec1313").focus();
                                valid = false;
                                return false;
                            }
                        });
                        if (!valid) return false;
                    });
                    if (!valid) return false;
                } else if (secrytpe == 'Others') {
                    // var valid = true;
                    $("input[name='doc_no[]']").each(function() {
                        if ($(this).val().trim() == '') {
                            alert("Please Enter Document Number");
                            $(this).css("border", "1px solid #ec1313").focus();
                            valid = false;
                            return false;
                        }
                    });
                    if (!valid) return false;
                    $("input[name='fdamt_usdg[]']").each(function() {
                        if ($(this).val() == '' || parseFloat($(this).val()) <= 0) {
                            alert("Please Enter Amount");
                            $(this).css("border", "1px solid #ec1313").focus();
                            valid = false;
                            return false;
                        }
                    });
                    if (!valid) return false;
                }
            });

            if (!valid) return false;

            if (totl_amnt == '' || isNaN(parseFloat(totl_amnt)) || parseFloat(totl_amnt) <= 0) {
                $("#totlamntmsg").html("! Please Enter Total Amount");
                $("#errortotlamnt").show().delay(6000).fadeOut();
                $('#totl_amnt').css("border", "1px solid #ec1313");
                $('#totl_amnt').focus();
                return false;
            } else if (bgamt != '') {
                if (parseFloat(bgamt) > parseFloat(total_limit)) {
                    $("#bgamntmsg").html("! Enterd Amount Should be Less Or Equal to Total Limit");
                    $("#errorbgamnt").show().delay(6000).fadeOut();
                    $('#bg_amnt').css("border", "1px solid #ec1313");
                    $('#bg_amnt').focus();
                    return false;
                }
                /*else if (parseFloat(totl_amnt) != parseFloat(bgamt)) {
                                   $("#totlamntmsg").html("! Total Amount Should Be Matched With BG Amount");
                                   $("#errortotlamnt").show().delay(6000).fadeOut();
                                   $('#totl_amnt').css("border", "1px solid #ec1313");
                                   $('#totl_amnt').focus();
                                   return false;

                               }*/
                else if (available_limit != '') {
                    if (parseFloat(bgamt) > parseFloat(available_limit)) {
                        $("#bgamntmsg").html("! Your Available Limit " + available_limit);
                        $("#errorbgamnt").show().delay(6000).fadeOut();
                        $('#bg_amnt').css("border", "1px solid #ec1313");
                        $('#bg_amnt').focus();
                        return false;
                    }
                }
            }
            let form = $("#bgsbmt").closest("form")[0];
            let formData = new FormData(form);
            formData.append('action', 'submit_bg');
            formData.append('session_id', '<?php echo $_SESSION['ERP_SESS_ID']; ?>');

            $.ajax({
                url: "ajax/bg_entry_edit_ajax.php",
                type: "POST",
                data: formData,
                dataType: "json",
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".erp-loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(response) {
                    if (response.status === 'session_expired') {
                        window.location.href = '<?php echo SITE_URL; ?>/index.php?msg=3';
                        return;
                    }

                    if (response.status === 'success') {
                        swal({
                            title: "Success!",
                            text: response.message,
                            type: "success",
                            confirmButtonColor: "#28a745"
                        }, function() {
                            window.location.replace("my_bg.php");
                        });
                    } else {
                        swal({
                            title: "Error!",
                            text: response.message || "Unable to save BG details.",
                            type: "error",
                            confirmButtonColor: "#d33"
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);

                    swal({
                        title: "Error!",
                        text: "Something went wrong while saving BG Details.",
                        type: "error",
                        confirmButtonColor: "#d33"
                    });
                },
                complete: function() {
                    $('.erp-loader').html('');
                }
            });

            return false;
        });
    });
</script>
<!--End Of Validation -->

<!--  Start Of FD Details in BG  -->
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 20; //Maximum input boxes allowed
        var wrapper = $(".addDetails"); //Fields wrapper
        var add_button = $(".Addfdtls"); //Add button ID
        var x = 1; //initlal text box count
        var a = 1;
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgnstion").val();
            if (orgnstion != '' && secrytpe != '') {
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    a++;
                    $(wrapper).append('<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 append" id="append" style="padding:5px;"><div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Secury Type</label><select name="secrytpe[]" id="secrytpe' + x + '" data-id="' + x + '" class="form-control secrytpe select2"><option value="">---Select---</option><option value="FD">FD</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn mt-2" id="' + a + '" >X</button><div id="getdetails' + x + '" ></div></div>');
                    $(".secrytpe").change(function() {
                        var b = $(this).data('id');
                        var secrytpe = $("#secrytpe" + b).val();
                        if (secrytpe != "" && orgnstion != "") {
                            $('#getdetails' + b).load('ajax/bg_security_details.php?secrytpe=' + secrytpe + '&id=' + b + '&organisation=' + orgnstion).fadeIn('fast');
                        }
                    });
                    $('#secrytpe' + x).select2({
                        width: '100%'
                    });
                } else {
                    alert('Maximum ' + max_fields + ' security are allowed.');
                }
            } else if (orgnstion == '') {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(2000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            } else if (secrytpe == '' || secrytpe == 'null') {
                $("#secmsg").html("! Please Select Security Type");
                $("#errorsec").show().delay(2000).fadeOut();
                $('#secrytpe').css("border", "1px solid #ec1313");
                $('#secrytpe').focus();
            }
            var a = 1;
            $(wrapper).on("click", ".remove_crdgn", function(e) {
                e.preventDefault();
                var id = parseInt($(this).attr('id'));
                $(this).parent('#append').remove();
                x--;
                a--;

            });
        });
        $(".secrytpe").change(function() {
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && orgnstion != "") {
                $('.getdetails').load('ajax/bg_security_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (secrytpe == "" || orgnstion == "") {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
        $("#orgnstion").change(function() {
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgnstion").val();
            if (secrytpe != "" && orgnstion != "") {
                $('.getdetails').load('ajax/bg_security_details.php?secrytpe=' + secrytpe + '&id=' + 1 + '&organisation=' + orgnstion).fadeIn('fast');
            } else if (orgnstion == "") {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            } else if (secrytpe == "") {
                $("#secmsg").html("! Please Select Security");
                $("#errorsec").show().delay(6000).fadeOut();
                $('#orgnstion').css("border", "1px solid #ec1313");
                $('#orgnstion').focus();
                $("#secrytpe").val('');
            }
        });
    });
</script>
<!-- End Of FD Details In BG -->

<!-- total value-->
<script type="text/javascript">
    $(document).on("keyup", "input[type='text']", function() {
        var sumtolv = 0;
        $(".tolval").each(function() {
            sumtolv += +$(this).val();
        });
        $(".totl_amnt").val(sumtolv.toFixed(2));
    });
</script>

<script type="text/javascript">
    function deletedata(val, type, amt) {
        var totalamt = $('#totl_amnt').val();
        var parameter = 'deletebgaction';
        var amt = amt;
        var restamt = parseInt(totalamt) - parseInt(amt);
        if (confirm('Are you sure you want to remove this record ?')) {
            $.ajax({
                url: "getajaxfile_dtl.php",
                data: {
                    val: val,
                    type: type,
                    parameter: parameter,
                    amt: amt,
                    totalamt: totalamt
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        alert("Remove Successfully");
                        $('#totl_amnt').val(restamt);
                    } else if (data == 2) {
                        alert("Please Try Again");
                    }
                }
            });
        }
    }

    function docnochange_bg(docid, sectype, rowid, organisation) {
        $('#loadalldeatils' + rowid).load('../getfinancedetails.php?docid=' + docid + '&sectype=' + sectype + '&rowid=' + rowid + '&organisation=' + organisation).fadeIn('fast');
    }

    function validateBGAttachment(input) {
        const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
        const maxSize = 3 * 1024 * 1024;

        $('#errorbgattch').hide();
        $('#bgattchmsg').text('');

        if (input.files.length > 0) {
            const file = input.files[0];
            const extension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(extension)) {
                $('#bgattchmsg').text('Only pdf, jpg, jpeg and png files are allowed.');
                $('#errorbgattch').show();
                input.value = '';
                return false;
            }

            if (file.size > maxSize) {
                $('#bgattchmsg').text('File size must not exceed 3 MB.');
                $('#errorbgattch').show();
                input.value = '';
                return false;
            }
        }

        return true;
    }
</script>