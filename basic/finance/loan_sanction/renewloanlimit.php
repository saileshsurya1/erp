<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php
include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php');
?>

<?php
$viewid = $_GET['id'];
if (isset($_POST['upusrsbmt'])) // Add query
{
    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
    $sanc_id = mysqli_real_escape_string($con, $_POST['sanc_id']);
    $loanfrom = mysqli_real_escape_string($con, $_POST['loanfrom']);
    if ($loanfrom == "Bank") {
        $bank_nbfc_id = mysqli_real_escape_string($con, $_POST['bnkname']);
        $branch_name = mysqli_real_escape_string($con, $_POST['branch']);
    } else {
        $bank_nbfc_id = mysqli_real_escape_string($con, $_POST['nbfcnm']);
        $branch_name = mysqli_real_escape_string($con, $_POST['nbfcloc']);
    }
    $sanc_amt = mysqli_real_escape_string($con, $_POST['sanc_amt']);
    $do_sanc = mysqli_real_escape_string($con, $_POST['do_sanc']);
    $do_exp = mysqli_real_escape_string($con, $_POST['do_exp']);

    $fetchletter_no = mysqli_real_escape_string($con, $_POST['letter_no']);
    $letter_no = preg_replace('/^(\w+\s*-\s*)\1+/', '$1', $fetchletter_no);

    $tot_limit = mysqli_real_escape_string($con, $_POST['total']);
    $loan_remark = mysqli_real_escape_string($con, $_POST['loan_remark']);

    $loancc = mysqli_real_escape_string($con, $_POST['loancc']);
    $loanbg = mysqli_real_escape_string($con, $_POST['loanbg']);
    $loanlc = mysqli_real_escape_string($con, $_POST['loanlc']);
    $loanwcdl = mysqli_real_escape_string($con, $_POST['loanwcdl']);
    $loanod = mysqli_real_escape_string($con, $_POST['loanod']);
    $loaneclgs = mysqli_real_escape_string($con, $_POST['loaneclgs']);

    $cc_interest = mysqli_real_escape_string($con, $_POST['cc_interest']);
    $wcdl_interest = mysqli_real_escape_string($con, $_POST['wcdl_interest']);
    $od_interest = mysqli_real_escape_string($con, $_POST['od_interest']);
    $dlod_interest = mysqli_real_escape_string($con, $_POST['dlod_interest']);

    $cc_limit = mysqli_real_escape_string($con, $_POST['cc_limit']);
    $cc_lc_limit = mysqli_real_escape_string($con, $_POST['cc_lc_limit']);
    $bg_limit = mysqli_real_escape_string($con, $_POST['bg_limit']);
    $bg_lc_limit = mysqli_real_escape_string($con, $_POST['bg_lc_limit']);
    $lc_limit = mysqli_real_escape_string($con, $_POST['lc_limit']);
    $wcdl_limit = mysqli_real_escape_string($con, $_POST['wcdl_limit']);
    $wcdl_lc_limit = mysqli_real_escape_string($con, $_POST['wcdl_lc_limit']);
    $od_limit = mysqli_real_escape_string($con, $_POST['od_limit']);
    $dlod_limit = mysqli_real_escape_string($con, $_POST['dlod_limit']);
    $eclgs_limit = mysqli_real_escape_string($con, $_POST['eclgs_limit']);
    $empid = $_SESSION['ERP_SESS_ID'];

    if ($_FILES['attachment']['name'] != '' && !empty($_FILES['attachment']['name'])) {

        $loanlimit = pathinfo($_FILES['attachment']['name'], PATHINFO_FILENAME); // Returns Filename without extention
        $new_str = str_replace(' ', '', $loanlimit);
        $upddext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION); // Returns extention without Filename
        $attachment = $new_str . '-' . time() . '.' . $upddext;
        move_uploaded_file($_FILES["attachment"]["tmp_name"], '../images/loanlimitupld/' . $attachment);
    } else {
        $attachment = mysqli_real_escape_string($con, $_POST['old_attachment']);
    }
    $renwinqr = mysqli_query($con, "UPDATE  fin_loan_sanction  SET  is_renew='1' WHERE id='$viewid'");
    $vndrinqr = mysqli_query($con, "INSERT INTO `fin_loan_sanction` (`sanc_id`, `org_id`, `fin_inst_type`, `bank_nbfc_id`, `branch_name`, `sanc_amt`, `do_sanc`, `do_exp`, `letter_no`, `attachment`, `tot_limit`, `remarks`,`firstg_apv`,`firstg_rechk`,`frechck_resn`,`firstg_cancl`,`fcancel_resn`,`scndstg_apv`,`scndstg_rechk`,`srechck_resn`,`scndstg_cancl`,`scancel_resn`,`finaldd_status`,`stage_no`,`status`, `created_by`) VALUES ('$sanc_id', '$orgname', '$loanfrom', '$bank_nbfc_id', '$branch_name', '$sanc_amt', '$do_sanc', '$do_exp', '$letter_no', '$attachment', '$tot_limit', '$loan_remark','0','0','0','0','0','0','0','0','0','0','0','0','1','$empid')");

    $loan_sanc_id = mysqli_insert_id($con);
    $dtls_coltype = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`secrytpe`,`fdno_emd`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `othr_no`, `othr_amt`, `created_by`, `created_on`, `status`, `bgno_emd`, `amtbg_emd`, `expirybd_date`, `bg_bnknm`, `tc_no`, `tc_amt`, `tc_attach`, `td_no`, `td_amt`, `rtgs_no`, `rtgs_amt`, `ddno_emd`, `amtdd_emd`, `expirydd_date`, `dd_bnknm`, `dd_attch`, `td_attach`, `rtgs_attach`, `othr_attach`,`loan_sanc_id`) SELECT `secrytpe`,`fdno_emd`, `amtfd_emd`, `avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `othr_no`, `othr_amt`, `created_by`, `created_on`, `status`, `bgno_emd`, `amtbg_emd`, `expirybd_date`, `bg_bnknm`, `tc_no`, `tc_amt`, `tc_attach`, `td_no`, `td_amt`, `rtgs_no`, `rtgs_amt`, `ddno_emd`, `amtdd_emd`, `expirydd_date`, `dd_bnknm`, `dd_attch`, `td_attach`, `rtgs_attach`, `othr_attach`,'$loan_sanc_id' FROM `fin_loan_sanc_collateral` WHERE `loan_sanc_id` ='$viewid'");
    $number = count($_POST['cc_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`, `loan_interest`) VALUES ('$loan_sanc_id', '$loancc','$cc_limit','0','0','0','$cc_interest')");
    for ($i = 0; $i < $number; $i++) {
        if ($_POST['cc_interest_rate'][$i] != "") {
            $cc_interest_rate = $_POST['cc_interest_rate'][$i];
            $cc_processing_fee = $_POST['cc_processing_fee'][$i];

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_cc`(`loan_sanc_id`,`cc_interest_rate`, `cc_processing_fee`) VALUES ('$loan_sanc_id','$cc_interest_rate', '$cc_processing_fee')");
        }
    }
    $cnt_clc = count($_POST['cc_lc_charges']);
    for ($i = 0; $i < $cnt_clc; $i++) {
        if ($_POST['cc_lc_charges'][$i] != "") {
            $cc_lc_charges = mysqli_real_escape_string($con, $_POST['cc_lc_charges'][$i]);
            $cc_lc_rate = mysqli_real_escape_string($con, $_POST['cc_lc_rate'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_cc_lc`(`loan_sanc_id`,`cc_id`,`cc_lc_limit` ,`cc_lc_charges`, `cc_lc_rate`) VALUES ('$loan_sanc_id', '0', '$cc_lc_limit','$cc_lc_charges', '$cc_lc_rate')");
        }
    }

    $cnt_bir = count($_POST['bg_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`, `loan_interest`) VALUES ('$loan_sanc_id', '$loanbg','$bg_limit','0','0','0','0')");
    for ($i = 0; $i < $cnt_bir; $i++) {
        if ($_POST['bg_interest_rate'][$i] != "") {
            $bg_interest_rate = mysqli_real_escape_string($con, $_POST['bg_interest_rate'][$i]);
            $bg_processing_fee = mysqli_real_escape_string($con, $_POST['bg_processing_fee'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_bg`(`loan_sanc_id`,`bg_interest_rate`, `bg_processing_fee`) VALUES ('$loan_sanc_id','$bg_interest_rate', '$bg_processing_fee')");
            $bg_id = mysqli_insert_id($con);
        }
    }
    $cnt_blc = count($_POST['bg_lc_charges']);
    for ($i = 0; $i < $cnt_blc; $i++) {
        if ($_POST['bg_lc_charges'][$i] != "") {
            $bg_lc_charges = mysqli_real_escape_string($con, $_POST['bg_lc_charges'][$i]);
            $bg_lc_rate = mysqli_real_escape_string($con, $_POST['bg_lc_rate'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_bg_lc`(`loan_sanc_id`,`bg_id`,`bg_lc_limit` ,`bg_lc_charges`, `bg_lc_rate`) VALUES ('$loan_sanc_id', '0', '$bg_lc_limit','$bg_lc_charges', '$bg_lc_rate')");
        }
    }

    $cnt_lir = count($_POST['lc_interest_rate']);
    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`, `loan_interest`) VALUES ('$loan_sanc_id', '$loanlc','$lc_limit','0','0','0','0')");
    for ($i = 0; $i < $cnt_lir; $i++) {
        if ($_POST['lc_interest_rate'][$i] != "") {
            $lc_interest_rate = mysqli_real_escape_string($con, $_POST['lc_interest_rate'][$i]);
            $lc_processing_fee = mysqli_real_escape_string($con, $_POST['lc_processing_fee'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_lc`(`loan_sanc_id` ,`lc_interest_rate`, `lc_processing_fee`) VALUES ('$loan_sanc_id','$lc_interest_rate', '$lc_processing_fee')");
        }
    }
    $cnt_wir = count($_POST['wcdl_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`,`loan_interest`) VALUES ('$loan_sanc_id', '$loanwcdl','$wcdl_limit','0','0','0', '$wcdl_interest')");
    for ($i = 0; $i < $cnt_wir; $i++) {
        if ($_POST['wcdl_interest_rate'][$i] != "") {
            $wcdl_interest_rate = mysqli_real_escape_string($con, $_POST['wcdl_interest_rate'][$i]);
            $wcdl_processing_fee = mysqli_real_escape_string($con, $_POST['wcdl_processing_fee'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_wcdl`(`loan_sanc_id`,`wcdl_interest_rate`, `wcdl_processing_fee`) VALUES ('$loan_sanc_id','$wcdl_interest_rate', '$wcdl_processing_fee')");
            $wcdl_id = mysqli_insert_id($con);
        }
    }
    $cnt_wlc = count($_POST['wcdl_lc_charges']);
    for ($i = 0; $i < $cnt_wlc; $i++) {
        if ($_POST['wcdl_lc_charges'][$i] != "") {
            $wcdl_lc_charges = mysqli_real_escape_string($con, $_POST['wcdl_lc_charges'][$i]);
            $wcdl_lc_rate = mysqli_real_escape_string($con, $_POST['wcdl_lc_rate'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_wcdl_lc`(`loan_sanc_id`,`wcdl_id`,`wcdl_lc_limit` ,`wcdl_lc_charges`, `wcdl_lc_rate`) VALUES ('$loan_sanc_id', '0', '$wcdl_lc_limit','$wcdl_lc_charges', '$wcdl_lc_rate')");
        }
    }
    $cnt_oir = count($_POST['od_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`,`loan_interest`) VALUES ('$loan_sanc_id', '$loanod','$od_limit','0','0','0','$od_interest')");
    for ($i = 0; $i < $cnt_oir; $i++) {
        if ($_POST['od_interest_rate'][$i] != "") {
            $od_interest_rate = mysqli_real_escape_string($con, $_POST['od_interest_rate'][$i]);
            $od_processing_fee = mysqli_real_escape_string($con, $_POST['od_processing_fee'][$i]);
            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_od`(`loan_sanc_id`,`od_interest_rate`, `od_processing_fee`) VALUES ('$loan_sanc_id','$od_interest_rate', '$od_processing_fee')");
        }
    }
    $cnt_dir = count($_POST['dlod_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`,`loan_interest`) VALUES ('$loan_sanc_id', '$loandlod','$dlod_limit','0','0','0','$dlod_interest')");
    for ($i = 0; $i < $cnt_dir; $i++) {
        if ($_POST['dlod_interest_rate'][$i] != "") {
            $dlod_interest_rate = mysqli_real_escape_string($con, $_POST['dlod_interest_rate'][$i]);
            $dlod_processing_fee = mysqli_real_escape_string($con, $_POST['dlod_processing_fee'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_dlod`(`loan_sanc_id`,`dlod_interest_rate`, `dlod_processing_fee`) VALUES ('$loan_sanc_id','$dlod_interest_rate', '$dlod_processing_fee')");
        }
    }
    $cnt_dir = count($_POST['eclgs_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`, `loan_interest`) VALUES ('$loan_sanc_id', '$loaneclgs','$eclgs_limit','0','0','0','0')");
    for ($i = 0; $i < $cnt_dir; $i++) {
        if ($_POST['eclgs_interest_rate'][$i] != "") {
            $eclgs_interest_rate = mysqli_real_escape_string($con, $_POST['eclgs_interest_rate'][$i]);
            $eclgs_tenure = mysqli_real_escape_string($con, $_POST['eclgs_tenure'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_eclgs`(`loan_sanc_id`,`eclgs_interest_rate`, `eclgs_tenure`) VALUES ('$loan_sanc_id','$eclgs_interest_rate', '$eclgs_tenure')");
        }
    }
    $cnt_tc = count($_POST['terms_cond']);
    for ($i = 0; $i < $cnt_tc; $i++) {
        if ($_POST['terms_cond'][$i] != "") {
            $terms_cond = mysqli_real_escape_string($con, $_POST['terms_cond'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_sanc_tc`(`loan_sanc_id`, `terms_cond`) VALUES ('$loan_sanc_id', '$terms_cond')");
        }
    }
    $cnt = count($_POST['secrytpe']);
    for ($i = 0; $i < $cnt; $i++) {
        $secrytpe = mysqli_real_escape_string($con, $_POST['secrytpe'][$i]);
        $created_by = $_SESSION['ERP_SESS_ID'];
        $created_on = date('Y-m-d H:i:s');

        if ($_POST['secrytpe'][$i] == "FD") {
            $fdno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $amtfd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
            $fdremnamt = mysqli_real_escape_string($con, $_POST['fdremnamt'][$i]);
            $fdamt_usdg = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
            $ramtfd_emd = mysqli_real_escape_string($con, $_POST['ramtfd_emd'][$i]);
            $expirybd_date = mysqli_real_escape_string($con, $_POST['expirybd_date'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `fdno_emd`, `amtfd_emd`,`expirybd_date`,`avl_remnfd_amt`, `fdamt_usdg`, `ramtfd_emd`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$fdno_emd','$fdremnamt','$expirybd_date','0','$fdamt_usdg','$ramtfd_emd','$created_by','$created_on','1')");
            $slctqrmn = mysqli_query($con, "SELECT `remaingfd_amt`,`fd_amt`,`fdusd_amt` FROM `fin_fddtls` WHERE `id`='$fdno_emd'");

            $cntfdr = mysqli_num_rows($slctqrmn);
            $rmnvl = mysqli_fetch_object($slctqrmn);
            $fdrmnamt = $rmnvl->remaingfd_amt;
            $fdusdamt = $rmnvl->fdusd_amt;
            if ($cntfdr > 0) {
                $sumuamt = $fdusdamt +  $fdamt_usdg;
                $strrmn = $fdrmnamt - $fdamt_usdg;
                $updtfde = mysqli_query($con, "UPDATE `fin_fddtls` SET `fdusd_amt`='$sumuamt',`remaingfd_amt`='$strrmn' WHERE `id`='$fdno_emd'");
            }
        }
        if ($_POST['secrytpe'][$i] == "BG") {
            $bgno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $amtbg_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
            $expirybd_date = mysqli_real_escape_string($con, $_POST['expirybd_date'][$i]);
            $bg_bnknm = mysqli_real_escape_string($con, $_POST['bank_name'][$i]);
            $bgdoc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `bgno_emd`, `amtbg_emd`, `expirybd_date`, `bg_bnknm`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$bgno_emd','$amtbg_emd','$expirybd_date','$bg_bnknm','$created_by','$created_on','1')");
            $updtfde = mysqli_query($con, "UPDATE `fin_bgdtls` SET `status`='3' WHERE `id`='$bgno_emd'");
        }
        if ($_POST['secrytpe'][$i] == "DD") {
            $ddno_emd = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $amtdd_emd = mysqli_real_escape_string($con, $_POST['amtfd_emd'][$i]);
            $expirydd_date = mysqli_real_escape_string($con, $_POST['expirydd_date'][$i]);
            $dd_bnknm = mysqli_real_escape_string($con, $_POST['bank_name'][$i]);
            $dd_attch = mysqli_real_escape_string($con, $_POST['attach_file'][$i]);

            $insqry = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `ddno_emd`, `amtdd_emd`, `expirydd_date`, `dd_bnknm`, `dd_attch`, `created_by`, `created_on`, `status`,'finaldd_status') VALUES ('$loan_sanc_id','$secrytpe','$ddno_emd','$amtdd_emd','$expirydd_date','$dd_bnknm','$dd_attch','$created_by','$created_on','1','1')");
            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='3' WHERE `id`='$ddno_emd'");
        }
        if ($_POST['secrytpe'][$i] == "TC") {
            $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $tc_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
            $uploadDir = 'bgupld/';
            for ($i = 0; $i < count($_FILES['attach_file']['name']); $i++) {
                if (!empty($_FILES['attach_file']['name'][$i])) {

                    $ddup = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_FILENAME);
                    $upddext = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_EXTENSION);
                    $ddup = preg_replace('/[^A-Za-z0-9\-_]/', '', $ddup);
                    $attach_file = $ddup . '-' . time() . '.' . $upddext;
                    $filePath = $uploadDir . $attach_file;
                    if (move_uploaded_file($_FILES['attach_file']['tmp_name'][$i], $filePath)) {
                        echo "File uploaded successfully: " . $attach_file;
                    } else {
                        echo "Failed to upload file: " . $_FILES['attach_file']['name'][$i];
                    }
                } else {
                    $attach_file = "";
                }
            }
            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `tc_no`, `tc_amt`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$tc_no','$tc_amt','$created_by','$created_on','1')");
        }
        if ($_POST['secrytpe'][$i] == "TD") {
            $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $td_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
            $uploadDir = 'bgupld/';
            for ($i = 0; $i < count($_FILES['attach_file']['name']); $i++) {
                if (!empty($_FILES['attach_file']['name'][$i])) {

                    $ddup = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_FILENAME);
                    $upddext = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_EXTENSION);
                    $ddup = preg_replace('/[^A-Za-z0-9\-_]/', '', $ddup);
                    $attach_file = $ddup . '-' . time() . '.' . $upddext;
                    $filePath = $uploadDir . $attach_file;
                    if (move_uploaded_file($_FILES['attach_file']['tmp_name'][$i], $filePath)) {
                        echo "File uploaded successfully: " . $attach_file;
                    } else {
                        echo "Failed to upload file: " . $_FILES['attach_file']['name'][$i];
                    }
                } else {
                    $attach_file = "";
                }
            }
            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `td_no`, `td_amt`,`td_attach`,`created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$td_no','$td_amt','$attach_file','$created_by','$created_on','1')");
        }
        if ($_POST['secrytpe'][$i] == "RTGS") {
            $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
            $uploadDir = 'bgupld/';
            for ($i = 0; $i < count($_FILES['attach_file']['name']); $i++) {
                if (!empty($_FILES['attach_file']['name'][$i])) {

                    $ddup = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_FILENAME);
                    $upddext = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_EXTENSION);
                    $ddup = preg_replace('/[^A-Za-z0-9\-_]/', '', $ddup);
                    $attach_file = $ddup . '-' . time() . '.' . $upddext;
                    $filePath = $uploadDir . $attach_file;
                    if (move_uploaded_file($_FILES['attach_file']['tmp_name'][$i], $filePath)) {
                        echo "File uploaded successfully: " . $attach_file;
                    } else {
                        echo "Failed to upload file: " . $_FILES['attach_file']['name'][$i];
                    }
                } else {
                    $attach_file = "";
                }
            }
            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `rtgs_no`, `rtgs_amt`,`rtgs_attach`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$rtgs_no','$rtgs_amt','$attach_file','$created_by','$created_on','1')");
        }
        if ($_POST['secrytpe'][$i] == "Others") {
            $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);
            $uploadDir = 'bgupld/';
            for ($i = 0; $i < count($_FILES['attach_file']['name']); $i++) {
                if (!empty($_FILES['attach_file']['name'][$i])) {

                    $ddup = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_FILENAME);
                    $upddext = pathinfo($_FILES['attach_file']['name'][$i], PATHINFO_EXTENSION);
                    $ddup = preg_replace('/[^A-Za-z0-9\-_]/', '', $ddup);
                    $attach_file = $ddup . '-' . time() . '.' . $upddext;
                    $filePath = $uploadDir . $attach_file;
                    if (move_uploaded_file($_FILES['attach_file']['tmp_name'][$i], $filePath)) {
                        echo "File uploaded successfully: " . $attach_file;
                    } else {
                        echo "Failed to upload file: " . $_FILES['attach_file']['name'][$i];
                    }
                } else {
                    $attach_file = "";
                }
            }
            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `othr_no`, `othr_amt`,`othr_attach`,`created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$othr_no','$othr_amt','$attach_file','$created_by','$created_on','1')");
        }
    }
    if ($vndrinqr) {
        date_default_timezone_set('Asia/Kolkata');
        $datetime = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $hitry_sql = mysqli_query($con, "INSERT INTO `fin_loan_sanction_history_details` (`loan_sanc_id`, `check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`, `hold_end_date`, `ip_address`, `created_on`,`previous_mainID`) VALUES ('$loan_sanc_id', '0', 'Loan Sanction No: $sanc_id Has Been Renewed Successfully', '0', 'Renewed', '', '$empid', '0', '0000-00-00', '$ip_address','$datetime','$viewid')");
        $loan_sanc_hstry_id = mysqli_insert_id($con);
        if ($loan_sanc_hstry_id) {
            $menuurl = "finance/loan_sanction/loansanction.php";
            $menuid = getMenuById($con, $menuurl);
            $dept_id = getdeptid($con, $empid);
            $stage_no = '0';
            $status = '0';
            $reqamount = '';
            $project_id = '';
            $subproj_id = '';
            $employeeid = getapprover($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $dept_id, $reqamount, $empid);
            $status_type = "Renewed";
            $notmsg = "Loan Sanction No: " . $sanc_id . " of Rs." . $sanc_amt . " is <b>Pending</b> for first stage Approval";
            saveNotice($con, $loan_sanc_id, "Loan Limit Sanction", '0', $menuurl, $reqamount, $notmsg, $employeeid, $empid, $datetime);
            $msg = "Loan Sanction No: " . $sanc_id . " Has Been Renewed Successfully";
            $_SESSION['msg'] = $msg;
            echo "<script>window.location='loansanction.php';</script>";
            exit;
        } else {
            $existmsg = "Error!. Please try again.";
            $_SESSION['existmsg'] = $existmsg;
            echo "<script>alert('Error!. Please try again.');</script>";
        }
    } else {
        $existmsg = "! Error Renew Loan Sanction. Please try again.";
        $_SESSION['existmsg'] = $existmsg;
        echo "<script>alert('Error Renew Loan Sanction. Please try again.');</script>";
    }
}
?>
<?php require_once('../../new_header.php'); // include Header Portion 
?>
<title>Edit Limit Sanction : Suryam Group</title>
<script src="../../js/limitsanction.js"></script>
<div id="page-wrapper">
    <section class="top-sec">
        <!-- /.row -->

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                    echo "Renew Limit Sanction :";
                                                                } ?>
                <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php if (isset($msg)) {
                    echo "<i style=color:#33D15B;>" . $msg . "</i>";
                }
                $id = $_GET['id'];
                $get_query = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` where id='$id'");
                $row = mysqli_fetch_object($get_query)

                ?>
                <form name="adloan" id="addloan" method="post" class="forms-sample" enctype="multipart/form-data">
                    <!-- START OF BANK DETAILS -->
                    <div>
                        <h5><b style="color: #752c2c;">Bank/NBFC/Others Details:</b></h5>
                    </div>
                    <div class="form-row">
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="orgname">Organisation Name</label>
                                <select class="form-control select2" name="orgname" id="orgname">
                                    <?php
                                    if (isset($_GET['id'])) {
                                        $org = $row->org_id;
                                        $gtorg = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`='$org'");
                                        $fchorg = mysqli_fetch_object($gtorg);
                                        echo "<option value='" . $fchorg->id . "'>" . $fchorg->organisation . "</option>";
                                    }
                                    ?>
                                    <option value="">--- Select ---</option>
                                    <?php
                                    $getorgs = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `status`='1'");
                                    while ($fthorg = mysqli_fetch_object($getorgs)) {
                                        echo "<option value='" . $fthorg->id . "'>" . $fthorg->organisation . "</option>";
                                    }
                                    ?>
                                </select>
                                <span id="orgmsg" style="color: red;"></span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="orgname">Loan Sanction ID</label>
                                <input type="text" class="form-control" name="sanc_id" id="sanc_id"
                                    placeholder="Sanction ID" value="<?php if ($_GET['id']) {
                                                                            echo $row->sanc_id;
                                                                        } ?>"
                                    autocomplete="off" readonly>
                                <span id="orgmsg" style="color: red;"></span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="loanfrom">Financial Inst Type</label>
                                <select class="form-control select2" name="loanfrom" id="loanfrom">
                                    <?php
                                    if (isset($_GET['id'])) {
                                        $ftype = $row->fin_inst_type;
                                        $gttype = mysqli_query($con, "SELECT fin_inst_type FROM `fin_loan_sanction` WHERE `id`='$id'");
                                        $fchttyp = mysqli_fetch_object($gttype);
                                        echo "<option value='" . $fchttyp->fin_inst_type . "'>" . $fchttyp->fin_inst_type . "</option>";
                                    }
                                    ?>
                                    <option value="">--- Select Loan Account Type ---</option>
                                    <option value="Bank">Bank</option>
                                    <option value="NBFC/Others">NBFC/Others</option>
                                </select>
                            </div>
                        </div>
                        <div id="bankDtls" <?php if (!(isset($_GET['id']) && ($row->fin_inst_type == "Bank"))) {
                                                echo "style='display: none;'";
                                            } ?>>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="bnkname">Bank Name</label>
                                    <select name="bnkname" id="bnkname" class="form-control select2">
                                        <?php
                                        if (isset($_GET['id']) && ($row->bank_nbfc_id != 0)) { // Only for Update Purpose
                                            $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $row->bank_nbfc_id);
                                            $getbnkname = mysqli_fetch_object($bnknameqry);
                                            echo '<option value="' . $getbnkname->id . '">' . $getbnkname->bankname . ' </option>';
                                        }
                                        ?>
                                        <option value="">--- Bank Name ---</option>
                                        <?php
                                        $qry = "SELECT * FROM `fin_bankname` WHERE `status`='1' ORDER BY `bankname` ASC";
                                        $fqry = mysqli_query($con, $qry);
                                        while ($getqry = mysqli_fetch_object($fqry)) {
                                            echo '<option value="' . $getqry->id . '">' . $getqry->bankname . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="branch">Branch</label>
                                    <input type="text" class="form-control" name="branch" id="branch"
                                        placeholder="Branch Name"
                                        value="<?php if ($_GET['id']) {
                                                    echo $row->branch_name;
                                                } ?>" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div id="nbfcDtls" <?php if (!(isset($_GET['id']) && ($row->loanfrom == "NBFC/Others"))) {
                                                echo "style='display: none;'";
                                            } ?>>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="nbfcnm">NBFC/Other Name</label>
                                    <select class="form-control select2" name="nbfcnm" id="nbfcnm">
                                        <?php
                                        if (isset($_GET['id']) && ($row->bank_nbfc_id != 0)) { // Only for Update Purpose
                                            $nbfcnmqr = mysqli_query($con, "SELECT x.* FROM `fin_nbfc`x WHERE x.`status`='1' AND x.`id`=" . $row->bank_nbfc_id);
                                            $gtnbfcnm = mysqli_fetch_object($nbfcnmqr);
                                            echo "<option value='" . $gtnbfcnm->id . "'>" . $gtnbfcnm->nbfcname . "</option>";
                                        }
                                        ?>
                                        <option value="">--- NBFC/Other Name ---</option>
                                        <?php
                                        $nbfcqr = mysqli_query($con, "SELECT * FROM `fin_nbfc` WHERE `status`='1'");
                                        while ($gtnbfc = mysqli_fetch_object($nbfcqr)) {
                                            echo "<option value='" . $gtnbfc->id . "'>" . $gtnbfc->nbfcname . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="nbfcloc">Branch</label>
                                    <input type="text" class="form-control" name="nbfcloc" id="nbfcloc"
                                        value="<?php if ($_GET['id']) {
                                                    echo $row->branch_name;
                                                } ?>" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="sanc_amt">Sanction Amount</label>
                                <input type="text" class="form-control numbers" name="sanc_amt" id="sanc_amt"
                                    placeholder="Sanction Amount" value="<?php if ($_GET['id']) {
                                                                                echo $row->sanc_amt;
                                                                            } ?>"
                                    autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="do_sanc">Dt. Of Sanc</label>
                                <input type="date" class="form-control" name="do_sanc" id="do_sanc"
                                    value="">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="do_exp">Dt. Of Exp</label>
                                <input type="date" class="form-control" name="do_exp" id="do_exp"
                                    value="">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="letter_no">Letter No.</label>
                                <input type="text" class="form-control" name="letter_no" id="letter_no"
                                    value="<?php if ($_GET['id']) {
                                                echo "Renew - " . $row->letter_no;
                                            } ?>" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="attachment">Attachment</label>
                                <input type="hidden" class="form-control" name="old_attachment" id="attachment" value="<?php echo $row->attachment; ?>">
                                <input type="file" class="form-control" name="attachment" id="attachment" value="">
                                <div class="form-group">
                                    <strong>
                                        <?php
                                        $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                        $supported_pdf = array('pdf');
                                        $src_file_name = $ferowtch->attachment;
                                        $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                        if (in_array($ext, $supported_image)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                        <img src="../images/loanlimitupld/' . $row->attachment . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                    </div>';
                                        } elseif (in_array($ext, $supported_pdf)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                        <a href="../images/loanlimitupld/' . $row->attachment . '" target="_blank">
                                                            <p>View PDF:- ' . $src_file_name . '</p>
                                                        </a>
                                                    </div>';
                                        } elseif (in_array($ext, $supported_docs)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                        <a href="dwnloadls_file.php?download_file=' . $row->attachment . '">
                                                            <p>View Docs: ' . $src_file_name . '</p>
                                                        </a>
                                                    </div>';
                                        } else {
                                            echo '<div class="form-group mb-0">
                                                        <P>File Not Found</p>
                                                    </div>';
                                        }
                                        ?>

                                    </strong>
                                </div>
                            </div>

                        </div>
                    </div>

                    </fieldset>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <h5 class="fw-bolder text-danger border-bottom">Loan Type:</h5>
                        <ul>
                            <?php
                            $myArray = array();
                            $fetchdlodlc = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$row->id'");
                            while ($fetchdlodlcresult = mysqli_fetch_object($fetchdlodlc)) {
                                $myArray[] = $fetchdlodlcresult->loan_type;
                            ?>
                                <?php if ($fetchdlodlcresult->loan_type == "CC") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loancc" id="loancc" value="CC" checked> CC
                                        <div class="col-lg-12" id="cc_id">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control my-input numbers" name="cc_limit" id="cc_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                                <?php if ($fetchdlodlcresult->is_primary == "1") { ?>
                                                    <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                                        <input type="checkbox" checked name="chkprim" id="chkprim" value="setprimary">
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <?php if ($fetchdlodlcresult->is_primary == "1") { ?>
                                                <div class="col-lg-12" id="sel_pri">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Primary Limit</label>
                                                            <input type="text" class="form-control" name="cc_pri_limit" id="cc_pri_limit" value="<?php echo $fetchdlodlcresult->pri_limit; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Secondary Limit</label>
                                                            <input type="text" class="form-control" name="cc_sec_limit" id="cc_sec_limit" value="<?php echo $fetchdlodlcresult->sec_limit; ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Interest</label>
                                                        <input type="text" class="form-control numbers" name="cc_interest" id="cc_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                            $id = $_GET['id'];
                                            $fetchemp = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc` where `loan_sanc_id`=" . $id);
                                            $getcc = mysqli_num_rows($fetchemp);
                                            if (($getcc != 0)) {
                                                $i = 1;
                                                while ($fetchtaskresult = mysqli_fetch_object($fetchemp)) {
                                            ?>
                                                    <div class="input_fields_wrap">
                                                        <?php
                                                        if (($getcc != 0)) {
                                                            $id = $_GET['id'];
                                                            $fetchemp = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc` where `loan_sanc_id`=" . $id);
                                                            $i = 1;
                                                            while ($fetchtaskresult = mysqli_fetch_object($fetchemp)) {
                                                        ?>
                                                                <div class="col-lg-12 input_fields_wrap_countlccnt">
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="loanfrom">Charges</label>
                                                                            <input type="text" class="form-control" name="cc_interest_rate[]" id="cc_interest_rate<?php echo $i; ?>" value="<?php echo $fetchtaskresult->cc_interest_rate; ?>" autocomplete="off">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="loanfrom">Rate</label>
                                                                            <input type="text" class="form-control numbers" name="cc_processing_fee[]" id="cc_processing_fee<?php echo $i; ?>" value="<?php echo $fetchtaskresult->cc_processing_fee; ?>" autocomplete="off">
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                    if ($i == 1) { ?>
                                                                        <div class="col-lg-4 col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="other">&nbsp;</label>
                                                                                <button type="button" class="btn btn-primary btn-xs add_field_button" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="other">&nbsp;</label>
                                                                                <button type="button" class="btn btn-danger btn-xs remove_field" id="" onclick="dellimittypes('<?php echo $fetchtaskresult->id; ?>','CC');" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                            </div>
                                                                        </div>
                                                                    <?php } else { ?>
                                                                        <div class="col-lg-4 col-md-6">
                                                                            <div class="form-group">
                                                                                <label for="other">&nbsp;</label>
                                                                                <button type="button" class="btn btn-danger btn-xs remove_field" id="" onclick="dellimittypes('<?php echo $fetchtaskresult->id; ?>','CC');" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                            </div>
                                                                        </div>
                                                                    <?php }  ?>
                                                                </div>
                                                        <?php $i++;
                                                            }
                                                        } ?>
                                                    </div>
                                                <?php }
                                            } else { ?>
                                                <div class="input_fields_wrap">
                                                    <div class="col-lg-12 input_fields_wrap_countlccnt">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Charges</label>
                                                                <input type="text" class="form-control" name="cc_interest_rate[]" id="cc_interest_rate" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control numbers" name="cc_processing_fee[]" id="cc_processing_fee" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="other">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-xs add_field_button" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php }
                                            ?>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $id = $_GET['id'];
                                                $fetchcclc = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`=" . $id);
                                                $getcclc = mysqli_num_rows($fetchcclc);
                                                $fchcclc = mysqli_fetch_object($fetchcclc);
                                            }
                                            ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <input type="checkbox" name="loancc_lc" id="loancc_lc" value="LC" autocomplete="off" <?php if (isset($_GET['id']) && ($getcclc != 0)) {
                                                                                                                                                    echo "checked";
                                                                                                                                                } ?>> LC
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="loan_cc_lc_hk" <?php if (isset($_GET['id']) && ($getcclc == 0)) { ?> style="display:none;" <?php } ?>>
                                                <div class="input_fields_wrap1">
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Limit</label>
                                                                <input type="text" class="form-control numbers" name="cc_lc_limit" id="cc_lc_limit" autocomplete="off" value="<?php if (isset($_GET['id']) && ($getcclc != 0)) {
                                                                                                                                                                                    echo $fchcclc->cc_lc_limit;
                                                                                                                                                                                } ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    if (isset($_GET['id']) && ($getcclc != 0)) {
                                                        $id = $_GET['id'];
                                                        $fetchcclc = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`=" . $id);
                                                        $i = 1;
                                                        while ($fetchcclcres = mysqli_fetch_object($fetchcclc)) {
                                                    ?>
                                                            <div class="col-lg-12 input_fields_wrap_count1">
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="orgname">Charges</label>
                                                                        <input type="text" class="form-control" name="cc_lc_charges[]" id="cc_lc_charges<?php echo $i; ?>" autocomplete="off" value="<?php echo $fetchcclcres->cc_lc_charges; ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="loanfrom">Rate</label>
                                                                        <input type="text" class="form-control numbers" name="cc_lc_rate[]" autocomplete="off" id="cc_lc_rate<?php echo $i; ?>" value="<?php echo $fetchcclcres->cc_lc_rate; ?>">
                                                                    </div>
                                                                </div>
                                                                <?php
                                                                if ($i == 1) { ?>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-primary btn-xs add_field_button1" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetchcclcres->id; ?>','CCLC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                        </div>
                                                                    </div>
                                                                <?php } else { ?>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetchcclcres->id; ?>','CCLC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                        </div>
                                                                    </div>
                                                                <?php }  ?>
                                                            </div>
                                                        <?php $i++;
                                                        }
                                                    } else { ?>

                                                        <div class="col-lg-12 input_fields_wrap_count1">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="orgname">Charges</label>
                                                                    <input type="text" class="form-control" name="cc_lc_charges[]" id="cc_lc_charges" value="" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="cc_lc_rate[]" id="cc_lc_rate" value="" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="other">&nbsp;</label>
                                                                    <button type="button" class="btn btn-primary btn-xs add_field_button1" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php } ?>
                                <?php if ($fetchdlodlcresult->loan_type == "BG") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loanbg" id="loanbg" value="BG" checked> BG
                                        <div class="col-lg-12" id="bg_id">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control my-input numbers" name="bg_limit" id="bg_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_bg">
                                                <?php
                                                $id = $_GET['id'];
                                                $fetchbg = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg` where `loan_sanc_id`=" . $id);
                                                $getbg = mysqli_num_rows($fetchbg);
                                                if ($getbg != "0") {
                                                    $i = 1;
                                                    while ($fetchbgresult = mysqli_fetch_object($fetchbg)) {
                                                ?>
                                                        <div class="col-lg-12 input_fields_wrap_bg_count">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Charges</label>
                                                                    <input type="text" class="form-control" name="bg_interest_rate[]" id="bg_interest_rate<?php echo $i; ?>;" autocomplete="off" value="<?php echo $fetchbgresult->bg_interest_rate ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="bg_processing_fee[]" id="bg_processing_fee<?php echo $i; ?>" autocomplete="off" value="<?php echo $fetchbgresult->bg_processing_fee; ?>">
                                                                </div>
                                                            </div>
                                                            <?php
                                                            if ($i == 1) { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_bg" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field_bg" onclick="dellimittypes('<?php echo $fetchbgresult->id; ?>','BG');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field_bg" onclick="dellimittypes('<?php echo $fetchbgresult->id; ?>','BG');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php }  ?>
                                                        </div>
                                                    <?php $i++;
                                                    } ?>
                                                <?php } else { ?>
                                                    <div class="input_fields_wrap_bg_count">
                                                        <div class="col-lg-12">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Charges</label>
                                                                    <input type="text" class="form-control" name="bg_interest_rate[]" id="bg_interest_rate" autocomplete="off" value="">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="bg_processing_fee[]" id="bg_processing_fee" autocomplete="off" value="">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="other">&nbsp;</label>
                                                                    <button type="button" class="btn btn-primary btn-xs add_field_button_bg" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $id = $_GET['id'];
                                                $fetchbglc = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`=" . $id);
                                                $getbglc = mysqli_num_rows($fetchbglc);
                                                $fchbglc = mysqli_fetch_object($fetchbglc);
                                            }
                                            ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <input type="checkbox" name="loanbglc" id="loanbglc" value="LC" <?php if (isset($_GET['id']) && ($getbglc != 0)) {
                                                                                                                            echo "checked";
                                                                                                                        } ?>> LC
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="loanbgchk" <?php if (isset($_GET['id']) && ($getbglc == 0)) { ?> style="display:none;" <?php } ?>>
                                                <div class="input_fields_wrap_bg1">
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Limit</label>
                                                                <input type="text" class="form-control numbers" name="bg_lc_limit" autocomplete="off" id="bg_lc_limit" value="<?php if (isset($_GET['id']) && ($getbglc != 0)) {
                                                                                                                                                                                    echo $fchbglc->bg_lc_limit;
                                                                                                                                                                                } ?>">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    if (isset($_GET['id']) && ($getbglc != 0)) {
                                                        $id = $_GET['id'];
                                                        $fetchbglc = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`=" . $id);
                                                        $i = 1;
                                                        while ($fetchbglcresult = mysqli_fetch_object($fetchbglc)) {
                                                    ?>
                                                            <div class="col-lg-12 input_fields_wrap_bg_count1">
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="orgname">Charges</label>
                                                                        <input type="text" class="form-control" name="bg_lc_charges[]" id="bg_lc_charges" autocomplete="off" value="<?php echo $fetchbglcresult->bg_lc_charges; ?>">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="loanfrom">Rate</label>
                                                                        <input type="text" class="form-control numbers" name="bg_lc_rate[]" id="bg_lc_rate" autocomplete="off" value="<?php echo $fetchbglcresult->bg_lc_rate; ?>">
                                                                    </div>
                                                                </div>
                                                                <?php
                                                                if ($i == 1) { ?>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-primary btn-xs add_field_button_bg1" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-danger btn-xs remove_field_bg1" onclick="dellimittypes('<?php echo $fetchbglcresult->id; ?>','BGLC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                        </div>
                                                                    </div>
                                                                <?php } else { ?>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-danger btn-xs remove_field_bg1" onclick="dellimittypes('<?php echo $fetchbglcresult->id; ?>','BGLC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                        </div>
                                                                    </div>
                                                                <?php }  ?>
                                                            </div>
                                                        <?php $i++;
                                                        }
                                                    } else { ?>

                                                        <div class="col-lg-12">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="orgname">Charges</label>
                                                                    <input type="text" class="form-control" name="bg_lc_charges[]" id="bg_lc_charges" value="" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="bg_lc_rate[]" id="bg_lc_rate" value="" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                                <div class="form-group">
                                                                    <label for="other">&nbsp;</label>
                                                                    <button type="button" class="btn btn-primary btn-xs add_field_button_bg1" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php } ?>
                                <?php if ($fetchdlodlcresult->loan_type == "LC") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loanlc" id="loanlc" value="LC" checked> LC
                                        <div class="col-lg-12" id="lc_id">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control my-input numbers" name="lc_limit" id="lc_limit" autocomplete="off" value="<?php echo $fetchdlodlcresult->loan_limit; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_lc">
                                                <?php
                                                $id = $_GET['id'];
                                                $fetchlc = mysqli_query($con, "SELECT * FROM `fin_loan_type_lc` where `loan_sanc_id`=" . $id);
                                                $getlc = mysqli_num_rows($fetchlc);
                                                if ($getlc != "0") {
                                                    $i = 1;
                                                    while ($fetchlcresult = mysqli_fetch_object($fetchlc)) {
                                                ?>
                                                        <div class="col-lg-12 input_fields_wrap_lc_count">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Charges</label>
                                                                    <input type="text" class="form-control" autocomplete="off" name="lc_interest_rate[]" id="lc_interest_rate<?php echo $i; ?>" value="<?php echo $fetchlcresult->lc_interest_rate; ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="lc_processing_fee[]" autocomplete="off" id="lc_processing_fee<?php echo $i; ?>" value="<?php echo $fetchlcresult->lc_processing_fee; ?>">
                                                                </div>
                                                            </div>
                                                            <?php
                                                            if ($i == 1) { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_lc" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field_lc" onclick="dellimittypes('<?php echo $fetchlcresult->id; ?>','LC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field_lc" onclick="dellimittypes('<?php echo $fetchlcresult->id; ?>','LC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php }  ?>
                                                        </div>
                                                    <?php $i++;
                                                    } ?>
                                                <?php } else { ?>
                                                    <div class="col-lg-12 input_fields_wrap_lc_count">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Charges</label>
                                                                <input type="text" class="form-control" name="lc_interest_rate[]" id="lc_interest_rate<?php echo $i; ?>" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control numbers" name="lc_processing_fee[]" id="lc_processing_fee<?php echo $i; ?>" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="other">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-xs add_field_button_lc" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                    </li>
                                <?php } ?>
                                <?php if ($fetchdlodlcresult->loan_type == "WCDL") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loanwcdl" id="loanwcdl" value="WCDL" checked> WCDL
                                        <div class="col-lg-12" id="wcdl_id" style="">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control my-input numbers" name="wcdl_limit" id="wcdl_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Interest</label>
                                                        <input type="text" class="form-control numbers" name="wcdl_interest" id="wcdl_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_wcdl">
                                                <?php
                                                $id = $_GET['id'];
                                                $fetchwcdl = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl` where `loan_sanc_id`=" . $id);
                                                $getwcdl = mysqli_num_rows($fetchwcdl);
                                                if ($getwcdl != 0) {
                                                    $i = 1;
                                                    while ($fetchwcdlresult = mysqli_fetch_object($fetchwcdl)) {
                                                ?>
                                                        <div class="col-lg-12 input_fields_wrap_wcdl_count">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Charges</label>
                                                                    <input type="text" class="form-control" name="wcdl_interest_rate[]" id="wcdl_interest_rate<?php echo $i; ?>" value="<?php echo $fetchwcdlresult->wcdl_interest_rate; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="wcdl_processing_fee[]" id="wcdl_processing_fee<?php echo $i; ?>" value="<?php echo $fetchwcdlresult->wcdl_processing_fee; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <?php
                                                            if ($i == 1) { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_wcdl" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field_wcdl" onclick="dellimittypes('<?php echo $fetchwcdlresult->id; ?>','WCDL');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field_wcdl" onclick="dellimittypes('<?php echo $fetchwcdlresult->id; ?>','WCDL');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php }  ?>
                                                        </div>
                                                    <?php $i++;
                                                    } ?>
                                                <?php } else { ?>
                                                    <div class="col-lg-12 input_fields_wrap_wcdl_count">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Charges</label>
                                                                <input type="text" class="form-control" name="wcdl_interest_rate[]" id="wcdl_interest_rate" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control numbers" name="wcdl_processing_fee[]" id="wcdl_processing_fee" value=">" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="other">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-xs add_field_button_wcdl" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>

                                            </div>
                                            <?php
                                            if (isset($_GET['id'])) {
                                                $id = $_GET['id'];
                                                $fetchwcdllc = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`=" . $id);
                                                $getwcdllc = mysqli_num_rows($fetchwcdllc);
                                                $fchwcdllc = mysqli_fetch_object($fetchwcdllc);
                                            }
                                            ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <input type="checkbox" name="loan_wcdl_lc" id="loan_wcdl_lc" value="LC" <?php if (isset($_GET['id']) && ($getwcdllc != 0)) {
                                                                                                                                    echo "checked";
                                                                                                                                } ?>> LC
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="loan_wcdl_chk" <?php if (isset($_GET['id']) && ($getwcdllc == 0)) { ?> style="display:none;" <?php } ?>>
                                                <div class="input_fields_wrap_wcdl1">
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Limit</label>
                                                                <input type="text" class="form-control numbers" name="wcdl_lc_limit" id="wcdl_lc_limit" value="<?php if (isset($_GET['id']) && ($getwcdllc != 0)) { ?> <?php echo $fchwcdllc->wcdl_lc_limit; ?> <?php } ?>" autocomplete="off">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?php
                                                    $id = $_GET['id'];
                                                    $fetchwcdllc = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`=" . $id);
                                                    if ($getwcdllc != 0) {
                                                        $i = 1;
                                                        while ($fetchwcdllcresult = mysqli_fetch_object($fetchwcdllc)) {
                                                    ?>
                                                            <div class="col-lg-12 input_fields_wrap_wcdl_count1">
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="orgname">Charges</label>
                                                                        <input type="text" class="form-control" name="wcdl_lc_charges[]" id="wcdl_lc_charges<?php echo $i; ?>" value="<?php echo $fetchwcdllcresult->wcdl_lc_charges; ?>" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="loanfrom">Rate</label>
                                                                        <input type="text" class="form-control numbers" name="wcdl_lc_rate[]" id="wcdl_lc_rate<?php echo $i; ?>" value="<?php echo $fetchwcdllcresult->wcdl_lc_rate; ?>" autocomplete="off">
                                                                    </div>
                                                                </div>
                                                                <?php
                                                                if ($i == 1) { ?>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-primary btn-xs add_field_button_wcdl1" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-danger btn-xs remove_field" onclick="dellimittypes('<?php echo $fetchwcdllcresult->id; ?>','WCDLLC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                        </div>
                                                                    </div>
                                                                <?php } else { ?>
                                                                    <div class="col-lg-4 col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="other">&nbsp;</label>
                                                                            <button type="button" class="btn btn-danger btn-xs remove_field" onclick="dellimittypes('<?php echo $fetchwcdllcresult->id; ?>','WCDLLC');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                        </div>
                                                                    </div>
                                                                <?php }  ?>
                                                            </div>
                                                        <?php $i++;
                                                        } ?>
                                                    <?php } else { ?>
                                                        <div class="col-lg-12 input_fields_wrap_wcdl_count1">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="orgname">Charges</label>
                                                                    <input type="text" class="form-control" name="wcdl_lc_charges[]" id="wcdl_lc_charges" value="" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="wcdl_lc_rate[]" id="wcdl_lc_rate" value="" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="other">&nbsp;</label>
                                                                    <button type="button" class="btn btn-primary btn-xs add_field_button_wcdl1" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>

                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php } ?>
                                <?php if ($fetchdlodlcresult->loan_type == "OD") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loanod" id="loanod" value="OD" checked> OD
                                        <div class="col-lg-12" id="od_id">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control my-input numbers" name="od_limit" id="od_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Interest</label>
                                                        <input type="text" class="form-control numbers" name="od_interest" id="od_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_od">
                                                <?php
                                                $id = $_GET['id'];
                                                $fetchod = mysqli_query($con, "SELECT * FROM `fin_loan_type_od` where `loan_sanc_id`=" . $id);
                                                $getod = mysqli_num_rows($fetchod);
                                                if ($getod != 0) {
                                                    $i = 1;
                                                    while ($fetchodresult = mysqli_fetch_object($fetchod)) {
                                                ?>
                                                        <div class="col-lg-12 input_fields_wrap_od_count">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Charges</label>
                                                                    <input type="text" class="form-control" name="od_interest_rate[]" id="od_interest_rate<?php echo $i; ?>" value="<?php echo $fetchodresult->od_interest_rate; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="od_processing_fee[]" id="od_processing_fee<?php echo $i; ?>" value="<?php echo $fetchodresult->od_processing_fee; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <?php if ($i == 1) { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_od" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetchodresult->id; ?>','OD');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetchodresult->id; ?>','OD');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php }  ?>
                                                        </div>
                                                    <?php $i++;
                                                    } ?>
                                                <?php } else { ?>
                                                    <div class="col-lg-12 input_fields_wrap_od_count">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Charges</label>
                                                                <input type="text" class="form-control" name="od_interest_rate[]" id="od_interest_rate" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control numbers" name="od_processing_fee[]" id="od_processing_fee" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="other">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-xs add_field_button_od" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </li>
                                <?php } ?>
                                <?php if ($fetchdlodlcresult->loan_type == "DLOD") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loandlod" id="loandlod" value="DLOD" <?php if (isset($_GET['id']) && ($fetchdlodlcresult->loan_type == "DLOD")) {
                                                                                                                                        echo "checked";
                                                                                                                                    } ?>> DLOD
                                        <div class="col-lg-12" id="dlod_id">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control my-input numbers" name="dlod_limit" id="dlod_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Interest</label>
                                                        <input type="text" class="form-control numbers" name="dlod_interest" id="dlod_interest" value="<?php echo $fetchdlodlcresult->loan_interest; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_dlod">
                                                <?php
                                                $id = $_GET['id'];
                                                $fetch_dldo = mysqli_query($con, "SELECT * FROM `fin_loan_type_dlod` where `loan_sanc_id`=" . $id);
                                                $getdlod = mysqli_num_rows($fetch_dldo);
                                                if ($getdlod != 0) {
                                                    $i = 1;
                                                    while ($fetchdldoresult = mysqli_fetch_object($fetch_dldo)) {
                                                ?>
                                                        <div class="col-lg-12 input_fields_wrap_dlod_count">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Charges</label>
                                                                    <input type="text" class="form-control" name="dlod_interest_rate[]" id="dlod_interest_rate<?php echo $i; ?>" value="<?php echo $fetchdldoresult->dlod_interest_rate; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Rate</label>
                                                                    <input type="text" class="form-control numbers" name="dlod_processing_fee[]" id="dlod_processing_fee<?php echo $i; ?>" value="<?php echo $fetchdldoresult->dlod_processing_fee; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <?php
                                                            if ($i == 1) { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_dlod" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetchdldoresult->id; ?>','DLOD');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetchdldoresult->id; ?>','DLOD');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php }  ?>
                                                        </div>
                                                    <?php $i++;
                                                    } ?>
                                                <?php } else { ?>
                                                    <div class="col-lg-12 input_fields_wrap_dlod_count">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Charges</label>
                                                                <input type="text" class="form-control" name="dlod_interest_rate[]" id="dlod_interest_rate" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control numbers" name="dlod_processing_fee[]" id="dlod_processing_fee" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="other">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-xs add_field_button_dlod" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </li>
                                <?php } ?>
                                <?php if ($fetchdlodlcresult->loan_type == "ECLGS") { ?>
                                    <li style="list-style: none;"><input type="checkbox" name="loaneclgs" id="loaneclgs" value="ECLGS" <?php if (isset($_GET['id']) && ($fetchdlodlcresult->loan_type == "ECLGS")) {
                                                                                                                                            echo "checked";
                                                                                                                                        } ?>> ECLGS
                                        <div class="col-lg-12" id="eclgs_id">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Loan Amount</label>
                                                        <input type="text" class="form-control my-input numbers" name="eclgs_limit" id="eclgs_limit" value="<?php echo $fetchdlodlcresult->loan_limit; ?>" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input_fields_wrap_eclgs">
                                                <?php
                                                $id = $_GET['id'];
                                                $fetch_dldo = mysqli_query($con, "SELECT * FROM `fin_loan_type_eclgs` where `loan_sanc_id`=" . $id);
                                                $geteclgs = mysqli_num_rows($fetch_dldo);
                                                if ($geteclgs != 0) {
                                                    $i = 1;
                                                    while ($fetcheclgsresult = mysqli_fetch_object($fetch_dldo)) {
                                                ?>
                                                        <div class="col-lg-12 input_fields_wrap_eclgs_count">
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Interest Rate</label>
                                                                    <input type="text" class="form-control" name="eclgs_interest_rate[]" id="eclgs_interest_rate<?php echo $i; ?>" value="<?php echo $fetcheclgsresult->eclgs_interest_rate; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 col-md-6">
                                                                <div class="form-group">
                                                                    <label for="loanfrom">Tenure</label>
                                                                    <input type="text" class="form-control numbers" name="eclgs_tenure[]" id="eclgs_tenure<?php echo $i; ?>" value="<?php echo $fetcheclgsresult->eclgs_tenure; ?>" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <?php
                                                            if ($i == 1) { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_eclgs" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetcheclgsresult->id; ?>','ECLGS');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php } else { ?>
                                                                <div class="col-lg-4 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="other">&nbsp;</label>
                                                                        <button type="button" class="btn btn-danger btn-xs remove_field1" onclick="dellimittypes('<?php echo $fetcheclgsresult->id; ?>','ECLGS');" id="" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                                    </div>
                                                                </div>
                                                            <?php }  ?>
                                                        </div>
                                                    <?php $i++;
                                                    } ?>
                                                <?php } else { ?>
                                                    <div class="col-lg-12 input_fields_wrap_eclgs_count">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Interest Rate</label>
                                                                <input type="text" class="form-control" name="eclgs_interest_rate[]" id="eclgs_interest_rate" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Tenure</label>
                                                                <input type="text" class="form-control numbers" name="eclgs_tenure[]" id="eclgs_tenure" value="" autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="other">&nbsp;</label>
                                                                <button type="button" class="btn btn-primary btn-xs add_field_button_eclgs" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </li>
                                <?php } ?>
                            <?php }
                            ?>
                            <?php
                            if (!in_array("CC", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loancc" id="loancc" value="CC"> CC
                                    <div class="col-lg-12" id="cc_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control my-input numbers" name="cc_limit" id="cc_limit" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control numbers" name="cc_interest" id="cc_interest" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap">
                                            <div class="col-lg-12 input_fields_wrap_count">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Charges</label>
                                                        <input type="text" class="form-control" name="cc_interest_rate[]"
                                                            id="cc_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers"
                                                            name="cc_processing_fee[]" id="cc_processing_fee" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button"
                                                            class="btn btn-primary btn-xs add_field_button"
                                                            style="margin-top: 20px;"><i
                                                                class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <input type="checkbox" name="loancc_lc" id="loancc_lc" value="LC"> LC
                                                </div>
                                            </div>
                                        </div>
                                        <div id="loan_cc_lc_hk" style="display:none;">
                                            <div class="input_fields_wrap1">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Limit</label>
                                                            <input type="text" class="form-control numbers" name="cc_lc_limit" id="cc_lc_limit" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Charges</label>
                                                            <input type="text" class="form-control" name="cc_lc_charges[]" id="cc_lc_charges" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control numbers" name="cc_lc_rate[]" id="cc_lc_rate" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                        <div class="form-group">
                                                            <label for="other">&nbsp;</label>
                                                            <button type="button" class="btn btn-primary btn-xs add_field_button1" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!in_array("BG", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanbg" id="loanbg" value="BG"> BG
                                    <div class="col-lg-12" id="bg_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control my-input numbers" name="bg_limit" id="bg_limit" value="" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap_bg">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Charges</label>
                                                        <input type="text" class="form-control" name="bg_interest_rate[]" id="bg_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers" name="bg_processing_fee[]" id="bg_processing_fee" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_bg" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <input type="checkbox" name="loanbglc" id="loanbglc" value="LC"> LC
                                                </div>
                                            </div>
                                        </div>
                                        <div id="loanbgchk" style="display:none;">
                                            <div class="input_fields_wrap_bg1">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Limit</label>
                                                            <input type="text" class="form-control numbers" name="bg_lc_limit" id="bg_lc_limit" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Charges</label>
                                                            <input type="text" class="form-control" name="bg_lc_charges[]" id="bg_lc_charges" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control numbers" name="bg_lc_rate[]" id="bg_lc_rate" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                        <div class="form-group">
                                                            <label for="other">&nbsp;</label>
                                                            <button type="button" class="btn btn-primary btn-xs add_field_button_bg1" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!in_array("LC", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanlc" id="loanlc" value="LC"> LC
                                    <div class="col-lg-12" id="lc_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control my-input numbers" name="lc_limit" id="lc_limit" value="" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap_lc">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Charges</label>
                                                        <input type="text" class="form-control" name="lc_interest_rate[]" id="lc_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers" name="lc_processing_fee[]" id="lc_processing_fee" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_lc" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!in_array("WCDL", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanwcdl" id="loanwcdl" value="WCDL"> WCDL
                                    <div class="col-lg-12" id="wcdl_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control my-input numbers" name="wcdl_limit" id="wcdl_limit" value="" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control numbers" name="wcdl_interest" id="wcdl_interest" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap_wcdl">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Charges</label>
                                                        <input type="text" class="form-control" name="wcdl_interest_rate[]" id="wcdl_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers" name="wcdl_processing_fee[]" id="wcdl_processing_fee" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_wcdl" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <input type="checkbox" name="loan_wcdl_lc" id="loan_wcdl_lc" value="LC"> LC
                                                </div>
                                            </div>
                                        </div>
                                        <div id="loan_wcdl_chk" style="display:none;">
                                            <div class="input_fields_wrap_wcdl1">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Limit</label>
                                                            <input type="text" class="form-control numbers" name="wcdl_lc_limit" id="wcdl_lc_limit" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="orgname">Charges</label>
                                                            <input type="text" class="form-control" name="wcdl_lc_charges[]" id="wcdl_lc_charges" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control numbers" name="wcdl_lc_rate[]" id="wcdl_lc_rate" value="" autocomplete="off">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                        <div class="form-group">
                                                            <label for="other">&nbsp;</label>
                                                            <button type="button" class="btn btn-primary btn-xs add_field_button_wcdl1" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!in_array("OD", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanod" id="loanod" value="OD"> OD
                                    <div class="col-lg-12" id="od_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control my-input numbers" name="od_limit" id="od_limit" value="" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control numbers" name="od_interest" id="od_interest" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap_od">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Charges</label>
                                                        <input type="text" class="form-control" name="od_interest_rate[]" id="od_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers" name="od_processing_fee[]" id="od_processing_fee" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_od" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!in_array("DLOD", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loandlod" id="loandlod" value="DLOD"> DLOD
                                    <div class="col-lg-12" id="dlod_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control my-input numbers" name="dlod_limit" id="dlod_limit" value="" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control numbers" name="dlod_interest" id="dlod_interest" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap_dlod">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Charges</label>
                                                        <input type="text" class="form-control" name="dlod_interest_rate[]" id="dlod_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers" name="dlod_processing_fee[]" id="dlod_processing_fee" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_dlod" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if (!in_array("ECLGS", $myArray)) { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loaneclgs" id="loaneclgs" value="ECLGS"> ECLGS
                                    <div class="col-lg-12" id="eclgs_id" style="display:none;">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Loan Amount</label>
                                                    <input type="text" class="form-control my-input numbers" name="eclgs_limit" id="eclgs_limit" value="" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="input_fields_wrap_eclgs">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Interest Rate</label>
                                                        <input type="text" class="form-control" name="eclgs_interest_rate[]" id="eclgs_interest_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Tenure</label>
                                                        <input type="text" class="form-control numbers" name="eclgs_tenure[]" id="eclgs_tenure" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button" class="btn btn-primary btn-xs add_field_button_eclgs" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                        </ul>
                        <div class="col-lg-12">
                            <div class="col-lg-1">
                                <div class="form-group">
                                    <label for="orgname"><b>Total</b></label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <input type="text" name="total" readonly id="tot_limit" class="form-control" placeholder="9999.99" value="<?php echo $row->tot_limit; ?>">
                                </div>
                            </div>
                        </div>
                        <h3>Terms & Conditions</h3>
                        <div class="input_fields_wrap_tc">
                            <?php

                            $id = $_GET['id'];
                            $fetchtc = mysqli_query($con, "SELECT * FROM `fin_loan_sanc_tc` where `loan_sanc_id`=" . $id);
                            $gettc = mysqli_num_rows($fetchtc);
                            if ($gettc != 0) {
                                $i = 1;
                                while ($fetchtcresult = mysqli_fetch_object($fetchtc)) {
                            ?>
                                    <div class="col-lg-12 input_fields_wrap_tc_count">
                                        <div class="col-lg-8 col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="terms_cond[]" id="terms_cond<?php echo $i; ?>" value="<?php echo $fetchtcresult->terms_cond; ?>">
                                            </div>
                                        </div>
                                        <?php
                                        if ($i == 1) { ?>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button" class="btn btn-primary btn-xs add_field_button_tc" value="<?php echo $i; ?>" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                                </div>
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-xs remove_field1" id="" onclick="dellimittypes('<?php echo $fetchtcresult->id; ?>','TC');" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                </div>
                                            </div>
                                        <?php } else { ?>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-xs remove_field1" id="" onclick="dellimittypes('<?php echo $fetchtcresult->id; ?>','TC');" value="<?php echo $i; ?>" style="margin-top:3px;">X</button>
                                                </div>
                                            </div>
                                        <?php }  ?>
                                    </div>
                                <?php $i++;
                                } ?>
                            <?php } else { ?>
                                <div class="col-lg-12 input_fields_wrap_tc_count">
                                    <div class="col-lg-8 col-md-6">
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="terms_cond[]" id="terms_cond" value="">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="form-group">
                                            <label for="other">&nbsp;</label>
                                            <button type="button" class="btn btn-primary btn-xs add_field_button_tc" value="" style="margin-top: 20px;"><i class="fa fa-plus fa-fw"></i></button>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>

                        </div>
                        <h3>Collateral</h3>
                        <div class="input_fields_wrap_coll">
                            <!-- edit section -->
                            <?php if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                                $sqlbgapd = mysqli_query($con, "SELECT * FROM `fin_loan_sanc_collateral` WHERE `loan_sanc_id` ='$id'");
                                $count_bg = mysqli_num_rows($sqlbgapd);
                                if ($count_bg > 0) {
                                    $x = 1;
                                    while ($getbgapv = mysqli_fetch_array($sqlbgapd)) {
                            ?>
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <?php if ($getbgapv['secrytpe'] == 'FD') {
                                                    $fdno_emd = $getbgapv['fdno_emd'];
                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                        $name = $details['fd_no'];
                                                        $amount = $getbgapv['amtfd_emd'];
                                                        $ramtfd_emd = $getbgapv['ramtfd_emd'];
                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                ?>
                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                            <tr>
                                                                <th width="11%">FD Doc No</th>
                                                                <th width="11%">Amount</th>
                                                                <th width="11%">Actual Remaining Amt</th>
                                                                <th width="5%">Used Amount</th>
                                                                <th width="8%">Expiry Date</th>
                                                                <th width="8%">Bank Name</th>
                                                                <th width="8%">Bank Ifsc</th>
                                                                <th width="9%">Status</th>
                                                                <th width="8%">Attach</th>
                                                                <th width="8%">Action</th>
                                                            </tr>
                                                            <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                <td>
                                                                    <div class="loadsub1">
                                                                        <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id']; ?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" readonly class="form-control" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="number" class="form-control tolval" placeholder="Amount Used" value="<?php echo $usedamt; ?>" readonly>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $details['fdexpr_date']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Bank Name" readonly value="<?php echo $details['fd_banknm']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="bank_ifsc[]" id="bank_ifsc" class="form-control" placeholder="Bank IFSC" readonly value="<?php echo $details['bank_ifsc']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="status[]" id="status" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['fd_attch']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id']; ?>','FD','<?php echo $getbgapv['fdno_emd']; ?>','<?php echo $usedamt; ?>');" style="margin-top: 22px;">X</button>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                <?php }
                                                } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'BG') {
                                                    $organisation = $getbgapv['orgnstion'];

                                                    $bgno_emd = $getbgapv['fdno_emd'];

                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                        $name = $details['bgdoc_no'];
                                                        $amount = $getbgapv['amtfd_emd'];
                                                        $ramtfd_emd = 0.00;
                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                        $id = $details['id'];
                                                    }

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="11%">BG Doc No</th>
                                                            <th width="11%">Amount</th>
                                                            <th width="11%">Actual Remaining Amt</th>
                                                            <th width="5%">Used Amount</th>
                                                            <th width="8%">Expiry Date</th>
                                                            <th width="8%">Bank Name</th>
                                                            <th width="9%">Status</th>
                                                            <th width="8%">Attach</th>
                                                            <th width="8%">Action</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div class="loadsub1">
                                                                    <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id']; ?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="number" class="form-control tolval" readonly placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Expiry Date" readonly value="<?php echo $getbgapv['expiry_date']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Bank Name" readonly value="<?php echo $getbgapv['bnknm']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="status[]" id="status<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bg_attch[]" id="bg_attch" class="form-control" placeholder="Attach File" readonly value="<?php echo $details['attach_file']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id']; ?>','BG','','<?php echo $amount; ?>');" style="margin-top: 22px;">X</button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'DD') {
                                                    $organisation = $getbgapv['orgnstion'];

                                                    $ddno_emd = $getbgapv['docno_emd'];

                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_ddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));

                                                    while ($details = mysqli_fetch_array($sqs)) {

                                                        $name = $details['orgns_dd'];
                                                    }

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="11%">DD Doc No</th>
                                                            <th width="11%">Amount</th>
                                                            <th width="11%">Actual Remaining Amt</th>
                                                            <th width="5%">Used Amount</th>
                                                            <th width="8%">Remaining Amt</th>
                                                            <th width="8%">Expiry Date</th>
                                                            <th width="8%">Bank Name</th>
                                                            <th width="8%">Bank Ifsc</th>
                                                            <th width="9%">Status</th>
                                                            <th width="8%">Attach</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div class="loadsub1">
                                                                    <input class="form-control" value="<?php echo $name; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv['id']; ?>" class="form-control detailsamt" required placeholder="Amount" value="">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $remaingfd_amt; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="number" class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="ramtfd_emd[]" id="ramtfd_emd" readonly class="form-control" placeholder="Remaining Amount" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Expiry Date" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Bank Name" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Bank IFSC" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="status[]" id="status<?php echo $getbgapv['id']; ?>" class="form-control" placeholder="Status" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="attach_file[]" id="attach_file" class="form-control" placeholder="Attach File" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id']; ?>','DD','','<?php echo 5; ?>');" style="margin-top: 22px;">X</button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'TD' || $getbgapv['secrytpe'] == 'TC' || $getbgapv['secrytpe'] == 'RTGS' || $getbgapv['secrytpe'] == 'Others') {
                                                    if ($getbgapv['secrytpe'] == 'TD') {

                                                        $docname = 'TD';
                                                        $docno = $getbgapv['td_no'];
                                                        $amount = $getbgapv['td_amt'];
                                                        $attach = $getbgapv['td_attach'];
                                                    } elseif ($getbgapv['secrytpe'] == 'TC') {
                                                        $docname = 'TC';

                                                        $docno = $getbgapv['tc_no'];
                                                        $amount = $getbgapv['tc_amt'];
                                                        $attach = $getbgapv['tc_attach'];
                                                    } elseif ($getbgapv['secrytpe'] == 'RTGS') {
                                                        $docname = 'RTGS';

                                                        $docno = $getbgapv['rtgs_no'];
                                                        $amount = $getbgapv['rtgs_amt'];
                                                        $attach = $getbgapv['rtgs_attach'];
                                                    } elseif ($getbgapv['secrytpe'] == 'Others') {
                                                        $docname = 'Others';

                                                        $docno = $getbgapv['othr_no'];
                                                        $amount = $getbgapv['othr_amt'];
                                                        $attach = $getbgapv['othr_attach'];
                                                    }

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                                            <th width="21%">Amount</th>
                                                            <th width="28%">Attach</th>
                                                            <th width="18%">Action</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $docno; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $amount; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <?php if ($attach != '') { ?>
                                                                        <?php
                                                                        $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                                                        $supported_pdf = array('pdf');
                                                                        $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                                                        $src_file_name = $attach;
                                                                        $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                                        if (in_array($ext, $supported_image)) {
                                                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <img src="bgupld/' . $attach . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                                                    </div>';
                                                                        } elseif (in_array($ext, $supported_pdf)) {
                                                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="bgupld/' . $attach . '" target="_blank">
                                                                                            <p>View PDF:- ' . $src_file_name . '</p>
                                                                                        </a>
                                                                                    </div>';
                                                                        } elseif (in_array($ext, $supported_docs)) {
                                                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="dwnloads_file_bgupl.php?download_file=' . $src_file_name . '">
                                                                                            <p>View Docs: ' . $src_file_name . '</p>
                                                                                        </a>
                                                                                      </div>';
                                                                        } else {
                                                                            echo '<div class="form-group mb-0">
                                                                                        <P>File Not Found</p>
                                                                                    </div>';
                                                                        }
                                                                        ?>
                                                                    <?php } else {
                                                                        echo "NA";
                                                                    } ?>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <button class="btn btn-danger" onclick="deletedata('<?php echo $_GET['id']; ?>','<?php echo $getbgapv['id']; ?>','fd','','<?php echo $getbgapv['td_amt']; ?>');" style="margin-top: 22px;">X</button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                            </div>
                                        </div>
                                <?php }
                                } ?>
                                <div class="col-lg-4" id="hdslct">
                                    <div class="form-group">
                                        <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                        <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                            <option value="">---Select---</option>
                                            <option value="FD">FD</option>
                                            <option value="BG">BG</option>
                                            <option value="DD">DD</option>
                                            <option value="TC">TC</option>
                                            <option value="TD">TD</option>
                                            <option value="RTGS">RTGS</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="secmsg"></strong>
                                    </div>
                                </div>
                                <div class="addDetails" id="addDetails">
                                    <div>
                                        <div class="form-group">
                                            <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                            <div id="Addfdtls">
                                                <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="getdetails" class="getdetails"></div>
                                    <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="typemsg"></strong>
                                    </div>
                                </div>
                            <?php } ?>
                            <!-- edit section end-->
                        </div>

                        <div class="col-lg-12">
                            <div class="col-lg-10 col-md-6">
                                <div class="form-group">
                                    <label for="loanfrom">Remarks</label>
                                    <textarea class="form-control" name="loan_remark" id="loan_remark"><?php echo $row->remarks; ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END OF BANK DETAILS -->
                    <div class="col-lg-12" style="margin-top: 50px;">
                        <input type="submit" name="<?php if (isset($_GET['id'])) {
                                                        echo "upusrsbmt";
                                                    } else {
                                                        echo "usrsbmt";
                                                    } ?>" id="usrsbmt" value="<?php if (isset($_GET['id'])) {
                                                                                    echo "Renew";
                                                                                } ?>" class="btn btn-success mr-2" style="float:right;">
                    </div>
                </form>
            </div>
            <p style="padding-top:20px;">&nbsp;</p>
            <!-- //Body Ends Here -->
        </div>
        <!-- /.row -->
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 20; //Maximum input boxes allowed
        var wrapper = $(".addDetails"); //Fields wrapper
        var add_button = $(".Addfdtls"); //Add button ID
        var x = 1; //initlal text box count
        var a = 1;
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgname").val();
            if (orgnstion != '' && secrytpe != '') {
                if (x < max_fields) { //max input box allowed
                    x++; //text box increment
                    a++;
                    $(wrapper).append(
                        '<div class="col-lg-12" id="append" style="padding:5px;"><div class="col-lg-4" id="hdslct"><div class="form-group"><label for="secrytpe" style="font-size: 10px; font-weight: 700;">Secury Type</label><select name="secrytpe[]" id="secrytpe' +
                        x + '" data-id="' + x +
                        '" class="form-control secrytpe"><option value="">---Select---</option><option value="FD">FD</option><option value="BG">BG</option><option value="DD">DD</option><option value="TC">TC</option><option value="TD">TD</option><option value="RTGS">RTGS</option><option value="Others">Others</option></select></div></div><button class="btn btn-danger remove_crdgn"  style="margin-top: 22px;" id="' +
                        a + '" >X</button><div id="getdetails' + x + '" ></div></div>');
                    $(".secrytpe").change(function() {
                        var b = $(this).data('id');
                        var secrytpe = $("#secrytpe" + b).val();
                        if (secrytpe != "" && orgnstion != "") {
                            $('#getdetails' + b).load('lsgetsecurity_details.php?secrytpe=' +
                                secrytpe + '&id=' + b + '&organisation=' + orgnstion).fadeIn(
                                'fast');
                        }
                    });
                } else {
                    alert('Maximum ' + max_fields + ' security are allowed.');
                }
            } else if (orgnstion == '') {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(2000).fadeOut();
                $('#orgname').css("border", "1px solid #ec1313");
                $('#orgname').focus();
                $("#secrytpe").val('');
            } else if (secrytpe == '') {
                $("#secmsg").html("! Please Select Security Type");
                $("#errorsec").show().delay(2000).fadeOut();
                $('#secrytpe').css("border", "1px solid #ec1313");
                $('#secrytpe').focus();
            }
            var a = 1;
            $(wrapper).on("click", ".remove_crdgn", function(e) {
                e.preventDefault();
                var id = parseInt($(this).attr('id'));
                $(this).parent('#append').remove();
                x--;
                a--;

            });
        });
        $(".secrytpe").change(function() {
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgname").val();
            if (orgnstion == '') {
                $("#orgmsg").html("! Please Select Organization");
                $("#errororg").show().delay(2000).fadeOut();
                $('#orgname').css("border", "1px solid #ec1313");
                $('#orgname').focus();
            }
            if (secrytpe != "" && orgnstion != "") {
                $('.getdetails').load('lsgetsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 +
                    '&organisation=' + orgnstion).fadeIn('fast');
            }
        });
        $("#orgname").change(function() {
            var secrytpe = $("#secrytpe").val();
            var orgnstion = $("#orgname").val();
            if (secrytpe != "" && orgnstion != "") {
                $('.getdetails').load('lsgetsecurity_details.php?secrytpe=' + secrytpe + '&id=' + 1 +
                    '&organisation=' + orgnstion).fadeIn('fast');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#bnkname").change(function() {
            var bnk_id = $(this).val();
            if (bnk_id != "") {
                $.ajax({
                    url: "bnkifsc.php",
                    data: {
                        bnkname: bnk_id
                    },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        var str = resp;
                        var bankinfo = str.split("-");
                        document.getElementById("ifsc").value = bankinfo[0];
                        document.getElementById("bnkloc").value = bankinfo[1];
                    }
                });
            } else {
                document.getElementById("ifsc").value = '';
                document.getElementById("bnkloc").value = '';
            }
        });
    });
