<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification 
require_once '../../new_header.php';
?>

<?php
$history = "-1"; // Variable set for History back to just 1 recent page.

if (isset($_POST['usrsbmt'])) // Add query
{
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $loancat = mysqli_real_escape_string($con, $_POST['loancat']);
    $loantype = mysqli_real_escape_string($con, $_POST['loantype']);
    $intitnfrom_typ = mysqli_real_escape_string($con, $_POST['intitnfrom']);
    $sanctnid = mysqli_real_escape_string($con, $_POST['sanctnid']);
    $loansub_typ = mysqli_real_escape_string($con, $_POST['loansub_typ']);
    $lmt_amt = mysqli_real_escape_string($con, $_POST['lmt_amt']);
    $rtofintrst = mysqli_real_escape_string($con, $_POST['rtofintrst']);
    $sublmt_amt = mysqli_real_escape_string($con, $_POST['sublmt_amt']);

    $sanctn_name = mysqli_real_escape_string($con, $_POST['sanctn_name']);
    $alies_name = mysqli_real_escape_string($con, $_POST['alies_name']);

    $empid = $_SESSION['ERP_SESS_ID'];

    if ($intitnfrom_typ == "Bank") {
        $bnkaccno = mysqli_real_escape_string($con, $_POST['bnkaccno']);
        $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
        $bnkbranchnm = mysqli_real_escape_string($con, $_POST['bnkbranchnm']);
        $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);
        $bnkloc = mysqli_real_escape_string($con, $_POST['bnkloc']);
    } else {
        $bnkaccno = mysqli_real_escape_string($con, $_POST['nbfc_accnm']);
        $bnkname = mysqli_real_escape_string($con, $_POST['nbfcnm']);
        $bnkbranchnm = '';
        $ifsc = '';
        $bnkloc = mysqli_real_escape_string($con, $_POST['nbfcloc']);
    }

    $insquery = mysqli_query($con, "INSERT INTO `fin_work_capital`(`org_id`, `loancat`, `loantype`, `intitnfrom_typ`, `sanctnid`, `sanction_name`, `loansub_typ`, `lmt_amt`, `rtofintrst`, `sublmt_amt`, `bnkaccno`, `bnkname`, `bnkbranchnm`, `ifsc`, `bnkloc`, `alies_name`, `status`, `created_by`) VALUES ('$orgname', '$loancat', '$loantype', '$intitnfrom_typ', '$sanctnid', '$sanctn_name', '$loansub_typ', '$lmt_amt', '$rtofintrst', '$sublmt_amt', '$bnkaccno', '$bnkname', '$bnkbranchnm', '$ifsc', '$bnkloc', '$alies_name', '1', '$empid')");

    //$sql = mysqli_query($con, $insquery);

    if ($insquery) {
        $status_type = "Added";
        $notmsg = "Working Capital of " . $bnkname . " " . $bnkaccno . " of Rs." . $lmt_amt . " " . $status_type . " By " . $_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con, $notmsg, $last_id, "Working Capital", "", $lmt_amt, "43", "finance/Working_capital/workingcapital.php", $empid);
        $msg = "<p style='color:#1578a5;'><strong>Successfully Added </strong></p>";
        echo "<script>
                window.location.href = 'workingcapital.php';
        </script>";
    } else {
        $msg = "<p style='color:#1578a5;'><strong>Unable To Add Details</strong></p>";
        echo "<script>
                window.location.href = 'addwrkcaptl_loan.php';
        </script>";
    }
}
?>

