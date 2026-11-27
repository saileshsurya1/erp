<?php
   require_once('../../auth.php');
   require_once('../../config.php'); 
   include('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   date_default_timezone_set("Asia/Kolkata");
   require_once '../../new_header.php';
?>

<title><?php echo "ADD Buffer Days"; ?></title>

<!-- Load SweetAlert2 ONCE only -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style type="text/css">
  #page-wrapper { overflow: hidden; }
  .error        { border: 2px solid red; }
  .size_td      { width: 10% !important; }
  .size_table   { width: 50% !important; }
</style>

<?php
if (isset($_POST['adtsbmt'])) {

    $buffer_days = mysqli_real_escape_string($con, $_POST['buffer_days']);
    $created_by  = $_SESSION['ERP_SESS_ID'];
    $created_on  = date('Y-m-d H:i:s');

    // Server-side validation
    if ($buffer_days === '' || !is_numeric($buffer_days) || (int)$buffer_days < 0) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Invalid Input',
                    text: 'Please enter a valid positive number for Buffer Days.',
                    icon: 'warning',
                    confirmButtonColor: '#3085d6'
                }).then(function() {
                    window.history.back();
                });
            });
        </script>";
    } else {

        // Check for duplicate
        $splyqr = mysqli_query($con, "SELECT buffer_days FROM main_replies_bufferday ORDER BY id DESC LIMIT 1");
        $fthst  = mysqli_fetch_object($splyqr);

        if ($fthst && $fthst->buffer_days == $buffer_days) {

            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Warning',
                        html: 'Buffer <strong>" . (int)$buffer_days . "</strong> days is the same as the latest entry.',
                        icon: 'warning',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#3085d6'
                    }).then(function() {
                        window.history.back();
                    });
                });
            </script>";

        } else {

            $sql = mysqli_query($con, "INSERT INTO `main_replies_bufferday` (`buffer_days`, `created_by`, `created_on`) VALUES ('$buffer_days', '$created_by', '$created_on')");

            if ($sql) {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'CMC Complaint Replies Buffer Days',
                            text: 'Successfully created!',
                            icon: 'success',
                            confirmButtonColor: '#449d44'
                        }).then(function() {
                            window.location.replace('cmc_comp_buffer_days.php');
                        });
                    });
                </script>";
            } else {
                error_log("Buffer days insert failed: " . mysqli_error($con));
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Error',
                            text: 'Error creating record. Please try again.',
                            icon: 'error',
                            confirmButtonColor: '#d33'
                        }).then(function() {
                            window.history.back();
                        });
                    });
                </script>";
            }
        }
    }
}
?>

<script>
$(document).ready(function () {
    $("#adtsbmt").click(function (e) {
        var buffer_days = $.trim($("#buffer_days").val());

        if (buffer_days === '') {
            showValidationAlert("#buffer_days", "Missing Buffer Days", "Please enter the Buffer Days.");
            return false;
        }

        if (parseInt(buffer_days) < 0 || isNaN(parseInt(buffer_days))) {
            showValidationAlert("#buffer_days", "Invalid Buffer Days", "Buffer Days must be a positive number.");
            return false;
        }

        return true;
    });
});

function showValidationAlert(selector, title, message) {
    $(selector).css("border", "2px solid #ec1313");
    Swal.fire({
        icon: 'warning',
        title: title,
        text: message,
        confirmButtonColor: '#3085d6'
    }).then(function() {
        $(selector).focus();
    });
}
</script>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Add CMC Complaint Reply Buffer Days</h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="row">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="buffer_days">Buffer Days</label>
                                            <input type="number" id="buffer_days" name="buffer_days" class="form-control" min="0" placeholder="Enter Buffer Days" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12" style="margin-top:25px;">
                                        <input type="submit" name="adtsbmt" value="SUBMIT" id="adtsbmt" class="btn btn-success">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="panel-body p-0" id="resultDetails">
                                    <div class="tab-content">
                                        <div class="tab-pane fade active in" id="tab-info-1">
                                            <div class="table-responsive">
                                                <table class="table table-bordered w-100" id="listing_tab">
                                                    <thead class="bg-dark">
                                                        <tr>
                                                            <th style="width:73px;">Sl. No</th>
                                                            <th>Buffer Days</th>
                                                            <th>Created By</th>
                                                            <th>Created On</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                        $resqry    = "SELECT * FROM main_replies_bufferday ORDER BY id DESC";
                                                        $resultapp = mysqli_query($con, $resqry);

                                                        if (mysqli_num_rows($resultapp) == 0) {
                                                            echo '<tr><td colspan="4" class="text-center">No record found</td></tr>';
                                                        } else {
                                                            $i = 1;
                                                            while ($fetch = mysqli_fetch_object($resultapp)) {
                                                                $emp_id   = intval($fetch->created_by);
                                                                $empqry   = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$emp_id' AND status = '1'");
                                                                $empfetch = mysqli_fetch_object($empqry);
                                                                $fullname = $empfetch ? $empfetch->fullname : 'Unknown';
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo htmlspecialchars($fetch->buffer_days); ?></td>
                                                            <td><?php echo htmlspecialchars($fullname); ?></td>
                                                            <td><?php echo date('d-m-Y H:i:s', strtotime($fetch->created_on)); ?></td>
                                                        </tr>
                                                    <?php
                                                                $i++;
                                                            }
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div id="rows_count"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>