</script>
<script>
    $(function() {
        $('#datetimepicker1,#datetimepicker2,#datetimepicker3').datetimepicker({
            format: 'DD-MM-YYYY',
        });
    });
</script>
<script>
    $(document).ready(function() {
        function toggleLoanDetails() {
            var loanFromValue = $('#loanfrom').val();
            if (loanFromValue == 'Bank') {
                $("#bankDtls").show();
                $("#nbfcDtls").hide();
            } else if (loanFromValue == 'NBFC/Others') {
                $("#nbfcDtls").show();
                $("#bankDtls").hide();
            } else {
                $("#bankDtls").hide();
                $("#nbfcDtls").hide();
            }
        }
        toggleLoanDetails();
        $('#loanfrom').on('change', function() {
            toggleLoanDetails();
        });
        $('#bnkname').on('change', function() {
            $('#branch').val('');
        });
        $('#nbfcnm').on('change', function() {
            $('#nbfcloc').val('');
        });
    });
</script>
<script>
    $(function() {
        $("#loancc").click(function() {
            if ($(this).is(":checked")) {
                $("#cc_id").show();
            } else {
                $("#cc_id").hide();
            }
        });
        $("#chkprim").click(function() {
            if ($(this).is(":checked")) {
                $("#sel_pri").show();
            } else {
                $("#sel_pri").hide();
            }
        });
    });

    $(function() {
        $("#loancc_lc").click(function() {
            if ($(this).is(":checked")) {
                $("#loan_cc_lc_hk").show();
            } else {
                $("#loan_cc_lc_hk").hide();
            }
        });
    });
