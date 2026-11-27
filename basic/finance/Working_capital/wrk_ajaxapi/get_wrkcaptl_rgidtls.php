<?php
require_once('../../../auth.php');
require_once('../../../config.php');
?>
<?php
if (isset($_GET['orgid'])) {
    $orgid = $_GET['orgid'];
} else {
    $orgid = '';
}

$tday = date('Y-m-d');
$session_id = $_SESSION['ERP_SESS_ID'];
$empId = array('43'); //sangram
$empId1 = array('584'); //prabodh
if ($_GET['typedata'] == 'active_data') {
    $result = mysqli_query($con, "SELECT x.id AS loan_sanc_ID, x.sanc_id, x.do_sanc, x.do_exp, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$orgid' AND x.`finaldd_status`='1' AND x.`do_exp` >= '$tday' ORDER BY y.`id` DESC");
}
if ($_GET['typedata'] == 'expire_data') {
    $result = mysqli_query($con, "SELECT x.id AS loan_sanc_ID, x.sanc_id, x.do_sanc, x.do_exp, y.* FROM `fin_loan_sanction` x, `fin_work_capital` y WHERE x.`org_id`= y.`org_id` AND x.`id`= y.`sanctnid` AND y.`org_id`='$orgid' AND x.`finaldd_status`='1' AND x.`do_exp` < '$tday' ORDER BY y.`id` DESC");
}
$i = 0;
if ($result->num_rows > 0) {

    while ($fetch = mysqli_fetch_object($result)) {
        // echo "<pre>";
        // print_r($fetch);
        // echo "</pre>";
        $i++;

?>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
                <?php
                $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                $fthorg = mysqli_fetch_object($getorg);
                echo $fthorg->organisation;
                ?>
            </td>
            <td><?php echo $fetch->loantype; ?></td>
            <td><?php echo $fetch->intitnfrom_typ; ?></td>
            <td><?php echo $fetch->bnkname; ?></td>
            <td><?php echo $fetch->sanc_id; ?></td>
            <td><?php echo $fetch->bnkaccno; ?></td>
            <td><?php echo $fetch->loansub_typ; ?></td>
            <td>
                <?php
                $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$fetch->loan_sanc_ID' AND  loan_type='" . $fetch->loansub_typ . "' ");
                $res_primary_limit = mysqli_fetch_object($primary_limit);
                echo $res_primary_limit->loan_limit;
                ?>
            </td>
            <td>
                <?php
                /****************utilized amount***********/
                $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "' ");
                $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                if ($get_bank_id->num_rows > 0) {
                    $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* 
                                    FROM `fin_payment_entry` AS P_Entry
                                    LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id`
                                    LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` 
                                    WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                    $curr_amt = 0;
                    $open_bal = $ftch_bank_id->accamount;

                    while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                        if ($res_running_bal->transac_type == "Credit") {
                            $curr_amt = $open_bal + $res_running_bal->transac_amt;
                            $open_bal = $curr_amt;
                        } else {
                            $curr_amt = $open_bal - $res_running_bal->transac_amt;
                            $open_bal = $curr_amt;
                        }
                    }

                    $utilized_limit = number_format(abs($curr_amt), 2);
                } else {
                    $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                }
                echo $utilized_limit;
                /*******************************************/
                ?>
            </td>
            <td>
                <?php
                /****************available amount***********/
                $available = 0;
                if ($get_bank_id->num_rows > 0) {
                    if ($curr_amt <= 0) {
                        $available = ($res_primary_limit->loan_limit) + $curr_amt;
                    }

                    if ($curr_amt > 0) {
                        $available = 0;
                    }
                }

                if ($available < 0) {
                    $available = 0;
                }

                echo number_format($available, 2);
                /*******************************************/
                ?>
            </td>
            <td><?php echo $fetch->rtofintrst; ?></td>
            <td>
                <?php
                $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                $ftch_crtby = mysqli_fetch_object($getcretby);
                echo $ftch_crtby->fullname;
                ?>
            </td>
            <td>
                <?php
                if ($_GET['typedata'] == 'active_data') {
                    echo "<b style='color:green;'>ACTIVE</b>";
                }
                if ($_GET['typedata'] == 'expire_data') {
                    echo "<b style='color:red;'>CLOSE</b>";
                }
                ?>
            </td>
            <td>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#id<?php echo $fetch->id; ?>">View</button>
                <!-- Modal -->
                <div class="modal fade" id="id<?php echo $fetch->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="exampleModalLongTitle" style="text-align: center;"><b>Registered Working Capital Details</b></h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <fieldset style="margin-left: 10px;">
                                    <legend>
                                        <h5><b style="color: #752c2c;">Bank/NBFC/Others Details:</b></h5>
                                    </legend>
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="orgname">Organisation Name</label>
                                                <select class="form-control" name="orgname" id="orgname" disabled="disabled">
                                                    <?php
                                                    $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$fetch->org_id'");
                                                    $fchorg = mysqli_fetch_object($gtorg);
                                                    echo "<option value='" . $fchorg->id . "'>" . $fchorg->organisation . "</option>";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="Loan Category">Loan Category</label>
                                                <select class="form-control" name="loancat" id="loancat" disabled>
                                                    <?php
                                                    echo "<option value='" . $fetch->loancat . "'>" . $fetch->loancat . "</option>";
                                                    ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="loanfrom">Loan Type</label>
                                                <select class="form-control" name="loantype" id="loantype" disabled>
                                                    <?php
                                                    echo "<option value='" . $fetch->loantype . "'>" . $fetch->loantype . "</option>";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="Sanction ID">Sanction ID</label>
                                                <select class="form-control" name="sanctnid" id="sanctnid" disabled="disabled">
                                                    <?php
                                                    $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$fetch->sanctnid'");
                                                    $ftch_sanc = mysqli_fetch_object($getsanc);
                                                    echo "<option value='" . $ftch_sanc->id . "'>" . $ftch_sanc->sanc_id . "</option>";
                                                    ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="Loan Sub Type">Loan Sub Type</label>
                                                <select class="form-control" name="loansub_typ" id="loansub_typ" disabled>
                                                    <?php
                                                    echo "<option value='" . $fetch->loansub_typ . "'>" . $fetch->loansub_typ . "</option>";
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="Limit Amount">Limit Amount</label>
                                                <input type="text" class="form-control" name="lmt_amt" id="lmt_amt" placeholder="Limit Amount" autocomplete="off" value="<?php echo $fetch->lmt_amt; ?>" readonly>
                                            </div>
                                        </div>
                                        <?php
                                        if ($fetch->rtofintrst != '') {
                                        ?>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Rate Of Interest">Rate Of Interest</label>

                                                    <input type="text" class="form-control" name="rtofintrst" id="rtofintrst" placeholder="Rate Of Interest" autocomplete="off" value="<?php echo $fetch->rtofintrst; ?>" readonly>"
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        if ($fetch->sublmt_amt != '') {
                                        ?>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Sub Limit Amount">Sub Limit Amount</label>
                                                    <input type="text" class="form-control" name="sublmt_amt" id="sublmt_amt" placeholder="Sub Limit Amount" autocomplete="off" value="<?php echo $fetch->sublmt_amt; ?>" readonly>
                                                </div>
                                            </div>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-3">
                                            <div class="form-group">
                                                <label for="Institution Type">Institution Type</label>
                                                <input type="text" class="form-control" name="intitnfrom" id="intitnfrom" value="<?php if (isset($_GET['id'])) {
                                                                                                                                        echo $fetch->intitnfrom_typ;
                                                                                                                                    } ?>" placeholder="Institution Type" autocomplete="off" readonly>
                                            </div>
                                        </div>
                                        <?php
                                        if ($fetch->intitnfrom_typ == 'Bank') {
                                        ?>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Account Number">Account Number</label>
                                                    <input type="text" class="form-control numbers" name="bnkaccno" id="bnkaccno" placeholder="Account Number" autocomplete="off" value="<?php echo $fetch->bnkaccno; ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Bank Name">Bank Name</label>
                                                    <input type="text" class="form-control" name="bnkname" id="bnkname" value="<?php echo $fetch->bnkname; ?>" placeholder="Bank Name" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Branch">Branch</label>
                                                    <input type="text" class="form-control" name="bnkbranchnm" id="bnkbranchnm" value="<?php echo $fetch->bnkbranchnm; ?>" placeholder="Branch Name" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="ifsc">IFSC Code</label>
                                                    <input type="text" class="form-control" name="ifsc" id="ifsc" placeholder="IFSC code of the branch" autocomplete="off" value="<?php echo $fetch->ifsc; ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Location">Location</label>
                                                    <input type="text" class="form-control mycharloc" name="bnkloc" id="bnkloc" placeholder="Location of the branch" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php echo $fetch->bnkloc; ?>" readonly>
                                                </div>
                                            </div>

                                        <?php
                                            //echo "string1";
                                        } else {
                                            //echo "string2";
                                        ?>

                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="Account Number">Account Number</label>
                                                    <input type="text" class="form-control numbers" name="nbfc_accnm" id="nbfc_accnm" placeholder="Account Number of The NBFC" autocomplete="off" value="<?php echo $fetch->bnkaccno; ?>" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="NBFC Name">NBFC Name</label>
                                                    <input type="text" class="form-control" name="nbfcnm" id="nbfcnm" value="<?php echo $fetch->bnkname; ?>" placeholder="NBFC Name" autocomplete="off" readonly>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="nbfcloc">Location</label>
                                                    <input type="text" class="form-control mycharloc" name="nbfcloc" id="nbfcloc" placeholder="Location of The NBFC" autocomplete="off" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php echo $fetch->bnkloc; ?>" readonly>
                                                </div>
                                            </div>
                                    </div>
                                <?php
                                        }
                                ?>
                                </fieldset>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal -->
            </td>
        </tr>
<?php
    }
} else {
    echo "<tr><td colspan='14'><center> No Record Found</center></td></tr>";
}
?>