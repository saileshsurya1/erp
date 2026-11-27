<?php
require_once('../../../auth.php');
require_once('../../../config.php');
// include('../supplierPayment/modelsForDetailsViewPage.php');
include("get_head.php");
include("vendorajx.php");
include("supplierajax.php");
include("transportajax.php");
include("debtorajax.php");
include("empajax.php");
 include("../VendorPayreq/popupfordetilsview.php");
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
<style>
    .form-wrapper {
        border: 1px solid #28a745;
        border-radius: 6px;
        margin-top: 15px;
        background: #fff;
    }

    .form-header {
        color: green;
        padding: 10px;
        font-weight: bold;
        text-align: center;
        border-radius: 6px 6px 0 0;
        font-size: 20px;
    }

    .form-body {
        padding: 15px;
    }

    .required-label::after {
        content: " *";
        color: red;
        font-weight: bold;
    }

    .divFildPCl {
        padding-bottom: 10px;
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }

    .select2-selection.is-invalid {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
    }
    .account-box {
        border: 1px solid #dee2e6;
        background: #f8f9fa;
        border-radius: 6px;
        padding: 12px 16px;
    }

    .account-box .account-value {
        font-weight: 600;
        color:blue;
        letter-spacing: 0.5px;
    }
    .textb{
        color:blue;
        font-weight: bold;
    }

</style>