</script>
<script>
    $(function() {
        $("#loanbg").click(function() {
            if ($(this).is(":checked")) {
                $("#bg_id").show();
            } else {
                $("#bg_id").hide();
            }
        });
    });
    $(function() {
        $("#loanbglc").click(function() {
            if ($(this).is(":checked")) {
                $("#loanbgchk").show();
            } else {
                $("#loanbgchk").hide();
            }
        });
    });
</script>
<script>
    $(function() {
        $("#loanlc").click(function() {
            if ($(this).is(":checked")) {
                $("#lc_id").show();
            } else {
                $("#lc_id").hide();
            }
        });
    });
</script>
<script>
    $(function() {
        $("#loanwcdl").click(function() {
            if ($(this).is(":checked")) {
                $("#wcdl_id").show();
            } else {
                $("#wcdl_id").hide();
            }
        });
    });
    $(function() {
        $("#loan_wcdl_lc").click(function() {
            if ($(this).is(":checked")) {
                $("#loan_wcdl_chk").show();
            } else {
                $("#loan_wcdl_chk").hide();
            }
        });
    });
</script>
<script>
    $(function() {
        $("#loanod").click(function() {
            if ($(this).is(":checked")) {
                $("#od_id").show();
            } else {
                $("#od_id").hide();
            }
        });
    });
    $(function() {
        $("#loan_od_lc").click(function() {
            if ($(this).is(":checked")) {
                $("#loan_od_chk").show();
            } else {
                $("#loan_od_chk").hide();
            }
        });
    });
