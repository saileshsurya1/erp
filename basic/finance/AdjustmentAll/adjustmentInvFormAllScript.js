// //======================================================================================
// # Module Name: Finance Module
// # Page Name: Adjustment invocie Entry Form . By Sreedhar Panigrahi
// # About Page: This page is used for Tranport invoice entry Form php pagination.
// # Creation By: Sreedhar Panigrahi
// # Creation Date: 15-10-2023
// # Modification By: Sreedhar Panigrahi
// # Modification Date: 
// # Database Tables: adjustment_actn_history,adjustment_details,adjustment_entry
// //======================================================================================
$(document).ready(function () {
    initializePlugins();
    $('#backButton').on('click', navigateBack);
    $('#invDate').on('keydown', function (event) {
        event.preventDefault();
    });

    $("#dbcd").change(function () {
        var status = this.value;
        if (status == "1") {
            $("#dbet").attr("readonly", false);
            $("#crdt").attr("readonly", true);
            $("#crdt").val('');
        }
        else {
            $("#dbet").attr("readonly", true);
            $("#dbet").val('');
            $("#crdt").attr("readonly", false);
        }
    });
});


function getProjectList() {
    var orgs = $("#orgs").val();

    if (orgs != "") {
        $.ajax({
            url: 'getDetailsField.php',
            data: {
                action: "getProjectList",
                orgs: orgs,
            },
            type: 'POST',
            beforeSend: function () {
                $("#loader").show();
            },
            success: function (response) {
                setTimeout(function () { $("#loader").hide(); }, 1000);
                $('#prjName').html(response);
            }
        });
    } else {
        $('#prjName').html('');
        $('#sprjName').html('');
    }
}
function getSubProjectList() {
    var orgs = $("#orgs").val();
    var prjId = $("#prjName").val();

    if (orgs != "" && prjId != '') {
        $.ajax({
            url: 'getDetailsField.php',
            data: {
                action: "getSubProjectList",
                orgs: orgs,
                prjId: prjId,
            },
            type: 'POST',
            beforeSend: function () {
                $("#loader").show();
            },
            success: function (response) {
                setTimeout(function () { $("#loader").hide(); }, 1000);
                $('#sprjName').html(response);
            }
        });
    } else {
        $('#prjName').html('');
        $('#sprjName').html('');
    }
}

function getName(ityp, str) {
    $('#show_epc_resco' + str).hide();
    if (ityp == 12) {
        $('#show_epc_resco' + str).show();
    }
    if (ityp != "") {
        $.ajax({
            url: 'getDetailsField.php',
            data: {
                action: "getnm",
                ityp: ityp,
            },
            type: 'POST',
            beforeSend: function () {
                $("#loader").show();
            },
            success: function (response) {
                setTimeout(function () { $("#loader").hide(); }, 1000);
                $('#nm' + str).html(response);
            }
        });
    }
}

