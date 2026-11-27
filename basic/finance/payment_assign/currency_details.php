<?php
include("../../config.php"); 

$currency_query = mysqli_query($con, "SELECT mstr_type_value
    FROM master_type_dtls
    WHERE parent_id = (SELECT id
        FROM master_type WHERE mstr_type = 'CURRENCY')");
if (!$currency_query) {
    die('Currency query failed: ' . mysqli_error($con));
}
?>

<!-- No col-md-12 here, just the content. The parent handles the width -->
<div style="padding-top: 15px; padding-left: 15px; padding-right: 15px;">
    <legend>                      
        <h6 style="color:#2bc59b; margin-top: 10px;">
            <strong>Other Currency Payment Details</strong>
        </h6>
    </legend>
    <table class="table table-bordered table-striped" style="width:50%; table-layout:fixed; margin-bottom: 0;">
        <thead>
            <tr>
                <th style="width:50%;">Currency</th>
                <th style="width:50%;">Exchange Rate</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <select name="other_currency" class="form-control" required>
                        <option value="">Select Currency</option>
                        <?php while ($currency = mysqli_fetch_assoc($currency_query)): ?>
                            <option value="<?= htmlspecialchars($currency['mstr_type_value']) ?>">
                                <?= htmlspecialchars($currency['mstr_type_value']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td>
                    <input type="number" step="0.0001" name="exchange_rate" id="exchange_rate" class="form-control" placeholder="Enter Exchange Rate" required>
                </td>
            </tr>
        </tbody>
    </table>
</div>