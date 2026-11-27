<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); /// dynamic approval 
include_once('../../workflownotif.php'); //-for noftification
require_once('../../new_header.php')
?>

<?php
$menuid = $_GET['menuid']; //=manu id 
$sessionid = $_SESSION['ERP_SESS_ID'];
$getempfullnm = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE `id` = '$sessionid'");
$ftchempnm = $getempfullnm->fetch_object();
$empfull_name = $ftchempnm->fullname; //= employee full name
$deptid = getdeptid($con, $sessionid); //= department id
$ip_address = $_SERVER['REMOTE_ADDR']; //-ip address
$created_at = date('Y-m-d H:i:s');
$created_time = date('H:i:s');
?>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id`
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `id`='$id'");
    $row = mysqli_fetch_object($fetch);
}
?>
<title>
    <?php
    if (isset($_GET['id'])) {
        echo "Update Beneficiary Account";
    } else {
        echo "Add Beneficiary Account";
    } ?> : Suryam Group
</title>
<script>
    $(document).ready(function() {
        $('#beneform').on('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting via the browser
            // Perform validation
            let isValid = validateForm();
            var formData = new FormData(this);
            if (isValid) {
                $('#submit').prop('disabled', true).text('Submitting...');
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/ajaxbeneficiaryadd.php', // Replace with your server script URL
                    type: 'POST',
                    data: formData, // Pass the FormData object
                    contentType: false, // Prevent jQuery from automatically transforming the data into a query string
                    processData: false,
                    dataType: "json",
                    //data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        if (response.success === true) {
                            var subtype = response.subtype;
                            var beneficiaryId = response.beneficiaryid;
                            var beneficiaryaccountno = response.beneficiaryaccountno;
                            var beneficiaryifsc = response.beneficiaryifsc;
                            var bankname = response.bankname;

                            $.ajax({
                                url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
                                type: 'POST',
                                data: {
                                    subtype: subtype,
                                    beneficiaryId: beneficiaryId,
                                    beneficiaryaccountno: beneficiaryaccountno,
                                    beneficiaryifsc: beneficiaryifsc,
                                    bankname: bankname
                                }, // Data for the second AJAX call
                                success: function(secondResponse) {
                                    if (secondResponse == 1) {
                                        alert('Beneficiary Successfully Added');
                                        document.location = 'beneficiary_acuntlist.php';
                                    } else if (secondResponse == 2) {
                                        alert('Please Try Again! Record is not updated');
                                    }
                                    $('#submit').prop('disabled', false).text('Submit');
                                },
                                error: function(xhr, status, error) {
                                    $('#responseerror').append('<br>An error occurred during the second call: ' + error);
                                    $('#submit').prop('disabled', false).text('Submit');
                                }
                            });
                        } else {
                            // Handle failure or other conditions
                            console.log('Request failed or success was false');
                            alert(response.errormsg);
                            $('#submit').prop('disabled', false).text('Submit');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('An error occurred during the first call: ' + error);
                        $('#submit').prop('disabled', false).text('Submit');
                    }
                });
            }
        });

        $('#beneeditform').on('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting via the browser
            // Perform validation
            let IsValid = editvalidateForm();
            var formData = new FormData(this);
            if (IsValid) {
                $('#submit').prop('disabled', true).text('Submitting...');
                $.ajax({
                    url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/ajaxbeneficiaryedit.php', // Replace with your server script URL
                    type: 'POST',
                    data: formData, // Pass the FormData object
                    contentType: false, // Prevent jQuery from automatically transforming the data into a query string
                    processData: false,
                    dataType: "json",
                    //data: $(this).serialize(), // Serialize form data
                    success: function(response) {
                        if (response.success === true) {
                            var subtype = response.subtype;
                            var beneficiaryId = response.beneficiaryid;
                            var beneficiaryaccountno = response.beneficiaryaccountno;
                            var beneficiaryifsc = response.beneficiaryifsc;
                            var bankname = response.bankname;
                            $.ajax({
                                url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/axisbnkbeneficiaryadd.php',
                                type: 'POST',
                                data: {
                                    subtype: subtype,
                                    beneficiaryId: beneficiaryId,
                                    beneficiaryaccountno: beneficiaryaccountno,
                                    beneficiaryifsc: beneficiaryifsc,
                                    bankname: bankname
                                }, // Data for the second AJAX call
                                success: function(secondResponse) {
                                    if (secondResponse == 1) {
                                        /* for notification */
                                        var stage_no = 0;
                                        var apvl_status = 0;
                                        var page_url = "master_fin/beneficiary/beneficiary_acuntlist.php";
                                        /* end of notification */
                                        $.ajax({
                                            url: '<?php echo SITE_URL; ?>/basic/master_fin/beneficiary/getApprover.php', // PHP script that runs the getapprover function
                                            type: 'POST',
                                            data: {
                                                stage_no: stage_no,
                                                apvl_status: apvl_status,
                                                page_url: page_url
                                            },
                                            success: function(approverResponse) {
                                                if (approverResponse == 5) {
                                                    alert('Beneficiary Successfully Added');
                                                    document.location = 'beneficiary_acuntlist.php';
                                                }
                                            },
                                            error: function(xhr, status, error) {
                                                console.log('Error while fetching approver: ' + error);
                                            }
                                        });
                                    } else if (secondResponse == 2) {
                                        alert('Please Try Again! Record is not updated');
                                    }
                                    $('#submit').prop('disabled', false).text('Submit');
                                },
                                error: function(xhr, status, error) {
                                    $('#responseerror').append('<br>An error occurred during the second call: ' + error);
                                    $('#submit').prop('disabled', false).text('Submit');
                                }
                            });
                        } else {
                            // Handle failure or other conditions
                            console.log('Request failed or success was false');
                            alert(response.errormsg);
                            $('#submit').prop('disabled', false).text('Submit');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#responseerror').html('An error occurred: ' + error);
                        $('#submit').prop('disabled', false).text('Submit');
                    }
                });
            }
        });

        function validateForm() {
            var subtype = $("#subtype").val().trim();
            var beneficiary_nm = $("#beneficiary_nm").val().trim();
            var accunt_type = $("#accunt_type").val();
            var domtic_account_no = $("#domtic_account_no").val().trim();
            var domtic_banknm = $("#domtic_banknm").val().trim();
            var domtic_branchnam = $("#domtic_branchnam").val().trim();
            var domtic_ifsc = $("#domtic_ifsc").val().trim();
            var intrntnal_account_no = $("#intrntnal_account_no").val().trim();
            var intrntnal_banknm = $("#intrntnal_banknm").val().trim();
            var intrntnal_branchnam = $("#intrntnal_branchnam").val().trim();
            var swift_code = $("#swift_code").val().trim();
            var bnkdtls_attch = $("#bnkdtls_attch").val().trim();
            var bhimscrnshot_attch = $("#bhimscrnshot_attch").val().trim();
            var reqmsg = $("#reqmsg").val().trim();
            var domtic_reaccount_no = $("#reenter_account_no").val().trim();
            var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val().trim();
            let isValid = true;

            if (subtype == '') {
                $('#subtypediv').focus();
                $('#subtypemsg').html("Select The SubType !");
                $('#errorsubtype').show().delay(6000).fadeOut();
                isValid = false;
            } else if (beneficiary_nm == '') {
                $('#beneficiary_nmdiv').focus();
                $('#beneficiary_nmmsg').html("Select The Beneficiary !");
                $('#errorbeneficiary_nm').show().delay(6000).fadeOut();
                isValid = false;
            } else if (accunt_type == '') {
                $('#accunt_typemsg').html("Select The Account Type !");
                $('#erroraccunt_type').show().delay(6000).fadeOut();
                $('#accunt_typediv').focus();
                isValid = false;
            } else if (accunt_type == 'Domestic' && domtic_account_no == '') {
                $('#domtic_account_nomsg').html("Enter The Account Number !");
                $('#errordomtic_account_no').show().delay(6000).fadeOut();
                $('#domtic_account_no').focus();
                isValid = false;
            } else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
                $('#reenter_account_nomsg').html("Enter The Account Number !");
                $('#errorreenter_account_no').show().delay(6000).fadeOut();
                $('#reenter_account_no').focus();
                isValid = false;
            } else if (domtic_reaccount_no != domtic_account_no) {
                $('#reenter_account_nomsg').html("Account number and Re-enter account number dose not match !");
                $('#errorreenter_account_no').show().delay(6000).fadeOut();
                $('#reenter_account_no').focus();
                isValid = false;
            } else if (accunt_type == 'Domestic' && domtic_banknm == '') {
                $('#domtic_banknmmsg').html("Enter The Bank Name !");
                $('#errordomtic_banknm').show().delay(6000).fadeOut();
                $('#domtic_banknm').focus();
                isValid = false;
            } else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
                $('#domtic_branchnammsg').html("Enter The Branch Name !");
                $('#errordomtic_branchnam').show().delay(6000).fadeOut();
                $('#domtic_branchnam').focus();
                isValid = false;
            } else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
                $('#domtic_ifscmsg').html("Enter The IFSC Code !");
                $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                $('#domtic_ifsc').focus();
                isValid = false;
            } else if (accunt_type == 'International' && intrntnal_account_no == '') {
                $('#intrntnal_account_nomsg').html("Enter The Account Number !");
                $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                $('#intrntnal_account_no').focus();
                isValid = false;
            } else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
                $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
                $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                $('#reenter_intrnal_account_no').focus();
                isValid = false;
            } else if (intrntnal_reaccount_no != intrntnal_account_no) {
                $('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number dose not match !");
                $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                $('#reenter_intrnal_account_no').focus();
                isValid = false;
            } else if (accunt_type == 'International' && intrntnal_banknm == '') {
                $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
                $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
                $('#intrntnal_banknm').focus();
                isValid = false;
            } else if (accunt_type == 'International' && intrntnal_branchnam == '') {
                $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
                $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
                $('#intrntnal_branchnam').focus();
                isValid = false;
            } else if (accunt_type == 'International' && swift_code == '') {
                $('#swift_codemsg').html("Enter The SWIFT Code !");
                $('#errorswift_code').show().delay(6000).fadeOut();
                $('#swift_code').focus();
                isValid = false;
            } else if (bnkdtls_attch == '') {
                $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
                $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
                $('#bnkdtls_attch').focus();
                isValid = false;
            } else if (bhimscrnshot_attch == '') {
                $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
                $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
                $('#bhimscrnshot_attch').focus();
                isValid = false;
            } else if (reqmsg == '') {
                $('#reqmsgmsg').html("Enter Message Or Remarks !");
                $('#errorreqmsg').show().delay(6000).fadeOut();
                $('#reqmsg').focus();
                isValid = false;
            }
            return isValid;
        }

        function editvalidateForm() {
            var subtype = $("#subtype").val().trim();
            var beneficiary_nm = $("#beneficiary_nm").val().trim();
            var accunt_type = $("#accunt_type").val();
            var domtic_account_no = $("#domtic_account_no").val().trim();
            var domtic_banknm = $("#domtic_banknm").val().trim();
            var domtic_branchnam = $("#domtic_branchnam").val().trim();
            var domtic_ifsc = $("#domtic_ifsc").val().trim();
            var intrntnal_account_no = $("#intrntnal_account_no").val().trim();
            var intrntnal_banknm = $("#intrntnal_banknm").val().trim();
            var intrntnal_branchnam = $("#intrntnal_branchnam").val().trim();
            var swift_code = $("#swift_code").val().trim();
            var bnkdtls_attch = $("#attchmnt1").val().trim();
            var oldbnkdtls_attch = $("#oldbnkdtls_attch").val();
            var bhimscrnshot_attch = $("#attchmnt2").val().trim();
            var oldbhimscrnshot_attch = $("#oldbhimscrnshot_attch").val();
            var reqmsg = $("#reqmsg").val().trim();
            var domtic_reaccount_no = $("#reenter_account_no").val().trim();
            var intrntnal_reaccount_no = $("#reenter_intrnal_account_no").val().trim();
            let IsValid = true;

            if (subtype == '') {
                $('#subtypediv').focus();
                $('#subtypemsg').html("Select The SubType !");
                $('#errorsubtype').show().delay(6000).fadeOut();
                IsValid = false;
            } else if (beneficiary_nm == '') {
                $('#beneficiary_nmdiv').focus();
                $('#beneficiary_nmmsg').html("Select The Beneficiary !");
                $('#errorbeneficiary_nm').show().delay(6000).fadeOut();
                IsValid = false;
            } else if (accunt_type == '') {
                $('#accunt_typemsg').html("Select The Account Type !");
                $('#erroraccunt_type').show().delay(6000).fadeOut();
                $('#accunt_typediv').focus();
                IsValid = false;
            } else if (accunt_type == 'Domestic' && domtic_account_no == '') {
                $('#domtic_account_nomsg').html("Enter The Account Number !");
                $('#errordomtic_account_no').show().delay(6000).fadeOut();
                $('#domtic_account_no').focus();
                IsValid = false;
            } else if (accunt_type == 'Domestic' && domtic_reaccount_no == '') {
                $('#reenter_account_nomsg').html("Enter The Account Number !");
                $('#errorreenter_account_no').show().delay(6000).fadeOut();
                $('#reenter_account_no').focus();
                IsValid = false;
            } else if (domtic_reaccount_no != domtic_account_no) {
                $('#reenter_account_nomsg').html("Account number and Re-enter account number dose not match !");
                $('#errorreenter_account_no').show().delay(6000).fadeOut();
                $('#reenter_account_no').focus();
                IsValid = false;
            } else if (accunt_type == 'Domestic' && domtic_banknm == '') {
                $('#domtic_banknmmsg').html("Enter The Bank Name !");
                $('#errordomtic_banknm').show().delay(6000).fadeOut();
                $('#domtic_banknm').focus();
                IsValid = false;
            } else if (accunt_type == 'Domestic' && domtic_branchnam == '') {
                $('#domtic_branchnammsg').html("Enter The Branch Name !");
                $('#errordomtic_branchnam').show().delay(6000).fadeOut();
                $('#domtic_branchnam').focus();
                IsValid = false;
            } else if (accunt_type == 'Domestic' && domtic_ifsc == '') {
                $('#domtic_ifscmsg').html("Enter The IFSC Code !");
                $('#errordomtic_ifsc').show().delay(6000).fadeOut();
                $('#domtic_ifsc').focus();
                IsValid = false;
            } else if (accunt_type == 'International' && intrntnal_account_no == '') {
                $('#intrntnal_account_nomsg').html("Enter The Account Number !");
                $('#errorintrntnal_account_no').show().delay(6000).fadeOut();
                $('#intrntnal_account_no').focus();
                IsValid = false;
            } else if (accunt_type == 'International' && intrntnal_reaccount_no == '') {
                $('#reenter_intrnal_account_nomsg').html("Enter The Account Number !");
                $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                $('#reenter_intrnal_account_no').focus();
                IsValid = false;
            } else if (intrntnal_reaccount_no != intrntnal_account_no) {
                $('#reenter_intrnal_account_nomsg').html("Account number and Re-enter account number dose not match !");
                $('#errorreenter_intrnal_account_no').show().delay(6000).fadeOut();
                $('#reenter_intrnal_account_no').focus();
                IsValid = false;
            } else if (accunt_type == 'International' && intrntnal_banknm == '') {
                $('#intrntnal_banknmmsg').html("Enter The Bank Name !");
                $('#errorintrntnal_banknm').show().delay(6000).fadeOut();
                $('#intrntnal_banknm').focus();
                IsValid = false;
            } else if (accunt_type == 'International' && intrntnal_branchnam == '') {
                $('#intrntnal_branchnammsg').html("Enter The Branch Name !");
                $('#errorintrntnal_branchnam').show().delay(6000).fadeOut();
                $('#intrntnal_branchnam').focus();
                IsValid = false;
            } else if (accunt_type == 'International' && swift_code == '') {
                $('#swift_codemsg').html("Enter The SWIFT Code !");
                $('#errorswift_code').show().delay(6000).fadeOut();
                $('#swift_code').focus();
                IsValid = false;
            } else if (bnkdtls_attch == '' && oldbnkdtls_attch == '') {
                $('#bnkdtls_attchmsg').html("Provide Bank Details Attachment !");
                $('#errorbnkdtls_attch').show().delay(6000).fadeOut();
                $('#bnkdtls_attch').focus();
                IsValid = false;
            } else if (bhimscrnshot_attch == '' && oldbhimscrnshot_attch == '') {
                $('#bhimscrnshot_attchmsg').html("Provide Bhim Screenshot Attachment !");
                $('#errorbhimscrnshot_attch').show().delay(6000).fadeOut();
                $('#bhimscrnshot_attch').focus();
                IsValid = false;
            } else if (reqmsg == '') {
                $('#reqmsgmsg').html("Enter Message Or Remarks !");
                $('#errorreqmsg').show().delay(6000).fadeOut();
                $('#reqmsg').focus();
                IsValid = false;
            }
            return IsValid;
        }
    });
</script>

<script>
    function getBeneficiarydtls() {
        var sbtypid = $('#subtype').val();
        //alert(sbtypid);
        if (sbtypid != '') {
            $.ajax({
                url: 'get_beneficiarydtls.php',
                data: {
                    sbtypid: sbtypid
                },
                type: 'POST',
                success: function(response) {
                    var resp = $.trim(response);
                    $("#beneficiary_nm").html(resp);
                }
            });
        } else {
            $("#beneficiary_nm").html("<option value=''>Pick A Valid SubType</option>");
        }
    }

    $(document).ready(function() { //allow only 11 char or digit
        $('input[name="domtic_ifsc"]').attr({
            maxLength: 11
        });
    });


    $(document).ready(function() { //allow only number
        $('.numbr').each(function() {
            $(this).keyup(function() {
                this.value = this.value.replace(/[^0-9 ]/g, '');
            });
        });

    });
    $(document).ready(function() {
        $('#accunt_type').change(function() {
            if (this.value == 'Domestic') {
                $('#domesticdtls').show();
                $('#internationaldtls').hide();
            } else if (this.value == 'International') {
                $('#internationaldtls').show();
                $('#domesticdtls').hide();
            } else {
                $('#domesticdtls').hide();
                $('#internationaldtls').hide();
            }
        });
    });
</script>

<!-- Sreedhar Attachment modal Style -->
<style>
    .verify-row {
        transition: all 0.4s ease;
    }

    .verify-row.removing {
        opacity: 0;
        transform: translateX(-20px);
    }

    .badge {
        font-size: 11px;
    }

    .premium-modal {
        border-radius: 8px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    #verifyList {
        margin-top: 10px;
    }

    .verify-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 10px;
        margin-bottom: 8px;
        border-radius: 6px;
        background: #f8f9fb;
        transition: all 0.3s ease;
    }

    .verify-row.success {
        background: #eafaf1;
    }

    .verify-row.error {
        background: #fdecea;
    }

    .file-name {
        font-weight: 500;
        color: #333;
    }

    .status-label {
        font-weight: 600;
    }

    .status-loading {
        color: #f0ad4e;
    }

    .status-success {
        color: #28a745;
    }

    .status-error {
        color: #dc3545;
    }

    #finalStatus {
        margin-top: 15px;
        font-size: 15px;
        font-weight: 600;
    }
</style>

<?php if (isset($msg)) { ?>
    <script type="text/javascript">
        $(document).ready(function() {
            swal({
                title: 'FINANCE!',
                text: '<?= $msg; ?> !',
                type: 'success',
                confirmButtonColor: '#27934b',
                confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value == true) {
                    window.location = "beneficiary_acuntlist.php";
                }
            });
        });
    </script>
<?php
}
if (isset($errormsg)) { ?>
    <script type="text/javascript">
        $(document).ready(function() {
            swal({
                title: 'FINANCE!',
                text: '<?= $errormsg; ?> !',
                type: 'error',
                confirmButtonColor: '#b72727',
                confirmButtonText: 'Ok'
            }).then((result) => {
                if (result.value == true) {
                    window.location = "beneficiary_acuntlist.php";
                }
            });
        });
    </script>
<?php
}
?>
<div id="page-wrapper">
    <div class="container-fluid">
        <section class="top-sec">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <h4 class="alert-success p-3 fw-bolder">
                        <?php if (isset($_GET['id'])) {
                            echo "Update Beneficiary Account";
                        } else {
                            echo "Add Beneficiary Account";
                        } ?>
                        <span class="float-right list_icon mt-1">
                            <a href="##" onClick='javascript:location.href="beneficiary_acuntlist.php"'><i class="fa-duotone fa-square-left fa-xl"></i></a>
                        </span>
                    </h4>
                </div>
            </div>

            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-md-12" id="responseerror" style="display:none;" align="center"> </div>

                    <form name="form" method="post" class="forms-sample" style="margin-left: 5px;" enctype="multipart/form-data" id="<?php echo isset($_GET['id']) ? 'beneeditform' : 'beneform'; ?>">
                        <fieldset>
                            <legend>
                                <h5><b style="color: #752c2c;">Details: </b></h5><span style="font-size: 11px; font-weight: bolder; color: #8e7038;">** Kindly don't refresh the page while entering Beneficiary Account Details.</span>
                            </legend>
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="subtype">SubType</label>
                                            <div id="subtypediv">
                                                <select class="form-control select2" name="subtype" id="subtype" onchange="getBeneficiarydtls();">
                                                    <?php
                                                    $getsubtypqr = mysqli_query($con, "SELECT `id`,`subtypenm` FROM `fin_grouping_subtype` WHERE `status`='1' AND `lnkwith`!='Indivisual' AND `lnkwith`!='' ORDER BY subtypenm ASC");
                                                    echo "<option value=''>-- Select SubType --</option>";
                                                    $selected = "selected";
                                                    while ($fthsbtyp = mysqli_fetch_object($getsubtypqr)) {
                                                        if (isset($_GET['id'])) { ?>
                                                            <option value="<?php echo $fthsbtyp->id; ?>"
                                                                <?php if ($row->subtype == $fthsbtyp->id) {
                                                                    echo $selected;
                                                                } ?>><?php echo $fthsbtyp->subtypenm; ?></option>
                                                    <?php
                                                        } else {
                                                            echo "<option value='" . $fthsbtyp->id . "'>" . $fthsbtyp->subtypenm . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-12" id="errorsubtype" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="subtypemsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="beneficiary_nm">Beneficiary</label>
                                            <div id="beneficiary_nmdiv">
                                                <select class="form-control select2" name="beneficiary_nm" id="beneficiary_nm">
                                                    <?php
                                                    $sql = mysqli_query($con, "SELECT `lnkwith`, `col_nm` FROM `fin_grouping_subtype` WHERE `id`='$row->subtype'");
                                                    $selected = "selected";
                                                    echo "<option value=''>-- Select Beneficiary --</option>";
                                                    $res = mysqli_fetch_object($sql);
                                                    $lnkwith = $res->lnkwith;
                                                    $col_nm = $res->col_nm;
                                                    $beneficiary_nmid = $row->beneficiary_nm;

                                                    if ($col_nm != '') {
                                                        $qury = mysqli_query($con, "SELECT `id`, $col_nm FROM $lnkwith");
                                                        while ($row1 = mysqli_fetch_object($qury)) {
                                                            if (isset($_GET['id'])) {
                                                    ?>
                                                                <option value="<?php echo $row1->id ?>" <?php if ($row->beneficiary_nm == $row1->id) {
                                                                                                            echo $selected;
                                                                                                        } ?>><?php echo $row1->$col_nm; ?></option>
                                                    <?php
                                                            } else {
                                                                echo "<option value='" . $row1->id . "'>" . $row1->$col_nm . "</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-md-12" id="errorbeneficiary_nm" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="beneficiary_nmmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="accunt_type">Account Type</label>
                                            <div id="accunt_typediv">
                                                <select class="form-control" name="accunt_type" id="accunt_type">
                                                    <option value="">-- Select Account Type --</option>
                                                    <?php if (isset($_GET['id'])) {
                                                    ?>
                                                        <option value="Domestic" <?php if ($row->accunt_type == 'Domestic') {
                                                                                        echo "selected";
                                                                                    } ?>>Domestic</option>
                                                        <option value="International" <?php if ($row->accunt_type == 'International') {
                                                                                            echo "selected";
                                                                                        } ?>>International</option>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <option value="Domestic">Domestic</option>
                                                        <option value="International">International</option>
                                                    <?php
                                                    } ?>
                                                </select>
                                            </div>
                                            <div class="col-md-12" id="erroraccunt_type" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="accunt_typemsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--- Start Domestic--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="domesticdtls" <?php if (!(isset($_GET['id']) && ($row->accunt_type == 'Domestic'))) {
                                                                                                            echo "style='display: none;'";
                                                                                                        } ?>>
                                    <div class="form-row">
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="domtic_account_no">Account Number</label>
                                                <input type="password" class="form-control numbr" name="domtic_account_no" id="domtic_account_no" placeholder="Enter Account Number" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
                                                                                                                                                                                                echo $row->account_no;
                                                                                                                                                                                            } ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                            </div>
                                            <div class="col-md-12" id="errordomtic_account_no" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="domtic_account_nomsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="reenter_account_no">Re enter Account Number</label>
                                                <input type="text" class="form-control numbr" name="reenter_account_no" id="reenter_account_no" placeholder="ReEnter Account Number" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
                                                                                                                                                                                                echo $row->account_no;
                                                                                                                                                                                            } ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                            </div>
                                            <div class="col-md-12" id="errorreenter_account_no" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="reenter_account_nomsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="domtic_banknm">Bank Name</label>
                                                <input type="text" class="form-control alphbt" name="domtic_banknm" id="domtic_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
                                                                                                                                                                                                                                echo $row->banknm;
                                                                                                                                                                                                                            } ?>" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errordomtic_banknm" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="domtic_banknmmsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="domtic_branchnam">Branch Name</label>
                                                <input type="text" class="form-control" name="domtic_branchnam" id="domtic_branchnam" placeholder="Enter Branch Name" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
                                                                                                                                                                                    echo $row->branchnam;
                                                                                                                                                                                } ?>" autocomplete="off">
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12" id="errordomtic_branchnam" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="domtic_branchnammsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="ifscdtls">
                                            <div class="form-group">
                                                <label for="domtic_ifsc">IFSC Code</label>
                                                <input type="text" class="form-control" name="domtic_ifsc" id="domtic_ifsc" placeholder="Enter IFSC Code" maxlength="11" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'Domestic')) {
                                                                                                                                                                                    echo $row->domtic_ifsc;
                                                                                                                                                                                } ?>" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errordomtic_ifsc" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="domtic_ifscmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!---- end  Domestic--->
                                <!--- Start International--->
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="internationaldtls"
                                    <?php if (!(isset($_GET['id']) && ($row->accunt_type == 'International'))) {
                                        echo "style='display: none;'";
                                    } ?>>
                                    <div class="form-row">
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="intrntnal_account_no">Account Number</label>
                                                <input type="password" class="form-control numbr" name="intrntnal_account_no" id="intrntnal_account_no" placeholder="Enter Account Number" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
                                                                                                                                                                                                        echo $row->account_no;
                                                                                                                                                                                                    } ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                            </div>
                                            <div class="col-lg-12" id="errorintrntnal_account_no" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="intrntnal_account_nomsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="reenter_intrnal_account_no">Re enter Account Number</label>
                                                <input type="text" class="form-control numbr" name="reenter_intrnal_account_no" id="reenter_intrnal_account_no" placeholder="ReEnter Account Number" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
                                                                                                                                                                                                                echo $row->account_no;
                                                                                                                                                                                                            } ?>" autocomplete="off" onCopy="return false" onDrag="return false" onDrop="return false" onPaste="return false">
                                            </div>
                                            <div class="col-md-12" id="errorreenter_intrnal_account_no" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="reenter_intrnal_account_nomsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="intrntnal_banknm">Bank Name</label>
                                                <input type="text" class="form-control alphbt" name="intrntnal_banknm" id="intrntnal_banknm" placeholder="Enter Bank Name" onkeydown="return /[a-z ]/i.test(event.key)" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
                                                                                                                                                                                                                                    echo $row->banknm;
                                                                                                                                                                                                                                } ?>" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errorintrntnal_banknm" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="intrntnal_banknmmsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                            <div class="form-group">
                                                <label for="intrntnal_branchnam">Branch Name</label>
                                                <input type="text" class="form-control" name="intrntnal_branchnam" id="intrntnal_branchnam" placeholder="Enter Branch Name" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
                                                                                                                                                                                        echo $row->branchnam;
                                                                                                                                                                                    } ?>" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errorintrntnal_branchnam" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="intrntnal_branchnammsg"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12" id="swift_codedtls">
                                            <div class="form-group">
                                                <label for="swift_code">SWIFT Code</label>
                                                <input type="text" class="form-control" name="swift_code" id="swift_code" placeholder="Enter SWIFT Code" value="<?php if (isset($_GET['id']) && ($row->accunt_type == 'International')) {
                                                                                                                                                                    echo $row->swift_code;
                                                                                                                                                                } ?>" autocomplete="off">
                                            </div>
                                            <div class="col-md-12" id="errorswift_code," style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="swift_code,msg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--- End International--->
                                <div class="col-lg-12">
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group imgDiv">
                                            <label for="bnkdtls_attch">Bank Details</label>
                                            <!-- Sreedhar Edit this secction 19-02-2026 -->
                                            <div style="position:relative;">
                                                <input type="file" name="bnkdtls_attch"
                                                    id="<?php echo isset($_GET['id']) ? 'attchmnt1' : 'bnkdtls_attch'; ?>"
                                                    class="form-control attachment"
                                                    autocomplete="off"
                                                    accept=".jpg, .jpeg, .png"
                                                    multiple> <span class="badge" id="fileCount" style="position:absolute;top:8px;right:10px;display:none;background:#5cb85c;"></span>
                                            </div>
                                            <small class="text-danger error-msg" id="err-attachment"></small>
                                            <input type="hidden" name="apiAttachVerifi" id="apiAttachVerifi" value="0">
                                            <small class="text-danger error-msg" id="err-apiAttachVerifi"></small>
                                            <!--End of  Sreedhar Edit this secction 19-02-2026 -->
                                            <span style="font-size:12px;" class="text-primary">(Upload passbook and cheque book front page )Only JPG,JPEG,PNG Image allowed.</span>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                if ($row->bnkdtls_attch != '') { ?>
                                                    <img src="<?php echo 'images/bnkdtls_attch/' . $row->bnkdtls_attch; ?>" height=80 width=80 class="thumbnail">
                                                    <input type="hidden" name="oldbnkdtls_attch" id="oldbnkdtls_attch" value="<?php echo $row->bnkdtls_attch; ?> " class="form-control">
                                            <?php
                                                }
                                            } ?>
                                            <div class="col-md-12" id="errorbnkdtls_attch" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="bnkdtls_attchmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group imgDiv">
                                            <label for="bhimscrnshot_attch">Bhim Screenshot</label>

                                            <input type="file" name="bhimscrnshot_attch" id="<?php if (isset($_GET['id'])) {
                                                                                                    echo "attchmnt2";
                                                                                                } else {
                                                                                                    echo "bhimscrnshot_attch";
                                                                                                } ?>" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png">

                                            <span style="font-size:10px;" class="text-primary">Only JPG,JPEG,PNG Image allowed.</span>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                if ($row->bhimscrnshot_attch != '') { ?>
                                                    <img src="<?php echo 'images/bhimscreenshot_attch/' . $row->bhimscrnshot_attch; ?>" height=80 width=80 class="thumbnail">
                                                    <input type="hidden" name="oldbhimscrnshot_attch" value="<?php echo $row->bhimscrnshot_attch; ?> " class="form-control">
                                            <?php
                                                }
                                            } ?>
                                            <div class="col-md-12" id="errorbhimscrnshot_attch" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="bhimscrnshot_attchmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="reqmsg">Message/Remarks</label>
                                            <input type="hidden" name="menuid" id="menuid" value="<?php echo $_GET['menuid']; ?> " class="form-control">
                                            <input type="hidden" name="deptid" id="deptid" value="<?php echo $deptid; ?> " class="form-control">
                                            <input type="hidden" name="sessionid" id="sessionid" value="<?php echo $sessionid; ?> " class="form-control">
                                            <input type="hidden" name="rowid" id="rowid" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo $_GET['id'];
                                                                                                } else {
                                                                                                    echo "";
                                                                                                } ?> " class="form-control">
                                            <textarea class="form-control" name="reqmsg" id="reqmsg" rows="3" placeholder="Any Remarks or Message" autocomplete="off" style="resize: none;"><?php if (isset($_GET['id'])) {
                                                                                                                                                                                                echo $row->reqmsg;
                                                                                                                                                                                            } ?></textarea>
                                            <div class="col-md-12" id="errorreqmsg" style="display:none;" align="center">
                                                <strong style="color:red;font-size: 12px;" id="reqmsgmsg"></strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                        echo "updatesbmt";
                                                                    } else {
                                                                        echo "submit";
                                                                    } ?>" id="submit" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo "UPDATE";
                                                                                                } else {
                                                                                                    echo "ADD";
                                                                                                } ?>" class="btn btn-success mr-2 submit1" style="margin-top: 15px; float: right;">
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                </div>

                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </section>
    </div>

    <!-- Sreedhar Attachment modal -->
    <div class="modal fade" id="verifyModal" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content premium-modal">

                <div class="modal-header">
                    <h4 class="modal-title">Cheque Attachment Verification</h4>
                </div>
                <div class="modal-body">

                    <div class="progress" style="margin-bottom:15px;">
                        <div id="verifyProgressBar" class="progress-bar progress-bar-striped active" role="progressbar" style="width:0%">
                        </div>
                    </div>

                    <div id="verifyCounter" class="text-muted" style="margin-bottom:10px;"></div>
                    <div id="verifyList"></div>
                    <div id="finalStatus" class="text-center" style="display:none;"></div>

                </div>


                <div class="modal-footer">
                    <P class="text-danger " id='userMessage' style="font-size:8px"></P>
                    <button type="button" class="btn btn-warning" id="RemoveInvalidBtn" style="display:none;"> Remove Invalid Files </button>
                    <button type="button" class="btn btn-primary" id="CloseModal" data-dismiss="modal" disabled> Please wait... </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!--New validation-->
<script>
    $(document).ready(function() {
        var acunt_num = false;
        $("#intrntnal_account_no,#domtic_account_no").keyup(function() {
            var account_numbr = $(this).val().trim();
            if (account_numbr != '') {
                $.ajax({
                    url: 'getcheck_avaibility.php',
                    type: 'POST',
                    data: {
                        action: "check_accuntno",
                        account_numbr: account_numbr,
                        rowid: $("#rowid").val(), // hidden input for edit
                        subtype: $("#subtype").val(), // hidden / dropdown
                        beneficiary_nm: $("#beneficiary_nm").val() // hidden / dropdown
                    },
                    success: function(response) {
                        if (response == 1) {
                            // Already exists
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                                .html("Sorry.. Account Number already exists");
                            $("#errordomtic_account_no,#errorintrntnal_account_no")
                                .show().delay(6000).fadeOut();
                            $('.submit1').prop('disabled', true);

                        } else if (response == 2) {
                            // Exists but with different PAN
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                                .html("Account already exists with a different PAN");
                            $("#errordomtic_account_no,#errorintrntnal_account_no")
                                .show().delay(6000).fadeOut();
                            $('.submit1').prop('disabled', true);

                        } else if (response == 0) {
                            // Available
                            acunt_num = true;
                            $('.submit1').prop('disabled', false);
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                                .html("Account number available");
                            $("#errordomtic_account_no,#errorintrntnal_account_no").hide();
                        } else if (response == 3) {
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                                .html("PAN numbers are missing. Please update PAN.");
                            $("#errordomtic_account_no,#errorintrntnal_account_no").show().delay(6000).fadeOut();
                            $('.submit1').prop('disabled', true);
                        } else if (response == 4) {
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                                .html("Same beneficiary with this account number already exists");
                            $("#errordomtic_account_no,#errorintrntnal_account_no").show().delay(6000).fadeOut();
                            $('.submit1').prop('disabled', true);

                        } else {
                            // Unexpected
                            acunt_num = false;
                            $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                                .html("Error checking availability");
                            $('.submit1').prop('disabled', true);
                        }
                    },
                    error: function() {
                        acunt_num = false;
                        $("#domtic_account_nomsg,#intrntnal_account_nomsg")
                            .html("Server error, please try again.");
                        $('.submit1').prop('disabled', true);
                    }
                });
            } else {
                $("#intrntnal_account_no,#domtic_account_no").val('');
                $("#domtic_account_nomsg,#intrntnal_account_nomsg").html("");
                $('.submit1').prop('disabled', false);
            }
        });
    });
</script>
<!--End New Validation-->
<script type="text/javascript">
    $(document).ready(function() {
        ezoom.onInit($('.imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });

    function generateRandomNumber($length = 20) {
        $number = '';
        for ($i = 0; $i < $length; $i++) {
            $number. = random_int(0, 9);
        }
        return $number;
    }
</script>

<!--Sreedhar Attachmetn AI verificaiton script -->
<script>
    $(document).ready(function() {
        $(document).on("click", ".attachment", function() {
            this.value = null;
        });

        $(document).on("change", ".attachment", function() {
            let input = this;
            let files = Array.from(input.files);
            let hiddenField = $("#apiAttachVerifi");
            let badge = $("#fileCount");

            if (!files.length) {
                hiddenField.val(0);
                badge.hide();
                return;
            }

            const ApiLink = "https://sieplindia.co.in/test_api/cheque_val_log/validate.php";
            const apiKey = "teamndisuryainternational019283";
            const fileNameField = 'image';

            hiddenField.val(0);
            $("#verifyList").html("");
            $("#userMessage").html("");
            $("#finalStatus").hide().html("");
            $("#RemoveInvalidBtn").hide();

            $("#verifyProgressBar")
                .css("width", "0%")
                .attr('class', 'progress-bar progress-bar-primary progress-bar-striped active');

            $("#verifyModal").modal({
                backdrop: 'static',
                keyboard: false
            });

            $("#CloseModal").prop("disabled", true)
                .removeClass("btn-success btn-danger")
                .addClass("btn-primary")
                .html('<i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Verifying...');

            let totalFiles = files.length;
            let completed = 0;
            let allVerified = true;
            let validFiles = [];
            let invalidIndexes = [];

            function updateProgress() {
                let percent = Math.round((completed / totalFiles) * 100);
                $("#verifyProgressBar").css("width", percent + "%");
                $("#verifyCounter").text(completed + " of " + totalFiles + " verified");
            }

            files.forEach((file, index) => {
                $("#verifyList").append(`
                <div class="verify-row" id="file_${index}" style="margin-bottom:10px; padding:8px; border-bottom:1px solid #eee; overflow:hidden;">
                    <span class="file-name" style="float:left;"><strong>${file.name}</strong></span>
                    <span class="status-label" style="float:right; color:#999;">
                        <i class="glyphicon glyphicon-refresh glyphicon-spin"></i> Waiting...
                    </span>
                </div>
            `);
            });

            function verifyFile(index) {
                if (index >= totalFiles) {
                    finalizeVerification();
                    return;
                }

                let file = files[index];
                let formData = new FormData();
                formData.append(fileNameField, file);

                fetch(ApiLink, {
                        method: "POST",
                        headers: {
                            "x-api-key": apiKey
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log("Response for " + file.name + ":", data);
                        if (data.status === "success" && (data.result == '1' || data.result == 1)) {
                            validFiles.push(file);
                            $("#file_" + index).find(".status-label")
                                .css("color", "green")
                                .html('<i class="glyphicon glyphicon-ok"></i> Verified');
                        } else {
                            allVerified = false; // This triggers the Red UI
                            invalidIndexes.push(index);
                            $("#file_" + index).find(".status-label")
                                .css("color", "red")
                                .html('<i class="glyphicon glyphicon-remove"></i> Invalid');
                        }
                    })
                    .catch(err => {
                        console.error("API Error:", err);
                        allVerified = false;
                        invalidIndexes.push(index);
                        $("#file_" + index).find(".status-label")
                            .css("color", "orange")
                            .html('<i class="glyphicon glyphicon-warning-sign"></i> Connection Error');
                    })
                    .finally(() => {
                        completed++;
                        updateProgress();
                        verifyFile(index + 1);
                    });
            }

            function finalizeVerification() {
                $("#finalStatus").fadeIn();

                if (allVerified) {
                    hiddenField.val(1);
                    $("#userMessage").html(""); // Clear error message
                    $("#finalStatus").attr('class', 'text-success').html("✔ All attachments are valid.");
                    $("#CloseModal").prop("disabled", false)
                        .attr('class', 'btn btn-success')
                        .html('<i class="glyphicon glyphicon-ok"></i> Close');

                    $("#verifyProgressBar").removeClass("progress-bar-primary progress-bar-danger").addClass("progress-bar-success");
                } else {
                    hiddenField.val(0);
                    $("#userMessage").html('<div class="alert alert-warning" style="margin-top:10px;">Invalid attachments found. You can remove them to proceed with only valid files.</div>');
                    $("#finalStatus").attr('class', 'text-danger').html("✖ Some files failed verification.");
                    $("#RemoveInvalidBtn").show();

                    $("#CloseModal").prop("disabled", false)
                        .attr('class', 'btn btn-danger')
                        .html('<i class="glyphicon glyphicon-remove"></i> Close');

                    $("#verifyProgressBar").removeClass("progress-bar-primary progress-bar-success").addClass("progress-bar-danger");
                }

                $("#verifyProgressBar").removeClass("active progress-bar-striped");
            }

            verifyFile(0);

            $("#RemoveInvalidBtn").off("click").on("click", function() {
                invalidIndexes.forEach(i => {
                    $("#file_" + i).addClass("removing");
                });

                setTimeout(function() {
                    let dt = new DataTransfer();
                    validFiles.forEach(f => dt.items.add(f));
                    input.files = dt.files;

                    hiddenField.val(validFiles.length > 0 ? 1 : 0);
                    badge.text(validFiles.length + " Files").show();

                    invalidIndexes.forEach(i => {
                        $("#file_" + i).remove();
                    });

                    $("#RemoveInvalidBtn").hide();
                    $("#userMessage").html('');
                    $("#finalStatus").removeClass("text-danger").addClass("text-success").html("✔ Invalid files removed. Valid files retained (If any Present).");

                    $("#CloseModal").removeClass("btn-danger").addClass("btn-success").html('Close');
                    $("#verifyProgressBar").removeClass("progress-bar-danger").addClass("progress-bar-success");

                }, 400);
            });

            $("#verifyModal").off("hidden.bs.modal").on("hidden.bs.modal", function() {
                if (!allVerified) {
                    let dt = new DataTransfer();
                    validFiles.forEach(f => dt.items.add(f));
                    input.files = dt.files;
                }

                if (input.files.length > 0) {
                    hiddenField.val(validFiles.length > 0 ? 1 : 0);
                    badge.text(input.files.length + " Files").show();
                } else {
                    hiddenField.val(0);
                    badge.hide();
                }
            });
        });
    });
</script>
<?php require_once('../../new_footer.php');  ?>