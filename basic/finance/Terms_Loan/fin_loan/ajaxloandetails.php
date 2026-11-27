<?php require_once('../../../config.php'); ?>

<?php
include "clsLoan.php";
$objLoan = new clsLoan($con);
?>
<?php
if(isset($_POST['id']) && $_POST['id']!="" && isset($_POST['key']) && $_POST['key'] !=""){
    $reffno = $_POST['id'];
    $loancategory = $_POST['key'];

    $sql1 = "SELECT x.*, p.pname AS prj, sp.spname AS subprj FROM fin_loan_master x LEFT JOIN prj_project AS p ON p.id = x.prj_id LEFT JOIN prj_subproject AS sp ON sp.id = x.subprj_id WHERE reffno='$reffno'";
    $result1 = mysqli_query($con, $sql1);
    $arrdatamaster = mysqli_fetch_object($result1);

    $sql2 = "SELECT * FROM fin_loan_emi_details WHERE flmreffno='$reffno'";
    $result2 = mysqli_query($con, $sql2);
    $arremidata = mysqli_fetch_object($result2);

    if($loancategory=="SECURED"){
        $sql3 = "SELECT * FROM fin_loan_collateral_details WHERE flmreffno='$reffno'";
        $result3 = mysqli_query($con, $sql3);
        $numrows = mysqli_num_rows($result3);
        if($numrows > 0){
            $arrcolatdata = array();
            while($data = mysqli_fetch_object($result3)){
                $arrcolatdata[] = $data;
            }
        }
    }
}?>