<?php
if (isset($_POST['upusrsbm'])) // Update query
{
    $captl_loan_id = $_POST['captl_loan_id'];
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $loancat = mysqli_real_escape_string($con, $_POST['loancat']);
    $loantype = mysqli_real_escape_string($con, $_POST['loantype']);
    $intitnfrom_typ = mysqli_real_escape_string($con, $_POST['intitnfrom']);
    $sanctnid = mysqli_real_escape_string($con, $_POST['sanctnid']);

    if ($_POST['loansub_typ'] !== '') {
        $loansub_typ = mysqli_real_escape_string($con, $_POST['loansub_typ']);
    } else {
        $loansub_typ = mysqli_real_escape_string($con, $_POST['prev_loan_sub_type']);
    }

    $lmt_amt = mysqli_real_escape_string($con, $_POST['lmt_amt']);
    $rtofintrst = mysqli_real_escape_string($con, $_POST['rtofintrst']);
    $sublmt_amt = mysqli_real_escape_string($con, $_POST['sublmt_amt']);

    $sanctn_name = mysqli_real_escape_string($con, $_POST['sanctn_name']);
    $alies_name = mysqli_real_escape_string($con, $_POST['alies_name']);

    $empid = $_SESSION['ERP_SESS_ID'];

    if ($intitnfrom_typ == "Bank") {
        $bnkaccno = mysqli_real_escape_string($con, $_POST['bnkaccno']);
        $bnkname = mysqli_real_escape_string($con, $_POST['bnkname']);
        $bnkbranchnm = mysqli_real_escape_string($con, $_POST['bnkbranchnm']);
        $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);
        $bnkloc = mysqli_real_escape_string($con, $_POST['bnkloc']);
    } else {
        $bnkaccno = mysqli_real_escape_string($con, $_POST['nbfc_accnm']);
        $bnkname = mysqli_real_escape_string($con, $_POST['nbfcnm']);
        $bnkbranchnm = '';
        $ifsc = '';
        $bnkloc = mysqli_real_escape_string($con, $_POST['nbfcloc']);
    }

    $upd = "UPDATE `fin_work_capital` SET `org_id`='$orgname', `loancat`='$loancat', `loantype`='$loantype', `intitnfrom_typ`='$intitnfrom_typ', `sanctnid`='$sanctnid', `sanction_name`='$sanctn_name', `loansub_typ`='$loansub_typ', `lmt_amt`='$lmt_amt', `rtofintrst`='$rtofintrst', `sublmt_amt`='$sublmt_amt', `bnkaccno`='$bnkaccno', `bnkname`='$bnkname', `bnkbranchnm`='$bnkbranchnm', `ifsc`='$ifsc', `bnkloc`='$bnkloc',`alies_name`='$alies_name', `status`='1', `created_by`='$empid', `firstg_apv`='0', `scndstg_apv`='0'  WHERE `id`='$captl_loan_id'";

    $updsql = mysqli_query($con, $upd);

    if ($updsql) {
        $url = SITE_URL;
        $msg = "<p style='color:#1578a5;'><strong>Successfully Updated </strong></p>";
        echo "<script>
                window.location.href = 'workingcapital.php';
        </script>";
        header("Location: " . $url . "/basic/finance/Working_capital/workingcapital.php");
    }
}
?>

