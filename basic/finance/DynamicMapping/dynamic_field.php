<?php 
require_once('../../auth.php');
require_once('../../config.php');

$modeid = $_POST['modeid'];

$sql1 = mysqli_query($con, "SELECT * FROM `fin_dyanamic_payment_mode` WHERE id='$modeid' AND `status`='1'");

if (!$sql1) {
    echo "Error: " . mysqli_error($con);
    exit;
}

while ($result1 = mysqli_fetch_object($sql1)) {
    $output = '
        <tr id="payment_details_'.$result1->id.'">
        <td>
            <input type="hidden" name="payment_modes[]" value="'.$result1->id.'">
            <input type="text" class="form-control" value="'.$result1->mode_name.'" readonly>
        </td>
        <td>
            <input type="text" id="min_amount_'.$result1->id.'" name="min_amount[]" onblur="validateAmount('.$result1->id.')"  oninput="this.value = this.value.replace(/[^0-9.]/g, \'\').replace(/(\\..*)\\./g, \'$1\')"  class="form-control" placeholder="Enter Minimum Amount">
        </td>
        <td>
            <input type="text" id="max_amount_'.$result1->id.'" name="max_amount[]" onblur="validateAmount('.$result1->id.')"  oninput="this.value = this.value.replace(/[^0-9.]/g, \'\').replace(/(\\..*)\\./g, \'$1\')" class="form-control" placeholder="Enter Maximum Amount">
        </td>
        <td style="text-align: center;">
            <button class="remove-mode btn btn-sm" data-mode-id="'.$result1->id.'" data-mode-name="'.$result1->mode_name.'">
                <i class="fa fa-close" style="font-size:18px;color:red"></i>
            </button>
        </td>
    </tr><div class="col-md-12" id="errormapdivmode_'.$result1->id.'" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 10px;" id="errormapmsgmode_'.$result1->id.'"></strong>
                                        </div>';

    echo $output;
}

?>
<script>
function validateAmount(id) {
    let minAmount = document.getElementById('min_amount_' + id);
    let maxAmount = document.getElementById('max_amount_' + id);

    // Ensure only numbers and a single decimal point are allowed
    minAmount.value = minAmount.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');
    maxAmount.value = maxAmount.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');

    let minVal = parseFloat(minAmount.value);
    let maxVal = parseFloat(maxAmount.value);

    // Validate that max amount is greater than min amount
    if (!isNaN(minVal) && !isNaN(maxVal) && maxVal < minVal) {
        alert("Maximum amount must be greater than minimum amount!");
        minAmount.style.border = "1px solid #ec1313"; // Apply red border
        minAmount.value = '';
        maxAmount.style.border = "1px solid #ec1313"; // Apply red border
        maxAmount.value = '';
    }
    else{
        minAmount.style.border = ""; // Reset border if valid
        maxAmount.style.border = ""; // Reset border if valid
    }
}
</script>
