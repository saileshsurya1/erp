<?php
$req_id = $_GET['id'];
// $gstqr = mysqli_query($con, "SELECT `id` FROM `fin_all_pay_request`  WHERE `pay_request_id`='$req_id'");
// $fthgst = mysqli_fetch_object($gstqr);
$msgqr = mysqli_query($con, "SELECT x.*,y.fullname FROM `fin_all_payment_finapprv` x, `mstr_emp` y WHERE x.`apprv_by`=y.`id` AND x.`payreq_id`='$req_id'");
$msgqr1 = mysqli_query($con, "SELECT x.`id`,x.`payreq_id`,x.`bank_id`,y.`nickname`,y.`accnum`,z.* FROM `fin_all_payment_finapprv` x, `fin_bank` y,`fin_bankname` z WHERE x.`bank_id`=y.`id` AND z.`id`=y.`nickname` AND x.`payreq_id`='" . $req_id . "'");
$sqlquerydtls = mysqli_query($con, "SELECT x.id AS payment_id,x.payreq_id,x.bank_id,x.apprv_msg,x.created_on,y.fullname,b.nickname,b.accnum,bn.bankname FROM fin_all_payment_finapprv x INNER JOIN mstr_emp y ON x.apprv_by = y.id LEFT JOIN fin_bank b ON x.bank_id = b.id LEFT JOIN fin_bankname bn ON bn.id = b.nickname WHERE x.payreq_id = '".$req_id."'");
$getbank = mysqli_fetch_object($sqlquerydtls);
if (mysqli_num_rows($sqlquerydtls) > 0) { ?>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="panel panel-default">
            <div class="panel-heading bg-dark">
                <h5 class="fw-bolder m-0">Bank Approval Trail:</h5>
            </div>
            <!-- /.panel-heading -->

            <div class="panel-body">
                <div class="panel-group" id="accordion">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTWO"
                                    class="text-decoration-none"> <i
                                        class="fa-duotone fa-rectangle-list fa-beat"></i> Message / Instructions
                                    During Bank Approval
                                    :</a>
                            </h4>
                        </div>
                        <div id="collapseTWO" class="panel-collapse collapse in">
                            <div class="panel-body">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead class="bg-success">
                                                <th style="width: 73px;">Sl.NO</th>
                                                <th>Action By</th>
                                                <th>Bank Name</th>
                                                <th>Message/Instructions</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                            </thead>
                                            <tbody>
                                    <?php
                                    $i = 1;
                                    while ($getmsg = mysqli_fetch_object($msgqr)) {
                                        $approveTime = $getmsg->created_on;
                                        $con_datefomat = getdateformat($con); //D-M-Y
                                        $con_dt = date($con_datefomat, strtotime($approveTime));

                                        $newapproveTime = date('h:i A', strtotime($approveTime));
                                        $newdate = date('Y:m:d', strtotime($approveTime));

                                        /*if($getbank->accnm=="" || $getbank->accnm=="0"){
					                       $banknm = "NA";
					                   }else{
					                       $banknm = $getbank->accnm;
					                   }*/
                                        $banknm = $getbank->bankname;
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $getmsg->fullname; ?></td>
                                            <td><?php echo $banknm . " / " . $getbank->accnum; ?></td>
                                            <td><?php echo $getmsg->apprv_msg; ?></td>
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
                </div>
            </div>
        </div>
    </div>
<?php } ?>