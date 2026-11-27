<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once '../../../new_header.php';
require_once('../../../workflownotif.php');
require_once('../../../approvalmatrixfunction.php');
?>
<div id="page-wrapper" style="overflow:hidden;">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">Add Discounting
                    <span class="float-right list_icon mt-1">
                        <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form class="form-row" method="POST" enctype="multipart/form-data" action="discounting_function.php" id="discountForm">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="organisation">Organisation</label>
                                    <select name="organisation" class="form-control select2" id="organisation">
                                        <option value="">-- Select Organisation --</option>
                                        <?php
                                        $organisation_list = mysqli_query($con, "SELECT DISTINCT x.orgnz_id, o.organisation FROM fin_rxil_financer AS x INNER JOIN prj_organisation AS o ON o.id = x.orgnz_id WHERE x.status=1 ORDER BY `organisation` ASC");
                                        if (mysqli_num_rows($organisation_list) > 0) {
                                            while ($org = mysqli_fetch_object($organisation_list)) {
                                                $selected = (isset($orgnz_id) && $org->orgnz_id == $orgnz_id) ? 'selected' : '';
                                                echo "<option value='{$org->orgnz_id}' $selected>{$org->organisation}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <small id="organisation_error" style="color: red; display: none;">Please select an organisation.</small>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="financer">Financer</label>
                                    <select name="financer" class="form-control select2" id="financer" onchange="fetch_finance_data();">
                                        <option value=""></option>
                                    </select>
                                    <small id="financer_error" style="color: red; display: none;">Please select a financer.</small>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <label for="limit">Financer Limit</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit" id="limit" readonly>
                                </div>

                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="limit_val">Financer Limit Used/Limit Assigned</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit_used" id="limit_used" readonly>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <label for="limit_process">Financer Limit In Process</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit_process" id="limit_process" readonly>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                                <label for="limit_avail">Financer Limit Available</label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="limit_available" id="limit_available" value="0.00" readonly>
                                </div>

                            </div>
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="project">Project</label>
                                    <select name="project" class="form-control select2" id="project" onchange="get_subproject();prjChangeFun(); get_particular_users_list();">
                                    </select>
                                    <small id="project_error" style="color: red; display: none;">Please select a Project.</small>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="subproject">Sub project</label>
                                    <select name="subproject" id="subproject" class="form-control select2" onchange="get_particular_users_list();">
                                        <option value=""></option>
                                    </select>
                                    <small id="subproject_error" style="color: red; display: none;">Please select a Sub project.</small>
                                </div>
                            </div>

                            <!-- Newly added Sreedhar-->
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="totvendorpaid">Project Value </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control" name="subprj_value" id="subprj_value" placeholder="0.00" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="prjnm">Project Credit Limit <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="SprjCrL" id="SprjCrL" onclick="extractDetails('creditLimitview', 'SubPrjCrlView')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="SprjCrLId" id="SprjCrLId" readonly>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="totvendorpaid">Project Debit/Credit Balance </label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="sprjDRCRbalance_sw" id="sprjDRCRbalance_sw" onclick="extractDetails('', 'sprjDRCRDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="sprjDRCRbalance" id="sprjDRCRbalance" readonly> <!----Subproject wise total Collection Amount--->
                                    <input type="hidden" class="form-control" name="sprjOveralCollection" id="sprjOveralCollection" readonly> <!----Subproject wise total Collection Amount--->
                                    <input type="hidden" class="form-control" name="sprjOveralPaidAmount" id="sprjOveralPaidAmount" readonly> <!---- Subproject Wise total paid Amount ='2' --->
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="prjnm">Inprocess Amount (Project Wise) <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="text" class="form-control pointer-cursor" name="totInprcesAmntSubprjwise" id="totInprcesAmntSubprjwise" onclick="extractDetails('', 'sprjDtlsview')" data-toggle="modal" data-target="#myModal2" readonly>
                                    <input type="hidden" class="form-control" name="totPenPayreqSubprjWise" id="totPenPayreqSubprjWise" readonly> <!----Payment Request Pending Sub-project Wise--->
                                    <input type="hidden" class="form-control" name="H_PendingChequeEntry" id="H_PendingChequeEntry" readonly> <!----Cheque Entry Pending Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="I_ApprovedChequeEntryNotIssued" id="I_ApprovedChequeEntryNotIssued" readonly> <!----Cheque Entry aprpoved but not Issued Project  Wise //Newly did 16-04-2026--->
                                    <input type="hidden" class="form-control" name="totPenPayAsignSubprjWise" id="totPenPayAsignSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                    <input type="hidden" class="form-control" name="totPenBankImpSubprjWise" id="totPenBankImpSubprjWise" readonly> <!----Payment Request Approve but not Asssign--->
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" style="margin-bottom: 15px;">
                                <label for="sprjnmb">Project Balance <span class="field_mandatory">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                    <input type="hidden" class="form-control" name="subprj_Incvalue" id="subprj_Incvalue" placeholder="0.00" readonly>
                                    <input type="text" class="form-control" name="subprj_Incvalue_SW" id="subprj_Incvalue_SW" placeholder="0.00" readonly>
                                    <small id="projectBlanace_error" style="color: red; display: none;">Project balance Needed.</small>
                                </div>
                            </div>
                            <!-- End of New added sreedhar -->



                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="req_amount">Request Amount</label>
                                    <input type="text" class="form-control" name="req_amount" id="req_amount" readonly>
                                </div>
                                <div id="error_message" style="color: red; display: none;"></div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="credit_days">Credit Days</label>
                                    <input type="text" class="form-control" name="credit_days" id="credit_days" onkeypress="return isNumber(event)">
                                    <small id="credit_days_error" style="color: red; display: none;">Please enter a valid number.</small>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-4 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="description">Message :</label>
                                    <textarea name="description" id="description" class="form-control w-100" rows="2"></textarea>
                                    <small id="message_error" style="color: red; display: none;">Please enter your message here...</small>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="attachment">Attachment <span style="color:blue;">(multiple attachment) </span></label>

                                    <input type="file" class="form-control" name="attach[]" id="attach" accept=".jpg,.jpeg,.png,.doc,.pdf,.xlsx,.xls,.csv" multiple>
                                    <i style="color:#c35d5d">Accepted Attachment formats (.jpeg,.jpg,.png,.pdf,.doc,.docx,.xls,.xlsx,.csv )</i><br>
                                    <small id="attach_error" style="color: red; display: none;">Kindly Choose an Attachment</small>
                                </div>
                            </div>

                            <!-- new one -->
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h5 class="border-bottom fw-bolder mb-3">Invoice Details:</h5>
                                <div class="form-group">
                                    <div class="d-flex flex-wrap align-items-center gap-3">
                                        <!-- Invoice Details For Label -->
                                        <label for="supplier" class="fw-bold mb-0">Invoice Details For:</label>

                                        <!-- Radio Buttons -->
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="form-check form-check-inline mb-0">
                                                <input type="radio" id="supplier" name="invoiceDetails" value="1" checked class="form-check-input">
                                                <label for="supplier" class="form-check-label">Supplier</label>
                                            </div>
                                            <div class="form-check form-check-inline mb-0">
                                                <input type="radio" id="vendor" name="invoiceDetails" value="2" class="form-check-input">
                                                <label for="vendor" class="form-check-label">Vendor</label>
                                            </div>
                                            <div class="form-check form-check-inline mb-0">
                                                <input type="radio" id="transporter" name="invoiceDetails" value="3" class="form-check-input">
                                                <label for="transporter" class="form-check-label">Transporter</label>
                                            </div>
                                            <small id="invoiceDetails_error" class="text-danger d-block" style="display:none;">Please select any radio</small>
                                        </div>

                                        <!-- Select Field -->
                                        <div class="flex-shrink-1" style="min-width: 250px; max-width: 400px;">
                                            <select name="inv_name" id="inv_name_1" class="form-control inv_name select2" data-index="1" onchange="all_datadetails();">
                                                <option value="">Select</option>
                                            </select>
                                            <span class="text-danger d-block mt-1" style="color:#c35d5d;">
                                                (Based on organisation, project, sub-project and invoice type)
                                            </span>
                                            <small id="invoicename_error" class="text-danger d-block" style="display:none;">
                                                Please select invoice name according to invoice type
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- For Supplier only -->
                            <div id="suppler_details">
                                <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12" style="padding:5px;">
                                    <label for="note" style="color:red"> ** Note :</label>
                                    <label for="" style="color:blue">Invoice Amount = </label> <label style="color:darkred"> ( </label> Get Invoice Amount from Invoice Number <label style="color:darkred"> ) </label> <label style="color: #1cbb0e;"> , </label>
                                    <label for="" style="color:blue">Trade Inorocess Amount = </label> <label style="color:darkred"> ( </label> RXIL Discounting Amount which is Not Canceled Or Rejected and Not Paid <label style="color:darkred"> ) </label> <label style="color: #1cbb0e;"> , </label>
                                    <label for="" style="color:blue">Trade Paid Amount = </label> <label style="color:darkred"> ( </label> RXIL Discounting Amount which Approved and Paid <label style="color:darkred"> ) </label> <label style="color: #1cbb0e;"> , </label>
                                    <label for="" style="color:blue">Balance Amount = </label> <label style="color:darkred"> ( </label> Trade Inprocess Amount <label style="color:red"> + </label> Trade Paid Amount <label style="color:red"> + </label>LC Inprocess Amount <label style="color:red"> + </label>LC Paid Amount) </label> <label style="color:red"> - </label> <label style="color: #1cbb0e;"> ( </label> Invoice Amount <label style="color: #1cbb0e;"> ) </label> <label style="color:darkred"> ) </label><br>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-striped append_feild" id="quantity">
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th class="text-center">Slno</th>
                                                    <th class="text-center">Invoice No</th>
                                                    <th class="text-center">Invoice Amount</th>
                                                    <th class="text-center">Trade Inprocess Amount</th>
                                                    <th class="text-center">Trade paid Amount</th>
                                                    <th class="text-center">LC Inprocess Amount</th>
                                                    <th class="text-center">LC paid Amount</th>
                                                    <th class="text-center">Invoice Balance Amount</th>
                                                    <th class="text-center">Request Amount</th>
                                                    <th class="text-center">
                                                        <button class="btn btn-primary btn-xs add_append_button">+</button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="tbody_dtls">

                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="9" class="text-right"><strong>Total Amount:</strong></td>
                                                    <td>
                                                        <div class="input-group" style="width: 100%;">
                                                            <input type="text" name="total_amount" id="total_amount" class="form-control" value="" readonly>
                                                        </div>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                                <span id="no_invoice_error" style="display:none; color:red;"></span>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!--tranpoter -->
                            <div class="col-lg-12 col-md-12" id="tansptr_details">
                                <div class="table-responsive">
                                    <table class="table table-striped append_feild" id="quantity">
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center">Slno</th>
                                                <th class="text-center">Invoice No</th>
                                                <th class="text-center">Amount</th>
                                                <th class="text-center">Inprocess Amount</th>
                                                <th class="text-center">Paid Amount</th>
                                                <th class="text-center">Available Amount</th>
                                                <th class="text-center">Request Inv Amount</th>
                                                <th class="text-center">
                                                    <button class="btn btn-primary btn-xs add_append_button">+</button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbody_dtls_transport">
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="6" class="text-right"><strong>Total Amount:</strong></td>
                                                <td>
                                                    <div class="input-group" style="width: 100%;">
                                                        <input type="text" name="total_amount" id="total_amount" class="form-control" value="" readonly>
                                                    </div>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <span id="no_invoice_error" style="display:none; color:red;"></span>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>

                            <!-- // 11-05-2026 #Sreedhar Changed hear from New -->
                            <!--Vendor -->
                            <div class="col-lg-12 col-md-12" id="vnder_details">
                                <div class="AllTotalJoDtails"></div>
                                <small class="text-danger" style="margin: auto;font-weight: bold;text-align: right;display: block; ">
                                    JO Balance = (JO Credit Limit + Selected Invoice Value) - (JO In-Process Amount + JO Paid Amount)
                                </small>
                                <small class="text-primary" style="margin: auto;font-weight: bold;text-align: right;display: block; ">
                                    If the JO Balance is greater than the JO Trade Value, the JO Balance will be set to the JO Trade Amount.
                                </small>
                                <div class="table-responsive" style=" overflow-y: auto;">
                                    <table class="table table-striped append_feild invoiceTables" id="quantity" style="min-width: 1100px;">
                                        <thead class="bg-dark text-white">
                                            <tr>
                                                <th style="width:50px;" class="text-center">Slno</th>
                                                <th style="width:120px;" class="text-center">Invoice No</th>
                                                <th style="width:150px;" class="text-center">Invoice Amount</th>
                                                <th style="width:150px;" class="text-center">Invoice Inprocess Amount</th>
                                                <th style="width:150px;" class="text-center">Invoice Paid Amount</th>
                                                <th style="width:150px;" class="text-center">Invoice Available Amount</th>
                                                <th style="width:120px;" class="text-center">JO Number</th>
                                                <th style="width:150px;" class="text-center">Request Inv Amount</th>
                                                <th style="width:50px;" class="text-center">
                                                    <button type="button" class="btn btn-primary btn-xs add_append_button">+</button>
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody id="tbody_dtls_vendor">
                                            <!-- dynamic rows -->
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <td colspan="7" class="text-end">
                                                    <strong>Total Amount:</strong>
                                                </td>

                                                <td colspan="2">
                                                    <input type="text" name="total_amount" id="total_amount" class="form-control" value="" readonly>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <span id="no_invoice_error" style="display:none; color:red;"></span>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <input type="submit" name="itemsbmt" id="itemsbmt" class="btn btn-success mr-2" style="float: right;margin-top: 10px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- modal Invoice No wise-->
<div class="modal fade" id="reqAmountDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Select PO Amount AND Invoice Number </h4>
            </div>
            <div class="modal-body" id="req_amount_modal_body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>PO No</th>
                            <th>PO Amount</th>
                            <th>PO Trade Amount</th>
                            <th>In Process</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Request</th>
                        </tr>
                    </thead>
                    <tbody id="poTableBody"></tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" align="right"><b>Total</b></td>
                            <td>
                                <input type="text" id="total_req_amount" class="form-control" readonly>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="applyPoAmount()">Apply</button>
            </div>
        </div>
    </div>
    <div id="Loader"></div>
</div>
<!-- modal -->
<div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">PO Details</h4>
            </div>
            <div class="modal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="poopenmodal_amnt" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">PO Amount Details</h4>
            </div>
            <div class="modal-body">
                <div class="loader">
                    Your request is processing.....please wait
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!-- Sreedhar Modals for the Project Creidt Limit and other  -->
<!-- First Modal -->
<div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: #fafafa;">
            <div class="modal-header">
                <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="invdtlmodhead"></h4>
            </div>
            <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Second Modal -->
<div class="modal fade" id="myModal69" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close clear" data-dismiss="modal" aria-label="Close">&times;</button>
                <h4 class="modal-title" id="invdtlmodhead3"></h4>
            </div>
            <div class="modal-body" style="padding-top: 0px" id="invdtlmodbdy3"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger clear" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End hear Sreedhar Modals for the Project Creidt Limit and other  -->

<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Sreedhar New Script  -->
<script>
    function prjChangeFun(vndr, prjid) {
        var prjid = $('#project').val();
        if (prjid != "") {

            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'getProjectReportValueNew',
                    p_id: prjid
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
                    $("#totInprcesAmntSubprjwise").val(parsedResponse.totals.A_GrandTotalPending);
                    $("#totPenPayreqSubprjWise").val(parsedResponse.totals.B_PendingRequests);
                    $("#H_PendingChequeEntry").val(parsedResponse.totals.H_PendingChequeEntry); //Newly did 16-04-2026
                    $("#I_ApprovedChequeEntryNotIssued").val(parsedResponse.totals.I_ApprovedChequeEntryNotIssued); //Newly did 16-04-2026
                    $("#totPenBankImpSubprjWise").val(parsedResponse.totals.C_PendingBankingImport);
                    $("#totPenPayAsignSubprjWise").val(parsedResponse.totals.D_PendingAssignment);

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
                    sessionStorage.setItem("financial_debug_ledger", JSON.stringify(parsedResponse.debug_ledger));
                }
            });
        } else {
            $("#subprj_value").val('');
            $("#SprjCrL").val('');
            $("#SprjCrLId").val('');
            $("#sprjOveralCollection").val('');
            $("#totInprcesAmntSubprjwise").val('');
            $("#totPenPayreqSubprjWise").val('');
            $("#H_PendingChequeEntry").val('');
            $("#I_ApprovedChequeEntryNotIssued").val('');
            $("#totPenBankImpSubprjWise").val('');
            $("#totPenPayAsignSubprjWise").val('');
            $("#subprj_Incvalue").val('');
            $("#subprj_Incvalue_SW").val('');
            $("#sprjDRCRbalance").val('');
            $("#sprjDRCRbalance_sw").val('');
            $("#sprjOveralPaidAmount").val('');

        }
    }

    function extractDetails(usrtype, clickedInputField) {
        var p_no = $('#project').val();

        var action = "";
        var variable1 = '';
        var variable2 = '';
        var variable3 = '';
        var variable4 = '';
        var variable5 = '';
        var variable6 = '';
        var variable7 = '';

        if (clickedInputField != 'getSubdetails') {
            $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        } else {
            $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
            $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
        }

        if (clickedInputField == 'SubPrjCrlView') {
            action = "SubPrjCrlView";
            variable1 = $('#SprjCrLId').val();
            variable2 = p_no;

        } else if (clickedInputField == 'sprjDtlsview') {
            action = "sprjDtlsview";
            variable1 = p_no;
            variable3 = $("#totInprcesAmntSubprjwise").val();
            variable4 = $("#totPenPayreqSubprjWise").val();
            variable5 = $("#totPenPayAsignSubprjWise").val();
            variable6 = $("#totPenBankImpSubprjWise").val();
            variable2 = $('#H_PendingChequeEntry').val();
            variable7 = $('#I_ApprovedChequeEntryNotIssued').val();

        } else if (clickedInputField == 'sprjDRCRDtlsview') {
            action = "sprjDRCRDtlsview";
            variable1 = p_no;
            variable3 = $('#sprjOveralCollection').val(); //this varible name are not realted to it's name
            variable4 = $('#sprjDRCRbalance').val(); //this varible name are not realted to it's name
            variable5 = $('#sprjOveralPaidAmount').val(); //this varible name are not realted to it's name            

        } else if (clickedInputField == 'getSubdetails') {
            action = "getSubdetails";
            variable1 = p_no;
            variable3 = usrtype;
        }
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: action,
                variable1: variable1,
                variable2: variable2,
                variable3: variable3,
                variable4: variable4,
                variable5: variable5,
                variable6: variable6,
                variable7: variable7,
            },

            success: function(res) {
                if (clickedInputField == 'getSubdetails') {
                    $("#invdtlmodhead3").html("Details view ");
                    $("#invdtlmodbdy3").empty().html(res);
                } else {
                    $("#invdtlmodbdy").empty().html(res);
                    if (clickedInputField == "SubPrjCrlView") {
                        $("#invdtlmodhead").html('Project Credit Limit Details');
                    } else if (clickedInputField == "sprjDtlsview") {
                        $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                    } else if (clickedInputField == 'jobodervalue') {
                        $("#invdtlmodhead").html('Job Oder Details View ');
                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                        $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                    }
                }

            }
        });
    }

    function DetailsViewofThis(Types, category) {
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        var vnd_id = '';
        var JoId = "";
        var invType = $('input[name="invoiceDetails"]:checked').val() || 0;
        if (invType == '2') {
            vnd_id = $("#inv_name_1").val();
            if ($("#joNo").length) {
                JoId = $("#joNo").val();
            }
        }
        var p_no = $('#project').val();
        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofThis',
                subAction: category,
                p_no: p_no,
                sp_no: '',
                vnd_id: vnd_id,
                JoId: JoId,
                bmsid: '',
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }

    function DetailsViewofDis(Types, category) {
        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
        var vnd_id = '';
        var JoId = "";
        var invType = $('input[name="invoiceDetails"]:checked').val() || 0;
        if (invType == '2') {
            vnd_id = $("#inv_name_1").val();
            if ($("#joNo").length) {
                JoId = $("#joNo").val();
            }
        }
        var p_no = $('#project').val();
        $("#invdtlmodhead3").html(Types);
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
            type: "POST",
            data: {
                action: 'DetailsViewofDis',
                subAction: category,
                p_no: p_no,
                sp_no: '',
                vnd_id: vnd_id,
                JoNo: JoId,
            },
            success: function(res) {
                $("#invdtlmodbdy3").html(res);
            }
        });
    }



    function fethAllJoDetials(orgId, prjId, sprjId, vndId) {

        if (vndId != '') {
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'fethAllJoDetials',
                    orgId: orgId,
                    prjId: prjId,
                    sprjId: sprjId,
                    vndId: vndId
                },
                beforeSend: function() {
                    $("#Loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader"
                        style="position: fixed; left:0; right:0; margin:0 auto;">
                        </div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">

                            <image x="0px" y="0px"
                            width="70px"
                            height="70px"

                            xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />

                        </svg>

                    </div>
                `);
                },

                cache: false,
                success: function(html) {
                    $("#Loader").html('');
                    $(".AllTotalJoDtails").html(html);
                },
                error: function(xhr, status, error) {
                    $("#Loader").html('');
                    console.error(status + " - " + error);
                    $(".AllTotalJoDtails").html(`
                    <div class="alert alert-danger text-center">
                        Failed to load Job Order details.
                    </div>
                `);
                }
            });
        } else {
            $(".AllTotalJoDtails").html(`
                    <div class="alert alert-danger text-center">
                        Please select Vendor .
                    </div>
                `);
        }
    }


    $(document).ready(function() {
        function updatePresentReqAmount() {

            let joWiseTotal = {};
            $('.invoiceTables tbody tr').each(function() {
                let jobNo = $(this).find('.invoiceJobNo').val();
                let reqAmt = parseFloat($(this).find('.reqinvamount').val()) || 0;
                if (jobNo) {
                    jobNo = jobNo.toString().trim();
                    if (!joWiseTotal[jobNo]) {
                        joWiseTotal[jobNo] = 0;
                    }
                    joWiseTotal[jobNo] += reqAmt;
                }
            });
            $('.present_reqAmountSumry').val('0.00');
            $('.joSummaryRow').each(function() {
                let currentJobNo = $(this).find('.jobodrNoSumry').val();
                if (!currentJobNo) return;
                currentJobNo = currentJobNo.toString().trim();
                if (joWiseTotal.hasOwnProperty(currentJobNo)) {
                    $(this).find('.present_reqAmountSumry').val(joWiseTotal[currentJobNo].toFixed(2));

                } else {
                    $(this).find('.present_reqAmountSumry').val('0.00');
                }
            });
        }
        $(document).on('keyup change', '.reqinvamount', function() {
            updatePresentReqAmount();
        });

        $(document).on('click', '.remove_field', function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
            updatePresentReqAmount();
        });

        $(document).on('click', '.invoiceJobNo', function(event) {
            event.preventDefault();
            let joNo = $(this).val();
            if (!joNo) {
                alert('Please Select Job Order Number First!');
                return;
            }

            $("#invdtlmodbdy").html('Please wait...');
            $("#invdtlmodhead").html('Loading...');
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment_includes/joborder_details.php",
                data: {
                    jobid: joNo
                },
                beforeSend: function() {
                    $("#Loader").html(`
                    <div id="preloader-background">
                        <div id="circle-loader"
                            style="position: fixed; left:0; right:0; margin:0 auto;">
                        </div>
                        <svg id="centre-logo" width="0.833in" height="0.931in">
                            <image x="0px" y="0px" width="70px" height="70px"
                            xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
                        </svg>
                    </div>
                `);
                },
                success: function(html) {
                    $("#Loader").html('');
                    $("#invdtlmodhead").html('Job Order Details');
                    $("#invdtlmodbdy").html(html);
                    $("#myModal2").modal('show');
                }
            });
        });


        $(document).on('click', '.joTradeValueSumry', function(event) {
            event.preventDefault();
            let row = $(this).closest('tr');
            let joNo = row.find('.jobodrNoSumry').val();
            let joValue = row.find('input[name="JobOrderTotValue[]"]').val();
           
            if (!joNo) return;
            $.ajax({
                type: 'POST',
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                data: {
                    action: 'JoValueClassfificatoin',
                    joNo: joNo,
                    joValue: joValue
                },
                success: function(html) {
                    $("#invdtlmodhead").html('Job Order Value Classification Details');
                    $("#invdtlmodbdy").html(html);
                    $("#myModal2").modal('show');
                }
            });
        });

        $(document).on('click', '.joInpAmountSumry', function(event) {
            event.preventDefault();
            let row = $(this).closest('tr');
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                type: "POST",
                data: {
                    // The below one is Commented beucase of the overall clculation 
                    action: "JoWiseDetailsViewTrade",
                    vnd_id: $('#inv_name_1').val(),
                    j_o_no: row.find('.jobodrNoSumry').val(),
                    vendrPayreqpending: row.find('.vendrPayreqpending').val(),
                    directDbtReqPeindg: row.find('.directDbtReqPeindg').val(),
                    resButNotApprv: row.find('.JObReqPendingAmountVSumry').val(),
                    penToAssign: row.find('.AssignPendingAmountVenJobSumry').val(),
                    penToBankingImport: row.find('.TotPendingBnkImprtSumry').val(),
                    totInprocessAmount: row.find('.joInpAmountSumry').val(),
                    variable1: ''
                    
                    // action : "JoWiseDetailsView",
                    // vnd_id: $('#inv_name_1').val(),
                    // j_o_no: row.find('.jobodrNoSumry').val(),
                    // resButNotApprv : row.find('.vendrPayreqpending').val(), // Total Payment request pending Jo wise
                    // penToAssign : row.find('.AssignPendingAmountVenJobSumry').val(), // Total amount Assignment Pending Jo wise
                    // penToBankingImport : row.find('.TotPendingBnkImprtSumry').val(), // Banking import pending jo wise
                    // totInprocessAmount :  row.find('.joInpAmountSumry').val(),// Total inprocess amount Jo Wise
                    // variable2 : row.find('.directDbtReqPeindg').val(), // Total pending direct debit payment amount Jo Wise
                    // variable3 : row.find('.JObReqPendingAmountVSumry').val(), // Total pending Discounting payment amount Jo Wise
            
                },

                beforeSend: function() {
                    $("#invdtlmodhead").html('Please Wait...');
                    $("#invdtlmodbdy").html('Loading...');
                },

                success: function(res) {
                    $("#invdtlmodhead").html('Job Order Wise : Trade Total In-process Amount');
                    $("#invdtlmodbdy").html(res);
                    $('#myModal2').modal('show');
                }
            });
        });

    });
</script>
<!--  sreedhar new script end hear-->


<script>
    $("#organisation").change(function() {
        $("#project").html('<option value="">-- Select Project --</option>');
        $("#subproject").html('<option value="">-- Select Sub-Project --</option>');
        $("#financer").html('<option value="">-- Select Financer --</option>');

        $("#inv_name_1").html('<option value="">Select</option>');
        $("#inv_name_1").val('').trigger('change');

        $("#limit").val('0.00');
        $("#limit_used").val('0.00');
        $("#limit_process").val('0.00');
        $("#limit_available").val('0.00');
        $("#req_amount").val('');
        $("#total_amount").val('');
        $("#error_message").hide();
        $("#req_amount").css('border', '1px solid #ccc');

        //--Fetch New Data
        get_financer();
        get_project();
    });

    //---For Financer 
    function get_financer() {
        $('#expired_msg').hide();
        var orgname = $('#organisation').val();
        if (orgname != '') {
            $.ajax({
                url: "function_ajax.php",
                type: "POST",
                data: {
                    action: "Financer_Dtls",
                    orgname: orgname
                },
                success: function(response) {
                    // CORRECTED: Use .html() to insert the <option> tags
                    $("#financer").html(response);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            $("#financer").html('<option value="">-- Select Financer --</option>');
        }
    }

    //--For Project 
    function get_project() {
        var organnm = $('#organisation').val();
        if (organnm !== '') {
            $.ajax({
                url: "function_ajax.php",
                data: {
                    action: "Project_Dtls",
                    organnm: organnm
                },
                type: 'POST',
                success: function(data) {
                    var sd = $.trim(data);
                    $("#project").html(sd);
                }
            });
        }
        //get_subproject();
    }

    //-- For Sub Project
    function get_subproject() {
        var pname = $('#project').val();
        if (pname != '') {
            $.ajax({
                url: "function_ajax.php",
                data: {
                    action: "SubProject_Dtls",
                    prj_id: pname
                },
                type: 'POST',
                success: function(data) {
                    var sd = $.trim(data);
                    $("#subproject").html(sd);
                }
            });
        } else {
            $("#subproject").html('<option value="">-- Select Sub Project --</option>');
        }
    }


    //---For Limit, Limit Used/Limit Assigned, Limit In Process, Limit Available
    function fetch_finance_data() {
        var fincerId = $('#financer').val();
        var orgId = $('#organisation').val();

        if (fincerId != '') {
            $.ajax({
                url: "function_ajax.php",
                type: 'POST',
                data: {
                    action: "finance_Calculation_data_Dtls",
                    fincerId: fincerId,
                    orgId: orgId,
                    discId: ''
                },
                dataType: 'json',
                success: function(response) {
                    if (response) {
                        $("#limit").val(response.limit || '0.00');
                        $("#limit_process").val(response.limit_process || '0.00');
                        $("#limit_used").val(response.limit_used || '0.00');

                        calculate_available_limit();
                    } else {
                        console.error('Invalid response from the server.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: " + error);
                }
            });
        } else {
            $("#limit").val('0.00');
            $("#limit_process").val('0.00');
            $("#limit_used").val('0.00');
        }
    }

    //===Calculate available amount 
    function calculate_available_limit() {
        var limit = parseFloat($("#limit").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_used = parseFloat($("#limit_used").val().replace(/[₹, ]/g, '').trim()) || 0;
        var limit_process = parseFloat($("#limit_process").val().replace(/[₹, ]/g, '').trim()) || 0;

        var available_limit = limit - (limit_used + limit_process);
        //var available_limit = limit - limit_process;

        $("#limit_available").val(available_limit.toFixed(2));
    }

    //====getting details of all calculation 
    function all_datadetails() {
        var discId = '';
        var invType = $('input[name="invoiceDetails"]:checked').val() || 0;
        var organisation = $('#organisation').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var finnacer = $('#financer').val();
        var inv_name_1 = $('#inv_name_1').val();
        $.ajax({
            url: 'get_discounting_clcutn_dtls_ajax.php',
            type: 'POST',
            dataType: 'html',
            data: {
                action: "listed_data_for_additionPart",
                organisation: organisation,
                finnacer: finnacer,
                project: project,
                subproject: subproject,
                inv_type: invType,
                disc_id: discId,
                inv_name: inv_name_1
            },
            beforeSend: function() {
                /* var loadingRow = '<tr><td colspan="11" class="text-center" style="padding:20px; font-weight:bold; color:#555;">' +
                				'<i class="fa fa-spinner fa-spin" style="font-size:24px;"></i><br>Loading Details...</td></tr>';
                
                if (invType == '1') {
                	$('#tbody_dtls').html(loadingRow);
                } else {
                	$('#tbody_dtls_vendor').html(loadingRow);
                } */
            },
            success: function(response) {
                if (invType == '1') {
                    if (response.trim() !== "") {
                        $('#tbody_dtls').html(response);
                    } else {
                        $('#tbody_dtls').empty(); // for clean
                    }
                } else if (invType == '2') {
                    if (response.trim() !== "") {
                        $('#tbody_dtls_vendor').html(response);
                    } else {
                        $('#tbody_dtls_vendor').empty(); // for clean
                    }
                    fethAllJoDetials(organisation, project, subproject, inv_name_1);
                } else if (invType == '3') {
                    if (response.trim() !== "") {
                        $('#tbody_dtls_transport').html(response);
                    } else {
                        $('#tbody_dtls_transport').empty(); // for clean
                    }
                }

                if ($.fn.select2) {
                    $('.select2').select2();
                }
                updateTotalAmount();
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + error);
            }
        });

    }

    //========= fetch Invoice Name / Bank List
    function get_particular_users_list() {
        const organ = $('#organisation').val();
        const project = $('#project').val();
        const subproject = $('#subproject').val();

        const selectedType = $('input[name="invoiceDetails"]:checked').val() || '1';

        if (organ && project) {
            $.ajax({
                url: 'function_ajax.php',
                type: 'POST',
                data: {
                    action: "Particular_type_Dtls",
                    invoice_type: selectedType,
                    organ: organ,
                    project: project,
                    subproject: subproject
                },
                success: function(response) {
                    const dropdown = $('#inv_name_1');
                    dropdown.empty();
                    dropdown.append(response);

                    // If using Select2, refresh it
                    if ($.fn.select2) {
                        dropdown.trigger('change');
                    }
                },
                error: function() {
                    console.log('Error fetching invoice names.');
                }
            });
        } else {
            $('#inv_name_1').html('<option value="">Select</option>');
        }
    }
    //=== Get Invoice Name/ Particular type id AND Clear Previous Data
    $('input[name="invoiceDetails"]').on('change', function() {

        toggleTableVisibility();

        const selectedType = $(this).val();

        //-DATA CLEAR LOGIC
        if (selectedType == 1) {
            $('#tbody_dtls_vendor').empty();
            $('#tbody_dtls_transport').empty();
        } else if (selectedType == 2) {
            $('#tbody_dtls').empty();
            $('#tbody_dtls_transport').empty();
        } else if (selectedType == 3) {
            $('#tbody_dtls').empty();
            $('#tbody_dtls_vendor').empty();
        } else {
            $('#tbody_dtls').empty();
            $('#tbody_dtls_vendor').empty();
            $('#tbody_dtls_transport').empty();
        }

        //-Total Amount reset
        $('#total_amount').val('');
        $('#req_amount').val('');
        updateTotalAmount();
        updateSerialNumbers();
        get_particular_users_list();
    });

    //===== For Supplier, Vender , Transporter 
    function toggleTableVisibility() {
        var invType = $('input[name="invoiceDetails"]:checked').val();

        // 11-05-2026 #Sreedhar
        if (invType == 1) {
            // Supplier
            $('#suppler_details').show();
            $('#vnder_details').hide();
            $('#tansptr_details').hide();
        } else if (invType == 2) {
            $('#suppler_details').hide();
            $('#vnder_details').show();
            $('#tansptr_details').hide();
        } else if (invType == 3) {
            $('#suppler_details').hide();
            $('#vnder_details').hide();
            $('#tansptr_details').show();
        } else {
            $('#suppler_details').hide();
            $('#vnder_details').hide();
            $('#tansptr_details').hide();
        }
    }

    //===== ADD MORE BUTTON LOGIC ---
    $(document).ready(function() {
        toggleTableVisibility();
        all_datadetails();
        //var rowCount = 1; 
        $(".add_append_button").click(function(e) {
            e.preventDefault();

            var organisation = $('#organisation').val();
            var project = $('#project').val();
            var subproject = $('#subproject').val();
            var inv_name = $('#inv_name_1').val();
            var inv_type = $('input[name="invoiceDetails"]:checked').val();

            // Validate that main fields are selected
            if (!organisation || !project || !inv_name) {
                alert("Please select Organisation, Project and Invoice details first.");
                return;
            }

            $.ajax({
                url: "function_ajax.php",
                type: "POST",
                data: {
                    action: "get_invoice_list_options",
                    organisation: organisation,
                    project: project,
                    subproject: subproject,
                    inv_name: inv_name,
                    inv_type: inv_type
                },
                success: function(responseOptions) {

                    // --- NEW DYNAMIC ID CALCULATION START ---
                    if (inv_type == 1) {
                        var tableBodyId = "#tbody_dtls";
                    } else if (inv_type == 2) {
                        var tableBodyId = "#tbody_dtls_vendor";
                    } else if (inv_type == 3) {
                        var tableBodyId = "#tbody_dtls_transport";
                    }

                    var maxId = 0;
                    $(tableBodyId).find('.inv_no').each(function() {
                        var currentIdStr = $(this).attr('id');
                        if (currentIdStr) {
                            var num = parseInt(currentIdStr.replace('inv_no', ''));
                            if (!isNaN(num) && num > maxId) maxId = num;
                        }
                    });
                    var rowCount = maxId + 1;

                    // --- CALCULATION END ---
                    var newRow = '';
                    if (inv_type == 1) {
                        // --- SUPPLIER ROW STRUCTURE ---
                        newRow = `
								<tr id="append_row_${rowCount}">
									<td class="text-center serial_no"></td>
									<td>
										<div class="form-group" style="width: 100%;">
											<select name="inv_no[]" class="form-control inv_no select2" id="inv_no${rowCount}" data-rowid="${rowCount}">
												${responseOptions} 
											</select>
											<small id="inv_no_error_${rowCount}" class="inv_no_error" style="color: red; display: none;">Invoice number is required.</small>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
										<input type="text" name="invc_amount[]" class="form-control invc_amount" id="invc_amount${rowCount}" autocomplete="off" value="" readonly>
										<input type="hidden" name="invc_id[]" class="form-control invc_id" id="invc_id${rowCount}" autocomplete="off" value="" readonly>
										<input type="hidden" name="challan_dt[]" class="form-control challan_dt" id="challan_dt${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
										<input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="lc_inprocess_amnt[]" class="form-control lc_inprocess_amnt" id="lc_inprocess_amnt${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="lc_paid_amnt[]" class="form-control lc_paid_amnt" id="lc_paid_amnt${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="form-group" style="width: 100%;">
											<input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount${rowCount}" autocomplete="off" value="" readonly>
										</div>
									</td>
									<td>
										<div class="input-group" style="width: 100%;">
											<input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount${rowCount}" autocomplete="off" onkeypress="return isNumber(event)" readonly placeholder="Click hear">
										</div>
										<small id="reqinvamount_error_${rowCount}" class="reqinvamount_error" style="color: red; display: none;">Amount field may not be blank.</small>
										<div id="reqinverror_message_${rowCount}" class="reqinverror_message" style="color: red; display: none;"></div>
                                        <input type="hidden" name="po_data_json[]" id="po_meta_${rowCount}" value="">
									</td>
									<td class="text-center">
										<button class="btn btn-danger btn-xs remove_field" type="button" style="margin-top:3px;">X</button>
									</td>
								</tr>`;

                        $("#suppler_details #tbody_dtls").append(newRow);

                    } else if (inv_type == 3) {
                        newRow = `
							<tr id="append_row_${rowCount}">
								<td class="text-center serial_no"></td>
								<td>
									<div class="form-group" style="width: 100%;">
										<select name="inv_no[]" class="form-control inv_no select2" id="inv_no${rowCount}" data-rowid="${rowCount}">
											${responseOptions}
										</select>
										<small id="inv_no_error_${rowCount}" class="inv_no_error" style="color: red; display: none;">Required</small>
									</div>
								</td>
								<td><div class="form-group"><input type="text" name="amount[]" class="form-control amount" id="amount${rowCount}" readonly></div></td>
								<td><div class="form-group"><input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount${rowCount}" readonly></div></td>
								<td><div class="form-group"><input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount${rowCount}" readonly></div></td>
								<td><div class="form-group"><input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount${rowCount}" readonly></div></td>
								<td>
									<div class="input-group">
									<input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount${rowCount}" onkeypress="return isNumber(event)" placeholder="Enter Request Amount"></div>
									<small class="reqinvamount_error" style="color:red;display:none;">Required</small>
									<div id="reqinverror_message_${rowCount}" class="reqinverror_message" style="color:red;display:none;"></div>
								</td>
								<td class="text-center"><button class="btn btn-danger btn-xs remove_field">X</button></td>
							</tr>`;

                        $("#tbody_dtls_transport").append(newRow);
                    } else if (inv_type == '2') {
                        newRow = `
                            <tr id="append_row_${rowCount}" class="invoiceRow">
                                <td class="text-center serial_no"></td>
                                <td>
                                    <div class="form-group" style="width:100%;">
                                        <select name="inv_no[]" class="form-control inv_no select2" id="inv_no${rowCount}" data-rowid="${rowCount}">
                                            ${responseOptions}
                                        </select>
                                        <small id="inv_no_error_${rowCount}" class="inv_no_error" style="color:red;display:none;"> Required </small>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="amount[]" class="form-control amount" id="amount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" name="inprocessamount[]" class="form-control inprocessamount" id="inprocessamount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" name="paidamount[]" class="form-control paidamount" id="paidamount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" name="availableamount[]" class="form-control availableamount" id="availableamount${rowCount}" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control pointer-cursor invoiceJobNo" name="invoiceJobNo[]" id="invoiceJobNo${rowCount}" placeholder="Job Order Number" data-toggle="modal" data-target="#myModal2" readonly>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="text" name="reqinvamount[]" class="form-control reqinvamount" id="reqinvamount${rowCount}" onkeypress="return isNumber(event)" placeholder="Enter Request Amount">
                                    </div>
                                    <small id="reqinvamount_error_${rowCount}" class="reqinvamount_error" style="color:red;display:none;"> Required </small>
                                    <div id="reqinverror_message_${rowCount}" class="reqinverror_message" style="color:red;display:none;"> </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-xs remove_field"> X </button>
                                </td>
                            </tr>
                        `;
                        $("#tbody_dtls_vendor").append(newRow);
                    }

                    // Initialize Select2 for the new element
                    $("#inv_no" + rowCount).select2();

                    updateSerialNumbers();
                    filterInvoiceDropdowns();
                    updateTotalAmount();
                },
                error: function() {
                    alert("Error fetching invoice list.");
                }
            });
        });

        // --- REMOVE ROW LOGIC ---
        $(document).on('click', '.remove_field', function() {
            var clickedRow = $(this).closest('tr');
            if (!$(this).prop('disabled')) {
                clickedRow.remove();
                updateSerialNumbers();
                filterInvoiceDropdowns();
                updateTotalAmount();
                // Assuming you have a function to calculate total request amount
                //if(typeof updateTotalAmount === "function") { updateTotalAmount(); }
            }
        });

    });

    //===== INVOICE DROPDOWN CHANGE LOGIC ---
    /* $(document).on('change', '.inv_no', function() {
    	var rowId = $(this).attr('id').replace('inv_no', '');
    	filterInvoiceDropdowns();
    	get_invoice_data(rowId); //Fetch data for this specific row
    }); */
    $(document).on('change', '.inv_no', function() {
        var rowId = $(this).attr('id').replace('inv_no', '');

        // --- Clear previous data immediately ---
        $('#reqinvamount' + rowId).val('');
        $('#po_meta_' + rowId).val('');

        $('#invc_amount' + rowId).val('');
        $('#inprocessamount' + rowId).val(''); // Trade Inprocess
        $('#paidamount' + rowId).val(''); // Trade Paid
        $('#lc_inprocess_amnt' + rowId).val(''); // LC Inprocess
        $('#lc_paid_amnt' + rowId).val(''); // LC Paid
        $('#availableamount' + rowId).val('');

        //Reset border color if it was red due to validation
        $('#reqinvamount' + rowId).css('border', '1px solid #ccc');
        // --------------------------------------------------

        filterInvoiceDropdowns();
        get_invoice_data(rowId);
        updateTotalAmount();
    });

    //====== Update Serial Numbers (1, 2, 3...)
    function updateSerialNumbers() {
        $('#suppler_details tbody tr').each(function(index) {
            $(this).find('.serial_no').text(index + 1);
        });

        // 2. Reset Vendor/Transporter Table (Count from 1)
        // $('#tansptr_vnder_details tbody tr').each(function(index) {
        //     $(this).find('.serial_no').text(index + 1);
        // });

        // 11-05-2026 #Sreedhar
        $('#tansptr_details tbody tr').each(function(index) {
            $(this).find('.serial_no').text(index + 1);
        });
        $('#vnder_details tbody tr').each(function(index) {
            $(this).find('.serial_no').text(index + 1);
        });
    }

    //====== Filter Dropdowns (Prevent Duplicate Selection)
    function filterInvoiceDropdowns() {
        var selectedValues = [];

        // Get all selected values
        $('.inv_no').each(function() {
            var val = $(this).val();
            if (val) selectedValues.push(val);
        });

        // Disable those values in other dropdowns
        $('.inv_no').each(function() {
            var $currentSelect = $(this);
            var currentVal = $currentSelect.val();

            $currentSelect.find('option').each(function() {
                var $option = $(this);
                var optionVal = $option.val();

                if (!optionVal) return;

                // If value is selected elsewhere, disable it
                if (selectedValues.indexOf(optionVal) > -1 && optionVal != currentVal) {
                    $option.prop('disabled', true);
                } else {
                    $option.prop('disabled', false);
                }
            });

            // Refresh Select2 to show disabled state
            if ($currentSelect.hasClass("select2-hidden-accessible")) {
                $currentSelect.select2();
            }
        });
    }

    //===== Getting all select invoice amount total
    function updateTotalAmount() {

        var total = 0;

        //-Only sum VISIBLE rows. 
        $('.reqinvamount:visible').each(function() {
            var val = $(this).val().replace(/[₹, ]/g, '');
            var floatVal = parseFloat(val);
            if (!isNaN(floatVal)) {
                total += floatVal;
            }
        });

        var formattedTotal = total.toFixed(2);


        $('#req_amount').val(formattedTotal);
        $('input[name="total_amount"]').val(formattedTotal);
        // -------------------

        //--Validate against "Limit Available" immediately
        var limitAvailable = parseFloat($('#limit_available').val().replace(/[₹, ]/g, '')) || 0;

        if (total > limitAvailable) {
            $('#error_message').text('Total requested amount exceeds the available limit.').show();
            $('#req_amount').css('border', '1px solid red');
        } else {
            $('#error_message').hide();
            $('#req_amount').css('border', '1px solid #ccc');
        }
    }

    //===== Get Data for a Single Row (AJAX) invoice number wise
    function get_invoice_data(rowId) {
        //alert(rowId);
        var inv_num = $("#inv_no" + rowId).val();
        var inv_type = $('input[name="invoiceDetails"]:checked').val();
        var organisation = $('#organisation').val();
        var project = $('#project').val();
        var subproject = $('#subproject').val();
        var financer = $('#financer').val();
        var inv_name = $('#inv_name_1').val();
        var discId = $('#discId').val();

        if (inv_num == '') {
            $("#invc_amount" + rowId).val('');
            $("#po_no" + rowId).val('');
            $("#amount" + rowId).val('');
            $("#availableamount" + rowId).val('');
            $("#reqinvamount" + rowId).val('');
            return;
        }

        $.ajax({
            url: "function_ajax.php",
            type: "POST",
            dataType: "json",
            data: {
                action: "fetch_single_invoice_details",
                inv_num: inv_num,
                inv_type: inv_type,
                organisation: organisation,
                project: project,
                subproject: subproject,
                financer: financer,
                inv_name: inv_name,
                discId: discId
            },
            success: function(response) {
                if (response) {
                    if (inv_type == '2') {
                        $("#amount" + rowId).val(response.amount);
                        $("#invoiceJobNo" + rowId).val(response.joborderNo);
                        $("#availableamount" + rowId).val(response.availableamount);
                        $("#inprocessamount" + rowId).val(response.inprocess);
                        $("#paidamount" + rowId).val(response.paid);
                    } else {
                        $("#invc_amount" + rowId).val(response.inv_amount);
                        $("#invc_id" + rowId).val(response.invc_id);
                        $("#challan_dt" + rowId).val(response.challan_dt);
                        $("#amount" + rowId).val(response.amount);
                        $("#inprocessamount" + rowId).val(response.inprocess);
                        $("#paidamount" + rowId).val(response.paid);
                        $("#lc_inprocess_amnt" + rowId).val(response.lc_inprocess_amnt);
                        $("#lc_paid_amnt" + rowId).val(response.lc_paidAmnt);
                        $("#availableamount" + rowId).val(response.availableamount);
                    }
                    // Optional: Recalculate global totals
                    updateTotalAmount();

                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + error);
            }
        });
    }
    // ===============INPUT EVENT (Handles Validation for Vendor/Transporter)===
    $(document).on('keyup input', '.reqinvamount', function() {
        var inv_type = $('input[name="invoiceDetails"]:checked').val();

        // Only for Vendor (Type 2) or Transporter (Type 3)
        if (inv_type != 1) {
            var row = $(this).closest("tr");
            var currentInput = $(this);

            var errorDiv = currentInput.closest('td').find('.reqinverror_message');

            // --- CHECK IF INVOICE IS SELECTED ---
            var selectedInvoice = row.find('.inv_no').val();

            if (selectedInvoice === "" || selectedInvoice === null || selectedInvoice === undefined) {
                currentInput.val('');
                alert("Please select an Invoice Number for this row first.");
                return;
                /* errorDiv.text("Please select an Invoice first.").show();
                currentInput.css('border', '1px solid red');
                return;  */
            }
            var reqAmount = parseFloat(currentInput.val().replace(/[₹, ]/g, '')) || 0;
            var amount = parseFloat(row.find(".amount").val().replace(/[₹, ]/g, '')) || 0;
            var available = parseFloat(row.find(".availableamount").val().replace(/[₹, ]/g, '')) || 0;


            //-- Reset State (Hide error initially)
            errorDiv.hide().text("");
            currentInput.css('border', '1px solid #ccc');

            // Validation 1: Cannot exceed Total Invoice Amount
            if (reqAmount > amount) {
                currentInput.val('');
                errorDiv.text("Exceeds Invoice Amount.").show();
                currentInput.css('border', '1px solid red');
            }
            // Validation 2: Cannot exceed Available Balance
            else if (reqAmount > available) {
                currentInput.val('');
                errorDiv.text("Exceeds Available Balance.").show();
                currentInput.css('border', '1px solid red');
            }

            // #Sreedhar 14-05-2026 i want hear that jo summery validation 
            if (inv_type == '2') {
                let joNo = row.find('.invoiceJobNo').val();
                if (joNo) {
                    let summaryRow = $('.joSummaryRow').filter(function() {
                        return $(this).find('.jobodrNoSumry').val() == joNo;
                    });

                    if (summaryRow.length > 0) {

                        let joBalanceStr = summaryRow.find('.joBalanceAmountSumry').val() || "0";
                        let joBalance = parseFloat(joBalanceStr.replace(/[₹, ]/g, '')) || 0;

                        let projectedTotal = 0;

                        // Loop through every input that has the class 'reqinvamount'
                        $('.reqinvamount').each(function() {
                            let rowJoNo = $(this).closest('tr').find('.invoiceJobNo').val();

                            // If this input belongs to the Job Order we are checking, add its value
                            if (rowJoNo == joNo) {
                                let amountStr = $(this).val() || "0";
                                let amount = parseFloat(amountStr.replace(/[₹, ]/g, '')) || 0;
                                projectedTotal += amount;
                            }
                        });

                        // Validation check
                        if (projectedTotal > joBalance) {
                            currentInput.val('');
                            alert("Exceeds JO Balance. Available: " + joBalance + " -- Total Requested: " + projectedTotal);

                            if (typeof errorDiv !== 'undefined') {
                                errorDiv.text("Exceeds JO Balance. Available: " + joBalance).show();
                            }
                            currentInput.css('border', '1px solid red');
                            return;
                        } else {
                            currentInput.css('border', '');
                            if (typeof errorDiv !== 'undefined') {
                                errorDiv.hide();
                            }
                        }
                    }
                }
            }



            if (typeof updateTotalAmount === "function") {
                updateTotalAmount();
            }
        }
    });
</script>
<script>
    //===== Get Invoice Details wise POPup 
    $(document).on('click', '.reqinvamount', function() {
        var inv_type = $('input[name="invoiceDetails"]:checked').val();

        if (inv_type == 1) { // Only for Supplier
            var row = $(this).closest('tr');
            var selectElement = row.find('.inv_no');
            var row_no = selectElement.attr('id').replace('inv_no', '');
            var inv_no = selectElement.val();
            var inv_text = selectElement.find('option:selected').text();
            var organisation = $('#organisation').val();
            var project = $('#project').val();
            var subproject = $('#subproject').val();
            var invc_id = $('#invc_id' + row_no).val();

            if (!inv_no) {
                alert("Please select an Invoice Number first.");
                return;
            }

            // Open Modal
            $('#reqAmountDetailsModal').modal('show');
            $('#reqAmountDetailsModal').data('row-id-number', row_no);
            $('#reqAmountDetailsModal .modal-title').text('Select PO Amount For Invoice: ' + inv_text);
            $('#poTableBody').html('<div class="text-center p-3"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');

            $.ajax({
                url: "Get_invoicewise_po_details_ajax.php",
                type: "POST",
                data: {
                    action: "get_invoice_popup_details",
                    inv_no: inv_no,
                    row_no: row_no,
                    inv_type: inv_type,
                    orgId: organisation,
                    suplrId: $('#inv_name_1').val(),
                    invc_id: invc_id,
                    prjId: project,
                    subprjId: subproject
                },
                success: function(response) {
                    $('#poTableBody').html(response);

                    // --- PRE-FILL LOGIC: Check if we have saved data ---
                    var hiddenInputId = 'po_meta_' + row_no;
                    var storedJson = $('#' + hiddenInputId).val();

                    if (storedJson && storedJson.trim() !== "") {
                        try {
                            var savedPOs = JSON.parse(storedJson);
                            $.each(savedPOs, function(index, item) {
                                // Find the row where hidden input value matches saved PO ID
                                var targetInput = $('#poTableBody input[type="hidden"][value="' + item.po_id + '"]');

                                // The structure is name="po_details[i][po_id]"
                                targetInput.each(function() {
                                    if ($(this).attr('name').indexOf('[po_id]') !== -1) {
                                        var tr = $(this).closest('tr');
                                        tr.find('.po-check').prop('checked', true);
                                        tr.find('.po_reqamount').prop('readonly', false).val(item.amount);
                                    }
                                });
                            });
                            calculateModalTotal(); // Recalculate total
                        } catch (e) {
                            console.log("JSON Parse Error", e);
                        }
                    } else {
                        $('#total_req_amount').val('0.00');
                    }
                }
            });
        }
    });


    //======= Modal Interaction: Checkbox & Calculations =====
    $(document).on('change', '.po-check', function() {
        var row = $(this).closest('tr');
        var input = row.find('.po_reqamount');

        if ($(this).is(':checked')) {
            input.prop('readonly', false).val('').focus();
        } else {
            input.prop('readonly', true).val('0.00');
            input.css('border', '1px solid #ccc'); // Reset border color
            calculateModalTotal();
        }
    });

    $(document).on('keyup input', '.po_reqamount', function() {
        var row = $(this).closest('tr');
        var val = parseFloat($(this).val()) || 0;

        var balanceInput = row.find('.po_balance').val();
        var bal = parseFloat(balanceInput.replace(/,/g, '')) || 0;

        // Debugging: Check console to see values (Press F12 in browser)
        console.log("Req Amount:", val, "Available Balance:", bal);

        if (val > bal) {
            alert("Amount cannot exceed PO Balance: " + bal.toFixed(2));
            $(this).val('');
            $(this).css('border', '1px solid red');
        } else {
            $(this).css('border', '1px solid #ccc');
        }

        calculateModalTotal();
    });

    function calculateModalTotal() {
        var total = 0;
        $('.po-check:checked').each(function() {
            var val = parseFloat($(this).closest('tr').find('.po_reqamount').val()) || 0;
            total += val;
        });
        $('#total_req_amount').val(total.toFixed(2));
    }

    // ======= Apply Button Logic (Saves to Hidden Input) ---
    function applyPoAmount() {
        var rowId = $('#reqAmountDetailsModal').data('row-id-number');
        var checkedCount = $('.po-check:checked').length;

        //---Check if any PO is selected
        if (checkedCount === 0) {
            alert("Please select at least one PO.");
            return;
        }

        var totalReq = parseFloat($('#total_req_amount').val()) || 0;
        var mainBal = parseFloat($('#availableamount' + rowId).val().replace(/,/g, '')) || 0;

        //---Check Total vs Balance
        if (totalReq > mainBal) {
            alert("Total exceeds Invoice Available Balance (" + mainBal + ")");
            return;
        }

        var selectedPOs = [];
        var hasError = false;

        //--- selected POs
        $('.po-check:checked').each(function() {
            var row = $(this).closest('tr');
            var amountInput = row.find('.po_reqamount');

            // Get value and clean it
            var rawVal = amountInput.val();
            if (typeof rawVal === 'string') {
                rawVal = rawVal.replace(/,/g, '');
            }
            var cleanAmount = parseFloat(rawVal) || 0;

            // --- NEW VALIDATION: Check for 0 or Empty ---
            if (cleanAmount <= 0) {
                alert("Request Amount cannot be 0.00 or empty for selected POs.");

                amountInput.css('border', '1px solid red');
                amountInput.focus();

                hasError = true;
                return false;
            }

            // Remove red border if valid
            amountInput.css('border', '1px solid #ccc');
            // ---------------------------------------------

            var finalAmountString = cleanAmount.toFixed(2);

            selectedPOs.push({
                po_id: row.find('input[name*="[po_id]"]').val(),
                po_uniq_id: row.find('input[name*="[po_uniq_id]"]').val(),
                prjdisptch_uniq_id: row.find('input[name*="[prjdisptch_uniq_id]"]').val(),
                po_no: row.find('input[name*="[po_no]"]').val(),

                po_amount: row.find('input[name*="[po_amount]"]').val(),
                po_trade_amount: row.find('input[name*="[po_trade_amount]"]').val(),
                in_process: row.find('input[name*="[in_process]"]').val(),
                paid: row.find('input[name*="[paid]"]').val(),
                balance: row.find('input[name*="[balance]"]').val(),

                amount: finalAmountString
            });
        });

        // --- STOP if error flag was set
        if (hasError) {
            return;
        }

        // --- Update Visual Field in Main Table
        $('#reqinvamount' + rowId).val(totalReq.toFixed(2));

        // --- Update Existing Hidden Input with FULL JSON
        $('#po_meta_' + rowId).val(JSON.stringify(selectedPOs));

        // --- Close and Recalculate
        $('#reqAmountDetailsModal').modal('hide');

        if (typeof updateTotalAmount === "function") {
            updateTotalAmount();
        }
    }

    // ====== FORM SUBMISSION VALIDATION =====
    $('#discountForm').on('submit', function(e) {

        if ($('#organisation').val() == '') {
            alert("Please select an Organisation.");
            $('#organisation').focus(); // Focus on the empty field
            e.preventDefault();
            return false;
        }

        if ($('#financer').val() == '') {
            alert("Please select a Financer.");
            $('#financer').focus();
            e.preventDefault();
            return false;
        }

        if ($('#project').val() == '') {
            alert("Please select a Project.");
            $('#project').focus();
            e.preventDefault();
            return false;
        }
        if ($('#subproject').val() == '') {
            alert("Please select a Sub Project.");
            $('#subproject').focus();
            e.preventDefault();
            return false;
        }
        if ($('#credit_days').val() == '') {
            alert("Please Enter Credit Days.");
            $('#credit_days').focus();
            e.preventDefault();
            return false;
        }
        if ($('#description').val() == '') {
            alert("Please Enter Message .");
            $('#description').focus();
            e.preventDefault();
            return false;
        }

        // --- ATTACHMENT VALIDATION ---
        var fileInput = document.getElementById('attach');
        var fileErrorElement = $('#attach_error');
        var allowedExtensions = ['jpeg', 'jpg', 'png', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'csv'];
        var maxFileSize = 2 * 1024 * 1024; // 2 MB
        var fileErrors = [];
        fileErrorElement.hide().html('');

        if (fileInput.files.length === 0) {
            alert("Please Choose a Attachment File.");
            $('#attach').focus();
            e.preventDefault();
            return false;
        }

        //--Extension and Size
        if (fileInput.files.length > 0) {
            for (var i = 0; i < fileInput.files.length; i++) {
                var file = fileInput.files[i];
                var fileName = file.name;
                var fileExt = fileName.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExt)) {
                    fileErrors.push("File '" + fileName + "' has an invalid extension.");
                }
                if (file.size > maxFileSize) {
                    fileErrors.push("File '" + fileName + "' exceeds the maximum allowed size of 2 MB.");
                }
            }
        }

        //--- If there are file errors, stop submission
        if (fileErrors.length > 0) {
            var errorMsg = fileErrors.join('<br>');

            fileErrorElement.html(errorMsg).show();
            fileErrorElement.css('color', 'red');

            alert("Attachment Error:\n" + fileErrors.join('\n'));

            $('#attach').focus();
            e.preventDefault();
            return false;
        }

        var inv_type = $('input[name="invoiceDetails"]:checked').val();
        var rowCount = 0;
        var rowErrorFound = false;

        var selector = '';
        if (inv_type == 1) {
            selector = '#tbody_dtls tr';
        } else if (inv_type == 2) {
            selector = '#tbody_dtls_vendor tr';
        } else if (inv_type == 3) {
            selector = '#tbody_dtls_transport tr';
        }

        // 1. Loop through each row for basic A, B, C checks
        $(selector).each(function() {
            rowCount++;
            var row = $(this);
            row.find('.reqinvamount').css('border', '1px solid #ccc');
            row.find('.inv_no').next('.select2-container').css('border', '1px solid #aaa');

            // Get values
            var invNo = row.find('.inv_no').val();
            var reqAmtVal = row.find('.reqinvamount').val();
            var reqAmt = parseFloat(reqAmtVal.replace(/,/g, '')) || 0;

            //--- Check A: Is Invoice Selected?
            if (!invNo) {
                alert("Row " + rowCount + ": Please select an Invoice Number.");
                row.find('.inv_no').next('.select2-container').css('border', '1px solid red');
                $('html, body').animate({
                    scrollTop: row.offset().top - 100
                }, 500);

                rowErrorFound = true;
                return false; // BREAK the loop
            }

            //--- Check B: Is Amount entered?
            if (reqAmt <= 0) {
                alert("Row " + rowCount + ": Request Amount cannot be zero.");
                row.find('.reqinvamount').css('border', '1px solid red').focus();
                rowErrorFound = true;
                return false; // BREAK the loop
            }

            // Check C: (SUPPLIER ONLY) Is Hidden JSON Data present?
            if (inv_type == 1) {
                var hiddenJson = row.find('input[name="po_data_json[]"]').val();

                if (hiddenJson == "" || hiddenJson == "[]") {
                    alert("Row " + rowCount + ": Please click the amount box and select PO details via the popup.");
                    row.find('.reqinvamount').css('border', '1px solid red');
                    rowErrorFound = true;
                    return false; // BREAK the loop
                }
            }
        });

        // 2. VENDOR ONLY: Group all invoices by JO Number and validate the combined total
        if (!rowErrorFound && inv_type == '2') {
            let joTotals = {}; // Will store the sum of amounts for each JO
            let joInputs = {}; // Will store the input fields for each JO so we can highlight them

            // Step 2A: Group the amounts
            $(selector).each(function() {
                let row = $(this);
                let joNo = row.find('.invoiceJobNo').val();
                let amountStr = row.find('.reqinvamount').val() || "0";
                let amount = parseFloat(amountStr.replace(/[₹, ]/g, '')) || 0;

                if (joNo) {
                    if (!joTotals[joNo]) {
                        joTotals[joNo] = 0;
                        joInputs[joNo] = [];
                    }
                    joTotals[joNo] += amount; // Add this row's amount to the combined JO total
                    joInputs[joNo].push(row.find('.reqinvamount')); // Save the input box for later
                }
            });

            // Step 2B: Validate the combined totals against the Summary Row Balance
            for (let joNo in joTotals) {
                let combinedProjectedTotal = joTotals[joNo];

                let summaryRow = $('.joSummaryRow').filter(function() {
                    return $(this).find('.jobodrNoSumry').val() == joNo;
                });

                if (summaryRow.length > 0) {
                    let joBalanceStr = summaryRow.find('.joBalanceAmountSumry').val() || "0";
                    let joBalance = parseFloat(joBalanceStr.replace(/[₹, ]/g, '')) || 0;

                    if (combinedProjectedTotal > joBalance) {
                        alert("The combined Request Amounts (" + combinedProjectedTotal + ") for Job Order " + joNo + " exceeds the available JO Balance (" + joBalance + ").");

                        if (typeof errorDiv !== 'undefined') {
                            errorDiv.text("Exceeds JO Balance for " + joNo + ". Available: " + joBalance).show();
                        }

                        // Highlight EVERY input box that belongs to this specific JO in red
                        joInputs[joNo].forEach(function(inputBox) {
                            inputBox.val('');
                            inputBox.css('border', '1px solid red');
                        });

                        rowErrorFound = true;
                        break; // Stop checking and fail the validation
                    }
                }
            }
        }

        // If error found inside ANY loop, stop form
        if (rowErrorFound) {
            e.preventDefault();
            return false;
        }

        if (rowCount === 0) {
            alert("Please add at least one invoice row.");
            e.preventDefault();
            return false;
        }

        // 3. Global Limit Validation
        var totalReq = parseFloat($('#total_amount').val().replace(/,/g, '')) || 0;
        var globalAvail = parseFloat($('#limit_available').val().replace(/,/g, '')) || 0;
        var subprj_Incvalue = parseFloat($('#subprj_Incvalue').val().replace(/,/g, '')) || 0;

        if (totalReq > globalAvail) {
            alert("Total Request Amount (" + totalReq + ") exceeds Global Available Limit (" + globalAvail + ").");
            $('#req_amount').css('border', '1px solid red');
            e.preventDefault();
            return false;
        }

        if (totalReq > subprj_Incvalue) {
            alert("Total Request Amount (" + totalReq + ") exceeds Project Balance Limit (" + subprj_Incvalue + ").");
            $('#req_amount').css('border', '1px solid red');
            e.preventDefault();
            return false;
        }

        // New Submission only for the Vendor (invoice type 2)
        if (inv_type == 2) {
            e.preventDefault();

            let formElement = document.getElementById('discountForm');
            let payload = new FormData(formElement);

            payload.append('action', 'NewFinalInvoiceSubmitEntry');

            $.ajax({
                url: 'NewDiscountSubmission_Vndr.php',
                type: 'POST',
                data: payload,
                processData: false,
                contentType: false,
                success: function(response) {

                    $("#Loader").html('');

                    if (response.status === 'success') {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Discounting Request Added Successfully.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = 'mng_discounting.php';
                        });

                    } else {

                        $("#itemsbmt")
                            .prop('disabled', false)
                            .text('Submit');

                        Swal.fire(
                            'Error',
                            response.message || 'Something went wrong during submission.',
                            'error'
                        );
                    }
                },

                error: function() {

                    $("#Loader").html('');

                    $("#itemsbmt")
                        .prop('disabled', false)
                        .text('Submit');

                    Swal.fire(
                        'Error',
                        'Server error during submission.',
                        'error'
                    );
                }
            });

        } else {
            // normal form submit happens automatically for non-vendors
            return true;
        }
    });
    //===== For Number Validation only 
    function isNumber(evt) {
        evt = evt || window.event;
        const charCode = evt.which ? evt.which : evt.keyCode;
        if (
            charCode === 8 || charCode === 46 || // backspace/delete
            charCode === 37 || charCode === 39 || // left/right arrows
            charCode === 9 || charCode === 27 // tab/esc
        ) {
            return true;
        }
        const charStr = String.fromCharCode(charCode);

        // Allow numbers and only one dot
        const input = evt.target.value;
        if (!/[0-9.]/.test(charStr) || (charStr === '.' && input.includes('.'))) {
            evt.preventDefault();
            return false;
        }

        return true;
    }
</script>