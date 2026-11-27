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
    $edit_data = mysqli_query($con, "SELECT * FROM `fin_rxil_bankerupdate` WHERE `id`=" . $id);
    $edit_value = mysqli_fetch_object($edit_data);
}
?>
<?php
if (isset($_POST['updatesbmt'])) {
    ///echo "<pre>";print_r($_POST);exit;
    mysqli_begin_transaction($con);

    try {
        $id = $_GET['id'];
        $financer        = $_POST['financer'];
        $req_no          = $_POST['discreq'];
        $bank_name       = $_POST['bank_name'];

        $text            = str_replace(['₹', ',', ' '], '', $_POST['limit']);
        $limit           = (float)$text;
        $text1           = str_replace(['₹', ',', ' '], '', $_POST['limit_used']);
        $limit_used      = (float)$text1;
        $text2           = str_replace(['₹', ',', ' '], '', $_POST['limit_process']);
        $limit_process   = (float)$text2;
        $text3           = str_replace(['₹', ',', ' '], '', $_POST['limit_available']);
        $limit_available = (float)$text3;

        $fdate           = $_POST['fdate'];
        $credit_days     = $_POST['credit_days'];
        $duedate         = $_POST['due_date'];
        $duedateParts    = explode(' ', $duedate);
        $dateParts       = preg_split('/[\/\-]/', $duedateParts[0]);
        $dueDate         = array_merge($dateParts);
        $due_date        = $dueDate[2] . '-' . $dueDate[1] . '-' . $dueDate[0];
        $text4           = str_replace(['₹', ',', ' '], '', $_POST['total_amount']);
        $total_amount    = (float)$text4;
        $roi             = $_POST['roi'];
        $text5           = str_replace(['₹', ',', ' '], '', $_POST['interest_amount']);
        $interest_amount = (float)$text5;
        $description     = mysqli_escape_string($con, $_POST['description']);
        $created_by      = $_SESSION['ERP_SESS_ID'];
        $created_on      = date('Y-m-d H:i:s');
        $status          = 0;
        $stage           = 0;
        $ip_addrs        = $_SERVER['REMOTE_ADDR'];

        // Update main discounting table
        $qry = "UPDATE `fin_rxil_bankerupdate` SET `financer_id`='$financer',`request_no`='$req_no',`bank_id`='$bank_name',`limit`='$limit',`limit_used`='$limit_used',`limit_process`='$limit_process',`limit_available`='$limit_available',`date_of_aprve`='$fdate',`credit_days`='$credit_days',`due_date`='$due_date',`value`='$total_amount',`rate_of_interest`='$roi',`interest_amount`='$interest_amount',`message`='$description',`status`='$status',`stage`='$stage' WHERE `id` = '$id'";

        if (!mysqli_query($con, $qry)) {
            throw new Exception("Error updating fin_rxil_bankerupdate: " . mysqli_error($con));
        }

        // Insert into history table
        $histry_qry = mysqli_query($con, "INSERT INTO `fin_rxil_bankerupdate_histry`(`bankerupdate_id`, `approved_by`, `status`, `app_status`, `stage_no`, `message`, `stage_remark`, `created_on`, `ip_addrs`) VALUES ('$id','$created_by','0','0','0','$description','Updated','$created_on','$ip_addrs')");
        if (!$histry_qry) {
            throw new Exception("Error inserting into fin_rxil_bankerupdate_histry: " . mysqli_error($con));
        }
        if ($histry_qry) {
            $expnmsg_sql =  "UPDATE fin_rxil_bankerupdate_histry SET app_status ='94'  WHERE bankerupdate_id = '" . $id . "'";
            $sql_query5 = mysqli_query($con, $expnmsg_sql);
        }

        // Commit transaction
        mysqli_commit($con);
        $menuurl = "finance/RXIL/banker_update/pending_bnk_update.php";
        $menuid = getMenuById($con, $menuurl);
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $deptid = getdeptid($con, $sessionid);
        $stage_no = '0';
        $status = '0';
        $reqamount = $_POST['total_amount'];
        $table = 'fin_rxil_bankerupdate_histry';
        $fieldname = 'bankerupdate_id';
        $refid = $id;
        $refcolmn = 'app_status';
        $stage_nm = 'stage_no';
        $prj_id = '';
        $subprj_id = '';
        $getfield_id = 'approved_by';
        $employeeid = getapprover($con, $menuid, $stage_no, $status, $prj_id, $subprj_id, $deptid, $reqamount, $sessionid, $table, $fieldname, $refid, $refcolmn, $stage_nm, $getfield_id);
        $status_type = "Updated";

        $notmsg = "Banker Update Request " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'] . " is Pending for approval ";
        saveNotice($con, $id, "Banker Update", '', "finance/RXIL/banker_update/bankerupdate_view.php?id=$id", $reqamount, $notmsg, $employeeid, $created_by, $created_on);
        // All Activity Details Santosh
        $module = "Finance";
        $sub_module = "Bill Discounting";
        $sub_sub_module = "Banker Update";
        $sub_sub_module2 = "Edit Banker Update";
        $sts_dtls = "Updated"; // put action status details
        $module_dtls = "finance/RXIL/banker_update/bankerupdate_view.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sessionid, $sub_sub_module, $sub_sub_module2);
        // End
        echo "<script>alert('Banker Update Request Updated successfully.');window.location.replace('mng_bnk_update.php');</script>";
    } catch (Exception $e) {
        mysqli_rollback($con);
        error_log("Error: " . $e->getMessage());
        echo "<script>alert('An error occurred while processing your request. Please try again later.');window.location.replace('update_bankerupdate.php');</script>";
    }
}
?>
<style>
    #quantity {
        table-layout: fixed;
        width: 100%;
    }

    #quantity th,
    #quantity td {
        word-wrap: break-word;
    }

    .error-border {
        border: 2px solid red !important;
    }

    .error-message {
        color: red;
        font-size: 12px;
        margin-top: 5px;
        font-weight: bold;
        border: 1px solid red;
        padding: 5px;
        border-radius: 3px;
        background-color: #fdd;
    }

    select.error-border {
        background-color: #fdd !important;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Edit Banker Update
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
                        <form class="form-row" method="POST" enctype="multipart/form-data" action="">
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="financer">Financer</label>
                                        <select name="financer" class="form-control select2" id="financer">
                                            <?php
                                            $financer_list = mysqli_query($con, "SELECT x.finacer_id, x.id, y.companynm, y.id as sub_id FROM fin_rxil_discounting x INNER JOIN prj_creditor y ON x.finacer_id = y.id WHERE y.group_subtype = 141 AND x.status=1 GROUP BY x.finacer_id");
                                            while ($org = mysqli_fetch_object($financer_list)) { ?>
                                                <option value="<?php echo $org->sub_id; ?>" <?php if ($edit_value->financer_id == $org->sub_id) {
                                                                                                echo "selected";
                                                                                            } ?>><?php echo $org->companynm; ?></option>
                                            <?php } ?>

                                        </select>
                                        <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                                    </div>
                                </div>
                                <?php
                                $sql = "SELECT x.organ_id, y.organisation
                            FROM fin_rxil_discounting x
                            JOIN prj_organisation y ON y.id = x.organ_id
                            WHERE x.id = $edit_value->request_no";
                                $result = mysqli_query($con, $sql);
                                if ($row = mysqli_fetch_assoc($result)) {
                                    $organ_id = $row['organ_id'];
                                    $organisation = $row['organisation'];
                                }
                                ?>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="organisation">Organisation</label>
                                        <input type="text" name="organisation" id="organisation"
                                            value="<?php echo $organisation; ?>"
                                            class="form-control" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Discount Request No</label>
                                        <select name="discreq" id="discreq" class="form-control-select_discreq select2">
                                            <?php
                                            $req_list = mysqli_query($con, "SELECT id,discount_req_no FROM fin_rxil_discounting WHERE status=1 AND finacer_id = $edit_value->financer_id AND id NOT IN ( SELECT request_no FROM fin_rxil_bankerupdate WHERE status='1' )");
                                            while ($request = mysqli_fetch_object($req_list)) { ?>
                                                <option value="<?php echo $request->id; ?>" <?php if ($edit_value->request_no == $request->id) {
                                                                                                echo "selected";
                                                                                            } ?>><?php echo $request->discount_req_no; ?></option>
                                            <?php } ?>
                                        </select>
                                        <small id="discreq_error" style="color: red; display: none;">Please select any Request no.</small>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Bank Name</label>
                                        <select name="bank_name" id="bank_name" class="form-control-select_bankname select2">
                                            <?php
                                            $bank_list = mysqli_query($con, "SELECT d.bank_id, b.bankname
                                    FROM fin_rxil_financer_dtls d
                                    JOIN fin_bankname b ON d.bank_id = b.id
                                    JOIN fin_rxil_financer a ON a.id = d.financer_id
                                    WHERE a.orgnz_id = $organ_id AND a.financer_id = $edit_value->financer_id AND a.status=1 GROUP BY d.bank_id");

                                            while ($bank_names = mysqli_fetch_object($bank_list)) { ?>
                                                <option value="<?php echo $bank_names->bank_id; ?>" <?php if ($edit_value->bank_id == $bank_names->bank_id) {
                                                                                                        echo "selected";
                                                                                                    } ?>><?php echo $bank_names->bankname; ?></option>
                                            <?php } ?>
                                        </select>
                                        <small id="banknm_error" style="color: red; display: none;">Please select any bank.</small>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Discount Request Value</label>
                                        <input type="text" class="form-control" name="total_amount" id="total_amount" value="<?php echo '₹' . number_format($edit_value->value, 2); ?>" readonly>
                                    </div>
                                    <div id="error_message" style="color: red; display: none;"></div>
                                </div>
                                <?php
                                $totalLimit = 0;
                                $totalLimit1 = 0;

                                // Fetch organ_id using request_no
                                $reqsql = mysqli_query($con, "SELECT organ_id FROM fin_rxil_discounting WHERE id = {$edit_value->request_no}");
                                $fetchreqno = mysqli_fetch_object($reqsql);

                                // Get bank limit details
                                $limit = 0.00;
                                $today = date('Y-m-d');
                                if ($fetchreqno) {
                                    $limitqry = mysqli_query($con, "
                            SELECT limit_val, valid_dt, valid_upto 
                            FROM fin_rxil_bnk_limit 
                            WHERE bank_id = {$edit_value->bank_id} 
                              AND orgnz_id = {$fetchreqno->organ_id} 
                              AND status = 1 
                              AND valid_dt <= '$today' 
                              AND valid_upto >= '$today' 
                            ORDER BY valid_dt DESC 
                            LIMIT 1
                        ");

                                    if ($limitqry && mysqli_num_rows($limitqry) > 0) {
                                        $limitdata = mysqli_fetch_assoc($limitqry);
                                        $limit = floatval($limitdata['limit_val']);
                                    }
                                }

                                // Calculate pending value for financer_id (status 0 or 2)
                                $qry = mysqli_query($con, "
                        SELECT value 
                        FROM fin_rxil_bankerupdate 
                        WHERE financer_id = {$edit_value->financer_id} 
                          AND status IN (0, 2) 
                          AND id != $id
                    ");

                                if ($qry) {
                                    while ($row = mysqli_fetch_object($qry)) {
                                        $totalLimit += floatval($row->value);
                                    }
                                }
                                $limit_process = '₹' . number_format($totalLimit, 2);

                                // Calculate used limit for financer_id (status 1)
                                $qry1 = mysqli_query($con, "
                        SELECT limit_used 
                        FROM fin_rxil_bankerupdate 
                        WHERE financer_id = {$edit_value->financer_id} 
                          AND status = 1
                    ");

                                if ($qry1) {
                                    while ($row1 = mysqli_fetch_object($qry1)) {
                                        $totalLimit1 += floatval($row1->limit_used);
                                    }
                                }
                                $limit_used = '₹' . number_format($totalLimit1, 2);
                                ?>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Bank Limit</label>
                                        <input type="text" class="form-control" name="limit" id="limit" value="<?php echo '₹' . number_format($limit, 2); ?>" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Bank Limit Used</label>
                                        <?php
                                        //$formatted_limit_val = isset($limit_val) ? number_format((float)$limit_val, 2, '.', ',') : '';
                                        ?>
                                        <input type="text" name="limit_used" id="limit_used" value="<?php echo $limit_used; ?>" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Bank Limit In Process</label>
                                        <input type="text" name="limit_process" id="limit_process" class="form-control" value="<?php echo $limit_process; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Bank Limit Available</label>
                                        <input type="text" name="limit_available" id="limit_available" class="form-control" value="" readonly>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12" id="doa">
                                    <div class="form-group">
                                        <label for="fdate">Date of Approval</label>
                                        <div class="form-group">
                                            <input type="date" name="fdate" class="form-control" id="fdate"
                                                value="<?php echo isset($edit_value->date_of_aprve) ? date('Y-m-d', strtotime($edit_value->date_of_aprve)) : ''; ?>" onchange="handler(event);">
                                            <small id="date_error" style="color: red; display: none;">
                                                Please select a valid date of approval.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Credit Days</label>
                                        <input type="text" class="form-control" name="credit_days" id="credit_days" value="<?php echo $edit_value->credit_days; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Due Date</label>
                                        <input type="text" class="form-control" name="due_date" id="due_date" value="<?php echo date('d-m-Y', strtotime($edit_value->due_date)); ?>" readonly>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="desig">Rate Of Interest</label>
                                        <input type="number" class="form-control" name="roi" id="roi" value="<?php echo $edit_value->rate_of_interest; ?>">
                                        <small id="roi_error" style="color: red; display: none;">Please enter rate of interest.</small>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="interest_amount">Interest Amount</label>
                                        <input type="text" class="form-control" name="interest_amount" id="interest_amount" value="<?php echo '₹' . number_format($edit_value->interest_amount, 2); ?>">
                                        <small id="amount_error" style="color: red; display: none;">
                                            Please enter a valid interest amount.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-4 col-sm-6 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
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
    $('.date').datetimepicker({
        allowInputToggle: true,
        showClose: true,
        showClear: true,
        showTodayButton: true,
        format: 'DD-MM-YYYY',
        icons: {
            time: 'fa-sharp fa-solid fa-alarm-clock',
            date: 'fa-duotone fa-trash-can',
            up: 'fa fa-chevron-up',
            down: 'fa fa-chevron-down',
            previous: 'fa fa-chevron-left',
            next: 'fa fa-chevron-right',
            today: 'fa fa-chevron-up',
            clear: 'fa fa-trash',
            close: 'fa fa-close'
        },
    });

    $("#financer").change(function() {
        get_bankname_and_credit_days();
        $('#limit').val('');
        $('#limit_used').val('');
        $('#limit_process').val('');
        $('#limit_available').val('');
        $('#total_amount').val('');
        $('#credit_days').val('');
        $('#organisation').val('');
    });

    function get_bankname_and_credit_days() {
        var finname = $('#financer').val();
        var mode = "update";
        if (finname != '') {
            $.ajax({
                url: "bnkupdate_function.php",
                data: {
                    fin: finname,
                    mode: mode
                },
                type: 'POST',
                success: function(data) {
                    var response = $.parseJSON(data); // Expecting JSON response
                    // if (response.bankNames) {
                    //     // Populate the bank names dropdown
                    //     var bankOptions = '<option value="">--Select Bank--</option>';
                    //     $.each(response.bankNames, function(index, bank) {
                    //         bankOptions += '<option value="' + bank.bank_id + '">' + bank.bankname + '</option>';
                    //     });
                    //     $("#bank_name").html(bankOptions);
                    // }
                    if (response.discReq) {
                        var reqOptions = '<option value="">--Select Request--</option>';
                        $.each(response.discReq, function(index, reqno) {
                            reqOptions += '<option value="' + reqno.req_id + '">' + reqno.req_no + '</option>';
                        });
                        $("#discreq").html(reqOptions);
                    }

                    // if (response.creditDays) {
                    //     $("#credit_days").val(response.creditDays); 
                    // }
                    // if (response.totalAmount) {
                    //     $("#total_amount").val(response.totalAmount); 
                    // }
                }
            });
        }
    }

    function handler(e) {
        var doa = $('#fdate').val();
        var credit_days = $('#credit_days').val();

        if (doa != '' && credit_days != '') {
            $.ajax({
                url: "bnkupdate_function.php",
                data: {
                    doa: doa,
                    credit_days: credit_days
                },
                type: 'POST',
                success: function(data) {
                    var response = $.parseJSON(data);

                    if (response.dueDate) {
                        $("#due_date").val(response.dueDate);
                    }
                }
            });
        }
    }
    $("#bank_name").change(function() {
        const discreqValue = $('#discreq').val();

        if (!discreqValue) {
            alert("Please select a Discount Request before choosing a Bank Name.");
            $(this).val('');
            return;
        }

        get_limit();

        // Reset limit fields
        $('#limit').val('₹ 0.00');
        $('#limit_used').val('₹ 0.00');
        $('#limit_process').val('₹ 0.00');
        $('#limit_available').val('₹ 0.00');
    });



    function get_limit() {
        var bank_id = $('#bank_name').val();
        var financer_id = $('#financer').val();
        var requestno = $('#discreq').val();
        if (bank_id !== '') {
            $.ajax({
                url: "bnkupdate_function.php",
                data: {
                    bank_id: bank_id,
                    financer_id: financer_id,
                    requestno: requestno
                },
                type: 'POST',
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        var formattedLimit = new Intl.NumberFormat('en-IN', {
                            style: 'currency',
                            currency: 'INR'
                        }).format(parseFloat(data.limit.replace(/[₹, ]/g, '').trim()));
                        var formattedLimitUsed = new Intl.NumberFormat('en-IN', {
                            style: 'currency',
                            currency: 'INR'
                        }).format(parseFloat(data.limit_used.replace(/[₹, ]/g, '').trim()));
                        var formattedLimitInProcess = new Intl.NumberFormat('en-IN', {
                            style: 'currency',
                            currency: 'INR'
                        }).format(parseFloat(data.limit_in_process.replace(/[₹, ]/g, '').trim()));
                        var formattedLimitAvailable = new Intl.NumberFormat('en-IN', {
                            style: 'currency',
                            currency: 'INR'
                        }).format(parseFloat(data.limit_available.replace(/[₹, ]/g, '').trim()));

                        $("#limit").val(formattedLimit);
                        $("#limit_used").val(formattedLimitUsed);
                        $("#limit_process").val(formattedLimitInProcess);
                        $("#limit_available").val(formattedLimitAvailable);

                        // var totalAmount = parseFloat($("#total_amount").val().replace(/[₹, ]/g, '').trim()) || 0;

                        // if (totalAmount > parseFloat(data.limit.replace(/[₹, ]/g, '').trim())) {
                        //     alert("Discount Request Value exceeds the limit. Please check the details.");

                        //     $("#limit").css("border", "2px solid red");
                        //     $("#total_amount").css("border", "2px solid red");

                        //     $("#itemsbmt").hide();
                        // } else {
                        //     $("#limit").css("border", "");
                        //     $("#total_amount").css("border", "");

                        //     $("#itemsbmt").show();
                        // }
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error in AJAX request:", error);
                }
            });
        }
    }






    $("#discreq").change(function() {
        get_bank_amount_and_creditdays();
        $('#total_amount').val('');
        $('#credit_days').val('');
    });

    function get_bank_amount_and_creditdays() {
        var discount_req = $('#discreq').val();
        var financer_req = $('#financer').val();
        if (discount_req !== '') {
            $.ajax({
                url: "bnkupdate_function.php",
                type: 'POST',
                data: {
                    discount_req: discount_req,
                    financer_req: financer_req
                }, // Send the discount_req to the server
                success: function(response) {
                    try {
                        var data = JSON.parse(response); // Parse JSON response
                        if (data.success) {
                            // Set the values for total amount, credit days, and organisation name
                            $("#total_amount").val(data.total_amount);
                            $("#credit_days").val(data.credit_days);
                            $("#organisation").val(data.organisationnm);

                            // Populate the bank dropdown
                            var banksDropdown = $("#bank_name");
                            banksDropdown.empty(); // Clear any existing options

                            // Check if banks data exists and populate the dropdown
                            if (data.banks && data.banks.length > 0) {
                                banksDropdown.append('<option value="">Select Bank</option>'); // Default option
                                data.banks.forEach(function(bank) {
                                    banksDropdown.append('<option value="' + bank.bank_id + '">' + bank.bankname + '</option>');
                                });
                            } else {
                                banksDropdown.append('<option value="">No banks available</option>');
                            }
                        } else {
                            // Show error message if data is not successful
                            alert(data.message || 'Failed to fetch data.');
                        }
                    } catch (e) {
                        // Handle any errors in parsing the response
                        alert('Error processing response: ' + response);
                    }
                },
                error: function() {
                    // Handle AJAX error
                    alert('An error occurred while making the request.');
                }
            });
        } else {
            alert('Please select a discount request.');
        }
    }

    function calculate_available_limit() {
        var limit = parseFloat($("#limit").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_used = parseFloat($("#limit_used").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_process = parseFloat($("#limit_process").val().replace(/[₹, ]/g, '').trim()) || 0;

        var available_limit = limit - (limit_used + limit_process);

        $("#limit_available").val('₹ ' + available_limit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
    }
    $(document).ready(function() {
        $("#limit, #limit_used, #limit_process").on("input", calculate_available_limit);
        calculate_available_limit();
    });
    // function formatCurrency(input) {
    //     let value = input.value.replace(/[^\d]/g, '');
    //     if (value) {
    //         value = parseInt(value).toLocaleString();
    //     }
    //     input.value = value ? '₹' + value : ''; 
    // }
</script>
<script>
    $(document).ready(function() {
        $("#updatesbmt").click(function(event) {
            // Prevent form submission by default
            //event.preventDefault();

            var financer = $("#financer").val();
            var discreq = $("#discreq").val();
            var bank_name = $("#bank_name").val();
            var fdate = $("#fdate").val();
            var roi = $("#roi").val();
            var interest_amount = $("#interest_amount").val();
            var description = $("#description").val();

            let hasError = false;

            // Validate individual fields
            if (!financer) {
                $('#financer_error').show();
                hasError = true;
            } else {
                $('#financer_error').hide();
            }

            if (!discreq) {
                $('#discreq_error').show();
                hasError = true;
            } else {
                $('#discreq_error').hide();
            }

            if (!bank_name) {
                $('#banknm_error').show();
                hasError = true;
            } else {
                $('#banknm_error').hide();
            }

            if (!fdate) {
                $('#date_error').show();
                hasError = true;
            } else {
                $('#date_error').hide();
            }

            if (!roi) {
                $('#roi_error').show();
                hasError = true;
            } else {
                $('#roi_error').hide();
            }

            if (!interest_amount) {
                $('#amount_error').show();
                hasError = true;
            } else {
                $('#amount_error').hide();
            }

            if (!description) {
                $('#message_error').show();
                hasError = true;
            } else {
                $('#message_error').hide();
            }

            // Validate limit vs. total request
            const bnklmt = parseFloat($("#limit").val().replace(/[^0-9.-]/g, "") || "0");
            const totalrequestvalue = parseFloat($("#total_amount").val().replace(/[^0-9.-]/g, "") || "0");
            const errMsg = $("#error_message");

            if (bnklmt < totalrequestvalue) {
                errMsg.text('Discount Requested value exceeds the bank limit.').show();
                hasError = true;
            } else {
                errMsg.hide();
            }

            // If any validation failed, prevent form submission
            if (hasError) {
                return false;
            }

            // Optionally: you can submit the form here if validation passed
            // For example: $("#yourFormId").submit();
        });
    });
</script>