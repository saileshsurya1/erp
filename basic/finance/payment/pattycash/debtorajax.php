<script>
$(document).on("change", "#credit_to", function () {
    let client_nm = $(this).val();
    let dbtr_typ = $("#othrhead").val();
    let headName = $("#othrhead option:selected").text().trim();
    let tdts = new Date().toLocaleDateString('en-GB').split('/').join('-');

    // Only for EPC / Manufacture Debtors
    if (headName !== "EPC DEBTORS" && headName !== "MANUFACTURE DEBTORS" && headName !== "MEDICAL DEBTOR") {
        $("#crdlmt").val("");
        $("#crdtbal").val("");
        $("#inprsamt").val("");
        $("#blnce").val("");
        return;
    }
    if (client_nm == "") {
        $("#crdlmt").val("0.00");
        $("#crdtbal").val("0.00");
        $("#inprsamt").val("0.00");
        $("#blnce").val("0.00");
        return;
    }
    /******************************
     * Credit Limit
     ******************************/
    let creditLimit = $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
        type: "POST",
        dataType: "json",
        data: {
            action: "get_credit_limit",
            dbtr_id: client_nm,
            dbtr_typ: dbtr_typ
        },
        beforeSend: function () {
            $("#crdlmt").val("Loading...");
        },
        success: function (response) {
            if (response.status == "session_expired") {
                window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
                return;
            }
            let crdlmt = parseFloat(response.crdlmt) || 0;
            $("#crdlmt").val(crdlmt < 0 ? Math.abs(crdlmt) + " Dr" : crdlmt > 0  ? crdlmt + " Cr" : "0.00"
            );
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            $("#crdlmt").val("0.00");
        }
    });

    /******************************
     * Debit Credit Balance
     ******************************/
    let debitCreditBalance;
    if (dbtr_typ == "11") {
        debitCreditBalance = $.get("<?php echo SITE_URL; ?>/basic/finance/util.php",
            {action: "custlist4ledger",orgns: "1000",
                custid: client_nm,fdts: "01-01-2000",tdts: tdts
            },
            function (response) {
                let tempDiv = $("<div>").html(response);
                let rawText = tempDiv.find("#mdfr tbody tr:last td:last").text().trim();
                let closingBalance = rawText.replace(/[^0-9.-]+/g, "");
                if (closingBalance == "" || isNaN(closingBalance)) {
                    closingBalance = "0.00";
                }
                $("#crdtbal").val(closingBalance < 0 ? Math.abs(closingBalance) + " Dr" : closingBalance > 0  ? closingBalance + " Cr" : "0.00");
            }
        );
    } else {
        debitCreditBalance = $.get("<?php echo SITE_URL; ?>/basic/finance/util4.php",
            {action: "epclist4ledger",orgns: "1000",custid: client_nm,
                fdts: "01-01-2000",
                tdts: tdts
            },
            function (response) {
                let tempDiv = $("<div>").html(response);
                let rawText = tempDiv.find("#mdfr tbody tr:last td:last").text().trim();
                let closingBalance = rawText.replace(/[^0-9.-]+/g, "");
                if (closingBalance == "" || isNaN(closingBalance)) {
                    closingBalance = "0.00";
                }
            $("#crdtbal").val(closingBalance < 0 ? Math.abs(closingBalance) + " Dr" : closingBalance > 0  ? closingBalance + " Cr" : "0.00");

            }
        );
    }
    /******************************
     * In Process Amount
     ******************************/
    let rqstAmount = $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
        type: "POST",
        dataType: "json",
        data: {
            action: "get_inprocess_amt",
            dbtr_id: client_nm,
            dbtr_typ: dbtr_typ
        },
        beforeSend: function () {
            $("#inprsamt").val("Loading...");
        },
        success: function (response) {
            if (response.status == "session_expired") {
                window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
                return;
            }
            var inprsamt = parseFloat(response.inprsamt) || 0;
            $("#inprsamt").val(inprsamt < 0 ? Math.abs(inprsamt).toFixed(2) + " Dr" : inprsamt > 0 ? inprsamt.toFixed(2) + " Cr": "0.00");
        },
        error: function (xhr) {
            console.log(xhr.responseText);
            $("#inprsamt").val("0.00");
        }
    });
    /******************************
     * Calculate Balance
     ******************************/
    $.when(creditLimit, debitCreditBalance, rqstAmount).done(function () {
        let credit_limit = parseFloat($("#crdlmt").val()) || 0;
        let inprocess_amt = parseFloat($("#inprsamt").val()) || 0;
        let creditDebitBal = parseFloat($("#crdtbal").val()) || 0;
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/collectionPayment/collection_function.php",
            type: "POST",
            dataType: "json",
            data: {action: "calculate_balance", dbtr_id: client_nm,
                dbtr_typ: dbtr_typ,
                credit_limit: credit_limit,
                inprocess_amt: inprocess_amt,
                closing_balance: creditDebitBal
            },
            success: function (response) {
                if (response.status == "session_expired") {
                    window.location.href = "<?php echo SITE_URL; ?>/index.php?msg=3";
                    return;
                }
                var balance = parseFloat(response.balance) || 0;
                $("#blnce").val(balance < 0 ? Math.abs(balance).toFixed(2) + " Dr" : balance > 0 ? balance.toFixed(2) + " Cr" : "0.00");

            },
            error: function (xhr) {
                console.log("Balance Error:", xhr.responseText);
                $("#blnce").val("0.00");
            }
        });
    });
});
</script>