<div class="col-lg-12">
    <!-- ================= FORM WRAPPER ================= -->
    <div class="form-wrapper">
        <div class="form-header">Petty Cash Request</div>
        <form method="POST" enctype="multipart/form-data" id="pattyCashForm">
            <div class="form-body">
                <!-- ROW 1 -->
                <div class="row">                   
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Payment Req. For</label>
                        <select class="form-control select2" name="pattycash_reqfor" id="pattycash_reqfor" required>
                            <option value="">--- Select ---</option>
                            <option value="1">Petty Cash</option>
                        </select>                    
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Payment Type</label>
                        <select class="form-control select2" name="payment_type" id="payment_type">
                            <option value="">--- Select ---</option>
                            <option value="1">Normal</option>
                            <!-- <option value="2">Urgent</option> -->
                        </select>
                        <small class="text-danger error-msg" id="err-payment_type"></small>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                        <label>Petty Cash Account Number <span class="required-star">*</span></label>
                        <select name="account_id" id="account_id" class="form-control select2"
                            <?php echo $editMode ? 'disabled' : ''; ?>>
                            <option value="">-- Select Account Number --</option>
                            <?php
                            $sessionid  = $_SESSION['ERP_SESS_ID'];
                            $sql = "SELECT DISTINCT pc.acc_number FROM fin_patty_cash pc INNER JOIN fin_patty_cash_approval pca  ON pca.patty_id = pc.id
                                WHERE pca.appr_status = '1' AND pc.active_status = '1'  
                                 AND FIND_IN_SET('$sessionid', pc.acc_operator_name) > 0
                                ORDER BY pc.acc_number ASC";

                            $res = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($res)) {
                                $selected = ($editMode && $row['acc_number'] == $acc_number) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($row['acc_number']) . '" ' . $selected . '>'
                                    . htmlspecialchars($row['acc_number']) .
                                    '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Organisation</label>
                        <input type="text" class="form-control" id="organisation" readonly>
                    </div>                  
                </div>

                <!-- ROW 2 -->
                <div class="row">       
                    <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                        <label for="project" class="required-label">Project</label>
                        <select name="project" id="project" class="form-control select2">
                            <option value="">Pick A Project</option>
                            <?php
                            $query = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE status = '1' ORDER BY pname ASC");
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo '<option value="'.$row['id'].'">'.htmlspecialchars($row['pname']).'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                        <label for="subproject" class="required-label">Sub Project</label>
                        <select name="subproject" id="subproject" class="form-control select2">
                        <option value="">Pick A Sub Project</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 form-group">
                        <label for="othrhead" class="required-label">Head</label>
                        <select class="form-control select2" name="othrhead" id="othrhead">
                        <?php echo getHeadDropdown($con, $fetch->head_id); ?>
                        </select>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Payment Credited To</label>
                        <select class="form-control select2" id="credit_to" name="payment_creditor">
                            <option value="">--- Select ---</option>
                        </select>
                    </div>                  
                </div>
                 <!--  Row 4 -->
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label id="lblCreditLimit"></label>
                            <div id="creditLimitContainer">                               
                            </div>
                        </div>
                    </div>   
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label id="lblDrCr"></label>
                            <div id="drcrContainer">                            
                            </div>
                        </div>
                    </div>                     
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label id="lblInprocess"></label>
                            <div id="inprocessContainer">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12"> <!--Vendor Overall balance after calculation --->
                        <div class="form-group">
                            <label id="lblBalance"></label>
                            <div  id="balanceContainer">
                            </div>
                            <div class="col-md-12" id="errorvendbal" style="display:none;" align="center">
                                <strong style="color:red;font-size: 10px;" id="vendbalmmsg"></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!--  Row 4 -->
                <div class="row">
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

                </div>
                <div class="row">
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
                    <div class="col-lg-9 col-md-6 col-sm-6 col-xs-12 mb-2" style="padding-top: 27px;">
                        <label for="note" style="color:red"> ** Note :</label>
                        <label for=""> Project Balance = </label> <label style="color:darkred"> ( </label> <label style="color: #1cbb0e;"> ( </label> Project_Credit_Limit <label style="color:red"> + </label> Project Dr/Cr_Balance <label style="color: #1cbb0e;"> ) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Project_inprocess_Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label>
                    </div>
                </div>
                <!-- ROW 3 -->
                <div class="row">
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Account Name</label>
                        <input type="text" class="form-control" id="account_name" readonly>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Bank & Branch</label>
                        <input type="text" class="form-control" id="bank_branch" readonly>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Account Type</label>
                        <input type="text" class="form-control" id="acc_type" readonly>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">HOCP Name</label>
                        <textarea class="form-control" id="acc_operator" name="patty_operator" rows="3" readonly style="resize:none;"
                        ></textarea>
                    </div>
                </div>
                <!-- ROW 5 -->
                <div class="row">
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Account Operator Name</label>
                        <textarea class="form-control" id="oper_name" rows="3" readonly style="resize:none;"
                        ></textarea>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Max Transaction Limit(Per Transaction)</label>
                        <input type="text" class="form-control" id="max_limit" name="max_limit" readonly>
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Request Amount</label>
                        <input type="text" class="form-control" id="reqAmnt" name="reqAmnt">
                    </div>
                    <div class="col-lg-3 col-sm-6 ">
                        <label>Expense Submission TGT Dt <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="expense_tgt_dt" name="expense_tgt_dt">
                    </div>
            
                </div>
                <div class="row"> 
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Telegram Approval Attachment</label>
                        <input type="file" class="form-control" name="telegram_attchment" accept=".jpg, .jpeg, .png">
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label>Other Attachment</label>
                        <input type="file" class="form-control" name="other_attchmnet" accept=".jpg, .jpeg, .png">
                    </div>
                    <div class="col-lg-3 col-sm-6 divFildPCl">
                        <label class="required-label">Remark</label>
                        <textarea class="form-control" rows="2" name="remark"></textarea>
                    </div>  
                </div>  
                <div class="row">   
                    <input type="hidden" id="oper_nm_id" name="oper_name">                
                    <input type="hidden" id="patty_operator_id" name="patty_operator_id">
                    <input type="hidden" id="org_id" name="org_id">
                    <input type="hidden" id="prj_id" name="prj_id">
                    <input type="hidden" id="sub_id" name="sub_id">
                    <input type="hidden" name="request_by" value="<?php echo $_SESSION['ERP_SESS_ID']; ?>">
                    <input type="hidden" name="request_date" value="<?php echo date('Y-m-d'); ?>">
                    <input type="hidden" name="employee_code" value="<?php echo $empcode; ?>">
                    <input type="hidden" id="available_balance_for_validation" name="available_balance_for_validation" value="0">
                    <input type="hidden" id="used_amount" name="used_amount" value="0">

                    <input type="hidden" name="fdts" id="fdts" value="<?php echo $firdts; ?>" class="form-control">
                    <input type="hidden" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control">
                </div>
            </div>
        </form>

        <!-- Employee Ledger Modal -->
        <div class="modal fade" id="getCodeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"></h4>
                    </div>
                    <div class="modal-body" style="padding-top:20px;overflow-y:auto;max-height:calc(100vh - 200px);">
                        <div class="form-row">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <input type="text" name="fdts" id="fdts" value="<?php echo $firdts; ?>"class="form-control" onblur="showempledger()">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <input type="text" name="tdts" id="tdts" value="<?php echo $firdt; ?>" class="form-control" onblur="showempledger()">
                            </div>

                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <select name="org" id="org" class="form-control" onchange="showempledger()">
                                    <option value="1000">All</option>
                                    <?php
                                    $sqll = mysqli_query($con,"SELECT * FROM prj_organisation WHERE status='1'");
                                    while($rr = mysqli_fetch_object($sqll)){
                                    ?>
                                        <option value="<?php echo $rr->id; ?>">
                                            <?php echo $rr->organisation; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <br>
                        <div id="getCode"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="getinpModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Ledger Statement</h4>
                    </div>
                    <div class="modal-body" id="getinp" style="padding-top:0px;"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-----------------debtor credit limit ----------------->
        <div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body" id="historyModalBody">
                        <div class="text-center">
                            <i class="fa fa-spinner fa-spin"></i> Loading...
                        </div>
                    </div>  
                    <div class="text-right" style="padding:15px;">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>                 
                </div>
            </div>
        </div>
        <!------------------------------->
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        $('.select2').select2();
    });
    document.getElementById('reqAmnt').addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1'); 
    });
    //===============Allow only within the next 15 days
    $(document).ready(function () {
        var today = new Date();
        var minDate = today.toISOString().split('T')[0];
        var maxDate = new Date();
        maxDate.setDate(maxDate.getDate() + 14);
        maxDate = maxDate.toISOString().split('T')[0];
        $("#expense_tgt_dt").attr("min", minDate);
        $("#expense_tgt_dt").attr("max", maxDate);
    });