<div class="table-responsive">
    <table class="table table-bordered table-condensed table-striped">
        <thead>
            <tr><span class="text-primary">Basic Information</span></tr>
            <tr>
                <th class="text-center">Organization</th>
                <th class="text-center">Project</th>
                <th class="text-center">Sub-project</th>
                <th class="text-center">Category</th>
                <th class="text-center">Loan Type</th>
                <th class="text-center">Institution Type</th>

                <th class="text-center bnkcol">Bank Name</th>
                <th class="text-center bnkcol">IFSC Code</th>
                <th class="text-center bnkcol">Bank Location</th>

                <th class="text-center nbfccol">NBFC Name</th>
                <th class="text-center nbfccol">NBFC Location</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
                <td> 
                    <?php
                    $orgid = $arrdatamaster->orgid;
                    $orgname = $objLoan->getOrganisationName($orgid);
                    echo $orgname->organisation;
                    ?> 
                </td>
                <td><?php  echo isset($arrdatamaster->prj) ? $arrdatamaster->prj : 'Not Available'; ?> 
                </td>
                <td><?php  echo isset($arrdatamaster->subprj) ? $arrdatamaster->subprj : 'Not Available'; ?></td>
                <td> <?php echo $arrdatamaster->loan_category; ?> </td>
                <td> <?php echo $arrdatamaster->loan_type; ?> </td>
                <td> <?php echo $arrdatamaster->inst_type; ?> </td>

                <td class="bnkcol"> 
                    <?php 
                    $bankid = $arrdatamaster->bankname;
                    if($bankid!='NA'){
                        $bankname = $objLoan->getBankName($bankid);
                        $bank_name = $bankname->bankname;
                    }else{
                        $bank_name = "NA";
                    }
                    echo $bank_name;
                    ?> 
                </td>
                <td class="bnkcol"> <?php echo $arrdatamaster->bankifsc; ?> </td>
                <td class="bnkcol"> <?php echo $arrdatamaster->banklocation; ?> </td>

                <td class="nbfccol">
                    <?php 
                    $nbfcid = $arrdatamaster->nbfcname;
                    if($nbfcid!='NA'){
                        $nbfcname = $objLoan->getNBFCName($nbfcid);
                        $nbfc_name = $nbfcname->nbfcname;
                    }else{
                        $nbfc_name = "NA";
                    }
                    echo $nbfc_name;
                    ?> 
                </td>
                <td class="nbfccol"> <?php echo $arrdatamaster->nbfclocation; ?> </td>
            </tr>
        </tbody>
    </table>

    <table class="table table-bordered table-condensed table-striped">
        <thead>
            <tr><span class="text-primary">Loan Details</span></tr>
            <tr>
                <th class="text-center">Loan A/C No</th>
                <th class="text-center">Amount Received</th>
                <th class="text-center">Sanctioned Date</th>
                <th class="text-center">Loan Amount</th>
                <th class="text-center">Deduction</th>

                <th class="text-center">Processing Fee</th>
                <th class="text-center">Insurance</th>
                <th class="text-center">Refundable</th>
                <th class="text-center">Others Amount</th>
                <!-- <th class="text-center">Total</th> -->
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
                <td> <?php echo $arrdatamaster->loan_accntno; ?> </td>
                <td> <?php echo $arrdatamaster->rcvamnt; ?> </td>
                <td> 
                    <?php
                    $sanctiondate = explode(" ",$arrdatamaster->sancdate);
                    echo $sanctiondate[0];
                    ?>
                </td>
                <td> <?php echo $arrdatamaster->loanamnt; ?> </td>
                <td> <?php echo $arrdatamaster->deductionamnt; ?> </td>

                <td> <?php echo $arrdatamaster->processfee; ?> </td>
                <td> <?php echo $arrdatamaster->insrncamnt; ?> </td>
                <td> <?php echo $arrdatamaster->refundamnt; ?> </td>
                <td> <?php echo $arrdatamaster->otheramnt; ?> </td>
                <!-- <td> <?php //echo $arrdatamaster->totalamnt; ?> </td> -->
            </tr>
        </tbody>
    </table>

    <table class="table table-bordered table-condensed table-striped">
        <thead>
            <tr><span class="text-primary">EMI Details</span></tr>
            <tr>
                <th class="text-center">Tenure (in years)</th>
                <th class="text-center">EMI Type</th>
                <th class="text-center">No. of EMI</th>
                <th class="text-center">EMI Start Date</th>
                <th class="text-center">EMI End Date</th>

                <th class="text-center">Rate of Interest (%)</th>
                <th class="text-center">EMI Amount</th>
                <!-- <th class="text-center">Total Interest (%)</th> -->
                <th class="text-center">EMI Payment Account</th>
                <th class="text-center">Payment Mode</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
                <td> <?php echo $arremidata->tenure; ?> </td>
                <td> <?php echo ucfirst($arremidata->emi_type); ?> </td>
                <td> <?php echo $arremidata->noofemi; ?> </td>
                <td> <?php echo $arremidata->emi_startdate; ?> </td>
                <td> <?php echo $arremidata->emi_enddate; ?> </td>

                <td> <?php echo $arremidata->intrst_rate; ?> </td>
                <td> <?php echo $arremidata->emi_amount; ?> </td>
                <!-- <td> <?php //echo $arremidata->total_interest; ?> </td> -->
                <td> 
                    <?php 
                    $emibankid = $arremidata->emi_pay_accnt;
                    if($emibankid!=''){
                        $emibankdetails = $objLoan->getEMIPayBankName($emibankid);
                        echo $emibankdetails;
                    }?>
                </td>
                <td> <?php echo $arremidata->emi_paymode; ?> </td>
            </tr>
        </tbody>
    </table>

    <?php
    $queryEmiEntries = mysqli_query($con, "SELECT * FROM fin_loan_emi_entry_details WHERE flmreffno='$reffno' ORDER BY id ASC");
    if($queryEmiEntries && mysqli_num_rows($queryEmiEntries) > 0){
    ?>
    <table class="table table-bordered table-condensed table-striped" style="margin-top: 15px;">
        <thead>
            <tr><th colspan="5" class="text-primary" style="background:#f5f5f5;">EMI Installment Schedule</th></tr>
            <tr class="bg-primary text-center">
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

    <?php
    if(isset($arrcolatdata) && $arrcolatdata!=null)
    {?>
        <table class="table table-bordered table-condensed table-striped">
            <thead>
                <tr><span class="text-primary">Collateral Details</span></tr>
                <tr>
                    <th class="text-center">Collateral Type</th>
                    <th class="text-center">Document No</th>
                    <th class="text-center">Other Amount</th>
                    <th class="text-center">FD Amount</th>
                    <th class="text-center">Avail. FD Amount</th>
                    <th class="text-center">Used FD Amount</th>
                    <th class="text-center">Remaining FD Amount</th>

                    <th class="text-center">Expire Date</th>
                    <th class="text-center">Bank Name</th>
                    <th class="text-center">IFSC Code</th>
                    <th class="text-center">FD Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($arrcolatdata as $colatdata)
                {?>
                <tr class="text-center">
                    <td> <?php echo $colatdata->collateral_type; ?> </td>
                    <td> 
                        <?php
                        $docno = $colatdata->doc_no;
                        if($colatdata->collateral_type=='FD'){
                            $sql = "SELECT fd_no FROM `fin_fddtls` WHERE id='$docno'";
                            $rslt = mysqli_query($con, $sql);
                            $fddocno = mysqli_fetch_array($rslt);
                            echo $fddocno['fd_no'];
                        }
                        if($colatdata->collateral_type=='BG'){
                            $sql = "SELECT bgdoc_no FROM `fin_bgdtls` WHERE id='$docno'";
                            $rslt = mysqli_query($con, $sql);
                            $bgdocno = mysqli_fetch_array($rslt);
                            echo $bgdocno['bgdoc_no'];
                        }
                        if($colatdata->collateral_type=='CSHD' || $colatdata->collateral_type=='Others'){
                            echo $colatdata->doc_no;
                        }?> 
                    </td>
                    <td> <?php echo $colatdata->othr_amt; ?> </td>
                    <td> <?php echo $colatdata->fd_amnt; ?> </td>
                    <td> <?php echo $colatdata->avail_fd_namt; ?> </td>
                    <td> <?php echo $colatdata->fd_used_amnt; ?> </td>
                    <td> <?php echo $colatdata->rem_fd_namt; ?> </td>

                    <td> <?php echo $colatdata->expiry_date; ?> </td>
                    <td> <?php echo $colatdata->bank_name; ?> </td>
                    <td> <?php echo $colatdata->bank_ifsc; ?> </td>
                    <td> <?php echo $colatdata->fd_status; ?> </td>
                </tr>
                <?php
                }?>
            </tbody>
        </table>
    <?php
    }?>
</div>

<script>
    var insttype = '<?php echo $arrdatamaster->inst_type; ?>';
    if(insttype == 'BANK'){
        $('.nbfccol').hide();
    }
    if(insttype == 'NBFC'){
        $('.bnkcol').hide();
    }
    
    var coltype = '<?php echo $colatdata->collateral_type; ?>';
    if(coltype=='FD' || coltype=='BG'){
        $('.othrclmn').hide();
    }
    if(coltype=='CSHD' || coltype=='Others'){
        $('.othrclmn').show();
    }
</script>
