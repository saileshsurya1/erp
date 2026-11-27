<script>
    function all_check_data() {
        const selectAll = document.getElementById('select_all');
        const checkboxes = document.querySelectorAll('.emp-checkbox');
        const limit = 10;
        const hiddenInput = document.getElementById('selected_ids');

        // Function to update hidden input with selected IDs
        function updateSelectedIds() {
            const selectedIds = [];
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    selectedIds.push(cb.value);
                }
            });
            hiddenInput.value = selectedIds.join(',');
        }

        // Select All functionality
        selectAll.addEventListener('change', function() {
            checkboxes.forEach((cb, index) => {
                cb.checked = this.checked && index < limit;
            });
            updateSelectedIds();
        });

        // Individual checkbox functionality
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const checkedCount = document.querySelectorAll('.emp-checkbox:checked').length;
                if (checkedCount > limit) {
                    this.checked = false;
                    alert("Maximum " + limit + " selections allowed!");
                    return;
                }
                selectAll.checked = (checkedCount === limit);
                updateSelectedIds();
            });
        });
        updateSelectedIds();
    }

    document.addEventListener('DOMContentLoaded', all_check_data);

    function paymentDetailsfunction() {
        const checkboxes = document.querySelectorAll('.emp-checkbox:checked');
        const hiddenInput = document.getElementById('selected_ids');
        const orgIdValue = document.getElementById('org_id').value;
        const locIdValue = document.getElementById('loc_id').value;

        var reqfor = 'HR';
        var mode = 'online';

        if (checkboxes.length === 0) {
            alert("Please select at least one employee!");
            return false;
        }
        const selectedIds = hiddenInput.value;
        //console.log("Selected IDs:", selectedIds);

        $.ajax({
            type: 'POST',
            url: "requestdetails.php",
            data: {
                reqid: selectedIds,
                reqfor: reqfor,
                mode: mode,
                orgIdValue: orgIdValue,
                locIdValue: locIdValue,
            },
            cache: false,
            success: function(html) {
                $('#payment_request_details').modal('show');
                $("#payment_request_details").find(".payment_details_body").empty();
                $("#payment_request_details").find(".payment_details_body").append(html);
            },
        });
    }
</script>
<script>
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
</script>

<script>
    function paymentfunction(payDetails, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        if (!confirm("Are you sure you want to process these payments?")) {
            return;
        }

        // If confirmed, now open the modal manually
        $('#paymentopenmodal').modal('show');
        let payload = {
            orgId: '',
            tablename: "hr_employee_salary_report",
            modulename: "HR",
            mode: "online",
            details: payDetails
        };

        $.ajax({
            url: "payment_modaldetails.php",
            type: "POST",
            data: {
                pay_details: JSON.stringify(payload)
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(response) {
                $('#payment_request_details').modal('hide');
                $('#paymentopenmodal').modal('show');
                $("#paymentopenmodal").find(".paymentmodal-body").empty();
                $("#paymentopenmodal").find(".paymentmodal-body").append(response);
                /* if (response.status === "success") {
                    $("#paymentopenmodal .modal-body").html("<p class='text-success'>Payment processed successfully!</p>");
                } else {
                    $("#paymentopenmodal .modal-body").html("<p class='text-danger'>Error: " + response.message + "</p>");
                } */
            },
            error: function() {
                $("#paymentopenmodal .modal-body").html("<p class='text-danger'>Something went wrong while processing the payment.</p>");
            }
        });
    }
</script>

<!-- Added By Bibhu -->
<script>
    window.multiplePaymentFunction = function(payDetails, orgId, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        if (!confirm("Are you sure you want to process these payments?")) {
            return;
        }

        // console.log('Payment Details: ', payDetails); 
        // return false;
        // $('#paymentopenmodal').modal('show');

        let payload = {
            orgId: orgId,
            tablename: "hr_employee_salary_report",
            modulename: "HR",
            mode: "online",
            details: payDetails
        };

        $.ajax({
            url: "payment_modaldetails.php",
            type: "POST",
            data: {
                pay_details: JSON.stringify(payload)
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show();
            },
            success: function(response) {
                $('#payment_request_details').modal('hide');
                $('#paymentopenmodal').modal('show');
                $("#paymentopenmodal").find(".paymentmodal-body").empty();
                $("#paymentopenmodal").find(".paymentmodal-body").append(response);
            },
            error: function() {
                $("#paymentopenmodal .modal-body").html("<p class='text-danger'>Something went wrong while processing the payment.</p>");
            }
        });
    };
</script>