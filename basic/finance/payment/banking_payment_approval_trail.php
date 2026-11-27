<?php
$req_id = $_GET['id'];
if (isset($_GET['rnt_id'])) {
    $adiCondition = "AND rent_id = '" . $_GET['rnt_id'] . "'";
} else {
    $adiCondition = '';
}

$check_rent_sql = mysqli_query($con, "SELECT rent_id FROM fin_all_payment_finapprv WHERE payreq_id = '$req_id' AND req_type = '1' $adiCondition LIMIT 1");
$check_rent = mysqli_fetch_object($check_rent_sql);

if (!$check_rent || empty($check_rent->rent_id)) {
    $sqlquerydtls = mysqli_query($con, "SELECT x.*, q.payreq_status, q.bank_payment_sts  FROM fin_all_payment_finapprv x  JOIN fin_all_pay_request q ON x.payreq_id = q.pay_request_id  WHERE x.req_type = '1' AND x.payreq_id = '$req_id'");
} else {
    $sqlquerydtls = mysqli_query($con, "SELECT x.*, q.rnt_bank_payment_sts AS bank_payment_sts  FROM fin_all_payment_finapprv x  JOIN fin_payment_request_rent_details q ON x.rent_id = q.id  WHERE x.req_type = '1' AND q.id = '$check_rent->rent_id' AND x.payreq_id = '$req_id'");
}
if (mysqli_num_rows($sqlquerydtls) > 0) { ?>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="SP34">
        <div class="panel panel-default">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Message/Instructions During Banking Approval:</h5>
            </div>
            <div class="panel-body" style="padding:4px !important">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr class="bg-primary">
                                    <th style="width: 73px;">Sl.NO</th>
                                    <th>Req Type</th>
                                    <th>Status</th>
                                    <th>Action By</th>
                                    <th>Bank Name</th>
                                    <th>Message/Instructions</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                while ($getbankdetail = mysqli_fetch_object($sqlquerydtls)) {

                                    $req_type = $getbankdetail->req_type . "_" . $getbankdetail->reqstfor;
                                    if ($getbankdetail->bank_payment_sts == '4' || $getbankdetail->bank_payment_sts == '5' || $getbankdetail->bank_payment_sts == '6') {
                                        $statusss = 'Reject';
                                    } else {
                                        $statusss = 'Approved';
                                    }
                                    $full_name = getDtls($con, 'fullname', 'mstr_emp', 'id', $getbankdetail->apprv_by);
                                    $approveTime = $getbankdetail->created_on;
                                    $con_datefomat = getdateformat($con);
                                    $con_dt = date($con_datefomat, strtotime($approveTime));
                                    $newapproveTime = date('h:i A', strtotime($approveTime));
                                    if ($getbankdetail->bank_id != '0') {
                                        $accnum = getDtls($con, 'accnum', 'fin_bank', 'id', $getbankdetail->bank_id);
                                        $bankid = getDtls($con, 'nickname', 'fin_bank', 'id', $getbankdetail->bank_id);
                                        $bankname = getDtls($con, 'bankname', 'fin_bankname', 'id', $bankid);
                                        $bankdetails = $bankname . " / " . $accnum;
                                    } else {
                                        $bankdetails = 'Not Available';
                                    }
                                    $apprv_msg = $getbankdetail->apprv_msg;
                                ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $req_type; ?></td>
                                        <td><?php echo $statusss; ?></td>
                                        <td><?php echo $full_name; ?></td>
                                        <td><?php echo $bankdetails; ?></td>
                                        <td><?php echo $apprv_msg; ?></td>
                                        <td><?php echo $con_dt; ?></td>
                                        <td><?php echo $newapproveTime; ?></td>
                                    </tr>
                                <?php $i++;
                                } ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>