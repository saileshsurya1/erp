<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');
include_once('../../../approvalmatrixfunction.php');
require_once('../../../new_header.php');

//$createdby = $_SESSION['ERP_SESS_ID'];

$sessionid = $_SESSION['ERP_SESS_ID'];
$url = 'general_approval/approval_panel/pending_gen_apprvl.php';
$menuid = getMenuById($con, $url); // provide menu id   

$id    = $_GET['id'];
$ex_id = $_GET['ex'];
$sql   = mysqli_query($con, "SELECT x.*,o.organisation,a.companynm,m.fullname,p.pname,s.spname, CASE WHEN x.invoice_type = 1 THEN sup.supplier_name WHEN x.invoice_type = 2 THEN ven.vendor_name WHEN x.invoice_type = 3 THEN trans.transport_name ELSE '' END AS party_name FROM `fin_rxil_discounting` x 
    LEFT JOIN `prj_organisation` o ON x.`organ_id`=o.`id` 
    LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
    LEFT JOIN `prj_creditor` a ON x.`finacer_id` = a.`id` 
    LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id`
    LEFT JOIN `prj_subproject`s ON x.`subprj_id`=s.`id`
    LEFT JOIN `prj_supplier` sup ON (x.invoice_type = 1 AND x.invoice_name = sup.id)
    LEFT JOIN `prj_vendor` ven ON (x.invoice_type = 2 AND x.invoice_name = ven.id)
    LEFT JOIN `prj_transport` trans ON (x.invoice_type = 3 AND x.invoice_name = trans.id) WHERE x.`id`='$id'");
$fetch = mysqli_fetch_object($sql);
$discount_req_no = $fetch->discount_req_no;
$org_id          = $fetch->organ_id;
$fin_id          = $fetch->finacer_id;
$org_Name        = $fetch->organisation;
$financer_Nm     = $fetch->companynm;
$prj_nm          = $fetch->pname;
$subprj_nm       = $fetch->spname;
$created_by      = $fetch->created_by;
//$createdNam      = getAllemployeedetails($con, $created_by);
$createdNam      = $fetch->fullname;
$created_dt      = date('d-m-Y H:i:s', strtotime($fetch->created_on));
$created_dt_data = date('Y-m-d', strtotime($fetch->created_on));
$cutoff          = '2026-03-15';
$limit           = $fetch->limit;
$request_amount  = $fetch->request_amount;
$credit_days     = $fetch->credit_days;
$invoice_type    = $fetch->invoice_type;  //-1 supplier , 2-vendor, 3- transporter

$stage_no        = $fetch->stage;
$apval_status    = $fetch->status;

$prjValue               = $fetch->prjValue;
$prjCreditLimitValue    = $fetch->prjCreditLimitValue;            
$prjDrCrBalance         = $fetch->prjDrCrBalance;        
$prjInprocessValue      = $fetch->prjInprocessValue;        
$prjBalanceValue        = $fetch->prjBalanceValue;        

switch ($invoice_type) {
    case '1':
        $Type = "Supplier";
        break;
    case '2':
        $Type = "Vendor";
        break;
    case '3':
        $Type = "Transporter";
        break;
    default:
        $Type = "";
}
$party_name      = $fetch->party_name;

//----Get total limit used amount of financer
$paid_qry = mysqli_query($con, "SELECT SUM(y.amount) AS total_paid_amnt FROM `fin_payment_entry_rxil` y INNER JOIN `fin_payment_entry` p ON y.`payent_id`=p.`id` INNER JOIN `fin_rxil_discounting` x ON y.`req_no`=x.`discount_req_no` WHERE y.`organ_id`='$org_id' AND y.`financer_id`='$fin_id' AND p.pay_approval_stat IN ('2')");
$ftch_paid_qry    = mysqli_fetch_object($paid_qry);
$total_paid_amnt  = $ftch_paid_qry->total_paid_amnt ?? 0;

$limit_used       = $total_paid_amnt;

//--Get total inprocess Amount of financer
$sql_qry = mysqli_query($con, "SELECT SUM(x.request_amount) AS Tolat_inprcsAmount, p.pay_approval_stat FROM `fin_rxil_discounting` x LEFT JOIN `fin_payment_entry_rxil` y ON y.req_no = x.discount_req_no LEFT JOIN fin_payment_entry p ON y.payent_id = p.id WHERE x.organ_id = '$org_id' AND x.finacer_id = '$fin_id' AND x.status != '6' AND (p.pay_approval_stat IS NULL OR p.pay_approval_stat NOT IN ('2','3','6')) AND x.id != '$id'");

$ftch_disAmount = mysqli_fetch_object($sql_qry);
$totalAmount = $ftch_disAmount->Tolat_inprcsAmount ?? 0;

$limit_process = $totalAmount;

//---get total available amount of financer
$available_limit = $limit - ($limit_used + $limit_process);

?>
<?php
$qry = mysqli_query($con, "SELECT total_amount FROM fin_rxil_discounting_details WHERE discounting_id=$id");
$qry_fetch = mysqli_fetch_object($qry);
$amount = $qry_fetch->total_amount;

$wholePart = floor($amount);
$fractionalPart = round(($amount - $wholePart) * 100);

$words = numberToWords($wholePart);
if ($fractionalPart > 0) {
    $words .= ' point ' . numberToWords($fractionalPart);
}

function numberToWords($number)
{
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary = [
        0                   => 'Zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Forty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
        1000000             => 'Million',
        1000000000          => 'Billion',
        1000000000000       => 'Trillion',
        1000000000000000    => 'Quadrillion',
        1000000000000000000 => 'Quintillion'
    ];


    if (!is_numeric($number)) {
        return false;
    }

    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'numberToWords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . numberToWords(abs($number));
    }

    $string = $fraction = null;

    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }

    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . numberToWords($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = numberToWords($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= numberToWords($remainder);
            }
            break;
    }

    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = [];
        foreach (str_split((string) $fraction) as $num) {
            $words[] = $dictionary[$num];
        }
        $string .= implode(' ', $words);
    }

    return $string;
}
?>
<script>
    $(document).ready(function() {
        // Approve Submit
        $('#approvesubmit').click(function() {
            var $submitBtn = $(this);
            $submitBtn.prop('disabled', true);

            var msg = $('#message').val();
            var discount_id = $('#discount_id').val();
            var menu_id = $('#menu_id').val();
            var status = $('#status').val();
            var stageno = $('#stage').val();
            var req_amnt = $('#req_amount').val();
            var action = 'approve';

            if (msg.trim() === '') {
                $('#emessage').html(" Enter Message !");
                $('#errormessage').show().delay(6000).fadeOut();
                $submitBtn.prop('disabled', false);
                return false;
            }

            $.ajax({
                url: "discounting_function.php",
                type: 'POST',
                data: {
                    msg,
                    discount_id,
                    menu_id,
                    action,
                    status,
                    stageno,
                    req_amnt
                },
                success: function(data) {
                    alert('Approved successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                    } else {
                        window.location.replace('pending_discounting.php');
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $submitBtn.prop('disabled', false);
                }
            });
        });

        // Recheck Submit
        $('#rechecksubmit').click(function() {
            var $submitBtn = $(this);
            $submitBtn.prop('disabled', true);

            var msg = $('#recheckmessage').val();
            var discount_id = $('#discount_id').val();
            var menu_id = $('#menu_id').val();
            var status = $('#status').val();
            var stageno = $('#stage').val();
            var req_amnt = $('#req_amount').val();
            var actionrecheck = 'recheck';

            if (msg.trim() === '') {
                $('#recheckemessage').html(" Enter Message !");
                $('#recheckerrormessage').show().delay(6000).fadeOut();
                $submitBtn.prop('disabled', false);
                return false;
            }

            $.ajax({
                url: "discounting_function.php",
                type: 'POST',
                data: {
                    msg,
                    discount_id,
                    menu_id,
                    actionrecheck,
                    status,
                    stageno,
                    req_amnt
                },
                success: function(data) {
                    alert('Rechecked successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                    } else {
                        window.location.replace('pending_discounting.php');
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $submitBtn.prop('disabled', false);
                }
            });
        });

        // Cancel Submit
        $('#cancelsubmit').click(function() {
            var $submitBtn = $(this);
            $submitBtn.prop('disabled', true);

            var msg = $('#cancelmessage').val();
            var discount_id = $('#discount_id').val();
            var menu_id = $('#menu_id').val();
            var status = $('#status').val();
            var stageno = $('#stage').val();
            var req_amnt = $('#req_amount').val();
            var actioncancel = 'cancel';

            if (msg.trim() === '') {
                $('#cancelemessage').html(" Enter Message !");
                $('#cancelerrormessage').show().delay(6000).fadeOut();
                $submitBtn.prop('disabled', false);
                return false;
            }

            $.ajax({
                url: "discounting_function.php",
                type: 'POST',
                data: {
                    msg,
                    discount_id,
                    menu_id,
                    actioncancel,
                    status,
                    stageno,
                    req_amnt
                },
                success: function(data) {
                    alert('Cancelled successfully');
                    var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                    } else {
                        window.location.replace('pending_discounting.php');
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $submitBtn.prop('disabled', false);
                }
            });
        });

        // Hold Submit
        $('#holdsubmit').click(function() {
            var $submitBtn = $(this);
            $submitBtn.prop('disabled', true);

            var msg = $('#holdmessage').val().trim();
            var holdDays = $('#hold_days').val().trim();
            var discount_id = $('#discount_id').val();
            var menu_id = $('#menu_id').val();
            var status = $('#status').val();
            var stageno = $('#stage').val();
            var req_amnt = $('#req_amount').val();
            var actionhold = 'hold';

            $('#holdemessage').html('');
            $('#hold_days').css("border", "");
            $('#hold_days_error').hide();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days_error').text("Please enter a valid number of days.").show();
                $('#hold_days').focus();
                $submitBtn.prop('disabled', false);
                return false;
            }

            if (msg === '') {
                $('#holdemessage').html("Enter a message!");
                $('#holderrormessage').show().delay(6000).fadeOut();
                $submitBtn.prop('disabled', false);
                return false;
            }

            $.ajax({
                url: "discounting_function.php",
                type: 'POST',
                data: {
                    msg,
                    holdDays,
                    discount_id,
                    menu_id,
                    actionhold,
                    status,
                    stageno,
                    req_amnt
                },
                success: function(data) {
                    alert('Hold successfully!');
                    var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                    } else {
                        document.location.href = 'pending_discounting.php?id=' + encodeURIComponent(discount_id);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error occurred: ' + error);
                    alert('Failed to process your request. Please try again.');
                    $submitBtn.prop('disabled', false);
                }
            });
        });

        // Release Submit
        $('#releasesubmit').click(function() {
            var $submitBtn = $(this);
            $submitBtn.prop('disabled', true);

            var msg = $('#releasemessage').val();
            var discount_id = $('#discount_id').val();
            var menu_id = $('#menu_id').val();
            var status = $('#status').val();
            var stageno = $('#stage').val();
            var req_amnt = $('#req_amount').val();
            var actionrelease = 'release';

            if (msg.trim() === '') {
                $('#releaseemessage').html(" Enter Message !");
                $('#releaseerrormessage').show().delay(6000).fadeOut();
                $submitBtn.prop('disabled', false);
                return false;
            }

            $.ajax({
                url: "discounting_function.php",
                type: 'POST',
                data: {
                    msg,
                    discount_id,
                    menu_id,
                    actionrelease,
                    status,
                    stageno,
                    req_amnt
                },
                success: function(data) {
                    alert('Released successfully!!');
                    var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                    if (ex_id == 1) {
                        window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                    } else {
                        window.location.replace('pending_discounting.php');
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $submitBtn.prop('disabled', false);
                }
            });
        });
    });
</script>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Discounting View
                    <span class="float-right list_icon mt-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>

                        <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <fieldset>
                    <legend>
                        <h5 class="fw-bolder border-bottom" style="color: #5bc0de; font-weight: bolder;">Basic:</h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="arrear">Request No:</label>
                                <?php echo $discount_req_no; ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="creator">Organisation:</label>
                                <?php echo $org_Name; ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="arrear">Financer:</label>
                                <?php echo $financer_Nm; ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="arrear">Project:</label>
                                <?php echo $prj_nm; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="arrear">Sub Project:</label>
                                <?php echo $subprj_nm; ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="arrear_cal">Created By:</label>
                                <?php echo $createdNam; ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="creator">Created On:</label>
                                <?php echo $created_dt; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group">
                                <label for="creator">Attachments:</label>
                                <?php
                                if ($created_dt_data < $cutoff) {
                                    $attachments = explode(',', $fetch->attachments);
                                    $attachments = array_filter(array_map('trim', $attachments)); // Remove empty values

                                    if (!empty($attachments)) {
                                        foreach ($attachments as $attachment) {
                                            echo '<a href="' . SITE_URL . '/basic/finance/RXIL/bill_discount_uploads/' . htmlspecialchars($attachment, ENT_QUOTES, 'UTF-8') . '" target="_blank">' . htmlspecialchars($attachment, ENT_QUOTES, 'UTF-8') . '</a>, ';
                                        }
                                    } else {
                                        echo 'NA';
                                    }
                                } else {
                                    $attachments = explode(',', $fetch->attachments);
                                    $attachments = array_filter(array_map('trim', $attachments)); // Remove empty values

                                    if (!empty($attachments)) {
                                        foreach ($attachments as $attachment) {
                                            echo '<a href="' . SITE_URL . '/basic/finance/RXIL/discounting/bill_discount_uploads/' . htmlspecialchars($attachment, ENT_QUOTES, 'UTF-8') . '" target="_blank">' . htmlspecialchars($attachment, ENT_QUOTES, 'UTF-8') . '</a>, ';
                                        }
                                    } else {
                                        echo 'NA';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <!-- Sreedhar added New section  -->
                 <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;">Project Wise Amount Details (As per the Creation Time):</b></h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-row mt-1">
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Project Value:</label>
                                    <input class="form-control" type="text" id="limit" value="<?php echo ' ₹ ' . number_format($prjValue, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Project Credit Limit Amount:</label>
                                    <input class="form-control" type="text" id="limit_used" value="<?php echo ' ₹ ' . number_format($prjCreditLimitValue, 2); ?>" readonly>

                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Project Debit/Credit Amount:</label>
                                    <input class="form-control" type="text" id="limit_process" value="<?php echo ' ₹ ' . number_format($prjDrCrBalance, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Project total In-process Amount:</label>
                                    <input class="form-control" type="text" id="limit_available" value="<?php echo ' ₹ ' . number_format($prjInprocessValue, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Project Balance:</label>
                                    <input class="form-control" type="text" id="limit" value="<?php echo ' ₹ ' . number_format($prjBalanceValue, 2); ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                </fieldset>
                <!-- End of Sreedhar Code Hear -->

                <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;">Limit Details:</b></h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-row mt-1">
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Financer Limit:</label>
                                    <input class="form-control" type="text" id="limit" value="<?php echo ' ₹ ' . number_format($limit, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Financer Limit Used/Limit Assigned:</label>
                                    <input class="form-control" type="text" id="limit_used" value="<?php echo ' ₹ ' . number_format($limit_used, 2); ?>" readonly>

                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Financer Limit In Process:</label>
                                    <input class="form-control" type="text" id="limit_process" value="<?php echo ' ₹ ' . number_format($limit_process, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Financer Limit Available:</label>
                                    <input class="form-control" type="text" id="limit_available" value="<?php echo ' ₹ ' . number_format($available_limit, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Request Amount:</label>
                                    <input class="form-control" type="text" id="limit" value="<?php echo ' ₹ ' . number_format($request_amount, 2); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="arrear">Credit Days:</label>
                                    <input class="form-control" type="text" value="<?php echo $credit_days; ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                </fieldset>
                <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;">Invoice Details:</b></h5>
                    </legend>
                    <?php
                    if ($created_dt_data < $cutoff) {
                    ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Slno</th>
                                            <th>Invoice Type</th>
                                            <th>Party Name</th>
                                            <th>Invoice No</th>
                                            <th>Amount</th>
                                            <th>Inprocess Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Available Amount</th>
                                            <th>Request Invoice Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Assuming $id is already defined
                                        $qry = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_details WHERE discounting_id=$id");
                                        $org_id = $fetch->organ_id;
                                        $fin_id = $fetch->finacer_id;
                                        $i = 1;
                                        $totalLimit = 0;
                                        while ($ftch = mysqli_fetch_object($qry)) {
                                            // Determine the invoice type
                                            switch ($ftch->invoice_type) {
                                                case '1':
                                                    $Type = "Supplier";
                                                    break;
                                                case '2':
                                                    $Type = "Vendor";
                                                    break;
                                                case '3':
                                                    $Type = "Transporter";
                                                    break;
                                                default:
                                                    $Type = "";
                                            }

                                            // Fetch the invoice name based on invoice type
                                            if ($ftch->invoice_type == 1) {
                                                // Query to get Supplier name
                                                $supplier_query = "SELECT x.supplier_name AS name,y.challan_no,SUM(z.totl) AS total_amount FROM prj_supplier x JOIN fin_inv_proc_supplier y JOIN fin_inv_proc_meterial z WHERE x.id = y.suplr_id AND y.id=z.inv_supplier_id AND y.suplr_id = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id";
                                                $result = mysqli_query($con, $supplier_query);
                                                if ($row = mysqli_fetch_assoc($result)) {
                                                    $invoice_name = $row['name'];
                                                    $invoice_no = $row['challan_no'];
                                                    $invoice_amnt = $row['total_amount'];
                                                } else {
                                                    $invoice_name = "Not Found";
                                                    $invoice_no = "Not Found";
                                                    $invoice_amnt = "Not Found";
                                                }
                                            } elseif ($ftch->invoice_type == 2) {
                                                // Query to get Vendor name
                                                $vendor_query = "SELECT x.vendor_name AS name,y.invno,SUM(z.totl) AS total_amount FROM prj_vendor x JOIN fin_voucher y ON x.id = y.vendornm JOIN fin_voucher_details z ON y.id = z.voucher_id WHERE y.vendornm = '$ftch->invoice_name' AND y.id = '$ftch->invoice_no' GROUP BY x.vendor_name, y.invno ORDER BY x.id DESC";
                                                $result = mysqli_query($con, $vendor_query);
                                                if ($row = mysqli_fetch_assoc($result)) {
                                                    $invoice_name = $row['name'];
                                                    $invoice_no = $row['invno'];
                                                    $invoice_amnt = $row['total_amount'];
                                                } else {
                                                    $invoice_name = "Not Found";
                                                    $invoice_no = "Not Found";
                                                    $invoice_amnt = "Not Found";
                                                }
                                            } elseif ($ftch->invoice_type == 3) {
                                                // Query to get Transporter name
                                                $transporter_query = "SELECT x.transport_name AS name,y.invno,SUM(z.totalamnt) AS total_amount FROM prj_transport x JOIN transport_entry y JOIN transport_details z WHERE x.id = y.transporter AND y.id=z.trans_inv_id AND y.transporter = '$ftch->invoice_name' AND y.id='$ftch->invoice_no' ORDER BY x.id DESC";

                                                $result = mysqli_query($con, $transporter_query);
                                                if ($row = mysqli_fetch_assoc($result)) {
                                                    $invoice_name = $row['name'];
                                                    $invoice_no = $row['invno'];
                                                    $invoice_amnt = $row['total_amount'];
                                                } else {
                                                    $invoice_name = "Not Found";
                                                    $invoice_no = "Not Found";
                                                    $invoice_amnt = "Not Found";
                                                }
                                            } else {
                                                $invoice_name = "Unknown";
                                                $invoice_no = "Unknown";
                                                $invoice_amnt = "Unknown";
                                            }
                                            $totalinprocess = 0;
                                            $qryInProcess = mysqli_query($con, "SELECT x.amount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.finacer_id=$fin_id AND y.organ_id = '$org_id' AND x.invoice_no = '$ftch->invoice_no' AND x.invoice_type = '$ftch->invoice_type' AND x.status NOT IN (1,6)");

                                            if ($qryInProcess) {
                                                while ($row = mysqli_fetch_object($qryInProcess)) {
                                                    $totalinprocess += $row->amount;
                                                }
                                                $amount_process = '₹' . number_format($totalinprocess, 2);
                                            } else {
                                                $amount_process = '0.00';
                                            }
                                            $totalpaid = 0;
                                            $qryPaid = mysqli_query($con, "SELECT x.amount FROM fin_rxil_discounting_details x JOIN fin_rxil_discounting y WHERE x. discounting_id = y.id AND y.finacer_id=$fin_id AND y.organ_id = '$org_id' AND x.invoice_no = '$ftch->invoice_no' AND x.invoice_type = '$ftch->invoice_type' AND x.status = '1'");
                                            if ($qryPaid) {
                                                while ($row = mysqli_fetch_object($qryPaid)) {
                                                    $totalpaid += $row->amount;
                                                }
                                                $amount_paid = '₹' . number_format($totalpaid, 2);
                                            } else {
                                                $amount_paid = '0.00';
                                            }

                                            $availableamount = $invoice_amnt - (str_replace([',', '₹'], '', $amount_process) + str_replace([',', '₹'], '', $amount_paid));
                                            $amount = $ftch->amount;
                                            $total_amount += $amount;


                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $Type; ?></td>
                                                <td><?php echo $invoice_name; ?></td>
                                                <td><?php echo $invoice_no; ?></td>
                                                <td><?php echo '₹' . number_format($invoice_amnt, 2); ?></td>
                                                <td><?php echo $amount_process; ?></td>
                                                <td><?php echo $amount_paid; ?></td>
                                                <td><?php echo '₹' . number_format($availableamount, 2); ?></td>
                                                <td><?php echo '₹' . number_format($ftch->amount, 2); ?></td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                        ?>
                                        <tr>
                                            <td colspan='8' class='fw-bolder'>Total Amount</td>
                                            <td class='fw-bolder'>₹<?php echo number_format($total_amount, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan='8' class='fw-bolder'>Total Amount In Words</td>
                                            <td class='fw-bolder'><?php echo htmlspecialchars(numberToWords($total_amount) . ' Rupees Only', ENT_QUOTES, 'UTF-8'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="row mb-2" style="margin-bottom: 10px; background-color: #f8f9fa; padding: 10px; border-radius: 5px;">
                                <div class="col-md-6">
                                    <strong>Invoice Type:</strong> <span class="text-primary"><?php echo $Type; ?></span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Party Name:</strong> <span class="text-primary"><?php echo $party_name; ?></span>
                                </div>
                            </div>
                            <?php
                            if ($invoice_type == '1') {
                            ?>
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th>Sl.No.</th>
                                            <th>Invoice No</th>
                                            <th>Invoice Amount</th>
                                            <th>Invoice Inprocess Amount</th>
                                            <th>Invoice paid Amount</th>
                                            <th>Invoice Balance Amount</th>
                                            <th>Requested Amount</th>
                                            <th>PO Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $invSql = mysqli_query($con, "SELECT invoice_no, invc_amount,inprocessamount,paidamount,availableamount, SUM(amount) req_total FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$id' GROUP BY `invoice_no`");
                                        while ($inv = mysqli_fetch_object($invSql)) {

                                            //$row = mysqli_fetch_object(mysqli_query($con, "SELECT challan_no FROM fin_inv_proc_supplier WHERE id = '$inv->invoice_no'"));
                                            //$invoice_no_data = $row->challan_no;
                                        ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $inv->invoice_no ?></td>
                                                <td class="text-right"><?= number_format($inv->invc_amount, 2) ?></td>
                                                <td class="text-right"><?= number_format($inv->inprocessamount, 2) ?></td>
                                                <td class="text-right"><?= number_format($inv->paidamount, 2) ?></td>
                                                <td class="text-right"><?= number_format($inv->availableamount, 2) ?></td>

                                                <td class="text-right text-success">
                                                    <?= number_format($inv->req_total, 2) ?>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-info btn-sm view_po_btn" data-invoice="<?= $inv->invoice_no ?>" data-id="<?= $id ?>"> View PO </button>
                                                </td>
                                            </tr>
                                        <?php
                                            $total_amount += $inv->req_total;
                                        }
                                        ?>
                                        <tr>
                                            <td colspan='6' class='fw-bolder'>Total Amount</td>
                                            <td class='fw-bolder text-right'>₹<?php echo number_format($total_amount, 2); ?></td>
                                            <td class="text-center"></td>
                                        </tr>
                                        <tr>
                                            <td colspan='6' class='fw-bolder'>Total Amount In Words</td>
                                            <td class='fw-bolder' style="color: red !important;">
                                                <?php echo htmlspecialchars(numberToWords($total_amount) . ' Rupees Only', ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td class="text-center"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            <?php
                            } else {
                            ?>
                                <table class="table table-bordered table-striped">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th>Sl.No.</th>
                                            <th>Invoice No</th>
                                            <th>Invoice Amount</th>
                                            <th>Invoice Inprocess Amount</th>
                                            <th>Invoice paid Amount</th>
                                            <th>Invoice Balance Amount</th>
                                            <th>Requested Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $invoice_no_data = '';
                                        $invSql = mysqli_query($con, "SELECT invoice_no, invc_amount,inprocessamount,paidamount,availableamount, SUM(amount) req_total FROM `fin_rxil_discounting_details` WHERE `discounting_id`='$id' GROUP BY `invoice_no`");
                                        while ($inv = mysqli_fetch_object($invSql)) {

                                            $invoice_type_data = $inv->invoice_type;

                                            /*if($invoice_type_data =='2'){
                                                    $row = mysqli_fetch_object(mysqli_query($con, "SELECT invno FROM fin_voucher WHERE id = '$inv->invoice_no'"));
                                                    $invoice_no_data = $row->invno;
                                                }else if($invoice_type_data =='3'){
                                                    $row = mysqli_fetch_object(mysqli_query($con, "SELECT invno FROM transport_entry WHERE id = '$ftch->invoice_no'"));
                                                    $invoice_no_data = $row->invno;
                                                }*/
                                        ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $inv->invoice_no ?></td>
                                                <td class="text-right"><?= number_format($inv->invc_amount, 2) ?></td>
                                                <td class="text-right"><?= number_format($inv->inprocessamount, 2) ?></td>
                                                <td class="text-right"><?= number_format($inv->paidamount, 2) ?></td>
                                                <td class="text-right"><?= number_format($inv->availableamount, 2) ?></td>

                                                <td class="text-right text-success">
                                                    <?= number_format($inv->req_total, 2) ?>
                                                </td>
                                            </tr>
                                        <?php
                                            $total_amount += $inv->req_total;
                                        }
                                        ?>
                                        <tr>
                                            <td colspan='6' class='fw-bolder'>Total Amount</td>
                                            <td class='fw-bolder text-right'>₹<?php echo number_format($total_amount, 2); ?></td>
                                        </tr>
                                        <tr>
                                            <td colspan='6' class='fw-bolder'>Total Amount In Words</td>
                                            <td class='fw-bolder' style="color: red !important;">
                                                <?php echo htmlspecialchars(numberToWords($total_amount) . ' Rupees Only', ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            <?php
                            }
                            ?>
                        </div>
                    <?php
                    }
                    ?>
                </fieldset>
                <!---------------------- Approval section start--------------------------->
                <fieldset>
                    <legend>
                        <h5><b style="color: #5bc0de;"></b></h5>
                    </legend>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <?php
                        $url              = 'finance/RXIL/discounting/pending_discounting.php';
                        $menuid           = getMenuById($con, $url);
                        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
                        $deptid           = getdeptid($con, $created_by);

                        $gettable  = 'fin_rxil_discounting_history';
                        $colfield1 = 'discounting_id';
                        $colfield2 = 'approved_by';
                        $colfield3 = 'app_status';
                        $refdata1  = $id;
                        $stageColumnHistory = "stage_no";

                        $approver_query = mysqli_query($con, "SELECT `approved_by` FROM `fin_rxil_discounting_history` WHERE `discounting_id` = '$id' AND `app_status` = '4' ORDER BY `created_on` DESC LIMIT 1");
                        $approver = mysqli_fetch_object($approver_query);
                        $approved_by = $approver->approved_by;

                        $action_button_show = checkbutton($con, $menuid, $stage_no, $apval_status, '', '', $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $org_id);

                        $empdtls = explode(',', $action_button_show);
                        if ($apval_status != '4' && $apval_status != '3' && in_array($sessionid, $empdtls)) {
                        ?>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading clearfix p-1 bg-dark">
                                        <div class="pull-left">
                                            <div class="nav nav-pills">
                                                <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                                                <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                                                <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                                                <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold " id="<?= $id; ?>">Hold</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body p-1">
                                        <div class="tab-content p-0">
                                            <div class="tab-pane fade active in" id="approvel-pills">
                                                <div class="row" id="approveform">
                                                    <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <input type="hidden" name="discount_id" id="discount_id" value="<?php echo $_GET['id']; ?>">
                                                                <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                                                <input type="hidden" name="status" id="status" value="<?php echo $apval_status; ?>">
                                                                <input type="hidden" name="stage" id="stage" value="<?php echo $stage_no; ?>">
                                                                <input type="hidden" name="req_amount" id="req_amount" value="<?php echo $request_amount; ?>">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Approver Reason</h5>
                                                                </label>
                                                                <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                            <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-success mr-2 fw-bolder">
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                                                            <div class="" style="padding-top: 20px;text-align: left;">
                                                                <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="recheck-pills">
                                                <div class="row">
                                                    <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">

                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                                                </label>
                                                                <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                            <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-info mr-2 fw-bolder">
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                                                            <div class="" style="padding-top: 20px;text-align: left;">
                                                                <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="reject-pills">
                                                <div class="row">
                                                    <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Cancel Reason</h5>
                                                                </label>
                                                                <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                            <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-danger mr-2 fw-bolder">
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                                                            <div class="" style="padding-top: 20px;text-align: left;">
                                                                <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="hold-pills">
                                                <div class="row">
                                                    <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <div class="col-lg-3">
                                                                    <label>Hold Days</label>
                                                                    <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                                    <div class="error-message" id="hold_days_error" style="color: red; display: none;">Please enter a valid number of days.</div>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <label for="cancel_rf">
                                                                        <h5 class="fw-bolder m-0">Hold Reason</h5>
                                                                    </label>
                                                                    <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                                <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                                            </div>
                                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                                                <div class="" style="padding-top: 20px;text-align: left;">
                                                                    <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                                                </div>
                                                            </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                <?php
                        } else if ($apval_status == 4 && $approved_by == $sessionid) {
                ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default">
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="pull-left">
                                    <div class="nav nav-pills">
                                        <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" name="release" id="<?= $id; ?>">Release</a>
                                    </div>
                                </div>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body p-1">
                                <div class="tab-content p-0">
                                    <div class="tab-pane fade active in" id="release-pills">
                                        <div class="row" id="releaseform">
                                            <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <input type="hidden" name="discount_id" id="discount_id" value="<?php echo $_GET['id']; ?>">
                                                        <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                                        <input type="hidden" name="status" id="status" value="<?php echo $apval_status; ?>">
                                                        <input type="hidden" name="stage" id="stage" value="<?php echo $stage_no; ?>">
                                                        <input type="hidden" name="req_amount" id="req_amount" value="<?php echo $request_amount; ?>">

                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0">Release Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="message" id="releasemessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                                    <input type="button" name="releasesubmit" id="releasesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
                                                    <div class="" style="padding-top: 20px;text-align: left;">
                                                        <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                        }
                ?>
            </div>
            </fieldset>
            <!---------------------- Approval section end--------------------------->
            <!---------------------- Approval trail start--------------------------->
            <fieldset>
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i>Approval Trail:</h5>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="table-responsive" style="max-height:230px">
                            <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                    <tr class="bg-success" id="disp1">
                                        <th style="width: 73px;">Sl.NO</th>
                                        <th>Status</th>
                                        <th>Action By</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query_action = mysqli_query($con, "SELECT * FROM fin_rxil_discounting_history WHERE discounting_id = '$id' ORDER BY id DESC;");
                                    if (mysqli_num_rows($query_action) > 0) {
                                        $i = 1;
                                        while ($fatch = mysqli_fetch_object($query_action)) {

                                    ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td class="text-warning2 fw-bolder"><?php echo $fatch->stage_remark; ?></td>
                                                <td><?php echo getAllemployeedetails($con,  $fatch->approved_by); ?> </td>
                                                <td><?php echo $create = date('d-m-Y H:i:s', strtotime($fatch->created_on)); ?></td>
                                                <td><?php echo $fatch->message; ?></td>
                                                <td><?php echo $fatch->ip_addrs; ?></td>
                                            </tr>
                                    <?php
                                            $i++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' style='color:red;'><center>No Rcord Found</center></td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </fieldset>
            <!---------------------- Approval trail end --------------------------->
        </div>
</div>
<!-------------Modal popup------------------->
<div id="commonPoModal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-white">PO Wise Details</h4>
            </div>
            <div class="modal-body">
                <div id="po_loader" style="text-align:center; display:none;">
                    <i class="fa fa-spinner fa-spin" style="font-size:24px"></i> Loading...
                </div>
                <div id="po_modal_content"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
        $('[data-toggle="tooltip"]').tooltip()
    });
</script>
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

    function calculate_available_limit() {
        var limit = parseFloat($("#limit").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_used = parseFloat($("#limit_used").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_process = parseFloat($("#limit_process").val().replace(/[₹, ]/g, '').trim()) || 0;

        // var available_limit = limit - (limit_used + limit_process);
        var available_limit = limit - limit_process;

        $("#limit_available").val('₹ ' + available_limit.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ","));
    }

    $(document).ready(function() {
        $("#limit, #limit_used, #limit_process").on("input", calculate_available_limit);
        calculate_available_limit();
    });


    function downloadexcel() {
        var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
        if (view_id) {
            window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/discounting/discounting_view_excel.php?view_id=" + view_id);
        } else {
            alert("No view ID specified.");
        }
    }

    function downloadpdf() {
        var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
        if (view_id) {
            window.location.replace("<?php echo SITE_URL; ?>/basic/finance/RXIL/discounting/discounting_view_pdf.php?view_id=" + view_id);
        } else {
            alert("No view ID specified.");
        }
    }

    //================ Get PO wise popup detals
    $(document).on('click', '.view_po_btn', function() {
        var invoice_no = $(this).data('invoice');
        var discount_id = $(this).data('id');
        $('#po_modal_content').html('');
        $('#po_loader').show();

        $('#commonPoModal').modal('show');

        $.ajax({
            url: 'Get_invoicewise_po_details_ajax.php',
            type: 'POST',
            data: {
                action: "get_invoice_popup_ViewPage_details",
                invoice_no: invoice_no,
                discount_id: discount_id
            },
            success: function(response) {
                $('#po_loader').hide();
                $('#po_modal_content').html(response);
            },
            error: function() {
                $('#po_loader').hide();
                $('#po_modal_content').html('<p class="text-danger">Error fetching data.</p>');
            }
        });
    });
</script>