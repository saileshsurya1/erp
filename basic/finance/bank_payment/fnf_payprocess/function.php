
<script>
/*
paymentid = row id means record id  -- (primary id of this hr_fnf_settlements table)
suppliername = beneficiary name to whhom payment is done  (Subtype wise)
requestamount = Amount to be paid 
accountnumber = Account Number 
bnkifsc = bank ifsc code  to which payment should be send
bnkname =  bank name to which payment should be send
bnkbranch = bank branch to which payment should be send
tablename = means table name in which payment status is store ---hr_fnf_settlements 
modulename =  module name in which payment status is store.   ---- Request_for (FNF)
*/
function paymentfunction(paymentid, suppliername, requestamount, accountnumber, bnkifsc, bnkname, bnkbranch, tablename, modulename, benecode) {
    
    $.ajax({
        type: 'POST',
        url: "paymodaldetails.php",
        data: {
            paymentid: paymentid,
            suppliername: suppliername,
            requestamount: requestamount,
            accountnumber: accountnumber,
            bnkifsc: bnkifsc,
            bnkbranch: bnkbranch,
            bankname: bnkname,
            tablename: tablename,
            modulename: modulename,
            benecode: benecode,
            mode: 'online'
        },
        cache: false,
        beforeSend: function() {
            $('.loader').show(); // Assuming that you have some loader defined
        },
        success: function(html) {
            //console.log($('#paymentModal'));

            $('#payment_request_details').modal('hide');
            $('#paymentopenmodal').modal('show');
            $("#paymentopenmodal").find(".paymentmodal-body").empty();
            $("#paymentopenmodal").find(".paymentmodal-body").append(html); 
            
            
            /* $("#paymentopenmodal .paymentmodal-body").html(html);
            $('#paymentModal').one('hidden.bs.modal', function () {
                $('#paymentopenmodal').modal('show');
            });
            $('#paymentModal').modal('hide'); */
        },
    });
}

function alertfunction() {
    e.preventDefault();
    $('#paymentalertmodal').modal('show');
}

//Used to generate benecode 
function generateBene(accountno, ifsc, banknm, beneID, subtype) {
    if (!accountno || accountno.trim() === "" || !ifsc || ifsc.trim() === "" || !banknm || banknm.trim() === "" || !beneID || beneID.trim() === "" || !subtype || subtype.trim() === "") {
        alert("Missing required details! Please check Account no, IFSC, bank name or subtype.");
        return false; 
    }
    $.ajax({
        url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
        type: 'POST',
        data: {
            subtype: subtype,
            beneficiaryId: beneID,
            beneficiaryaccountno: accountno,
            beneficiaryifsc: ifsc,
            bankname: banknm
        },
        success: function(firstResponse) {
            if (firstResponse == 1) {
                // If Axis API success, then call approval AJAX
                alert('success');
                $('#payment_request_details').modal('hide');
            } else if (firstResponse == 2) {
                alert('Please Try Again! Record is not updated');
            }
        },
        error: function(xhr, status, error) {
            $('#responseerror').append('<br>Axis API call error: ' + error);
            $('#submit').prop('disabled', false).text('Submit');
        }
    });
}


function paymentDetailsfunction(reqid, reqfor, mode, currentmonth = '', reqNumber) {  
    //alert(reqNumber);
    $.ajax({
        type: 'POST',
        url: 'Checkpayment.php',
        data: {
            action: 'checkPaymentStatus',
            rqNumber: reqNumber,
            reqfor: reqfor
        },
        cache: false,
        success: function(response) {
            // Trim any accidental whitespace
            response = $.trim(response);

            // Handle numeric and error cases
            if (response === '0') {
                // Not paid - proceed to show payment details
                $.ajax({
                    type: 'POST',
                    url: 'fnf_payment_details.php',
                    data: {
                        reqid: reqid,
                        reqfor: reqfor,
                        mode: mode,
                        current_month: currentmonth
                    },
                    cache: false,
                    success: function(html) {
                        console.log("STEP 5: payment details loaded");

                        //$('#paymentModal').modal('show');
                        $('#payment_request_details').modal('show');
                        $("#payment_request_details .payment_details_body").html(html);
                    },
                    error: function() {
                        //$('#paymentModal').modal('show');
                        $('#payment_request_details').modal('show');
                        $("#payment_request_details .payment_details_body").html("<h4 class='text-danger'>Error loading payment details. Please try again.</h4>");
                    }
                });
            } else if (parseInt(response) > 0) {
                // Already paid
                //$('#paymentModal').modal('show');
                $('#payment_request_details').modal('show');
                $("#payment_request_details .payment_details_body").html(
                    "<center><h4 class='text-warning'>This payment request is already paid!<br>Please check the report and refresh the page.</h4><center>"
                );
                // Optional auto-refresh after 3 sec
                //setTimeout(() => location.reload(), 3000);
            } else {
                // Error
                //$('#paymentModal').modal('show');
                $('#payment_request_details').modal('show');
                $("#payment_request_details .payment_details_body").html(
                    "<center><h4 class='text-danger'>There was an error while checking payment status. Please contact support.</h4><center>"
                );
            }
        },
        error: function() {
            //$('#paymentModal').modal('show');
            $('#payment_request_details').modal('show');
            $("#payment_request_details .payment_details_body").html(
                "<center><h4 class='text-danger'>Request failed. Please check your network or contact support.</h4><center>"
            );
        }
    });
}


//===================Reject Modal Details Start===================
function reject_Detailsfunction(reqid, requestfor, pr_num) {
    if (!confirm('Are you sure you want to reject this Request No. '  +  pr_num  +  ' ?')) {
        return;
    }
    $.ajax({
        url: 'rejectModal_allpending.php',
        type: 'POST',
        data: {
            action :"retrive_modal_detail",
            reqid:          reqid,
            requestfor:     requestfor,
            pr_num:         pr_num
        },
        success: function(response) {
            $('#rejct_modlBody').html(response);
            $('#rejectModal').modal('show');
        },
        error: function() {
            alert('Something went wrong. Please try again.'); 
        }
    });
}
function submitRejectForm() {
        const reason = $('#rejectReason').val().trim();
        if (!reason) {
            $('#reasonError').show();
            $('#rejectReason').addClass('is-invalid');
            return;
        }
        $('#reasonError').hide();
        $('#rejectReason').removeClass('is-invalid');

        $.ajax({
            url: 'rejectModal_allpending.php',
            type: 'POST',
            data: $('#rejectForm').serialize()+ '&action=formSubmit_modal_detail',
            beforeSend: function() {
                $('#rejectSubmitBtn').prop('disabled', true).text('Submitting...');
            },

            success: function(response) {
                const res = JSON.parse(response);
                if (res.status === 'success') {
                    $('#rejectModal').modal('hide'); 
                    alert('Request rejected successfully.');
                    location.reload(); 
                } else {
                    alert('Failed: ' + res.message);
                    $('#rejectSubmitBtn').prop('disabled', false).text('Submit');
                }
            },

            error: function() {
                alert('Submission failed. Please try again.');
                $('#rejectSubmitBtn').prop('disabled', false).text('Submit'); // re-enables
            }
        });
    }
    //---Clears form and re-enables button every time modal closes
    $('#rejectModal').on('hidden.bs.modal', function () {
        $('#rejct_modlBody').html('');
        $('#rejectSubmitBtn').prop('disabled', false).text('Submit');
    });
    //===================Reject Model Details End===================

</script>