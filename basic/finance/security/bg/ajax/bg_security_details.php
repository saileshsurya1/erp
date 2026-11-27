<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');

$securityType = isset($_GET['secrytpe']) ? trim($_GET['secrytpe']) : '';
$rowId        = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$organisation = isset($_GET['organisation']) ? mysqli_real_escape_string($con, trim($_GET['organisation'])) : '';

if (!in_array($securityType, array('FD', 'Others'), true)) {
    http_response_code(400);
    exit('Invalid security type.');
}

$selectId = 'doc_no_' . $rowId;
$details  = array();

if ($securityType === 'FD') {
    $today = date('Y-m-d');
    $sql   = "SELECT * FROM `fin_fddtls` WHERE `fdexpr_date` > '$today' AND `status` = '1' AND `orgnist` = '$organisation' AND `remaingfd_amt` > 0 AND `is_renew` != '1' ORDER BY `id` DESC";
    $result = mysqli_query($con, $sql) or die(mysqli_error($con));

    while ($record = mysqli_fetch_assoc($result)) {
        $details[] = $record;
    }
}
?>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="table-responsive">

        <?php if ($securityType === 'FD') { ?>

            <table id="aptbl_<?php echo $rowId; ?>" style="min-width: 1100px; table-layout: fixed;" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="5%">Used Amount</th>
                    <th width="8%">Remaining Amt</th>
                    <th width="8%">Expiry Date</th>
                    <th width="8%">Bank Name</th>
                    <th width="8%">Bank IFSC</th>
                    <th width="9%">Status</th>
                    <th width="8%">Attach</th>
                </tr>

                <tr id="loadalldeatils<?php echo $rowId; ?>">
                    <td>
                        <select name="doc_no[]" id="<?php echo htmlspecialchars($selectId); ?>" class="form-control select2" required onchange="docnochange_bg(this.value, 'FD', <?php echo (int)$rowId; ?>, <?php echo htmlspecialchars(json_encode((string)$organisation), ENT_QUOTES, 'UTF-8'); ?>)">
                            <option value="">---Select---</option>
                            <?php foreach ($details as $record) { ?>
                                <option value="<?php echo (int)$record['id']; ?>"><?php echo htmlspecialchars($record['fd_no']); ?></option>
                            <?php } ?>
                        </select>
                    </td>
                    <td>
                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd_<?php echo $rowId; ?>" class="form-control detailsamt" required placeholder="Amount">
                    </td>
                    <td>
                        <input type="text" name="fdamt_usdg[]" id="fdamt_usdg_<?php echo $rowId; ?>" class="form-control tolval" onkeyup="addUsda();" placeholder="Amount Used" autocomplete="off" required onkeypress="return isNumber(event)">
                    </td>
                    <td>
                        <input type="text" name="ramtfd_emd[]" id="ramtfd_emd_<?php echo $rowId; ?>" class="form-control" placeholder="Remaining Amount" autocomplete="off" readonly>
                    </td>
                    <td>
                        <input type="text" name="expirybd_date[]" id="expirybd_date_<?php echo $rowId; ?>" class="form-control" placeholder="Expiry Date" autocomplete="off" required>
                    </td>
                    <td>
                        <input type="text" name="bank_name[]" id="bank_name_<?php echo $rowId; ?>" class="form-control" placeholder="Bank Name" autocomplete="off" required>
                    </td>
                    <td>
                        <input type="text" name="bank_ifsc[]" id="bank_ifsc_<?php echo $rowId; ?>" class="form-control" placeholder="Bank IFSC" autocomplete="off" required>
                    </td>
                    <td>
                        <input type="text" name="status[]" id="status_<?php echo $rowId; ?>" class="form-control" placeholder="Status" autocomplete="off" required>
                    </td>
                    <td>
                        <input type="file" name="attach_file[]" id="attach_file_<?php echo $rowId; ?>" class="form-control" placeholder="Attach File" autocomplete="off" required>
                    </td>
                </tr>
            </table>

        <?php } else { ?>

            <table id="aptbl_<?php echo $rowId; ?>" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="8%">Attach</th>
                </tr>

                <tr id="loadalldeatils<?php echo $rowId; ?>">
                    <td>
                        <input type="text" name="doc_no[]" id="<?php echo htmlspecialchars($selectId); ?>" class="form-control detailsamt" required placeholder="Document Number">
                    </td>
                    <td>
                        <input type="text" name="fdamt_usdg[]" id="fdamt_usdg_<?php echo $rowId; ?>" class="form-control tolval" onkeyup="addUsda();" required placeholder="Actual Amount" onkeypress="return isNumber(event)" autocomplete="off">
                    </td>
                    <td>
                        <input type="file" name="attach_file[]" id="attach_file_<?php echo $rowId; ?>" class="form-control" autocomplete="off">
                    </td>
                </tr>
            </table>

        <?php } ?>

    </div>
</div>

<?php if ($securityType === 'FD') { ?>
    <script>
        (function() {
            var selectId = <?php echo json_encode('#' . $selectId); ?>;

            if (jQuery.fn.select2 && !jQuery(selectId).hasClass('select2-hidden-accessible')) {
                jQuery(selectId).select2({
                    width: '100%'
                });
            }
        })();
    </script>
<?php } ?>