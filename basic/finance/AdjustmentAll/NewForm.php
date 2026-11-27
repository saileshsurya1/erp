<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: Adjustment Invoice Entry Form . By Sreedhar Panigrahi
# About Page: This page is used for Tranport invoice entry Form php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 15-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 03-10-2024 
# Database Tables: adjustment_entry,adjustment_entry_detils,adjustment_entry_actn_history
//======================================================================================
?>
<title>Adjustment Invoice Etnry</title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />

<script src="adjustmentInvFormAllScript.js"></script>
<link rel="stylesheet" href="custome_sty_Srp.css">

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];
?>


<div id="page-wrapper" style="overflow: hidden;">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-2 fw-bolder text-center">ADJUSTMENT INVOICE
                    <span class="float-right list_icon " style="margin-top:2px">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <form name="AdjInvoiceform" id="AdjInvoiceform" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:18px 0px 0px 0px">
                                <!-- Any Body filed comes hear -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="jobordr">Organization</label>
                                        <select name="orgs" id="orgs" class="form-control select2" onchange="getProjectList()">
                                            <option value="">---Select Org---</option>
                                            <?php
                                            $sqs = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                $idds = $rsm['id'];
                                                $organisation = $rsm['organisation'];
                                            ?>
                                                <option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <label for="">Project Name</label>
                                    <select name="prjName" id="prjName" class="form-control select2" onchange="getSubProjectList()">
                                        <option value="">---Select Project---</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <label for="">Sub-Project Name</label>
                                    <select name="sprjName" id="sprjName" class="form-control select2">
                                        <option value="">---Select Sub Project---</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="dtt">Invoice Date</label>
                                        <input type="text" name="invDate" id="invDate" class="form-control" placeholder="DD-MM-YYYY">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"> <!---- file input-->
                                    <div class="form-group">
                                        <label for="attchfile">Upload Doc</label>
                                        <input type="file" name="attchfile" id="attchfile" class="form-control btn btn-warning p-1">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="getdtll">
                                <div class="table-responsive">
                                    <table id="aptbl" class="table table-striped table-bordered table-hover order_teb" style="margin-bottom: 18px !important">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th width="10%" style="text-align:center;">Debit/Credit</th>
                                                <th width="15%" style="text-align:center;">Particulars</th>
                                                <th width="50%" style="text-align:center;">Head</th>
                                                <th width="10%" style="text-align:center;">Debit</th>
                                                <th width="10%" style="text-align:center;">Credit</th>
                                                <th style="text-align:center;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>


                                            <tr>
                                                <td>
                                                    <select name="dbcd[]" id="dbcd" class="form-control dbcd select2">
                                                        <option value="">---Select---</option>
                                                        <option value="1">Debit</option>
                                                        <option value="2">Credit</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select name="ityp[]" id="ityp1" class="form-control select2" onchange="getName(this.value , 1)">
                                                        <option value="">---Select---</option>
                                                        <?php
                                                        $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM `fin_grouping_subtype`  where `status`='1'");
                                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                            $subtypenm = $fthbms->subtypenm;
                                                            $subtypenm = ucwords(strtolower($subtypenm)); ?>
                                                            <option value="<?php echo $fthbms->id; ?>"><?= $subtypenm ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </td>
                                                <!-- Upto this is ok cleared -->

                                                <td>
                                                    <div class="getnm1">
                                                        <select name="nm[]" id="nm1" class="form-control select2" onchange="get_prjdtls(this.value, 1);">
                                                            <option value="">---Select---</option>
                                                        </select>
                                                    </div>
                                                    <!--- coded by puja -1-06-23 start---->
                                                    <div class="row" style="margin-top: 10px; display:none;" id="show_epc_resco1">
                                                        <div class="col-md-3">
                                                            <select class="form-control select2" name="trans_for[]" id="trans_for1" onchange="show_rescodtls(this.value, 1)">
                                                                <option value="">---Select---</option>
                                                                <option value="1">EPC</option>
                                                                <option value="2">RESCO</option>
                                                            </select>
                                                        </div>
                                                        <div id="showresco_dtls1" style="display:none;">
                                                            <div class="col-md-3">
                                                                <select name="prj[]" id="prj1" class="form-control select2" onchange="get_subprjdtls(this.value, 1)">
                                                                    <option value="">---Select---</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <select name="subprj[]" id="subprj1" class="form-control select2" onchange="get_untnmdtls(this.value, 1)">
                                                                    <option value="">---Select---</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <select name="unit[]" id="unit1" class="form-control select2">
                                                                    <option value="">---Select---</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--- coded by puja -1-06-23 end---->
                                                </td>
                                                <td>
                                                    <!--<input type="text" name="dbetAmount[]" id="dbetAmount" class="form-control dbetAmount" onkeypress="return isNumberKey(event)" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly style="text-align: right;">-->
                                                    <input type="text" name="dbetAmount[]" id="dbetAmount" class="form-control dbetAmount" onkeypress="return isNumberKey(event)" onkeyup="getValues()" readonly style="text-align: right;">
                                                </td>
                                                <td>
                                                    <!--<input type="text" name="crdtAmount[]" id="crdtAmount" class="form-control crdtAmount" onkeypress="return isNumberKey(event)" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly style="text-align: right;">-->
                                                    <input type="text" name="crdtAmount[]" id="crdtAmount" class="form-control crdtAmount" onkeypress="return isNumberKey(event)" onkeyup="getValues()" readonly style="text-align: right;">
                                                </td>
                                                <td style="text-align:center;">
                                                    <button id="addrem" class="btn btn-xs btn-primary addv"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" align="right" style="padding-top: 15px;"><strong>Total</strong></td>
                                                <td style="width: 10%;"><input type="text" readonly style="text-align: right;" class="form-control" name="dbet_tot" id="dbet_tot"></td>
                                                <td style="width: 10%;"><input type="text" readonly style="text-align: right;" class="form-control" name="crdt_total" id="crdt_total"></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <!-- description box -->
                                <div class="form-group">
                                    <label for="descpp">Description.</label>
                                    <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <!-- Error message Box -->
                                <div class="col-lg-10" style="padding: 5px;">
                                    <div class="col-md-12" id="errordiv" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="errormsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <!-- Submit Button -->
                                    <input type="submit" name="Submit" id="submit" value="Submit" class="btn btn-primary" style="float:right;font-weight: 600;">
                                    <input type="hidden" id="isvalidadj" value="1">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
    <!-- Below one is the Loader for any depedancey value comes form other palce -->
    <div id="loader" style="display:none">
        <div id="preloader-background">
            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
            </svg>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {

        var max_fields = 100;
        var wrapper = $("#aptbl");
        var add_button = $(".addv");
        var x = 1;

        $(add_button).click(function(e) {
            e.preventDefault();
            if (x < max_fields) {
                x++;
                $(wrapper).append('<tr id="demo' + x + '"><td><select name="dbcd[]" id="dbcd' + x + '" class="form-control dbcd select2"  ><option value="">---Select---</option><option value="1">Debit</option><option value="2">Credit</option></select></td><td><select name="ityp[]" id="ityp' + x + '" class="form-control select2"   onchange="getName(this.value , ' + x + ')"><option value="">---Select---</option><?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM fin_grouping_subtype  where status='1'");
                                                                                                                                                                                                                                                                                                                                                                                                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?> <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php } ?></select></td><td><div class="getnm' + x + '"><select name="nm[]" id="nm' + x + '" class="form-control select2" onchange="get_prjdtls(this.value, ' + x + ');"  ><option value="">---Select---</option></select></div><div class="row" style="margin-top: 10px;display:none;" id="show_epc_resco' + x + '"><div class="col-md-3"><select name="trans_for[]" id="trans_for' + x + '" class="form-control select2" onchange="show_rescodtls(this.value,' + x + ')"><option value="">---Select---</option><option value="1">EPC</option><option value="2">RESCO</option></select></div><div id="showresco_dtls' + x + '" style="display:none;"><div class="col-md-3"><select name="prj[]" id="prj' + x + '" class="form-control select2" onchange="get_subprjdtls(this.value, ' + x + ')"><option value="">---Select---</option></select></div><div class="col-md-3"><select name="subprj[]" id="subprj' + x + '" class="form-control select2" onchange="get_untnmdtls(this.value, ' + x + ')"><option value="">---Select---</option></select></div><div class="col-md-3"><select name="unit[]" id="unit' + x + '" class="form-control select2"><option value="">---Select---</option></select></div></div></div></td><td><input type="text" name="dbetAmount[]" id="dbetAmount' + x + '" class="form-control dbetAmount" onkeypress="return isNumberKey(event)" readonly onkeyup="getValues()" style="text-align: right;"></td><td><input type="text" name="crdtAmount[]" id="crdtAmount' + x + '" class="form-control crdtAmount" onkeypress="return isNumberKey(event)" readonly onkeyup="getValues()" style="text-align: right;"></td><td style="text-align:center;"><button class="btn btn-xs btn-danger remove_field" style="margin-top: 5px;"><i class="fa fa-times" aria-hidden="true"></i></button></td></tr>');
                $('.select2').select2();
            } else {
                alert('Maximum ' + max_fields + ' groups are allowed.');
            }

            // Enable or disable dbet/crdt based on dbcd value

        });

        // Remove field when clicking the remove button
        $(wrapper).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
            x--;
            if ($("#dbet_tot").val() > 0 || $("#crdt_total").val() > 0) {
                getValues();
            }
        });
    });
</script>
<?php require_once('../../new_footer.php'); ?>