function getValues() {
    var totamtsd = 0;
    var totamtsc = 0;
    var dbets;
    var crdts;
    var obj = document.getElementsByTagName("input");
    for (var i = 0; i < obj.length; i++) {

        if (obj[i].name == "dbetAmount[]") {
            if (obj[i].value > 0) {
                dbets = parseFloat(obj[i].value);
            }
            else {
                dbets = 0;
            }
            totamtsd = totamtsd + parseFloat(dbets);
        }
        if (obj[i].name == "crdtAmount[]") {
            if (obj[i].value > 0) {
                crdts = parseFloat(obj[i].value);
            }
            else {
                crdts = 0;
            }

            totamtsc = totamtsc + parseFloat(crdts);
        }
    }
    document.getElementById('dbet_tot').value = parseFloat(totamtsd);
    document.getElementById('crdt_total').value = parseFloat(totamtsc);
}
function isNumberKey(evt) {
    var charCode = evt.charCode || evt.keyCode;
    if (charCode !== 8 && charCode !== 46 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    if (charCode === 46 && evt.target.value.includes('.')) {
        return false;
    }
    return true;
}

function show_rescodtls(resco_val, str) {
    let partic_type = $('#ityp' + str).val();

    $('#showresco_dtls' + str).hide();
    if (resco_val == 2 && partic_type == 12) {
        $('#showresco_dtls' + str).show();
    }
}

function get_prjdtls(headnm, str) {   ///get project
    var orgns = $("#org").val();
    if (orgns == "") {
        alert('Please Select Organization..............');

        $('#org').css("border", "2px solid #ec1313");

        $('#org').focus();
        $('#nm').val('');
    }
    if (headnm != '' && orgns != '') {
        $.ajax({
            url: 'getDetailsField.php',
            data: { action: "show_prjdtls", headnm: headnm, orgns: orgns },
            type: 'POST',
            beforeSend: function () { $("#loader").show(); },
            success: function (response) {
                setTimeout(function () { $("#loader").hide(); }, 1000);
                var resp = $.trim(response);
                $('#prj' + str).html(resp);
            }
        });
        //get_subprjdtls($('#prj'+str).val(), str);
    }
    else {
        $('#prj' + str).html("<option value=''>--Select Project--</option>");
        $('#subprj' + str).html("<option value=''>--Select Sub Project--</option>");
        $('#unit' + str).html('<option value="">-- Select UNIT Name --</option>');
    }
}

function get_subprjdtls(prjval, str) {   ///get sub project
    var client_id = $('.getnm' + str + ' select#nm').val();
    if (prjval != '' && client_id != '') {
        $.ajax({
            url: 'getDetailsField.php',
            data: { action: "show_subprjdtls", project_id: prjval, client_id: client_id },
            type: 'POST',
            beforeSend: function () { $("#loader").show(); },
            success: function (result) {
                setTimeout(function () { $("#loader").hide(); }, 1000);
                var resp = $.trim(result);
                $('#subprj' + str).html(resp);
            }
        });
        //get_untnmdtls();
    } else {
        $('#subprj' + str).html("<option value=''>--Select Sub Project--</option>");
        $('#unit' + str).html('<option value="">-- Select UNIT Name --</option>');
    }
}

function get_untnmdtls(subprjval, str) {   ///get unit name
    //alert(subprjval);
    var project_id = $('#prj' + str).val();
    if (project_id != '' && subprjval != '') {
        $.ajax({
            url: 'getDetailsField.php',
            data: { action: "show_unitdtls", project_id: project_id, subprj_id: subprjval },
            type: 'POST',
            beforeSend: function () { $("#loader").show(); },
            success: function (result) {
                setTimeout(function () { $("#loader").hide(); }, 1000);
                var resp = $.trim(result);
                $('#unit' + str).html(resp);
            }
        });
    } else {
        $('#unit' + str).html('<option value="">-- Select UNIT Name --</option>');
    }
}

function initializePlugins() {
    $('.select2').select2();
    $('#invDate').datetimepicker({
        format: 'DD-MM-YYYY'
    });
}

function navigateBack(event) {
    event.preventDefault();
    const previousPageURLs = sessionStorage.getItem('previousPageURLsadj');
    if (previousPageURLs) {
        window.location.href = previousPageURLs;
    } else {
        window.location.href = 'adjustmentEntList.php';
        // window.location.href = "<?php echo SITE_URL; ?>/basic/index.php";
    }
}


$(document).ready(function () {

    $(document).on('change', '.dbcd', function () {
        var status = $(this).val();
        if (status == "1") {
            $(this).closest('tr').find(".dbetAmount").attr("readonly", false);
            $(this).closest('tr').find(".crdtAmount").attr("readonly", true);
            $(this).closest('tr').find(".crdtAmount").val(''); // Clear credit value if debit is selected
        } else {
            $(this).closest('tr').find(".dbetAmount").attr("readonly", true);
            $(this).closest('tr').find(".dbetAmount").val(''); // Clear debit value if credit is selected
            $(this).closest('tr').find(".crdtAmount").attr("readonly", false);
        }
        getValues();
    });
    var isSubmitting = false;
    function disableSubmitButton() {
        $("#submit").prop('disabled', true); // Disable the submit button
    }
    function enableSubmitButton() {
        $("#submit").prop('disabled', false); // Enable the submit button
    }
    function showError(msg) {
        $("#errormsg").text(msg).show();
        $("#errordiv").show().delay(6000).fadeOut();
        enableSubmitButton(); // Re-enable submit button if there's an error
    }
    $("#submit").click(function (event) {
        event.preventDefault();
        var formType = $(this).val();
        if (isSubmitting) {
            return false; // Exit if already submitting
        }
        var formValid = true; // Assume the form is valid at the start
        var detailstableValidation = 1;// Assume the Details table form is valid at the start

        if (formType == 'UpdateInvEntry') {
            var status = $("#status").val();
            var stageNo = $("#stageNo").val();
            if ((status == 0 && stageNo == 0) || (status == 3)) {
                formValid = true;
            } else {
                alert("This Adjustment Invoice Curntry Unable to Update or Edidt !")
                formValid = false;
                return false;
            }
        }
        var orgs = $("#orgs").val();
        if (!orgs) {
            showError("Please select an organization.");
            $("#orgs").select2('open'); // Open select2 on error
            formValid = false;
            return false; // Stop validation on error
        }
        var prjName = $("#prjName").val();
        var sprjName = $("#sprjName").val();
        if (!prjName) {
            showError("Please select an Project.");
            $("#prjName").select2('open'); // Open select2 on error
            formValid = false;
            return false; // Stop validation on error
        }
        if (!sprjName) {
            showError("Please select an Sub-Project.");
            $("#sprjName").select2('open'); // Open select2 on error
            formValid = false;
            return false; // Stop validation on error
        }

        var dtt = $("#invDate").val();
        if (!dtt) {
            showError("Please select a date.");
            $("#invDate").focus(); // Focus on date field on error
            formValid = false;
            return false;
        }

        if (formType == 'Submit') {
            var fileInput = document.getElementById('attchfile');
            if (fileInput && fileInput.files.length > 0) {
                var file = fileInput.files[0];
                var allowedTypes = [
                    'image/jpeg', 'image/jpg', 'image/pjpeg', 'image/pjp',
                    'image/png', 'application/pdf',
                    'application/msword', // .doc
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
                    'application/vnd.ms-excel', // .xls
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
                    'text/csv', // .csv
                    'application/csv', // Alternate .csv MIME type
                    'application/vnd.ms-excel.sheet.macroEnabled.12', // .xlsm (Excel with macros)
                    'application/vnd.ms-excel.template.macroEnabled.12', // .xltm (Excel templates with macros)
                    'application/vnd.ms-excel.addin.macroEnabled.12', // .xlam (Excel add-ins)
                    'application/vnd.oasis.opendocument.spreadsheet' // .ods (OpenDocument Spreadsheet)
                ];

                if (!allowedTypes.includes(file.type)) {
                    showError("! Only jpeg, jpg, pjpeg, pjp, png, pdf , word & Excel files are allowed");
                    $("#attchfile").focus();
                    formValid = false;
                    return false;
                }
                if (file.size > 5 * 1024 * 1024) {
                    showError("! File size must be less than 5MB");
                    $("#attchfile").focus();
                    formValid = false;
                    return false;
                }
            } else {
                showError("! Adjustment Attachment is Mandatory");
                $("#attchfile").focus();
                formValid = false;
                return false;
            }
        } else if (formType == 'UpdateForm') {
            var OldFile = $("#oldAttachment").val();
            // alert(OldFile)
            var fileInput = document.getElementById('attchfile');
            if ((OldFile == '') || (fileInput && fileInput.files.length > 0)) {

                if (fileInput && fileInput.files.length > 0) {
                    var file = fileInput.files[0];
                    var allowedTypes = [
                        'image/jpeg', 'image/jpg', 'image/pjpeg', 'image/pjp',
                        'image/png', 'application/pdf',
                        'application/msword', // .doc
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
                        'application/vnd.ms-excel', // .xls
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
                        'text/csv', // .csv
                        'application/csv', // Alternate .csv MIME type
                        'application/vnd.ms-excel.sheet.macroEnabled.12', // .xlsm (Excel with macros)
                        'application/vnd.ms-excel.template.macroEnabled.12', // .xltm (Excel templates with macros)
                        'application/vnd.ms-excel.addin.macroEnabled.12', // .xlam (Excel add-ins)
                        'application/vnd.oasis.opendocument.spreadsheet' // .ods (OpenDocument Spreadsheet)
                    ];

                    if (!allowedTypes.includes(file.type)) {
                        showError("! Only jpeg, jpg, pjpeg, pjp, png, pdf , word & Excel files are allowed");
                        $("#attchfile").focus();
                        formValid = false;
                        return false;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        showError("! File size must be less than 5MB");
                        $("#attchfile").focus();
                        formValid = false;
                        return false;
                    }
                } else {
                    showError("! Adjustment Attachment is Mandatory");
                    $("#attchfile").focus();
                    formValid = false;
                    return false;
                }
            }
        }

        $("select[name='dbcd[]']").each(function (index) {
            var dbcdValue = $(this).val();
            var ityp = $("select[name='ityp[]']").eq(index).val();
            var nm = $("select[name='nm[]']").eq(index).val();
            var trans_for = $("select[name='trans_for[]']").eq(index).val();
            var prj = $("select[name='prj[]']").eq(index).val();
            var subprj = $("select[name='subprj[]']").eq(index).val();
            var unit = $("select[name='unit[]']").eq(index).val();

            if (dbcdValue === '') {
                showError("Must select Debit or Credit for transaction.");
                $(this).select2('open'); // Open select2 for debit/credit dropdown
                formValid = false;
                detailstableValidation = 0;
                return false;
            }

            if (ityp == '') {
                showError("Must select Particulars.");
                $("select[name='ityp[]']").eq(index).select2('open'); // Open select2 for particulars dropdown
                formValid = false;
                detailstableValidation = 0;
                return false;
            }

            if (nm == '') {
                showError("Must select Head.");
                $("select[name='nm[]']").eq(index).select2('open'); // Open select2 for head dropdown
                formValid = false;
                detailstableValidation = 0;
                return false;
            }
            if (ityp == 12) {
                if (trans_for == '') {
                    showError("Must select Transaction For.");
                    $("select[name='trans_for[]']").eq(index).select2('open'); // Open select2 for transaction dropdown
                    formValid = false;
                    detailstableValidation = 0;
                    return false;
                } else if (trans_for == 2) {
                    if (prj == '') {
                        showError("Must select Project.");
                        $("select[name='prj[]']").eq(index).select2('open'); // Open select2 for project dropdown
                        formValid = false;
                        detailstableValidation = 0;
                        return false;
                    }
                    if (subprj == '') {
                        showError("Must select Sub Project.");
                        $("select[name='subprj[]']").eq(index).select2('open'); // Open select2 for subproject dropdown
                        formValid = false;
                        detailstableValidation = 0;
                        return false;
                    }
                    if (unit == '') {
                        showError("Must select Unit.");
                        $("select[name='unit[]']").eq(index).select2('open'); // Open select2 for unit dropdown
                        formValid = false;
                        detailstableValidation = 0;
                        return false;
                    }
                }
            }
            if (dbcdValue == "1") {
                var dbetAmount = $("input[name='dbetAmount[]']").eq(index).val();
                if (dbetAmount == '') {
                    $("input[name='dbetAmount[]']").eq(index).focus(); // Focus on the debit amount input
                    showError('Please fill the Debit Amount for row ' + (index + 1));
                    formValid = false;
                    detailstableValidation = 0;
                    return false;
                }
            } else if (dbcdValue == "2") {
                var crdtAmount = $("input[name='crdtAmount[]']").eq(index).val();
                if (crdtAmount == '') {
                    $("input[name='crdtAmount[]']").eq(index).focus(); // Focus on the credit amount input
                    showError('Please fill the Credit Amount for row ' + (index + 1));
                    formValid = false;
                    detailstableValidation = 0;
                    return false;
                }
            }
        });

        if (detailstableValidation == 1) {
            var dbet_tot = parseFloat($("#dbet_tot").val()) || 0;
            var crdt_total = parseFloat($("#crdt_total").val()) || 0;
            if (dbet_tot <= 0 || crdt_total <= 0 || dbet_tot !== crdt_total) {
                showError("Total Debit and Credit must be equal and greater than 0.");
                $("#dbet_tot").focus(); // Focus on the debit total field
                formValid = false;
                return false;
            }
            var descp = $("#descpp").val();
            if (descp === '') {
                showError("! Description Required.");
                $("#descpp").focus();
                return false;
            }
        }

        if (!formValid) {
            enableSubmitButton();
            return false;
        }

        // Form is valid, proceed with submission
        isSubmitting = true; // Lock submission
        disableSubmitButton(); // Disable the submit button

        // Prepare FormData for AJAX submission
        var formData = new FormData($("#AdjInvoiceform")[0]);
        if ($("#submit").val() == 'UpdateForm') {
            formData.append('formType', 'UpdateInvEntry'); // Append formType to the FormData
        } else {
            formData.append('formType', 'NewInvEntry'); // Append formType to the FormData
        }

        $.ajax({
            url: "adj_Inv_Submission_handling.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                setTimeout(function () { $("#loader").hide(); }, 1500);
                const previousPageURLs = sessionStorage.getItem('previousPageURLsadj');
                if (typeof response === "string") {
                    response = JSON.parse(response); // Parse the JSON response if it's a string
                }
                if (response.status == 'success') {
                    alert(response.message);
                } else if (response.status == 'error') {
                    alert('An error occurred while processing your request! Please clear your browser history and try again, or contact our support team for assistance.');
                    console.log(response.message);
                }
                if (previousPageURLs) {
                    window.location.href = previousPageURLs;
                } else {
                    window.location.href = "adjustmentEntList.php";
                    // window.location.href = "<?php echo SITE_URL; ?>/basic/index.php";

                }
            },
            error: function (error) {
                console.error('Error submitting form:', error); // Log errors if any
                alert("There was an error submitting the form.");
            }
        });
    });
});
