<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../workflownotif.php');  // Workflow Notification 
include_once('../../approvalmatrixfunction.php');
?>
<?php
if (isset($_POST['usrsbmt'])) // Add query
{
    $cnt = count($_POST['secrytpe']);
    $sprqr = mysqli_query($con, "SELECT id FROM `fin_loan_sanction` ORDER BY `id` DESC LIMIT 1");
    if (mysqli_num_rows($sprqr) > 0) {
        $fthsrn = mysqli_fetch_object($sprqr);
        $srnnum = $fthsrn->id;
        $snmbr = $srnnum + 1;
    } else {
        $snmbr = 1;
    }
    $loansanc = 'L/SAN' . $snmbr;

    $orgname = mysqli_real_escape_string($con, $_POST['orgname']);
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
    $getletter_no = mysqli_real_escape_string($con, $_POST['letter_no']);
    $letter_no = preg_replace('/^(\w+\s*-\s*)\1+/', '$1', $getletter_no);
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
        $attachment = "";
    }
    $vndrinqr = mysqli_query($con, "INSERT INTO `fin_loan_sanction` (`sanc_id`, `org_id`, `fin_inst_type`, `bank_nbfc_id`, `branch_name`, `sanc_amt`, `do_sanc`, `do_exp`, `letter_no`, `attachment`, `tot_limit`, `remarks`,`firstg_apv`,`firstg_rechk`,`frechck_resn`,`firstg_cancl`,`fcancel_resn`,`scndstg_apv`,`scndstg_rechk`,`srechck_resn`,`scndstg_cancl`,`scancel_resn`,`finaldd_status`,`stage_no`, `status`, `created_by`) VALUES ('$loansanc', '$orgname', '$loanfrom', '$bank_nbfc_id', '$branch_name', '$sanc_amt', '$do_sanc', '$do_exp', '$letter_no', '$attachment', '$tot_limit', '$loan_remark','0','0','0','0','0','0','0','0','0','0','0','0', '1', '$empid')");

    $loan_sanc_id = mysqli_insert_id($con);
    $number = count($_POST['cc_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`, `loan_interest`) VALUES ('$loan_sanc_id', '$loancc','$cc_limit','0','0','0', '$cc_interest')");
    for ($i = 0; $i < $number; $i++) {
        if ($_POST['cc_interest_rate'][$i] != "") {
            $cc_interest_rate = $_POST['cc_interest_rate'][$i];
            $cc_processing_fee = $_POST['cc_processing_fee'][$i];

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_cc`(`loan_sanc_id`,`cc_interest_rate`, `cc_processing_fee`) VALUES ('$loan_sanc_id','$cc_interest_rate', '$cc_processing_fee')");
            $cc_id = mysqli_insert_id($con);
        }
    }
    $cnt_clc = count($_POST['cc_lc_charges']);
    for ($i = 0; $i < $cnt_clc; $i++) {
        if ($_POST['cc_lc_charges'][$i] != "") {
            $cc_lc_charges = mysqli_real_escape_string($con, $_POST['cc_lc_charges'][$i]);
            $cc_lc_rate = mysqli_real_escape_string($con, $_POST['cc_lc_rate'][$i]);

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_cc_lc`(`loan_sanc_id`,`cc_id`,`cc_lc_limit` ,`cc_lc_charges`, `cc_lc_rate`) VALUES ('$loan_sanc_id', '$cc_id', '$cc_lc_limit','$cc_lc_charges', '$cc_lc_rate')");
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

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_bg_lc`(`loan_sanc_id`,`bg_id`,`bg_lc_limit` ,`bg_lc_charges`, `bg_lc_rate`) VALUES ('$loan_sanc_id', '$bg_id', '$bg_lc_limit','$bg_lc_charges', '$bg_lc_rate')");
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

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_wcdl_lc`(`loan_sanc_id`,`wcdl_id`,`wcdl_lc_limit` ,`wcdl_lc_charges`, `wcdl_lc_rate`) VALUES ('$loan_sanc_id', '$wcdl_id', '$wcdl_lc_limit','$wcdl_lc_charges', '$wcdl_lc_rate')");
        }
    }
    $cnt_oir = count($_POST['od_interest_rate']);

    $dtls_type = mysqli_query($con, "INSERT INTO `fin_loan_type`(`loan_sanc_id`,`loan_type`,`loan_limit`,`is_primary`,`pri_limit`,`sec_limit`, `loan_interest`) VALUES ('$loan_sanc_id', '$loanod','$od_limit','0','0','0', '$od_interest')");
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

            $dtls_entry = mysqli_query($con, "INSERT INTO `fin_loan_type_dlod`(`loan_sanc_id`,`dlod_interest_rate`, `dlod_processing_fee`) VALUES ('$loan_sanc_id','$dlod_interest_rate','$dlod_processing_fee')");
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
    $uploadDir = 'bgupld/';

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

            $insqry = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `ddno_emd`, `amtdd_emd`, `expirydd_date`, `dd_bnknm`, `dd_attch`, `created_by`, `created_on`, `status`, 'finaldd_status') VALUES ('$loan_sanc_id','$secrytpe','$ddno_emd','$amtdd_emd','$expirydd_date','$dd_bnknm','$dd_attch','$created_by','$created_on','1','1')");
            $updtfde = mysqli_query($con, "UPDATE `fin_ddtls` SET `status`='3' WHERE `id`='$ddno_emd'");
        }

        if ($_POST['secrytpe'][$i] == "TC") {
            $tc_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $tc_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

            $attach_file = "";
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
                    $attach_file = "";
                }
            }

            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `tc_no`, `tc_amt`, `created_by`, `created_on`, `status`, `tc_attach`) VALUES ('$loan_sanc_id','$secrytpe','$tc_no','$tc_amt','$created_by','$created_on','1', '$attach_file')");
        }

        if ($_POST['secrytpe'][$i] == "TD") {
            $td_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $td_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

            $attach_file = "";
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
                    $attach_file = "";
                }
            }

            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `td_no`, `td_amt`,`td_attach`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$td_no','$td_amt','$attach_file','$created_by','$created_on','1')");
        }

        if ($_POST['secrytpe'][$i] == "RTGS") {
            $rtgs_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $rtgs_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

            $attach_file = "";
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
                    $attach_file = "";
                }
            }


            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `rtgs_no`, `rtgs_amt`,`rtgs_attach`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$rtgs_no','$rtgs_amt','$attach_file','$created_by','$created_on','1')");
        }

        if ($_POST['secrytpe'][$i] == "Others") {
            $othr_no = mysqli_real_escape_string($con, $_POST['doc_no'][$i]);
            $othr_amt = mysqli_real_escape_string($con, $_POST['fdamt_usdg'][$i]);

            $attach_file = "";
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
                    $attach_file = "";
                }
            }

            $insroth = mysqli_query($con, "INSERT INTO `fin_loan_sanc_collateral`(`loan_sanc_id`, `secrytpe`, `othr_no`, `othr_amt`,`othr_attach`, `created_by`, `created_on`, `status`) VALUES ('$loan_sanc_id','$secrytpe','$othr_no','$othr_amt','$attach_file','$created_by','$created_on','1')");
        }
    }


    if ($vndrinqr) {
        date_default_timezone_set('Asia/Kolkata');
        $datetime = date('Y-m-d H:i:s');
        $ip_address = $_SERVER['REMOTE_ADDR'];

        $hitry_sql = mysqli_query($con, "INSERT INTO `fin_loan_sanction_history_details` (`loan_sanc_id`, `check_status`, `message`, `stage_num`, `remark`, `type`, `created_by`, `hold_days`, `hold_end_date`, `ip_address`, `created_on`,`previous_mainID`) VALUES ('$loan_sanc_id', '0', 'Loan Sanction No: $loansanc Has Been Added Successfully', '0', 'Request Raised', '', '$empid', '0', '0000-00-00', '$ip_address','$datetime','$loan_sanc_id')");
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
            $status_type = "Added";
            $notmsg = "Loan Sanction No: " . $loansanc . " of Rs." . $sanc_amt . " Raised By " . $_SESSION['ERP_SESS_FULLNAME'] . " is <b>Pending</b> For First Stage Approval";
            saveNotice($con, $loan_sanc_id, "Loan Limit Sanction", '0', $menuurl, $reqamount, $notmsg, $employeeid, $empid, $datetime);
            $msg = "Loan Sanction No: " . $loansanc . " Has Been Added Successfully";
            $_SESSION['msg'] = $msg;
            echo "<script>window.location='loansanction.php';</script>";
            exit;
        } else {
            $existmsg = "Error!. Please try again.";
            $_SESSION['existmsg'] = $existmsg;
            echo "<script>alert('Error!. Please try again.');</script>";
        }
    } else {
        $existmsg = "! Error adding Loan Sanction. Please try again.";
        $_SESSION['existmsg'] = $existmsg;
        echo "<script>alert('Error adding Loan Sanction. Please try again.');</script>";
    }
}
?>