</script>
<script>
    $(function() {
        $("#loandlod").click(function() {
            if ($(this).is(":checked")) {
                $("#dlod_id").show();
            } else {
                $("#dlod_id").hide();
            }
        });
    });
    $(function() {
        $("#loan_dlod_lc").click(function() {
            if ($(this).is(":checked")) {
                $("#loan_dlod_chk").show();
            } else {
                $("#loan_dlod_chk").hide();
            }
        });
    });
</script>
<script>
    $(function() {
        $("#loaneclgs").click(function() {
            if ($(this).is(":checked")) {
                $("#eclgs_id").show();
            } else {
                $("#eclgs_id").hide();
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 15; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID
        var x = $('.input_fields_wrap').length;
        var i = $('.input_fields_wrap_countlccnt').length;
        //alert(x);
        //alert(i);
        var j = i + 1;
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="lcappend"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="cc_interest_rate[]" id="cc_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="cc_processing_fee[]" id="cc_processing_fee' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }

            //alert(j);
        });

        $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#lcappend').remove();
            j--;
        })
    });
    $(document).ready(function() {
        var max_fields = 15; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap1"); //Fields wrapper
        var add_button = $(".add_field_button1"); //Add button ID
        var i = $('.input_fields_wrap_count1').length;
        var j = i + 1;
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="cc_lc_charges[]" id="cc_lc_charges' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="cc_lc_rate[]" id="cc_lc_rate' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
            alert(i);
        });

        $(wrapper).on("click", ".remove_field1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_bg"); //Fields wrapper
        var add_button = $(".add_field_button_bg"); //Add button ID
        var i = $('.input_fields_wrap_bg_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="bg_interest_rate[]" id="bg_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="bg_processing_fee[]" id="bg_processing_fee' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_bg" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_bg", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_bg1"); //Fields wrapper
        var add_button = $(".add_field_button_bg1"); //Add button ID
        var i = $('.input_fields_wrap_bg_count1').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="bg_lc_charges[]" id="bg_lc_charges' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="bg_lc_rate[]" id="bg_lc_rate' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_bg1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_bg1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_lc"); //Fields wrapper
        var add_button = $(".add_field_button_lc"); //Add button ID
        var i = $('.input_fields_wrap_lc_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="lc_interest_rate[]" id="lc_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="lc_processing_fee[]" id="lc_processing_fee' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_lc" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_lc", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_wcdl"); //Fields wrapper
        var add_button = $(".add_field_button_wcdl"); //Add button ID
        var i = $('.input_fields_wrap_wcdl_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="wcdl_interest_rate[]" id="wcdl_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="wcdl_processing_fee[]" id="wcdl_processing_fee' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_wcdl" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_wcdl", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_wcdl1"); //Fields wrapper
        var add_button = $(".add_field_button_wcdl1"); //Add button ID
        var i = $('.input_fields_wrap_wcdl_count1').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                j++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="wcdl_lc_charges[]" id="wcdl_lc_charges' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="wcdl_lc_rate[]" id="wcdl_lc_rate' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_wcdl_field1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_wcdl_field1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_od"); //Fields wrapper
        var add_button = $(".add_field_button_od"); //Add button ID
        var i = $('.input_fields_wrap_od_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="od_interest_rate[]" id="od_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="od_processing_fee[]" id="od_processing_fee' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_od" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_od", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_dlod"); //Fields wrapper
        var add_button = $(".add_field_button_dlod"); //Add button ID
        var i = $('.input_fields_wrap_dlod_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();

            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="dlod_interest_rate[]" id="dlod_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="dlod_processing_fee[]" id="dlod_processing_fee' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_dlod" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_dlod", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_eclgs"); //Fields wrapper
        var add_button = $(".add_field_button_eclgs"); //Add button ID
        var i = $('.input_fields_wrap_eclgs_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();

            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="eclgs_interest_rate[]" id="eclgs_interest_rate' + j + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="eclgs_tenure[]" id="eclgs_tenure' + j + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_dlod" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_field_dlod", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_tc"); //Fields wrapper
        var add_button = $(".add_field_button_tc"); //Add button ID
        var i = $('.input_fields_wrap_tc_count').length;
        var j = i + 1;

        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (j < max_fields) { //max input box allowed
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-8 col-md-6"><div class="form-group"><input type="text" class="form-control" name="terms_cond[]" id="terms_cond' + j + '" value=""></div></div><button type="button" class="btn btn-danger btn-xs remove_dlod_tc" style="margin-top:3px;">X</button></div></div></div>'); //add input box
                j++; //text box increment
            }
        });

        $(wrapper).on("click", ".remove_dlod_tc", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            j--;
        })
    });
</script>

<script>
    $(document).ready(function() {
        $(".my-input:not(#tot_limit)").each(function() {
            $(this).keyup(function() {
                calculateSum();
            });
        });

        $(".my-input").each(function() {
            $(this).keyup(function() {
                this.value = this.value.replace(/[^0-9\.]/g, '');
            });
        });
        $(".numbers").each(function() {
            $(this).keyup(function() {
                var cc_limit = $("#cc_limit").val();
                var cc_lc_limit = $("#cc_lc_limit").val();
                var bg_limit = $("#bg_limit").val();
                var bg_lc_limit = $("#bg_lc_limit").val();
                var wcdl_limit = $("#wcdl_limit").val();
                var wcdl_lc_limit = $("#wcdl_lc_limit").val();

                this.value = this.value.replace(/[^0-9\.]/g, '');
                if (cc_lc_limit != "" && cc_limit != "" && cc_limit < cc_lc_limit) {
                    alert("LC Limit Must be less than or equal to CC Limit");
                    $('#cc_lc_limit').focus();
                    $('#cc_limit').focus();
                    return false;
                } else if (bg_lc_limit != "" && bg_limit != "" && bg_limit < bg_lc_limit) {
                    alert("LC Limit Must be less than or equal to CC Limit");
                    $('#bg_lc_limit').focus();
                    $('#bg_limit').focus();
                    return false;
                } else if (wcdl_lc_limit != "" && wcdl_limit != "" && wcdl_limit < wcdl_lc_limit) {
                    alert("LC Limit Must be less than or equal to CC Limit");
                    $('#wcdl_lc_limit').focus();
                    $('#wcdl_limit').focus();
                    return false;
                } else {
                    return true;
                }
            });
        });
    });

    function calculateSum() {
        debugger;
        var sum = 0;
        $(".my-input:not(#tot_limit)").each(function() {
            if (!isNaN(this.value) && this.value.length != 0) {
                sum += parseFloat(this.value);
            }
        });
        document.getElementById('tot_limit').value = sum.toFixed(2);
    }
</script>

<script>
    // Form Validation
    $(document).ready(function() {
        $("#usrsbmt").click(function() {
            var orgname = $("#orgname").val();
            var loanfrom = $("#loanfrom").val();
            var bnkname = $("#bnkname").val();
            var branch = $("#branch").val();
            var nbfcnm = $("#nbfcnm").val();
            var nbfcloc = $("#nbfcloc").val();
            var sanc_amt = $("#sanc_amt").val();
            var do_sanc = $("#do_sanc").val();
            var do_exp = $("#do_exp").val();
            var letter_no = $("#letter_no").val();
            var attachment = $("#attachment").val();
            var tot_limit = $("#tot_limit").val();
            var loan_remark = $("#loan_remark").val();
            var secrytpe = $("#secrytpe").val();
            var loancc_lc = $("#loancc_lc").val();
            var loanbglc = $("#loanbglc").val();
            var loan_wcdl_lc = $("#loan_wcdl_lc").val();
            var cc_lc_limit = $("#cc_lc_limit").val();
            var bg_lc_limit = $("#bg_lc_limit").val();
            var wcdl_lc_limit = $("#wcdl_lc_limit").val();
            var cc_limit = $("#cc_limit").val();
            var bg_limit = $("#bg_limit").val();
            var wcdl_limit = $("#wcdl_limit").val();

            if (orgname == '') {
                $('#orgname').css("border", "2px solid #ec1313");
                alert("Organisation cannot be empty");
                $('#orgname').focus();
                return false;
            } else if (loanfrom == '') {
                $('#loanfrom').css("border", "2px solid #ec1313");
                alert("Financial Inst Type cannot be empty");
                $('#loanfrom').focus();
                return false;
            } else if (loanfrom == 'Bank' && bnkname == '') {
                $('#bnkname').css("border", "2px solid #ec1313");
                alert("Bank Name cannot be empty");
                $('#bnkname').focus();
                return false;
            } else if (loanfrom == 'Bank' && branch == '') {
                $('#branch').css("border", "2px solid #ec1313");
                alert("Bank Name cannot be empty");
                $('#branch').focus();
                return false;
            } else if (loanfrom == 'NBFC/Others' && nbfcnm == '') {
                $('#nbfcnm').css("border", "2px solid #ec1313");
                alert("NBFC/Other Name cannot be empty");
                $('#nbfcnm').focus();
                return false;
            } else if (loanfrom == 'NBFC/Others' && nbfcloc == '') {
                $('#nbfcloc').css("border", "2px solid #ec1313");
                alert("Branch Name cannot be empty");
                $('#nbfcloc').focus();
                return false;
            } else if (sanc_amt == '') {
                $('#sanc_amt').css("border", "2px solid #ec1313");
                alert("Sanction Amount cannot be empty");
                $('#sanc_amt').focus();
                return false;
            } else if (do_sanc == '') {
                $('#do_sanc').css("border", "2px solid #ec1313");
                alert("Date of Sanction cannot be empty");
                $('#do_sanc').focus();
                return false;
            } else if (do_exp == '') {
                $('#do_exp').css("border", "2px solid #ec1313");
                alert("date of Expiry cannot be empty");
                $('#do_exp').focus();
                return false;
            } else if (letter_no == '') {
                $('#letter_no').css("border", "2px solid #ec1313");
                alert("Letter No cannot be empty");
                $('#letter_no').focus();
                return false;
            } else if (attachment == '') {
                $('#attachment').css("border", "2px solid #ec1313");
                alert("Attachment cannot be empty");
                $('#attachment').focus();
                return false;
            } else if (tot_limit == '') {
                $('#tot_limit').css("border", "2px solid #ec1313");
                alert("Total Amount cannot be empty");
                $('#tot_limit').focus();
                return false;
            } else if (tot_limit != sanc_amt.toFixed(2)) {
                $('#tot_limit').css("border", "2px solid #ec1313");
                alert("Total amount should be matched with sum of lc limit!");
                $('#tot_limit').focus();
                return false;
            } else if (loan_remark == '') {
                $('#loan_remark').css("border", "2px solid #ec1313");
                alert("Remarks cannot be empty");
                $('#loan_remark').focus();
                return false;
            } else {
                return true;
            }
            if (cc_lc_limit != "" && cc_limit != "" && cc_limit < cc_lc_limit) {
                alert("LC Limit Must be less than or equal to CC Limit");
                $('#cc_lc_limit').focus();
                $('#cc_limit').focus();
                return false;
            } else if (bg_lc_limit != "" && bg_limit != "" && bg_limit < bg_lc_limit) {
                alert("LC Limit Must be less than or equal to CC Limit");
                $('#bg_lc_limit').focus();
                $('#bg_limit').focus();
                return false;
            } else if (wcdl_lc_limit != "" && wcdl_limit != "" && wcdl_limit < wcdl_lc_limit) {
                alert("LC Limit Must be less than or equal to CC Limit");
                $('#wcdl_lc_limit').focus();
                $('#wcdl_limit').focus();
                return false;
            } else {
                return true;
            }
        });
    });

    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $(".my-input").each(function() {
            $(this).keyup(function() {
                this.value = this.value.replace(/[^0-9\.]/g, '');
            });
        });
        $(".numbers").each(function() {
            $(this).keyup(function() {
                this.value = this.value.replace(/[^0-9\.]/g, '');

            });
        });
    });