</script>
<script>
$(document).ready(function () {
    $('.select2').select2();

   //head change get creaditor name
    $("#othrhead").change(function() {
        let headId = $(this).val();
        var headName = $("#othrhead option:selected").text().trim().toUpperCase();

        $("#credit_to").val("").trigger("change");
        $("#credit_to").html('<option value="">--- Select ---</option>');

        // Reset Labels
        $("#lblCreditLimit").text("");
        $("#lblDrCr").text("");
        $("#lblInprocess").text("");
        $("#lblBalance").text("");

        $("#creditLimitContainer").empty();
        $("#drcrContainer").empty();
        $("#inprocessContainer").empty();
        $("#balanceContainer").empty();

        if (headName == "WORK VENDOR" || headName == "SALARY" || headName == "SALARY & EMPLOYEE WAGES" || headName == "EMPLOYEE ADVANCE" || headName == "MEDICAL ALLOWNCES" || headName == "HOUSE RENT ALLOWNCES" || headName == "SPECIAL ALLOWENCES" || headName == "MATERIAL SUPPLIER" || headName == "TRANSPORTER" || headName == "EPC DEBTORS" || headName == "MANUFACTURE DEBTORS" || headName == "MEDICAL DEBTOR") {
            //alert(headName);
            $("#lblCreditLimit").text("Credit Limit (" + headName + ")");
            $("#lblDrCr").text("Debit/Credit Balance (" + headName + ")");
            $("#lblInprocess").text("Inprocess Amount (" + headName + ")");
            $("#lblBalance").text("Available Balance (" + headName + ")");
        }
        // Change input groups
        if (headName == "WORK VENDOR") {
            $("#inprocessContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="totInprocessVend" id="totInprocessVend" onclick="ImpsDetailsModal('', 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal2" placeholder="0.00" readonly>
                    <input type="hidden" name="pendingtoApprove" id="pendingtoApprove">
                    <input type="hidden" name="pendingtoAsign" id="pendingtoAsign">
                    <input type="hidden" name="bankimport" id="bankimport">
                    <input type="hidden" name="AdjPending" id="AdjPending">
                    <input type="hidden" name="JrnlExpPending" id="JrnlExpPending">
                    <input type="hidden" name="directDbitJoL" id="directDbitJoL">
                </div>
            `);

            $("#creditLimitContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="vndCrlimitValueSW" id="vndCrlimitValueSW" class="form-control pointer-cursor" onclick="extractDetails_vend(1, 'Vcrlimit')" readonly>
                    <input type="hidden" name="vndCrlimitValue" id="vndCrlimitValue">
                    <input type="hidden" name="VendorcrlimitID" id="VendorcrlimitID">
                </div>
            `);
            $("#drcrContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="dt_cr_bal" id="dt_cr_bal" class="form-control pointer-cursor"  placeholder="0.00"  readonly onclick="showvendorledger()">
                    <input type="hidden" name="vdt_cr_bal" id="vdt_cr_bal">
                </div>
            `);
            $("#balanceContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="hidden" class="form-control" name="balance_vend" id="balance_vend" placeholder="0.00" readonly>
                    <input type="text" class="form-control" name="balance_vend_Sw" id="balance_vend_Sw" placeholder="0.00" readonly>
                </div>
            `);
        }
        else if (headName == "MATERIAL SUPPLIER") {
            $("#creditLimitContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="crlim" id="crlim" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="supplierDetailModels(1, 'suplrCreditLimit_dtls')">
                    <input type="hidden" name="Suplrcrlim" id="Suplrcrlim">
                    <input type="hidden" name="suplr_ovralid" id="suplr_ovralid">
                </div>
            `);
            $("#drcrContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="dcbal" id="dcbal" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2"onclick="showSupplierledger()">
                    <input type="hidden" name="suplr_dcbal" id="suplr_dcbal">
                </div>
            `);

            $("#inprocessContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="inprocessAmntS" id="inprocessAmntS" placeholder="0.00" autocomplete="off" readonly onclick="supplierDetailModels(3, 'detailsView')" data-toggle="modal" data-target="#myModal2">
                    <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                    <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                    <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                    <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                    <input type="hidden" name="adjPen" id="adjPen" value="" class="form-control">
                    <input type="hidden" name="jrnlExpPen" id="jrnlExpPen" value="" class="form-control">
                    <input type="hidden" name="DirDbPen" id="DirDbPen" value="" class="form-control">
                    <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                </div>
            `);
            $("#balanceContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" placeholder="0.00" autocomplete="off" readonly>
                </div>
            `);

        }
        else if (headName == "TRANSPORTER") {
            $("#creditLimitContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="cr_lmt" id="crlim_tr" class="form-control pointer-cursor" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(1, 'trnsCreditLimit_dtls')">
                    <input type="hidden" name="Trnsprtcrlim" id="Trnsprtcrlim">
                    <input type="hidden" name="Trnsprt_crlmtid" id="trnsid">
                </div>
            `);
            $("#drcrContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" name="dt_cr_bal" id="trandt_cr_bal" class="form-control pointer-cursor" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="showtransporterledger()">
                    <input type="hidden" name="trnsprt_dcbal" id="trnsprt_dcbal">
                </div>
            `);
            $("#inprocessContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="inprocessAmntT" id="inprocessAmntT" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal2" onclick="detialmodels(3, 'detailsView')">
                    <input type="hidden" class="form-control" name="pendingtoAsignT" id="pendingtoAsignT" placeholder="approved but not paied" readonly>
                    <input type="hidden" class="form-control" name="pendingtoApproveT" id="pendingtoApproveT" placeholder="Raised  but not approved" readonly>
                    <input type="hidden" name="bankimportT" id="bankimportT" value="" class="form-control">
                    <input type="hidden" name="inpamST" id="inpamST" value="" class="form-control">
                    <input type="hidden" name="adjPenT" id="adjPenT" value="" class="form-control">
                    <input type="hidden" name="jrnlExpPenT" id="jrnlExpPenT" value="" class="form-control">
                    <input type="hidden" name="DirDbPenT" id="DirDbPenT" value="" class="form-control">
                    <input type="hidden" name="chqReqapvednotcnclT" id="chqReqapvednotcnclT" value="" class="form-control">
                </div>
            `);
            $("#balanceContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="balnceAmntTrnsprt" id="balnceAmntTrnsprt" placeholder="0.00" autocomplete="off" readonly>
                </div>
            `);
        }
        else if (headName == "EPC DEBTORS" || headName == "MANUFACTURE DEBTORS" || headName == "MEDICAL DEBTOR") {
            $("#creditLimitContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="crdlmt" id="crdlmt" placeholder="0.00" autocomplete="off" readonly onclick="showhistory()">
                    <input type="hidden" name="epc_crlmtid" id="epc_crlmtid">
                </div>
            `);  
            $("#drcrContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="crdtbal" id="crdtbal" placeholder="0.00" autocomplete="off" readonly onclick="showledger()">
                </div>
            `);
            $("#inprocessContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="inprsamt" id="inprsamt" placeholder="0.00" autocomplete="off" readonly>
                </div>
            `);
            $("#balanceContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="blnce" id="blnce"
                        placeholder="0.00" autocomplete="off" readonly>
                </div>
            `);
        }
        else if (headName == "SALARY" || headName == "SALARY & EMPLOYEE WAGES" || headName == "EMPLOYEE ADVANCE" || headName == "MEDICAL ALLOWNCES" || headName == "HOUSE RENT ALLOWNCES" || headName == "SPECIAL ALLOWENCES") {
            $("#creditLimitContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="crdlmt_emp" id="crdlmt_emp" placeholder="0.00" autocomplete="off" readonly>
                </div>
            `);
            $("#drcrContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="dbtcdtblncchk" id="dbtcdtblncchk" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal" onclick="showempledger_emp()">
                    <input type="hidden" name="dbtcdtblnc" id="dbtcdtblnc">
                </div>
            `);
            $("#inprocessContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control pointer-cursor" name="inprogamnt" id="inprogamnt" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal"
                        <?php if (isset($_GET['id'])) { ?>
                            onclick="edtshowinprocessrcd('', 'alledInprocessDetails')"
                        <?php } else { ?>
                            onclick="showinprocessrcd('', 'allInprocessDetails')"
                        <?php } ?>>                
                    <input type="hidden" name="pendingtoApprove" id="pendingtoApprove">
                    <input type="hidden" name="bankimport" id="bankimport">
                    <input type="hidden" name="pendingtoAsignDtls" id="pendingtoAsignDtls">
                </div>
            `);
            $("#balanceContainer").html(`
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="avalamnt" id="avalamnt" placeholder="0.00" autocomplete="off" readonly>
                </div>
            `);
        }else {
            $("#creditLimitContainer").html("");
            $("#drcrContainer").html("");
            $("#inprocessContainer").html("");
            $("#balanceContainer").html("");
        }


        if (headId !== "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
                type: "POST",
                data: { othrhead: headId },
                success: function(response) {
                    //console.log("AJAX response:", response); // Debug output
                    $("#credit_to").html(response);
                    $("#credit_to").trigger('change.select2');
                },
                error: function(xhr, status, error) {
                    $("#credit_to").html("<option value=''>Error loading payee list</option>");
                }
            });
        } else {
            $("#credit_to").html("<option value=''>--- Select ---</option>");
        }
    });
    
    // ================= PROJECT CHANGE =================
    $('#project').on('change', function () {
        let projectId = $(this).val();
        $('#subproject').html('<option>Loading...</option>');
        if (projectId !== '') {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
                type: "POST",
                data: { project_id: projectId },
                success: function (response) {
                   // console.log("AJAX response:", response); // <-- DEBUG
                    $('#subproject').html(response);
                    $('#subproject').trigger('change.select2');
                },
                error: function () {
                    $('#subproject').html('<option>Error loading sub projects</option>');
                }
            });
            
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: projectId
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                type: 'POST',
                success: function(response) {
                    $("#Loader").html('');

                    // Parse the JSON response
                    var parsedResponse = JSON.parse(response);

                    // ==========================================
                    // 1. PROJECT DETAILS (From ProjectDtls array)
                    // ==========================================
                    $("#subprj_value").val(parsedResponse.ProjectDtls.project_value);
                    $("#SprjCrL").val(parsedResponse.ProjectDtls.credit_amount);
                    $("#SprjCrLId").val(parsedResponse.ProjectDtls.CrLimitID);
                    $("#sprjOveralCollection").val(parsedResponse.ProjectDtls.totalCollAmt);

                    // ==========================================
                    // 2. THE MAIN TOTALS (From totals array)
                    // ==========================================
                    // Your A, B, C, D metrics
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026

                    // The Overall Balances
                    $("#subprj_Incvalue").val(parsedResponse.totals.GrandTotSuprjBalance);
                    $("#subprj_Incvalue_SW").val(parsedResponse.totals.GrandTotSuprjBalance_SW);

                    // The Dr/Cr Balances
                    $("#sprjDRCRbalance").val(parsedResponse.totals.sprjWiseDRCRBalance);
                    $("#sprjDRCRbalance_sw").val(parsedResponse.totals.sprjWiseDRCRBalance_sw);

                    // Total Paid Amount (Mapped to our new G_ApprovedAssignment variable)
                    $("#sprjOveralPaidAmount").val(parsedResponse.totals.G_ApprovedAssignment);

                    // ==========================================
                    // 3. DEBUG LEDGER SAVING (For Note 2!)
                    // ==========================================
                    // Instead of just saving the supplier arrays, we now save the ENTIRE debug ledger 
                    // to sessionStorage. This way, when the user clicks on A, B, C, or D, you can 
                    // easily pull this data to show them the exact Request IDs in your HTML modal/table!
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                }
            });
        } else {
            $('#subproject').html('<option value="">Pick A Sub Project</option>');
        }
    });

    //get account deatils 
    $("#account_id").on("change", function () {
        let accountId = $(this).val();
        //alert("Selected Account ID: " + accountId);
        $("#account_name, #bank_branch, #acc_type, #max_limit, #acc_operator").val("");
        if (accountId !== "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
                type: "POST",
                dataType: "json",
                data: { account_id: accountId },
                success: function (res) {
                    //console.log("Server response:", res);
                    if (res.status === "success") {
                        $("#account_name").val(res.acc_name);
                        $("#bank_branch").val(res.bank_branch);
                        $("#acc_type").val(res.acc_type);                   
                        $("#acc_operator").val(res.acc_operator);
                        $("#patty_operator_id").val(res.acc_operator_id);
                        $("#oper_nm_id").val(res.oper_nm_id);
                        $("#oper_name").val(res.oper_name);
                        $("#max_limit").val(res.max_limit);                       
                        $("#organisation").val(res.organisation);
                        $("#project").val(res.pname);
                        $("#subproject").val(res.spname);
                        $("#org_id").val(res.org_id);
                        $("#prj_id").val(res.prj_id);
                        $("#sub_id").val(res.subprj_id);
                        $("#available_balance").val(res.available_balance);
                        $("#inprocess_amount").val(res.inprocess_amount);
                        $("#approve_amount").val(res.used_amount);                       
                        $('#available_balance_for_validation').val(res.available_balance_for_validation);

                       // ---------- PROJECT ----------
                    if (parseInt(res.prj_id) > 0) {
                        $('#project').hide().next('.select2-container').hide();
                        $('#project_name').val(res.pname).show();

                        $('#prj_id').val(res.prj_id);
                        loadSubProjectsByProject(res.prj_id, res.subprj_id);
                    } else {
                        $('#project_name').hide();
                        $('#project').show().next('.select2-container').show();
                        //loadProjectsByOrg(res.org_id);
                    }


                    // ---------- SUB PROJECT ----------
                    if (res.subprj_id && parseInt(res.subprj_id) > 0) {
                        $('#subproject').hide().next('.select2-container').hide();
                        $('#subproject_name').val(res.spname).show();
                        $('#sub_id').val(res.subprj_id);
                    } else {
                        $('#subproject_name').hide();
                        $('#subproject').show().next('.select2-container').show();
                        
                        if (res.prj_id) {
                            loadSubProjectsByProject(res.prj_id);
                        } else {
                            $('#subproject').html('<option value="">Pick A Sub Project</option>');
                        }
                    }
                        //loadProjectsByOrg(res.org_id);
                    } else {
                        Swal.fire("Error", res.message, "error");
                    }
                },
                error: function (xhr) {
                    Swal.fire("AJAX Error", xhr.responseText, "error");
                }
            });
        }
    });
});
$(document).on("change", "#credit_to", function () {
    var headName = $("#othrhead option:selected").text().trim();
    if (headName === "MATERIAL SUPPLIER") {
        getCrPrj();
    }
});
</script>
<script>
$('#paysbmt').off('click').on('click', function (e) {
    e.preventDefault();
    // Step 1: validate
    if (!validatePattyCashForm()) {
        return false;
    }
    // Step 2: confirmation alert
    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to submit this Petty Cash request?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Submit',
        cancelButtonText: 'No, Go Back',
        reverseButtons: true
    }).then((result) => {

        // Step 3: if YES → submit
        if (result.isConfirmed) {
            var form = $('#pattyCashForm');
            var formData = new FormData(form[0]);
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/submit_patty_cash_request.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                beforeSend: function () {
                    $('#paysbmt').prop('disabled', true);
                },
                success: function (res) {
                    console.log(res);
                    $('#paysbmt').prop('disabled', false);

                    if (res.status === 'success') {
                        Swal.fire({
                            title: 'Success',
                            text: res.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href =
                                "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/pattycash_payment_list.php?lo_type=my";
                        });
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                },
                error: function (xhr) {
                    $('#paysbmt').prop('disabled', false);
                    Swal.fire('AJAX Error', xhr.responseText, 'error');
                }
            });

        }
        // Step 4: if NO → nothing happens
    });
});
</script>
<script>
function loadSubProjectsByProject(projectId, selectedSub = '') {
    $('#subproject').html('<option value="">Loading...</option>');
    if (!projectId) {
        $('#subproject').html('<option value="">Pick A Sub Project</option>');
        return;
    }
    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
        type: "POST",
        data: { project_id: projectId },
        success: function (response) {
           // console.log("AJAX response received:\n\n" + response);
            $('#subproject').html(response).trigger('change.select2');

            if (selectedSub) {
                $('#subproject').val(selectedSub).trigger('change');
            }
        },
        error: function () {
            $('#subproject').html('<option>Error loading sub projects</option>');
        }
    });
}
</script>
<script>
function validatePattyCashForm() {
    let isValid = true;
    let missingFields = [];
    
    // clear old errors
    $('.is-invalid').removeClass('is-invalid');
    function invalidate(el,fieldName) {
        if (el.prop('readonly') || el.prop('disabled')) return;

        if (el.hasClass('select2')) {
            el.next('.select2-container')
              .find('.select2-selection')
              .addClass('is-invalid');
        } else {
            el.addClass('is-invalid');
        }
        missingFields.push(fieldName); 
        isValid = false;
    }
    /* =========================
    : REQUIRED FIELDS
    ========================= */

    if (!$('#pattycash_reqfor').val()) invalidate($('#pattycash_reqfor'),'Payment Request For');
    if (!$('#payment_type').val()) invalidate($('#payment_type'),'Payment Type');
    if (!$('#account_id').val()) invalidate($('#account_id'),'Account Number');
    let projectVal = $('#project').is(':visible') ? $('#project').val() : $('#project_name').val();
    if (!projectVal) invalidate($('#project'),'Project');

    let subprojectVal = $('#subproject').is(':visible') ? $('#subproject').val() : $('#subproject_name').val();
    if (!subprojectVal) invalidate($('#subproject'),'Sub Project');

    if (!$('#othrhead').val()) invalidate($('#othrhead'),'Head');
    if (!$('#credit_to').val()) invalidate($('#credit_to'),'Payment Credit To');
    //if (!$('input[name="utr_no"]').val().trim()) invalidate($('input[name="utr_no"]'),'UTR Number');
    //if (!$('input[name="payment_snap"]').val()) invalidate($('input[name="payment_snap"]'),'Payment Snapshot');
    if (!$('input[name="telegram_attchment"]').val()) invalidate($('input[name="telegram_attchment"]'),'Telegram Attachment');
    if (!$('textarea[name="remark"]').val()) invalidate($('textarea[name="remark"]'),'Remark');
    if (!$('#reqAmnt').val().trim()) invalidate($('#reqAmnt'),'Request Amount');
    if (!$('#expense_tgt_dt').val()) {invalidate($('#expense_tgt_dt'), 'Expense Submission Target Date');}

    // If any required field missing -> Show list of field names
    if (!isValid) {
        let fieldList = missingFields.map(field => `<li>${field} is required</li>`).join('');
        Swal.fire({
            title: 'Validation Error',
            icon: 'warning',
            html: `<div style="text-align: left;">
                    <p>Please fix the following errors:</p>
                    <ul style="color: red;">${fieldList}</ul>
                   </div>`,
            confirmButtonColor: "#35551bff"
        });
        return false;
    }

    const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
    // Select the file inputs
    let telegramAttach = $('input[name="telegram_attchment"]')[0];
    let otherAttach = $('input[name="other_attchmnet"]')[0];

    // Validate Telegram Approval Attachment
    if (telegramAttach.files.length > 0) {
        let filePath = telegramAttach.value;
        if (!allowedExtensions.exec(filePath)) {
            invalidate($('input[name="telegram_attchment"]'));
            Swal.fire('Invalid File', 'Telegram Attachment must be an image (JPG or PNG).', 'error');
            return false;
        }
    }

    if (otherAttach.files.length > 0) {
        if (!allowedExtensions.exec(otherAttach.value)) {
            invalidate($('input[name="other_attchmnet"]'));
            Swal.fire('Invalid File', 'Other Attachment must be an image (JPG or PNG).', 'error');
            return false;
        }
    }
    /* =========================
    : REQUEST AMOUNT
    ========================= */
    let maxLimit = parseFloat($('#max_limit').val()) || 0;
    let inProcess = parseFloat($('#inprocess_amount').val()) || 0;
    let reqAmount = parseFloat($('#reqAmnt').val()) || 0;
    let used_amount = parseFloat($('#approve_amount').val()) || 0;   
    let availAmt = parseFloat($('#available_balance_for_validation').val()) || 0;
    let prj_balance = $('#subprj_Incvalue').val();

    // empty
    if (!reqAmount) {
        invalidate($('#reqAmnt'));
        return false;
    }
    // zero or negative
    if (reqAmount <= 0) {
        invalidate($('#reqAmnt'));
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Amount',
            text: 'Request amount must be greater than zero.'
        });
        return false;
    }
    // exceeds allowed amount (max limit - inprocess)
    if (reqAmount > maxLimit) {
        invalidate($('#reqAmnt'));
        Swal.fire({
            icon: 'warning',
            title: 'Limit Exceeded',
            html: `<b>Request Amount</b> Cannot Exceed the Remaining Limit.<br><br>
                <b>Max Limit:</b> ₹${maxLimit}<br>`
        });
        return false;
    }
    /* =========================
    : EXPENSE TARGET DATE VALIDATION
    ========================= */
    let expenseDate = $('#expense_tgt_dt').val();
    if (expenseDate) {
        let selectedDate = new Date(expenseDate);
        let today = new Date();

        today.setHours(0, 0, 0, 0);
        selectedDate.setHours(0, 0, 0, 0);

        let maxDate = new Date(today);
        maxDate.setDate(maxDate.getDate() + 14);

        if (selectedDate < today) {
            invalidate($('#expense_tgt_dt'), 'Expense Submission Target Date');
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Date',
                text: 'Expense Submission Target Date cannot be before today.'
            });
            $('#expense_tgt_dt').focus();
            return false;
        }
        if (selectedDate > maxDate) {
            invalidate($('#expense_tgt_dt'), 'Expense Submission Target Date');
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Date',
                html: 'Expense Submission Target Date cannot be more than <b>15 days</b> from today.'
            });
            $('#expense_tgt_dt').focus();
            return false;
        }
    }
    /* =========================
    : DEBIT BALANCE CONFIRMATION
    ========================= */
    let head = parseInt($('#othrhead').val());
    let debitBalance = 0;

    // Get Debit/Credit Balance based on Head ID
    if (head == 1) { // Material Supplier
        debitBalance = parseFloat($('#suplr_dcbal').val()) || 0;
    } else if (head == 2) { // Work Vendor
        debitBalance = parseFloat($('#vdt_cr_bal').val()) || 0;
    } else if (head == 3) { // Transporter
        debitBalance = parseFloat($('#trnsprt_dcbal').val()) || 0;
    } else if (head == 11 || head == 12 || head == 70) { // Debtors
        debitBalance = parseFloat($('#crdtbal').val()) || 0;
    } else if (head == 38 || head == 65 || head == 66 || head == 67 || head == 78 || head == 161) { // Salary Heads
        debitBalance = parseFloat($('#dbtcdtblnc').val()) || 0;
    }
    /* =========================
    CONFIRMATIONS
    ========================= */
    let projectBalanceExceeded = Number(reqAmount) > Number(prj_balance);
    let hasDebitBalance = debitBalance > 0;

    // Project Balance confirmation
    if (projectBalanceExceeded) {
        $('#reqAmnt').css("border", "2px solid #ec1313");
        $('#subprj_Incvalue_SW').css("border", "2px solid #ec1313");
        let confirmProject = confirm(
            "Are you sure? Request Amount is greater than Project Balance Amount.\n\nStill want to raise the request?"
        );
        if (!confirmProject) {
            $('#reqAmnt').focus();
            return false;
        }
    }
    // Debit Balance confirmation
    if (hasDebitBalance) {
        let confirmDebit = confirm("The party currently has a Debit Balance.\n\nAre you sure we will disburse the funds to the party?");
         if (head == 1) { // Material Supplier
            $('#suplr_dcbal').focus();
        } else if (head == 2) { // Work Vendor
            $('#vdt_cr_bal').focus();
        } else if (head == 3) { // Transporter
            $('#trnsprt_dcbal').focus();
        } else if (head == 11 || head == 12 || head == 70) { // Debtors
            $('#crdtbal').focus();
        } else if (head == 38 || head == 65 || head == 66 || head == 67 || head == 78 || head == 161) { // Salary Heads
            $('#dbtcdtblnc').focus();
        }
    }
    return true;
}
</script>
<script>
$(document).on('change input', 'select, input, textarea', function () {
    $(this).removeClass('is-invalid');
    if ($(this).hasClass('select2')) {
        $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
    }
});
$(document).on('select2:select', '.select2', function () {
    $(this).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
});

function showledger() {
    var client_nm = $("#credit_to").val();
    var from_date = "2000-01-01";
    var to_date = new Date().toISOString().split("T")[0];
    var orgns = 1000;

    if (!client_nm) {
        $('#crdtbal').val('');
        return;
    }
    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/util.php",
        type: "POST",
        data: {
            action: "showledgerstmt",
            cust_id: client_nm,
            from_date: from_date,
            to_date: to_date,
            orgns: orgns
        },
        beforeSend: function () {
            $("#getinp").html("<center>Loading...</center>");
        },
        success: function (res) {
            $("#getinp").html(res);
            $("#getinpModal").modal("show");

            setTimeout(function () {
                $("#getinpModal").find("button, a").filter(function () {
                    return /pdf|excel|print/i.test($(this).text().trim());
                }).hide();
            }, 100);
        },
        error: function (xhr, status, err) {
            $("#getinp").html("<div class='text-danger text-center'>Error loading ledger.</div>");
        }
    });
}

$(document).on("click", "#crdlmt", function () {
    showhistory();
});

 function showhistory() {
    var customer = $('#credit_to').val();

    if (customer == "") {
        $("#historyModalBody").html("");
        return;
    }

    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_debtor_creditlimit.php",
        type: "POST",
        data: {
            history: customer
        },
        dataType: "html",
        beforeSend: function () {
            $("#historyModalBody").html(
                '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
            );
        },
        success: function (res) {
            console.log(res);
            $("#historyModalBody").html(res);
            $("#historyModal").modal("show");
        },
        error: function () {
            $("#historyModalBody").html(
                '<div class="alert alert-danger">Unable to load credit limit history.</div>'
            );
            $("#historyModal").modal("show");
        }
    });
}
</script>



