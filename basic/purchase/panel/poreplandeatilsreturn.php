<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
$history = "-1";
?>
<?php
error_reporting(0);
$ide = $_POST['poid'];
$replan_id = $_POST['replan_id'];
function AmountInWords($amount, $currency_id)
{
    $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
    // Check if there is any number after decimal
    $amt_hundred = null;
    $count_length = strlen($num);
    $x = 0;
    $string = array();
    $change_words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );
    $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($x < $count_length) {
        $get_divider = ($x == 2) ? 10 : 100;
        $amount = floor($num % $get_divider);
        $num = floor($num / $get_divider);
        $x += $get_divider == 10 ? 1 : 2;
        if ($amount) {
            $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
            $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
            $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' 
          ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' 
          ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
        } else $string[] = null;
    }
    $implode_to_Rupees = implode('', array_reverse($string));
    $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
      " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
    return ($implode_to_Rupees ? $currency_id . '' . $implode_to_Rupees : '') . $get_paise;
}
?>
    <table class="table table-bordered table-hover table-responsive" style="" id="pobinddetails">
        <?php
        $vw = mysqli_query($con, "SELECT x.*,y.`organisation`,z.`suplr_pincode` FROM `prj_po_order` x, `prj_organisation` y,`prj_supplier` z WHERE x.`id`=$ide AND x.`supl_name`=z.`id` AND x.`org_id` = y.`id` AND x.`status`='1'");
        $fetchp = mysqli_fetch_object($vw);
        if ($fetchp->currency == 'INR') {
            $currencycode = 'Rs.';
            $currency1 = 'Rupees ';
            $currency = '';
        }
        if ($fetchp->currency == 'USD') {
            $currencycode = '$';
            $currency1 = 'US Dollar ';
            $currency = '(USD)';
        }
        if ($fetchp->currency == 'GBP') {
            $currencycode = '&pound;';
            $currency1 = 'Pound Sterling ';
            $currency = '(GBP)';
        }
        if ($fetchp->currency == 'CNY') {
            $currencycode = '&yen;';
            $currency1 = 'Chinese Yuan ';
            $currency = '(CNY)';
        }
        if ($fetchp->currency == 'EURO') {
            $currencycode = '&euro;';
            $currency1 = 'Euro ';
            $currency = '(EURO)';
        }
        if ($fetchp->currency == NULL) {
            $currencycode = 'Rs.';
            $currency1 = 'Rupees ';
            $currency = '';
        }
        ?>
        <tbody>
            <tr>
                <td colspan="10">
                    <center style="font-size: 25px;font-weight: 600;"><strong><b><?php echo strtoupper($fetchp->organisation); ?></b></strong></center>
                </td>
            </tr>
            <tr>
                <td colspan="5"><b>
                        PO No: </b><?php echo $fetchp->po_no; ?> <?php if ($fetchp->ptrm_type == 'ASSETS') { ?>&nbsp;&nbsp; PO Type : </b><?php echo $fetchp->ptrm_type;
                                                                                                                                        } ?>
                </td>
                <td colspan="5"><b>Date: </b><?php echo date('d-m-Y', strtotime($fetchp->created_on)) ?></td>
            </tr>
            <tr>
                <td colspan="10"><b>REF: </b><?php echo $fetchp->rfrnce; ?></td>
            </tr>
            <tr>
                <?php $nw_qry = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`=" . $fetchp->supl_name);

                $new_ftch = mysqli_fetch_object($nw_qry); ?>
                <td colspan="10"><b>Supplier Name: </b><?php echo $new_ftch->supplier_name; ?></td>
            </tr>
            <tr>
                <td colspan="10">
                    <b>Address: </b><?php echo $fetchp->supl_address; ?><br>
                    <b>GST No: </b><?php echo $fetchp->supl_gst; ?><br>
                    <b>Pin: </b><?php echo $fetchp->suplr_pincode; ?>
                </td>
            </tr>
            <tr>
                <td colspan="5"><b>Supplier Point of Contact: </b><?php echo $new_ftch->contact_person; ?><br>
                    <b>Email: </b><?php echo $new_ftch->supplier_mail; ?>
                </td>
                <td colspan="5"><b>Contact No.: </b><?php echo $new_ftch->supplier_contact; ?><br>
                    <b>Alt. Contact No.: </b><?php echo $new_ftch->supplier_altno; ?>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <b> Billing Details: </b>
                    <p>
                        <?php
                        $id = $_POST['poid'];
                        $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname`,c.`organisation` FROM `pur_address` x,`prj_state` z,`prj_district` a,`prj_po_order` b,`prj_organisation` c WHERE x.`id`= b.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id`  AND b.`id`='$id'");
                        $adftch = mysqli_fetch_object($adqry);
                        echo $adftch->organisation; ?><br>
                        State :<?php echo $adftch->sname; ?> <br>
                        District : <?php echo $adftch->distname; ?><br>
                        <?php echo $adftch->addrs_1; ?><br>
                        <?php echo $adftch->addrs_2; ?><br>
                        <?php echo $adftch->addrs_3; ?><br>
                        <?php echo $adftch->pin_code; ?><br>
                        <b>GST No. : </b><?php echo $adftch->gst_no; ?>
                    </p>
                </td>
                <td colspan="5">
                    <b>Shipping Details:</b>
                    <p style="margin-top: 10px;">
                        <?php $id = $_POST['poid'];
                        $nw_org = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`=" . $fetchp->ship_org_id);
                        $nw_org_ft = mysqli_fetch_object($nw_org);
                        $orgqry = mysqli_query($con, "SELECT y.* FROM `prj_state` y WHERE  y.`id`=" . $fetchp->ship_addrss_id);
                        $orgfch = mysqli_fetch_object($orgqry);
                        echo $nw_org_ft->organisation; ?><br>
                        State :<?php echo $orgfch->sname; ?>,
                        <?php $dstqry = mysqli_query($con, "SELECT y.* FROM `prj_district` y WHERE  y.`id`=" . $fetchp->dist_id);
                        $dstfch = mysqli_fetch_object($dstqry); ?>
                        District :<?php echo $dstfch->distname; ?><br>
                        <?php $adsqry = mysqli_query($con, "SELECT y.* FROM `pur_address` y WHERE  y.`id`=" . $fetchp->address);
                        $adsfch = mysqli_fetch_object($adsqry);
                        echo $adsfch->addrs_1;  ?><br><?php echo $adsfch->addrs_2; ?>,<?php echo $adsfch->addrs_3; ?>,<?php echo $adsfch->pin_code; ?>
                        <br>
                        <b>GST No.</b><?php echo $adsfch->gst_no; ?><br>
                        <?php $snqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $fetchp->rspn_prsn_id);
                        $ftprsn_id = mysqli_fetch_object($snqry); ?>
                        <b>Responsible Person : </b><?php echo $ftprsn_id->fullname; ?><br>
                        <b>Contact No. : </b><?php echo $fetchp->rspnbl_cntct_no; ?>, <?php echo $fetchp->rspnbl_cntct_altrnt; ?>
                    </p>
                </td>
            </tr>
            <tr>
                <td>
                    <center><b>Sl. No</b></center>
                </td>
                <td>
                    <center><b>Description</b></center>
                </td>
                <td>
                    <center><b>HSN</b></center>
                </td>
                <td>
                    <center><b>Qty</b></center>
                </td>
                <td>
                    <center><b>UOM</b></center>
                </td>
                <td>
                    <center><b>Rate</b></center>
                </td>
                <td>
                    <center><b>Amount</b></center>
                </td>
                <td>
                    <center><b>GST</b></center>
                </td>
                <td>
                    <center><b>Total Amount</b></center>
                </td>
            </tr>
            <?php
            $i = 1;
            $unq_id = $fetchp->unique_id;
            $ftch_mat = mysqli_query($con, "SELECT y.*,z.`material_name`,y.`matid` FROM `prj_quotation_material` y, `prj_material` z WHERE y.`unique_id` = $unq_id AND y.`matid` = z.`id` AND y.`status`='1' ");
            while ($fetchmat = mysqli_fetch_object($ftch_mat)) {
            ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $fetchmat->material_name; ?><br><?php echo $fetchmat->description; ?></td>
                    <td><?php echo $fetchmat->hsn_code; ?></td>
                    <td><?php echo $fetchmat->qty; ?></td>
                    <td><?php echo $fetchmat->uom; ?></td>
                    <td><?php echo $currencycode . ' ' . $fetchmat->rate . ' ' . $currency; ?></td>
                    <td style="text-align: right;"><?php echo $currencycode . ' ' . $fetchmat->amount . ' ' . $currency; ?></td>
                    <td><?php echo $fetchmat->gst_rate; ?></td>
                    <td><?php echo $currencycode . ' ' . round($fetchmat->total_amount, 2) . ' ' . $currency; ?></td>
                </tr>
            <?php $i++;
            } ?>
            <tr>
                <td colspan="5"><b>TCS Charges@<?php echo $fetchp->tcs_rate; ?></b></td>
                <td></td>
                <?php $result = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype` WHERE `status`='1' AND `id` = " . $fetchp->tcs_type);
                $fetch = mysqli_fetch_object($result);
                ?>
                <td><?php echo $fetch->subtypenm; ?></td>
                <td></td>
                <td><?php echo $currencycode . ' ' . $fetchp->tcs_total . ' ' . $currency; ?></td>
            </tr>
            <tr>
                <td colspan="5"><b>Transportation Charges</b></td>
                <td><?php echo $currencycode . ' ' . $fetchp->transport_rate . ' ' . $currency; ?></td>
                <td><?php echo $currencycode . ' ' . $fetchp->transport_amount . ' ' . $currency; ?></td>
                <td><?php echo $fetchp->transport_gst_rate . ' %'; ?></td>
                <td><?php echo $currencycode . ' ' . $fetchp->transport_total . ' ' . $currency; ?></td>
            </tr>
            <tr>
                <td colspan="5"><b>Inspection Charges</b></td>
                <td><?php echo $currencycode . ' ' . $fetchp->inspection_rate . ' ' . $currency; ?></td>
                <td><?php echo $currencycode . ' ' . $fetchp->inspection_amount . ' ' . $currency; ?></td>
                <td><?php echo $fetchp->inspection_gst_rate . ' %'; ?></td>
                <td><?php echo $currencycode . ' ' . $fetchp->inspection_total . ' ' . $currency; ?></td>
            </tr>
            <tr>
                <td colspan="5"><b>Warranty: </b><?php echo $fetchp->warranty . ' Years'; ?></td>
                <td colspan="3"><b>Subtotal</b></td>
                <td><?php echo $currencycode . ' ' . $fetchp->total_sum_all . ' ' . $currency; ?></td>
            </tr>
            <tr>
                <td colspan="10">
                    <b>
                        Payment Terms:
                    </b>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <?php
                    $ftch_term = mysqli_query($con, "SELECT lc FROM  `pur_po_terms`  WHERE `unique_id` = " . $fetchp->unique_id);
                    $fetcht = mysqli_fetch_object($ftch_term);
                    $reftch_term = mysqli_query($con, "SELECT * FROM  `po_replan_amount`  WHERE `id` = " . $replan_id);
                    $refetcht = mysqli_fetch_object($reftch_term); ?>
                    <b>Lc: </b><?php echo $fetcht->lc; ?>
                </td>
                <td colspan="4">
                    <b>LC Amount: </b><?php echo $currencycode . ' ' . $refetcht->lc_amnt . ' ' . $currency; ?>
                </td>
                <td colspan="3">
                    <b>LC Days: </b><?php echo $refetcht->lc_days; ?>
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    <b>Cheque Amount: </b><?php echo $currencycode . ' ' . $refetcht->chque_amnt . ' ' . $currency; ?>
                </td>
                <td colspan="5">
                    <b>Cheque Days: </b><?php echo $refetcht->chque_days; ?>
                </td>
            </tr>
            <tr>
                <td colspan="5">
                    <b>Credit Amount: </b><?php echo $currencycode . ' ' . $refetcht->crdt_amnt . ' ' . $currency; ?>
                </td>
                <td colspan="5">
                    <b>Credit Days: </b><?php echo $refetcht->crdt_days; ?>
                </td>
            </tr>
            <tr>
                <td colspan="3">
                    <b>Advance Amount: </b><?php echo $currencycode . ' ' . $refetcht->advnc_amt . ' ' . $currency; ?>
                </td>
                <td colspan="3">
                    <b>Interim Amount: </b><?php echo $currencycode . ' ' . $refetcht->intrm_amt . ' ' . $currency; ?>
                </td>
                <td colspan="4">
                    <b>Final Amount: </b><?php echo $currencycode . ' ' . $refetcht->final_amt . ' ' . $currency; ?>
                </td>
            </tr>
            <tr>
                <td colspan="10"><b>Other Terms: </b><?php echo $fetchp->other_terms ?></td>
            </tr>
            <tr>
                <td colspan="10"><b>Expected Delivery Date: </b><?php echo date('d-m-Y', strtotime($fetchp->delivery_schedule)); ?></td>
            </tr>
            <tr>
                <td colspan="6"><b>Amount In Words: </b><span class="word_amnt" id="word_amnt"> </span><?php echo AmountInWords(round($fetchp->total_sum_all), $currency1); ?> Only</td>
                <td colspan="2"><b>Total Amount</b></td>
                <td><?php echo '<b>' . $currencycode . '</b> ' . round($fetchp->total_sum_all) . ' ' . $currency; ?></td>
            </tr>
        </tbody>
    </table>
    
    <div class="panel panel-default">
        <div class="panel-heading bg-dark">
            <h5 class="fw-bolder m-0">PO Replan Approver Action:</h5>
        </div>
        <div class="panel-body">
            <div class="panel-group" id="accordion">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" class="text-decoration-none"> <i class="fa-duotone fa-rectangle-list fa-beat"></i>&nbsp;&nbsp;&nbsp; Status Details :</a>
                        </h4>
                    </div>
                    <div id="collapseTwo" class="panel-collapse collapse in">
                        <div class="panel-body p-1">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered mb-0">
                                    <thead>
                                        <tr class="bg-success">
                                            <th style="width: 73px;">Sl.NO</th>
                                            <th>Status</th>
                                            <th>Action By</th>
                                            <th>Creation Date & Time</th>
                                            <th>Message</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query_action = mysqli_query($con, "SELECT * FROM po_replan_amount_history WHERE replan_id = '$replan_id' ORDER BY `id` DESC");
                                        $j = 1;
                                        while ($fatch = mysqli_fetch_object($query_action)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $j; ?></td>
                                                <td class="text-warning2 fw-bolder">
                                                    <?php
                                                    if ($fatch->stage_remark == NULL) {
                                                        if ($fatch->approval_status == 4) {
                                                            echo "Hold";
                                                        } else if ($fatch->approval_status == 0) {
                                                            echo "Initial";
                                                        } else if ($fatch->approval_status == 6) {
                                                            echo "Reject";
                                                        } else if ($fatch->approval_status == 3) {
                                                            echo "Recheck Request";
                                                        } else if ($fatch->approval_status == 2) {
                                                            echo "Approve";
                                                        } else if ($fatch->approval_status == 1) {
                                                            echo "Final Approval";
                                                        } else {
                                                            echo $fatch->massages;
                                                        }
                                                    } else {
                                                        echo $fatch->stage_remark;
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $empdetailsm = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id`='$fatch->raise_prsn'");
                                                    $empdtlsm = mysqli_fetch_object($empdetailsm);
                                                    echo $empdtlsm->fullname;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php $new_date_created_on = date('d-m-Y g:i A', strtotime($fatch->created_on));
                                                    echo $new_date_created_on ?>
                                                </td>
                                                <td><?php echo $fatch->message; ?></td>
                                                <td><?php echo $fatch->ip_address; ?></td>
                                            </tr>
                                        <?php $j++;
                                        } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>