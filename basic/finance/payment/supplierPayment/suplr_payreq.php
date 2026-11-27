<?php
include("../../../config.php");
require_once('../../../config.php');
include("payment_ajax.php");
$type = $_GET['type'];
?>
<script src="<?php echo SITE_URL; ?>/basic/finance/js/finance_splr_pymnt.js"></script>
<!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->
<style>
    .field_mandatory {
        color: red;
    }
</style>
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
<?php
if ($type == 'Supplier') {
    if (isset($_GET['prid'])) { // Fetch all related data 
        $prid = $_GET['prid'];
        $getsplr = mysqli_query($con, "SELECT * FROM `fin_payment_request_supplier` WHERE `payreq_id`='$prid'");
        $srow = mysqli_fetch_object($getsplr);
        $getorg = mysqli_query($con, "SELECT y.organisation FROM `prj_organisation` y INNER JOIN fin_all_pay_request x ON x.organisation_id = y.id WHERE x.`pay_request_id`='$prid'");
        $orgrow = mysqli_fetch_object($getorg);
    }
?>
    <div class="row mt-2">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Supplier Payment Details</h4>
        </div>
        <!--<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-2" style="display:flex; justify-content:flex-end;">-->
        <!--    <a href="<?php echo SITE_URL; ?>/basic/finance/payment/supplierPayment/supplierpayment_instruction.php" target="_blank" class="btn btn-primary fw-bold">-->
        <!--        Supplier Payment Details Instruction-->
        <!--    </a>-->
        <!--</div>-->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group" id="splra_nm">
                    <label for="splrnm">Supplier Name <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="splrnm" id="splrnm">
                        <option value="">--- Supplier Name ---</option>
                        <?php
                        $splid = $srow->splrnm;
                        $splrqr = mysqli_query($con, "SELECT id, supplier_name FROM `prj_supplier` WHERE `status` = '1' AND sup_status = '1' ORDER BY `supplier_name` ASC");
                        while ($fthsplr = mysqli_fetch_object($splrqr)) {
                            $selected = ($fthsplr->id == $splid) ? "selected" : "";
                            echo "<option value='" . $fthsplr->id . "' $selected>" . $fthsplr->supplier_name . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <input type="hidden" id="splr_nm" value="<?php echo $splid; ?>" />
                <div class="col-md-12" id="errorsplrnm" style="display:none;" align="center">
                    <strong style="color:red;font-size: 10px;" id="splrnmmsg"></strong>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="crlim">Supplier Credit Limit</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="crlim" id="crlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                    echo $srow->crlim;
                                                                                                } ?>" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(1, 'suplrCreditLimit_dtls')">
                        <input type="hidden" class="form-control" name="Suplrcrlim" id="Suplrcrlim" value="<?php if (isset($_GET['prid'])) {
                                                                                                                echo $srow->crlim;
                                                                                                            } ?>" placeholder="0.00" autocomplete="off" readonly>
                        <input type="hidden" class="form-control" name="suplr_ovralid" id="suplr_ovralid" readonly>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="dcbal">Supplier Debit/Credit Balance</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                    echo $srow->dcbal;
                                                                                                } ?>" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="showSupplierledger()">
                        <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="<?php if (isset($_GET['prid'])) {
                                                                                                                    echo $srow->dcbal;
                                                                                                                } ?>" placeholder="0.00" autocomplete="off" readonly>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="inprocessAmntS">Supplier Inprocess Amount (Supplier)</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="detialmodels(3, 'detailsView')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" autocomplete="off" readonly>
                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                        <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                        <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                        <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
                        <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
                        <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
                        <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                    </div>
                </div>
            </div>
            <?php include("modelsForDetailsViewPage.php");  ?>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="balnceAmntSuplr">Supplier Balance (Supplier)</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                    ?>" placeholder="0.00" autocomplete="off" readonly>
                    </div>
                </div>
            </div>
            <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" style="padding-top: 27px;">
                <label for="note" style="color:red"> ** Note :</label>
                <label for=""> Supplier Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Supplier_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Supplier_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
            </div>
            <div id="getdetails" class="getdetails"></div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="prjctnm">Project Name <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="prjctnm" id="prjctnm">
                        <?php
                        if (isset($_GET['prid'])) {
                            $prjid = $srow->prjctnm;
                            $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` WHERE `id`='$prjid'");
                            $fthpnm = mysqli_fetch_object($gtpnm);

                            echo "<option value='" . $srow->prjctnm . "'>" . $fthpnm->pname . "</option>";
                        }
                        ?>
                        <option value="">--- Select Project ---</option>
                    </select>
                </div>
                <div class="col-md-12" id="errorprjctnm" style="display:none;" align="center">
                    <strong style="color:red;font-size: 10px;" id="prjctnmmsg">
                        <div class=""></div>
                    </strong>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="subproject">Sub Project Name <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="subproject" id="subproject">
                        <?php
                        if (isset($_GET['prid'])) {
                            $sprjid = $srow->sprjid;
                            $gtspnm = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `id`='$sprjid'");
                            $fthspnm = mysqli_fetch_object($gtspnm);

                            echo "<option value='" . $srow->id . "'>" . $fthspnm->spname . "</option>";
                        }
                        ?>
                        <option value="">--- Select Sub Project ---</option>
                    </select>
                </div>
                <div class="col-md-12" id="errorprjctnm" style="display:none;" align="center">
                    <strong style="color:red;font-size: 10px;" id="prjctnmmsg">
                        <div class=""></div>
                    </strong>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Project Value </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                    </div>
                    <div class="col-md-12" id="errorsubprjVal" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="subprjValmmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                    <div class="col-md-12" id="errorprjcrl" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjcrlmsg"></strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Project Debit/Credit Balance </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                        <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                        <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                        <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                    </div>
                    <div class="col-md-12" id="errorsubprjValInc" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="subprjIncValmmsg"></strong>
                    </div>
                </div>
            </div>

            <!--  -->
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Project Inprocess Amount<span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                    <div class="col-md-12" id="errorprjInpAmnt" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjInpAmntmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                    <div class="col-md-12" id="errorsprjBamount" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="sprjBamountmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-top: 27px;">
                <label for="note" style="color:red"> ** Note :</label>
                <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
            </div>

        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="po_num">PO Number <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="po_num" id="po_num" <?php if (isset($_GET['prid'])) {
                                                                                        echo 'onchange="fetch_sup_data()"';
                                                                                    } ?>>
                        <?php
                        if (isset($_GET['prid'])) {
                            echo "<option value='" . $srow->po_num . "'>" . $srow->po_num . "</option>";
                        }
                        ?>
                        <option value="">--- Purchase Order ---</option>
                    </select>
                </div>
                <div class="col-md-12" id="errorpo_num" style="display:none;" align="center">
                    <strong style="color:red;font-size: 10px;" id="po_nummsg"></strong>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="podt">organisation Name</label>
                    <input type="text" name="organname" id="organname" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                                        echo $orgrow->organisation;
                                                                                                    } ?>" placeholder="Organisation Name" readonly>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="podt">PO Date</label>
                    <input type="text" name="podt" id="podt" class="form-control" value="<?php if (isset($_GET['prid'])) {
                                                                                                echo $srow->podt;
                                                                                            } ?>" placeholder="yyyy-mm-dd" readonly>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="poamt">PO Amount</label>
                    <div class="input-group">
                        <span class="input-group-addon currencycls"></span>
                        <input type="text" class="form-control" name="poamt" id="poamt" value="<?php if (isset($_GET['prid'])) {
                                                                                                    echo $srow->poamt;
                                                                                                } ?>" placeholder="0.00" readonly>
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="form-row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="trnsprtamt">LC Amount</label>
                        <div class="input-group">
                            <span class="input-group-addon currencycls"></span>
                            <input type="text" class="form-control" name="lcamt" id="lcamt" value="<?php if (isset($_GET['prid'])) {
                                                                                                        echo $srow->poamt;
                                                                                                    } ?>" placeholder="0.00" readonly>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="trnsprtamt">Cheque Amount</label>
                        <div class="input-group">
                            <span class="input-group-addon currencycls"></span>
                            <input type="text" class="form-control" name="chequeamt" id="chequeamt" value="<?php if (isset($_GET['prid'])) {
                                                                                                                echo $srow->chequeamt;
                                                                                                            } ?>" placeholder="0.00" readonly>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="trnsprtamt">Transportation Amount</label>
                  <div class="input-group">
                     <span class="input-group-addon currencycls"></span>
                     <input type="text" class="form-control" name="trnsprtamt" id="trnsprtamt" value="<?php if (isset($_GET['prid'])) {
                                                                                                            echo $srow->trnsprtamt;
                                                                                                        } ?>" placeholder="" readonly>
                  </div>
               </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6 col-xs-12">
               <div class="form-group">
                  <label for="inspcamt">Inspection Amount</label>
                  <div class="input-group">
                     <span class="input-group-addon currencycls"></span>
                     <input type="text" class="form-control" name="inspcamt" id="inspcamt" value="<?php if (isset($_GET['prid'])) {
                                                                                                        echo $srow->inspcamt;
                                                                                                    } ?>" placeholder="" readonly>
                  </div>
               </div>
            </div> -->
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="trnsprtamt">PO Cash Amount(Amount for request)</label>
                        <div class="input-group">
                            <span class="input-group-addon currencycls"></span>
                            <input type="text" class="form-control" name="creditamt" id="creditamt" value="<?php if (isset($_GET['prid'])) {
                                                                                                                echo $srow->creditamt;
                                                                                                            } ?>" placeholder="0.00" readonly>

                        </div>
                    </div>
                </div>
                <?php //$currency = isset($_GET['prid']) && !empty($srow->currency_cd) ? $srow->currency_cd : 'INR'; 
                ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label for="currency">Currency</label>
                        <input type="text" class="form-control" id="currency" value="<?php //echo htmlspecialchars($currency); 
                                                                                        ?>" readonly>
                        <input type="hidden" name="currency" id="currency_hidden" value="<?php //echo htmlspecialchars($currency); 
                                                                                            ?>">
                        <div class="col-md-12" id="error_currency" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="currency_msg"></strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="exchangediv">
                    <div class="form-group">
                        <label>Exchange Rate</label>
                        <input type="number" step="0.0001" class="form-control" id="exchangerate" name="exchangerate" placeholder="Exchange Rate" value="<?php if (isset($_GET['prid'])) echo $srow->ex_rate; ?>">
                        <div class="col-md-12" id="error_exchangerate" style="display:none;" align="center">
                            <strong style="color:red;font-size: 10px;" id="exchangerate_msg"></strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3 mt-2" id="pocash_msg" style="display: none;">
                    <input type="hidden" id="originalPOAmount" value="">
                    <label for="note" style="color:red">** Note :</label>
                    <span>
                        PO Cash Amount (Amount for Request) <span id="po_amount"></span> In
                        <span id="currency_value"></span>
                        <span id="note_overseas">
                            , After conversion to INR, the PO Cash Amount is
                            <span id="poinr_vlaue"></span>
                        </span>
                    </span>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="poBalanceDiv" style="display:none;">
                    <div class="form-group">
                        <label>PO Balance</label>
                        <span style="display:block; color:#777; font-size:11px; font-weight:normal;">
                            PO Balance = (Balance × Exchange Rate)
                        </span>
                        <div class="input-group">
                            <span class="input-group-addon">
                                <i style="font-style:normal;">Rs</i>
                            </span>
                            <input type="text" class="form-control" id="po_balance" name="po_balance" value="" readonly>
                        </div>
                        <div class="col-md-12" id="error_po_balance" style="display:none;" align="center">
                            <strong style="color:red;font-size:10px;" id="po_balance_msg"></strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12 text-center">
                <label for="note" style="color:red"> ** Note :</label>
                <label for=""> PO Cash Amount(Amount for request) = </label> <label style="color: #1cbb0e;"> ( </label> PO Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label> <label style="color:red"> - </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> LC Amount <label style="color:red"> + </label> Cheque Amount <label style="color: #1cbb0e;"> ) </label>
            </div>
            <div class="clearfix"></div>
            <div class="col-lg-12" id="prDtls"></div>
        </div>


        <!-- modal type -->
        <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Supplier Details</h4>
                    </div>
                    <div class="modal-body" style="padding-top:0px;">
                        <div class="panel panel-info" style="margin-top: 10px;margin-bottom: 0px;">
                            <div class="panel-body" id="showledgerstmtdiv">
                                <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                                    <thead>
                                        <tr class="warning">
                                            <td colspan="4">
                                                <strong>Supplier Name : </strong><span id="requester_name"><span><br>
                                                        <strong>Organisation : </strong>ALL
                                            </td>
                                            <td colspan="3">
                                                <strong>Opening Balance : </strong>₹<span id="opening_balance"><span>
                                            </td>
                                        </tr>
                                        <tr class="info">
                                            <th style="text-align: left;">S/N</th>
                                            <th style="text-align: left;">Created Date</th>
                                            <th style="text-align:left;">Invoice No</th>
                                            <th style="text-align: left;">Organisation</th>
                                            <th style="text-align: left;">Dr.</th>
                                            <th style="text-align: left;">Cr.</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabledetails">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<?php if (isset($_GET['prid'])) { ?><script>
        $(document).ready(function() {
            suplr_amountFun();
        });
    </script> <?php } ?>
<script>
    $(document).ready(function() {
        $("#note_overseas").hide();

        // Page load
        toggleExchangeRate();

        function toggleExchangeRate() {

            var currency = $("#currency").val();
            var rate = $("#exchangerate").val();
            if (currency !== "" && currency !== "INR") {
                $("#exchangeRateHead").css("display", "table-cell");
                $(".exchangeRateTd").css("display", "table-cell")
                $(".exchangeRateValue").val(rate);
                $('#exchangerate').val('');
                $('#exchangediv').show();
                $('#poBalanceDiv').show();
            } else {
                $("#exchangeRateHead").hide();
                $(".exchangeRateTd").hide();
                $(".exchangeRateValue").val('');
                $('#poBalanceDiv').hide();
                $('#exchangediv').hide();
                $('#exchangerate').val('');
            }
        }

        function calculatePOCashAmount() {
            let currency = $("#currency").val();
            let originalPOAmount = parseFloat($("#originalPOAmount").val()) || 0;
            let exchangeRate = parseFloat($("#exchangerate").val()) || 0;

            let poCashAmount = originalPOAmount * exchangeRate;

            if (currency == "INR") {
                exchangeRate = 1;
                $("#exchangerate").val(1);
                poCashAmount = originalPOAmount;
            }

            $("#creditamt").val(poCashAmount);
            $("#poinr_vlaue").html(poCashAmount);
            $("#creditamt").closest(".input-group").find(".currencycls").text("Rs");

            if (currency != "INR") {
                let balance = $("#final_req_amt1").val();
                let po_balance = balance * exchangeRate;
                $("#po_balance").val(po_balance);
            }
        }

        // Currency change
        $('#currency').on('change', function() {
            toggleExchangeRate();
            currency = $(this).val();
            if (currency == "" || currency == "INR") {
                $('.t_ttl').val('');
            }
            $("#final_req_amt1").val("");
            $("#ttl_reqamt").val("");
            $("#final_req_amt").val("");
            $("#exchangeRateValue").val("");
            $("#pocashamount").val("");

            // For INR, calculate using the original PO amount
            // if (currency == "INR") {
            //     calculatePOCashAmount();
            // }
        });

        // Exchange rate change
        $('#exchangerate').on('keyup change', function() {
            $(".exchangeRateValue").val($(this).val());

            // var exchangeRateValue = parseFloat($(this).val()) || 1;
            // var ttl_amt = 0;

            // $(".t_ttl").each(function() {
            //     var amount = $(this).val().trim();

            //     if (amount !== "") {
            //         ttl_amt += Number(amount);
            //     }
            // });

            // ttl_amt *= exchangeRateValue;

            // $("#ttl_reqamt").val(ttl_amt);
            // $("#final_req_amt1").val(ttl_amt);
            // $("#final_req_amt").val(ttl_amt);

            $("#note_overseas").show();
            calculatePOCashAmount();
        });

        // Supplier / PO change
        $("#splrnm,#po_num").on("change", function() {
            $("#currency").val("").next(".select2-container")
                .find(".select2-selection__rendered")
                .text("Select Currency");

            // Clear exchange rate
            $("#exchangerate").val("");
            $(".exchangeRateValue").val("");

            // Hide exchange rate section
            $("#exchangeRateHead").hide();
            $(".exchangeRateTd").hide();
            $("#exchangediv,#poBalanceDiv").hide();
        });

        $("#splrnm, #project").on("change", function() {
            $("#pocash_msg").hide();
        });

        $("#po_num").on("change", function() {
            if ($(this).val() == "") {
                $("#pocash_msg").hide();
            } else {
                $("#pocash_msg").show();
            }
        });
    });
    $(document).on('keyup change', '.t_ttl', function() {
        $('#exchangerate').val('');
    });
</script>