</script>
<script>
    // Error message
    <?php if (isset($_SESSION['existmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['existmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['existmsg']); ?>
        });
    <?php endif; ?>
</script>
<script type="text/javascript">
    function deletedata(emdid, val, type, typeid, amt) {
        var parameter = 'deleteemdaction';
        var amt = amt;
        if (confirm('Are you sure you want to remove this record ?')) {
            $.ajax({
                url: "lsgetajaxfile_dtl.php",
                data: {
                    emdid: emdid,
                    val: val,
                    type: type,
                    typeid: typeid,
                    parameter: parameter,
                    amt: amt
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        alert("Remove Successfully");
                        // window.location.reload();
                    } else if (data == 2) {
                        alert("Please Try Again");
                    }
                }
            });
        }
    }

    function dellimittypes(val, type) {
        var deletetypes = 'deletetypes';
        if (confirm('Are you sure you want to remove this record ?')) {
            $.ajax({
                url: "lsgetajaxfile_dtl.php",
                data: {
                    val: val,
                    type: type,
                    deletetypes: deletetypes
                },
                type: 'POST',
                success: function(data) {
                    if (data == 1) {
                        alert("Remove Successfully");
                        location.reload();
                        $('#totl_amnt').val(restamt);
                    } else if (data == 2) {
                        alert("Please Try Again");
                    }
                }
            });
        }
    }
