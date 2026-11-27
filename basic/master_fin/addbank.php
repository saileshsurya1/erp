<?php 
require_once('../auth.php');
require_once('../authadmin.php'); // Set This Page For Only Admin Accessible
require_once('../config.php');
include_once('../workflownotif.php'); // Workflow Notification

if (isset($_POST['bnksbmt'])) // Add query
{
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $bankid = mysqli_real_escape_string($con, $_POST['bankid']); //It is used for bank id
    $aliasname = mysqli_real_escape_string($con, $_POST['aliasname']); //It is used for bank alias name
    $branch = mysqli_real_escape_string($con, $_POST['branch']);
    $accnum = mysqli_real_escape_string($con, $_POST['accnum']);
    $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $cifno = mysqli_real_escape_string($con, $_POST['cifno']);
    $created_by = $_SESSION['ERP_SESS_ID'];
    $created_on = date('Y-m-d H:i:s');
    // duplicate checking
    $result = mysqli_query($con, "SELECT * FROM `fin_bank`  WHERE accnum= '" . $accnum . "'");
    if ((mysqli_num_rows($result)) > 0) {
        $existmsg = "Account No Already Exists.";
    } else {
        $query = "INSERT INTO `fin_bank` (`orgname`,`nickname`,`bnkname`, `branch`, `accnum`, `ifsc`,
             `location`,`cifno`,`chequebook`,`account_doc`,`passbook`,`created_on`, `created_by`, `status`) VALUES ('$orgname','$bankid','$aliasname','$branch', '$accnum', '$ifsc','$location','$cifno','','','','$created_on','$created_by', '0')";
        $sql = mysqli_query($con, $query);
        $insid = $con->insert_id;

        ///////////////chequebook upload //////////////////
        $chqattachment = array();
        foreach ($_FILES['chequebook']['name'] as $i => $chequebook) {
            $chqfile = pathinfo($_FILES['chequebook']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
            $chqext = pathinfo($_FILES['chequebook']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
            $cheque_attch = $chqfile . '-' . time() . '.' . $chqext;
            move_uploaded_file($_FILES["chequebook"]["tmp_name"][$i], 'bankaccountdetails/' . $cheque_attch);
            $chqattachment[] = $cheque_attch;
        }
        $nchqattachment = implode(",", $chqattachment);
        ////////////account opening document upload  ////////////////
        $accattachment = array();
        foreach ($_FILES['account_doc']['name'] as $ac => $accdoc) {
            $accfile = pathinfo($_FILES['account_doc']['name'][$ac], PATHINFO_FILENAME); // Returns Filename without extention
            $accext = pathinfo($_FILES['account_doc']['name'][$ac], PATHINFO_EXTENSION); // Returns extention without Filename
            $account_attch = $accfile . '-' . time() . '.' . $accext;
            move_uploaded_file($_FILES["account_doc"]["tmp_name"][$ac], 'bankaccountdetails/' . $account_attch);
            $accattachment[] = $account_attch;
        }
        $naccattachment = implode(",", $accattachment);
        //////////////passbook upload ////////////////////
        $passattachment = array();
        foreach ($_FILES['passbook']['name'] as $p => $passbook) {
            $passfile = pathinfo($_FILES['passbook']['name'][$p], PATHINFO_FILENAME); // Returns Filename without extention
            $passext = pathinfo($_FILES['passbook']['name'][$p], PATHINFO_EXTENSION); // Returns extention without Filename
            $passbook_attch = $passfile . '-' . time() . '.' . $passext;
            move_uploaded_file($_FILES["passbook"]["tmp_name"][$p], 'bankaccountdetails/' . $passbook_attch);
            $passattachment[] = $passbook_attch;
        }
        $npassattachment = implode(",", $passattachment);

        $queryf = "UPDATE `fin_bank` SET `chequebook`= '$nchqattachment',`account_doc`= '$naccattachment',`passbook`=
         '$npassattachment'  WHERE id = '$insid'";
        $sqlf = mysqli_query($con, $queryf);

        if ($sql) {
        //    echo $last_id = $con->insert_id;

            $total_labels = count(array_unique($_POST['moredoc_label']));
            if($total_labels >0){
            for ($i=0; $i < $total_labels; $i++) {
            $label = mysqli_real_escape_string($con, $_POST['moredoc_label'][$i]);
            $stagechk = mysqli_query($con, "SELECT * FROM `fin_bank_moredocs` WHERE parent_id = '$insid' AND document_name
             ='$label'");
            $chkcount = mysqli_num_rows($stagechk);// check duplicate stage entry
            if($chkcount > 0){
                continue;
            }
            $querydoc = "INSERT INTO `fin_bank_moredocs`(`parent_id`, `document_name`, `attachment`, `status`) VALUES
             ('$insid','$label','','1')";
             $sqldoc = mysqli_query($con, $querydoc);
             $insdocid =  $con->insert_id;

             $mdocfile = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
             $mdocext = pathinfo($_FILES['moreattachment']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
             $moreattachment = $mdocfile . '-' . time() . '.' . $mdocext;
             move_uploaded_file($_FILES["moreattachment"]["tmp_name"][$i], 'bankaccountdetails/' . $moreattachment);

             $queryupmdoc = "UPDATE `fin_bank_moredocs` SET `attachment`='$moreattachment' WHERE id = '$insdocid'";
             $sqlupmdoc = mysqli_query($con, $queryupmdoc);
            }
        }
            $status_type = "Account Number Added";
            $notificationmsg = "Account Number is. " . $accnum . " Created By " . $_SESSION['ERP_SESS_FULLNAME'];
            sendWfnotification($con, $notificationmsg, $insid, "Account", '', '', '43', "master_fin/pendingbankaccount.php", $created_by);
            $msg = "Bank Name Added Successfully.";
        }
    }
}
?>
<?php
if (isset($_POST['upbnksbmt'])) // Update query
{
    $id = $_GET['id'];
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $bankid = mysqli_real_escape_string($con, $_POST['bankid']);
    $aliasname = mysqli_real_escape_string($con, $_POST['aliasname']);
    $branch = mysqli_real_escape_string($con, $_POST['branch']);
    $accnum = mysqli_real_escape_string($con, $_POST['accnum']);
    $ifsc = mysqli_real_escape_string($con, $_POST['ifsc']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $cifno = mysqli_real_escape_string($con, $_POST['cifno']);
    $updated_at = date('Y-m-d H:i:s');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $up = "UPDATE `fin_bank` SET `orgname`='$orgname',`nickname`='$bankid', `bnkname`='$aliasname', `branch`='$branch',
      `accnum`='$accnum', `ifsc`='$ifsc', `location`='$location',`cifno`='$cifno',`updated_at`='$updated_at',`status`='0'
       WHERE `id`=" . $id;
    $upsql = mysqli_query($con, $up);

    $sql_fetch = mysqli_query($con,"SELECT * FROM `fin_bank` WHERE `id`=".$id);
    $fetch = mysqli_fetch_object($sql_fetch);
    $chequebookfile = $fetch->chequebook;
    $account_docfile = $fetch->account_doc;
    $passbookfile = $fetch->passbook;
    foreach (explode(',', $chequebookfile) as $newchqfile) {
        unlink('bankaccountdetails/'.$newchqfile);
    }
    foreach (explode(',', $account_docfile) as $newaccfile) {
        unlink('bankaccountdetails/'.$newaccfile);
    }
    foreach (explode(',', $passbookfile) as $newpassfile) {
        unlink('bankaccountdetails/'.$newpassfile);
    }
    ///////////////chequebook upload //////////////////
    $chqattachment = array();
    foreach ($_FILES['chequebook']['name'] as $i => $chequebook) {
        $chqfile = pathinfo($_FILES['chequebook']['name'][$i], PATHINFO_FILENAME); // Returns Filename without extention
        $chqext = pathinfo($_FILES['chequebook']['name'][$i], PATHINFO_EXTENSION); // Returns extention without Filename
        $cheque_attch = $chqfile . '-' . time() . '.' . $chqext;
        move_uploaded_file($_FILES["chequebook"]["tmp_name"][$i], 'bankaccountdetails/' . $cheque_attch);
        $chqattachment[] = $cheque_attch;
    }
    $nchqattachment = implode(",", $chqattachment);
    ////////////account opening document upload  ////////////////
    $accattachment = array();
    foreach ($_FILES['account_doc']['name'] as $ac => $accdoc) {
        $accfile = pathinfo($_FILES['account_doc']['name'][$ac], PATHINFO_FILENAME); // Returns Filename without extention
        $accext = pathinfo($_FILES['account_doc']['name'][$ac], PATHINFO_EXTENSION); // Returns extention without Filename
        $account_attch = $accfile . '-' . time() . '.' . $accext;
        move_uploaded_file($_FILES["account_doc"]["tmp_name"][$ac], 'bankaccountdetails/' . $account_attch);
        $accattachment[] = $account_attch;
    }
    $naccattachment = implode(",", $accattachment);
    //////////////passbook upload ////////////////////
    $passattachment = array();
    foreach ($_FILES['passbook']['name'] as $p => $passbook) {
        $passfile = pathinfo($_FILES['passbook']['name'][$p], PATHINFO_FILENAME); // Returns Filename without extention
        $passext = pathinfo($_FILES['passbook']['name'][$p], PATHINFO_EXTENSION); // Returns extention without Filename
        $passbook_attch = $passfile . '-' . time() . '.' . $passext;
        move_uploaded_file($_FILES["passbook"]["tmp_name"][$p], 'bankaccountdetails/' . $passbook_attch);
        $passattachment[] = $passbook_attch;
    }
    $npassattachment = implode(",", $passattachment);

    $queryf = "UPDATE `fin_bank` SET `chequebook`= '$nchqattachment',`account_doc`= '$naccattachment',`passbook`= '$npassattachment'  WHERE id = '$id'";
    $sqlf = mysqli_query($con, $queryf);

    if ($upsql) {
        $last_id = $id;
        $status_type = "Account Number Added";
        $notificationmsg = "Account Number is. " . $accnum . " Edited By " . $_SESSION['ERP_SESS_FULLNAME'];
        sendWfnotification($con, $notificationmsg, $last_id, "Account", '', '', '43', "master_fin/pendingbankaccount.php", $created_by);
        $msg = "Bank Name Updated Successfully.";
    }
}
?>
<?php
if (isset($_GET['id'])) // Fetch query w.r.t `id`
{
    $id = $_GET['id'];
    $fetch = mysqli_query($con, "SELECT * FROM `fin_bank` WHERE `id`=" . $id);
    $row = mysqli_fetch_object($fetch);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if (isset($_GET['id'])) {
                echo "Update Bank";
            } else {
                echo "Add Bank";
            } ?> : Suryam Group</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/startmin.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="<?php echo SITE_URL; ?>/basic/css/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="<?php echo SITE_URL; ?>/basic/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- jQuery -->
    <script src="<?php echo SITE_URL; ?>/basic/js/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo SITE_URL; ?>/basic/js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="../images/favicon.png" />
    <!--Clock-->
    <script src="<?php echo SITE_URL; ?>/basic/js/clock.js" type="text/javascript"></script>
    <!--//Clock-->
    <!-- script and css for search select box -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <script>
        $(document).ready(function() {
            $('#orgname, #nknmbank,#location').selectize({
                sortField: 'text'
            });
            startclock();
            //form validation
            $("#bnksbmt").click(function() {
                var orgname = $("#orgname").val();
                var bnkname = $("#bnkname").val();
                var aliasname = $("#aliasname").val();
                var branch = $("#branch").val();
                var accnum = $("#accnum").val();
                var ifsc = $("#ifsc").val();
                var location = $("#location").val();
                var cifno = $("#cifno").val();
                var chequebook = $("#chequebook").val();
                var account_doc = $("#account_doc").val();
                var passbook = $("#passbook").val();
                // Checking for Blank Fields.
                if (orgname == '') {
                    $("#orgnamemsg").html("! Select Organisation");
                    $("#errororgname").show().delay(6000).fadeOut();
                    $('#orgname').css("border", "1px solid #ec1313");
                    $('#orgname').focus();
                    return false;
                } else if (bnkname == '') {
                    $("#bnknamemsg").html("! Enter Bank Name");
                    $("#errorbnkname").show().delay(6000).fadeOut();
                    $('#nknmbank').css("border", "1px solid #ec1313");
                    $('#nknmbank').focus();
                    return false;
                } else if (aliasname == '') {
                    $("#aliasnamemsg").html("! Enter Alias Name Of Bank");
                    $("#erroraliasname").show().delay(6000).fadeOut();
                    $('#bnkname').css("border", "1px solid #ec1313");
                    $('#bnkname').focus();
                    return false;
                } else if (branch == '') {
                    $("#branchmsg").html("! Enter The Branch Name");
                    $("#errorbranch").show().delay(6000).fadeOut();
                    $('#branch').css("border", "1px solid #ec1313");
                    $('#branch').focus();
                    return false;
                } else if (accnum == '') {
                    $("#accnummsg").html("! Provide The Account Number");
                    $("#erroraccnum").show().delay(6000).fadeOut();
                    $('#accnum').css("border", "1px solid #ec1313");
                    $('#accnum').focus();
                    return false;
                } else if (ifsc == '') {
                    $("#ifscmsg").html("! Enter the IFSC Code of the Branch");
                    $("#errorifsc").show().delay(6000).fadeOut();
                    $('#ifsc').css("border", "1px solid #ec1313");
                    $('#ifsc').focus();
                    return false;
                } else if (location == '') {
                    $("#locationmsg").html("! Enter the Location Where the Branch exists");
                    $("#errorlocation").show().delay(6000).fadeOut();
                    $('#location').css("border", "1px solid #ec1313");
                    $('#location').focus();
                    return false;
                } else if (cifno == '') {
                    $("#cifnomsg").html("! Enter the CIF No/ CRN No");
                    $("#errorcifno").show().delay(6000).fadeOut();
                    $('#cifno').css("border", "1px solid #ec1313");
                    $('#cifno').focus();
                    return false;
                } else if (chequebook == '') {
                    $("#chkbookmsg").html("! Provide Chequebook attachment");
                    $("#errorchkbook").show().delay(6000).fadeOut();
                    $('#chequebook').css("border", "1px solid #ec1313");
                    $('#chequebook').focus();
                    return false;
                } else if (account_doc == '') {
                    $("#accdocmsg").html("! Provide account opening documents ");
                    $("#erroraccdoc").show().delay(6000).fadeOut();
                    $('#account_doc').css("border", "1px solid #ec1313");
                    $('#account_doc').focus();
                    return false;
                } else if (passbook == '') {
                    $("#passbookmsg").html("! Provide passbook attachment");
                    $("#errorpassbook").show().delay(6000).fadeOut();
                    $('#passbook').css("border", "1px solid #ec1313");
                    $('#passbook').focus();
                    return false;
                } else {
                    return true;
                }
            });

        $(".moredoc").click(function() {
            var moredoc = $(this).val();
            if(moredoc == 'YES'){
                $("#moredocdiv").show();
            }else if(moredoc == 'NO'){
                $("#moredocdiv").hide();
            }
        });var wrapper = $("#newmoredoc");
            var add_button = $("#addmore");
            var x = 1;
            $(add_button).click(function(e) {
                x++;
                $(wrapper).append('<div class="row" style="margin-top: 10px;" id="append"><div class="col-lg-4"><div class="form-group"><input type="text" name="moredoc_label[]" id="moredoc_label" class="form-control " placeholder="Document Name"><div class="col-md-12" id="errormdoc" style="display:none;" align="center"><strong style="color:red;font-size: 12px;" id="emdoc"></strong></div></div></div><div class="col-lg-4"><div class="form-group"><input type="file" name="moreattachment[]" id="moreattachment" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" ><strong style="color:red;font-size: 12px;" id="emessage"></strong></div></div><button type="button" class="btn btn-danger" id="remove"><strong>X</strong></button></div></div></div>');
            });
            $(wrapper).on("click", "#remove", function(e) { //user click on remove text
                $(this).parent('#append').remove();
                x--;
            });

        });
        // function for numeric and decimal valution.
        function isNumber(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode != 46 && charCode > 31 &&
                (charCode < 48 || charCode > 57))
                return false;

            return true;
        }
    </script>
</head>

<body>
    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php require_once('../header.php'); // include Header Portion
            ?>
            <?php require_once('../menu.php'); // include Menu Portion
            ?>
        </nav>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="page-header"><?php if (isset($_GET['id'])) {
                                                echo "Update Bank Details :";
                                            } else {
                                                echo "Add Bank Details :";
                                            } ?></h4>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <!-- Body Starts Here -->
                <span style="float:right;">
                    <button onClick='javascript:location.href="mngbankaccount.php"' class="btn btn-warning btn-xs" style="font-weight: bold;">Back to List</button>
                </span>
                <?php
                if (isset($msg)) {
                    echo "<i style=color:#33D15B;>" . $msg . "</i>";
                }
                if (isset($existmsg)) {
                    echo "<i style=color:#FF0000;>" . $existmsg . "</i>";
                }
                ?>
                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                    <fieldset>
                        <legend>
                            <h5><b>&nbsp;</b></h5>
                        </legend>
                        <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="orgname">Organisation Name</label>
                                    <select class="form-control" name="orgname" id="orgname">
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $org = $row->orgname;
                                            $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE
                                                   `id`='$org'");
                                            $fchorg = mysqli_fetch_object($gtorg);
                                            echo "<option value='" . $fchorg->id . "'>" . $fchorg->organisation . "</option>";
                                        }
                                        ?>
                                        <option value="">--- Select ---</option>
                                        <?php
                                        $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE
                                                 `status`='1'");
                                        while ($fthorg = mysqli_fetch_object($getorgs)) {
                                            echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errororgname" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="orgnamemsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="nknm">Bank Name</label>
                                    <select name="bankid" id="bankid" class="form-control">
                                        <?php if (isset($_GET['id'])) {
                                            $nicknbn = $row->nickname; // bank id
                                            $getnkm = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`='$nicknbn' ORDER BY `bankname` ASC");
                                            $fetnkm = mysqli_fetch_object($getnkm);
                                            echo "<option value='" . $fetnkm->id . "'>" . $fetnkm->bankname . "</option>";
                                        } ?>
                                        <option value="">---Select---</option>
                                        <?php
                                        $slbnkm = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `status`='1' ORDER BY `bankname` ASC");
                                        while ($fetnknm = mysqli_fetch_object($slbnkm)) {
                                            echo "<option value='" . $fetnknm->id . "'>" . $fetnknm->bankname . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorbnkname" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="bnknamemsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="aliasname">Alias Name</label>
                                    <input list="banks" class="form-control" name="aliasname" id="aliasname" value="<?php if (isset($_GET['id'])) {
                                                                                                                        echo $row->bnkname;
                                                                                                                    } ?>" placeholder="Name of The Bank" autocomplete='off'>
                                    <div class="col-md-12" id="erroraliasname" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="aliasnamemsg"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="branch">Branch Name</label>
                                    <input type="text" class="form-control" name="branch" id="branch" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $row->branch;
                                                                                                                } ?>" placeholder="Name of The Branch" autocomplete='off'>
                                    <div class="col-md-12" id="errorbranch" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="branchmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="accnum">Account Number</label>
                                    <input type="text" class="form-control" name="accnum" id="accnum" value="<?php if (isset($_GET['id'])) {
                                                                                                                    echo $row->accnum;
                                                                                                                } ?>" placeholder="Mention The Account Number" autocomplete='off' onkeypress="return isNumber(event)">
                                    <div class="col-md-12" id="erroraccnum" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="accnummsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="ifsc">IFSC Code</label>
                                    <input type="text" class="form-control" name="ifsc" id="ifsc" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo $row->ifsc;
                                                                                                            } ?>" placeholder="IFSC Code of The Branch" autocomplete='off'>
                                    <div class="col-md-12" id="errorifsc" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="ifscmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="location">Location</label>
                                    <select name="location" class="form-control" id="location" required>
                                        <?php
                                        if (isset($_GET['id'])) { // Only for Update Purpose

                                            $locqry = mysqli_query($con, "SELECT * FROM `fin_location` WHERE `id` = " . $row->location . " and `status`='1' ORDER BY `lname` ASC");
                                            $getloc = mysqli_fetch_object($locqry);

                                            echo '<option value="' . $getloc->id . '">' . $getloc->lname . '</option>';
                                        }
                                        ?>
                                        <option>--- Location of The Branch ---</option>
                                        <?php
                                        $lctnqry = "SELECT * FROM `fin_location` where `status`='1' ORDER BY `lname` ASC";
                                        $fetlctnqry = mysqli_query($con, $lctnqry);

                                        while ($getlctn = mysqli_fetch_object($fetlctnqry)) {
                                            echo '<option value="' . $getlctn->id . '">' . $getlctn->lname . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <div class="col-md-12" id="errorlocation" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="locationmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cifno">CIF No/ CRN No</label>
                                    <input type="text" name="cifno" id="cifno" class="form-control" value="<?php if (isset($_GET['id'])) {
                                                                                                                echo $row->cifno;
                                                                                                            } ?>" placeholder="CIF No/ CRN No" autocomplete="off">
                                    <div class="col-md-12" id="errorcifno" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="cifnomsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cifno">Cheque Book</label>
                                    <input type="file" name="chequebook[]" id="chequebook" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" multiple>
                                    <span style="font-size:10px;" class="text-danger">(Only JPG,JPEG,PNG Image allowed.)</span>
                                    <div class="col-md-12" id="errorchkbook" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="chkbookmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cifno">Account Opening Document</label>
                                    <input type="file" name="account_doc[]" id="account_doc" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" multiple>
                                    <span style="font-size:10px;" class="text-danger">(Only JPG,JPEG,PNG Image allowed.)</span>
                                    <div class="col-md-12" id="erroraccdoc" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="accdocmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cifno">Passbook</label>
                                    <input type="file" name="passbook[]" id="passbook" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" multiple>
                                    <span style="font-size:10px;" class="text-danger">(Only JPG,JPEG,PNG Image allowed.)</span>
                                    <div class="col-md-12" id="errorpassbook" style="display:none;" align="center">
                                        <span style="color:red;font-size: 12px;" id="passbookmsg"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="cifno">Do you want to upload more documents</label><br>
                                    <input type="radio" name="moredoc" class="moredoc"  autocomplete="off" value="YES" style="padding: 5px;"> YES
                                    <input type="radio" name="moredoc" class="moredoc"  autocomplete="off" value="NO"  style="padding: 5px;"> NO
                                </div>
                            </div>

                            <div class="col-lg-8"  style="border: 3px double #1f5d4b; border-radius: 10px; margin-bottom: 20px;display:none;" id ="moredocdiv">
                            <div id="newmoredoc">
                                    <div class="row" style="margin-top: 10px;">
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="more doc">DOcument Name</label>
                                                <input type="text" name="moredoc_label[]" id="moredoc_label" class="form-control " placeholder="DOcument Name">
                                                <div class="col-md-12" id="errormdoc" style="display:none;" align="center">
                                                    <strong style="color:red;font-size: 12px;" id="emdoc"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-group">
                                                <label for="">Upload Document</label>
                                                <input type="file" name="moreattachment[]" id="moreattachment" class="form-control" autocomplete="off" accept=".jpg, .jpeg, .png" value="" >
                                                <strong style="color:red;font-size: 12px;" id="emessage"></strong>
                                            </div>
                                        </div>
                                        <div class="col-lg-2" style="padding-left: 40px; padding-top: 15px;">
                                            <div class="form-group">
                                                    <button type="button" class="btn btn-primary" id="addmore"><strong>+</strong></button>
                                                </div>
                                            </div>
                                        </div>
                                  </div>
                                </div>
                             </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                                    echo "upbnksbmt";
                                                                } else {
                                                                    echo "bnksbmt";
                                                                } ?>" id="bnksbmt" value="<?php if (isset($_GET['id'])) {
                                                                                                                                                                        echo "UPDATE";
                                                                                                                                                                    } else {
                                                                                                                                                                        echo "ADD";
                                                                                                                                                                    } ?>" class="btn btn-success mr-2" style="margin-top: 15px; float: right;">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </form>
                <p style="padding-top:20px;">&nbsp;</p>
                <!-- //Body Ends Here -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
        <?php require_once('../footer.php'); ?>
    </div>
    <!-- /#wrapper -->
    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo SITE_URL; ?>/basic/js/metisMenu.min.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="<?php echo SITE_URL; ?>/basic/js/startmin.js"></script>
</body>

</html>