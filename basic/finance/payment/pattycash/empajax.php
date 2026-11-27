<?php
$firdt  = date('d-m-Y');                    // Today's date
$firdts = date('01-m-Y', strtotime($firdt)); // First day of current month
?>
<script>
$("#credit_to").change(function () {
    var headName = $("#othrhead option:selected").text().trim().toUpperCase();
    // Run only for SALARY
    if (headName !== "SALARY" && headName !== "SALARY & EMPLOYEE WAGES" && headName !== "EMPLOYEE ADVANCE" && headName !== "MEDICAL ALLOWNCES" && headName !== "HOUSE RENT ALLOWNCES" && headName !== "SPECIAL ALLOWENCES") {
    return;
    }
    var actoid = $(this).val();
    //alert(actoid);
    if (actoid != '') {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/expense/panel/payment_reqst_by_me/ajax/inprocesscheckemp.php",
            type: "POST",
            data: {
                actoid: actoid
            },
            success: function (hulk) {
                var sd = $.trim(hulk);
                var dprtinfo = sd.split("*");
                var baltype = "";
                var sign = Math.sign(parseFloat(dprtinfo[1]));
                if (sign == 1) {
                    baltype = "Credit";
                } else if (sign == -1) {
                    baltype = "Debit";
                }
                function formatDrCr(amount) {
                    amount = parseFloat(amount) || 0;

                    if (amount < 0) {
                        return Math.abs(amount).toFixed(2) + " Dr";
                    } else if (amount > 0) {
                        return amount.toFixed(2) + " Cr";
                    } else {
                        return "0.00";
                    }
                }
                var famnt = (parseFloat(dprtinfo[0]) + parseFloat(dprtinfo[1])) - parseFloat(dprtinfo[2]);
                $("#crdlmt_emp").val(formatDrCr(dprtinfo[0]));
                $("#dbtcdtblnc").val(formatDrCr(dprtinfo[1]));
                $("#dbtcdtblncchk").val(formatDrCr(dprtinfo[1]));
                $("#inprogamnt").val(formatDrCr(dprtinfo[2]));
                $("#pendingtoApprove").val(dprtinfo[3]);
                $("#bankimport").val(dprtinfo[4]);
                $("#pendingtoAsignDtls").val(dprtinfo[5]);
                $("#avalamnt").val(formatDrCr(famnt));
            }
        });
    }

});

var emp_id = $("#credit_to").val();
function getEmployeeOrg(emp_id, callback) {
    $.ajax({
        url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
        type: "POST",
        data: {
            emp_id: emp_id
        },
        success: function(response) {
            //alert(response);
            response = $.trim(response);
            if (typeof callback === "function") {
                callback(response);
            }
        }
    });
}

function showempledger_emp(value){
    
    var cust_id   = $("#credit_to").val();
    var from_date = $("#fdts").val();
    var to_date   = $("#tdts").val(); 

    getEmployeeOrg(cust_id, function(orgns) {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/expense/panel/payrequtil.php", 
            type: "POST",
            data: {action : "singleempledgerstmt",cust_id:cust_id,from_date:from_date,to_date:to_date,orgns:orgns},
            success: function(res){
                //alert(res);
                $("#getCodeModal").modal("show");
                $("#getCode").html(res).show();
                $(".modal-title").html("Employee's Ledger Statement");
            }
        });
    });
}

function showinprocessrcd(usertype, clickedInputField) {
    var cust_id = $("#credit_to").val();
     //alert(clickedInputField);
    var restButNotApprv = '';
    var pendingToAssign = '';
    var totInprocessAmount = '';
    var penToBankingImport = '';
    if (clickedInputField == 'allInprocessDetails') {
        //alert("hii");
        var action = "allInprocessDetails";
        var cust_id = $("#credit_to").val();
         //alert("hii2");
        restButNotApprv = $("#pendingtoApprove").val();
        //alert("hii23");
        pendingToAssign = $("#pendingtoAsignDtls").val();
        totInprocessAmount = $("#inprogamnt").val();
        penToBankingImport = $("#bankimport").val();
    }
    $.ajax({
        url:"<?php echo SITE_URL; ?>/basic/expense/panel/payment_reqst_by_me/inprocessamount_dtls.php",
        type: "POST",
        data: {
            action: action,
            cust_id: cust_id,
            restButNotApprv: restButNotApprv,
            pendingToAssign: pendingToAssign,
            penToBankingImport: penToBankingImport,
            totInprocessAmount: totInprocessAmount
        },

        success: function(res) {
            //alert(res);
            $("#getinpModal").modal("show");
            $("#getinp").html(res).show();
        },
    });
}

</script>