</script>
<script>
    $(document).ready(function() {
        // Show/hide the cc_id div based on the loancc checkbox
        $('#loancc').change(function() {
            if ($(this).is(':checked')) {
                $('#cc_id').show();
                calculateSum();
            } else {
                $('#cc_id').hide();
                // Reset all input fields inside cc_id
                $('#cc_id').find('input[type="text"]').val('');
                $('#cc_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loanbg').change(function() {
            if ($(this).is(':checked')) {
                $('#bg_id').show();
                calculateSum();
            } else {
                $('#bg_id').hide();
                // Reset all input fields inside cc_id
                $('#bg_id').find('input[type="text"]').val('');
                $('#bg_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loanbg').change(function() {
            if ($(this).is(':checked')) {
                $('#bg_id').show();
                calculateSum();
            } else {
                $('#bg_id').hide();
                // Reset all input fields inside cc_id
                $('#bg_id').find('input[type="text"]').val('');
                $('#bg_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loanlc').change(function() {
            if ($(this).is(':checked')) {
                $('#lc_id').show();
                calculateSum();
            } else {
                $('#lc_id').hide();
                // Reset all input fields inside cc_id
                $('#lc_id').find('input[type="text"]').val('');
                $('#lc_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loanwcdl').change(function() {
            if ($(this).is(':checked')) {
                $('#wcdl_id').show();
                calculateSum();
            } else {
                $('#wcdl_id').hide();
                // Reset all input fields inside cc_id
                $('#wcdl_id').find('input[type="text"]').val('');
                $('#wcdl_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loanod').change(function() {
            if ($(this).is(':checked')) {
                $('#od_id').show();
                calculateSum();
            } else {
                $('#od_id').hide();
                // Reset all input fields inside cc_id
                $('#od_id').find('input[type="text"]').val('');
                $('#od_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loandlod').change(function() {
            if ($(this).is(':checked')) {
                $('#dlod_id').show();
                calculateSum();
            } else {
                $('#dlod_id').hide();
                // Reset all input fields inside cc_id
                $('#dlod_id').find('input[type="text"]').val('');
                $('#dlod_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
        $('#loaneclgs').change(function() {
            if ($(this).is(':checked')) {
                $('#eclgs_id').show();
                calculateSum();
            } else {
                $('#eclgs_id').hide();
                // Reset all input fields inside cc_id
                $('#eclgs_id').find('input[type="text"]').val('');
                $('#eclgs_id').find('input[type="checkbox"]').prop('checked', false);
                calculateSum();
            }
        });
    });
</script>