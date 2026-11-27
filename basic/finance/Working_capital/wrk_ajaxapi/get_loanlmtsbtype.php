<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// print_r($_POST);
?>
<?php
if (isset($_POST['sanctn_id']) && isset($_POST['loan_sub_type'])) {
    $id = $_POST['sanctn_id'];
    $loan_sub_type = $_POST['loan_sub_type'];
    //echo $id; exit();
    $getln_typ = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$id' AND `loan_type`='$loan_sub_type'");

    while ($fthln_typ = mysqli_fetch_object($getln_typ)) {
        $loan_limit =  $fthln_typ->loan_limit;
        $loan_interest =  $fthln_typ->loan_interest;
        if ($fthln_typ->loan_type == "CC") {
            $fetchcclc = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`='$id'");
            $fchcclc = mysqli_fetch_object($fetchcclc);
            $sblmt_amt = $fchcclc->cc_lc_limit;
        }

        if ($fthln_typ->loan_type == "BG") {
            $fetchbglc = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`='$id'");
            $fchbglc = mysqli_fetch_object($fetchbglc);
            $sblmt_amt = $fchbglc->bg_lc_limit;
        }

        if ($fthln_typ->loan_type == "LC") {
            $sblmt_amt = '';
        }

        if ($fthln_typ->loan_type == "WCDL") {
            $fetchwcdllc = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`='$id'");
            $fchwcdllc = mysqli_fetch_object($fetchwcdllc);
            $sblmt_amt = $fchwcdllc->wcdl_lc_limit;
        }

        if ($fthln_typ->loan_type == "OD") {
            $sblmt_amt = '';
        }

        if ($fthln_typ->loan_type == "DLOD") {
            $sblmt_amt = '';
        }
    }

    if ($loan_sub_type !== '') {
?>
        <div class="col-lg-4">
            <div class="form-group">
                <label for="Limit Amount">Limit Amount</label>

                <input type="text" class="form-control" name="lmt_amt" id="lmt_amt" placeholder="Limit Amount" autocomplete="off" value="<?php if ($_POST['sanctn_id']) {
                                                                                                                                                echo $loan_limit;
                                                                                                                                            } ?>" readonly>
            </div>
        </div>
        <?php
        if ($loan_interest != '0.00') {
        ?>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for="Rate Of Interest">Rate Of Interest</label>

                    <input type="text" class="form-control" name="rtofintrst" id="rtofintrst" placeholder="Rate Of Interest" autocomplete="off" value="<?php if ($_POST['sanctn_id']) {
                                                                                                                                                            echo $loan_interest;
                                                                                                                                                        } ?>" readonly>
                </div>
            </div>
        <?php
        } else {
        ?>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for="Rate Of Interest">Rate Of Interest</label>
                    <input type="text" class="form-control" name="rtofintrst" id="rtofintrst" placeholder="Rate Of Interest" autocomplete="off" value="0.00" readonly>
                </div>
            </div>
        <?php
        }
        ?>

        <?php if ($sblmt_amt != '') { ?>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for="Sub Limit Amount">Sub Limit Amount</label>
                    <input type="text" class="form-control" name="sublmt_amt" id="sublmt_amt" placeholder="Sub Limit Amount" autocomplete="off" value="<?php if ($_POST['sanctn_id']) {
                                                                                                                                                            echo $sblmt_amt;
                                                                                                                                                        } ?>" readonly>
                </div>
            </div>
        <?php } ?>
    <?php
    } else {
        echo "";
    }
} else {
    //echo "string";
    if ($_POST['captl_loan_id'] !== '' && $_POST['hide_sanc_id'] !== '') {
        //echo "string";
        $getln_typ = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `id`='" . $_POST['captl_loan_id'] . "' AND `sanctnid`='" . $_POST['hide_sanc_id'] . "' ");

        $fthln_typ = mysqli_fetch_object($getln_typ);
    ?>
        <div class="col-lg-4">
            <div class="form-group">
                <label for="Limit Amount">Limit Amount</label>

                <input type="text" class="form-control" name="lmt_amt" id="lmt_amt" placeholder="Limit Amount" autocomplete="off" value="<?php echo $fthln_typ->lmt_amt; ?>" readonly>
            </div>
        </div>
        <?php
        if ($fthln_typ->rtofintrst != '') {
        ?>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for="Rate Of Interest">Rate Of Interest</label>

                    <input type="text" class="form-control" name="rtofintrst" id="rtofintrst" placeholder="Rate Of Interest" autocomplete="off" value="<?php echo $fthln_typ->rtofintrst; ?>" readonly>
                </div>
            </div>
        <?php
        }
        ?>

        <?php if ($fthln_typ->sublmt_amt != '') { ?>
            <div class="col-lg-4">
                <div class="form-group">
                    <label for="Sub Limit Amount">Sub Limit Amount</label>
                    <input type="text" class="form-control" name="sublmt_amt" id="sublmt_amt" placeholder="Sub Limit Amount" autocomplete="off" value="<?php echo $fthln_typ->sublmt_amt; ?>" readonly>
                </div>
            </div>
<?php
        }
    }
}
?>