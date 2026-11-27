<?php
require_once('../../../auth.php'); ?>
<?php require_once('../../../config.php'); ?>
<?php
if (isset($_REQUEST['docid']) && isset($_REQUEST['sectype']) && isset($_REQUEST['rowid']) && isset($_REQUEST['organisation'])) {
    $docid = $_REQUEST['docid'];
    $secrytpe = $_REQUEST['sectype'];
    $id = $_REQUEST['rowid'];
    $organisation = $_REQUEST['organisation'];
    if ($secrytpe == 'BG') {
        $sqs = mysqli_query($con, "SELECT * FROM `fin_bgapndtls` WHERE  `bg_id`='" . $docid . "'");
        $sqs1 = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE  `id`='" . $docid . "'");
        $detail = mysqli_fetch_object($sqs);
        $details = mysqli_fetch_object($sqs1);
        $bgdoc_no = $details->bgdoc_no;
        $bg_amnt = $details->bg_amnt;
        $bgexpr_dt = $details->bgexpr_dt;
        $bg_bnknm = $details->bg_bnknm;
    } elseif ($secrytpe == 'EMD') {
        $sqs = mysqli_query($con, "SELECT * FROM `fin_emdapndtls` WHERE  `emd_id`='" . $docid . "'");
        $sqs1 = mysqli_query($con, "SELECT * FROM `fin_emddtls` WHERE  `id`='" . $docid . "'");
        $detail = mysqli_fetch_object($sqs);
        $details = mysqli_fetch_object($sqs1);
        $bgdoc_no = "EMD_" . $details->id;
        $bg_amnt = $details->emd_amnt;
        $bgexpr_dt = '';
        $bg_bnknm = '';
    } elseif ($secrytpe == 'CPBG') {
        $sqs = mysqli_query($con, "SELECT * FROM `fin_cpbgapndtls` WHERE  `cpbg_id`='" . $docid . "'");
        $sqs1 = mysqli_query($con, "SELECT * FROM `fin_cpbgdtls` WHERE  `id`='" . $docid . "'");
        $detail = mysqli_fetch_object($sqs);
        $details = mysqli_fetch_object($sqs1);
        $bgdoc_no = "CPBG_" . $details->id;
        $bg_amnt = $details->cpbg_amnt;
        $bgexpr_dt = '';
        $bg_bnknm = '';
    } elseif ($secrytpe == 'SPBG') {
        $sqs = mysqli_query($con, "SELECT * FROM `fin_spbgapndtls` WHERE  `spbg_id`='" . $docid . "'");
        $sqs1 = mysqli_query($con, "SELECT * FROM `fin_spbgdtls` WHERE  `id`='" . $docid . "'");
        $detail = mysqli_fetch_object($sqs);
        $details = mysqli_fetch_object($sqs1);
        $bgdoc_no = "SPBG_" . $details->id;
        $bg_amnt = $details->spbg_amnt;
        $bgexpr_dt = '';
        $bg_bnknm = '';
    } elseif ($secrytpe == 'APS') {
        $sqs = mysqli_query($con, "SELECT * FROM `fin_apsapndtls` WHERE  `aps_id`='" . $docid . "'");
        $sqs1 = mysqli_query($con, "SELECT * FROM `fin_apsdtls` WHERE  `id`='" . $docid . "'");
        $detail = mysqli_fetch_object($sqs);
        $details = mysqli_fetch_object($sqs1);
        $bgdoc_no = "APS_" . $details->id;
        $bg_amnt = $details->aps_amnt;
        $bgexpr_dt = '';
        $bg_bnknm = '';
    }
?>
    <div class="col-lg-12">
        <div class="table-responsive">
            <table id="aptbl" width="100%" class="table table-bordered" border="1">
                <tr>
                    <th width="11%">Doc No</th>
                    <th width="11%">Amount</th>
                    <th width="5%">Used Amount</th>
                    <th width="8%">Expiry Date</th>
                    <th width="8%">Bank Name</th>
                </tr>
                <tr id="loadalldeatils<?php echo $id; ?>">
                    <td>
                        <div class="loadsub1">
                            <input type="text" readonly name="doc_no[]" id="amtfd_emd" class="form-control" value="<?php echo $bgdoc_no; ?>">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd" class="form-control detailsamt" value="<?php echo $bg_amnt; ?>">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="fdamt_usdg_bg[]" id="fdamt_usdg" class="form-control tolval" onblur="addsecurityUsda();" placeholder="Amount Used" autocomplete="off" onkeypress="return isNumber(event)">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="expirybd_date[]" id="expirybd_date" class="form-control" placeholder="Expiry Date" autocomplete="off" readonly value="<?php echo $bgexpr_dt; ?>">
                        </div>
                    </td>
                    <td>
                        <div>
                            <input type="text" name="bank_name[]" id="bank_name" class="form-control" placeholder="Bank Name" autocomplete="off" readonly value="<?php echo $bg_bnknm; ?>">
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
<?php } ?>