<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<?php
if(isset($_POST['key'])){
    $ReffNo = $_POST['key'];

    include "clsLoan.php";
    $objLoan = new clsLoan($con);
}?>

<div class="container-fluid">
    <div class="col-12 text-center">
        <h6 class="text-center" style="padding:5px; background-color:#d9534f; color:#fff">LOAN EMI SCHEDULE</h6>
    </div>

    <div>
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#home"> INSTITUTION DETAILS </a></li>
            <li><a data-toggle="tab" href="#tab1"> DEDUCTIONS </a></li>
            <li><a data-toggle="tab" href="#tab2"> EMI DETAILS </a></li>
            <li><a data-toggle="tab" href="#tab3"> LOAN SCHEDULE </a></li>
        </ul>

        <?php 
        $sql = "SELECT * FROM fin_loan_master WHERE reffno='$ReffNo'";
        $fetchdetails = mysqli_query($con, $sql);
        while($arrDatas = mysqli_fetch_object($fetchdetails)){
            $insttype = $arrDatas->inst_type;
            if($insttype == 'BANK'){
                $insttype = "BANK";

                $bankcode = $arrDatas->bankname;
                $bankdata = $objLoan->getBankName($bankcode);
                $bankname = $bankdata->bankname;

                $location = $arrDatas->banklocation;
                $ifsc = $arrDatas->bankifsc;

            }else{
                $insttype = "NBFC";

                $nbfccode = $arrDatas->nbfcname;
                $nbfcdata = $objLoan->getNBFCName($nbfccode);
                $bankname = $nbfcdata->nbfcname;

                $location = $arrDatas->nbfclocation;
                $ifsc = "NA";
            }

            $loanaccntno = $arrDatas->loan_accntno;
            $sanctiondate = $arrDatas->sancdate;

            $processingfee = $arrDatas->processfee;
            $insurancefee = $arrDatas->insrncamnt;
            $otheramount = $arrDatas->otheramnt;
            $totalamount = $arrDatas->totalamnt;

            $loanamnt = $arrDatas->loanamnt;
            $receivedamnt = $arrDatas->rcvamnt;
        }?>

        <div class="tab-content">
            <div id="home" class="tab-pane fade in active jumbotron" style="border:1px solid #0980e7; padding:10px;">
                <table class="table table-bordered table-condensed">
                    <tbody>
                        <tr style="background-color:#0980e7; color:#FFF">
                            <td class="text-center" colspan="8"> BANK / NBFC DETAILS </td>
                        </tr>
                        <tr class="text-center">
                            <td>Institution Type </td>
                            <td> <?php echo $insttype;?> </td>

                            <td>Institution Name </td>
                            <td> <?php echo $bankname;?> </td>

                            <td>Location </td>
                            <td> <?php echo $location;?> </td>

                            <td>IFSC </td>
                            <td> <?php echo $ifsc;?> </td>
                        </tr>

                        <tr class="text-center">
                            <td> Loan Account No. </td>
                            <td> <?php echo $loanaccntno;?> </td>

                            <td> Date Of Sanction </td>
                            <td> <?php echo $sanctiondate;?> </td>

                            <td> Sanction Amount </td>
                            <td> <?php echo $loanamnt;?> </td>

                            <td> Received Amount </td>
                            <td> <?php echo $receivedamnt;?> </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="tab1" class="tab-pane fade jumbotron" style="border:1px solid #0980e7; padding:10px;">
                <table class="table table-bordered table-condensed">
                    <tbody>
                        <tr style="background-color:#0980e7; color:#FFF">
                            <td class="text-center" colspan="8"> DEDUCTION DETAILS </td>
                        </tr>
                        <tr class="text-center">
                            <td> Processing Fee </td>
                            <td> Rs <?php echo $processingfee;?> </td>

                            <td> Insurance Fee </td>
                            <td> Rs <?php echo $insurancefee;?> </td>

                            <td> Other Fee </td>
                            <td> Rs <?php echo $otheramount;?> </td>

                            <td> Total Deduction </td>
                            <td> Rs <?php echo $totalamount;?> </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="tab2" class="tab-pane fade jumbotron" style="border:1px solid #0980e7; padding:10px;">
                <?php 
                $sql1 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$ReffNo'";
                $fetchemidetails = mysqli_query($con, $sql1);
                while($arrEMIDatas = mysqli_fetch_object($fetchemidetails)){
                    $tenure = $arrEMIDatas->tenure;
                    $emitype = $arrEMIDatas->emi_type;
                    $totemi = $arrEMIDatas->noofemi;
                    $intrstrate = $arrEMIDatas->intrst_rate;

                    $emiamount = $arrEMIDatas->emi_amount;
                    $totalinterest = $arrEMIDatas->total_interest;
                    $emiaccntno = $arrEMIDatas->emi_pay_accnt;
                    $emipaybank = $objLoan->getEMIPayBankName($emiaccntno);
                    $emipaymode = $arrEMIDatas->emi_paymode;
                    $emistartdate = $arrEMIDatas->emi_startdate;
                    $emienddate = $arrEMIDatas->emi_enddate;
                }?>
                <table class="table table-bordered table-condensed">
                    <tbody>
                        <tr style="background-color:#0980e7; color:#FFF">
                            <td class="text-center" colspan="8"> EMI DETAILS </td>
                        </tr>
                        <tr class="text-center">
                            <td> Tenure </td>
                            <td> <?php echo $tenure;?> Years </td>

                            <td> Mode </td>
                            <td> <?php echo ucfirst($emitype);?> </td>

                            <td> No. of EMI </td>
                            <td> <?php echo $totemi;?> - Installment </td>

                            <td> Rate of Interest </td>
                            <td> <?php echo $intrstrate;?> % </td>
                        </tr>
                        <tr class="text-center">
                            <td> EMI Amount </td>
                            <td> Rs <?php echo $emiamount;?> </td>

                            <td> Total Interest </td>
                            <td> Rs <?php echo $totalinterest;?> </td>

                            <td> EMI Payment Account </td>
                            <td> <?php echo $emipaybank;?> </td>

                            <td> Payment Mode </td>
                            <td> <?php echo $emipaymode;?> </td>
                        </tr>
                        <tr class="text-center">
                            <td> EMI Start Date </td>
                            <td> <?php echo $emistartdate;?> </td>

                            <td> EMI End Date </td>
                            <td> <?php echo $emienddate;?> </td>
                        </tr>
                    </tbody>
                </table>
            <?php
                $queryEmiEntries = mysqli_query($con, "SELECT * FROM fin_loan_emi_entry_details WHERE flmreffno='$ReffNo' ORDER BY id ASC");
                if($queryEmiEntries && mysqli_num_rows($queryEmiEntries) > 0){
                ?>
                <table class="table table-bordered table-striped table-condensed" style="margin-top: 15px;">
                    <thead>
                        <tr style="background-color:#0980e7; color:#FFF">
                            <th class="text-center" colspan="5"> EMI INSTALLMENT SCHEDULE </th>
                        </tr>
                        <tr style="background-color:#2e6da4; color:#fff;" class="text-center">
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-center">EMI Date</th>
                            <th class="text-center">Principle Amount</th>
                            <th class="text-center">EMI Interest Amount</th>
                            <th class="text-center">Total EMI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $emiIdx = 1;
                        $totSchedulePrinciple = 0;
                        $totScheduleInterest = 0;
                        $totScheduleTotalEmi = 0;
                        while($entryRow = mysqli_fetch_object($queryEmiEntries)){
                            $rPrinciple = (float)($entryRow->principlamount ?: ($entryRow->princple_amnt ?? 0));
                            $rInterest = (float)($entryRow->interstamount ?: ($entryRow->emi_interest ?? 0));
                            $rTotalEmi = (float)$entryRow->emi_amount;
                            if($rTotalEmi <= 0 && ($rPrinciple > 0 || $rInterest > 0)){
                                $rTotalEmi = $rPrinciple + $rInterest;
                            }
                            $totSchedulePrinciple += $rPrinciple;
                            $totScheduleInterest += $rInterest;
                            $totScheduleTotalEmi += $rTotalEmi;
                            $formattedDate = (!empty($entryRow->emi_date) && $entryRow->emi_date != '0000-00-00') ? date('d-m-Y', strtotime($entryRow->emi_date)) : 'NA';
                        ?>
                        <tr class="text-center">
                            <td><?php echo $emiIdx++; ?></td>
                            <td><?php echo $formattedDate; ?></td>
                            <td>Rs <?php echo number_format($rPrinciple, 2); ?></td>
                            <td>Rs <?php echo number_format($rInterest, 2); ?></td>
                            <td>Rs <?php echo number_format($rTotalEmi, 2); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #f5f5f5; font-weight: bold;" class="text-center">
                            <td colspan="2" class="text-right">Total:</td>
                            <td>Rs <?php echo number_format($totSchedulePrinciple, 2); ?></td>
                            <td>Rs <?php echo number_format($totScheduleInterest, 2); ?></td>
                            <td>Rs <?php echo number_format($totScheduleTotalEmi, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
                <?php } ?>
            </div>
<div id="tab3" class="tab-pane fade jumbotron" style="border:1px solid #0980e7; padding:10px;">
                <table class="table table-bordered table-condensed">
                    <tbody>
                        <tr style="background-color:#0980e7; color:#FFF">
                            <td class="text-center" colspan="10"> LOAN SCHEDULE </td>
                        </tr>

                        <tr style="background-color:#DDD">
                            <td class="text-center"> <b>Loan Account No </b></td>
                            <td class="text-left" colspan="9"> <b><?php echo $loanaccntno;?></b> </td>
                        </tr>

                        <?php
                          $getqry = mysqli_query($con,"SELECT SUM(`emi_amt`) AS sumemi,SUM(`emi_interest`) AS sumint FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                          $row = mysqli_fetch_object($getqry);

                          $getqryout = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan`  WHERE `loan_id`='$ReffNo' AND paid_status='1' ORDER BY id DESC LIMIT 1");
                          $rowout = mysqli_fetch_object($getqryout);

                          $getsum = mysqli_query($con,"SELECT * FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND paid_status='1'");
                          $total_results = mysqli_num_rows($getsum);
                        ?>
                        <tr class="text-center">
                            <td> Loan Amount </td>
                            <td> Rs <?php echo $loanamnt;?> </td>
                            <td> EMI Amount </td>
                            <td> Rs <?php echo $emiamount;?> </td>
                            <td> Rate of Interest </td>
                            <td> <?php echo $intrstrate;?> % </td>
                            <td> Total Payable </td>
                            <td> Rs <?php echo $emiamount*$totemi;?> </td>
                            <td> Total Principal Paid </td>
                            <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumemi; } ?> </td>
                        </tr>
                        <tr class="text-center">
                            <td> Total Interest Paid </td>
                            <td> Rs <?php if ($total_results==0) { echo "0.00"; }else{ echo $row->sumint; } ?> </td>
                            <td> Principal Outstanding </td>
                            <td> Rs
                                <?php if ($total_results==0) { echo "0.00"; }else{ echo $rowout->emi_outstanding; } ?>
                            </td>
                            <td> No of EMI </td>
                            <td> <?php echo $totemi;?> </td>
                            <td> EMI Paid </td>
                            <td> <?php echo $total_results;?> </td>
                            <td> Pending EMI </td>
                            <td>
                                <?php
                            echo $totemi-$total_results;
                          ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div style="overflow-y:scroll; height:250px;">
                    <table class="table table-bordered table-condensed table-striped">
                        <thead>
                            <tr style="background-color:#0980e7; color:#FFF">
                                <td class="text-center" colspan="10"> EMI Table </td>
                            </tr>
                            <tr>
                                <th class="text-center">Sl No</th>
                                <th class="text-center">EMI Date</th>
                                <th class="text-center">Interest</th>
                                <th class="text-center">Principal</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Outstanding</th>
                                <th class="text-center">Paid Amount</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                                     <tr style="display:none">
                                        <td colspan="5"></td>
                                        <td class="text-right"> <?php echo $loanamnt;?> </td>
                                        <td colspan="2"></td>
                                     </tr>
                                     <?php
                                        $paidPayments = array();
                                        $resultPay = mysqli_query($con, "SELECT `emi_dt`, `emi_amt` FROM `fin_payment_entry_term_loan` WHERE `loan_id`='$ReffNo' AND `paid_status`='1'");
                                        if ($resultPay) {
                                           while ($pRow = mysqli_fetch_object($resultPay)) {
                                              $paidPayments[$pRow->emi_dt] = $pRow->emi_amt;
                                           }
                                        }

                                        $emiDtlQry = mysqli_query($con, "SELECT * FROM `fin_loan_emi_entry_details` WHERE `flmreffno`='$ReffNo' ORDER BY `id` ASC");
                                        if ($emiDtlQry && mysqli_num_rows($emiDtlQry) > 0) {
                                           $slNo = 1;
                                           $currentOutstanding = floatval($loanamnt);
                                           while ($emiRow = mysqli_fetch_object($emiDtlQry)) {
                                              $emiDt = $emiRow->emi_date;
                                              $princAmnt = floatval($emiRow->principlamount > 0 ? $emiRow->principlamount : $emiRow->princple_amnt);
                                              $intAmnt = floatval($emiRow->interstamount > 0 ? $emiRow->interstamount : $emiRow->emi_interest);
                                              $totalEmiAmnt = floatval($emiRow->emi_amount);
                                              if ($totalEmiAmnt == 0 && ($princAmnt > 0 || $intAmnt > 0)) {
                                                 $totalEmiAmnt = $princAmnt + $intAmnt;
                                              }
                                              $currentOutstanding -= $princAmnt;
                                              $outstandingDisplay = number_format(max(0, $currentOutstanding), 2, '.', '');
                                              $isPaid = isset($paidPayments[$emiDt]);
                                              $paidAmntDisplay = $isPaid ? number_format($paidPayments[$emiDt], 2, '.', '') : '-';
                                              $statusDisplay = $isPaid ? '<span style="color: #5cb85c; font-weight: bold;">Paid</span>' : '<span style="color: #d9534f; font-weight: bold;">Unpaid</span>';
                                              ?>
                                              <tr>
                                                 <td class="text-center"><?php echo $slNo++; ?></td>
                                                 <td class="text-center"><?php echo $emiDt; ?></td>
                                                 <td class="text-center"><?php echo number_format($intAmnt, 2, '.', ''); ?></td>
                                                 <td class="text-center"><?php echo number_format($princAmnt, 2, '.', ''); ?></td>
                                                 <td class="text-center"><?php echo number_format($totalEmiAmnt, 2, '.', ''); ?></td>
                                                 <td class="text-center"><?php echo $outstandingDisplay; ?></td>
                                                 <td class="text-center"><?php echo $paidAmntDisplay; ?></td>
                                                 <td class="text-center"><?php echo $statusDisplay; ?></td>
                                              </tr>
                                              <?php
                                           }
                                        } else {
                                           $emimonth = explode("-", $emistartdate);
                                           $fixedDateEveryMonth = isset($emimonth[2]) ? $emimonth[2] : '01';
                                           $outstanding = $latestoutstanding = "";
                                           $LoanDate = $emistartdate;

                                           for ($i = 1; $i <= $totemi; $i++) {
                                              if ($i == 1) {
                                                 $LoanDate = $emistartdate;
                                                 $P = $loanamnt;
                                              } else {
                                                 if ($emitype == 'quaterly') {
                                                    $LoanDate = date('Y-m-d', strtotime('+3 month', strtotime($LoanDate)));
                                                 } else {
                                                    $LoanDate = date('Y-m-d', strtotime('+1 month', strtotime($LoanDate)));
                                                 }
                                                 $P = ($i == 2) ? $outstanding : $latestoutstanding;
                                              }

                                              $T = $tenure;
                                              $R = $intrstrate;
                                              $instrt = ($P * $R) / 100;
                                              if ($emitype == 'quaterly') {
                                                 $mnthlyintrst = sprintf('%.2f', $instrt / 4);
                                              } else {
                                                 $mnthlyintrst = sprintf('%.2f', $instrt / 12);
                                              }
                                              $prncplamnt = sprintf('%.2f', $emiamount - $mnthlyintrst);
                                              $totalprnclamnt = sprintf('%.2f', $mnthlyintrst + $prncplamnt);

                                              if ($i == 1) {
                                                 $outstandingamnt = $loanamnt - $prncplamnt;
                                                 $outstanding = $outstandingamnt;
                                              } else {
                                                 $outstandingamnt = (($i == 2) ? $outstanding : $latestoutstanding) - $prncplamnt;
                                              }
                                              $latestoutstanding = $outstandingamnt;

                                              $isPaid = isset($paidPayments[$LoanDate]);
                                              $paidAmnt = $isPaid ? number_format($paidPayments[$LoanDate], 2, '.', '') : '-';
                                              $status = $isPaid ? '<span style="color: #5cb85c; font-weight: bold;">Paid</span>' : '<span style="color: #d9534f; font-weight: bold;">Unpaid</span>';
                                              ?>
                                              <tr>
                                                 <td class="text-center"><?php echo $i; ?></td>
                                                 <td class="text-center"><?php echo $LoanDate; ?></td>
                                                 <td class="text-center"><?php echo $mnthlyintrst; ?></td>
                                                 <td class="text-center"><?php echo $prncplamnt; ?></td>
                                                 <td class="text-center"><?php echo $totalprnclamnt; ?></td>
                                                 <td class="text-center"><?php echo sprintf('%.2f', $outstandingamnt); ?></td>
                                                 <td class="text-center"><?php echo $paidAmnt; ?></td>
                                                 <td class="text-center"><?php echo $status; ?></td>
                                              </tr>
                                              <?php
                                           }
                                        }
                                     ?>
                                  </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer bg-success"></div>
</div>