<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id` 
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>working capital : Suryam Group</title>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h4 class="page-header"><?php if (isset($_GET['id'])) {
                                        echo 'Update Details';
                                    } else {
                                        echo 'Add  Details';
                                    } ?></h4>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <!-- Body Starts Here -->
        <span style="float:right;">
            <a href="workingcapital.php"><button class="btn btn-warning" style="font-weight: bold;">Back</button></a>
        </span>
        <?php if (isset($msg)) {
            echo "<i style=color:#33D15B;>" . $msg . "</i>";
        } ?>
        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
            <input type="hidden" name="captl_loan_id" value="<?php if (isset($_GET['id'])) {
                                                                    echo $_GET['id'];
                                                                } ?>" />
            <input type="hidden" name="hide_sanc_id" id="hide_sanc_id" value="<?php if (isset($_GET['sanc_id'])) {
                                                                                    echo $_GET['sanc_id'];
                                                                                } ?>" />
            <input type="hidden" name="sanctn_name" value="">
            <!-- START OF BANK DETAILS -->
            <fieldset style="margin-left: 10px;">
                <legend>
                    <h5><b style="color: #752c2c;">Bank/NBFC/Others Details:</b></h5>
                </legend>
                <div class="col-lg-12">
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="orgname">Organisation Name</label>
                            <select class="form-control select2" name="orgname" id="orgname" onChange="loadPage()">
                                <option value="">--- Select ---</option>
                                <?php
                                $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                                $selected = "selected";
                                while ($fthorg = mysqli_fetch_object($getorgs)) {
                                    if (isset($_GET['id'])) {
                                ?>
                                        <option value="<?php echo $fthorg->id; ?>" <?php if ($row->org_id == $fthorg->id) {
                                                                                        echo $selected;
                                                                                    } ?>> <?php echo $fthorg->organisation; ?></option>
                                <?php
                                    } else {
                                        echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="Loan Category">Loan Category</label>
                            <select class="form-control select2" name="loancat" id="loancat">
                                <option value="">--- Select ---</option>
                                <?php
                                if (isset($_GET['id'])) {
                                ?>
                                    <option value="Secured" <?php if ($row->loancat == "Secured") {
                                                                echo "selected";
                                                            } ?>>Secured</option>
                                    <option value="Unsecured" <?php if ($row->loancat == "Unsecured") {
                                                                    echo "selected";
                                                                } ?>>Unsecured</option>
                                <?php
                                } else {
                                ?>
                                    <option value="Secured">Secured</option>
                                    <option value="Unsecured">Unsecured</option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="loanfrom">Loan Type</label>
                            <select class="form-control select2" name="loantype" id="loantype">
                                <option value="">--- Select ---</option>
                                <?php
                                $selected = "";
                                if (isset($_GET['id'])) {
                                    if ($row->loantype == 'Working Capital') {
                                        $selected = 'selected';
                                    }
                                }
                                ?>
                                <option value="Working Capital" <?= $selected ?>>Working Capital</option>
                            </select>
                        </div>
                    </div>


                </div>
                <div class="col-lg-12">
                    <div class="col-lg-3" id="getsecn_data">

                    </div>
                    <div class="col-lg-3" id="lnsbtyp">

                    </div>
                    <div class="col-lg-6" id="ldlmt_subtyp">

                    </div>
                </div>

                <div class="col-lg-12" id="ldbnkdtls">

                </div>

                <div class="col-lg-12">
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="loanfrom">Alies Name</label>
                            <input class="form-control" type="text" name="alies_name" value="<?php if (isset($_GET['id'])) {
                                                                                                    echo $row->alies_name;
                                                                                                } ?>">
                        </div>
                    </div>
                </div>

            </fieldset>
            <!-- END OF BANK DETAILS -->

            <!-- <div class="col-lg-12" style="margin-top: 50px;">
              <input type="submit" name="<?php //if(isset($_GET['id'])) { echo "upusrsbmt"; } else { echo "usrsbmt" ;} 
                                            ?>" id="usrsbmt" value="<?php //if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} 
                                                                    ?>" class="btn btn-success mr-2" style="float:right;">
              </div> -->
            <div class="col-lg-12" style="margin-top: 50px;">
                <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                echo 'upusrsbm';
                                            } else {
                                                echo 'usrsbmt';
                                            } ?>" id="usrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                            echo 'Update';
                                                                        } else {
                                                                            echo 'ADD';
                                                                        } ?>" class="btn btn-success mr-2" style="float:right;">
            </div>
        </form>
        <p style="padding-top:20px;">&nbsp;</p>
        <!-- //Body Ends Here -->
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        $(window).keydown(function(event) {
            if (event.keyCode == 13) {
                event.preventDefault(); // Disable the " Entry " key
                return false;
            }
        });
    });
</script>

<script>
    // Form Validation
    $(document).ready(function() {

        $("#usrsbmt").click(function() {

            var orgname = $("#orgname").val();
            var loancat = $("#loancat").val();
            var loantype = $("#loantype").val();
            var intitnfrom = $("#intitnfrom").val();
            var bnkaccno = $("#bnkaccno").val();
            var bnkname = $("#bnkname").val();
            var bnkbranchnm = $("#bnkbranchnm").val();
            var ifsc = $("#ifsc").val();
            var bnkloc = $("#bnkloc").val();
            var nbfc_accnm = $("#nbfc_accnm").val();
            var nbfcnm = $("#nbfcnm").val();
            var nbfcloc = $("#nbfcloc").val();
            var sanctnid = $("#sanctnid").val();
            var loansub_typ = $("#loansub_typ").val();
            var lmt_amt = $("#lmt_amt").val();
            var rtofintrst = $("#rtofintrst").val();
            var alies_name = $("input[name='alies_name']").val();
            var regex = new RegExp(/^[A-Z]{4}0[A-Z0-9]{6}$/);
            // Checking for Blank Fields.

            if (orgname == '') {
                $('#orgname').css("border", "2px solid #ec1313");
                alert("Organisation cannot be empty");
                $('#orgname').focus();
                return false;
            } else if (loancat == '') {
                $('#loancat').css("border", "2px solid #ec1313");
                alert("Loan Category cannot be empty");
                $('#loancat').focus();
                return false;
            } else if (loantype == '') {
                $('#loantype').css("border", "2px solid #ec1313");
                alert("Loan Type cannot be empty");
                $('#loantype').focus();
                return false;
            } else if (sanctnid == '') {
                $('#sanctnid').css("border", "2px solid #ec1313");
                alert("Sanction ID cannot be empty");
                $('#sanctnid').focus();
                return false;
            }

            // else if( loansub_typ =='')
            // {
            //   $('#loansub_typ').css("border","2px solid #ec1313");
            //   alert("Loan Sub Type cannot be empty");
            //   $('#loansub_typ').focus();
            //   return false;
            // }
            else if (lmt_amt == '') {
                $('#lmt_amt').css("border", "2px solid #ec1313");
                alert("Limit Amount cannot be empty");
                $('#lmt_amt').focus();
                return false;
            } else if (rtofintrst == '') {
                $('#rtofintrst').css("border", "2px solid #ec1313");
                alert("Sub Limit Amount cannot be empty");
                $('#rtofintrst').focus();
                return false;
            } else if (intitnfrom == '') {
                $('#intitnfrom').css("border", "2px solid #ec1313");
                alert("Institution Type cannot be empty");
                $('#intitnfrom').focus();
                return false;
            } else if (intitnfrom == 'Bank' && bnkaccno == '') {
                $('#bnkaccno').css("border", "2px solid #ec1313");
                alert("Account Number cannot be empty");
                $('#bnkaccno').focus();
                return false;
            } else if (intitnfrom == 'Bank' && bnkname == '') {
                $('#bnkname').css("border", "2px solid #ec1313");
                alert("Bank Name cannot be empty");
                $('#bnkname').focus();
                return false;
            } else if (intitnfrom == 'Bank' && bnkbranchnm == '') {
                $('#bnkbranchnm').css("border", "2px solid #ec1313");
                alert("Branch Name cannot be empty");
                $('#bnkbranchnm').focus();
                return false;
            } else if (intitnfrom == 'Bank' && ifsc == '') {
                $('#ifsc').css("border", "2px solid #ec1313");
                alert("IFSC Code cannot be empty");
                $('#ifsc').focus();
                return false;
            } else if (intitnfrom == 'Bank' && ifsc == '' && !regex.test(ifsc)) {
                $('#ifsc').css("border", "2px solid #ec1313");
                alert("Please Enter Valid IFSC Code");
                $('#ifsc').focus();
                return false;
            } else if (intitnfrom == 'Bank' && bnkloc == '') {
                $('#bnkloc').css("border", "2px solid #ec1313");
                alert("Location cannot be empty");
                $('#bnkloc').focus();
                return false;
            } else if (intitnfrom == 'NBFC/Others' && nbfc_accnm == '') {
                $('#nbfc_accnm').css("border", "2px solid #ec1313");
                alert("Account Number cannot be empty");
                $('#nbfc_accnm').focus();
                return false;
            } else if (intitnfrom == 'NBFC/Others' && nbfcnm == '') {
                $('#nbfcnm').css("border", "2px solid #ec1313");
                alert("NBFC Name cannot be empty");
                $('#nbfcnm').focus();
                return false;
            } else if (intitnfrom == 'NBFC/Others' && nbfcloc == '') {
                $('#nbfcloc').css("border", "2px solid #ec1313");
                alert("Location cannot be empty");
                $('#nbfcloc').focus();
                return false;
            } else if (alies_name == '') {
                $('input[name="alies_name"]').css("border", "2px solid #ec1313");
                alert("Alies Name cannot be empty");
                $('input[name="alies_name"]').focus();
                return false;
            } else {
                return true;
            }

        });
    });
</script>

<script>
    $(document).ready(function() {
        loadPage();
        // loadLnsbtyp();
        load_Sbtylmt();
        loadBnkdtls();
    });

    function loadPage() {
        var orgname = $('#orgname').val();
        var captl_loan_id = $('input[name="captl_loan_id"]').val();
        var hide_sanc_id = $('#hide_sanc_id').val();

        var loadpagehtml = '';
        if (orgname !== '') {

            $.ajax({
                url: 'wrk_ajaxapi/get_sactionid.php',
                data: {
                    orgname: orgname,
                    captl_loan_id: captl_loan_id,
                    hide_sanc_id: hide_sanc_id
                },
                type: 'POST',
                // dataType: 'html',
                beforeSend: function() {
                    // alert(this.data);return false;
                },
                success: function(response) {
                    // alert(response);
                    loadpagehtml += '<div class="form-group"> <label for="Sanction ID">Sanction ID</label> <select class="form-control" name="sanctnid" id="sanctnid" onChange="loadBnkdtls(this.value), loadLnsbtyp();">';
                    if (captl_loan_id == '' && hide_sanc_id == '') {
                        loadpagehtml += '<option value="">--- Select ---</option>' + response;
                    }

                    if (captl_loan_id != '' && hide_sanc_id != '') {
                        loadpagehtml += '<option value="">--- Select ---</option>' + response;
                    }
                    loadpagehtml += '</select> </div> ';

                    $('#getsecn_data').html(loadpagehtml);

                    loadLnsbtyp();
                }
            });

        } else {
            $('#getsecn_data').html(loadpagehtml);
        }

    }
</script>
<script>
    ////////////////Loan Sub Type//////////////////
    function loadLnsbtyp() {
        var sancid = $('#sanctnid').val();
        var hide_sanc_id = $('#hide_sanc_id').val();
        var captl_loan_id = $('input[name="captl_loan_id"]').val();

        if (sancid !== '') {
            var sanctionid_name = $('#sanctnid').find("option:selected").text();
        } else {
            var sanctionid_name = '';
        }
        $.ajax({
            url: "wrk_ajaxapi/get_lnsubtyp.php",
            data: {
                sancid: sancid,
                captl_loan_id: captl_loan_id,
                hide_sanc_id: hide_sanc_id,
                sanctionid_name: sanctionid_name
            },
            //dataType: "html",
            type: 'POST',
            success: function(data) {
                $('#lnsbtyp').html(data);
                $('input[name="sanctn_name"]').val(sanctionid_name);
            }

        });

    }
    ////////////////Loan Sub Type fot Limit ammount ///////////
    function load_Sbtylmt(loan_sub_type) {
        var sanctnid = $('#sanctnid').val();
        var hide_sanc_id = $('#hide_sanc_id').val();
        var captl_loan_id = $('input[name="captl_loan_id"]').val();
        // console.log(hide_sanc_id);
        // console.log(captl_loan_id);
        // alert(loan_sub_type);

        $.ajax({
            url: "wrk_ajaxapi/get_loanlmtsbtype.php",
            data: {
                sanctn_id: sanctnid,
                loan_sub_type: loan_sub_type,
                captl_loan_id: captl_loan_id,
                hide_sanc_id: hide_sanc_id
            },
            //dataType: "html",
            type: 'POST',
            success: function(data) {
                $('#ldlmt_subtyp').html(data);
            }

        });
    }


    ////////////////Bank Details//////////////////
    function loadBnkdtls() {
        var sancid = $('#sanctnid').val();
        var hide_sanc_id = $('#hide_sanc_id').val();
        var captl_loan_id = $('input[name="captl_loan_id"]').val();
        $.ajax({
            url: "wrk_ajaxapi/get_dtls_bankinfo.php",
            data: {
                sancid: sancid,
                captl_loan_id: captl_loan_id,
                hide_sanc_id: hide_sanc_id
            },
            type: 'POST',
            success: function(data) {
                $('#ldbnkdtls').html(data);
            }
        });

    }
</script>