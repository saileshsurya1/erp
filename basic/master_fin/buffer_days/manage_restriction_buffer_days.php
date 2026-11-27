<?php
session_start();
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
?>

<?php
$session_id  = $_SESSION['ERP_SESS_ID'];
$created_on  = date("Y-m-d H:i:s");
$ip_address  = mysqli_real_escape_string($con, $_SERVER['REMOTE_ADDR']);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    mysqli_begin_transaction($con); // START TRANSACTION

    try {

        $counter        = 1;
        $get_count      = mysqli_query($con, "SELECT COUNT(*) as total FROM master_testrestriction_buffer_date");
        $row            = mysqli_fetch_assoc($get_count);
        $start_count    = $row['total'];
        $uniqueid       = "MASTFRQCY_" . ($start_count + $counter);

        $testrestriction_master = mysqli_query($con, "INSERT INTO master_testrestriction_buffer_date (unique_id, created_by, created_on, status) VALUES ('$uniqueid', '$session_id', '$created_on', '1')");

        if (!$testrestriction_master) {
            throw new Exception("Master Test Restriction Buffer Days main table insert failed: " . mysqli_error($con));
        }

        $buffer_days_id = mysqli_insert_id($con);

        $frequency_arr        = $_POST['frequency'];
        $buffer_days_arr      = $_POST['buffer_days'];

        for ($i = 0; $i < count($frequency_arr); $i++) {

            $frequency    = $frequency_arr[$i];
            $buffer_days  = $buffer_days_arr[$i];

            // echo $buffer_days; exit();

            if (!empty($frequency)) {

                $testrestriction_master_dtls = mysqli_query($con, "INSERT INTO master_testrestriction_buffer_date_dtls (buffer_date_id, frequency_name, buffer_days, created_by, created_on, ip_address, status) VALUES ('$buffer_days_id', '$frequency', '$buffer_days', '$session_id', '$created_on', '$ip_address', '1')");

                if (!$testrestriction_master_dtls) {
                    throw new Exception("Master Test Restriction Buffer Days history table insert failed: " . mysqli_error($con));
                }
            }
        }

        mysqli_commit($con);

        echo "<script>alert('Buffer Days Created Successfully'); window.location='restriction_buffer_days_list.php';</script>";
    } catch (Exception $e) {

        //  ANY ERROR → ROLLBACK
        mysqli_rollback($con);

        echo "Transaction Failed: " . $e->getMessage();
    }
}
?>

<title>Restriction Details Form</title>
<div id="page-wrapper" style="overflow-x: hidden;">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    Add Buffer Days
                    <span class="float-right list_icon mt-1">
                        <a href="restriction_buffer_days_list.php"><i class="fa-solid fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
            <form id="empForm" method="post" enctype="multipart/form-data" autocomplete="off">
                <div class="form-row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="point_table">
                                <thead class="bg-dark text-white">
                                    <tr>
                                        <th>Frequency Type<span class="required-star" style="color:red">*</span></th>
                                        <th>Buffer Days<span class="required-star" style="color:red">*</span></th>
                                        <th class="text-center">
                                            <button type="button" class="btn btn-primary btn-xs add_days">+</button>
                                        </th>
                                    </tr>
                                </thead>

                                <tbody id="days_tbody">
                                    <tr>
                                        <td>
                                            <select name="frequency[]" class="form-control frequency select2">
                                                <option value="">--Select Frequency--</option>
                                                <?php
                                                $freq_qry = mysqli_query($con, "SELECT id, mstr_type_value FROM master_type_dtls WHERE parent_id='101' AND status='1'");
                                                while ($freq = mysqli_fetch_object($freq_qry)) {
                                                    echo "<option value='{$freq->id}'>{$freq->mstr_type_value}</option>";
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="buffer_days[]" class="form-control buffer_days" value="">
                                        </td>

                                        <!--  Remove button in FIRST row also -->
                                        <td class="text-center"> <button type="button" class="btn btn-danger btn-xs remove_point">x</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <input type="submit" id="tsksbmt" class="btn btn-success mr-2" style="float: right;margin-top: 10px;" value="Submit">
                </div>
            </form>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>

<script>
    function updateFrequencyOptions() {
        let selectedValues = [];

        $('.frequency').each(function() {
            let val = $(this).val();
            if (val) {
                selectedValues.push(val);
            }
        });

        $('.frequency option').prop('disabled', false);

        $('.frequency').each(function() {
            let currentSelect = $(this);
            let currentValue = currentSelect.val();
            currentSelect.find('option').each(function() {
                let optionValue = $(this).val();
                if (optionValue && optionValue !== currentValue && selectedValues.includes(optionValue)) {
                    $(this).prop('disabled', true);
                }
            });
        });

        $('.frequency').trigger('change.select2');
    }

    $(document).on('change', '.frequency', function() {
        updateFrequencyOptions();
    });
</script>

<script>
    $(document).on('click', '.add_days', function() {
        var new_row = `
        <tr>
            <td>
                <select name="frequency[]" class="form-control frequency select2">
                    <option value="">--Select Frequency--</option>
                    <?php
                    $freq_qry = mysqli_query($con, "SELECT id, mstr_type_value FROM master_type_dtls WHERE parent_id='101' AND status='1'");
                    while ($freq = mysqli_fetch_object($freq_qry)) {
                        echo "<option value='{$freq->id}'>{$freq->mstr_type_value}</option>";
                    }
                    ?>
                </select>
            </td>

            <td>
                <input type="text" name="buffer_days[]" class="form-control buffer_days" value="">
            </td>

            <td class="text-center">
                <button type="button" class="btn btn-danger btn-xs remove_point">x</button>
            </td>
        </tr>`;

        $('#days_tbody').append(new_row);

        $('.select2').select2();

        updateFrequencyOptions();
    });

    $(document).on('click', '.remove_point', function() {
        if ($('#days_tbody tr').length == 1) {
            alert("At least one row is required!");
            return;
        }

        $(this).closest('tr').remove();
        updateFrequencyOptions();
    });
</script>