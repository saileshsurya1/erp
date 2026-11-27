<?php 
    require_once('../../../config.php');
    include('payfunction.php');
    
    if (isset($_POST['pay_details'])) {

        $payload = json_decode($_POST['pay_details'], true); 

        // individual fields details
        $orgId      = $payload['orgId'] ?? null;
        $tablename  = $payload['tablename'] ?? null;
        $modulename = $payload['modulename'] ?? null;
        $mode       = $payload['mode'] ?? null; 

        // The array of payment details
        $details = $payload['details'] ?? [];
        ?>
        <div class="row">
            <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-sm-12">
                <div class="panel panel-default">
                    <div class="error text-center" style="color:red;font-size: 12px;"></div>
                    <div class="panel-heading">
                        <h5 class="fw-bolder m-0 text-center">Payment Modal</h5>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="form-group">
                        <label class="col-lg-4 mt-1">From Organisation </label>
                        <div class="col-lg-8 mb-1">
                            <input value="<?php echo $tablename ?>" id="tablename" name="tablename" type="hidden">
                            <input value="<?php echo $modulename ?>" id="modulename" name="modulename" type="hidden">
                            <select name="orgnist" id="orgnist" class="form-control select2" onchange="banklist()">
                                <!-- <option value="">---Select---</option> -->
                                <?php
                                $sqlforg = mysqli_query($con, "SELECT DISTINCT b.id as orgid, b.organisation FROM `fin_dyanamic_maping` a LEFT JOIN prj_organisation b ON (a.type_name = b.id) AND a.type_name='$orgId' ");
                                while ($fthorg = mysqli_fetch_object($sqlforg)) {
                                    echo "<option value='" . $fthorg->orgid . "' selected>" . $fthorg->organisation . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-4 mt-1">From Bank</label>
                            <div class="col-lg-8 mb-1">
                                <select name="bankname" id="bankname" class="form-control select2" onchange="getDemantAcNo()">
                                    <option value="">---Select Bank Name</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group" id="debitdetails">
                            <label class="col-lg-4 mt-1">Demant Account </label>
                            <div class="col-lg-8 mb-1">
                                <select name="debitaccount" id="debitaccount" class="form-control select2">
                                <option value="">---Select Demant Account</option>
                                </select>
                                <input class="form-control" value="" id="customerid" type="hidden">
                            </div>
                        </div>
                        <!-- <div class="form-group">
                            <label class="col-lg-4 mt-1">To</label>
                            <div class="col-lg-8 mb-1">
                                <input class="form-control" type="text" value="<?php echo $suppliername; ?>" readonly id="tobeneficiary">
                                <input class="form-control" value="<?php echo $benecode; ?>" id="benecode" type="hidden">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-lg-4 mt-1">Amount</label>
                            <div class="col-lg-8 mb-1">
                                <input class="form-control" value="<?php echo $requestamount; ?>" readonly id="toamount">
                            </div>
                        </div>
                        <div class="col-xs-6">
                            <h5>Account Number</h5>
                            <input class="form-control" value="<?php echo $accountnumber; ?>" readonly id="toaccnumber">
                        </div>
                        <div class="col-xs-6">
                            <h5>IFSC/SWIFT Code</h5>
                            <input class="form-control" value="<?php echo $bnkifsc; ?>" readonly id="toifsc">
                        </div>
                        <div class="col-xs-6">
                            <h5>Bank Name</h5>
                            <input class="form-control" value="<?php echo $bnkname; ?>" readonly>
                        </div>
                        <div class="col-xs-6">
                            <h5>Branch Name</h5>
                            <input class="form-control" value="<?php echo $bnkbranch; ?>" readonly>
                        </div> -->
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <h5>Transform Type</h5>
                            <div class="col-xs-3">
                                <input type="radio" name="transfer_type" value="NEFT" checked="">NEFT
                            </div>
                            <div class="col-xs-3">
                                <input type="radio" name="transfer_type" value="IFTO">IFT
                            </div>
                            <div class="col-xs-3">
                                <input type="radio" name="transfer_type" value="IMPS">IMPS
                            </div>
                            <div class="col-xs-3">
                                <input type="radio" name="transfer_type" value="RTGS">RTGS
                            </div>
                        </div></br>
                        <div class="col-xs-6">
                            <h5>Minimum Amount</h5>
                            <input class="form-control" id="min_amt" readonly>
                        </div>
                        <div class="col-xs-6">
                            <h5>Maximum Amount</h5>
                            <input class="form-control" id="max_amt" readonly>
                        </div>
                        <div class="clearfix"></div>
                        <h5 class="m-1"><b style="color: #2bc59b;">Details</b></h5>
                        <div class="table-responsive1">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sl. No.</th>
                                        <th>To</th>
                                        <th>Amount</th>
                                        <th>Account Number</th>
                                        <th>IFSC/SWIFT Code</th>
                                        <th>Bank Name</th>
                                        <th>Branch Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    $y = 1;
                                    foreach ($details as $payment) {
                                        //---for expense row id, for finanace req id
                                        $paymentid      = $payment['main_reqId']; //--id of this table hr_employee_salary_report

                                        $emp_id         = $payment['emp_id'];
                                        $benifisryNm    = $payment['benifisryNm'];
                                        $toamount       = $payment['requestamount'];
                                        $toaccnumber    = $payment['account_number'];
                                        $tobank_name    = $payment['bank_name'];
                                        $toifsc         = $payment['ifsc'];
                                        $tobranch_name  = $payment['branch_name'];
                                        ?>
                                        <tr style="text-align: center;">
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $benifisryNm; ?></td>
                                            <td>
                                                <?php echo $toamount; ?>
                                                <input type="hidden" name="toamount" id="toamount<?php echo $y++; ?>" class="toamount" data-row="<?php echo $i-1; ?>"value="<?php echo $toamount; ?>">
                                            </td>
                                            <td><?php echo $toaccnumber; ?></td>
                                            <td><?php echo $toifsc; ?></td>
                                            <td><?php echo $tobank_name; ?></td>
                                            <td><?php echo $tobranch_name; ?></td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-xs-12">
                            <h5>Remark</h5>
                            <textarea class="form-control mb-2" id="remarks"></textarea>
                        </div>
                        <div class="col-xs-6">
                            <input type="button" value="proceed" class="form-control btn btn-sm btn-success proceedModal">
                        </div>
                        <div class="col-xs-6">
                            <input type="submit" name="cancel" value="Cancel" class="form-control btn btn-sm btn-warning" data-dismiss="modal">
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- <div class="col-lg-1 col-md-1 col-sm-1"></div> -->
        </div>
        <?php
    }
    ?>
        <script type="text/javascript">
            $(".proceedModal").click(function() {
                var orgnist       = $('#orgnist').val();// bank selected organization
                var debit_bankname= $('#bankname').val();
                var debitaccount  = $('#debitaccount').val();
                var customerid    = $('#customerid').val();
                var transfer_type = document.querySelector('input[name="transfer_type"]:checked').value;
                var remarks   = $('#remarks').val();
                var min_amt   = parseFloat($('#min_amt').val());
                var max_amt   = parseFloat($('#max_amt').val());
                var tablename = $('#tablename').val();
                var modulename= $('#modulename').val();
    
                var details = <?php echo json_encode($details); ?>;
                var payload = {
                    action:"payment_onlineSubmit",
                    orgId: orgnist,
                    debit_bankname:debit_bankname,
                    debitaccount:debitaccount,
                    customerid:customerid,
                    transfer_type:transfer_type,
                    tablename: tablename,
                    modulename: modulename,
                    mode: "online",
                    details: details,
                    remarks: remarks, 
                    min_amt:min_amt,
                    max_amt:max_amt
                };
                
                if (orgnist == '') {
                    $(".error").html('Please Select Organisation Name')
                    $(".error").show().delay(1000).fadeOut();
                    $('#orgnist').css("border", "1px solid #ec1313");
                    $('#orgnist').focus();
                    return false;
                } else if (bankname == '') {
                    $(".error").html('Please Select Bank Name')
                    $(".error").show().delay(1000).fadeOut();
                    $('#bankname').css("border", "1px solid #ec1313");
                    $('#bankname').focus();
                    return false;
                } else if ($.trim(debitaccount) == '') {
                    $(".error").html('Debit Account is Required')
                    $(".error").show().delay(1000).fadeOut();
                    $('#debitaccount').css("border", "1px solid #ec1313");
                    $('#debitaccount').focus();
                    return false;
                } if (isNaN(min_amt)) {
                    $(".error").html('Please provide Minimum Amount')
                    $(".error").show().delay(1000).fadeOut();
                    $('#min_amt').css("border", "1px solid #ec1313");
                    $('#min_amt').focus();
                    return false;
                } else if (isNaN(max_amt)) {
                    $(".error").html('Please provide Maximum Amount')
                    $(".error").show().delay(1000).fadeOut();
                    $('#max_amt').css("border", "1px solid #ec1313");
                    $('#max_amt').focus();
                    return false;
                } else if (remarks == '') {
                    $(".error").html('Remark Is Required')
                    $(".error").show().delay(1000).fadeOut();
                    $('#remarks').css("border", "1px solid #ec1313");
                    $('#remarks').focus();
                    return false;
                }
                $('#min_amt').css("border", "");
                $('#max_amt').css("border", "");
                $('#remarks').css("border", "");
    
                // --- Now check if any amount is outside min-max range ---
                var blankRow = 0;
                var outOfRange = false;
                var rowNo = 1;
                $('input[name="toamount"]').each(function() {
                    var val = $.trim($(this).val());

                    // Check blank value of amount
                    if (val == '') {
                        blankRow = rowNo;
                        return false;
                    }
                    //alert(max_amt);
                    // Check min-max range
                    var amt = parseFloat($(this).val());
                    if (amt < min_amt || amt > max_amt) {
                        outOfRange = true;
                        return false; 
                    }
                    
                });

                // Blank amount found
                if (blankRow > 0) {
                    $(".error").html('Payment amount is blank in row no. ' + blankRow);
                    $(".error").show().delay(3000).fadeOut();
                    return false;
                }
                if (outOfRange) {
                    $(".error").html('Some Payment Amounts are not within the allowed range (' + min_amt + ' - ' + max_amt + ')');
                    $(".error").show().delay(3000).fadeOut();
                    return false;
                } 
    
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_online_submit.php",
                    data: { pay_details: JSON.stringify(payload) },
                    cache: false,
                    beforeSend: function() {
                        $(".proceedModal").prop("disabled", true).text("Proceeding...");
                    },
                    success: function(response){
                        var data = jQuery.parseJSON(response);
                        if(data['result'] == '1'){
                            //var lastinsertids = data['insertids'];
                            var insertedRecords = data['inserted_records'];
    
                            var sendData = {
                                action: "payment_onlineconfrmtn",
                                orgId: orgnist, 
                                debit_bankname: debit_bankname,
                                debitaccount: debitaccount,
                                customerid: customerid,
                                transfer_type: transfer_type,
                                tablename: tablename,
                                modulename: modulename,
                                mode: "online",
                                remarks: remarks,
                                min_amt: min_amt,
                                max_amt: max_amt,
                                insertedRecords: insertedRecords 
                            };
                            $.ajax({
                                type: 'POST',
                                url: "<?php echo SITE_URL; ?>/basic/finance/bank_payment/mng_salryProces/payment_confirmationdetails.php",
                                data: { all_records: JSON.stringify(sendData) },
                                cache: false,
                                beforeSend: function() {
                                    $('.loader').show(); // Assuming that you have some loader defined
                                },
                                success: function(html){
                                    $('#paymentopenmodal').modal('hide');
                                    $('#confirmationModal').modal('show');
                                    $("#confirmationModal").find(".confirmationModal-body").empty();
                                    $("#confirmationModal").find(".confirmationModal-body").append(html);
                                },
                            });
                        }else if(data['result'] == '2'){
                            $('#paymentopenmodal').modal('hide');
                            alert('Please Try Again !Payment is Unsuccessful');
                        }
                    },
                    complete: function() {
                        $(".proceedModal").prop("disabled", false).text("Proceed");
                    }
                });
               
            });
    
            $(document).ready(function(){
                banklist();
            });
            // dynamic bank and account number
            function banklist() {
                var orgid = $("#orgnist").val();
                $.ajax({
                    url: "ajax_get_list.php",
                    method: "POST",
                    data: { data: orgid, type: 'listing' },
                    success: function(data) {
                        var obj = jQuery.parseJSON(data); // Changed 'data' to 'response'
                        $('#bankname').html(obj['pgHtml']);
    
                    }
                })
            }
    
            function getDemantAcNo() { //Sree
                var bankid = $('#bankname').val();
                if(bankid!=''){
                    $.ajax({
                        url: "ajax_get_list.php",
                        method: "POST",
                        data: {data: bankid,type: 'acno'},
                        success: function(data) {
                            var obj = jQuery.parseJSON(data); // Changed 'data' to 'response'
                            $('#debitaccount').html(obj['pgHtml']);
                            $('#customerid').val('53036446');
                        }
                    });
                }else{
                    $("#min_amt").val('');
                    $("#max_amt").val('');
                    $('#debitaccount').html('<option value="">---Select Demant Account</option>');
                }
            }
            $(document).on('change', '#debitaccount', function() {
                max_min_amt();
            });
            $(document).on('change', 'input[name="transfer_type"]', function() {
                max_min_amt();
            });
    
            function max_min_amt() {
                var orgid = $("#orgnist").val();
                var bankid = $('#bankname').val();
                var debitacc = $('#debitaccount').val();
                var transfer_type = $("input[name='transfer_type']:checked").val();
                $.ajax({
                    url: "ajax_get_list.php",
                    method: "POST",
                    data: {
                        orgid: orgid,
                        bankid: bankid,
                        debitacc: debitacc,
                        transfer_type: transfer_type,
                        type: 'min_max_amt'
                    },
                    dataType: "json",
                    success: function(data) {
                        $("#min_amt").val(data.min_amt);
                        $("#max_amt").val(data.max_amt);
    
                    }
                });
            }
            $(document).ready(function() {
                $('.select2').select2();
            });
        </script>