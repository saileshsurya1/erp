<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once("VendorAjaxScript.php");
$type = $_GET['type'];
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
//======================================================================================
# Module Name: Finance Module
# Page Name: Vendor Payment rquest. 
# About Page: This page is used for show or bind the vendor payment request part in addpayrequest.php page.
# Creation By: Sreedhar Panigrahi
# Creation Date: 20-07-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 28-08-2024 
# Linked Page(s): getdetailsonamnt.php,get_subprj.php,vendorAjaxScript.php
# Database Tables: fin_payment_reqeust, fin_all_pay_request, fin_payment_request_vendor,fin_payment_request_vendor_sbrj 
//-----------------------------------------------------------------------------------------------------------------------------------------OOO---------OOOOO-------O---------------------
#Note --- Importanta  -- : Previously there was this is made by all sub project wise credit limit and all things but as per the requirement by erp 
#                          we have to change it project wise so concept has be changed but name and id names are some place present subpojrect name wise don't confusion on name 30-08-2025
//======================================================================================
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vendor Payment Details</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css">
<style>
    .field_mandatory {
        color: red;
    }

    .pointer-cursor {
        cursor: pointer !important;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

<?php
if ($type == 'Vendor') { ?>
    <div class="row mt-2">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 style="text-decoration: underline;color: #37909e;" class="fw-bolder text-center">Vendor Payment Details</h4>
        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="vendornm">Vendor Name <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="vendornm" id="vendornm">
                        <option value="">--- Select Vendor Name ---</option>
                        <?php
                        $vndrqr = mysqli_query($con, "SELECT id,vendor_name FROM `prj_vendor` WHERE `status`='1' AND vendor_status='1' ORDER BY `vendor_name` ASC");

                        while ($fthvndr = mysqli_fetch_object($vndrqr)) {
                            echo "<option value='" . $fthvndr->id . "'>" . $fthvndr->vendor_name . "</option>";
                        }
                        ?>
                    </select>
                    <div class="col-md-12" id="errorvendornm" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="vendornmmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="vndCrlimitValue">Vendor Credit Limit</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="vndCrlimitValueSW" id="vndCrlimitValueSW" class="form-control pointer-cursor" onclick="extractDetails(1, 'Vcrlimit')" data-toggle="modal" data-target="#myModal2" value="" readonly>
                        <input type="hidden" name="vndCrlimitValue" id="vndCrlimitValue" class="form-control pointer-cursor" readonly>
                        <input type="hidden" name="VendorcrlimitID" id="VendorcrlimitID">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="dtcrbal">Vendor Debit/Credit Balance</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control pointer-cursor" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly onclick="showvendorledger()">
                        <input type="hidden" name="dtcrbal" id="vdt_cr_bal">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Inprocess Amount (Vendor) </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="totIn-processVend" id="totInprocessVend" onclick="ImpsDetailsModal('', 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="apprv but not paied" readonly>
                        <input type="hidden" name="bankimport" id="bankimport" value="">
                        <input type="hidden" name="AdjPending" id="AdjPending" value="">
                        <input type="hidden" name="JrnlExpPending" id="JrnlExpPending" value="">
                        <input type="hidden" name="directDbitJoL" id="directDbitJoL">
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                <div class="form-group">
                    <label for="totvendorpaid">Balance (Vendor) </label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="hidden" class="form-control" name="balance_vend" id="balance_vend" placeholder="0.00" readonly>
                        <input type="text" class="form-control" name="balance_vend_Sw" id="balance_vend_Sw" placeholder="0.00" readonly>
                    </div>
                    <div class="col-md-12" id="errorvendbal" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="vendbalmmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="totvendorpaid">Organisation </label>
                    <input type="text" class="form-control" name="Orgname" id="Orgname" placeholder="Organisation" readonly>
                    <input type="hidden" class="form-control" name="org_name_id" id="org_name_id" placeholder="" readonly>
                    <div class="col-md-12" id="errorOrgname" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="Orgnamemmsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-top: 27px;">
                <label for="note" style="color:red"> ** Note :</label>
                <label for=""> Vendor Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Vendor_Credit_Limit <label style="color:red"> + </label> Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Vendor_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
            </div>

        </div>

        <div class="getdetails p-3" id="getdetails"></div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="prjnm">Project Name <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="prjnm" id="prjnm">
                        <option value="">--- Select Project ---</option>
                    </select>
                    <div class="col-md-12" id="errorprjnm" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="prjnmmsg"></strong>
                    </div>
                    <input type="hidden" name="ptype" id="ptype" readonly>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="SubProject">Sub-Project Name <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="subPrj" id="subPrj" onchange="">
                        <option value="">--- Select Sub-Project ---</option>
                    </select>
                    <div class="col-md-12" id="errorSubPrjNm" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="SubPrjNmmsg"></strong>
                    </div>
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

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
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
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <label for="prjnm">Inprocess Amount (Project Wise) <span class="field_mandatory">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Project Wise--->
                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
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
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="jobodrnum">Job Order Number <span class="field_mandatory">*</span></label>
                    <select class="form-control select2" name="jobodrnum" id="jobodrnum" onchange="gtinamnt()"> <!--Sreedhar update for Workupdate venodr / 8-11-2023 --->
                        <option value="">--- Select Job Order ---</option>
                    </select>
                    <div class="col-md-12" id="errorjobodrnum" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="jobodrnummsg"></strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="jobodrval">Job Order Value</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="jobodrval" id="jobodrval" value="" placeholder="Job Order Amount" data-toggle="modal" data-target="#myModal2" readonly>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="joCashValue">Job Order Cash Value <span class="text-danger">(Click On value for More Details)</span></label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="joCashValue" id="joCashValue" value="" placeholder="Job Order Cash Amount" data-toggle="modal" data-target="#myModal2" readonly>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"><!-- Sreedhar added this one new part as per requirent modification -->
                <div class="form-group">
                    <label for="jobCrlimit">Job Order Credit Limit :</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" class="form-control pointer-cursor" name="jobCrlimit" id="jobCrlimit" onclick="extractDetails(2, 'jobCrlimit')" value="" data-toggle="modal" data-target="#myModal2" readonly>
                        <input type="hidden" name="jocrlimid" id="jocrlimid">
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="workval">Work Value</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="workval" id="workval" class="form-control" placeholder="0.00" value="" readonly>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="invcval">Invoice Value</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="invcval" id="invcval" class="form-control pointer-cursor" placeholder="Invoice Value" onclick="extractDetails(2, 'invcval')" value="" data-toggle="modal" data-target="#myModal2" readonly>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="prosAmnt">Inprocess Amount (Job Order)</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="prosAmnt" id="prosAmnt" class="form-control pointer-cursor" placeholder="Payment Processed" onclick="ImpsDetailsModal('', 'JoWiseDetailsView')" value="" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                        <input type="hidden" name="JoWisPayrqPen" id="JoWisPayrqPen">
                        <input type="hidden" name="directDbitJo" id="directDbitJo">
                        <input type="hidden" name="discountingJo" id="discountingJo">
                        <input type="hidden" name="bnkingImpPending" id="bnkingImpPending">
                        <input type="hidden" name="JoWisPayAssignPen" id="JoWisPayAssignPen">
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="paidamt">Paid amount against(Job Order)</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="paidamt" id="paidamt" class="form-control" value="" placeholder="0.00" readonly>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <label for="amtpend">Balance (Job Order)</label>
                    <div class="input-group">
                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                        <input type="text" name="amtpend_Sw" id="amtpend_Sw" class="form-control" value="" placeholder="0.00" readonly>
                        <input type="hidden" name="amtpend" id="amtpend">
                    </div>
                    <div class="col-md-12" id="errorjobl" style="display:none;" align="center">
                        <strong style="color:red;font-size: 10px;" id="jobalnmmsg"></strong>
                    </div>
                </div>
            </div>
            <!--<div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" id="normal" style="display:none;">-->
            <!--    <label for="note" style="color:red"> ** Note :</label>-->
            <!--    <label for=""> Job Order Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> JO_Credit_Limit <label style="color:red"> + </label> Invoice_Value <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> JO_Inprocess_Amount <label style="color:red"> + </label> JO_Paid_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>-->
            <!--    <label style="color: darkblue;">If (Job Order balance > Job Order  value) then Job Order Cash value is Job Order Balance</label>  <!--Cash-->-->
                
            <!--</div>-->
            <!--<div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" id="urgent" style="display:none;">-->
            <!--    <label for="note" style="color:red"> ** Note :</label>-->
            <!--    <label for=""> Job Order Balance = </label> <label style="color:darkred"> ( </label>Job Order Value <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> JO_Inprocess_Amount <label style="color:red"> + </label> JO_Paid_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>-->
            <!--    <label style="color: darkblue;">If (Job Order balance > Job Order  value) then Job Order  value is Job Order Balance</label> <!--Cash-->-->
            <!--</div>-->
            
                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" id="normal" style="display:none;">
                    <div style="font-size:13px; line-height:1.8;">
                        <label style="color:red; font-weight:bold;">** Note:</label>
                
                        <div style="font-weight:bold; color:#333;">
                            Job Order Balance Calculation
                        </div>
                
                        <div style="background:#f5f7fa; padding:8px 10px; border-radius:4px;">
                            <strong>Balance =</strong>
                            (Credit Limit + Invoice Value)
                            - (In-Process Amount + Paid Amount)
                        </div>
                
                        <div style="color:darkblue; margin-top:6px;">
                            <strong>Jo Final Balance Value Rule:</strong>
                            If the Job Order Balance is greater than the Job Order Value,
                            the Job Order Value will be the Job Order Balance.
                        </div>
                
                    </div>
                </div>
                
                <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12" id="urgent" style="display:none;">
                    <div style="font-size:13px; line-height:1.8;">
                        <label style="color:red; font-weight:bold;">** Note:</label>
                
                        <div style="font-weight:bold; color:#333;">
                            Job Order Balance Calculation
                        </div>
                
                        <div style="background:#f5f7fa; padding:8px 10px; border-radius:4px;">
                            <strong>Balance =</strong>
                            Job Order Value
                            - (In-Process Amount + Paid Amount)
                        </div>
                
                        <div style="color:darkblue; margin-top:6px;">
                            <strong>Jo Final Balance Value Rule:</strong>
                            If the Job Order Balance is greater than the Job Order Value,
                            the Job Order Value will be used as the Balance.
                        </div>
                
                    </div>
                </div>


        </div>

        <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
           
        </div> -->


        <?php include("popupfordetilsview.php"); // new code by Sreedhar start form hear for work update realted work 9-11-23 
        ?>
        <div class="p-3" id="showSubPrj"></div>
        <!-- modal type -->



        <!-- Loader will automatically Loaded Hear -->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="Loader">

        </div>

    </div>
<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Select2 script with the close inspect script -->
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
<!-- Validation sccript with the submision -->
<script type="text/javascript">
    $(document).ready(function() {
        $('.pointer-cursor').attr('title', 'Click here for Details View');
        $("#paysbmt").click(function(event) {
            event.preventDefault(); // Prevent default form submission

            var vendornm = ($("#vendornm").val() || "").trim();
            var prjnm = ($("#prjnm").val() || "").trim();
            var subPrj = ($("#subPrj").val() || "").trim();
            var jobodrnum = ($("#jobodrnum").val() || "").trim();
            var subprjid = ($("#subprjid").val() || "").trim();
            var bmsid = ($("#bmsid").val() || "").trim();
            var reqmsg = ($("#reqmsg").val() || "").trim();
            var subprj_Incvalue = parseFloat($("#subprj_Incvalue").val()) || 0;
            var reqamnt = parseFloat($("#req_amt").val()) || 0;
            var jobal = parseFloat($("#amtpend").val()) || 0;
            var vendbal = parseFloat($("#balance_vend").val()) || 0;
            var ptype = $("#ptype").val();
            var Orgname = $("#Orgname").val();
            var org_name_id = $("#org_name_id").val();
            var request_type_value = $('#emergency').val();


            // Reset error messages
            $(".error-message").hide();
            $("input, select, textarea").css("border", "");

            // Validation
            if (vendornm === '') return showError("#vendornm", "#vendornmmsg", "! Pick The Vendor Name");
            if (prjnm === '') return showError("#prjnm", "#prjnmmsg", "! Pick A Project Name");
            if (subPrj === '') return showError("#subPrj", "#SubPrjNmmsg", "! Pick The Sub-Project Name");
            if (jobodrnum === '') return showError("#jobodrnum", "#jobodrnummsg", "! Pick A Job Order Number");
            if (Orgname == '' || org_name_id == '') return showError("#Orgname", "#Orgnamemmsg", "! Organisation Name Required");

            if (subprjid === '') return showError("#subprjid", "#subprjidmsg", "! Pick A Sub Project");
            if (bmsid === '') return showError("#bmsid", "#bmsidmsg", "! Pick A BMS");

            if (reqamnt == 0 || reqamnt < 0) return showError("#req_amt", "#req_amtmsg", "! Request amount Can not be Zero ! ");
            if (reqamnt > jobal) return showError("#req_amt", "#req_amtmsg", "! Request amount is greater than Job Order Balance");
            if (request_type_value != '1' && reqamnt > vendbal) return showError("#req_amt", "#req_amtmsg", "! Request amount is greater than Vendor Balance");

            // This is Project Balance Checking validation doing Comment as per the Susnat sir on 20-05-2025    //# The Corportae type project there is no validation as per Gayatri mam instrustion removed on 21-04-2026
            if (request_type_value != '1' && reqamnt >= subprj_Incvalue ) { //&& ptype != 'Corporate'  is removed  as all project Creidt limit is created 02-03-2026
                return showError("#req_amt", "#req_amtmsg", "! Request amount is greater than Project Balance");
            }

            if (reqmsg === '') return showError("#reqmsg", "#req_vendormsg", "! Message Required");

            // $("#paysbmt").prop("disabled", true).text("Please wait....");
            $("#paysbmt").prop("disabled", true).val("Please wait...").css({
                "color": "red",
                "background-color": "#f8d7da",
                "cursor": "not-allowed"
            });


            var formData = new FormData(document.forms['form']); // Use named form reference
             if (formData.has('emergency')) {
                formData.set('emergency', request_type_value);
            } else {
                formData.append('emergency', request_type_value);
            }
            
            $.ajax({
                url: "VendorPayreq/VendorPayreq_Submission_handling.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#Loader").html(`
                        <div id="preloader-background">
                            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div>
                            <svg id="centre-logo" width="0.833in" height="0.931in">
                                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                            </svg>
                        </div>
                    `);
                },
                success: function(response) {
                    setTimeout(function() {
                        $("#Loader").html('');
                    }, 1500);

                    try {
                        response = JSON.parse(response); // Parse JSON response safely
                    } catch (e) {
                        console.error("Invalid JSON response:", response);
                        Swal.fire({
                            position: "top-center",
                            icon: "error",
                            title: "Unexpected response from server",
                            showConfirmButton: true
                        }).then(() => location.reload()); // Refresh on invalid response
                        return;
                    }

                    var msg = response.message;
                    var errLog = response.errLog;
                    if (response.status === 'success') {
                        $("form[name='form']")[0].reset();
                        Swal.fire({
                            position: "top-center",
                            icon: "success",
                            title: msg,
                            showConfirmButton: true,
                            timer: 5000
                        }).then(() => window.location.href = "mngmypayreq.php"); // Redirect on success

                    } else if (response.status === 'error') {
                        Swal.fire({
                            position: "top-center",
                            icon: "warning",
                            title: errLog,
                            showConfirmButton: true,
                            timer: 5000
                        }).then(() => window.location.href = "mngmypayreq.php"); // Refresh on error

                        console.error("Server Error Message:", response.errLog);
                    }

                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                },
                error: function(xhr, status, error) {
                    console.error("Error submitting form:", xhr.responseText);
                    Swal.fire({
                        position: "top-center",
                        icon: "error",
                        title: "There was an error submitting the form. Please try again.",
                        showConfirmButton: true
                    }).then(() => window.location.href = "mngmypayreq.php"); // Refresh on AJAX error
                }
            });

        });

        // Function to display error messages
        function showError(inputSelector, msgSelector, msg) {
            $(msgSelector).html(msg).parent().show().delay(6000).fadeOut();
            $(inputSelector).css("border", "1px solid #ec1313").focus();
            $("#paysbmt").prop("disabled", false); // Re-enable button on validation failure
            return false;
        }
    });
</script>