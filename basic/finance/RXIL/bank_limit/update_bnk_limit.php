<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
include('../../../workflownotif.php');
include('../../../approvalmatrixfunction.php');
include_once "../../../erp_reports/all_activity/function.php";
?>
<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $edit_data = mysqli_query($con, "SELECT * FROM `fin_rxil_bnk_limit` WHERE `id`=" . $id);

    $edit_value = mysqli_fetch_object($edit_data);
}


function formatDate($date, $format)
{
    return date($format, strtotime($date));
}
//For data update
if (isset($_POST['updatesbmt'])) {
    try {
        $id = $_GET['id'];
        $organisation = $_POST['orgnz_id'];
        $bank_nm = $_POST['bank_id'];
        $text         = str_replace(['₹', ',', ' '], '', $_POST['limit_val']);
        $limit_value  = (float)$text;
        $from_date    = isset($_POST['from_date']) ? formatDate($_POST['from_date'], 'Y-m-d') : null;
        $to_date      = isset($_POST['to_date']) ? formatDate($_POST['to_date'], 'Y-m-d') : null;
        $message      = mysqli_escape_string($con, $_POST['description']);
        $created_by   = $_SESSION['ERP_SESS_ID'];
        $created_on   = date('Y-m-d H:i:s');
        $status       = 0;
        $stage        = 0;
        $ip_addrs     = $_SERVER['REMOTE_ADDR'];

        $update_qry = "UPDATE `fin_rxil_bnk_limit` SET `orgnz_id`='$organisation',`bank_id`='$bank_nm',`limit_val`='$limit_value',`valid_dt`='$from_date',`valid_upto`='$to_date',`created_dt`='$created_on',`created_by`='$created_by',`status`='$status',`stage_no`='$stage' WHERE `id` = '$id'";

        if (!mysqli_query($con, $update_qry)) {
            throw new Exception("Error updating fin_rxil_bnk_limit: " . mysqli_error($con));
        }

        $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_bnk_limit_histry`(`bnk_lmt_id`, `approved_by`, `status`, `app_status`, `stage_no`,`message`,`stage_remark`, `created_on`, `ip_addrs`) VALUES ('$id','$created_by','0','0','0','$message','Updated','$created_on','$ip_addrs')");
        if (!$histry_qry) {
            throw new Exception("Error inserting into fin_rxil_bnk_limit_histry: " . mysqli_error($con));
        }
        if ($histry_qry) {
            $expnmsg_sql =  "UPDATE fin_rxil_bnk_limit_histry SET app_status ='94'  WHERE bnk_lmt_id = '" . $id . "'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
        }
        mysqli_commit($con);
        $menuurl = "finance/RXIL/bank_limit/mng_bnk_limit.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['limit_val'];
        $table = 'fin_rxil_bnk_limit_histry';
        $fieldname = 'bnk_lmt_id';
        $refid = $id;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $prj_id = '';
        $subprj_id = '';
        $getfield_id = "approved_by";
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $deptid, $reqamount, $sessionid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);

        $status_type = "Updated";
        $notmsg = "Bank Limit No " . $id . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " Pending for approval In First Stage";
        saveNotice($con, $id, "Bank Limit", '0', "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $id, $reqamount, $notmsg, $employeeid, $_SESSION['ERP_SESS_ID'], $created_on);

        // All Activity Details Santosh
        $module = "Finance";
        $sub_module = "Bill Discounting";
        $sub_sub_module = "Bank Limit";
        $sub_sub_module2 = "Update Bank Limit";
        $sts_dtls = "Updated"; // put action status details
        $module_dtls = "finance/RXIL/bank_limit/bnk_limit_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End

        echo "<script>alert('Bank Limit No " . $id . " Updated successfully.');window.location.replace('mng_bnk_limit.php');</script>";
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Error: " . $e->getMessage());
        echo "<script>alert('An error occurred: " . addslashes($e->getMessage()) . "');</script>";
    }
}
?>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Update Bank Limit
                    <span class="float-right list_icon mt-1">
                        <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form class="form-row" method="POST" enctype="" action="">
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="organization">Organization</label>
                                        <select name="orgnz_id" id="orgnz_id" class="form-control select2">
                                            <option value="">---Select Organisation---</option>
                                            <?php
                                            $organisation_list = mysqli_query($con, "SELECT id,organisation FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");

                                            while ($org = mysqli_fetch_object($organisation_list)) { ?>
                                                <option value="<?php echo $org->id; ?>" <?php if ($edit_value->orgnz_id == $org->id) {
                                                                                            echo "selected";
                                                                                        } ?>><?php echo $org->organisation; ?></option>
                                            <?php } ?>
                                        </select>
                                        <small id="organ_error" style="color: red; display: none;">Please select a financer.</small>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="bankName">Bank Name</label>
                                        <select name="bank_id" id="bank_id" class="form-control select2">
                                            <option value="">---Select Bank---</option>
                                            <?php
                                            $getbank = mysqli_query($con, "SELECT id, bankname FROM fin_bankname WHERE status = '1' ORDER BY bankname ASC");

                                            while ($bank = mysqli_fetch_object($getbank)) {
                                                $selected = ($edit_value->bank_id == $bank->id) ? 'selected' : '';
                                                echo '<option value="' . $bank->id . '" ' . $selected . '>' . $bank->bankname . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <small id="bank_error" style="color: red; display: none;">Please select a Bank Name.</small>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="limit">Limit</label>
                                        <input type="text" class="form-control" name="limit_val" id="limit_val" value="<?php echo '₹' . number_format($edit_value->limit_val, 2) ?>">
                                        <small id="limit_error" style="color: red; display: none;">Please enter limit.</small>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group date">
                                        <label for="valid_dt">Valid From</label>
                                        <div class="form-group">
                                            <input type="text" name="from_date" class="form-control" id="from_date" value="<?php echo isset($edit_value->valid_dt) ? date('d-m-Y', strtotime($edit_value->valid_dt)) : ''; ?>">
                                            <small id="fromdt_error" style="color: red; display: none;">Please select from date.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group date">
                                        <label for="valid_dt">Valid Upto</label>
                                        <div class="form-group">
                                            <input type="text" name="to_date" class="form-control" id="to_date" value="<?php echo isset($edit_value->valid_upto) ? date('d-m-Y', strtotime($edit_value->valid_upto)) : ''; ?>">
                                            <small id="todt_error" style="color: red; display: none;">Please select to date.</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="description">Message :</label>
                                        <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                                        <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <input type="submit" name="updatesbmt" id="updatesbmt" class="btn btn-success mr-2" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    $(function() {
        function initializeDatePicker(selector) {
            $(selector).datetimepicker({
                allowInputToggle: true,
                showClose: true,
                showClear: true,
                showTodayButton: true,
                format: 'DD-MM-YYYY',
                icons: {
                    time: 'fa fa-clock',
                    date: 'fa fa-calendar',
                    up: 'fa fa-chevron-up',
                    down: 'fa fa-chevron-down',
                    previous: 'fa fa-chevron-left',
                    next: 'fa fa-chevron-right',
                    today: 'fa fa-calendar-day',
                    clear: 'fa fa-trash',
                    close: 'fa fa-times'
                },
            });
        }

        initializeDatePicker('#from_date');
        initializeDatePicker('#to_date');

        $('#from_date').on('dp.change', function(e) {
            if (e.date) {
                $('#to_date').data("DateTimePicker").minDate(e.date);
            } else {
                $('#to_date').data("DateTimePicker").minDate(false);
            }
        });

        var toDate = $('#to_date').val();
        if (toDate) {
            var parsedDate = moment(toDate, 'DD-MM-YYYY');
            if (parsedDate.isValid()) {
                $('#to_date').data('DateTimePicker').minDate(parsedDate);
            }
        }
    });

    function blockManualInput(id) {
        document.getElementById(id).addEventListener('keypress', function(event) {
            event.preventDefault(); // Blocks keyboard input
        });

        document.getElementById(id).addEventListener('keydown', function(event) {
            event.preventDefault(); // Blocks arrow keys and other keyboard interactions
        });

        document.getElementById(id).addEventListener('paste', function(event) {
            event.preventDefault(); // Blocks pasting text
        });
    }

    // Apply to both From Date and To Date
    blockManualInput('from_date');
    blockManualInput('to_date');

    //for form validation
    $(document).ready(function() {
        $("#updatesbmt").click(function(event) {

            var organisation = $("#orgnz_id").val();
            var bank = $("#bank_id").val();
            var limit_val = $("#limit_val").val();
            var from_date = $("#from_date").val();
            var to_date = $("#to_date").val();
            var description = $("#description").val();

            let hasError = false;

            // Validate fields and show/hide error messages
            if (!organisation) {
                $('#organ_error').css('display', 'inline');
                hasError = true;
            } else {
                $('#organ_error').css('display', 'none');
            }

            if (!bank) {
                $('#bank_error').css('display', 'inline');
                hasError = true;
            } else {
                $('#bank_error').css('display', 'none');
            }

            if (!limit_val) {
                $('#limit_error').css('display', 'inline');
                hasError = true;
            } else {
                $('#limit_error').css('display', 'none');
            }

            if (!from_date) {
                $('#fromdt_error').css('display', 'inline');
                hasError = true;
            } else {
                $('#fromdt_error').css('display', 'none');
            }

            if (!to_date) {
                $('#todt_error').css('display', 'inline');
                hasError = true;
            } else {
                $('#todt_error').css('display', 'none');
            }

            if (!description) {
                $('#message_error').css('display', 'inline');
                hasError = true;
            } else {
                $('#message_error').css('display', 'none');
            }

            if (hasError) {
                return false;
            }
        });
    });

    //for ₹  symbol
    const limitInput = document.getElementById('limit_val');

    limitInput.addEventListener('input', function() {
        const value = limitInput.value;
        if (value) {
            if (!value.startsWith('₹ ')) {
                limitInput.value = '₹ ' + value.replace(/₹ /, '');
            }
        } else {
            limitInput.value = '';
        }
    });

    limitInput.addEventListener('focus', function() {
        if (limitInput.value === '₹ ') {
            limitInput.value = '';
        }
    });

    limitInput.addEventListener('blur', function() {
        if (limitInput.value && !limitInput.value.startsWith('₹ ')) {
            limitInput.value = '₹ ' + limitInput.value;
        }
    });
</script>