<?php require_once('../../new_header.php'); // include Header Portion 

?>
<title>Add Limit Sanction : Suryam Group</title>
<script src="../../js/limitsanction.js"></script>
<div id="page-wrapper">
    <section class="top-sec">
        <!-- /.row -->

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center"><?php if (isset($_GET['id'])) {
                                                                    echo "Add Limit Sanction :";
                                                                } else {
                                                                    echo "Add Limit Sanction";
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
                } ?>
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
                                        $org = $row->orgname;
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
                                <label for="loanfrom">Financial Inst Type</label>
                                <select class="form-control select2" name="loanfrom" id="loanfrom">
                                    <option value="">--- Select Loan Account Type ---</option>
                                    <option value="Bank">Bank</option>
                                    <option value="NBFC/Others">NBFC/Others</option>
                                </select>
                            </div>
                        </div>
                        <div id="bankDtls"
                            <?php if (!(isset($_GET['id']) && ($row->loanfrom == "Bank"))) {
                                echo "style='display: none;'";
                            } ?>>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="bnkname">Bank Name</label>
                                    <select name="bnkname" id="bnkname" class="form-control select2">
                                        <?php
                                        if (isset($_GET['id']) && ($row->bnkname != 0)) { // Only for Update Purpose
                                            $bnknameqry = mysqli_query($con, "SELECT * FROM `fin_bankname` WHERE `id`=" . $_GET['id']);
                                            $getbnkname = mysqli_fetch_object($bnknameqry);
                                            echo '<option value="' . $getbnkname->id . '">' . $getbnkname->bankname . ' (' . $getbnkname->branch . ')</option>';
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
                                        placeholder="Branch Name" value="" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div id="nbfcDtls"
                            <?php if (!(isset($_GET['id']) && ($row->loanfrom == "NBFC/Others"))) {
                                echo "style='display: none;'";
                            } ?>>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="nbfcnm">NBFC/Other Name</label>
                                    <select class="form-control select2" name="nbfcnm" id="nbfcnm">
                                        <?php
                                        if (isset($_GET['id']) && ($row->nbfcnm != 0)) { // Only for Update Purpose
                                            $nbfcnmqr = mysqli_query($con, "SELECT x.*,y.nbfcnm,z.lname FROM `fin_nbfc` x, `fin_loan` y, `fin_location` z WHERE x.`id` =y.`nbfcnm` AND x.`locatn`=z.`id` AND x.`status`='1' AND y.`id`=" . $_GET['id']);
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
                                    <input type="text" class="form-control" name="nbfcloc" id="nbfcloc" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="sanc_amt">Sanction Amount</label>
                                <input type="text" class="form-control numbers" name="sanc_amt" id="sanc_amt"
                                    placeholder="Sanction Amount" value="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="do_sanc">Dt. Of Sanc</label>
                                <input type="date" class="form-control" name="do_sanc" id="do_sanc" value="">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="do_exp">Dt. Of Exp</label>
                                <input type="date" class="form-control" name="do_exp" id="do_exp" value="">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="letter_no">Letter No.</label>
                                <input type="text" class="form-control" name="letter_no" id="letter_no" value="" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="attachment">Attachment</label>
                                <input type="file" class="form-control" name="attachment" id="attachment" value="">
                            </div>
                        </div>
                    </div>

                    </fieldset>
                    <fieldset style="margin-left: 10px;">
                        <legend>
                            <h5><b style="color: #752c2c;">Loan Type:</b></h5>
                        </legend>
                        <ul>
                            <li style="list-style: none;"><input type="checkbox" name="loancc" id="loancc" value="CC">
                                CC
                                <div class="col-lg-12" id="cc_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Limit</label>
                                                <input type="text" class="form-control my-input numbers" name="cc_limit"
                                                    id="cc_limit" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Interest</label>
                                                <input type="text" class="form-control numbers" name="cc_interest"
                                                    id="cc_interest" autocomplete="off">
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
                                                        <input type="text" class="form-control numbers"
                                                            name="cc_lc_limit" id="cc_lc_limit" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Charges</label>
                                                        <input type="text" class="form-control" name="cc_lc_charges[]"
                                                            id="cc_lc_charges" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers"
                                                            name="cc_lc_rate[]" id="cc_lc_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button"
                                                            class="btn btn-primary btn-xs add_field_button1"
                                                            style="margin-top: 20px;"><i
                                                                class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li style="list-style: none;"><input type="checkbox" name="loanbg" id="loanbg" value="BG">
                                BG
                                <div class="col-lg-12" id="bg_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Limit</label>
                                                <input type="text" class="form-control my-input numbers" name="bg_limit"
                                                    id="bg_limit" value="" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input_fields_wrap_bg">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Charges</label>
                                                    <input type="text" class="form-control" name="bg_interest_rate[]"
                                                        id="bg_interest_rate" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Rate</label>
                                                    <input type="text" class="form-control numbers"
                                                        name="bg_processing_fee[]" id="bg_processing_fee" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button"
                                                        class="btn btn-primary btn-xs add_field_button_bg"
                                                        style="margin-top: 20px;"><i
                                                            class="fa fa-plus fa-fw"></i></button>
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
                                                        <input type="text" class="form-control numbers"
                                                            name="bg_lc_limit" id="bg_lc_limit" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Charges</label>
                                                        <input type="text" class="form-control" name="bg_lc_charges[]"
                                                            id="bg_lc_charges" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers"
                                                            name="bg_lc_rate[]" id="bg_lc_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button"
                                                            class="btn btn-primary btn-xs add_field_button_bg1"
                                                            style="margin-top: 20px;"><i
                                                                class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li style="list-style: none;"><input type="checkbox" name="loanlc" id="loanlc" value="LC">
                                LC
                                <div class="col-lg-12" id="lc_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Limit</label>
                                                <input type="text" class="form-control my-input numbers" name="lc_limit"
                                                    id="lc_limit" value="" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input_fields_wrap_lc">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Charges</label>
                                                    <input type="text" class="form-control" name="lc_interest_rate[]"
                                                        id="lc_interest_rate" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Rate</label>
                                                    <input type="text" class="form-control numbers"
                                                        name="lc_processing_fee[]" id="lc_processing_fee" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button"
                                                        class="btn btn-primary btn-xs add_field_button_lc"
                                                        style="margin-top: 20px;"><i
                                                            class="fa fa-plus fa-fw"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li style="list-style: none;"><input type="checkbox" name="loanwcdl" id="loanwcdl" value="WCDL"> WCDL
                                <div class="col-lg-12" id="wcdl_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Limit</label>
                                                <input type="text" class="form-control my-input numbers"
                                                    name="wcdl_limit" id="wcdl_limit" value="" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Interest</label>
                                                <input type="text" class="form-control numbers" name="wcdl_interest"
                                                    id="wcdl_interest" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input_fields_wrap_wcdl">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Charges</label>
                                                    <input type="text" class="form-control" name="wcdl_interest_rate[]"
                                                        id="wcdl_interest_rate" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Rate</label>
                                                    <input type="text" class="form-control numbers"
                                                        name="wcdl_processing_fee[]" id="wcdl_processing_fee" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button"
                                                        class="btn btn-primary btn-xs add_field_button_wcdl"
                                                        style="margin-top: 20px;"><i
                                                            class="fa fa-plus fa-fw"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <input type="checkbox" name="loan_wcdl_lc" id="loan_wcdl_lc" value="LC">
                                                LC
                                            </div>
                                        </div>
                                    </div>
                                    <div id="loan_wcdl_chk" style="display:none;">
                                        <div class="input_fields_wrap_wcdl1">
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Limit</label>
                                                        <input type="text" class="form-control numbers"
                                                            name="wcdl_lc_limit" id="wcdl_lc_limit" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Charges</label>
                                                        <input type="text" class="form-control" name="wcdl_lc_charges[]"
                                                            id="wcdl_lc_charges" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="loanfrom">Rate</label>
                                                        <input type="text" class="form-control numbers"
                                                            name="wcdl_lc_rate[]" id="wcdl_lc_rate" value="" autocomplete="off">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                                    <div class="form-group">
                                                        <label for="other">&nbsp;</label>
                                                        <button type="button"
                                                            class="btn btn-primary btn-xs add_field_button_wcdl1"
                                                            style="margin-top: 20px;"><i
                                                                class="fa fa-plus fa-fw"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li style="list-style: none;"><input type="checkbox" name="loanod" id="loanod" value="OD">
                                OD
                                <div class="col-lg-12" id="od_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Limit</label>
                                                <input type="text" class="form-control my-input numbers" name="od_limit"
                                                    id="od_limit" value="" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Interest</label>
                                                <input type="text" class="form-control numbers" name="od_interest"
                                                    id="od_interest" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input_fields_wrap_od">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Charges</label>
                                                    <input type="text" class="form-control" name="od_interest_rate[]"
                                                        id="od_interest_rate" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Rate</label>
                                                    <input type="text" class="form-control numbers"
                                                        name="od_processing_fee[]" id="od_processing_fee" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button"
                                                        class="btn btn-primary btn-xs add_field_button_od"
                                                        style="margin-top: 20px;"><i
                                                            class="fa fa-plus fa-fw"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </li>
                            <li style="list-style: none;"><input type="checkbox" name="loandlod" id="loandlod" value="DLOD"> DLOD
                                <div class="col-lg-12" id="dlod_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Limit</label>
                                                <input type="text" class="form-control my-input numbers"
                                                    name="dlod_limit" id="dlod_limit" value="" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Interest</label>
                                                <input type="text" class="form-control numbers" name="dlod_interest"
                                                    id="dlod_interest" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input_fields_wrap_dlod">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Charges</label>
                                                    <input type="text" class="form-control" name="dlod_interest_rate[]"
                                                        id="dlod_interest_rate" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Rate</label>
                                                    <input type="text" class="form-control numbers"
                                                        name="dlod_processing_fee[]" id="dlod_processing_fee" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button"
                                                        class="btn btn-primary btn-xs add_field_button_dlod"
                                                        style="margin-top: 20px;"><i
                                                            class="fa fa-plus fa-fw"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li style="list-style: none;"><input type="checkbox" name="loaneclgs" id="loaneclgs" value="ECLGS"> ECLGS
                                <div class="col-lg-12" id="eclgs_id" style="display:none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="orgname">Loan Amount</label>
                                                <input type="text" class="form-control my-input numbers"
                                                    name="eclgs_limit" id="eclgs_limit" value="" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input_fields_wrap_eclgs">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Interest Rate</label>
                                                    <input type="text" class="form-control" name="eclgs_interest_rate[]"
                                                        id="eclgs_interest_rate" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="loanfrom">Tenure</label>
                                                    <input type="text" class="form-control numbers"
                                                        name="eclgs_tenure[]" id="eclgs_tenure" value="" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="other">&nbsp;</label>
                                                    <button type="button"
                                                        class="btn btn-primary btn-xs add_field_button_eclgs"
                                                        style="margin-top: 20px;"><i
                                                            class="fa fa-plus fa-fw"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="col-lg-12">
                            <div class="col-lg-1">
                                <div class="form-group">
                                    <label for="orgname"><b>Total</b></label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group">
                                    <input type="text" readonly class="form-control" name="total" id="tot_limit"
                                        placeholder="9999.99">
                                </div>
                            </div>
                        </div>
                        <h3>Terms & Conditions</h3>
                        <div class="input_fields_wrap_tc">
                            <div class="col-lg-12">
                                <div class="col-lg-8 col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="terms_cond[]" id="terms_cond"
                                            value="" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-primary btn-xs add_field_button_tc"><i
                                                class="fa fa-plus fa-fw"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h3>Collateral</h3>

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
                                    <label for=""></label>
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

                        <div class="col-lg-12">
                            <div class="col-lg-10 col-md-6">
                                <div class="form-group">
                                    <label for="loanfrom">Remarks</label>
                                    <textarea class="form-control" name="loan_remark" id="loan_remark"></textarea>
                                </div>
                            </div>
                        </div>
                        <!-- END OF BANK DETAILS -->
                        <div class="col-lg-12" style="margin-top: 50px;">
                            <input type="submit" name="usrsbmt" id="usrsbmt" value="Submit" class="btn btn-success mr-2"
                                style="float:right;">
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
        $('#loanfrom').on('change', function() {
            if (this.value == 'Bank') {
                $("#bankDtls").show();
                $("#nbfcDtls").hide();
            } else if (this.value == 'NBFC/Others') {
                $("#nbfcDtls").show();
                $("#bankDtls").hide();
            } else {
                $("#bankDtls").hide();
                $("#nbfcDtls").hide();
            }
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
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap"); //Fields wrapper
        var add_button = $(".add_field_button"); //Add button ID

        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="lcappend"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="cc_interest_rate[]" id="cc_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="cc_processing_fee[]" id="cc_processing_fee' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#lcappend').remove();
            x--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap1"); //Fields wrapper
        var add_button = $(".add_field_button1"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="cc_lc_charges[]" id="cc_lc_charges' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="cc_lc_rate[]" id="cc_lc_rate' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });
        $(wrapper).on("click", ".remove_field1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_bg"); //Fields wrapper
        var add_button = $(".add_field_button_bg"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="test" class="form-control" name="bg_interest_rate[]" id="bg_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="bg_processing_fee[]" id="bg_processing_fee' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_bg" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_bg", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_bg1"); //Fields wrapper
        var add_button = $(".add_field_button_bg1"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="bg_lc_charges[]" id="bg_lc_charges' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="bg_lc_rate[]" id="bg_lc_rate' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_bg1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_bg1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_lc"); //Fields wrapper
        var add_button = $(".add_field_button_lc"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="lc_interest_rate[]" id="lc_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="lc_processing_fee[]" id="lc_processing_fee' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_lc" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_lc", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_wcdl"); //Fields wrapper
        var add_button = $(".add_field_button_wcdl"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="wcdl_interest_rate[]" id="wcdl_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="wcdl_processing_fee[]" id="wcdl_processing_fee' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_wcdl" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_wcdl", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_wcdl1"); //Fields wrapper
        var add_button = $(".add_field_button_wcdl1"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="wcdl_lc_charges[]" id="wcdl_lc_charges' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="wcdl_lc_rate[]" id="wcdl_lc_rate' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_wcdl_field1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });
        $(wrapper).on("click", ".remove_wcdl_field1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_od"); //Fields wrapper
        var add_button = $(".add_field_button_od"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="od_interest_rate[]" id="od_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="od_processing_fee[]" id="od_processing_fee' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_od" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_od", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_od1"); //Fields wrapper
        var add_button = $(".add_field_button_od1"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="od_lc_charges[]" id="od_lc_charges' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="od_lc_rate[]" id="od_lc_rate' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_od_field1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_od_field1", function(e) { //user click on remove text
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
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="dlod_interest_rate[]" id="dlod_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="dlod_processing_fee[]" id="dlod_processing_fee' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_dlod" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_dlod", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_dlod1"); //Fields wrapper
        var add_button = $(".add_field_button_dlod1"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="dlod_lc_charges[]" id="dlod_lc_charges' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="dlod_lc_rate[]" id="dlod_lc_rate' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_dlod_field1" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });
        $(wrapper).on("click", ".remove_dlod_field1", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_tc"); //Fields wrapper
        var add_button = $(".add_field_button_tc"); //Add button ID

        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-8 col-md-6"><div class="form-group"><input type="text" class="form-control" name="terms_cond[]" id="terms_cond' + x + '" value=""></div></div><button type="button" class="btn btn-danger btn-xs remove_dlod_tc" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_dlod_tc", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
        })
    });

    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_eclgs"); //Fields wrapper
        var add_button = $(".add_field_button_eclgs"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12" id="append"><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control" name="eclgs_interest_rate[]" id="eclgs_interest_rate' + x + '" value=""></div></div><div class="col-lg-4 col-md-6"><div class="form-group"><input type="text" class="form-control numbers" name="eclgs_tenure[]" id="eclgs_tenure' + x + '" value=""></div></div><div class="col-lg-3 col-md-6 col-sm-6 col-xs-6"><div class="form-group"><label for="other">&nbsp;</label><button type="button" class="btn btn-danger btn-xs remove_field_eclgs" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });

        $(wrapper).on("click", ".remove_field_eclgs", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append').remove();
            x--;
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
    });

    function calculateSum() {
        debugger;
        var sum = 0;
        $(".my-input:not(#tot_limit)").each(function() {
            if (!isNaN(this.value) && this.value.length != 0) {
                sum += parseFloat(this.value);
            }
        });
        document.getElementById('tot_limit').value = sum;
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

            // new code 26.07.2024
            var cc_interest = $("#cc_interest").val();
            var terms_cond = $("#terms_cond").val();
            // new code 26.07.2024 end

            if (orgname == '') {
                $('#orgname').css("border", "2px solid #ec1313");
                alert("Organisation cannot be empty");
                $('#orgname').focus();
                return false;
            }else if (loanfrom == '') {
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
            }             
            // new code 26.07.2024 
            if ($("#loancc").is(":checked")) {
                if (cc_limit != "" && cc_interest == '') {
                    $('#cc_interest').css("border", "2px solid #ec1313");
                    alert("LC Interest cannot be empty");
                    $('#cc_interest').focus();
                    return false;
                } else if (cc_limit != "" && cc_interest != '') {
                    var isValidInterestRates = true;
                    $("input[name='cc_interest_rate[]']").each(function() {
                        var value = $(this).val();
                        if (value === "" || isNaN(value)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("LC Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='cc_processing_fee[]']").each(function() {
                        var cc_processing_fee = $(this).val();
                        if (cc_processing_fee === "" || isNaN(cc_processing_fee)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("LC processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loancc_lc").is(":checked")) {
                if (cc_lc_limit == '') {
                    $('#cc_lc_limit').css("border", "2px solid #ec1313");
                    alert("CC LC cannot be empty");
                    $('#cc_lc_limit').focus();
                    return false;
                }
                if (cc_lc_limit != '') {
                    var isValidInterestRates = true;
                    $("input[name='cc_lc_charges[]']").each(function() {
                        var cc_lc_charges = $(this).val();
                        if (cc_lc_charges === "" || isNaN(cc_lc_charges)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("CC LC Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='cc_lc_rate[]']").each(function() {
                        var cc_lc_rate = $(this).val();
                        if (cc_lc_rate === "" || isNaN(cc_lc_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("CC LC processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loanbg").is(":checked")) {
                if (bg_limit == '') {
                    $('#bg_limit').css("border", "2px solid #ec1313");
                    alert("BG Limit cannot be empty");
                    $('#bg_limit').focus();
                    return false;
                }
                if (bg_limit != '') {
                    var isValidInterestRates = true;
                    $("input[name='bg_interest_rate[]']").each(function() {
                        var bg_interest_rate = $(this).val();
                        if (bg_interest_rate === "" || isNaN(bg_interest_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("BG Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='bg_processing_fee[]']").each(function() {
                        var bg_processing_fee = $(this).val();
                        if (bg_processing_fee === "" || isNaN(bg_processing_fee)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("BG processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loanbglc").is(":checked")) {
                if (bg_lc_limit == '') {
                    $('#bg_lc_limit').css("border", "2px solid #ec1313");
                    alert("BG LC Limit cannot be empty");
                    $('#bg_lc_limit').focus();
                    return false;
                }
                if (bg_lc_limit != '') {
                    var isValidInterestRates = true;
                    $("input[name='bg_lc_charges[]']").each(function() {
                        var bg_lc_charges = $(this).val();
                        if (bg_lc_charges === "" || isNaN(bg_lc_charges)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("BG Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='bg_lc_rate[]']").each(function() {
                        var bg_lc_rate = $(this).val();
                        if (bg_lc_rate === "" || isNaN(bg_lc_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("BG processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loanlc").is(":checked")) {
                if (lc_limit == '') {
                    $('#lc_limit').css("border", "2px solid #ec1313");
                    alert("LC Limit cannot be empty");
                    $('#lc_limit').focus();
                    return false;
                }
                if (lc_limit != '') {
                    var isValidInterestRates = true;
                    $("input[name='lc_interest_rate[]']").each(function() {
                        var lc_interest_rate = $(this).val();
                        if (lc_interest_rate === "" || isNaN(lc_interest_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("LC Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='lc_processing_fee[]']").each(function() {
                        var lc_processing_fee = $(this).val();
                        if (lc_processing_fee === "" || isNaN(lc_processing_fee)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("LC processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loanwcdl").is(":checked")) {
                if (wcdl_limit == '') {
                    $('#wcdl_limit').css("border", "2px solid #ec1313");
                    alert("WCDL Limit cannot be empty");
                    $('#wcdl_limit').focus();
                    return false;
                }
                if (wcdl_interest == '') {
                    $('#wcdl_interest').css("border", "2px solid #ec1313");
                    alert("WCDL Interest cannot be empty");
                    $('#wcdl_interest').focus();
                    return false;
                }
                if (wcdl_interest != '') {
                    var isValidInterestRates = true;
                    $("input[name='wcdl_interest_rate[]']").each(function() {
                        var wcdl_interest_rate = $(this).val();
                        if (wcdl_interest_rate === "" || isNaN(wcdl_interest_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("WCDL Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='wcdl_processing_fee[]']").each(function() {
                        var wcdl_processing_fee = $(this).val();
                        if (wcdl_processing_fee === "" || isNaN(wcdl_processing_fee)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("WCDL processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loan_wcdl_lc").is(":checked")) {
                if (wcdl_lc_limit == '') {
                    $('#wcdl_lc_limit').css("border", "2px solid #ec1313");
                    alert("WCDL LC Limit cannot be empty");
                    $('#wcdl_lc_limit').focus();
                    return false;
                }
                if (wcdl_lc_limit != '') {
                    var isValidInterestRates = true;
                    $("input[name='wcdl_lc_charges[]']").each(function() {
                        var wcdl_lc_charges = $(this).val();
                        if (wcdl_lc_charges === "" || isNaN(wcdl_lc_charges)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("WCDL LC Charges must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='wcdl_lc_rate[]']").each(function() {
                        var wcdl_lc_rate = $(this).val();
                        if (wcdl_lc_rate === "" || isNaN(wcdl_lc_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("OD processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loanod").is(":checked")) {
                if (od_limit == '') {
                    $('#od_limit').css("border", "2px solid #ec1313");
                    alert("OD Limit cannot be empty");
                    $('#od_limit').focus();
                    return false;
                }
                if (od_interest == '') {
                    $('#od_interest').css("border", "2px solid #ec1313");
                    alert("OD Interest cannot be empty");
                    $('#od_interest').focus();
                    return false;
                }
                if (od_interest != '') {
                    var isValidInterestRates = true;
                    $("input[name='od_interest_rate[]']").each(function() {
                        var od_interest_rate = $(this).val();
                        if (od_interest_rate === "" || isNaN(od_interest_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("OD Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='od_processing_fee[]']").each(function() {
                        var od_processing_fee = $(this).val();
                        if (od_processing_fee === "" || isNaN(od_processing_fee)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("OD processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loandlod").is(":checked")) {
                if (dlod_limit == '') {
                    $('#dlod_limit').css("border", "2px solid #ec1313");
                    alert("Dlod Limit cannot be empty");
                    $('#dlod_limit').focus();
                    return false;
                }
                if (dlod_interest == '') {
                    $('#dlod_interest').css("border", "2px solid #ec1313");
                    alert("OD Interest cannot be empty");
                    $('#dlod_interest').focus();
                    return false;
                }
                if (dlod_interest != '') {
                    var isValidInterestRates = true;
                    $("input[name='dlod_interest_rate[]']").each(function() {
                        var dlod_interest_rate = $(this).val();
                        if (dlod_interest_rate === "" || isNaN(dlod_interest_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("DLOD Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='dlod_processing_fee[]']").each(function() {
                        var dlod_processing_fee = $(this).val();
                        if (dlod_processing_fee === "" || isNaN(dlod_processing_fee)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("OD processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            if ($("#loaneclgs").is(":checked")) {
                if (eclgs_limit == '') {
                    $('#eclgs_limit').css("border", "2px solid #ec1313");
                    alert("ECLGS Limit cannot be empty");
                    $('#eclgs_limit').focus();
                    return false;
                }
                if (eclgs_limit != '') {
                    var isValidInterestRates = true;
                    $("input[name='eclgs_interest_rate[]']").each(function() {
                        var eclgs_interest_rate = $(this).val();
                        if (eclgs_interest_rate === "" || isNaN(eclgs_interest_rate)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("ECLGS Interest Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    $("input[name='eclgs_tenure[]']").each(function() {
                        var eclgs_tenure = $(this).val();
                        if (eclgs_tenure === "" || isNaN(eclgs_tenure)) {
                            $(this).css("border", "2px solid #ec1313");
                            alert("ECLGS processing Rate must be a valid number");
                            $(this).focus();
                            isValidInterestRates = false;
                            return false; // break the loop
                        } else {
                            $(this).css("border", "1px solid #ced4da");
                        }
                    });
                    if (!isValidInterestRates) {
                        return false;
                    }
                }
            }
            // new code 26.07.2024 END
            else if (tot_limit == '') {
                $('#tot_limit').css("border", "2px solid #ec1313");
                alert("Total Amount cannot be empty");
                $('#tot_limit').focus();
                return false;
            } else if (tot_limit != sanc_amt) {
                $('#tot_limit').css("border", "2px solid #ec1313");
                alert("Total amount should be matched with sum of lc limit!");
                $('#tot_limit').focus();
                return false;
            } else if (terms_cond == '') {
                $('#terms_cond').css("border", "2px solid #ec1313");
                alert("Terms and Conditions cannot be empty");
                $('#terms_cond').focus();
                return false;
            } else if (secrytpe == '') {
                $('#secrytpe').css("border", "2px solid #ec1313");
                alert("Collateral cannot be empty");
                $('#secrytpe').focus();
                return false;
            } else if (loan_remark == '') {
                $('#loan_remark').css("border", "2px solid #ec1313");
                alert("Remarks cannot be empty");
                $('#loan_remark').focus();
                return false;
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