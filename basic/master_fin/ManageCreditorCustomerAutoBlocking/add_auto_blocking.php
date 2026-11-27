<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../workflownotif.php');
require_once('../../new_header.php');
include('../../approvalmatrixfunction.php');
include_once('fetch_creditors.php');
$created_by      = $_SESSION['ERP_SESS_ID'];
$created_by_name = $_SESSION['ERP_SESS_FULLNAME'];
if (isset($_GET['id'])) {
    $id       = mysqli_real_escape_string($con, $_GET['id']);
    $sql      = mysqli_query($con, "SELECT head , no_of_days FROM fin_creditor_customer_auto_blocking WHERE id='$id'");
    $row_main = mysqli_fetch_object($sql);
}
$head_name = [
    1 => 'Supplier',
    2 => 'Vendor',
    3 => 'Transport',
    4 => 'Creditor',
    5 => 'Customer'
];
if (!empty($id)) {
    // update query
    $query = mysqli_query($con, "SELECT head FROM fin_creditor_customer_auto_blocking WHERE apv_status != 6 AND status != 0 AND id != '$id'");
    $title = "Update Auto Blocking Request :";
} else {
    // insert query
    $query = mysqli_query($con, "SELECT head FROM fin_creditor_customer_auto_blocking WHERE apv_status != 6 AND status != 0");
    $title = "Auto Blocking Request :";
}
$usedHeads = [];
while ($row = mysqli_fetch_object($query)) {
    if (!empty($row->head)) {
        $usedHeads[] = (int)$row->head;
    }
}
?>
<title><?php echo $title; ?> : Suryam Group</title>
<link rel="stylesheet" href="styles.css">
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php echo $title; ?>
                    <span class="float-right list_icon mt-1">
                        <a href="my_auto_blocking.php" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel-body p-1">
                    <form id="form_submit" class="p-3 mb-2" method="post" enctype="multipart/form-data">
                        <div class="card shadow-sm p-4">
                            <div class="row">

                                <!-- Head -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label for="head" class="form-label">Head <span class="text-danger">*</span></label>
                                    <select name="head" id="head" class="form-control select2">
                                        <option value="">Select Head</option>
                                        <?php foreach ($head_name as $hid => $hname):
                                            if (!empty($id)) {
                                                // edit mode
                                                if (in_array($hid, $usedHeads) && $hid != $row_main->head) continue;
                                            } else {
                                                // insert mode
                                                if (in_array($hid, $usedHeads)) continue;
                                            }
                                            $selected = ($hid == $row_main->head) ? "selected" : ""; ?>
                                            <option value="<?= $hid ?>" <?= $selected ?>><?= $hname ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-danger d-none" id="head_error"><span>Please Choose Head</span></small>
                                </div>

                                <!-- Time Set -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label for="time" class="form-label">Time Set (Days) <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ab_time" name="ab_time" placeholder="Enter number of days" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);" value="<?= !empty($id) ? $row_main->no_of_days : ''; ?>">
                                    <small class="text-danger d-none" id="ab_time_error"><span id="ab_time_msg">Please Enter Time Set in Days</span></small>
                                </div>

                                <!-- Msg -->
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <label for="time" class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="mymsg" id="mymsg" class="form-control" rows="1" placeholder="Enter Message"></textarea>
                                    <small class="text-danger d-none" id="mymsg_error"><span>Enter Message</span></small>
                                </div>

                                <!-- Submit -->
                                <div class="col-lg-3 col-md-6 mt-3">
                                    <button type="submit" class="btn btn-success w-100" id="submit">
                                        <?= isset($id) ? 'Update' : 'Submit'; ?>
                                    </button>
                                </div>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<script>
    $(document).ready(function() {
        var id = "<?= $id; ?>";
        // Validation for form submission
        $("#submit").click(function(e) {
            e.preventDefault();
            const head = $("#head").val();
            const time = $("#ab_time").val();
            const msg = $("#mymsg").val();

            // === Validation ===
            if (head === '') {
                $("#head_error").show().delay(6000).fadeOut();
                $('#head').next('.select2-container').find('.select2-selection')
                    .css("border", "1px solid #ec1313");
                setTimeout(() => {
                    $('#head').next('.select2-container').find('.select2-selection')
                        .css("border", "");
                }, 6000);
                return;
            }

            if (time === '') {
                $("#ab_time_error").show().delay(6000).fadeOut();
                $('#ab_time').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return;
            }

            if (msg === '') {
                $("#mymsg_error").show().delay(6000).fadeOut();

                $('#mymsg')
                    .css("border", "1px solid #ec1313")
                    .focus();

                setTimeout(() => {
                    $('#mymsg').css("border", "");
                }, 6000);

                return;
            }


            if (isNaN(time) || time <= 0) {
                $('#ab_time_msg').html('Please Enter Valid Number of Days');
                $("#ab_time_error").show().delay(6000).fadeOut();
                $('#ab_time').css("border", "1px solid #ec1313").focus().delay(6000).queue(function(next) {
                    $(this).css("border", "");
                    next();
                });
                return;
            }

            // === End Validation ===
            const confirmMessage = id ?
                'Are you sure you want to update this auto-blocking?' :
                'Are you sure you want to add this auto-blocking?';

            if (confirm(confirmMessage)) {
                $('#submit').prop('disabled', true);
                const formData = new FormData();
                const action = id ? 'update' : 'submit';
                formData.append('action', action);
                formData.append('head', head);
                formData.append('time', time);
                formData.append('msg', msg);
                formData.append('created_by', "<?= $created_by; ?>");
                formData.append('created_by_name', "<?= $created_by_name; ?>");
                formData.append('id', id);
                message = {
                    "success": ["Record Saved Successfully!", "#28a745"],
                    "update": ["Record Update Successfully!", "#007bff"]
                };
                fetch("<?= SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/submit_form.php", {
                        method: "POST",
                        body: formData,
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === "success") {
                            $('#submit').prop('disabled', true).removeClass('btn-success').addClass('bg-dark');
                            swal({
                                title: "Success!",
                                text: message[data.status][0],
                                type: "success",
                                confirmButtonColor: message[data.status][1]
                            }, function() {
                                window.location.replace("<?= SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/my_auto_blocking.php");
                            });
                        } else if (data.status === "update") {
                            $('#submit').prop('disabled', true).removeClass('btn-success').addClass('bg-dark');
                            swal({
                                title: "Success!",
                                text: message[data.status][0],
                                type: "success",
                                confirmButtonColor: message[data.status][1]
                            }, function() {
                                window.location.replace("<?= SITE_URL; ?>/basic/master_fin/ManageCreditorCustomerAutoBlocking/my_auto_blocking.php");
                            });
                        } else {
                            $('#submit').prop('disabled', false);
                            swal({
                                title: "Error!",
                                text: data.message || "Something went wrong!",
                                type: "error",
                                confirmButtonColor: "#dc3545"
                            });
                            console.error("Error Details:", data.error || "No additional error information provided.");
                        }
                    })
                    .catch(err => {
                        console.error("Fetch Error:", err);
                        swal({
                            title: "Error!",
                            text: "Failed to connect to the server.",
                            type: "error",
                            confirmButtonColor: "#dc3545"
                        });
                        $('#submit').prop('disabled', false);
                    });
            }
        });
    });
</script>