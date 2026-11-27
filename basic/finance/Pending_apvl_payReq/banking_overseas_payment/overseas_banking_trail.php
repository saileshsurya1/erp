<?php
$req_id = mysqli_real_escape_string($con, $_GET['id']);
$con_datefomat = getdateformat($con);

$sqlquerydtls = mysqli_query($con, "SELECT x.id AS approval_id, x.payreq_id, x.bankacc_id, x.acc_num, x.exchange_rate, x.req_amount, x.final_amount, x.attachment, x.remark, x.created_on, x.updated_by, y.fullname, b.accnm FROM fin_overseas_payment_approval x INNER JOIN mstr_emp y ON x.updated_by = y.id LEFT JOIN fin_bankaccount b ON x.bankacc_id = b.id WHERE x.payreq_id = '$req_id' ORDER BY x.id ASC");

if (mysqli_num_rows($sqlquerydtls) > 0) {
?>
    <div class="col-md-12">
        <div style="background:#ffffff; border:1px solid #ddd; overflow:hidden;">
            <div style="background:#343a40; color:#ffffff; padding:10px 15px;">
                <strong><i class="fa fa-history"></i>&nbsp; Overseas Payment Approval Trail</strong>
            </div>
            <div style="padding:15px; background:#ffffff;">
                <div class="panel-group" id="accordion">
                    <div class="panel panel-default">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>Approved By</th>
                                        <th>Account Name</th>
                                        <th>Account No.</th>
                                        <th>Exchange Rate</th>
                                        <th>Request Amount</th>
                                        <th>Final Amount</th>
                                        <th>Attachment</th>
                                        <th>Remark</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;

                                    while ($getmsg = mysqli_fetch_object($sqlquerydtls)) {

                                        $approveTime = $getmsg->created_on;
                                        $con_dt = date($con_datefomat, strtotime($approveTime));
                                        $newapproveTime = date('h:i A', strtotime($approveTime));

                                        $accnm = !empty($getmsg->accnm) ? $getmsg->accnm : 'NA';
                                        $accnum = !empty($getmsg->acc_num) ? $getmsg->acc_num : 'NA';
                                        $exchange_rate = (isset($getmsg->exchange_rate) && $getmsg->exchange_rate !== '')
                                            ? number_format((float)$getmsg->exchange_rate, 2, '.', '')
                                            : 'NA';

                                        $req_amount = (isset($getmsg->req_amount) && $getmsg->req_amount !== '')
                                            ? number_format((float)$getmsg->req_amount, 2, '.', '')
                                            : 'NA';

                                        $final_amount = (isset($getmsg->final_amount) && $getmsg->final_amount !== '')
                                            ? number_format((float)$getmsg->final_amount, 2, '.', '')
                                            : 'NA';

                                        $attachment = !empty($getmsg->attachment) ? basename($getmsg->attachment) : '';
                                        // //D:\xampp\htdocs\erp\basic\finance\Pending_apvl_payReq\banking_overseas_payment\overseas_banking_trail.php
                                        $attachmentPath = '../../../finance/Pending_apvl_payReq/banking_overseas_payment/overseas_approval_upload/' . $attachment;
                                        // $fullAttachmentPath = __DIR__ . '/../../../Pending_apvl_payReq/banking_overseas_payment/overseas_approval_upload/' . $attachment;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo htmlspecialchars($getmsg->fullname); ?></td>
                                            <td><?php echo htmlspecialchars($accnm); ?></td>
                                            <td><?php echo htmlspecialchars($accnum); ?></td>
                                            <td><?php echo htmlspecialchars($exchange_rate); ?></td>
                                            <td><?php echo htmlspecialchars($req_amount); ?></td>
                                            <td><?php echo htmlspecialchars($final_amount); ?></td>
                                            <td>
                                                <?php if (!empty($attachment)) { ?>
                                                    <a href="<?php echo htmlspecialchars($attachmentPath, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">
                                                        <i class="fa fa-paperclip"></i> View Attachment
                                                    </a>
                                                <?php } else { ?>
                                                    NA
                                                <?php } ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($getmsg->remark); ?></td>
                                            <td><?php echo htmlspecialchars($con_dt); ?></td>
                                            <td><?php echo htmlspecialchars($newapproveTime); ?></td>
                                        </tr>

                                    <?php
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- </div> -->
        </div>

    <?php } ?>